<?php

/**
 * Direct subpages of a Default page, rendered as links below the content.
 *
 * The recursive `subpages` pagelist on site/blueprints/pages/default.yml
 * lets editors nest pages to any depth. This snippet only lists the current
 * page's direct children; every child page lists its own children again.
 *
 * @var Kirby\Cms\Page $page
 */

$items = $page->children()->listed();

if ($items->isEmpty()) {
    return;
}

?>
<nav aria-labelledby="subpages-heading" class="mt-12 border-t border-line pt-8">
  <h2 id="subpages-heading" class="text-xl font-semibold tracking-tight">Subpages</h2>
  <ul class="mt-4 grid gap-2 sm:grid-cols-2">
    <?php foreach ($items as $item): ?>
      <li>
        <a
          href="<?= $item->url() ?>"
          class="group flex items-center justify-between gap-3 rounded-lg border border-line bg-surface px-4 py-3 text-sm transition hover:border-line-strong hover:bg-subtle focus-visible:ring-2 focus-visible:ring-ink focus-visible:outline-none"
        >
          <span class="font-medium"><?= $item->title()->esc() ?></span>
          <svg class="size-4 shrink-0 text-muted transition group-hover:translate-x-0.5 group-hover:text-ink" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
            <path d="m9 18 6-6-6-6" />
          </svg>
        </a>
      </li>
    <?php endforeach ?>
  </ul>
</nav>
