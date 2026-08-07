# Lumina Starter Roadmap

## Phase 1 — Foundation
Scaffold the minimum valid WordPress block theme inside
wp-content/themes/lumina.

Create:

- style.css
- functions.php
- theme.json
- templates/index.html
- templates/page.html
- templates/single.html
- templates/404.html
- parts/header.html
- parts/footer.html
- patterns/
- assets/css/

Do not create custom blocks or plugin functionality yet.

Use valid WordPress block markup and explain every generated file in README.md.
Run any available syntax or JSON validation after creating the files.

---

## Phase 2 — Site Structure

Implement the initial Lumina design system in theme.json.

Requirements:

- content width: 760px
- wide width: 1280px
- semantic color tokens:
  primary, primary-dark, foreground, muted, surface, background, border
- fluid typography presets:
  small, body, lead, h4, h3, h2, h1, display
- spacing presets:
  10, 20, 30, 40, 50, 60, 70, 80
- global heading defaults
- global button defaults
- global image defaults
- disable custom colors
- disable arbitrary font sizes
- restrict arbitrary spacing controls where practical

Use WordPress preset values throughout.
Do not add pattern files in this task.

## Phase 3 — Header and footer Structure

Create a responsive header and footer using only core WordPress blocks.

### Phase 3.1 — Header Template Part

Create a responsive header using only core WordPress blocks.

Header requirements:

- Site Logo block
- Navigation block
- mobile overlay menu
- optional CTA button
- no custom menu JavaScript
- accessible semantic structure
- editable through the Site Editor

**Acceptance Criteria**

- [ ] Displays correctly on desktop
- [ ] Mobile navigation works
- [ ] Editable in Site Editor
- [ ] No PHP warnings
- [ ] README updated
- [ ] CHANGELOG updated

### Phase 3.2 — Footer Template Part

Create a responsive footer using only core WordPress blocks.

Footer requirements:
- full width footer
- constrained inner container
- 3 column layout
- Column 1:
  - Site Logo
  - Business Description
  - Social Icons
- Column 2:
  - Footer Navigation
- Column 3:
  - Contact Information
  - CTA Button (optional)
- logo or site title
- navigation links
- contact-information area
- copyright area
- Stack into a single column on mobile.
- Use only native WordPress blocks.
- No custom JavaScript.
- Use theme.json presets.
- Store in `/parts/footer.html`.
- editable through the Site Editor

**Acceptance Criteria**

- Responsive.
- Editable through Site Editor.
- Accessible.
- Uses no custom PHP.

## Phase 4 - Components

## Phase 4.1 — Create Hero Block Patterns

Create two block patterns:

1. Hero Centered
2. Hero Split

Requirements:

- Compose them entirely from WordPress core blocks.
- Store each pattern in its own PHP file under patterns/.
- Include valid pattern headers.
- Use Lumintra theme.json presets.
- Avoid hard-coded colors and pixel spacing.
- Use realistic placeholder content.
- Allow text, images, links, and button labels to be edited.
- Protect the established Hero structural containers with move and remove block locking.
- Do not create custom blocks.
- Do not add JavaScript.
- Validate the PHP and inspect the block markup.

## Phase 4.2 - Create FAQ Accordion Pattern

Create one reusable FAQ accordion pattern.

Requirements:

- Add a section heading followed immediately by the accordion.
- Add four FAQ items with realistic placeholder questions and answers.
- Compose the component entirely from WordPress core blocks.
- Use the core Details block for each accordion item.
- Use one shared Details `name` attribute so only one item is expanded at a time.
- Store the pattern in its own PHP file under `patterns/`.
- Include a valid pattern header.
- Use Lumintra `theme.json` presets.
- Keep the heading, questions, and answers editable in the Site Editor.
- Do not create a custom block.
- Do not add custom JavaScript.
- Do not add custom PHP functionality.

Acceptance criteria:

- Responsive at desktop, tablet, and mobile widths.
- Editable through the Site Editor.
- Uses accessible native `details` and `summary` elements.
- Contains exactly four FAQ items.
- Uses no custom JavaScript or custom block.
- Uses no PHP for accordion behavior.
- Passes PHP syntax and serialized block-markup validation.

## Phase 4.3 - Create How It Works Pattern

