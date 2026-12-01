<?php snippet('header') ?>

<article>
  <h1 class="text-4xl font-bold tracking-tight"><?= $page->title()->esc() ?></h1>

  <?php if ($page->date()->isNotEmpty()): ?>
    <time class="mt-2 block text-sm text-slate-500" datetime="<?= $page->date()->toDate('c') ?>">
      <?= $page->date()->toDate('F j, Y') ?>
    </time>
  <?php endif ?>

  <div class="mt-8">
    <?= $page->blocks()->toBlocks() ?>
  </div>
</article>

<?php snippet('footer') ?>
