<?php
/**
 * Title: Hero: this week's story
 * Slug: novelette/hero
 * Categories: novelette, banner, featured
 * Keywords: hero, intro, featured, latest
 * Viewport width: 1280
 * Description: The newest story as a large feature: tall framed artwork with an offset shadow, a huge serif title, excerpt and a "begin reading" link.
 *
 * @package Novelette
 */
?>
<!-- wp:group {"align":"wide","style":{"spacing":{"padding":{"top":"var:preset|spacing|50","bottom":"var:preset|spacing|50"}}},"layout":{"type":"constrained","contentSize":"1180px"}} -->
<div class="wp-block-group alignwide" style="padding-top:var(--wp--preset--spacing--50);padding-bottom:var(--wp--preset--spacing--50)"><!-- wp:query {"queryId":31,"query":{"perPage":1,"pages":0,"offset":0,"postType":"post","order":"desc","orderBy":"date","author":"","search":"","exclude":[],"sticky":"","inherit":false},"align":"wide","className":"novelette-feature"} -->
<div class="wp-block-query alignwide novelette-feature"><!-- wp:post-template -->
<!-- wp:columns {"verticalAlignment":"center","style":{"spacing":{"blockGap":{"left":"var:preset|spacing|60"}}}} -->
<div class="wp-block-columns are-vertically-aligned-center"><!-- wp:column {"verticalAlignment":"center","width":"42%"} -->
<div class="wp-block-column is-vertically-aligned-center" style="flex-basis:42%"><!-- wp:post-featured-image {"isLink":true,"aspectRatio":"4/5","scale":"cover"} /--></div>
<!-- /wp:column -->

<!-- wp:column {"verticalAlignment":"center","style":{"spacing":{"blockGap":"var:preset|spacing|30"}}} -->
<div class="wp-block-column is-vertically-aligned-center"><!-- wp:group {"className":"novelette-meta","layout":{"type":"flex","flexWrap":"wrap"}} -->
<div class="wp-block-group novelette-meta"><!-- wp:paragraph {"className":"is-style-chip"} -->
<p class="is-style-chip"><?php esc_html_e( 'This week', 'novelette' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"metadata":{"bindings":{"content":{"source":"novelette/story-number"}}},"className":"is-style-label","textColor":"accent"} -->
<p class="is-style-label has-accent-color has-text-color"></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:post-title {"level":1,"isLink":true} /-->

<!-- wp:post-excerpt {"excerptLength":40} /-->

<!-- wp:group {"className":"novelette-meta","style":{"spacing":{"padding":{"top":"var:preset|spacing|20","bottom":"var:preset|spacing|20"}},"border":{"top":{"color":"var:preset|color|contrast","width":"1px","style":"solid"},"bottom":{"color":"var:preset|color|contrast","width":"1px","style":"solid"}}},"layout":{"type":"flex","flexWrap":"wrap"}} -->
<div class="wp-block-group novelette-meta" style="border-top-color:var(--wp--preset--color--contrast);border-top-style:solid;border-top-width:1px;border-bottom-color:var(--wp--preset--color--contrast);border-bottom-style:solid;border-bottom-width:1px;padding-top:var(--wp--preset--spacing--20);padding-bottom:var(--wp--preset--spacing--20)"><!-- wp:post-author-name {"isLink":true} /-->

<!-- wp:paragraph {"metadata":{"bindings":{"content":{"source":"novelette/reading-time"}}},"className":"is-style-label","textColor":"muted"} -->
<p class="is-style-label has-muted-color has-text-color"></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:read-more {"content":"<?php echo esc_attr__( 'Begin reading', 'novelette' ); ?>"} /--></div>
<!-- /wp:column --></div>
<!-- /wp:columns -->
<!-- /wp:post-template -->

<!-- wp:query-no-results -->
<!-- wp:heading {"level":1,"fontSize":"display"} -->
<h1 class="wp-block-heading has-display-font-size"><?php esc_html_e( 'One story a week, to read in one sitting.', 'novelette' ); ?></h1>
<!-- /wp:heading -->
<!-- /wp:query-no-results --></div>
<!-- /wp:query --></div>
<!-- /wp:group -->
