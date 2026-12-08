<?php
$image         = $block->image()->toFile();
$imagePosition = $block->imagePosition()->or('left')->value();
$background    = $block->background()->or('none')->value();

$themes = [
    'none' => [
        'section' => '',
        'heading' => 'text-ink',
        'body'    => 'text-body',
    ],
    'muted' => [
        'section' => 'rounded-2xl border border-line bg-surface p-6 sm:p-10',
        'heading' => 'text-ink',
        'body'    => 'text-body',
    ],
    'accent' => [
        // Intentionally dark in both themes: a coloured callout on a light page.
        'section' => 'rounded-2xl border border-indigo-900 bg-indigo-950 p-6 sm:p-10',
        'heading' => 'text-indigo-50',
        'body'    => 'text-indigo-100/80',
    ],
    'light' => [
        'section' => 'rounded-2xl bg-inverse p-6 text-on-inverse sm:p-10',
        'heading' => 'text-on-inverse',
        'body'    => 'text-on-inverse/75',
    ],
];

$theme              = $themes[$background] ?? $themes['none'];
$imageRight         = $imagePosition === 'right';
$hasSectionHeadline = $block->sectionHeadline()->isNotEmpty();
$headlineTag        = $hasSectionHeadline ? 'h3' : 'h2';
?>
<section class="my-12 <?= $theme['section'] ?>">
  <?php if ($hasSectionHeadline): ?>
    <h2 class="mb-8 text-2xl font-bold tracking-tight <?= $theme['heading'] ?>">
      <?= $block->sectionHeadline()->esc() ?>
    </h2>
  <?php endif ?>

  <div class="<?= $image ? 'grid gap-8 md:grid-cols-2 md:items-center' : '' ?>">
    <?php if ($image): ?>
      <figure class="<?= $imageRight ? 'md:order-2' : '' ?>">
        <?php snippet('image', [
            'image'  => $image,
            'alt'    => $image->alt()->value(),
            'srcset' => 'image-text',
            'sizes'  => '(min-width: 896px) 404px, (min-width: 768px) 50vw, 100vw',
            'width'  => 800,
            'height' => 600,
            'class'  => 'aspect-[4/3] w-full rounded-xl object-cover',
        ]) ?>
      </figure>
    <?php endif ?>

    <div class="<?= $imageRight ? 'md:order-1' : '' ?>">
      <<?= $headlineTag ?> class="text-2xl font-bold tracking-tight <?= $theme['heading'] ?>">
        <?= $block->headline()->esc() ?>
      </<?= $headlineTag ?>>

      <?php if ($block->text()->isNotEmpty()): ?>
        <div class="mt-4 leading-relaxed <?= $theme['body'] ?> [&_p]:mb-4">
          <?= $block->text()->kt() ?>
        </div>
      <?php endif ?>
    </div>
  </div>
</section>
