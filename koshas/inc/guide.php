<?php
/**
 * Koshas > Guide: how to change every part of the website, with a button that opens the right screen.
 * Also a small "start here" box on the Dashboard.
 */

/* Address of a page in the page editor, or the list of pages if it does not exist any more */
function koshas_guide_page( $slug ) {
	$page = 'home' === $slug ? get_post( (int) get_option( 'page_on_front' ) ) : get_page_by_path( $slug );
	return $page ? admin_url( 'post.php?post=' . $page->ID . '&action=edit' ) : admin_url( 'edit.php?post_type=page' );
}

/* Address of a part of the design in the Site Editor */
function koshas_guide_site( $type, $name ) {
	return admin_url( 'site-editor.php?postType=' . $type . '&postId=' . rawurlencode( get_stylesheet() . '//' . $name ) . '&canvas=edit' );
}

/* Address of a menu, or the list of menus */
function koshas_guide_menu( $option ) {
	$id = (int) get_option( $option );
	return $id && 'wp_navigation' === get_post_type( $id ) ? admin_url( 'site-editor.php?postType=wp_navigation&postId=' . $id . '&canvas=edit' ) : admin_url( 'site-editor.php?p=' . rawurlencode( '/navigation' ) );
}

/* Each task: title, steps, button text, address, who may do it */
function koshas_guide_tasks() {
	$founder = koshas_founder_id();
	return array(
		'Articles'            => array(
			array( 'Write an article', array( 'Type the title, then the text below it.', 'On the right, under Post, choose Categories: one theme and one sub-theme.', 'Add a Featured image and an Excerpt (the summary under the title).', 'Click Publish, at the top right, and Publish again.' ), 'Write an article', admin_url( 'post-new.php' ), 'edit_posts' ),
			array( 'Change or remove an article', array( 'Click the title of the article.', 'Change what you like, then click Save.', 'To remove it: in the list, point at the title and click Trash. It stays in the Trash for 30 days.' ), 'Open all articles', admin_url( 'edit.php' ), 'edit_posts' ),
			array( 'Change how the text looks', array( 'Open an article or page and select the words, as in Word.', 'In the bar above: B is bold, I is italic, U is underline, and Aa has the font, size and colours.', 'The lines in the bar align the text left, centre, right or on both sides.', 'To go back: click Aa, then “Remove all formatting”.' ), 'Open all articles', admin_url( 'edit.php' ), 'edit_posts' ),
			array( 'Choose the featured article on Home', array( 'Point at the article in the list and click Quick Edit.', 'Tick “Make this post sticky” and click Update.', 'Do the same for the old one and take its tick away. With no tick anywhere, the newest article is featured.' ), 'Open all articles', admin_url( 'edit.php' ), 'edit_others_posts' ),
		),
		'Themes'              => array(
			array( 'Rename a theme or change its text', array( 'Click the name of the theme.', 'Change the Name. The Description is the text on the theme’s own page.', 'Click Update at the bottom.' ), 'Open themes', admin_url( 'edit-tags.php?taxonomy=category' ), 'manage_categories' ),
			array( 'Add a sub-theme', array( 'Type the Name on the left.', 'Under Parent Category, choose the theme it belongs to.', 'Click Add Category. It appears on the theme’s page by itself.' ), 'Open themes', admin_url( 'edit-tags.php?taxonomy=category' ), 'manage_categories' ),
			array( 'Change a theme’s picture or icon', array( 'Click the name of the theme and scroll to “On the website”.', 'Choose picture, or click one of the icons.', 'Click Update at the bottom.' ), 'Open themes', admin_url( 'edit-tags.php?taxonomy=category' ), 'manage_categories' ),
		),
		'Pages'               => array(
			array( 'Home', array( 'Click any text and type.', 'For the banner: click the picture, then Replace in the small bar above it.', 'Click Save.' ), 'Edit Home', koshas_guide_page( 'home' ), 'edit_pages' ),
			array( 'About', array( 'Click any text and type. Click a picture, then Replace.', 'The line under the page title is the Excerpt, on the right.', 'Click Save.' ), 'Edit About', koshas_guide_page( 'about' ), 'edit_pages' ),
			array( 'Founder', array( 'Click the name, the text or the portrait to change it.', 'The name is in the signature style: just type over it.', 'Click Save.' ), 'Edit Founder', koshas_guide_page( 'founder' ), 'edit_pages' ),
			array( 'Connect and Privacy Policy', array( 'Choose the page in the list.', 'Click any text and type, then Save.' ), 'Open all pages', admin_url( 'edit.php?post_type=page' ), 'edit_pages' ),
			array( 'Text at the top of Perspectives', array( 'WordPress fills this page by itself, so its text is kept in the design.', 'Click the text, type, then click Save twice.' ), 'Edit Perspectives', koshas_guide_site( 'wp_template', 'home' ), 'edit_theme_options' ),
			array( 'Add a new page', array( 'Choose “Koshas full pages” and one of the ready-made designs.', 'Type the title and change the text.', 'Click Publish. Then add the page to the menu.' ), 'Add a page', admin_url( 'post-new.php?post_type=page' ), 'edit_pages' ),
		),
		'Menu, footer, logo'  => array(
			array( 'Menu at the top', array( 'Click a name in the menu to change it.', 'Click + to add a page.', 'Click Save.' ), 'Edit the menu', koshas_guide_menu( 'koshas_nav_main' ), 'edit_theme_options' ),
			array( 'Menu in the footer', array( 'Works like the menu at the top.' ), 'Edit the footer menu', koshas_guide_menu( 'koshas_nav_footer' ), 'edit_theme_options' ),
			array( 'Social links', array( 'Click LinkedIn or Instagram at the bottom.', 'Type or paste your address and press Enter.', 'Click Save.' ), 'Edit the footer', koshas_guide_site( 'wp_template_part', 'footer' ), 'edit_theme_options' ),
			array( 'Logo and header', array( 'Choose how the logo is shown, and whether the header stays visible while scrolling.', 'Click Save Changes.' ), 'Open settings', admin_url( 'admin.php?page=koshas-settings' ), 'manage_options' ),
		),
		'People and messages' => array(
			array( 'Your name, photo, biography and signature', array( 'Biographical Info is the text under your articles.', 'Photo, Role and Signature are at the bottom.', 'Click Update Profile.' ), 'Open the profile', $founder && get_current_user_id() !== $founder ? admin_url( 'user-edit.php?user_id=' . $founder ) : admin_url( 'profile.php' ), 'edit_posts' ),
			array( 'Add another author', array( 'Fill in a username, an email address and a name.', 'Under Role, choose Author.', 'Click Add User. The person receives an email and sets a password.' ), 'Add an author', admin_url( 'user-new.php' ), 'create_users' ),
			array( 'Contact form', array( 'Type the address where messages should arrive.', 'Change the labels, the button and the thank-you text.', 'Click Save Changes.' ), 'Open settings', admin_url( 'admin.php?page=koshas-settings' ), 'manage_options' ),
		),
		'Looking after it'    => array(
			array( 'Undo a mistake', array( 'Open the article or page. On the right, click Revisions.', 'Choose an earlier version and click Restore.', 'Something in the Trash: open the list, click Trash, then Restore.' ), 'Open all pages', admin_url( 'edit.php?post_type=page' ), 'edit_pages' ),
			array( 'Updates', array( 'About once a month: check that a recent backup exists at Hostinger.', 'Then update what is listed, and look at the website.' ), 'Open updates', admin_url( 'update-core.php' ), 'update_core' ),
			array( 'Colours and letters', array( 'Click Browse styles to see the ready-made looks.', 'Click one to try it. Nothing changes for visitors until you click Save.' ), 'Open styles', admin_url( 'site-editor.php?p=' . rawurlencode( '/styles' ) ), 'edit_theme_options' ),
		),
	);
}

