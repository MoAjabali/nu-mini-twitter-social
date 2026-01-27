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

    echo "🌱 Seeding database...\n";

    // 1. مسح البيانات الموجودة
    $pdo->exec("SET FOREIGN_KEY_CHECKS = 0");
    $pdo->exec("TRUNCATE TABLE likes");
    $pdo->exec("TRUNCATE TABLE follows");
    $pdo->exec("TRUNCATE TABLE comments");
    $pdo->exec("TRUNCATE TABLE posts");
    $pdo->exec("TRUNCATE TABLE users");
    $pdo->exec("SET FOREIGN_KEY_CHECKS = 1");

    // 2. إنشاء مستخدمين تجريبيين
    $defaultPassword = password_hash('password123', PASSWORD_DEFAULT);
    
    $users = [
        ['ahmed', 'ahmed@example.com', $defaultPassword, 'Ahmed Ali'],
        ['sarah', 'sarah@example.com', $defaultPassword, 'Sarah Ahmed'],
        ['mohamed', 'mohamed@example.com', $defaultPassword, 'Mohamed Hassan'],
        ['nora', 'nora@example.com', $defaultPassword, 'Nora Khalid'],
        ['faisal', 'faisal@example.com', $defaultPassword, 'Faisal Omar']
    ];

    $stmt = $pdo->prepare("INSERT INTO users (username, email, password, full_name) VALUES (?, ?, ?, ?)");
    
    $userIds = [];
    foreach ($users as $user) {
        $stmt->execute($user);
        $userIds[] = $pdo->lastInsertId();
    }

    echo "✅ Users created:\n";
    echo "   - Ahmed (username: ahmed, password: password123)\n";
    echo "   - Sarah (username: sarah, password: password123)\n";
    echo "   - Mohamed (username: mohamed, password: password123)\n";
    echo "   - Nora (username: nora, password: password123)\n";
    echo "   - Faisal (username: faisal, password: password123)\n";

    // 3. إنشاء منشورات تجريبية
    $posts = [
        [$userIds[0], "Welcome to Hashtag it! This is my first post. Excited to be here!"],
        [$userIds[0], "PHP is actually pretty cool for building simple backends. What do you think?"],
        [$userIds[1], "Hello everyone! Happy to join this platform. Let's connect!"],
        [$userIds[2], "Just finished my coding assignment. Time to relax with some coffee"],
        [$userIds[1], "Anyone want to grab coffee downtown this weekend?"],
        [$userIds[3], "Learning Laravel framework. Any tips for beginners?"],
        [$userIds[4], "The weather is amazing today! Perfect for outdoor activities."],
        [$userIds[2], "Just read an interesting article about AI. The future is here!"],
        [$userIds[3], "What's your favorite programming language? Mine is Python"],
        [$userIds[4], "Weekend plans: coding, hiking, and maybe some Netflix."]
    ];

    $stmt = $pdo->prepare("INSERT INTO posts (user_id, content) VALUES (?, ?)");
    $postIds = [];
    foreach ($posts as $post) {
        $stmt->execute($post);
        $postIds[] = $pdo->lastInsertId();
    }
    echo "✅ Created " . count($posts) . " sample posts.\n";

    // 4. إنشاء تعليقات تجريبية
    $comments = [
        // تعليقات على المنشور الأول
        [$userIds[1], $postIds[0], "Welcome Ahmed! Glad to have you here!"],
        [$userIds[2], $postIds[0], "Welcome aboard! Looking forward to your posts."],
        [$userIds[3], $postIds[0], "Hi Ahmed! Nice to meet you."],
        
        // تعليقات على المنشور الثاني (عن PHP)
        [$userIds[1], $postIds[1], "I agree! PHP has improved a lot in recent years."],
        [$userIds[4], $postIds[1], "Especially with Laravel and Symfony frameworks."],
        [$userIds[2], $postIds[1], "PHP 8+ features are really impressive!"],
        [$userIds[3], $postIds[1], "What PHP framework do you recommend for beginners?"],
        
        // تعليقات على المنشور الثالث (Sarah's intro)
        [$userIds[0], $postIds[2], "Welcome Sarah! Let's definitely connect."],
        [$userIds[4], $postIds[2], "Hi Sarah! Welcome to the community!"],
        
        // تعليقات على المنشور الرابع (Mohamed's coding)
        [$userIds[0], $postIds[3], "Great job Mohamed! What was the assignment about?"],
        [$userIds[1], $postIds[3], "Coffee sounds perfect after coding! ☕"],
        [$userIds[4], $postIds[3], "Well done! Taking a break is important."],
        
        // تعليقات على المنشور الخامس (Coffee meetup)
        [$userIds[0], $postIds[4], "I'm in! Saturday works for me."],
        [$userIds[2], $postIds[4], "Count me in! Which coffee shop?"],
        [$userIds[3], $postIds[4], "Sounds fun! What time?"],
        
        // تعليقات على المنشور السادس (Laravel learning)
        [$userIds[0], $postIds[5], "Start with Laravel documentation, it's excellent!"],
        [$userIds[2], $postIds[5], "Check out Laracasts tutorials. They're amazing!"],
        [$userIds[4], $postIds[5], "Build small projects to practice. That helped me a lot."],
        
        // تعليقات على المنشور السابع (الطقس)
        [$userIds[1], $postIds[6], "I agree! Went for a walk this morning."],
        [$userIds[2], $postIds[6], "Perfect weather for a picnic!"],
        
        // تعليقات على المنشور الثامن (AI article)
        [$userIds[3], $postIds[7], "Can you share the link to the article?"],
        [$userIds[0], $postIds[7], "AI is changing everything. Exciting times!"],
        
        // تعليقات على المنشور التاسع (Programming languages)
        [$userIds[1], $postIds[8], "I love JavaScript! Especially with React."],
        [$userIds[2], $postIds[8], "Python is great for data science and AI."],
        [$userIds[4], $postIds[8], "I'm a Java developer, but learning Go now."],
        
        // تعليقات على المنشور العاشر (Weekend plans)
        [$userIds[1], $postIds[9], "Sounds like a perfect weekend!"],
        [$userIds[3], $postIds[9], "Which Netflix series are you watching?"]
    ];

    $stmt = $pdo->prepare("INSERT INTO comments (user_id, post_id, content) VALUES (?, ?, ?)");
    $commentCount = 0;
    foreach ($comments as $comment) {
        $stmt->execute($comment);
        $commentCount++;
    }
    echo "✅ Created " . $commentCount . " sample comments.\n";

    // 5. إضافة إعجابات تجريبية
    $stmt = $pdo->prepare("INSERT INTO likes (user_id, post_id) VALUES (?, ?)");
    
    // إعجابات متنوعة
    $likes = [
        [$userIds[0], $postIds[2]],  // Ahmed likes Sarah's intro
        [$userIds[1], $postIds[0]],  // Sarah likes Ahmed's welcome
        [$userIds[2], $postIds[0]],  // Mohamed likes Ahmed's welcome
        [$userIds[2], $postIds[1]],  // Mohamed likes PHP post
        [$userIds[2], $postIds[2]],  // Mohamed likes Sarah's intro
        [$userIds[3], $postIds[4]],  // Nora likes coffee meetup
        [$userIds[3], $postIds[7]],  // Nora likes AI article
        [$userIds[4], $postIds[3]],  // Faisal likes coding assignment
        [$userIds[4], $postIds[5]],  // Faisal likes Laravel post
        [$userIds[0], $postIds[9]],  // Ahmed likes weekend plans
        [$userIds[1], $postIds[8]],  // Sarah likes programming language post
        [$userIds[4], $postIds[2]],  // Faisal likes Sarah's intro
        [$userIds[3], $postIds[1]],  // Nora likes PHP post
    ];

    foreach ($likes as $like) {
        try {
            $stmt->execute($like);
        } catch (PDOException $e) {
            // تجاهل الأخطاء إذا كانت الإعجابات مكررة
            if ($e->getCode() != 23000) { // ليس خطأ duplicate
                throw $e;
            }
        }
    }
    echo "✅ Created " . count($likes) . " sample likes.\n";

    // 5. إضافة متابعين تجريبي
    $stmt = $pdo->prepare("INSERT INTO follows (follower_id, following_id) VALUES (?, ?)");
    
    // إعجابات متنوعة
    $follow = [
        [$userIds[0], $userIds[2]],  // Ahmed likes Sarah's intro
        [$userIds[1], $userIds[0]],  // Sarah likes Ahmed's welcome
        [$userIds[2], $userIds[0]],  // Mohamed likes Ahmed's welcome
        [$userIds[2], $userIds[3]],  // Mohamed likes PHP post
        [$userIds[2], $userIds[2]],  // Mohamed likes Sarah's intro
        [$userIds[3], $userIds[4]],  // Nora likes coffee meetup
        [$userIds[3], $userIds[2]],  // Nora likes AI article
        [$userIds[4], $userIds[3]],  // Faisal likes coding assignment
        [$userIds[4], $userIds[1]],  // Faisal likes Laravel post
        [$userIds[0], $userIds[4]],  // Ahmed likes weekend plans
        [$userIds[1], $userIds[3]],  // Sarah likes programming language post
        [$userIds[4], $userIds[2]],  // Faisal likes Sarah's intro
        [$userIds[3], $userIds[1]],  // Nora likes PHP post
    ];

    foreach ($likes as $like) {
        try {
            $stmt->execute($like);
        } catch (PDOException $e) {
            // تجاهل الأخطاء إذا كانت المتباعة مكررة
            if ($e->getCode() != 23000) { // ليس خطأ duplicate
                throw $e;
            }
        }
    }
    echo "✅ Created " . count($follow) . " sample follow.\n";

    // 7. عرض ملخص
    echo "\n📊 Database Summary:\n";
    echo "===================\n";
    
    $usersCount = $pdo->query("SELECT COUNT(*) FROM users")->fetchColumn();
    $postsCount = $pdo->query("SELECT COUNT(*) FROM posts")->fetchColumn();
    $commentsCount = $pdo->query("SELECT COUNT(*) FROM comments")->fetchColumn();
    $likesCount = $pdo->query("SELECT COUNT(*) FROM likes")->fetchColumn();
    $followsCount = $pdo->query("SELECT COUNT(*) FROM follows")->fetchColumn();
    
    echo "Users: " . $usersCount . "\n";
    echo "Posts: " . $postsCount . "\n";
    echo "Comments: " . $commentsCount . "\n";
    echo "Likes: " . $likesCount . "\n";
    echo "Follows: " . $followsCount . "\n";
    
    // عرض مثال لتعليقات مع أسماء المستخدمين
    echo "\n📝 Sample Comments with Users:\n";
    echo "===============================\n";
    
    $sampleComments = $pdo->query("
        SELECT c.id, c.content, u.username, u.full_name, p.id as post_id
        FROM comments c
        JOIN users u ON c.user_id = u.id
        JOIN posts p ON c.post_id = p.id
        ORDER BY c.created_at DESC
        LIMIT 5
    ")->fetchAll();
    
    foreach ($sampleComments as $comment) {
        echo "👤 " . $comment->full_name . " (@". $comment->username . ")\n";
        echo "   💬 " . $comment->content . "\n";
        echo "   📌 On post #" . $comment->post_id . "\n";
        echo "   ---\n";
    }

    echo "\n🎉 Seeding completed successfully!\n";
    echo "💡 Login with any user (username/password123)\n";

} catch (Exception $e) {
    die("❌ Seeding Error: " . $e->getMessage());
}
?>