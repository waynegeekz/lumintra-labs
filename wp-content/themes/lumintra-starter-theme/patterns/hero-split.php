<?php
/**
 * Title: Hero Split
 * Slug: lumintra-starter-theme/hero-split
 * Categories: banner, featured
 * Keywords: hero, banner, image, call to action
 * Description: A two-column hero section with a headline and calls to action beside an editable image.
 * Viewport Width: 1440
 * Inserter: true
 *
 * @package Lumintra_Starter_Theme
 */
?>

<!-- wp:group {"tagName":"section","metadata":{"name":"Hero Split"},"align":"full","lock":{"move":false,"remove":false},"style":{"spacing":{"padding":{"top":"var:preset|spacing|80","bottom":"var:preset|spacing|80"}}},"backgroundColor":"background","layout":{"type":"constrained"}} -->
<section class="wp-block-group alignfull has-background-background-color has-background" style="padding-top:var(--wp--preset--spacing--80);padding-bottom:var(--wp--preset--spacing--80)">
	<!-- wp:columns {"layout":{"type":"constrained"},"align":wide","verticalAlignment":"center","lock":{"move":true,"remove":true},"style":{"spacing":{"blockGap":{"left":"var:preset|spacing|70"}}}} -->
	<div class="wp-block-columns are-vertically-aligned-center alignwide">
		<!-- wp:column {"verticalAlignment":"center","width":"50%","lock":{"move":true,"remove":true}} -->
		<div class="wp-block-column is-vertically-aligned-center" style="flex-basis:50%">
			<!-- wp:paragraph {"textColor":"primary","fontSize":"small"} -->
			<p class="has-primary-color has-text-color has-small-font-size"><?php echo esc_html_x( 'Professional Websites for Growing Businesses', 'Hero split eyebrow text', 'lumintra-starter-theme' ); ?></p>
			<!-- /wp:paragraph -->

			<!-- wp:heading {"level":1,"fontSize":"h2"} -->
			<h1 class="wp-block-heading has-h-2-font-size"><?php echo esc_html_x( 'Give customers a reason to trust your business online.', 'Hero split heading', 'lumintra-starter-theme' ); ?></h1>
			<!-- /wp:heading -->

			<!-- wp:paragraph {"textColor":"muted","fontSize":"body"} -->
			<p class="has-muted-color has-text-color has-body-font-size"><?php echo esc_html_x( 'Give your customers a confident reason to choose you with a fast, focused website built around their needs and your goals.', 'Hero split supporting text', 'lumintra-starter-theme' ); ?></p>
			<!-- /wp:paragraph -->

			<!-- wp:buttons {"lock":{"move":true,"remove":true}} -->
			<div class="wp-block-buttons">
				<!-- wp:button -->
				<div class="wp-block-button"><a class="wp-block-button__link wp-element-button" href="#contact"><?php echo esc_html_x( 'BOOK A CONSULTATION', 'Hero split primary button label', 'lumintra-starter-theme' ); ?></a></div>
				<!-- /wp:button -->
			</div>
			<!-- /wp:buttons -->

			<!-- wp:paragraph {"textColor":"muted","fontSize":"small"} -->
			<p class="has-muted-color has-text-color has-small-font-size"><em><?php echo esc_html_x( 'No obligation. Just your business, goals, and the right website setup for you.', 'Hero split supporting text', 'lumintra-starter-theme' ); ?></em></p>
			<!-- /wp:paragraph -->
			 
		</div>
		<!-- /wp:column -->

		<!-- wp:column {"verticalAlignment":"center","width":"50%","lock":{"move":true,"remove":true}} -->
		<div class="wp-block-column is-vertically-aligned-center" style="flex-basis:50%">
			<!-- wp:image {"sizeSlug":"full","linkDestination":"none","aspectRatio":"4/3","scale":"cover"} -->
			<figure class="wp-block-image size-full"><img src="<?php echo esc_url( get_template_directory_uri() . '/assets/images/hero-workspace.svg' ); ?>" alt="<?php echo esc_attr_x( 'A collaborative team planning a digital project', 'Hero split placeholder image alternative text', 'lumintra-starter-theme' ); ?>" style="aspect-ratio:4/3;object-fit:cover"/></figure>
			<!-- /wp:image -->
		</div>
		<!-- /wp:column -->

	</div>
	<!-- /wp:columns -->
</section>
<!-- /wp:group -->
