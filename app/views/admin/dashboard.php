
<?php

$adminPageTitle = 'Tổng quan';

$h = static fn($value) =>
    htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');

// Kiểm tra quyền truy cập
if (!in_array(
    $_SESSION['role'] ?? '',
    ['admin', 'superadmin'],
    true
)) {
    http_response_code(403);
    exit('Bạn không có quyền truy cập.');
}

// Sử dụng kết nối database hiện tại
$pdo = $pdo ?? ($GLOBALS['pdo'] ?? null);

$shipmentStats = [
    'total' => 0,
    'pending' => 0,
    'confirmed' => 0,
    'shipping' => 0,
    'delivered' => 0,
    'cancelled' => 0
];

$shipperStats = [
    'total' => 0,
    'internal' => 0,
    'external' => 0,
    'available' => 0,
    'busy' => 0,
    'inactive' => 0
];

$recentShipments = [];
$dashboardError = '';

$statusNames = [
    'pending' => 'Chờ xác nhận',
    'confirmed' => 'Đã xác nhận',
    'picked_up' => 'Đã lấy hàng',
    'in_transit' => 'Đang vận chuyển',
    'out_for_delivery' => 'Đang giao hàng',
    'delivered' => 'Hoàn thành',
    'cancelled' => 'Đã hủy'
];

try {

    if (!($pdo instanceof PDO)) {
        throw new RuntimeException(
            'Chưa nhận được kết nối PDO.'
        );
    }

    // ================================
    // THỐNG KÊ VẬN ĐƠN
    // ================================

    $stmt = $pdo->query(
        "SELECT
            COUNT(*) AS total,

            SUM(status = 'pending')
                AS pending,

            SUM(status = 'confirmed')
                AS confirmed,

            SUM(status IN (
                'picked_up',
                'in_transit',
                'out_for_delivery'
            )) AS shipping,

            SUM(status = 'delivered')
                AS delivered,

            SUM(status = 'cancelled')
                AS cancelled

         FROM shipments"
    );

    $shipmentStats = $stmt->fetch(PDO::FETCH_ASSOC);


    // ================================
    // THỐNG KÊ SHIPPER
    // ================================

    $stmt = $pdo->query(
        "SELECT
            COUNT(*) AS total,

            SUM(shipper_type = 'internal')
                AS internal,

            SUM(shipper_type = 'external')
                AS external,

            SUM(status = 'available')
                AS available,

            SUM(status = 'busy')
                AS busy,

            SUM(status = 'inactive')
                AS inactive

         FROM shippers"
    );

    $shipperStats = $stmt->fetch(PDO::FETCH_ASSOC);


    // ================================
    // VẬN ĐƠN GẦN ĐÂY
    // ================================

    $stmt = $pdo->query(
        "SELECT
            s.tracking_code,
            s.sender_name,
            s.recipient_name,
            s.status,
            s.created_at,

            sh.full_name AS shipper_name

         FROM shipments s

         LEFT JOIN shippers sh
            ON s.shipper_id = sh.id

         ORDER BY s.created_at DESC, s.id DESC

         LIMIT 8"
    );

    $recentShipments = $stmt->fetchAll(
        PDO::FETCH_ASSOC
    );

} catch (Throwable $e) {

    error_log($e->getMessage());

    $dashboardError =
        'Không thể tải đầy đủ dữ liệu thống kê.';
}


// Tỷ lệ giao thành công trên tổng vận đơn
$total = (int)$shipmentStats['total'];

$delivered = (int)$shipmentStats['delivered'];

$deliveryRate = $total > 0
    ? round($delivered / $total * 100, 1)
    : 0;


// NẠP LAYOUT CHUNG
require __DIR__ . '/layouts/start.php';

?>

<!-- TIÊU ĐỀ -->
<div class="kn-page-heading">

    <div>

        <h1>Tổng quan vận hành</h1>

        <p>
            Theo dõi hoạt động vận chuyển
            và điều phối nhân viên KN247.
        </p>

    </div>

    <a href="/kn247/public/index.php?page=shipments&amp;view=create"
       class="kn-btn kn-btn-primary">

        + Tạo vận đơn

    </a>

</div>


<?php if ($dashboardError !== ''): ?>

    <div class="kn-admin-notice error">
        <?= $h($dashboardError) ?>
    </div>

<?php endif; ?>


<!-- THỐNG KÊ VẬN ĐƠN -->
<div class="kn-dashboard-stats">

    <div class="kn-stat-card">

        <div class="kn-stat-icon blue">▣</div>

        <small>Tổng vận đơn</small>

        <strong>
            <?= number_format((int)$shipmentStats['total']) ?>
        </strong>

    </div>

    <div class="kn-stat-card">

        <div class="kn-stat-icon orange">◷</div>

        <small>Chờ xác nhận</small>

        <strong>
            <?= (int)$shipmentStats['pending'] ?>
        </strong>

    </div>

    <div class="kn-stat-card">

        <div class="kn-stat-icon teal">➜</div>

        <small>Đang vận chuyển</small>

        <strong>
            <?= (int)$shipmentStats['shipping'] ?>
        </strong>

    </div>

    <div class="kn-stat-card">

        <div class="kn-stat-icon green">✓</div>

        <small>Hoàn thành</small>

        <strong>
            <?= (int)$shipmentStats['delivered'] ?>
        </strong>

    </div>

</div>


