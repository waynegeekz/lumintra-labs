<?php
/**
 * Title: How It Works
 * Slug: lumintra-starter-theme/how-it-works
 * Categories: featured, text
 * Keywords: process, steps, how it works, website
 * Description: A four-step website process presented as responsive cards.
 * Viewport Width: 1440
 * Inserter: true
 *
 * @package Lumintra_Starter_Theme
 */
?>

<!-- wp:group {"tagName":"section","metadata":{"name":"How It Works"},"align":"full","lock":{"move":true,"remove":true},"className":"lumintra-how-it-works","backgroundColor":"background","layout":{"type":"constrained"}} -->
<section class="wp-block-group alignfull lumintra-how-it-works has-background-background-color has-background">
	<!-- wp:group {"lock":{"move":true,"remove":true},"layout":{"type":"flex","flexWrap":"nowrap","justifyContent":"center"}} -->
	<div class="wp-block-group">
		<!-- wp:paragraph {"lock":{"move":true,"remove":true},"className":"lumintra-process-badge","backgroundColor":"primary","textColor":"background","fontSize":"small"} -->
		<p class="lumintra-process-badge has-background-color has-primary-background-color has-text-color has-background has-small-font-size"><?php echo esc_html_x( 'HOW IT WORKS', 'How It Works badge text', 'lumintra-starter-theme' ); ?></p>
		<!-- /wp:paragraph -->
	</div>
	<!-- /wp:group -->

	<!-- wp:heading {"textAlign":"center","lock":{"move":true,"remove":true},"fontSize":"h2"} -->
	<h2 class="wp-block-heading has-text-align-center has-h-2-font-size"><?php echo esc_html_x( 'Your website, from first conversation to launch', 'How It Works heading', 'lumintra-starter-theme' ); ?></h2>
	<!-- /wp:heading -->

	<!-- wp:paragraph {"align":"center","lock":{"move":true,"remove":true},"textColor":"muted","fontSize":"body"} -->
	<p class="has-text-align-center has-muted-color has-text-color has-body-font-size"><?php echo esc_html_x( 'A focused four-step process keeps decisions clear, work moving, and your launch on track.', 'How It Works description', 'lumintra-starter-theme' ); ?></p>
	<!-- /wp:paragraph -->

	<!-- wp:group {"align":"wide","lock":{"move":true,"remove":true},"className":"lumintra-process-grid","layout":{"type":"grid","columnCount":4,"minimumColumnWidth":null}} -->
	<div class="wp-block-group alignwide lumintra-process-grid">
		<!-- wp:group {"lock":{"move":true,"remove":true},"className":"lumintra-process-card","backgroundColor":"surface","layout":{"type":"flex","orientation":"vertical","flexWrap":"nowrap"}} -->
		<div class="wp-block-group lumintra-process-card has-surface-background-color has-background">
			<!-- wp:paragraph {"lock":{"move":true,"remove":true},"textColor":"primary","fontSize":"small"} -->
			<p class="has-primary-color has-text-color has-small-font-size"><?php echo esc_html_x( 'Step 01', 'Process step label', 'lumintra-starter-theme' ); ?></p>
			<!-- /wp:paragraph -->

			<!-- wp:image {"sizeSlug":"full","linkDestination":"none","lock":{"move":true,"remove":true},"className":"lumintra-process-icon"} -->
			<figure class="wp-block-image size-full lumintra-process-icon"><img src="<?php echo esc_url( get_theme_file_uri( '/assets/images/process-consultation.svg' ) ); ?>" alt="<?php echo esc_attr_x( 'Conversation bubbles', 'Consultation process icon alternative text', 'lumintra-starter-theme' ); ?>"/></figure>
			<!-- /wp:image -->

			<!-- wp:heading {"level":3,"lock":{"move":true,"remove":true},"fontSize":"h4"} -->
			<h3 class="wp-block-heading has-h-4-font-size"><?php echo esc_html_x( 'Consultation', 'Process step title', 'lumintra-starter-theme' ); ?></h3>
			<!-- /wp:heading -->

			<!-- wp:paragraph {"lock":{"move":true,"remove":true},"textColor":"muted","fontSize":"small"} -->
			<p class="has-muted-color has-text-color has-small-font-size"><?php echo esc_html_x( 'We discuss your goals, challenges, audience, and the outcomes your new website needs to support.', 'Consultation process description', 'lumintra-starter-theme' ); ?></p>
			<!-- /wp:paragraph -->
		</div>
		<!-- /wp:group -->

		<!-- wp:group {"lock":{"move":true,"remove":true},"className":"lumintra-process-card","backgroundColor":"surface","layout":{"type":"flex","orientation":"vertical","flexWrap":"nowrap"}} -->
		<div class="wp-block-group lumintra-process-card has-surface-background-color has-background">
			<!-- wp:paragraph {"lock":{"move":true,"remove":true},"textColor":"primary","fontSize":"small"} -->
			<p class="has-primary-color has-text-color has-small-font-size"><?php echo esc_html_x( 'Step 02', 'Process step label', 'lumintra-starter-theme' ); ?></p>
			<!-- /wp:paragraph -->

			<!-- wp:image {"sizeSlug":"full","linkDestination":"none","lock":{"move":true,"remove":true},"className":"lumintra-process-icon"} -->
			<figure class="wp-block-image size-full lumintra-process-icon"><img src="<?php echo esc_url( get_theme_file_uri( '/assets/images/process-discovery.svg' ) ); ?>" alt="<?php echo esc_attr_x( 'Magnifying glass over a document', 'Discovery process icon alternative text', 'lumintra-starter-theme' ); ?>"/></figure>
			<!-- /wp:image -->

			<!-- wp:heading {"level":3,"lock":{"move":true,"remove":true},"fontSize":"h4"} -->
			<h3 class="wp-block-heading has-h-4-font-size"><?php echo esc_html_x( 'Discovery Call', 'Process step title', 'lumintra-starter-theme' ); ?></h3>
			<!-- /wp:heading -->

			<!-- wp:paragraph {"lock":{"move":true,"remove":true},"textColor":"muted","fontSize":"small"} -->
			<p class="has-muted-color has-text-color has-small-font-size"><?php echo esc_html_x( 'We clarify requirements, content, functionality, and priorities so everyone shares one practical project plan.', 'Discovery process description', 'lumintra-starter-theme' ); ?></p>
			<!-- /wp:paragraph -->
		</div>
		<!-- /wp:group -->

		<!-- wp:group {"lock":{"move":true,"remove":true},"className":"lumintra-process-card","backgroundColor":"surface","layout":{"type":"flex","orientation":"vertical","flexWrap":"nowrap"}} -->
		<div class="wp-block-group lumintra-process-card has-surface-background-color has-background">
			<!-- wp:paragraph {"lock":{"move":true,"remove":true},"textColor":"primary","fontSize":"small"} -->
			<p class="has-primary-color has-text-color has-small-font-size"><?php echo esc_html_x( 'Step 03', 'Process step label', 'lumintra-starter-theme' ); ?></p>
			<!-- /wp:paragraph -->

			<!-- wp:image {"sizeSlug":"full","linkDestination":"none","lock":{"move":true,"remove":true},"className":"lumintra-process-icon"} -->
			<figure class="wp-block-image size-full lumintra-process-icon"><img src="<?php echo esc_url( get_theme_file_uri( '/assets/images/process-design-development.svg' ) ); ?>" alt="<?php echo esc_attr_x( 'Website layout and code symbols', 'Development process icon alternative text', 'lumintra-starter-theme' ); ?>"/></figure>
			<!-- /wp:image -->

			<!-- wp:heading {"level":3,"lock":{"move":true,"remove":true},"fontSize":"h4"} -->
			<h3 class="wp-block-heading has-h-4-font-size"><?php echo esc_html_x( 'Development', 'Process step title', 'lumintra-starter-theme' ); ?></h3>
			<!-- /wp:heading -->

			<!-- wp:paragraph {"lock":{"move":true,"remove":true},"textColor":"muted","fontSize":"small"} -->
			<p class="has-muted-color has-text-color has-small-font-size"><?php echo esc_html_x( 'We shape the visual direction, build each page, and refine the experience through focused feedback rounds.', 'Design and development process description', 'lumintra-starter-theme' ); ?></p>
			<!-- /wp:paragraph -->
		</div>
		<!-- /wp:group -->

		<!-- wp:group {"lock":{"move":true,"remove":true},"className":"lumintra-process-card","backgroundColor":"surface","layout":{"type":"flex","orientation":"vertical","flexWrap":"nowrap"}} -->
		<div class="wp-block-group lumintra-process-card has-surface-background-color has-background">
			<!-- wp:paragraph {"lock":{"move":true,"remove":true},"textColor":"primary","fontSize":"small"} -->
			<p class="has-primary-color has-text-color has-small-font-size"><?php echo esc_html_x( 'Step 04', 'Process step label', 'lumintra-starter-theme' ); ?></p>
			<!-- /wp:paragraph -->

			<!-- wp:image {"sizeSlug":"full","linkDestination":"none","lock":{"move":true,"remove":true},"className":"lumintra-process-icon"} -->
			<figure class="wp-block-image size-full lumintra-process-icon"><img src="<?php echo esc_url( get_theme_file_uri( '/assets/images/process-go-live.svg' ) ); ?>" alt="<?php echo esc_attr_x( 'Rocket launching', 'Go Live process icon alternative text', 'lumintra-starter-theme' ); ?>"/></figure>
			<!-- /wp:image -->

			<!-- wp:heading {"level":3,"lock":{"move":true,"remove":true},"fontSize":"h4"} -->
			<h3 class="wp-block-heading has-h-4-font-size"><?php echo esc_html_x( 'Go Live', 'Process step title', 'lumintra-starter-theme' ); ?></h3>
			<!-- /wp:heading -->

			<!-- wp:paragraph {"lock":{"move":true,"remove":true},"textColor":"muted","fontSize":"small"} -->
			<p class="has-muted-color has-text-color has-small-font-size"><?php echo esc_html_x( 'We complete final checks, publish your website, and hand over the tools and guidance your team needs.', 'Go Live process description', 'lumintra-starter-theme' ); ?></p>
			<!-- /wp:paragraph -->
		</div>
		<!-- /wp:group -->
	</div>
	<!-- /wp:group -->
</section>
<!-- /wp:group -->
