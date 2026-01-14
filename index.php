<?php
// index.php
session_start();
require_once 'autoload.php';

use App\Controllers\AuthController;
use App\Controllers\PostController;
use App\Controllers\ProfileController;

// Simple Router
$route = $_GET['route'] ?? 'home';

switch ($route) {
    case 'login':
        (new AuthController())->login();
        break;
    case 'register':
        (new AuthController())->register();
        break;
    case 'logout':
        (new AuthController())->logout();
        break;
    
    case 'home':
        (new PostController())->index();
        break;
    case 'store_post':
        (new PostController())->store();
        break;
    case 'like_post':
        (new PostController())->like();
        break;
    case 'update_post':
        (new PostController())->update();
        break;
        
    case 'profile':
        (new ProfileController())->index();
        break;
        
    default:
        // 404 or redirect to home
        header('Location: index.php?route=home');
        exit;
}
?>
