<?php $pageTitle = 'Profile'; ?>
<section class="section">
    <div class="section-header">
        <h1>Profile settings</h1>
        <p class="muted">Update your account details and security preferences.</p>
    </div>

    <form method="POST" action="<?= url('/student/profile') ?>" class="form card">
        <input type="hidden" name="csrf_token" value="<?= e($csrf ?? '') ?>">
        <div class="form-group">
            <label for="name">Full name</label>
            <input type="text" id="name" name="name" value="<?= e($student['name'] ?? '') ?>" required>
        </div>
        <div class="form-group">
            <label for="email">Email address</label>
            <input type="email" id="email" name="email" value="<?= e($student['email'] ?? '') ?>" required>
        </div>
        <div class="form-group">
            <label for="password">New password</label>
            <input type="password" id="password" name="password" placeholder="Leave blank to keep current">
            <small class="hint">Min 8 chars, include uppercase, lowercase, and number.</small>
        </div>
        <button type="submit" class="btn-primary">Save changes</button>
    </form>
</section>
