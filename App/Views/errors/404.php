<?php 
use App\Core\Path;
include Path::views("layout.php");
renderHead('404 - Page Not Found'); 
?>

<div class="flex flex-col items-center justify-center min-h-[70vh] w-full px-4 text-center">
    <div class="glass p-12 rounded-[3rem] shadow-2xl max-w-lg w-full">
        <div class="w-24 h-24 bg-primary-100 rounded-3xl flex items-center justify-center text-primary-500 text-5xl mb-8 mx-auto shadow-inner">
            <i class="fa-solid fa-compass"></i>
        </div>
        <h1 class="text-5xl font-black mb-4 text-gray-800 tracking-tight">404</h1>
        <h2 class="text-2xl font-bold mb-4 text-gray-700">Lost in Space?</h2>
        <p class="text-gray-500 mb-10 font-medium leading-relaxed">The page you're looking for has drifted away. Let's get you back to familiar territory.</p>
        <a href="<?php echo Path::url('/'); ?>" 
            class="inline-block px-10 py-4 text-white font-bold bg-primary-500 rounded-2xl hover:bg-primary-600 transition-all duration-300 shadow-lg shadow-primary-500/30 hover:scale-105 active:scale-95">
            Return Home
        </a>
    </div>
</div>

<?php 
renderFoot(); 
?>
