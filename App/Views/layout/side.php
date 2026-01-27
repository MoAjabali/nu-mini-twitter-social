<?php
use App\Core\Path;
$currentUrl = $_GET['url'] ?? 'home';
?>
<!-- Desktop Sidebar -->
<aside class="hidden md:flex w-64 glass rounded-3xl flex-col px-4 py-6 sticky top-8 h-[calc(100vh-64px)] overflow-y-auto">
    <div class="mb-10 px-4 flex items-center">
        <img class="inline" src='/images/hastage-long-Logo.svg'>
    </div>
    
    <nav class="flex-1 space-y-2">
        <a href="<?php echo Path::url('/'); ?>" 
            class="flex items-center space-x-4 px-4 py-4 rounded-2xl transition-all duration-300 group <?php echo ($currentUrl == 'home' || $currentUrl == '') ? 'sidebar-item-active' : 'text-gray-500 hover:bg-white/50 hover:text-primary-500'; ?>">
            <i class="fa-solid fa-house text-xl group-hover:scale-110 transition-transform"></i>
            <span class="text-lg">Home</span>
        </a>
        
        <a href="<?php echo Path::url('profile'); ?>" 
            class="flex items-center space-x-4 px-4 py-4 rounded-2xl transition-all duration-300 group <?php echo ($currentUrl == 'profile') ? 'sidebar-item-active' : 'text-gray-500 hover:bg-white/50 hover:text-primary-500'; ?>">
            <i class="fa-solid fa-user text-xl group-hover:scale-110 transition-transform"></i>
            <span class="text-lg">Profile</span>
        </a>
    </nav>
    
    <div class="mt-auto pt-6 border-t border-white/30">
        <a href="<?php echo Path::url('logout'); ?>" 
            class="flex items-center space-x-4 px-4 py-4 rounded-2xl text-red-500 hover:bg-red-50/50 transition-all duration-300 group">
            <i class="fa-solid fa-right-from-bracket text-xl group-hover:translate-x-1 transition-transform"></i>
            <span class="text-lg font-semibold">Logout</span>
        </a>
    </div>
</aside>

<!-- Mobile Bottom Navigation -->
<nav class="md:hidden fixed bottom-0 left-0 right-0 z-50 px-4 pb-6 pt-2">
    <div class="glass rounded-[2rem] flex items-center justify-around p-2 shadow-2xl border-t border-white/40">
        <a href="<?php echo Path::url('/'); ?>" 
            class="flex flex-col items-center justify-center w-16 h-16 rounded-2xl transition-all duration-300 <?php echo ($currentUrl == 'home' || $currentUrl == '') ? 'text-primary-500 bg-primary-50/50' : 'text-gray-500'; ?>">
            <i class="fa-solid fa-house text-xl"></i>
            <span class="text-[10px] font-bold mt-1">Home</span>
        </a>
        
        <a href="<?php echo Path::url('profile'); ?>" 
            class="flex flex-col items-center justify-center w-16 h-16 rounded-2xl transition-all duration-300 <?php echo ($currentUrl == 'profile') ? 'text-primary-500 bg-primary-50/50' : 'text-gray-500'; ?>">
            <i class="fa-solid fa-user text-xl"></i>
            <span class="text-[10px] font-bold mt-1">Profile</span>
        </a>

        <a href="<?php echo Path::url('logout'); ?>" 
            class="flex flex-col items-center justify-center w-16 h-16 rounded-2xl text-red-400">
            <i class="fa-solid fa-right-from-bracket text-xl"></i>
            <span class="text-[10px] font-bold mt-1">Logout</span>
        </a>
    </div>
</nav>

<main class="flex-1 w-full pb-24 md:pb-0">