<!-- TÌNH HÌNH HOẠT ĐỘNG -->
<div class="kn-dashboard-grid">

    <!-- TIẾN ĐỘ VẬN ĐƠN -->
    <section class="kn-admin-card">

        <h2>Tình hình vận chuyển</h2>

        <?php

        $progressItems = [
            [
                'label' => 'Chờ xác nhận',
                'count' => (int)$shipmentStats['pending'],
                'color' => '#f59e0b'
            ],
            [
                'label' => 'Đã xác nhận',
                'count' => (int)$shipmentStats['confirmed'],
                'color' => '#2563eb'
            ],
            [
                'label' => 'Đang vận chuyển',
                'count' => (int)$shipmentStats['shipping'],
                'color' => '#0d9488'
            ],
            [
                'label' => 'Hoàn thành',
                'count' => (int)$shipmentStats['delivered'],
                'color' => '#16a34a'
            ],
            [
                'label' => 'Đã hủy',
                'count' => (int)$shipmentStats['cancelled'],
                'color' => '#dc2626'
            ]
        ];

        ?>

        <?php foreach ($progressItems as $item): ?>

            <?php

            $percent = $total > 0
                ? $item['count'] / $total * 100
                : 0;

            ?>

            <div class="kn-dashboard-progress">

                <div class="kn-load-heading">

                    <span>
                        <?= $h($item['label']) ?>
                    </span>

                    <strong>
                        <?= $item['count'] ?> đơn
                    </strong>

                </div>

                <div class="kn-load-track">

                    <div class="kn-load-fill"
                         style="width:<?= $percent ?>%;
                                background:<?= $h($item['color']) ?>">

                    </div>

                </div>

            </div>

        <?php endforeach; ?>

        <div class="kn-dashboard-rate">

            <small>Tỷ lệ đơn đã hoàn thành</small>

            <strong><?= $deliveryRate ?>%</strong>

        </div>

    </section>


    <!-- THỐNG KÊ SHIPPER -->
    <section class="kn-admin-card">

        <h2>Đội ngũ giao nhận</h2>

        <div class="kn-detail-grid">

            <div class="kn-detail-item">

                <small>Tổng shipper</small>

                <strong>
                    <?= (int)$shipperStats['total'] ?>
                </strong>

            </div>

            <div class="kn-detail-item">

                <small>Shipper công ty</small>

                <strong style="color:#2563eb">
                    <?= (int)$shipperStats['internal'] ?>
                </strong>

            </div>

            <div class="kn-detail-item">

                <small>Shipper thuê ngoài</small>

                <strong style="color:#ea580c">
                    <?= (int)$shipperStats['external'] ?>
                </strong>

            </div>

            <div class="kn-detail-item">

                <small>Sẵn sàng</small>

                <strong style="color:#16a34a">
                    <?= (int)$shipperStats['available'] ?>
                </strong>

            </div>

            <div class="kn-detail-item">

                <small>Đang nhận đơn</small>

                <strong style="color:#d97706">
                    <?= (int)$shipperStats['busy'] ?>
                </strong>

            </div>

            <div class="kn-detail-item">

                <small>Tạm ngừng</small>

                <strong style="color:#dc2626">
                    <?= (int)$shipperStats['inactive'] ?>
                </strong>

            </div>

        </div>

        <div class="kn-dashboard-link">

            <a href="/kn247/public/index.php?page=admin-shippers"
               class="kn-btn kn-btn-outline">

                Quản lý shipper →

            </a>

        </div>

    </section>

</div>


<!-- DANH SÁCH VẬN ĐƠN GẦN ĐÂY -->
<section class="kn-admin-card">

    <div class="kn-card-heading">

        <h2>Vận đơn gần đây</h2>

        <a href="/kn247/public/index.php?page=shipments"
           class="kn-btn kn-btn-outline">

            Xem tất cả →

        </a>

    </div>

    <div class="kn-table-wrap">

        <table class="kn-admin-table">

            <thead>

                <tr>
                    <th>Mã vận đơn</th>
                    <th>Người gửi</th>
                    <th>Người nhận</th>
                    <th>Shipper</th>
                    <th>Trạng thái</th>
                    <th>Ngày tạo</th>
                </tr>

            </thead>

            <tbody>

                <?php foreach ($recentShipments as $item): ?>

                    <tr>

                        <td>
                            <strong>
                                <?= $h($item['tracking_code']) ?>
                            </strong>
                        </td>

                        <td>
                            <?= $h($item['sender_name']) ?>
                        </td>

                        <td>
                            <?= $h($item['recipient_name']) ?>
                        </td>

                        <td>
                            <?= $h(
                                $item['shipper_name']
                                ?? 'Chưa phân công'
                            ) ?>
                        </td>

                        <td>

                            <span class="kn-pill <?= $h($item['status']) ?>">

                                <?= $h(
                                    $statusNames[$item['status']]
                                    ?? $item['status']
                                ) ?>

                            </span>

                        </td>

                        <td>
                            <?= $h(date(
                                'd/m/Y H:i',
                                strtotime($item['created_at'])
                            )) ?>
                        </td>

                    </tr>

                <?php endforeach; ?>


                <?php if (empty($recentShipments)): ?>

                    <tr>
                        <td colspan="6"
                            style="text-align:center;padding:30px;color:#64748b">

                            Chưa có dữ liệu vận đơn.

                        </td>
                    </tr>

                <?php endif; ?>

            </tbody>

        </table>

    </div>

</section>

<?php require __DIR__ . '/layouts/end.php'; ?>
