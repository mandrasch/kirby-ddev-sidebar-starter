<?php
$hero = $hero ?? null;

if (!$hero || $hero->headline()->isEmpty()) {
    return;
}

$image     = $hero->image()->toFile();
$primary   = $hero->primaryButton()->toObject();
$secondary = $hero->secondaryButton()->toObject();

$primaryText   = trim((string) $primary->text()->value());
$primaryUrl    = (string) $primary->link()->toUrl();
$secondaryText = trim((string) $secondary->text()->value());
$secondaryUrl  = (string) $secondary->link()->toUrl();

$hasButtons = ($primaryText !== '' && $primaryUrl !== '')
    || ($secondaryText !== '' && $secondaryUrl !== '');
?>
<section class="my-12">
  <div class="<?= $image ? 'grid gap-10 md:grid-cols-2 md:items-center' : '' ?>">
    <div>
      <?php if ($hero->subline()->isNotEmpty()): ?>
        <p class="text-sm font-semibold tracking-wide text-slate-400 uppercase">
          <?= $hero->subline()->esc() ?>
        </p>
      <?php endif ?>

      <h1 class="mt-3 text-4xl font-bold tracking-tight sm:text-5xl">
        <?= $hero->headline()->esc() ?>
      </h1>

      <?php if ($hero->description()->isNotEmpty()): ?>
        <div class="mt-5 text-lg leading-relaxed text-slate-300 [&_p]:mb-4">
          <?= $hero->description()->kt() ?>
        </div>
      <?php endif ?>

      <?php if ($hasButtons): ?>
        <div class="mt-8 flex flex-wrap gap-3">
          <?php snippet('button', [
            'text'  => $primaryText,
            'url'   => $primaryUrl,
            'style' => $primary->style()->or('primary')->value(),
          ]) ?>
          <?php snippet('button', [
            'text'  => $secondaryText,
            'url'   => $secondaryUrl,
            'style' => $secondary->style()->or('secondary')->value(),
          ]) ?>
        </div>
      <?php endif ?>
    </div>

    <?php if ($image): ?>
      <figure class="order-first md:order-last">
        <img
          src="<?= $image->url() ?>"
          alt="<?= $image->alt()->or($image->filename())->esc() ?>"
          width="<?= $image->width() ?>"
          height="<?= $image->height() ?>"
          loading="eager"
          decoding="async"
          class="w-full rounded-2xl border border-slate-800 object-cover"
        >
      </figure>
    <?php endif ?>
  </div>
</section>
