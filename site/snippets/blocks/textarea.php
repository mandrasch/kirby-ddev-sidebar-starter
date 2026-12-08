<?php if ($block->text()->isNotEmpty()): ?>
  <div class="text-body leading-relaxed [&_a]:underline [&_p]:mb-4">
    <?= $block->text()->kt() ?>
  </div>
<?php endif ?>
