<?php
/** One service. Everything in the top section comes from the ACF "Service details" fields. */
defined( 'ABSPATH' ) || exit;
get_header();
the_post();
$included = array_filter( array_map( 'trim', explode( "\n", (string) get_field( 'included' ) ) ) );
?>
<main id="content" class="fh-wrap fh-page">
	<div class="fh-split">
		<div>
			<?php yoast_breadcrumb( '<p>', '</p>' ); ?>
			<h1><?php the_field( 'headline' ); ?></h1>
			<p class="fh-lead"><?php echo esc_html( get_the_excerpt() ); ?></p>
			<dl class="fh-facts">
				<?php if ( fernhollow_price_line( get_the_ID() ) ) : ?>
					<div><dt>Price</dt><dd><?php echo esc_html( fernhollow_price_line( get_the_ID() ) ); ?></dd></div>
				<?php endif; ?>
				<?php if ( get_field( 'time_needed' ) ) : ?>
					<div><dt>Time</dt><dd><?php the_field( 'time_needed' ); ?></dd></div>
				<?php endif; ?>
			</dl>
			<a class="fh-btn" href="<?php echo esc_url( home_url( '/contact/' ) ); ?>">Get a quote</a>
		</div>
		<figure style="margin:0"><?php echo wp_get_attachment_image( get_field( 'photo' ), 'large', false, array( 'loading' => 'eager', 'fetchpriority' => 'high', 'sizes' => '(max-width: 860px) 92vw, 520px' ) ); ?></figure>
	</div>
	<div class="fh-split" style="margin-top:clamp(2rem,5vw,4rem)">
		<div><h2 style="margin-top:0">How it works</h2><?php the_content(); ?></div>
		<?php if ( $included ) : ?>
			<div>
				<h2 style="margin-top:0">What is included</h2>
				<ul class="fh-ticks">
					<?php foreach ( $included as $item ) : ?>
						<li><?php echo esc_html( $item ); ?></li>
					<?php endforeach; ?>
				</ul>
			</div>
		<?php endif; ?>
	</div>
</main>
<?php
get_footer();
