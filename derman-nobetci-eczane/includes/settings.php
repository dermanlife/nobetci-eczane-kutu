<?php
/**
 * Settings page: the site owner reads the box terms and explicitly opts in.
 * Opting in is what allows the box (and its "Tüm liste →" link) to appear on the site.
 *
 * @package DermanNobetciEczane
 */

defined( 'ABSPATH' ) || exit;

/**
 * Box terms, Version 1 (19 Aralık 2026), verbatim from https://derman.life/kutu.
 * Legal text: kept in Turkish exactly as published, not translated.
 *
 * @return string[]
 */
function derman_ne_terms_items() {
	return array(
		'Kutu ücretsizdir; karşılığında ücret ya da başka bir şey istemiyoruz.',
		'Kutuyu yalnız bu sayfadaki kodla, olduğu gibi kullanın. İçeriğini, sırasını, bağlantılarını ve alt satırını değiştirmeyin, gizlemeyin, küçültmeyin, üstüne başka içerik koymayın; listedeki eczanelerden birini öne çıkarmayın ya da işaretlemeyin.',
		'Kutudaki bilgiyi kopyalayıp başka yerde yayımlamayın, otomatik araçlarla toplu çekmeyin, başka bir hizmete ya da uygulamaya veri kaynağı yapmayın.',
		'Kutuyu bir kamu kurumu, eczacı odası ya da eczane duyurusu gibi gösteren bir başlık veya bağlamla kullanmayın; kutunun içine ya da hemen yanına belirli bir eczanenin tanıtımını, ilaç ya da tedavi ilanı koymayın.',
		'Nöbet bilgisi veri sağlayıcımızdan alınır ve olduğu gibi gösterilir; her zaman eksiksiz ve güncel olacağını garanti edemeyiz. Kanunun izin verdiği ölçüde, kutudaki bilgiye dayanılarak yapılan işlemlerden doğan zararlardan sorumlu değiliz.',
		'Kutuyu her zaman değiştirebilir, belirli bir sitede ya da tümüyle kaldırabiliriz. Bu koşullara uyulmayan sitede kutu gösterilmez.',
		'Kutu çerez kullanmaz. Hangi sitede kullanıldığını yalnız alan adı düzeyinde sayarız; ziyaretçinin IP adresini ya da sayfa adresini saklamayız. Ayrıntı: derman.life/privacy#kutu',
		'Sorularınız için: support@derman.life',
	);
}

/**
 * Register the option.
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
	$accepted = derman_ne_terms_accepted();
	?>
	<div class="wrap">
		<h1><?php esc_html_e( 'Nöbetçi Eczane Kutusu', 'derman-nobetci-eczane' ); ?></h1>

		<p><?php esc_html_e( 'The box is an iframe served by derman.life. Under the iframe a plain "Tüm liste →" link to the full list on derman.life is shown. Both are required by the box terms below.', 'derman-nobetci-eczane' ); ?></p>
		<p><?php esc_html_e( 'Nothing is shown on your site until you accept the terms.', 'derman-nobetci-eczane' ); ?></p>

		<h2>Nöbetçi eczane kutusu — kullanım koşulları</h2>
		<p>Sürüm <?php echo esc_html( DERMAN_NE_TERMS_VERSION ); ?>, 19 Aralık 2026 — <a href="https://derman.life/kutu" target="_blank" rel="noopener">derman.life/kutu</a></p>
		<ol>
			<?php foreach ( derman_ne_terms_items() as $item ) : ?>
				<li><?php echo esc_html( $item ); ?></li>
			<?php endforeach; ?>
		</ol>

		<form method="post" action="options.php">
			<?php settings_fields( 'derman_ne' ); ?>
			<p>
				<label>
					<input type="checkbox" name="<?php echo esc_attr( DERMAN_NE_OPTION ); ?>" value="<?php echo esc_attr( DERMAN_NE_TERMS_VERSION ); ?>" <?php checked( $accepted ); ?> />
					<?php esc_html_e( 'I have read and accept the terms above, including the "Tüm liste →" link to derman.life shown under the box.', 'derman-nobetci-eczane' ); ?>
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
