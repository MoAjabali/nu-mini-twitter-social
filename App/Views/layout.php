<?php
// App/Views/layout.php
use App\Core\Path;

function renderHead($title = 'NuSocial') {
    include Path::views('layout/head.php');
}

function renderSide() {
    include Path::views('layout/side.php');
}

function renderFoot() {
    include Path::views('layout/foot.php');
}
?>
