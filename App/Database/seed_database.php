<?php
// App/Database/seed_database.php

/**
 * سكربت تعبئة قاعدة البيانات ببيانات تجريبية
 */

// تحميل ملف الإعدادات
$dbConfig = require __DIR__ . '/../../config/database.php';

$host = $dbConfig['host'];
$dbName = $dbConfig['database'];
$username = $dbConfig['username'];
$password = $dbConfig['password'];
$charset = $dbConfig['charset'] ?? 'utf8mb4';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbName;charset=$charset", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_OBJ);

    echo "Seeding database...\n";

    // 1. مسح البيانات الموجودة
    $pdo->exec("SET FOREIGN_KEY_CHECKS = 0");
    $pdo->exec("TRUNCATE TABLE likes");
    $pdo->exec("TRUNCATE TABLE posts");
    $pdo->exec("TRUNCATE TABLE users");
    $pdo->exec("SET FOREIGN_KEY_CHECKS = 1");

    // 2. إنشاء مستخدمين تجريبيين
    $defaultPassword = password_hash('password123', PASSWORD_DEFAULT);
    
    $users = [
        ['ahmed', 'ahmed@example.com', $defaultPassword, 'Ahmed Ali'],
        ['sarah', 'sarah@example.com', $defaultPassword, 'Sarah Ahmed'],
        ['mohamed', 'mohamed@example.com', $defaultPassword, 'Mohamed Hassan']
    ];

    $stmt = $pdo->prepare("INSERT INTO users (username, email, password, full_name) VALUES (?, ?, ?, ?)");
    
    $userIds = [];
    foreach ($users as $user) {
        $stmt->execute($user);
        $userIds[] = $pdo->lastInsertId();
    }

    echo "Users created: Ahmed, Sarah, Mohamed (password: password123)\n";

    // 3. إنشاء منشورات تجريبية
    $posts = [
        [$userIds[0], "Welcome to NuSocial! This is my first post."],
        [$userIds[0], "PHP is actually pretty cool for simple backends."],
        [$userIds[1], "Hello everyone! Happy to be here."],
        [$userIds[2], "Just finished my coding assignment. Time to relax."],
        [$userIds[1], "Anyone want to grab coffee?"]
    ];

    $stmt = $pdo->prepare("INSERT INTO posts (user_id, content) VALUES (?, ?)");
    foreach ($posts as $post) {
        $stmt->execute($post);
    }
    echo "Sample posts created.\n";

    // 4. إضافة إعجابات تجريبية
    $postIds = $pdo->query("SELECT id FROM posts")->fetchAll(PDO::FETCH_COLUMN);
    
    $stmt = $pdo->prepare("INSERT INTO likes (user_id, post_id) VALUES (?, ?)");
    
    if (!empty($postIds)) {
        $stmt->execute([$userIds[0], $postIds[2]]); // Ahmed likes Sarah's post
        $stmt->execute([$userIds[1], $postIds[0]]); // Sarah likes Ahmed's post
        $stmt->execute([$userIds[2], $postIds[0]]); // Mohamed likes Ahmed's post
        $stmt->execute([$userIds[2], $postIds[1]]); 
        $stmt->execute([$userIds[2], $postIds[2]]);
    }

    echo "Sample likes added.\n";
    echo "Seeding completed successfully!\n";

} catch (Exception $e) {
    die("Seeding Error: " . $e->getMessage());
}
?>