<?php 
use App\Core\Path;
include Path::views("layout.php");
renderHead($user->username . ' - Profile'); 
renderSide();
?>

<header class="feed-header">
    <div style="display: flex; align-items: center; gap: 15px;">
        <a href="<?php echo Path::url('/'); ?>" style="color: inherit;"><i class="fa-solid fa-arrow-left"></i></a>
        <div>
            <h2 style="margin: 0;"><?php echo htmlspecialchars($user->username); ?></h2>
            <div style="font-size: 13px; color: #536471;"><?php echo count($posts); ?> Tweets</div>
        </div>
    </div>
</header>

<!-- Profile Info -->
<div style="padding: 20px; border-bottom: 1px solid #eff3f4;">
    <div style="font-size: 24px; font-weight: bold; margin-bottom: 5px;"><?php echo htmlspecialchars($user->username); ?></div>
    <div style="color: #536471;">@<?php echo htmlspecialchars($user->username); ?></div>
    <div style="margin-top: 10px; color: #536471;">
        <i class="fa-regular fa-calendar"></i> Joined <?php echo date('F Y', strtotime($user->created_at)); ?>
    </div>
</div>

<!-- Posts Stream -->
<div class="posts-stream">
    <?php if (empty($posts)): ?>
        <div style="padding: 20px; text-align: center; color: #536471;">No posts yet.</div>
    <?php else: ?>
        <?php foreach ($posts as $post): ?>
            <div class="post">
                <div class="post-header">
                    <div class="user-info">
                        <?php echo htmlspecialchars($post->username); ?>
                        <span class="username">@<?php echo htmlspecialchars($post->username); ?></span>
                    </div>
                    <div class="post-date"><?php echo date('M d', strtotime($post->created_at)); ?></div>
                </div>
                <div class="post-content"><?php echo nl2br(htmlspecialchars($post->content)); ?></div>
                <div class="post-actions">
                    <a href="<?php echo Path::url('like_post?id=' . $post->id); ?>" class="action-btn <?php echo $post->liked_by_me ? 'liked' : ''; ?>">
                        <i class="<?php echo $post->liked_by_me ? 'fa-solid' : 'fa-regular'; ?> fa-heart"></i> 
                        <span><?php echo $post->likes_count; ?></span>
                    </a>
                    
                    <?php if ($post->user_id == $_SESSION['user_id']): ?>
                        <button onclick="editPost(<?php echo $post->id; ?>, '<?php echo addslashes(htmlspecialchars($post->content)); ?>')" class="action-btn edit-btn">
                            <i class="fa-regular fa-pen-to-square"></i> Edit
                        </button>
                    <?php endif; ?>
                </div>
            </div>
        <?php endforeach; ?>
    <?php endif; ?>
</div>

<?php 
renderFoot(); 
?>
