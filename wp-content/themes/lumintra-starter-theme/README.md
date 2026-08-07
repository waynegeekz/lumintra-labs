## Design System

Lumina Starter uses `theme.json` as the source of truth for the visual design system.

### Layout

The theme uses WordPress constrained layouts with support for content, wide,
and full-width sections.

Current layout widths are defined in `theme.json` under `settings.layout`.

### Colors

The theme provides a limited semantic color palette including primary,
foreground, background, muted, and border colors.

Exact color values are defined in `theme.json`.

### Typography

Typography uses theme-defined font families and WordPress font-size presets.

Patterns and templates should use preset typography values rather than
hardcoded sizes.

### Spacing

Spacing follows the WordPress spacing preset system defined in `theme.json`.

Patterns should reuse spacing presets instead of introducing arbitrary values.


## Design System

### Layout

- Content width: 800px
- Wide width: 1280px
- Full-width sections supported
- Global spacing is controlled through `theme.json`

### Colors

Primary palette:

- Primary
- Primary Dark
- Foreground
- Background
- Muted
- Border

Exact values are defined in `theme.json`.

### Typography

- Primary font: Manrope
- Headings use the primary font family
- Font sizes use WordPress preset values
- Body font: Inter
- Typography configuration is defined in `theme.json`