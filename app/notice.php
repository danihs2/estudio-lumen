<?php require __DIR__ . '/header.php'; ?>
<section class="wrap notice">
    <h1><?= e($title) ?></h1>
    <p><?= e($message) ?></p>
    <a class="button" href="<?= e($action) ?>"><?= e($actionLabel) ?></a>
</section>
<?php require __DIR__ . '/footer.php'; ?>
