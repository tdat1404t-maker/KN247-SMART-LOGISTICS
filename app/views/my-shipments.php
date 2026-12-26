<?php
$statusLabels = [
    'pending' => 'Chờ xác nhận',
    'confirmed' => 'Đã xác nhận',
    'picked_up' => 'Đã lấy hàng',
    'in_transit' => 'Đang vận chuyển',
    'out_for_delivery' => 'Đang giao hàng',
    'delivered' => 'Đã giao',
    'cancelled' => 'Đã hủy'
];
?>

<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Vận đơn của tôi | KN247</title>

    <link rel="stylesheet"
          href="/kn247/public/css/tracking.css">
</head>


<body>

<main class="tracking-page">

    <div class="tracking-container">

        <a href="/kn247/public/" class="tracking-back">
            ← Trang chủ KN247
        </a>

        <h1>📦 Vận đơn của tôi</h1>
        <?php if (!empty($_SESSION['customer_created_shipment'])): ?>

    <p class="shipment-success">
        ✅ Đã gửi yêu cầu lấy hàng thành công!
        Mã vận đơn:
        <?= htmlspecialchars(
            $_SESSION['customer_created_shipment'],
            ENT_QUOTES,
            'UTF-8'
        ) ?>
    </p>

    <?php unset($_SESSION['customer_created_shipment']); ?>

<?php endif; ?>


        <p>Danh sách vận đơn thuộc tài khoản của bạn.</p>

        <section class="tracking-result">

            <?php if (empty($shipments)): ?>

                <p>Bạn chưa có vận đơn nào.</p>

            <?php else: ?>

                <div class="myship-table-wrap">
                    <table class="myship-table">

                        <thead>
                            <tr>
                                <th>STT</th>
                                <th>Mã vận đơn</th>
                                <th>Trạng thái</th>
                                <th>Ngày tạo</th>
                                <th>Thao tác</th>
                            </tr>
                        </thead>

                        <tbody>

                            <?php foreach ($shipments as $i => $item): ?>

                                <tr>
                                    <td><?= $i + 1 ?></td>

                                    <td>
                                        <?= htmlspecialchars(
                                            $item['tracking_code'],
                                            ENT_QUOTES,
                                            'UTF-8'
                                        ) ?>
                                    </td>

                                    <td>
                                        <?= htmlspecialchars(
                                            $statusLabels[$item['status']]
                                                ?? $item['status'],
                                            ENT_QUOTES,
                                            'UTF-8'
                                        ) ?>
                                    </td>

                                    <td>
                                        <?= htmlspecialchars(
                                            $item['created_at'],
                                            ENT_QUOTES,
                                            'UTF-8'
                                        ) ?>
                                    </td>

                                    <td>
                                        <a href="index.php?page=track-shipment&code=<?= rawurlencode($item['tracking_code']) ?>">
                                            Xem hành trình
                                        </a>
                                    </td>
                                </tr>

                            <?php endforeach; ?>

                        </tbody>

                    </table>
                </div>

            <?php endif; ?>

        </section>

    </div>

</main>

</body>
</html>
