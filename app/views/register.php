<?php $pageTitle = 'Register'; ?>
<section class="auth-card">
    <h2>Create your account</h2>
    <p class="muted">Join Thoth to start learning today.</p>
    <form method="POST" action="<?= url('/register') ?>" class="form">
        <input type="hidden" name="csrf_token" value="<?= e($csrf ?? '') ?>">
        <div class="form-group">
            <label for="name">Full name</label>
            <input type="text" id="name" name="name" value="<?= e($this->old('name')) ?>" required>
        </div>
        <div class="form-group">
            <label for="email">Email address</label>
            <input type="email" id="email" name="email" value="<?= e($this->old('email')) ?>" required>
        </div>
        <div class="form-group">
            <label for="password">Password</label>
            <input type="password" id="password" name="password" required>
            <small class="hint">Min 8 chars, with uppercase, lowercase, and number.</small>
        </div>
        <div class="form-group">
            <label class="checkbox">
                <input type="checkbox" name="terms" required>
                I agree to the terms and privacy policy.
            </label>
        </div>
        <button type="submit" class="btn-primary btn-block">Create account</button>
    </form>
    <p class="muted">
        Already have an account? <a href="<?= url('/login') ?>">Sign in</a>
    </p>
</section>
