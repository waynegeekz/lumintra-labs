# Testing and QA

## Commands

Run everything from the theme folder, `wp-content/themes/lumintra-starter-theme/`. Do not look for other scripts.

| Need | Command |
|---|---|
| Before any PR, or after PHP/JS changes | `composer qa` (phpcs, PHPStan) |
| Fix formatting | `composer lint:fix`, then `composer lint` |
| PHP lint only | `composer lint` |
| Static analysis only | `composer analyse` |
| Browser tests, all specs | `npm run test:e2e` (or `composer test:e2e`) |
| Browser tests, one spec | `npm run test:e2e -- tests/e2e/home.spec.mjs` |
| Open the last failure report | `npm run test:e2e:report` |
| Install the test browser (once per machine; skip if `%LOCALAPPDATA%\ms-playwright` has chromium) | `npm run test:e2e:setup` |
| Install dependencies (fresh clone) | `composer install` and `npm install` |
| New project / fresh clone setup | copy `.env.example` to `.env`, fill in the URL and admin login, then `npm install`, `npm run test:e2e:setup`, `npm run test:e2e` |

`composer qa` does not run Playwright; run `npm run test:e2e` as well when a change affects browser behavior. Never run `npm install` on production.

`composer build` writes `dist/lumintra-starter-theme.zip` with only the runtime theme files. Tests, docs, `.env*`, `AGENTS.md`, and the npm/composer/lint/Playwright config are excluded (list in `composer.json` under `archive.exclude`); add new dev-only files there.

## End-to-end tests

- Specs live in `tests/e2e/*.spec.mjs` and run against the local site, which must be running.
- Config comes from `.env` in the theme folder (git-ignored; copy `.env.example`): `WP_BASE_URL`, `WP_ADMIN_USER`, `WP_ADMIN_PASSWORD`. `playwright.config.mjs` loads it; real environment variables override it. Never commit credentials or print the password.
- Login is automatic: `tests/e2e/global-setup.mjs` signs in once and saves the session to `.auth/admin.json` (git-ignored). Specs run as admin by default. Logged-out specs add `test.use( { storageState: { cookies: [], origins: [] } } )`. If `.env` is missing or login fails, setup stops with a message; tell the user instead of guessing credentials.
- If the site is unreachable, report that; do not mark the run as passed.
- Failures leave a trace and screenshot in `test-results/` and an HTML report in `playwright-report/`.
- Select elements by role, text, or stable ids and attributes, not layout classes. Do not hard-code post ids or titles.
- Add a spec when a change introduces behavior a browser can break (navigation, forms, interactive blocks). Pure markup and copy need a browser check, not a spec.

### Playwright CLI

Run from the theme folder; the config and `.env` are picked up automatically.

- Run specs: `npx playwright test` (same as `npm run test:e2e`).
- Record a spec: `npx playwright codegen --load-storage=.auth/admin.json <WP_BASE_URL>`.
- Screenshot: `npx playwright screenshot --viewport-size=1440,900 <WP_BASE_URL> out.png` (write it to a temp folder, not the repo).
- Write specs against `baseURL` (`page.goto( '/' )`), never a hard-coded site URL, so they work on every clone.

## When to write tests first

Write a failing test first when a change touches capabilities, nonces, or authorization; data migrations; a public hook, REST route, or shortcode contract; or anything that handles user data. When PHPUnit is first needed, add `phpunit.xml.dist` and `tests/bootstrap.php`, and add `test` to `composer qa`.

## Browser checks

Check any visible or HTTP-reachable change on the local site before reporting done. Report what you saw, not that a test passed.
