<?php
/**
 * Plugin Name: BeeBI Adventskalender
 * Description: Bindet den BeeBI-Adventskalender per Shortcode [beebi_adventskalender] ein.
 * Version:     1.0.0
 * Author:      BeeBI Consulting GmbH
 * License:     Proprietary
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * [beebi_adventskalender height="100vh"]
 *
 * The calendar is a self-contained page (fixed overlays, own html/body styles),
 * so it is embedded in an iframe to keep it isolated from the theme's CSS.
 */
function beebi_adventskalender_shortcode( $atts ) {
	$atts = shortcode_atts(
		array( 'height' => '100vh' ),
		$atts,
		'beebi_adventskalender'
	);

	// Allow only simple CSS lengths such as 100vh, 900px, 80%.
	$height = preg_match( '/^\d+(\.\d+)?(px|vh|%|em|rem)$/', $atts['height'] ) ? $atts['height'] : '100vh';
	$src    = plugins_url( 'calendar/index.html', __FILE__ );

	return sprintf(
		'<iframe src="%s" title="%s" loading="lazy" style="display:block;width:100%%;height:%s;min-height:640px;border:0;"></iframe>',
		esc_url( $src ),
		esc_attr__( 'BeeBI Adventskalender', 'beebi-adventskalender' ),
		esc_attr( $height )
	);
}
add_shortcode( 'beebi_adventskalender', 'beebi_adventskalender_shortcode' );
