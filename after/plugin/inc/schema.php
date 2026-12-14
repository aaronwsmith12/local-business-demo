<?php
/** Adds the local business and service details to the schema graph Yoast SEO already prints. */

defined( 'ABSPATH' ) || exit;

add_filter(
	'wpseo_schema_organization',
	function ( $data ) {
		$b = fernhollow_business();

		$data['@type']       = array( 'Organization', 'LocalBusiness' );
		$data['telephone']   = $b['tel'];
		$data['email']       = $b['email'];
		$data['priceRange']  = '$$';
		$data['areaServed']  = $b['city'];
		$data['address']     = array(
			'@type'           => 'PostalAddress',
			'streetAddress'   => $b['street'],
			'addressLocality' => $b['city'],
			'addressRegion'   => $b['region'],
			'postalCode'      => $b['zip'],
			'addressCountry'  => 'US',
		);
		$data['openingHoursSpecification'] = array(
			array(
				'@type'     => 'OpeningHoursSpecification',
				'dayOfWeek' => array( 'Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday' ),
				'opens'     => '08:00',
				'closes'    => '17:00',
			),
		);
		return $data;
	}
);

add_filter(
	'wpseo_schema_graph',
	function ( $graph ) {
		if ( ! is_singular( 'service' ) ) {
			return $graph;
		}
		$id      = get_queried_object_id();
		$service = array(
			'@type'       => 'Service',
			'@id'         => get_permalink( $id ) . '#service',
			'name'        => get_the_title( $id ),
			'description' => get_the_excerpt( $id ),
			'areaServed'  => fernhollow_business()['city'],
			'provider'    => array( '@id' => home_url( '/#organization' ) ),
		);
		$price = get_field( 'starting_price', $id );
		if ( $price ) {
			$service['offers'] = array(
				'@type'              => 'Offer',
				'priceCurrency'      => 'USD',
				'priceSpecification' => array(
					'@type'         => 'PriceSpecification',
					'minPrice'      => $price,
					'priceCurrency' => 'USD',
				),
			);
		}
		$graph[] = $service;
		return $graph;
	}
);
