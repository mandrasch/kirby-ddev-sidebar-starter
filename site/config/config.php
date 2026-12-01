<?php

// Load .env values before Kirby parses the configuration.
// bnomei/kirby3-dotenv normally loads the file after config.php,
// so we initialize it manually here to use APP_URL,
// KIRBY_DEBUG and KIRBY_CACHE directly in the config.
require_once __DIR__ . '/../plugins/kirby3-dotenv/global.php';
loadenv([
    'dir' => dirname(__DIR__, 2),
    'file' => '.env',
]);

$viteDev = file_exists(__DIR__ . '/../../.dev');
$appUrl = env('APP_URL') ?: null;
$debug = filter_var(env('KIRBY_DEBUG', false), FILTER_VALIDATE_BOOLEAN);
$kirbyCache = filter_var(env('KIRBY_CACHE', true), FILTER_VALIDATE_BOOLEAN);

return [
    'debug' => $debug,
    'url' => $appUrl,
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
                'link'  => 'pages/overview',
                'current' => fn (string $current): bool =>
                    str_starts_with(kirby()->path(), 'pages/') &&
                    str_contains(kirby()->path(), 'pages/blog') === false,
            ],
            'blog' => [
                'icon'  => 'book',
                'label' => 'Blog',
                'link'  => 'pages/blog',
                'current' => fn (string $current): bool =>
                    str_contains(kirby()->path(), 'pages/blog'),
            ],
            '-',
            'users',
            'system',
        ],
    ],
    'cache' => [
        'pages' => [
            'active' => $kirbyCache && $viteDev === false,
            'type'   => 'static',
            // The Pages page is a Panel utility and redirects on the frontend
            'ignore' => fn ($page) => $page->intendedTemplate()->name() === 'overview',
        ],
    ],
];
