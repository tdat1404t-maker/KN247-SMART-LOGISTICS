<?php

require_once __DIR__ . '/../models/Shipment.php';

function showMyShipments(PDO $pdo): void
{
    // Lấy ID người đang đăng nhập
    $customerId = (int) (
        $_SESSION['user']['id']
        ?? $_SESSION['user_id']
        ?? 0
    );

    if ($customerId <= 0) {
        http_response_code(401);
        exit('Vui lòng đăng nhập.');
    }

    $model = new ShipmentModel($pdo);

    $shipments = $model->getByCustomerId($customerId);

    require __DIR__ . '/../views/my-shipments.php';
}