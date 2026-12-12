<?php
// Channel-agnostic "latest entries" block: the editor picks the source
// page, the snippet lists its listed children by date. No template name
// is hardcoded, so the same block works for Projects and any channel added
// later. It renders nothing without a source, when the source is empty, or
// when the block sits on the source page itself (the channel index already
// lists its children below).
$source = $block->source()->toPage();

if (!$source || $source->is($page)) {
    return;
}

$limit = (int) $block->limit()->or(3)->value();
$items = $source->children()
    ->listed()
    ->sortBy('date', 'desc')
    ->limit(max(1, $limit));

if ($items->isEmpty()) {
    return;
}

$showImages  = $block->showImages()->toBool();
$showAllLink = $block->showAllLink()->toBool();
?>
<section class="my-12">
  <div class="flex flex-wrap items-end justify-between gap-4">
    <div>
      <?php if ($block->headline()->isNotEmpty()): ?>
        <h2 class="text-3xl font-bold tracking-tight">
          <?= $block->headline()->esc() ?>
        </h2>
      <?php endif ?>

      <?php if ($block->intro()->isNotEmpty()): ?>
        <div class="mt-3 text-body [&_p]:mb-3">
          <?= $block->intro()->kt() ?>
        </div>
      <?php endif ?>
    </div>

    <?php if ($showAllLink): ?>
      <a href="<?= $source->url() ?>" class="text-sm font-semibold text-body hover:text-ink">
        View all →
      </a>
    <?php endif ?>
  </div>

  <ul class="mt-8 grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
    <?php foreach ($items as $item): ?>
      <?php snippet('entry-card', ['item' => $item, 'showImage' => $showImages]) ?>
    <?php endforeach ?>
  </ul>
</section>
