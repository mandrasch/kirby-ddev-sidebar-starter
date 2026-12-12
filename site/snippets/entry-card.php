<?php // Shared entry card for channel index pages and the latest-entries block.
      // Expects $item (a page) and optional $showImage / $headingLevel.
      // Renders an <li>, so it must be called inside a <ul>. ?>

<?php
$showImage    = $showImage ?? true;
$headingLevel = $headingLevel ?? 'h3';
$headingLevel = in_array($headingLevel, ['h2', 'h3', 'h4'], true) ? $headingLevel : 'h3';
$cover        = $item->cover()->toFile();
?>
<li>
  <a
    href="<?= $item->url() ?>"
    class="group flex h-full flex-col overflow-hidden rounded-xl border border-line bg-surface transition hover:border-line-strong focus-visible:ring-2 focus-visible:ring-ink focus-visible:ring-offset-2 focus-visible:ring-offset-page focus-visible:outline-none"
  >
    <?php if ($showImage): ?>
      <?php if ($cover): ?>
        <?php snippet('image', [
            'image'  => $cover,
            'alt'    => $cover->alt()->value(),
            'srcset' => 'card',
            'sizes'  => '(min-width: 896px) 270px, (min-width: 640px) 50vw, 100vw',
            'width'  => 800,
            'height' => 450,
            'class'  => 'aspect-[16/9] w-full object-cover motion-safe:transition motion-safe:group-hover:scale-[1.02]',
        ]) ?>
      <?php else: ?>
        <div class="flex aspect-[16/9] items-center justify-center bg-gradient-to-br from-line to-surface">
          <svg
            xmlns="http://www.w3.org/2000/svg"
            fill="none"
            viewBox="0 0 24 24"
            stroke-width="1.5"
            stroke="currentColor"
            class="size-10 text-muted"
            aria-hidden="true"
          >
            <path
              stroke-linecap="round"
              stroke-linejoin="round"
              d="M12 7.5h1.5m-1.5 3h1.5m-7.5 3h7.5m-7.5 3h7.5m3-9h3.375c.621 0 1.125.504 1.125 1.125V18a2.25 2.25 0 0 1-2.25 2.25M16.5 7.5V18a2.25 2.25 0 0 0 2.25 2.25M16.5 7.5V4.875c0-.621-.504-1.125-1.125-1.125H4.125C3.504 3.75 3 4.254 3 4.875V18a2.25 2.25 0 0 0 2.25 2.25h13.5M6 7.5h3v3H6v-3Z"
            />
          </svg>
        </div>
      <?php endif ?>
    <?php endif ?>

    <div class="flex flex-1 flex-col p-5">
      <?php if ($item->date()->isNotEmpty()): ?>
        <time class="text-xs text-muted" datetime="<?= $item->date()->toDate('c') ?>">
          <?= $item->date()->toDate('F j, Y') ?>
        </time>
      <?php endif ?>

      <<?= $headingLevel ?> class="mt-2 text-lg font-semibold group-hover:text-ink">
        <?= $item->title()->esc() ?>
      </<?= $headingLevel ?>>
    </div>
  </a>
</li>
