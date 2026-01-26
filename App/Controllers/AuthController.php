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
            $username = $_POST['username'] ?? '';
            $password = $_POST['password'] ?? '';
            
            $user = $this->userModel->validateLogin($username, $password);
            
            if ($user) {
                Session::set('user_id', $user->id);
                Session::set('username', $user->username);
                $this->redirect('/');
            } else {
                $error = "Invalid credentials";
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
            $username = $_POST['username'] ?? '';
            $password = $_POST['password'] ?? '';
            $email = $_POST['email'] ?? '';
            $fullName = $_POST['full_name'] ?? '';
            
            if (strlen($username) < 3 || strlen($password) < 6) {
                $error = "Username must be 3+ chars, password 6+ chars";
                $this->view('Auth/register', ['error' => $error]);
                return;
            }

            $data = [
                'username' => $username,
                'password' => $password,
                'email' => $email,
                'full_name' => $fullName
            ];

            if ($this->userModel->create($data)) {
                $this->redirect('/login');
            } else {
                $error = "Username or email already taken";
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
