<?php

class UserModel
{
public function toggleRole(
    int $userId,
    string $viewerRole
): bool {

    // Chỉ SuperAdmin được thay đổi quyền
    if ($viewerRole !== 'superadmin') {
        return false;
    }

    $sql = "UPDATE users
            SET role = CASE
                WHEN role = 'user' THEN 'admin'
                WHEN role = 'admin' THEN 'user'
            END
            WHERE id = :id
            AND role IN ('user', 'admin')";

    $stmt = $this->pdo->prepare($sql);

    $stmt->execute([
        'id' => $userId
    ]);

    return $stmt->rowCount() === 1;
}

public function toggleActive(
    int $userId,
    string $viewerRole
): bool {

    $condition = $viewerRole === 'superadmin'
        ? "role IN ('admin', 'user')"
        : "role = 'user'";

    $sql = "UPDATE users
            SET is_active = CASE
                WHEN is_active = 1 THEN 0
                ELSE 1
            END
            WHERE id = :id
            AND $condition";

    $stmt = $this->pdo->prepare($sql);

    $stmt->execute([
        'id' => $userId
    ]);

    return $stmt->rowCount() === 1;
}
private $pdo;

    public function __construct(PDO $pdo)
    {
        $this->pdo = $pdo;
    }

    // Lấy danh sách theo quyền người quản lý
public function getAccounts(
    string $viewerRole,
    string $keyword = ''
): array {

    // SuperAdmin xem Admin + User
    // Admin chỉ xem User
    $condition = $viewerRole === 'superadmin'
        ? "role IN ('admin', 'user')"
        : "role = 'user'";

    $sql = "SELECT
                id, full_name, email,
                role, is_active, created_at
            FROM users
            WHERE $condition";

    $params = [];

    if ($keyword !== '') {

        $sql .= " AND (
            full_name LIKE :name
            OR email LIKE :email
        )";

        $params = [
            'name' => '%' . $keyword . '%',
            'email' => '%' . $keyword . '%'
        ];
    }

    $sql .= " ORDER BY created_at ASC, id ASC";

    $stmt = $this->pdo->prepare($sql);
    $stmt->execute($params);

    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

    // Kiểm tra email trùng
    public function emailExists(string $email): bool
    {
        $stmt = $this->pdo->prepare(
            "SELECT id FROM users WHERE email = :email LIMIT 1"
        );

        $stmt->execute(['email' => $email]);

        return (bool)$stmt->fetch();
    }

    // Thêm tài khoản
    public function createAccount(
        string $fullName,
        string $email,
        string $passwordHash,
        string $role
    ): bool {

        $sql = "INSERT INTO users
                (full_name, email, password_hash, role)
                VALUES
                (:full_name, :email, :password_hash, :role)";

        $stmt = $this->pdo->prepare($sql);

        return $stmt->execute([
            'full_name' => $fullName,
            'email' => $email,
            'password_hash' => $passwordHash,
            'role' => $role
        ]);
    }
}