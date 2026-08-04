<?php
/**
 * Title: FAQ Accordion
 * Slug: lumintra-starter-theme/faq-accordion
 * Categories: text
 * Keywords: faq, accordion, questions, details
 * Description: A frequently asked questions section with four mutually exclusive disclosure items.
 * Viewport Width: 960
 * Inserter: true
 *
 * @package Lumintra_Starter_Theme
 */
?>

<!-- wp:group {"tagName":"section","metadata":{"name":"FAQ Accordion"},"align":"wide","lock":{"move":true,"remove":true},"style":{"spacing":{"padding":{"top":"var:preset|spacing|70","bottom":"var:preset|spacing|70"}}},"layout":{"type":"constrained"}} -->
<section class="wp-block-group alignwide" style="padding-top:var(--wp--preset--spacing--70);padding-bottom:var(--wp--preset--spacing--70)">
	
	<!-- wp:group -->
	<div class="wp-block-group">

		<!-- wp:heading {"textAlign":"center","fontSize":"h2"} -->
		<h2 class="wp-block-heading has-text-align-center has-h-2-font-size">
			<?php echo esc_html_x(
				'Frequently asked questions',
				'FAQ accordion heading',
				'lumintra-starter-theme'
			); ?>
		</h2>
		<!-- /wp:heading -->

		<!-- wp:details {"name":"lumintra-faq","style":{"border":{"bottom":{"color":"var:preset|color|border","width":"1px"}},"spacing":{"padding":{"top":"var:preset|spacing|40","bottom":"var:preset|spacing|40"}}}} -->
		<details class="wp-block-details" name="lumintra-faq" style="border-bottom-color:var(--wp--preset--color--border);border-bottom-width:1px;padding-top:var(--wp--preset--spacing--40);padding-bottom:var(--wp--preset--spacing--40)"><summary><?php echo esc_html_x( 'How long does a typical website project take?', 'FAQ question', 'lumintra-starter-theme' ); ?></summary>
			<!-- wp:paragraph {"textColor":"muted"} -->
			<p class="has-muted-color has-text-color">
				<?php echo esc_html_x( 
					'Most small business websites launch within six to ten weeks, depending on the scope, content readiness, and feedback schedule.', 
					'FAQ answer', 
					'lumintra-starter-theme'
				); ?>
			</p>
			<!-- /wp:paragraph -->
		</details>
		<!-- /wp:details -->

		<!-- wp:details {"name":"lumintra-faq","style":{"border":{"bottom":{"color":"var:preset|color|border","width":"1px"}},"spacing":{"padding":{"top":"var:preset|spacing|40","bottom":"var:preset|spacing|40"}}}} -->
		<details class="wp-block-details" name="lumintra-faq" style="border-bottom-color:var(--wp--preset--color--border);border-bottom-width:1px;padding-top:var(--wp--preset--spacing--40);padding-bottom:var(--wp--preset--spacing--40)"><summary><?php echo esc_html_x( 'Can I update the website myself after launch?', 'FAQ question', 'lumintra-starter-theme' ); ?></summary>
			<!-- wp:paragraph {"textColor":"muted"} -->
			<p class="has-muted-color has-text-color">
				<?php echo esc_html_x( 
					'Yes. The site is built with native WordPress blocks so your team can update text, images, links, and common page sections.', 
					'FAQ answer', 
					'lumintra-starter-theme'
				); ?>
				</p>
			<!-- /wp:paragraph -->
		</details>
		<!-- /wp:details -->

		<!-- wp:details {"name":"lumintra-faq","style":{"border":{"bottom":{"color":"var:preset|color|border","width":"1px"}},"spacing":{"padding":{"top":"var:preset|spacing|40","bottom":"var:preset|spacing|40"}}}} -->
		<details class="wp-block-details" name="lumintra-faq" style="border-bottom-color:var(--wp--preset--color--border);border-bottom-width:1px;padding-top:var(--wp--preset--spacing--40);padding-bottom:var(--wp--preset--spacing--40)"><summary><?php echo esc_html_x( 'Will my website work well on phones and tablets?', 'FAQ question', 'lumintra-starter-theme' ); ?></summary>
			<!-- wp:paragraph {"textColor":"muted"} -->
			<p class="has-muted-color has-text-color">
				<?php echo esc_html_x( 
					'Yes. Every page is designed and tested to adapt across common desktop, tablet, and mobile screen sizes.', 
					'FAQ answer', 
					'lumintra-starter-theme'
				); ?>
			</p>
			<!-- /wp:paragraph -->
		</details>
		<!-- /wp:details -->

		<!-- wp:details {"name":"lumintra-faq","style":{"border":{"bottom":{"color":"var:preset|color|border","width":"1px"}},"spacing":{"padding":{"top":"var:preset|spacing|40","bottom":"var:preset|spacing|40"}}}} -->
		<details class="wp-block-details" name="lumintra-faq" style="border-bottom-color:var(--wp--preset--color--border);border-bottom-width:1px;padding-top:var(--wp--preset--spacing--40);padding-bottom:var(--wp--preset--spacing--40)"><summary><?php echo esc_html_x( 'What do you need from us before the project begins?', 'FAQ question', 'lumintra-starter-theme' ); ?></summary>
			<!-- wp:paragraph {"textColor":"muted"} -->
			<p class="has-muted-color has-text-color">
				<?php echo esc_html_x( 
					'We begin with your business goals, audience, brand materials, existing content, and one primary contact for decisions and feedback.', 
					'FAQ answer', 
					'lumintra-starter-theme' 
					); ?>
				</p>
			<!-- /wp:paragraph -->
		</details>
		<!-- /wp:details -->

	</div>
	<!-- /wp:group -->

</section>
<!-- /wp:group -->
