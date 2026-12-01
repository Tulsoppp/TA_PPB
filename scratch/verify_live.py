import urllib.request
import urllib.parse
import http.cookiejar
import re

cj = http.cookiejar.CookieJar()
op = urllib.request.build_opener(urllib.request.HTTPCookieProcessor(cj))

accounts = [
    ("240411100157@student.trunojoyo.ac.id", "utm2026", "Selamat Datang, Ahmad Maulana Ishaq"),
    ("rika.yunitarini@trunojoyo.ac.id", "dosen2026", "Portal Dosen Wali"),
    ("kaprodi.informatika@trunojoyo.ac.id", "kaprodi2026", "Portal Kaprodi"),
    ("admin.informatika@trunojoyo.ac.id", "admin2026", "Portal Admin Akademik"),
]

for email, pwd, expected in accounts:
    login_html = op.open("http://127.0.0.1:8000/login").read().decode("utf-8")
    tok = re.search(r'name="_token" value="([^"]+)"', login_html).group(1)
    data = urllib.parse.urlencode({"_token": tok, "email": email, "password": pwd}).encode("utf-8")
    res = op.open("http://127.0.0.1:8000/login", data=data)
    dash_html = res.read().decode("utf-8")
    found = expected in dash_html
    has_ganti_peran = "Ganti Peran" in dash_html
    print(f"{email} -> url={res.geturl()} expected_ok={found} ganti_peran={has_ganti_peran}")
    # Also test advisor student detail endpoint if dosen_wali
    if "dosen" in pwd:
        adv_res = op.open("http://127.0.0.1:8000/advisor/student/5").read().decode("utf-8")
        print("  /advisor/student/5 ok:", '"success":true' in adv_res)
    op.open("http://127.0.0.1:8000/logout").read()
