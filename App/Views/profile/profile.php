<?php 
use App\Core\Path;
include Path::views("layout.php");
renderHead($user->username . ' - Profile'); 
renderSide();
?>

<div class="glass rounded-3xl overflow-hidden">
    <div class="px-6 py-4 border-b border-white/30 sticky top-0 bg-white/40 backdrop-blur-md z-10 flex items-center space-x-6">
        <a href="<?php echo Path::url('/'); ?>" class="w-10 h-10 rounded-2xl bg-white/50 hover:bg-white flex items-center justify-center text-gray-600 transition-all duration-300 shadow-sm">
            <i class="fa-solid fa-arrow-left"></i>
        </a>
        <div>
            <h2 class="text-xl font-bold text-gray-800"><?php echo htmlspecialchars($user->full_name); ?></h2>
            <div class="text-sm text-gray-500 font-medium"><?php echo count($posts); ?> Posts</div>
        </div>
    </div>

    <!-- Profile Info -->
    <div class="relative">
        <div class="h-32 md:h-48 bg-gradient-to-r from-primary-400 to-primary-600 relative overflow-hidden">
            <div class="absolute inset-0 opacity-20">
                <svg class="w-full h-full" viewBox="0 0 100 100" preserveAspectRatio="none">
                    <path d="M0 100 C 20 0 50 0 100 100 Z" fill="white"></path>
                </svg>
            </div>
        </div>
        <div class="px-4 md:px-6 pb-6">
            <div class="relative flex justify-between items-end -mt-12 md:-mt-16 mb-6">
                <div class="w-24 h-24 md:w-32 md:h-32 bg-white p-1 rounded-[2rem] md:rounded-[2.5rem] shadow-xl">
                    <div class="w-full h-full bg-gray-100 rounded-[1.8rem] md:rounded-[2.2rem] flex items-center justify-center text-gray-400 overflow-hidden">
                        <?php if ($user->profile_image): ?>
                            <img src="<?php echo Path::url($user->profile_image); ?>" class="w-full h-full object-cover">
                        <?php else: ?>
                            <i class="fa-solid fa-user text-6xl"></i>
                        <?php endif; ?>
                    </div>
                </div>
                <?php if ($user->id == $_SESSION['user_id']): ?>
                    <a href="<?php echo Path::url('profile/edit'); ?>" class="px-6 py-2.5 glass border-primary-200 text-primary-600 font-bold rounded-2xl hover:bg-primary-500 hover:text-white transition-all duration-300 shadow-sm">
                        Edit profile
                    </a>
                <?php else: ?>
                    <?php if ($isFollowing): ?>
                        <a href="<?php echo Path::url('unfollow?user_id=' . $user->id); ?>" class="px-6 py-2.5 bg-gray-200 text-gray-700 font-bold rounded-2xl hover:bg-red-500 hover:text-white transition-all duration-300 shadow-sm group">
                            <span class="group-hover:hidden">Following</span>
                            <span class="hidden group-hover:inline">Unfollow</span>
                        </a>
                    <?php else: ?>
                        <a href="<?php echo Path::url('follow?user_id=' . $user->id); ?>" class="px-8 py-2.5 bg-primary-500 text-white font-bold rounded-2xl hover:bg-primary-600 transition-all duration-300 shadow-lg shadow-primary-500/30">
                            Follow
                        </a>
                    <?php endif; ?>
                <?php endif; ?>
            </div>
            
            <div class="space-y-1">
                <h1 class="text-3xl font-bold text-gray-800"><?php echo htmlspecialchars($user->full_name); ?></h1>
                <div class="text-gray-500 font-medium">@<?php echo htmlspecialchars($user->username); ?></div>
            </div>

            <?php if ($user->bio): ?>
                <div class="mt-4 text-gray-700 leading-relaxed font-medium">
                    <?php echo nl2br(htmlspecialchars($user->bio)); ?>
                </div>
            <?php endif; ?>
            
            <div class="mt-6 flex flex-wrap gap-4 text-gray-500 font-medium">
                <div class="flex items-center space-x-2">
                    <i class="fa-regular fa-calendar text-primary-400"></i>
                    <span>Joined <?php echo date('F Y', strtotime($user->created_at)); ?></span>
                </div>
                <div class="flex items-center space-x-2">
                    <i class="fa-solid fa-link text-primary-400"></i>
                    <a href="/profile?user_id=<?=htmlspecialchars($user->id);?>" class="text-primary-500 hover:underline">localhost/profile?user_id=<?php echo htmlspecialchars($user->id); ?></a>
                </div>
            </div>
            
            <div class="mt-6 flex space-x-6">
                <a href="<?php echo Path::url('following?user_id=' . $user->id); ?>" class="hover:bg-white/40 p-2 rounded-xl transition-colors cursor-pointer">
                    <span class="font-bold text-gray-800"><?php echo $followingCount; ?></span> 
                    <span class="text-gray-500">Following</span>
                </a>
                <a href="<?php echo Path::url('followers?user_id=' . $user->id); ?>" class="hover:bg-white/40 p-2 rounded-xl transition-colors cursor-pointer">
                    <span class="font-bold text-gray-800"><?php echo $followerCount; ?></span> 
                    <span class="text-gray-500">Followers</span>
                </a>
            </div>
        </div>
        
        <div class="flex border-b border-white/30 px-2">
            <div class="flex-1 text-center py-4 font-bold text-primary-600 border-b-4 border-primary-500 ">
                Posts
            </div>
            <!-- <div class="flex-1 text-center py-4 text-gray-500 font-semibold hover:bg-white/40 rounded-t-2xl cursor-pointer transition-all duration-300">Replies</div>
            <div class="flex-1 text-center py-4 text-gray-500 font-semibold hover:bg-white/40 rounded-t-2xl cursor-pointer transition-all duration-300">Media</div>
            <div class="flex-1 text-center py-4 text-gray-500 font-semibold hover:bg-white/40 rounded-t-2xl cursor-pointer transition-all duration-300">Likes</div> -->
        </div>
    </div>

    <!-- Posts Stream -->
    <div class="divide-y divide-white/20">
        <?php if (empty($posts)): ?>
            <div class="p-16 text-center text-gray-400">
                <div class="text-6xl mb-4 opacity-20">
                    <i class="fa-solid fa-box-open"></i>
                </div>
                <p class="text-xl font-medium">No posts yet from this user.</p>
            </div>
        <?php else: ?>
            <?php foreach ($posts as $post): ?>
                <div class="p-6 hover:bg-white/40 transition-all duration-300 group cursor-pointer">
                    <div class="flex space-x-4">
                        <div class="flex-shrink-0">
                            <div class="w-12 h-12 bg-gray-100 rounded-2xl flex items-center justify-center text-gray-400 group-hover:bg-primary-100 group-hover:text-primary-500 transition-colors">
                                <i class="fa-solid fa-user text-xl"></i>
                            </div>
                        </div>
                        <div class="flex-1">
                            <div class="flex items-center space-x-2">
                                <span class="font-bold text-gray-800"><?php echo htmlspecialchars($post->username); ?></span>
                                <span class="text-gray-400 text-sm">@<?php echo htmlspecialchars($post->username); ?></span>
                                <span class="text-gray-300">·</span>
                                <span class="text-gray-400 text-sm"><?php echo date('M d', strtotime($post->created_at)); ?></span>
                            </div>
                            <div class="mt-2 text-gray-700 leading-relaxed">
                                <?php echo nl2br(htmlspecialchars($post->content)); ?>
                            </div>
                            <div class="mt-4 flex items-center justify-start gap-4 max-w-md text-gray-400">
                                <!-- <button class="flex items-center space-x-2 hover:text-primary-500 transition-colors group/btn">
                                    <div class="p-2 rounded-xl group-hover/btn:bg-primary-50">
                                        <i class="fa-regular fa-comment"></i>
                                    </div>
                                    <span class="text-sm font-medium">5</span>
                                </button> -->
                                <!-- <button class="flex items-center space-x-2 hover:text-green-500 transition-colors group/btn">
                                    <div class="p-2 rounded-xl group-hover/btn:bg-green-50">
                                        <i class="fa-solid fa-retweet"></i>
                                    </div>
                                    <span class="text-sm font-medium">2</span>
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
                                    <span class="text-sm font-medium">432</span>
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
</div>

<?php 
renderFoot(); 
?>
