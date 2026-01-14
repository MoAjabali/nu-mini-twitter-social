<?php
namespace App\Controllers;

use App\Models\User;

class AuthController {
    public function login() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $username = $_POST['username'] ?? '';
            $password = $_POST['password'] ?? '';
            
            $user = User::login($username, $password);
            
            if ($user) {
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['username'] = $user['username'];
                header('Location: index.php');
                exit;
            } else {
                $error = "Invalid credentials";
                require 'App/Views/Auth/login.php';
            }
        } else {
            require 'App/Views/Auth/login.php';
        }
    }

    public function register() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $username = $_POST['username'] ?? '';
            $password = $_POST['password'] ?? '';
            
            if (strlen($username) < 3 || strlen($password) < 6) {
                $error = "Username must be 3+ chars, password 6+ chars";
                require 'App/Views/Auth/register.php';
                return;
            }

            if (User::register($username, $password)) {
                header('Location: index.php?route=login');
                exit;
            } else {
                $error = "Username already taken";
                require 'App/Views/Auth/register.php';
            }
        } else {
            require 'App/Views/Auth/register.php';
        }
    }

    public function logout() {
        session_destroy();
        header('Location: index.php?route=login');
        exit;
    }
}
?>
