# Nested pages (arbitrary depth)

Status: **implemented (2026-12-11)** — recursive Default pages, a recursive
frontend list and the navigation integration are in place. The header
navigation deliberately renders only the listed top-level pages plus their
direct subpages; deeper pages are reached through each page's Subpages list.
The Panel tree plugin was evaluated and not adopted.

## Decision (implemented)

- **Content model:** the shared `default` blueprint gains a recursive
  `subpages` pagelist (`status: all`, creates `default`) on a new
  **Subpages** tab. Every Default page can have children and grandchildren;
  channel blueprints stay flat.
- **Frontend:** `site/templates/default.php` renders the direct listed
  children via `site/snippets/subpages.php`. Each child page lists its own
  children, so the tree is browsable at any depth.
- **Navigation:** the main navigation follows the page tree. Listed
  top-level pages are the header items; their listed direct Default children
  form the dropdown. Ordering is the page sort order. There is no separate
  main-menu field and no `belugadigital/kirby-navigation` dependency.
- **Limitation:** the header renders two levels (listed top-level pages +
  direct subpages). Recursive header navigation/flyouts is a follow-up; the
  content model already supports arbitrary depth.
- **Not adopted:** `fendinger/kirby-pagestree-section`. The core pagelist
  recursion covers the workflow; the plugin remains an option for a future
  collapsible Panel tree.
- **Utility navigation:** `metaNavigation` (top bar) and `footerNavigation`
  (footer) are separate structures in `site.yml`. Neither is part of the
  page tree; internal links use page UUIDs.

## References

- Panel tree plugin: <https://github.com/fendinger/kirby-pagestree-section>
  (MIT, v1.1.0, Kirby 5 + 6 via one Composer package)
- Starterkit blueprint pattern: <https://github.com/getkirby/starterkit>
  (`site/blueprints/pages/default.yml`, `site/blueprints/pages/home.yml`)

## Why this is on the roadmap

The starter is flat: the site dashboard lists top-level pages, and only the
channel pages (Blog, Projects, References, Offices, Products) have children,
through their fixed entry lists. Editors cannot create a child page under a
generic page. The related "Sub-pages" roadmap item already anticipated this;
this plan makes the full recursive case explicit.

## Draft plan (as provided)

> Starting point, kept close to the original task description. The
> "Evaluation for this starter" section below marks what has to be adapted —
> especially the legacy `sections:` example, which this project must not use.

### Task

Implement recursive, arbitrary-depth nested pages in a Kirby 6 project,
matching the behavior of the Kirby Starterkit.

### Reference implementation

<https://github.com/getkirby/starterkit> — use the starterkit as the source
of truth, especially `site/blueprints/pages/default.yml` and
`site/blueprints/pages/home.yml`. Do not reference or copy Kirby core source
code; use the starterkit blueprint pattern.

### Goal

Editors should be able to create a page, open it, create a child page, open
that, create a grandchild, and so on, directly in the Panel.

### Core pattern

Add a `pagelist` field to the blueprint used by the child pages. Leave
`parent` unset so it lists the current page's children. Use the same blueprint
for the children so the pagelist repeats recursively.

Modern Kirby 6 blueprint example:

```yaml
# site/blueprints/pages/default.yml
fields:
  text:
    type: textarea

  pages:
    type: pagelist
    blueprints: default
```

Legacy starterkit-style equivalent, which still works:

```yaml
sections:
  pages:
    type: pages
    template: default
```

> **Do not use this `sections:` form in this project.** AGENTS.md requires
> Kirby 6 blueprints with list fields (`pagelist`) under `fields:`, and
> forbids the legacy sections model.

Important:

- `blueprints: default` (or `template: default`) lets child pages use the
  same blueprint.
- Because the child uses the same blueprint, it gets its own pagelist field
  again. That is what creates unlimited nesting.
- New pages are created as drafts by default.

### Top-level creation

Make sure the parent blueprint also allows creating the first page. In the
starterkit this is done in `home.yml` with a pages/pagelist field that allows
the `default` blueprint:

```yaml
fields:
  pages:
    type: pagelist
    blueprints:
      - default
      - about
```

### Content structure

Nested pages are stored as nested folders. Draft children live inside a
`_drafts` folder of their parent (in this project below
`data/storage/content/`):

```text
data/storage/content/_drafts/parent/default.txt
data/storage/content/_drafts/parent/_drafts/child/default.txt
data/storage/content/_drafts/parent/_drafts/child/_drafts/grandchild/default.txt
```

