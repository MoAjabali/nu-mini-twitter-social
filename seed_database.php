<?php
// seed_database.php
require_once 'api/db.php';

try {
    $pdo = getDB();

    echo "Seeding database...\n";

    // 1. Clear existing data
    $pdo->exec("SET FOREIGN_KEY_CHECKS = 0");
    $pdo->exec("TRUNCATE TABLE likes");
    $pdo->exec("TRUNCATE TABLE posts");
    $pdo->exec("TRUNCATE TABLE users");
    $pdo->exec("SET FOREIGN_KEY_CHECKS = 1");

    // 2. Create Users
    $password = password_hash('password123', PASSWORD_DEFAULT);
    
    $stmt = $pdo->prepare("INSERT INTO users (username, password) VALUES (?, ?)");
    $stmt->execute(['ahmed', $password]);
    $uid1 = $pdo->lastInsertId();
    
    $stmt->execute(['sarah', $password]);
    $uid2 = $pdo->lastInsertId();

    $stmt->execute(['mohamed', $password]);
    $uid3 = $pdo->lastInsertId();

    echo "Users created: Ahmed, Sarah, Mohamed (password: password123)\n";

    // 3. Create Posts
    $posts = [
        [$uid1, "Welcome to NuSocial! This is my first post."],
        [$uid1, "PHP is actually pretty cool for simple backends."],
        [$uid2, "Hello everyone! Happy to be here."],
        [$uid3, "Just finished my coding assignment. Time to relax."],
        [$uid2, "Anyone want to grab coffee?"]
    ];

    $stmt = $pdo->prepare("INSERT INTO posts (user_id, content) VALUES (?, ?)");
    foreach ($posts as $post) {
        $stmt->execute($post);
    }
    echo "Sample posts created.\n";

    // 4. Create Likes
    // Ahmed likes Sarah's post
    // Sarah likes Ahmed's first post
    // Mohamed likes everything
    
    // Get post IDs
    $allPosts = $pdo->query("SELECT id FROM posts")->fetchAll(PDO::FETCH_COLUMN);
    
    $stmt = $pdo->prepare("INSERT INTO likes (user_id, post_id) VALUES (?, ?)");
    
    // Random likes
    if (!empty($allPosts)) {
        $stmt->execute([$uid1, $allPosts[2]]); // Ahmed likes Sarah's post
        $stmt->execute([$uid2, $allPosts[0]]); // Sarah likes Ahmed's post
        $stmt->execute([$uid3, $allPosts[0]]); // Mohamed likes Ahmed's post
        $stmt->execute([$uid3, $allPosts[1]]); 
        $stmt->execute([$uid3, $allPosts[2]]);
    }

    echo "Sample likes added.\n";
    echo "Seeding completed!\n";

} catch (Exception $e) {
    die("Seeding Error: " . $e->getMessage());
}
?>