<?php

// Vite writes a `.dev` file while the dev server is running.
// Staticache must not serve or write cached pages in that mode,
// because the HTML would contain Vite dev-server URLs.
$viteDev = file_exists(__DIR__ . '/../../.dev');

return [
    'panel' => [
        'menu' => [
            'site' => [
                // Restore the original site dashboard button
                'current' => fn (string $current): bool =>
                    $current === 'site' &&
                    in_array(kirby()->path(), ['', 'site'], true),
            ],
            'pages' => [
                'icon'  => 'page',
                'label' => 'Pages',
                'link'  => 'pages/pages',
                'current' => fn (string $current): bool =>
                    str_starts_with(kirby()->path(), 'pages/') &&
                    str_contains(kirby()->path(), 'pages/notes') === false,
            ],
            'notes' => [
                'icon'  => 'book',
                'label' => 'Notes',
                'link'  => 'pages/notes',
                'current' => fn (string $current): bool =>
                    str_contains(kirby()->path(), 'pages/notes'),
            ],
            '-',
            'users',
            'system',
        ],
    ],
    'cache' => [
        'pages' => [
            'active' => $viteDev === false,
            'type'   => 'static',
            // The Pages page is a Panel utility and redirects on the frontend
            'ignore' => fn ($page) => $page->intendedTemplate()->name() === 'pages',
        ],
    ],
];
