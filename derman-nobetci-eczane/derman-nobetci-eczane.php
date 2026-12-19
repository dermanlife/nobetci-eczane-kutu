<?php
/**
 * Plugin Name:       Derman Nöbetçi Eczane Kutusu
 * Plugin URI:        https://derman.life/kutu
 * Description:       Shows today's on-duty pharmacy list (nöbetçi eczaneler) for a Turkish district, served by derman.life. Shortcode, block and widget. No cookies, no tracking scripts.
 * Version:           1.0.0
 * Requires at least: 6.1
 * Requires PHP:      7.4
 * Author:            Derman
 * Author URI:        https://derman.life
 * License:           GPLv2 or later
 * License URI:       https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain:       derman-nobetci-eczane
 * Domain Path:       /languages
 *
 * @package DermanNobetciEczane
 */

defined( 'ABSPATH' ) || exit;

define( 'DERMAN_NE_VERSION', '1.0.0' );
define( 'DERMAN_NE_FILE', __FILE__ );
define( 'DERMAN_NE_DIR', plugin_dir_path( __FILE__ ) );

/*
 * Version of the box terms (kullanım koşulları) shown on the settings page; matches the
 * "Sürüm" on https://derman.life/kutu. Version 2 only widens the site owner's rights
 * (plugin sentence in term 2), so an acceptance of Version 1 stays valid: see
 * derman_ne_terms_accepted(). A future version that narrows rights must drop the old one there.
 */
define( 'DERMAN_NE_TERMS_VERSION', '2' );
define( 'DERMAN_NE_OPTION', 'derman_ne_terms_accepted' );

/*
 * Optional "Tüm liste →" link to derman.life under the box. Off by default;
 * shown only when the site owner ticks it on the settings page.
 */
define( 'DERMAN_NE_LINK_OPTION', 'derman_ne_show_link' );

require_once DERMAN_NE_DIR . 'includes/render.php';
require_once DERMAN_NE_DIR . 'includes/settings.php';
require_once DERMAN_NE_DIR . 'includes/widget.php';

/**
 * Shortcode, block and widget registration.
 */
function derman_ne_init() {
	add_shortcode( 'derman_nobetci', 'derman_ne_shortcode' );

	$asset = include DERMAN_NE_DIR . 'blocks/nobetci/index.asset.php';
	wp_register_script(
		'derman-ne-block-editor',
		plugins_url( 'blocks/nobetci/index.js', DERMAN_NE_FILE ),
		$asset['dependencies'],
		$asset['version'],
		true
	);
	wp_add_inline_script(
		'derman-ne-block-editor',
		'window.dermanNeDistricts = ' . wp_json_encode( derman_ne_districts_for_js() ) . ';',
		'before'
	);
	wp_set_script_translations( 'derman-ne-block-editor', 'derman-nobetci-eczane', DERMAN_NE_DIR . 'languages' );

	register_block_type(
		DERMAN_NE_DIR . 'blocks/nobetci',
		array(
			'render_callback' => 'derman_ne_block_render',
		)
	);
}
add_action( 'init', 'derman_ne_init' );

/**
 * Shortcode: [derman_nobetci il="istanbul" ilce="sariyer"].
 *
 * @param array|string $atts Shortcode attributes.
 * @return string
 */
function derman_ne_shortcode( $atts ) {
	$atts = shortcode_atts(
		array(
			'il'   => '',
			'ilce' => '',
		),
		$atts,
		'derman_nobetci'
	);
	return derman_ne_render_box( $atts['il'], $atts['ilce'] );
}

/**
 * Block render callback.
 *
 * @param array $attributes Block attributes.
 * @return string
 */
function derman_ne_block_render( $attributes ) {
	$il   = isset( $attributes['il'] ) ? $attributes['il'] : '';
	$ilce = isset( $attributes['ilce'] ) ? $attributes['ilce'] : '';
	return derman_ne_render_box( $il, $ilce );
}

/**
 * Settings link on the Plugins screen.
 *
 * @param array $links Existing links.
 * @return array
 */
function derman_ne_action_links( $links ) {
	$url = admin_url( 'options-general.php?page=derman-nobetci-eczane' );
	array_unshift( $links, '<a href="' . esc_url( $url ) . '">' . esc_html__( 'Settings', 'derman-nobetci-eczane' ) . '</a>' );
	return $links;
}
add_filter( 'plugin_action_links_' . plugin_basename( __FILE__ ), 'derman_ne_action_links' );
