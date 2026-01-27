<?php 
use App\Core\Path;
include Path::views("layout.php");
renderHead('Comments'); 
renderSide();
?>

<div class="glass rounded-3xl overflow-hidden mb-6">
    <div class="px-6 py-4 border-b border-white/30 flex items-center space-x-4">
        <a href="<?php echo Path::url('/'); ?>" class="w-10 h-10 rounded-2xl bg-white/50 hover:bg-white flex items-center justify-center text-gray-600 transition-all duration-300 shadow-sm">
            <i class="fa-solid fa-arrow-left"></i>
        </a>
        <h2 class="text-xl font-bold text-gray-800">Comments</h2>
    </div>
     <div class=" rounded-3xl px-6 pt-6 pb-2 transition-all duration-300 group cursor-pointer border border-transparent ">
        <div class="flex space-x-4 ml-4">
            <div class="flex-shrink-0">
                <div class="w-12 h-12 bg-gray-100 rounded-2xl flex items-center justify-center text-gray-400 group-hover:bg-primary-100 group-hover:text-primary-500 transition-colors">
                    <?php if ($post->profile_image): ?>
                        <img src="<?php echo Path::url($post->profile_image); ?>" class="rounded-2xl w-full h-full object-cover">
                    <?php else: ?>
                        <i class="fa-solid fa-user text-xl"></i>
                    <?php endif; ?>
                </div>
            </div>
            <div class="flex-1">
                <div class="flex items-center justify-between">
                    <div class="flex items-center space-x-2">
                        <a href="<?php echo Path::url('profile?user_id=' . $post->user_id); ?>" class="font-bold text-gray-800 hover:text-primary-600 transition-colors">
                            <?php echo htmlspecialchars($post->username); ?>
                        </a>
                        <span class="text-gray-400 text-sm">@<?php echo htmlspecialchars($post->username); ?></span>
                        <span class="text-gray-300">·</span>
                        <span class="text-gray-400 text-sm"><?php echo date('M d', strtotime($post->created_at)); ?></span>
                    </div>
                    <button class="text-gray-300 hover:text-gray-500"><i class="fa-solid fa-ellipsis"></i></button>
                </div>
                <div class="mt-2 text-gray-700 leading-relaxed text-[16px]">
                    <?php echo nl2br(htmlspecialchars($post->content)); ?>
                </div>
                <div class="mt-4 flex items-center justify-start gap-4 max-w-md text-gray-400">
                    <!-- <a href="<?php echo Path::url('comments?post_id=' . $post->id); ?>" 
                        class="flex items-center space-x-2 transition-colors group/btn hover:text-primary-500">
                        <div class="p-2 rounded-xl group-hover/btn:bg-primary-50">
                            <i class="fa-regular fa-comment"></i>
                        </div>
                        <span class="text-sm font-medium"><?php echo $post->comments_count; ?></span>
                    </a>
                    <a href="<?php echo Path::url('like_post?id=' . $post->id); ?>" 
                        class="flex items-center space-x-2 transition-colors group/btn <?php echo $post->liked_by_me ? 'text-rose-500' : 'hover:text-rose-500'; ?>">
                        <div class="p-2 rounded-xl group-hover/btn:bg-rose-50">
                            <i class="<?php echo $post->liked_by_me ? 'fa-solid' : 'fa-regular'; ?> fa-heart"></i>
                        </div>
                        <span class="text-sm font-medium"><?php echo $post->likes_count; ?></span>
                    </a> -->
                </div>
            </div>
        </div>
    </div>
    <!-- Create Comment Box -->
    <div class="px-6 pt-2 pb-6 border-b border-white/20">
        <form action="<?php echo Path::url('store_comment'); ?>" method="POST" class="flex space-x-4">
            <input type="hidden" name="post_id" value="<?php echo $post->id; ?>">
            <div class="flex-1">
                <textarea name="content" placeholder="Write a comment..." required 
                    class="w-full text-lg bg-white/40 border border-white/30 rounded-2xl focus:outline-none focus:ring-2 focus:ring-primary-500 focus:bg-white transition-all duration-300 p-4 resize-none min-h-[80px]"></textarea>
                <div class="flex justify-end mt-4">
                    <button type="submit" 
                        class="px-6 py-2 bg-primary-500 text-white font-bold rounded-xl hover:bg-primary-600 transition-all duration-300 shadow-lg shadow-primary-500/30">
                        Reply
                    </button>
                </div>
            </div>
        </form>
    </div>

    <!-- Comments List -->
    <div class="divide-y divide-white/20">
        <?php if (empty($comments)): ?>
            <div class="p-12 text-center text-gray-400">
                <p class="text-lg font-medium">No comments yet. Be the first to reply!</p>
            </div>
        <?php else: ?>
            <?php foreach ($comments as $comment): ?>
                <div class="p-6 hover:bg-white/40 transition-all duration-300 group">
                    <div class="flex space-x-4">
                        <div class="flex-shrink-0">
                            <div class="w-10 h-10 bg-gray-100 rounded-xl flex items-center justify-center text-gray-400">
                                <?php if ($comment->profile_image): ?>
                                    <img src="<?php echo Path::url($comment->profile_image); ?>" class="rounded-xl w-full h-full object-cover">
                                <?php else: ?>
                                    <i class="fa-solid fa-user"></i>
                                <?php endif; ?>
                            </div>
                        </div>
                        <div class="flex-1">
                            <div class="flex items-center justify-between">
                                <div class="flex items-center space-x-2">
                                    <span class="font-bold text-gray-800"><?php echo htmlspecialchars($comment->username); ?></span>
                                    <span class="text-gray-400 text-sm"><?php echo date('M d', strtotime($comment->created_at)); ?></span>
                                </div>
                                <?php if ($comment->user_id == $_SESSION['user_id']): ?>
                                    <div class="flex space-x-2 opacity-0 group-hover:opacity-100 transition-opacity">
                                        <button onclick='openEditCommentModal(<?php echo $comment->id; ?>, "<?php echo addslashes(htmlspecialchars($comment->content)); ?>")' 
                                            class="text-primary-500 hover:text-primary-600 transition-colors">
                                            <i class="fa-regular fa-pen-to-square"></i>
                                        </button>
                                        <button onclick="openDeleteCommentModal(<?php echo $comment->id; ?>)" 
                                            class="text-red-500 hover:text-red-600 transition-colors">
                                            <i class="fa-regular fa-trash-can"></i>
                                        </button>
                                    </div>
                                <?php endif; ?>
                            </div>
                            <div class="mt-1 text-gray-700 leading-relaxed">
                                <?php echo nl2br(htmlspecialchars($comment->content)); ?>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>
</div>

<?php 
renderFoot(); 
?>
