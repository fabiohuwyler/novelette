<?php
/**
 * Title: Contents: recent stories
 * Slug: novelette/latest-stories
 * Categories: novelette, query
 * Keywords: posts, stories, query, latest, contents
 * Viewport width: 1280
 * Description: A table of contents with the recent stories (skipping this week's), each with a big italic number, author, reading time and a small thumbnail.
 *
 * @package Novelette
 */

$novelette_card = require get_template_directory() . '/inc/story-card.php';
$novelette_blog = get_option( 'page_for_posts' ) ? get_permalink( get_option( 'page_for_posts' ) ) : home_url( '/?post_type=post' );
?>
<!-- wp:group {"tagName":"section","anchor":"latest","align":"wide","style":{"spacing":{"padding":{"top":"var:preset|spacing|60","bottom":"var:preset|spacing|50"},"blockGap":"var:preset|spacing|40"}},"layout":{"type":"constrained","contentSize":"980px"}} -->
<section id="latest" class="wp-block-group alignwide" style="padding-top:var(--wp--preset--spacing--60);padding-bottom:var(--wp--preset--spacing--50)"><!-- wp:group {"layout":{"type":"flex","flexWrap":"wrap","justifyContent":"space-between","verticalAlignment":"bottom"}} -->
<div class="wp-block-group"><!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|20"}},"layout":{"type":"flex","orientation":"vertical"}} -->
<div class="wp-block-group"><!-- wp:paragraph {"className":"is-style-chip"} -->
<p class="is-style-chip"><?php esc_html_e( 'Contents', 'novelette' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:heading -->
<h2 class="wp-block-heading"><?php echo wp_kses_post( __( 'Previously, <em>in these pages</em>', 'novelette' ) ); ?></h2>
<!-- /wp:heading --></div>
<!-- /wp:group -->

<!-- wp:paragraph {"className":"novelette-arrow"} -->
<p class="novelette-arrow"><a href="<?php echo esc_url( $novelette_blog ); ?>"><?php esc_html_e( 'The full archive', 'novelette' ); ?></a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:query {"queryId":11,"query":{"perPage":4,"pages":0,"offset":1,"postType":"post","order":"desc","orderBy":"date","author":"","search":"","exclude":[],"sticky":"","inherit":false}} -->
<div class="wp-block-query"><!-- wp:post-template -->
<?php echo $novelette_card; // phpcs:ignore WordPress.Security.EscapeOutput ?>
<!-- /wp:post-template -->

<!-- wp:query-no-results -->
<!-- wp:paragraph {"fontFamily":"serif"} -->
<p class="has-serif-font-family"><em><?php esc_html_e( 'More stories are on their way.', 'novelette' ); ?></em></p>
<!-- /wp:paragraph -->
<!-- /wp:query-no-results --></div>
<!-- /wp:query --></section>
<!-- /wp:group -->
