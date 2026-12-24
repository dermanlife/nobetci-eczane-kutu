"""Build the tr_TR .po from the table below, for import on translate.wordpress.org.

It is kept outside the plugin folder: the plugin package ships no translation files.

Usage: python tools/build_translations.py
"""
from pathlib import Path

DOMAIN = "derman-nobetci-eczane"
ROOT = Path(__file__).resolve().parent.parent
LANG = ROOT / "translations"

TR = {
    "Settings": "Ayarlar",
    "Derman box settings": "Derman kutusu ayarları",
    "The pharmacy duty box is hidden until you accept the box terms.": "Nöbetçi eczane kutusu, kutu koşullarını kabul edene kadar gizli.",
    "Unknown province/district for the pharmacy duty box.": "Nöbetçi eczane kutusu için il/ilçe bulunamadı.",
    "Nöbetçi Eczane Kutusu": "Nöbetçi Eczane Kutusu",
    "The box is an iframe served by derman.life. You can also show a plain \"Tüm liste →\" link to the full list on derman.life under the box; it is optional and off by default.":
        "Kutu, derman.life'tan yüklenen bir iframe'dir. İsterseniz kutunun altında derman.life'taki tam listeye giden düz bir \"Tüm liste →\" bağlantısı da gösterebilirsiniz; bu isteğe bağlıdır ve varsayılan olarak kapalıdır.",
    "Nothing is shown on your site until you accept the terms.": "Koşulları kabul edene kadar sitenizde hiçbir şey gösterilmez.",
    "I have read and accept the terms above.": "Yukarıdaki koşulları okudum ve kabul ediyorum.",
    "Show the \"Tüm liste →\" link to derman.life under the box.":
        "Kutunun altında derman.life'a giden \"Tüm liste →\" bağlantısını göster.",
    "Usage": "Kullanım",
    "Block: add the \"Nöbetçi Eczane Kutusu\" block and pick a district.": "Blok: \"Nöbetçi Eczane Kutusu\" bloğunu ekleyip ilçe seçin.",
    "Shortcode:": "Kısa kod:",
    "Classic widget: Appearance > Widgets > \"Nöbetçi Eczane Kutusu\".": "Klasik bileşen: Görünüm > Bileşenler > \"Nöbetçi Eczane Kutusu\".",
    "Province and district slugs are the ones listed on derman.life/kutu (lowercase, no Turkish characters).":
        "İl ve ilçe kısa adları derman.life/kutu sayfasındakilerdir (küçük harf, Türkçe karaktersiz).",
    "Today's on-duty pharmacies for one district, from derman.life.": "Bir ilçenin bugünkü nöbetçi eczaneleri, derman.life'tan.",
    "Province / district": "İl / ilçe",
    "— Select —": "— Seçin —",
    "District": "İlçe",
    "today's list from derman.life is shown on the published page.": "derman.life'tan bugünkü liste yayımlanan sayfada gösterilir.",
    "Pick a province / district.": "İl / ilçe seçin.",
}
HEADER = ("Project-Id-Version: Derman Nobetci Eczane Kutusu 1.0.1\nLanguage: tr_TR\nMIME-Version: 1.0\n"
          "Content-Type: text/plain; charset=UTF-8\nContent-Transfer-Encoding: 8bit\nPlural-Forms: nplurals=2; plural=(n > 1);\n")


def po_escape(s: str) -> str:
    return s.replace("\\", "\\\\").replace('"', '\\"').replace("\n", "\\n")


def write_po():
    out = ['msgid ""', 'msgstr ""']
    out += [f'"{po_escape(line)}\\n"' for line in HEADER.strip().split("\n")]
    for k, v in TR.items():
        out += ["", f'msgid "{po_escape(k)}"', f'msgstr "{po_escape(v)}"']
    (LANG / f"{DOMAIN}-tr_TR.po").write_text("\n".join(out) + "\n", encoding="utf-8", newline="\n")


if __name__ == "__main__":
    LANG.mkdir(exist_ok=True)
    write_po()
    print("ok", len(TR), "strings")
