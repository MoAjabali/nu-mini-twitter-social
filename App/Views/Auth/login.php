<?php 
use App\Core\Path;
include Path::views("layout.php");

renderHead('Login - NuSocial'); 
?>

<div class="flex items-center justify-center min-h-[calc(100vh-64px)] w-full">
    <div class="w-full max-w-md p-8 glass rounded-[2.5rem] shadow-2xl">
        <div class="flex justify-center mb-8">
            <!-- <div class="w-16 h-16 bg-primary-500 rounded-2xl flex items-center justify-center text-white text-3xl shadow-lg shadow-primary-500/30">
                <i class="fa-solid fa-n"></i>
            </div> -->
            <img src="/images/hastage-Logo.svg" class="w-16 h-16 " alt="" srcset="">
        </div>
        <h2 class="mb-2 text-3xl font-bold text-center text-gray-800">Welcome Back</h2>
        <p class="mb-8 text-center text-gray-500 font-medium">Log in to your NuSocial account</p>
        
        <?php if (isset($error)): ?>
            <div class="p-4 mb-6 text-sm text-red-600 bg-red-50/50 border border-red-200 rounded-2xl flex items-center space-x-3">
                <i class="fa-solid fa-circle-exclamation text-lg mr-4"></i>
                <ul class="list-disc">
                    <?php foreach ($error as $key => $err):?>
                        <li><span><?php echo htmlspecialchars($err); ?></span></li>
                    <?php endforeach; ?>
                </ul>
            </div>
        <?php endif; ?>

        <form action="<?php echo Path::url('login'); ?>" method="POST" class="space-y-6">
            <div class="space-y-1">
                <label class="text-sm font-semibold text-gray-600 ml-2">Username or Email</label>
                <input type="text" name="username" placeholder="Enter your identity" required 
                    class="w-full px-5 py-4 bg-white/50 border border-white/30 rounded-2xl focus:outline-none focus:ring-2 focus:ring-primary-500 focus:bg-white transition-all duration-300">
            </div>
            <div class="space-y-1">
                <div class="flex justify-between items-center ml-2">
                    <label class="text-sm font-semibold text-gray-600">Password</label>
                    <!-- <a href="#" class="text-xs text-primary-600 hover:underline font-bold">Forgot?</a> -->
                </div>
                <input type="password" name="password" placeholder="••••••••" required 
                    class="w-full px-5 py-4 bg-white/50 border border-white/30 rounded-2xl focus:outline-none focus:ring-2 focus:ring-primary-500 focus:bg-white transition-all duration-300">
            </div>
            <button type="submit" 
                class="w-full py-4 text-white font-bold bg-primary-500 rounded-2xl hover:bg-primary-600 transition-all duration-300 shadow-lg shadow-primary-500/30 hover:scale-[1.02] active:scale-[0.98]">
                Log In
            </button>
        </form>
        
        <p class="mt-10 text-center text-gray-600 font-medium">
            Don't have an account? 
            <a href="<?php echo Path::url('register'); ?>" class="text-primary-600 hover:underline font-bold">Create one</a>
        </p>
    </div>
</div>

<?php 
renderFoot(); 
?>