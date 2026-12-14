<?php
/** Fills the dated "before" site. */

defined( 'ABSPATH' ) || exit;

require '/demo/shared/setup-common.php';
demo_base_settings();
switch_theme( 'fernhollow-2011' );

// The old theme links straight to the original photos.
wp_mkdir_p( WP_CONTENT_DIR . '/demo-images' );
foreach ( glob( '/demo/shared/images/*.jpg' ) as $file ) {
	copy( $file, WP_CONTENT_DIR . '/demo-images/' . basename( $file ) );
}

$home = demo_page( 'Home', 'home', '' );
update_option( 'show_on_front', 'page' );
update_option( 'page_on_front', $home );

demo_page( 'About Us', 'about-us', '<p>Fernhollow Garden Care is a family run business. We are passionate about gardens and we have many years of experience. Our team is friendly and reliable. We take pride in every job big or small. Customer satisfaction is our number one priority.</p><p>Please do not hesitate to contact us.</p>' );
demo_page( 'Our Services', 'our-services', '<p>We offer a wide range of services including but not limited to: garden maintenance, weeding, lawn care, planting, new beds, bed design, hedge cutting, hedge trimming, shrub pruning, mulching, leaf clearing, spring clean ups, autumn clean ups, waste removal, and much more. Prices vary depending on the job so please ring for a price. We will come and have a look and then let you know how much it will be.</p><p>If you do not see what you need then please ask.</p>' );
$gallery = '';
foreach ( glob( '/demo/shared/images/*.jpg' ) as $file ) {
	$gallery .= '<img src="' . content_url( 'demo-images/' . basename( $file ) ) . '">';
}
demo_page( 'Photo Gallery', 'photo-gallery', '<div class="thumbs">' . $gallery . '</div>' );
demo_page( 'Useful Links', 'useful-links', '<p>Links page coming soon!</p>' );
demo_page( 'Contact Us', 'contact-us', '<p>Tel: (303) 555-0142<br>Email: hello (at) fernhollow (dot) example<br>Address: 214 Orchard Lane, Marlow Falls</p><p>Please ring between 8am and 5pm. If we are out on a job please leave a message and we will ring you back.</p>' );

foreach ( require '/demo/shared/products.php' as $item ) {
	$product = new WC_Product_Simple();
	$product->set_name( $item['before_name'] );
	$product->set_regular_price( $item['price'] );
	$product->set_description( $item['before_text'] );
	$product->set_image_id( demo_attach( "/demo/shared/images/products/{$item['image']}.jpg" ) );
	$product->save();
}

flush_rewrite_rules();
