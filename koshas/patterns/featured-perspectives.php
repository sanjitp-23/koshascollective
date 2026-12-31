<?php
/**
 * Title: Featured article
 * Slug: koshas/featured-perspectives
 * Categories: koshas
 */
?>
<!-- wp:group {"align":"full","className":"koshas-section","layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull koshas-section"><!-- wp:group {"align":"wide"} -->
<div class="wp-block-group alignwide"><!-- wp:heading {"level":2,"fontSize":"x-large"} -->
<h2 class="wp-block-heading has-x-large-font-size">Featured perspective</h2>
<!-- /wp:heading -->

<!-- wp:query {"queryId":1,"query":{"perPage":1,"pages":0,"offset":0,"postType":"post","order":"desc","orderBy":"date","author":"","search":"","exclude":[],"sticky":"","inherit":false}} -->
<div class="wp-block-query"><!-- wp:post-template {"className":"koshas-featured"} -->
<!-- wp:post-featured-image {"isLink":true,"aspectRatio":"16/9","className":"koshas-thumb"} /-->

<!-- wp:post-terms {"term":"category","className":"koshas-eyebrow"} /-->

<!-- wp:post-title {"level":3,"isLink":true,"fontSize":"x-large"} /-->

<!-- wp:post-excerpt {"excerptLength":40} /-->

<!-- wp:read-more {"content":"Read the article"} /-->
<!-- /wp:post-template --></div>
<!-- /wp:query --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->
