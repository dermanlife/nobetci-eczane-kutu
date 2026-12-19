<?php
/**
 * Box rendering. The output is the same embed code published on https://derman.life/kutu:
 * an iframe from derman.life plus a plain "Tüm liste →" link outside the iframe.
 * The box terms forbid changing, hiding or shrinking it, so there are no size/style options.
 *
 * @package DermanNobetciEczane
 */

defined( 'ABSPATH' ) || exit;

/**
 * All il/ilce pairs offered on derman.life/kutu.
 *
 * @return array<int, array{0:string,1:string,2:string,3:string}>
 */
function derman_ne_districts() {
	static $rows = null;
	if ( null === $rows ) {
		$rows = include DERMAN_NE_DIR . 'includes/districts.php';
	}
	return $rows;
}

/**
 * Find a district by slugs.
 *
 * @param string $il   Province slug, e.g. "istanbul".
 * @param string $ilce District slug, e.g. "sariyer".
 * @return array|null [il, ilce, il_name, ilce_name] or null.
 */
function derman_ne_find_district( $il, $ilce ) {
	$il   = sanitize_key( $il );
	$ilce = sanitize_key( $ilce );
	if ( '' === $il || '' === $ilce ) {
		return null;
	}
	foreach ( derman_ne_districts() as $row ) {
		if ( $row[0] === $il && $row[1] === $ilce ) {
			return $row;
		}
	}
	return null;
}

/**
 * Compact list for the block editor: [ value, label ].
 *
 * @return array
 */
function derman_ne_districts_for_js() {
	$out = array();
	foreach ( derman_ne_districts() as $row ) {
		$out[] = array( $row[0] . '/' . $row[1], $row[2] . ' / ' . $row[3] );
	}
	return $out;
}

/**
 * Whether the site owner accepted the current box terms.
 *
 * @return bool
 */
function derman_ne_terms_accepted() {
	return DERMAN_NE_TERMS_VERSION === (string) get_option( DERMAN_NE_OPTION, '' );
}

/**
 * Message shown only to administrators when the box cannot be shown.
 *
 * @param string $message Plain text message.
 * @return string
 */
function derman_ne_admin_hint( $message ) {
	if ( ! current_user_can( 'manage_options' ) ) {
		return '';
	}
	$url = admin_url( 'options-general.php?page=derman-nobetci-eczane' );
	return '<p class="derman-ne-admin-hint"><em>' . esc_html( $message ) . ' <a href="' . esc_url( $url ) . '">'
		. esc_html__( 'Derman box settings', 'derman-nobetci-eczane' ) . '</a></em></p>';
}

/**
 * Render the box for a district.
 *
 * Nothing is printed for visitors until the site owner has accepted the box terms
 * (which include showing the "Tüm liste →" link) on Settings > Nöbetçi Eczane Kutusu.
 *
 * @param string $il   Province slug.
 * @param string $ilce District slug.
 * @return string HTML.
 */
function derman_ne_render_box( $il, $ilce ) {
	if ( ! derman_ne_terms_accepted() ) {
		return derman_ne_admin_hint( __( 'The pharmacy duty box is hidden until you accept the box terms.', 'derman-nobetci-eczane' ) );
	}
	$row = derman_ne_find_district( $il, $ilce );
	if ( null === $row ) {
		return derman_ne_admin_hint( __( 'Unknown province/district for the pharmacy duty box.', 'derman-nobetci-eczane' ) );
	}

	$path   = rawurlencode( $row[0] ) . '/' . rawurlencode( $row[1] );
	$src    = 'https://derman.life/kutu/' . $path;
	$list   = 'https://derman.life/nobetci-eczane/' . $path . '?ct=kutu';
	$title  = $row[3] . ' nöbetçi eczaneler';
	$iframe = sprintf(
		'<iframe src="%1$s" title="%2$s" width="100%%" height="460" loading="lazy" style="border:1px solid #ddd;border-radius:8px;max-width:520px"></iframe>',
		esc_url( $src ),
		esc_attr( $title )
	);
	$link   = sprintf( '<p><a href="%1$s">Tüm liste →</a></p>', esc_url( $list ) );

	return '<div class="derman-ne-box">' . $iframe . "\n" . $link . '</div>';
}
