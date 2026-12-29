<?php
/** Booking and contact form handling: validate, store, email, redirect. */

defined( 'ABSPATH' ) || exit;

const EHC_SLOTS = array(
	'morning' => 'Morning, 10 am to 1 pm',
	'evening' => 'Evening, 5 pm to 8 pm',
);

add_action( 'admin_post_nopriv_ehc_request', 'ehc_handle_request' );
add_action( 'admin_post_ehc_request', 'ehc_handle_request' );

/**
 * Check submitted values.
 *
 * @param string $kind 'booking' or 'message'.
 * @param array  $v    Sanitised values.
 * @return array Field name => error message.
 */
function ehc_validate( $kind, array $v ) {
	$errors = array();
	if ( mb_strlen( $v['name'] ) < 2 ) {
		$errors['name'] = __( 'Enter your name.', 'enamel-house' );
	}
	$digits = preg_replace( '/^(?:91|0)(?=\d{10}$)/', '', preg_replace( '/\D/', '', $v['phone'] ) );
	if ( ! preg_match( '/^[6-9]\d{9}$/', $digits ) ) {
		$errors['phone'] = __( 'Enter a 10-digit Indian mobile number.', 'enamel-house' );
	}
	if ( '' !== $v['email'] && ! is_email( $v['email'] ) ) {
		$errors['email'] = __( 'Check the email address, or leave it empty.', 'enamel-house' );
	}
	if ( 'message' === $kind ) {
		if ( '' === $v['message'] ) {
			$errors['message'] = __( 'Write your message.', 'enamel-house' );
		}
		return $errors;
	}
	$date  = DateTimeImmutable::createFromFormat( '!Y-m-d', $v['date'], wp_timezone() );
	$today = new DateTimeImmutable( 'today', wp_timezone() );
	if ( ! $date || $date->format( 'Y-m-d' ) !== $v['date'] ) {
		$errors['date'] = __( 'Choose a date.', 'enamel-house' );
	} elseif ( $date <= $today || $date > $today->modify( '+90 days' ) ) {
		$errors['date'] = __( 'Choose a date from tomorrow up to 90 days ahead.', 'enamel-house' );
	} elseif ( '7' === $date->format( 'N' ) ) {
		$errors['date'] = __( 'The clinic is closed on Sundays. Choose another day.', 'enamel-house' );
	}
	if ( ! isset( EHC_SLOTS[ $v['slot'] ] ) ) {
		$errors['slot'] = __( 'Choose morning or evening.', 'enamel-house' );
	}
	return $errors;
}

function ehc_handle_request() {
	$kind = isset( $_POST['kind'] ) && 'message' === $_POST['kind'] ? 'message' : 'booking';
	$back = remove_query_arg( 'request', wp_get_referer() ?: home_url( '/' ) );

	if ( ! isset( $_POST['_ehc'] ) || ! wp_verify_nonce( sanitize_key( $_POST['_ehc'] ), 'ehc_request' ) ) {
		ehc_finish( $back, $kind, array( 'errors' => array( 'form' => __( 'This page was open for too long. Send the form again.', 'enamel-house' ) ) ) );
	}
	// Hidden field people never see; bots fill it in. Pretend it worked.
	if ( ! empty( $_POST['website'] ) ) {
		ehc_finish( $back, $kind, array( 'sent' => true ) );
	}

	$v = array();
	foreach ( array( 'name', 'phone', 'treatment', 'date', 'slot' ) as $key ) {
		$v[ $key ] = isset( $_POST[ $key ] ) && is_string( $_POST[ $key ] ) ? mb_substr( sanitize_text_field( wp_unslash( $_POST[ $key ] ) ), 0, 120 ) : '';
	}
	// Kept as typed so an invalid address is reported instead of silently emptied.
	$v['email']   = isset( $_POST['email'] ) && is_string( $_POST['email'] ) ? sanitize_text_field( wp_unslash( $_POST['email'] ) ) : '';
	$v['message'] = isset( $_POST['message'] ) && is_string( $_POST['message'] ) ? mb_substr( sanitize_textarea_field( wp_unslash( $_POST['message'] ) ), 0, 2000 ) : '';

	$errors = ehc_validate( $kind, $v );
	if ( $errors ) {
		ehc_finish( $back, $kind, array( 'errors' => $errors, 'values' => $v ) );
	}

	$ip_key = 'ehc_rate_' . md5( wp_salt() . ( $_SERVER['REMOTE_ADDR'] ?? '' ) );
	$count  = (int) get_transient( $ip_key );
	if ( $count >= 5 ) {
		ehc_finish( $back, $kind, array( 'errors' => array( 'form' => __( 'Too many requests from this connection. Try again in an hour, or call the clinic.', 'enamel-house' ) ), 'values' => $v ) );
	}
	set_transient( $ip_key, $count + 1, HOUR_IN_SECONDS );

	$id = wp_insert_post(
		array(
			'post_type'   => 'clinic_request',
			'post_status' => 'publish',
			'post_title'  => $v['name'],
			'meta_input'  => array_merge( array( 'kind' => $kind ), wp_slash( $v ) ),
		),
		true
	);
	if ( is_wp_error( $id ) ) {
		ehc_finish( $back, $kind, array( 'errors' => array( 'form' => __( 'The request was not saved. Try again, or call the clinic.', 'enamel-house' ) ), 'values' => $v ) );
	}

	$lines = array();
	foreach ( ehc_request_labels() as $key => $label ) {
		if ( '' !== $v[ $key ] ) {
			$lines[] = $label . ': ' . ( 'slot' === $key ? ( EHC_SLOTS[ $v[ $key ] ] ?? '' ) : $v[ $key ] );
		}
	}
	$subject = 'message' === $kind ? __( 'New message from the website', 'enamel-house' ) : __( 'New appointment request', 'enamel-house' );
	$sent    = wp_mail(
		get_option( 'admin_email' ),
		$subject,
		implode( "\n", $lines ),
		$v['email'] ? array( 'Reply-To: ' . $v['email'] ) : array()
	);
	// The request is already saved, so a mail failure is noted for staff, not shown to the patient.
	update_post_meta( $id, 'email_sent', $sent ? 'yes' : 'no' );

	ehc_finish( $back, $kind, array( 'sent' => true ) );
}

