<?php
/**
 * Plugin Name: Fernhollow Site
 * Description: Service pages, ACF fields, quote form and local business schema for the Fernhollow demo.
 * Version: 1.0.0
 * Requires Plugins: advanced-custom-fields
 * License: GPL-2.0-or-later
 */

defined( 'ABSPATH' ) || exit;

require __DIR__ . '/inc/services.php';
require __DIR__ . '/inc/quote-form.php';
require __DIR__ . '/inc/schema.php';
require __DIR__ . '/inc/speed.php';

/** Contact details in one place, so the header, footer, form and schema always match. */
function fernhollow_business() {
	return array(
		'name'   => 'Fernhollow Garden Care',
		'phone'  => '(303) 555-0142',
		'tel'    => '+13035550142',
		'email'  => 'hello@fernhollow.example',
		'street' => '214 Orchard Lane',
		'city'   => 'Marlow Falls',
		'region' => 'CO',
		'zip'    => '80000',
	);
}
