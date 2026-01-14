<?php require_once 'App/Views/layout.php'; renderHeader('Home'); ?>

<header class="feed-header">
    <h2>Home</h2>
</header>

<!-- Create Post Box -->
<div class="create-post-box">
    <form action="index.php?route=store_post" method="POST">
        <div class="input-area">
            <textarea name="content" placeholder="What's happening?" required style="width: 100%; border: none; resize: none; font-size: 20px; outline: none; padding: 10px 0;"></textarea>
        </div>
        <div class="action-area">
            <button type="submit" class="btn-primary">Tweet</button>
        </div>
    </form>
</div>

<!-- Posts Stream -->
<div class="posts-stream">
    <?php if (empty($posts)): ?>
        <div style="padding: 20px; text-align: center; color: #536471;">No posts yet. Be the first to tweet!</div>
    <?php else: ?>
        <?php foreach ($posts as $post): ?>
            <div class="post">
                <div class="post-header">
                    <div class="user-info">
                        <a href="index.php?route=profile&user_id=<?php echo $post['user_id']; ?>" style="color: inherit; text-decoration: none;">
                            <?php echo htmlspecialchars($post['username']); ?>
                        </a>
                        <span class="username">@<?php echo htmlspecialchars($post['username']); ?></span>
                    </div>
                    <div class="post-date"><?php echo date('M d', strtotime($post['created_at'])); ?></div>
                </div>
                <div class="post-content"><?php echo nl2br(htmlspecialchars($post['content'])); ?></div>
                <div class="post-actions">
                    <a href="index.php?route=like_post&id=<?php echo $post['id']; ?>" class="action-btn <?php echo $post['liked_by_me'] ? 'liked' : ''; ?>">
                        <i class="<?php echo $post['liked_by_me'] ? 'fa-solid' : 'fa-regular'; ?> fa-heart"></i> 
                        <span><?php echo $post['likes_count']; ?></span>
                    </a>
                    
                    <?php if ($post['user_id'] == $_SESSION['user_id']): ?>
                        <button onclick="editPost(<?php echo $post['id']; ?>, '<?php echo addslashes(htmlspecialchars($post['content'])); ?>')" class="action-btn edit-btn">
                            <i class="fa-regular fa-pen-to-square"></i> Edit
                        </button>
                    <?php endif; ?>
                </div>
            </div>
        <?php endforeach; ?>
    <?php endif; ?>
</div>

<?php renderFooter(); ?>
