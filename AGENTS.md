# Agent guidelines

These rules apply to this Kirby 6 Composerkit project. They are requirements,
not style suggestions.

## Project layout

- `public/` is the web root (`index.php`, `.htaccess`, `media/`, `dist/`).
- `data/` contains content, accounts, cache, logs, sessions and the license.
- `site/` contains blueprints, templates, snippets, config and plugins.
- `src/` contains the Vite entry, the block registry (`src/lib/blocks.ts`),
  interactive block modules (`src/blocks/`) and optional Svelte components.
- `vendor/` contains Composer dependencies, including the CMS in
  `vendor/getkirby/cms` (`"kirby-cms-path": false`).

There is no root `kirby/` directory. Never add one.

## Content

- Content lives in `data/storage/content/` and MUST NOT be committed to Git.
- Accounts, runtime files, the license and `public/media/` MUST NOT be
  committed either.
- The repository ships no demo content. Required pages (Home, Projects,
  Error) are seeded with the bash commands documented in the README
  ("Create the required pages") before the first Panel visit; all other pages
  are created in the Panel.
- Back up production content separately; Git only versions code.
- The starter ships one worked channel, **Projects**. It is the reference for
  every additional channel; see the channel rule in section 6.

## Dependencies and updates

- PHP dependencies are managed by Composer. `composer.lock` is the source of
  truth.
- `vendor/`, the CMS in `vendor/getkirby/cms`, and Composer-installed plugins in
  `site/plugins/` are generated. Never edit or commit them.
- Update with `composer update` (or `composer update getkirby/cms`), review the
  lock diff and commit `composer.json` / `composer.lock`.
- Do not use `kirby upgrade`, `kirby plugin:install` or the Panel update button;
  they bypass Composer.

## Blueprints — required

All Panel configuration MUST use the Kirby 6 blueprint model described in
<https://getkirby.com/releases/6/blueprints>. Legacy syntax is auto-converted,
but new and edited blueprints MUST use the v6 format.

### 1. Define every field once

- Define each field exactly once under the root `fields:` key of a blueprint.
- `tabs`, `columns` and `sections` MUST only reference fields by name; they MUST
  NOT contain field definitions (`type:`, nested `fields:`).
- Shared fields MUST live in `site/blueprints/fields/<name>.yml` and be pulled
  in with `extends: fields/<name>` or the `name: fields/<name>` shorthand.
- The channel item fields `date`, `author` and `tags` live in
  `site/blueprints/fields/entry-*.yml` and are referenced by `project.yml`.
  Additional channels MUST reuse them instead of repeating the definitions.
- Fields that appear on more than one model (e.g. the shared `blocks` field in
  `fields/blocks.yml`) MUST NOT be copy-pasted between page blueprints.

### 2. Lists are fields

- Use `pagelist`, `filelist`, `info` and `stats`.
- `sections:` with `type: pages|files|info|stats` MUST NOT be used.
- Use `pagepicker`, `filepicker` and `userpicker`. `pages`, `files` and `users`
  are deprecated aliases and MUST NOT be used as field types.
- List fields never store content and MUST NOT be treated as content fields.

### 3. No blueprint presets

- `preset: page`, `preset: pages` and `preset: files` no longer exist.
  Write the full blueprint instead.

### 4. Shared fields stay context-free

- A blueprint in `site/blueprints/fields/` MUST NOT hardcode a concrete page
  (`parent: kirby.page("...")`, `query: page("...")`, etc.).
- Queries that target a specific page MUST be set in the blueprint that uses the
  field, never in the shared field definition.

### 5. Layout

- Use keyed columns with an explicit width, referencing field names:

  ```yaml
  columns:
    main:
      width: 2/3
      fields:
        - blocks
    sidebar:
      width: 1/3
      fields:
        - date
  ```

- Wrap fields in `columns` only when a multi-column layout is needed. A tab with
  one column lists its fields directly.

### 6. Blueprint, template and snippet must stay in sync

- Every field defined in a page blueprint MUST be rendered by its template or a
  snippet, or be removed from the blueprint.
