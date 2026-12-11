<?php

/**
 * Local page methods for Panel info templates.
 *
 * The `info` option of a pagelist is resolved per item against the page, so
 * these helpers can keep the metadata under each page in the Dashboard
 * compact.
 */

Kirby::plugin('mandrasch/page-methods', [
	'pageMethods' => [
		// "(3)" when the page has published children, "" otherwise.
		// Drafts are not counted; use childrenAndDrafts() to include them.
		'subpageInfo' => function (): string {
			$count = $this->children()->count();

			return $count > 0 ? '(' . $count . ')' : '';
		},
	],
]);
