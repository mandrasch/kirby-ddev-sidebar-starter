<?php
$headline = $page->heroHeadline();

if ($headline->isEmpty()) {
    return;
}

$image   = $page->heroImage()->toFile();
$buttons = $page->heroButtons()->toBlocks();
?>
<section class="my-12">
  <div class="<?= $image ? 'grid gap-10 md:grid-cols-2 md:items-center' : '' ?>">
    <div>
      <?php if ($page->heroSubline()->isNotEmpty()): ?>
        <p class="text-sm font-semibold tracking-wide text-slate-400 uppercase">
          <?= $page->heroSubline()->esc() ?>
        </p>
      <?php endif ?>

      <h1 class="mt-3 text-4xl font-bold tracking-tight sm:text-5xl">
        <?= $headline->esc() ?>
      </h1>

      <?php if ($page->heroDescription()->isNotEmpty()): ?>
        <div class="mt-5 text-lg leading-relaxed text-slate-300 [&_p]:mb-4">
          <?= $page->heroDescription()->kt() ?>
        </div>
      <?php endif ?>

      <?php if ($buttons->isNotEmpty()): ?>
        <div class="mt-8 flex flex-wrap gap-3">
          <?php foreach ($buttons as $button): ?>
            <?= $button->toHtml() ?>
          <?php endforeach ?>
        </div>
      <?php endif ?>
    </div>

    <?php if ($image): ?>
      <figure class="order-first md:order-last">
        <?php snippet('image', [
            'image'         => $image,
            'alt'           => $image->alt()->value(),
            'srcset'        => 'hero',
            'sizes'         => '(min-width: 896px) 404px, (min-width: 768px) 50vw, 100vw',
            'loading'       => 'eager',
            'fetchpriority' => 'high',
            'class'         => 'w-full rounded-2xl border border-slate-800 object-cover',
        ]) ?>
      </figure>
    <?php endif ?>
  </div>
</section>
