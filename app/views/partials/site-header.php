
<?php

// =======================================
// HEADER DÙNG CHUNG CHO WEBSITE KN247
// =======================================

// Đường dẫn gốc của website
$knSiteBase = '/kn247/public/index.php';

// Trang hiện tại
$knCurrentPage = $_GET['page'] ?? '';

if (!is_string($knCurrentPage)) {
    $knCurrentPage = '';
}

// Thông tin đăng nhập
$knIsLoggedIn = !empty($_SESSION['user_id']);

$knUserRole = $_SESSION['role'] ?? 'user';

$knFullName = $_SESSION['full_name'] ?? 'Khách hàng';

// Tên hiển thị trên nút tài khoản
if ($knUserRole === 'superadmin') {

    $knAccountLabel = 'SUPERADMIN';

} elseif ($knUserRole === 'admin') {

    $knAccountLabel = 'ADMIN';

} else {

    $knAccountLabel = 'Xin chào, ' . $knFullName;

}

?>

<!-- ====================================
     KN247 - PUBLIC SITE HEADER
===================================== -->

<header class="kn-site-header">

    <!-- LOGO -->
    <a href="<?= $knSiteBase ?>"
       class="logo"
       aria-label="KN247 - Trang chủ">

        <div class="logo-icon"></div>

        <span>KN247</span>

    </a>


    <!-- THANH ĐIỀU HƯỚNG -->
    <nav class="kn-site-nav"
         aria-label="Điều hướng chính">

        <a href="<?= $knSiteBase ?>#about">
            Về Chúng Tôi
        </a>

        <a href="<?= $knSiteBase ?>#services">
            Dịch Vụ
        </a>

        <a href="<?= $knSiteBase ?>#why">
            Vì Sao Chọn KN247
        </a>

        <a href="<?= $knSiteBase ?>#industries">
            Ngành Nghề
        </a>

        <a href="<?= $knSiteBase ?>#tracking">
            Tra Cứu Vận Đơn
        </a>

        <a href="<?= $knSiteBase ?>?page=kn247-news"
           class="<?= $knCurrentPage === 'kn247-news'
               ? 'kn-nav-active'
               : '' ?>"
           <?= $knCurrentPage === 'kn247-news'
               ? 'aria-current="page"'
               : '' ?>>

            Tin Tức

        </a>

    </nav>


    <!-- TÀI KHOẢN -->
    <?php if ($knIsLoggedIn): ?>

        <details class="kn247-account-menu">

            <summary class="btn-quote kn247-account-trigger">

                <span>
                    <?= htmlspecialchars(
                        (string)$knAccountLabel,
                        ENT_QUOTES,
                        'UTF-8'
                    ) ?>
                </span>

                <span class="kn247-chevron">
                    ▾
                </span>

            </summary>


            <!-- DROPDOWN TÀI KHOẢN -->
            <div class="kn247-account-dropdown">

                <a href="<?= $knSiteBase ?>">
                    🏠 Trang chủ
                </a>

                <a href="<?= $knSiteBase ?>?page=my-shipments">
                    📦 Vận đơn của tôi
                </a>

                <a href="<?= $knSiteBase ?>?page=create-shipment">
                    🚚 Đặt gửi hàng
                </a>


                <?php if (in_array(
                    $knUserRole,
                    ['admin', 'superadmin'],
                    true
                )): ?>

                    <a href="<?= $knSiteBase ?>?page=dashboard">
                        📊 Dashboard
                    </a>

                <?php endif; ?>


                <?php if ($knUserRole === 'superadmin'): ?>

                    <a href="<?= $knSiteBase ?>?page=superadmin-settings">
                        ⚙️ Cài đặt hệ thống
                    </a>

                    <a href="<?= $knSiteBase ?>?page=admin-content&amp;tab=posts">
                        📰 Quản trị nội dung
                    </a>

                <?php endif; ?>


                <div class="kn247-menu-divider"></div>

                <a href="<?= $knSiteBase ?>?page=logout"
                   class="kn247-menu-logout">

                    ↪ Đăng xuất

                </a>

            </div>

        </details>

    <?php else: ?>

        <a href="<?= $knSiteBase ?>?page=login"
           class="btn-quote kn247-account-btn">

            ĐĂNG NHẬP

        </a>

    <?php endif; ?>

</header>
