# Roadmap

Planned and considered work for this starter. Nothing here is a commitment —
for what the project does today, see the [README](README.md).

Items marked **blocked** wait on an upstream release.

## Blockers

- [ ] **The form feature is not production-ready.** The starter pins DreamForm `3.0.0-beta.1`, and that release's own note says: "Do not use it on production sites." The SEO tab runs on `3.0.0-rc.1`, the first release candidate. Both sit on Kirby 6, which shipped on 24 Nov 2026 (the starter is on 6.0.1). Nearly every client site needs a contact form and SEO on launch day, so we could not launch a client on it as shipped. This clears when stable versions of both plugins ship.

## Next

### Content and editor experience

- [ ] Decide between Writer or textarea
- [ ] Latest-posts block: the source is hardcoded to `page('blog')` and the `blog-post` template, and the block can list the page it is on. Needs more conception: a page picker or channel-aware source, plus excluding the current page.
- [ ] Latest-posts block: the `max: 9` in the blueprint is Panel-only; cap the count server-side or add pagination (pagination may be the better long-term model).
- [ ] Latest-posts cards: optional excerpt/summary field instead of showing only date and title.
- [ ] `num: date` vs `num: datetime` for posts — same-day posts share a day-level sorting number.
- [ ] Blog post `author` field: default to the current user.
- [ ] The five item types (`blog-post`, `project`, `reference`, `office`, `product`) are identical clones: each has `date`, `author`, `tags`, `cover` and `blocks`. An office is sorted by date and has an author, and a product has no price. Decide which fields and sort order each channel really needs instead of the shared set (this is about the content model, not the repeated field definitions noted under Code and structure).

### Frontend

- [ ] Add a favicon.
- [ ] Entry detail pages (e.g. `/blog/hello-world`): decide whether they need a fixed hero as well or if this is predefined in agency projects. If yes, a compact header with cover, title and date/author would replace the current bare title.
- [ ] Blog posts: maybe add an optional hero image above the title, separate from the current cover image used in listings and below the title.
- [ ] `blog.php`: filter listed children by the `blog-post` template.
- [ ] Paginated channel pages (`/offices/page:2`) and the Offices search (`?q=`) canonicalize to `/offices`: `tobimori/seo` builds `Meta::canonicalUrl()` from `$page->url()`, which ignores the request. This is a deliberate consolidation (all detail pages are in `sitemap.xml`); if listing page 2+ should be indexed, add a `components.meta` override that self-canonicalizes `page:n` and appends a "Page n" title suffix — and leaves `?q=` filtered. Revisit when a channel itself needs to rank.

### Performance

- [ ] Document the performance baseline in the README: the responsive-image snippet (`site/snippets/image.php`) and the static page cache (the loader in `public/index.php`, files in `data/runtime/cache/pages/`) together cover the use case of an image-heavy tourism or furniture site on inexpensive hosting — each image slot gets its own `srcset` without upscaling, and pages are served from `data/runtime/cache/pages/` before Kirby boots.

### Testing and QA

- [ ] Automated test and QA gate: add a test suite and make it a required CI job before deploy. Cover PHP unit tests (Pest/PHPUnit) for `site/config/config.php`, the static-cache loader in `public/index.php` and the local plugins, Playwright smoke tests for the seeded pages, the Panel login and the block registry, a link/HTML check and a blueprint ↔ template/snippet coverage check (the AGENTS.md review checklist as a script). `npm run check` exists but the only CI step is commented out in `.github/workflows/deploy.yml`.
- [ ] Accessibility: run axe-core (e.g. `@axe-core/playwright`) against every template and block in CI, fix the initial findings (skip link, landmarks, focus states, reduced motion) and document a WCAG 2.2 AA target. Add a manual audit before client handover.

### Release readiness

