<?php

// Vite writes a `.dev` file while the dev server is running.
// Staticache must not serve or write cached pages in that mode,
// because the HTML would contain Vite dev-server URLs.
$viteDev = file_exists(__DIR__ . '/../../.dev');

return [
    'cache' => [
        'pages' => [
            'active' => $viteDev === false,
            'type'   => 'static',
        ],
    ],
];
