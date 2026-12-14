<?php
/** Builds the rebuilt site: settings, photos, services, Elementor pages, shop and SEO. */

defined( 'ABSPATH' ) || exit;

require '/demo/shared/setup-common.php';
require '/demo/after/elementor.php';

wp_set_current_user( 1 );
demo_base_settings();
switch_theme( 'fernhollow' );

/* ---- Photos ---- */

$photos = array(
	'garden-path'   => 'Stepping stones leading past white rhododendrons and a shaped pine',
	'shade-border'  => 'Stone-edged border filled with hostas under old trees',
	'new-bed'       => 'Curved gravel path beside a newly planted shade bed',
	'clipped-hedge' => 'Low, sharply clipped box hedge around a garden pool',
	'cottage-path'  => 'Stone path between flowering shrubs',
	'rose-arch'     => 'Gravel path running under an arch of climbing roses',
);
foreach ( $photos as $name => $alt ) {
	$photos[ $name ] = demo_attach( "/demo/shared/images/$name.jpg", $alt );
}

$logo = demo_attach( '/demo/after/logo.png', 'Fernhollow Garden Care' );
update_option( 'site_icon', $logo );

/* ---- Services, with the ACF fields filled in ---- */

$services = array(
	array(
		'title' => 'Garden maintenance', 'slug' => 'garden-maintenance', 'photo' => 'shade-border',
		'excerpt' => 'Regular visits to weed, prune, edge and tidy, so the garden never gets ahead of you.',
		'headline' => 'A tidy garden, every two weeks', 'price' => 85, 'unit' => 'visit', 'time' => '2 hours, two people',
		'included' => "Weeding beds and paths\nLight pruning and deadheading\nEdging the lawn\nSweeping up and taking the waste away",
		'content' => '<p>We walk around the garden with you on the first visit and agree what matters most. After that the same two people come every two weeks from March to November.</p><p>You get a short note after each visit saying what we did and what is coming next.</p>',
	),
	array(
		'title' => 'Planting and new beds', 'slug' => 'planting-and-new-beds', 'photo' => 'new-bed',
		'excerpt' => 'New beds planned for your soil and light, planted and mulched in a day or two.',
		'headline' => 'New beds that suit your soil and your light', 'price' => 420, 'unit' => 'garden bed', 'time' => '1 to 2 days',
		'included' => "A planting plan before we dig\nSoil preparation and compost\nAll plants, set out and planted\nTwo inches of bark mulch\nA watering guide for the first summer",
		'content' => '<p>We check the soil and how much sun the bed gets, then send a simple plan with the plants and the price. Nothing is ordered until you say yes.</p><p>Spring and early fall are the best times to plant, so it helps to get in touch a month ahead.</p>',
	),
	array(
		'title' => 'Hedge and shrub trimming', 'slug' => 'hedge-and-shrub-trimming', 'photo' => 'clipped-hedge',
		'excerpt' => 'Straight, healthy hedges up to 8 feet, with every clipping cleared away.',
		'headline' => 'Straight hedges and no clippings left behind', 'price' => 120, 'unit' => 'visit', 'time' => 'Half a day',
		'included' => "Trimming hedges up to 8 feet\nShaping shrubs\nA check for nesting birds first\nClearing and taking away all clippings",
		'content' => '<p>Most hedges look best with two trims a year, in early summer and early fall. We can put both in the calendar so you do not have to think about it.</p><p>If a hedge is over 8 feet we will tell you, and suggest a tree surgeon if it needs one.</p>',
	),
	array(
		'title' => 'Seasonal clean-up', 'slug' => 'seasonal-clean-up', 'photo' => 'rose-arch',
		'excerpt' => 'One big tidy in spring or fall. Leaves, cutting back, mulch and waste.',
		'headline' => 'One big tidy before the season turns', 'price' => 240, 'unit' => 'garden', 'time' => '1 day',
		'included' => "Clearing leaves and dead growth\nCutting back perennials\nFresh mulch on the beds\nTaking all the waste away",
		'content' => '<p>Good for a garden that has been left for a while, or before guests and house photos. Send us two or three photos and we can usually give a price the same day.</p><p>Many people book one clean-up and then move to regular visits.</p>',
	),
);
foreach ( $services as $order => $s ) {
	$id = wp_insert_post(
		array(
			'post_type' => 'service', 'post_status' => 'publish', 'menu_order' => $order,
			'post_title' => $s['title'], 'post_name' => $s['slug'], 'post_excerpt' => $s['excerpt'], 'post_content' => $s['content'],
		)
	);
	update_field( 'field_fh_headline', $s['headline'], $id );
	update_field( 'field_fh_photo', $photos[ $s['photo'] ], $id );
	update_field( 'field_fh_price', $s['price'], $id );
	update_field( 'field_fh_unit', $s['unit'], $id );
	update_field( 'field_fh_time', $s['time'], $id );
	update_field( 'field_fh_included', $s['included'], $id );
	update_post_meta( $id, '_yoast_wpseo_title', $s['title'] . ' in Marlow Falls | Fernhollow' );
	update_post_meta( $id, '_yoast_wpseo_metadesc', $s['excerpt'] . ' From $' . $s['price'] . ' per ' . $s['unit'] . ' in Marlow Falls.' );
}

