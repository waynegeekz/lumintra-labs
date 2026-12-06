# Lumintra Starter Theme: agent instructions

This theme is the base of every Lumintra project. The whole WordPress site is cloned per project, so everything here must hold for a fresh clone as well as the blueprint.

## Start of a project

1. Read `docs/agents/BRIEF.md` and `docs/agents/PROJECTS.md` if they exist. They hold the client's services and project content, and they are the source for branding. Do not invent content that is not in them.
2. Once branding is set and the content lives in the theme, tell the user and delete both files. They are one-time inputs. If they are absent, the project is already past this step.

## Before changing the theme

- This is a native WordPress block theme (full site editing, no classic PHP templates). Build with `theme.json`, templates, parts, and patterns, and preserve valid Gutenberg block markup.
- Hooks, functions, and options start with `lumintra_`. The text domain is `lumintra-starter-theme`. A cloned project renames both (and the theme folder) in one pass: `style.css`, `functions.php`, `patterns/`, `phpcs.xml.dist`, `composer.json`, `package.json`, `tests/`.
- Persistent functionality (post types, integrations, data) belongs in a plugin, not here.
- Edits to `patterns/`, `templates/`, or `parts/` do not reach existing pages or Site Editor-saved templates. Before a PR, ask the user whether to sync the database (see `docs/agents/workflow.md`).

## Running checks

All commands run from this folder. `docs/agents/testing-and-qa.md` lists them: `composer qa` for PHP and JS lint plus PHPStan, `npm run test:e2e` for browser tests.

Browser tests log in with the credentials in the site-root `.env` (`app/public/.env`, copy of `.env.example`). If `.env` is missing or login fails, ask the user. Never commit `.env` or print the password.

## Task guides

- Feature or bug fix: `docs/agents/workflow.md`
- Tests or verification: `docs/agents/testing-and-qa.md`
- PHP, JavaScript, UI: `docs/agents/coding-conventions.md`
- Privileged paths or untrusted data: `docs/agents/security.md`
- Branches, commits, pull requests: `docs/agents/git-and-prs.md`
