<?php
/** Setup both sites share: same WordPress settings, same store settings, same products at the same prices. */

defined( 'ABSPATH' ) || exit;

require_once ABSPATH . 'wp-admin/includes/image.php';
require_once ABSPATH . 'wp-admin/includes/file.php';
require_once ABSPATH . 'wp-admin/includes/media.php';

function demo_base_settings() {
	update_option( 'blogname', 'Fernhollow Garden Care' );
	update_option( 'blogdescription', 'Garden care in Marlow Falls' );
	update_option( 'timezone_string', 'America/Denver' );
	update_option( 'default_comment_status', 'closed' );
	update_option( 'permalink_structure', '/%postname%/' );
	foreach ( array( 'hello-world' => 'post', 'sample-page' => 'page' ) as $slug => $type ) {
		$sample = get_page_by_path( $slug, OBJECT, $type );
		if ( $sample ) {
			wp_delete_post( $sample->ID, true );
		}
	}

	WC_Install::create_pages();
	update_option( 'woocommerce_coming_soon', 'no' );
	update_option( 'woocommerce_default_country', 'US:CO' );
	update_option( 'woocommerce_currency', 'USD' );
	update_option( 'woocommerce_allowed_countries', 'specific' );
	update_option( 'woocommerce_specific_allowed_countries', array( 'US' ) );
	update_option( 'woocommerce_onboarding_profile', array( 'skipped' => true ) );
	update_option( 'woocommerce_cod_settings', array( 'enabled' => 'yes', 'title' => 'Pay on delivery or collection', 'description' => 'Pay by card or cash when you get your order.', 'instructions' => 'Pay by card or cash when you get your order.' ) );
	update_option( 'woocommerce_enable_reviews', 'no' );

	$zone = new WC_Shipping_Zone();
	$zone->set_zone_name( 'United States' );
	$zone->add_location( 'US', 'country' );
	$zone->save();
	$flat = $zone->add_shipping_method( 'flat_rate' );
	update_option( "woocommerce_flat_rate_{$flat}_settings", array( 'title' => 'Delivery', 'cost' => '9', 'tax_status' => 'none' ) );
	$pickup = $zone->add_shipping_method( 'local_pickup' );
	update_option( "woocommerce_local_pickup_{$pickup}_settings", array( 'title' => 'Collect from our yard', 'cost' => '', 'tax_status' => 'none' ) );
}

function demo_page( $title, $slug, $content, $extra = array() ) {
	return wp_insert_post(
		array_merge(
			array(
				'post_type'    => 'page',
				'post_status'  => 'publish',
				'post_title'   => $title,
				'post_name'    => $slug,
				'post_content' => $content,
			),
			$extra
		)
	);
}

/** Copies a file into the media library and returns its attachment id. */
function demo_attach( $file, $alt = '', $title = '' ) {
	$tmp = wp_tempnam( basename( $file ) );
	copy( $file, $tmp );
	$id = media_handle_sideload( array( 'name' => basename( $file ), 'tmp_name' => $tmp ), 0, $title ?: null );
	if ( is_wp_error( $id ) ) {
		throw new Exception( basename( $file ) . ': ' . $id->get_error_message() );
	}
	if ( $alt ) {
		update_post_meta( $id, '_wp_attachment_image_alt', $alt );
	}
	return $id;
}
