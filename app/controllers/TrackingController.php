<?php

require_once __DIR__ . '/../models/Shipment.php';

function showPublicShipmentTracking(PDO $pdo): void
{
    $model = new ShipmentModel($pdo);

    $shipment = null;
    $history = [];
    $error = '';

    // Nhận mã vận đơn từ URL
    $code = $_GET['code'] ?? '';

    if (!is_string($code)) {
        $code = '';
        $error = 'Mã vận đơn không hợp lệ.';
    }

    $code = strtoupper(trim($code));

    // Chỉ tìm kiếm khi khách hàng nhập mã
    if ($code !== '' && $error === '') {

        if (!preg_match(
            '/^KN-\d{8}-[A-F0-9]{8}([A-F0-9]{8})?$/',
            $code
        )) {

            $error = 'Mã vận đơn không hợp lệ.';

        } else {

            // Tìm thông tin vận đơn
            $shipment = $model->findByTrackingCode($code);

            if ($shipment) {

                // Lấy lịch sử vận chuyển
                $history = $model->getTrackingHistory(
                    (int) $shipment['id']
                );

            } else {

                $error = 'Không tìm thấy vận đơn.';
            }
        }
    }
    
    // Hiển thị giao diện tra cứu
    require __DIR__ . '/../views/tracking-result.php';
}
function getTrackingData(PDO $pdo): void
{
    header('Content-Type: application/json; charset=utf-8');
    header('Cache-Control: no-store');

    $code = $_GET['code'] ?? '';

    if (!is_string($code)) {
        $code = '';
    }

    $code = strtoupper(trim($code));

    // Kiểm tra định dạng mã vận đơn
    if (!preg_match(
        '/^KN-\d{8}-[A-F0-9]{8}([A-F0-9]{8})?$/',
        $code
    )) {
        http_response_code(400);

        echo json_encode([
            'error' => 'Mã vận đơn không hợp lệ.'
        ], JSON_UNESCAPED_UNICODE);

        return;
    }

    // Lấy thông tin từ database
    $sql = "SELECT
                s.id,
                s.tracking_code,
                s.status,
                s.created_at,
                s.estimated_delivery_at,
                p1.name AS sender_province,
                p2.name AS recipient_province

            FROM shipments s

            LEFT JOIN provinces p1
                ON s.sender_province_code = p1.code

            LEFT JOIN provinces p2
                ON s.recipient_province_code = p2.code

            WHERE s.tracking_code = ?
            LIMIT 1";

    $stmt = $pdo->prepare($sql);

    $stmt->execute([$code]);

    $shipment = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$shipment) {
        http_response_code(404);

        echo json_encode([
            'error' => 'Không tìm thấy vận đơn.'
        ], JSON_UNESCAPED_UNICODE);

        return;
    }

    // Lấy lịch sử vận chuyển
    $historyStmt = $pdo->prepare(
        "SELECT new_status, created_at
         FROM shipment_status_history
         WHERE shipment_id = ?
         ORDER BY id ASC"
    );

    $historyStmt->execute([(int) $shipment['id']]);

    $history = $historyStmt->fetchAll(PDO::FETCH_ASSOC);

    // Trả dữ liệu cho JavaScript
    echo json_encode([
        'tracking_code' => $shipment['tracking_code'],
        'sender_province' => $shipment['sender_province']
            ?? 'Chưa cập nhật',
        'recipient_province' => $shipment['recipient_province']
            ?? 'Chưa cập nhật',
        'status' => $shipment['status'],
        'created_at' => $shipment['created_at'],
        'estimated_delivery_at' => $shipment['estimated_delivery_at'],
        'history' => $history,
        'simulation' => true
    ], JSON_UNESCAPED_UNICODE);
}