
<?php

// =============================================
// KN247 - BACKGROUND TRANG ĐĂNG NHẬP
// =============================================

// Nền mặc định khi chưa có tài nguyên mới
$loginBgType = 'image';

$loginBgSrc =
    '/kn247/public/images/login-bg.jpg';

$loginBgMime = 'image/jpeg';

// Kết nối PDO đang được dùng trong dự án
$loginMediaPdo = $pdo ?? ($GLOBALS['pdo'] ?? null);

if ($loginMediaPdo instanceof PDO) {

    try {

        // Lấy ảnh/video được cập nhật gần nhất
        $stmt = $loginMediaPdo->query(
            "SELECT
                slot,
                file_path,
                mime_type

             FROM kn247_site_media

             WHERE slot IN (
                 'login_bg_image',
                 'login_bg_video'
             )

             ORDER BY
                 updated_at DESC,
                 CASE
                     WHEN slot = 'login_bg_image'
                     THEN 0
                     ELSE 1
                 END ASC

             LIMIT 1"
        );

        $media = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($media && !empty($media['file_path'])) {

            $loginBgType =
                $media['slot'] === 'login_bg_video'
                    ? 'video'
                    : 'image';

            $loginBgSrc =
                '/kn247/public/'
                . ltrim($media['file_path'], '/');

            $loginBgMime = $media['mime_type'];

        }

    } catch (Throwable $e) {

        error_log(
            'KN247 Login Background: '
            . $e->getMessage()
        );

    }

}

// Chống ký tự HTML không an toàn
$loginBgEscape = static fn($value) =>
    htmlspecialchars(
        (string)$value,
        ENT_QUOTES,
        'UTF-8'
    );

?>


<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Đăng nhập | KN247 Logistics</title>

    <link rel="stylesheet" href="/kn247/public/css/login.css">
</head>

<body class="auth-page">


<?php if ($loginBgType === 'video'): ?>

    <!-- VIDEO NỀN LOGIN -->

    <video
        class="auth-images kn247-login-bg"
        autoplay
        loop
        muted
        playsinline
        preload="metadata">

        <source
            src="<?= $loginBgEscape($loginBgSrc) ?>"
            type="<?= $loginBgEscape($loginBgMime) ?>">

    </video>

<?php else: ?>

    <!-- HÌNH NỀN LOGIN -->

    <img
        class="auth-images kn247-login-bg"
        src="<?= $loginBgEscape($loginBgSrc) ?>"
        alt=""
        aria-hidden="true">

<?php endif; ?>


    <div class="auth-overlay"></div>

    <main class="auth-layout">

        <!-- BÊN TRÁI: FORM ĐĂNG NHẬP -->
        <section class="auth-card">

            <div class="auth-header">

                <a href="/kn247/public/" class="auth-logo">
                    <span>KN</span>247
                </a>

                <span class="auth-language">
                    🌐 Tiếng Việt
                </span>

            </div>

            <h1>Đăng nhập</h1>

            <p class="auth-subtitle">
                Chào mừng bạn quay trở lại với KN247.
            </p>

            <?php if (isset($error)): ?>
                <div class="auth-error">
                    <?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?>
                </div>
            <?php endif; ?>

            <form action="/kn247/public/index.php?page=login"
                  method="POST"
                  class="auth-form">

                <label for="email">Email</label>

                <input
                    type="email"
                    id="email"
                    name="email"
                    placeholder="Nhập email của bạn"
                    autocomplete="username"
                    required
                >

                <label for="password">Mật khẩu</label>

                <div class="password-group">

                    <input
                        type="password"
                        id="password"
                        name="password"
                        placeholder="Nhập mật khẩu"
                        autocomplete="current-password"
                        required
                    >

                    <button
                        type="button"
                        class="toggle-password"
                        aria-label="Hiện mật khẩu">
                        Hiện
                    </button>

                </div>

                <button type="submit" class="auth-submit">
                    Đăng nhập
                </button>

            </form>

            <div class="auth-register">
                Bạn chưa có tài khoản?
                <a href="/kn247/public/index.php?page=register">
                    Đăng ký ngay
                </a>
            </div>

        </section>

        <!-- BÊN PHẢI: GIỚI THIỆU -->
        <section class="auth-intro">

            <span class="auth-tagline">
                KN247 EXPRESS LOGISTICS
            </span>

            <h2>
                Kết nối vận chuyển,
                <br>
                nâng tầm logistics.
            </h2>

            <p>
                Giải pháp chuyển phát nhanh, quản lý vận đơn
                và theo dõi hàng hóa tiện lợi cùng KN247.
            </p>

        </section>

    </main>

    <script src="/kn247/public/js/login.js"></script>

</body>
</html>