<!DOCTYPE html>
<html lang="en" class="h-full">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <?php // title, meta description, canonical, robots and Open Graph tags ?>
  <?= snippet('seo/head') ?>
  <?php // In dev Vite injects the CSS via JavaScript, so the first paint is
        // unstyled (white flash on every page load). Link the dev stylesheet
        // so it is render-blocking like the production build. ?>
  <?php if (vite()->isDev()): ?>
    <?= vite()->css('index.css') ?>
  <?php endif ?>
  <?= vite()->js('index.ts', ['defer' => true]) ?>
  <?= vite()->css('index.ts') ?>
</head>
<body class="min-h-full bg-slate-950 text-slate-100 antialiased">
  <header class="border-b border-slate-800">
    <div class="mx-auto flex max-w-4xl items-center justify-between px-6 py-5">
      <a href="<?= $site->url() ?>" class="text-lg font-semibold tracking-tight">
        <?= $site->title()->or('Site')->esc() ?>
      </a>
      <nav aria-label="Main navigation">
        <?php $navigation = $site->navigation()->isNotEmpty() ? $site->navigation()->toNavigationArray() : [] ?>
        <?php if ($navigation): ?>
          <?= snippet('navigation', ['children' => $navigation]) ?>
        <?php else: ?>
          <?php // fallback until the navigation field is filled in the Panel:
                // all listed top-level pages (minus Home) plus the unlisted blog channel ?>
          <ul class="flex items-center gap-5 text-sm text-slate-300">
            <?php foreach ($site->children()->listed()->filter(fn ($item) => $item->isHomePage() === false) as $item): ?>
              <li>
                <a href="<?= $item->url() ?>" class="hover:text-white" <?= $item->isOpen() ? 'aria-current="page"' : '' ?>>
                  <?= $item->title()->esc() ?>
                </a>
              </li>
            <?php endforeach ?>
            <?php if ($blog = page('blog')): ?>
              <li>
                <a href="<?= $blog->url() ?>" class="hover:text-white" <?= $blog->isOpen() ? 'aria-current="page"' : '' ?>>
                  <?= $blog->title()->esc() ?>
                </a>
              </li>
            <?php endif ?>
          </ul>
        <?php endif ?>
      </nav>
    </div>
  </header>
  <main class="mx-auto max-w-4xl px-6 py-12">
