<?php
/**
 * Koshas starter content: pages, menus, sample posts and images.
 * Runs when the admin clicks "Set up now" in the notice at the top of the dashboard. Safe to run again.
 */

/* ---------- Default site title and tagline ---------- */
function koshas_is_default_text( $value ) {
	// Hostinger names a new site after its domain, so that counts as "not chosen yet" too.
	$host = preg_replace( '/^www\./', '', (string) wp_parse_url( (string) get_option( 'home' ), PHP_URL_HOST ) );
	return ( '' !== $host && strtolower( (string) $value ) === $host ) || in_array( $value, array( '', 'WordPress', 'My WordPress Website', 'Just another WordPress site' ), true );
}
add_filter( 'option_blogname', function ( $value ) {
	return koshas_is_default_text( $value ) ? 'Koshas Collective' : $value;
} );
add_filter( 'option_blogdescription', function ( $value ) {
	return koshas_is_default_text( $value ) ? 'Wholeness alongside ambition' : $value;
} );

/* ---------- Use the Koshas menus in the header and footer ---------- */
add_filter( 'render_block_data', function ( $parsed_block ) {
	if ( isset( $parsed_block['blockName'] ) && 'core/navigation' === $parsed_block['blockName'] ) {
		$class = isset( $parsed_block['attrs']['className'] ) ? $parsed_block['attrs']['className'] : '';
		$id    = 0;
		if ( false !== strpos( $class, 'koshas-nav-main' ) ) {
			$id = (int) get_option( 'koshas_nav_main' );
		} elseif ( false !== strpos( $class, 'koshas-nav-footer' ) ) {
			$id = (int) get_option( 'koshas_nav_footer' );
		}
		if ( $id && 'wp_navigation' === get_post_type( $id ) ) {
			$parsed_block['attrs']['ref'] = $id;
		}
	}
	return $parsed_block;
} );

/* ---------- "Explore by Theme" lists categories in the order they were created ---------- */
function koshas_cat_order( $args, $taxonomies ) {
	if ( in_array( 'category', (array) $taxonomies, true ) ) {
		$args['orderby'] = 'term_id';
		$args['order']   = 'ASC';
	}
	return $args;
}
add_filter( 'render_block_data', function ( $parsed_block ) {
	if ( isset( $parsed_block['blockName'] ) && 'core/categories' === $parsed_block['blockName'] ) {
		$class = isset( $parsed_block['attrs']['className'] ) ? $parsed_block['attrs']['className'] : '';
		if ( false !== strpos( $class, 'koshas-cats' ) ) {
			add_filter( 'get_terms_args', 'koshas_cat_order', 10, 2 );
		}
	}
	return $parsed_block;
} );
add_filter( 'render_block', function ( $html, $block ) {
	if ( isset( $block['blockName'] ) && 'core/categories' === $block['blockName'] ) {
		remove_filter( 'get_terms_args', 'koshas_cat_order', 10 );
	}
	return $html;
}, 10, 2 );

function koshas_chip( $url, $label, $current ) {
	return '<li><a href="' . esc_url( $url ) . '"' . ( $current ? ' aria-current="page"' : '' ) . '>' . esc_html( $label ) . '</a></li>';
}

/* ---------- Sub-category chips on category pages: [koshas_subcategories] ---------- */
add_shortcode( 'koshas_subcategories', function () {
	if ( ! is_category() ) {
		return '';
	}
	$term = get_queried_object();
	if ( ! $term || empty( $term->term_id ) ) {
		return '';
	}
	// On a sub-category, show its siblings so readers can move between them.
	$top  = $term->parent ? get_term( $term->parent, 'category' ) : $term;
	$kids = get_terms( array( 'taxonomy' => 'category', 'parent' => $top->term_id, 'hide_empty' => false, 'orderby' => 'term_id', 'order' => 'ASC' ) );
	if ( ! $kids || is_wp_error( $kids ) ) {
		return '';
	}
	$out = '<ul class="koshas-subcats">' . koshas_chip( get_term_link( $top ), 'All', $top->term_id === $term->term_id );
	foreach ( $kids as $kid ) {
		$out .= koshas_chip( get_term_link( $kid ), $kid->name, $kid->term_id === $term->term_id );
	}
	return $out . '</ul>';
} );

/* ---------- The main sections, in the order they were created ---------- */
function koshas_top_sections() {
	$terms = get_terms( array( 'taxonomy' => 'category', 'parent' => 0, 'hide_empty' => false, 'orderby' => 'term_id', 'order' => 'ASC' ) );
	if ( is_wp_error( $terms ) ) {
		return array();
	}
	return array_filter( $terms, function ( $term ) {
		return 'uncategorized' !== $term->slug;
	} );
}

