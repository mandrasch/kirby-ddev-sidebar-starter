<?php // Channel index: hero, optional intro and the published children as
      // cards. Expects $empty — the fallback text when the channel is empty.
      // The hero is a page-level section; index pages deliberately have no
      // free-form blocks. Sorting matches the Panel lists (date desc). ?>

<?php
$intro   = $page->intro();
$items   = $page->children()->listed()->sortBy('date', 'desc');
$hasHero = $page->heroHeadline()->isNotEmpty();
?>

<article>
  <?php if ($hasHero): ?>
    <?php snippet('hero') ?>
  <?php else: ?>
    <h1 class="text-4xl font-bold tracking-tight"><?= $page->title()->esc() ?></h1>
  <?php endif ?>

  <?php if ($intro->isNotEmpty()): ?>
    <div class="mt-8 text-lg leading-relaxed text-slate-300 [&_p]:mb-4">
      <?= $intro->kt() ?>
    </div>
  <?php endif ?>

  <?php if ($items->isNotEmpty()): ?>
    <ul class="mt-10 grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
      <?php foreach ($items as $item): ?>
        <?php snippet('entry-card', ['item' => $item, 'headingLevel' => 'h2']) ?>
      <?php endforeach ?>
    </ul>
  <?php else: ?>
    <p class="mt-6 text-slate-400"><?= esc($empty ?? 'No items yet.') ?></p>
  <?php endif ?>
</article>
