<?php
namespace App\Models;

use App\Database\Connection;
use PDO;

class Comment {
  private $db;

  public function __construct() {
    $this->db = Connection::getInstance()->getConnection();
  }

  public function getCommentsByPostID($data){
    $sql = "
      SELECT 
        c.id,
        c.user_id,
        c.post_id,
        c.content,
        c.created_at,
        u.username,
        u.profile_image
      FROM comments c
      JOIN users u ON c.user_id = u.id
      WHERE c.post_id = :post_Id
      ORDER BY c.created_at DESC
    ";
    $stmt = $this->db->prepare($sql);
    $stmt->execute($data);
    return $stmt->fetchAll();
  }

  public function create($data){
    $sql = "
      INSERT INTO comments (user_id, post_id, content)
      VALUES (:user_Id, :post_Id, :content)
    ";
    $stmt = $this->db->prepare($sql);
    return $stmt->execute($data);
  }

  public function update($data){
    $stmt = $this->db->prepare("SELECT user_id FROM comments WHERE id = :comment_id");
    $stmt->execute(["comment_id" => $data["comment_id"]]);
    $comment = $stmt->fetch();

    if (!$comment || $comment->user_id != $data['user_id']) {
      throw new Exception("you don't have permission", 405);
    }
    

    $sql = "
      UPDATE comments
      SET content = :content
      WHERE id = :comment_id
    ";
    $stmt = $this->db->prepare($sql);
    return $stmt->execute([
      "comment_id" => $data["comment_id"],
      "content" => $data["content"]
    ]);
  }

  public function delete($data){
    // Check ownership
    $stmt = $this->db->prepare("SELECT user_id FROM comments WHERE id = :comment_id");
    $stmt->execute(["comment_id" => $data["comment_id"]]);
    $comment = $stmt->fetch();

    if (!$comment || $comment->user_id != $data['user_id']) {
      throw new Exception("you don't have permission", 405);
    }
    
    $sql = "
      DELETE FROM comments
      WHERE id = :comment_id
    ";
    $stmt = $this->db->prepare($sql);
    return $stmt->execute(["comment_id" => $data["comment_id"]]);
  }

}