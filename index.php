<?php
// index.php - Point d'entrée unique

session_start();

// Chargement de la configuration
require_once 'config/database.php';

// Autoloader simple des classes
spl_autoload_register(function ($class) {
    $paths = [
        'controllers/' => '',
        'models/' => '',
    ];
    
    foreach ($paths as $path => $suffix) {
        $file = __DIR__ . '/' . $path . $class . '.php';
        if (file_exists($file)) {
            require_once $file;
            return;
        }
    }
});

// Router simple
$page = $_GET['page'] ?? 'home';
$action = $_GET['action'] ?? '';

try {
    switch ($page) {
        case 'home':
            require_once 'controllers/PageController.php';
            $controller = new PageController($pdo);
            $controller->home();
            break;
            
        case 'login':
            require_once 'controllers/AuthController.php';
            $controller = new AuthController($pdo);
            $controller->login();
            break;
            
        case 'register':
            require_once 'controllers/AuthController.php';
            $controller = new AuthController($pdo);
            $controller->register();
            break;
            
        case 'logout':
            require_once 'controllers/AuthController.php';
            $controller = new AuthController($pdo);
            $controller->logout();
            break;
            
        case 'dashboard':
            require_once 'controllers/DashboardController.php';
            $controller = new DashboardController($pdo);
            $controller->index();
            break;
            
        case 'contacts':
        require_once 'controllers/ContactController.php';
        $controller = new ContactController($pdo);
        
        if ($action === 'add') {
            $controller->add();
        } elseif ($action === 'edit') {
            $controller->edit();
        } elseif ($action === 'delete') {
            $controller->delete($_GET['id'] ?? null);
        } elseif ($action === 'toggle_favori') {
            $controller->toggleFavori();
        } elseif ($action === 'get_details') {
            $controller->getDetails();
        } elseif ($action === 'get_qr_data') { 
            $controller->getQrData();
        } elseif ($action === 'share') {
            $controller->share();
        } elseif ($action === 'export') {
            $controller->export();
        } else {
            $controller->index();
        }
        break;
                
        case 'search':
            require_once 'controllers/SearchController.php';
            $controller = new SearchController($pdo);
            $controller->index();
            break;
            
        case 'profile':
            require_once 'controllers/ProfileController.php';
            $controller = new ProfileController($pdo);
            
            if ($action === 'update') {
                $controller->update();
            } elseif ($action === 'update_password') {
                $controller->updatePassword();
            } elseif ($action === 'update_settings') {
                $controller->updateSettings();
            } elseif ($action === 'delete_account') {
                $controller->deleteAccount();
            } else {
                $controller->index();
            }
            break;
            
        case 'cgu':
            require_once 'controllers/PageController.php';
            $controller = new PageController($pdo);
            $controller->cgu();
            break;
            
        case 'confidentialite':
            require_once 'controllers/PageController.php';
            $controller = new PageController($pdo);
            $controller->confidentialite();
            break;
            
        default:
            require_once 'controllers/PageController.php';
            $controller = new PageController($pdo);
            $controller->home();
    }
} catch (Exception $e) {
    die("Erreur : " . $e->getMessage());
}
?>