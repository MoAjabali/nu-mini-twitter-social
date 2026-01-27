<?php 
use App\Core\Path;
include Path::views("layout.php");
renderHead('Edit Profile - NuSocial'); 
renderSide();
?>

<div class="glass rounded-3xl overflow-hidden">
    <div class="px-6 py-4 border-b border-white/30 sticky top-0 bg-white/40 backdrop-blur-md z-10 flex items-center space-x-6">
        <a href="<?php echo Path::url('profile'); ?>" class="w-10 h-10 rounded-2xl bg-white/50 hover:bg-white flex items-center justify-center text-gray-600 transition-all duration-300 shadow-sm">
            <i class="fa-solid fa-arrow-left"></i>
        </a>
        <div>
            <h2 class="text-xl font-bold text-gray-800">Edit Profile</h2>
        </div>
    </div>

    <div class="p-8">
        <?php if (isset($error)): ?>
            <div class="p-4 mb-6 text-sm text-red-600 bg-red-50/50 border border-red-200 rounded-2xl flex items-center space-x-3">
                <i class="fa-solid fa-circle-exclamation text-lg mr-4"></i>
                <u class="list-disc">                
                    <?php foreach ($error as $key => $err):?>
                        <li><span><?php echo htmlspecialchars($err); ?></span></li>
                    <?php endforeach; ?>
                </u>
            </div>
        <?php endif; ?>

        <form action="<?php echo Path::url('profile/update'); ?>" method="POST" enctype="multipart/form-data" class="space-y-8">
            <!-- Profile Image Section -->
            <div class="flex flex-col items-center space-y-4">
                <div class="relative group">
                    <div class="w-32 h-32 bg-white p-1 rounded-[2.5rem] shadow-xl overflow-hidden">
                        <div id="imagePreview" class="w-full h-full bg-gray-100 rounded-[2.2rem] flex items-center justify-center text-gray-400 overflow-hidden">
                            <?php if ($user->profile_image): ?>
                                <img src="<?php echo Path::url($user->profile_image); ?>" class="w-full h-full object-cover">
                            <?php else: ?>
                                <i class="fa-solid fa-user text-6xl"></i>
                            <?php endif; ?>
                        </div>
                    </div>
                    <label for="profile_image" class="absolute inset-0 flex items-center justify-center bg-black/40 text-white rounded-[2.5rem] opacity-0 group-hover:opacity-100 transition-opacity cursor-pointer">
                        <i class="fa-solid fa-camera text-2xl"></i>
                    </label>
                    <input type="file" id="profile_image" name="profile_image" class="hidden" accept="image/*" onchange="previewImage(this)">
                </div>
                <p class="text-sm font-medium text-gray-500">Click to change profile picture</p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div class="space-y-1">
                    <label class="text-sm font-semibold text-gray-600 ml-2">Full Name</label>
                    <input type="text" name="full_name" value="<?php echo htmlspecialchars($user->full_name); ?>" required 
                        class="w-full px-5 py-4 bg-white/50 border border-white/30 rounded-2xl focus:outline-none focus:ring-2 focus:ring-primary-500 focus:bg-white transition-all duration-300">
                </div>
                <div class="space-y-1">
                    <label class="text-sm font-semibold text-gray-600 ml-2">Username</label>
                    <input type="text" name="username" value="<?php echo htmlspecialchars($user->username); ?>" required 
                        class="w-full px-5 py-4 bg-white/50 border border-white/30 rounded-2xl focus:outline-none focus:ring-2 focus:ring-primary-500 focus:bg-white transition-all duration-300">
                </div>
                <div class="space-y-1">
                    <label class="text-sm font-semibold text-gray-600 ml-2">Email Address</label>
                    <input type="email" name="email" value="<?php echo htmlspecialchars($user->email); ?>" required 
                        class="w-full px-5 py-4 bg-white/50 border border-white/30 rounded-2xl focus:outline-none focus:ring-2 focus:ring-primary-500 focus:bg-white transition-all duration-300">
                </div>
                <div class="space-y-1 md:col-span-2">
                    <label class="text-sm font-semibold text-gray-600 ml-2">Bio</label>
                    <textarea name="bio" rows="3" placeholder="Tell us about yourself..." 
                        class="w-full px-5 py-4 bg-white/50 border border-white/30 rounded-2xl focus:outline-none focus:ring-2 focus:ring-primary-500 focus:bg-white transition-all duration-300 resize-none"><?php echo htmlspecialchars($user->bio ?? ''); ?></textarea>
                </div>
                <div class="space-y-1">
                    <label class="text-sm font-semibold text-gray-600 ml-2">New Password (leave blank to keep current)</label>
                    <input type="password" name="password" placeholder="••••••••" 
                        class="w-full px-5 py-4 bg-white/50 border border-white/30 rounded-2xl focus:outline-none focus:ring-2 focus:ring-primary-500 focus:bg-white transition-all duration-300">
                </div>
                <div class="space-y-1">
                    <label class="text-sm font-semibold text-gray-600 ml-2">Old Password</label>
                    <input type="password" name="old_password" placeholder="••••••••" 
                        class="w-full px-5 py-4 bg-white/50 border border-white/30 rounded-2xl focus:outline-none focus:ring-2 focus:ring-primary-500 focus:bg-white transition-all duration-300">
                </div>
            </div>

            <div class="flex justify-end pt-6">
                <button type="submit" 
                    class="px-10 py-4 text-white font-bold bg-primary-500 rounded-2xl hover:bg-primary-600 transition-all duration-300 shadow-lg shadow-primary-500/30 hover:scale-[1.02] active:scale-[0.98]">
                    Save Changes
                </button>
            </div>
        </form>
    </div>
</div>

<script>
function previewImage(input) {
    if (input.files && input.files[0]) {
        var reader = new FileReader();
        reader.onload = function(e) {
            var preview = document.getElementById('imagePreview');
            preview.innerHTML = '<img src="' + e.target.result + '" class="w-full h-full object-cover">';
        }
        reader.readAsDataURL(input.files[0]);
    }
}
</script>

<?php 
renderFoot(); 
?>
