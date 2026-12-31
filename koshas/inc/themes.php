<?php
/**
 * Themes are the categories under Posts > Categories. Each can have its own banner picture and line icon there.
 */
function koshas_icons() {
	return array(
		'compass' => array( 'Compass', '<path d="M12 3a9 9 0 100 18 9 9 0 000-18zM15.5 8.5l-2 5-5 2 2-5z"/>' ),
		'mind' => array( 'Connections', '<circle cx="12" cy="5" r="2.5"/><circle cx="5" cy="18" r="2.5"/><circle cx="19" cy="18" r="2.5"/><path d="M10.8 7.2L6.2 15.8M13.2 7.2l4.6 8.6M7.5 18h9"/>' ),
		'work' => array( 'Briefcase', '<path d="M4 8h16v11H4zM9 8V5h6v3M4 13h16M12 12v2"/>' ),
		'people' => array( 'People', '<path d="M9 11a3 3 0 100-6 3 3 0 000 6zM3 20c0-3.5 2.7-6 6-6s6 2.5 6 6M17 10a2.5 2.5 0 100-5 2.5 2.5 0 000 5zM17 14c2.7.3 4 2.4 4 5"/>' ),
		'whole' => array( 'Wholeness', '<path d="M3 3h18v18H3zM12 3v18M3 12h18"/><circle cx="12" cy="12" r="9"/>' ),
		'book' => array( 'Open book', '<path d="M12 6c-2.5-1.7-5.5-2-9-2v14c3.5 0 6.5.3 9 2 2.5-1.7 5.5-2 9-2V4c-3.5 0-6.5.3-9 2zM12 6v14"/>' ),
		'pen' => array( 'Pen', '<path d="M4 20l1-5L16 4l4 4L9 19zM13.5 6.5l4 4"/>' ),
		'arch' => array( 'Archway', '<path d="M4 20V11a8 8 0 0116 0v9M8 20v-9a4 4 0 018 0v9M2 20h20"/>' ),
		'leaf' => array( 'Leaf', '<path d="M5 19C4 10 10 5 20 4c0 10-5 16-13 14M5 19c2-5 5-8 10-10"/>' ),
		'scales' => array( 'Scales', '<path d="M12 4v16M7 20h10M5 7h14M5 7l-3 7h6zM19 7l-3 7h6z"/>' ),
		'light' => array( 'Light', '<path d="M9 18h6M10 21h4M12 3a6 6 0 00-3.5 10.9V16h7v-2.1A6 6 0 0012 3z"/>' ),
		'home' => array( 'House', '<path d="M3 11l9-7 9 7M5 9.5V20h14V9.5M10 20v-6h4v6"/>' ),
	);
}
function koshas_icon_svg( $key ) {
	$icons = koshas_icons();
	return isset( $icons[ $key ] ) ? '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="#000" stroke-width="1.2" stroke-linejoin="round" stroke-linecap="round">' . $icons[ $key ][1] . '</svg>' : '';
}

/* ---------- On the website ---------- */
add_action( 'wp_enqueue_scripts', function () {
	$css = '';
	foreach ( get_terms( array( 'taxonomy' => 'category', 'hide_empty' => false, 'meta_key' => 'koshas_icon' ) ) as $term ) {
		$svg = koshas_icon_svg( (string) get_term_meta( $term->term_id, 'koshas_icon', true ) );
		if ( $svg ) {
			$css .= '.koshas-cats li.cat-item-' . (int) $term->term_id . '{--i:url("data:image/svg+xml,' . rawurlencode( $svg ) . '")}';
		}
	}
	// A sub-theme without a picture of its own uses the picture of its theme.
	$term = is_category() ? get_queried_object() : null;
	while ( $term instanceof WP_Term ) {
		$picture = wp_get_attachment_image_url( (int) get_term_meta( $term->term_id, 'koshas_picture', true ), 'large' );
		if ( $picture ) {
			$css .= '.koshas-pagehero{--koshas-theme-picture:url("' . esc_url_raw( $picture ) . '")}.koshas-pagehero::after{background-position:50% 50%}';
			break;
		}
		$term = $term->parent ? get_term( $term->parent, 'category' ) : null;
	}
	if ( $css ) {
		wp_add_inline_style( 'koshas-style', $css );
	}
}, 20 );