/* Large list of sections with their descriptions: [koshas_section_rows] */
add_shortcode( 'koshas_section_rows', function () {
	$out = '';
	$n   = 0;
	foreach ( koshas_top_sections() as $term ) {
		$n++;
		$out .= '<li><a href="' . esc_url( get_term_link( $term ) ) . '"><span class="koshas-rows-num" aria-hidden="true">' . sprintf( '%02d', $n ) . '</span><span class="koshas-rows-name">' . esc_html( $term->name ) . '</span><span class="koshas-rows-desc">' . esc_html( $term->description ) . '</span><span class="koshas-rows-arrow" aria-hidden="true">→</span></a></li>';
	}
	return $out ? '<ul class="koshas-rows">' . $out . '</ul>' : '';
} );

/* Theme chips for the Perspectives page: [koshas_sections] */
add_shortcode( 'koshas_sections', function () {
	$posts_page = (int) get_option( 'page_for_posts' );
	$out        = '<li><a aria-current="page" href="' . esc_url( $posts_page ? get_permalink( $posts_page ) : home_url( '/' ) ) . '">All themes</a></li>';
	foreach ( koshas_top_sections() as $term ) {
		$out .= '<li><a href="' . esc_url( get_term_link( $term ) ) . '">' . esc_html( $term->name ) . '</a></li>';
	}
	return '<ul class="koshas-subcats">' . $out . '</ul>';
} );

/* Photo and biography on author pages (from Users > Profile): [koshas_author] */
add_shortcode( 'koshas_author', function () {
	$author = is_author() ? get_queried_object() : null;
	if ( ! $author instanceof WP_User ) {
		return '';
	}
	$bio  = get_the_author_meta( 'description', $author->ID );
	$role = get_user_meta( $author->ID, 'koshas_role', true );
	return '<div class="koshas-author-intro">' . get_avatar( $author->ID, 88 ) . '<div>' . ( $role ? '<span class="koshas-role">' . esc_html( $role ) . '</span>' : '' ) . ( $bio ? '<p>' . esc_html( $bio ) . '</p>' : '' ) . '</div></div>';
} );

/* Path back to the library, above category and article titles: [koshas_breadcrumbs] */
add_shortcode( 'koshas_breadcrumbs', function () {
	$library = (int) get_option( 'page_for_posts' );
	$links   = array( array( home_url( '/' ), 'Home' ) );
	if ( $library ) {
		$links[] = array( get_permalink( $library ), get_the_title( $library ) );
	}
	if ( is_category() ) {
		$term = get_queried_object();
		if ( $term->parent ) {
			$parent  = get_term( $term->parent, 'category' );
			$links[] = array( get_term_link( $parent ), $parent->name );
		}
	} elseif ( is_singular( 'post' ) ) {
		$terms = get_the_category( get_queried_object_id() );
		// Main theme first, then its sub-category.
		usort( $terms, function ( $a, $b ) {
			return ( $a->parent ? 1 : 0 ) - ( $b->parent ? 1 : 0 );
		} );
		$top = $terms ? $terms[0] : null;
		foreach ( $terms as $term ) {
			if ( $term === $top || $term->parent === $top->term_id ) {
				$links[] = array( get_term_link( $term ), $term->name );
			}
		}
	}
	$out = array();
	foreach ( $links as $link ) {
		$out[] = '<a href="' . esc_url( $link[0] ) . '">' . esc_html( $link[1] ) . '</a>';
	}
	return '<nav class="koshas-eyebrow koshas-crumbs" aria-label="Breadcrumb">' . implode( ' <span aria-hidden="true">/</span> ', $out ) . '</nav>';
} );

/* The line under a page title, from the page's own Excerpt box: [koshas_page_intro] */
add_action( 'init', function () {
	add_post_type_support( 'page', 'excerpt' );
} );
add_shortcode( 'koshas_page_intro', function () {
	$id = get_queried_object_id();
	return is_page() && has_excerpt( $id ) ? '<p class="koshas-herotext">' . esc_html( get_post_field( 'post_excerpt', $id ) ) . '</p>' : '';
} );

/* Share links at the end of an article: [koshas_share] */
add_shortcode( 'koshas_share', function () {
	if ( ! is_singular( 'post' ) ) {
		return '';
	}
	$url   = rawurlencode( get_permalink( get_queried_object_id() ) );
	$title = rawurlencode( html_entity_decode( get_the_title( get_queried_object_id() ), ENT_QUOTES, 'UTF-8' ) );
	return '<div class="koshas-tags koshas-share"><span class="koshas-eyebrow">Share</span>'
		. '<a target="_blank" rel="noopener" href="https://www.linkedin.com/sharing/share-offsite/?url=' . $url . '">LinkedIn</a>'
		. '<a target="_blank" rel="noopener" href="https://wa.me/?text=' . $title . '%20' . $url . '">WhatsApp</a>'
		. '<a href="mailto:?subject=' . $title . '&amp;body=' . $url . '">Email</a></div>';
} );

/* ---------- Run Koshas shortcodes inside patterns (WordPress only runs them in templates and post content) ---------- */
add_filter( 'render_block_core/shortcode', function ( $html ) {
	return false !== strpos( $html, '[koshas_' ) ? do_shortcode( shortcode_unautop( $html ) ) : $html;
} );

