<?php
/** Speed: modern image format, and store scripts only where the store is. */

defined( 'ABSPATH' ) || exit;

/** Uploaded JPEGs get WebP sizes. */
add_filter(
	'image_editor_output_format',
	function ( $formats ) {
		$formats['image/jpeg'] = 'image/webp';
		return $formats;
	}
);
add_filter( 'wp_editor_set_quality', fn( $quality, $mime ) => 'image/webp' === $mime ? 62 : $quality, 10, 2 );

/** The emoji script is not needed: every current browser draws emoji itself. */
add_action(
	'init',
	function () {
		remove_action( 'wp_head', 'print_emoji_detection_script', 7 );
		remove_action( 'wp_print_styles', 'print_emoji_styles' );
	}
);

/** Each page only loads the styles and scripts it uses. */
add_action(
	'wp_enqueue_scripts',
	function () {
		$store      = is_woocommerce();
		$block_shop = is_cart() || is_checkout() || is_account_page(); // Built from WordPress blocks.
		$elementor  = is_singular() && get_post_meta( get_queried_object_id(), '_elementor_edit_mode', true );
		$styles     = array();
		$scripts    = array();

		if ( ! $store && ! $block_shop ) {
			// The theme styles the product cards on the home page itself.
			$styles = array( 'woocommerce-general', 'woocommerce-layout', 'woocommerce-smallscreen', 'wc-blocks-style' );
			if ( ! is_front_page() ) {
				$scripts = array( 'wc-add-to-cart', 'woocommerce', 'wc-cart-fragments', 'wc-order-attribution', 'sourcebuster-js' );
			}
		}
		if ( ! $block_shop ) {
			$styles = array_merge( $styles, array( 'wp-block-library', 'global-styles', 'classic-theme-styles' ) );
		}
		if ( ! $elementor && ! is_preview() ) {
			$styles[] = 'elementor-frontend';
			$styles[] = 'elementor-post-' . get_option( 'elementor_active_kit' );
		}

		array_map( 'wp_dequeue_style', $styles );
		array_map( 'wp_dequeue_script', $scripts );
	},
	99
);

/** The header and footer are the child theme's own, so the parent's styles for them are not used. */
add_filter( 'hello_elementor_header_footer', '__return_false' );

/** Only needed by scripts written for jQuery before 2020. Nothing here is. */
add_action(
	'wp_default_scripts',
	function ( $scripts ) {
		if ( ! is_admin() && isset( $scripts->registered['jquery'] ) ) {
			$scripts->registered['jquery']->deps = array_diff( $scripts->registered['jquery']->deps, array( 'jquery-migrate' ) );
		}
	}
);
