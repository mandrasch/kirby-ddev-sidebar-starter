<?php

Kirby::plugin('kirby-v6-ddev-demo/pages-area', [
    'areas' => [
        'pages' => function ($kirby) {
            return [
                'label' => 'Pages',
                'icon' => 'page',
                'menu' => true,
                'link' => 'pages',
                'current' => function (): bool {
                    $path = kirby()->path();

                    return $path === 'pages' || (
                        str_starts_with($path, 'pages/') &&
                        str_contains($path, 'pages/blog') === false
                    );
                },
                'views' => [
                    [
                        'pattern' => 'pages',
                        'action' => function () use ($kirby) {
                            $pages = $kirby->site()->childrenAndDrafts()->filter(
                                fn ($page) => in_array(
                                    $page->intendedTemplate()->name(),
                                    ['blog', 'blog-post', 'error'],
                                    true
                                ) === false
                            );

                            $items = [];

                            foreach ($pages as $page) {
                                $items[] = [
                                    'id' => $page->id(),
                                    'title' => $page->title()->or($page->id())->value(),
                                    'status' => $page->status(),
                                    'template' => $page->intendedTemplate()->name(),
                                    'link' => $page->panel()->url(),
                                    'url' => $page->url(),
                                ];
                            }

                            return [
                                'component' => 'k-pages-area-view',
                                'title' => 'Pages',
                                'props' => [
                                    'pages' => $items,
                                ],
                            ];
                        },
                    ],
                ],
            ];
        },
    ],
]);
