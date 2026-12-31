<?php
/**
 * Author details that the site owner edits under Users: name, photo, role, biography.
 * WordPress already has the name and biography; this adds the photo, the role and the "founder" tick box.
 */

/* ---------- The founder: the person whose articles are listed on the Founder page ---------- */
function koshas_founder_id() {
	static $id = null;
	if ( null === $id ) {
		$found = get_users( array( 'meta_key' => 'koshas_founder', 'meta_value' => '1', 'number' => 1, 'fields' => 'ID' ) );
		$id    = $found ? (int) $found[0] : 0;
	}
	return $id;
}

/* ---------- Never show a login name such as "admin" as the author ---------- */
function koshas_public_name( $name, $user_id ) {
	$user = $user_id ? get_userdata( $user_id ) : false;
	return $user && ! is_admin() && strtolower( (string) $name ) === strtolower( $user->user_login ) ? get_bloginfo( 'name' ) : $name;
}
add_filter( 'get_the_author_display_name', 'koshas_public_name', 10, 2 );
add_filter( 'the_author', function ( $name ) {
	$post = get_post();
	return $post ? koshas_public_name( $name, (int) $post->post_author ) : $name;
} );

/* The browser tab of an author page uses the public name too */
add_filter( 'document_title_parts', function ( $parts ) {
	$user = is_author() ? get_queried_object() : null;
	if ( $user instanceof WP_User ) {
		$parts['title'] = koshas_public_name( $user->display_name, $user->ID );
	}
	return $parts;
} );

/* ---------- Photo: chosen from the Media Library, otherwise the person's initials ---------- */
function koshas_avatar_user( $who ) {
	if ( $who instanceof WP_User ) {
		return $who->ID;
	}
	if ( $who instanceof WP_Post ) {
		return (int) $who->post_author;
	}
	if ( is_numeric( $who ) ) {
		return (int) $who;
	}
	if ( is_string( $who ) && is_email( $who ) ) {
		$user = get_user_by( 'email', $who );
		return $user ? $user->ID : 0;
	}
	return 0;
}
add_filter( 'pre_get_avatar', function ( $html, $who, $args ) {
	$user_id = koshas_avatar_user( $who );
	if ( ! $user_id ) {
		return $html;
	}
	$size  = (int) $args['size'];
	$photo = (int) get_user_meta( $user_id, 'koshas_photo', true );
	$name  = koshas_public_name( get_userdata( $user_id )->display_name, $user_id );
	if ( $photo ) {
		$src = wp_get_attachment_image_src( $photo, $size > 75 ? 'medium' : 'thumbnail' );
		if ( $src ) {
			return '<img class="avatar avatar-' . $size . ' photo" src="' . esc_url( $src[0] ) . '" width="' . $size . '" height="' . $size . '" style="width:' . $size . 'px;height:' . $size . 'px;object-fit:cover" alt="' . esc_attr( $name ) . '">';
		}
	}
	if ( is_admin() || doing_action( 'admin_bar_menu' ) ) {
		return $html;
	}
	$letters = '';
	foreach ( array_slice( preg_split( '/\s+/u', trim( $name ) ), 0, 2 ) as $word ) {
		$letters .= mb_strtoupper( mb_substr( $word, 0, 1 ) );
	}
	return '<span class="koshas-initials" aria-hidden="true" style="width:' . $size . 'px;height:' . $size . 'px;font-size:' . round( $size * .36 ) . 'px">' . esc_html( $letters ) . '</span>';
}, 10, 3 );

