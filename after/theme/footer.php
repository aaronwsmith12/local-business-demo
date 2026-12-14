<?php
/** Site footer. */
defined( 'ABSPATH' ) || exit;
$fh = fernhollow_business();
?>
<footer class="fh-footer">
	<div class="fh-wrap">
		<div>
			<h2>Contact</h2>
			<p><a href="tel:<?php echo esc_attr( $fh['tel'] ); ?>"><?php echo esc_html( $fh['phone'] ); ?></a></p>
			<p><a href="mailto:<?php echo esc_attr( $fh['email'] ); ?>"><?php echo esc_html( $fh['email'] ); ?></a></p>
			<p><?php echo esc_html( "{$fh['street']}, {$fh['city']}" ); ?></p>
		</div>
		<div>
			<h2>Hours</h2>
			<p>Monday to Friday, 8am to 5pm</p>
			<p>Yard closed at weekends</p>
		</div>
		<div>
			<h2>Services</h2>
			<ul>
				<?php foreach ( fernhollow_service_posts() as $service ) : ?>
					<li><a href="<?php echo esc_url( get_permalink( $service ) ); ?>"><?php echo esc_html( get_the_title( $service ) ); ?></a></li>
				<?php endforeach; ?>
			</ul>
		</div>
		<p class="fh-demo">Demo site. Fernhollow is a made-up business.</p>
	</div>
</footer>
<?php wp_footer(); ?>
</body>
</html>
