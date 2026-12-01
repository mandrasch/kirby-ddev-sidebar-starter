# Kirby 6 Composerkit Demo

A small Kirby 6 project based on the official [Composerkit](https://github.com/getkirby/composerkit). It adds a Blog channel, a blocks-based page builder, Staticache, Vite + Tailwind CSS and DDEV configuration.

It demonstrates:

- Kirby 6 blueprints with root-level fields and field-based layouts
- A Blog channel with pagelists for drafts, review and published posts
- Inline blocks for headlines, writer, textarea and images
- Staticache served before Kirby boots (PHP loader)
- Environment-based configuration via `.env` (phpdotenv)
- Vite 8 + Tailwind CSS 4 running through DDEV
- A custom Pages Panel area and a Blog menu entry
- A fully Composer-managed install: `public/` docroot, CMS in `vendor/`, no `kirby/` folder

🚧 This is work in progress 🚧

## TODO

- [ ] Let reviewers check for best practice
- [ ] Find a general solution for a Pages overview in the Panel. Kirby has no built-in `/panel/pages` list. This demo uses a project-specific custom Panel area/view in `site/plugins/pages-area/`. Alternatives: [Kirby Explorer](https://plugins.getkirby.com/kirbydesk/kirby-explorer) and [Blueprint Areas](https://plugins.getkirby.com/grommasdietz/blueprint-areas).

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

Open:

- Site: `https://kirby-v6-ddev-demo.ddev.site`
- Panel: `https://kirby-v6-ddev-demo.ddev.site/panel`

There is **no demo content**. On the first visit to the Panel, Kirby asks you to create an admin account. Then create the site structure in the Panel:

1. Create a **Home** page with the **Home** template.
2. Create a **Blog** page with the **Blog** template.
3. Add blog posts under the Blog page.

Until a Home page exists, `/` returns Kirby's "home page does not exist" error. That is expected for a clean install.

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

## Environment variables

The project uses [vlucas/phpdotenv](https://github.com/vlucas/phpdotenv) directly to load `.env` and `.env.local` in `site/config/config.php`. The setup is based on the [Kirby Baukasten configuration](https://github.com/tobimori/kirby-baukasten/blob/main/site/config/config.php).

```bash
cp .env.example .env
```

`.env` is ignored by Git. The loader uses phpdotenv's immutable mode, so environment variables already set by the server take precedence. In production, either do not deploy `.env` and set the variables on the server, or make sure the `.env` file contains the production values.

| Variable | Purpose |
| --- | --- |
| `APP_URL` | Fixed Kirby base URL. For DDEV: `https://kirby-v6-ddev-demo.ddev.site`. It also makes the Kirby CLI clear the correct host cache. |
| `KIRBY_DEBUG` | `true` or `false`. Use `false` for production. |
| `KIRBY_CACHE` | `true` or `false` to enable/disable Staticache. Vite dev mode always disables the page cache via `.dev`. |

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

- **Pages** is a project-specific custom Panel area/view in `site/plugins/pages-area/`. It lists top-level pages and opens the core page creation dialog.
- **Blog** is a custom Panel menu entry pointing at the `/blog` channel. It only appears once a page with the `blog` template exists.
- Only one blog page can be created. A `page.create:before` hook blocks additional pages with the `blog` template.
- Kirby has no built-in `/panel/pages` overview; see the TODO at the top for general solutions.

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

`getkirby/cli` is installed as a dev dependency and works with the `public/index.php` layout, e.g. for clearing caches.

`site/plugins/staticache` is the single manually vendored plugin. When its Composer package supports Kirby 6, it can be installed with Composer and the folder removed.

## Deployment

The GitHub Actions workflow in `.github/workflows/deploy.yml` installs Composer and npm dependencies, builds the assets and deploys via rsync. `.rsync-exclude` protects server-owned data:

- `data/storage/content/` — content
- `data/storage/accounts/` — Panel users
- `data/storage/.license` — license
- `data/runtime/logs/`, `data/runtime/sessions/` — runtime state
- `public/media/` — generated thumbnails

`data/runtime/cache/` is intentionally **not** excluded. The repository only contains `.gitkeep`, so `rsync --delete` clears stale Staticache files during deployment; they are regenerated on the next request.

On the server, `data/` must be a persistent directory. With zero-downtime/release deploys, add `data/` (and `public/media/`) as shared directories. Never run `rsync --delete` or `git clean -fdx` over `data/` without excluding it.

## How was this created

```bash
ddev composer create-project getkirby/composerkit .
ddev composer require arnoson/kirby-vite vlucas/phpdotenv
ddev composer require --dev getkirby/cli
```

Then the Blog blueprints, blocks, the custom Pages Panel area, Staticache and the Vite/Tailwind setup were added.

## License

Composerkit: MIT License © Kirby Team.
Kirby CMS: [Kirby License](https://getkirby.com/license) © Bastian Allgeier.

For production pages, a Kirby license is required.