/* ---------- Fields on Posts > Categories ---------- */
function koshas_theme_inputs( $term_id ) {
	$picture = $term_id ? (int) get_term_meta( $term_id, 'koshas_picture', true ) : 0;
	$url     = $picture ? wp_get_attachment_image_url( $picture, 'medium' ) : '';
	$chosen  = $term_id ? (string) get_term_meta( $term_id, 'koshas_icon', true ) : '';
	wp_nonce_field( 'koshas_theme', 'koshas_theme_nonce' );
	?>
	<div class="koshas-pick">
		<p style="margin-top:0"><strong>Banner picture</strong></p>
		<img src="<?php echo esc_url( $url ); ?>" alt="" style="display:<?php echo $url ? 'block' : 'none'; ?>;width:220px;height:130px;object-fit:cover;margin-bottom:8px">
		<input type="hidden" name="koshas_picture" value="<?php echo $picture ? (int) $picture : ''; ?>">
		<button type="button" class="button" data-pick>Choose picture</button>
		<button type="button" class="button-link" data-clear style="margin-left:10px;display:<?php echo $url ? 'inline' : 'none'; ?>">Remove</button>
		<p class="description">Shown at the right of the banner. A sub-theme without a picture uses the one of its theme.</p>
	</div>
	<fieldset style="margin-top:18px"><legend><strong>Icon</strong></legend>
		<style>.koshas-icons{display:flex;flex-wrap:wrap;gap:8px;margin:8px 0;max-width:640px}.koshas-icons .koshas-icon{display:flex;flex-direction:column;align-items:center;justify-content:space-between;gap:8px;box-sizing:border-box;width:92px;height:96px;margin:0;padding:10px 4px;border:1px solid #c3c4c7;background:#fff;font-size:12px;font-weight:400;line-height:1.2;cursor:pointer}.koshas-icon svg,.koshas-icon i{display:block;flex:none;width:28px;height:28px}.koshas-icons .koshas-icon input{margin:0}.koshas-icons .koshas-icon:has(:checked){border-color:#762f3d;box-shadow:0 0 0 1px #762f3d}</style>
		<div class="koshas-icons">
			<label class="koshas-icon"><i></i>Automatic<input type="radio" name="koshas_icon" value="" <?php checked( $chosen, '' ); ?>></label>
			<?php foreach ( koshas_icons() as $key => $icon ) : ?>
			<label class="koshas-icon"><?php echo koshas_icon_svg( $key ); // phpcs:ignore -- fixed drawings from this file. ?><?php echo esc_html( $icon[0] ); ?><input type="radio" name="koshas_icon" value="<?php echo esc_attr( $key ); ?>" <?php checked( $chosen, $key ); ?>></label>
			<?php endforeach; ?>
		</div>
		<p class="description">Shown in “Explore by theme”, for main themes.</p>
	</fieldset>
	<?php
}
add_action( 'category_add_form_fields', function () {
	echo '<div class="form-field">';
	koshas_theme_inputs( 0 );
	echo '</div>';
} );
add_action( 'category_edit_form_fields', function ( $term ) {
	echo '<tr class="form-field"><th scope="row">On the website</th><td>';
	koshas_theme_inputs( $term->term_id );
	echo '</td></tr>';
} );

add_action( 'admin_enqueue_scripts', function () {
	$screen = get_current_screen();
	if ( ! $screen || 'category' !== $screen->taxonomy ) {
		return;
	}
	wp_enqueue_media();
	wp_add_inline_script( 'media-editor', <<<'JS'
document.addEventListener('click', function (e) {
	var pick = e.target.closest('.koshas-pick [data-pick]'), clear = e.target.closest('.koshas-pick [data-clear]');
	if (!pick && !clear) { return; }
	var box = e.target.closest('.koshas-pick'), id = box.querySelector('input'), view = box.querySelector('img'), remove = box.querySelector('[data-clear]');
	function set(value, url) { id.value = value; view.src = url; view.style.display = url ? 'block' : 'none'; remove.style.display = url ? 'inline' : 'none'; }
	if (clear) { set('', ''); return; }
	var frame = wp.media({ title: 'Choose a picture', button: { text: 'Use this picture' }, library: { type: 'image' }, multiple: false });
	frame.on('select', function () { var a = frame.state().get('selection').first().toJSON(); set(a.id, (a.sizes && a.sizes.medium ? a.sizes.medium : a).url); });
	frame.open();
});
// WordPress adds a category without reloading the page: empty the picture for the next one.
jQuery(document).ajaxSuccess(function (e, xhr, options) {
	if (typeof options.data === 'string' && options.data.indexOf('action=add-tag') !== -1 && xhr.responseText.indexOf('wp_error') === -1) {
		var button = document.querySelector('#addtag [data-clear]');
		if (button) { button.click(); }
	}
});
JS
	);
} );

function koshas_theme_save( $term_id ) {
	$nonce = isset( $_POST['koshas_theme_nonce'] ) ? sanitize_text_field( wp_unslash( $_POST['koshas_theme_nonce'] ) ) : '';
	if ( ! wp_verify_nonce( $nonce, 'koshas_theme' ) || ! current_user_can( 'edit_term', $term_id ) ) {
		return;
	}
	$picture = isset( $_POST['koshas_picture'] ) ? absint( $_POST['koshas_picture'] ) : 0;
	$icon    = isset( $_POST['koshas_icon'] ) ? sanitize_key( wp_unslash( $_POST['koshas_icon'] ) ) : '';
	$values  = array(
		'koshas_picture' => $picture && wp_attachment_is_image( $picture ) ? $picture : '',
		'koshas_icon'    => array_key_exists( $icon, koshas_icons() ) ? $icon : '',
	);
	foreach ( $values as $key => $value ) {
		if ( $value ) {
			update_term_meta( $term_id, $key, $value );
		} else {
			delete_term_meta( $term_id, $key );
		}
	}
}
add_action( 'created_category', 'koshas_theme_save' );
add_action( 'edited_category', 'koshas_theme_save' );
