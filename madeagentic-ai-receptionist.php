<?php
/**
 * Plugin Name: MadeAgentic AI Receptionist
 * Description: AI receptionist for your website and phone. Adds your MadeAgentic website chatbot to every page with one line.
 * Version: 1.0.0
 * Requires at least: 6.0
 * Requires PHP: 7.4
 * Author: MadeAgentic
 * Author URI: https://madeagentic.com
 * License: GPLv2 or later
 * License URI: https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain: madeagentic-ai-receptionist
 *
 * @package MadeAgentic_AI_Receptionist
 */

defined( 'ABSPATH' ) || exit;

define( 'MADEAGENTIC_AI_RECEPTIONIST_VERSION', '1.0.0' );
define( 'MADEAGENTIC_AI_RECEPTIONIST_AGENT_ID_OPTION', 'madeagentic_ai_receptionist_agent_id' );
define( 'MADEAGENTIC_AI_RECEPTIONIST_EXCLUDED_OPTION', 'madeagentic_ai_receptionist_excluded_pages' );
define( 'MADEAGENTIC_AI_RECEPTIONIST_WIDGET_HANDLE', 'madeagentic-ai-receptionist' );

/**
 * Agent public ids look like ag_ followed by 32 hex characters.
 *
 * @param string $agent_id Candidate agent id.
 * @return bool
 */
function madeagentic_ai_receptionist_is_valid_agent_id( $agent_id ) {
	return (bool) preg_match( '/^ag_[0-9a-f]{32}$/', (string) $agent_id );
}

/**
 * Registered agent id, or an empty string.
 *
 * @return string
 */
function madeagentic_ai_receptionist_agent_id() {
	$agent_id = (string) get_option( MADEAGENTIC_AI_RECEPTIONIST_AGENT_ID_OPTION, '' );
	return madeagentic_ai_receptionist_is_valid_agent_id( $agent_id ) ? $agent_id : '';
}

/**
 * Page ids where the widget must stay hidden.
 *
 * @return int[]
 */
function madeagentic_ai_receptionist_excluded_pages() {
	$pages = get_option( MADEAGENTIC_AI_RECEPTIONIST_EXCLUDED_OPTION, array() );
	return is_array( $pages ) ? array_map( 'absint', $pages ) : array();
}

/**
 * Keep the previous value when the new one is not a valid agent id, and say why.
 *
 * @param mixed $value Submitted value.
 * @return string
 */
function madeagentic_ai_receptionist_sanitize_agent_id( $value ) {
	$value    = trim( (string) $value );
	$previous = (string) get_option( MADEAGENTIC_AI_RECEPTIONIST_AGENT_ID_OPTION, '' );

	if ( '' === $value ) {
		return '';
	}
	if ( madeagentic_ai_receptionist_is_valid_agent_id( $value ) ) {
		return $value;
	}

	add_settings_error(
		MADEAGENTIC_AI_RECEPTIONIST_AGENT_ID_OPTION,
		'madeagentic_ai_receptionist_invalid_agent_id',
		__( 'That is not an agent ID. Paste the full ID that starts with ag_.', 'madeagentic-ai-receptionist' )
	);
	return $previous;
}

/**
 * Store only real page ids.
 *
 * @param mixed $value Submitted value.
 * @return int[]
 */
function madeagentic_ai_receptionist_sanitize_excluded_pages( $value ) {
	$pages = array_filter( array_map( 'absint', (array) $value ) );
	return array_values( array_unique( $pages ) );
}

/**
 * Settings, saved through the WordPress settings API.
 */
function madeagentic_ai_receptionist_register_settings() {
	register_setting(
		'madeagentic_ai_receptionist',
		MADEAGENTIC_AI_RECEPTIONIST_AGENT_ID_OPTION,
		array(
			'type'              => 'string',
			'default'           => '',
			'sanitize_callback' => 'madeagentic_ai_receptionist_sanitize_agent_id',
		)
	);
	register_setting(
		'madeagentic_ai_receptionist',
		MADEAGENTIC_AI_RECEPTIONIST_EXCLUDED_OPTION,
		array(
			'type'              => 'array',
			'default'           => array(),
			'sanitize_callback' => 'madeagentic_ai_receptionist_sanitize_excluded_pages',
		)
	);
}
add_action( 'admin_init', 'madeagentic_ai_receptionist_register_settings' );

