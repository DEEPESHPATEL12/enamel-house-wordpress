<?php
/** Markup shared by the shortcodes and the Elementor widgets. */

defined( 'ABSPATH' ) || exit;

function ehc_assets() {
	wp_enqueue_style( 'ehc' );
	wp_enqueue_script( 'ehc' );
}

function ehc_booking_url( $reason = '' ) {
	$page = get_page_by_path( 'book-appointment' );
	$url  = $page ? get_permalink( $page ) : home_url( '/book-appointment/' );
	return $reason ? add_query_arg( 'reason', rawurlencode( $reason ), $url ) : $url;
}

function ehc_default_symptoms() {
	return array(
		array( 'symptom' => 'A tooth hurts', 'advice' => 'Pain that lasts or wakes you up often means the nerve is involved. A check and an X-ray will show whether a filling is enough or a root canal is needed.', 'reason' => 'Toothache' ),
		array( 'symptom' => 'My gums bleed', 'advice' => 'Bleeding while brushing is usually an early sign of gum disease. Keep brushing gently, and have your teeth cleaned.', 'reason' => 'Bleeding gums' ),
		array( 'symptom' => 'Cold water stings', 'advice' => 'Sensitivity can come from worn enamel, a small cavity or gums that have pulled back. Each one is treated differently, so it is worth a look.', 'reason' => 'Sensitivity' ),
		array( 'symptom' => 'A tooth broke', 'advice' => 'Keep any broken piece in milk and avoid chewing on that side. Call the clinic instead of waiting for a booking.', 'reason' => 'Broken tooth' ),
		array( 'symptom' => 'Just a check-up', 'advice' => 'Good plan. The first visit covers an examination, and you hear about any treatment before it starts.', 'reason' => 'Check-up' ),
	);
}

/** "What's bothering you?" picker. Works as plain disclosure elements without JavaScript. */
function ehc_render_symptoms( array $items, $heading ) {
	ehc_assets();
	$group = wp_unique_id( 'ehc-symptoms-' );
	ob_start();
	?>
	<div class="ehc-symptoms">
		<h2 class="ehc-symptoms__heading"><?php echo esc_html( $heading ); ?></h2>
		<?php foreach ( $items as $item ) : ?>
			<details name="<?php echo esc_attr( $group ); ?>">
				<summary><?php echo esc_html( $item['symptom'] ); ?></summary>
				<div class="ehc-symptoms__advice">
					<p><?php echo esc_html( $item['advice'] ); ?></p>
					<a class="ehc-button" href="<?php echo esc_url( ehc_booking_url( $item['reason'] ) ); ?>"><?php esc_html_e( 'Book a visit for this', 'enamel-house' ); ?></a>
				</div>
			</details>
		<?php endforeach; ?>
	</div>
	<?php
	return ob_get_clean();
}

function ehc_render_treatments( $count = -1 ) {
	ehc_assets();
	$posts = get_posts( array( 'post_type' => 'treatment', 'numberposts' => $count, 'orderby' => 'menu_order title', 'order' => 'ASC' ) );
	if ( ! $posts ) {
		return current_user_can( 'edit_posts' ) ? '<p>' . esc_html__( 'No treatments yet. Add one under Treatments in the dashboard.', 'enamel-house' ) . '</p>' : '';
	}
	$out = '<ul class="ehc-treatments">';
	foreach ( $posts as $post ) {
		$duration = get_post_meta( $post->ID, 'duration', true );
		$out     .= sprintf(
			'<li><h3><a href="%s">%s</a></h3><p>%s</p>%s</li>',
			esc_url( get_permalink( $post ) ),
			esc_html( get_the_title( $post ) ),
			esc_html( get_the_excerpt( $post ) ),
			$duration ? '<p class="ehc-treatments__time">' . esc_html( $duration ) . '</p>' : ''
		);
	}
	return $out . '</ul>';
}

/** One labelled field with its error message wired up for screen readers. */
function ehc_field( $kind, $name, $label, array $result, array $attr = array(), array $options = array() ) {
	$id    = "ehc-$kind-$name";
	$value = $result['values'][ $name ] ?? ( $attr['value'] ?? '' );
	$error = $result['errors'][ $name ] ?? '';
	$type  = $attr['type'] ?? 'text';
	unset( $attr['value'], $attr['type'] );
	$attr += array( 'id' => $id, 'name' => $name );
	if ( $error ) {
		$attr += array( 'aria-invalid' => 'true', 'aria-describedby' => "$id-error" );
	}
	$html = '';
	foreach ( $attr as $key => $val ) {
		$html .= true === $val ? " $key" : sprintf( ' %s="%s"', $key, esc_attr( $val ) );
	}
	$optional = empty( $attr['required'] ) ? ' <span>' . esc_html__( '(optional)', 'enamel-house' ) . '</span>' : '';
	$out      = '<div class="ehc-field ehc-field--' . esc_attr( $name ) . '"><label for="' . esc_attr( $id ) . '">' . esc_html( $label ) . $optional . '</label>';
	if ( 'textarea' === $type ) {
		$out .= "<textarea rows=\"4\"$html>" . esc_textarea( $value ) . '</textarea>';
	} elseif ( 'select' === $type ) {
		$out .= "<select$html>";
		foreach ( $options as $key => $text ) {
			$out .= sprintf( '<option value="%s"%s>%s</option>', esc_attr( $key ), selected( $value, $key, false ), esc_html( $text ) );
		}
		$out .= '</select>';
	} else {
		$out .= sprintf( '<input type="%s" value="%s"%s>', esc_attr( $type ), esc_attr( $value ), $html );
	}
	return $out . ( $error ? '<p class="ehc-error" id="' . esc_attr( "$id-error" ) . '">' . esc_html( $error ) . '</p>' : '' ) . '</div>';
}

