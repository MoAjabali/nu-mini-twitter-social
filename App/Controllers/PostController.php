<?php
namespace App\Controllers;

use App\Models\Post;

class PostController {
    public function index() {
        if (!isset($_SESSION['user_id'])) {
            header('Location: index.php?route=login');
            exit;
        }

        $userId = $_SESSION['user_id'];
        $posts = Post::getAll($userId);
        require 'App/Views/home.php';
    }

    public function store() {
        if (!isset($_SESSION['user_id'])) {
            header('Location: index.php?route=login');
            exit;
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $content = $_POST['content'] ?? '';
            if (trim($content) !== '') {
                Post::create($_SESSION['user_id'], $content);
            }
        }
        header('Location: index.php');
        exit;
    }

    public function like() {
        if (!isset($_SESSION['user_id'])) {
            header('Location: index.php?route=login');
            exit;
        }

        $postId = $_GET['id'] ?? 0;
        if ($postId) {
            Post::toggleLike($_SESSION['user_id'], $postId);
        }
        
        // Redirect back to where they came from
        $referer = $_SERVER['HTTP_REFERER'] ?? 'index.php';
        header("Location: $referer");
        exit;
    }

    public function update() {
        if (!isset($_SESSION['user_id'])) {
            header('Location: index.php?route=login');
            exit;
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $postId = $_POST['id'] ?? 0;
            $content = $_POST['content'] ?? '';
            
            if ($postId && trim($content) !== '') {
                Post::update($postId, $_SESSION['user_id'], $content);
            }
        }
        
        $referer = $_SERVER['HTTP_REFERER'] ?? 'index.php';
        header("Location: $referer");
        exit;
    }
}
?>