/* ---------- Reading time shortcode: [koshas_readtime] ---------- */
add_shortcode( 'koshas_readtime', function () {
	$words = str_word_count( wp_strip_all_tags( strip_shortcodes( get_post_field( 'post_content', get_the_ID() ) ) ) );
	return '<span class="koshas-readtime">' . max( 1, (int) ceil( $words / 220 ) ) . ' min read</span>';
} );

/* ---------- Footer line with the current year: [koshas_copyright] ---------- */
add_shortcode( 'koshas_copyright', function () {
	return '<p>© ' . esc_html( wp_date( 'Y' ) . ' ' . wp_specialchars_decode( get_bloginfo( 'name' ), ENT_QUOTES ) ) . '. All rights reserved.</p>';
} );

/* ---------- Contact form shortcode: [koshas_contact] ---------- */
add_shortcode( 'koshas_contact', function () {
	$status = isset( $_GET['koshas_sent'] ) ? sanitize_key( wp_unslash( $_GET['koshas_sent'] ) ) : '';
	ob_start();
	if ( '1' === $status ) {
		echo '<p class="koshas-form-note">' . esc_html( koshas_setting( 'thanks' ) ) . '</p>';
	} elseif ( 'err' === $status ) {
		echo '<p class="koshas-form-note koshas-form-err">Please add your name, a valid email, a subject and a message.</p>';
	} elseif ( 'fail' === $status ) {
		echo '<p class="koshas-form-note koshas-form-err">Sorry, the message could not be sent. Please try again later.</p>';
	}
	?>
	<form class="koshas-form" method="post" onsubmit="var b=this.querySelector('button');b.textContent='Sending…';setTimeout(function(){b.disabled=true},0)" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
		<input type="hidden" name="action" value="koshas_contact">
		<input type="hidden" name="koshas_back" value="<?php echo esc_url( get_permalink() ); ?>">
		<?php wp_nonce_field( 'koshas_contact', 'koshas_nonce' ); ?>
		<p style="display:none"><label>Leave this empty<input type="text" name="koshas_hp" tabindex="-1" autocomplete="off"></label></p>
		<p><label><?php echo esc_html( koshas_setting( 'label_name' ) ); ?><input type="text" name="koshas_name" required></label></p>
		<p><label><?php echo esc_html( koshas_setting( 'label_email' ) ); ?><input type="email" name="koshas_email" required></label></p>
		<p><label><?php echo esc_html( koshas_setting( 'label_subject' ) ); ?><input type="text" name="koshas_subject" required></label></p>
		<p><label><?php echo esc_html( koshas_setting( 'label_message' ) ); ?><textarea name="koshas_message" rows="6" required></textarea></label></p>
		<p><button type="submit"><?php echo esc_html( koshas_setting( 'button' ) ); ?></button></p>
	</form>
	<?php
	return ob_get_clean();
} );

function koshas_contact_submit() {
	$back = isset( $_POST['koshas_back'] ) ? esc_url_raw( wp_unslash( $_POST['koshas_back'] ) ) : home_url( '/' );
	$back = wp_validate_redirect( $back, home_url( '/' ) );
	$nonce = isset( $_POST['koshas_nonce'] ) ? sanitize_text_field( wp_unslash( $_POST['koshas_nonce'] ) ) : '';
	if ( ! wp_verify_nonce( $nonce, 'koshas_contact' ) ) {
		wp_safe_redirect( add_query_arg( 'koshas_sent', 'err', $back ) );
		exit;
	}
	if ( ! empty( $_POST['koshas_hp'] ) ) {
		wp_safe_redirect( add_query_arg( 'koshas_sent', '1', $back ) );
		exit;
	}
	$name    = isset( $_POST['koshas_name'] ) ? sanitize_text_field( wp_unslash( $_POST['koshas_name'] ) ) : '';
	$email   = isset( $_POST['koshas_email'] ) ? sanitize_email( wp_unslash( $_POST['koshas_email'] ) ) : '';
	$about   = isset( $_POST['koshas_subject'] ) ? sanitize_text_field( wp_unslash( $_POST['koshas_subject'] ) ) : '';
	$message = isset( $_POST['koshas_message'] ) ? sanitize_textarea_field( wp_unslash( $_POST['koshas_message'] ) ) : '';
	if ( '' === $name || ! is_email( $email ) || '' === $about || '' === $message ) {
		wp_safe_redirect( add_query_arg( 'koshas_sent', 'err', $back ) );
		exit;
	}
	$subject = $about . ' (' . wp_specialchars_decode( get_bloginfo( 'name' ), ENT_QUOTES ) . ')';
	$body    = "Name: " . $name . "\nEmail: " . $email . "\n\n" . $message;
	$sent    = wp_mail( koshas_contact_address(), $subject, $body, array( 'Reply-To: ' . $name . ' <' . $email . '>' ) );
	wp_safe_redirect( add_query_arg( 'koshas_sent', $sent ? '1' : 'fail', $back ) );
	exit;
}
add_action( 'admin_post_nopriv_koshas_contact', 'koshas_contact_submit' );
add_action( 'admin_post_koshas_contact', 'koshas_contact_submit' );

