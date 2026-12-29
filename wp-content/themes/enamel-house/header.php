<!doctype html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<a class="skip" href="#main"><?php esc_html_e( 'Skip to content', 'enamel-house' ); ?></a>
<?php if ( eh_detail( 'notice' ) ) : ?>
	<div class="demo-note"><p><?php echo esc_html( eh_detail( 'notice' ) ); ?></p></div>
<?php endif; ?>
<header class="site-header">
	<div class="wrap">
		<a class="brand" href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php bloginfo( 'name' ); ?></a>
		<button class="menu-toggle" type="button" aria-expanded="false" aria-controls="site-nav"><?php esc_html_e( 'Menu', 'enamel-house' ); ?></button>
		<nav class="site-nav" id="site-nav" aria-label="<?php esc_attr_e( 'Main', 'enamel-house' ); ?>">
			<?php wp_nav_menu( array( 'theme_location' => 'primary', 'container' => false, 'depth' => 1, 'fallback_cb' => false ) ); ?>
		</nav>
	</div>
</header>
<main id="main">
