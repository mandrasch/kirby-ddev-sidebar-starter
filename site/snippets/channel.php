<?php // Channel index: hero, optional intro and the published children as
      // cards. Expects $empty — the fallback text when the channel is empty.
      // Optional $search: true adds a title filter (?q=) above the list.
      // The hero is a page-level section; index pages deliberately have no
      // free-form blocks. Sorting matches the Panel lists (date desc). ?>

<?php
$intro         = $page->intro();
$searchEnabled = (bool) ($search ?? false);
$rawQuery      = $searchEnabled ? get('q') : null;
$query         = is_string($rawQuery) ? Str::substr(trim($rawQuery), 0, 100) : '';
$isSearch      = $searchEnabled && Str::length($query) >= 2;

$items = $page->children()->listed()->sortBy('date', 'desc');

// Kirby's built-in collection search (no plugin) is case-insensitive and
// needs at least two characters. Restrict it to titles and keep the
// channel's date order so a filtered list still matches the Panel lists
// (sortBy: date desc).
if ($isSearch) {
    $items = $items
        ->search($query, ['fields' => ['title']])
        ->sortBy('date', 'desc');
}

// 12 cards per page = four full rows on the lg 3-column grid.
$items      = $items->paginate(12);
$pagination = $items->pagination();
$hasHero    = $page->heroHeadline()->isNotEmpty();
$title      = $page->title()->value();
$searchId   = 'search-' . $page->slug();
?>

<article>
  <?php if ($hasHero): ?>
    <?php snippet('hero') ?>
  <?php else: ?>
    <h1 class="text-4xl font-bold tracking-tight"><?= $page->title()->esc() ?></h1>
  <?php endif ?>

  <?php if ($intro->isNotEmpty()): ?>
    <div class="mt-8 text-lg leading-relaxed text-body [&_p]:mb-4">
      <?= $intro->kt() ?>
    </div>
  <?php endif ?>

  <?php if ($searchEnabled): ?>
    <form
      action="<?= $page->url() ?>"
      method="get"
      role="search"
      class="mt-8 flex flex-wrap items-center gap-3"
    >
      <label for="<?= esc($searchId, 'attr') ?>" class="sr-only">Search <?= esc($title) ?></label>
      <input
        id="<?= esc($searchId, 'attr') ?>"
        type="search"
        name="q"
        value="<?= esc($query) ?>"
        minlength="2"
        placeholder="Search <?= esc($title) ?>…"
        class="w-full max-w-sm rounded-lg border border-line bg-surface px-4 py-2.5 text-sm text-ink placeholder:text-muted focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ink focus-visible:ring-offset-2 focus-visible:ring-offset-page"
      >
      <button
        type="submit"
        class="inline-flex items-center justify-center rounded-lg bg-inverse px-5 py-2.5 text-sm font-semibold text-on-inverse transition hover:bg-inverse/90 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ink focus-visible:ring-offset-2 focus-visible:ring-offset-page"
      >
        Search
      </button>
      <?php if ($query !== ''): ?>
        <a href="<?= $page->url() ?>" class="text-sm font-semibold text-body hover:text-ink">
          Clear
        </a>
      <?php endif ?>
    </form>
  <?php endif ?>

  <?php if ($isSearch && $pagination->total() > 0): ?>
    <p class="mt-6 text-sm text-muted">
      <?= $pagination->total() ?> result<?= $pagination->total() === 1 ? '' : 's' ?>
      for “<?= esc($query) ?>”
    </p>
  <?php endif ?>

  <?php if ($items->isNotEmpty()): ?>
    <ul class="mt-10 grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
      <?php foreach ($items as $item): ?>
        <?php snippet('entry-card', ['item' => $item, 'headingLevel' => 'h2']) ?>
      <?php endforeach ?>
    </ul>

    <?php snippet('pagination', ['pagination' => $pagination]) ?>
  <?php else: ?>
    <p class="mt-6 text-muted">
      <?php if ($isSearch): ?>
        No results for “<?= esc($query) ?>”.
        <a href="<?= $page->url() ?>" class="font-semibold text-body underline underline-offset-2 hover:text-ink">
          Clear the search
        </a>
      <?php else: ?>
        <?= esc($empty ?? 'No items yet.') ?>
      <?php endif ?>
    </p>
  <?php endif ?>
</article>
