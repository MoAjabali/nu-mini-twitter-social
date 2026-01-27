<?php 
namespace App\Controllers;

use App\Core\Controller;
use App\Core\Session;

class FollowController extends Controller {
  private $followModel;
  
  public function __construct() {
    $this->followModel = $this->model('Follow');
  }

  public function follow(){
    if (!Session::get('user_id')) {
      $this->redirect('/login');
    }

    $followingId = $_GET['user_id'] ?? 0;
    $followerId = Session::get('user_id');

    if ($followingId && $followingId != $followerId) {
      $this->followModel->follow([
        'following_id' => $followingId,
        'follower_id' => $followerId
      ]);
    }

    $referer = $_SERVER['HTTP_REFERER'] ?? '/';
    $this->redirect($referer);
  }

  public function unFollow(){
    if (!Session::get('user_id')) {
      $this->redirect('/login');
    }

    $followingId = $_GET['user_id'] ?? 0;
    $followerId = Session::get('user_id');

    if ($followingId) {
      $this->followModel->unFollow([
        'following_id' => $followingId,
        'follower_id' => $followerId
      ]);
    }

    $referer = $_SERVER['HTTP_REFERER'] ?? '/';
    $this->redirect($referer);
  }

  public function followers() {
    if (!Session::get('user_id')) {
        $this->redirect('/login');
    }

    $userId = $_GET['user_id'] ?? Session::get('user_id');
    $userModel = $this->model('User');
    $user = $userModel->findById($userId);
    
    $followers = $this->followModel->getFollowers($userId);
    
    $this->view('profile/follow_list', [
        'title' => 'Followers',
        'users' => $followers,
        'profile_user' => $user
    ]);
  }

  public function following() {
    if (!Session::get('user_id')) {
        $this->redirect('/login');
    }

    $userId = $_GET['user_id'] ?? Session::get('user_id');
    $userModel = $this->model('User');
    $user = $userModel->findById($userId);
    
    $following = $this->followModel->getFollowing($userId);
    
    $this->view('profile/follow_list', [
        'title' => 'Following',
        'users' => $following,
        'profile_user' => $user
    ]);
  }
}