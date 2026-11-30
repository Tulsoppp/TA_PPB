import urllib.request
import urllib.parse
import http.cookiejar
import re

roles = {
    'mahasiswa': '240411100157@student.trunojoyo.ac.id',
    'dosen_wali': 'rika.yunitarini@trunojoyo.ac.id',
    'kaprodi': 'kaprodi.informatika@trunojoyo.ac.id',
    'himatif': 'himatif@student.trunojoyo.ac.id',
    'admin': 'admin.baak@trunojoyo.ac.id'
}

for role, email in roles.items():
    cj = http.cookiejar.CookieJar()
    opener = urllib.request.build_opener(urllib.request.HTTPCookieProcessor(cj))
    
    # 1. Login page
    res = opener.open('http://127.0.0.1:8000/login')
    html = res.read().decode('utf-8')
    m = re.search(r'name="_token"\s+value="([^"]+)"', html)
    csrf = m.group(1)
    
    # 2. Post login
    login_data = urllib.parse.urlencode({'_token': csrf, 'email': email, 'password': 'password'}).encode('utf-8')
    req = urllib.request.Request('http://127.0.0.1:8000/login', data=login_data)
    res2 = opener.open(req)
    
    # 3. Dashboard
    res3 = opener.open('http://127.0.0.1:8000/dashboard')
    content = res3.read().decode('utf-8')
    with open(f'scratch/rendered_{role}.html', 'w', encoding='utf-8') as f:
        f.write(content)
    print(f'Role {role}: Status {res3.status}, HTML length {len(content)}')

print('All 5 roles rendered successfully.')
