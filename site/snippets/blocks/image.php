<?php if ($image = $block->image()->toFile()): ?>
  <figure class="my-8">
    <?php snippet('image', [
        'image'  => $image,
        'alt'    => $block->alt()->or($image->alt())->value(),
        'srcset' => 'default',
        'sizes'  => '(min-width: 896px) 848px, 100vw',
        'class'  => 'w-full rounded-lg',
    ]) ?>
    <?php if ($block->caption()->isNotEmpty()): ?>
      <figcaption class="mt-2 text-sm text-slate-400">
        <?= $block->caption()->html() ?>
      </figcaption>
    <?php endif ?>
  </figure>
<?php endif ?>
