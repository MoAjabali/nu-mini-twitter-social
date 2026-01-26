<?php
namespace App\Controllers;

use App\Core\Controller;
use App\Core\Session;

class PostController extends Controller {
    private $postModel;
    private $userModel;

    public function __construct() {
        $this->postModel = $this->model('Post');
        $this->userModel = $this->model('User');
    }

    public function index() {
        if (!Session::get('user_id')) {
            $this->redirect('/login');
        }

        $userId = Session::get('user_id');
        $user_profile = $this->userModel->getProfileImg($userId);
        $posts = $this->postModel->getAll($userId);
        $this->view('home', ['posts' => $posts,'user_profile'=>$user_profile]);
    }

    public function store() {
        if (!Session::get('user_id')) {
            $this->redirect('index.php?route=login');
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $content = $_POST['content'] ?? '';
            if (trim($content) !== '') {
                $this->postModel->create(Session::get('user_id'), $content);
            }
        }
        $this->redirect('index.php');
    }

    public function like() {
        if (!Session::get('user_id')) {
            $this->redirect('/login');
        }

        $postId = $_GET['id'] ?? 0;
        if ($postId) {
            $this->postModel->toggleLike(Session::get('user_id'), $postId);
        }
        
        // Redirect back to where they came from
        $referer = $_SERVER['HTTP_REFERER'] ?? 'index.php';
        $this->redirect($referer);
    }

    public function update() {
        if (!Session::get('user_id')) {
            $this->redirect('/login');
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $postId = $_POST['id'] ?? 0;
            $content = $_POST['content'] ?? '';
            
            if ($postId && trim($content) !== '') {
                $this->postModel->update($postId, Session::get('user_id'), $content);
            }
        }
        
        $referer = $_SERVER['HTTP_REFERER'] ?? 'index.php';
        $this->redirect($referer);
    }

    public function delete() {
        if (!Session::get('user_id')) {
            $this->redirect('/login');
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $postId = $_POST['id'] ?? 0;
            if ($postId) {
                $this->postModel->delete($postId, Session::get('user_id'));
            }
        }
        
        $referer = $_SERVER['HTTP_REFERER'] ?? 'index.php';
        $this->redirect($referer);
    }
}
?>
