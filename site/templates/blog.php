<?php snippet('header') ?>

<article>
  <h1 class="text-4xl font-bold tracking-tight"><?= $page->title()->esc() ?></h1>

  <?php if ($page->children()->listed()->isNotEmpty()): ?>
    <ul class="mt-10 divide-y divide-slate-800">
      <?php foreach ($page->children()->listed()->sortBy('date', 'desc') as $post): ?>
        <li class="py-5">
          <a href="<?= $post->url() ?>" class="text-xl font-semibold hover:text-white">
            <?= $post->title()->esc() ?>
          </a>
          <?php if ($post->date()->isNotEmpty()): ?>
            <time class="mt-1 block text-sm text-slate-500" datetime="<?= $post->date()->toDate('c') ?>">
              <?= $post->date()->toDate('F j, Y') ?>
            </time>
          <?php endif ?>
        </li>
      <?php endforeach ?>
    </ul>
  <?php else: ?>
    <p class="mt-6 text-slate-400">No blog posts yet.</p>
  <?php endif ?>
</article>

<?php snippet('footer') ?>
