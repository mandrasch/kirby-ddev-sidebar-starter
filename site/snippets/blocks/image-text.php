<?php
$image         = $block->image()->toFile();
$imagePosition = $block->imagePosition()->or('left')->value();
$background    = $block->background()->or('none')->value();

$themes = [
    'none' => [
        'section' => '',
        'heading' => 'text-slate-100',
        'body'    => 'text-slate-300',
    ],
    'muted' => [
        'section' => 'rounded-2xl border border-slate-800 bg-slate-900 p-6 sm:p-10',
        'heading' => 'text-slate-100',
        'body'    => 'text-slate-300',
    ],
    'accent' => [
        'section' => 'rounded-2xl border border-indigo-900 bg-indigo-950 p-6 sm:p-10',
        'heading' => 'text-indigo-50',
        'body'    => 'text-indigo-100/80',
    ],
    'light' => [
        'section' => 'rounded-2xl bg-slate-100 p-6 text-slate-900 sm:p-10',
        'heading' => 'text-slate-900',
        'body'    => 'text-slate-700',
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
