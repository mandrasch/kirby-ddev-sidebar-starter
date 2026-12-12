# Roadmap

Planned and considered work for this starter. Nothing here is a commitment —
for what the project does today, see the [README](README.md).

Items marked **blocked** wait on an upstream release. This roadmap describes
the projects-only starter as of v1.0; the university demo is a separate
downstream project.

## Blockers

- [ ] **The form feature is not production-ready.** The starter pins DreamForm
  `3.0.0-beta.1`, and that release's own note says: "Do not use it on
  production sites." The SEO tab runs on `3.0.0-rc.1`, the first release
  candidate. Both sit on Kirby 6, which shipped on 24 Nov 2026 (the starter is
  on 6.0.2). Nearly every client site needs a contact form and SEO on launch
  day, so we could not launch a client on it as shipped. This clears when
  stable versions of both plugins ship.

## Next

### Content and editor experience

- [ ] Decide between Writer or textarea
- [ ] Latest-entries block: cap the count server-side (the blueprint's
  `max: 9` is Panel-only) and decide whether pagination is the better
  long-term model.
- [ ] Latest-entries block: exclude the current page from the list when the
  block is used on an entry page, not only on the source page.
- [ ] Latest-entries cards: optional excerpt/summary field instead of showing
  only date and title.
- [ ] `num: date` vs `num: datetime` for projects — same-day projects share a
  day-level sorting number.
- [ ] Project `author` field: default to the current user.
- [ ] Decide which fields a project really needs (date, author, tags, cover)
  and whether the shared entry set is the right default for new channels.
- [ ] Entry detail pages: decide whether they need a fixed hero as well or if
  this is predefined in agency projects. If yes, a compact header with cover,
  title and date/author would replace the current bare title.

### Frontend

- [ ] Add a favicon.
- [ ] Projects: maybe add an optional hero image above the title, separate from
  the current cover image used in listings and below the title.
- [ ] Paginated channel pages (`/projects/page:2`) and the optional channel
  search (`?q=`) canonicalize to `/projects`: `tobimori/seo` builds
  `Meta::canonicalUrl()` from `$page->url()`, which ignores the request. This is
  a deliberate consolidation (all detail pages are in `sitemap.xml`); if
  listing page 2+ should be indexed, add a `components.meta` override that
  self-canonicalizes `page:n` and appends a "Page n" title suffix — and leaves
  `?q=` filtered. Revisit when a channel itself needs to rank.
- [ ] Decide whether the channel search (`'search' => true`) stays an opt-in
  snippet flag or gets a blueprint toggle.

### Performance

- [ ] Document the performance baseline in the README: the responsive-image
  snippet (`site/snippets/image.php`) and the static page cache (the loader in
  `public/index.php`, files in `data/runtime/cache/pages/`) together cover the
  use case of an image-heavy tourism or furniture site on inexpensive hosting —
  each image slot gets its own `srcset` without upscaling, and pages are served
  from `data/runtime/cache/pages/` before Kirby boots.

### Testing and QA

- [ ] Automated test and QA gate: add a test suite and make it a required CI
  job before deploy. Cover PHP unit tests (Pest/PHPUnit) for
  `site/config/config.php`, the static-cache loader in `public/index.php` and
  the local plugins, Playwright smoke tests for the seeded pages (Home,
  Projects, Error), the Panel login and the block registry, a link/HTML check
  and a blueprint ↔ template/snippet coverage check (the AGENTS.md review
  checklist as a script). `npm run check` exists but the only CI step is
  commented out in `.github/workflows/deploy.yml`.
- [ ] Accessibility: run axe-core (e.g. `@axe-core/playwright`) against every
  template and block in CI, fix the initial findings (skip link, landmarks,
  focus states, reduced motion) and document a WCAG 2.2 AA target. Add a manual
  audit before client handover.

### Release readiness

- [ ] Verify deployment works (GitHub action)
- [ ] Change the demo URL: `https://kirby-ddev-sidebar-starter.mandrasch.eu/`
  still carries the old name in the domain and server path and serves the
  five-channel starter. Move it to a neutral domain, update the `RSYNC_PATH`
  secret and `APP_URL`, deploy the projects-only site, then link the new URL
  from the README again.
- [ ] Let reviewers check for best practice
- [ ] Record a new walkthrough video and screenshots for the projects-only
  starter (the old video and screenshots were removed with the channel trim).
