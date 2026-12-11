<?php

/**
 * Meta navigation: the utility bar above the main header navigation.
 *
 * Entries come from the `metaNavigation` structure in
 * site/blueprints/site.yml. They are not tied to the page tree: a page link
 * is stored as a `page://` UUID and resolved with `toUrl()`, so it survives
 * slug changes; `tel:`, `mailto:` and absolute URLs pass through unchanged.
 *
 * The snippet renders nothing while the field is empty or all entries are
 * invalid, so the utility bar does not leave an empty border behind.
 *
 * @var Kirby\Cms\Site $site
 */

use Kirby\Cms\Html;

$entries = [];

foreach ($site->metaNavigation()->toStructure() as $entry) {
	$label = trim((string) $entry->label()->value());
	$value = trim((string) $entry->link()->value());

	if ($label === '' || $value === '') {
		continue;
	}

	$icon = (string) $entry->icon()->value();
	$href = null;

	// A phone number is normalized to a tel: link whether it was entered
	// with the scheme or as a plain number.
	if ($icon === 'phone') {
		$number = preg_replace('/^tel:/i', '', $value);
		$href   = 'tel:' . preg_replace('/[^\d+]/', '', $number);
	} else {
		$href = $entry->link()->toUrl();
	}

	if ($href === null || $href === '') {
		continue;
	}

	$entries[] = [
		'label'  => $label,
		'href'   => $href,
		'icon'   => $icon,
		'style'  => (string) $entry->style()->value(),
		'target' => $entry->target()->toBool(),
	];
}

if ($entries === []) {
	return;
}

// Tabler icons (MIT), matching the stroke style of the header controls.
$icon = function (string $name): string {
	return match ($name) {
		'phone' => '<svg class="size-3.5 shrink-0 text-red-600 dark:text-red-400" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 4h4l2 5-2.5 1.5a11 11 0 0 0 5 5L15 13l5 2v4a2 2 0 0 1-2 2A16 16 0 0 1 3 6a2 2 0 0 1 2-2" /></svg>',
		'heart' => '<svg class="size-3.5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M19.5 12.572 12 20l-7.5-7.428A5 5 0 1 1 12 6.006a5 5 0 1 1 7.5 6.566" /></svg>',
		'login' => '<svg class="size-3.5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M15 8v-2a2 2 0 0 0-2-2H7a2 2 0 0 0-2 2v12a2 2 0 0 0 2 2h6a2 2 0 0 0 2-2v-2" /><path d="M21 12H11" /><path d="m15 8 4 4-4 4" /></svg>',
		default => '',
	};
};
?>
<div class="border-b border-line bg-surface">
  <div class="mx-auto flex max-w-4xl flex-wrap items-center justify-end gap-x-5 gap-y-2 px-6 py-2 text-xs text-body">
    <nav aria-label="Meta navigation">
      <ul role="list" class="flex flex-wrap items-center justify-end gap-x-5 gap-y-2">
        <?php foreach ($entries as $entry): ?>
          <?php
          $attributes = [
              'href'  => $entry['href'],
              'class' => $entry['style'] === 'button'
                  ? 'inline-flex items-center gap-1.5 rounded-lg bg-inverse px-3 py-1.5 font-semibold text-on-inverse transition hover:bg-inverse/90 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ink focus-visible:ring-offset-2 focus-visible:ring-offset-surface'
                  : 'inline-flex items-center gap-1.5 transition hover:text-ink focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ink',
          ];

          if ($entry['target'] === true) {
              $attributes['target'] = '_blank';
              $attributes['rel']    = 'noopener noreferrer';
          }

          $content = $icon($entry['icon']) . '<span>' . esc($entry['label']) . '</span>';
          ?>
          <?php // The array content keeps the inline SVG raw; Html::tag only
                // escapes string content. The label itself is escaped above. ?>
          <li><?= Html::tag('a', [$content], $attributes) ?></li>
        <?php endforeach ?>
      </ul>
    </nav>
  </div>
</div>
