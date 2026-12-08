<?php

/**
 * Markup for the editable navigation (site/blueprints/site.yml, field
 * `navigation`). This overrides the snippet of the same name shipped by
 * the chrisbeluga/kirby-navigation plugin, so `toNavigationMarkup()`
 * and direct snippet calls both use the Tailwind markup below.
 *
 * @var array $children Nested items from $site->navigation()->toNavigationArray()
 * @var int|null $depth Nesting level of the items (1 = top level)
 * @var string|null $id Id for the rendered <ul>; the header passes
 *                     `site-menu` for the top level and submenu buttons
 *                     reference the nested lists via aria-controls
 * @var string|null $prefix Prefix for the ids of nested lists
 *
 * The markup supports one dropdown level (`levels: 2` in site.yml).
 * Deeper levels reuse the same disclosure buttons and positioning.
 *
 * Items with children are a single disclosure button (WAI-ARIA APG
 * Disclosure Navigation Menu): the whole title plus chevron expands the
 * submenu, there is no separate parent link. When such an item points at a
 * real URL, that page is added as the first "Overview" link inside the
 * submenu. src/index.css derives the panel's visibility from the
 * aria-expanded state, src/lib/nav.ts handles Escape, focus and the mobile
 * panel. The `#` URL is a CMS-only placeholder for a heading without its own
 * page and is never rendered as a link.
 */

use Kirby\Toolkit\Str;

if (!isset($children) || !is_array($children) || $children === []) {
	return;
}

// the stored "multilang" flag is not refreshed field data
if (isset($children['multilang'])) {
	return;
}

$depth  ??= 1;
$id     ??= '';
// A prefix derived from the items keeps nested ids unique when more than one
// navigation is rendered on the same page (e.g. header plus toNavigationMarkup()
// in a template) and stable between requests.
$prefix ??= 'submenu' . substr(md5(serialize($children)), 0, 6);

// top level: a row from md up, a column inside the mobile panel
// submenu: indented block on mobile; the dropdown positioning from md up is in
// src/index.css and only applies with JavaScript
$classes = $depth === 1
	? 'flex flex-col gap-1 px-6 py-6 text-sm text-body md:flex-row md:items-center md:gap-5 md:p-0'
	: 'mt-1 flex w-full basis-full flex-col gap-1 border-l border-line pl-3 text-sm text-body md:mt-0 md:w-auto md:basis-auto';

$itemIndex = 0;

?>
<ul<?= $id !== '' ? ' id="' . Str::esc($id, 'html') . '"' : '' ?> class="<?= $classes ?>">
	<?php foreach ($children as $item): ?>
		<?php
		$itemIndex++;
		$hasChildren = !empty($item['children']);
		$submenuId   = $prefix . '-' . $itemIndex;
		$url         = trim((string) ($item['url'] ?? ''));
		$hasOverview = $hasChildren && $url !== '' && $url !== '#';
		$submenuItems = $item['children'] ?? [];

		// The parent page stays reachable: add it as the first link of the
		// submenu. It inherits target and the current-page marker.
		if ($hasOverview) {
			$overviewAttributes = [];

			foreach (['target', 'aria-current'] as $attribute) {
				if (!empty($item['attributes'][$attribute])) {
					$overviewAttributes[$attribute] = $item['attributes'][$attribute];
				}
			}

			$overviewAttributes['aria-label'] = 'Overview: ' . ($item['text'] ?? '');

			array_unshift($submenuItems, [
				'url'        => $url,
				'anchor'     => $item['anchor'] ?? '',
				'text'       => 'Overview',
				'attributes' => $overviewAttributes,
				'children'   => [],
			]);
		}
		?>
		<li class="relative">
			<div class="flex flex-wrap items-center gap-1">
				<?php if ($hasChildren): ?>
					<?php // The whole title is the disclosure: one control, no link.
						// It is revealed by src/lib/nav.ts so it does not appear
						// (and do nothing) without JavaScript. ?>
					<button
						type="button"
						data-submenu-toggle
						aria-expanded="false"
						aria-controls="<?= Str::esc($submenuId, 'html') ?>"
						hidden
						class="group flex w-full cursor-pointer items-center justify-between gap-2 rounded py-2 text-left text-body transition hover:text-ink focus-visible:ring-2 focus-visible:ring-ink focus-visible:outline-none md:w-auto md:justify-start md:py-0"
					>
						<span><?= Str::esc($item['text'] ?? '', 'html') ?></span>
						<svg class="size-4 shrink-0 transition-transform duration-[250ms] ease-out group-aria-expanded:rotate-180" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
							<path d="m6 9 6 6 6-6" />
						</svg>
					</button>
					<?php snippet('navigation', [
						'children' => $submenuItems,
						'depth'    => $depth + 1,
						'id'       => $submenuId,
						'prefix'   => $submenuId,
					]) ?>
				<?php else: ?>
					<?php snippet('navigation_item', $item) ?>
				<?php endif ?>
			</div>
		</li>
	<?php endforeach ?>
</ul>