add_action( 'admin_menu', function () {
	add_menu_page( 'Koshas guide', 'Koshas', 'edit_posts', 'koshas', 'koshas_guide_page_view', 'dashicons-book-alt', 3 );
	add_submenu_page( 'koshas', 'Koshas guide', 'Guide', 'edit_posts', 'koshas', 'koshas_guide_page_view' );
	add_submenu_page( 'koshas', 'Koshas settings', 'Settings', 'manage_options', 'koshas-settings', 'koshas_settings_page' );
} );

function koshas_guide_page_view() {
	$groups = array();
	foreach ( koshas_guide_tasks() as $group => $tasks ) {
		$tasks = array_filter( $tasks, function ( $task ) {
			return current_user_can( $task[4] );
		} );
		if ( $tasks ) {
			$groups[ $group ] = $tasks;
		}
	}
	?>
	<div class="wrap koshas-guide">
		<style>
		.koshas-guide{max-width:1180px}
		.koshas-guide h1{font:500 30px/1.3 Georgia,serif;color:#0d1d2c;padding:12px 0 4px}
		.koshas-guide>p{max-width:46em;margin:0 0 18px;font-size:15px;line-height:1.6}
		.koshas-guide nav{display:flex;flex-wrap:wrap;gap:8px;margin:0 0 8px}
		.koshas-guide nav a{padding:7px 14px;border:1px solid #b69a62;border-radius:2px;background:#fff;color:#0d1d2c;text-decoration:none}
		.koshas-guide nav a:is(:hover,:focus){background:#0d1d2c;color:#fff}
		.koshas-guide h2{margin:30px 0 12px;padding-bottom:8px;border-bottom:1px solid #b69a62;font:500 21px/1.3 Georgia,serif;color:#762f3d;scroll-margin-top:46px}
		.koshas-guide-grid{display:grid;grid-template-columns:repeat(auto-fill,minmax(300px,1fr));gap:16px}
		.koshas-guide-card{display:flex;flex-direction:column;padding:18px 20px 20px;border:1px solid #dcd5c4;background:#fff}
		.koshas-guide-card h3{margin:0 0 8px;font-size:15px;line-height:1.4;color:#0d1d2c}
		.koshas-guide-card ol{flex:1;margin:0 0 16px 18px}
		.koshas-guide-card li{margin:0 0 6px;font-size:13.5px;line-height:1.5}
		.koshas-guide-card .button{align-self:flex-start;border-color:#0d1d2c;background:#0d1d2c;color:#fff}
		.koshas-guide-card .button:is(:hover,:focus){border-color:#762f3d;background:#762f3d;color:#fff}
		</style>
		<h1>How to change your website</h1>
		<p>Each box is one task. Read the steps, then click the button: it opens the right screen. Nothing reaches visitors until you click Publish, Save or Update.</p>
		<nav aria-label="Topics">
			<?php foreach ( array_keys( $groups ) as $group ) : ?>
			<a href="#<?php echo esc_attr( sanitize_title( $group ) ); ?>"><?php echo esc_html( $group ); ?></a>
			<?php endforeach; ?>
		</nav>
		<?php foreach ( $groups as $group => $tasks ) : ?>
		<h2 id="<?php echo esc_attr( sanitize_title( $group ) ); ?>"><?php echo esc_html( $group ); ?></h2>
		<div class="koshas-guide-grid">
			<?php foreach ( $tasks as $task ) : ?>
			<div class="koshas-guide-card">
				<h3><?php echo esc_html( $task[0] ); ?></h3>
				<ol>
					<?php foreach ( $task[1] as $step ) : ?>
					<li><?php echo esc_html( $step ); ?></li>
					<?php endforeach; ?>
				</ol>
				<a class="button" href="<?php echo esc_url( $task[3] ); ?>"><?php echo esc_html( $task[2] ); ?></a>
			</div>
			<?php endforeach; ?>
		</div>
		<?php endforeach; ?>
	</div>
	<?php
}

/* ---------- The box on the Dashboard ---------- */
add_action( 'wp_dashboard_setup', function () {
	if ( current_user_can( 'edit_posts' ) ) {
		wp_add_dashboard_widget( 'koshas_start', 'Koshas Collective: start here', 'koshas_start_box', null, null, 'normal', 'high' );
	}
} );
function koshas_start_box() {
	$links = array(
		array( 'Write an article', admin_url( 'post-new.php' ), 'edit_posts' ),
		array( 'Edit Home', koshas_guide_page( 'home' ), 'edit_pages' ),
		array( 'Change themes', admin_url( 'edit-tags.php?taxonomy=category' ), 'manage_categories' ),
		array( 'Edit the menu', koshas_guide_menu( 'koshas_nav_main' ), 'edit_theme_options' ),
	);
	echo '<p>What would you like to do?</p><p style="display:flex;flex-wrap:wrap;gap:8px">';
	foreach ( $links as $link ) {
		if ( current_user_can( $link[2] ) ) {
			echo '<a class="button" href="' . esc_url( $link[1] ) . '">' . esc_html( $link[0] ) . '</a>';
		}
	}
	echo '</p><p><a class="button button-primary" href="' . esc_url( admin_url( 'admin.php?page=koshas' ) ) . '">Open the full guide</a></p>';
}
