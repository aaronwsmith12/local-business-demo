<?php
/** Services: a post type, one ACF field group and the card list used on Elementor pages. */

defined( 'ABSPATH' ) || exit;

add_action(
	'init',
	function () {
		register_post_type(
			'service',
			array(
				'labels'       => array(
					'name'          => 'Services',
					'singular_name' => 'Service',
					'add_new_item'  => 'Add service',
					'edit_item'     => 'Edit service',
				),
				'public'       => true,
				'has_archive'  => 'services',
				'rewrite'      => array( 'slug' => 'services', 'with_front' => false ),
				'menu_icon'    => 'dashicons-carrot',
				'show_in_rest' => true,
				'supports'     => array( 'title', 'editor', 'excerpt', 'page-attributes' ),
			)
		);
	}
);

/** The field group. Kept in code so it travels with the site instead of living only in the database. */
add_action(
	'acf/include_fields',
	function () {
		acf_add_local_field_group(
			array(
				'key'      => 'group_fernhollow_service',
				'title'    => 'Service details',
				'fields'   => array(
					array(
						'key'          => 'field_fh_headline',
						'label'        => 'Headline',
						'name'         => 'headline',
						'type'         => 'text',
						'instructions' => 'The big line at the top of the page.',
						'required'     => 1,
						'maxlength'    => 80,
					),
					array(
						'key'           => 'field_fh_photo',
						'label'         => 'Photo',
						'name'          => 'photo',
						'type'          => 'image',
						'return_format' => 'id',
						'required'      => 1,
					),
					array(
						'key'     => 'field_fh_price',
						'label'   => 'Starting price',
						'name'    => 'starting_price',
						'type'    => 'number',
						'prepend' => '$',
						'min'     => 0,
					),
					array(
						'key'          => 'field_fh_unit',
						'label'        => 'Price is per',
						'name'         => 'price_unit',
						'type'         => 'text',
						'instructions' => 'For example: visit, garden bed.',
					),
					array(
						'key'   => 'field_fh_time',
						'label' => 'How long it takes',
						'name'  => 'time_needed',
						'type'  => 'text',
					),
					array(
						'key'          => 'field_fh_included',
						'label'        => 'What is included',
						'name'         => 'included',
						'type'         => 'textarea',
						'instructions' => 'One item per line.',
						'new_lines'    => '',
					),
				),
				'location' => array(
					array(
						array( 'param' => 'post_type', 'operator' => '==', 'value' => 'service' ),
					),
				),
				'position' => 'acf_after_title',
			)
		);
	}
);

/** "From $85 per visit", or an empty string when no price is set. */
function fernhollow_price_line( $post_id ) {
	$price = get_field( 'starting_price', $post_id );
	if ( ! $price ) {
		return '';
	}
	$unit = get_field( 'price_unit', $post_id );
	return 'From $' . number_format_i18n( $price ) . ( $unit ? ' per ' . $unit : '' );
}

function fernhollow_service_posts() {
	return get_posts(
		array(
			'post_type'   => 'service',
			'numberposts' => 20,
			'orderby'     => 'menu_order',
			'order'       => 'ASC',
		)
	);
}

/** Card photos are cut to the shape they are shown in, so nothing is downloaded and then hidden. */
add_action(
	'after_setup_theme',
	function () {
		add_image_size( 'service-card', 640, 480, true );
		add_image_size( 'service-card-small', 320, 240, true );
	}
);

/** [fernhollow_services] prints the service cards. Use heading="h2" when they come straight after the page title. */
add_shortcode(
	'fernhollow_services',
	function ( $atts ) {
		$tag  = 'h2' === ( $atts['heading'] ?? '' ) ? 'h2' : 'h3';
		$html = '<ul class="fh-services">';
		// On the home page the cards sit below the big photo, so their photos can wait.
		$loading = is_front_page() ? 'lazy' : 'eager';
		foreach ( fernhollow_service_posts() as $service ) {
			$html .= sprintf(
				'<li class="fh-service">%1$s<div class="fh-service__body"><%6$s><a href="%2$s">%3$s</a></%6$s><p>%4$s</p><p class="fh-price">%5$s</p></div></li>',
				wp_get_attachment_image( get_field( 'photo', $service->ID ), 'service-card', false, array( 'sizes' => '(max-width: 700px) 92vw, 280px', 'loading' => $loading ) ),
				esc_url( get_permalink( $service ) ),
				esc_html( get_the_title( $service ) ),
				esc_html( $service->post_excerpt ),
				esc_html( fernhollow_price_line( $service->ID ) ),
				$tag
			);
		}
		return $html . '</ul>';
	}
);
