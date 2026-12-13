<?php
/**
 * Title: Story list (for templates)
 * Slug: novelette/template-story-list
 * Inserter: no
 * Description: Query Loop that follows the current page (blog, archive, search) and shows story cards.
 *
 * @package Novelette
 */

$novelette_card = require get_template_directory() . '/inc/story-card.php';
?>
<!-- wp:query {"queryId":21,"query":{"perPage":10,"pages":0,"offset":0,"postType":"post","order":"desc","orderBy":"date","author":"","search":"","exclude":[],"sticky":"","inherit":true},"align":"wide","layout":{"type":"constrained","contentSize":"1000px"}} -->
<div class="wp-block-query alignwide"><!-- wp:post-template {"style":{"spacing":{"blockGap":"1.5rem"}}} -->
<?php echo $novelette_card; // phpcs:ignore WordPress.Security.EscapeOutput ?>
<!-- /wp:post-template -->

<!-- wp:query-pagination {"paginationArrow":"arrow","style":{"spacing":{"margin":{"top":"var:preset|spacing|50"}}},"layout":{"type":"flex","justifyContent":"space-between"}} -->
<!-- wp:query-pagination-previous {"label":"<?php echo esc_attr__( 'Newer stories', 'novelette' ); ?>"} /-->
<!-- wp:query-pagination-numbers /-->
<!-- wp:query-pagination-next {"label":"<?php echo esc_attr__( 'Older stories', 'novelette' ); ?>"} /-->
<!-- /wp:query-pagination -->

<!-- wp:query-no-results -->
<!-- wp:paragraph -->
<p><?php esc_html_e( 'No stories here yet. Try a search instead.', 'novelette' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:search {"label":"<?php echo esc_attr__( 'Search', 'novelette' ); ?>","showLabel":false,"buttonText":"<?php echo esc_attr__( 'Search', 'novelette' ); ?>"} /-->
<!-- /wp:query-no-results --></div>
<!-- /wp:query -->
