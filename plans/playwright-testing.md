# Playwright tests for the panel-views plugin

Plan for an end-to-end suite that guards the local `mandrasch/panel-views`
plugin against changes in Kirby's Panel PHP layer.

## Context

- `site/plugins/panel-views/index.php` extends `SiteViewController` and
  `PageViewController` and overrides `tabs()`, `tab()`, `title()`,
  `props()` and the page view's `breadcrumb()`. The controllers and view
  objects are documented, but their abstract base and the returned array
  shapes are tagged `@unstable` — a `composer update getkirby/cms` can
  break the Panel without a PHP error.
- Kirby 6.0.2 is installed. Relevant changes for this project: renamed
  `panel.menu` entries now use the menu label as tooltip, info/headline/gap
  fields gained `k-field-name-*` / `k-field-type-*` classes, and
  `<k-breadcrumb>` marks the current crumb right away.
- No test infrastructure exists yet. `npm run check` (oxlint, oxfmt,
  svelte-check) does not touch PHP or the Panel.

## Decisions

- Run Playwright on the host against DDEV:
  `https://kirby-ddev-sidebar-starter.ddev.site`.
- Create dedicated `e2e-admin@example.test` and `e2e-editor@example.test`
  users via an idempotent PHP setup script. Accounts stay in the
  gitignored `data/storage/accounts/`.
- Scope: both plugin views, the `?tab=` fallback, page-view breadcrumbs,
  sidebar highlighting, and the editor read-only behaviour and menu.
- Do **not** assert the first breadcrumb's text. It resolves from the
  site title / site area label and is not part of the plugin contract;
  assert only the view crumbs (`Pages`, `Home`, `Projects`, …).
- Local only for now. No CI job in this change.

## Prerequisites

- `ddev start` and the required pages from the README
  ("Create the required pages"): Home, Blog, Projects, References,
  Offices, Products, Error.
- `npm install` and `npx playwright install chromium`.
- `.env` with `KIRBY_ENVIRONMENT=local` (the test user setup refuses to
  run in production unless `E2E_ALLOW_USER_SETUP=1`).

## 1. Kirby and plugin updates

Done before the suite:

- `ddev composer update getkirby/cms --with-dependencies` → Kirby 6.0.2,
  plus the dependency bumps the release requires (whoops, PHPMailer,
  Symfony polyfills).
- `guzzlehttp/guzzle` 8.7.0 to clear the two low-severity advisories
  reported by `composer audit`; audit is clean again.
- All direct Composer plugin dependencies were already current.

After every future `composer update getkirby/cms`, run the suite.

## 2. Test infrastructure

Files:

- `playwright.config.ts`
  - `testDir: ./e2e`, `workers: 1`, `fullyParallel: false`
  - `baseURL` from `E2E_BASE_URL`, default
    `https://kirby-ddev-sidebar-starter.ddev.site`
  - `ignoreHTTPSErrors: true`, viewport 1440×900 (prevents the tab bar
    from collapsing into a dropdown)
  - `trace: on-first-retry`, `screenshot: only-on-failure`
  - projects: `setup` (login) → `admin` / `editor` using saved states
- `e2e/global-setup.ts`: runs `php e2e/setup.php`, then checks that the
  Panel login page answers; fails with a clear "run ddev start" message.
- `e2e/auth.setup.ts`: UI login per role, saves
  `e2e/.auth/{admin,editor}.json`.
- `e2e/helpers/panel.ts`: login, `openPanel(path)`, `tabs()`,
  `activeTab()`, `crumbs()`, `activeMenuItem()`, `headerTitle()`.
- `package.json` scripts: `test:e2e`, `test:e2e:ui`,
  `test:e2e:report`.
- `.gitignore`: `e2e/.auth/`, `test-results/`, `playwright-report/`.

Dependency: `@playwright/test` as a dev dependency.

Selectors are Kirby CSS classes (`nav.k-tabs`, `.k-tabs-button`,
`nav.k-breadcrumb`, `k-panel-menu`, `k-header`, `k-login-form`), with
`aria-current` for active tabs and menu entries. Assertions use visible
text, not screenshots.

## 3. Test users

`e2e/setup.php` bootstraps Kirby (`public/index.php` with
`KIRBY_RENDER=false`), impersonates `kirby` and creates or updates:

| Email                     | Role   | Language |
| ------------------------- | ------ | -------- |
| `e2e-admin@example.test`  | admin  | `en`     |
| `e2e-editor@example.test` | editor | `en`     |

- Password from `E2E_PASSWORD` with a local default; `E2E_ADMIN_*` /
  `E2E_EDITOR_*` overrides for unusual setups.
- Idempotent: existing users get their password, role and language
  updated.
- Guard: abort when `KIRBY_ENVIRONMENT=production` and
  `E2E_ALLOW_USER_SETUP` is not `1`.
- Verify Home, Blog and Projects exist; otherwise exit with a pointer to
  the README seed commands.

## 4. Specs

### `e2e/specs/site-view.spec.ts` — `/panel/site`

- exactly four tabs in order: Overview, Navigation, Settings,
  Metadata & SEO
- Overview is current and the placeholder text is visible
- `?tab=settings` opens Settings and shows the title field
- `?tab=navigation` opens Navigation and shows the navigation field
- `?tab=pages` falls back to Overview (Pages is not part of this view)
- `?tab=does-not-exist` falls back to Overview
- the `Site` sidebar entry is current

### `e2e/specs/pages-view.spec.ts` — `/panel/pages`

- no `nav.k-tabs` at all
- header title is `Pages`
- header is not editable (`data-editable="false"`, no
  `.k-header-title-button`)
- the page list contains Home, Blog and Projects
- `?tab=settings` and `?tab=navigation` still show the list, no tab bar
- the `Pages` sidebar entry is current

### `e2e/specs/page-views.spec.ts`

- `/panel/pages/home`: last crumbs are `Pages`, `Home`; `Pages` entry
  current
- `/panel/pages/projects`: last crumb is `Projects` and there is no
  `Pages` crumb; `Projects` entry current, `Pages` not
- `/panel/pages/blog`: last crumb is `Blog`; `Blog posts` entry current

First crumb intentionally unasserted.

### `e2e/specs/editor.spec.ts`

- `/panel/site` loads with all four tabs; title and navigation fields
  are disabled, no Save action
- `/panel/pages` lists pages without a tab bar
- sidebar shows Site, Pages, Projects, References, Offices, Products,
  Blog posts; hides Users, System, Redirects, Backups, SEO, Forms

### `e2e/specs/menu.spec.ts`

- `Pages` and `Site` entries keep their `panel.menu` labels as tooltip
  (`title="Pages"`, not `title="Dashboard"`); this is the 6.0.2 fix.
- one active menu entry at a time for the paths above.

## 5. Documentation

- README: "Panel tests (Playwright)" under technical documentation:
  prerequisites, commands, coverage, the two local test accounts.
- `AGENTS.md`: point the "check both views and a page view after every
  composer update" note at `npm run test:e2e`.
- `ROADMAP.md`: link this file from the Playwright item.

## Run

```bash
ddev start
npx playwright install chromium   # once
npm run test:e2e
npm run test:e2e:ui               # interactive
```

## Out of scope

- CI integration (separate decision; the ROADMAP "Automated test and QA
  gate" item).
- PHP unit tests, accessibility scans, frontend smoke tests.
