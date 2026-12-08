<!DOCTYPE html>
<html lang="en" class="h-full">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <?php // Apply the saved theme before the stylesheets so the first paint
        // already matches it. localStorage 'theme' wins, otherwise the OS
        // preference decides. The click handler lives in src/lib/theme.ts. ?>
  <script>
    (() => {
      let stored = null
      try {
        stored = localStorage.getItem('theme')
      } catch {
        // Storage can be unavailable (privacy mode); fall back to the OS.
      }
      const dark = stored ? stored === 'dark' : matchMedia('(prefers-color-scheme: dark)').matches
      document.documentElement.classList.toggle('dark', dark)

      // The mobile menu is only collapsed when JavaScript is available (see
      // the navigation rules in src/index.css and src/lib/nav.ts). Without
      // this class the navigation stays visible as a plain list, so the
      // links remain reachable when the bundle does not run.
      document.documentElement.classList.add('js')
    })()
  </script>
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
<body class="min-h-full bg-page text-ink antialiased">
  <?php // First focusable element: lets keyboard users skip the menu (WCAG 2.4.1) ?>
  <a
    href="#content"
    class="absolute -top-full left-4 z-50 rounded-lg bg-page px-4 py-2 text-sm font-medium text-ink shadow-lg ring-2 ring-ink focus:top-4"
  >Skip to content</a>
  <header class="relative z-20 border-b border-line">
    <div class="mx-auto flex max-w-4xl items-center justify-between gap-6 px-6 py-5">
      <a href="<?= $site->url() ?>" class="text-lg font-semibold tracking-tight">
        <?= $site->title()->or('Site')->esc() ?>
      </a>
      <div class="flex items-center gap-4">
        <button
          type="button"
          data-theme-toggle
          aria-label="Toggle between dark and light mode"
          aria-pressed="false"
          class="inline-flex shrink-0 items-center justify-center rounded-lg p-2 text-body transition hover:bg-subtle hover:text-ink focus-visible:ring-2 focus-visible:ring-ink focus-visible:outline-none"
        >
          <?php // Moon (light mode) and sun (dark mode), Tabler icons (MIT) ?>
          <svg class="size-5 dark:hidden" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
            <path d="M12 3h.393a7.5 7.5 0 0 0 7.92 12.446A9 9 0 1 1 12 2.992z" />
          </svg>
          <svg class="hidden size-5 dark:block" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
            <circle cx="12" cy="12" r="4" />
            <path d="M12 2v2m0 16v2M4.93 4.93l1.41 1.41m11.32 11.32 1.41 1.41M2 12h2m16 0h2M6.34 17.66l-1.41 1.41M19.07 4.93l-1.41 1.41" />
          </svg>
        </button>
        <?php // The theme switch sits before the nav in the DOM so Tab reaches
              // the menu after it; `md:order-first` keeps the desktop order
              // (navigation, then theme switch) unchanged. ?>
        <nav aria-label="Main navigation" class="md:order-first">
          <?php // Disclosure for the whole navigation below the md breakpoint
                // (WAI-ARIA APG). The `hidden` attribute keeps the button out of
                // the page without JavaScript; src/lib/nav.ts reveals it. Its
                // accessible name is the visible "Menu" text and never changes:
                // the expanded state is conveyed by aria-expanded. ?>
          <button
            type="button"
            data-nav-toggle
            aria-expanded="false"
            aria-controls="site-menu"
            hidden
            class="group inline-flex shrink-0 cursor-pointer items-center gap-2 rounded-lg p-2 text-sm font-medium text-body transition hover:bg-subtle hover:text-ink focus-visible:ring-2 focus-visible:ring-ink focus-visible:outline-none md:hidden"
          >
            <?php // Hamburger and close (X), Tabler icons (MIT) ?>
            <svg class="size-5 group-aria-expanded:hidden" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
              <path d="M4 6h16M4 12h16M4 18h16" />
            </svg>
            <svg class="hidden size-5 group-aria-expanded:block" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
              <path d="M18 6 6 18M6 6l12 12" />
            </svg>
            <span>Menu</span>
          </button>
          <?php $navigation = $site->navigation()->isNotEmpty() ? $site->navigation()->toNavigationArray() : [] ?>
          <?php if ($navigation): ?>
            <?= snippet('navigation', ['children' => $navigation, 'id' => 'site-menu']) ?>
          <?php else: ?>
            <?php // fallback until the navigation field is filled in the Panel:
                  // all listed top-level pages (minus Home) plus the unlisted blog channel ?>
            <ul id="site-menu" class="flex flex-col gap-1 px-6 py-4 text-sm text-body md:flex-row md:items-center md:gap-5 md:p-0">
              <?php foreach ($site->children()->listed()->filter(fn ($item) => $item->isHomePage() === false) as $item): ?>
                <li>
                  <a
                    href="<?= $item->url() ?>"
                    class="block rounded py-2 hover:text-ink focus-visible:ring-2 focus-visible:ring-ink focus-visible:outline-none md:py-0"
                    <?= $item->isOpen() ? 'aria-current="page"' : '' ?>>
                    <?= $item->title()->esc() ?>
                  </a>
                </li>
              <?php endforeach ?>
              <?php if ($blog = page('blog')): ?>
                <li>
                  <a
                    href="<?= $blog->url() ?>"
                    class="block rounded py-2 hover:text-ink focus-visible:ring-2 focus-visible:ring-ink focus-visible:outline-none md:py-0"
                    <?= $blog->isOpen() ? 'aria-current="page"' : '' ?>>
                    <?= $blog->title()->esc() ?>
                  </a>
                </li>
              <?php endif ?>
            </ul>
          <?php endif ?>
        </nav>
      </div>
    </div>
  </header>
  <main id="content" tabindex="-1" class="mx-auto max-w-4xl px-6 py-12 focus:outline-none">
