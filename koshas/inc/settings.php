<?php
/**
 * Koshas > Settings: the few things that are not edited on a page itself.
 * Contact form wording and receiving address, and how the header behaves.
 */
function koshas_setting_defaults() {
	return array(
		'email'         => '',
		'label_name'    => 'Name',
		'label_email'   => 'Email',
		'label_subject' => 'Subject',
		'label_message' => 'Message',
		'button'        => 'Send message',
		'thanks'        => 'Thank you. Your message has been sent.',
		'header'        => 'always',
		'logo'          => 'beside',
	);
}

/* A setting that is empty falls back to its starting text */
function koshas_setting( $key ) {
	$defaults = koshas_setting_defaults();
	$saved    = get_option( 'koshas_settings', array() );
	return is_array( $saved ) && isset( $saved[ $key ] ) && '' !== $saved[ $key ] ? $saved[ $key ] : $defaults[ $key ];
}

/* Where contact messages go: the address chosen here, otherwise the site's administration address */
function koshas_contact_address() {
	$email = koshas_setting( 'email' );
	return is_email( $email ) ? $email : get_option( 'admin_email' );
}

function koshas_settings_clean( $input ) {
	$out = array();
	foreach ( koshas_setting_defaults() as $key => $default ) {
		$out[ $key ] = is_array( $input ) && isset( $input[ $key ] ) && is_string( $input[ $key ] ) ? sanitize_text_field( $input[ $key ] ) : '';
	}
	if ( '' !== $out['email'] && ! is_email( $out['email'] ) ) {
		$old          = get_option( 'koshas_settings', array() );
		$out['email'] = isset( $old['email'] ) ? $old['email'] : '';
		add_settings_error( 'koshas_settings', 'email', 'That email address is not complete, so it was not changed. Everything else is saved.' );
	}
	$out['header'] = in_array( $out['header'], array( 'always', 'plain' ), true ) ? $out['header'] : 'always';
	$out['logo']   = in_array( $out['logo'], array( 'beside', 'original' ), true ) ? $out['logo'] : 'beside';
	return $out;
}

add_action( 'admin_init', function () {
	register_setting( 'koshas_settings', 'koshas_settings', array( 'type' => 'array', 'sanitize_callback' => 'koshas_settings_clean', 'default' => array() ) );
} );

function koshas_settings_page() {
	$fields = array(
		'label_name'    => 'Label above the name',
		'label_email'   => 'Label above the email address',
		'label_subject' => 'Label above the subject',
		'label_message' => 'Label above the message',
		'button'        => 'Button',
		'thanks'        => 'Text after sending',
	);
	$modes  = array(
		'always' => 'Always visible, on every page',
		'plain'  => 'Stays at the top of the page and scrolls away',
	);
	$logos  = array(
		'beside'   => 'Symbol with the name beside it (sharpest in a slim header)',
		'original' => 'Complete original logo, name under the symbol',
	);
	?>
	<div class="wrap">
		<h1>Koshas settings</h1>
		<?php settings_errors(); ?>
		<form method="post" action="options.php">
			<?php settings_fields( 'koshas_settings' ); ?>
			<h2>Header</h2>
			<table class="form-table" role="presentation"><tr><th scope="row">While scrolling</th><td><fieldset><legend class="screen-reader-text">While scrolling</legend>
				<?php foreach ( $modes as $value => $label ) : ?>
				<label><input type="radio" name="koshas_settings[header]" value="<?php echo esc_attr( $value ); ?>" <?php checked( koshas_setting( 'header' ), $value ); ?>> <?php echo esc_html( $label ); ?></label><br>
				<?php endforeach; ?>
			</fieldset></td></tr>
			<tr><th scope="row">Logo</th><td><fieldset><legend class="screen-reader-text">Logo</legend>
				<?php foreach ( $logos as $value => $label ) : ?>
				<label><input type="radio" name="koshas_settings[logo]" value="<?php echo esc_attr( $value ); ?>" <?php checked( koshas_setting( 'logo' ), $value ); ?>> <?php echo esc_html( $label ); ?></label><br>
				<?php endforeach; ?>
			</fieldset></td></tr></table>
			<h2>Contact form</h2>
			<table class="form-table" role="presentation">
				<tr><th scope="row"><label for="koshas-email">Send messages to</label></th><td>
					<input type="email" class="regular-text" id="koshas-email" name="koshas_settings[email]" value="<?php echo esc_attr( koshas_setting( 'email' ) ); ?>" placeholder="<?php echo esc_attr( get_option( 'admin_email' ) ); ?>">
					<p class="description">Visitors never see this address. If it is empty, messages go to <?php echo esc_html( get_option( 'admin_email' ) ); ?>.</p>
				</td></tr>
				<?php foreach ( $fields as $key => $label ) : ?>
				<tr><th scope="row"><label for="koshas-<?php echo esc_attr( $key ); ?>"><?php echo esc_html( $label ); ?></label></th><td>
					<input type="text" class="regular-text" id="koshas-<?php echo esc_attr( $key ); ?>" name="koshas_settings[<?php echo esc_attr( $key ); ?>]" value="<?php echo esc_attr( koshas_setting( $key ) ); ?>">
				</td></tr>
				<?php endforeach; ?>
			</table>
			<?php submit_button(); ?>
		</form>
	</div>
	<?php
}

/*
 * The supplied logo, set wide for the slim header: the symbol with its TM, and beside it the name in the
 * client's own lettering with its TM, drawn as a vector from the same artwork. Nothing is redrawn or recoloured.
 * If a different logo is chosen in the editor, that logo shows as it is.
 */
add_filter( 'render_block_core/site-logo', function ( $html ) {
	$images = (array) get_option( 'koshas_images', array() );
	$ours   = array_filter( array( $images['koshas-collective-logo.jpg'] ?? 0, $images['koshas-collective-logo-screen.png'] ?? 0 ) );
	if ( 'beside' !== koshas_setting( 'logo' ) || ! in_array( (int) get_option( 'site_logo' ), array_map( 'intval', $ours ), true ) ) {
		return $html;
	}
	$base = get_theme_file_uri( 'assets/images/koshas-collective-' );
	$set  = array();
	foreach ( array( '1' => 64, '1.25' => 80, '1.5' => 96, '2' => 128, '3' => 192 ) as $density => $height ) {
		$set[] = $base . 'symbol-' . $height . '.png ' . $density . 'x';
	}
	$pair = '<img class="koshas-symbol" src="' . esc_url( $base . 'symbol-128.png' ) . '" srcset="' . esc_attr( implode( ', ', $set ) ) . '" width="54" height="64" alt="">'
		. '<img class="koshas-name" src="' . esc_url( $base . 'name.svg' ) . '" width="166" height="45" alt="Koshas Collective">';
	$html = preg_replace( '/<img[^>]*>/', $pair, $html, 1 );
	return str_replace( 'wp-block-site-logo', 'wp-block-site-logo koshas-lockup', $html );
} );
