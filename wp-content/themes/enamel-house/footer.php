</main>
<div class="frieze" aria-hidden="true"></div>
<footer class="site-footer">
	<div class="wrap">
		<div>
			<h2><?php bloginfo( 'name' ); ?></h2>
			<p><?php echo nl2br( esc_html( eh_detail( 'address' ) ) ); ?></p>
		</div>
		<div>
			<h2><?php esc_html_e( 'Opening hours', 'enamel-house' ); ?></h2>
			<p><?php echo nl2br( esc_html( eh_detail( 'hours' ) ) ); ?></p>
		</div>
		<div>
			<h2><?php esc_html_e( 'Phone', 'enamel-house' ); ?></h2>
			<p><a href="tel:<?php echo esc_attr( preg_replace( '/[^\d+]/', '', eh_detail( 'phone' ) ) ); ?>"><?php echo esc_html( eh_detail( 'phone' ) ); ?></a></p>
		</div>
	</div>
</footer>
<?php wp_footer(); ?>
</body>
</html>
