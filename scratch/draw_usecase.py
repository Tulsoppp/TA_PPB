import matplotlib.pyplot as plt
import matplotlib.patches as patches
from matplotlib.patches import FancyBboxPatch, Ellipse

fig, ax = plt.subplots(figsize=(9.98, 7.164), dpi=250)
fig.patch.set_facecolor('#ffffff')
ax.set_facecolor('#ffffff')
ax.set_xlim(0, 10)
ax.set_ylim(0, 7.164)
ax.axis('off')

# System Boundary
boundary = FancyBboxPatch(
    (1.98, 0.25), 6.04, 6.66,
    boxstyle="round,pad=0.02,rounding_size=0.14",
    linewidth=2.0, edgecolor='#1f355c', facecolor='#fafcff', zorder=1
)
ax.add_patch(boundary)
ax.text(
    5.0, 6.73,
    'Sistem Informasi Akademik Terintegrasi (SIAKAD + MBKM) UTM',
    ha='center', va='center', fontsize=11.5, fontweight='semibold',
    color='#1f355c', family='sans-serif', zorder=5
)

def draw_actor(x, y, label):
    head = patches.Circle((x, y + 0.34), 0.14, linewidth=1.8, edgecolor='#1e293b', facecolor='#ffffff', zorder=4)
    ax.add_patch(head)
    ax.plot([x, x], [y + 0.20, y - 0.14], color='#1e293b', lw=1.8, zorder=4)
    ax.plot([x - 0.24, x + 0.24], [y + 0.08, y + 0.08], color='#1e293b', lw=1.8, zorder=4)
    ax.plot([x, x - 0.20], [y - 0.14, y - 0.44], color='#1e293b', lw=1.8, zorder=4)
    ax.plot([x, x + 0.20], [y - 0.14, y - 0.44], color='#1e293b', lw=1.8, zorder=4)
    ax.text(x, y - 0.63, label, ha='center', va='center', fontsize=9.5, fontweight='medium', color='#0f172a', family='sans-serif', zorder=5)

def draw_uc(x, y, text, w=2.16, h=0.54):
    el = Ellipse((x, y), width=w, height=h, linewidth=1.7, edgecolor='#1d4ed8', facecolor='#e8f0fe', zorder=3)
    ax.add_patch(el)
    ax.text(x, y, text, ha='center', va='center', fontsize=7.8, color='#0f172a', family='sans-serif', linespacing=1.22, zorder=4)
    return (x, y, w, h)

mhs_x, mhs_y = 0.85, 3.55
dsn_x, dsn_y = 9.12, 4.88
kpr_x, kpr_y = 9.12, 2.02

draw_actor(mhs_x, mhs_y, 'Mahasiswa')
draw_actor(dsn_x, dsn_y, 'Dosen Wali')
draw_actor(kpr_x, kpr_y, 'Kaprodi')

# Shared top/bottom Use Cases
uc01 = draw_uc(5.00, 6.22, 'UC-01: Login SSO\n(Email / NIM / NIP)', w=2.14, h=0.52)
uc13 = draw_uc(5.00, 0.62, 'UC-13: Logout SSO\n(Keluar Sistem)', w=2.14, h=0.50)

# Left Column (Mahasiswa)
uc02 = draw_uc(3.28, 5.28, 'UC-02: Pengisian KRS Reguler\n(Tambah, Ganti Kelas, Batal)', w=2.20, h=0.54)
uc03 = draw_uc(3.28, 4.38, 'UC-03: Ajukan Waiting List\nKuota Penuh', w=2.20, h=0.52)
uc04 = draw_uc(3.28, 3.56, 'UC-04: Daftar Lowongan\n& Konversi MBKM', w=2.20, h=0.52)
uc05 = draw_uc(3.28, 2.76, 'UC-05: Isi Form Bimbingan\n& Pilih Metode Perwalian', w=2.20, h=0.52)
uc06 = draw_uc(3.28, 1.98, 'UC-06: Lihat Notifikasi\nJadwal & Status KRS', w=2.20, h=0.52)
uc12 = draw_uc(3.28, 1.20, 'UC-12: Cetak Lembar KRS &\nForm Bimbingan (PDF)', w=2.20, h=0.52)

# Right Column (Dosen Wali & Kaprodi)
uc07 = draw_uc(6.70, 5.20, 'UC-07: Input Jadwal &\nMetode Perwalian', w=2.24, h=0.54)
uc08 = draw_uc(6.70, 4.26, 'UC-08: Setujui & Validasi\nMK Konversi Hasil MBKM', w=2.24, h=0.54)
uc09 = draw_uc(6.70, 3.32, 'UC-09: Periksa Form, Review\n& ACC KRS (Terkunci)', w=2.24, h=0.54)
uc10 = draw_uc(6.70, 2.34, 'UC-10: Kelola MK, Anti-Bentrok\nRuang & Masa KRS (Auto-ACC)', w=2.28, h=0.56)
uc11 = draw_uc(6.70, 1.40, 'UC-11: Evaluasi Waiting List &\nTambah Kuota Kelas', w=2.24, h=0.54)

