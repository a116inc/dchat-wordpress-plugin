<?php
/**
 * Plugin Name:       dChat Webchat
 * Plugin URI:        https://github.com/a116inc/dchat-wordpress-plugin
 * Description:       Embeds the dChat webchat widget on your site. Set your channel slug under Settings → dChat Webchat.
 * Version:           1.0.0
 * Requires at least: 5.0
 * Requires PHP:      7.4
 * Author:            dChat
 * Author URI:        https://dchat.com.br
 * License:           GPL v2 or later
 * License URI:       https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain:       dchat-webchat
 * Domain Path:       /languages
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}

if ( ! defined( 'DCHAT_WEBCHAT_BASE_URL' ) ) {
	define( 'DCHAT_WEBCHAT_BASE_URL', 'https://sistema.dchat.com.br' );
}

/**
 * Loads the plugin's translation files from its own languages directory.
 */
function dchat_webchat_load_textdomain(): void {
	load_plugin_textdomain(
		'dchat-webchat',
		false,
		dirname( plugin_basename( __FILE__ ) ) . '/languages'
	);
}
add_action( 'plugins_loaded', 'dchat_webchat_load_textdomain' );

/**
 * Registers the plugin's single setting (the dChat channel slug) with the
 * Settings API.
 */
function dchat_webchat_register_settings(): void {
	register_setting(
		'dchat_webchat',
		'dchat_webchat_slug',
		array(
			'type'              => 'string',
			'sanitize_callback' => 'sanitize_text_field',
			'default'           => '',
		)
	);

	add_settings_section(
		'dchat_webchat_main_section',
		__( 'Widget Settings', 'dchat-webchat' ),
		'dchat_webchat_render_section_description',
		'dchat_webchat'
	);

	add_settings_field(
		'dchat_webchat_slug',
		__( 'Channel Slug', 'dchat-webchat' ),
		'dchat_webchat_render_slug_field',
		'dchat_webchat',
		'dchat_webchat_main_section'
	);
}
add_action( 'admin_init', 'dchat_webchat_register_settings' );

/**
 * Adds the "dChat Webchat" entry under the Settings menu.
 */
function dchat_webchat_add_settings_page(): void {
	add_options_page(
		__( 'dChat Webchat', 'dchat-webchat' ),
		__( 'dChat Webchat', 'dchat-webchat' ),
		'manage_options',
		'dchat_webchat',
		'dchat_webchat_render_settings_page'
	);
}
add_action( 'admin_menu', 'dchat_webchat_add_settings_page' );

/**
 * Renders the description shown above the settings field.
 */
function dchat_webchat_render_section_description(): void {
	echo '<p>' . esc_html__( 'Enter the channel slug for the webchat widget you want to embed on this site.', 'dchat-webchat' ) . '</p>';
	echo '<p>' . esc_html__( 'You can find it in dChat under the channel\'s settings screen, where dChat already shows you an embed snippet for that channel.', 'dchat-webchat' ) . '</p>';
}

/**
 * Renders the text input for the channel slug setting.
 */
function dchat_webchat_render_slug_field(): void {
	$slug = get_option( 'dchat_webchat_slug', '' );
	?>
	<input
		type="text"
		id="dchat_webchat_slug"
		name="dchat_webchat_slug"
		value="<?php echo esc_attr( $slug ); ?>"
		class="regular-text"
	/>
	<?php
}

/**
 * Renders the plugin's settings page.
 */
function dchat_webchat_render_settings_page(): void {
	if ( ! current_user_can( 'manage_options' ) ) {
		return;
	}
	?>
	<div class="wrap">
		<h1><?php echo esc_html( get_admin_page_title() ); ?></h1>
		<form action="options.php" method="post">
			<?php
			settings_fields( 'dchat_webchat' );
			do_settings_sections( 'dchat_webchat' );
			submit_button();
			?>
		</form>
	</div>
	<?php
}

/**
 * Prints the dChat webchat widget script tag in the site footer when a
 * channel slug has been configured.
 */
function dchat_webchat_render_widget(): void {
	$slug = get_option( 'dchat_webchat_slug', '' );

	if ( empty( $slug ) ) {
		return;
	}

	printf(
		'<script src="%s/webchat/widget.js" data-channel="%s"></script>' . "\n",
		esc_url( DCHAT_WEBCHAT_BASE_URL ),
		esc_attr( $slug )
	);
}
add_action( 'wp_footer', 'dchat_webchat_render_widget' );
