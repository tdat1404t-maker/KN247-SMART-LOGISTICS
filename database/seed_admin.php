<?php

// Chỉ cho phép chạy bằng Terminal
if (PHP_SAPI !== 'cli') {
    http_response_code(403);
    exit("Không được truy cập trực tiếp.");
}

// Kết nối database
require_once __DIR__ . '/../config/database.php';

// Nhập thông tin Admin
echo "Ho ten Admin: ";
$full_name = trim(fgets(STDIN));

echo "Email Admin: ";
$email = trim(fgets(STDIN));

echo "Mat khau (toi thieu 12 ky tu): ";
$password = trim(fgets(STDIN));

// Kiểm tra dữ liệu nhập
if (
    $full_name === '' ||
    !filter_var($email, FILTER_VALIDATE_EMAIL) ||
    strlen($password) < 12
) {
    exit("Thong tin khong hop le!\n");
}

// Băm mật khẩu
$password_hash = password_hash($password, PASSWORD_DEFAULT);

// Chuẩn bị câu lệnh SQL
$sql = "INSERT INTO users
        (full_name, email, password_hash, role)
        VALUES
        (:full_name, :email, :password_hash, 'admin')";

$stmt = $pdo->prepare($sql);

try {
    $stmt->execute([
        ':full_name' => $full_name,
        ':email' => $email,
        ':password_hash' => $password_hash
    ]);

    echo "Tao tai khoan Admin thanh cong!\n";

} catch (PDOException $e) {
    error_log($e->getMessage());
    echo "Khong the tao Admin. Hay kiem tra email hoac database.\n";
}