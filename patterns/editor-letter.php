<?php
/**
 * Title: Letter from the editor
 * Slug: novelette/editor-letter
 * Categories: novelette, about
 * Keywords: about, founder, editor, letter
 * Viewport width: 1280
 * Description: Heading and pull quote on the left, a short letter with a drop cap on the right.
 *
 * @package Novelette
 */
?>
<!-- wp:group {"tagName":"section","anchor":"about","align":"wide","style":{"spacing":{"padding":{"top":"var:preset|spacing|60","bottom":"var:preset|spacing|60"}}},"layout":{"type":"constrained","contentSize":"1080px"}} -->
<section id="about" class="wp-block-group alignwide" style="padding-top:var(--wp--preset--spacing--60);padding-bottom:var(--wp--preset--spacing--60)"><!-- wp:columns {"align":"wide","style":{"spacing":{"blockGap":{"left":"var:preset|spacing|60"}}}} -->
<div class="wp-block-columns alignwide"><!-- wp:column {"width":"40%","style":{"spacing":{"blockGap":"var:preset|spacing|30"}}} -->
<div class="wp-block-column" style="flex-basis:40%"><!-- wp:paragraph {"className":"is-style-chip"} -->
<p class="is-style-chip"><?php esc_html_e( 'From the editor', 'novelette' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:heading -->
<h2 class="wp-block-heading"><?php echo wp_kses_post( __( 'Why we print <em>one story at a time</em>', 'novelette' ) ); ?></h2>
<!-- /wp:heading -->

<!-- wp:pullquote {"textAlign":"left","fontSize":"large"} -->
<figure class="wp-block-pullquote has-text-align-left has-large-font-size"><blockquote><p><?php esc_html_e( 'Make yourself comfortable. We saved you a seat.', 'novelette' ); ?></p></blockquote></figure>
<!-- /wp:pullquote --></div>
<!-- /wp:column -->

<!-- wp:column {"style":{"spacing":{"blockGap":"var:preset|spacing|30"}}} -->
<div class="wp-block-column"><!-- wp:group {"className":"novelette-story","layout":{"type":"default"}} -->
<div class="wp-block-group novelette-story"><!-- wp:paragraph -->
<p><?php esc_html_e( 'Everything around us competes for a few seconds of attention. Notifications, headlines, the next video. Somewhere in all that noise, the quiet pleasure of reading one good story from start to finish got lost.', 'novelette' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph -->
<p><?php esc_html_e( 'This place is our small answer: one story a week, chosen with care, with nothing else on the page. Stories by writers you know, and by writers you will be glad to have found early.', 'novelette' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:paragraph {"style":{"typography":{"fontStyle":"italic"}},"fontFamily":"serif","fontSize":"large"} -->
<p class="has-serif-font-family has-large-font-size" style="font-style:italic"><?php esc_html_e( '— Your name, editor', 'novelette' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:column --></div>
<!-- /wp:columns --></section>
<!-- /wp:group -->
