<?php
/**
 * Shared "contents row" markup used inside Query Loop patterns:
 * big italic number, title and excerpt, then a small thumbnail.
 *
 * @package Novelette
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

return '<!-- wp:group {"className":"is-style-story-card","layout":{"type":"default"}} -->
<div class="wp-block-group is-style-story-card"><!-- wp:paragraph {"metadata":{"bindings":{"content":{"source":"novelette/story-number","args":{"format":"plain"}}}},"className":"novelette-number"} -->
<p class="novelette-number"></p>
<!-- /wp:paragraph -->

<!-- wp:group {"style":{"spacing":{"blockGap":"0.75rem"}},"layout":{"type":"flex","orientation":"vertical","justifyContent":"stretch"}} -->
<div class="wp-block-group"><!-- wp:group {"className":"novelette-meta","layout":{"type":"flex","flexWrap":"wrap"}} -->
<div class="wp-block-group novelette-meta"><!-- wp:post-author-name {"isLink":true} /-->

<!-- wp:paragraph {"metadata":{"bindings":{"content":{"source":"novelette/reading-time"}}},"className":"is-style-label","textColor":"muted"} -->
<p class="is-style-label has-muted-color has-text-color"></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:post-title {"level":3,"isLink":true} /-->

<!-- wp:post-excerpt {"excerptLength":36} /--></div>
<!-- /wp:group -->

<!-- wp:post-featured-image {"isLink":false,"aspectRatio":"1","scale":"cover"} /--></div>
<!-- /wp:group -->';