Panel URLs use `+` to encode the page path:

```text
sadfasdf+dsafasdfasd+kjdklasjkalsdj
```

The real page ID uses slashes:

```text
sadfasdf/dsafasdfasd/kjdklasjkalsdj
```

### Reading nested pages

```php
$page = $kirby->page('sadfasdf/dsafasdfasd/kjdklasjkalsdj');

$page->id();        // sadfasdf/dsafasdfasd/kjdklasjkalsdj
$page->depth();     // 3
$page->parent();    // parent page object
$page->parents();   // all ancestors

$page->children();             // published children
$page->drafts();               // draft children
$page->childrenAndDrafts();    // both
$page->index(true);            // recursive flat list including drafts
```

### Creating nested pages

```php
$parent = $kirby->page('sadfasdf');

$child = $parent->createChild([
    'slug'     => 'dsafasdfasd',
    'template' => 'default',
    'content'  => [
        'title' => 'dsafasdfasd'
    ]
]);

$grandchild = $child->createChild([
    'slug'     => 'kjdklasjkalsdj',
    'template' => 'default',
    'content'  => [
        'title' => 'kjdklasjkalsdj'
    ]
]);
```

### Moving and publishing

```php
$page->move($newParentPage);
$page->changeStatus('listed');
```

### Frontend recursive rendering

Create a recursive snippet, e.g. `site/snippets/tree.php`:

```php
<ul>
  <?php foreach ($items as $item): ?>
    <li>
      <a href="<?= $item->url() ?>">
        <?= $item->title()->html() ?>
      </a>

      <?php if ($item->hasChildren()): ?>
        <?php snippet('tree', [
          'items' => $item->children()->listed()
        ]) ?>
      <?php endif ?>
    </li>
  <?php endforeach ?>
</ul>
```

Call it with:

```php
<?php snippet('tree', ['items' => $site->children()->listed()]) ?>
```

### Depth control

Kirby 6 has no built-in maximum page depth. Nesting continues as long as the
child blueprint contains a pagelist field. To limit depth:

- remove the pagelist from the child blueprint, or
- use different blueprints per level, or
- use a plugin/custom field if a hard `maxDepth` is required.

### Acceptance criteria

- Editor can create a top-level page from the Panel.
- Editor can open that page and create a child page.
- Editor can open the child and create a grandchild.
- The Panel URL shows the nested page as parent+child+grandchild.
- The frontend tree renders recursively.
- No custom Kirby core changes are required.

## Evaluation for this starter

### What maps directly

- The `pagelist` pattern is already this project's model (see the `pages`
  field in `site/blueprints/site.yml`); no legacy sections are needed.
- Top-level creation already exists: the dashboard's `pages` pagelist allows
  creating `default` pages. A recursive children list on `default.yml` only
  covers the next levels.
- `createChild()`, `move()`, `depth()`, `parents()` and `_drafts` nesting are
  core Kirby behaviour and need no custom code.

### What has to be adapted / decided

- **Blueprint:** `site/blueprints/pages/default.yml` currently has `blocks`
  and `files`. Add a `children` field (e.g. `type: pagelist`,
  `blueprints: default`, no `parent`) once, under `fields:`, and reference it
  from a new tab or column. Watch the AGENTS rules: every field defined once,
  list fields only, no `sections:`.
- **Top-level tree vs. page views:** a `pagestree` field on `site.yml` would
  replace the flat dashboard page list. The same field on `default.yml` would show
  only that page's subtree. Decide whether both are needed (two page-list
  implementations) or whether the dashboard list stays the only tree.
- **Channel pages stay flat:** do not add a children list to `blog.yml`,
  `projects.yml` and the other channel blueprints. Their lists are entries,
  not arbitrary pages.
- **Panel breadcrumbs:** the Panel is core-only again, so nested pages use
  Kirby's default parent chain (site crumb > parent > child). Decide whether
  the breadcrumbs need any adjustment and cover nested page cases in the
  automated Panel tests (see ROADMAP).
- **Navigation:** the `belugadigital/kirby-navigation` field and plugin were
  removed during implementation. The main navigation now follows the listed
  page tree (`site/snippets/main-navigation.php`); `metaNavigation` (top bar)
  and `footerNavigation` (footer) are separate structures. Deeper nesting
  could either raise the header depth or stay content-only.
