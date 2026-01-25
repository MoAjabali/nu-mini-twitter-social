<?php
// App/Views/layout.php (Helper functions for layout)
use App\Core\Path;

function renderHeader($title = 'NuSocial') {
    $isLoggedIn = isset($_SESSION['user_id']);
    $currentUrl = $_GET['url'] ?? 'home';
    ?>
    <!DOCTYPE html>
    <html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title><?php echo htmlspecialchars($title); ?></title>
        <link rel="stylesheet" href="<?php echo Path::url('css/style.css'); ?>">
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    </head>
    <body>
        <div class="app-container">
            <?php if ($isLoggedIn): ?>
            <!-- Sidebar -->
            <aside class="sidebar">
                <div class="logo">
                    <i class="fa-brands fa-twitter"></i>
                </div>
                <nav>
                    <a href="<?php echo Path::url('home'); ?>" class="<?php echo ($currentUrl == 'home') ? 'active' : ''; ?>"><i class="fa-solid fa-house"></i> Home</a>
                    <a href="<?php echo Path::url('profile'); ?>" class="<?php echo ($currentUrl == 'profile') ? 'active' : ''; ?>"><i class="fa-solid fa-user"></i> Profile</a>
                </nav>
                <a href="<?php echo Path::url('logout'); ?>" class="btn-logout"><i class="fa-solid fa-right-from-bracket"></i> Logout</a>
            </aside>
            <?php endif; ?>

            <!-- Main Content Area -->
            <main class="feed" style="<?php echo !$isLoggedIn ? 'margin: 0 auto; border: none;' : ''; ?>">
    <?php
}

function renderFooter() {
    ?>
            </main>
        </div>
        
        <script>
            // Simple JS for Edit Modal or interactions if needed
            function editPost(id, content) {
                const newContent = prompt("Edit your post:", content);
                if (newContent && newContent !== content) {
                    const form = document.createElement('form');
                    form.method = 'POST';
                    form.action = '<?php echo Path::url('update_post'); ?>';
                    
                    const idInput = document.createElement('input');
                    idInput.type = 'hidden';
                    idInput.name = 'id';
                    idInput.value = id;
                    
                    const contentInput = document.createElement('input');
                    contentInput.type = 'hidden';
                    contentInput.name = 'content';
                    contentInput.value = newContent;
                    
                    form.appendChild(idInput);
                    form.appendChild(contentInput);
                    document.body.appendChild(form);
                    form.submit();
                }
            }
        </script>
    </body>
    </html>
    <?php
}
?>
