=== Derman Nöbetçi Eczane Kutusu ===
Contributors: dermanlife
Tags: nöbetçi eczane, eczane, pharmacy, turkey, widget
Requires at least: 6.1
Tested up to: 7.2
Requires PHP: 7.4
Stable tag: 1.0.1
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

Today's on-duty pharmacies (nöbetçi eczaneler) for a district in Turkey, served by derman.life. Block, shortcode and widget.

== Description ==

**Türkçe**

Sitenize seçtiğiniz ilçenin bugünkü nöbetçi eczane listesini ekler. Liste derman.life'tan gelir ve her gün kendiliğinden güncellenir; sizin bir şey yazmanız gerekmez.

* Blok: "Nöbetçi Eczane Kutusu" bloğunu ekleyin, il / ilçe seçin.
* Kısa kod: `[derman_nobetci il="istanbul" ilce="sariyer"]`
* Klasik bileşen (widget): Görünüm > Bileşenler > "Nöbetçi Eczane Kutusu".

Kutu, derman.life/kutu sayfasındaki kodu üretir: derman.life'tan yüklenen bir iframe. Kutunun altında derman.life'taki tam listeye giden "Tüm liste →" bağlantısı isteğe bağlıdır, varsayılan olarak kapalıdır; ayarlardan açabilirsiniz. Kutu ücretsizdir. Eklenti çerez kullanmaz ve sayfalarınıza betik eklemez.

Kutu bir üçüncü taraf hizmetinden (derman.life) yüklenir: kutunun bulunduğu sayfa açıldığında ziyaretçinin tarayıcısı derman.life'a bağlanır ve her web isteğinde olduğu gibi IP adresini ve Referer başlığını iletir. Derman bunlardan yalnız sitenizin alan adını ve günlük gösterim sayısını tutar. Ayrıntı aşağıdaki "External services" bölümündedir.

Kutunun görünmesi için Ayarlar > Nöbetçi Eczane Kutusu sayfasında kutunun kullanım koşullarını okuyup kabul etmeniz gerekir. Kabul edilmeden sitenizde hiçbir şey gösterilmez. "Tüm liste →" bağlantısı ayrı bir seçenektir; kutunun çalışması için gerekmez.

Derman bağımsız bir uygulamadır, eczane değildir; listedeki eczanelerle, eczacı odaları ya da Sağlık Bakanlığı ile bağı yoktur. Nöbet listesini eczacı odaları belirler; gitmeden önce eczaneyi arayın. Acil durumda 112.

**English**

Adds today's on-duty pharmacy list for a chosen district in Turkey to your site. The list comes from derman.life and updates itself every day.

* Block: add the "Nöbetçi Eczane Kutusu" block and pick a province / district.
* Shortcode: `[derman_nobetci il="istanbul" ilce="sariyer"]`
* Classic widget: Appearance > Widgets > "Nöbetçi Eczane Kutusu".

The plugin outputs the embed code published on derman.life/kutu: an iframe loaded from derman.life. A "Tüm liste →" ("Full list") link to derman.life under the box is optional and off by default; you can turn it on in the settings. The box is free. The plugin sets no cookies and adds no scripts to your pages.

The box is loaded from a third-party service (derman.life): when a page with the box is opened, the visitor's browser connects to derman.life and, as with any web request, sends its IP address and Referer header. Of these, Derman keeps only your site's domain name and a daily view count. See "External services" below for details.

The box is shown only after you read and accept the box terms on Settings > Nöbetçi Eczane Kutusu. Until then nothing is displayed on your site. The "Tüm liste →" link is a separate option; the box does not need it to work.

Derman is an independent app, not a pharmacy, and has no link to the listed pharmacies, pharmacists' chambers or the Ministry of Health. Duty lists are set by pharmacists' chambers; call the pharmacy before going. In an emergency call 112.

== External services ==

This plugin embeds content from derman.life, a service run by Derman, to show the on-duty pharmacy list.

* What: an iframe loading `https://derman.life/kutu/<il>/<ilce>`, and, only if the site administrator turns it on, a plain link to `https://derman.life/nobetci-eczane/<il>/<ilce>`.
* When: only on pages that contain the block, shortcode or widget, and only after the site administrator has accepted the box terms.
* Data: the visitor's browser requests the iframe from derman.life. As with any web request, derman.life receives the visitor's IP address and the browser's Referer header. Derman keeps only the embedding website's domain name and a daily view count; it does not store the page address, the IP address or anything that identifies the visitor. No cookies are set.
* Terms of use: https://derman.life/kutu (Turkish; English translation in the plugin settings)
* Privacy policy: https://derman.life/privacy#kutu

Türkçe: Eklenti derman.life hizmetinden içerik gösterir. Kutu yalnız blok / kısa kod / bileşen bulunan sayfalarda ve koşullar kabul edildikten sonra yüklenir. Ziyaretçinin tarayıcısı iframe'i derman.life'tan ister; derman.life bu istekle ziyaretçinin IP adresini ve Referer başlığını alır. Derman yalnız sitenin alan adını ve günlük gösterim sayısını tutar, sayfa adresini, IP adresini ya da ziyaretçiyi tanıtan bir bilgiyi saklamaz. Koşullar: https://derman.life/kutu · Gizlilik: https://derman.life/privacy#kutu

== Installation ==

1. Install and activate the plugin.
2. Settings > Nöbetçi Eczane Kutusu: read the terms and tick the acceptance box. Optionally, tick the second box to show the "Tüm liste →" link under the box.
3. Add the block, the shortcode or the widget where you want the list.

1. Eklentiyi kurup etkinleştirin.
2. Ayarlar > Nöbetçi Eczane Kutusu: koşulları okuyup kabul kutusunu işaretleyin. İsterseniz ikinci kutuyu işaretleyerek kutunun altında "Tüm liste →" bağlantısını gösterin.
3. Bloğu, kısa kodu ya da bileşeni listeyi göstermek istediğiniz yere ekleyin.

== Frequently Asked Questions ==

= Can I change the size or the look of the box? / Kutunun boyutunu ya da görünümünü değiştirebilir miyim? =

No. The terms ask that the box is used as it is, so the plugin has no size or style options.
Hayır. Koşullar kutunun olduğu gibi kullanılmasını ister; bu yüzden eklentide boyut ya da stil ayarı yoktur.

= Do I have to show the "Tüm liste →" link? / "Tüm liste →" bağlantısını göstermek zorunlu mu? =

No. The link is optional and off by default; the box works without it, and choosing not to show it does not breach the terms.
Hayır. Bağlantı isteğe bağlıdır ve varsayılan olarak kapalıdır; kutu bağlantısız çalışır, bağlantıyı göstermemek koşullara aykırı değildir.

= Which districts are available? / Hangi ilçeler var? =

The districts listed on derman.life/kutu. Slugs are lowercase without Turkish characters, e.g. `istanbul` / `sariyer`.
derman.life/kutu sayfasındaki ilçeler. Kısa adlar küçük harf ve Türkçe karaktersizdir, ör. `istanbul` / `sariyer`.

= Does it cost anything? / Ücretli mi? =

No. / Hayır.

= Who do I contact? / Kime yazarım? =

support@derman.life

== Changelog ==

= 1.0.1 =
* Readme: clearer description of the connection to derman.life.
* Translations are now handled by translate.wordpress.org.

= 1.0.0 =
* First release: block, shortcode, classic widget, terms acceptance screen (terms Version 2), optional "Tüm liste →" link (off by default).
