<?php 
use App\Core\Path;
include Path::views("layout.php");
renderHead('Home');
renderSide();
?>

<!--  -->
<div class="space-y-4 md:space-y-6">
    <!-- Mobile Header -->
    <div class="md:hidden flex items-center justify-between px-4 py-3 glass rounded-2xl mb-4">
        <h1 class="text-xl font-bold text-gray-800">Home</h1>
        <img src='/images/hastage-long-Logo.svg' class="w-28">
        <!-- <div class="w-10"></div> -->
    </div>

    <div class="glass rounded-3xl overflow-hidden mb-6">
        <div class="px-6 py-4 border-b border-white/30 flex items-center justify-between">
            <h2 class="text-xl font-bold text-gray-800">Home</h2>
        <div class="flex space-x-2">
            <button class="w-8 h-8 rounded-full hover:bg-white/50 flex items-center justify-center text-gray-500 transition-colors">
                <!-- <i class="fa-solid fa-wand-sparkles"></i> -->
            </button>
        </div>
    </div>

    <!-- Create Post Box -->
    <div class="px-6 py-6">
        <form action="<?php echo Path::url('store_post'); ?>" method="POST" class="flex space-x-4">
            <div class="flex-shrink-0">
                <div class="w-14 h-14 bg-gradient-to-br from-primary-400 to-primary-600 rounded-2xl flex items-center justify-center text-white shadow-lg shadow-primary-500/20">
                    <?php if ($user_profile->profile_image): ?>
                            <img src="<?php echo Path::url($user_profile->profile_image); ?>" class="rounded-2xl w-full h-full object-cover">
                        <?php else: ?>
                            <i class="fa-solid fa-user text-2xl"></i>
                        <?php endif; ?>
                </div>
            </div>
            <div class="flex-1">
                <textarea name="content" placeholder="Say What You Want? Or What You Think?" required 
                    class="w-full text-lg bg-transparent border-none outline-none focus:ring-0 resize-none placeholder-gray-400 py-2 min-h-[100px]" rows="2"></textarea>
                <div class="flex items-center justify-between mt-4 pt-4 border-t border-white/20">
                    <div class="flex space-x-4 text-primary-500 text-lg">
                        <!-- <button type="button" class="hover:text-primary-600 transition-colors"><i class="fa-regular fa-image"></i></button>
                        <button type="button" class="hover:text-primary-600 transition-colors"><i class="fa-solid fa-list-ul"></i></button>
                        <button type="button" class="hover:text-primary-600 transition-colors"><i class="fa-regular fa-face-smile"></i></button>
                        <button type="button" class="hover:text-primary-600 transition-colors"><i class="fa-regular fa-calendar"></i></button> -->
                    </div>
                    <button type="submit" 
                        class="px-8 py-2.5 bg-primary-500 text-white font-bold rounded-2xl hover:bg-primary-600 transition-all duration-300 shadow-lg shadow-primary-500/30 hover:scale-105 active:scale-95">
                        Hashtag it
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>

<!-- Posts Stream -->
<div class="space-y-4">
    <?php if (empty($posts)): ?>
        <div class="glass rounded-3xl p-12 text-center text-gray-500">
            <div class="text-5xl mb-4 text-gray-300">
                <i class="fa-solid fa-hashtag"></i>
            </div>
            <p class="text-xl font-medium">No posts yet. Be the first to share something!</p>
        </div>
    <?php else: ?>
        <?php foreach ($posts as $post): ?>
            <div class="glass rounded-3xl p-6 hover:bg-white/60 transition-all duration-300 group cursor-pointer border border-transparent hover:border-white/50">
                <div class="flex space-x-4">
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
                            <!-- <button class="flex items-center space-x-2 hover:text-primary-500 transition-colors group/btn">
                                <div class="p-2 rounded-xl group-hover/btn:bg-primary-50">
                                    <i class="fa-regular fa-comment"></i>
                                </div>
                                <span class="text-sm font-medium">24</span>
                            </button> -->
                            <!-- <button class="flex items-center space-x-2 hover:text-green-500 transition-colors group/btn">
                                <div class="p-2 rounded-xl group-hover/btn:bg-green-50">
                                    <i class="fa-solid fa-retweet"></i>
                                </div>
                                <span class="text-sm font-medium">12</span>
                            </button> -->
                            <a href="<?php echo Path::url('like_post?id=' . $post->id); ?>" 
                                class="flex items-center space-x-2 transition-colors group/btn <?php echo $post->liked_by_me ? 'text-rose-500' : 'hover:text-rose-500'; ?>">
                                <div class="p-2 rounded-xl group-hover/btn:bg-rose-50">
                                    <i class="<?php echo $post->liked_by_me ? 'fa-solid' : 'fa-regular'; ?> fa-heart"></i>
                                </div>
                                <span class="text-sm font-medium"><?php echo $post->likes_count; ?></span>
                            </a>
                            <!-- <button class="flex items-center space-x-2 hover:text-primary-500 transition-colors group/btn">
                                <div class="p-2 rounded-xl group-hover/btn:bg-primary-50">
                                    <i class="fa-solid fa-chart-simple"></i>
                                </div>
                                <span class="text-sm font-medium">1.2k</span>
                            </button> -->
                            <!-- <div class="flex space-x-1">
                                <button class="p-2 rounded-xl hover:bg-gray-100 hover:text-gray-600 transition-colors"><i class="fa-regular fa-bookmark"></i></button>
                                <button class="p-2 rounded-xl hover:bg-gray-100 hover:text-gray-600 transition-colors"><i class="fa-solid fa-share-nodes"></i></button>
                            </div> -->
                            <?php if ($post->user_id == $_SESSION['user_id']): ?>
                                <div class="border-t border-white/20 flex justify-end space-x-2">
                                    <button onclick="openEditModal(<?php echo $post->id; ?>, '<?php echo addslashes(htmlspecialchars($post->content)); ?>')" 
                                        class="flex items-center space-x-2 px-4 py-2 rounded-xl text-primary-600 hover:bg-primary-50 transition-colors font-semibold text-sm">
                                        <i class="fa-regular fa-pen-to-square"></i>
                                        <span>Edit</span>
                                    </button>
                                    <button onclick="openDeleteModal(<?php echo $post->id; ?>)" 
                                        class="flex items-center space-x-2 px-4 py-2 rounded-xl text-red-600 hover:bg-red-50 transition-colors font-semibold text-sm">
                                        <i class="fa-regular fa-trash-can"></i>
                                        <span>Delete</span>
                                    </button>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    <?php endif; ?>
</div>

<?php 
renderFoot(); 
?>
