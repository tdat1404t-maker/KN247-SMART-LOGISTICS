<?php

$statusLabels = [
    'pending' => 'Chờ xác nhận',
    'confirmed' => 'Đã xác nhận',
    'picked_up' => 'Đã lấy hàng',
    'in_transit' => 'Đang vận chuyển',
    'out_for_delivery' => 'Đang giao hàng',
    'delivered' => 'Giao hàng thành công',
    'cancelled' => 'Đã hủy'
];

?>

<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Tra cứu vận đơn | KN247</title>

    <link
        rel="stylesheet"
        href="/kn247/public/css/tracking.css"
    >
</head>

<body>

<main class="tracking-page">

    <div class="tracking-container">

        <a href="/kn247/public/" class="tracking-back">
            ← Quay lại trang chủ
        </a>

        <h1>Tra cứu vận đơn KN247</h1>

        <p>Nhập mã vận đơn để kiểm tra hành trình giao hàng.</p>

        <form
            action="/kn247/public/index.php"
            method="GET"
            class="tracking-search"
        >

            <input
                type="hidden"
                name="page"
                value="track-shipment"
            >

            <input
                type="text"
                name="code"
                placeholder="Nhập mã vận đơn"
                value="<?= htmlspecialchars($code, ENT_QUOTES, 'UTF-8') ?>"
                maxlength="32"
                required
            >

            <button type="submit">
                Tra cứu
            </button>

        </form>

        <?php if ($error !== ''): ?>

            <div class="tracking-error">
                <?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?>
            </div>

        <?php endif; ?>

        <?php if ($shipment): ?>

            <section class="tracking-result">

                <h2>Thông tin vận đơn</h2>

                <p>
                    <strong>Mã vận đơn:</strong>

                    <?= htmlspecialchars(
                        $shipment['tracking_code'],
                        ENT_QUOTES,
                        'UTF-8'
                    ) ?>
                </p>

                <p>
                    <strong>Trạng thái:</strong>

                    <span class="tracking-status">
                        <?= htmlspecialchars(
                            $statusLabels[$shipment['status']]
                                ?? $shipment['status'],
                            ENT_QUOTES,
                            'UTF-8'
                        ) ?>
                    </span>
                </p>

                <p>
                    <strong>Ngày tạo:</strong>

                    <?= htmlspecialchars(
                        $shipment['created_at'],
                        ENT_QUOTES,
                        'UTF-8'
                    ) ?>
                </p>
                <!-- THỜI GIAN GIAO HÀNG DỰ KIẾN -->

<div class="tracking-eta">

    <div class="tracking-eta-icon">
        📅
    </div>

    <div class="tracking-eta-content">

        <span>Thời gian giao hàng dự kiến</span>

        <strong>
            <?php if (!empty($shipment['estimated_delivery_at'])): ?>

                <?= date(
                    'd/m/Y H:i',
                    strtotime($shipment['estimated_delivery_at'])
                ) ?>

            <?php else: ?>

                Chưa xác nhận thời gian giao hàng

            <?php endif; ?>
        </strong>

        <small>
            Thời gian có thể thay đổi tùy theo
            tình trạng vận chuyển thực tế.
        </small>

    </div>

</div>

                <h2>Hành trình vận chuyển</h2>

                <div class="tracking-timeline">

                    <?php foreach ($history as $event): ?>

                        <div class="tracking-event">

                            <div class="tracking-dot"></div>

                            <div class="tracking-event-content">

                                <strong>
                                    <?= htmlspecialchars(
                                        $statusLabels[$event['new_status']]
                                            ?? $event['new_status'],
                                        ENT_QUOTES,
                                        'UTF-8'
                                    ) ?>
                                </strong>

                                <p>
                                    <?= htmlspecialchars(
                                        $event['created_at'],
                                        ENT_QUOTES,
                                        'UTF-8'
                                    ) ?>
                                </p>

                            </div>

                        </div>

                    <?php endforeach; ?>

                </div>

            </section>

        <?php endif; ?>

    </div>

</main>

</body>
</html>