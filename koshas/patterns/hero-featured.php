<?php
/**
 * Title: Homepage hero (image)
 * Slug: koshas/hero-featured
 * Categories: koshas
 */
?>
<?php $koshas_hero = esc_url( get_theme_file_uri( 'assets/images/banner.jpg' ) ); ?>
<!-- wp:cover {"url":"<?php echo $koshas_hero; ?>","dimRatio":0,"overlayColor":"navy","focalPoint":{"x":0.7,"y":0.6},"minHeight":420,"minHeightUnit":"px","align":"full","className":"koshas-hero","layout":{"type":"constrained"}} -->
<div class="wp-block-cover alignfull koshas-hero" style="min-height:420px"><img class="wp-block-cover__image-background" alt="" src="<?php echo $koshas_hero; ?>" style="object-position:70% 60%" data-object-fit="cover" data-object-position="70% 60%"/><span aria-hidden="true" class="wp-block-cover__background has-navy-background-color has-background-dim-0 has-background-dim"></span><div class="wp-block-cover__inner-container"><!-- wp:group {"align":"wide"} -->
<div class="wp-block-group alignwide"><!-- wp:group {"className":"koshas-hero-copy"} -->
<div class="wp-block-group koshas-hero-copy"><!-- wp:paragraph {"className":"koshas-eyebrow"} -->
<p class="koshas-eyebrow">Koshas Collective</p>
<!-- /wp:paragraph -->

<!-- wp:heading {"level":1,"fontSize":"display"} -->
<h1 class="wp-block-heading has-display-font-size">Wholeness alongside ambition</h1>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p>A space for thoughtful perspectives on ambition, identity, leadership and the many dimensions of being human.</p>
<!-- /wp:paragraph -->

<!-- wp:buttons -->
<div class="wp-block-buttons"><!-- wp:button {"backgroundColor":"brass","textColor":"navy"} -->
<div class="wp-block-button"><a class="wp-block-button__link has-navy-color has-brass-background-color has-text-color has-background wp-element-button" href="/perspectives/">Explore perspectives</a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div></div>
<!-- /wp:cover -->