function ehc_render_form( $kind ) {
	ehc_assets();
	$result = ehc_result( $kind );
	$out    = '<div class="ehc-form" id="' . esc_attr( $kind ) . '-form">';

	if ( ! empty( $result['sent'] ) ) {
		$text = 'message' === $kind
			? __( 'Message sent. The clinic will call or email you back.', 'enamel-house' )
			: __( 'Request sent. The clinic will call to confirm the time. Your visit is not booked until then.', 'enamel-house' );
		return $out . '<p class="ehc-sent" role="status" tabindex="-1" data-focus>' . esc_html( $text ) . '</p></div>';
	}
	if ( ! empty( $result['errors'] ) ) {
		$text = $result['errors']['form'] ?? __( 'The form was not sent. Fix the marked fields and send it again.', 'enamel-house' );
		$out .= '<p class="ehc-error ehc-error--form" role="alert" tabindex="-1" data-focus>' . esc_html( $text ) . '</p>';
	}

	$out .= '<form method="post" action="' . esc_url( admin_url( 'admin-post.php' ) ) . '">';
	$out .= '<input type="hidden" name="action" value="ehc_request"><input type="hidden" name="kind" value="' . esc_attr( $kind ) . '">';
	$out .= wp_nonce_field( 'ehc_request', '_ehc', true, false );
	$out .= '<div class="ehc-trap" aria-hidden="true"><label>Website <input type="text" name="website" tabindex="-1" autocomplete="off"></label></div>';
	$out .= ehc_field( $kind, 'name', __( 'Your name', 'enamel-house' ), $result, array( 'required' => true, 'autocomplete' => 'name', 'maxlength' => 120 ) );
	$out .= ehc_field( $kind, 'phone', __( 'Mobile number', 'enamel-house' ), $result, array( 'type' => 'tel', 'required' => true, 'autocomplete' => 'tel' ) );
	$out .= ehc_field( $kind, 'email', __( 'Email', 'enamel-house' ), $result, array( 'type' => 'email', 'autocomplete' => 'email' ) );

	if ( 'booking' === $kind ) {
		$reason  = isset( $_GET['reason'] ) && is_string( $_GET['reason'] ) ? mb_substr( sanitize_text_field( wp_unslash( $_GET['reason'] ) ), 0, 120 ) : '';
		$options = array( '' => __( 'Not sure yet', 'enamel-house' ) );
		foreach ( array_merge( wp_list_pluck( ehc_default_symptoms(), 'reason' ), wp_list_pluck( get_posts( array( 'post_type' => 'treatment', 'numberposts' => -1, 'orderby' => 'menu_order title', 'order' => 'ASC' ) ), 'post_title' ), array_filter( array( $reason ) ) ) as $option ) {
			$options[ $option ] = $option;
		}
		$out .= ehc_field( $kind, 'treatment', __( 'Reason for visit', 'enamel-house' ), $result, array( 'type' => 'select', 'value' => $reason ), $options );
		$out .= ehc_field( $kind, 'date', __( 'Preferred date', 'enamel-house' ), $result, array( 'type' => 'date', 'required' => true, 'min' => wp_date( 'Y-m-d', time() + DAY_IN_SECONDS ), 'max' => wp_date( 'Y-m-d', time() + 90 * DAY_IN_SECONDS ) ) );
		$out .= ehc_field( $kind, 'slot', __( 'Preferred time', 'enamel-house' ), $result, array( 'type' => 'select', 'required' => true ), array( '' => __( 'Choose a time', 'enamel-house' ) ) + EHC_SLOTS );
	}
	$out .= ehc_field( $kind, 'message', 'message' === $kind ? __( 'Message', 'enamel-house' ) : __( 'Anything the dentist should know', 'enamel-house' ), $result, array( 'type' => 'textarea', 'maxlength' => 2000 ) + ( 'message' === $kind ? array( 'required' => true ) : array() ) );
	$out .= '<p class="ehc-form__note">' . esc_html__( 'This is a demo site for a clinic that does not exist. Please do not enter real health details.', 'enamel-house' ) . '</p>';
	$out .= '<button class="ehc-button" type="submit">' . esc_html( 'message' === $kind ? __( 'Send message', 'enamel-house' ) : __( 'Request appointment', 'enamel-house' ) ) . '</button>';
	return $out . '</form></div>';
}

add_shortcode( 'eh_symptoms', fn() => ehc_render_symptoms( ehc_default_symptoms(), __( 'What’s bothering you?', 'enamel-house' ) ) );
add_shortcode( 'eh_treatments', fn( $a ) => ehc_render_treatments( (int) ( shortcode_atts( array( 'count' => -1 ), $a )['count'] ) ) );
add_shortcode( 'eh_booking_form', fn() => ehc_render_form( 'booking' ) );
add_shortcode( 'eh_contact_form', fn() => ehc_render_form( 'message' ) );
