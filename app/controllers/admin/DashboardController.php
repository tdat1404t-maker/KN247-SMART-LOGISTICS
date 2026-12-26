<?php

function showDashboard(PDO $pdo): void
{
    // Thống kê tài khoản
    $sql = "SELECT
                COUNT(*) AS total_accounts,
                COALESCE(SUM(role = 'user'), 0) AS total_users,
                COALESCE(SUM(role = 'admin'), 0) AS total_admins,
                COALESCE(SUM(role = 'superadmin'), 0) AS total_superadmins
            FROM users";

    $stmt = $pdo->query($sql);

    $stats = $stmt->fetch(PDO::FETCH_ASSOC);

    // Lấy 6 tài khoản mới nhất
   $sql = "SELECT
            id,
            full_name,
            email,
            role,
            created_at
        FROM users
        WHERE role != 'superadmin'
        ORDER BY created_at ASC, id ASC";

    $stmt = $pdo->query($sql);

    $recentUsers = $stmt->fetchAll(PDO::FETCH_ASSOC);

    // Hiển thị giao diện
    require __DIR__ . '/../../views/admin/dashboard.php';
}               