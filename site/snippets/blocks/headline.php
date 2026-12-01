<?php
$level = $block->level()->or('h2')->value();
$level = in_array($level, ['h2', 'h3', 'h4', 'h5'], true) ? $level : 'h2';

$size = match ($level) {
    'h2' => 'text-3xl',
    'h3' => 'text-2xl',
    'h4' => 'text-xl',
    'h5' => 'text-lg',
};
?>
<?php if ($block->text()->isNotEmpty()): ?>
  <<?= $level ?> class="mt-10 mb-4 font-bold tracking-tight <?= $size ?>">
    <?= $block->text()->html() ?>
  </<?= $level ?>>
<?php endif ?>
