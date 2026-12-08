<?php snippet('header') ?>

<?php
$hero    = $page->hero()->toObject();
$blocks  = $page->blocks()->toBlocks();
$hasHero = $hero->headline()->isNotEmpty();
?>

<article>
  <?php if ($hasHero): ?>
    <?php snippet('hero', ['hero' => $hero]) ?>
  <?php else: ?>
    <h1 class="text-4xl font-bold tracking-tight"><?= $page->title()->esc() ?></h1>
  <?php endif ?>

  <?php if ($blocks->isNotEmpty()): ?>
    <div class="<?= $hasHero ? '' : 'mt-8' ?>">
      <?= $blocks ?>
    </div>
  <?php endif ?>
</article>

<?php snippet('footer') ?>
