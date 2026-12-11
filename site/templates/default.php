<?php snippet('header') ?>

<article>
  <h1 class="text-4xl font-bold tracking-tight"><?= $page->title()->esc() ?></h1>
  <div class="mt-8">
    <?= $page->blocks()->toBlocks() ?>
  </div>
</article>

<?php snippet('subpages') ?>

<?php snippet('footer') ?>