/**
 * Settings page under Settings.
 */
function madeagentic_ai_receptionist_admin_menu() {
	add_options_page(
		__( 'AI Receptionist', 'madeagentic-ai-receptionist' ),
		__( 'AI Receptionist', 'madeagentic-ai-receptionist' ),
		'manage_options',
		'madeagentic-ai-receptionist',
		'madeagentic_ai_receptionist_settings_page'
	);
}
add_action( 'admin_menu', 'madeagentic_ai_receptionist_admin_menu' );

/**
 * Link to the settings page from the plugins list.
 *
 * @param string[] $links Existing action links.
 * @return string[]
 */
function madeagentic_ai_receptionist_action_links( $links ) {
	$links[] = '<a href="' . esc_url( admin_url( 'options-general.php?page=madeagentic-ai-receptionist' ) ) . '">' . esc_html__( 'Settings', 'madeagentic-ai-receptionist' ) . '</a>';
	return $links;
}
add_filter( 'plugin_action_links_' . plugin_basename( __FILE__ ), 'madeagentic_ai_receptionist_action_links' );

/**
 * Settings page: two ways to connect an agent, then the pages to exclude.
 */
function madeagentic_ai_receptionist_settings_page() {
	if ( ! current_user_can( 'manage_options' ) ) {
		return;
	}

	$agent_id   = (string) get_option( MADEAGENTIC_AI_RECEPTIONIST_AGENT_ID_OPTION, '' );
	$site_url   = home_url( '/' );
	$build_url  = add_query_arg(
		array(
			'ref'    => 'wp',
			'domain' => (string) wp_parse_url( $site_url, PHP_URL_HOST ),
		),
		'https://madeagentic.com/generate'
	);
	$pages      = get_pages( array( 'sort_column' => 'post_title' ) );
	$excluded   = madeagentic_ai_receptionist_excluded_pages();
	$agent_ok   = madeagentic_ai_receptionist_is_valid_agent_id( $agent_id );
	?>
	<div class="wrap">
		<h1><?php esc_html_e( 'AI Receptionist', 'madeagentic-ai-receptionist' ); ?></h1>
		<p><?php esc_html_e( 'Put your MadeAgentic website chatbot on this site. It answers visitors, qualifies enquiries and books calls.', 'madeagentic-ai-receptionist' ); ?></p>

		<form action="options.php" method="post">
			<?php settings_fields( 'madeagentic_ai_receptionist' ); ?>

			<h2><?php esc_html_e( 'Build my agent from this site', 'madeagentic-ai-receptionist' ); ?></h2>
			<p><?php esc_html_e( 'Open the builder with this site already filled in. Sign up, then paste the agent ID here.', 'madeagentic-ai-receptionist' ); ?></p>
			<p>
				<a class="button button-primary" href="<?php echo esc_url( $build_url ); ?>" target="_blank" rel="noopener noreferrer">
					<?php esc_html_e( 'Build my agent from this site', 'madeagentic-ai-receptionist' ); ?>
				</a>
			</p>

			<h2><?php esc_html_e( 'Connect an agent', 'madeagentic-ai-receptionist' ); ?></h2>
			<p><label for="madeagentic-ai-receptionist-agent-id"><strong><?php esc_html_e( 'Agent ID', 'madeagentic-ai-receptionist' ); ?></strong></label></p>
			<p>
				<input
					type="text"
					class="regular-text code"
					id="madeagentic-ai-receptionist-agent-id"
					name="<?php echo esc_attr( MADEAGENTIC_AI_RECEPTIONIST_AGENT_ID_OPTION ); ?>"
					value="<?php echo esc_attr( $agent_id ); ?>"
					placeholder="ag_00000000000000000000000000000000"
					autocomplete="off"
				/>
			</p>
			<p class="description">
				<?php esc_html_e( 'Paste an existing agent ID, or the one from the builder. Find it in your MadeAgentic dashboard.', 'madeagentic-ai-receptionist' ); ?>
			</p>
			<?php if ( '' !== $agent_id && ! $agent_ok ) : ?>
				<p class="notice notice-error inline"><?php esc_html_e( 'This agent ID is not valid. It starts with ag_ and has 32 more characters.', 'madeagentic-ai-receptionist' ); ?></p>
			<?php endif; ?>

			<h2><?php esc_html_e( 'Pages without the widget', 'madeagentic-ai-receptionist' ); ?></h2>
			<p class="description"><?php esc_html_e( 'The widget shows on every page except the ones you select here.', 'madeagentic-ai-receptionist' ); ?></p>
			<?php if ( empty( $pages ) ) : ?>
				<p><?php esc_html_e( 'This site has no pages yet.', 'madeagentic-ai-receptionist' ); ?></p>
			<?php else : ?>
				<select
					multiple
					size="<?php echo esc_attr( min( 10, max( 4, count( $pages ) ) ) ); ?>"
					name="<?php echo esc_attr( MADEAGENTIC_AI_RECEPTIONIST_EXCLUDED_OPTION ); ?>[]"
					id="madeagentic-ai-receptionist-excluded-pages"
				>
					<?php foreach ( $pages as $page ) : ?>
						<option value="<?php echo esc_attr( $page->ID ); ?>" <?php selected( in_array( (int) $page->ID, $excluded, true ) ); ?>>
							<?php echo esc_html( get_the_title( $page ) ); ?>
						</option>
					<?php endforeach; ?>
				</select>
			<?php endif; ?>

			<?php submit_button(); ?>
		</form>

		<?php if ( $agent_ok ) : ?>
			<p>
				<?php
				printf(
					/* translators: %s: site URL. */
					esc_html__( 'The widget is connected. Open %s to see it.', 'madeagentic-ai-receptionist' ),
					'<a href="' . esc_url( $site_url ) . '" target="_blank" rel="noopener noreferrer">' . esc_html( $site_url ) . '</a>'
				);
				?>
			</p>
		<?php endif; ?>
	</div>
	<?php
}

