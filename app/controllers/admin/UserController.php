<?php

require_once __DIR__ . '/../../models/User.php';

function manageAccounts(PDO $pdo): void
{
    $model = new UserModel($pdo);

    $viewerRole = $_SESSION['role'] ?? 'user';

    $allowedRoles = $viewerRole === 'superadmin'
        ? ['user', 'admin']
        : ['user'];

    $error = '';

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {

        // Kiểm tra CSRF
        $token = $_POST['csrf_token'] ?? '';

        if (
            empty($_SESSION['csrf_token']) ||
            !is_string($token) ||
            !hash_equals($_SESSION['csrf_token'], $token)
        ) {
            http_response_code(403);
            exit('Yêu cầu không hợp lệ.');
        }

        $action = $_POST['action'] ?? 'create';

        // KHÓA / MỞ KHÓA
        if ($action === 'toggle_status') {

            $userId = filter_var(
                $_POST['user_id'] ?? null,
                FILTER_VALIDATE_INT
            );

            if (!$userId) {
                http_response_code(400);
                exit('ID tài khoản không hợp lệ.');
            }

            $success = $model->toggleActive(
                (int)$userId,
                $viewerRole
            );

            if ($success) {
                header('Location: index.php?page=accounts&updated=1');
                exit;
            }

            $error = 'Bạn không có quyền thay đổi tài khoản này!';
        }

        // CẤP / THU HỒI ADMIN
        elseif ($action === 'toggle_role') {

            $userId = filter_var(
                $_POST['user_id'] ?? null,
                FILTER_VALIDATE_INT
            );

            if (!$userId) {
                http_response_code(400);
                exit('ID tài khoản không hợp lệ.');
            }

            $success = $model->toggleRole(
                (int)$userId,
                $viewerRole
            );

            if ($success) {
                header('Location: index.php?page=accounts&updated=1');
                exit;
            }

            $error = 'Bạn không có quyền thay đổi phân quyền!';
        }

        // TẠO TÀI KHOẢN
        elseif ($action === 'create') {

            $fullName = trim((string)($_POST['full_name'] ?? ''));
            $email = strtolower(trim((string)($_POST['email'] ?? '')));
            $password = (string)($_POST['password'] ?? '');
            $targetRole = (string)($_POST['role'] ?? 'user');

            if (!in_array($targetRole, $allowedRoles, true)) {

                http_response_code(403);
                exit('Bạn không có quyền tạo loại tài khoản này.');

            } elseif (
                $fullName === '' ||
                strlen($fullName) > 100 ||
                !filter_var($email, FILTER_VALIDATE_EMAIL) ||
                strlen($email) > 150
            ) {

                $error = 'Họ tên hoặc email không hợp lệ!';

            } elseif (
                strlen($password) < 12 ||
                strlen($password) > 72
            ) {

                $error = 'Mật khẩu phải có từ 12 đến 72 byte!';

            } elseif ($model->emailExists($email)) {

                $error = 'Email đã được sử dụng!';

            } else {

                try {

                    $model->createAccount(
                        $fullName,
                        $email,
                        password_hash($password, PASSWORD_DEFAULT),
                        $targetRole
                    );

                    header('Location: index.php?page=accounts&created=1');
                    exit;

                } catch (PDOException $e) {

                    error_log($e->getMessage());

                    $error = 'Không thể tạo tài khoản!';
                }
            }
        }

        else {
            http_response_code(400);
            exit('Thao tác không hợp lệ.');
        }
    }

    // TÌM KIẾM
    $keyword = trim((string)($_GET['q'] ?? ''));

    if (strlen($keyword) > 100) {
        $keyword = substr($keyword, 0, 100);
    }

    $accounts = $model->getAccounts(
        $viewerRole,
        $keyword
    );

    require __DIR__ . '/../../views/admin/users.php';
}