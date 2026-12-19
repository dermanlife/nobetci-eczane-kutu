"""Build tr_TR .po/.mo (PHP) and JED .json (block editor) from the table below.

Usage: python tools/build_translations.py
"""
import hashlib
import json
import struct
from pathlib import Path

DOMAIN = "derman-nobetci-eczane"
ROOT = Path(__file__).resolve().parent.parent / DOMAIN
LANG = ROOT / "languages"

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
JS_KEYS = ["— Select —", "Province / district", "District", "Nöbetçi Eczane Kutusu",
           "today's list from derman.life is shown on the published page.", "Pick a province / district."]
HEADER = ("Project-Id-Version: Derman Nobetci Eczane Kutusu 1.0.0\nLanguage: tr_TR\nMIME-Version: 1.0\n"
          "Content-Type: text/plain; charset=UTF-8\nContent-Transfer-Encoding: 8bit\nPlural-Forms: nplurals=2; plural=(n > 1);\n")


def po_escape(s: str) -> str:
    return s.replace("\\", "\\\\").replace('"', '\\"').replace("\n", "\\n")


def write_po():
    out = ['msgid ""', 'msgstr ""']
    out += [f'"{po_escape(line)}\\n"' for line in HEADER.strip().split("\n")]
    for k, v in TR.items():
        out += ["", f'msgid "{po_escape(k)}"', f'msgstr "{po_escape(v)}"']
    (LANG / f"{DOMAIN}-tr_TR.po").write_text("\n".join(out) + "\n", encoding="utf-8", newline="\n")


def write_mo():
    entries = sorted([("", HEADER)] + list(TR.items()))
    ids = [k.encode() for k, _ in entries]
    strs = [v.encode() for _, v in entries]
    n = len(entries)
    o_start = 7 * 4
    t_start = o_start + n * 8
    data_start = t_start + n * 8
    offsets, blob = [], b""
    for s in ids:
        offsets.append((len(s), data_start + len(blob)))
        blob += s + b"\0"
    t_offsets = []
    for s in strs:
        t_offsets.append((len(s), data_start + len(blob)))
        blob += s + b"\0"
    head = struct.pack("<7I", 0x950412DE, 0, n, o_start, t_start, 0, 0)
    table = b"".join(struct.pack("<2I", *x) for x in offsets) + b"".join(struct.pack("<2I", *x) for x in t_offsets)
    (LANG / f"{DOMAIN}-tr_TR.mo").write_bytes(head + table + blob)


def write_json():
    md5 = hashlib.md5(b"blocks/nobetci/index.js").hexdigest()
    msgs = {"": {"domain": "messages", "lang": "tr_TR", "plural-forms": "nplurals=2; plural=(n > 1);"}}
    for k in JS_KEYS:
        msgs[k] = [TR[k]]
    doc = {"domain": "messages", "locale_data": {"messages": msgs}}
    (LANG / f"{DOMAIN}-tr_TR-{md5}.json").write_text(json.dumps(doc, ensure_ascii=False), encoding="utf-8")


if __name__ == "__main__":
    LANG.mkdir(exist_ok=True)
    write_po()
    write_mo()
    write_json()
    print("ok", len(TR), "strings")
