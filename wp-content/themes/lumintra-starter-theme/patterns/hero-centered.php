<?php
/**
 * Title: Hero Centered
 * Slug: lumintra-starter-theme/hero-centered
 * Categories: banner, featured
 * Keywords: hero, banner, call to action
 * Description: A centered hero section with an eyebrow, headline, supporting copy, and two calls to action.
 * Viewport Width: 1440
 * Inserter: true
 *
 * @package Lumintra_Starter_Theme
 */
?>

<!-- wp:group {"tagName":"section","metadata":{"name":"Hero Centered"},"align":"full","lock":{"move":true,"remove":true},"style":{"spacing":{"padding":{"top":"var:preset|spacing|80","bottom":"var:preset|spacing|80"}}},"backgroundColor":"surface","layout":{"type":"constrained"}} -->
<section class="wp-block-group lum-block-group alignfull has-surface-background-color has-background" style="padding-top:var(--wp--preset--spacing--80);padding-bottom:var(--wp--preset--spacing--80)">
	<!-- wp:group {"lock":{"move":true,"remove":true},"layout":{"type":"constrained","justifyContent":"center"}} -->
	<div class="wp-block-group">
		<!-- wp:paragraph {"align":"center","textColor":"primary","fontSize":"small"} -->
		<p class="has-text-align-center has-primary-color has-text-color has-small-font-size"><?php echo esc_html_x( 'BUILT FOR GROWING BUSINESSES', 'Hero centered eyebrow text', 'lumintra-starter-theme' ); ?></p>
		<!-- /wp:paragraph -->

		<!-- wp:heading {"textAlign":"center","level":1,"fontSize":"display"} -->
		<h1 class="wp-block-heading has-text-align-center has-display-font-size"><?php echo esc_html_x( 'A clearer path from big idea to lasting growth', 'Hero centered heading', 'lumintra-starter-theme' ); ?></h1>
		<!-- /wp:heading -->

		<!-- wp:paragraph {"align":"center","textColor":"muted","fontSize":"lead"} -->
		<p class="has-text-align-center has-muted-color has-text-color has-lead-font-size"><?php echo esc_html_x( 'Strategy, design, and technology come together to help your business earn attention, build trust, and convert more customers.', 'Hero centered supporting text', 'lumintra-starter-theme' ); ?></p>
		<!-- /wp:paragraph -->

		<!-- wp:buttons {"lock":{"move":true,"remove":true},"layout":{"type":"flex","justifyContent":"center"}} -->
		<div class="wp-block-buttons">
			<!-- wp:button -->
			<div class="wp-block-button"><a class="wp-block-button__link wp-element-button" href="#contact"><?php echo esc_html_x( 'Start your project', 'Hero centered primary button label', 'lumintra-starter-theme' ); ?></a></div>
			<!-- /wp:button -->
		</div>
		<!-- /wp:buttons -->
	</div>
	<!-- /wp:group -->
</section>
<!-- /wp:group -->
