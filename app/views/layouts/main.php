<?php

use App\Core\Auth;

$user = Auth::user();
$pageTitle = $pageTitle ?? config('app.name', 'Thoth LMS');
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($pageTitle) ?></title>
    <link rel="stylesheet" href="<?= asset('css/style.css') ?>">
</head>
<body>
    <?php require APP_PATH . '/views/partials/header.php'; ?>
    <div class="app-shell">
        <?php require APP_PATH . '/views/partials/sidebar.php'; ?>
        <main class="app-content">
            <?php require APP_PATH . '/views/partials/flash.php'; ?>
            <?= $content ?>
        </main>
    </div>
    <?php require APP_PATH . '/views/partials/footer.php'; ?>
    <script src="<?= asset('js/app.js') ?>"></script>
</body>
</html>