/** Keep the outcome briefly on the server and send the visitor back to the form. */
function ehc_finish( $back, $kind, array $result ) {
	$token = strtolower( wp_generate_password( 20, false ) );
	set_transient( 'ehc_' . $token, array( 'kind' => $kind ) + $result, 10 * MINUTE_IN_SECONDS );
	wp_safe_redirect( add_query_arg( 'request', $token, $back ) . '#' . $kind . '-form', 303 );
	exit;
}

function ehc_result( $kind ) {
	$token  = isset( $_GET['request'] ) && is_string( $_GET['request'] ) ? sanitize_key( $_GET['request'] ) : '';
	$result = $token ? get_transient( 'ehc_' . $token ) : false;
	return is_array( $result ) && $result['kind'] === $kind ? $result : array();
}

function ehc_request_labels() {
	return array(
		'name'      => __( 'Name', 'enamel-house' ),
		'phone'     => __( 'Phone', 'enamel-house' ),
		'email'     => __( 'Email', 'enamel-house' ),
		'treatment' => __( 'Reason for visit', 'enamel-house' ),
		'date'      => __( 'Preferred date', 'enamel-house' ),
		'slot'      => __( 'Preferred time', 'enamel-house' ),
		'message'   => __( 'Message', 'enamel-house' ),
	);
}

/* Admin list and detail view. */

add_filter(
	'manage_clinic_request_posts_columns',
	function () {
		return array(
			'cb'        => '<input type="checkbox">',
			'title'     => __( 'Name', 'enamel-house' ),
			'phone'     => __( 'Phone', 'enamel-house' ),
			'treatment' => __( 'Reason', 'enamel-house' ),
			'wanted'    => __( 'Wants', 'enamel-house' ),
			'date'      => __( 'Received', 'enamel-house' ),
		);
	}
);

add_action(
	'manage_clinic_request_posts_custom_column',
	function ( $column, $id ) {
		if ( 'wanted' === $column ) {
			$is_message = 'message' === get_post_meta( $id, 'kind', true );
			echo esc_html( $is_message ? __( 'A reply', 'enamel-house' ) : get_post_meta( $id, 'date', true ) . ', ' . get_post_meta( $id, 'slot', true ) );
		} elseif ( in_array( $column, array( 'phone', 'treatment' ), true ) ) {
			echo esc_html( get_post_meta( $id, $column, true ) );
		}
	},
	10,
	2
);

add_action(
	'add_meta_boxes_clinic_request',
	function () {
		add_meta_box(
			'ehc-details',
			__( 'Details', 'enamel-house' ),
			function ( $post ) {
				echo '<table class="form-table">';
				foreach ( ehc_request_labels() as $key => $label ) {
					$value = get_post_meta( $post->ID, $key, true );
					$value = 'slot' === $key ? ( EHC_SLOTS[ $value ] ?? '' ) : $value;
					printf( '<tr><th>%s</th><td>%s</td></tr>', esc_html( $label ), nl2br( esc_html( $value ?: '-' ) ) );
				}
				echo '</table>';
				if ( 'no' === get_post_meta( $post->ID, 'email_sent', true ) ) {
					echo '<p><strong>' . esc_html__( 'The notification email for this request could not be sent. Check the site’s email settings.', 'enamel-house' ) . '</strong></p>';
				}
			},
			'clinic_request'
		);
	}
);