def conn(pts, lw=1.35, color='#334155'):
    xs = [p[0] for p in pts]
    ys = [p[1] for p in pts]
    ax.plot(xs, ys, color=color, lw=lw, zorder=2, solid_capstyle='round', solid_joinstyle='round')

# Mahasiswa solid actor associations
conn([(mhs_x + 0.25, mhs_y + 0.14), (2.06, 5.76), (uc01[0] - 1.04, uc01[1] - 0.04)])
for uc in [uc02, uc03, uc04, uc05, uc06, uc12]:
    conn([(mhs_x + 0.28, mhs_y + 0.02), (uc[0] - 1.10, uc[1])])
conn([(mhs_x + 0.25, mhs_y - 0.16), (2.06, 0.90), (uc13[0] - 1.04, uc13[1] + 0.04)])

# <<extend>> arrow UC-03 -> UC-02
ax.annotate(
    '', xy=(uc02[0], uc02[1] - 0.27), xytext=(uc03[0], uc03[1] + 0.26),
    arrowprops=dict(arrowstyle='->', linestyle=(0, (4, 3)), color='#15803d', lw=1.4),
    zorder=4
)
ax.text(uc03[0] + 0.12, (uc02[1] + uc03[1]) / 2, '<<extend>>', fontsize=7.4, color='#15803d', fontweight='semibold', va='center', ha='left')

# Central <<include>> Bus Spine into UC-01 (Login SSO) from EVERY authenticated feature UC-02..UC-13
spine_x = 5.00
inc_color = '#4154f1'
ax.annotate(
    '', xy=(spine_x, uc01[1] - 0.26), xytext=(spine_x, uc13[1] + 0.25),
    arrowprops=dict(arrowstyle='->', linestyle=(0, (4, 3)), color=inc_color, lw=1.5),
    zorder=2
)

for uc in [uc02, uc03, uc04, uc05, uc06, uc12]:
    ax.plot([uc[0] + uc[2]/2, spine_x], [uc[1], uc[1]], color=inc_color, ls=(0, (4, 3)), lw=1.25, zorder=2)

for uc in [uc07, uc08, uc09, uc10, uc11]:
    ax.plot([uc[0] - uc[2]/2, spine_x], [uc[1], uc[1]], color=inc_color, ls=(0, (4, 3)), lw=1.25, zorder=2)

ax.text(spine_x, 5.64, '<<include>>', fontsize=7.6, color=inc_color, fontweight='bold',
        ha='center', va='center', bbox=dict(boxstyle='round,pad=0.18', facecolor='#fafcff', edgecolor='none'), zorder=5)
ax.text(spine_x, 3.04, '<<include>>', fontsize=7.2, color=inc_color, fontweight='bold',
        ha='center', va='center', bbox=dict(boxstyle='round,pad=0.16', facecolor='#fafcff', edgecolor='none'), zorder=5)

# Dosen Wali solid actor associations
conn([(dsn_x - 0.28, dsn_y + 0.12), (uc01[0] + 1.05, uc01[1] - 0.04)])
conn([(dsn_x - 0.28, dsn_y + 0.04), (uc07[0] + 1.12, uc07[1])])
conn([(dsn_x - 0.28, dsn_y - 0.02), (uc08[0] + 1.12, uc08[1] + 0.05)])
conn([(dsn_x - 0.28, dsn_y - 0.10), (uc09[0] + 1.12, uc09[1])])
conn([(uc13[0] + 1.05, uc13[1] + 0.06), (7.92, 1.02), (7.92, 4.62), (dsn_x - 0.24, dsn_y - 0.18)])

# Kaprodi solid actor associations
conn([(uc01[0] + 1.05, uc01[1] - 0.09), (8.34, 5.76), (8.34, 2.28), (kpr_x - 0.24, kpr_y + 0.18)])
conn([(kpr_x - 0.28, kpr_y + 0.12), (uc08[0] + 1.12, uc08[1] - 0.06)])
conn([(kpr_x - 0.28, kpr_y + 0.04), (uc10[0] + 1.14, uc10[1])])
conn([(kpr_x - 0.28, kpr_y - 0.04), (uc11[0] + 1.12, uc11[1])])
conn([(kpr_x - 0.25, kpr_y - 0.14), (uc13[0] + 1.05, uc13[1] - 0.02)])

plt.subplots_adjust(left=0, right=1, top=1, bottom=0)
plt.savefig('scratch/k4_inspect/usecase_new.png', dpi=250)
print('Saved scratch/k4_inspect/usecase_new.png')