- [ ] Verify deployment works (GitHub action)
- [ ] Let reviewers check for best practice
- [ ] Re-record the Panel walkthrough video: the current YouTube video still shows the old project name (`kirby-v6-ddev-demo.ddev.site`) in the browser address bar and the old content. Replace the video, then regenerate `walkthrough-preview.jpg` from the new thumbnail.
- [ ] Deployment safety: every push to `main` currently goes straight to production with `rsync --delete`, without staging, approval or rollback. Add a staging environment, deploy only from a tagged release (or a protected GitHub environment with manual approval), and keep the previous release (timestamped directory or symlink switch) for rollback.
- [ ] Automated pre-deploy backup: before the rsync, run a server-side command over SSH that archives `data/storage/content`, `data/storage/accounts`, `.license` and `site/config/retour.yml` (e.g. `tar`, or the Backups plugin's CLI command), abort the deploy if the archive fails and keep the last N archives outside the deploy target. Decide retention and where the archives live — `--delete` currently has no undo.
- [ ] Restore runbook: document how to restore content, accounts and licenses from a backup after a bad deploy or a lost server.
- [ ] Warn in the README about the required-page commands: they are called "idempotent", but they write with `>`. Re-running them on a live server overwrites `home.txt` and wipes the Home page's hero and blocks (the same goes for the other page files).

### Internationalisation

- [ ] Multi-language support: Kirby's built-in multi-language content plus a frontend language selector, UI strings in translation files instead of hardcoded English (`lang="en"`, "No projects yet.", "Back to the site", navigation labels), localized dates (`F j, Y`) and language-aware SEO (canonical, hreflang). Reference: `tobimori/kirby-baukasten` uses `junohamburg/kirby-language-selector` for the switcher and a Lingo-based `i18n.json` + `site/translations/[locale].json` workflow for UI strings. Decide whether this stays optional per project or becomes the default.

### Compliance

- [ ] Cookie consent / privacy: add a consent solution before analytics or marketing scripts are wired up. Candidates: `zephir/cookieconsent` (wraps orestbida/cookieconsent, categories and translations) or `moinframe/kirby-cookie-consent`; a consent gate for embeds such as `fendinger/kirby-consent-gate` may be needed as well. Decide whether the starter ships one or leaves it to the project, and document the choice in the README.

### Code and structure

- [ ] AGENTS.md rule 1 violation (accepted for now, discuss later): the item blueprints (`blog-post`, `project`, `reference`, `office`, `product`) repeat the shared `date`, `author` and `tags` fields instead of extending `fields/*` — decide whether to extract them into shared field blueprints or relax the rule. (`files` is now shared in `fields/files.yml`.)
- [ ] Hero field group duplication: the homepage and the five channel index blueprints repeat the same `content` tab (seven field references). Consider a shared tab/partial or generated blueprint so a new hero field does not require five edits.

## Someday / maybe

- [ ] Replace `tobimori/kirby-seo ^3.0@rc` with the stable release once it ships (**blocked**).
- [ ] Compare SEO solutions, e.g. https://github.com/bnomei/kirby-seo
- [ ] simplestats?
- [ ] Hero section collapse in the Panel (revisit later): core Kirby only offers visual grouping (`type: headline`), tabs, or the table/drawer UX of `object`/`structure`; the `toggle` + `when` lightswitch was rejected. The free MIT plugin `owebstudio/kirby-accordion-field` v4 (Kirby 6, PHP 8.3+) can group the hero fields into a collapsible fieldset with inline fields, open/close all, remembered state and error badges. Adopting it means moving the hero values into one JSON field and migrating existing content; keep the current inline hero until the dependency and migration are worth it.
- [ ] Log viewer: re-check if a logging + log viewer combo (e.g. kirbylog + periscope) is useful to inspect `error.log`-style logs; if so, wire `kirbylog()` to actual error events first (both removed — nothing ever wrote a log file).

## Done

- [x] Mobile navigation and accessible dropdowns: below `md` the header collapses into a **Menu** disclosure (WAI-ARIA APG Disclosure Navigation Menu) that stays usable without JavaScript; submenus are disclosure buttons instead of hover panels, Escape and moving focus close them (WCAG 1.4.13), resizing resets the state, and a skip link bypasses the menu (WCAG 2.4.1).
- [x] Channel index tabs: the first tab is named after the content type (`?tab=blog-posts`, `?tab=projects`, `?tab=references`, `?tab=offices`, `?tab=products`) and holds the Drafts / In Review / Published lists; the second tab uses Kirby's default **Content** key and label (`?tab=content`) for the hero and intro.
- [x] Responsive images: a shared `site/snippets/image.php` emits `srcset`/`sizes` for the image and gallery blocks, the hero, image-text, entry cards and article covers; named widths live in `thumbs.srcsets` in `site/config/config.php`. Image uploads are manageable through the shared `fields/files.yml` list on every page type that accepts them.
- [x] Homepage: a fixed hero section above the content blocks with subline, headline, description, optional image and two CTA buttons with primary/secondary styles; a one-row image/text block with optional section headline, left/right image and theme backgrounds; a latest-posts block with cover images or placeholders. The hero is a group of inline page-level fields in `fields/hero-*.yml`, grouped as **Hero** above the **Content** blocks, with the CTAs as an optional max-2 **Call to Action Buttons** blocks field. Detail pages keep the content blocks.
- [x] Channel index pages are template-driven: the **Content** tab holds the hero and a single intro field; the tab named after the content type holds the Drafts / In Review / Published lists. The published children render as entry cards, not free-form blocks. The cards are shared with the latest-posts block, and all channel item types (blog post, project, reference, office, product) gained an optional cover image.
- [x] Tree-driven main navigation: the header is generated from the page tree — listed top-level pages are the items, their listed direct Default subpages the dropdown; order comes from the page sort (Dashboard pages list and Subpages list). No separate main-menu field and no `belugadigital/kirby-navigation` dependency. Status also drives indexability: unlisted pages are noindex by default through the SEO plugin.
- [x] Nested pages: generic Default pages recurse through the `subpages` pagelist (Subpages tab) and `site/snippets/subpages.php`; URLs follow the tree. The header renders the listed top-level pages plus their direct listed Default subpages (two levels); deeper pages stay reachable through the Subpages lists. The `fendinger/kirby-pagestree-section` plugin was evaluated and not adopted; see [plans/nested-pages.md](plans/nested-pages.md).
- [x] Top bar and bottom navigation: the `metaNavigation` structure fills the utility bar above the header (page/URL/email/tel links, icons, link/button style) and `footerNavigation` fills the footer links above the copyright row. Both are edited in the Dashboard's Navigation tab; neither is part of the page tree.
- [x] Production caching uses `getkirby/staticache` 3 (Kirby 6): pages are written to `data/runtime/cache/pages/` and served by the loader in `public/index.php` before Kirby boots; the [Caching](README.md#caching) section explains how to simulate it locally.
- [x] Blocks frontend: lazy TypeScript block modules via `data-block`, a PhotoSwipe image gallery block, and a removable Svelte island example.
- [x] Channel pages are listed: the Blog, Projects, References, Offices and Products folders are seeded with numbers (`1_blog` … `5_products`), so Kirby publishes them as **listed**. They are indexable by default (the SEO plugin follows the page status), appear in `listed()` collections and therefore as top-level items in the tree-driven main navigation; the error page stays unlisted.
- [x] Panel back to core views: the local `mandrasch/panel-views` plugin and the custom `panel.menu` entries (renamed Site/Pages entries, Projects/References/Offices/Products/Blog posts entries) are gone. The site view (`/panel/site`, **Dashboard**) now lists the top-level pages plus one pagelist per content type (Blog posts, Projects, References, Offices, Products); Navigation, Settings and Metadata & SEO follow, and the only extra entry is DreamForm's `Menu::forms()` helper. Reason: the custom views extended Kirby's `@unstable` Panel view controllers, so every CMS update required a full Panel regression test — too much uncertainty for a starter. The PoC is preserved as the git tag `sidebar-menu-poc` (see [Panel](README.md#panel)).
