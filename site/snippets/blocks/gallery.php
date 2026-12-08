<?php
$images = $block->images()->toFiles()->filter(
    fn ($image) => $image->width() && $image->height()
);

if ($images->isEmpty()) {
    return;
}
?>
<section class="my-8" data-block="gallery">
  <ul class="grid grid-cols-2 gap-3 sm:grid-cols-3">
    <?php foreach ($images as $image): ?>
      <?php
      $caption = $image->caption()->or($image->alt())->value() ?? '';
      ?>
      <li>
        <a
          href="<?= $image->url() ?>"
          data-gallery-item
          data-cropped="true"
          data-pswp-width="<?= $image->width() ?>"
          data-pswp-height="<?= $image->height() ?>"
          data-caption="<?= esc($caption, 'attr') ?>"
          class="group block overflow-hidden rounded-lg bg-slate-900 focus-visible:ring-2 focus-visible:ring-white focus-visible:outline-none"
        >
          <?php snippet('image', [
              'image'  => $image,
              'alt'    => $image->alt()->value(),
              'srcset' => 'card',
              'sizes'  => '(min-width: 896px) 270px, (min-width: 640px) 33vw, 50vw',
              'width'  => 600,
              'height' => 600,
              'class'  => 'aspect-square w-full object-cover motion-safe:transition motion-safe:group-hover:scale-105',
          ]) ?>
        </a>
      </li>
    <?php endforeach ?>
  </ul>
</section>
