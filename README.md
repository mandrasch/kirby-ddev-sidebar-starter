<img src="http://getkirby.com/assets/images/github/plainkit.jpg" width="300">

**Kirby: the CMS that adapts to any project, loved by developers and editors alike.**
The Plainkit is a minimal Kirby setup with the basics you need to start a project from scratch. It is the ideal choice if you are already familiar with Kirby and want to start step-by-step.

You can learn more about Kirby at [getkirby.com](https://getkirby.com).

### Try Kirby for free

You can try Kirby and the Plainkit on your local machine or on a test server as long as you need to make sure it is the right tool for your next project. … and when you’re convinced, [buy your license](https://getkirby.com/buy).

### Get going

Read our guide on [how to get started with Kirby](https://getkirby.com/docs/guide/quickstart).

You can [download the latest version](https://github.com/getkirby/plainkit/archive/main.zip) of the Plainkit.
If you are familiar with Git, you can clone Kirby's Plainkit repository from Github.

    git clone https://github.com/getkirby/plainkit.git

## Staticache cache experiment

This Plainkit is set up to experiment with [Staticache](https://plugins.getkirby.com/getkirby/staticache). Staticache renders pages once and stores the result as a static HTML file. The web server can then serve that file directly without booting Kirby.

### What is configured

- `site/plugins/staticache` – the plugin. Version 2.1.0 is installed manually because its Composer package still declares Kirby 3–5 support, although the plugin itself works with Kirby 6.
- `site/config/config.php` – enables the pages cache with the `static` driver.
- `.htaccess` – serves matching files from `site/cache/<host>/pages/` before Kirby handles the request.
- `.ddev/config.yaml` – DDEV uses Apache, so the `.htaccess` integration is active locally.

### Simulate the cache locally

1. Start DDEV and open the site:

   ```bash
   ddev start
   ddev launch
   ```

2. Remove the cached pages:

   ```bash
   ddev exec bash -c 'rm -rf site/cache/*/pages'
   ```

3. Request the home page once (cache miss – Kirby renders the page and writes the cache):

   ```bash
   curl -sk -o /dev/null -w 'first request: %{time_total}s\n' \
     https://kirby6-plainkit-cache-experiment.ddev.site/
   ```

4. Request it again (cache hit – Apache serves the static file):

   ```bash
   curl -sk -o /dev/null -w 'second request: %{time_total}s\n' \
     https://kirby6-plainkit-cache-experiment.ddev.site/
   ```

5. Verify that the response came from Staticache:

   ```bash
   curl -sk https://kirby6-plainkit-cache-experiment.ddev.site/ | tail -n 1
   # <!-- static 2026-12-01T10:54:04+01:00 -->

   find site/cache -path '*/pages/*' -type f
   # site/cache/kirby6-plainkit-cache-experiment.ddev.site/pages/index.html
   ```

   The `<!-- static … -->` comment is appended to cached HTML files by the plugin.

6. Clear the cache again whenever you change templates, snippets or plugins:

   ```bash
   ddev exec bash -c 'rm -rf site/cache/*/pages'
   ```

   Saving content in the Panel flushes the pages cache automatically. The cache folder is ignored by Git.

### Using PHP's built-in server instead

`composer start` uses PHP's built-in web server, which ignores `.htaccess`. If you want to simulate Staticache there, add the [PHP loader from the Staticache README](https://github.com/getkirby/staticache#php-loader) to the top of `index.php`. It serves cached files on `GET`/`HEAD` requests and passes everything else through to Kirby. For local development with DDEV, the Apache `.htaccess` setup above is the better option because it behaves like production.

### Caveats

Staticache serves cached HTML before Kirby runs. Logged-in users can therefore receive cached pages as well, and any response that differs per visitor or request should be excluded with the plugin's `cache.pages.ignore` option. Also note that this is a page cache only: Panel requests and asset files are not cached by these rules.

## What's Kirby?

-   **[getkirby.com](https://getkirby.com)** – Get to know the CMS.
-   **[Try it](https://getkirby.com/try)** – Take a test ride with our online demo. Or download one of our kits to get started.
-   **[Documentation](https://getkirby.com/docs/guide)** – Read the official guide, reference and cookbook recipes.
-   **[Issues](https://github.com/getkirby/kirby/issues)** – Report bugs and other problems.
-   **[Feedback](https://feedback.getkirby.com)** – You have an idea for Kirby? Share it.
-   **[Forum](https://forum.getkirby.com)** – Whenever you get stuck, don't hesitate to reach out for questions and support.
-   **[Discord](https://chat.getkirby.com)** – Hang out and meet the community.
-   **[Mastodon](https://mastodon.social/@getkirby)** – Spread the word.
-   **[Bluesky](https://bsky.app/profile/getkirby.com)** – Spread the word.

---

© 2009 Bastian Allgeier
[getkirby.com](https://getkirby.com) · [License agreement](https://getkirby.com/license)
