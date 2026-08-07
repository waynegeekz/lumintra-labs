# Agent Instructions

## Working Rules

* Inspect existing files before modifying them.
* Make the smallest change required.
* Do not modify unrelated files.
* Do not introduce dependencies without approval.
* Prefer WordPress-native solutions.
* Do not modify WordPress core or third-party plugin files.
* Keep persistent functionality in custom plugins, not the theme.
* Run relevant validation or tests after changes.

## Theme Development

When working inside `wp-content/themes/lumina-starter-theme/`:

* Read `wp-content/themes/lumina-starter-theme/FSE-CONTEXT.md` first.
* Follow all block-theme architecture and styling rules defined there.
* Preserve valid Gutenberg block markup.

## Project Planning

Read `ROADMAP.md` for current project direction.

When the user gives a meaningful new feature or project-level instruction:

* Update the relevant roadmap item.
* Add a roadmap item when needed.
* Mark completed work only after implementation and verification.

Do not add trivial styling or minor fixes to the roadmap.

Do not implement roadmap items unless explicitly requested.

## Documentation

Update documentation only when the documented current state materially changes.

* Root `README.md` documents the WordPress project.
* Theme `README.md` documents the Lumina theme.
* Custom plugins may maintain their own `README.md`.

Do not update documentation for routine implementation changes.
