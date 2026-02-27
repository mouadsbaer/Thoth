<?php

use App\Core\Auth;

$user = Auth::user();
?>
<aside class="sidebar">
    <div class="sidebar-card">
        <h3>Welcome back</h3>
        <p class="muted"><?= e($user['name'] ?? 'Student') ?></p>
    </div>
    <nav class="sidebar-nav">
        <a href="<?= url('/student/dashboard') ?>">My Dashboard</a>
        <a href="<?= url('/student/profile') ?>">Profile Settings</a>
    </nav>
    <div class="sidebar-card">
        <h4>Quick actions</h4>
        <a class="btn-secondary" href="<?= url('/student/dashboard') ?>">Browse courses</a>
    </div>
</aside>
