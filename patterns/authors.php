<?php
/**
 * Title: Our authors
 * Slug: novelette/authors
 * Categories: novelette, team
 * Keywords: authors, writers, team, contributors
 * Viewport width: 1280
 * Description: A grid of round portraits with names in serif and story titles in italics.
 *
 * @package Novelette
 */

$novelette_img    = get_template_directory_uri() . '/assets/images/';
$novelette_people = array(
	array( 'a', __( 'Mara Lindqvist', 'novelette' ), __( 'The Night Ferry, Salt', 'novelette' ) ),
	array( 'b', __( 'Jonas Erni', 'novelette' ), __( 'A Key Under the Mat', 'novelette' ) ),
	array( 'c', __( 'Ada Moreau', 'novelette' ), __( 'Lantern Street, Second Winter', 'novelette' ) ),
	array( 'd', __( 'Tomás Reyes', 'novelette' ), __( 'Paper Boats', 'novelette' ) ),
);
?>
<!-- wp:group {"tagName":"section","align":"wide","className":"novelette-double-rule","style":{"spacing":{"padding":{"top":"var:preset|spacing|50","bottom":"var:preset|spacing|60"},"blockGap":"var:preset|spacing|50"}},"layout":{"type":"constrained","contentSize":"1180px"}} -->
<section class="wp-block-group alignwide novelette-double-rule" style="padding-top:var(--wp--preset--spacing--50);padding-bottom:var(--wp--preset--spacing--60)"><!-- wp:group {"align":"wide","layout":{"type":"flex","flexWrap":"wrap","justifyContent":"space-between","verticalAlignment":"bottom"}} -->
<div class="wp-block-group alignwide"><!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|20"}},"layout":{"type":"flex","orientation":"vertical"}} -->
<div class="wp-block-group"><!-- wp:paragraph {"className":"is-style-chip"} -->
<p class="is-style-chip"><?php esc_html_e( 'Contributors', 'novelette' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:heading -->
<h2 class="wp-block-heading"><?php echo wp_kses_post( __( 'The people <em>behind the stories</em>', 'novelette' ) ); ?></h2>
<!-- /wp:heading --></div>
<!-- /wp:group -->

<!-- wp:paragraph {"className":"novelette-arrow"} -->
<p class="novelette-arrow"><a href="#"><?php esc_html_e( 'All contributors', 'novelette' ); ?></a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:columns {"align":"wide","style":{"spacing":{"blockGap":{"left":"var:preset|spacing|40"}}}} -->
<div class="wp-block-columns alignwide">
<?php foreach ( $novelette_people as $novelette_person ) : ?>
<!-- wp:column {"className":"novelette-author-card","style":{"spacing":{"blockGap":"0.35rem"}}} -->
<div class="wp-block-column novelette-author-card"><!-- wp:image {"sizeSlug":"full","linkDestination":"none","className":"novelette-portrait"} -->
<figure class="wp-block-image size-full novelette-portrait"><img src="<?php echo esc_url( $novelette_img . 'author-' . $novelette_person[0] . '.svg' ); ?>" alt=""/></figure>
<!-- /wp:image -->

<!-- wp:heading {"textAlign":"center","level":3,"fontSize":"large"} -->
<h3 class="wp-block-heading has-text-align-center has-large-font-size"><?php echo esc_html( $novelette_person[1] ); ?></h3>
<!-- /wp:heading -->

<!-- wp:paragraph {"align":"center","style":{"typography":{"fontStyle":"italic"}},"textColor":"muted","fontSize":"small","fontFamily":"serif"} -->
<p class="has-text-align-center has-muted-color has-text-color has-serif-font-family has-small-font-size" style="font-style:italic"><?php echo esc_html( $novelette_person[2] ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:column -->
<?php endforeach; ?>
</div>
<!-- /wp:columns --></section>
<!-- /wp:group -->