/**
 * Show the widget on the front end unless the page is excluded.
 *
 * @return bool
 */
function madeagentic_ai_receptionist_should_show() {
	if ( '' === madeagentic_ai_receptionist_agent_id() ) {
		return false;
	}
	if ( is_page() && in_array( (int) get_queried_object_id(), madeagentic_ai_receptionist_excluded_pages(), true ) ) {
		return false;
	}
	return true;
}

/**
 * Load the public widget script.
 */
function madeagentic_ai_receptionist_enqueue_widget() {
	if ( ! madeagentic_ai_receptionist_should_show() ) {
		return;
	}
	wp_enqueue_script(
		MADEAGENTIC_AI_RECEPTIONIST_WIDGET_HANDLE,
		'https://cdn.madeagentic.com/widget.js',
		array(),
		MADEAGENTIC_AI_RECEPTIONIST_VERSION,
		true
	);
}
add_action( 'wp_enqueue_scripts', 'madeagentic_ai_receptionist_enqueue_widget' );

/**
 * Add the agent id and API base URL the widget reads.
 *
 * @param string $tag    Script tag.
 * @param string $handle Script handle.
 * @param string $src    Script source.
 * @return string
 */
function madeagentic_ai_receptionist_script_tag( $tag, $handle, $src ) {
	if ( MADEAGENTIC_AI_RECEPTIONIST_WIDGET_HANDLE !== $handle ) {
		return $tag;
	}
	return str_replace(
		'<script ',
		'<script async data-agent-id="' . esc_attr( madeagentic_ai_receptionist_agent_id() ) . '" data-api-base-url="https://core.madeagentic.com" ',
		$tag
	);
}
add_filter( 'script_loader_tag', 'madeagentic_ai_receptionist_script_tag', 10, 3 );
