<?php

class ShipmentModel
{
    private $pdo;

    public function __construct(PDO $pdo)
    {
        $this->pdo = $pdo;
    }
    public function updateStatus(
        int $shipmentId,
        string $newStatus,
        string $note,
        int $actorId
    ): bool {
        $transitions = [
            'pending' => ['confirmed', 'cancelled'],
            'confirmed' => ['picked_up', 'cancelled'],
            'picked_up' => ['in_transit'],
            'in_transit' => ['out_for_delivery'],
            'out_for_delivery' => ['delivered'],
            'delivered' => [],
            'cancelled' => []
        ];

        $requiredShipperStatuses = [
            'picked_up',
            'in_transit',
            'out_for_delivery',
            'delivered'
        ];

        $note = trim($note);
        $this->pdo->beginTransaction();

        try {
            // Lấy trạng thái và shipper trong cùng một truy vấn.
            $stmt = $this->pdo->prepare(
                "SELECT status, shipper_id
                 FROM shipments
                 WHERE id = ?
                 FOR UPDATE"
            );
            $stmt->execute([$shipmentId]);
            $shipment = $stmt->fetch(PDO::FETCH_ASSOC);

            if (!$shipment) {
                throw new InvalidArgumentException('Không tìm thấy vận đơn.');
            }

            $oldStatus = $shipment['status'];
            $assignedShipperId = (int) ($shipment['shipper_id'] ?? 0);

            // 1. Không thay đổi: không lưu và không ghi lịch sử.
            if ($oldStatus === $newStatus && $note === '') {
                $this->pdo->commit();
                return false;
            }

            // 2. Kiểm tra quy trình chuyển trạng thái.
            // Nếu chỉ thêm ghi chú, không cần chuyển trạng thái.
            if (
                $oldStatus !== $newStatus &&
                !in_array($newStatus, $transitions[$oldStatus] ?? [], true)
            ) {
                throw new InvalidArgumentException(
                    'Không thể chuyển sang trạng thái này.'
                );
            }

            // 3. Từ bước lấy hàng trở đi, bắt buộc có shipper.
            if (
                in_array($newStatus, $requiredShipperStatuses, true) &&
                $assignedShipperId <= 0
            ) {
                throw new RuntimeException(
                    'Vui lòng phân công shipper trước khi cập nhật trạng thái này.'
                );
            }

            // 4. Khóa shipper trước khi thay đổi vận đơn.
            if ($assignedShipperId > 0) {
                $lockShipper = $this->pdo->prepare(
                    "SELECT id FROM shippers WHERE id = ? FOR UPDATE"
                );
                $lockShipper->execute([$assignedShipperId]);
                $lockShipper->fetchColumn();
            }

            // 5. Chỉ UPDATE nếu có thay đổi trạng thái.
            if ($oldStatus !== $newStatus) {
                $update = $this->pdo->prepare(
                    "UPDATE shipments SET status = ? WHERE id = ?"
                );
                $update->execute([$newStatus, $shipmentId]);
            }

            // 6. Lưu lịch sử thay đổi hoặc ghi chú mới.
            $history = $this->pdo->prepare(
                "INSERT INTO shipment_status_history
                 (shipment_id, old_status, new_status, note, changed_by)
                 VALUES (?, ?, ?, ?, ?)"
            );
            $history->execute([
                $shipmentId,
                $oldStatus,
                $newStatus,
                $note !== '' ? $note : 'Cập nhật trạng thái',
                $actorId
            ]);

            // 7. Đồng bộ trạng thái shipper trong cùng transaction.
            if ($assignedShipperId > 0) {
                $countActive = $this->pdo->prepare(
                    "SELECT COUNT(*) FROM shipments
                     WHERE shipper_id = ?
                     AND status NOT IN ('delivered', 'cancelled')"
                );
                $countActive->execute([$assignedShipperId]);
                $activeCount = (int) $countActive->fetchColumn();

                $shipperStatus = $activeCount > 0 ? 'busy' : 'available';

                $updateShipper = $this->pdo->prepare(
                    "UPDATE shippers SET status = ?
                     WHERE id = ? AND status <> 'inactive'"
                );
                $updateShipper->execute([$shipperStatus, $assignedShipperId]);
            }

            // 8. Có thay đổi và đã lưu thành công.
            $this->pdo->commit();
            return true;

        } catch (Throwable $e) {
            if ($this->pdo->inTransaction()) {
                $this->pdo->rollBack();
            }
            throw $e;
        }
    }

public function getByCustomerId(int $customerId): array
{
    $sql = "SELECT
                id,
                tracking_code,
                status,
                created_at
            FROM shipments
            WHERE customer_id = ?
            ORDER BY id DESC";

    $stmt = $this->pdo->prepare($sql);

    $stmt->execute([$customerId]);

    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}
public function findByTrackingCode(string $code): ?array
{
    $sql = "SELECT
            id,
            tracking_code,
            status,
            created_at,
            estimated_delivery_at
        FROM shipments
        WHERE tracking_code = ?
        LIMIT 1";

    $stmt = $this->pdo->prepare($sql);

    $stmt->execute([$code]);

    $result = $stmt->fetch(PDO::FETCH_ASSOC);

    return $result ?: null;
}
public function getTrackingHistory(int $shipmentId): array
{
    $sql = "SELECT
                new_status,
                created_at
            FROM shipment_status_history
            WHERE shipment_id = ?
            ORDER BY created_at ASC, id ASC";

    $stmt = $this->pdo->prepare($sql);

    $stmt->execute([$shipmentId]);

    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

    // Lấy danh sách vận đơn
    public function getAll(): array
    {
        $sql = "SELECT
                    s.id,
                    s.tracking_code,
                    s.sender_name,
                    s.recipient_name,
                    s.weight_kg,
                    s.shipping_fee,
                    s.status,
                    s.created_at,
                    s.estimated_delivery_at,
                    s.shipper_id,
                    u.full_name AS customer_name,
                    sh.full_name AS shipper_name
                FROM shipments s
                LEFT JOIN users u
                    ON s.customer_id = u.id
                LEFT JOIN shippers sh
                    ON s.shipper_id = sh.id
                ORDER BY s.created_at DESC, s.id DESC";

        $stmt = $this->pdo->query($sql);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getCustomers(): array
{
    $sql = "SELECT id, full_name, email
            FROM users
            WHERE role = 'user' AND is_active = 1
            ORDER BY full_name ASC";

    return $this->pdo->query($sql)->fetchAll(PDO::FETCH_ASSOC);
}
public function createShipment(array $data, int $actorId): string
{
    $trackingCode = 'KN-' . date('Ymd') . '-'
                  . strtoupper(bin2hex(random_bytes(4)));

    $this->pdo->beginTransaction();

    try {
       $sql = "INSERT INTO shipments (
            tracking_code,
            customer_id,

            sender_name,
            sender_phone,
            sender_address,
            sender_province_code,
            pickup_note,

            recipient_name,
            recipient_phone,
            recipient_address,
            recipient_province_code,
            delivery_note,

            item_name,
            weight_kg,
            shipping_fee

        ) VALUES (
            :tracking_code,
            :customer_id,

            :sender_name,
            :sender_phone,
            :sender_address,
            :sender_province_code,
            :pickup_note,

            :recipient_name,
            :recipient_phone,
            :recipient_address,
            :recipient_province_code,
            :delivery_note,

            :item_name,
            :weight_kg,
            :shipping_fee
        )";

$stmt = $this->pdo->prepare($sql);

$stmt->execute([
    'tracking_code' => $trackingCode,
    'customer_id' => $data['customer_id'],

    'sender_name' => $data['sender_name'],
    'sender_phone' => $data['sender_phone'],
    'sender_address' => $data['sender_address'],
    'sender_province_code' => $data['sender_province_code'] ?? null,
    'pickup_note' => $data['pickup_note'] ?? null,

    'recipient_name' => $data['recipient_name'],
    'recipient_phone' => $data['recipient_phone'],
    'recipient_address' => $data['recipient_address'],
    'recipient_province_code' => $data['recipient_province_code'] ?? null,
    'delivery_note' => $data['delivery_note'] ?? null,

    'item_name' => $data['item_name'],
    'weight_kg' => $data['weight_kg'],
    'shipping_fee' => $data['shipping_fee']
]);

        $shipmentId = (int) $this->pdo->lastInsertId();

        // Lưu lịch sử vận đơn
        $historySql = "INSERT INTO shipment_status_history
                       (shipment_id, old_status, new_status, note, changed_by)
                       VALUES (?, NULL, 'pending', ?, ?)";

        $historyStmt = $this->pdo->prepare($historySql);

        $historyStmt->execute([
            $shipmentId,
            'Đã tạo vận đơn',
            $actorId
        ]);
        $this->pdo->commit();

        return $trackingCode;

    } catch (Throwable $e) {

        if ($this->pdo->inTransaction()) {
            $this->pdo->rollBack();
        }

        throw $e;
    }
}
// Admin cập nhật thời gian giao dự kiến
public function updateEstimatedDeliveryAt(
    int $shipmentId,
    ?string $estimatedAt
): bool {

    $sql = "UPDATE shipments
            SET estimated_delivery_at = :estimated_at
            WHERE id = :id";

    $stmt = $this->pdo->prepare($sql);

    $stmt->bindValue(
        ':estimated_at',
        $estimatedAt,
        $estimatedAt === null
            ? PDO::PARAM_NULL
            : PDO::PARAM_STR
    );

    $stmt->bindValue(
        ':id',
        $shipmentId,
        PDO::PARAM_INT
    );

    return $stmt->execute();
}
}