/* ---------- Starter setup ---------- */
function koshas_import_image( $filename ) {
	$images = get_option( 'koshas_images', array() );
	if ( ! is_array( $images ) ) {
		$images = array();
	}
	if ( isset( $images[ $filename ] ) && get_post( $images[ $filename ] ) ) {
		return (int) $images[ $filename ];
	}
	$path = get_template_directory() . '/assets/images/' . $filename;
	if ( ! file_exists( $path ) ) {
		return 0;
	}
	require_once ABSPATH . 'wp-admin/includes/file.php';
	require_once ABSPATH . 'wp-admin/includes/media.php';
	require_once ABSPATH . 'wp-admin/includes/image.php';
	$tmp = wp_tempnam( $filename );
	if ( ! $tmp || ! copy( $path, $tmp ) ) {
		return 0;
	}
	$id = media_handle_sideload( array( 'name' => $filename, 'tmp_name' => $tmp ), 0 );
	if ( is_wp_error( $id ) ) {
		@unlink( $tmp );
		return 0;
	}
	$images[ $filename ] = (int) $id;
	update_option( 'koshas_images', $images );
	return (int) $id;
}

/* The starter text of a page. Ready-made sections are written out in full, so the page can be edited on its own. */
function koshas_starter_content( $file ) {
	$path = get_template_directory() . '/starter/' . $file;
	if ( ! $file || ! is_file( $path ) ) {
		return '';
	}
	return koshas_unpack_patterns( file_get_contents( $path ) );
}

/* Puts the real blocks where a page only names one of our ready-made parts */
function koshas_unpack_patterns( $content ) {
	$patterns = WP_Block_Patterns_Registry::get_instance();
	return preg_replace_callback( '/<!-- wp:pattern \{"slug":"(koshas\/[a-z\/-]+)"\} \/-->/', function ( $m ) use ( $patterns ) {
		$pattern = $patterns->get_registered( $m[1] );
		return $pattern ? trim( $pattern['content'] ) : $m[0];
	}, $content );
}

/* Pages made before version 3.2 only name their ready-made parts, and the editor can show those empty. Done once. */
add_action( 'admin_init', function () {
	if ( get_option( 'koshas_pages_unpacked' ) || wp_doing_ajax() || ! current_user_can( 'manage_options' ) ) {
		return;
	}
	update_option( 'koshas_pages_unpacked', '1' );
	foreach ( get_posts( array( 'post_type' => 'page', 'post_status' => array( 'publish', 'draft', 'private', 'pending', 'future' ), 'numberposts' => -1 ) ) as $page ) {
		$content = koshas_unpack_patterns( $page->post_content );
		if ( $content !== $page->post_content ) {
			wp_update_post( array( 'ID' => $page->ID, 'post_content' => wp_slash( $content ) ) );
		}
	}
} );

/* ---------- Home is edited under Pages > Home ---------- */
// Before version 3.2 the Home page was empty and its sections sat in the template: they move into the page once.
add_action( 'admin_init', function () {
	if ( get_option( 'koshas_home_filled' ) || wp_doing_ajax() || ! current_user_can( 'edit_pages' ) ) {
		return;
	}
	$home = 'page' === get_option( 'show_on_front' ) ? get_post( (int) get_option( 'page_on_front' ) ) : null;
	if ( ! $home || 'page' !== $home->post_type ) {
		return;
	}
	if ( '' === trim( $home->post_content ) ) {
		wp_update_post( array( 'ID' => $home->ID, 'post_content' => wp_slash( koshas_starter_content( 'home.html' ) ) ) );
	}
	// Each of the five themes starts with a picture of its own, unless one was chosen already.
	$pictures = array( 'identity-ambition' => 'staircase.jpg', 'mind-behaviour' => 'columns.jpg', 'leadership-work' => 'facade.jpg', 'people-society' => 'corridor.jpg', 'living-with-wholeness' => 'courtyard.jpg' );
	foreach ( $pictures as $slug => $file ) {
		$term = get_term_by( 'slug', $slug, 'category' );
		if ( $term && ! metadata_exists( 'term', $term->term_id, 'koshas_picture' ) ) {
			$image = koshas_import_image( $file );
			if ( $image ) {
				update_term_meta( $term->term_id, 'koshas_picture', $image );
			}
		}
	}
	update_option( 'koshas_home_filled', '1' );
} );
// Version 3.3 brings a cleaner copy of the same logo. A logo that the owner chose stays as it is.
add_action( 'admin_init', function () {
	if ( get_option( 'koshas_logo_copy' ) || wp_doing_ajax() || ! current_user_can( 'manage_options' ) ) {
		return;
	}
	$images = (array) get_option( 'koshas_images', array() );
	if ( ! empty( $images['koshas-collective-logo.jpg'] ) && (int) get_option( 'site_logo' ) === (int) $images['koshas-collective-logo.jpg'] ) {
		$logo = koshas_import_image( 'koshas-collective-logo-screen.png' );
		if ( ! $logo ) {
			return;
		}
		update_post_meta( $logo, '_wp_attachment_image_alt', 'Koshas Collective' );
		update_option( 'site_logo', $logo );
	}
	update_option( 'koshas_logo_copy', '1' );
} );
// Never an empty front page: until Home has content, visitors see the starter sections.
add_filter( 'render_block_core/post-content', function ( $html ) {
	if ( '' !== trim( $html ) || ! is_front_page() ) {
		return $html;
	}
	$home = 'page' === get_option( 'show_on_front' ) ? get_post( (int) get_option( 'page_on_front' ) ) : null;
	return $home && '' !== trim( $home->post_content ) ? $html : '<div class="entry-content wp-block-post-content">' . do_blocks( koshas_starter_content( 'home.html' ) ) . '</div>';
} );

