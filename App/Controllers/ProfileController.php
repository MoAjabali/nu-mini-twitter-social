<?php
namespace App\Controllers;

use App\Models\Post;
use App\Models\User;

class ProfileController {
    public function index() {
        if (!isset($_SESSION['user_id'])) {
            header('Location: index.php?route=login');
            exit;
        }

        $currentUserId = $_SESSION['user_id'];
        // Default to current user if no ID provided
        $profileId = $_GET['user_id'] ?? $currentUserId;
        
        $user = User::findById($profileId);
        if (!$user) {
            header('Location: index.php');
            exit;
        }

        $posts = Post::getByUserId($profileId, $currentUserId);
        
        require 'App/Views/profile.php';
    }
}
?>
