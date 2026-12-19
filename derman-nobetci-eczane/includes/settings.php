<?php
/**
 * Settings page: the site owner reads the box terms and explicitly opts in.
 * Box 1 (required) accepts the terms and allows the box to appear on the site.
 * Box 2 (optional, off by default) only adds the "Tüm liste →" link to derman.life under the box.
 *
 * @package DermanNobetciEczane
 */

defined( 'ABSPATH' ) || exit;

/**
 * Box terms, Version 2 (19 Aralık 2026), verbatim from https://derman.life/kutu.
 * Legal text: kept in Turkish exactly as published; the Turkish text prevails.
 *
 * @return string[]
 */
function derman_ne_terms_items() {
	return array(
		'Kutu ücretsizdir; karşılığında ücret ya da başka bir şey istemiyoruz.',
		'Kutuyu yalnız bu sayfadaki kodla, olduğu gibi kullanın. İçeriğini, sırasını, bağlantılarını ve alt satırını değiştirmeyin, gizlemeyin, küçültmeyin, üstüne başka içerik koymayın; listedeki eczanelerden birini öne çıkarmayın ya da işaretlemeyin. Derman\'ın WordPress eklentisi bu sayfadaki kodu üretir; eklentiyle kullanım bu sayfadaki kodla kullanım sayılır. Eklentide "Tüm liste →" bağlantısını göstermemeyi seçmek bu koşula aykırı değildir.',
		'Kutudaki bilgiyi kopyalayıp başka yerde yayımlamayın, otomatik araçlarla toplu çekmeyin, başka bir hizmete ya da uygulamaya veri kaynağı yapmayın.',
		'Kutuyu bir kamu kurumu, eczacı odası ya da eczane duyurusu gibi gösteren bir başlık veya bağlamla kullanmayın; kutunun içine ya da hemen yanına belirli bir eczanenin tanıtımını, ilaç ya da tedavi ilanı koymayın.',
		'Nöbet bilgisi veri sağlayıcımızdan alınır ve olduğu gibi gösterilir; her zaman eksiksiz ve güncel olacağını garanti edemeyiz. Kanunun izin verdiği ölçüde, kutudaki bilgiye dayanılarak yapılan işlemlerden doğan zararlardan sorumlu değiliz.',
		'Kutuyu her zaman değiştirebilir, belirli bir sitede ya da tümüyle kaldırabiliriz. Bu koşullara uyulmayan sitede kutu gösterilmez.',
		'Kutu çerez kullanmaz. Hangi sitede kullanıldığını yalnız alan adı düzeyinde sayarız; ziyaretçinin IP adresini ya da sayfa adresini saklamayız. Ayrıntı: derman.life/privacy#kutu',
		'Sorularınız için: support@derman.life',
	);
}

/**
 * English translation of the box terms, Version 2. Fixed text, not a translatable
 * string, shown in every admin language; the Turkish text prevails.
 *
 * @return string[] Heading first, then the eight terms.
 */
function derman_ne_terms_items_en() {
	return array(
		'Pharmacy duty box — terms of use (Version 2, 19 December 2026). English translation; the Turkish text prevails.',
		'The box is free; we ask for no fee or anything else in return.',
		'Use the box only with the code on this page, as it is. Do not change, hide, shrink or cover its content, order, links or bottom line, and do not highlight or mark any pharmacy in the list. The Derman WordPress plugin outputs this code; using the plugin counts as using the code on this page. Choosing not to show the "Tüm liste →" link in the plugin does not breach this term.',
		'Do not copy the information in the box to publish it elsewhere, collect it in bulk with automated tools, or use it as a data source for another service or app.',
		'Do not use the box under a title or in a context that presents it as a notice of a public authority, a pharmacists\' chamber or a pharmacy; do not place a promotion of a particular pharmacy, or an advertisement for medicines or treatments, inside the box or right next to it.',
		'Duty information comes from our data provider and is shown as received; we cannot guarantee that it is always complete and up to date. To the extent permitted by law, we are not liable for losses arising from actions taken in reliance on the information in the box.',
		'We may change the box at any time, or remove it from a particular site or altogether. The box is not shown on sites that do not follow these terms.',
		'The box uses no cookies. We count where it is used only at the domain level; we do not store visitors\' IP addresses or page addresses. Details: derman.life/privacy#kutu',
		'Questions: support@derman.life',
	);
}

/**
 * Register the options.
 */
function derman_ne_register_setting() {
	register_setting(
		'derman_ne',
		DERMAN_NE_OPTION,
		array(
			'type'              => 'string',
			'sanitize_callback' => 'derman_ne_sanitize_acceptance',
			'default'           => '',
			'show_in_rest'      => false,
		)
	);
	register_setting(
		'derman_ne',
		DERMAN_NE_LINK_OPTION,
		array(
			'type'              => 'string',
			'sanitize_callback' => 'derman_ne_sanitize_show_link',
			'default'           => '',
			'show_in_rest'      => false,
		)
	);
}
add_action( 'admin_init', 'derman_ne_register_setting' );

