<?php $pageTitle = 'Welcome to ' . config('app.name', 'Thoth LMS'); ?>
<section class="hero">
    <div class="container hero-grid">
        <div>
            <p class="eyebrow">Learning Management System</p>
            <h1>Master new skills with confidence.</h1>
            <p class="lead">
                Thoth helps students track progress, enroll in curated courses, and build real-world expertise.
            </p>
            <div class="hero-actions">
                <a class="btn-primary" href="<?= url('/register') ?>">Get started</a>
                <a class="btn-secondary" href="<?= url('/login') ?>">Sign in</a>
            </div>
            <div class="stats">
                <div>
                    <strong><?= count($courses) ?></strong>
                    <span>Published courses</span>
                </div>
                <div>
                    <strong>24/7</strong>
                    <span>Student access</span>
                </div>
                <div>
                    <strong>Secure</strong>
                    <span>Authentication</span>
                </div>
            </div>
        </div>
        <div class="hero-card">
            <h3>Featured learning paths</h3>
            <p>Start with beginner-friendly courses and grow into advanced topics.</p>
            <ul>
                <li>Modern PHP & MVC architecture</li>
                <li>Database design & optimization</li>
                <li>Security-first development</li>
            </ul>
        </div>
    </div>
</section>

<section class="section">
    <div class="container">
        <div class="section-header">
            <h2>Featured Courses</h2>
            <p class="muted">Explore a curated selection of high-impact learning modules.</p>
        </div>
        <div class="card-grid">
            <?php foreach ($courses as $course): ?>
                <article class="card">
                    <div class="card-body">
                        <h3><?= e($course['title']) ?></h3>
                        <p><?= e(substr($course['description'] ?? '', 0, 120)) ?>...</p>
                        <div class="card-meta">
                            <span><?= e($course['difficulty_level'] ?? 'beginner') ?></span>
                            <span><?= (int) ($course['duration_weeks'] ?? 4) ?> weeks</span>
                        </div>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>
    </div>
</section>
