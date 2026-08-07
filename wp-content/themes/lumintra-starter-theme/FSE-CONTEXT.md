# FSE-CONTEXT.md

# WordPress Block Theme Development Context

## 1. Project Context

* **Theme Type:** Native WordPress Block Theme / Full Site Editing
* **WordPress:** 6.x+
* **PHP:** 8.2+
* **Editor:** Gutenberg / Site Editor
* **Architecture Goal:** Use WordPress core block-theme functionality wherever possible.
* **Development Goal:** Keep the theme lightweight, maintainable, editor-compatible, and free from unnecessary custom abstractions.

This project uses WordPress's native block-theme architecture.

Do not introduce classic-theme patterns, page builders, custom frameworks, or unnecessary JavaScript unless explicitly requested.

---

# 2. Core Development Principle

## Native WordPress First

Always prefer solutions in this order:

1. Core Gutenberg block attributes
2. `theme.json`
3. Core WordPress blocks
4. Template parts
5. Block patterns
6. Minimal scoped CSS
7. PHP / WordPress APIs
8. JavaScript only when genuinely required

Do not create custom CSS, PHP, JavaScript, custom classes, or custom markup when WordPress already provides a native solution.

Do not fight Gutenberg.

If a requirement can be implemented correctly using a block attribute or `theme.json`, use that implementation.

---

# 3. Theme Structure

Use standard WordPress block-theme directories.

```text
theme/
├── style.css
├── functions.php
├── theme.json
├── templates/
├── parts/
├── patterns/
├── assets/
└── inc/
```

Do not create unnecessary directories or architecture layers.

---

# 4. theme.json

`theme.json` is the primary source of truth for the theme's design system.

Use it for:

* Color palette
* Gradients
* Typography
* Font families
* Font sizes
* Spacing presets
* Content width
* Wide width
* Block spacing
* Borders
* Shadows
* Global styles
* Core block styles
* Editor capabilities
* Appearance tools

Prefer reusable WordPress presets instead of hardcoded values.

Example:

```json
{
	"padding": {
		"top": "var:preset|spacing|40",
		"bottom": "var:preset|spacing|40"
	}
}
```

Prefer:

```text
var:preset|color|primary
```

instead of manually inserting:

```text
#2563eb
```

when the color already exists in `theme.json`.

Do not duplicate design tokens between `theme.json` and CSS.

---

# 5. Gutenberg Block Markup

Templates, template parts, and patterns must use valid Gutenberg block markup.

Example:

```html
<!-- wp:paragraph -->
<p>Example content.</p>
<!-- /wp:paragraph -->
```

Block comment attributes must remain synchronized with their generated HTML.

Do not manually modify generated markup in a way that causes Gutenberg validation errors.

Avoid changes that result in:

```text
Block contains unexpected or invalid content.
```

When editing existing blocks, preserve their expected Gutenberg structure.

---

# 6. Block Attributes

Use native block attributes whenever they support the requested behavior.

Examples include:

* `align`
* `layout`
* `style`
* `backgroundColor`
* `textColor`
* `fontSize`
* `className`
* spacing attributes
* typography attributes
* border attributes

Do not replace supported block attributes with custom CSS.

For example, if spacing can be represented through the block's `style.spacing` attribute, use that instead of creating a CSS class.

---

# 7. WordPress Generated Classes

Do not manually add classes that WordPress generates automatically.

Examples:

```text
has-global-padding
is-layout-constrained
is-layout-flow
is-layout-flex
is-layout-grid
wp-block-group
has-background
has-text-color
```

Configure the corresponding block attributes and allow WordPress to generate the correct classes.

Do not depend on WordPress implementation classes for custom styling unless there is a strong reason.

---

# 8. Custom Classes

Avoid arbitrary custom classes.

Add a custom class only when:

* Gutenberg cannot represent the behavior natively
* CSS requires a stable semantic selector
* JavaScript requires a selector
* A reusable component-specific behavior requires one

Custom classes should describe purpose rather than appearance.

Prefer:

```text
site-header-actions
```

over:

```text
blue-right-section
```

Do not add classes simply because they make CSS easier to write.

---

# 9. Templates

Location:

```text
/templates
```

Examples:

```text
index.html
page.html
single.html
archive.html
search.html
404.html
home.html
front-page.html
```

Templates must contain Gutenberg block markup.

Do not create classic PHP template files such as:

```text
page.php
single.php
archive.php
sidebar.php
header.php
footer.php
```

unless explicitly required for compatibility with a specific plugin or WordPress feature.

Templates define page-level structure.

Keep reusable sections out of templates when they belong in template parts.

---

# 10. Template Parts

Location:

```text
/parts
```

Use template parts for reusable structural sections.

Examples:

```text
header.html
footer.html
sidebar.html
```

Reference them using the Template Part block.

Example:

```html
<!-- wp:template-part {"slug":"header","tagName":"header"} /-->
```

Do not duplicate headers, footers, or other shared structures across templates.

---

# 11. Block Patterns

Location:

```text
/patterns
```

Patterns are reusable block compositions.

Use patterns for sections such as:

* Hero sections
* Feature sections
* CTA sections
* Testimonials
* Pricing sections
* FAQ layouts
* Contact sections
* Content layouts

Patterns are primarily presentation structures.

Do not use block patterns as a substitute for application logic.

