# Nöbetçi eczane kutusu / Pharmacy duty box

[Türkçe](#türkçe) · [English](#english)

## Türkçe

Sitenize bir ilçenin **bugünkü nöbetçi eczane listesini** ekleyen ücretsiz kutu. Liste
[derman.life](https://derman.life) üzerinden gelir ve her gün kendiliğinden güncellenir.

Bu depoda iki yol var:

| Yol | Ne zaman |
|---|---|
| [`examples/embed.html`](examples/embed.html) | Herhangi bir site: iki satır HTML yapıştırın |
| [`derman-nobetci-eczane/`](derman-nobetci-eczane/) | WordPress eklentisi: blok, kısa kod, klasik bileşen |

### Düz HTML

Kendi ilçenizin kodunu [derman.life/kutu](https://derman.life/kutu) sayfasından alın. Örnek (İstanbul / Sarıyer):

```html
<iframe src="https://derman.life/kutu/istanbul/sariyer" title="Sarıyer nöbetçi eczaneler" width="100%" height="460" loading="lazy" style="border:1px solid #ddd;border-radius:8px;max-width:520px"></iframe>
<p><a href="https://derman.life/nobetci-eczane/istanbul/sariyer?ct=kutu">Tüm liste →</a></p>
```

### WordPress

1. `derman-nobetci-eczane` klasörünü `wp-content/plugins/` altına kopyalayıp etkinleştirin.
2. **Ayarlar > Nöbetçi Eczane Kutusu**: kullanım koşullarını okuyup kabul edin. Kabul edilmeden kutu görünmez.
3. Bloğu ekleyin ya da kısa kodu kullanın: `[derman_nobetci il="istanbul" ilce="sariyer"]`

### Kurallar

- Kodu sitenize ekleyerek [derman.life/kutu](https://derman.life/kutu) sayfasındaki **kullanım koşullarını** kabul etmiş olursunuz.
- Kutuyu ve altındaki "Tüm liste →" bağlantısını değiştirmeyin, gizlemeyin, küçültmeyin. WordPress eklentisinde alttaki bağlantı isteğe bağlıdır; göstermemek koşullara aykırı değildir.
- Kutu çerez kullanmaz, izleme betiği yoktur. Ayrıntı: [derman.life/privacy#kutu](https://derman.life/privacy#kutu).
- Ham veri, JSON ya da API sunulmaz; kutu yalnız gösterimdir.

Derman bağımsız bir uygulamadır, eczane değildir; listedeki eczanelerle, eczacı odaları ya da
Sağlık Bakanlığı ile bağı yoktur. Nöbet listesini eczacı odaları belirler; gitmeden önce eczaneyi
arayın. Acil durumda 112.

Sorular: support@derman.life

## English

A free box that shows **today's on-duty pharmacies** ("nöbetçi eczaneler") for a district in
Turkey on your website. The list is served by [derman.life](https://derman.life) and updates itself every day.

Two ways to use it:

| Option | When |
|---|---|
| [`examples/embed.html`](examples/embed.html) | Any website: paste two lines of HTML |
| [`derman-nobetci-eczane/`](derman-nobetci-eczane/) | WordPress plugin: block, shortcode, classic widget |

### Plain HTML

Get the code for your district from [derman.life/kutu](https://derman.life/kutu). Example (Istanbul / Sarıyer):

```html
<iframe src="https://derman.life/kutu/istanbul/sariyer" title="Sarıyer nöbetçi eczaneler" width="100%" height="460" loading="lazy" style="border:1px solid #ddd;border-radius:8px;max-width:520px"></iframe>
<p><a href="https://derman.life/nobetci-eczane/istanbul/sariyer?ct=kutu">Tüm liste →</a></p>
```

### WordPress

1. Copy the `derman-nobetci-eczane` folder into `wp-content/plugins/` and activate it.
2. **Settings > Nöbetçi Eczane Kutusu**: read and accept the terms of use. The box stays hidden until you do.
3. Add the block or use the shortcode: `[derman_nobetci il="istanbul" ilce="sariyer"]`

### Rules

- By adding the code to your site you accept the **terms of use** (in Turkish) on [derman.life/kutu](https://derman.life/kutu).
- Do not change, hide or shrink the box or the "Tüm liste →" ("Full list") link under it. In the WordPress plugin the link under the box is optional; not showing it does not breach the terms.
- No cookies, no tracking scripts. Details: [derman.life/privacy#kutu](https://derman.life/privacy#kutu).
- No raw data, JSON or API is offered; the box is display only.

Derman is an independent app, not a pharmacy, and has no link to the listed pharmacies,
pharmacists' chambers or the Ministry of Health. Duty lists are set by pharmacists' chambers;
call the pharmacy before going. In an emergency call 112.

Questions: support@derman.life

## License

Code in this repository: GPL-2.0-or-later ([LICENSE](LICENSE)). The pharmacy data shown inside
the box is not part of this repository and is not licensed by it.
