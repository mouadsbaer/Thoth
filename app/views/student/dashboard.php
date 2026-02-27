<?php $pageTitle = 'Student Dashboard'; ?>
<section class="section">
    <div class="section-header">
        <h1>Hello, <?= e($student['name'] ?? 'Student') ?>!</h1>
        <p class="muted">Here is a snapshot of your learning progress.</p>
    </div>

    <div class="stats-row">
        <div class="stat-card">
            <h3><?= count($enrollments) ?></h3>
            <p>Enrolled courses</p>
        </div>
        <div class="stat-card">
            <h3><?= count($recommended) ?></h3>
            <p>Recommended courses</p>
        </div>
        <div class="stat-card">
            <h3><?= isset($student['last_login']) ? e(date('M d', strtotime($student['last_login']))) : 'Today' ?></h3>
            <p>Last login</p>
        </div>
    </div>
</section>

<section class="section">
    <div class="section-header">
        <h2>My Courses</h2>
        <p class="muted">Track progress and continue where you left off.</p>
    </div>
    <?php if (empty($enrollments)): ?>
        <p class="muted">You are not enrolled in any courses yet.</p>
    <?php else: ?>
        <div class="card-grid">
            <?php foreach ($enrollments as $enrollment): ?>
                <article class="card">
                    <div class="card-body">
                        <h3><?= e($enrollment['title']) ?></h3>
                        <p><?= e(substr($enrollment['description'] ?? '', 0, 120)) ?>...</p>
                        <div class="progress">
                            <span style="width: <?= (int) ($enrollment['progress_percentage'] ?? 0) ?>%"></span>
                        </div>
                        <div class="card-actions">
                            <a class="link" href="<?= url('/student/course/' . $enrollment['course_id']) ?>">
                                Continue learning
                            </a>
                            <span class="muted"><?= (int) ($enrollment['progress_percentage'] ?? 0) ?>% complete</span>
                        </div>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</section>

<section class="section">
    <div class="section-header">
        <h2>Recommended Courses</h2>
        <p class="muted">Discover new content tailored to your journey.</p>
    </div>
    <div class="card-grid">
        <?php foreach ($recommended as $course): ?>
            <article class="card">
                <div class="card-body">
                    <h3><?= e($course['title']) ?></h3>
                    <p><?= e(substr($course['description'] ?? '', 0, 120)) ?>...</p>
                    <div class="card-meta">
                        <span><?= e($course['difficulty_level'] ?? 'beginner') ?></span>
                        <span><?= (int) ($course['duration_weeks'] ?? 4) ?> weeks</span>
                    </div>
                    <div class="card-actions">
                        <a class="btn-secondary" href="<?= url('/student/course/' . $course['id']) ?>">
                            View details
                        </a>
                    </div>
                </div>
            </article>
        <?php endforeach; ?>
    </div>
</section>