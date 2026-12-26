<?php

function login(PDO $pdo)
{
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    $sql = "SELECT * FROM users WHERE email = :email LIMIT 1";

    $stmt = $pdo->prepare($sql);
    $stmt->execute(['email' => $email]);

    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    if (
        !$user ||
        (int)$user['is_active'] !== 1 ||
        !password_verify($password, $user['password_hash'])
    ) {
        $error = "Email hoặc mật khẩu không chính xác!";
        require __DIR__ . '/../views/auth/login.php';
        return;
    }

    session_regenerate_id(true);

    $_SESSION['user_id'] = $user['id'];
    $_SESSION['full_name'] = $user['full_name'];
    $_SESSION['role'] = $user['role'];

 if (in_array($user['role'], ['superadmin', 'admin'], true)) {

    header('Location: index.php?page=dashboard');

} else {

    header('Location: index.php');

}

exit;
}

function registerAccount(PDO $pdo)
{
    // Kiểm tra CSRF token
    $token = $_POST['csrf_token'] ?? '';

    if (
        !is_string($token) ||
        !hash_equals($_SESSION['csrf_token'] ?? '', $token)
    ) {
        http_response_code(403);
        exit('Yêu cầu không hợp lệ.');
    }

    // Lấy dữ liệu từ form
    $full_name = trim($_POST['full_name'] ?? '');
    $email = strtolower(trim($_POST['email'] ?? ''));
    $password = $_POST['password'] ?? '';
    $confirm_password = $_POST['confirm_password'] ?? '';

    // Kiểm tra dữ liệu
    if (
        $full_name === '' ||
        strlen($full_name) > 100 ||
        !filter_var($email, FILTER_VALIDATE_EMAIL) ||
        strlen($email) > 150
    ) {
        $error = "Họ tên hoặc email không hợp lệ!";
    }
    elseif (strlen($password) < 12 || strlen($password) > 72) {
        $error = "Mật khẩu phải có từ 12 đến 72 ký tự!";
    }
    elseif ($password !== $confirm_password) {
        $error = "Mật khẩu xác nhận không khớp!";
    }
    else {

        // Kiểm tra email đã tồn tại chưa
        $sql = "SELECT id FROM users WHERE email = :email LIMIT 1";

        $stmt = $pdo->prepare($sql);
        $stmt->execute(['email' => $email]);

        if ($stmt->fetch()) {
            $error = "Email này đã được đăng ký!";
        }
        else {

            $password_hash = password_hash(
                $password,
                PASSWORD_DEFAULT
            );

            // Tài khoản đăng ký luôn có quyền user
            $sql = "INSERT INTO users
                    (full_name, email, password_hash, role)
                    VALUES
                    (:full_name, :email, :password_hash, 'user')";

            try {
                $stmt = $pdo->prepare($sql);

                $stmt->execute([
                    'full_name' => $full_name,
                    'email' => $email,
                    'password_hash' => $password_hash
                ]);

                header('Location: index.php?page=login&registered=1');
                exit;

            } catch (PDOException $e) {

                error_log($e->getMessage());

                $error = "Không thể tạo tài khoản. Vui lòng thử lại!";
            }
        }
    }

    require __DIR__ . '/../views/auth/register.php';
}