/* ---- Shop ---- */

$categories = array(
	'Plants' => 'House plants, patio plants and garden plants, each with light and watering notes.',
	'Tools'  => 'The hand tools we use ourselves.',
);
foreach ( $categories as $name => $text ) {
	$term                = wp_insert_term( $name, 'product_cat', array( 'description' => $text ) );
	$categories[ $name ] = $term['term_id'];
}
foreach ( require '/demo/shared/products.php' as $i => $item ) {
	$product = new WC_Product_Simple();
	$product->set_name( $item['name'] );
	$product->set_sku( sprintf( 'FH-%03d', $i + 1 ) );
	$product->set_regular_price( $item['price'] );
	$product->set_short_description( $item['note'] );
	$product->set_description( wpautop( $item['text'] ) );
	$product->set_category_ids( array( $categories[ $item['category'] ] ) );
	$product->set_manage_stock( true );
	$product->set_stock_quantity( $item['stock'] );
	$product->set_menu_order( $i );
	$product->set_image_id( demo_attach( "/demo/shared/images/products/{$item['image']}.jpg", $item['alt'] ) );
	$attributes = array();
	foreach ( $item['facts'] as $label => $value ) {
		$attribute = new WC_Product_Attribute();
		$attribute->set_name( $label );
		$attribute->set_options( array( $value ) );
		$attribute->set_visible( true );
		$attributes[] = $attribute;
	}
	$product->set_attributes( $attributes );
	$id = $product->save();
	update_post_meta( $id, '_yoast_wpseo_title', $item['name'] . ', $' . $item['price'] . ' | Fernhollow shop' );
	update_post_meta( $id, '_yoast_wpseo_metadesc', $item['note'] . ' ' . strtok( $item['text'], '.' ) . '. Delivery is a flat $9.' );
}
update_option( 'woocommerce_notify_low_stock_amount', 5 );
update_option( 'woocommerce_stock_format', 'low_amount' );

/* ---- Pages built in Elementor ---- */

update_option( 'elementor_disable_color_schemes', 'yes' );
update_option( 'elementor_disable_typography_schemes', 'yes' );
update_option( 'elementor_google_font', '0' );
update_option( 'elementor_optimized_image_loading', '1' );
update_option( 'elementor_css_print_method', 'external' );
update_option( 'elementor_experiment-container', 'active' );
update_option( 'elementor_experiment-e_font_icon_svg', 'active' );
update_option( 'elementor_onboarded', true );

$home = demo_page( 'Home', 'home', '' );
update_option( 'show_on_front', 'page' );
update_option( 'page_on_front', $home );

