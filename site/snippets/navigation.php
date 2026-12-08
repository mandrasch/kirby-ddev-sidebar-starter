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
 * Submenus are disclosure buttons, not hover panels (WAI-ARIA APG
 * Disclosure Navigation Menu): each item with children renders its link
 * plus a chevron button with aria-expanded, and src/index.css derives the
 * panel's visibility from that state. src/lib/nav.ts handles Escape,
 * focus and the mobile panel.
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
// submenu: indented block on mobile, dropdown panel from md up
$classes = $depth === 1
	? 'flex flex-col gap-1 px-6 py-4 text-sm text-body md:flex-row md:items-center md:gap-5 md:p-0'
	: 'mt-1 flex w-full basis-full flex-col gap-1 border-l border-line pl-3 text-sm text-body md:absolute md:right-0 md:top-full md:z-20 md:mt-0 md:w-auto md:basis-auto md:min-w-48 md:gap-0 md:rounded-md md:border md:border-line md:bg-page md:p-2 md:shadow-xl';

$itemIndex = 0;

?>
<ul<?= $id !== '' ? ' id="' . Str::esc($id, 'html') . '"' : '' ?> class="<?= $classes ?>">
	<?php foreach ($children as $item): ?>
		<?php
		$itemIndex++;
		$hasChildren = !empty($item['children']);
		$submenuId   = $prefix . '-' . $itemIndex;
		$submenuName = ($item['text'] ?? 'Submenu') . ' submenu';
		?>
		<li class="relative">
			<div class="flex flex-wrap items-center gap-1">
				<?php snippet('navigation_item', $item) ?>
				<?php if ($hasChildren): ?>
					<?php // The chevron is a disclosure, not a link: it controls the
						// nested list via aria-controls and is revealed by src/lib/nav.ts
						// so it does not appear (and do nothing) without JavaScript. ?>
					<button
						type="button"
						data-submenu-toggle
						aria-expanded="false"
						aria-controls="<?= Str::esc($submenuId, 'html') ?>"
						hidden
						class="group/sub inline-flex size-8 shrink-0 items-center justify-center rounded text-body transition hover:bg-subtle hover:text-ink focus-visible:ring-2 focus-visible:ring-ink focus-visible:outline-none"
					>
						<svg class="size-4 transition-transform group-aria-expanded/sub:rotate-180" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
							<path d="m6 9 6 6 6-6" />
						</svg>
						<span class="sr-only"><?= Str::esc($submenuName, 'html') ?></span>
					</button>
					<?php snippet('navigation', [
						'children' => $item['children'],
						'depth'    => $depth + 1,
						'id'       => $submenuId,
						'prefix'   => $submenuId,
					]) ?>
				<?php endif ?>
			</div>
		</li>
	<?php endforeach ?>
</ul>
