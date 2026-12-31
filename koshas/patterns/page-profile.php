<?php
/**
 * Title: Professional profile page
 * Slug: koshas/page-profile
 * Description: One person: portrait, role, biography, expertise and their articles.
 * Categories: koshas-pages
 * Block Types: core/post-content
 * Post Types: page
 */
?>
<!-- wp:group {"align":"full","className":"koshas-section","layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull koshas-section"><!-- wp:group {"align":"wide"} -->
<div class="wp-block-group alignwide"><!-- wp:group {"className":"koshas-founder"} -->
<div class="wp-block-group koshas-founder"><!-- wp:image {"sizeSlug":"large","linkDestination":"none","className":"koshas-portrait"} -->
<figure class="wp-block-image size-large koshas-portrait"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/founder-placeholder.jpg' ) ); ?>" alt=""/></figure>
<!-- /wp:image -->

<!-- wp:group {"className":"koshas-col"} -->
<div class="wp-block-group koshas-col"><!-- wp:paragraph {"className":"koshas-eyebrow"} -->
<p class="koshas-eyebrow">Role or title</p>
<!-- /wp:paragraph -->

<!-- wp:heading {"level":2,"fontSize":"x-large"} -->
<h2 class="wp-block-heading has-x-large-font-size">Full name</h2>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"koshas-lead"} -->
<p class="koshas-lead">Placeholder: one sentence that introduces this person.</p>
<!-- /wp:paragraph -->

<!-- wp:paragraph -->
<p>Placeholder: professional background and areas of interest.</p>
<!-- /wp:paragraph -->

<!-- wp:list {"className":"koshas-facts"} -->
<ul class="wp-block-list koshas-facts"><!-- wp:list-item -->
<li><strong>Expertise:</strong> placeholder</li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li><strong>Credentials:</strong> placeholder</li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li><strong>Professional links:</strong> placeholder</li>
<!-- /wp:list-item --></ul>
<!-- /wp:list --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->

<!-- wp:group {"align":"full","className":"koshas-section","layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull koshas-section"><!-- wp:group {"align":"wide"} -->
<div class="wp-block-group alignwide"><!-- wp:heading {"level":2,"fontSize":"x-large"} -->
<h2 class="wp-block-heading has-x-large-font-size">Areas of expertise</h2>
<!-- /wp:heading -->

<!-- wp:group {"className":"koshas-trio"} -->
<div class="wp-block-group koshas-trio"><!-- wp:group {"className":"koshas-valuecard"} -->
<div class="wp-block-group koshas-valuecard"><!-- wp:heading {"level":3,"fontSize":"large"} -->
<h3 class="wp-block-heading has-large-font-size">First area</h3>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p>Placeholder: one sentence.</p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"koshas-valuecard"} -->
<div class="wp-block-group koshas-valuecard"><!-- wp:heading {"level":3,"fontSize":"large"} -->
<h3 class="wp-block-heading has-large-font-size">Second area</h3>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p>Placeholder: one sentence.</p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"koshas-valuecard"} -->
<div class="wp-block-group koshas-valuecard"><!-- wp:heading {"level":3,"fontSize":"large"} -->
<h3 class="wp-block-heading has-large-font-size">Third area</h3>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p>Placeholder: one sentence.</p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->

<!-- wp:group {"align":"full","className":"koshas-section","layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull koshas-section"><!-- wp:group {"align":"wide"} -->
<div class="wp-block-group alignwide"><!-- wp:heading {"level":2,"fontSize":"x-large"} -->
<h2 class="wp-block-heading has-x-large-font-size">Articles</h2>
<!-- /wp:heading -->

<!-- wp:query {"queryId":31,"query":{"perPage":3,"pages":0,"offset":0,"postType":"post","order":"desc","orderBy":"date","author":"","search":"","exclude":[],"sticky":"","inherit":false}} -->
<div class="wp-block-query"><!-- wp:post-template {"className":"koshas-grid","layout":{"type":"grid","columnCount":3}} -->
<!-- wp:post-featured-image {"isLink":true,"aspectRatio":"16/9","className":"koshas-thumb"} /-->

<!-- wp:post-terms {"term":"category","className":"koshas-eyebrow"} /-->

<!-- wp:post-title {"level":3,"isLink":true} /-->
<!-- /wp:post-template --></div>
<!-- /wp:query --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->

<!-- wp:group {"align":"full","className":"koshas-cta","layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull koshas-cta"><!-- wp:group {"align":"wide","className":"koshas-cta-inner"} -->
<div class="wp-block-group alignwide koshas-cta-inner"><!-- wp:heading {"level":2,"fontSize":"x-large"} -->
<h2 class="wp-block-heading has-x-large-font-size">Get in touch</h2>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p>To speak with this person, please send a message.</p>
<!-- /wp:paragraph -->

<!-- wp:buttons -->
<div class="wp-block-buttons"><!-- wp:button {"backgroundColor":"brass","textColor":"navy"} -->
<div class="wp-block-button"><a class="wp-block-button__link has-navy-color has-brass-background-color has-text-color has-background wp-element-button" href="/connect/">Get in touch</a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->
