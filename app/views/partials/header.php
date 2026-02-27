<?php

use App\Core\Auth;

$user = Auth::user();
?>
<header class="site-header">
    <div class="container header-inner">
        <a class="logo" href="<?= url('/') ?>"><?= e(config('app.name', 'Thoth LMS')) ?></a>
        <nav class="nav-links">
            <?php if ($user): ?>
                <a href="<?= url('/student/dashboard') ?>">Dashboard</a>
                <a href="<?= url('/student/profile') ?>">Profile</a>
                <a class="text-danger" href="<?= url('/logout') ?>">Logout</a>
            <?php else: ?>
                <a href="<?= url('/login') ?>">Login</a>
                <a class="btn-primary" href="<?= url('/register') ?>">Register</a>
            <?php endif; ?>
        </nav>
    </div>
</header>
