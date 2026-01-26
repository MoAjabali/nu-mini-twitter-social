<?php
use App\Core\Path;
$currentUrl = $_GET['url'] ?? 'home';
?>
<aside class="w-20 md:w-64 glass rounded-3xl flex flex-col px-4 py-6 sticky top-8 h-[calc(100vh-64px)] overflow-y-auto">
    <div class="mb-10 md:px-4 flex items-center justify-center md:justify-start">
        <img class="hidden md:inline" src='/images/hastage-long-Logo.svg'>
        <img class="md:hidden w-12" src='/images/hastage-Logo.svg'>
    </div>
    
    <nav class="flex-1 space-y-2">
        <a href="<?php echo Path::url('/'); ?>" 
            class="flex items-center md:justify-start justify-center space-x-4 px-4 py-4 rounded-2xl transition-all duration-300 group <?php echo ($currentUrl == 'home' || $currentUrl == '') ? 'sidebar-item-active' : 'text-gray-500 hover:bg-white/50 hover:text-primary-500'; ?>">
            <i class="fa-solid fa-house text-xl group-hover:scale-110 transition-transform"></i>
            <span class="hidden md:inline text-lg">Home</span>
        </a>
        
        <a href="<?php echo Path::url('profile'); ?>" 
            class="flex items-center md:justify-start justify-center space-x-4 px-4 py-4 rounded-2xl transition-all duration-300 group <?php echo ($currentUrl == 'profile') ? 'sidebar-item-active' : 'text-gray-500 hover:bg-white/50 hover:text-primary-500'; ?>">
            <i class="fa-solid fa-user text-xl group-hover:scale-110 transition-transform"></i>
            <span class="hidden md:inline text-lg">Profile</span>
        </a>

        <!-- <a href="#" 
            class="flex items-center  md:justify-start justify-center space-x-4 px-4 py-4 rounded-2xl transition-all duration-300 group text-gray-500 hover:bg-white/50 hover:text-primary-500">
            <i class="fa-solid fa-bell text-xl group-hover:scale-110 transition-transform"></i>
            <span class="hidden md:inline text-lg">Notifications</span>
        </a>

        <a href="#" 
            class="flex items-center md:justify-start justify-center space-x-4 px-4 py-4 rounded-2xl transition-all duration-300 group text-gray-500 hover:bg-white/50 hover:text-primary-500">
            <i class="fa-solid fa-envelope text-xl group-hover:scale-110 transition-transform"></i>
            <span class="hidden md:inline text-lg">Messages</span>
        </a> -->
    </nav>
    
    <div class="mt-auto pt-6 border-t border-white/30">
        <a href="<?php echo Path::url('logout'); ?>" 
            class="flex items-center md:justify-start justify-center space-x-4 px-4 py-4 rounded-2xl text-red-500 hover:bg-red-50/50 transition-all duration-300 group">
            <i class="fa-solid fa-right-from-bracket text-xl group-hover:translate-x-1 transition-transform"></i>
            <span class="hidden md:inline text-lg font-semibold">Logout</span>
        </a>
    </div>
</aside>

<main class="flex-1 w-full">
