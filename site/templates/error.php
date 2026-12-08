<?php snippet('header') ?>

<article class="py-16 text-center">
  <p class="text-sm font-semibold uppercase tracking-widest text-muted">
    <?= $errorCode ?? 404 ?>
  </p>
  <h1 class="mt-4 text-4xl font-bold tracking-tight"><?= $page->title()->esc() ?></h1>
  <?php if ($page->text()->isNotEmpty()): ?>
    <div class="mx-auto mt-4 max-w-prose text-body leading-relaxed [&_a]:underline">
      <?= $page->text() ?>
    </div>
  <?php endif ?>
  <a href="<?= url() ?>" class="mt-8 inline-block rounded-lg bg-inverse px-4 py-2 text-sm font-semibold text-on-inverse hover:bg-inverse/90">
    Back to the site
  </a>
</article>

<?php snippet('footer') ?>
