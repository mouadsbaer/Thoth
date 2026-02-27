<?php $pageTitle = 'Login'; ?>
<section class="auth-card">
    <h2>Welcome Back</h2>
    <p class="muted">Sign in to access your courses and dashboard.</p>
    <form method="POST" action="<?= url('/login') ?>" class="form">
        <input type="hidden" name="csrf_token" value="<?= e($csrf ?? '') ?>">
        <div class="form-group">
            <label for="email">Email address</label>
            <input type="email" id="email" name="email" value="<?= e($this->old('email')) ?>" required>
        </div>
        <div class="form-group">
            <label for="password">Password</label>
            <input type="password" id="password" name="password" required>
        </div>
        <div class="form-row">
            <label class="checkbox">
                <input type="checkbox" name="remember"> Remember me
            </label>
            <a class="link" href="#">Forgot password?</a>
        </div>
        <button type="submit" class="btn-primary btn-block">Sign in</button>
    </form>
    <p class="muted">
        Don't have an account? <a href="<?= url('/register') ?>">Create one</a>
    </p>
</section>
