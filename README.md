<a id="readme-top"></a>

<div align="center">

# Kirby CMS sidebar starter

A Kirby CMS v6 starter based on the official [getkirby/composerkit](https://github.com/getkirby/composerkit). It adds a Panel dashboard that lists every content type, a blocks-based page builder, Vite + Tailwind CSS and a DDEV setup. It is inspired by other templates like [tobimori/kirby-baukasten](https://github.com/tobimori/kirby-baukasten) or [Astrowind](https://github.com/arthelokyo/astrowind/).

[**Explore the docs »**](#quick-start)

[Watch the walkthrough](https://www.youtube.com/watch?v=92V6R6lrelg) &middot; [Screenshots](#screenshots) &middot; [Roadmap](#roadmap) &middot; [Report Bug](https://github.com/mandrasch/kirby-ddev-sidebar-starter/issues)

🚧 Work in progress. Made by a developer who worked with Craft CMS before, beware: Kirby newbie! 🚧

<a href="https://www.youtube.com/watch?v=92V6R6lrelg"><img src="walkthrough-preview.jpg" alt="Quick walkthrough (YouTube)" width="640"></a>

</div>

<details>
<summary>Table of Contents</summary>

<!-- START doctoc generated TOC please keep comment here to allow auto update -->
<!-- DON'T EDIT THIS SECTION, INSTEAD RE-RUN doctoc TO UPDATE -->

- [Features](#features)
- [Screenshots](#screenshots)
- [Roadmap](#roadmap)
- [Quick start](#quick-start)
  - [1. Install dependencies](#1-install-dependencies)
  - [2. Create the required pages](#2-create-the-required-pages)
  - [3. Claim your admin user](#3-claim-your-admin-user)
  - [4. View your site](#4-view-your-site)
- [Technical documentation](#technical-documentation)
  - [Behind the quick start](#behind-the-quick-start)
  - [Fresh install test](#fresh-install-test)
  - [Content is not in Git](#content-is-not-in-git)
  - [Reset the repo](#reset-the-repo)
  - [Panel](#panel)
  - [Navigation](#navigation)
  - [Nested pages](#nested-pages)
  - [Frontend: Vite + Tailwind CSS within DDEV](#frontend-vite--tailwind-css-within-ddev)
  - [Caching](#caching)
- [Plugins](#plugins)
- [Deployment](#deployment)
- [How was this created](#how-was-this-created)
- [AI assistance](#ai-assistance)
- [License](#license)
  - [Try Kirby for free](#try-kirby-for-free)
  - [Copyright](#copyright)

<!-- END doctoc generated TOC please keep comment here to allow auto update -->

</details>

## Features

- **Core Panel with a content dashboard** — the Panel uses Kirby's own views: a single **Dashboard** entry opens `/panel/site`, whose first tab lists the top-level pages plus Blog posts, Projects, References, Offices and Products as pagelists; **Navigation**, **Settings** and **Metadata & SEO** follow. No custom Panel views, no renamed or extra menu entries. The earlier sidebar PoC is preserved as the git tag `sidebar-menu-poc`; it was dropped because extending the `@unstable` Panel view controllers required a full Panel regression test after every CMS update. See [Panel](#panel).
- **Tree-driven main navigation plus editable top bar and bottom navigation** — the main menu is generated from the page tree: listed top-level pages appear in the header, their listed **Default** subpages in the dropdown; order comes from dragging in the Pages and Subpages lists. A `metaNavigation` structure fills the top utility bar (infotelephone, login, contact, donation), and `footerNavigation` fills the footer links. Parents with children are disclosure buttons; below `md` the header opens a full-screen keyboard-accessible **Menu** panel. The two utility menus are admin-only, because editors are read-only on the site model. See [Navigation](#navigation).
- **Recursive subpages** — generic **Default** pages nest to any depth through the **Subpages** tab; each page lists its direct children on the frontend, and the header renders the listed top-level pages plus their direct subpages. Channel pages stay flat. See [Nested pages](#nested-pages).
- **Blog and channel pages** — blog posts with author, date and tags, plus Projects, References, Offices and Products as their own Panel views with Drafts / In Review / Published lists. Entry cards are paginated (12 per page), and the Offices index has a title filter built on Kirby's collection search.
- **Forms and submissions in the Panel** — `tobimori/kirby-dreamform` builds contact and multi-step forms in a layout builder, covers spam protection and follow-up actions (email, webhook, newsletter) and stores submissions; own **Forms** menu entry via the plugin's `Menu::forms()` helper. Paid for production sites and currently on the plugin's Kirby 6 beta line, see [Forms (DreamForm)](#forms-dreamform).
- **Blocks-based page content with a tiny TypeScript runtime** — Kirby blueprints and snippets plus a `data-block` registry that lazy-loads `src/blocks/*.ts`. Includes a hero, image/text sections, latest blog posts, a PhotoSwipe image gallery and a removable Svelte island example. No Alpine.js or htmx.
- **Vite + Tailwind CSS in DDEV** — Vite 8 and Tailwind CSS 4, a dev server through DDEV's router and hashed production builds.
- **Static page cache in production** — `getkirby/staticache` writes full pages to `data/runtime/cache/pages/`, and a small loader in `public/index.php` serves them before Kirby boots. Panel edits flush the cache; see [Caching](#caching).

## Screenshots

![Panel: Dashboard](screenshot2-v3.png)

![Panel: Blog channel view](screenshot3-v3.png)

![Panel: Home view with the hero fields](screenshot4-v3.png)

![Panel: Home view with the content blocks](screenshot5-v3.png)

![Panel: Add blocks dialog](screenshot6-v3.png)

![Frontend: Home page](screenshot7-v3.png)

Frontend demo: https://kirby-ddev-sidebar-starter.mandrasch.eu/

## Roadmap

See [ROADMAP.md](ROADMAP.md) for the full list and the open design questions.

## Quick start

### 1. Install dependencies

```bash
git clone git@github.com:mandrasch/kirby-ddev-sidebar-starter.git && \
cd kirby-ddev-sidebar-starter && \
cp .env.local.example .env && \
ddev start && \
ddev composer install && \
ddev npm install && \
ddev npm run build
```

The environment files and the checkout-derived project URL are explained in [Behind the quick start](#behind-the-quick-start).

### 2. Create the required pages

```bash
mkdir -p data/storage/content/0_home && printf 'Title: Home\n\n----\n\nUuid: home\n' > data/storage/content/0_home/home.txt
mkdir -p data/storage/content/1_blog && printf 'Title: Blog\n\n----\n\nUuid: blog\n' > data/storage/content/1_blog/blog.txt
mkdir -p data/storage/content/error && printf 'Title: Page not found\n\n----\n\nUuid: error\n\n----\n\nText: The requested page could not be found.\n' > data/storage/content/error/error.txt
mkdir -p data/storage/content/2_projects && printf 'Title: Projects\n\n----\n\nUuid: projects\n' > data/storage/content/2_projects/projects.txt
mkdir -p data/storage/content/3_references && printf 'Title: References\n\n----\n\nUuid: references\n' > data/storage/content/3_references/references.txt
mkdir -p data/storage/content/4_offices && printf 'Title: Offices\n\n----\n\nUuid: offices\n' > data/storage/content/4_offices/offices.txt
mkdir -p data/storage/content/5_products && printf 'Title: Products\n\n----\n\nUuid: products\n' > data/storage/content/5_products/products.txt
```

This is explained in [Behind the quick start](#behind-the-quick-start).

### 3. Claim your admin user

Open the panel to create your admin user:

- `ddev launch /panel`

### 4. View your site

To view your site, run `Vite` ...

```bash
ddev npm run dev
```

... and open your site:

- `ddev launch`

This will open https://kirby-ddev-sidebar-starter.ddev.site in your browser. Have fun!

## Technical documentation

### Behind the quick start

**Environment files.** Two committed templates cover the two contexts: `.env.local.example` for local DDEV development and `.env.production.example` for production servers (see [Deployment](#deployment)). Copy the matching one to `.env` — gitignored and never deployed. An optional `.env.local` overrides single values per checkout; it loads after `.env`, e.g. to flip `KIRBY_ENVIRONMENT` for a cache test (see [Caching](#caching)).

**Multi-checkout friendly.** `name:` is omitted from the tracked `.ddev/config.yaml`, so each checkout's DDEV project — and its URL, `https://<folder-name>.ddev.site` — is derived from the checkout folder's name (keep folder names hostname-safe: lowercase letters, numbers, dashes). Inside DDEV, `site/config/config.php` reads the site URL from DDEV's `DDEV_PRIMARY_URL` (`IS_DDEV_PROJECT` is always set in a container), so the local `.env` needs no `APP_URL` and a second checkout works out of the box. Outside DDEV, `APP_URL` from `.env` is used.

**No seeding needed for roles.** The `editor` role exists automatically — every file in `site/blueprints/users/*.yml` registers a role. Users themselves are created in the Panel: the first one becomes the admin, an editor can be added afterwards (Users area → Add).

**Creation rights.** Both admins and editors can create generic **Default** pages from the Dashboard's pages list (`/panel/site`) and nest them through each page's **Subpages** tab. The required **Home**, **Blog**, **Error**, **Projects**, **References**, **Offices** and **Products** pages are never created in the Panel: they are seeded with the commands in [Create the required pages](#2-create-the-required-pages), and recovery means re-running them (locally or via SSH on the server). The channel pages (**Blog**, **Projects**, **References**, **Offices** and **Products**) themselves stay locked (creation admin-only as defense in depth, deletion locked for everyone).

**Why do I need to create required pages on first install/deploy?**

- **A blueprint is only a schema.** It defines fields, sections and options for a template — it does not create a page. A page exists only once there is a folder and content file under `data/storage/content/`.
- **Content is not in Git.** The repository ships blueprints, templates and snippets, but no content — it lives on the server and is excluded from Git. A fresh clone or first deployment therefore has the `home` and `blog` blueprints but none of the pages they describe.
- **The Panel depends on them.** The Dashboard's content pagelists resolve the seeded channel pages as their parent (`parent: page("blog")`, `page("projects")`, …) — without those pages the lists have no target and no entries can be created. The channel pages keep their own views with the Drafts / In Review / Published lists.
- **Seeding is the content step the blueprint cannot do.** A handful of filesystem writes create the pages before the first Panel visit — no PHP, no DDEV, idempotent — the same approach as the [Kirby Baukasten](https://github.com/tobimori/kirby-baukasten) template, identical locally and over SSH on first deployment.
- **The file layout carries what the blueprint cannot.** `0_home/` sets the Home page's sort position; the numbered `1_blog/`, `2_projects/`, `3_references/`, `4_offices/` and `5_products/` folders create the channel pages as **listed** in the intended order, so they are indexable by default and appear in `listed()` collections. The bare `error/` folder stays unlisted. The file names (`home.txt`/`blog.txt`/…) select the template, and the literal UUIDs keep references stable. Without the error page, Kirby answers 404s with a plain-text exception message instead of the site layout.

### Fresh install test

Clean install from the public repository in a throwaway folder. Run it from a scratch directory such as `~/my-web-projects`, **not** from inside this repository:

```bash
DIR="kirby6-fresh-$(date +%Y%m%d-%H%M%S)" && \
mkdir "$DIR" && cd "$DIR" && \
git clone --depth 1 https://github.com/mandrasch/kirby-ddev-sidebar-starter.git . && \
cp .env.local.example .env && \
mkdir -p data/storage/content/0_home && printf 'Title: Home\n\n----\n\nUuid: home\n' > data/storage/content/0_home/home.txt && \
mkdir -p data/storage/content/1_blog && printf 'Title: Blog\n\n----\n\nUuid: blog\n' > data/storage/content/1_blog/blog.txt && \
mkdir -p data/storage/content/error && printf 'Title: Page not found\n\n----\n\nUuid: error\n\n----\n\nText: The requested page could not be found.\n' > data/storage/content/error/error.txt && \
mkdir -p data/storage/content/2_projects && printf 'Title: Projects\n\n----\n\nUuid: projects\n' > data/storage/content/2_projects/projects.txt && \
mkdir -p data/storage/content/3_references && printf 'Title: References\n\n----\n\nUuid: references\n' > data/storage/content/3_references/references.txt && \
mkdir -p data/storage/content/4_offices && printf 'Title: Offices\n\n----\n\nUuid: offices\n' > data/storage/content/4_offices/offices.txt && \
mkdir -p data/storage/content/5_products && printf 'Title: Products\n\n----\n\nUuid: products\n' > data/storage/content/5_products/products.txt && \
ddev start -y && \
ddev composer install && \
ddev npm install && \
ddev npm run build && \
echo 'Nice, ready to launch!' && \
ddev launch /panel
```

No name override and no `.env` URL edit are needed: the project takes the timestamped folder's name, and the site URL comes from `DDEV_PRIMARY_URL` inside the container.

Cleanup once you are done — run this **inside the test folder**, since `ddev delete` acts on the project in the current directory:

```bash
ddev delete -Oy
```

That removes the containers and unregisters the project from the DDEV project list. The folder itself stays on disk; delete it manually if you want.

### Content is not in Git

The project follows the "content lives on the server" workflow:

- Content is stored in `data/storage/content/` and ignored by Git.
- Accounts (`data/storage/accounts/`), runtime files (`data/runtime/`), the license and generated media (`public/media/`) are ignored as well.
- Code is deployed with Git; content is **never** overwritten by a deployment.
- Production owns its content. Back it up regularly (snapshots, rsync, backup plugin).
- For local development, copy the production content down instead of pushing local content up.

This is a common Kirby workflow when editors work in the Panel. Guides and examples:

- [fortrabbit: Deploy Kirby with Git and rsync](https://docs.fortrabbit.com/guides/kirby/git-and-rsync) — Git for code, rsync for content.
- [DeployHQ: Deploying a Kirby CMS project](https://www.deployhq.com/guides/kirby) — shared, persistent `content`, `media` and accounts directories.
- [Contentsync plugin](https://github.com/zephir/kirby-contentsync) — `kirby content:sync` pulls content from the server to local.
- [kirby-deploy](https://github.com/arnoson/kirby-deploy) — deploy code and pull content.
- [Kirby Cookbook: Git-based FTP deploys](https://getkirby.com/docs/cookbook/development-deployment/git-based-ftp-deployment).

### Reset the repo

To reset a local environment to the state of a fresh clone (no pages, no posts, no Panel users, no caches, no dependencies, no `.env`), remove everything that Git does not track:

```bash
# preview everything that would be removed (dry run, deletes nothing)
git clean -ndx

# actually reset: all untracked and ignored files and directories
git clean -fdx
```

`git clean` never touches tracked files — the reset only deletes what the repository does not manage:

- `data/storage/content/` — pages, site settings, drafts and uploaded files (in this Composerkit layout there is no classic `content/` folder)
- `data/storage/accounts/` — Panel user accounts
- `data/storage/backups/` — backup archives
- `data/runtime/` — caches, logs, sessions
- `public/media/` — generated thumbnails and media versions
- `public/dist/`, `vendor/`, `node_modules/`, the Composer-installed plugins in `site/plugins/` — built assets and installed dependencies
- `.env` and a leftover `.dev` Vite marker
- the generated parts of `.ddev/` (docker-compose files, mutagen data — `ddev start` recreates them; the tracked `config.yaml` stays)
- `data/storage/.license` and plugin licenses — **the Kirby license key is deleted too and must be re-entered in the Panel**

Bring the project back up as after a fresh clone:

```bash
cp .env.local.example .env
ddev composer install
ddev npm install
ddev npm run build
```

Then re-run the commands from [Create the required pages](#2-create-the-required-pages); Kirby asks you to create a new admin on the next Panel visit.

This reset is destructive and not recoverable — content is never versioned (see above), so pull the production content down first if you need it. On the server, never run `git clean -fdx`: `data/` holds persistent production content there (see [Deployment](#deployment)).

### Panel

The Panel uses Kirby's own views. `/panel/site` (the **Dashboard** menu entry, titled by `site/blueprints/site.yml`) is the single site view: its first tab holds the pages overview and one pagelist per content type (Blog posts, Projects, References, Offices, Products), each parented to its channel page, with the published child count in the headline (e.g. "Offices (50)"), searchable (`search: true`) and limited to 5 entries per page (blog posts: 10); the Navigation, Settings and SEO tabs follow. The pages overview shows the number of published child pages in parentheses (for example “(3)”), and only when there is at least one; the local `site/plugins/page-methods` plugin supplies the `subpageInfo` page method. Channel pages keep their own views with the Drafts / In Review / Published lists. The Forms entry is the only addition beyond the core menu and comes from DreamForm's `Menu::forms()` helper.

The starter previously shipped a small `mandrasch/panel-views` plugin that split the site blueprint into two sidebar entries (**Pages** at `/panel/pages`, **Site** at `/panel/site`) and added page-view breadcrumbs. It worked, but it extended the Panel view controllers that Kirby tags `@unstable`, so every `composer update getkirby/cms` required re-testing both views, the breadcrumbs and the menu highlighting. The maintenance risk outweighed the convenience for a starter, so the PoC is preserved as the git tag `sidebar-menu-poc` and the Panel is core-only. The trade-off: the content types live on the Dashboard instead of separate sidebar entries.

### Navigation

The **main navigation is generated from the page tree**; there is no separate main-menu field. The two utility navigations that are not part of the tree are edited in **Dashboard → Navigation** (admins only; editors are read-only on the site model).

**Main navigation.**

- Listed top-level pages (minus Home) are the header items, in page sort order. Drag them in the Dashboard pages list to reorder.
- Their listed direct children with the **Default** template form the dropdown, in the order of each page's **Subpages** list.
- Channel entries (blog posts, projects, references, offices, products) use their own templates and never appear in the dropdown.
- An item **with children** renders as one button — title plus chevron — and is not a link. The page itself is added as the first link inside the submenu, labelled with the title.
- **Current limitation:** the header renders two levels — the listed top-level pages and their direct subpages. Deeper pages are reachable through each page's Subpages list; recursive header navigation is a follow-up.
- The submenu opens on click/tap (never hover). `Escape` or moving focus out of the header closes it. Below the `md` breakpoint the same navigation opens as a full-screen panel below the header, with the page behind scroll-locked; without JavaScript the buttons stay hidden and all links remain visible.

**Status and indexability.** The page status drives both the menu and the SEO defaults:

- **Listed** pages appear in the main menu (top level) and, when they are Default pages, in their parent's dropdown. They are indexable when the SEO plugin's robots settings allow it.
- **Unlisted** pages are reachable by URL but hidden from `listed()` collections and the main menu. `tobimori/seo` marks them **`noindex`** by default (`robots.followPageStatus`), so they are also excluded from the sitemap.
- **Drafts** have no public URL.
- By default, create all content pages **below the listed public top-level pages** (for example `/als-erste-studieren/studienfinanzierung`) and set each page to **listed**. Only listed pages are indexable and appear in the main menu. Use the top bar or bottom navigation for utility pages (contact, legal, events) that should not be in the main menu.

**Top bar navigation.** The `metaNavigation` structure fills the utility bar above the main navigation. Each entry has a label, a link (page, URL, email or tel), an optional icon (phone, heart, login) and a link/button style. Internal page links are stored as UUIDs and survive slug changes. The bar is not rendered while the field is empty.

**Bottom navigation.** The `footerNavigation` structure fills the links above the copyright row in the footer. Each entry has a label, a link (page, URL, email or tel) and an optional new-tab toggle. Page links are stored as UUIDs, like the top bar.

The markup lives in `site/snippets/main-navigation.php`, `site/snippets/meta-navigation.php`, `site/snippets/footer-navigation.php` and `site/snippets/navigation.php`.

### Nested pages

Generic **Default** pages nest to any depth. Create a page, open it, switch to **Subpages** and create the next level; the child page gets its own Subpages tab. URLs follow the tree:

```text
/als-erste-studieren
/als-erste-studieren/studienfinanzierung
```

- `site/blueprints/pages/default.yml` holds the recursive `subpages` pagelist (`status: all`, creates `default`). `site/templates/default.php` renders the listed children as links via `site/snippets/subpages.php`; every child page lists its own children again.
- The Panel order (drag & drop in the Subpages list) is the order on the frontend and in the header submenu.
- Channel pages (Blog, Projects, References, Offices, Products) stay flat; their entries are not subpages.
- The header navigation currently renders two levels (listed top-level pages plus direct subpages). Deeper pages remain reachable through the Subpages lists.
- **Indexability:** create content pages below the listed public top-level pages and set them to **listed**. `tobimori/seo` marks unlisted pages `noindex` by default (`robots.followPageStatus`), so unlisted pages do not appear in the main menu or the sitemap.
- Slugs are generated from the title and can be edited before saving. German titles do not always produce the desired URL: set `Als Erste:r studieren` to `als-erste-studieren` and `Über uns` to `ueber-uns` manually.
- The four section pages are content, not required pages: create them in the Panel. The seed commands in [Create the required pages](#2-create-the-required-pages) only cover the required pages.

### Frontend: Vite + Tailwind CSS within DDEV

The frontend is built with Vite 8 and Tailwind CSS 4 using [arnoson/kirby-vite](https://github.com/arnoson/kirby-vite).

On a fresh checkout, run `ddev npm install` and `ddev npm run build` once before opening the site.

Vite runs inside the DDEV web container and is exposed through DDEV's router:

```bash
ddev npm run dev
```

- Kirby site: `https://<folder-name>.ddev.site`
- Vite dev server: `https://<folder-name>.ddev.site:5173`

While the dev server runs, `vite-plugin-kirby` writes a `.dev` file in the project root (`VITE_SERVER=…`). The `vite()` helper uses its presence to choose between the dev server and the built assets. The file is generated, gitignored and excluded from deploys. If it is left behind after a crash, the site still points at port 5173 and renders unstyled when Vite is not running — delete `.dev` or run `ddev npm run build`. See the [plugin docs](https://github.com/arnoson/kirby-vite) for details.

#### Blocks and JavaScript

Each block keeps the Kirby convention: a blueprint and a snippet. Interactive blocks add a `data-block="<type>"` attribute to their root element and a matching `src/blocks/<type>.ts` module. The registry in `src/lib/blocks.ts` finds those elements and lazy-loads the matching module, so a page only downloads the JavaScript for blocks it actually contains. No Alpine.js or htmx.

To add an interactive block:

1. Add `site/blueprints/blocks/<type>.yml`.
2. Add `site/snippets/blocks/<type>.php` with `data-block="<type>"` on its root element.
3. Add `src/blocks/<type>.ts` exporting `default (el: HTMLElement) => void`.
4. Add `<type>: blocks/<type>` under `fieldsets` in `site/blueprints/fields/blocks.yml`.

The example `gallery` block uses [PhotoSwipe](https://photoswipe.com/) for its lightbox. The snippet renders a normal grid of image links, so the gallery still works without JavaScript. PhotoSwipe is only loaded for pages that contain the block, and its core module is loaded when the lightbox opens.

#### Hero and content blocks

The **hero is a group of page-level fields, not a block**, so it always has a fixed place above the rest of the page. The fields live in `site/blueprints/fields/hero-*.yml` and are used by the homepage and the channel index pages (Blog, Projects, References, Offices, Products). The text fields are regular inline fields — no table and no slideout; the CTAs are an optional blocks field capped at two buttons. Leaving the hero headline empty hides the whole hero section on the frontend.

**Homepage.** The fields are grouped under a **Hero** headline, followed by a **Content** headline before the blocks field (labeled **Blocks**). The homepage keeps the full content blocks field.

**Channel index pages.** These are template-driven: the **Content** tab holds the hero and a single **Intro** textarea; the tab named after the content type (**Blog posts**, **Projects**, **References**, **Offices**, **Products**) holds the Drafts / In Review / Published lists. Drafts and In Review show 5 entries per page, Published shows 10. The published children render as entry cards below the intro, twelve per page (`/page:2`) with numbered navigation from `site/snippets/pagination.php`. The Offices index also has a title filter (`?q=`) built on Kirby's collection search (`Collection::search()`, no plugin); results keep the date order. Both work without JavaScript. Channel index pages deliberately have no free-form blocks, so the list cannot be buried under manually added content. The cards are shared with the latest-posts block via `site/snippets/entry-card.php`.

- `hero` — subline, headline, description, an optional image and an optional **Call to Action Buttons** blocks field capped at two buttons. Each button has a label, link and `primary`/`secondary` style. The hero is rendered by `site/snippets/hero.php`; the buttons use `site/blueprints/blocks/button.yml` and `site/snippets/button.php`.
- `image-text` — an optional section headline above, a required headline next to the image, text, an image with left/right position and an optional background theme (`none`, `muted`, `accent`, `light`).
- `latest-posts` — headline, intro, post count, optional images and an optional link to the blog. It lists published `blog-post` children sorted by `date desc`, matching the blog's Panel list.

The `image-text` and `latest-posts` blocks are registered in `site/blueprints/fields/blocks.yml`.

All channel entry types (blog post, project, reference, office, product) have an optional **cover image** (`site/blueprints/fields/cover.yml`). It is rendered on the detail page below the title/date/author/tags and used by the entry cards; without a cover the card shows a placeholder.

All frontend images are rendered through `site/snippets/image.php`, which emits Kirby `srcset`/`sizes` using the named widths in `site/config/config.php` (`thumbs.srcsets`) and skips `srcset` for non-resizable files such as SVGs. Every page that accepts image uploads has a shared `files` list (`site/blueprints/fields/files.yml`) so editors can set alt text, captions and delete images.

The homepage and channel index pages suppress their page-title `<h1>` when the hero has a headline, so the hero headline is the page's only `h1`.

#### Optional Svelte

Svelte is configured and demonstrated by the removable `svelte-demo` block. `src/blocks/svelte-demo.ts` mounts `src/components/SvelteDemo.svelte` with `mount()`. Remove the block's blueprint, snippet and module, the component, and the `svelte-demo` fieldset entry if you do not need Svelte.

#### Tooling

- `npm run lint` / `npm run lint:fix` — Oxlint
- `npm run fmt` / `npm run fmt:check` — Oxfmt (Svelte formatting and Tailwind class sorting)
- `npm run typecheck` — `svelte-check`
- `npm run check` — all three

No ESLint or Prettier: Oxc covers the same job with less configuration. Vite+ is intentionally not used — it accepts Vite plugins, but replacing the Vite CLI/config is unnecessary for this starter and is untested with `vite-plugin-kirby`.

#### Production build

```bash
ddev npm run build
```

This writes the manifest and hashed assets to `public/dist/`. The Vite/Kirby helper generates `site/config/vite.config.php`. Both are ignored by Git. The templates load the bundled assets with:

```php
<?= vite()->js('index.ts', ['defer' => true]) ?>
<?= vite()->css('index.ts') ?>
```

### Caching

Production uses [getkirby/staticache](https://github.com/getkirby/staticache) as the pages cache. Kirby renders each page once, Staticache writes the full response to a file, and the loader at the top of `public/index.php` serves that file before Kirby boots. Panel changes flush the cache automatically.

The cache is switched by a single environment variable (`site/config/config.php`):

```php
'cache' => [
    'pages' => [
        'active'  => $isProduction,
        'type'    => 'static',
        'prefix'  => 'pages',
        'headers' => true,
        'ignore'  => fn ($page) => $page->isErrorPage() === true,
    ],
],
```

- `KIRBY_ENVIRONMENT=production` enables the static cache; the default is `production` (a server that forgets the variable gets caching — the safe direction). The local `.env` ships with `KIRBY_ENVIRONMENT=local`.
- Files are stored in `data/runtime/cache/pages/` using the URL structure (`data/runtime/cache/pages/blog/index.html`). Cached HTML ends with an identifier such as `<!-- static 2026-12-07T12:54:02+01:00 -->`; if you see it at the end of the page source, the response came from Staticache. The timestamp is when the cache file was written.
- The fixed `prefix` makes the path independent of the request host. This starter serves one domain per environment, so no `<host>` folder is needed.
- Only `GET`/`HEAD` requests without a query string or request data are cached or served statically. Everything else — Panel requests, form submissions, paginated and search URLs (`/offices/page:2`, `/offices?q=paris`), `?nocache=1` — falls through to Kirby. This is required, not just an optimisation: the cache key is the page id, so query strings and params must never share an entry.
- A static response bypasses Kirby entirely, so pages must not vary by user, session or request. Only the error page varies today, so it is excluded to keep 404 statuses; a page that renders a DreamForm form carries a per-session CSRF token and must be excluded too (see [Forms (DreamForm)](#forms-dreamform) for the `ignore` rule).
- Kirby flushes the pages cache whenever content changes in the Panel.
- Deployments sync `data/runtime/cache` on purpose (see `.rsync-exclude`): `rsync --delete` clears stale cache files on every deploy.

#### How to simulate caching locally

1. Set `KIRBY_ENVIRONMENT=production` in `.env` (or a gitignored `.env.local`) and clear old files:
   ```bash
   ddev exec rm -rf data/runtime/cache/pages
   ```
2. Load a page, then reload it. The HTML ends with `<!-- static … -->`, and the file appears in `data/runtime/cache/pages/` (`index.html` for the home page). The timestamp only changes after a content change — proof that the reload was served from the file.
3. Add `?nocache=1` to compare: the query string bypasses both the loader and Kirby's page cache, so the page renders live.
4. Change a page in the Panel: the cache is flushed, the next request renders and writes a new file.
5. Switch back to `KIRBY_ENVIRONMENT=local` and clear the folder again:
   ```bash
   ddev exec rm -rf data/runtime/cache/pages
   ```
   The loader does not know about `KIRBY_ENVIRONMENT`; without this cleanup, leftover static files would still be served in local development.

## Plugins

| Plugin                                                                                               | What it adds                                                                                                                                                                                                      | Notes                                                                                                                                                                                          |
| ---------------------------------------------------------------------------------------------------- | ----------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------- | ---------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------- |
| [`arnoson/kirby-vite`](https://plugins.getkirby.com/arnoson/kirby-vite) — Vite                       | `vite()` helper, dev server, manifest assets                                                                                                                                                                      | Composer; see [Frontend](#frontend-vite--tailwind-css-within-ddev)                                                                                                                             |
| [`tobimori/kirby-seo`](https://plugins.getkirby.com/tobimori/seo) — SEO                              | Meta, Open Graph, JSON-LD, SEO tab on `home`, `default`, `blog`, `blog-post`                                                                                                                                      | Paid for public servers; license in `data/storage/.tm-licenses` (ignored); canonical base from the site URL (`DDEV_PRIMARY_URL` in DDEV, `APP_URL` on servers); currently pinned to `^3.0@rc`  |
| [`tobimori/kirby-dreamform`](https://plugins.getkirby.com/tobimori/dreamform) — Forms                | Panel form builder: multi-step forms, guards (honeypot, CSRF, captcha, rate limit) and actions (email, webhook, CRM/newsletter), stored submissions, own **Forms** menu entry via `Menu::forms()`                                  | Paid for public servers; license in `data/storage/.tm-licenses` (ignored); **Kirby 6 needs the `^3.0@beta` line**; needs `DREAMFORM_SECRET`; see [Forms (DreamForm)](#forms-dreamform)         |
| [`distantnative/retour-for-kirby`](https://plugins.getkirby.com/distantnative/retour) — Redirects    | Retour area: redirect rules + 404 log                                                                                                                                                                             | `site/config/retour.yml` is server-owned (ignored, excluded from deploys)                                                                                                                      |
| [`sylvainjule/backups`](https://plugins.getkirby.com/sylvainjule/backups) — Backups                  | Backups area: create, download, delete ZIPs                                                                                                                                                                       | Archives in `data/storage/backups/` (excluded from deploys); temp downloads in `public/assets/backups-temp/`                                                                                   |
| [`bnomei/kirby-janitor`](https://plugins.getkirby.com/bnomei/janitor) — Janitor                      | Backup engine and `janitor` field type                                                                                                                                                                            | Required by Backups; `getkirby/cli` is a direct (non-dev) dependency of this project for that reason                                                                                           |
| [`getkirby/staticache`](https://plugins.getkirby.com/getkirby/staticache) — Static cache             | Production pages cache: writes full responses to `data/runtime/cache/pages/` and serves them before Kirby boots                                                                                                   | Composer; loader in `public/index.php`; see [Caching](#caching)                                                                                                                                |

### Forms (DreamForm)

[`tobimori/kirby-dreamform`](https://plugins.getkirby.com/tobimori/dreamform) adds a form builder to the Panel. Forms are assembled from fields in a layout, can run over multiple steps, are protected by guards (honeypot, CSRF, rate limit, Turnstile/hCaptcha, Akismet) and trigger actions after submission (email, redirect, webhook, Mailchimp, Brevo, Loops, MailerLite, Discord, Plausible). Submissions are stored as pages and listed in the form's Panel view.

**Kirby 6 is the beta line.** DreamForm 2.x runs on Kirby 5 only; for Kirby 6 the project requires `^3.0@beta` (`3.0.0-beta.1` at the time of writing, marked as not production-ready upstream). There is no stable Kirby 6 release yet, so treat the form builder as beta on this starter until 3.0 ships. Upstream keeps the 2.x branch alive for Kirby 5 sites.

**License.** DreamForm is not free software. Local development and preview servers need no license; a public site needs a one-time license per domain, activated in the **Forms** view. License data is written to `data/storage/.tm-licenses` (ignored by Git, shared with the SEO license). See [the plugin pricing](https://plugins.andkindness.com/dreamform).

**Secret.** DreamForm encrypts the values it embeds into a form. Set `DREAMFORM_SECRET` in `.env` (already in `.env.local.example` and `.env.production.example`; generate one per environment with `openssl rand -base64 32`). `site/config/config.php` only passes the option when the variable exists; without it the plugin falls back to Kirby's `content.salt`, which this project leaves unset, and HTMX/API submission modes abort with "Secret not set". Never commit the value — HTMX forms and API submissions rely on it.

**The `forms` page creates itself.** On the first Panel visit the plugin creates an unlisted, locked `forms` page that holds all forms and submissions, and exposes it through the **Forms** menu entry declared with the plugin's `Menu::forms()` helper (`site/config/config.php`). It is content, not code: it is not in Git, it is recreated after a [reset](#reset-the-repo), and it is part of the content backups (Backups plugin). The plugin ships no frontend template for it, so `/forms` returns 404 and the page never surfaces on the site. The entry hides itself while the page or the permission is missing.

**Roles.** A form defines where submitted data is sent (email actions, webhooks), so editors are locked out by default in `site/blueprints/users/editor.yml`. Set `tobimori.dreamform.accessForms` and `accessSubmissions` to `true` there if editors should manage forms and read submissions. The starter uses the plugin's documented `Menu::forms()` helper inside the `panel.menu` closure; it resolves the page, the active state and the permission, and the menu skips the entry for roles without access.

**Embedding a form.** The plugin does not ship a block for this starter's registry, so add one per project where a form belongs:

```yaml
# site/blueprints/blocks/form.yml
title: Form
icon: survey

fields:
  form:
    label: Form
    extends: dreamform/fields/form
```

```php
// site/snippets/blocks/form.php
<?php snippet('dreamform/form', ['form' => $block->form()->toPage()]) ?>
```

Add `form` to the fieldsets of the blueprints that may contain a form, and to `src/lib/blocks.ts` if you want client-side behaviour (the server-rendered form needs none).

**Static cache.** A rendered form contains a per-session CSRF token, so a page that shows a form must not be served from the static cache — otherwise submissions fail with the CSRF error. Extend the `ignore` rule in `site/config/config.php` for the templates that render a form:

```php
'ignore' => fn ($page) =>
    $page->isErrorPage() === true
    || in_array($page->intendedTemplate()->name(), ['contact'], true),
```

Keep that list in sync when a form moves to another template. Forms with the CSRF guard disabled can be cached, but that guard is on by default and should stay on.

## Deployment

Deploys run automatically on every push to `main` that changes anything besides the root docs (`README.md`, `ROADMAP.md`, `AGENTS.md` — the first two are excluded from rsync anyway, the third is documentation only) and can also be started manually with `workflow_dispatch` (see the manitu section below). A docs-only push therefore skips the pipeline; use `workflow_dispatch` if you need that deploy after all.

The workflow in `.github/workflows/deploy.yml` installs Composer and npm dependencies, builds the assets and deploys via rsync.

`.rsync-exclude` protects server-owned data.

On the server, `data/` must be a persistent directory. With zero-downtime/release deploys, add `data/` (and `public/media/`) as shared directories. Never run `rsync --delete` or `git clean -fdx` over `data/` without excluding it.

The server's `.env` is never deployed (it is excluded like your local one) — create it yourself on the first deployment:

```bash
cp .env.production.example .env
```

Then set `APP_URL` in that file to your domain (`KIRBY_DEBUG=false` and `KIRBY_ENVIRONMENT=production` ship in the template). `IS_DDEV_PROJECT` is never set outside a DDEV container, so the server reliably takes the `APP_URL` branch in `site/config/config.php`.

### Deployed on manitu via SSH/rsync

Reference deployment: the workflow rsyncs the project to
`/home/sites/<site>/web/<domain>/`, and the website's **Verzeichnis-Struktur**
(`mein.manitu.de` → Webhosting-Pakete → konfigurieren → Webseiten → Allgemein)
points at that folder's `public/` subdirectory — never at the project root, or
`data/`, `.env` and `site/config/` become web-reachable.

manitu's users share one group: the SSH deploy user (`ssh…`) owns the deployed
files, PHP runs as the site user (`site…`) and is in the same group. The deploy
target must be owned by the deploy user, otherwise `-a` stops with
`failed to set times on "…/."` and exit code 23; if it can't be, use
`-rlptvz --omit-dir-times --no-owner --no-group` instead of `-a`. The runtime
directories additionally need group write for PHP:

```bash
mkdir -p data/runtime/{cache,logs,sessions} data/storage/{content,accounts} public/media
chmod -R g+rwX,o-rwx data public/media
chmod g+s data data/storage data/runtime data/storage/{content,accounts} \
          data/runtime/{cache,logs,sessions} public/media
```

`.rsync-exclude` keeps these directories out of the transfer, so they are created
once by hand. Kirby then creates missing children itself (`accounts/`,
`.license`, thumbnails). Never use 777, and never make `public/` itself writable —
only `public/media/`.

Create the server `.env` as described above. The required pages are content, so
they are not part of the deploy either: run the
[Create the required pages](#2-create-the-required-pages) commands from the
quickstart over SSH in the project root (the commands are identical locally and
on the server) before the first Panel visit — without them the Dashboard's
content pagelists have no target.

Kirby refuses to install the Panel on a remote server by default. Add the option
to the existing `panel` array in `site/config/config.php` on the server, create
the first admin, then remove it again — see
[`panel.install`](https://getkirby.com/docs/reference/system/options/panel#allow-the-panel-to-be-installed-on-a-remote-server):

```php
'panel' => [
    'install' => true, // remove after the first admin exists
],
```

## How was this created

```bash
mkdir kirby-ddev-sidebar-starter
cd kirby-ddev-sidebar-starter/
ddev config --php-version=8.4 --omit-containers=db --webserver-type=apache-fpm
ddev start
ddev composer create-project getkirby/composerkit .
ddev composer require arnoson/kirby-vite vlucas/phpdotenv
ddev composer require getkirby/cli
ddev composer require getkirby/staticache:^3.0
ddev composer require tobimori/kirby-seo:^3.0@rc distantnative/retour-for-kirby \
  sylvainjule/backups bnomei/kirby-janitor gearsdigital/periscope-for-kirby \
  johannschopplich/kirbylog
...
```

Then the Blog blueprints, blocks and the Vite/Tailwind setup were added.

## AI assistance

This project was created via OpenCode Go / Desktop with DeepSeek v4 Flash and GLM-5.3.

## License

### Try Kirby for free

You can try Kirby on your local machine or on a test server as long as you need to make sure it is the right tool for your next project. … and when you're convinced, [buy your license](https://getkirby.com/buy).

### Copyright

Composerkit: MIT License © Kirby Team — [getkirby/composerkit](https://github.com/getkirby/composerkit).

Kirby CMS: [Kirby License](https://getkirby.com/license) © Bastian Allgeier.

AstroWind: [MIT License](https://github.com/arthelokyo/astrowind/blob/main/LICENSE.md) © arthelokyo (Widget — inspiration for the light/dark theme switch)

kirby-baukasten: MIT License © Tobias Möritz — [tobimori/kirby-baukasten](https://github.com/tobimori/kirby-baukasten).
