<?php // Channel listing: the published children of a channel page
      // (Blog, Projects, References, Offices, Products), sorted by date
      // like the Panel lists (sortBy: date desc in fields/<channel>.yml).
      // Expects $empty — the fallback text when the channel is empty. ?>

<article>
  <h1 class="text-4xl font-bold tracking-tight"><?= $page->title()->esc() ?></h1>

  <?php if ($page->children()->listed()->isNotEmpty()): ?>
    <ul class="mt-10 divide-y divide-slate-800">
      <?php foreach ($page->children()->listed()->sortBy('date', 'desc') as $item): ?>
        <li class="py-5">
          <a href="<?= $item->url() ?>" class="text-xl font-semibold hover:text-white">
            <?= $item->title()->esc() ?>
          </a>
          <?php if ($item->date()->isNotEmpty()): ?>
            <time class="mt-1 block text-sm text-slate-500" datetime="<?= $item->date()->toDate('c') ?>">
              <?= $item->date()->toDate('F j, Y') ?>
            </time>
          <?php endif ?>
        </li>
      <?php endforeach ?>
    </ul>
  <?php else: ?>
    <p class="mt-6 text-slate-400"><?= esc($empty ?? 'No items yet.') ?></p>
  <?php endif ?>
</article>
