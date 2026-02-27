<?php

use App\Core\Session;

$flash = Session::getFlash('flash');
if (!$flash) {
    return;
}

$type = $flash['type'] ?? 'info';
$message = $flash['message'] ?? '';
?>
<div class="alert alert-<?= e($type) ?>">
    <?= e($message) ?>
</div>