Create one reusable How It Works process pattern.

Section structure:

- Add a short `HOW IT WORKS` badge.
- Add a centered section heading.
- Add a short centered description below the heading.
- Add a responsive four-card process grid below the description.

Each process card must contain, in this order:

1. A small step label.
2. A large, replaceable icon.
3. The step title.
4. A concise editable description.

Process steps:

1. Step 01, Consultation.
2. Step 02, Discovery Call.
3. Step 03, Design and Development.
4. Step 04, Go Live.

Requirements:

- Compose the pattern entirely from WordPress core blocks.
- Store the pattern in `patterns/how-it-works.php`.
- Include a valid pattern header.
- Use local SVG assets for the process icons.
- Keep the badge, heading, description, labels, titles, descriptions, and images editable in the Site Editor.
- Protect all How It Works blocks with move and remove block locking.
- Use synchronized descriptive classes for custom presentation.
- Keep all presentation rules in `assets/css/app.css`.
- Use WordPress preset variables for colors, typography, spacing, and widths.
- Do not add inline HTML styles or serialized block `style` attributes.
- Do not create a custom block.
- Do not add custom JavaScript.

Acceptance criteria:

- Displays four columns on large desktop screens.
- Displays two columns on tablet screens.
- Displays one column on mobile screens.
- Maintains consistent spacing and equal card heights within each row.
- Produces no horizontal overflow at supported widths.
- Remains editable through the Site Editor.
- Contains no inline or serialized pattern styles.
- Uses no custom JavaScript or custom block.
- Passes PHP syntax, SVG validation, block-markup validation, and responsive browser checks.

## Phase 4.4 - Create Pricing Pattern

Create one reusable Pricing pattern with three packages.

Requirements:

- Add a centered badge, heading, and introductory paragraph.
- Add three equal-height pricing cards using native Gutenberg blocks.
- Keep each package badge, heading, description, native List block, and CTA editable.
- Align each CTA to the bottom of its card.
- Generate checklist icons with CSS instead of inline markup.
- Highlight the center package with a floating `For Marketing` label, stronger shadow, visible outline, and slight elevation.
- Use synchronized descriptive classes and keep all presentation in `assets/css/app.css`.
- Use `theme.json` variables for colors, spacing, typography, borders, shadows, and radii.
- Do not add inline HTML styles or serialized block `style` attributes.
- Translate and escape every visible PHP string with the `lumintra-starter-theme` text domain.

Acceptance criteria:

- Displays three columns on desktop, two on tablet, and one on mobile.
- Maintains equal card heights within each row and consistent preset-based spacing.
- Renders all declared custom classes in the saved HTML.
- Uses only native Gutenberg blocks and no custom JavaScript.
- Preserves valid block serialization.
- Passes PHP, JSON, class synchronization, design-token, and responsive browser validation.

## Phase 4.5 - Create Icon Cards Pattern

Create one reusable pattern containing four icon cards.

Requirements:

- Compose the pattern entirely from native WordPress blocks.
- Give every card a white background, replaceable icon, editable heading, and editable description.
- Keep the section, grid, cards, and content unlocked so editors can move or remove every block.
- Use synchronized descriptive classes and keep all presentation in `assets/css/app.css`.
- Use `theme.json` preset variables for colors, spacing, shadows, and radii.
- Do not add inline HTML styles or serialized block `style` attributes.
- Do not add custom JavaScript, a custom block, or custom PHP behavior.
- Translate and escape every visible PHP string with the `lumintra-starter-theme` text domain.

Acceptance criteria:

- Contains exactly four cards in a movable grid.
- Displays four columns on desktop, two on tablet, and one on mobile.
- Maintains consistent spacing and equal card heights within each row.
- Keeps icons, headings, and descriptions editable in the Site Editor.
- Contains no move, remove, or template locking.
- Preserves valid Gutenberg block serialization.
- Passes PHP, class synchronization, preset usage, and responsive layout validation.

## Phase 5 Validation and Testing

Add local validation tooling for the Lumina block theme.

Include scripts for:

- PHP syntax checking
- WordPress coding standards
- JSON validation
- CSS linting
- JavaScript linting if JavaScript exists
- theme packaging into a distributable ZIP

Do not add a heavy frontend framework.
Document all commands in README.md.
