<?php
/**
 * Contact form handler: REST route that emails the message with wp_mail().
 *
 * @package mae-films
 */

defined( 'ABSPATH' ) || exit;

/**
 * Signs the recipient chosen in the block, so the form can't be used to mail anyone else.
 *
 * @param string $to Recipient (may be empty for the admin email).
 */
function mae_films_contact_sig( $to ) {
	return wp_hash( 'mae-films-contact|' . strtolower( (string) $to ) );
}

add_action(
	'rest_api_init',
	function () {
		register_rest_route(
			'mae-films/v1',
			'/contact',
			array(
				'methods'             => 'POST',
				'permission_callback' => '__return_true',
				'callback'            => 'mae_films_contact_submit',
			)
		);
	}
);

/**
 * Validates and sends one message.
 *
 * @param WP_REST_Request $request Request.
 * @return WP_REST_Response|WP_Error
 */
function mae_films_contact_submit( WP_REST_Request $request ) {
	$p = $request->get_body_params();

	// Bots: the hidden field is filled in, or the form was sent in under three seconds.
	if ( ! empty( $p['_gotcha'] ) || ( isset( $p['elapsed'] ) && (int) $p['elapsed'] < 3000 ) ) {
		return new WP_REST_Response( array( 'ok' => true ), 200 );
	}

	$to  = sanitize_email( $p['to'] ?? '' );
	$sig = (string) ( $p['sig'] ?? '' );
	if ( ! hash_equals( mae_films_contact_sig( $to ), $sig ) ) {
		return new WP_Error( 'mae_bad_form', 'Invalid form.', array( 'status' => 400 ) );
	}
	if ( ! $to ) {
		$to = get_option( 'admin_email' );
	}

	$name    = sanitize_text_field( $p['name'] ?? '' );
	$email   = sanitize_email( $p['email'] ?? '' );
	$type    = sanitize_text_field( $p['project_type'] ?? '' );
	$message = sanitize_textarea_field( $p['message'] ?? '' );
	if ( '' === $name || ! is_email( $email ) || mb_strlen( $message ) < 10 || mb_strlen( $message ) > 10000 ) {
		return new WP_Error( 'mae_invalid', 'Please check the form.', array( 'status' => 422 ) );
	}

	// Gentle rate limit: five messages per address per hour.
	$ip_key = 'mae_contact_' . md5( (string) ( $_SERVER['REMOTE_ADDR'] ?? '' ) );
	$count  = (int) get_transient( $ip_key );
	if ( $count >= 5 ) {
		return new WP_Error( 'mae_slow_down', 'Too many messages.', array( 'status' => 429 ) );
	}
	set_transient( $ip_key, $count + 1, HOUR_IN_SECONDS );

	$site    = wp_specialchars_decode( get_bloginfo( 'name' ), ENT_QUOTES );
	/* translators: 1: site name, 2: sender name */
	$subject = sprintf( __( '[%1$s] New message from %2$s', 'mae-films' ), $site, $name );
	$body    = sprintf(
		"%s: %s\n%s: %s\n%s: %s\n\n%s\n",
		__( 'Name', 'mae-films' ),
		$name,
		__( 'Email', 'mae-films' ),
		$email,
		__( 'Project type', 'mae-films' ),
		$type ? $type : '-',
		$message
	);
	$headers = array( 'Reply-To: ' . str_replace( array( "\r", "\n", '"' ), '', $name ) . ' <' . $email . '>' );

	if ( ! wp_mail( $to, $subject, $body, $headers ) ) {
		return new WP_Error( 'mae_mail_failed', 'The message could not be sent.', array( 'status' => 500 ) );
	}
	return new WP_REST_Response( array( 'ok' => true ), 200 );
}
