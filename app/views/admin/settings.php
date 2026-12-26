
<?php

// Chỉ SuperAdmin được mở trang.
if (
    empty($_SESSION['user_id']) ||
    ($_SESSION['role'] ?? '') !== 'superadmin'
) {
    http_response_code(403);
    exit('Bạn không có quyền truy cập.');
}

$adminPageTitle = 'Cài đặt hệ thống';

require __DIR__ . '/layouts/start.php';

?>

<!-- TIÊU ĐỀ -->
<div class="kn-page-heading">

    <div>
        <h1>Cài đặt hệ thống</h1>

        <p>
            Quản lý các thành phần vận hành
            của KN247 Logistics.
        </p>
    </div>

    <a href="/kn247/public/index.php?page=dashboard"
       class="kn-btn kn-btn-outline">
        ← Tổng quan
    </a>

</div>

<!-- THÔNG TIN HỆ THỐNG -->
<section class="kn-admin-card">

    <h2>Thông tin hệ thống</h2>

    <div class="kn-detail-grid">

        <div class="kn-detail-item">
            <small>Tên hệ thống</small>
            <strong>KN247 Logistics</strong>
        </div>

        <div class="kn-detail-item">
            <small>Khu vực quản trị</small>
            <strong>Admin Portal</strong>
        </div>

        <div class="kn-detail-item">
            <small>Quyền hiện tại</small>
            <strong>SuperAdmin</strong>
        </div>

        <div class="kn-detail-item">
            <small>Môi trường hiện tại</small>
            <strong>
                <?= htmlspecialchars(
                    $_SERVER['HTTP_HOST'] ?? 'Chưa xác định',
                    ENT_QUOTES,
                    'UTF-8'
                ) ?>
            </strong>
        </div>

    </div>

</section>

<!-- CÁC KHU VỰC QUẢN LÝ -->
<div class="kn-settings-grid">

    <section class="kn-admin-card">

        <h2>Quản lý tài khoản</h2>

        <p>
            Tạo tài khoản mới, khóa hoặc mở khóa
            và phân quyền người dùng.
        </p>

        <a href="/kn247/public/index.php?page=accounts"
           class="kn-btn kn-btn-primary">

            Quản lý tài khoản

        </a>

    </section>

    <section class="kn-admin-card">

        <h2>Quản lý shipper</h2>

        <p>
            Theo dõi nhân viên công ty,
            shipper thuê ngoài và trạng thái làm việc.
        </p>

        <a href="/kn247/public/index.php?page=admin-shippers"
           class="kn-btn kn-btn-primary">

            Danh sách shipper

        </a>

    </section>

    <section class="kn-admin-card">

        <h2>Quản lý vận đơn</h2>

        <p>
            Theo dõi vận chuyển, phân công shipper
            và quản lý thời gian giao dự kiến.
        </p>

        <a href="/kn247/public/index.php?page=shipments"
           class="kn-btn kn-btn-primary">

            Danh sách vận đơn

        </a>

    </section>

</div>

<?php require __DIR__ . '/layouts/end.php'; ?>
