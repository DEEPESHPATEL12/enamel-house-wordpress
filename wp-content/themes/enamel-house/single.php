<?php
get_header();
while ( have_posts() ) :
	the_post();
	$is_treatment = is_singular( 'treatment' );
	$duration     = get_post_meta( get_the_ID(), 'duration', true );
	?>
	<article>
		<div class="page-head"><div class="wrap"><h1><?php the_title(); ?></h1></div></div>
		<div class="page-body wrap">
			<p class="meta"><?php echo esc_html( $is_treatment ? $duration : get_the_date() ); ?></p>
			<?php
			the_post_thumbnail( 'large' );
			the_content();
			wp_link_pages();
			if ( $is_treatment && function_exists( 'ehc_booking_url' ) ) :
				?>
				<p><a class="ehc-button" href="<?php echo esc_url( ehc_booking_url( get_the_title() ) ); ?>"><?php esc_html_e( 'Book this treatment', 'enamel-house' ); ?></a></p>
			<?php endif; ?>
		</div>
	</article>
	<?php
endwhile;
get_footer();