/* ---------- Fields on Users > Profile ---------- */
function koshas_profile_fields( $user ) {
	$photo = (int) get_user_meta( $user->ID, 'koshas_photo', true );
	$url   = $photo ? wp_get_attachment_image_url( $photo, 'thumbnail' ) : '';
	wp_enqueue_media();
	?>
	<h2>Author details on the website</h2>
	<p>The name shown on articles is “Display name publicly as” above. The text under it is “Biographical Info”; while that is empty, the “About the author” box stays hidden.</p>
	<table class="form-table" role="presentation">
		<tr><th>Photo</th><td>
			<?php wp_nonce_field( 'koshas_profile_' . $user->ID, 'koshas_profile_nonce' ); ?>
			<img id="koshas-photo-view" src="<?php echo esc_url( $url ); ?>" alt="" style="display:<?php echo $url ? 'block' : 'none'; ?>;width:96px;height:96px;object-fit:cover;border-radius:50%;margin-bottom:10px">
			<input type="hidden" name="koshas_photo" id="koshas-photo" value="<?php echo $photo ? (int) $photo : ''; ?>">
			<button type="button" class="button" id="koshas-photo-pick">Choose photo</button>
			<button type="button" class="button-link" id="koshas-photo-clear" style="margin-left:10px;display:<?php echo $url ? 'inline' : 'none'; ?>">Remove</button>
		</td></tr>
		<tr><th><label for="koshas-role">Role</label></th><td>
			<input type="text" class="regular-text" name="koshas_role" id="koshas-role" value="<?php echo esc_attr( get_user_meta( $user->ID, 'koshas_role', true ) ); ?>">
			<p class="description">For example: Founder, Koshas Collective</p>
		</td></tr>
		<tr><th><label for="koshas-signature">Signature</label></th><td>
			<input type="text" class="regular-text" name="koshas_signature" id="koshas-signature" value="<?php echo esc_attr( get_user_meta( $user->ID, 'koshas_signature', true ) ); ?>">
			<p class="description">Appears in handwriting at the end of this person’s articles, with the role under it. Leave empty for no signature.</p>
		</td></tr>
		<?php if ( current_user_can( 'edit_users' ) ) : ?>
		<tr><th>Founder page</th><td>
			<label><input type="checkbox" name="koshas_founder" value="1" <?php checked( get_user_meta( $user->ID, 'koshas_founder', true ), '1' ); ?>> List this person’s articles on the Founder page</label>
		</td></tr>
		<?php endif; ?>
	</table>
	<script>
	window.addEventListener('load', function () {
		var id = document.getElementById('koshas-photo'), view = document.getElementById('koshas-photo-view'), clear = document.getElementById('koshas-photo-clear'), frame;
		function set(value, url) { id.value = value; view.src = url; view.style.display = url ? 'block' : 'none'; clear.style.display = url ? 'inline' : 'none'; }
		document.getElementById('koshas-photo-pick').addEventListener('click', function () {
			if (!frame) {
				frame = wp.media({ title: 'Choose a photo', button: { text: 'Use this photo' }, library: { type: 'image' }, multiple: false });
				frame.on('select', function () { var a = frame.state().get('selection').first().toJSON(); set(a.id, (a.sizes && a.sizes.thumbnail ? a.sizes.thumbnail : a).url); });
			}
			frame.open();
		});
		clear.addEventListener('click', function () { set('', ''); });
	});
	</script>
	<?php
}
add_action( 'show_user_profile', 'koshas_profile_fields' );
add_action( 'edit_user_profile', 'koshas_profile_fields' );

function koshas_profile_save( $user_id ) {
	$nonce = isset( $_POST['koshas_profile_nonce'] ) ? sanitize_text_field( wp_unslash( $_POST['koshas_profile_nonce'] ) ) : '';
	if ( ! current_user_can( 'edit_user', $user_id ) || ! wp_verify_nonce( $nonce, 'koshas_profile_' . $user_id ) ) {
		return;
	}
	$photo = isset( $_POST['koshas_photo'] ) ? absint( $_POST['koshas_photo'] ) : 0;
	update_user_meta( $user_id, 'koshas_photo', $photo && wp_attachment_is_image( $photo ) ? $photo : '' );
	update_user_meta( $user_id, 'koshas_role', isset( $_POST['koshas_role'] ) ? sanitize_text_field( wp_unslash( $_POST['koshas_role'] ) ) : '' );
	update_user_meta( $user_id, 'koshas_signature', isset( $_POST['koshas_signature'] ) ? sanitize_text_field( wp_unslash( $_POST['koshas_signature'] ) ) : '' );
	if ( current_user_can( 'edit_users' ) ) {
		if ( ! empty( $_POST['koshas_founder'] ) ) {
			delete_metadata( 'user', 0, 'koshas_founder', '', true ); // Only one founder at a time.
			update_user_meta( $user_id, 'koshas_founder', '1' );
		} else {
			delete_user_meta( $user_id, 'koshas_founder' );
		}
	}
}
add_action( 'personal_options_update', 'koshas_profile_save' );
add_action( 'edit_user_profile_update', 'koshas_profile_save' );