- [ ] Deployment safety: a `workflow_dispatch` deploy is manual, but a repo that
  adds a push trigger still has no staging, approval or rollback. Add a staging
  environment, deploy only from a tagged release (or a protected GitHub
  environment with manual approval), and keep the previous release
  (timestamped directory or symlink switch) for rollback.
- [ ] Automated pre-deploy backup: before the rsync, run a server-side command
  over SSH that archives `data/storage/content`, `data/storage/accounts`,
  `.license` and `site/config/retour.yml` (e.g. `tar`, or the Backups plugin's
  CLI command), abort the deploy if the archive fails and keep the last N
  archives outside the deploy target. Decide retention and where the archives
  live — `--delete` currently has no undo.
- [ ] Restore runbook: document how to restore content, accounts and licenses
  from a backup after a bad deploy or a lost server.
- [ ] Decide whether the starter keeps the rsync workflow at all or moves it to
  `docs/` as a copy-paste example.

### Internationalisation

- [ ] **v1.1: multi-language DE/EN, opt-in.** Kirby's built-in multi-language
  content: German default at `/`, English at `/en/`, `site/languages/de.php` +
  `en.php`, and a selector in the header and the mobile menu. Move UI strings
  out of templates into `site/translations/*.json` (`lang="en"`,
  "No projects yet.", "Back to the site", navigation labels), localize dates,
  and set the per-language SEO locale/canonical plus hreflang (the SEO plugin
  already emits hreflang in `sitemap.xml`; check the meta output separately).
  Verify that the static page cache in `data/runtime/cache/pages/` keys by
  language prefix, that the `editor` role can edit both languages
  (`languages: false` currently only blocks *managing* languages — confirm),
  and that DreamForm behaves on language variants. Document how to remove the
  languages again for single-language projects, so v1.0 stays the default
  shape. Reference: baukasten's language selector + Lingo-based
  `site/translations/[locale].json` workflow.
- [ ] Decide whether the language selector is a core snippet or a plugin
  (`junohamburg/kirby-language-selector` as in baukasten).

### Compliance

- [ ] Cookie consent / privacy: add a consent solution before analytics or
  marketing scripts are wired up. Candidates: `zephir/cookieconsent` (wraps
  orestbida/cookieconsent, categories and translations) or
  `moinframe/kirby-cookie-consent`; a consent gate for embeds such as
  `fendinger/kirby-consent-gate` may be needed as well. Decide whether the
  starter ships one or leaves it to the project, and document the choice in
  the README.

### Code and structure

- [ ] Hero field group duplication: the homepage and the Projects index
  blueprint repeat the same field references. Consider a shared tab/partial or
  generated blueprint so a new hero field does not require two edits.
- [ ] Consider a small `kirby make:channel` command or a documented scaffolding
  step for the channel recipe in AGENTS.md, if the manual copy becomes
  repetitive across projects.

## Someday / maybe

- [ ] Replace `tobimori/kirby-seo ^3.0@rc` with the stable release once it
  ships (**blocked**).
- [ ] Compare SEO solutions, e.g. https://github.com/bnomei/kirby-seo
- [ ] simplestats?
- [ ] Hero section collapse in the Panel (revisit later): core Kirby only offers
  visual grouping (`type: headline`), tabs, or the table/drawer UX of
  `object`/`structure`; the `toggle` + `when` lightswitch was rejected. The free
  MIT plugin `owebstudio/kirby-accordion-field` v4 (Kirby 6, PHP 8.3+) can group
  the hero fields into a collapsible fieldset with inline fields, open/close
  all, remembered state and error badges. Adopting it means moving the hero
  values into one JSON field and migrating existing content; keep the current
  inline hero until the dependency and migration are worth it.
- [ ] Log viewer: re-check if a logging + log viewer combo (e.g. kirbylog +
  periscope) is useful to inspect `error.log`-style logs; if so, wire
  `kirbylog()` to actual error events first (both removed — nothing ever wrote
  a log file).

## Done

- [x] Renamed from `kirby-ddev-sidebar-starter` to `kirby-ddev-vite-starter`;
  the sidebar PoC remains only as the `sidebar-menu-poc` tag.
- [x] Slimmed the starter to one worked channel: Blog, References, Offices and
  Products were removed, Projects remains the reference implementation, and the
  README/AGENTS gained the "adding a channel" recipe.
- [x] Shared entry fields: `date`, `author` and `tags` live in
  `fields/entry-*.yml` and are extended by `project.yml` (fixes the former
  AGENTS rule-1 violation).
