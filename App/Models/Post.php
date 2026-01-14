<?php
namespace App\Models;

use PDO;

class Post {
    public static function getAll($currentUserId = 0) {
        $pdo = Database::connect();
        $sql = "
            SELECT 
                p.id, 
                p.user_id, 
                p.content, 
                p.created_at, 
                u.username,
                (SELECT COUNT(*) FROM likes l WHERE l.post_id = p.id) as likes_count,
                (SELECT COUNT(*) FROM likes l WHERE l.post_id = p.id AND l.user_id = ?) as liked_by_me
            FROM posts p
            JOIN users u ON p.user_id = u.id
            ORDER BY p.created_at DESC
        ";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$currentUserId]);
        return $stmt->fetchAll();
    }

    public static function getByUserId($userId, $currentUserId = 0) {
        $pdo = Database::connect();
        $sql = "
            SELECT 
                p.id, 
                p.user_id, 
                p.content, 
                p.created_at, 
                u.username,
                (SELECT COUNT(*) FROM likes l WHERE l.post_id = p.id) as likes_count,
                (SELECT COUNT(*) FROM likes l WHERE l.post_id = p.id AND l.user_id = ?) as liked_by_me
            FROM posts p
            JOIN users u ON p.user_id = u.id
            WHERE p.user_id = ?
            ORDER BY p.created_at DESC
        ";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$currentUserId, $userId]);
        return $stmt->fetchAll();
    }

    public static function create($userId, $content) {
        $pdo = Database::connect();
        $stmt = $pdo->prepare("INSERT INTO posts (user_id, content) VALUES (?, ?)");
        return $stmt->execute([$userId, $content]);
    }

    public static function update($postId, $userId, $content) {
        $pdo = Database::connect();
        // Check ownership
        $stmt = $pdo->prepare("SELECT user_id FROM posts WHERE id = ?");
        $stmt->execute([$postId]);
        $post = $stmt->fetch();

        if (!$post || $post['user_id'] != $userId) {
            return false;
        }

        $stmt = $pdo->prepare("UPDATE posts SET content = ? WHERE id = ?");
        return $stmt->execute([$content, $postId]);
    }

    public static function toggleLike($userId, $postId) {
        $pdo = Database::connect();
        
        $stmt = $pdo->prepare("SELECT * FROM likes WHERE user_id = ? AND post_id = ?");
        $stmt->execute([$userId, $postId]);
        
        if ($stmt->fetch()) {
            $stmt = $pdo->prepare("DELETE FROM likes WHERE user_id = ? AND post_id = ?");
        } else {
            $stmt = $pdo->prepare("INSERT INTO likes (user_id, post_id) VALUES (?, ?)");
        }
        return $stmt->execute([$userId, $postId]);
    }
}
?>
