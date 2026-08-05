# Changelog

All notable changes to Lumintra Starter Theme are documented in this file.

## [1.0.0] - 2026-08-03

### Frontend scripts

- Enqueued `assets/js/app.js` in the footer with file modification time cache versioning.
- Loaded the application script after the Calendly widget dependency.
- Documented the global asset loading and placeholder Calendly URL limitations.

### Icon Cards pattern

- Added a reusable four-card pattern with replaceable icons, editable headings, and editable descriptions.
- Added responsive four-, two-, and one-column layouts with equal-height white cards.
- Kept the pattern, cards, and card content unlocked so editors can move or remove every block.
- Added preset-based presentation in `assets/css/app.css` without inline styles.

### Component editing

- Restored move and remove locks for Hero Centered, Hero Split, FAQ Accordion, and How It Works.
- Kept Pricing unlocked for easier Site Editor changes during active development.

### Pricing pattern

- Added a reusable three-package Pricing pattern composed of native Gutenberg blocks.
- Added CSS-generated feature checks, bottom-aligned CTAs, and a highlighted marketing package.
- Added three-, two-, and one-column responsive pricing layouts with equal-height cards.
- Added reusable card and pill radius presets, card shadow presets, and a generated thin-border variable.
- Raised the minimum supported WordPress version to 6.9 for border-radius preset support.

### How It Works pattern

- Added a reusable How It Works pattern with an editable badge, centered introduction, and four process cards.
- Added local replaceable icons for Consultation, Discovery Call, Design and Development, and Go Live.
- Added responsive four-, two-, and one-column grid rules with equal-height cards.
- Kept all pattern presentation in `assets/css/app.css` with synchronized descriptive block classes and no inline styles.
- Added the How It Works scope and acceptance criteria to the project roadmap.
- Documented the process-grid class dependency and temporary development pattern-cache helper.

### FAQ accordion pattern

- Added a responsive FAQ pattern with an editable heading and four core Details blocks.
- Added native mutually exclusive disclosure behavior using a shared Details name.
- Used semantic Details and Summary markup without custom JavaScript, custom blocks, or PHP behavior.
- Documented the disclosure-group scope when multiple FAQ patterns appear on one page.

### Development workflow

- Added required known-issues reporting to every task handoff.
- Documented the static block attribute and rendered-markup synchronization requirement.

### Stylesheet architecture

- Moved custom theme styles from `style.css` into `assets/css/app.css`.
- Kept `style.css` focused on WordPress theme metadata.
- Added a shared stylesheet enqueue for consistent frontend and block-editor rendering.
- Added serialized block metadata for the header anchor and responsive visibility class.

### Hero block patterns

- Added centered and split hero patterns composed entirely from core WordPress blocks.
- Added editable headlines, supporting copy, links, button labels, and a replaceable split-hero image.
- Added preset-based colors, typography, spacing, and responsive layouts with protected structural containers.
- Added a local SVG placeholder image for the split hero with no remote dependency.

### Header and footer structure

- Added a responsive core-block header with site identity, mobile overlay navigation, and an editable CTA.
- Rebuilt the footer as a responsive three-column layout with business details, social links, navigation, contact details, a CTA, and copyright content.
- Added semantic header and footer landmarks and preset-based spacing, colors, and typography.
- Kept navigation behavior native to WordPress with no custom JavaScript or PHP.

### Initial theme scaffold

- Added the required WordPress theme metadata in `style.css`.
- Added minimal theme setup and text-domain loading in `functions.php`.
- Added a version 3 `theme.json` configuration.
- Added core-block templates for the index, pages, single posts, and 404 responses.
- Added reusable header and footer template parts.
- Added empty `patterns/` and `assets/css/` directories for future theme work.
- Added theme documentation in `README.md`.
- Confirmed PHP syntax, JSON syntax, required paths, and balanced block delimiters.

### Lumina design system

- Set the content width to `760px` and the wide width to `1280px`.
- Added semantic `primary`, `primary-dark`, `foreground`, `muted`, `surface`, `background`, and `border` color presets.
- Added fluid `small`, `body`, `lead`, `h4`, `h3`, `h2`, `h1`, and `display` typography presets.
- Added spacing presets from `10` through `80`.
- Added global heading, button, image, link, background, text, and layout defaults.
- Disabled custom colors, arbitrary font sizes, custom spacing sizes, and the corresponding default WordPress preset collections.
- Updated the footer to use the semantic `surface` color preset.
- Confirmed JSON validity, exact preset coverage, fluid typography configuration, editor-control restrictions, stale preset removal, and footer block delimiter balance.
