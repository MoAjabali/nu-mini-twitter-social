<?php
namespace App\Models;

use App\Database\Connection;
use PDO;

class Follow {
  private $db;

  public function __construct() {
    $this->db = Connection::getInstance()->getConnection();
  }

  public function follow($data){
    $sql = "INSERT INTO follows (following_id, follower_id) VALUES (:following_id, :follower_id)";
    $stmt = $this->db->prepare($sql);
    return $stmt->execute($data);
  }

  public function isFollow($data){
    $sql = "SELECT COUNT(*) as count FROM follows WHERE following_id = :following_id AND follower_id = :follower_id";
    $stmt = $this->db->prepare($sql);
    $stmt->execute($data);
    $result = $stmt->fetch(PDO::FETCH_ASSOC);
    return ($result['count'] ?? 0) > 0;
  } 

  public function unFollow($data){
    $sql = "DELETE FROM follows WHERE following_id = :following_id AND follower_id = :follower_id";
    $stmt = $this->db->prepare($sql);
    return $stmt->execute($data);
  }

  public function getFollowers($userId){
    $sql = "
      SELECT 
        u.id, u.username, u.full_name, u.profile_image, u.bio
      FROM follows f
      JOIN users u ON f.follower_id = u.id
      WHERE f.following_id = :user_id
      ORDER BY f.created_at DESC 
    ";
    $stmt = $this->db->prepare($sql);
    $stmt->execute(['user_id' => $userId]);
    return $stmt->fetchAll();
  }

  public function getFollowing($userId){
    $sql = "
      SELECT 
        u.id, u.username, u.full_name, u.profile_image, u.bio
      FROM follows f
      JOIN users u ON f.following_id = u.id
      WHERE f.follower_id = :user_id
      ORDER BY f.created_at DESC
    ";
    $stmt = $this->db->prepare($sql);
    $stmt->execute(['user_id' => $userId]);
    return $stmt->fetchAll();
  }

  public function countFollowings($userId)
  {
    $sql = "SELECT COUNT(*) as count FROM follows WHERE follower_id = :user_id";
    $stmt = $this->db->prepare($sql);
    $stmt->execute(['user_id' => $userId]);
    $result = $stmt->fetch(PDO::FETCH_ASSOC);
    return (int) ($result['count'] ?? 0);
  }
    
  public function countFollowers($userId)
  {
    $sql = "SELECT COUNT(*) as count FROM follows WHERE following_id = :user_id";
    $stmt = $this->db->prepare($sql);
    $stmt->execute(['user_id' => $userId]);
    $result = $stmt->fetch(PDO::FETCH_ASSOC);
    return (int) ($result['count'] ?? 0);
  }
}