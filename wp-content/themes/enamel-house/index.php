<?php
get_header();
$heading = is_home() && get_option( 'page_for_posts' ) ? get_the_title( get_option( 'page_for_posts' ) ) : wp_strip_all_tags( get_the_archive_title() );
$heading = is_search() ? __( 'Search results', 'enamel-house' ) : $heading;
?>
<div class="page-head"><div class="wrap"><h1><?php echo esc_html( $heading ); ?></h1></div></div>
<div class="page-body wrap">
	<?php if ( have_posts() ) : ?>
		<ul class="post-list">
			<?php
			while ( have_posts() ) :
				the_post();
				?>
				<li>
					<h2><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2>
					<p class="meta"><?php echo esc_html( get_the_date() ); ?></p>
					<?php the_excerpt(); ?>
				</li>
			<?php endwhile; ?>
		</ul>
		<?php the_posts_pagination(); ?>
	<?php else : ?>
		<p><?php esc_html_e( 'Nothing here yet.', 'enamel-house' ); ?></p>
	<?php endif; ?>
</div>
<?php
get_footer();
