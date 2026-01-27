<?php 
use App\Core\Path;
include Path::views("layout.php");
renderHead($title . ' - ' . $profile_user->full_name); 
renderSide();
?>

<div class="glass rounded-3xl overflow-hidden mb-6">
    <div class="px-6 py-4 border-b border-white/30 flex items-center space-x-6">
        <a href="<?php echo Path::url('profile?user_id=' . $profile_user->id); ?>" class="w-10 h-10 rounded-2xl bg-white/50 hover:bg-white flex items-center justify-center text-gray-600 transition-all duration-300 shadow-sm">
            <i class="fa-solid fa-arrow-left"></i>
        </a>
        <div>
            <h2 class="text-xl font-bold text-gray-800"><?php echo htmlspecialchars($profile_user->full_name); ?></h2>
            <div class="text-sm text-gray-500 font-medium"><?php echo $title; ?></div>
        </div>
    </div>

    <div class="divide-y divide-white/20">
        <?php if (empty($users)): ?>
            <div class="p-16 text-center text-gray-400">
                <div class="text-6xl mb-4 opacity-20">
                    <i class="fa-solid fa-users"></i>
                </div>
                <p class="text-xl font-medium">No <?php echo strtolower($title); ?> yet.</p>
            </div>
        <?php else: ?>
            <?php foreach ($users as $user): ?>
                <div class="p-6 hover:bg-white/40 transition-all duration-300 group">
                    <div class="flex items-center justify-between">
                        <div class="flex items-center space-x-4">
                            <div class="w-14 h-14 bg-gray-100 rounded-2xl flex items-center justify-center text-gray-400 overflow-hidden">
                                <?php if ($user->profile_image): ?>
                                    <img src="<?php echo Path::url($user->profile_image); ?>" class="w-full h-full object-cover">
                                <?php else: ?>
                                    <i class="fa-solid fa-user text-2xl"></i>
                                <?php endif; ?>
                            </div>
                            <div>
                                <a href="<?php echo Path::url('profile?user_id=' . $user->id); ?>" class="font-bold text-gray-800 hover:text-primary-600 transition-colors">
                                    <?php echo htmlspecialchars($user->full_name); ?>
                                </a>
                                <div class="text-gray-500 text-sm">@<?php echo htmlspecialchars($user->username); ?></div>
                                <?php if ($user->bio): ?>
                                    <div class="text-sm text-gray-600 mt-1 line-clamp-1"><?php echo htmlspecialchars($user->bio); ?></div>
                                <?php endif; ?>
                            </div>
                        </div>
                        
                        <?php if ($user->id != $_SESSION['user_id']): ?>
                            <!-- We could add a follow/unfollow button here too if we had the follow status -->
                        <?php endif; ?>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>
</div>

<?php 
renderFoot(); 
?>
