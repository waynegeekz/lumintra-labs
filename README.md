# Lumintra Starter Theme

Lumintra Starter Theme is a reusable native WordPress block-theme starter for small business marketing websites. It uses core blocks, block templates, template parts, and `theme.json` version 3. It does not include custom blocks, JavaScript, or plugin functionality.

## Requirements

- WordPress 6.9 or later
- PHP 7.4 or later

## Lumina design system

The initial design system is defined in `theme.json`. Templates and future patterns should use these WordPress presets instead of hard-coded design values.

### Layout

| Width | Value |
| --- | ---: |
| Content | `760px` |
| Wide | `1280px` |

### Colors

| Preset | Value | Intended use |
| --- | --- | --- |
| `primary` | `#2563eb` | Primary actions and links |
| `primary-dark` | `#1d4ed8` | Hover and active emphasis |
| `foreground` | `#18181b` | Primary text and headings |
| `muted` | `#71717a` | Secondary text |
| `surface` | `#f4f4f5` | Subtle section and component backgrounds |
| `background` | `#ffffff` | Page background and inverse text |
| `border` | `#d4d4d8` | Borders and separators |

Custom colors, the default WordPress palette, gradients, and duotones are disabled.

### Typography

The theme uses a system sans-serif font stack. Every font-size preset is fluid between its minimum and maximum values.

| Preset | Minimum | Maximum |
| --- | ---: | ---: |
| `small` | `0.8125rem` | `0.875rem` |
| `body` | `1rem` | `1.125rem` |
| `lead` | `1.125rem` | `1.375rem` |
| `h4` | `1.25rem` | `1.5rem` |
| `h3` | `1.5rem` | `2rem` |
| `h2` | `2rem` | `2.75rem` |
| `h1` | `2.5rem` | `3.75rem` |
| `display` | `3rem` | `5rem` |

Headings use the foreground color, a `700` weight, and a `1.15` line height. Heading levels map to the corresponding presets; H5 uses `lead`, and H6 uses `body`. Arbitrary font sizes and the default WordPress font-size presets are disabled.

### Spacing

| Preset | Value |
| --- | ---: |
| `10` | `0.25rem` |
| `20` | `0.5rem` |
| `30` | `0.75rem` |
| `40` | `1rem` |
| `50` | `1.5rem` |
| `60` | `2rem` |
| `70` | `3rem` |
| `80` | `4.5rem` |

The global block gap and horizontal root padding use preset `40`. Custom spacing sizes and the default WordPress spacing scale are disabled.

### Global component defaults

- Buttons use the `primary` background and border, `background` text, the `body` type preset, and spacing presets `20` and `30`. Hover states use `primary-dark`.
- Images have a consistent global corner radius.
- Links use `primary`.
- The responsive header uses a logo and site title identity group, a core Navigation block with its mobile overlay, and an editable CTA button.
- The full-width `surface` footer uses a responsive three-column core Columns layout for business details, social links, footer navigation, contact details, and a CTA. A separate footer bar contains editable copyright text.

## Files and directories

- `style.css` contains only the required WordPress theme header and compatibility metadata.
- `functions.php` guards against direct access, loads the `lumintra-starter-theme` text domain, enqueues the shared application stylesheet for the frontend and block editor, and loads the versioned frontend application script after its Calendly dependency.
- `theme.json` defines the version 3 design system, editor restrictions, content widths, global styles, and registered template parts.
- `templates/index.html` is the required fallback template. It renders the global header and footer around an inherited post query with pagination and an empty-results message.
- `templates/page.html` renders singular pages with the title, featured image, and editable post content.
- `templates/single.html` renders individual posts with metadata, featured image, content, categories, and previous/next navigation.
- `templates/404.html` renders a not-found message and a core Search block between the global template parts.
- `parts/header.html` provides the accessible global header using core Site Logo, Site Title, Navigation, and Buttons blocks. The Navigation block supplies the responsive mobile overlay without custom JavaScript.
- `parts/footer.html` provides the full-width global footer using core Columns, Site Logo, Site Title, Social Icons, Navigation, contact, Buttons, and copyright blocks. Core Columns stack the three content areas on smaller screens.
- `patterns/hero-centered.php` provides a centered hero with editable eyebrow text, heading, supporting copy, and two calls to action.
- `patterns/hero-split.php` provides a responsive two-column hero with editable copy, calls to action, and an image.
- `patterns/faq-accordion.php` provides an editable FAQ heading and four mutually exclusive core Details blocks using native disclosure behavior.
- `patterns/how-it-works.php` provides a centered process introduction and four responsive, equal-height process cards with editable content and replaceable icons.
- `patterns/pricing.php` provides three responsive pricing cards with native feature lists, bottom-aligned CTAs, and a CSS-emphasized marketing package.
- `patterns/icon-cards.php` provides four responsive, equal-height white cards with replaceable icons and editable headings and descriptions. All blocks remain unlocked and movable.
- `assets/images/hero-workspace.svg` is the local, replaceable placeholder image used by the split hero pattern.
- `assets/images/process-*.svg` provides the four local process-card icons.
- `assets/css/app.css` contains narrowly scoped theme styles that cannot be expressed through `theme.json`, including responsive visibility utilities, FAQ presentation, and the four-, two-, and one-column process grid.
- `assets/js/app.js` initializes Calendly popup booking links on the frontend. It is enqueued in the footer after the external Calendly widget and uses the file modification time for cache versioning.
- `theme.json` also defines reusable card and pill radius presets, card shadow presets, and a generated thin-border variable for CSS components.
- `ROADMAP.md` defines the implementation phases and acceptance criteria for the starter theme and reusable components.
- `CHANGELOG.md` records notable theme changes by version.

