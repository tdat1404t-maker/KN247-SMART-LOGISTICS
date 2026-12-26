<h1>Tài khoản KN247</h1>

<p>
    Xin chào,
    <?= htmlspecialchars($_SESSION['full_name'] ?? '', ENT_QUOTES, 'UTF-8') ?>
</p>

<p>Đây là khu vực tài khoản khách hàng.</p>

<a href="index.php?page=logout">Đăng xuất</a>