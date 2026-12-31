<?php
/**
 * Title: Latest insights mosaic
 * Slug: koshas/latest-insights
 * Categories: koshas
 */
?>
<!-- wp:group {"align":"full","className":"koshas-section","layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull koshas-section"><!-- wp:group {"align":"wide"} -->
<div class="wp-block-group alignwide"><!-- wp:group {"className":"koshas-sechead","layout":{"type":"flex","flexWrap":"wrap","justifyContent":"space-between","verticalAlignment":"bottom"}} -->
<div class="wp-block-group koshas-sechead"><!-- wp:group -->
<div class="wp-block-group"><!-- wp:heading {"fontSize":"x-large"} -->
<h2 class="wp-block-heading has-x-large-font-size">Latest perspectives</h2>
<!-- /wp:heading --></div>
<!-- /wp:group -->

<!-- wp:paragraph {"className":"koshas-viewall"} -->
<p class="koshas-viewall"><a href="/perspectives/">View all articles →</a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:query {"queryId":2,"query":{"perPage":6,"pages":0,"offset":0,"postType":"post","order":"desc","orderBy":"date","author":"","search":"","exclude":[],"sticky":"","inherit":false}} -->
<div class="wp-block-query"><!-- wp:post-template {"className":"koshas-grid koshas-latest","layout":{"type":"grid","columnCount":3}} -->
<!-- wp:post-featured-image {"isLink":true,"aspectRatio":"16/9","className":"koshas-thumb"} /-->

<!-- wp:post-terms {"term":"category","className":"koshas-eyebrow"} /-->

<!-- wp:post-title {"level":3,"isLink":true} /-->

<!-- wp:post-excerpt {"excerptLength":18} /-->

<!-- wp:group {"className":"koshas-meta","layout":{"type":"flex","flexWrap":"wrap"}} -->
<div class="wp-block-group koshas-meta"><!-- wp:post-author-name /-->

<!-- wp:shortcode -->
[koshas_readtime]
<!-- /wp:shortcode --></div>
<!-- /wp:group -->
<!-- /wp:post-template --></div>
<!-- /wp:query --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->
