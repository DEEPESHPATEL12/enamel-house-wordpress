<?php
/** Tools > Clinic demo setup: creates the demo pages, treatments, posts and menu once. */

defined( 'ABSPATH' ) || exit;

/**
 * Page layouts. Each section is [ modifier classes, columns ]; each column is a list of blocks:
 * [ 'h1'|'h2', text ], [ 'text', html ] or [ 'widget', shortcode, widget type, settings ].
 */
function ehc_demo_pages() {
	$steps = '<ol><li><h3>Tell us what is wrong</h3><p>Send a request with a day that suits you. The clinic calls to confirm the time.</p></li><li><h3>Get examined</h3><p>The dentist checks your teeth and gums, and takes an X-ray only if one is needed.</p></li><li><h3>Hear the options</h3><p>You see what was found and what each treatment involves. Nothing starts until you agree.</p></li></ol>';
	$book  = '<p><a class="ehc-button" href="' . esc_url( home_url( '/book-appointment/' ) ) . '">Book a visit</a></p>';
	return array(
		'home'             => array(
			'Home',
			array(
				array( 'cobalt split', array(
					array( array( 'h1', 'Look after the glaze' ), array( 'text', '<p>The tiles on Gwalior Fort have kept their colour for five centuries because of their glaze. Your teeth have one too. It is called enamel, and it does not grow back.</p><p>Enamel House is a dental clinic that puts protecting it first.</p>' . $book ) ),
					array( array( 'widget', '[eh_symptoms]', 'eh-symptoms', array() ) ),
				) ),
				array( 'frieze', array() ),
				array( '', array( array( array( 'h2', 'Treatments' ), array( 'widget', '[eh_treatments]', 'eh-treatments', array( 'count' => 0 ) ) ) ) ),
				array( 'porcelain split', array( array( array( 'h2', 'What happens on a first visit' ) ), array( array( 'text', $steps ) ) ) ),
			),
		),
		'about'            => array(
			'About',
			array(
				array( 'cobalt', array( array( array( 'h1', 'A clinic named after the hard part' ), array( 'text', '<p>Enamel is the hardest thing in your body, and the only part of a tooth that cannot repair itself once it is gone.</p>' ) ) ) ),
				array( 'split', array(
					array( array( 'h2', 'How we decide on treatment' ), array( 'text', '<p>The smallest repair that will last comes first. If a tooth can be cleaned and watched, it is not drilled. If it can be filled, it is not crowned.</p><p>You see the X-ray and hear the reasoning before you decide.</p>' ) ),
					array( array( 'h2', 'Why the tiles' ), array( 'text', '<p>The bands of blue, turquoise and yellow across this site come from Man Singh Palace in Gwalior Fort, where glazed ducks still walk along the walls.</p>' ) ),
				) ),
			),
		),
		'services'         => array(
			'Services',
			array(
				array( 'cobalt', array( array( array( 'h1', 'Treatments' ), array( 'text', '<p>Open any treatment to read what it involves and how long it takes.</p>' ) ) ) ),
				array( '', array( array( array( 'widget', '[eh_treatments]', 'eh-treatments', array( 'count' => 0 ) ) ) ) ),
			),
		),
		'contact'          => array(
			'Contact',
			array(
				array( 'cobalt', array( array( array( 'h1', 'Contact the clinic' ), array( 'text', '<p>For a broken tooth, swelling or bleeding that will not stop, call instead of writing.</p>' ) ) ) ),
				array( 'split', array(
					array( array( 'widget', '[eh_details]', 'shortcode', array( 'shortcode' => '[eh_details]' ) ) ),
					array( array( 'h2', 'Send a message' ), array( 'widget', '[eh_contact_form]', 'eh-form', array( 'kind' => 'message' ) ) ),
				) ),
			),
		),
		'book-appointment' => array(
			'Book appointment',
			array(
				array( 'cobalt', array( array( array( 'h1', 'Book an appointment' ), array( 'text', '<p>Choose a day and a morning or evening visit. The clinic calls to confirm the exact time.</p>' ) ) ) ),
				array( '', array( array( array( 'widget', '[eh_booking_form]', 'eh-form', array( 'kind' => 'booking' ) ) ) ) ),
			),
		),
	);
}

function ehc_section_class( $modifiers ) {
	return trim( 'eh-section ' . implode( ' ', array_map( fn( $m ) => "eh-section--$m", array_filter( explode( ' ', $modifiers ) ) ) ) );
}

