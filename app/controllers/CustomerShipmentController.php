<?php

require_once __DIR__ . '/../models/Shipment.php';

function createCustomerShipment(PDO $pdo): void
{
    $model = new ShipmentModel($pdo);

    $error = '';

    $provinces = $pdo->query(
    "SELECT code, name FROM provinces ORDER BY name"
)->fetchAll(PDO::FETCH_ASSOC);

    $fieldErrors = [];
$old = [];

$inputFields = [
    'sender_name',
    'sender_phone',
    'sender_address',
    'recipient_name',
    'recipient_phone',
    'recipient_address',
    'item_name',
    'weight_kg',
    'sender_province_name',
    'recipient_province_name',
    'pickup_note',
    'delivery_note'
];

foreach ($inputFields as $field) {

    $value = $_POST[$field] ?? '';

    $old[$field] = is_string($value)
        ? trim($value)
        : '';
}

    // Lấy tài khoản đang đăng nhập
    $customerId = (int) (
        $_SESSION['user']['id']
        ?? $_SESSION['user_id']
        ?? 0
    );

    if ($customerId <= 0) {
        http_response_code(401);
        exit('Vui lòng đăng nhập.');
    }

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {

        // Kiểm tra CSRF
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
                'sender_name'       => 100,
                'sender_phone'      => 20,
                'sender_address'    => 255,
                'recipient_name'    => 100,
                'recipient_phone'   => 20,
                'recipient_address' => 255,
                'item_name'         => 150
            ];

            $data = [];

            // Kiểm tra các ô nhập
                foreach ($fields as $field => $maxLength) {

                    $value = $old[$field];

                    if ($value === '') {

                        $fieldErrors[$field] = 'Không được để trống.';

                    } elseif (strlen($value) > $maxLength) {

                        $fieldErrors[$field] = 'Nội dung quá dài.';

                    } else {

                        $data[$field] = $value;
                    }
                }
                // Xử lý ghi chú của khách hàng
foreach (['pickup_note', 'delivery_note'] as $field) {

    $note = $old[$field];

    $length = function_exists('mb_strlen')
        ? mb_strlen($note, 'UTF-8')
        : strlen($note);

    if ($length > 500) {

        $fieldErrors[$field] = 'Ghi chú không được vượt quá 500 ký tự.';

    } else {

        $data[$field] = $note !== '' ? $note : null;
    }
}
// Chuyển danh sách tỉnh thành thành dạng tên => mã
$provinceMap = array_column(
    $provinces,
    'code',
    'name'
);

// Kiểm tra tỉnh thành nơi gửi và nơi nhận
$provinceFields = [
    'sender_province_name' => 'sender_province_code',
    'recipient_province_name' => 'recipient_province_code'
];

foreach ($provinceFields as $inputField => $databaseField) {

    $provinceName = $old[$inputField];

    if (
        $provinceName === '' ||
        !isset($provinceMap[$provinceName])
    ) {

        $fieldErrors[$inputField] =
            'Vui lòng chọn tỉnh/thành phố hợp lệ.';

    } else {

        $data[$databaseField] = $provinceMap[$provinceName];
    }
}


            // Kiểm tra số điện thoại
            foreach (['sender_phone', 'recipient_phone'] as $field) {

                if (
                    !isset($fieldErrors[$field]) &&
                    !preg_match('/^[0-9+().\s-]{9,20}$/', $old[$field])
                ) {
                    $fieldErrors[$field] = 'Số điện thoại không hợp lệ.';
                }
            }

            // Kiểm tra cân nặng
            $weight = $old['weight_kg'];

            if (
                !preg_match('/^\d{1,8}(\.\d{1,2})?$/', $weight) ||
                (float) $weight <= 0
            ) {
                $fieldErrors['weight_kg'] = 'Cân nặng phải lớn hơn 0.';
            }

            // Nếu có lỗi thì không lưu database
            if (!empty($fieldErrors)) {

                throw new InvalidArgumentException(
                    'Vui lòng kiểm tra các ô được đánh dấu đỏ.'
                );
            }

            $data['weight_kg'] = $weight;

            // Lấy ID khách hàng từ session, không lấy từ form
            $data['customer_id'] = $customerId;

            // Phí tạm thời bằng 0, Admin sẽ xác nhận sau
            $data['shipping_fee'] = 0;

            // Tái sử dụng phương thức tạo vận đơn
            $trackingCode = $model->createShipment(
                $data,
                $customerId
            );

            $_SESSION['customer_created_shipment'] = $trackingCode;

            header('Location: index.php?page=my-shipments');
            exit;

        } catch (InvalidArgumentException $e) {

            $error = $e->getMessage();

        } catch (Throwable $e) {

            error_log($e->getMessage());

            $error = 'Không thể tạo yêu cầu. Vui lòng thử lại.';
        }
    }

    require __DIR__ . '/../views/customer/create-shipment.php';
}