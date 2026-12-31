<?php
/**
 * Page description and sharing preview (title, text and image shown by Google, LinkedIn, WhatsApp).
 * Steps aside as soon as an SEO plugin is active, so nothing appears twice.
 */
function koshas_seo_plugin_active() {
	return defined( 'WPSEO_VERSION' ) || defined( 'RANK_MATH_VERSION' ) || defined( 'AIOSEO_VERSION' ) || defined( 'SEOPRESS_VERSION' ) || defined( 'THE_SEO_FRAMEWORK_VERSION' );
}

add_action( 'wp_head', function () {
	if ( koshas_seo_plugin_active() || is_404() ) {
		return;
	}
	$id    = get_queried_object_id();
	$text  = '';
	$url   = '';
	$image = array( get_theme_file_uri( 'assets/images/koshas-share.jpg' ), 1200, 630 );
	if ( is_front_page() ) {
		$url = home_url( '/' );
	} elseif ( is_home() || is_singular() ) {
		$url  = get_permalink( $id );
		$text = has_excerpt( $id ) || is_singular( 'post' ) ? get_the_excerpt( $id ) : '';
	} elseif ( is_category() || is_tag() ) {
		$url  = get_term_link( $id );
		$text = term_description( $id );
	} elseif ( is_author() ) {
		$url  = get_author_posts_url( $id );
		$text = get_the_author_meta( 'description', $id );
	}
	if ( is_singular() && has_post_thumbnail( $id ) ) {
		$found = wp_get_attachment_image_src( get_post_thumbnail_id( $id ), 'full' );
		$image = $found ? $found : $image;
	}
	$text = trim( preg_replace( '/\s+/u', ' ', html_entity_decode( wp_strip_all_tags( (string) $text ), ENT_QUOTES, 'UTF-8' ) ) );
	$text = $text ? wp_html_excerpt( $text, 200, '…' ) : get_bloginfo( 'name' ) . '. ' . get_bloginfo( 'description' ) . '.';
	$name = html_entity_decode( get_bloginfo( 'name' ), ENT_QUOTES, 'UTF-8' );
	$tags = array(
		'og:site_name'    => $name,
		'og:type'         => is_singular( 'post' ) ? 'article' : 'website',
		'og:title'        => is_front_page() ? $name : html_entity_decode( is_singular() ? get_the_title( $id ) : wp_get_document_title(), ENT_QUOTES, 'UTF-8' ),
		'og:description'  => $text,
		'og:url'          => is_wp_error( $url ) ? '' : $url,
		'og:image'        => $image[0],
		'og:image:width'  => $image[1],
		'og:image:height' => $image[2],
	);
	if ( is_singular( 'post' ) ) {
		$tags['article:published_time'] = get_the_date( 'c', $id );
		$tags['article:modified_time']  = get_the_modified_date( 'c', $id );
	}
	echo '<meta name="description" content="' . esc_attr( $text ) . '">' . "\n";
	foreach ( $tags as $key => $value ) {
		if ( $value ) {
			echo '<meta property="' . esc_attr( $key ) . '" content="' . esc_attr( $value ) . '">' . "\n";
		}
	}
	echo '<meta name="twitter:card" content="summary_large_image">' . "\n";
}, 5 );
