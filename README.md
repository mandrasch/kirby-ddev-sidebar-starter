# Kirby v6 DDEV demo

A small Kirby v6 project based on the official [getkirby/composerkit](https://github.com/getkirby/composerkit). It adds a blog section, a blocks-based page builder, Vite + Tailwind CSS and DDEV configuration. It is inspired by other templates like [tobimori/kirby-baukasten](https://github.com/tobimori/kirby-baukasten).

Made by a developer who worked with Craft CMS beforehand.

![panel screenshot](screenshot1.png)

![panel screenshot blog](screenshot2.png)

🚧 This is work in progress 🚧

## TODO

- [ ] Let reviewers check for best practice
- [ ] Verify deployment works (GitHub action)
- [ ] Add Staticache back once [2.2.0](https://github.com/getkirby/staticache/pull/45) ships Kirby 6 support — then install it with Composer instead of the vendored 2.1.0 copy.

### Try Kirby for free

You can try Kirby on your local machine or on a test server as long as you need to make sure it is the right tool for your next project. … and when you're convinced, [buy your license](https://getkirby.com/buy).

## Quick start

```bash
cp .env.example .env
ddev start
ddev composer install
ddev npm install
ddev npm run build
```

Create the required pages via bash:

```bash
mkdir -p data/storage/content/0_home && printf 'Title: Home\n\n----\n\nUuid: home\n' > data/storage/content/0_home/home.txt
mkdir -p data/storage/content/blog && printf 'Title: Blog\n\n----\n\nUuid: blog\n' > data/storage/content/blog/blog.txt
```

Open the panel to create your admin user:

- https://kirby-v6-ddev-demo.ddev.site/panel

To view your site, run `Vite`

```bash
ddev npm run dev
```

and open your site:

- https://kirby-v6-ddev-demo.ddev.site/

### Why do i need to create required pages?

- **A blueprint is only a schema.** It defines fields, sections and options for a template — it does not create a page. A page exists only once there is a folder and content file under `data/storage/content/`.
- **Content is not in Git.** The repository ships blueprints, templates and snippets, but no content — it lives on the server and is excluded from Git. A fresh clone or first deployment therefore has the `home` and `blog` blueprints but none of the pages they describe.
- **The Panel depends on them.** The _Recent blog posts_ list on the site view resolves `parent: kirby.page('blog')` while its props are rendered, without a per-field safety net, so a missing blog page breaks the site view — the very screen you would use to create it.
- **Seeding is the content step the blueprint cannot do.** Two filesystem writes create the pages before the first Panel visit — no PHP, no DDEV, idempotent — the same approach as the [Kirby Baukasten](https://github.com/tobimori/kirby-baukasten) template, identical locally and over SSH on first deployment.
- **The file layout carries what the blueprint cannot.** `0_home/` sets the Home page's sort position, the bare `blog/` folder creates the channel page as unlisted, the file names (`home.txt`/`blog.txt`) select the template, and the literal UUIDs keep references stable.

## Fresh install test

Simulates a clean install from the public repository in a throwaway folder. Run it from a scratch directory such as `~/my-web-projects`, **not** from inside this repository:

```bash
DIR="kirby6-fresh-$(date +%Y%m%d-%H%M%S)" && \
mkdir "$DIR" && cd "$DIR" && \
git clone --depth 1 https://github.com/mandrasch/kirby-v6-ddev-demo.git . && \
printf 'name: %s\n' "$DIR" > .ddev/config.local.yaml && \
cp .env.example .env && \
mkdir -p data/storage/content/0_home && printf 'Title: Home\n\n----\n\nUuid: home\n' > data/storage/content/0_home/home.txt && \
mkdir -p data/storage/content/blog && printf 'Title: Blog\n\n----\n\nUuid: blog\n' > data/storage/content/blog/blog.txt && \
ddev start -y && \
ddev exec 'sed -i "s|^APP_URL=.*|APP_URL=$DDEV_PRIMARY_URL|" .env' && \
ddev composer install && \
ddev npm install && \
ddev npm run build && \
echo 'Nice, ready to launch!' && \
ddev launch /panel
```

- The clone tests the pushed state of `main`.
- `DIR` becomes the DDEV project name; the pinned `name` in `.ddev/config.yaml` is overridden in the gitignored `.ddev/config.local.yaml`, so the test can run alongside the original project.
- `APP_URL` is corrected inside the container (`ddev exec`), so the block works on macOS and Linux.
- The seed commands mirror [Required pages and roles](#required-pages-and-roles); update both when the required pages change.

Cleanup once you are done — run this **inside the test folder**, since `ddev delete` acts on the project in the current directory:

```bash
ddev delete -Oy
```

That removes the containers and unregisters the project from the DDEV project list. The folder itself stays on disk; delete it manually if you want.

## Content is not in Git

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

### Start fresh

To reset a local environment to a clean install (no pages, no posts, no Panel users, no cached HTML), delete the runtime data. In this Composerkit layout there is no classic `content/` folder: pages, site settings and uploaded files live in `data/storage/content/`, and "uploads" are the generated media versions in `public/media/` (files uploaded via the Panel are stored inside their page folders in the content storage).

```bash
# pages, site settings, drafts and uploaded files
rm -rf data/storage/content/*

# Panel user accounts (Kirby asks you to create a new admin afterwards)
rm -rf data/storage/accounts/*

# generated thumbnails and media versions
rm -rf public/media/*

# caches
rm -rf data/runtime/cache/*

# optional: log out everywhere
rm -rf data/runtime/sessions/*
```

The `*` globs keep the tracked `.gitignore` and `.gitkeep` files in place, so the repository stays clean. This reset is destructive and not recoverable from Git — content is never versioned (see above), so pull the production content down first if you need it. The license file (`data/storage/.license`) is not touched. After a reset, re-run the required-pages commands from [Required pages and roles](#required-pages-and-roles) to restore the seeded Home and Blog pages.

## Frontend: Vite + Tailwind CSS

The frontend is built with Vite 8 and Tailwind CSS 4 using [arnoson/kirby-vite](https://github.com/arnoson/kirby-vite).

On a fresh checkout, run `ddev npm install` and `ddev npm run build` once before opening the site.

### Local development with DDEV

Vite runs inside the DDEV web container and is exposed through DDEV's router:

```bash
ddev npm run dev
```

- Kirby site: `https://kirby-v6-ddev-demo.ddev.site`
- Vite dev server: `https://kirby-v6-ddev-demo.ddev.site:5173`

### Production build

```bash
ddev npm run build
```

This writes the manifest and hashed assets to `public/dist/`. The Vite/Kirby helper generates `site/config/vite.config.php`. Both are ignored by Git. The templates load the bundled assets with:

```php
<?= vite()->js('index.js', ['defer' => true]) ?>
<?= vite()->css('index.js') ?>
```

## Panel navigation

- **Site** is the pages overview in built-in Kirby style: the `pages` pagelist on `site.yml` lists all top-level pages and creates new ones with the **Home**, **Default** or **Blog** template. The **Recent blog posts** list in the sidebar shows the five most recently published posts, and its heading links to the blog page's Panel view natively (via `parent:` — the same mechanism the Kirby starterkit uses for its section links). That link is why the blog page is a required, seeded page. There is no custom `/panel/pages` area.
- **Blog posts** in the sidebar links to the blog page's Panel view (`/panel/pages/blog`) — a native page view with three pagelists: **Drafts**, **In Review** and **Published** (sorted by date descending). The entry only appears once the blog page exists.
- The blog page is a required page: it is seeded with the commands above before the first Panel visit, and its blueprint keeps creation as an admin-only fallback (forced slug `blog`, created as unlisted). Deletion is locked for everyone, because the site view's _Recent blog posts_ list resolves it as its `parent`. Editors can neither create nor delete it — the restrictions are native role maps in `site/blueprints/pages/blog.yml`, not custom code or hooks.
- Posts are children of the blog page, so their URLs are `/blog/<slug>` and they appear in sitemaps and canonicals without any custom routes.

## Plugins

| Plugin | What it adds | Notes |
| --- | --- | --- |
| `arnoson/kirby-vite` — Vite | `vite()` helper, dev server, manifest assets | Composer; see [Frontend](#frontend-vite--tailwind-css) |
| `tobimori/kirby-seo` — SEO | Meta, Open Graph, JSON-LD, SEO tab on `home`, `default`, `blog`, `blog-post` | Paid for public servers; license in `data/storage/.tm-licenses` (ignored); canonical base from `APP_URL` |
| `distantnative/retour-for-kirby` — Redirects | Retour area: redirect rules + 404 log | `site/config/retour.yml` is server-owned (ignored, excluded from deploys) |
| `sylvainjule/backups` — Backups | Backups area: create, download, delete ZIPs | Archives in `data/storage/backups/` (excluded from deploys); temp downloads in `public/assets/backups-temp/` |
| `bnomei/kirby-janitor` — Janitor | Backup engine and `janitor` field type | Required by Backups; needs `getkirby/cli` |
| `gearsdigital/periscope-for-kirby` — Logs | Logs area for `data/runtime/logs/*.log` | Level filters, search, raw download |
| `johannschopplich/kirbylog` — kirbylog | `kirbylog()` writes daily log files | Feeds the Logs area; Kirby 6 writes no exception logs by itself |

## Deployment

NOT TESTED YET!

The GitHub Actions workflow in `.github/workflows/deploy.yml` installs Composer and npm dependencies, builds the assets and deploys via rsync.

`.rsync-exclude` protects server-owned data.

- `data/storage/content/` — content
- `data/storage/accounts/` — Panel users
- `data/storage/.license` — license
- `data/storage/.tm-licenses`, `data/storage/.seo-license` — plugin licenses (SEO)
- `data/storage/backups/` — backup archives
- `site/config/retour.yml` — redirects managed in the Panel
- `data/runtime/logs/`, `data/runtime/sessions/` — runtime state
- `public/media/` — generated thumbnails

On the server, `data/` must be a persistent directory. With zero-downtime/release deploys, add `data/` (and `public/media/`) as shared directories. Never run `rsync --delete` or `git clean -fdx` over `data/` without excluding it.

## How was this created

```bash
ddev composer create-project getkirby/composerkit .
ddev composer require arnoson/kirby-vite vlucas/phpdotenv
ddev composer require --dev getkirby/cli
ddev composer require tobimori/kirby-seo:^3.0@rc distantnative/retour-for-kirby \
  sylvainjule/backups bnomei/kirby-janitor gearsdigital/periscope-for-kirby \
  johannschopplich/kirbylog
...
```

Then the Blog blueprints, blocks and the Vite/Tailwind setup were added.

## License

Composerkit: MIT License © Kirby Team.
Kirby CMS: [Kirby License](https://getkirby.com/license) © Bastian Allgeier.

For production pages, a Kirby license is required.
