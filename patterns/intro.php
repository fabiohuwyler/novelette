<?php
/**
 * Title: Intro statement
 * Slug: novelette/intro
 * Categories: novelette, text
 * Keywords: intro, statement, about
 * Viewport width: 1280
 * Description: A large serif sentence between double rules that says what the site is.
 *
 * @package Novelette
 */
?>
<!-- wp:group {"align":"wide","className":"novelette-double-rule novelette-double-rule-bottom","style":{"spacing":{"padding":{"top":"var:preset|spacing|50","bottom":"var:preset|spacing|50"},"blockGap":"var:preset|spacing|30"}},"layout":{"type":"constrained","contentSize":"900px"}} -->
<div class="wp-block-group alignwide novelette-double-rule novelette-double-rule-bottom" style="padding-top:var(--wp--preset--spacing--50);padding-bottom:var(--wp--preset--spacing--50)"><!-- wp:paragraph {"align":"center","style":{"typography":{"lineHeight":"1.25","letterSpacing":"-0.015em"}},"fontSize":"x-large","fontFamily":"serif"} -->
<p class="has-text-align-center has-serif-font-family has-x-large-font-size" style="letter-spacing:-0.015em;line-height:1.25"><?php echo wp_kses_post( __( 'One short story every Thursday. <em>Ten to twenty minutes,</em> chosen with care, with nothing else on the page.', 'novelette' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->
