import re

files = [
    "resources/views/layouts/app.blade.php",
    "resources/views/dashboard/advisor.blade.php",
    "resources/views/dashboard/kaprodi.blade.php",
    "resources/views/dashboard/student.blade.php"
]

for fname in files:
    with open(fname, "r", encoding="utf-8") as f:
        content = f.read()
    opens = len(re.findall(r"<div\b", content))
    closes = len(re.findall(r"</div>", content))
    print(f"{fname}: open={opens}, close={closes}, diff={opens - closes}")
