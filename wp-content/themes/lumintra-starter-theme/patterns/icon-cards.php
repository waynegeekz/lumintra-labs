<?php
/**
 * Title: Icon Cards
 * Slug: lumintra-starter-theme/icon-cards
 * Categories: featured, text
 * Keywords: cards, icons, features, services
 * Description: Four responsive, movable cards with replaceable icons and editable copy.
 * Viewport Width: 1440
 * Inserter: true
 *
 * @package Lumintra_Starter_Theme
 */
?>

<!-- wp:group {"tagName":"section","metadata":{"name":"Icon Cards"},"align":"full","className":"lumintra-icon-cards","backgroundColor":"surface","layout":{"type":"constrained"}} -->
<section class="wp-block-group alignfull lumintra-icon-cards has-surface-background-color has-background">
	<!-- wp:group {"align":"wide","className":"lumintra-icon-cards-grid","layout":{"type":"grid","columnCount":4,"minimumColumnWidth":null}} -->
	<div class="wp-block-group alignwide lumintra-icon-cards-grid">
		<!-- wp:group {"className":"lumintra-icon-card","backgroundColor":"background","layout":{"type":"flex","orientation":"vertical","flexWrap":"nowrap"}} -->
		<div class="wp-block-group lumintra-icon-card has-background-background-color has-background">
			<!-- wp:image {"sizeSlug":"full","linkDestination":"none","className":"lumintra-icon-card-image"} -->
			<figure class="wp-block-image size-full lumintra-icon-card-image"><img src="<?php echo esc_url( get_theme_file_uri( '/assets/images/process-consultation.svg' ) ); ?>" alt="<?php echo esc_attr_x( 'Conversation bubbles', 'Strategy card icon alternative text', 'lumintra-starter-theme' ); ?>"/></figure>
			<!-- /wp:image -->

			<!-- wp:heading {"level":3,"fontSize":"h4"} -->
			<h3 class="wp-block-heading has-h-4-font-size"><?php echo esc_html_x( 'Practical Strategy', 'Icon card heading', 'lumintra-starter-theme' ); ?></h3>
			<!-- /wp:heading -->

			<!-- wp:paragraph {"textColor":"muted","fontSize":"small"} -->
			<p class="has-muted-color has-text-color has-small-font-size"><?php echo esc_html_x( 'Every decision connects your website to a clear business goal and customer need.', 'Icon card description', 'lumintra-starter-theme' ); ?></p>
			<!-- /wp:paragraph -->
		</div>
		<!-- /wp:group -->

		<!-- wp:group {"className":"lumintra-icon-card","backgroundColor":"background","layout":{"type":"flex","orientation":"vertical","flexWrap":"nowrap"}} -->
		<div class="wp-block-group lumintra-icon-card has-background-background-color has-background">
			<!-- wp:image {"sizeSlug":"full","linkDestination":"none","className":"lumintra-icon-card-image"} -->
			<figure class="wp-block-image size-full lumintra-icon-card-image"><img src="<?php echo esc_url( get_theme_file_uri( '/assets/images/process-discovery.svg' ) ); ?>" alt="<?php echo esc_attr_x( 'Magnifying glass over a document', 'Research card icon alternative text', 'lumintra-starter-theme' ); ?>"/></figure>
			<!-- /wp:image -->

			<!-- wp:heading {"level":3,"fontSize":"h4"} -->
			<h3 class="wp-block-heading has-h-4-font-size"><?php echo esc_html_x( 'Focused Research', 'Icon card heading', 'lumintra-starter-theme' ); ?></h3>
			<!-- /wp:heading -->

			<!-- wp:paragraph {"textColor":"muted","fontSize":"small"} -->
			<p class="has-muted-color has-text-color has-small-font-size"><?php echo esc_html_x( 'Audience insights and content priorities shape a more useful customer experience.', 'Icon card description', 'lumintra-starter-theme' ); ?></p>
			<!-- /wp:paragraph -->
		</div>
		<!-- /wp:group -->

		<!-- wp:group {"className":"lumintra-icon-card","backgroundColor":"background","layout":{"type":"flex","orientation":"vertical","flexWrap":"nowrap"}} -->
		<div class="wp-block-group lumintra-icon-card has-background-background-color has-background">
			<!-- wp:image {"sizeSlug":"full","linkDestination":"none","className":"lumintra-icon-card-image"} -->
			<figure class="wp-block-image size-full lumintra-icon-card-image"><img src="<?php echo esc_url( get_theme_file_uri( '/assets/images/process-design-development.svg' ) ); ?>" alt="<?php echo esc_attr_x( 'Website layout and code symbols', 'Development card icon alternative text', 'lumintra-starter-theme' ); ?>"/></figure>
			<!-- /wp:image -->

			<!-- wp:heading {"level":3,"fontSize":"h4"} -->
			<h3 class="wp-block-heading has-h-4-font-size"><?php echo esc_html_x( 'Flexible Development', 'Icon card heading', 'lumintra-starter-theme' ); ?></h3>
			<!-- /wp:heading -->

			<!-- wp:paragraph {"textColor":"muted","fontSize":"small"} -->
			<p class="has-muted-color has-text-color has-small-font-size"><?php echo esc_html_x( 'Native WordPress blocks keep your website fast, adaptable, and straightforward to edit.', 'Icon card description', 'lumintra-starter-theme' ); ?></p>
			<!-- /wp:paragraph -->
		</div>
		<!-- /wp:group -->

		<!-- wp:group {"className":"lumintra-icon-card","backgroundColor":"background","layout":{"type":"flex","orientation":"vertical","flexWrap":"nowrap"}} -->
		<div class="wp-block-group lumintra-icon-card has-background-background-color has-background">
			<!-- wp:image {"sizeSlug":"full","linkDestination":"none","className":"lumintra-icon-card-image"} -->
			<figure class="wp-block-image size-full lumintra-icon-card-image"><img src="<?php echo esc_url( get_theme_file_uri( '/assets/images/process-go-live.svg' ) ); ?>" alt="<?php echo esc_attr_x( 'Rocket launching', 'Launch card icon alternative text', 'lumintra-starter-theme' ); ?>"/></figure>
			<!-- /wp:image -->

			<!-- wp:heading {"level":3,"fontSize":"h4"} -->
			<h3 class="wp-block-heading has-h-4-font-size"><?php echo esc_html_x( 'Reliable Launch', 'Icon card heading', 'lumintra-starter-theme' ); ?></h3>
			<!-- /wp:heading -->

			<!-- wp:paragraph {"textColor":"muted","fontSize":"small"} -->
			<p class="has-muted-color has-text-color has-small-font-size"><?php echo esc_html_x( 'Careful final checks and practical guidance help your team launch with confidence.', 'Icon card description', 'lumintra-starter-theme' ); ?></p>
			<!-- /wp:paragraph -->
		</div>
		<!-- /wp:group -->
	</div>
	<!-- /wp:group -->
</section>
<!-- /wp:group -->
