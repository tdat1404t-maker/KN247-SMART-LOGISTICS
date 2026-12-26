<?php

session_start();

if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../app/middleware/RoleMiddleware.php';

$page = $_GET['page'] ?? 'home';

switch ($page) {

case 'login':
        require_once __DIR__ . '/../app/controllers/AuthController.php';

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            login($pdo);
        } else {
            require_once __DIR__ . '/../app/views/auth/login.php';
        }
        break;

case 'dashboard':

    requireRoles($pdo, ['superadmin', 'admin']);

    require_once __DIR__ .
        '/../app/controllers/admin/DashboardController.php';

    showDashboard($pdo);

    break;

    requireRoles($pdo, ['superadmin', 'admin']);

    require_once __DIR__ . '/../app/views/admin/dashboard.php';

    break;
    case 'admin-shipment-eta':

    // Chỉ Admin và SuperAdmin được phép truy cập
    if (
        empty($_SESSION['user_id']) ||
        !in_array(
            $_SESSION['role'] ?? '',
            ['admin', 'superadmin'],
            true
        )
    ) {
        http_response_code(403);
        exit('Bạn không có quyền truy cập.');
    }

    require_once __DIR__
        . '/../app/controllers/admin/ShipmentEtaController.php';

    manageShipmentEta($pdo);

    break;
case 'shipments':

    requireRoles($pdo, ['superadmin', 'admin']);

    require_once __DIR__ .
        '/../app/controllers/admin/ShipmentController.php';

    manageShipments($pdo);

    break;
case 'accounts':

    requireRoles($pdo, ['superadmin', 'admin']);

    require_once __DIR__ .
        '/../app/controllers/admin/UserController.php';

    manageAccounts($pdo);

    break;
case 'admin-shippers':

    require_once __DIR__
        . '/../app/controllers/admin/ShipperController.php';

    showAdminShippers($pdo);

    break;
case 'track-shipment':

    require_once __DIR__ . '/../app/controllers/TrackingController.php';

    showPublicShipmentTracking($pdo);

    break;
case 'admin-assign-shipper':

    require_once __DIR__
        . '/../app/controllers/admin/ShipperAssignmentController.php';

    showShipperAssignment($pdo);

    break;
case 'logout':
        $_SESSION = [];
        session_destroy();

        header('Location: index.php?page=login');
        exit;
case 'register':

    require_once __DIR__ . '/../app/controllers/AuthController.php';

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        registerAccount($pdo);
    } else {
        require_once __DIR__ . '/../app/views/auth/register.php';
    }

    break;
case 'account':

    requireRoles($pdo, ['superadmin', 'admin', 'user']);

    require_once __DIR__ . '/../app/views/account.php';

    break;
    case 'dashboard':

    requireRoles($pdo, ['superadmin', 'admin']);

    require_once __DIR__ .
        '/../app/controllers/admin/DashboardController.php';

    showDashboard($pdo);

    break;

case 'create-shipment':

    requireRoles($pdo, ['user']);

    require_once __DIR__ . '/../app/controllers/CustomerShipmentController.php';

    createCustomerShipment($pdo);

    break;
    case 'admin-content':

    require_once __DIR__
        . '/../app/controllers/admin/ContentController.php';

    showAdminContent($pdo);

    break;
case 'kn247-news':

    require_once __DIR__
        . '/../app/controllers/PublicNewsController.php';

    showPublicKn247News($pdo);

    break;
case 'superadmin-settings':

    requireRoles($pdo, ['superadmin']);

    require_once __DIR__ . '/../app/views/admin/settings.php';

    break;

    default:
        require_once __DIR__ . '/../app/views/home.php';
        break;
        case 'my-shipments':

    requireRoles($pdo, ['user']);

    require_once __DIR__ . '/../app/controllers/MyShipmentController.php';

    showMyShipments($pdo);

    break;
case 'tracking-data':

    require_once __DIR__ . '/../app/controllers/TrackingController.php';

    getTrackingData($pdo);

    break;
}