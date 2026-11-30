with open("scratch/dash_dosen.html", "r", encoding="utf-8") as f:
    c = f.read()

idx = c.find("hero-ice-gradient")
print("=== BEFORE HERO ===")
print(c[max(0, idx-300):idx])
print("=== HERO SECTION ===")
print(c[idx:idx+800])

idx_stat = c.find("Mahasiswa Bimbingan")
print("=== STAT SECTION ===")
print(c[idx_stat-150:idx_stat+500])
