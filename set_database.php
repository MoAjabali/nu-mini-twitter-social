<?php
// set_database.php

$host = 'localhost';
$username = 'root';
$password = '';

try {
    // 1. Connect to MySQL server (no DB selected yet)
    $pdo = new PDO("mysql:host=$host", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // 2. Create Database
    echo "Creating database 'nu_social'...\n";
    $pdo->exec("CREATE DATABASE IF NOT EXISTS nu_social CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");
    echo "Database created successfully.\n";

    // 3. Select Database
    $pdo->exec("USE nu_social");

    // 4. Create Users Table
    echo "Creating 'users' table...\n";
    $sqlUsers = "CREATE TABLE IF NOT EXISTS users (
        id INT AUTO_INCREMENT PRIMARY KEY,
        username VARCHAR(50) NOT NULL UNIQUE,
        password VARCHAR(255) NOT NULL,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    )";
    $pdo->exec($sqlUsers);
    echo "Table 'users' created.\n";

    // 5. Create Posts Table
    echo "Creating 'posts' table...\n";
    $sqlPosts = "CREATE TABLE IF NOT EXISTS posts (
        id INT AUTO_INCREMENT PRIMARY KEY,
        user_id INT NOT NULL,
        content TEXT NOT NULL,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
    )";
    $pdo->exec($sqlPosts);
    echo "Table 'posts' created.\n";

    // 6. Create Likes Table (Many-to-Many relationship)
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

    echo "\nDatabase setup completed successfully!\n";

} catch (PDOException $e) {
    die("DB Setup Error: " . $e->getMessage());
}
?>
