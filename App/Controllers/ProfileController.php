<?php
namespace App\Controllers;

use App\Core\Controller;
use App\Core\Session;

class ProfileController extends Controller {
    private $userModel;
    private $postModel;

    public function __construct() {
        $this->userModel = $this->model('User');
        $this->postModel = $this->model('Post');
    }

    public function index() {
        if (!Session::get('user_id')) {
            $this->redirect('/login');
        }

        $currentUserId = Session::get('user_id');
        // Default to current user if no ID provided
        $profileId = $_GET['user_id'] ?? $currentUserId;
        
        $user = $this->userModel->findById($profileId);
        if (!$user) {
            $this->redirect('/');
        }

        $posts = $this->postModel->getByUserId($profileId, $currentUserId);
        
        $this->view('profile/profile', ['user' => $user, 'posts' => $posts]);
    }

    }
}
?>