$steps = array(
	array( '1. Tell us what you need', 'Use the form or call. Two or three photos help a lot.' ),
	array( '2. Get a price in writing', 'We visit if the job needs it, then send one clear price.' ),
	array( '3. We do the work', 'The same people each time, and we take the waste away.' ),
);
el_save(
	$home,
	array(
		el_box(
			array(
				'content_width' => 'full', 'flex_direction' => 'row', 'flex_direction_tablet' => 'column-reverse', 'flex_direction_mobile' => 'column-reverse',
				'flex_gap' => el_gap( 0 ), 'padding' => el_pad( 0, 0 ), 'css_classes' => 'fh-hero',
			),
			array(
				el_box(
					array(
						'content_width' => 'full', 'width' => el_pct( 46 ), 'width_tablet' => el_pct( 100 ), 'width_mobile' => el_pct( 100 ),
						'flex_direction' => 'column', 'flex_justify_content' => 'center', 'flex_gap' => el_gap( 24 ),
						'padding' => el_pad( 80, 56 ), 'padding_tablet' => el_pad( 48, 40 ), 'padding_mobile' => el_pad( 36, 20 ),
					),
					array(
						el_heading( 'We look after gardens in Marlow Falls', 'h1' ),
						el_text( '<p>Regular visits, new planting and hedge work, with prices you can see before you call.</p>' ),
						el_box(
							array( 'content_width' => 'full', 'flex_direction' => 'row', 'flex_wrap' => 'wrap', 'flex_gap' => el_gap( 14 ), 'padding' => el_pad( 0, 0 ) ),
							array( el_button( 'Get a quote', '/contact/' ), el_button( 'See services and prices', '/services/', 'fh-quiet' ) ),
							true
						),
					),
					true
				),
				el_box(
					array( 'content_width' => 'full', 'width' => el_pct( 54 ), 'width_tablet' => el_pct( 100 ), 'width_mobile' => el_pct( 100 ), 'padding' => el_pad( 0, 0 ) ),
					array( el_image( $photos['garden-path'], 'large' ) ),
					true
				),
			)
		),
		el_section( array( el_heading( 'What we do, and what it costs' ), el_widget( 'shortcode', array( 'shortcode' => '[fernhollow_services]' ) ) ) ),
		el_section(
			array(
				el_heading( 'How it works' ),
				el_columns( array_map( fn( $s ) => array( el_heading( $s[0], 'h3' ), el_text( "<p>{$s[1]}</p>" ) ), $steps ), array( 33, 33, 33 ), 40 ),
			),
			'fh-band fh-steps'
		),
		el_section(
			array(
				el_columns(
					array(
						array( el_image( $photos['cottage-path'], 'large', 'fh-round' ) ),
						array(
							el_heading( 'The same two people, every visit' ),
							el_text( '<p>A garden does better when someone knows it. We keep notes on what was planted, what struggled and what is due next, so you never have to explain your garden twice.</p><p>If something we planted dies in its first year, we replace it.</p>' ),
							el_button( 'About us', '/about/' ),
						),
					),
					array( 50, 50 )
				),
			)
		),
		el_section(
			array(
				el_heading( 'From our yard' ),
				el_text( '<p>A short list of plants and tools we would buy ourselves. Delivery is a flat $9, or collect for free.</p>' ),
				el_widget( 'shortcode', array( 'shortcode' => '[products limit="4" columns="4" orderby="menu_order"]' ) ),
				el_button( 'See the whole shop', '/shop/' ),
			),
			'fh-band'
		),
		el_section(
			array(
				el_heading( 'Common questions' ),
				el_accordion(
					array(
						'Which areas do you cover?' => 'Marlow Falls and about 15 miles around it. If you are a bit further out, ask. We may already have a garden near you.',
						'Do I need to be home?'     => 'No. As long as we can get into the garden, we will do the work and send you a note afterwards.',
						'What happens if it rains?' => 'We work through light rain. If it is too wet for the soil we will text you by 8am and come on the next dry day.',
						'Is there a contract?'      => 'No. Regular visits run month to month, and you can pause or stop with two weeks of notice.',
					)
				),
			)
		),
		el_section(
			array(
				el_heading( 'Tell us about your garden' ),
				el_text( '<p>We reply within one working day. Or call <a href="tel:+13035550142">(303) 555-0142</a>, Monday to Friday, 8am to 5pm.</p>' ),
				el_button( 'Get a quote', '/contact/' ),
			),
			'fh-cta'
		),
	)
);

$about = demo_page( 'About', 'about', '' );
el_save(
	$about,
	array(
		el_section(
			array(
				el_columns(
					array(
						array(
							el_heading( 'A small team that stays with your garden', 'h1' ),
							el_text( '<p>Fernhollow is a family business with six gardeners, two vans and a yard on Orchard Lane. We look after private gardens around Marlow Falls.</p><p>We stay small on purpose. Each garden gets the same pair of gardeners, and they decide together with you what to do next.</p>' ),
						),
						array( el_image( $photos['rose-arch'], 'large', 'fh-round' ) ),
					),
					array( 54, 46 )
				),
			)
		),
		el_section(
			array(
				el_heading( 'What you can expect from us' ),
				el_columns(
					array(
						array( el_heading( 'A price in writing', 'h3' ), el_text( '<p>You know the cost before we start. If the job changes, we stop and ask.</p>' ) ),
						array( el_heading( 'A clean finish', 'h3' ), el_text( '<p>We sweep up and take all the green waste with us, every time.</p>' ) ),
						array( el_heading( 'Plants that last', 'h3' ), el_text( '<p>We replace anything we planted that dies in its first year.</p>' ) ),
					),
					array( 33, 33, 33 ),
					40
				),
			),
			'fh-band fh-steps'
		),
		el_section( array( el_heading( 'Tell us about your garden' ), el_button( 'Get a quote', '/contact/' ) ), 'fh-cta' ),
	)
);

