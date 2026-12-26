<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Đăng ký | KN247 Logistics</title>

    <link rel="stylesheet" href="/kn247/public/css/login.css">
</head>

<body class="auth-page">

    <!-- Dùng chung hình nền trang Login -->
    <img
        src="/kn247/public/images/login-bg.jpg"
        class="auth-images"
        alt=""
    >

    <div class="auth-overlay"></div>

    <main class="auth-layout">

        <section class="auth-card">

            <div class="auth-header">
                <a href="/kn247/public/" class="auth-logo">
                    <span>KN</span>247
                </a>

                <span class="auth-language">Tiếng Việt</span>
            </div>

            <h1>Tạo tài khoản</h1>

            <p class="auth-subtitle">
                Đăng ký để sử dụng dịch vụ KN247.
            </p>

            <?php if (isset($error)): ?>
                <div class="auth-error">
                    <?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?>
                </div>
            <?php endif; ?>

            <form
                action="index.php?page=register"
                method="POST"
                class="auth-form"
            >

                <input
                    type="hidden"
                    name="csrf_token"
                    value="<?= htmlspecialchars($_SESSION['csrf_token'], ENT_QUOTES, 'UTF-8') ?>"
                >

                <label for="full_name">Họ và tên</label>
                <input
                    type="text"
                    id="full_name"
                    name="full_name"
                    maxlength="100"
                    placeholder="Nhập họ và tên"
                    required
                >

                <label for="email">Email</label>
                <input
                    type="email"
                    id="email"
                    name="email"
                    maxlength="150"
                    placeholder="Nhập email"
                    required
                >

                <label for="password">Mật khẩu</label>
                <input
                    type="password"
                    id="password"
                    name="password"
                    minlength="12"
                    maxlength="72"
                    placeholder="Tạo mật khẩu"
                    autocomplete="new-password"
                    required
                >

                <label for="confirm_password">Xác nhận mật khẩu</label>
                <input
                    type="password"
                    id="confirm_password"
                    name="confirm_password"
                    placeholder="Nhập lại mật khẩu"
                    autocomplete="new-password"
                    required
                >

                <button type="submit" class="auth-submit">
                    Đăng ký tài khoản
                </button>

            </form>

            <div class="auth-register">
                Đã có tài khoản?
                <a href="index.php?page=login">
                    Đăng nhập
                </a>
            </div>

        </section>

        <section class="auth-intro">

            <span class="auth-tagline">KN247 LOGISTICS</span>

            <h2>
                Kết nối nhanh chóng,
                <br>
                vận chuyển dễ dàng.
            </h2>

            <p>
                Tạo tài khoản KN247 để theo dõi vận đơn
                và quản lý thông tin giao nhận của bạn.
            </p>

        </section>

    </main>

</body>
</html>