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
      $alt = $image->alt()->or($image->filename())->value();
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
          <img
            src="<?= $image->url() ?>"
            alt="<?= esc($alt, 'attr') ?>"
            width="<?= $image->width() ?>"
            height="<?= $image->height() ?>"
            loading="lazy"
            decoding="async"
            class="aspect-square w-full object-cover motion-safe:transition motion-safe:group-hover:scale-105"
          >
        </a>
      </li>
    <?php endforeach ?>
  </ul>
</section>