function koshas_make_page( $slug, $title, $file, $intro = '', $picture = '' ) {
	$existing = get_page_by_path( $slug );
	// WordPress starts every site with an unpublished privacy page of sample text: that one may be replaced.
	$sample = $existing && 'draft' === $existing->post_status && 'privacy-policy' === $slug && false !== strpos( $existing->post_content, 'privacy-policy-tutorial' );
	if ( $existing && ! $sample ) {
		return (int) $existing->ID;
	}
	$page = array(
		'post_type'    => 'page',
		'post_status'  => 'publish',
		'post_title'   => $title,
		'post_name'    => $slug,
		'post_excerpt' => $intro,
		'post_content' => wp_slash( koshas_starter_content( $file ) ),
	);
	if ( $sample ) {
		$page['ID'] = $existing->ID;
	}
	$id = $sample ? wp_update_post( $page, true ) : wp_insert_post( $page, true );
	if ( is_wp_error( $id ) ) {
		return 0;
	}
	// The Featured image is the picture in the page's banner.
	$image = $picture ? koshas_import_image( $picture ) : 0;
	if ( $image ) {
		set_post_thumbnail( $id, $image );
	}
	return (int) $id;
}

function koshas_nav_link( $label, $post_id ) {
	$attrs = array( 'label' => $label, 'type' => 'page', 'id' => $post_id, 'url' => get_permalink( $post_id ), 'kind' => 'post-type' );
	return '<!-- wp:navigation-link ' . wp_json_encode( $attrs ) . ' /-->';
}

function koshas_make_nav( $title, $content ) {
	$id = wp_insert_post( array(
		'post_type'    => 'wp_navigation',
		'post_status'  => 'publish',
		'post_title'   => $title,
		'post_content' => wp_slash( $content ),
	) );
	return is_wp_error( $id ) ? 0 : (int) $id;
}

function koshas_block_p( $text ) {
	return "<!-- wp:paragraph -->\n<p>" . $text . "</p>\n<!-- /wp:paragraph -->\n\n";
}

function koshas_block_h( $text, $level = 2 ) {
	return '<!-- wp:heading' . ( 2 === $level ? '' : ' {"level":' . $level . '}' ) . " -->\n<h" . $level . ' class="wp-block-heading">' . $text . '</h' . $level . ">\n<!-- /wp:heading -->\n\n";
}

function koshas_block_list( $items, $ordered = false ) {
	$tag = $ordered ? 'ol' : 'ul';
	$out = '';
	foreach ( $items as $item ) {
		$out .= "<!-- wp:list-item -->\n<li>" . $item . "</li>\n<!-- /wp:list-item -->";
	}
	return '<!-- wp:list' . ( $ordered ? ' {"ordered":true}' : '' ) . " -->\n<" . $tag . ' class="wp-block-list">' . $out . '</' . $tag . ">\n<!-- /wp:list -->\n\n";
}

/* Placeholder article that shows every part of an article page. */
function koshas_sample_body( $intro, $references = false ) {
	$body  = koshas_block_p( $intro . ' This is placeholder text. It shows how a published article reads: a comfortable column, generous spacing and a clear hierarchy.' );
	$body .= koshas_block_p( 'Good writing gives readers room to think. Short paragraphs, plain language and a steady rhythm keep attention on the idea rather than the formatting.' );
	$body .= koshas_block_h( 'Start with a better question' );
	$body .= koshas_block_p( 'A section opens with the point it wants to make, then supports it. Replace this paragraph with the first argument of the article, and keep one idea to each paragraph so that readers can pause and return without losing the thread.' );
	$body .= "<!-- wp:quote -->\n<blockquote class=\"wp-block-quote\"><!-- wp:paragraph -->\n<p>The most useful ideas are rarely the loudest ones.</p>\n<!-- /wp:paragraph --></blockquote>\n<!-- /wp:quote -->\n\n";
	$body .= koshas_block_p( 'A quotation such as the one above gives the page a change of pace. Use it sparingly, for a sentence that deserves to be remembered.' );
	$body .= koshas_block_h( 'What this looks like in practice' );
	$body .= koshas_block_p( 'Longer articles are easier to follow when practical points are separated from the argument. A list does this well:' );
	$body .= koshas_block_list( array( 'One observation from experience, stated plainly.', 'One consequence for the reader or the organisation.', 'One step that could be taken next.' ) );
	$body .= koshas_block_h( 'A smaller heading for detail', 3 );
	$body .= koshas_block_p( 'Smaller headings divide a long section. They also help visitors who scan the page before deciding what to read closely.' );
	$body .= koshas_block_p( 'This closing paragraph is placeholder text as well. Replace it with your own conclusion from the editor.' );
	if ( $references ) {
		$body .= "<!-- wp:group {\"className\":\"koshas-references\"} -->\n<div class=\"wp-block-group koshas-references\">" . trim( koshas_block_h( 'References' ) . koshas_block_list( array( 'Placeholder: author, title, publication, year.', 'Placeholder: author, title, publication, year.' ), true ) ) . "</div>\n<!-- /wp:group -->";
	}
	return trim( $body );
}

