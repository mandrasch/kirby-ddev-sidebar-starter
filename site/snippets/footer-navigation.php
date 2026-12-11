<?php

/**
 * Bottom navigation: utility links above the copyright row.
 *
 * Entries come from the `footerNavigation` structure in
 * site/blueprints/site.yml. Page links are stored as `page://` UUIDs and
 * resolved with `toUrl()`, so they survive slug changes; `tel:`, `mailto:`
 * and absolute URLs pass through unchanged. The snippet renders nothing
 * while the field is empty or all entries are invalid.
 *
 * @var Kirby\Cms\Site $site
 */

use Kirby\Cms\Html;

$entries = [];

foreach ($site->footerNavigation()->toStructure() as $entry) {
	$label = trim((string) $entry->label()->value());
	$href  = $entry->link()->toUrl();

	if ($label === '' || $href === null || $href === '') {
		continue;
	}

	$entries[] = [
		'label'  => $label,
		'href'   => $href,
		'target' => $entry->target()->toBool(),
	];
}

if ($entries === []) {
	return;
}
?>
<nav aria-label="Footer navigation" class="border-b border-line">
  <ul role="list" class="mx-auto flex max-w-4xl flex-wrap items-center gap-x-5 gap-y-2 px-6 py-4 text-sm text-body">
    <?php foreach ($entries as $entry): ?>
      <?php
      $attributes = [
          'href'  => $entry['href'],
          'class' => 'transition hover:text-ink focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ink',
      ];

      if ($entry['target'] === true) {
          $attributes['target'] = '_blank';
          $attributes['rel']    = 'noopener noreferrer';
      }
      ?>
      <li><?= Html::tag('a', $entry['label'], $attributes) ?></li>
    <?php endforeach ?>
  </ul>
</nav>