- **Frontend:** decide which templates render the tree (a recursive snippet
  on a section page, or only a specific template), how deep the menu goes, and
  how nested URLs affect SEO (canonical, breadcrumbs), the static cache and
  the sitemap.
- **Permissions:** editors can create generic `default` pages. Check whether
  child creation under an existing page inherits `options.create` as expected
  and whether the editor role should be allowed to move pages between
  parents.
- **Depth limit:** without a plugin, nesting is unlimited. Decide on a
  `maxDepth` (blueprint-level via the plugin, or different blueprints per
  level) so the panel does not become a tree of arbitrary depth.
- **Content migration:** existing content is flat; no migration is needed for
  enabling the field, but old URLs and the navigation stay valid. Back up
  content before testing moves.

### The pagestree plugin (technical debt assessment)

What it is: a Panel plugin that renders pages as a collapsible tree with
drag & drop, search, context menu, status badges, pagination for root pages
and a configurable `maxDepth`. MIT, by Jens Fendinger, one Composer package
for Kirby 5 and 6. In Kirby 6 it registers a `pagestree` **field**, so it can
be used inside this project's `fields:`/tabs model; the legacy `sections:`
form is mapped onto the field for backward compatibility.

Signals collected (2026-12-11):

- Repository: <https://github.com/fendinger/kirby-pagestree-section>
- License: MIT. Latest release 1.1.0 (2026-11-25), 1.0.0 in April 2026.
- `composer.json`: `kirby-plugin`, PHP 8.2–8.6, `extra.kirby.compatible`
  `^5.0 || ^6.0`.
- Small project: 9 stars, 1 fork, 0 open issues, 2 watchers.
- Ships a prebuilt Vue bundle (`dist/k5`, `dist/k6`); `index.js` and
  `index.css` are generated into the plugin directory when the site boots.
- `index.php` writes `Kirby\Blueprint\Normalizer::$sectionFields` to map the
  old section onto the new field; the Kirby 5 path also patches blueprints
  through a `route:before` hook. This is a workaround around core internals,
  exactly the kind of code that needs re-checking after every Kirby update.
- No test suite is visible in the repository (no `tests/` directory); its
  behaviour is verified manually by the maintainer.

**Risks:** single maintainer and a small user base; coupling to Panel internals
(`k-item`, normalizer static, context menu actions); generated assets written
at runtime; the same list behaviour becomes a third page-list implementation
next to `pagelist` and the channel lists. A future Kirby Panel change can
break it without a PHP fatal, so it must be part of the post-update QA.

**Verdict:** worth a time-boxed spike on a branch, not an immediate
production dependency. Prefer the core `pagelist` recursion if the tree is
only a visual nicety; adopt the plugin only if the Panel tree, drag & drop
and deep navigation clearly pay for the maintenance cost. If adopted, pin a
version, add it to the Composer dependency review, and cover it in the
automated Panel tests.

## Implementation (done)

1. Added the recursive `subpages` pagelist to `default.yml` on a **Subpages**
   tab; the shared `default` blueprint is used for every level.
2. Added `site/snippets/subpages.php` and rendered it from
   `site/templates/default.php`. Channel pages stay flat.
3. Kept the `fendinger/kirby-pagestree-section` plugin out; the core
   pagelist recursion covers the workflow.
4. Repurposed the Dashboard `navigation` field as the main-items selector and
   added `site/snippets/main-navigation.php` for the automatic Default
   children. Added the separate `metaNavigation` structure.
5. Updated the README (Navigation, Nested pages), AGENTS.md and this
   roadmap entry. Playwright coverage for nested create/open and the
   navigation is still pending.

## Resolved questions

- **Which pages may have children?** Every generic `default` page. Channel
  pages stay flat.
- **One blueprint for all levels or level-specific blueprints?** One
  recursive `default` blueprint.
- **Tree in the Panel?** No; the Dashboard stays a flat overview and each
  page carries its own Subpages list. The pagestree plugin remains a future
  option.
- **Header depth?** Two levels for now (listed top-level pages + direct
  subpages); deeper pages are linked from the Subpages lists.
- **Navigation source?** The listed page tree: listed top-level pages are
  the items, their listed direct Default children the dropdown. The
  navigation plugin and its field were removed; `metaNavigation` (top bar)
  and `footerNavigation` (footer) are separate utility structures.
- **Tree plugin worth it?** No for now — single-maintainer dependency and
  runtime-generated assets, while the pagelist workflow is sufficient.
