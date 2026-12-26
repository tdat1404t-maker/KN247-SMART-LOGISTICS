<?php

require_once __DIR__ . '/../../models/Shipment.php';

function manageShipments(PDO $pdo): void
{
    $successMessage = $_SESSION['shipment_message'] ?? '';

unset($_SESSION['shipment_message']);
    $model = new ShipmentModel($pdo);

    $error = '';
    $successCode = $_SESSION['shipment_success'] ?? '';
    unset($_SESSION['shipment_success']);

    $customers = $model->getCustomers();

    if (
    $_SERVER['REQUEST_METHOD'] === 'POST' &&
    ($_POST['action'] ?? '') === 'create_shipment'
) {

        $token = $_POST['csrf_token'] ?? '';

        if (
            !is_string($token) ||
            empty($_SESSION['csrf_token']) ||
            !hash_equals($_SESSION['csrf_token'], $token)
        ) {
            http_response_code(403);
            exit('Yêu cầu không hợp lệ.');
        }

        try {
            $fields = [
                'sender_name',
                'sender_phone',
                'sender_address',
                'recipient_name',
                'recipient_phone',
                'recipient_address',
                'item_name'
            ];

            $data = [];

            foreach ($fields as $field) {
                $value = $_POST[$field] ?? null;

                if (!is_string($value) || trim($value) === '') {
                    throw new InvalidArgumentException(
                        'Vui lòng nhập đầy đủ thông tin.'
                    );
                }

                $data[$field] = trim($value);
            }

            // Kiểm tra khách hàng
            $rawCustomerId = $_POST['customer_id'] ?? '';

            if (!is_string($rawCustomerId)) {
                throw new InvalidArgumentException('Khách hàng không hợp lệ.');
            }

            $data['customer_id'] = null;

            if ($rawCustomerId !== '') {
                $customerId = filter_var(
                    $rawCustomerId,
                    FILTER_VALIDATE_INT,
                    ['options' => ['min_range' => 1]]
                );

                $validIds = array_map(
                    'intval',
                    array_column($customers, 'id')
                );

                if (
                    $customerId === false ||
                    !in_array($customerId, $validIds, true)
                ) {
                    throw new InvalidArgumentException(
                        'Khách hàng không hợp lệ.'
                    );
                }

                $data['customer_id'] = $customerId;
            }

            // Kiểm tra cân nặng và phí
            $weight = $_POST['weight_kg'] ?? '';
            $fee = $_POST['shipping_fee'] ?? '';

            if (
                !is_string($weight) ||
                !preg_match('/^\d{1,8}(\.\d{1,2})?$/', $weight) ||
                (float) $weight <= 0
            ) {
                throw new InvalidArgumentException(
                    'Cân nặng phải lớn hơn 0.'
                );
            }

            if (
                !is_string($fee) ||
                !preg_match('/^\d{1,12}$/', $fee)
            ) {
                throw new InvalidArgumentException(
                    'Phí vận chuyển không hợp lệ.'
                );
            }

            $data['weight_kg'] = $weight;
            $data['shipping_fee'] = $fee;

            // Lấy ID tài khoản đang đăng nhập
            $actorId = (int) (
                $_SESSION['user']['id']
                ?? $_SESSION['user_id']
                ?? 0
            );

            if ($actorId <= 0) {
                throw new RuntimeException(
                    'Không xác định được tài khoản đăng nhập.'
                );
            }

            $trackingCode = $model->createShipment($data, $actorId);

            $_SESSION['shipment_success'] = $trackingCode;

            header('Location: index.php?page=shipments');
            exit;

        } catch (InvalidArgumentException $e) {
            $error = $e->getMessage();

        } catch (Throwable $e) {
            error_log($e->getMessage());
            $error = 'Không thể tạo vận đơn. Vui lòng thử lại.';
        }
    }

    if (
    $_SERVER['REQUEST_METHOD'] === 'POST' &&
    ($_POST['action'] ?? '') === 'update_status'
) {
    $token = $_POST['csrf_token'] ?? '';

    if (
        !is_string($token) ||
        empty($_SESSION['csrf_token']) ||
        !hash_equals($_SESSION['csrf_token'], $token)
    ) {
        http_response_code(403);
        exit('Yêu cầu không hợp lệ.');
    }

    try {
        $shipmentId = filter_var(
            $_POST['shipment_id'] ?? null,
            FILTER_VALIDATE_INT,
            ['options' => ['min_range' => 1]]
        );

        $newStatus = $_POST['new_status'] ?? '';
        $note = $_POST['note'] ?? '';

        if (
            $shipmentId === false ||
            !is_string($newStatus) ||
            !is_string($note) ||
            strlen($note) > 255
        ) {
            throw new InvalidArgumentException(
                'Dữ liệu cập nhật không hợp lệ.'
            );
        }

        $actorId = (int) (
            $_SESSION['user']['id']
            ?? $_SESSION['user_id']
            ?? 0
        );

        if ($actorId <= 0) {
            throw new RuntimeException(
                'Không xác định được tài khoản.'
            );
        }

        $changed = $model->updateStatus(
    $shipmentId,
    $newStatus,
    $note,
    $actorId
);

if ($changed) {
    $_SESSION['shipment_message'] =
        'Cập nhật trạng thái vận đơn thành công!';
}

        $_SESSION['shipment_message'] =
            'Cập nhật trạng thái thành công!';

      header('Location: index.php?page=shipments');
      exit;

    } catch (InvalidArgumentException $e) {

        $error = $e->getMessage();

    } catch (Throwable $e) {

        error_log($e->getMessage());

        $error = 'Không thể cập nhật vận đơn.';
    }
}

    $shipments = $model->getAll();

    require __DIR__ . '/../../views/admin/shipments.php';
}