<?php
/**
 * Title: Pricing
 * Slug: lumintra-starter-theme/pricing
 * Categories: featured, call-to-action
 * Keywords: pricing, packages, plans, services
 * Description: Three responsive pricing cards with a featured marketing package.
 * Viewport Width: 1440
 * Inserter: true
 *
 * @package Lumintra_Starter_Theme
 */
?>

<!-- wp:group {"tagName":"section","metadata":{"name":"Pricing"},"align":"full","className":"lumintra-pricing","backgroundColor":"surface","layout":{"type":"constrained"}} -->
<section class="wp-block-group alignfull lumintra-pricing has-surface-background-color has-background">
	<!-- wp:group {"layout":{"type":"flex","flexWrap":"nowrap","justifyContent":"center"}} -->
	<div class="wp-block-group">
		<!-- wp:paragraph {"className":"lumintra-pricing-section-badge","backgroundColor":"primary","textColor":"background","fontSize":"small"} -->
		<p class="lumintra-pricing-section-badge has-background-color has-primary-background-color has-text-color has-background has-small-font-size"><?php echo esc_html_x( 'PRICING', 'Pricing section badge', 'lumintra-starter-theme' ); ?></p>
		<!-- /wp:paragraph -->
	</div>
	<!-- /wp:group -->

	<!-- wp:heading {"textAlign":"center","fontSize":"h2"} -->
	<h2 class="wp-block-heading has-text-align-center has-h-2-font-size"><?php echo esc_html_x( 'Choose the right package for your next stage', 'Pricing section heading', 'lumintra-starter-theme' ); ?></h2>
	<!-- /wp:heading -->

	<!-- wp:paragraph {"align":"center","textColor":"muted","fontSize":"lead"} -->
	<p class="has-text-align-center has-muted-color has-text-color has-lead-font-size"><?php echo esc_html_x( 'Flexible website packages give your business the strategy, design, and support it needs to move forward.', 'Pricing section introduction', 'lumintra-starter-theme' ); ?></p>
	<!-- /wp:paragraph -->

	<!-- wp:group {"align":"wide","className":"lumintra-pricing-grid","layout":{"type":"grid","columnCount":3,"minimumColumnWidth":null}} -->
	<div class="wp-block-group alignwide lumintra-pricing-grid">
		<!-- wp:group {"className":"lumintra-pricing-column","layout":{"type":"flex","orientation":"vertical","flexWrap":"nowrap"}} -->
		<div class="wp-block-group lumintra-pricing-column">
			<!-- wp:group {"className":"lumintra-pricing-card","backgroundColor":"background","layout":{"type":"flex","orientation":"vertical","flexWrap":"nowrap"}} -->
			<div class="wp-block-group lumintra-pricing-card has-background-background-color has-background">
				<!-- wp:paragraph {"className":"lumintra-package-badge","textColor":"primary","fontSize":"small"} -->
				<p class="lumintra-package-badge has-primary-color has-text-color has-small-font-size"><?php echo esc_html_x( 'FOR NEW BUSINESSES', 'Pricing package badge', 'lumintra-starter-theme' ); ?></p>
				<!-- /wp:paragraph -->

				<!-- wp:heading {"level":3,"fontSize":"h3"} -->
				<h3 class="wp-block-heading has-h-3-font-size"><?php echo esc_html_x( 'Launch', 'Pricing package name', 'lumintra-starter-theme' ); ?></h3>
				<!-- /wp:heading -->

				<!-- wp:paragraph {"textColor":"muted"} -->
				<p class="has-muted-color has-text-color"><?php echo esc_html_x( 'A focused foundation for a new business ready to establish a credible online presence.', 'Launch package description', 'lumintra-starter-theme' ); ?></p>
				<!-- /wp:paragraph -->

				<!-- wp:list {"className":"lumintra-pricing-features"} -->
				<ul class="wp-block-list lumintra-pricing-features">
					<!-- wp:list-item -->
					<li><?php echo esc_html_x( 'Up to five essential pages', 'Pricing feature', 'lumintra-starter-theme' ); ?></li>
					<!-- /wp:list-item -->
					<!-- wp:list-item -->
					<li><?php echo esc_html_x( 'Responsive block-theme design', 'Pricing feature', 'lumintra-starter-theme' ); ?></li>
					<!-- /wp:list-item -->
					<!-- wp:list-item -->
					<li><?php echo esc_html_x( 'Contact and lead capture setup', 'Pricing feature', 'lumintra-starter-theme' ); ?></li>
					<!-- /wp:list-item -->
					<!-- wp:list-item -->
					<li><?php echo esc_html_x( 'Launch training session', 'Pricing feature', 'lumintra-starter-theme' ); ?></li>
					<!-- /wp:list-item -->
				</ul>
				<!-- /wp:list -->

				<!-- wp:buttons {"className":"lumintra-pricing-cta"} -->
				<div class="wp-block-buttons lumintra-pricing-cta">
					<!-- wp:button -->
					<div class="wp-block-button"><a class="wp-block-button__link wp-element-button" href="#contact"><?php echo esc_html_x( 'Choose Launch', 'Launch package button', 'lumintra-starter-theme' ); ?></a></div>
					<!-- /wp:button -->
				</div>
				<!-- /wp:buttons -->
			</div>
			<!-- /wp:group -->
		</div>
		<!-- /wp:group -->

		<!-- wp:group {"className":"lumintra-pricing-column is-featured","layout":{"type":"flex","orientation":"vertical","flexWrap":"nowrap"}} -->
		<div class="wp-block-group lumintra-pricing-column is-featured">
			<!-- wp:paragraph {"className":"lumintra-featured-package-label","backgroundColor":"primary","textColor":"background","fontSize":"small"} -->
			<p class="lumintra-featured-package-label has-background-color has-primary-background-color has-text-color has-background has-small-font-size"><?php echo esc_html_x( 'For Marketing', 'Featured pricing package label', 'lumintra-starter-theme' ); ?></p>
			<!-- /wp:paragraph -->

			<!-- wp:group {"className":"lumintra-pricing-card","backgroundColor":"background","layout":{"type":"flex","orientation":"vertical","flexWrap":"nowrap"}} -->
			<div class="wp-block-group lumintra-pricing-card has-background-background-color has-background">
				<!-- wp:paragraph {"className":"lumintra-package-badge","textColor":"primary","fontSize":"small"} -->
				<p class="lumintra-package-badge has-primary-color has-text-color has-small-font-size"><?php echo esc_html_x( 'MOST POPULAR', 'Pricing package badge', 'lumintra-starter-theme' ); ?></p>
				<!-- /wp:paragraph -->

				<!-- wp:heading {"level":3,"fontSize":"h3"} -->
				<h3 class="wp-block-heading has-h-3-font-size"><?php echo esc_html_x( 'Growth', 'Pricing package name', 'lumintra-starter-theme' ); ?></h3>
				<!-- /wp:heading -->

				<!-- wp:paragraph {"textColor":"muted"} -->
				<p class="has-muted-color has-text-color"><?php echo esc_html_x( 'A conversion-focused website for a growing company investing in consistent marketing.', 'Growth package description', 'lumintra-starter-theme' ); ?></p>
				<!-- /wp:paragraph -->

				<!-- wp:list {"className":"lumintra-pricing-features"} -->
				<ul class="wp-block-list lumintra-pricing-features">
					<!-- wp:list-item -->
					<li><?php echo esc_html_x( 'Up to ten strategic pages', 'Pricing feature', 'lumintra-starter-theme' ); ?></li>
					<!-- /wp:list-item -->
					<!-- wp:list-item -->
					<li><?php echo esc_html_x( 'Conversion-focused page layouts', 'Pricing feature', 'lumintra-starter-theme' ); ?></li>
					<!-- /wp:list-item -->
					<!-- wp:list-item -->
					<li><?php echo esc_html_x( 'Marketing platform integrations', 'Pricing feature', 'lumintra-starter-theme' ); ?></li>
					<!-- /wp:list-item -->
					<!-- wp:list-item -->
					<li><?php echo esc_html_x( 'Analytics and launch support', 'Pricing feature', 'lumintra-starter-theme' ); ?></li>
					<!-- /wp:list-item -->
				</ul>
				<!-- /wp:list -->

				<!-- wp:buttons {"className":"lumintra-pricing-cta"} -->
				<div class="wp-block-buttons lumintra-pricing-cta">
					<!-- wp:button -->
					<div class="wp-block-button"><a class="wp-block-button__link wp-element-button" href="#contact"><?php echo esc_html_x( 'Choose Growth', 'Growth package button', 'lumintra-starter-theme' ); ?></a></div>
					<!-- /wp:button -->
				</div>
				<!-- /wp:buttons -->
			</div>
			<!-- /wp:group -->
		</div>
		<!-- /wp:group -->

		<!-- wp:group {"className":"lumintra-pricing-column","layout":{"type":"flex","orientation":"vertical","flexWrap":"nowrap"}} -->
		<div class="wp-block-group lumintra-pricing-column">
			<!-- wp:group {"className":"lumintra-pricing-card","backgroundColor":"background","layout":{"type":"flex","orientation":"vertical","flexWrap":"nowrap"}} -->
			<div class="wp-block-group lumintra-pricing-card has-background-background-color has-background">
				<!-- wp:paragraph {"className":"lumintra-package-badge","textColor":"primary","fontSize":"small"} -->
				<p class="lumintra-package-badge has-primary-color has-text-color has-small-font-size"><?php echo esc_html_x( 'FOR ESTABLISHED TEAMS', 'Pricing package badge', 'lumintra-starter-theme' ); ?></p>
				<!-- /wp:paragraph -->

				<!-- wp:heading {"level":3,"fontSize":"h3"} -->
				<h3 class="wp-block-heading has-h-3-font-size"><?php echo esc_html_x( 'Scale', 'Pricing package name', 'lumintra-starter-theme' ); ?></h3>
				<!-- /wp:heading -->

				<!-- wp:paragraph {"textColor":"muted"} -->
				<p class="has-muted-color has-text-color"><?php echo esc_html_x( 'A flexible digital platform for an established organization with broader content and integration needs.', 'Scale package description', 'lumintra-starter-theme' ); ?></p>
				<!-- /wp:paragraph -->

				<!-- wp:list {"className":"lumintra-pricing-features"} -->
				<ul class="wp-block-list lumintra-pricing-features">
					<!-- wp:list-item -->
					<li><?php echo esc_html_x( 'Custom page architecture', 'Pricing feature', 'lumintra-starter-theme' ); ?></li>
					<!-- /wp:list-item -->
					<!-- wp:list-item -->
					<li><?php echo esc_html_x( 'Advanced content requirements', 'Pricing feature', 'lumintra-starter-theme' ); ?></li>
					<!-- /wp:list-item -->
					<!-- wp:list-item -->
					<li><?php echo esc_html_x( 'Business system integrations', 'Pricing feature', 'lumintra-starter-theme' ); ?></li>
					<!-- /wp:list-item -->
					<!-- wp:list-item -->
					<li><?php echo esc_html_x( 'Extended launch assistance', 'Pricing feature', 'lumintra-starter-theme' ); ?></li>
					<!-- /wp:list-item -->
				</ul>
				<!-- /wp:list -->

				<!-- wp:buttons {"className":"lumintra-pricing-cta"} -->
				<div class="wp-block-buttons lumintra-pricing-cta">
					<!-- wp:button -->
					<div class="wp-block-button"><a class="wp-block-button__link wp-element-button" href="#contact"><?php echo esc_html_x( 'Choose Scale', 'Scale package button', 'lumintra-starter-theme' ); ?></a></div>
					<!-- /wp:button -->
				</div>
				<!-- /wp:buttons -->
			</div>
			<!-- /wp:group -->
		</div>
		<!-- /wp:group -->
	</div>
	<!-- /wp:group -->
</section>
<!-- /wp:group -->
