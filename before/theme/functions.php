<?php
/** Typical habits of an older hand-built theme: everything loads everywhere, in the head, at full size. */

add_theme_support( 'woocommerce' );

add_action(
	'wp_enqueue_scripts',
	function () {
		$uri = get_template_directory_uri();
		wp_enqueue_style( 'fh2011', $uri . '/style.css', array(), '1.0' );
		wp_enqueue_script( 'jquery-ui-tabs' );
		wp_enqueue_script( 'jquery-ui-accordion' );
		wp_enqueue_script( 'jquery-effects-core' );
		wp_enqueue_script( 'fh2011-slider', $uri . '/slider.js', array( 'jquery', 'jquery-effects-core' ), '1.0' );
	}
);

/** Product photos were added at full size and shrunk with CSS. */
add_filter( 'single_product_archive_thumbnail_size', fn() => 'full' );
add_filter( 'woocommerce_gallery_image_size', fn() => 'full' );
add_filter( 'wp_calculate_image_srcset', '__return_false' );
add_filter( 'wp_lazy_loading_enabled', '__return_false' );

/** The old theme never asked WordPress for real page titles: every page has the same one. */
add_action(
	'wp_head',
	function () {
		echo '<title>Fernhollow Garden Care - Home</title>' . "\n";
		echo '<meta name="keywords" content="garden, gardener, gardening, lawn, hedge, plants, best gardener, cheap gardener, garden care">' . "\n";
	},
	1
);

function fh2011_img( $name ) {
	return esc_url( content_url( 'demo-images/' . $name . '.jpg' ) );
}
