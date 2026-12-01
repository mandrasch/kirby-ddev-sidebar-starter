# Agent guidelines

These rules apply to this Kirby 6 project. They are requirements, not style
suggestions.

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
  MUST write the full blueprint instead.

### 4. Shared fields stay context-free

- A blueprint in `site/blueprints/fields/` MUST NOT hardcode a concrete page
  (`parent: kirby.page("...")`, `query: page("...")`, etc.).
- Queries that target a specific page MUST be set in the blueprint that uses the
  field, never in the shared field definition. Example: the blog pagelist is
  shared without a parent; `site.yml` adds `parent: kirby.page("blog")` because
  the dashboard deliberately points at the blog channel.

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

- Wrap fields in `columns` only when a multi-column layout is needed.

### 6. Blueprint, template and snippet must stay in sync

- Every field defined in a page blueprint MUST be rendered by its template or a
  snippet, or be removed from the blueprint.
- Every value read in a template MUST exist in the corresponding blueprint.
- Every block blueprint in `site/blueprints/blocks/<type>.yml` MUST have a
  matching `site/snippets/blocks/<type>.php`.
- Sorting MUST match: the `sortBy` of a `pagelist` and the frontend sort
  (`$page->children()->sortBy(...)`) MUST use the same key and direction.

### 7. Panel navigation

- Prefer the site dashboard, a custom Panel area/view or a route over a content
  page for Panel navigation.
- A content page used as a Panel utility MUST:
  - use a reserved, non-content slug (e.g. `overview`, not `pages`),
  - be explicitly `Status: unlisted` and locked with `options` (no slug, status,
    template, title or delete changes),
  - be neutralised on the frontend (redirect or 404, via template or route),
  - be excluded from the pages cache when it can be rendered.

## Review checklist

- [ ] no field defined more than once
- [ ] no `sections:`, no presets, no deprecated field aliases
- [ ] shared `fields/` blueprints contain no hardcoded page queries
- [ ] blueprint ↔ template ↔ snippet coverage verified
- [ ] Panel `sortBy` equals frontend sort
