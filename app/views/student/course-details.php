<?php $pageTitle = e($course['title'] ?? 'Course details'); ?>
<section class="section">
    <a class="link" href="<?= url('/student/dashboard') ?>">&larr; Back to dashboard</a>
</section>

<section class="section card">
    <div class="card-body">
        <div class="course-header">
            <div>
                <h1><?= e($course['title'] ?? '') ?></h1>
                <p class="muted"><?= e($course['difficulty_level'] ?? 'beginner') ?> · <?= (int) ($course['duration_weeks'] ?? 4) ?> weeks</p>
            </div>
            <div class="course-actions">
                <?php if ($isEnrolled): ?>
                    <span class="badge success">Enrolled</span>
                <?php else: ?>
                    <form method="POST" action="<?= url('/student/enroll/' . ($course['id'] ?? 0)) ?>">
                        <input type="hidden" name="csrf_token" value="<?= e($csrf ?? '') ?>">
                        <button type="submit" class="btn-primary">Enroll now</button>
                    </form>
                <?php endif; ?>
            </div>
        </div>

        <div class="course-body">
            <h3>About this course</h3>
            <p><?= nl2br(e($course['description'] ?? 'No description provided.')) ?></p>
        </div>
    </div>
</section>
