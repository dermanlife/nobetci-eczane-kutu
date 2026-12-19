import subprocess, sys
from playwright.sync_api import sync_playwright
def wp(*a):
    return subprocess.run(["sh", sys.argv[1] + "/wpt/wp.sh", *a], capture_output=True, text=True).stdout.strip()
wp("option", "delete", "derman_ne_terms_accepted"); wp("option", "delete", "derman_ne_show_link")
pid = wp("post", "create", "--post_type=page", "--post_status=publish", "--post_title=K", "--post_content=[derman_nobetci il=\"istanbul\" ilce=\"sariyer\"]", "--porcelain")
res = []
with sync_playwright() as p:
    b = p.chromium.launch(); pg = b.new_page()
    pg.goto("http://localhost:8089/wp-login.php")
    pg.fill("#user_login", "a"); pg.fill("#user_pass", "a"); pg.click("#wp-submit")
    S = "http://localhost:8089/wp-admin/options-general.php?page=derman-nobetci-eczane"
    pg.goto(S)
    res.append(("box2 unchecked initially", not pg.is_checked("input[name=derman_ne_show_link]")))
    pg.check("input[name=derman_ne_terms_accepted]"); pg.click("#submit")
    res.append(("save box1 only -> accepted 2", wp("option", "get", "derman_ne_terms_accepted") == "2"))
    res.append(("save box1 only -> link empty", wp("option", "get", "derman_ne_show_link") in ("", )))
    v = p.chromium.launch().new_page(); v.goto(f"http://localhost:8089/?page_id={pid}")
    h = v.content(); res.append(("visitor: iframe, no link", "derman.life/kutu/istanbul/sariyer" in h and "Tüm liste" not in h))
    pg.goto(S); pg.check("input[name=derman_ne_show_link]"); pg.click("#submit")
    res.append(("save box2 -> link 1", wp("option", "get", "derman_ne_show_link") == "1"))
    v.goto(f"http://localhost:8089/?page_id={pid}"); h = v.content()
    res.append(("visitor: link shown", "Tüm liste →</a>" in h))
    pg.goto(S); pg.uncheck("input[name=derman_ne_terms_accepted]"); pg.click("#submit")
    v.goto(f"http://localhost:8089/?page_id={pid}"); h = v.content()
    res.append(("box1 off -> visitor nothing", "derman.life/kutu/" not in h))
    b.close()
for n, ok in res: print("ok  " if ok else "FAIL", n)