- Every value read in a template MUST exist in the corresponding blueprint.
- Every block blueprint in `site/blueprints/blocks/<type>.yml` MUST have a
  matching `site/snippets/blocks/<type>.php`.
- An interactive block MUST render a root with `data-block="<type>"` and ship a
  matching `src/blocks/<type>.ts` module; the registry lazy-loads it. Static
  blocks need neither.
- Sorting MUST match: the `sortBy` of a `pagelist` (e.g. the Projects lists in
  `site/blueprints/pages/projects.yml`) and the frontend sort MUST use the same
  key and direction.
- Generic **Default** pages are recursive: `site/blueprints/pages/default.yml`
  holds the `subpages` pagelist (`blueprints: default`, `status: all`, creates
  `default`) and `site/templates/default.php` renders it via
  `site/snippets/subpages.php`. Every child page gets its own Subpages tab.
  Channel blueprints stay flat and MUST NOT gain a subpages list. The header
  navigation currently renders only two levels — listed top-level pages and
  their direct listed Default subpages; deeper pages are reachable through
  the Subpages lists.
- **Adding a channel MUST follow the Projects pattern**:
  1. item blueprint (`pages/<item>.yml`) extending `fields/entry-*`,
     `fields/cover`, `fields/blocks` and `fields/files`;
  2. channel blueprint (`pages/<channel>.yml`) with a forced slug, hero,
     intro, files, the three status pagelists and the `seo: seo` tab;
  3. shared pagelist (`fields/<channel>.yml`) with the matching `sortBy`;
  4. `templates/<channel>.php` via `snippet('channel')` and
     `templates/<item>.php` via `snippet('article')`;
  5. a Dashboard pagelist in `site.yml` with `parent: page("<channel>")` and
     a `subpageLabel` headline;
  6. a seed command for the required channel page in the README.
  Channel pages stay flat, entries are never nested below them, and the
  `latest-entries` block needs no code change (the editor picks the source).
- The required-pages seed commands in the README's install instructions mirror
  the blueprints. Whenever a required page's slug, template, intended status or
  the set of required pages itself changes in a blueprint, the README commands
  MUST be updated in the same change. Check them in every change that touches
  `site/blueprints/pages/*`. The commands are idempotent (`[ -f … ] ||`), so
  re-running them never overwrites existing content.

### 7. Panel navigation

- The Panel uses **core Kirby views only**. There is no custom Panel view
  controller, no custom Panel route and no `panel.menu` renaming or custom
  channel entry. The former sidebar PoC (a local `mandrasch/panel-views`
  plugin plus a full menu override) is preserved as the git tag
  `sidebar-menu-poc` and was dropped on purpose: extending the `@unstable`
  Panel view controllers meant the whole Panel had to be re-tested after
  every `composer update`. Do not reintroduce it without a concrete
  requirement and an update-testing plan.
- The site view `/panel/site` is titled **Dashboard** via the blueprint
  title in `site/blueprints/site.yml` and is the single site entry in the
  sidebar. Its first tab **Dashboard** holds the pages overview (the
  `pages` pagelist field) plus the **Projects** pagelist. The **Navigation**
  (top bar and bottom navigation), **Settings** (site title) and the SEO
  plugin tab follow. The Navigation tab is admin-only: editors are read-only
  on the site model (`site.update: false`).