Pattern files may use PHP where WordPress pattern registration requires it, but visual structure must remain valid Gutenberg block markup.

Use proper pattern metadata.

Example:

```php
<?php
/**
 * Title: Hero
 * Slug: theme/hero
 * Categories: featured
 * Keywords: hero, banner
 */
?>
```

---

# 12. CSS Strategy

CSS is allowed.

However, CSS is a fallback rather than the first implementation choice.

Use CSS only when Gutenberg or `theme.json` cannot cleanly express the requirement.

Appropriate CSS use cases include:

* Responsive visibility
* Media queries
* Unsupported responsive behavior
* Hover states
* Focus states
* Pseudo-elements
* Animations
* Complex selectors
* Browser-specific fixes
* Layout behavior unsupported by core blocks

Keep custom CSS:

* Minimal
* Scoped
* Predictable
* Semantic
* Easy to remove

Do not rebuild Gutenberg's layout system with CSS.

---

# 13. CSS Design Tokens

When writing CSS, consume WordPress-generated CSS variables whenever possible.

Prefer:

```css
color: var(--wp--preset--color--primary);
```

instead of:

```css
color: #2563eb;
```

Prefer:

```css
padding: var(--wp--preset--spacing--40);
```

instead of:

```css
padding: 1.5rem;
```

when an equivalent theme preset exists.

Hardcoded values are acceptable only when the value is intentionally component-specific and should not become part of the global design system.

---

# 14. Inline Styles

Avoid manual HTML `style=""` attributes.

Do not write:

```html
<div style="padding: 20px;">
```

When Gutenberg serializes block attributes into inline style output automatically, that is acceptable.

The restriction applies to manually authored arbitrary inline CSS.

---

# 15. Responsive Development

Prefer natural responsive behavior from core blocks.

Examples:

* Stack blocks using native layout behavior
* Allow flexible widths
* Use Grid or Row blocks where appropriate
* Avoid fixed pixel widths unless required

Do not build a separate responsive framework.

Use CSS media queries only where WordPress cannot express the desired behavior.

Examples:

```text
Hide element on mobile
Change navigation-specific behavior
Alter layout at a specific breakpoint
Adjust unsupported responsive spacing
```

Do not create custom responsive classes unless they are actually necessary.

---

# 16. PHP

Keep PHP focused on server-side functionality.

PHP belongs primarily in:

```text
functions.php
/inc
```

Use PHP for:

* Hooks
* Filters
* Theme setup
* Asset loading
* Block bindings
* Dynamic data
* Custom APIs
* Plugin integration
* WordPress functionality

Do not use PHP to recreate layouts that Gutenberg blocks can already provide.

Keep business logic separate from presentation markup whenever practical.

---

# 17. Security

Escape output according to context.

Use:

```php
esc_html()
esc_attr()
esc_url()
wp_kses_post()
```

Sanitize incoming data before storage or processing.

Use WordPress APIs instead of manually handling requests whenever possible.

For state-changing requests, use:

* Nonces
* Capability checks
* Validation
* Sanitization

Do not assume data is trusted.

---

# 18. JavaScript

Do not introduce JavaScript unless the requested functionality requires it.

Prefer native WordPress functionality and CSS first.

JavaScript is appropriate for:

* Interactive behavior unavailable in core blocks
* Custom frontend functionality
* WordPress Interactivity API implementations
* Plugin integrations requiring JavaScript

Do not use JavaScript to fix layout problems that should be solved by Gutenberg or CSS.

---

# 19. WooCommerce

When WooCommerce is installed, prefer WooCommerce Blocks and supported WooCommerce APIs.

Do not override WooCommerce PHP templates unless necessary.

Prefer:

1. WooCommerce Blocks
2. WooCommerce block settings
3. `theme.json`
4. WooCommerce hooks and filters
5. Scoped CSS
6. Template overrides only as a last resort

Do not copy WooCommerce templates into the theme merely to make visual changes.

---

# 20. Editing Existing Code

Before modifying an existing file:

1. Inspect the current implementation.
2. Understand how the block is configured.
3. Determine whether WordPress provides a native solution.
4. Make the smallest required change.
5. Preserve existing functionality.
6. Avoid unrelated refactoring.

Do not replace entire templates or patterns when a small targeted modification is sufficient.

---

# 21. Agent Rules

When generating or editing code:

* Do not invent files unless necessary.
* Do not invent custom classes unless necessary.
* Do not introduce frameworks.
* Do not introduce dependencies without explicit approval.
* Do not convert block-theme functionality into classic-theme architecture.
* Do not create PHP templates where block templates are appropriate.
* Do not use CSS when block attributes solve the requirement.
* Do not use PHP when blocks solve the requirement.
* Do not hardcode design tokens already defined in `theme.json`.
* Do not modify unrelated files.
* Do not silently refactor working code.
* Do not remove existing functionality unless explicitly requested.

Always provide the smallest correct WordPress-native implementation.

---

# 22. Decision Rule

For every implementation, ask internally:

> Can WordPress already do this natively?

If yes, use the WordPress-native solution.

If no, introduce the smallest amount of custom code necessary.

The objective is not to eliminate CSS, PHP, or JavaScript.

The objective is to avoid unnecessary custom code while preserving full control when WordPress core does not provide the required behavior.