<?php 
use App\Core\Path;
include Path::views("layout.php");
renderHead('Sign Up - NuSocial'); 
?>

<div class="auth-container" style="max-width: 400px; margin: 50px auto; padding: 20px; border: 1px solid #eff3f4; border-radius: 16px;">
    <h2 style="margin-bottom: 20px;">Create your account</h2>
    
    <?php if (isset($error)): ?>
        <div style="color: red; margin-bottom: 15px;"><?php echo htmlspecialchars($error); ?></div>
    <?php endif; ?>

    <form action="<?php echo Path::url('register'); ?>" method="POST">
        <input type="text" name="username" placeholder="Username" required style="width: 100%; padding: 10px; margin-bottom: 10px; border: 1px solid #cfd9de; border-radius: 4px;">
        <input type="password" name="password" placeholder="Password" required style="width: 100%; padding: 10px; margin-bottom: 20px; border: 1px solid #cfd9de; border-radius: 4px;">
        <button type="submit" class="btn-primary full-width">Sign up</button>
    </form>
    
    <p style="margin-top: 20px; text-align: center;">
        Already have an account? <a href="<?php echo Path::url('login'); ?>" style="color: #1d9bf0; text-decoration: none;">Log in</a>
    </p>
</div>

<?php 
renderFoot(); 
?>
