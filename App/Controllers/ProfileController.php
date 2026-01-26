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

    public function edit() {
        if (!Session::get('user_id')) {
            $this->redirect('/login');
        }

        $currentUserId = Session::get('user_id');
        $user = $this->userModel->findById($currentUserId);
        
        if (!$user) {
            $this->redirect('/');
        }
        $this->view('profile/edit', ['user' => $user]);
    }

    public function update() {
        if (!Session::get('user_id')) {
            $this->redirect('/login');
        }

        $currentUserId = Session::get('user_id');
        
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $data = [
                'username' => $_POST['username'] ?? null,
                'email' => $_POST['email'] ?? null,
                'full_name' => $_POST['full_name'] ?? null,
                'bio' => $_POST['bio'] ?? '',
            ];

            // Handle Password if provided
            if (!empty($_POST['password'])) {
                $data['password'] = $_POST['password'];
            } else {
                $data['password'] = null;
            }

            // Handle Profile Image Upload
            if (isset($_FILES['profile_image']) && $_FILES['profile_image']['error'] === UPLOAD_ERR_OK) {
                $uploadDir = 'uploads/profiles/';
                if (!is_dir($uploadDir)) {
                    mkdir($uploadDir, 0777, true);
                }

                $fileExtension = pathinfo($_FILES['profile_image']['name'], PATHINFO_EXTENSION);
                $fileName = 'profile_' . $currentUserId . '_' . time() . '.' . $fileExtension;
                $targetPath = $uploadDir . $fileName;

                if (move_uploaded_file($_FILES['profile_image']['tmp_name'], $targetPath)) {
                    $data['profile_image'] = $targetPath;
                }
            } else {
                $data['profile_image'] = null;
            }


            if ($this->userModel->update($currentUserId, $data)) {
                $this->redirect('/profile');
            } else {
                $user = $this->userModel->findById($currentUserId);
                $this->view('profile/edit', ['user' => $user, 'error' => 'Failed to update profile.']);
            }
        }
    }
}
?>
