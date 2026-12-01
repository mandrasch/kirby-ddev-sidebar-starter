# Kirby 6 DDEV Demo

A small Kirby 6 project based on the official [Plainkit](https://github.com/getkirby/plainkit). It adds example content, a Blog channel, a blocks-based page builder, Staticache, Vite + Tailwind CSS and DDEV-specific configuration.

It demonstrates:

- Kirby 6 blueprints with root-level fields and field-based layouts
- A Blog channel with pagelists for drafts, review and published posts
- Inline blocks for headlines, writer, textarea and images
- Staticache with Apache `.htaccess`
- Environment-based configuration via `.env` (phpdotenv)
- Vite 8 + Tailwind CSS 4 running through DDEV
- Custom Panel menu entries for Pages and Blog

🚧 This is work in progress 🚧

## TODO

- [ ] Let reviewers check for best practice
- [ ] Find a general solution for a Pages overview in the Panel. Kirby has no built-in `/panel/pages` list. This demo uses a project-specific custom Panel area/view in `site/plugins/pages-area/`. Alternatives: [Kirby Explorer](https://plugins.getkirby.com/kirbydesk/kirby-explorer) and [Blueprint Areas](https://plugins.getkirby.com/grommasdietz/blueprint-areas).

### Try Kirby for free

You can try Kirby on your local machine or on a test server as long as you need to make sure it is the right tool for your next project. … and when you’re convinced, [buy your license](https://getkirby.com/buy).

## Quick start

```bash
cp .env.example .env
ddev start
ddev npm install
ddev npm run build
```

Open:

- Site: `https://kirby-v6-ddev-demo.ddev.site`
- Panel: `https://kirby-v6-ddev-demo.ddev.site/panel`

## Environment variables

The project uses [vlucas/phpdotenv](https://github.com/vlucas/phpdotenv) directly to load `.env` and `.env.local` in `site/config/config.php`. The setup is based on the [Kirby Baukasten configuration](https://github.com/tobimori/kirby-baukasten/blob/main/site/config/config.php). Copy the example file once:

```bash
cp .env.example .env
```

`.env` is ignored by Git. It is loaded manually in `site/config/config.php` before Kirby parses the configuration. The tracked `.env.example` already contains the DDEV URL and the default debug/cache flags.

The loader uses phpdotenv's immutable mode, so environment variables already set by the server take precedence. In production, either do not deploy `.env` and set the variables on the server, or make sure the `.env` file contains the production values.

| Variable | Purpose |
| --- | --- |
| `APP_URL` | Fixed Kirby base URL. For DDEV: `https://kirby-v6-ddev-demo.ddev.site`. It also makes the Kirby CLI clear the correct host cache. |
| `KIRBY_DEBUG` | `true` or `false`. Use `false` for production. |
| `KIRBY_CACHE` | `true` or `false` to enable/disable Staticache. Vite dev mode always disables the page cache via `.dev`. |

`KIRBY_CACHE=true` is set in `.env.example` so the local cache experiment works out of the box. Set it to `false` to disable Staticache.

On production, set the same values as real server environment variables, or deploy a `.env` file that is kept out of Git. If you disable Staticache, clear the existing static cache files.

## Frontend: Vite + Tailwind CSS

The frontend is built with Vite 8 and Tailwind CSS 4 using [arnoson/kirby-vite](https://github.com/arnoson/kirby-vite).

On a fresh checkout, run `ddev npm install` and `ddev npm run build` once before opening the site.

### Local development with DDEV

Vite runs inside the DDEV web container and is exposed through DDEV’s router:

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

This writes the manifest and hashed assets to `dist/`. The Vite/Kirby helper generates `site/config/vite.config.php`; both are ignored by Git. The template loads the bundled assets with:

```php
<?= vite()->js('index.js', ['defer' => true]) ?>
<?= vite()->css('index.js') ?>
```

## Panel navigation

- **Pages** is a project-specific custom Panel area/view in `site/plugins/pages-area/`. It lists top-level pages and opens the core page creation dialog.
- **Blog** is a custom Panel menu entry pointing at the `/blog` channel.
- Kirby has no built-in `/panel/pages` overview; see the TODO at the top for general solutions.

## Staticache cache experiment

This demo is set up to experiment with [Staticache](https://plugins.getkirby.com/getkirby/staticache). Staticache renders pages once and stores the result as a static HTML file. The web server can then serve that file directly without booting Kirby.

### What is configured

- `site/plugins/staticache` – the plugin. Version 2.1.0 is installed manually because its Composer package still declares Kirby 3–5 support, although the plugin itself works with Kirby 6.
- `site/config/config.php` – enables the pages cache with the `static` driver when `KIRBY_CACHE=true`, except while Vite’s `.dev` file exists.
- `vlucas/phpdotenv` + `site/config/config.php` – loads `.env` and `.env.local` and defines the `env()` helper.
- `.env` / `.env.example` – `APP_URL`, `KIRBY_DEBUG` and `KIRBY_CACHE`. `.env` is ignored by Git.
- `.htaccess` – serves matching files from `site/cache/<host>/pages/` before Kirby handles the request, but skips the static cache while `.dev` exists.
- `.ddev/config.yaml` – DDEV uses Apache, so the `.htaccess` integration is active locally.
- `getkirby/cli` – installed as a dev dependency for clearing the pages cache from the command line.

### Simulate the cache locally

Staticache caches the rendered HTML, including the hashed Vite asset URLs. Always run the production build before testing the cache.

1. Stop the Vite dev server if it is running (`Ctrl+C`). This removes `.dev` and re-enables Staticache.

2. Install frontend dependencies once:

    ```bash
    ddev npm install
    ```

3. Build the latest production assets:

    ```bash
    ddev npm run build
    ```

4. Clear stale cached pages so they don’t reference old asset hashes:

    ```bash
    ddev exec vendor/bin/kirby clear:cache pages
    ```

    `APP_URL` in `.env` makes the CLI target the DDEV host automatically.

    As a fallback without the Kirby CLI:

    ```bash
    ddev exec bash -c 'rm -rf site/cache/*/pages'
    ```

5. Request the home page once (cache miss – Kirby renders the page and writes the cache):

    ```bash
    curl -sk -o /dev/null -w 'first request: %{time_total}s\n' \
      https://kirby-v6-ddev-demo.ddev.site/
    ```

6. Request it again (cache hit – Apache serves the static file):

    ```bash
    curl -sk -o /dev/null -w 'second request: %{time_total}s\n' \
      https://kirby-v6-ddev-demo.ddev.site/
    ```

7. Verify that the response came from Staticache:

    ```bash
    curl -sk https://kirby-v6-ddev-demo.ddev.site/ | tail -n 1
    # <!-- static 2026-12-01T10:54:04+01:00 -->

    find site/cache -path '*/pages/*' -type f
    # site/cache/kirby-v6-ddev-demo.ddev.site/pages/index.html
    ```

    The `<!-- static … -->` comment is appended to cached HTML files by the plugin.

8. Clear the cache again whenever you change templates, snippets or plugins:

    ```bash
    ddev exec vendor/bin/kirby clear:cache pages
    ```

    Saving content in the Panel flushes the pages cache automatically. The cache folder is ignored by Git.

### Using PHP's built-in server instead

`composer start` uses PHP's built-in web server, which ignores `.htaccess`. If you want to simulate Staticache there, add the [PHP loader from the Staticache README](https://github.com/getkirby/staticache#php-loader) to the top of `index.php`. It serves cached files on `GET`/`HEAD` requests and passes everything else through to Kirby. For local development with DDEV, the Apache `.htaccess` setup above is the better option because it behaves like production.

### Caveats

Staticache serves cached HTML before Kirby runs. Logged-in users can therefore receive cached pages as well, and any response that differs per visitor or request should be excluded with the plugin's `cache.pages.ignore` option. Also note that this is a page cache only: Panel requests and asset files are not cached by these rules.

## How was this created

Installed via Plainkit:

```bash
mkdir kirby-v6-ddev-demo && cd kirby-v6-ddev-demo && ddev config --php-version=8.4 --omit-containers=db && ddev composer create-project getkirby/plainkit . && ddev launch /panel
```

Adjusted the Vite config for DDEV usage, installed plugins like Staticache and Kirby Vite, and added DotEnv support with phpdotenv.

## How would this be deployed

In a real project, the `content/` folder would not be tracked in Git. It is tracked in this demo repository only so the example pages and blog posts work immediately after cloning.

The GitHub Actions workflow in `.github/workflows/deploy.yml` deploys on every push to `main` and via manual dispatch. It:

- installs production Composer dependencies
- builds the Vite assets with Node 24
- rsyncs the app with `--delete` using `.rsync-exclude`

Required repository secrets:

- `RSYNC_HOST`
- `RSYNC_USER`
- `RSYNC_SSH_KEY`
- `RSYNC_PATH` — remote document root, ending with `/`
- `RSYNC_PORT` — optional, defaults to `22`

The exclude file protects server-owned data:

- `content/` and `media/`
- `site/accounts/` and `site/sessions/`
- `.env`, `site/config/.license` and `site/config/env.php`

`site/cache` is intentionally included so rsync `--delete` removes stale Staticache files during deployment.

For the first deployment, create the remote `.env` (`APP_URL`, `KIRBY_DEBUG=false`, `KIRBY_CACHE=true`), the Kirby license, the initial accounts and the editorial content. `media/` is generated by Kirby.

Content is managed separately, e.g. with backups, rsync or a content sync workflow. Configure Staticache / `.htaccess` (or equivalent nginx rules) on the target server.

## Other demo / starterkits

- [Kirby Baukasten](https://github.com/tobimori/kirby-baukasten) – batteries-included Kirby boilerplate with Tailwind, Vite and environment-based configuration.
- [Kirby Starterkit](https://github.com/getkirby/starterkit) – the official Kirby example project.

## License

Plainkit & Kirby CMS: © Bastian Allgeier
[getkirby.com](https://getkirby.com) · [License agreement](https://getkirby.com/license)

For production pages, a Kirby license is required.
