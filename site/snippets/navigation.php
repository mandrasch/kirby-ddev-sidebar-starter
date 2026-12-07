<?php

/**
 * Markup for the editable navigation (site/blueprints/site.yml, field
 * `navigation`). This overrides the snippet of the same name shipped by
 * the chrisbeluga/kirby-navigation plugin, so `toNavigationMarkup()`
 * and direct snippet calls both use the Tailwind markup below.
 *
 * @var array $children Nested items from $site->navigation()->toNavigationArray()
 * @var int|null $depth Nesting level of the items (1 = top level)
 *
 * The markup supports one dropdown level (`levels: 2` in site.yml).
 * Deeper levels would reuse the dropdown panel styling and need their
 * own positioning.
 */

if (!isset($children) || !is_array($children) || $children === []) {
	return;
}

// the stored "multilang" flag is not refreshed field data
if (isset($children['multilang'])) {
	return;
}

$depth ??= 1;

// top level: horizontal row; submenu: dropdown panel
$classes = $depth === 1
	? 'flex items-center gap-5 text-sm text-slate-300'
	: 'absolute right-0 top-full z-20 hidden min-w-48 flex-col rounded-md border border-slate-800 bg-slate-950 p-2 shadow-xl group-hover:flex group-focus-within:flex';

?>
<ul class="<?= $classes ?>">
	<?php foreach ($children as $item): ?>
		<?php $hasChildren = !empty($item['children']); ?>
		<li class="<?= $depth === 1 && $hasChildren ? 'group relative' : '' ?>">
			<?php snippet('navigation_item', $item) ?>
			<?php if ($hasChildren): ?>
				<?php snippet('navigation', ['children' => $item['children'], 'depth' => $depth + 1]) ?>
			<?php endif ?>
		</li>
	<?php endforeach ?>
</ul>
