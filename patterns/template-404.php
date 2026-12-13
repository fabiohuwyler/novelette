<?php
/**
 * Title: 404 content
 * Slug: novelette/template-404
 * Inserter: no
 *
 * @package Novelette
 */
?>
<!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|30"}},"layout":{"type":"constrained","contentSize":"620px"}} -->
<div class="wp-block-group"><!-- wp:paragraph {"align":"center","className":"novelette-number","style":{"typography":{"fontSize":"clamp(6rem, 20vw, 11rem)"}}} -->
<p class="has-text-align-center novelette-number" style="font-size:clamp(6rem, 20vw, 11rem)">404</p>
<!-- /wp:paragraph -->

<!-- wp:heading {"textAlign":"center","level":1,"fontSize":"x-large"} -->
<h1 class="wp-block-heading has-text-align-center has-x-large-font-size"><?php echo wp_kses_post( __( 'This page is <em>missing from the binding.</em>', 'novelette' ) ); ?></h1>
<!-- /wp:heading -->

<!-- wp:paragraph {"align":"center","textColor":"muted"} -->
<p class="has-text-align-center has-muted-color has-text-color"><?php esc_html_e( 'The story you were looking for is not here. Maybe a search finds it.', 'novelette' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:search {"label":"<?php echo esc_attr__( 'Search', 'novelette' ); ?>","showLabel":false,"buttonText":"<?php echo esc_attr__( 'Search', 'novelette' ); ?>"} /--></div>
<!-- /wp:group -->
