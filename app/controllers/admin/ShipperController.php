
<?php

function showAdminShippers(PDO $pdo): void
{
    // Chỉ Admin và SuperAdmin được truy cập.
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
    $old = [
    'full_name' => '',
    'phone' => '',
    'shipper_type' => 'internal',
    'vehicle_type' => 'motorbike',
    'license_plate' => ''
];

    // Xử lý thêm nhân viên giao hàng.
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {

        $token = $_POST['csrf_token'] ?? '';

        if (
            !is_string($token) ||
            !hash_equals($_SESSION['csrf_token'], $token)
        ) {
            http_response_code(403);
            exit('Phiên làm việc không hợp lệ.');
        }

        $getField = static function (string $name): string {
            $value = $_POST[$name] ?? '';
            return is_string($value) ? trim($value) : '';
        };

        $old['full_name'] = $getField('full_name');
        $old['phone'] = $getField('phone');
        $old['shipper_type'] = $getField('shipper_type');
        $old['vehicle_type'] = $getField('vehicle_type');
        $old['license_plate'] = strtoupper(
            $getField('license_plate')
        );

        if ($old['full_name'] === '') {
            $error = 'Vui lòng nhập họ tên shipper.';

        } elseif (!preg_match('/^0[0-9]{9}$/', $old['phone'])) {
            $error = 'Số điện thoại phải có 10 chữ số, bắt đầu bằng 0.';

} elseif (!in_array(
    $old['vehicle_type'],
    ['motorbike', 'van', 'truck'],
    true
)) {
    $error = 'Phương tiện không hợp lệ.';

} elseif (!in_array(
    $old['shipper_type'],
    ['internal', 'external'],
    true
)) {
    $error = 'Loại shipper không hợp lệ.';

} else {
    try {
        $sql = "INSERT INTO shippers
        (
            full_name,
            phone,
            shipper_type,
            vehicle_type,
            license_plate,
            status
        )
        VALUES
        (
            :full_name,
            :phone,
            :shipper_type,
            :vehicle_type,
            :license_plate,
            'available'
        )";

                $stmt = $pdo->prepare($sql);

                $stmt->execute([
                    ':shipper_type' => $old['shipper_type'],
                    ':full_name' => $old['full_name'],
                    ':phone' => $old['phone'],
                    ':vehicle_type' => $old['vehicle_type'],
                    ':license_plate' =>
                        $old['license_plate'] !== ''
                            ? $old['license_plate']
                            : null
                ]);

               // Thông báo chỉ hiển thị một lần
$_SESSION['shipper_flash'] =
    'Thêm shipper thành công!';

// Trở về danh sách shipper
header(
    'Location: /kn247/public/index.php'
    . '?page=admin-shippers'
);

exit;

            } catch (PDOException $e) {
                if ($e->getCode() === '23000') {
                    $error = 'Số điện thoại này đã tồn tại.';
                } else {
                    error_log($e->getMessage());
                    $error = 'Không thể thêm shipper.';
                }
            }
        }
    }

  // Lấy danh sách nhân viên giao hàng
$stmt = $pdo->query(
    "SELECT
        id,
        full_name,
        phone,
        shipper_type,
        vehicle_type,
        license_plate,
        status,
        created_at

     FROM shippers

     ORDER BY id DESC"
);

$shippers = $stmt->fetchAll(PDO::FETCH_ASSOC);

require __DIR__ . '/../../views/admin/shippers.php';
}
