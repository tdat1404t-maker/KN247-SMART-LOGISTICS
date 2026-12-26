<?php

$knPage = $_GET['page'] ?? 'dashboard';
$knView = $_GET['view'] ?? 'list';

$knTitle = $adminPageTitle ?? 'Tổng quan';

$knRole = $_SESSION['role'] ?? '';
$knName = $_SESSION['full_name'] ?? 'Quản trị viên';

$knBase = '/kn247/public/index.php';

// Đổi nếu route Tài khoản hiện tại dùng tên khác
$knAccountsPage = 'accounts';

// Xác định trang tài khoản đang mở
$knAccountList = (
    $knPage === 'accounts' &&
    ($_GET['view'] ?? '') === 'list'
);

$knAccountManage = (
    $knPage === 'accounts' &&
    ($_GET['view'] ?? '') !== 'list'
);
$knEscape = static fn($value) =>
    htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');

// Xác định menu đang được chọn
$knShipmentList = (
    $knPage === 'shipments' &&
    $knView !== 'create'
) || in_array($knPage, [
    'admin-shipment-eta',
    'admin-assign-shipper'
], true);

$knShipmentCreate =
    $knPage === 'shipments' &&
    $knView === 'create';

$knShipperList =
    $knPage === 'admin-shippers' &&
    $knView !== 'create';

$knShipperCreate =
    $knPage === 'admin-shippers' &&
    $knView === 'create';

?>

<!DOCTYPE html>
<html lang="vi">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1">

    <title><?= $knEscape($knTitle) ?> | KN247 Admin</title>

    <link rel="preconnect"
          href="https://fonts.googleapis.com">

    <link rel="preconnect"
          href="https://fonts.gstatic.com"
          crossorigin>

    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap"
          rel="stylesheet">

    <link rel="stylesheet"
          href="/kn247/public/css/admin.css">

    <link rel="stylesheet"
      href="/kn247/public/css/admin-layout.css?v=7">

</head>

<body class="kn-admin-body">

<div class="kn-admin-shell">

    <!-- SIDEBAR DÙNG CHUNG -->
    <aside class="kn-admin-sidebar">

        <!-- LOGO -->
        <div class="kn-admin-brand">

            <a href="<?= $knBase ?>?page=dashboard">

                KN<span>247</span>

            </a>

            <small>LOGISTICS ADMIN PORTAL</small>

        </div>

        <!-- MENU -->
        <nav class="kn-admin-menu">

            <div class="kn-admin-menu-label">
                QUẢN TRỊ HỆ THỐNG
            </div>

            <!-- DASHBOARD -->
            <a href="<?= $knBase ?>?page=dashboard"
               class="kn-admin-link <?= $knPage === 'dashboard' ? 'active' : '' ?>">

                <span class="kn-admin-icon">▦</span>

                Tổng quan

            </a>

            <!-- VẬN ĐƠN -->
            <div class="kn-admin-group">

                <div class="kn-admin-group-title">

                    <span class="kn-admin-icon">▣</span>

                    Quản lý vận đơn

                </div>

<div class="kn-admin-submenu">

    <a href="<?= $knBase ?>?page=shipments"
       class="kn-admin-link <?= $knShipmentList ? 'active' : '' ?>">

        Danh sách vận đơn

    </a>

    <a href="<?= $knBase ?>?page=shipments&amp;view=create"
       class="kn-admin-link <?= $knShipmentCreate ? 'active' : '' ?>">

        Tạo vận đơn

    </a>

</div>

            </div>

            <!-- SHIPPER -->
            <div class="kn-admin-group">

                <div class="kn-admin-group-title">

                    <span class="kn-admin-icon">▤</span>

                    Quản lý shipper

                </div>

                <div class="kn-admin-submenu">

                    <a href="<?= $knBase ?>?page=admin-shippers"
                       class="kn-admin-link <?= $knShipperList ? 'active' : '' ?>">

                        Danh sách shipper

                    </a>

                    <a href="<?= $knBase ?>?page=admin-shippers&amp;view=create"
                       class="kn-admin-link <?= $knShipperCreate ? 'active' : '' ?>">

                        Thêm shipper

                    </a>

                </div>

            </div>

          

<!-- TÀI KHOẢN -->

<div class="kn-admin-group">

    <div class="kn-admin-group-title">

        <span class="kn-admin-icon">♙</span>

        Tài khoản

    </div>

    <div class="kn-admin-submenu">

        <a href="<?= $knBase ?>?page=accounts&amp;view=list"
           class="kn-admin-link <?= $knAccountList ? 'active' : '' ?>">

            Danh sách tài khoản

        </a>

        <a href="<?= $knBase ?>?page=accounts"
           class="kn-admin-link <?= $knAccountManage ? 'active' : '' ?>">

            Quản lý tài khoản

        </a>

    </div>

</div>
<?php if ($knRole === 'superadmin'): ?>

    <!-- QUẢN TRỊ NỘI DUNG -->
    <div class="kn-admin-group">

        <div class="kn-admin-group-title">
            <span class="kn-admin-icon">▤</span>
            Quản trị nội dung
        </div>

        <div class="kn-admin-submenu">

            <a href="<?= $knBase ?>?page=admin-content&amp;tab=posts"
               class="kn-admin-link <?= $knPage === 'admin-content'
                   && ($_GET['tab'] ?? 'posts') === 'posts'
                       ? 'active' : '' ?>">

                Tin tức &amp; Bài viết

            </a>

            <a href="<?= $knBase ?>?page=admin-content&amp;tab=media"
               class="kn-admin-link <?= $knPage === 'admin-content'
                   && ($_GET['tab'] ?? '') === 'media'
                       ? 'active' : '' ?>">

                Hình ảnh &amp; Video

            </a>

        </div>

    </div>

<?php endif; ?>
            <!-- CÀI ĐẶT SUPERADMIN -->
            <?php if ($knRole === 'superadmin'): ?>

                <a href="<?= $knBase ?>?page=superadmin-settings"
                   class="kn-admin-link <?= $knPage === 'superadmin-settings' ? 'active' : '' ?>">

                    <span class="kn-admin-icon">⚙</span>

                    Cài đặt hệ thống

                </a>

            <?php endif; ?>

        </nav>

        <!-- PHẦN CUỐI SIDEBAR -->
        <div class="kn-admin-sidebar-bottom">

            <a href="<?= $knBase ?>"
               class="kn-admin-link">

                <span class="kn-admin-icon">⌂</span>

                Về trang chủ

            </a>

            <a href="<?= $knBase ?>?page=logout"
               class="kn-admin-link kn-admin-logout">

                <span class="kn-admin-icon">↪</span>

                Đăng xuất

            </a>

            <small>KN247 Management System</small>

        </div>

    </aside>

    <!-- KHU VỰC NỘI DUNG -->
    <main class="kn-admin-main">

        <!-- HEADER DÙNG CHUNG -->
        <header class="kn-admin-topbar">

            <div class="kn-admin-breadcrumb">

                Quản trị /
                <strong><?= $knEscape($knTitle) ?></strong>

            </div>

            <div class="kn-admin-account">

                <div class="kn-admin-avatar">
                    <?= $knRole === 'superadmin' ? 'S' : 'A' ?>
                </div>

                <div class="kn-admin-account-info">

                    <strong>
                        <?= $knEscape($knName) ?>
                    </strong>

                    <small>
                        <?= $knEscape(strtoupper($knRole)) ?>
                    </small>

                </div>

            </div>

        </header>

        <!-- NỘI DUNG RIÊNG CỦA TỪNG TRANG -->
        <div class="kn-admin-content">