$contact = demo_page( 'Contact', 'contact', '' );
el_save(
	$contact,
	array(
		el_section(
			array(
				el_columns(
					array(
						array(
							el_heading( 'Get a quote', 'h1' ),
							el_text( '<p>Tell us what you need and we will reply within one working day.</p><p><strong>Call</strong><br><a href="tel:+13035550142">(303) 555-0142</a></p><p><strong>Email</strong><br><a href="mailto:hello@fernhollow.example">hello@fernhollow.example</a></p><p><strong>Yard</strong><br>214 Orchard Lane, Marlow Falls<br>Monday to Friday, 8am to 5pm</p>' ),
						),
						array( el_widget( 'shortcode', array( 'shortcode' => '<div id="quote">[fernhollow_quote]</div>' ) ) ),
					),
					array( 42, 58 )
				),
			)
		),
	)
);

/* ---- Menu ---- */

$menu = wp_create_nav_menu( 'Main' );
$items = array(
	array( 'Services', get_post_type_archive_link( 'service' ) ),
	array( 'Shop', wc_get_page_permalink( 'shop' ) ),
	array( 'About', get_permalink( $about ) ),
	array( 'Contact', get_permalink( $contact ) ),
	array( 'Cart', wc_get_cart_url() ),
);
foreach ( $items as [ $label, $url ] ) {
	wp_update_nav_menu_item( $menu, 0, array( 'menu-item-title' => $label, 'menu-item-url' => $url, 'menu-item-status' => 'publish' ) );
}
set_theme_mod( 'nav_menu_locations', array( 'main' => $menu ) );

/* ---- SEO ---- */

$pages = array(
	$home                            => array( 'Garden care in Marlow Falls | Fernhollow', 'Garden maintenance, planting and hedge trimming in Marlow Falls. See prices up front and get a written quote within one working day.' ),
	$about                           => array( 'About our gardeners | Fernhollow Garden Care', 'A family business with six gardeners in Marlow Falls. The same two people look after your garden on every visit.' ),
	$contact                         => array( 'Get a garden care quote | Fernhollow', 'Tell us about your garden in Marlow Falls and get a written price within one working day. Call (303) 555-0142 or send the form.' ),
	wc_get_page_id( 'shop' )         => array( 'Plants and garden tools | Fernhollow shop', 'House plants, patio plants and hand tools picked by working gardeners. Flat $9 delivery, or collect for free in Marlow Falls.' ),
);
foreach ( $pages as $id => [ $title, $description ] ) {
	update_post_meta( $id, '_yoast_wpseo_title', $title );
	update_post_meta( $id, '_yoast_wpseo_metadesc', $description );
}

$titles = get_option( 'wpseo_titles', array() );
$titles = array_merge(
	$titles,
	array(
		'company_or_person'              => 'company',
		'company_name'                   => 'Fernhollow Garden Care',
		'company_logo'                   => wp_get_attachment_url( $logo ),
		'company_logo_id'                => $logo,
		'breadcrumbs-enable'             => true,
		'title-ptarchive-service'        => 'Garden services and prices in Marlow Falls | Fernhollow',
		'metadesc-ptarchive-service'     => 'Garden maintenance from $85, hedge trimming from $120, new beds from $420 and seasonal clean-ups from $240 in Marlow Falls.',
		'bctitle-ptarchive-service'      => 'Services',
		'title-tax-product_cat'          => '%%term_title%% | Fernhollow shop',
		'metadesc-tax-product_cat'       => '%%category_description%%',
		'disable-author'                 => true,
		'disable-date'                   => true,
		'disable-attachment'             => true,
		'noindex-tax-product_tag'        => true,
		'noindex-tax-category'           => true,
	)
);
update_option( 'wpseo_titles', $titles );
foreach ( array( 'cart', 'checkout', 'myaccount' ) as $private ) {
	update_post_meta( wc_get_page_id( $private ), '_yoast_wpseo_meta-robots-noindex', '1' );
}
update_option( 'blog_public', '1' );

// Skip the plugins' welcome pages. Otherwise the first form an admin sends lands on one.
WPSEO_Options::set( 'should_redirect_after_install_free', false );
delete_transient( '_wc_activation_redirect' );

/* ---- Page cache ---- */

// Logged-in visitors and anyone with something in the cart always get a fresh page.
update_option(
	'cache_enabler',
	array_merge(
		(array) get_option( 'cache_enabler' ),
		array(
			'cache_expires'     => 1,
			'cache_expiry_time' => 10, // Hours. Shorter than the 12 hours a form's security token is sure to last.
			'excluded_cookies'  => '/^(wp-postpass|wordpress_logged_in|comment_author|woocommerce_items_in_cart|wp_woocommerce_session)_?/',
		)
	)
);

flush_rewrite_rules();
\Elementor\Plugin::$instance->files_manager->clear_cache();