/** Plain markup, shown when Elementor is not active. */
function ehc_demo_html( array $sections ) {
	$html = '';
	foreach ( $sections as list( $modifiers, $columns ) ) {
		if ( 'frieze' === $modifiers ) {
			$html .= '<div class="frieze" aria-hidden="true"></div>';
			continue;
		}
		$html .= '<section class="' . ehc_section_class( $modifiers ) . '">';
		foreach ( $columns as $blocks ) {
			$html .= '<div class="eh-text">';
			foreach ( $blocks as $block ) {
				$html .= 'h' === $block[0][0] ? "<{$block[0]}>{$block[1]}</{$block[0]}>" : $block[1];
			}
			$html .= '</div>';
		}
		$html .= '</section>';
	}
	return "<!-- wp:html -->\n$html\n<!-- /wp:html -->";
}

/** The same layout as Elementor containers and widgets, so it can be edited visually. */
function ehc_demo_elementor( array $sections ) {
	$id     = fn() => substr( md5( wp_generate_uuid4() ), 0, 7 );
	$widget = fn( $type, $settings ) => array( 'id' => $id(), 'elType' => 'widget', 'widgetType' => $type, 'settings' => $settings, 'elements' => array() );
	$zero   = array( 'unit' => 'px', 'top' => '0', 'right' => '0', 'bottom' => '0', 'left' => '0', 'isLinked' => true );
	$data   = array();
	foreach ( $sections as list( $modifiers, $columns ) ) {
		$inner = array();
		foreach ( $columns as $blocks ) {
			$widgets = array();
			foreach ( $blocks as $block ) {
				if ( 'widget' === $block[0] ) {
					$widgets[] = $widget( $block[2], $block[3] );
				} elseif ( 'text' === $block[0] ) {
					$widgets[] = $widget( 'text-editor', array( 'editor' => $block[1] ) );
				} else {
					$widgets[] = $widget( 'heading', array( 'title' => $block[1], 'header_size' => $block[0] ) );
				}
			}
			$inner[] = array( 'id' => $id(), 'elType' => 'container', 'isInner' => true, 'settings' => array( 'content_width' => 'full', 'padding' => $zero, 'css_classes' => 'eh-text' ), 'elements' => $widgets );
		}
		$is_frieze = 'frieze' === $modifiers;
		$data[]    = array(
			'id'       => $id(),
			'elType'   => 'container',
			'isInner'  => false,
			'settings' => array( 'content_width' => 'full', 'css_classes' => $is_frieze ? 'eh-frieze' : ehc_section_class( $modifiers ) ),
			'elements' => $is_frieze ? array( $widget( 'html', array( 'html' => '<div class="frieze" aria-hidden="true"></div>' ) ) ) : $inner,
		);
	}
	return $data;
}

