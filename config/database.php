
<?php

// 1. Thông tin kết nối MySQL
$host = "127.0.0.1";
$port = "3306";
$dbname = "kn247_logistics";
$username = "root";
$password = "";

// 2. Thực hiện kết nối
try {

    $pdo = new PDO(
        "mysql:host=$host;port=$port;dbname=$dbname;charset=utf8mb4",
        $username,
        $password
    );

    // 3. Cho PHP thông báo khi truy vấn SQL gặp lỗi
    $pdo->setAttribute(
        PDO::ATTR_ERRMODE,
        PDO::ERRMODE_EXCEPTION
    );

} catch (PDOException $e) {

    // Ghi lỗi chi tiết vào nhật ký PHP
    error_log($e->getMessage());

    die("Không thể kết nối đến cơ sở dữ liệu KN247.");
}
