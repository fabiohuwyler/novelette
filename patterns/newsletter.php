<?php
/**
 * Title: Newsletter
 * Slug: novelette/newsletter
 * Categories: novelette, call-to-action
 * Keywords: newsletter, subscribe, email
 * Viewport width: 1280
 * Description: A box with a double rule, like a coupon from an old magazine, inviting readers to subscribe.
 *
 * @package Novelette
 */
?>
<!-- wp:group {"tagName":"section","anchor":"newsletter","align":"wide","style":{"spacing":{"padding":{"top":"var:preset|spacing|40","bottom":"var:preset|spacing|60"}}},"layout":{"type":"constrained","contentSize":"760px"}} -->
<section id="newsletter" class="wp-block-group alignwide" style="padding-top:var(--wp--preset--spacing--40);padding-bottom:var(--wp--preset--spacing--60)"><!-- wp:group {"style":{"border":{"width":"3px","style":"double","color":"var:preset|color|contrast"},"spacing":{"padding":{"top":"var:preset|spacing|50","bottom":"var:preset|spacing|50","left":"var:preset|spacing|40","right":"var:preset|spacing|40"},"blockGap":"var:preset|spacing|30"}},"backgroundColor":"white","layout":{"type":"constrained","contentSize":"520px"}} -->
<div class="wp-block-group has-border-color has-white-background-color has-background" style="border-color:var(--wp--preset--color--contrast);border-style:double;border-width:3px;padding-top:var(--wp--preset--spacing--50);padding-right:var(--wp--preset--spacing--40);padding-bottom:var(--wp--preset--spacing--50);padding-left:var(--wp--preset--spacing--40)"><!-- wp:paragraph {"align":"center","className":"is-style-label","textColor":"accent"} -->
<p class="has-text-align-center is-style-label has-accent-color has-text-color"><?php esc_html_e( 'The Thursday letter', 'novelette' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:heading {"textAlign":"center"} -->
<h2 class="wp-block-heading has-text-align-center"><?php echo wp_kses_post( __( 'Each new story, <em>delivered by hand</em>', 'novelette' ) ); ?></h2>
<!-- /wp:heading -->

<!-- wp:paragraph {"align":"center","textColor":"muted"} -->
<p class="has-text-align-center has-muted-color has-text-color"><?php esc_html_e( 'One email a week with the story and a few words about its author. Nothing else. Unsubscribe whenever you like.', 'novelette' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:buttons {"layout":{"type":"flex","justifyContent":"center"}} -->
<div class="wp-block-buttons"><!-- wp:button -->
<div class="wp-block-button"><a class="wp-block-button__link wp-element-button" href="#"><?php esc_html_e( 'Subscribe', 'novelette' ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
