import os
import re

view_dir = "resources/views"
findings = []

for root, _, files in os.walk(view_dir):
    for file in files:
        if file.endswith(".blade.php"):
            path = os.path.join(root, file)
            with open(path, "r", encoding="utf-8") as f:
                lines = f.readlines()
            for i, line in enumerate(lines, 1):
                # Check for kelas badge
                if "kelas" in line.lower() and ("span" in line.lower() or "badge" in line.lower() or "td" in line.lower()):
                    findings.append((path, i, "KELAS_BADGE", line.strip()))
                # Check for text-blue-900 or text-[#091540] without dark:text
                if ("text-blue-900" in line or "text-[#091540]" in line or "text-slate-900" in line or "text-slate-800" in line) and "dark:text" not in line:
                    findings.append((path, i, "MISSING_DARK_TEXT", line.strip()))
                # Check for bg-white without dark:bg
                if ("bg-white" in line or "bg-slate-50" in line or "bg-slate-100" in line or "bg-blue-100" in line) and "dark:bg" not in line and "printable" not in line:
                    findings.append((path, i, "LIGHT_BG_WITHOUT_DARK_BG", line.strip()))

print(f"Total findings: {len(findings)}")
for path, i, category, line in findings[:30]:
    print(f"[{category}] {os.path.basename(path)}:{i} -> {line[:120]}")