function koshas_try( &$problems, $label, $callback ) {
	try {
		call_user_func( $callback );
	} catch ( Throwable $e ) {
		$problems[] = $label . ' (' . $e->getMessage() . ')';
	}
}

function koshas_run_setup() {
	if ( function_exists( 'set_time_limit' ) ) {
		@set_time_limit( 180 );
	}
	$problems = array();
	$fresh    = true;
	$cat_ids  = array();
	$ids      = array( 'home' => 0, 'perspectives' => 0, 'about' => 0, 'founder' => 0, 'connect' => 0, 'privacy' => 0 );

	// Categories: five sections with sub-categories, only on a fresh-looking site.
	$sections = array(
		1 => array( 'Identity & Ambition', 'Success, achievement and who we become.', array( 'Achievement', 'Self-worth', 'Career transitions' ) ),
		2 => array( 'Mind & Behaviour', 'How we think, feel and make decisions.', array( 'Emotions', 'Psychology', 'Relationships' ) ),
		3 => array( 'Leadership & Work', 'People, performance and organisational life.', array( 'Leadership', 'Workplace culture', 'Governance', 'Performance' ) ),
		4 => array( 'People & Society', 'Relationships, expectations and social worlds.', array( 'Gender', 'Family', 'Conditioning', 'Generations' ) ),
		5 => array( 'Living with Wholeness', 'The many dimensions of a meaningful life.', array( 'Purpose', 'Rest', 'Philosophy', 'Personal growth' ) ),
	);
	$sub_ids = array();
	koshas_try( $problems, 'categories', function () use ( &$fresh, &$cat_ids, &$sub_ids, $sections ) {
		// Compared by slug, because WordPress stores the "&" in a name as "&amp;".
		$allowed = array( 'uncategorized' );
		foreach ( $sections as $sec ) {
			$allowed[] = sanitize_title( $sec[0] );
			foreach ( $sec[2] as $child ) {
				$allowed[] = sanitize_title( $sec[0] . '-' . $child );
			}
		}
		$cats = get_categories( array( 'hide_empty' => false ) );
		foreach ( $cats as $cat ) {
			if ( ! in_array( $cat->slug, $allowed, true ) ) {
				$fresh = false;
			}
		}
		if ( ! $fresh ) {
			return;
		}
		if ( 1 === count( $cats ) && 'uncategorized' === $cats[0]->slug ) {
			wp_update_term( $cats[0]->term_id, 'category', array( 'name' => $sections[1][0], 'slug' => sanitize_title( $sections[1][0] ) ) );
		}
		foreach ( $sections as $n => $sec ) {
			$term = term_exists( sanitize_title( $sec[0] ), 'category' );
			if ( ! $term ) {
				$term = wp_insert_term( $sec[0], 'category', array( 'slug' => sanitize_title( $sec[0] ) ) );
			}
			if ( ! $term || is_wp_error( $term ) ) {
				continue;
			}
			$term_id        = (int) ( is_array( $term ) ? $term['term_id'] : $term );
			$cat_ids[ $n ] = $term_id;
			$existing       = get_term( $term_id, 'category' );
			if ( $existing && ! is_wp_error( $existing ) && '' === $existing->description ) {
				wp_update_term( $term_id, 'category', array( 'description' => $sec[1] ) );
			}
			foreach ( $sec[2] as $child ) {
				$c = term_exists( sanitize_title( $sec[0] . '-' . $child ), 'category', $term_id );
				if ( ! $c ) {
					$c = wp_insert_term( $child, 'category', array( 'parent' => $term_id, 'slug' => sanitize_title( $sec[0] . '-' . $child ) ) );
				}
				if ( $c && ! is_wp_error( $c ) ) {
					$sub_ids[ $child ] = (int) ( is_array( $c ) ? $c['term_id'] : $c );
				}
			}
		}
	} );

	// Pages.
	koshas_try( $problems, 'pages', function () use ( &$ids ) {
		$ids['home']         = koshas_make_page( 'home', 'Home', 'home.html' );
		$ids['perspectives'] = koshas_make_page( 'perspectives', 'Perspectives', '' );
		$ids['about']        = koshas_make_page( 'about', 'About Koshas Collective', 'about.html', 'A space for the exploration of ambition and wholeness.', 'columns.jpg' );
		$ids['founder']      = koshas_make_page( 'founder', 'Founder', 'founder.html', 'The person behind Koshas Collective.', 'courtyard.jpg' );
		$ids['connect']      = koshas_make_page( 'connect', 'Connect', 'connect.html', 'A simple way to get in touch with Koshas Collective.', 'staircase.jpg' );
		$ids['privacy']      = koshas_make_page( 'privacy-policy', 'Privacy Policy', 'privacy-policy.html' );
		if ( $ids['privacy'] && ! get_option( 'wp_page_for_privacy_policy' ) ) {
			update_option( 'wp_page_for_privacy_policy', $ids['privacy'] );
		}
	} );

	// Short article addresses (/article-name/) instead of the default with the date. WordPress redirects the old ones.
	koshas_try( $problems, 'addresses', function () use ( &$fresh ) {
		if ( $fresh && in_array( get_option( 'permalink_structure' ), array( '', '/%year%/%monthnum%/%day%/%postname%/' ), true ) ) {
			global $wp_rewrite;
			$wp_rewrite->set_permalink_structure( '/%postname%/' );
		}
	} );

	// Front page and posts page, before the menus so that Home links straight to the front page (only if the site still shows latest posts on the front).
	koshas_try( $problems, 'reading settings', function () use ( &$ids ) {
		// Three articles to a row: nine to a page fills every row.
		if ( 10 === (int) get_option( 'posts_per_page' ) ) {
			update_option( 'posts_per_page', 9 );
		}
		if ( 'posts' === get_option( 'show_on_front' ) && $ids['home'] && $ids['perspectives'] ) {
			update_option( 'show_on_front', 'page' );
			update_option( 'page_on_front', $ids['home'] );
			update_option( 'page_for_posts', $ids['perspectives'] );
		}
	} );

	// Menus (footer first, so the main menu is the newest).
	koshas_try( $problems, 'menus', function () use ( &$ids ) {
		if ( ! $ids['about'] || ! $ids['connect'] ) {
			return;
		}
		if ( '3' !== get_option( 'koshas_nav_version' ) ) {
			foreach ( array( 'koshas_nav_main', 'koshas_nav_footer' ) as $opt ) {
				$old = (int) get_option( $opt );
				if ( $old && 'wp_navigation' === get_post_type( $old ) ) {
					wp_delete_post( $old, true );
				}
				delete_option( $opt );
			}
		}
		if ( ! get_option( 'koshas_nav_footer' ) ) {
			$footer = '';
			foreach ( array( 'Perspectives' => 'perspectives', 'About' => 'about', 'Founder' => 'founder', 'Connect' => 'connect', 'Privacy Policy' => 'privacy' ) as $label => $key ) {
				// Never link to a page that visitors cannot open yet.
				$footer .= 'publish' === get_post_status( $ids[ $key ] ) ? koshas_nav_link( $label, $ids[ $key ] ) . "\n" : '';
			}
			$footer_id = koshas_make_nav( 'Koshas Footer Menu', $footer );
			if ( $footer_id ) {
				update_option( 'koshas_nav_footer', $footer_id );
			}
		}
		if ( ! get_option( 'koshas_nav_main' ) ) {
			$main = '';
			foreach ( array( 'Home' => 'home', 'Perspectives' => 'perspectives', 'About' => 'about', 'Founder' => 'founder', 'Connect' => 'connect' ) as $label => $key ) {
				$main .= koshas_nav_link( $label, $ids[ $key ] ) . "\n";
			}
			$main_id = koshas_make_nav( 'Koshas Main Menu', $main );
			if ( $main_id ) {
				update_option( 'koshas_nav_main', $main_id );
			}
		}
		update_option( 'koshas_nav_version', '3' );
	} );

	// Logo and browser-tab icon, only where none has been chosen yet.
	koshas_try( $problems, 'logo', function () {
		if ( ! get_option( 'site_logo' ) ) {
			$logo = koshas_import_image( 'koshas-collective-logo-screen.png' );
			if ( $logo ) {
				update_post_meta( $logo, '_wp_attachment_image_alt', 'Koshas Collective' );
				update_option( 'site_logo', $logo );
			}
		}
		if ( ! get_option( 'site_icon' ) ) {
			$icon = koshas_import_image( 'koshas-collective-icon.png' );
			if ( $icon ) {
				update_option( 'site_icon', $icon );
			}
		}
	} );

	// Remove WordPress demo content.
	koshas_try( $problems, 'cleanup', function () {
		$hello  = get_page_by_path( 'hello-world', OBJECT, 'post' );
		$sample = get_page_by_path( 'sample-page' );
		if ( $hello ) {
			wp_trash_post( $hello->ID );
		}
		if ( $sample ) {
			wp_trash_post( $sample->ID );
		}
	} );

	// Sample articles with images (created once; re-running only re-files them under the right sections).
	$made = 0;
	koshas_try( $problems, 'sample articles', function () use ( &$fresh, &$cat_ids, &$sub_ids, &$made ) {
		if ( ! $fresh || 5 !== count( $cat_ids ) ) {
			return;
		}
		$articles = array(
			array( 'The Quiet Discipline of Long-Term Thinking', 1, 'Achievement', 'arcade.jpg', 'Why the people who last tend to measure progress in years, not weeks.' ),
			array( 'Why Ambition Needs a Compass', 1, 'Career transitions', 'staircase.jpg', 'Drive without direction is just motion. A closer look at the role of purpose.' ),
			array( 'Leading Without the Noise', 3, 'Leadership', 'doorway.jpg', 'Calm, clear leadership in a culture that rewards urgency.' ),
			array( 'The Work Behind the Work', 3, 'Performance', 'facade.jpg', 'The unseen habits that quietly shape excellent outcomes.' ),
			array( 'Rest Is Part of the Strategy', 5, 'Rest', 'courtyard.jpg', 'Recovery is not the opposite of ambition. It is how ambition survives.' ),
			array( 'Small Habits, Large Outcomes', 2, 'Psychology', 'columns.jpg', 'How tiny, repeatable practices compound into meaningful change.' ),
			array( 'Listening as a Leadership Skill', 2, 'Relationships', 'dialogue.jpg', 'The best leaders ask more than they tell. Here is how to start.' ),
			array( 'What We Owe Our Future Selves', 4, 'Generations', 'corridor.jpg', 'Decisions today are letters to the person we will become.' ),
			array( 'Craft in the Age of Speed', 5, 'Philosophy', 'brickwork.jpg', 'Slowing down on purpose to protect the quality of what we make.' ),
		);
		foreach ( $articles as $i => $a ) {
			$post_cats = array( $cat_ids[ $a[1] ] );
			if ( isset( $sub_ids[ $a[2] ] ) ) {
				$post_cats[] = $sub_ids[ $a[2] ];
			}
			$found = get_posts( array( 'title' => $a[0], 'post_type' => 'post', 'post_status' => 'any', 'numberposts' => 1 ) );
			if ( $found ) {
				wp_set_post_categories( $found[0]->ID, $post_cats );
				continue;
			}
			$body    = koshas_sample_body( $a[4], 0 === $i );
			$post_id = wp_insert_post( array(
				'post_type'     => 'post',
				'post_status'   => 'publish',
				'post_title'    => $a[0],
				'post_excerpt'  => $a[4],
				'post_content'  => wp_slash( $body ),
				'post_date'     => gmdate( 'Y-m-d H:i:s', time() - ( $i + 1 ) * DAY_IN_SECONDS ),
				'post_category' => $post_cats,
			) );
			if ( $post_id && ! is_wp_error( $post_id ) ) {
				$made++;
				$img = koshas_import_image( $a[3] );
				if ( $img ) {
					set_post_thumbnail( $post_id, $img );
				}
			}
		}
	} );

	flush_rewrite_rules();

	$pages = 0;
	foreach ( array( 'home', 'perspectives', 'about', 'founder', 'connect', 'privacy-policy' ) as $slug ) {
		if ( get_page_by_path( $slug ) ) {
			$pages++;
		}
	}
	$msg = sprintf( 'Pages ready: %d of 6. Menus: %s. Sample articles added: %d.', $pages, get_option( 'koshas_nav_main' ) ? 'created' : 'not created', $made );
	if ( $problems ) {
		$msg .= ' Problems: ' . implode( '; ', $problems ) . '.';
	}
	return $msg;
}

