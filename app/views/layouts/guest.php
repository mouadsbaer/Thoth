<?php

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
<body class="guest-body">
    <?php require APP_PATH . '/views/partials/header.php'; ?>
    <main class="guest-content">
        <?php require APP_PATH . '/views/partials/flash.php'; ?>
        <?= $content ?>
    </main>
    <?php require APP_PATH . '/views/partials/footer.php'; ?>
    <script src="<?= asset('js/app.js') ?>"></script>
</body>
</html>