## Development guidelines

- Prefer WordPress core blocks and preset variables from `theme.json`.
- Keep text, images, links, and button labels editable by clients.
- Use move and remove locking for the established Hero, FAQ, and How It Works components. Keep Pricing and Icon Cards unlocked during active development.
- Add patterns for reusable static sections; use custom blocks only for genuinely structured or interactive functionality.
- Keep persistent functionality outside the theme.
- Avoid arbitrary colors, font sizes, and spacing values.
- Keep pattern markup free of inline styles. Use synchronized descriptive block classes and define presentation in `assets/css/app.css` with `theme.json` preset variables.

## Known Issues

- Custom IDs and CSS classes in static block markup must remain synchronized with the block attributes serialized in the opening block comment. In `parts/header.html`, editing `header-top` or `hide-mobile` only in the rendered HTML can trigger an invalid-block warning in the Site Editor. Make these changes through the editor or update both representations together.
- Every FAQ pattern instance uses the shared Details name `lumintra-faq`. If the pattern is inserted more than once on the same page, opening an item in one instance can close an open item in another instance because native named Details elements form one disclosure group.
- `functions.php` currently clears the theme pattern cache on every `init` request as a temporary development helper. Remove this helper before production to avoid unnecessary work on every request.
- The How It Works grid depends on the serialized `lumintra-process-grid` and `lumintra-process-card` classes remaining synchronized with the rendered block classes.
- The Pricing layout and featured-package treatment depend on its serialized `lumintra-pricing-*` classes remaining synchronized with the rendered block classes.
- The Icon Cards layout depends on the serialized `lumintra-icon-cards-*` and `lumintra-icon-card*` classes remaining synchronized with the rendered block classes.
- The `body` typography preset in `theme.json` currently uses the unitless value `1` for its size and fluid maximum, while this README documents `1.125rem`. The preset should be corrected before production because unitless CSS font sizes are invalid.
- The existing Hero Centered, Hero Split, and FAQ patterns still contain inline or serialized styles from earlier development. They should be migrated to synchronized classes in `assets/css/app.css`.
- The Calendly widget assets and `assets/js/app.js` are loaded on every frontend page, including pages without a `.calendly-booking-button` link. Conditional loading would reduce unnecessary network requests.
- The Calendly URL in `assets/js/app.js` still contains the `YOUR-USERNAME/YOUR-EVENT` placeholder and must be configured before booking links can open a real event.

## Validation

The initial scaffold and design-system update were checked for:

- PHP syntax
- JSON syntax and required token coverage
- Balanced WordPress block delimiters
- Missing required files and directories
- Stale preset references
- Header and footer block delimiter balance
- Core-only header and footer block usage
- Template-part semantic landmarks and responsive navigation settings
- Pattern PHP syntax and required metadata headers
- Hero pattern block delimiter balance, core-block usage, preset usage, and structural locking
- FAQ pattern PHP syntax, metadata, exact item count, core Details attributes, semantic output, and responsive overflow
- How It Works pattern PHP syntax, metadata, card order, core-block usage, SVG validity, responsive column counts, and equal card heights
- Pricing pattern PHP syntax, translation escaping, block serialization, class synchronization, native list usage, CTA alignment, featured-card treatment, design-token output, and responsive column counts
- Expected move and remove locks for Hero Centered, Hero Split, FAQ Accordion, and How It Works, with Pricing left unlocked
- Icon Cards pattern PHP syntax, translation escaping, block serialization, exact card structure, unlocked editing, class synchronization, preset usage, and responsive column counts
- Frontend application script registration, Calendly dependency ordering, footer loading, and file modification time versioning
