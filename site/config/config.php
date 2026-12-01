<?php

// Vite writes a `.dev` file while the dev server is running.
// Staticache must not serve or write cached pages in that mode,
// because the HTML would contain Vite dev-server URLs.
$viteDev = file_exists(__DIR__ . '/../../.dev');

return [
    'panel' => [
        'menu' => [
            'site' => [
                // The site dashboard is the pages overview in this project
                'icon'  => 'page',
                'label' => 'Pages',
                // Keep the Pages entry inactive while viewing the Notes channel
                'current' => fn (string $current): bool =>
                    $current === 'site' &&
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
        ],
    ],
];