/* ---------- The founder's name in the lettering the client chose ----------
   French Script may not be served as a web font, so this one name is a drawing (assets/images/founder-name.svg).
   Any other name in the style "Signature" is normal text in Rouge Script. The drawing follows a colour or size
   chosen in the editor; when another font is chosen, the name is normal text in that font. */
function koshas_draw_name( $html ) {
	if ( ! preg_match( '/^\s*<(h[1-6]|p)\b([^>]*)>(.*)<\/\1>\s*$/s', $html, $m ) || ! preg_match( '/^\s*shalini\s+chandrasekaran\s*$/i', wp_strip_all_tags( $m[3] ) ) || preg_match( '/has-[\w-]+-font-family|font-family\s*:/', $m[2] . $m[3] ) ) {
		return $html;
	}
	$file = get_template_directory() . '/assets/images/founder-name.svg';
	$draw = is_file( $file ) ? trim( file_get_contents( $file ) ) : '';
	return $draw ? '<' . $m[1] . $m[2] . '>' . preg_replace_callback( '/shalini\s+chandrasekaran/i', function ( $n ) use ( $draw ) {
		return '<span class="koshas-drawn"><span class="screen-reader-text">' . $n[0] . '</span>' . $draw . '</span>';
	}, $m[3] ) . '</' . $m[1] . '>' : $html;
}
foreach ( array( 'core/heading', 'core/paragraph' ) as $koshas_block ) {
	add_filter( 'render_block_' . $koshas_block, function ( $html, $block ) {
		$class = isset( $block['attrs']['className'] ) ? $block['attrs']['className'] : '';
		return false !== strpos( $class, 'is-style-signature' ) ? koshas_draw_name( $html ) : $html;
	}, 10, 2 );
}

/* ---------- Signature: closes the article, before its list of references ---------- */
add_filter( 'render_block_core/post-content', function ( $html ) {
	$post = is_singular( 'post' ) ? get_post( get_queried_object_id() ) : null;
	$name = $post ? trim( (string) get_user_meta( (int) $post->post_author, 'koshas_signature', true ) ) : '';
	if ( ! $html || '' === $name || post_password_required( $post ) ) {
		return $html;
	}
	$role = (string) get_user_meta( (int) $post->post_author, 'koshas_role', true );
	$sign = '<div class="koshas-signed">' . koshas_draw_name( '<p class="is-style-signature">' . esc_html( $name ) . '</p>' ) . ( $role ? '<span class="koshas-eyebrow">' . esc_html( $role ) . '</span>' : '' ) . '</div>';
	$at   = preg_match( '/<div class="[^"]*\bkoshas-references\b/', $html, $m, PREG_OFFSET_CAPTURE ) ? $m[0][1] : strrpos( $html, '</div>' );
	return substr( $html, 0, $at ) . $sign . substr( $html, $at );
} );

/* ---------- "About the author": hidden without a biography; the role sits under the name ---------- */
add_filter( 'render_block', function ( $html, $block ) {
	$class = isset( $block['attrs']['className'] ) ? $block['attrs']['className'] : '';
	if ( 'core/group' !== $block['blockName'] || false === strpos( $class, 'koshas-authorbox' ) || ! is_singular( 'post' ) ) {
		return $html;
	}
	$author = (int) get_post_field( 'post_author', get_queried_object_id() );
	if ( '' === trim( (string) get_the_author_meta( 'description', $author ) ) ) {
		return '';
	}
	$name = esc_html( koshas_public_name( get_the_author_meta( 'display_name', $author ), $author ) );
	$role = (string) get_user_meta( $author, 'koshas_role', true );
	$link = '<a href="' . esc_url( get_author_posts_url( $author ) ) . '">' . $name . '</a>';
	return preg_replace_callback( '/(<p class="wp-block-post-author__name">)(.*?)(<\/p>)/s', function ( $m ) use ( $link, $role ) {
		return $m[1] . $link . ( $role ? '<span class="koshas-role">' . esc_html( $role ) . '</span>' : '' ) . $m[3];
	}, $html, 1 );
}, 10, 2 );
