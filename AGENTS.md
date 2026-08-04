# Lumina Starter Development Rules

## Objective

Build a reusable WordPress block-theme starter for Lumintra Labs.
The theme must support rapid development of 3–5-page SMB marketing websites.

## Architecture

- Use a native WordPress block theme.
- Use theme.json version 3.
- Prefer using WordPress core block.
- Use patterns for static page sections.
- Use template parts for global site regions.
- Use custom blocks only for structured or interactive functionality.
- Keep persistent functionality outside the theme.
- Do not use Elementor, Bricks, Tailwind, Bootstrap, or jQuery.
- Do not create custom JavaScript when a core WordPress block already provides the behavior.

## Styling

- Use theme.json for design tokens and global block styles.
- Use WordPress preset variables for colors, typography, spacing, and widths.
- Minimize custom CSS.
- Ensure editor and frontend styles remain visually consistent.
- Do not hard-code arbitrary colors or spacing inside patterns and blocks.
- Do not add inline styles on patterns.
  - Add a descriptive class that identifies that block and style in app.css
  - Use presets set in theme.json
  - Make sure the class renders in rendered html

## Client editing

- Clients must be able to edit text, images, links, and button labels.
- Protect structural layouts where appropriate using block locking.
- Do not expose unnecessary custom colors, font sizes, or spacing controls.

## Quality

- Follow WordPress coding standards.
- Escape PHP output.
- Prefix PHP functions with `lumina_`.
- Make all strings translation-ready.
- Support current stable WordPress versions.
- Avoid unnecessary dependencies.

## README.md Maintenance

After completing every task:

- Update `README.md` before considering the task complete.
- Keep the README focused on the current state of the project.
- Briefly document any new features, architecture, project structure, dependencies, setup requirements, or development workflow introduced by the task.
- When new files or directories are created, update the project structure section if applicable.
- Do not document temporary work, experiments, or implementation history.
- Keep descriptions concise, technical, and implementation-focused.
- Do not use em dashes (`—`). Use commas or separate sentences instead.
- Maintain consistent formatting and organization.
- Do not remove existing documentation unless it is outdated or no longer accurate.


## CHANGELOG.md Maintenance

After completing every task:

- Update `CHANGELOG.md` before considering the task complete.
- Add a new entry under the current unreleased version or milestone.
- Summarize only the user-visible or developer-relevant changes.
- Group changes using the following sections when applicable:
  - Added
  - Changed
  - Fixed
  - Removed
- Keep each entry short, clear, and action-oriented.
- Do not duplicate the README. The changelog records what changed, while the README describes the current project.
- Do not use em dashes (`—`). Use commas or separate sentences instead.
- Maintain reverse chronological order, with the newest changes appearing first.

## Known Issues Reporting

After completing every task:

- Include a `Known Issues` section in the final handoff so issues can be reviewed before changes are committed.
- List unresolved defects, architectural limitations, editor and frontend inconsistencies, validation gaps, and risks discovered during the task.
- For each issue, identify the affected file or feature and briefly describe its impact or required follow-up.
- State `None identified` when no known issues remain.
- Do not hide an issue by describing a workaround as a complete fix.
- Add durable project-level issues to the `Known Issues` section in `README.md`.
- Remove resolved issues from `README.md` as part of the task that fixes them.
