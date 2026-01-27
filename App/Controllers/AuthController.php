<?php
namespace App\Controllers;

use App\Core\Controller;
use App\Core\Session;

class AuthController extends Controller {
    private $userModel;

    public function __construct() {
        $this->userModel = $this->model('User');
    }

    public function login() {
        if (Session::get('user_id')) {
            $this->redirect('/');
        }
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $username = trim($_POST['username'] ?? '');
            $password = $_POST['password'] ?? '';
            
            $error = [];
            if(empty($username) || empty($password)){
                $error[]= "All Fields required";
            }
            if(strlen($username) < 4 || strlen($password) < 8){
                $error[]= "username should be more than 4, and password more than 8.";
            }
            if (!preg_match('/^[a-zA-Z0-9_]+$/', $username)) {
                $error[]= "username should only contain letters, numbers, and underscores.";
            }

            if($error){
                $this->view('Auth/login', ['error' => $error]);
                return;
            }

            $user = $this->userModel->validateLogin($username, $password);
            
            if ($user) {
                Session::set('user_id', $user->id);
                Session::set('username', $user->username);
                $this->redirect('/');
            } else {
                $error[]= "Invalid credentials, Check username and password.";
                $this->view('Auth/login', ['error' => $error]);
            }
        } else {
            $this->view('Auth/login');
        }
    }

    public function register() {
        if (Session::get('user_id')) {
            $this->redirect('/');
        }
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            // Get data
            $username = $_POST['username'] ?? '';
            $password = $_POST['password'] ?? '';
            $email = $_POST['email'] ?? '';
            $fullName = $_POST['full_name'] ?? '';

            $error = [];
            // 1. Check required fields
            if(empty($username) || empty($password) || empty($email) || empty($fullName)){
                $error[]= "All fields are required";
            }

            // 2. Check username length
            if (strlen($username) < 4) {
                $error[]= "Username must be at least 4 characters";
            }

            // 3. Check password length
            if (strlen($password) < 8) {
                $error[]= "Password must be at least 8 characters";
            }

            // 4. Check full name length
            if (strlen($fullName) < 4) {
                $error[]= "Full name must be at least 4 characters";
            }

            // 5. Check username format (letters, numbers, underscore only)
            if (!preg_match('/^[a-zA-Z0-9_]+$/', $username)) {
                $error[]= "Username can only contain letters, numbers, and underscores";
            }

            // 6. Check email format
            if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                $error[]= "Please enter a valid email address";
            }

            // 7. Check full name format (letters, spaces, hyphens, apostrophes)
            if (!preg_match('/^[a-zA-Z\s\-\'\.]+$/', $fullName)) {
                $error[]= "Full name can only contain letters, spaces, hyphens, apostrophes, and dots";
            }

            // 8. Check password strength (optional but recommended)
            if (!preg_match('/[A-Z]/', $password)) {
                $error[]= "Password must contain at least one uppercase letter";
            }

            if (!preg_match('/[a-z]/', $password)) {
                $error[] = "Password must contain at least one lowercase letter";
            }

            if (!preg_match('/[0-9]/', $password)) {
                $error[]= "Password must contain at least one number";
            }

            // 9. Check username max length
            if (strlen($username) > 20) {
                $error[]= "Username cannot exceed 20 characters";
            }

            // 10. Check email max length
            if (strlen($email) > 100) {
                $error[]= "Email cannot exceed 100 characters";
            }

            // 11. Check full name max length
            if (strlen($fullName) > 50) {
                $error[]= "Full name cannot exceed 50 characters";
            }

            if($error){
                $this->view('Auth/register', ['error' => $error]);
                return;
            }

            // 12. Check for XSS attempts (sanitize input)
            $username = htmlspecialchars(trim($username), ENT_QUOTES, 'UTF-8');
            $email = htmlspecialchars(trim($email), ENT_QUOTES, 'UTF-8');
            $fullName = htmlspecialchars(trim($fullName), ENT_QUOTES, 'UTF-8');

            $data = [
                'username' => $username,
                'password' => $password,
                'email' => $email,
                'full_name' => $fullName
            ];

            if ($this->userModel->create($data)) {
                $this->redirect('/login');
            } else {
                $error[]= "Username or email already taken";
                $this->view('Auth/register', ['error' => $error]);
            }
        } else {
            $this->view('Auth/register');
        }
    }

    public function logout() {
        Session::destroy();
        $this->redirect('/login');
    }
}
?>
