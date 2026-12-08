# Roadmap

Planned and considered work for this starter. Nothing here is a commitment —
for what the project does today, see the [README](README.md).

Items marked **blocked** wait on an upstream release.

## Next

### Content and editor experience

- [ ] Decide between Writer or textarea
- [ ] Latest-posts block: the source is hardcoded to `page('blog')` and the `blog-post` template, and the block can list the page it is on. Needs more conception: a page picker or channel-aware source, plus excluding the current page.
- [ ] Latest-posts block: the `max: 9` in the blueprint is Panel-only; cap the count server-side or add pagination (pagination may be the better long-term model).
- [ ] Latest-posts cards: optional excerpt/summary field instead of showing only date and title.
- [ ] Sub-pages: if a section page should really have children, the sidebar pagelist on its blueprint (configured correctly this time: `status: all` + blueprint `create:`) plus frontend rendering is the follow-up. A sidebar link to any page's Panel view stays possible via a `panel.menu` entry (same pattern as the Blog posts entry).
- [ ] `num: date` vs `num: datetime` for posts — same-day posts share a day-level sorting number.
- [ ] Blog post `author` field: default to the current user.

### Frontend

- [ ] Mobile navigation: the header has no mobile layout, and the navigation dropdowns open on hover/focus only (touch users follow the parent page).
- [ ] Add a favicon.
- [ ] Entry detail pages (e.g. `/blog/hello-world`): decide whether they need a fixed hero as well or if this is predefined in agency projects. If yes, a compact header with cover, title and date/author would replace the current bare title.
- [ ] Blog posts: maybe add an optional hero image above the title, separate from the current cover image used in listings and below the title.
- [ ] `blog.php`: filter listed children by the `blog-post` template.

### Release readiness

- [ ] Verify deployment works (GitHub action)
- [ ] Let reviewers check for best practice
- [ ] Re-record the Panel walkthrough video: the current YouTube video still shows the old project name (`kirby-v6-ddev-demo.ddev.site`) in the browser address bar and the old content. Replace the video, then regenerate `walkthrough-preview.jpg` from the new thumbnail.

### Code and structure

- [ ] AGENTS.md rule 1 violation (accepted for now, discuss later): the item blueprints (`blog-post`, `project`, `reference`, `office`, `product`) repeat the shared `date`, `author` and `tags` fields instead of extending `fields/*` — decide whether to extract them into shared field blueprints or relax the rule. (`files` is now shared in `fields/files.yml`.)
- [ ] Hero field group duplication: the homepage and the five channel index blueprints repeat the same `index-page-content` tab (seven field references). Consider a shared tab/partial or generated blueprint so a new hero field does not require five edits.

## Someday / maybe

- [ ] Replace `tobimori/kirby-seo ^3.0@rc` with the stable release once it ships (**blocked**).
- [ ] Compare SEO solutions, e.g. https://github.com/bnomei/kirby-seo
- [ ] Multi-language; or not needed? enable optionally?
- [ ] simplestats?
- [ ] cookie consent?
- [ ] Hero section collapse in the Panel (revisit later): core Kirby only offers visual grouping (`type: headline`), tabs, or the table/drawer UX of `object`/`structure`; the `toggle` + `when` lightswitch was rejected. The free MIT plugin `owebstudio/kirby-accordion-field` v4 (Kirby 6, PHP 8.3+) can group the hero fields into a collapsible fieldset with inline fields, open/close all, remembered state and error badges. Adopting it means moving the hero values into one JSON field and migrating existing content; keep the current inline hero until the dependency and migration are worth it.
- [ ] Localized date output — `F j, Y` is English-only.
- [ ] Log viewer: re-check if a logging + log viewer combo (e.g. kirbylog + periscope) is useful to inspect `error.log`-style logs; if so, wire `kirbylog()` to actual error events first (both removed — nothing ever wrote a log file).

## Done

- [x] Renamed the channel index tab key `content` → `entries` and added a separate `index-page-content` tab for the hero and intro. URLs now use `?tab=entries` and `?tab=index-page-content`; the labels stay **Entries** and **Index page content**.
- [x] Responsive images: a shared `site/snippets/image.php` emits `srcset`/`sizes` for the image and gallery blocks, the hero, image-text, entry cards and article covers; named widths live in `thumbs.srcsets` in `site/config/config.php`. Image uploads are manageable through the shared `fields/files.yml` list on every page type that accepts them.
- [x] Homepage: a fixed hero section above the content blocks with subline, headline, description, optional image and two CTA buttons with primary/secondary styles; a one-row image/text block with optional section headline, left/right image and theme backgrounds; a latest-posts block with cover images or placeholders. The hero is a group of inline page-level fields in `fields/hero-*.yml`, grouped as **Hero** above the **Content** blocks, with the CTAs as an optional max-2 **Call to Action Buttons** blocks field. Detail pages keep the content blocks.
- [x] Channel index pages are template-driven: the **Index page content** tab holds the hero and a single intro field; the **Entries** tab holds the Drafts / In Review / Published lists. The published children render as entry cards, not free-form blocks. The cards are shared with the latest-posts block, and all channel item types (blog post, project, reference, office, product) gained an optional cover image.
- [x] Editable frontend navigation: a **Navigation** tab in the Site view (chrisbeluga/kirby-navigation, Composer `belugadigital/kirby-navigation`) with page/custom-URL items, drag & drop sorting and one dropdown level; the header falls back to the listed top-level pages while the field is empty.
- [x] Production caching uses `getkirby/staticache` 3 (Kirby 6): pages are written to `data/runtime/cache/pages/` and served by the loader in `public/index.php` before Kirby boots; the [Caching](README.md#caching) section explains how to simulate it locally.
- [x] Blocks frontend: lazy TypeScript block modules via `data-block`, a PhotoSwipe image gallery block, and a removable Svelte island example.
- [x] Site-level settings and the SEO defaults have their own sidebar entry: the local `mandrasch/panel-views` plugin serves the Pages view (`/panel/pages`, the pages list without a tab bar) and the Site view (`/panel/site`, opened on an Overview placeholder; tab bar with Overview / Navigation / Settings / Metadata & SEO) — see the [Plugins](README.md#plugins) table.
