import os
import re

view_dir = "resources/views"
findings = {}

for root, _, files in os.walk(view_dir):
    for file in files:
        if file.endswith(".blade.php") and "welcome" not in file:
            path = os.path.join(root, file)
            with open(path, "r", encoding="utf-8") as f:
                lines = f.readlines()
            for i, line in enumerate(lines, 1):
                clean = line.strip()
                # 1. Kelas badge styling
                if ("$c->kelas" in clean or "$adv->kelas" in clean or "c.kelas" in clean):
                    findings.setdefault(file, []).append((i, "KELAS_BADGE", clean))
                # 2. Potential unreadable text
                # - text-blue-900 / text-blue-800 / text-blue-700 / text-[#091540] on dark mode
                if re.search(r'\b(text-blue-900|text-blue-800|text-blue-700|text-\[#091540\]|text-indigo-900)\b', clean):
                    if "dark:text" not in clean and "dark:bg" in clean or ("bg-[" in clean and "dark:" not in clean):
                        findings.setdefault(file, []).append((i, "LOW_CONTRAST_DARK", clean))
                # - white text on light bg or missing dark:bg on white boxes
                if ("bg-white" in clean or "bg-slate-50" in clean or "bg-slate-100" in clean) and "dark:bg" not in clean and "printable" not in clean:
                    findings.setdefault(file, []).append((i, "LIGHT_SURFACE_NO_DARK", clean))

for f, items in findings.items():
    print(f"\n=== {f} ({len(items)} items) ===")
    for line_num, cat, content in items:
        print(f"  Line {line_num} [{cat}]: {content[:130]}")
