<?php get_header(); ?>
<div class="page-head"><div class="wrap"><h1><?php esc_html_e( 'This page does not exist', 'enamel-house' ); ?></h1></div></div>
<div class="page-body wrap"><p><?php esc_html_e( 'The address may have changed.', 'enamel-house' ); ?> <a href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'Go to the home page', 'enamel-house' ); ?></a></p></div>
<?php get_footer(); ?>
