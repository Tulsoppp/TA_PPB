import os, re

views_dir = "resources/views"
for root, dirs, files in os.walk(views_dir):
    for f in files:
        if f.endswith(".blade.php"):
            path = os.path.join(root, f)
            with open(path, "r", encoding="utf-8") as file:
                lines = file.readlines()
            for i, line in enumerate(lines, 1):
                if re.search(r'kelas', line, re.I) and ('span' in line or 'td' in line or 'badge' in line or 'div' in line):
                    if any(kw in line for kw in ['->kelas', '.kelas', 'Kelas']):
                        print(f"{f}:{i} -> {line.strip()[:140]}")
