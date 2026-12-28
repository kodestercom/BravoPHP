<?php
/** @var list<array<string, mixed>> $posts */
?>
<section class="posts">
    <?php foreach ($posts as $post): ?>
        <article><h2><?= $this->e($post['title'] ?? '') ?></h2>
            <p><?= $this->e($post['excerpt'] ?? '') ?></p></article>
    <?php endforeach; ?>
</section>
