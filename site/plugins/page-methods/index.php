<?php

/**
 * Local page methods for Panel info templates.
 *
 * The `info` option of a pagelist is resolved per item against the page and
 * the Dashboard pagelist labels resolve against the site, so these helpers
 * can keep the metadata in the Panel compact.
 */

Kirby::plugin('mandrasch/page-methods', [
	'pageMethods' => [
		// "(3)" when the page has published children, "" otherwise.
		// Drafts are not counted; use childrenAndDrafts() to include them.
		'subpageInfo' => function (): string {
			$count = $this->children()->count();

			return $count > 0 ? '(' . $count . ')' : '';
		},

		// " (3)" when the page has published children, "" otherwise.
		// Same count as subpageInfo, with the separating space for the
		// dynamic Dashboard pagelist labels.
		'subpageLabel' => function (): string {
			$count = $this->children()->count();

			return $count > 0 ? ' (' . $count . ')' : '';
		},
	],
]);
