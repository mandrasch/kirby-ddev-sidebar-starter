<?php

use Dotenv\Dotenv;

// Load .env values before Kirby parses the configuration.
// Based on the Kirby Baukasten setup:
// https://github.com/tobimori/kirby-baukasten/blob/main/site/config/config.php
Dotenv::createImmutable(
    dirname(__DIR__, 2),
    ['.env', '.env.local'],
    false
)->safeLoad();

if (!function_exists('env')) {
    function env(string $key, mixed $default = null): mixed
    {
        $value = getenv($key);

        return $value !== false
            ? $value
            : $_ENV[$key] ?? $_SERVER[$key] ?? $default;
    }
}

$viteDev = file_exists(__DIR__ . '/../../.dev');
$appUrl = env('APP_URL') ?: null;
$debug = filter_var(env('KIRBY_DEBUG', false), FILTER_VALIDATE_BOOLEAN);
$kirbyCache = filter_var(env('KIRBY_CACHE', true), FILTER_VALIDATE_BOOLEAN);

// SEO defaults. The canonical base is only set when APP_URL is configured,
// so a missing environment variable never produces an empty canonical URL.
$seoOptions = [
    'locale' => 'en_US',
];

if ($appUrl !== null) {
    $seoOptions['canonical'] = ['base' => $appUrl];
}

return [
    'debug' => $debug,
    'url' => $appUrl,
    // SEO plugin (tobimori/kirby-seo). Canonical, locale and the generated
    // metadata are configured here; the Panel tab is added per blueprint.
    'tobimori.seo' => $seoOptions,
    // Log viewer (gearsdigital/periscope-for-kirby). Shows the daily files
    // written by kirbylog() in data/runtime/logs (Kirby's `logs` root).
    'gearsdigital.periscope' => [
        'folders' => [
            [
                'label'   => 'Kirby',
                'path'    => fn () => kirby()->root('logs'),
                'pattern' => '*.log',
            ],
        ],
    ],
    'panel' => [
        'menu' => [
            'site' => [
                // Highlight the Site entry only on the site view itself,
                // not while editing pages (blog views highlight "Blog posts")
                'current' => fn (string|null $current): bool =>
                    $current === 'site' &&
                    in_array(kirby()->path(), ['', 'site'], true),
            ],
            // Links to the blog page's Panel view once it exists.
            // Required pages like the blog channel are created by admins
            // once after setup (see the role map in
            // site/blueprints/pages/blog.yml) — not through this menu.
            'blog' => [
                'icon'  => 'book',
                'label' => 'Blog posts',
                'link'  => 'pages/blog',
                'current' => fn (string|null $current): bool =>
                    str_contains(kirby()->path(), 'pages/blog'),
                'menu' => fn (...$args): bool =>
                    kirby()->page('blog') !== null,
            ],
            '-',
            // Plugin areas. Area access permissions and their own `menu`
            // callbacks hide them for roles without access; entries whose
            // plugin is not installed are skipped automatically.
            'retour',
            'backups',
            'seo',
            'log-viewer',
            '-',
            'users',
            'system',
        ],
    ],
    'cache' => [
        'pages' => [
            'active' => $kirbyCache && $viteDev === false,
            'type'   => 'static',
        ],
    ],
];
