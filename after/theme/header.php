<?php
/** Site header. */
defined( 'ABSPATH' ) || exit;
$fh = fernhollow_business();
?>
<!doctype html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<a class="fh-skip" href="#content">Skip to content</a>
<header class="fh-header">
	<div class="fh-wrap">
		<a class="fh-logo" href="<?php echo esc_url( home_url( '/' ) ); ?>">Fernhollow<span>Garden care in Marlow Falls</span></a>
		<button class="fh-toggle" aria-expanded="false" aria-controls="fh-nav">Menu</button>
		<nav class="fh-nav" id="fh-nav" aria-label="Main">
			<?php wp_nav_menu( array( 'theme_location' => 'main', 'container' => false, 'depth' => 1 ) ); ?>
		</nav>
		<a class="fh-phone" href="tel:<?php echo esc_attr( $fh['tel'] ); ?>"><?php echo esc_html( $fh['phone'] ); ?></a>
	</div>
</header>
