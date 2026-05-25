<?php
/**
 * Plugin Name: Untitled Protocol
 * Plugin URI:  https://untitled.now
 * Description: Declare the ontological status of your content — now, draft, ephemeral, anonymous, collective, or generative — via the Untitled Protocol meta tag.
 * Version:     0.1.0
 * Author:      Untitled Protocol
 * Author URI:  https://untitled.now
 * License:     MIT
 * License URI: https://opensource.org/licenses/MIT
 * Text Domain: untitled-protocol
 * Requires at least: 5.0
 * Requires PHP: 7.2
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'UNTITLED_OPTION_SITE', 'untitled_protocol_site_state' );
define( 'UNTITLED_META_KEY',    '_untitled_protocol_state' );

$untitled_states = array( 'now', 'draft', 'ephemeral', 'anonymous', 'collective', 'generative' );

/**
 * Returns true if $value is a valid Untitled state string.
 * Accepts a single token or a comma-separated list of valid tokens.
 */
function untitled_is_valid_state( $value ) {
	global $untitled_states;
	if ( '' === $value ) {
		return true; // empty = "none / inherit"
	}
	$tokens = array_map( 'trim', explode( ',', $value ) );
	foreach ( $tokens as $token ) {
		if ( ! in_array( $token, $untitled_states, true ) ) {
			return false;
		}
	}
	return true;
}

/**
 * Sanitize a submitted state value: only allow known tokens, comma-separated.
 */
function untitled_sanitize_state( $value ) {
	global $untitled_states;
	if ( '' === $value ) {
		return '';
	}
	$tokens = array_map( 'trim', explode( ',', $value ) );
	$clean  = array_filter( $tokens, function( $t ) use ( $untitled_states ) {
		return in_array( $t, $untitled_states, true );
	} );
	return implode( ', ', $clean );
}

// ─── Settings page ────────────────────────────────────────────────────────────

add_action( 'admin_menu', 'untitled_add_settings_page' );
function untitled_add_settings_page() {
	add_options_page(
		__( 'Untitled Protocol', 'untitled-protocol' ),
		__( 'Untitled Protocol', 'untitled-protocol' ),
		'manage_options',
		'untitled-protocol',
		'untitled_render_settings_page'
	);
}

add_action( 'admin_init', 'untitled_register_settings' );
function untitled_register_settings() {
	register_setting(
		'untitled_protocol_group',
		UNTITLED_OPTION_SITE,
		array(
			'type'              => 'string',
			'sanitize_callback' => 'untitled_sanitize_state',
			'default'           => '',
		)
	);
}

function untitled_render_settings_page() {
	if ( ! current_user_can( 'manage_options' ) ) {
		return;
	}
	global $untitled_states;
	$current = get_option( UNTITLED_OPTION_SITE, '' );
	?>
	<div class="wrap">
		<h1><?php esc_html_e( 'Untitled Protocol', 'untitled-protocol' ); ?></h1>
		<p>
			<?php esc_html_e( 'Select the site-wide content state. Individual posts can override this via the per-post metabox.', 'untitled-protocol' ); ?>
			<a href="https://untitled.now/spec/" target="_blank" rel="noopener noreferrer">
				<?php esc_html_e( 'View spec ↗', 'untitled-protocol' ); ?>
			</a>
		</p>
		<form method="post" action="options.php">
			<?php settings_fields( 'untitled_protocol_group' ); ?>
			<table class="form-table" role="presentation">
				<tr>
					<th scope="row">
						<label for="untitled_site_state">
							<?php esc_html_e( 'Site-wide state', 'untitled-protocol' ); ?>
						</label>
					</th>
					<td>
						<select name="<?php echo esc_attr( UNTITLED_OPTION_SITE ); ?>" id="untitled_site_state">
							<option value="" <?php selected( $current, '' ); ?>>
								<?php esc_html_e( '— none —', 'untitled-protocol' ); ?>
							</option>
							<?php foreach ( $untitled_states as $state ) : ?>
								<option value="<?php echo esc_attr( $state ); ?>" <?php selected( $current, $state ); ?>>
									<?php echo esc_html( $state ); ?>
								</option>
							<?php endforeach; ?>
						</select>
						<p class="description">
							<?php esc_html_e( 'When set, every page on the site will include this meta tag unless overridden by a per-post setting.', 'untitled-protocol' ); ?>
						</p>
					</td>
				</tr>
			</table>
			<?php submit_button(); ?>
		</form>
	</div>
	<?php
}

