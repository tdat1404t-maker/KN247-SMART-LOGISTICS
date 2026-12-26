<?php

function requireRoles(PDO $pdo, array $allowedRoles): void
{
    // Chưa đăng nhập
    if (empty($_SESSION['user_id'])) {
        header('Location: index.php?page=login');
        exit;
    }

    // Lấy quyền mới nhất từ database
    $stmt = $pdo->prepare(
        "SELECT role, is_active FROM users WHERE id = :id LIMIT 1"
    );

    $stmt->execute([
        'id' => $_SESSION['user_id']
    ]);

    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    // Tài khoản không tồn tại hoặc đã bị khóa
    if (!$user || (int)$user['is_active'] !== 1) {
        $_SESSION = [];
        session_destroy();

        header('Location: index.php?page=login');
        exit;
    }

    $_SESSION['role'] = $user['role'];

    // Không đủ quyền
    if (!in_array($user['role'], $allowedRoles, true)) {
        http_response_code(403);
        exit('403 - Bạn không có quyền truy cập trang này!');
    }
}