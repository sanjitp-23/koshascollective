<?php
/**
 * Koshas theme setup.
 */
require_once get_template_directory() . '/inc/starter.php';
require_once get_template_directory() . '/inc/authors.php';
require_once get_template_directory() . '/inc/seo.php';
require_once get_template_directory() . '/inc/settings.php';
require_once get_template_directory() . '/inc/themes.php';
require_once get_template_directory() . '/inc/guide.php';

add_action( 'after_setup_theme', function () {
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'editor-styles' );
	add_editor_style( array( 'assets/fonts/fonts.css', 'style.css' ) );
} );

// Underline, font, size, colour and justify as buttons in the editor. Visitors never load this file.
add_action( 'enqueue_block_editor_assets', function () {
	wp_enqueue_script( 'koshas-text-tools', get_theme_file_uri( 'assets/js/text-tools.js' ), array( 'wp-hooks', 'wp-element', 'wp-i18n', 'wp-components', 'wp-compose', 'wp-block-editor', 'wp-rich-text', 'wp-primitives' ), wp_get_theme()->get( 'Version' ), true );
} );

add_action( 'wp_enqueue_scripts', function () {
	$version = wp_get_theme()->get( 'Version' );
	wp_enqueue_style( 'koshas-fonts', get_template_directory_uri() . '/assets/fonts/fonts.css', array(), $version );
	wp_enqueue_style( 'koshas-style', get_stylesheet_uri(), array(), $version );
	if ( 'plain' === koshas_setting( 'header' ) ) {
		wp_add_inline_style( 'koshas-style', '.wp-site-blocks>header.wp-block-template-part{position:static}' );
	}
} );

// Fetch the main font early so headings do not flicker.
add_action( 'wp_head', function () {
	echo '<link rel="preload" href="' . esc_url( get_template_directory_uri() . '/assets/fonts/inter-latin.woff2' ) . '" as="font" type="font/woff2" crossorigin>' . "\n";
}, 0 );

// The logo is shown small: the browser gets the original picture, not a copy that WordPress has compressed again.
add_filter( 'wp_get_attachment_image_attributes', function ( $attr ) {
	if ( isset( $attr['class'] ) && 'custom-logo' === $attr['class'] ) {
		unset( $attr['srcset'], $attr['sizes'] );
	}
	return $attr;
} );

// Search finds articles only, not pages such as Connect or Privacy Policy.
add_action( 'pre_get_posts', function ( $query ) {
	if ( ! is_admin() && $query->is_main_query() && $query->is_search() ) {
		$query->set( 'post_type', 'post' );
	}
} );

add_action( 'init', function () {
	register_block_style( 'core/paragraph', array( 'name' => 'signature', 'label' => 'Signature' ) );
	register_block_style( 'core/heading', array( 'name' => 'signature', 'label' => 'Signature' ) );
	register_block_pattern_category( 'koshas', array( 'label' => __( 'Koshas', 'koshas' ) ) );
	register_block_pattern_category( 'koshas-pages', array( 'label' => __( 'Koshas full pages', 'koshas' ) ) );
} );

/**
 * The featured article: the newest one marked "Stick to the top of the blog", otherwise the newest article.
 */
function koshas_featured_id() {
	static $id = null;
	if ( null === $id ) {
		$args   = array( 'post_type' => 'post', 'post_status' => 'publish', 'numberposts' => 1, 'fields' => 'ids' );
		$sticky = array_filter( array_map( 'intval', (array) get_option( 'sticky_posts' ) ) );
		$found  = $sticky ? get_posts( $args + array( 'post__in' => $sticky ) ) : array();
		$found  = $found ? $found : get_posts( $args );
		$id     = $found ? (int) $found[0] : 0;
	}
	return $id;
}

/**
 * Article lists that choose their own articles, recognised by the class on the list:
 * koshas-featured (the one featured article), koshas-latest (newest, without the featured one),
 * koshas-related (same theme first, then the newest others), koshas-by-founder (written by the founder).
 */
add_filter( 'query_loop_block_query_vars', function ( $query, $block ) {
	$class = isset( $block->parsed_block['attrs']['className'] ) ? $block->parsed_block['attrs']['className'] : '';
	if ( false === strpos( $class, 'koshas-' ) ) {
		return $query;
	}
	if ( false !== strpos( $class, 'koshas-featured' ) && koshas_featured_id() ) {
		$query['post__in']            = array( koshas_featured_id() );
		$query['posts_per_page']      = 1;
		$query['ignore_sticky_posts'] = true;
	} elseif ( false !== strpos( $class, 'koshas-latest' ) && koshas_featured_id() ) {
		$query['post__not_in']        = array( koshas_featured_id() );
		$query['ignore_sticky_posts'] = true;
	} elseif ( false !== strpos( $class, 'koshas-related' ) && is_singular( 'post' ) ) {
		// Same theme first; if there are fewer than three, the newest other articles fill the row.
		$args  = array( 'numberposts' => 3, 'fields' => 'ids', 'exclude' => array( get_queried_object_id() ) );
		$found = get_posts( $args + array( 'category__in' => wp_get_post_categories( get_queried_object_id() ) ) );
		$found = array_slice( array_unique( array_merge( $found, get_posts( $args ) ) ), 0, 3 );
		$query['post__in']            = $found ? $found : array( 0 );
		$query['orderby']             = 'post__in';
		$query['ignore_sticky_posts'] = true;
	} elseif ( false !== strpos( $class, 'koshas-by-founder' ) && koshas_founder_id() ) {
		$query['author']              = koshas_founder_id();
		$query['ignore_sticky_posts'] = true;
	}
	return $query;
}, 10, 2 );

// The label on an article card is its main theme only; the sub-category shows in the path at the top of the article.
add_filter( 'render_block_core/post-terms', function ( $html, $block, $instance ) {
	$class = isset( $block['attrs']['className'] ) ? $block['attrs']['className'] : '';
	$post  = isset( $instance->context['postId'] ) ? (int) $instance->context['postId'] : 0;
	if ( ! $html || ! $post || false === strpos( $class, 'koshas-eyebrow' ) ) {
		return $html;
	}
	$terms = get_the_category( $post );
	if ( count( $terms ) < 2 ) {
		return $html;
	}
	$main = array_values( array_filter( $terms, function ( $term ) {
		return ! $term->parent;
	} ) );
	$main = $main ? $main[0] : $terms[0];
	return preg_replace( '/^(\s*<div\b[^>]*>).*(<\/div>\s*)$/s', '$1<a href="' . esc_url( get_term_link( $main ) ) . '" rel="tag">' . str_replace( '$', '\\$', esc_html( $main->name ) ) . '</a>$2', $html );
}, 10, 3 );
