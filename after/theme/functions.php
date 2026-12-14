<?php
/** Fernhollow child theme. */

defined( 'ABSPATH' ) || exit;

add_action(
	'after_setup_theme',
	function () {
		register_nav_menus( array( 'main' => 'Main menu' ) );
		add_theme_support( 'woocommerce' );
	}
);

add_action(
	'wp_enqueue_scripts',
	function () {
		wp_enqueue_style( 'fernhollow', get_stylesheet_uri(), array( 'hello-elementor' ), filemtime( get_stylesheet_directory() . '/style.css' ) );
		wp_enqueue_script( 'fernhollow-menu', get_stylesheet_directory_uri() . '/menu.js', array(), '1.0.0', array( 'strategy' => 'defer', 'in_footer' => true ) );
	},
	20
);

add_action(
	'wp_head',
	function () {
		printf( '<link rel="preload" href="%s" as="font" type="font/woff2" crossorigin>' . "\n", esc_url( get_stylesheet_directory_uri() . '/fonts/hepta-slab-latin-600-normal.woff2' ) );
		echo "<script>document.documentElement.classList.add('fh-js')</script>\n";
	},
	1
);

/** Give every page one <main id="content">, which is where the "Skip to content" link goes. */
remove_action( 'woocommerce_before_main_content', 'woocommerce_output_content_wrapper', 10 );
remove_action( 'woocommerce_after_main_content', 'woocommerce_output_content_wrapper_end', 10 );
add_action( 'woocommerce_before_main_content', fn() => print( '<main id="content" class="site-main">' ), 10 );
add_action( 'woocommerce_after_main_content', fn() => print( '</main>' ), 10 );

/* Shop: category links above the list, a one-line note on each card, delivery facts by the buy button. */

/** Each product has one photo, so it needs no slider, zoom or lightbox scripts. Without them it shows straight away. */
add_action(
	'wp',
	function () {
		foreach ( array( 'zoom', 'lightbox', 'slider' ) as $feature ) {
			remove_theme_support( "wc-product-gallery-$feature" );
		}
	}
);

add_filter( 'loop_shop_per_page', fn() => 12 );
remove_action( 'woocommerce_before_shop_loop', 'woocommerce_result_count', 20 );
remove_action( 'woocommerce_sidebar', 'woocommerce_get_sidebar', 10 );

add_action(
	'woocommerce_before_shop_loop',
	function () {
		$terms = get_terms( array( 'taxonomy' => 'product_cat', 'hide_empty' => true ) );
		echo '<ul class="fh-cats">';
		printf( '<li><a href="%s"%s>Everything</a></li>', esc_url( wc_get_page_permalink( 'shop' ) ), is_shop() ? ' aria-current="page"' : '' );
		foreach ( $terms as $term ) {
			printf( '<li><a href="%s"%s>%s</a></li>', esc_url( get_term_link( $term ) ), is_product_category( $term->slug ) ? ' aria-current="page"' : '', esc_html( $term->name ) );
		}
		echo '</ul>';
	},
	5
);

add_action(
	'woocommerce_after_shop_loop_item_title',
	function () {
		global $product;
		if ( $product->get_short_description() ) {
			echo '<p class="fh-loop-note">' . esc_html( wp_strip_all_tags( $product->get_short_description() ) ) . '</p>';
		}
	},
	5
);

add_action(
	'woocommerce_after_add_to_cart_form',
	function () {
		echo '<p class="fh-delivery"><strong>Delivery is a flat $9</strong>, or collect from our yard at 214 Orchard Lane for free. Plants are packed by hand and sent Monday to Wednesday so they never sit in a depot over a weekend.</p>';
	}
);
