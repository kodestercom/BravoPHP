<!doctype html>
<html lang="<?= $this->e($locale ?? 'id') ?>">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#088755">
    <title><?= $this->e($title ?? 'BravoPHP') ?></title>
    <link rel="icon" href="/favicon.png">
    <link rel="stylesheet" href="/assets/css/bravo.css">
</head>
<body>
<?php require __DIR__ . '/../partials/navbar.php'; ?>
<main class="container"><?= $content ?? '' ?></main>
<?php require __DIR__ . '/../partials/footer.php'; ?>
<script src="/assets/js/bravo.js" defer></script>
</body>
</html>
