# Kirby 6 DDEV Demo

A small Kirby 6 project based on the official Plainkit. It adds example content, a Blog channel, a blocks-based page builder, Staticache, Vite + Tailwind CSS and DDEV-specific configuration.

It demonstrates:

- Kirby 6 blueprints with root-level fields and field-based layouts
- A Blog channel with pagelists for drafts, review and published posts
- Inline blocks for headlines, writer, textarea and images
- Staticache with Apache `.htaccess`
- Vite 8 + Tailwind CSS 4 running through DDEV
- Custom Panel menu entries for Pages and Blog

## Quick start

```bash
ddev start
ddev npm install
ddev npm run build
```

Open:

- Site: `https://kirby-v6-ddev-demo.ddev.site`
- Panel: `https://kirby-v6-ddev-demo.ddev.site/panel`

## Frontend: Vite + Tailwind CSS

The frontend is built with Vite 8 and Tailwind CSS 4 using [arnoson/kirby-vite](https://github.com/arnoson/kirby-vite).

On a fresh checkout, run `ddev npm install` and `ddev npm run build` once before opening the site.

### Local development with DDEV

Vite runs inside the DDEV web container and is exposed through DDEV’s router:

```bash
ddev npm install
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

## Pages and Blog in the Panel

The Panel sidebar contains **Site**, **Pages** and **Blog**:

- **Site** is the original site dashboard.
- **Pages** opens `/panel/pages/pages`, a fixed utility page with a pages-only pagelist and the page **Add** button.
- **Blog** opens `/panel/pages/blog`, the Blog channel.

The Pages utility page is unlisted and non-deletable. Its frontend URL `/pages` redirects to the home page. Add buttons are restored on the Pages pagelists.

`/blog` is a Kirby page that works like a channel/section:

- `site/blueprints/pages/blog.yml` defines the channel and its three pagelists: drafts, in review and published.
- `site/blueprints/pages/blog-post.yml` defines the blog posts with the shared blocks field.
- `site/blueprints/fields/blog.yml` is the reusable pagelist used on the Blog page and on the dashboard.
- `content/blog/blog.txt` creates the `/blog` page.
- The Blog page is fixed for editors (`changeSlug: false`, `changeStatus: false`, `changeTemplate: false`, `changeTitle: false`, `delete: false`).
- Blog posts are normal child pages and can be created and deleted by editors.
- `content/blog/1_welcome/blog-post.txt` is a sample post; delete it if you don’t need it.

## Content blocks

Pages and blog posts share a blocks field with four block types:

- Headline — supports H2, H3, H4 and H5
- Writer
- Textarea
- Image

All block types use inline field previews (`preview: fields` + `wysiwyg: true`), so their content can be edited directly in the block instead of in a drawer. The block blueprints live in `site/blueprints/blocks/`; their frontend snippets live in `site/snippets/blocks/`.

## Staticache cache experiment

This Plainkit is set up to experiment with [Staticache](https://plugins.getkirby.com/getkirby/staticache). Staticache renders pages once and stores the result as a static HTML file. The web server can then serve that file directly without booting Kirby.

### What is configured

- `site/plugins/staticache` – the plugin. Version 2.1.0 is installed manually because its Composer package still declares Kirby 3–5 support, although the plugin itself works with Kirby 6.
- `site/config/config.php` – enables the pages cache with the `static` driver, except while Vite’s `.dev` file exists.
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
   ddev exec bash -c \
     'KIRBY_HOST=kirby-v6-ddev-demo.ddev.site vendor/bin/kirby clear:cache pages'
   ```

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
   ddev exec bash -c \
     'KIRBY_HOST=kirby-v6-ddev-demo.ddev.site vendor/bin/kirby clear:cache pages'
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

Adjusted the Vite config for DDEV usage and installed plugins like Staticache.

## How would this be deployed

In a real project, the `content/` folder would not be tracked in Git. It is tracked in this demo repository only so the example pages and blog posts work immediately after cloning.

For deployment, build the frontend assets (`ddev npm run build` or `npm run build` in CI), deploy the `dist/` folder, run `composer install --no-dev`, and configure Staticache / `.htaccess` (or the equivalent nginx rules) on the target server. Content would be managed separately, e.g. with backups, rsync or a content sync workflow.

## License

© Bastian Allgeier
[getkirby.com](https://getkirby.com) · [License agreement](https://getkirby.com/license)

For production pages, a Kirby license is required.

### Try Kirby for free

You can try Kirby and the Plainkit on your local machine or on a test server as long as you need to make sure it is the right tool for your next project. … and when you’re convinced, [buy your license](https://getkirby.com/buy).
