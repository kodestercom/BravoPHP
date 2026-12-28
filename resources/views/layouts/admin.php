<!doctype html>
<html lang="id">
<head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= $this->e($title ?? 'Admin · BravoPHP') ?></title><link rel="stylesheet" href="/assets/css/bravo.css"></head>
<body class="admin"><aside><?php require __DIR__ . '/../partials/navbar.php'; ?></aside>
<main class="container"><?= $content ?? '' ?></main></body></html>