- The **main navigation has no editable field**: it follows the page tree.
  Listed top-level pages are the header items; their listed direct children
  with the `default` template form the dropdown. Ordering is the page sort
  order (Dashboard pages list and each page's Subpages list). The
  **Navigation** tab holds `navigationInfo` (an info field explaining the
  tree), `metaNavigation` for the top utility bar (page/URL/email/tel links,
  optional icon and button style) and `footerNavigation` for the footer
  links. Do not reintroduce a navigation field or the
  `belugadigital/kirby-navigation` plugin.
- The pages overview's compact child count comes from the local
  `site/plugins/page-methods` page method `subpageInfo`. It counts published
  children and returns `(n)` or an empty string, so the info stays hidden
  for pages without children. The content pagelist headline on the
  Dashboard uses its sibling `subpageLabel`, which returns ` (n)` with the
  separating space (or an empty string). Keep local page methods this small
  and Panel-info-only.
- Page status drives both the menu and indexability: unlisted pages are
  hidden from `listed()` collections and the main menu, and `tobimori/seo`
  marks them `noindex` by default (`robots.followPageStatus`). Drafts are
  not routable. Content pages MUST be created below the listed public
  top-level pages and set to **listed** to be indexable and appear in the
  menu. Utility pages belong in the top bar or bottom navigation.
- The Projects pagelist sets `parent: page("projects")` and a Dashboard-only
  `label` built from `{{ page("projects").subpageLabel }}` in `site.yml`;
  the shared definition in `site/blueprints/fields/projects.yml` stays
  context-free. The parent slug MUST match the required page seeded via the
  README commands. The Dashboard deliberately does not offer creating the
  required pages — recovery is re-running the seed commands.
- The Projects channel keeps its own Panel view with the Drafts / In Review /
  Published lists (`?tab=projects`), next to the default **Content** tab
  (`?tab=content`) with the hero and intro. The Dashboard pagelist header
  links to it, so both places stay connected; adding an entry from the
  Dashboard list creates it as a child of the Projects page.
- The only entry beyond core is the DreamForm **Forms** entry. It uses the
  plugin's documented `Menu::forms()` helper inside the `panel.menu`
  closure in `site/config/config.php`; the helper resolves the page, the
  active state and the `accessForms` permission, and returns `null` for
  roles without access. Do not hand-write that entry. The `forms` page
  stays out of the Dashboard pages list (`blueprints.except`).
- Required pages (Home, Projects, Error) are seeded with the bash commands in
  the README ("Create the required pages") before the first Panel visit —
  locally and, identically, on the server's first deployment via SSH. The
  commands are blueprint-coupled; see the sync rule in section 6.
- The Projects channel page is seeded as **listed** (numbered folder
  `1_projects`), so it is indexable by default through the SEO plugin and
  included in `listed()` collections. The `error` page stays unlisted (bare
  folder). Renumbering or unlisting it requires updating the README seed
  commands and the main navigation, which simply lists `listed()` top-level
  pages.
- Deletion of the Projects page is locked for everyone (`options.delete: false`):
  the Dashboard pagelist and the frontend channel index resolve it as parent,
  so deleting it would break both. Creation rights stay admin-only via the
  role map (`options.create`) as defense in depth; editors work within the
  channel (create and edit entries). Role restrictions MUST use native
  options, not custom hooks or custom dialogs.
- In practice only one page with the `projects` template exists, and likewise
  only one page per channel template added later. Do not create additional
  pages with these templates.
- If a content page is ever used as a Panel utility, it MUST use a reserved
  slug, be explicitly `Status: unlisted`, be locked with `options`, be
  neutralised on the frontend and be excluded from the pages cache.

### 8. Multi-language

Multi-language content is NOT part of this starter yet (see the
**Internationalisation** roadmap item). Do not add ad-hoc language fields,
hardcoded language switches or per-language templates in feature work; the
language plumbing ships as its own opt-in change.

## Review checklist

- [ ] no field defined more than once; channel items use `fields/entry-*`
- [ ] no `sections:`, no presets, no deprecated field aliases
- [ ] shared `fields/` blueprints contain no hardcoded page queries
- [ ] blueprint ↔ template ↔ snippet coverage verified
- [ ] interactive block types have a `data-block="<type>"` root and a matching `src/blocks/<type>.ts`
- [ ] new channels follow the Projects pattern and stay flat
- [ ] no custom Panel view controllers or menu renames; the Forms entry uses `Menu::forms()`
- [ ] `site.yml` Projects pagelist parent matches the seeded `1_projects` slug
- [ ] main navigation derives from `listed()` pages; no navigation field/plugin; top bar and bottom nav are structures
- [ ] recursive `subpages` field rendered; channel blueprints have no subpages; header navigation stays at two levels
- [ ] README documents that indexable content pages must be listed and below the public top-level pages
- [ ] Panel `sortBy` equals frontend sort
- [ ] README seed commands match the required-page blueprints and stay idempotent
- [ ] no content, accounts, runtime, license, media or vendor files committed
