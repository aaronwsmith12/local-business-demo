<?php
/** Small helpers that write Elementor page data. The result opens and edits in Elementor like any other page. */

defined( 'ABSPATH' ) || exit;

function el_id() {
	static $n = 0;
	return substr( md5( 'fernhollow' . ( ++$n ) ), 0, 7 );
}

function el_box( $settings, $children, $inner = false ) {
	return array( 'id' => el_id(), 'elType' => 'container', 'isInner' => $inner, 'settings' => $settings, 'elements' => $children );
}

function el_widget( $type, $settings ) {
	return array( 'id' => el_id(), 'elType' => 'widget', 'widgetType' => $type, 'settings' => $settings, 'elements' => array() );
}

function el_heading( $text, $tag = 'h2' ) {
	return el_widget( 'heading', array( 'title' => $text, 'header_size' => $tag ) );
}

function el_text( $html ) {
	return el_widget( 'text-editor', array( 'editor' => $html ) );
}

function el_button( $text, $url, $class = '' ) {
	return el_widget( 'button', array( 'text' => $text, 'link' => array( 'url' => home_url( $url ) ), '_css_classes' => $class ) );
}

function el_image( $id, $size = 'large', $class = '' ) {
	return el_widget( 'image', array( 'image' => array( 'id' => $id, 'url' => wp_get_attachment_url( $id ) ), 'image_size' => $size, '_css_classes' => $class ) );
}

function el_px( $n ) {
	return array( 'unit' => 'px', 'size' => $n, 'sizes' => array() );
}

function el_pct( $n ) {
	return array( 'unit' => '%', 'size' => $n, 'sizes' => array() );
}

function el_pad( $y, $x ) {
	return array( 'unit' => 'px', 'top' => "$y", 'bottom' => "$y", 'left' => "$x", 'right' => "$x", 'isLinked' => false );
}

function el_gap( $n ) {
	return array( 'unit' => 'px', 'size' => $n, 'column' => "$n", 'row' => "$n", 'isLinked' => true );
}

/** Questions and answers that open and close. Each answer is its own container, as Elementor expects. */
function el_accordion( $questions ) {
	$items   = array();
	$answers = array();
	foreach ( $questions as $question => $answer ) {
		$items[]   = array( '_id' => el_id(), 'item_title' => $question );
		$answers[] = el_box( array( 'content_width' => 'full', 'padding' => el_pad( 0, 0 ) ), array( el_text( "<p>$answer</p>" ) ), true );
	}
	$widget             = el_widget( 'nested-accordion', array( 'items' => $items, 'title_tag' => 'h3' ) );
	$widget['elements'] = $answers;
	return $widget;
}

/** A full-width band with centred content. */
function el_section( $children, $class = '', $more = array() ) {
	return el_box(
		array_merge(
			array(
				'content_width'  => 'boxed',
				'flex_direction' => 'column',
				'flex_gap'       => el_gap( 24 ),
				'padding'        => el_pad( 80, 40 ),
				'padding_mobile' => el_pad( 48, 20 ),
				'css_classes'    => $class,
			),
			$more
		),
		$children
	);
}

/** Columns side by side that stack on phones. */
function el_columns( $columns, $widths, $gap = 48 ) {
	$out = array();
	foreach ( $columns as $i => $children ) {
		$out[] = el_box(
			array(
				'content_width'  => 'full',
				'width'          => el_pct( $widths[ $i ] ),
				'width_mobile'   => el_pct( 100 ),
				'flex_direction' => 'column',
				'flex_gap'       => el_gap( 16 ),
				'padding'        => el_pad( 0, 0 ),
			),
			$children,
			true
		);
	}
	return el_box(
		array(
			'content_width'         => 'full',
			'flex_direction'        => 'row',
			'flex_direction_mobile' => 'column',
			'flex_wrap'             => 'nowrap',
			'flex_gap'              => el_gap( $gap ),
			'flex_gap_mobile'       => el_gap( 28 ),
			'padding'               => el_pad( 0, 0 ),
		),
		$out,
		true
	);
}

function el_save( $post_id, $sections ) {
	update_post_meta( $post_id, '_elementor_edit_mode', 'builder' );
	update_post_meta( $post_id, '_elementor_template_type', 'wp-page' );
	update_post_meta( $post_id, '_elementor_version', ELEMENTOR_VERSION );
	update_post_meta( $post_id, '_wp_page_template', 'elementor-page.php' );
	update_post_meta( $post_id, '_elementor_data', wp_slash( wp_json_encode( $sections ) ) );
}
