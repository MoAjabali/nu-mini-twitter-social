<?php
namespace App\Controllers;

use App\Core\Controller;
use App\Core\Session;

class CommentController extends Controller {
    private $commentModel;
    private $postModel;

    public function __construct() {
        $this->commentModel = $this->model('Comment');
        $this->postModel = $this->model('Post');
    }

    public function index() {
        if (!Session::get('user_id')) {
            $this->redirect('/login');
        }

        $postId = $_GET['post_id'] ?? 0;
        if (!$postId) {
            $this->redirect('/');
        }

        // Get post details to show context (optional, but good for UI)
        // For now, just get comments
        $comments = $this->commentModel->getCommentsByPostID(['post_Id' => $postId]);
        $post = $this->postModel->getById($postId);
        // We might want to get the post itself too, but let's stick to the requested view
        $this->view('comment/index', ['comments' => $comments, 'post' => $post]);
    }

    public function store() {
        if (!Session::get('user_id')) {
            $this->redirect('/login');
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $postId = $_POST['post_id'] ?? 0;
            $content = $_POST['content'] ?? '';
            
            if ($postId && trim($content) !== '') {
                $data = [
                    'user_Id' => Session::get('user_id'),
                    'post_Id' => $postId,
                    'content' => htmlspecialchars(trim($content))
                ];
                $this->commentModel->create($data);
            }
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
            $commentId = $_POST['id'] ?? 0;
            $content = $_POST['content'] ?? '';
            
            if ($commentId && trim($content) !== '') {
                $data = [
                    'comment_id' => $commentId,
                    'user_id' => Session::get('user_id'),
                    'content' => htmlspecialchars(trim($content))
                ];
                $this->commentModel->update($data);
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
            $commentId = $_POST['id'] ?? 0;
            if ($commentId) {
                $data = [
                    'comment_id' => $commentId,
                    'user_id' => Session::get('user_id')
                ];
                $this->commentModel->delete($data);
            }
        }
        
        $referer = $_SERVER['HTTP_REFERER'] ?? 'index.php';
        $this->redirect($referer);
    }
}
