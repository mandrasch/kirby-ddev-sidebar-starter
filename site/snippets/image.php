<?php // Shared responsive image tag. Expects $image (a Kirby file).
      // Optional: $alt, $class, $sizes, $srcset, $width, $height,
      // $loading, $decoding and $fetchpriority. ?>

<?php
$alt          = (string) ($alt ?? '');
$class        = (string) ($class ?? '');
$sizes        = $sizes ?? null;
$srcsetName   = $srcset ?? 'default';
$loading      = $loading ?? 'lazy';
$decoding     = $decoding ?? 'async';
$width        = $width ?? $image->width();
$height       = $height ?? $image->height();

// Never upscale: drop configured widths larger than the original file.
$srcsetWidths = [];
if ($image->isResizable()) {
    $srcsetWidths = array_values(array_filter(
        (array) kirby()->option('thumbs.srcsets.' . $srcsetName, []),
        fn ($width) => is_int($width) && $width <= $image->width()
    ));
}
$srcset = $srcsetWidths !== [] ? $image->srcset($srcsetWidths) : null;
?>
<img
  src="<?= $image->url() ?>"
  <?php if ($srcset): ?>
  srcset="<?= $srcset ?>"
  <?php endif ?>
  <?php if ($sizes): ?>
  sizes="<?= $sizes ?>"
  <?php endif ?>
  alt="<?= esc($alt) ?>"
  width="<?= $width ?>"
  height="<?= $height ?>"
  loading="<?= $loading ?>"
  decoding="<?= $decoding ?>"
  <?php if (isset($fetchpriority)): ?>
  fetchpriority="<?= esc($fetchpriority, 'attr') ?>"
  <?php endif ?>
  class="<?= $class ?>"
>
