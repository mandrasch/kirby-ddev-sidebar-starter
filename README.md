# Kirby 6 Composerkit Demo

A small Kirby v6 project based on the official [getkirby/composerkit](https://github.com/getkirby/composerkit). It adds a Blog channel, a blocks-based page builder, Staticache, Vite + Tailwind CSS and DDEV configuration.

🚧 This is work in progress 🚧

## TODO

- [ ] Let reviewers check for best practice
- [x] Is the custom panel area style for blog a good solution? My main goal: Blog posts should have their own sidebar menu entry (like Craft CMS does). — resolved: no custom area or dialog anymore. The **Blog posts** sidebar entry links to the blog page's Panel view (only shown once the page exists), the required channel page is seeded with the README commands (admin-only create dialog as fallback), and role restrictions are native blueprint options.
- [x] Find a general solution for a Pages overview in the Panel — resolved for this demo: the custom `/panel/pages` area was removed. The built-in site view (`/panel/site`, the `pages` pagelist on `site.yml`) is the pages overview. For larger page trees, [Kirby Explorer](https://plugins.getkirby.com/kirbydesk/kirby-explorer) and [Blueprint Areas](https://plugins.getkirby.com/grommasdietz/blueprint-areas) are still worth a look.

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

## Required pages and roles

### Why do i need to create required pages?

- **A blueprint is only a schema.** It defines fields, sections and options for a template — it does not create a page. A page exists only once there is a folder and content file under `data/storage/content/`.
- **Content is not in Git.** The repository ships blueprints, templates and snippets, but no content — it lives on the server and is excluded from Git. A fresh clone or first deployment therefore has the `home` and `blog` blueprints but none of the pages they describe.
- **The Panel depends on them.** The _Recent blog posts_ list on the site view resolves `parent: kirby.page('blog')` while its props are rendered, without a per-field safety net, so a missing blog page breaks the site view — the very screen you would use to create it.
- **Seeding is the content step the blueprint cannot do.** Two filesystem writes create the pages before the first Panel visit — no PHP, no DDEV, idempotent — the same approach as the [Kirby Baukasten](https://github.com/tobimori/kirby-baukasten) template, identical locally and over SSH on first deployment.
- **The file layout carries what the blueprint cannot.** `0_home/` sets the Home page's sort position, the bare `blog/` folder creates the channel page as unlisted, the file names (`home.txt`/`blog.txt`) select the template, and the literal UUIDs keep references stable.

**Home** and **Blog** are required pages — the Panel itself depends on them: the _Recent blog posts_ list on the site view resolves `parent: kirby.page('blog')` when its props are rendered, and Kirby renders field props without a per-field safety net, so a missing blog page would break the whole site view (the very screen you'd need to fix it). Both pages are therefore **seeded with bash before the first Panel visit** — the same approach as the [Kirby Baukasten](https://github.com/tobimori/kirby-baukasten):

```bash
mkdir -p data/storage/content/0_home && printf 'Title: Home\n\n----\n\nUuid: home\n' > data/storage/content/0_home/home.txt
mkdir -p data/storage/content/blog && printf 'Title: Blog\n\n----\n\nUuid: blog\n' > data/storage/content/blog/blog.txt
```

Plain filesystem writes — no PHP, no DDEV involved: run them in the project root locally, and identically on the server's **first deployment via SSH**. `0_home/` creates a listed Home page (the number is its sort position), the bare `blog/` folder creates the unlisted channel page; the content file name encodes the template (`home.txt`/`blog.txt`), and the literal UUIDs are the baukasten-proven pattern. The commands are idempotent — re-run them any time, including after a [start fresh](#start-fresh) reset.

**Why seeding instead of creating pages manually in the Panel?** That works too — admins may create both pages via the ordinary create dialog, and the role maps below govern it — but then the recent-posts list would have to fall back to a defensive query and its link would become a plain anchor that reloads the page instead of navigating within the Panel. Seeding buys zero-touch kickoffs on every clone **and** the native heading link, which is the right trade for a base template with repeated deployments.

The channel page is required infrastructure either way, so its blueprint locks it down:

```yaml
# site/blueprints/pages/blog.yml
options:
  delete: false # required page: seeded, never deleted via the Panel
  create:
    "*": false # editors can't create the channel page
    admin: true # admins may re-create it via the create dialog (fallback)
```

The Panel reads the same options to decide which buttons to show: nobody sees a delete button for the blog page, and the server rejects any attempt to delete it. Editors can neither create nor delete the channel page — they just work within it, drafting, reviewing and publishing posts. (Editors still _see_ "Blog" in the create dialog's template dropdown — Kirby lists accepted blueprints regardless of role — but submitting it fails for them.)

Until the required pages are created, `/` returns Kirby's "home page does not exist" error. That is expected before step 1.

### Editors

An **Editor** role ships with the project (`site/blueprints/users/editor.yml`). Kirby 6 itself only provides the `admin` and `nobody` roles, so this blueprint is what makes an editor account possible at all.

Editors can log in, edit all existing pages and posts, create, edit and publish blog posts. They have **no** access to the Users or System areas, cannot rename the site, and cannot change a page's template. Creation of the required pages and of generic Default pages is admin-only via the native `options.create` role maps in `home.yml`, `default.yml` and `blog.yml` — the sidebar hides the matching entries automatically, because `panel.menu` entries are filtered by the role's `access` permissions.

To test the role locally: create a user with the **Editor** role in the Panel, log in with it in a separate browser profile, and delete the account afterwards. Accounts live in `data/storage/accounts/` and are never committed or deployed.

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

## Project structure

```
public/        web root (index.php, .htaccess, media/, dist/)
data/          content, accounts, cache, logs, sessions, license
site/          blueprints, templates, snippets, config, plugins
vendor/        Composer dependencies, including the CMS
```

- `getkirby/cms` is installed in `vendor/getkirby/cms` (`"kirby-cms-path": false`). There is no root `kirby/` directory.
- `composer.lock` is the source of truth for all PHP dependencies.
- `data/storage/content/` is intentionally **not** part of the repository.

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

# Staticache HTML and other caches
rm -rf data/runtime/cache/*
ddev exec vendor/bin/kirby clear:cache pages

# optional: log out everywhere
rm -rf data/runtime/sessions/*
```

The `*` globs keep the tracked `.gitignore` and `.gitkeep` files in place, so the repository stays clean. This reset is destructive and not recoverable from Git — content is never versioned (see above), so pull the production content down first if you need it. The license file (`data/storage/.license`) is not touched. After a reset, re-run the required-pages commands from [Required pages and roles](#required-pages-and-roles) to restore the seeded Home and Blog pages.

## Environment variables

The project uses [vlucas/phpdotenv](https://github.com/vlucas/phpdotenv) directly to load `.env` and `.env.local` in `site/config/config.php`. The setup is based on the [Kirby Baukasten configuration](https://github.com/tobimori/kirby-baukasten/blob/main/site/config/config.php).

```bash
cp .env.example .env
```

`.env` is ignored by Git. The loader uses phpdotenv's immutable mode, so environment variables already set by the server take precedence. In production, either do not deploy `.env` and set the variables on the server, or make sure the `.env` file contains the production values.

| Variable      | Purpose                                                                                                                           |
| ------------- | --------------------------------------------------------------------------------------------------------------------------------- |
| `APP_URL`     | Fixed Kirby base URL. For DDEV: `https://kirby-v6-ddev-demo.ddev.site`. It also makes the Kirby CLI clear the correct host cache. |
| `KIRBY_DEBUG` | `true` or `false`. Use `false` for production.                                                                                    |
| `KIRBY_CACHE` | `true` or `false` to enable/disable Staticache. Vite dev mode always disables the page cache via `.dev`.                          |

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

While Vite is running, it creates a `.dev` file. Staticache is automatically disabled in that mode, so cached HTML never contains Vite dev-server URLs.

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

All plugins are installed with Composer and land in `site/plugins/` via `getkirby/composer-installer`. That folder is generated and ignored by Git — never edit a plugin there, change its version in `composer.json` instead. `composer install --no-dev` on the server installs them because they are production dependencies.

### SEO — `tobimori/kirby-seo`

- Pinned to `^3.0@rc`: version 2.x refuses to boot on Kirby 6, 3.0 is the first Kirby 6 line and is currently a release candidate.
- It is **paid for public servers**. Local usage needs no license; activate your license in the Panel under **SEO → Activate**. The signed license file is `data/storage/.tm-licenses` (ignored by Git, excluded from deploys) — activate on the server after the first deployment.
- `site/config/config.php` sets the canonical base from `APP_URL` and `locale: en_US`. The canonical base is only set when `APP_URL` exists, so a missing variable never produces an empty canonical.
- `site/snippets/header.php` renders `snippet('seo/head')` (title, description, canonical, robots, Open Graph) and `site/snippets/footer.php` renders `snippet('seo/schemas')` (Schema.org/JSON-LD, a no-op unless `spatie/schema-org` is installed).
- The site blueprint carries the global SEO tab; `home`, `default`, `blog` and `blog-post` each add their own `seo` tab for page-level overrides. Fields left empty fall back through the plugin's meta cascade.

### Redirects — `distantnative/retour-for-kirby`

- Adds a **Retour** area: rule-based redirects (wildcards, status codes) plus a 404 log of requests that hit nothing.
- Redirects are stored in `site/config/retour.yml`. That file is **server-owned**: it is ignored by Git and excluded from the rsync deployment, because redirects are managed in the Panel on the live site. The 404 database lives in `data/runtime/logs/retour/log.sqlite` (runtime, ignored).
- After adding or changing redirects, clear the Staticache pages cache (`ddev exec vendor/bin/kirby clear:cache pages`). Staticache serves already-rendered HTML before Kirby boots, so a cached URL would otherwise ignore the new redirect until the cache is flushed.

### Backups — `sylvainjule/backups` + `bnomei/kirby-janitor`

- Adds a **Backups** area to create, download and delete backups. `sylvainjule/backups` calls Janitor internally, so `bnomei/kirby-janitor` is required (and also available for the `janitor` Panel field type).
- Backups are ZIPs of Janitor's default roots: `data/storage/accounts/` and `data/storage/content/`. Code is not included — it lives in Git. Archives are written to `data/storage/backups/`; the download button creates a temporary copy in `public/assets/backups-temp/` and removes it when you leave the view.
- Both paths are ignored by Git, and `data/storage/backups/` is excluded from deployments so `rsync --delete` can never remove your archives.
- Janitor needs the Kirby CLI, which is why `getkirby/cli` is a production dependency in practice (it is listed as a dev dependency; Janitor requires it transitively).

### Logs — `gearsdigital/periscope-for-kirby` + `johannschopplich/kirbylog`

- **Logs** area reads the `*.log` files in `data/runtime/logs/` (the `logs` root configured in `public/index.php`) with level filters, search and raw download.
- `kirbylog($value, 'error')` from any template, controller or hook appends an entry to `data/runtime/logs/<Y-m-d>.log`, which is exactly the format the viewer expects.
- Kirby 6 does not write exception logs to files by itself (failed logins go to `data/storage/accounts/.logins`), so this area only fills up once you log something.

## Staticache

Staticache renders pages once and stores the result as static HTML. The result is served without booting Kirby.

### How it is wired

- `site/plugins/staticache` — the plugin. Version 2.1.0 is installed manually because its Composer package still declares Kirby 3–5 support, although the plugin itself works with Kirby 6.
- `site/config/config.php` — enables the pages cache with the `static` driver when `KIRBY_CACHE=true`, except while Vite's `.dev` file exists.
- `public/index.php` — a small PHP loader at the top serves cached HTML directly from `data/runtime/cache/<host>/pages/` before Kirby is loaded. The loader is skipped while `.dev` exists.
- `data/runtime/cache/` — the cache storage. It is part of the runtime directory and is never committed.

The PHP loader is used because the cache lives outside the `public/` docroot. It is still much faster than Kirby's regular page cache because Kirby is not booted at all.

### Simulate the cache locally

Staticache caches the rendered HTML, including the hashed Vite asset URLs. Always run the production build before testing the cache.

1. Stop the Vite dev server (`Ctrl+C`). This removes `.dev` and re-enables Staticache.

2. Install frontend dependencies once:

   ```bash
   ddev npm install
   ```

3. Build the latest production assets:

   ```bash
   ddev npm run build
   ```

4. Clear stale cached pages:

   ```bash
   ddev exec vendor/bin/kirby clear:cache pages
   ```

5. Request the home page twice:

   ```bash
   curl -sk -o /dev/null -w 'first request: %{time_total}s\n' https://kirby-v6-ddev-demo.ddev.site/
   curl -sk -o /dev/null -w 'second request: %{time_total}s\n' https://kirby-v6-ddev-demo.ddev.site/
   ```

6. Verify the response came from Staticache:

   ```bash
   curl -sk https://kirby-v6-ddev-demo.ddev.site/ | tail -n 1
   # <!-- static 2026-12-01T10:54:04+01:00 -->

   find data/runtime/cache -path '*/pages/*' -type f
   # data/runtime/cache/kirby-v6-ddev-demo.ddev.site/pages/index.html
   ```

7. Clear the cache whenever you change templates, snippets or plugins:

   ```bash
   ddev exec vendor/bin/kirby clear:cache pages
   ```

Saving content in the Panel flushes the pages cache automatically.

### Caveats

Staticache serves cached HTML before Kirby runs. Logged-in users can therefore receive cached pages as well, and any response that differs per visitor or request should be excluded with the plugin's `cache.pages.ignore` option. This is a page cache only: Panel requests and asset files are not cached by these rules.

## Composer and updates

The CMS and Composer-installed plugins are managed by Composer:

```bash
# install / restore dependencies
ddev composer install

# update Kirby within the constraint in composer.json
ddev composer update getkirby/cms

# update all dependencies
ddev composer update

# production deploy
composer install --no-dev --optimize-autoloader
```

Commit `composer.json` and `composer.lock` after updates. `vendor/`, the CMS in `vendor/getkirby/cms`, and Composer-installed plugins in `site/plugins/` are ignored by Git and must not be edited.

**Do not use** `kirby upgrade`, `kirby plugin:install` or the Panel update button in this setup. Those are for manual/download installs and bypass `composer.lock`.

`getkirby/cli` is installed as a dev dependency and works with the `public/index.php` layout, e.g. for clearing caches. It is also required at runtime by Janitor (backups), which is why it is present on servers after `composer install --no-dev`.

`site/plugins/staticache` is the single manually vendored plugin. When its Composer package supports Kirby 6, it can be installed with Composer and the folder removed.

Composer-managed plugins: `tobimori/kirby-seo` (`^3.0@rc`), `distantnative/retour-for-kirby`, `sylvainjule/backups`, `bnomei/kirby-janitor`, `gearsdigital/periscope-for-kirby` and `johannschopplich/kirbylog`. Add or upgrade them with `ddev composer require` / `ddev composer update` and commit `composer.json` plus `composer.lock`.

## Deployment

The GitHub Actions workflow in `.github/workflows/deploy.yml` installs Composer and npm dependencies, builds the assets and deploys via rsync. `.rsync-exclude` protects server-owned data:

- `data/storage/content/` — content
- `data/storage/accounts/` — Panel users
- `data/storage/.license` — license
- `data/storage/.tm-licenses`, `data/storage/.seo-license` — plugin licenses (SEO)
- `data/storage/backups/` — backup archives
- `site/config/retour.yml` — redirects managed in the Panel
- `data/runtime/logs/`, `data/runtime/sessions/` — runtime state
- `public/media/` — generated thumbnails

`data/runtime/cache/` is intentionally **not** excluded. The repository only contains `.gitkeep`, so `rsync --delete` clears stale Staticache files during deployment; they are regenerated on the next request.

On the server, `data/` must be a persistent directory. With zero-downtime/release deploys, add `data/` (and `public/media/`) as shared directories. Never run `rsync --delete` or `git clean -fdx` over `data/` without excluding it.

## How was this created

```bash
ddev composer create-project getkirby/composerkit .
ddev composer require arnoson/kirby-vite vlucas/phpdotenv
ddev composer require --dev getkirby/cli
ddev composer require tobimori/kirby-seo:^3.0@rc distantnative/retour-for-kirby \
  sylvainjule/backups bnomei/kirby-janitor gearsdigital/periscope-for-kirby \
  johannschopplich/kirbylog
```

Then the Blog blueprints, blocks, Staticache and the Vite/Tailwind setup were added.

## License

Composerkit: MIT License © Kirby Team.
Kirby CMS: [Kirby License](https://getkirby.com/license) © Bastian Allgeier.

For production pages, a Kirby license is required.