/**
 * Store the accepted terms version, or empty when unchecked.
 *
 * @param mixed $value Submitted value.
 * @return string
 */
function derman_ne_sanitize_acceptance( $value ) {
	return ( DERMAN_NE_TERMS_VERSION === (string) $value ) ? DERMAN_NE_TERMS_VERSION : '';
}

/**
 * Store '1' when the optional link box is ticked, empty otherwise.
 *
 * @param mixed $value Submitted value.
 * @return string
 */
function derman_ne_sanitize_show_link( $value ) {
	return ( '1' === (string) $value ) ? '1' : '';
}

/**
 * Menu entry under Settings.
 */
function derman_ne_admin_menu() {
	add_options_page(
		__( 'Nöbetçi Eczane Kutusu', 'derman-nobetci-eczane' ),
		__( 'Nöbetçi Eczane Kutusu', 'derman-nobetci-eczane' ),
		'manage_options',
		'derman-nobetci-eczane',
		'derman_ne_settings_page'
	);
}
add_action( 'admin_menu', 'derman_ne_admin_menu' );

/**
 * Settings page markup.
 */
function derman_ne_settings_page() {
	if ( ! current_user_can( 'manage_options' ) ) {
		return;
	}
	$accepted  = derman_ne_terms_accepted();
	$show_link = derman_ne_show_link();
	$terms_en  = derman_ne_terms_items_en();
	$en_head   = array_shift( $terms_en );
	?>
	<div class="wrap">
		<h1><?php esc_html_e( 'Nöbetçi Eczane Kutusu', 'derman-nobetci-eczane' ); ?></h1>

		<p><?php esc_html_e( 'The box is an iframe served by derman.life. You can also show a plain "Tüm liste →" link to the full list on derman.life under the box; it is optional and off by default.', 'derman-nobetci-eczane' ); ?></p>
		<p><?php esc_html_e( 'Nothing is shown on your site until you accept the terms.', 'derman-nobetci-eczane' ); ?></p>

		<h2>Nöbetçi eczane kutusu — kullanım koşulları</h2>
		<p>Sürüm <?php echo esc_html( DERMAN_NE_TERMS_VERSION ); ?>, 19 Aralık 2026 — <a href="https://derman.life/kutu" target="_blank" rel="noopener">derman.life/kutu</a></p>
		<ol>
			<?php foreach ( derman_ne_terms_items() as $item ) : ?>
				<li><?php echo esc_html( $item ); ?></li>
			<?php endforeach; ?>
		</ol>

		<h3 lang="en"><?php echo esc_html( $en_head ); ?></h3>
		<ol lang="en">
			<?php foreach ( $terms_en as $item ) : ?>
				<li><?php echo esc_html( $item ); ?></li>
			<?php endforeach; ?>
		</ol>

		<form method="post" action="options.php">
			<?php settings_fields( 'derman_ne' ); ?>
			<p>
				<label>
					<input type="checkbox" name="<?php echo esc_attr( DERMAN_NE_OPTION ); ?>" value="<?php echo esc_attr( DERMAN_NE_TERMS_VERSION ); ?>" <?php checked( $accepted ); ?> />
					<?php esc_html_e( 'I have read and accept the terms above.', 'derman-nobetci-eczane' ); ?>
				</label>
			</p>
			<p>
				<label>
					<input type="checkbox" name="<?php echo esc_attr( DERMAN_NE_LINK_OPTION ); ?>" value="1" <?php checked( $show_link ); ?> />
					<?php esc_html_e( 'Show the "Tüm liste →" link to derman.life under the box.', 'derman-nobetci-eczane' ); ?>
				</label>
			</p>
			<?php submit_button(); ?>
		</form>

		<h2><?php esc_html_e( 'Usage', 'derman-nobetci-eczane' ); ?></h2>
		<p><?php esc_html_e( 'Block: add the "Nöbetçi Eczane Kutusu" block and pick a district.', 'derman-nobetci-eczane' ); ?></p>
		<p><?php esc_html_e( 'Shortcode:', 'derman-nobetci-eczane' ); ?> <code>[derman_nobetci il="istanbul" ilce="sariyer"]</code></p>
		<p><?php esc_html_e( 'Classic widget: Appearance > Widgets > "Nöbetçi Eczane Kutusu".', 'derman-nobetci-eczane' ); ?></p>
		<p><?php esc_html_e( 'Province and district slugs are the ones listed on derman.life/kutu (lowercase, no Turkish characters).', 'derman-nobetci-eczane' ); ?></p>
	</div>
	<?php
}
