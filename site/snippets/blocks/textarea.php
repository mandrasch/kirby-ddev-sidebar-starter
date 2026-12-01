<?php if ($block->text()->isNotEmpty()): ?>
  <div class="text-slate-200 leading-relaxed [&_a]:underline [&_p]:mb-4">
    <?= $block->text()->kt() ?>
  </div>
<?php endif ?>