add_action( 'admin_notices', function () {
	if ( ! current_user_can( 'manage_options' ) ) {
		return;
	}
	$log = get_option( 'koshas_setup_log' );
	if ( $log ) {
		echo '<div class="notice notice-info is-dismissible"><p><strong>Koshas setup:</strong> ' . esc_html( $log ) . '</p></div>';
		delete_option( 'koshas_setup_log' );
	}
	if ( '6' !== get_option( 'koshas_setup_done' ) ) {
		$url = wp_nonce_url( admin_url( 'index.php?koshas_setup=1' ), 'koshas_setup' );
		echo '<div class="notice notice-warning"><p><strong>Koshas theme:</strong> create the starter pages, menus, five themes and sample articles. Existing pages and categories are left alone. <a class="button button-primary" href="' . esc_url( $url ) . '">Set up now</a></p></div>';
	}
} );

add_action( 'admin_init', function () {
	if ( ! isset( $_GET['koshas_setup'] ) || ! current_user_can( 'manage_options' ) ) {
		return;
	}
	check_admin_referer( 'koshas_setup' );
	$result = koshas_run_setup();
	update_option( 'koshas_setup_done', '6' );
	update_option( 'koshas_setup_log', $result );
	wp_safe_redirect( admin_url( 'index.php' ) );
	exit;
} );
