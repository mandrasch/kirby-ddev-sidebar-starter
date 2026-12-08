<?php

/**
 * One link of the editable navigation. Overrides the snippet of the same
 * name from the chrisbeluga/kirby-navigation plugin.
 *
 * @var string $url
 * @var string $text
 * @var string $anchor
 * @var array $attributes title, target, class, aria-current
 * @var int $depth 1 = top level, 2 = dropdown
 */

use Kirby\Cms\Html;

$depth      ??= 1;
$attributes ??= [];

$class = $depth === 1
	? 'block w-full cursor-pointer rounded py-2 hover:text-ink focus-visible:ring-2 focus-visible:ring-ink focus-visible:outline-none md:w-auto md:py-0'
	: 'block w-full cursor-pointer rounded px-3 py-2 hover:bg-subtle hover:text-ink focus-visible:bg-subtle focus-visible:ring-2 focus-visible:ring-ink focus-visible:outline-none';

$attributes['class'] = trim(($attributes['class'] ?? '') . ' ' . $class);

if (($attributes['target'] ?? null) === '_blank') {
	$attributes['rel'] ??= 'noopener noreferrer';
}

echo Html::tag('a', $text ?? '', array_merge([
	'href' => ($url ?? '') . ($anchor ?? ''),
], $attributes));
