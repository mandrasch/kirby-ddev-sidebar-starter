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
      <?php $cover = $post->cover()->toFile(); ?>
      <li>
        <a
          href="<?= $post->url() ?>"
          class="group flex h-full flex-col overflow-hidden rounded-xl border border-slate-800 bg-slate-900 transition hover:border-slate-700"
        >
          <?php if ($showImages): ?>
            <?php if ($cover): ?>
              <img
                src="<?= $cover->url() ?>"
                alt="<?= $cover->alt()->or($post->title())->esc() ?>"
                width="<?= $cover->width() ?>"
                height="<?= $cover->height() ?>"
                loading="lazy"
                decoding="async"
                class="aspect-[16/9] w-full object-cover motion-safe:transition motion-safe:group-hover:scale-[1.02]"
              >
            <?php else: ?>
              <div class="flex aspect-[16/9] items-center justify-center bg-gradient-to-br from-slate-800 to-slate-900">
                <svg
                  xmlns="http://www.w3.org/2000/svg"
                  fill="none"
                  viewBox="0 0 24 24"
                  stroke-width="1.5"
                  stroke="currentColor"
                  class="size-10 text-slate-600"
                  aria-hidden="true"
                >
                  <path
                    stroke-linecap="round"
                    stroke-linejoin="round"
                    d="M12 7.5h1.5m-1.5 3h1.5m-7.5 3h7.5m-7.5 3h7.5m3-9h3.375c.621 0 1.125.504 1.125 1.125V18a2.25 2.25 0 0 1-2.25 2.25M16.5 7.5V18a2.25 2.25 0 0 0 2.25 2.25M16.5 7.5V4.875c0-.621-.504-1.125-1.125-1.125H4.125C3.504 3.75 3 4.254 3 4.875V18a2.25 2.25 0 0 0 2.25 2.25h13.5M6 7.5h3v3H6v-3Z"
                  />
                </svg>
              </div>
            <?php endif ?>
          <?php endif ?>

          <div class="flex flex-1 flex-col p-5">
            <?php if ($post->date()->isNotEmpty()): ?>
              <time class="text-xs text-slate-500" datetime="<?= $post->date()->toDate('c') ?>">
                <?= $post->date()->toDate('F j, Y') ?>
              </time>
            <?php endif ?>

            <h3 class="mt-2 text-lg font-semibold group-hover:text-white">
              <?= $post->title()->esc() ?>
            </h3>
          </div>
        </a>
      </li>
    <?php endforeach ?>
  </ul>
</section>
