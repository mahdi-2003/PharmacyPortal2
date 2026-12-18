<?php $title = 'Request could not be completed'; include __DIR__ . '/_header.php'; ?>
<p class="error" role="alert"><?= e($message) ?></p>
<p><a href="index.php?action=<?= e($action) ?>">Return to the previous page</a> or <a href="index.php">go home</a>.</p>
<?php include __DIR__ . '/_footer.php'; ?>
