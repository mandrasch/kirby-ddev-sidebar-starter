<?php // Shared numbered pagination for channel index pages (and other
      // lists). Expects $pagination — the object attached by ->paginate().
      // Kirby 6 rejects out-of-range page numbers in the URL with a 404
      // before this renders (Toolkit\Pagination::$validate), so there is
      // no empty-page state to handle here. Links inherit the current
      // query string, so a filtered list keeps its ?q= term while paging. ?>

<?php
if (!$pagination->hasPages()) {
    return;
}

$itemClass = 'inline-flex h-10 min-w-10 items-center justify-center rounded-lg border border-line bg-surface px-3 text-sm font-medium text-body transition hover:border-line-strong hover:text-ink focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ink focus-visible:ring-offset-2 focus-visible:ring-offset-page';
$currentClass = 'inline-flex h-10 min-w-10 items-center justify-center rounded-lg border border-inverse bg-inverse px-3 text-sm font-semibold text-on-inverse';
$disabledClass = 'inline-flex h-10 min-w-10 items-center justify-center rounded-lg border border-line bg-surface px-3 text-sm font-medium text-muted opacity-40';
?>

<nav aria-label="Pagination" class="mt-12 flex flex-col items-center gap-4">
  <ul class="flex flex-wrap items-center justify-center gap-2">
    <li>
      <?php if ($pagination->hasPrevPage()): ?>
        <a href="<?= $pagination->prevPageUrl() ?>" rel="prev" class="<?= $itemClass ?>">
          <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="size-4" aria-hidden="true">
            <path d="m15 18-6-6 6-6" />
          </svg>
          <span class="sr-only">Previous page</span>
        </a>
      <?php else: ?>
        <span class="<?= $disabledClass ?>" aria-hidden="true">
          <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="size-4">
            <path d="m15 18-6-6 6-6" />
          </svg>
        </span>
      <?php endif ?>
    </li>

    <?php foreach ($pagination->range(5) as $number): ?>
      <li>
        <?php if ($number === $pagination->page()): ?>
          <span aria-current="page" class="<?= $currentClass ?>"><?= $number ?></span>
        <?php else: ?>
          <a href="<?= $pagination->pageUrl($number) ?>" class="<?= $itemClass ?>"><?= $number ?></a>
        <?php endif ?>
      </li>
    <?php endforeach ?>

    <li>
      <?php if ($pagination->hasNextPage()): ?>
        <a href="<?= $pagination->nextPageUrl() ?>" rel="next" class="<?= $itemClass ?>">
          <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="size-4" aria-hidden="true">
            <path d="m9 18 6-6-6-6" />
          </svg>
          <span class="sr-only">Next page</span>
        </a>
      <?php else: ?>
        <span class="<?= $disabledClass ?>" aria-hidden="true">
          <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="size-4">
            <path d="m9 18 6-6-6-6" />
          </svg>
        </span>
      <?php endif ?>
    </li>
  </ul>

  <p class="text-sm text-muted">
    Page <?= $pagination->page() ?> of <?= $pagination->pages() ?>
  </p>
</nav>
