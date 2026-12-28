<?php if (($debug ?? false) === true): ?>
    <aside class="debugbar">BravoPHP <?= $this->e($elapsedMs ?? 0) ?> ms · <?= $this->e($memoryBytes ?? 0) ?> bytes</aside>
<?php endif; ?>
