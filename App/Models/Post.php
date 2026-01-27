<?php
namespace App\Models;

use App\Database\Connection;
use PDO;

class Post {
    private $db;

    public function __construct() {
        $this->db = Connection::getInstance()->getConnection();
    }

    public function getAll($currentUserId = 0) {
        $sql = "
            SELECT 
                p.id, 
                p.user_id, 
                p.content, 
                p.created_at, 
                u.username,
                u.profile_image,
                (SELECT COUNT(*) FROM likes l WHERE l.post_id = p.id) as likes_count,
                (SELECT COUNT(*) FROM comments c WHERE c.post_id = p.id) as comments_count,
                (SELECT COUNT(*) FROM likes l WHERE l.post_id = p.id AND l.user_id = ?) as liked_by_me
            FROM posts p
            JOIN users u ON p.user_id = u.id
            ORDER BY p.created_at DESC
        ";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$currentUserId]);
        return $stmt->fetchAll();
    }

    public function getByUserId($userId, $currentUserId = 0) {
        $sql = "
            SELECT 
                p.id, 
                p.user_id, 
                p.content, 
                p.created_at, 
                u.username,
                u.profile_image,
                (SELECT COUNT(*) FROM likes l WHERE l.post_id = p.id) as likes_count,
                (SELECT COUNT(*) FROM comments c WHERE c.post_id = p.id) as comments_count,
                (SELECT COUNT(*) FROM likes l WHERE l.post_id = p.id AND l.user_id = ?) as liked_by_me
            FROM posts p
            JOIN users u ON p.user_id = u.id
            WHERE p.user_id = ?
            ORDER BY p.created_at DESC
        ";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$currentUserId, $userId]);
        return $stmt->fetchAll();
    }

    public function create($userId, $content) {
        $stmt = $this->db->prepare("INSERT INTO posts (user_id, content) VALUES (?, ?)");
        return $stmt->execute([$userId, $content]);
    }

    public function update($postId, $userId, $content) {
        // Check ownership
        $stmt = $this->db->prepare("SELECT user_id FROM posts WHERE id = ?");
        $stmt->execute([$postId]);
        $post = $stmt->fetch();

        if (!$post || $post->user_id != $userId) {
            return false;
        }

        $stmt = $this->db->prepare("UPDATE posts SET content = ? WHERE id = ?");
        return $stmt->execute([$content, $postId]);
    }

    public function delete($postId, $userId) {
        // Check ownership
        $stmt = $this->db->prepare("SELECT user_id FROM posts WHERE id = ?");
        $stmt->execute([$postId]);
        $post = $stmt->fetch();

        if (!$post || $post->user_id != $userId) {
            return false;
        }

        $stmt = $this->db->prepare("DELETE FROM posts WHERE id = ?");
        return $stmt->execute([$postId]);
    }

    public function getById($postId) {
        $stmt = $this->db->prepare("
            SELECT 
                p.id, 
                p.user_id, 
                p.content, 
                p.created_at, 
                u.username,
                u.profile_image,
                (SELECT COUNT(*) FROM likes l WHERE l.post_id = p.id) as likes_count,
                (SELECT COUNT(*) FROM comments c WHERE c.post_id = p.id) as comments_count
            FROM posts p
            JOIN users u ON p.user_id = u.id
            WHERE p.id = :post_id 
        ");
        $stmt->execute(["post_id" => $postId]);
        return $stmt->fetch();
    }

    public function toggleLike($userId, $postId) {
        $stmt = $this->db->prepare("SELECT * FROM likes WHERE user_id = ? AND post_id = ?");
        $stmt->execute([$userId, $postId]);
        
        if ($stmt->fetch()) {
            $stmt = $this->db->prepare("DELETE FROM likes WHERE user_id = ? AND post_id = ?");
        } else {
            $stmt = $this->db->prepare("INSERT INTO likes (user_id, post_id) VALUES (?, ?)");
        }
        return $stmt->execute([$userId, $postId]);
    }
}
?>
