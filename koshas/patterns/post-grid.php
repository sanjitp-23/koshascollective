<?php
/**
 * Title: Post grid with pagination
 * Slug: koshas/post-grid
 * Categories: koshas
 */
?>
<!-- wp:group {"align":"full","className":"koshas-section","layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull koshas-section"><!-- wp:group {"align":"wide"} -->
<div class="wp-block-group alignwide"><!-- wp:query {"queryId":4,"query":{"perPage":9,"pages":0,"offset":0,"postType":"post","order":"desc","orderBy":"date","author":"","search":"","exclude":[],"sticky":"","inherit":true}} -->
<div class="wp-block-query"><!-- wp:post-template {"className":"koshas-grid","layout":{"type":"grid","columnCount":3}} -->
<!-- wp:post-featured-image {"isLink":true,"aspectRatio":"16/9","className":"koshas-thumb"} /-->

<!-- wp:post-terms {"term":"category","className":"koshas-eyebrow"} /-->

<!-- wp:post-title {"level":3,"isLink":true} /-->

<!-- wp:post-excerpt {"excerptLength":18} /-->

<!-- wp:group {"className":"koshas-meta","layout":{"type":"flex","flexWrap":"wrap"}} -->
<div class="wp-block-group koshas-meta"><!-- wp:post-author-name /-->

<!-- wp:post-date /--></div>
<!-- /wp:group -->
<!-- /wp:post-template -->

<!-- wp:query-pagination {"paginationArrow":"arrow","layout":{"type":"flex","justifyContent":"center"}} -->
<!-- wp:query-pagination-previous /-->

<!-- wp:query-pagination-numbers /-->

<!-- wp:query-pagination-next /-->
<!-- /wp:query-pagination -->

<!-- wp:query-no-results -->
<!-- wp:paragraph {"className":"koshas-lead"} -->
<p class="koshas-lead">Nothing to show here yet. Try another theme, or search for a different word.</p>
<!-- /wp:paragraph -->
<!-- /wp:query-no-results --></div>
<!-- /wp:query --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->
