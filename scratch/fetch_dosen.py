import urllib.request
import urllib.parse
import http.cookiejar
import re

cj = http.cookiejar.CookieJar()
opener = urllib.request.build_opener(urllib.request.HTTPCookieProcessor(cj))

# Get login page & CSRF token
req1 = opener.open("http://127.0.0.1:8000/login")
html1 = req1.read().decode("utf-8")
token_match = re.search(r'name=["\']_token["\'] value=["\']([^"\']+)["\']', html1)
token = token_match.group(1) if token_match else ""

data = urllib.parse.urlencode({"_token": token, "email": "rika.yunitarini@trunojoyo.ac.id"}).encode("utf-8")
req2 = opener.open("http://127.0.0.1:8000/quick-login", data=data)
dash_html = req2.read().decode("utf-8")
print("Dashboard length:", len(dash_html))
with open("scratch/dash_dosen.html", "w", encoding="utf-8") as f:
    f.write(dash_html)
print("Wrote scratch/dash_dosen.html successfully")
