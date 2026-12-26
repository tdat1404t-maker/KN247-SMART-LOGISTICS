
<?php

require_once __DIR__ . '/../../models/Shipment.php';

function manageShipmentEta(PDO $pdo): void
{
    $model = new ShipmentModel($pdo);

    $error = '';
    $shipment = null;

    // Tạo CSRF token nếu chưa tồn tại
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }

    // Nhận mã vận đơn
    $rawCode = $_SERVER['REQUEST_METHOD'] === 'POST'
        ? ($_POST['tracking_code'] ?? '')
        : ($_GET['code'] ?? '');

    $code = is_string($rawCode)
        ? strtoupper(trim($rawCode))
        : '';

    if (!preg_match(
        '/^KN-\d{8}-[A-F0-9]{8}([A-F0-9]{8})?$/',
        $code
    )) {
        $error = 'Vui lòng cung cấp mã vận đơn hợp lệ.';
    } else {
        $shipment = $model->findByTrackingCode($code);

        if (!$shipment) {
            $error = 'Không tìm thấy vận đơn.';
        }
    }

    // Xử lý khi Admin lưu thay đổi
    if (
        $_SERVER['REQUEST_METHOD'] === 'POST' &&
        $shipment &&
        $error === ''
    ) {
        $token = $_POST['csrf_token'] ?? '';

        if (
            !is_string($token) ||
            !hash_equals($_SESSION['csrf_token'], $token)
        ) {
            http_response_code(403);
            exit('Yêu cầu không hợp lệ.');
        }

        $rawEta = $_POST['estimated_delivery_at'] ?? '';

        if (!is_string($rawEta)) {
            $error = 'Ngày giờ không hợp lệ.';
        } else {
            $rawEta = trim($rawEta);
            $eta = null;

            // Cho phép để trống để xóa ETA cũ
            if ($rawEta !== '') {
                $date = DateTimeImmutable::createFromFormat(
                    '!Y-m-d\TH:i',
                    $rawEta
                );

                if (
                    !$date ||
                    $date->format('Y-m-d\TH:i') !== $rawEta
                ) {
                    $error = 'Ngày giờ không đúng định dạng.';
                } else {
                    $eta = $date->format('Y-m-d H:i:s');

                    // ETA không được trước ngày tạo vận đơn
                    if (
                        !empty($shipment['created_at']) &&
                        $eta < $shipment['created_at']
                    ) {
                        $error = 'Ngày giao dự kiến không được trước ngày tạo đơn.';
                    }
                }
            }

            if ($error === '') {
                try {
                    $model->updateEstimatedDeliveryAt(
                        (int) $shipment['id'],
                        $eta
                    );

                    header(
                        'Location: index.php?page=admin-shipment-eta'
                        . '&code=' . rawurlencode($code)
                        . '&saved=1'
                    );
                    exit;

                } catch (Throwable $e) {
                    error_log($e->getMessage());
                    $error = 'Không thể cập nhật thời gian dự kiến.';
                }
            }
        }
    }

    require __DIR__ . '/../../views/admin/shipment-eta.php';
}
