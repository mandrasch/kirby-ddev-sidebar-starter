<?php

/**
 * Main navigation generated from the page tree.
 *
 * Listed top-level pages (minus Home) are the main items. Their listed
 * direct children with the Default template form the dropdown; channel
 * entries (blog posts, projects, references, offices, products) use their
 * own templates and never appear there. The order follows the page sort
 * order: drag pages in the Dashboard pages list and the Subpages list.
 *
 * The header renders two levels. Deeper pages are linked from each page's
 * Subpages list.
 *
 * @var Kirby\Cms\Site $site
 * @var Kirby\Cms\Page|null $page
 */

$current = $page ?? null;
$items   = [];

foreach ($site->children()->listed() as $item) {
	if ($item->isHomePage()) {
		continue;
	}

	$children = [];

	foreach ($item->children()->listed() as $child) {
		if ($child->intendedTemplate()->name() !== 'default') {
			continue;
		}

		$children[] = [
			'url'        => $child->url(),
			'text'       => $child->title()->value(),
			'attributes' => $current !== null && $child->is($current) ? ['aria-current' => 'page'] : [],
			'anchor'     => '',
			'children'   => [],
		];
	}

	$items[] = [
		'url'        => $item->url(),
		'text'       => $item->title()->value(),
		'attributes' => $current !== null && $item->is($current) ? ['aria-current' => 'page'] : [],
		'anchor'     => '',
		'children'   => $children,
	];
}

if ($items === []) {
	// Keep the id referenced by the mobile toggle's aria-controls valid.
	echo '<ul id="site-menu" class="flex flex-col gap-1 px-6 py-6 text-sm text-body md:flex-row md:items-center md:gap-5 md:p-0"></ul>';

	return;
}

snippet('navigation', ['children' => $items, 'id' => 'site-menu']);
