<?php
use App\Core\Path;
$currentUrl = $_GET['url'] ?? 'home';
?>
<aside class="sidebar">
    <div class="logo">
        <i class="fa-brands fa-twitter"></i>
    </div>
    <nav>
        <a href="<?php echo Path::url('/'); ?>" class="<?php echo ($currentUrl == 'home' || $currentUrl == '') ? 'active' : ''; ?>">
            <i class="fa-solid fa-house"></i> Home
        </a>
        <a href="<?php echo Path::url('profile'); ?>" class="<?php echo ($currentUrl == 'profile') ? 'active' : ''; ?>">
            <i class="fa-solid fa-user"></i> Profile
        </a>
    </nav>
    <a href="<?php echo Path::url('logout'); ?>" class="btn-logout">
        <i class="fa-solid fa-right-from-bracket"></i> Logout
    </a>
</aside>
<main class="feed">