function ehc_demo_setup() {
	if ( get_option( 'ehc_demo_done' ) ) {
		return false;
	}
	$treatments = array(
		array( 'Check-up and cleaning', '30 to 45 minutes', 'An examination of your teeth and gums, and removal of the hard deposits brushing cannot shift.', 'The dentist checks each tooth, your gums and your bite. Tartar is then removed with a scaler and the teeth are polished. Your gums may feel tender for a day.' ),
		array( 'Fillings', '30 to 60 minutes', 'Decay is removed and the gap is filled with tooth-coloured material, in one visit.', 'The area is numbed, the decay is cleaned out, and the filling is shaped and hardened with a light. Wait until the numbness has gone before you eat.' ),
		array( 'Root canal treatment', 'One to three visits', 'Saves a tooth when the nerve inside is infected or badly inflamed.', 'The tooth is numbed, the infected tissue is removed, and the space inside is cleaned and sealed. Back teeth usually need a crown afterwards.' ),
		array( 'Crowns and bridges', 'Two visits', 'A crown covers a weak tooth. A bridge fills the gap left by a missing one.', 'At the first visit the tooth is shaped and an impression is taken. You wear a temporary cover until the finished crown or bridge is fitted at the second.' ),
		array( 'Tooth removal', '30 to 60 minutes', 'For teeth that cannot be saved, and for wisdom teeth that cause trouble.', 'The area is numbed before the tooth is removed. You leave with written advice on bleeding, food and cleaning for the first few days.' ),
		array( 'Children’s dentistry', '20 to 30 minutes', 'Short, unhurried visits that check how teeth are coming through.', 'A parent can stay in the room. The dentist looks at growth and early decay, and shows your child how to brush.' ),
	);
	foreach ( $treatments as $order => list( $title, $time, $excerpt, $body ) ) {
		wp_insert_post( array( 'post_type' => 'treatment', 'post_status' => 'publish', 'post_title' => $title, 'post_excerpt' => $excerpt, 'post_content' => "<!-- wp:paragraph --><p>$body</p><!-- /wp:paragraph -->", 'menu_order' => $order, 'meta_input' => array( 'duration' => $time ) ) );
	}

	$ids = array();
	foreach ( ehc_demo_pages() as $slug => list( $title, $sections ) ) {
		$ids[ $slug ] = wp_insert_post(
			array(
				'post_type'    => 'page',
				'post_status'  => 'publish',
				'post_name'    => $slug,
				'post_title'   => $title,
				'post_content' => wp_slash( ehc_demo_html( $sections ) ),
				'meta_input'   => array( '_eh_full_width' => '1' ),
			)
		);
		if ( defined( 'ELEMENTOR_VERSION' ) ) {
			update_post_meta( $ids[ $slug ], '_elementor_edit_mode', 'builder' );
			update_post_meta( $ids[ $slug ], '_elementor_template_type', 'wp-page' );
			update_post_meta( $ids[ $slug ], '_elementor_version', ELEMENTOR_VERSION );
			update_post_meta( $ids[ $slug ], '_elementor_data', wp_slash( wp_json_encode( ehc_demo_elementor( $sections ) ) ) );
		}
	}
	if ( defined( 'ELEMENTOR_VERSION' ) ) {
		// Let the theme's colours and fonts through instead of Elementor's defaults.
		update_option( 'elementor_disable_color_schemes', 'yes' );
		update_option( 'elementor_disable_typography_schemes', 'yes' );
		\Elementor\Plugin::$instance->files_manager->clear_cache();
	}
	$ids['blog'] = wp_insert_post( array( 'post_type' => 'page', 'post_status' => 'publish', 'post_name' => 'blog', 'post_title' => 'Blog' ) );

	$posts = array(
		array( 'Wait before you brush after something sour', 'Lemon, tamarind and fizzy drinks soften enamel for a while.', 'Lemon, tamarind and fizzy drinks soften enamel for a while. Brushing straight away can wear that softened layer. Rinse with water, wait about half an hour, then brush as usual.' ),
		array( 'What to do when a tooth is knocked out', 'Pick it up by the crown, keep it wet and get to a dentist at once.', 'Pick the tooth up by the crown, not the root. If it is an adult tooth and it is clean, put it back in its place and bite gently on a cloth. If you cannot, keep it in milk. Get to a dentist at once: the first hour matters most. Do not put a baby tooth back.' ),
	);
	foreach ( $posts as list( $title, $excerpt, $body ) ) {
		wp_insert_post( array( 'post_status' => 'publish', 'post_title' => $title, 'post_excerpt' => $excerpt, 'post_content' => "<!-- wp:paragraph --><p>$body</p><!-- /wp:paragraph -->" ) );
	}

	$menu = wp_create_nav_menu( 'Main menu' );
	if ( ! is_wp_error( $menu ) ) {
		foreach ( array( 'home', 'about', 'services', 'blog', 'contact', 'book-appointment' ) as $slug ) {
			wp_update_nav_menu_item( $menu, 0, array( 'menu-item-object' => 'page', 'menu-item-object-id' => $ids[ $slug ], 'menu-item-type' => 'post_type', 'menu-item-status' => 'publish' ) );
		}
		set_theme_mod( 'nav_menu_locations', array( 'primary' => $menu ) );
	}
	update_option( 'show_on_front', 'page' );
	update_option( 'page_on_front', $ids['home'] );
	update_option( 'page_for_posts', $ids['blog'] );
	update_option( 'permalink_structure', '/%postname%/' );
	update_option( 'ehc_demo_done', 1 );
	// Rebuilt on the next request, once treatments register with the new permalink structure.
	delete_option( 'rewrite_rules' );
	return true;
}

add_action(
	'admin_menu',
	fn() => add_management_page( __( 'Clinic demo setup', 'enamel-house' ), __( 'Clinic demo setup', 'enamel-house' ), 'manage_options', 'ehc-setup', 'ehc_setup_page' )
);

function ehc_setup_page() {
	echo '<div class="wrap"><h1>' . esc_html__( 'Clinic demo setup', 'enamel-house' ) . '</h1>';
	if ( isset( $_POST['ehc_setup'] ) && check_admin_referer( 'ehc_setup' ) && current_user_can( 'manage_options' ) ) {
		ehc_demo_setup();
	}
	if ( get_option( 'ehc_demo_done' ) ) {
		printf( '<p>%s <a href="%s">%s</a></p></div>', esc_html__( 'The demo pages are ready.', 'enamel-house' ), esc_url( home_url( '/' ) ), esc_html__( 'View the site', 'enamel-house' ) );
		return;
	}
	if ( ! defined( 'ELEMENTOR_VERSION' ) ) {
		echo '<div class="notice notice-warning inline"><p>' . esc_html__( 'Activate Elementor first if you want to edit these pages in Elementor.', 'enamel-house' ) . '</p></div>';
	}
	echo '<p>' . esc_html__( 'Creates the clinic pages, treatments, two blog posts and the menu, and makes Home the front page. Use it on a new site.', 'enamel-house' ) . '</p><form method="post">';
	wp_nonce_field( 'ehc_setup' );
	submit_button( __( 'Create demo pages', 'enamel-house' ), 'primary', 'ehc_setup' );
	echo '</form></div>';
}