// ─── Per-post metabox ─────────────────────────────────────────────────────────

add_action( 'add_meta_boxes', 'untitled_add_metabox' );
function untitled_add_metabox() {
	$post_types = get_post_types( array( 'public' => true ), 'names' );
	foreach ( $post_types as $post_type ) {
		add_meta_box(
			'untitled_protocol_metabox',
			__( 'Untitled Protocol', 'untitled-protocol' ),
			'untitled_render_metabox',
			$post_type,
			'side',
			'default'
		);
	}
}

function untitled_render_metabox( $post ) {
	global $untitled_states;
	wp_nonce_field( 'untitled_save_metabox', 'untitled_nonce' );
	$value = get_post_meta( $post->ID, UNTITLED_META_KEY, true );
	?>
	<label for="untitled_post_state" style="display:block;margin-bottom:4px;">
		<?php esc_html_e( 'Content state', 'untitled-protocol' ); ?>
	</label>
	<select name="untitled_post_state" id="untitled_post_state" style="width:100%">
		<option value="" <?php selected( $value, '' ); ?>>
			<?php esc_html_e( '— inherit site default —', 'untitled-protocol' ); ?>
		</option>
		<?php foreach ( $untitled_states as $state ) : ?>
			<option value="<?php echo esc_attr( $state ); ?>" <?php selected( $value, $state ); ?>>
				<?php echo esc_html( $state ); ?>
			</option>
		<?php endforeach; ?>
	</select>
	<p style="margin-top:6px;font-size:11px;color:#666;">
		<a href="https://untitled.now/spec/" target="_blank" rel="noopener noreferrer">
			<?php esc_html_e( 'What do these mean? ↗', 'untitled-protocol' ); ?>
		</a>
	</p>
	<?php
}

add_action( 'save_post', 'untitled_save_metabox' );
function untitled_save_metabox( $post_id ) {
	if ( ! isset( $_POST['untitled_nonce'] ) ) {
		return;
	}
	if ( ! wp_verify_nonce( sanitize_key( $_POST['untitled_nonce'] ), 'untitled_save_metabox' ) ) {
		return;
	}
	if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
		return;
	}
	if ( ! current_user_can( 'edit_post', $post_id ) ) {
		return;
	}

	$raw   = isset( $_POST['untitled_post_state'] ) ? $_POST['untitled_post_state'] : '';
	$clean = untitled_sanitize_state( sanitize_text_field( $raw ) );

	if ( '' === $clean ) {
		delete_post_meta( $post_id, UNTITLED_META_KEY );
	} else {
		update_post_meta( $post_id, UNTITLED_META_KEY, $clean );
	}
}

// ─── Output the meta tag ──────────────────────────────────────────────────────

add_action( 'wp_head', 'untitled_output_meta_tag' );
function untitled_output_meta_tag() {
	$state = '';

	if ( is_singular() ) {
		$post_state = get_post_meta( get_the_ID(), UNTITLED_META_KEY, true );
		if ( '' !== $post_state && untitled_is_valid_state( $post_state ) ) {
			$state = $post_state;
		}
	}

	if ( '' === $state ) {
		$site_state = get_option( UNTITLED_OPTION_SITE, '' );
		if ( '' !== $site_state && untitled_is_valid_state( $site_state ) ) {
			$state = $site_state;
		}
	}

	if ( '' === $state ) {
		return;
	}

	echo "\t" . '<meta name="untitled" content="' . esc_attr( $state ) . '">' . "\n";
}
