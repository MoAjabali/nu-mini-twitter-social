<?php
namespace App\Controllers;

use App\Core\Controller;
use App\Core\Session;

class ProfileController extends Controller {
    private $userModel;
    private $postModel;
    private $followModel;

    public function __construct() {
        $this->userModel = $this->model('User');
        $this->postModel = $this->model('Post');
        $this->followModel = $this->model('Follow');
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
        
        // Follow data
        $followerCount = $this->followModel->countFollowers($profileId);
        $followingCount = $this->followModel->countFollowings($profileId);
        $isFollowing = false;
        
        if ($profileId != $currentUserId) {
            $isFollowing = $this->followModel->isFollow([
                'following_id' => $profileId,
                'follower_id' => $currentUserId
            ]);
        }
        
        $this->view('profile/profile', [
            'user' => $user, 
            'posts' => $posts,
            'followerCount' => $followerCount,
            'followingCount' => $followingCount,
            'isFollowing' => $isFollowing
        ]);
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

            // validation
            $error = [];
            # Username validation
            if (!is_null($data['username'])) {
                if(strlen($data['username']) < 4)
                    $error[] = "Username must be at least 4 characters";
                if(!preg_match('/^[a-zA-Z0-9_]+$/', $data['username']))
                    $error[] = "Username can only contain letters, numbers, and underscores";
                $data['username'] = htmlspecialchars(trim($data['username']), ENT_QUOTES, 'UTF-8');
            }

            # Email validation
            if (!is_null($data['email'])) {
                if (!filter_var($data['email'], FILTER_VALIDATE_EMAIL)) {
                    $error[] = "Please enter a valid email address";
                }
                $data['email'] = htmlspecialchars(trim($data['email']), ENT_QUOTES, 'UTF-8');
            }

            # full Name validation
            if (!is_null($data["full_name"])) {
                if (strlen($data["full_name"]) < 4) {
                    $error[] = "Full name must be at least 4 characters";
                }
                if (!preg_match('/^[a-zA-Z\s\-\'\.]+$/', $data["full_name"])) {
                    $error[] = "Full name can only contain letters, spaces, hyphens, apostrophes, and dots";
                }
                $data["full_name"] = htmlspecialchars(trim($data["full_name"]), ENT_QUOTES, 'UTF-8');
            }

            # Bio validation
            if(!is_null($data['bio']) && !empty($data['bio'])){
                if (!preg_match('/^[a-zA-Z\s\-\'\.]+$/', $data['bio'])) {
                    $error[] = "bio can only contain letters, spaces, hyphens, apostrophes, and dots";
                }
                $data['bio'] = htmlspecialchars(trim($data['bio']), ENT_QUOTES, 'UTF-8');
            }

            # password validation
            if(!is_null($data['password'])){
                if (strlen($data['password']) < 8) {
                    $error[] = "Password must be at least 8 characters";
                }
                if (!preg_match('/[A-Z]/', $data['password'])) {
                    $error[] = "Password must contain at least one uppercase letter";
                }
                if (!preg_match('/[a-z]/', $data['password'])) {
                    $error[] = "Password must contain at least one lowercase letter";
                }
                if (!preg_match('/[0-9]/', $data['password'])) {
                    $error[] = "Password must contain at least one number";
                }
                if (!$this->userModel->passwordVerify($_POST['old_password'], $currentUserId)) {
                    $error[] = "Old password is incorrect";
                }
            }

            


            // Handle Profile Image Upload
            if (isset($_FILES['profile_image']) && $_FILES['profile_image']['error'] === UPLOAD_ERR_OK) {
                $uploadDir = 'uploads/profiles/';
                if (!is_dir($uploadDir)) {
                    mkdir($uploadDir, 0777, true);
                }
                
                $allowedExtensions = ['jpg', 'jpeg', 'png', 'gif'];
                if (!in_array(strtolower(pathinfo($_FILES['profile_image']['name'], PATHINFO_EXTENSION)), $allowedExtensions)) {
                    $error[] = "Invalid image format. Only " . implode(', ', $allowedExtensions) . " are allowed.";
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

            # Show Errors
            if($error){
                $user = $this->userModel->findById($currentUserId);
                $this->view('profile/edit', ['user' => $user, 'error' => $error]);
                return;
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
