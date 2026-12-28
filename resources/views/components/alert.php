<?php
/** @var string $message */
/** @var string $type */
$type = in_array($type ?? 'info', ['success', 'warning', 'error', 'info'], true) ? $type : 'info';
?>
<div class="alert alert-<?= $this->e($type) ?>" role="status"><?= $this->e($message ?? '') ?></div>
