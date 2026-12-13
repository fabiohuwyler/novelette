<?php
/**
 * Title: How it works
 * Slug: novelette/how-it-works
 * Categories: novelette, featured
 * Keywords: features, steps, benefits
 * Viewport width: 1280
 * Description: A heading beside three numbered notes, each under a rule with an italic roman numeral.
 *
 * @package Novelette
 */

$novelette_steps = array(
	array( 'i.', __( 'Every Thursday', 'novelette' ), __( 'No endless feed, no choosing. One story arrives, and it is worth your time.', 'novelette' ) ),
	array( 'ii.', __( 'Ten to twenty minutes', 'novelette' ), __( 'Long enough to get lost in, short enough for a coffee break or a ride across town.', 'novelette' ) ),
	array( 'iii.', __( 'Kept for later', 'novelette' ), __( 'Every story stays in the archive, ready for the day you want to read it again.', 'novelette' ) ),
);
?>
<!-- wp:group {"tagName":"section","anchor":"how-it-works","align":"wide","style":{"spacing":{"padding":{"top":"var:preset|spacing|60","bottom":"var:preset|spacing|60"}}},"layout":{"type":"constrained","contentSize":"1180px"}} -->
<section id="how-it-works" class="wp-block-group alignwide" style="padding-top:var(--wp--preset--spacing--60);padding-bottom:var(--wp--preset--spacing--60)"><!-- wp:columns {"align":"wide","style":{"spacing":{"blockGap":{"left":"var:preset|spacing|50"}}}} -->
<div class="wp-block-columns alignwide"><!-- wp:column {"width":"34%","style":{"spacing":{"blockGap":"var:preset|spacing|20"}}} -->
<div class="wp-block-column" style="flex-basis:34%"><!-- wp:paragraph {"className":"is-style-chip"} -->
<p class="is-style-chip"><?php esc_html_e( 'How it works', 'novelette' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:heading -->
<h2 class="wp-block-heading"><?php echo wp_kses_post( __( 'Trade ten minutes of scrolling for <em>one good story.</em>', 'novelette' ) ); ?></h2>
<!-- /wp:heading --></div>
<!-- /wp:column -->

<!-- wp:column -->
<div class="wp-block-column"><!-- wp:columns {"style":{"spacing":{"blockGap":{"left":"var:preset|spacing|30"}}}} -->
<div class="wp-block-columns">
<?php foreach ( $novelette_steps as $novelette_step ) : ?>
<!-- wp:column {"style":{"spacing":{"padding":{"top":"var:preset|spacing|20"},"blockGap":"0.6rem"},"border":{"top":{"color":"var:preset|color|contrast","width":"1px","style":"solid"}}}} -->
<div class="wp-block-column" style="border-top-color:var(--wp--preset--color--contrast);border-top-style:solid;border-top-width:1px;padding-top:var(--wp--preset--spacing--20)"><!-- wp:paragraph {"className":"novelette-step-number"} -->
<p class="novelette-step-number"><?php echo esc_html( $novelette_step[0] ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:heading {"level":3,"style":{"typography":{"fontSize":"1.35rem"}}} -->
<h3 class="wp-block-heading" style="font-size:1.35rem"><?php echo esc_html( $novelette_step[1] ); ?></h3>
<!-- /wp:heading -->

<!-- wp:paragraph {"textColor":"muted","fontSize":"small"} -->
<p class="has-muted-color has-text-color has-small-font-size"><?php echo esc_html( $novelette_step[2] ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:column -->
<?php endforeach; ?>
</div>
<!-- /wp:columns --></div>
<!-- /wp:column --></div>
<!-- /wp:columns --></section>
<!-- /wp:group -->
