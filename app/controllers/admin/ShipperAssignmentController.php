<?php
// Giới hạn số đơn theo phương tiện.
// Đây là cấu hình thử nghiệm, có thể thay đổi.
function kn247ShipperCapacity(string $vehicleType): int
{
    $limits = [
        'motorbike' => 3,
        'van'       => 8,
        'truck'     => 20
    ];

    return $limits[$vehicleType] ?? 0;
}

function showShipperAssignment(PDO $pdo): void
{
    // Kiểm tra quyền
    if (
        empty($_SESSION['user_id']) ||
        !in_array(
            $_SESSION['role'] ?? '',
            ['admin', 'superadmin'],
            true
        )
    ) {
        http_response_code(403);
        exit('Bạn không có quyền truy cập.');
    }

    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }

    $error = '';

    $rawCode = $_GET['code'] ?? '';
    $code = is_string($rawCode)
        ? strtoupper(trim($rawCode))
        : '';

    if (!preg_match(
        '/^KN-\d{8}-[A-F0-9]{8}([A-F0-9]{8})?$/',
        $code
    )) {
        http_response_code(400);
        exit('Mã vận đơn không hợp lệ.');
    }

    // Lấy vận đơn
$queryShipment = $pdo->prepare(
    "SELECT
        id,
        tracking_code,
        status,
        shipper_id,
        assigned_at
     FROM shipments
     WHERE tracking_code = ?
     LIMIT 1"
);

    $queryShipment->execute([$code]);
    $shipment = $queryShipment->fetch(PDO::FETCH_ASSOC);

    if (!$shipment) {
        http_response_code(404);
        exit('Không tìm thấy vận đơn.');
    }

    $currentShipperId = (int) ($shipment['shipper_id'] ?? 0);

    // ======================================
    // XỬ LÝ LƯU PHÂN CÔNG
    // ======================================

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {

        $token = $_POST['csrf_token'] ?? '';

        if (
            !is_string($token) ||
            !hash_equals($_SESSION['csrf_token'], $token)
        ) {
            http_response_code(403);
            exit('Yêu cầu không hợp lệ.');
        }

        $rawId = $_POST['shipper_id'] ?? '';

        if (
            !is_string($rawId) ||
            (
                $rawId !== '' &&
                (!ctype_digit($rawId) || (int)$rawId < 1)
            )
        ) {
            $error = 'Vui lòng chọn shipper hợp lệ.';

        } else {

            $newId = $rawId === '' ? 0 : (int)$rawId;

            try {
                $pdo->beginTransaction();

                // Khóa vận đơn để tránh
                // hai Admin cập nhật cùng lúc
                $lockedShipment = $pdo->prepare(
                    "SELECT id, status, shipper_id
                     FROM shipments
                     WHERE id = ?
                     FOR UPDATE"
                );

                $lockedShipment->execute([
                    (int)$shipment['id']
                ]);

                $fresh = $lockedShipment->fetch(
                    PDO::FETCH_ASSOC
                );

                if (!$fresh) {
                    throw new RuntimeException(
                        'Vận đơn không còn tồn tại.'
                    );
                }

                $oldId = (int)($fresh['shipper_id'] ?? 0);

                // Không được bỏ shipper sau khi đã lấy hàng
if (
    $oldId !== 0 &&
    $newId === 0 &&
    in_array(
        $fresh['status'],
        [
            'picked_up',
            'in_transit',
            'out_for_delivery',
            'delivered'
        ],
        true
    )
) {
    throw new RuntimeException(
        'Không thể hủy phân công khi vận đơn đã được lấy hàng. '
        . 'Bạn có thể đổi sang shipper khác nếu đơn chưa hoàn tất.'
    );
}

                // Danh sách shipper bị ảnh hưởng
                $ids = array_values(
                    array_unique(
                        array_filter([$oldId, $newId])
                    )
                );

                sort($ids, SORT_NUMERIC);

                // Khóa các shipper trước khi
                // kiểm tra số đơn đang nhận
                $lockShipper = $pdo->prepare(
                    "SELECT id, status, vehicle_type
                     FROM shippers
                     WHERE id = ?
                     FOR UPDATE"
                );

                $lockedShippers = [];

                foreach ($ids as $id) {
                    $lockShipper->execute([$id]);

                    $row = $lockShipper->fetch(
                        PDO::FETCH_ASSOC
                    );

                    if ($row) {
                        $lockedShippers[(int)$row['id']] = $row;
                    }
                }

                // Kiểm tra phân công mới
                if ($newId !== $oldId && $newId !== 0) {

                    if (in_array(
                        $fresh['status'],
                        ['delivered', 'cancelled'],
                        true
                    )) {
                        throw new RuntimeException(
                            'Không thể phân công đơn đã hoàn tất hoặc đã hủy.'
                        );
                    }

                    $candidate = $lockedShippers[$newId] ?? null;

                    if (
                        !$candidate ||
                        $candidate['status'] === 'inactive'
                    ) {
                        throw new RuntimeException(
                            'Shipper không tồn tại hoặc đã ngừng hoạt động.'
                        );
                    }

                    $capacity = kn247ShipperCapacity(
                        $candidate['vehicle_type']
                    );

                    // Đếm số đơn chưa hoàn tất
                    $countStmt = $pdo->prepare(
                        "SELECT COUNT(*)
                         FROM shipments
                         WHERE shipper_id = ?
                           AND status NOT IN (
                               'delivered',
                               'cancelled'
                           )"
                    );

                    $countStmt->execute([$newId]);

                    $currentLoad = (int)
                        $countStmt->fetchColumn();

                    if (
                        $capacity < 1 ||
                        $currentLoad >= $capacity
                    ) {
                        throw new RuntimeException(
                            'Shipper đã đạt giới hạn đơn theo phương tiện.'
                        );
                    }
                }

                // ==================================
                // THAY ĐỔI PHÂN CÔNG
                // ==================================

                if ($newId !== $oldId) {

                    if ($newId === 0) {

                        // Hủy phân công
                        $update = $pdo->prepare(
                            "UPDATE shipments
                             SET shipper_id = NULL,
                                 assigned_at = NULL
                             WHERE id = ?"
                        );

                        $update->execute([
                            (int)$shipment['id']
                        ]);

                    } else {

                        // Phân công hoặc đổi shipper
                        $update = $pdo->prepare(
                            "UPDATE shipments
                             SET shipper_id = ?,
                                 assigned_at = NOW()
                             WHERE id = ?"
                        );

                        $update->execute([
                            $newId,
                            (int)$shipment['id']
                        ]);
                    }
                }

                // ==================================
                // ĐỒNG BỘ TRẠNG THÁI SHIPPER
                // ==================================

                $countActive = $pdo->prepare(
                    "SELECT COUNT(*)
                     FROM shipments
                     WHERE shipper_id = ?
                       AND status NOT IN (
                           'delivered',
                           'cancelled'
                       )"
                );

                $updateStatus = $pdo->prepare(
                    "UPDATE shippers
                     SET status = ?
                     WHERE id = ?
                       AND status <> 'inactive'"
                );

                foreach ($ids as $id) {

                    $countActive->execute([$id]);

                    $active = (int)
                        $countActive->fetchColumn();

                    $newStatus = $active > 0
                        ? 'busy'
                        : 'available';

                    $updateStatus->execute([
                        $newStatus,
                        $id
                    ]);
                }

                $pdo->commit();

// Chỉ thông báo nếu thay đổi phân công
if ($newId !== $oldId) {

    $_SESSION['assignment_flash'] =
        $newId === 0
            ? 'Đã hủy phân công shipper.'
            : 'Đã lưu phân công shipper thành công.';

}

header(
    'Location: /kn247/public/index.php'
    . '?page=admin-assign-shipper'
    . '&code=' . rawurlencode($code)
);

exit;

            } catch (Throwable $e) {

                if ($pdo->inTransaction()) {
                    $pdo->rollBack();
                }

                if ($e instanceof RuntimeException) {
                    $error = $e->getMessage();
                } else {
                    error_log(
                        'KN247 shipper assignment: '
                        . $e->getMessage()
                    );

                    $error = 'Không thể lưu phân công. Vui lòng thử lại.';
                }
            }
        }
    }

    // ======================================
    // LẤY DANH SÁCH SHIPPER
    // ======================================

  $list = $pdo->query(
    "SELECT
        sh.id,
        sh.full_name,
        sh.phone,
        sh.vehicle_type,
        sh.status,
        COALESCE(loads.active_count, 0) AS active_count

         FROM shippers sh

         LEFT JOIN (
             SELECT
                 shipper_id,
                 COUNT(*) AS active_count
             FROM shipments
             WHERE shipper_id IS NOT NULL
               AND status NOT IN (
                   'delivered',
                   'cancelled'
               )
             GROUP BY shipper_id
         ) loads
         ON loads.shipper_id = sh.id

         ORDER BY sh.full_name ASC"
    )->fetchAll(PDO::FETCH_ASSOC);

    $shippers = [];

    foreach ($list as $shipper) {

        $shipper['capacity'] = kn247ShipperCapacity(
            $shipper['vehicle_type']
        );

        $shipper['active_count'] = (int)
            $shipper['active_count'];

        $isCurrent =
            (int)$shipper['id'] === $currentShipperId;

        // Shipper busy vẫn nhận thêm nếu còn chỗ.
        // Shipper hiện tại luôn hiển thị
        // để Admin có thể giữ hoặc hủy phân công.
        if (
            $isCurrent ||
            (
                $shipper['status'] !== 'inactive' &&
                $shipper['active_count'] <
                $shipper['capacity']
            )
        ) {
            $shippers[] = $shipper;
        }
    }

    require __DIR__
        . '/../../views/admin/assign-shipper.php';
}