- [x] Latest block is channel-agnostic: `latest-posts` became `latest-entries`
  with a page picker instead of a hardcoded blog and template filter.
- [x] Required pages reduced to Home, Projects and Error; the seed commands
  guard with `[ -f … ] ||` and are idempotent.
- [x] Mobile navigation and accessible dropdowns: below `md` the header
  collapses into a **Menu** disclosure (WAI-ARIA APG Disclosure Navigation
  Menu) that stays usable without JavaScript; submenus are disclosure buttons
  instead of hover panels, Escape and moving focus close them (WCAG 1.4.13),
  resizing resets the state, and a skip link bypasses the menu (WCAG 2.4.1).
- [x] Channel index tabs: the first tab is named after the content type
  (`?tab=projects`) and holds the Drafts / In Review / Published lists; the
  second tab uses Kirby's default **Content** key and label (`?tab=content`)
  for the hero and intro.
- [x] Responsive images: a shared `site/snippets/image.php` emits
  `srcset`/`sizes` for the image and gallery blocks, the hero, image-text,
  entry cards and article covers; named widths live in `thumbs.srcsets` in
  `site/config/config.php`. Image uploads are manageable through the shared
  `fields/files.yml` list on every page type that accepts them.
- [x] Homepage: a fixed hero section above the content blocks with subline,
  headline, description, optional image and two CTA buttons with
  primary/secondary styles; a one-row image/text block with optional section
  headline, left/right image and theme backgrounds; a latest-entries block with
  cover images or placeholders. The hero is a group of inline page-level fields
  in `fields/hero-*.yml`, grouped as **Hero** above the **Content** blocks,
  with the CTAs as an optional max-2 **Call to Action Buttons** blocks field.
  Detail pages keep the content blocks.
- [x] Channel index pages are template-driven: the **Content** tab holds the
  hero and a single intro field; the tab named after the content type holds the
  Drafts / In Review / Published lists. The published children render as entry
  cards, not free-form blocks. The cards are shared with the latest-entries
  block, and projects gained an optional cover image.
- [x] Tree-driven main navigation: the header is generated from the page tree —
  listed top-level pages are the items, their listed direct Default subpages
  the dropdown; order comes from the page sort (Dashboard pages list and
  Subpages list). No separate main-menu field and no
  `belugadigital/kirby-navigation` dependency. Status also drives
  indexability: unlisted pages are noindex by default through the SEO plugin.
- [x] Nested pages: generic Default pages recurse through the `subpages`
  pagelist (Subpages tab) and `site/snippets/subpages.php`; URLs follow the
  tree. The header renders the listed top-level pages plus their direct listed
  Default subpages (two levels); deeper pages stay reachable through the
  Subpages lists. The `fendinger/kirby-pagestree-section` plugin was evaluated
  and not adopted; see [plans/nested-pages.md](plans/nested-pages.md).
- [x] Top bar and bottom navigation: the `metaNavigation` structure fills the
  utility bar above the header (page/URL/email/tel links, icons, link/button
  style) and `footerNavigation` fills the footer links above the copyright row.
  Both are edited in the Dashboard's Navigation tab; neither is part of the
  page tree.
- [x] Production caching uses `getkirby/staticache` 3 (Kirby 6): pages are
  written to `data/runtime/cache/pages/` and served by the loader in
  `public/index.php` before Kirby boots; the [Caching](README.md#caching)
  section explains how to simulate it locally.
- [x] Blocks frontend: lazy TypeScript block modules via `data-block`, a
  PhotoSwipe image gallery block, and a removable Svelte island example.
- [x] The Projects channel page is listed: the folder is seeded as
  `1_projects`, so Kirby publishes it as **listed**. It is indexable by default
  (the SEO plugin follows the page status), appears in `listed()` collections
  and therefore as a top-level item in the tree-driven main navigation; the
  error page stays unlisted.
- [x] Panel back to core views: the local `mandrasch/panel-views` plugin and the
  custom `panel.menu` entries are gone. The site view (`/panel/site`,
  **Dashboard**) lists the top-level pages plus the Projects pagelist;
  Navigation, Settings and Metadata & SEO follow, and the only extra entry is
  DreamForm's `Menu::forms()` helper. Reason: the custom views extended
  Kirby's `@unstable` Panel view controllers, so every CMS update required a
  full Panel regression test — too much uncertainty for a starter. The PoC is
  preserved as the git tag `sidebar-menu-poc` (see [Panel](README.md#panel)).
