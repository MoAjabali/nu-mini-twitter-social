<?php
// App/Database/set_database.php

/**
 * سكربت تهيئة قاعدة البيانات
 * يقوم بإنشاء قاعدة البيانات والجداول المطلوبة بناءً على الإعدادات
 */

// تحميل ملف الإعدادات
$dbConfig = require __DIR__ . '/../../config/database.php';

$host = $dbConfig['host'];
$dbName = $dbConfig['database'];
$username = $dbConfig['username'];
$password = $dbConfig['password'];
$charset = $dbConfig['charset'] ?? 'utf8mb4';

try {
    // 1. الاتصال بخادم MySQL (بدون تحديد قاعدة بيانات في البداية)
    $pdo = new PDO("mysql:host=$host", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // 2. إنشاء قاعدة البيانات
    echo "Creating database '$dbName'...\n";
    $pdo->exec("CREATE DATABASE IF NOT EXISTS $dbName CHARACTER SET $charset COLLATE {$charset}_unicode_ci");
    echo "Database created successfully.\n";

    // 3. اختيار قاعدة البيانات
    $pdo->exec("USE $dbName");

    // مسح الجداول القديمة لضمان تحديث الهيكل
    echo "Dropping old tables...\n";
    $pdo->exec("SET FOREIGN_KEY_CHECKS = 0");
    $pdo->exec("DROP TABLE IF EXISTS comments");
    $pdo->exec("DROP TABLE IF EXISTS likes");
    $pdo->exec("DROP TABLE IF EXISTS follows");
    $pdo->exec("DROP TABLE IF EXISTS posts");
    $pdo->exec("DROP TABLE IF EXISTS users");
    $pdo->exec("SET FOREIGN_KEY_CHECKS = 1");

    // 4. إنشاء جدول المستخدمين (Users)
    echo "Creating 'users' table...\n";
    $sqlUsers = "CREATE TABLE IF NOT EXISTS users (
        id INT AUTO_INCREMENT PRIMARY KEY,
        username VARCHAR(50) NOT NULL UNIQUE,
        email VARCHAR(100) NOT NULL UNIQUE,
        password VARCHAR(255) NOT NULL,
        full_name VARCHAR(100),
        profile_image VARCHAR(255),
        bio TEXT,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
    )";
    $pdo->exec($sqlUsers);
    echo "Table 'users' created.\n";

    // 5. إنشاء جدول المنشورات (Posts)
    echo "Creating 'posts' table...\n";
    $sqlPosts = "CREATE TABLE IF NOT EXISTS posts (
        id INT AUTO_INCREMENT PRIMARY KEY,
        user_id INT NOT NULL,
        content TEXT NOT NULL,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
        FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
    )";
    $pdo->exec($sqlPosts);
    echo "Table 'posts' created.\n";

    // 6. إنشاء جدول التعليقات (Comments)
    echo "Creating 'comments' table...\n";
    $sqlComments = "CREATE TABLE IF NOT EXISTS comments (
        id INT AUTO_INCREMENT PRIMARY KEY,
        user_id INT NOT NULL,
        post_id INT NOT NULL,
        content TEXT NOT NULL,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
        FOREIGN KEY (post_id) REFERENCES posts(id) ON DELETE CASCADE,
        INDEX idx_post_id (post_id),
        INDEX idx_user_id (user_id),
        INDEX idx_created_at (created_at)
    )";
    $pdo->exec($sqlComments);
    echo "Table 'comments' created.\n";

    // 7. إنشاء جدول الإعجابات (Likes)
    echo "Creating 'likes' table...\n";
    $sqlLikes = "CREATE TABLE IF NOT EXISTS likes (
        user_id INT NOT NULL,
        post_id INT NOT NULL,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        PRIMARY KEY (user_id, post_id),
        FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
        FOREIGN KEY (post_id) REFERENCES posts(id) ON DELETE CASCADE
    )";
    $pdo->exec($sqlLikes);
    echo "Table 'likes' created.\n";

    // 8. إنشاء جدول متابعين (Likes)
    echo "Creating 'follows' table...\n";
    $sqlLikes = "CREATE TABLE IF NOT EXISTS follows (
        follower_id INT NOT NULL,
        following_id  INT NOT NULL,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        PRIMARY KEY (follower_id, following_id ),
        FOREIGN KEY (follower_id) REFERENCES users(id) ON DELETE CASCADE,
        FOREIGN KEY (following_id ) REFERENCES users(id) ON DELETE CASCADE
    )";

    $pdo->exec($sqlLikes);
    echo "Table 'follows' created.\n";

    echo "\n✅ Database setup completed successfully!\n";
    echo "✅ Tables created: users, posts, comments, likes\n";

} catch (PDOException $e) {
    die("❌ DB Setup Error: " . $e->getMessage());
}
?>