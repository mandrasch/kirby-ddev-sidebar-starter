<?php if ($image = $block->image()->toFile()): ?>
  <figure class="my-8">
    <img
      src="<?= $image->url() ?>"
      alt="<?= $block->alt()->or($image->alt())->esc() ?>"
      class="w-full rounded-lg"
    >
    <?php if ($block->caption()->isNotEmpty()): ?>
      <figcaption class="mt-2 text-sm text-slate-400">
        <?= $block->caption()->html() ?>
      </figcaption>
    <?php endif ?>
  </figure>
<?php endif ?>
