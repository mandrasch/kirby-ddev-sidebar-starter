<?php
$blog = page('blog');

if (!$blog) {
    return;
}

$limit = (int) $block->limit()->or(3)->value();
$posts = $blog->children()
    ->listed()
    ->filter(fn ($post) => $post->template()->name() === 'blog-post')
    ->sortBy('date', 'desc')
    ->limit(max(1, $limit));

if ($posts->isEmpty()) {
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
        <div class="mt-3 text-slate-300 [&_p]:mb-3">
          <?= $block->intro()->kt() ?>
        </div>
      <?php endif ?>
    </div>

    <?php if ($showAllLink): ?>
      <a href="<?= $blog->url() ?>" class="text-sm font-semibold text-slate-300 hover:text-white">
        View all posts →
      </a>
    <?php endif ?>
  </div>

  <ul class="mt-8 grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
    <?php foreach ($posts as $post): ?>
      <?php snippet('entry-card', ['item' => $post, 'showImage' => $showImages]) ?>
    <?php endforeach ?>
  </ul>
</section>
