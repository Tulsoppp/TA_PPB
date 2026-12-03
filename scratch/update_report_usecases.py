import copy
import shutil
import zipfile
from docx import Document

shutil.copyfile('KELOMPOK_4.docx', 'scratch/KELOMPOK_4_backup.docx')

doc = Document('KELOMPOK_4.docx')

def set_para_text_preserve_format(para, new_text):
    if not para.runs:
        para.text = new_text
        return
    # Preserve the primary run formatting (font name, size, color, bold/italic)
    first_run = para.runs[0]
    first_run.text = new_text
    for r in para.runs[1:]:
        r.text = ''

def set_cell_text_preserve_format(cell, new_text):
    if cell.paragraphs:
        set_para_text_preserve_format(cell.paragraphs[0], new_text)
        for p in cell.paragraphs[1:]:
            for r in p.runs:
                r.text = ''

# 1. Paragraph updates (match by index or unique substring safety check)
for i, p in enumerate(doc.paragraphs):
    t = p.text.strip()
    if t == 'UNIVERSITAS TRUNODJOYO MADURA':
        set_para_text_preserve_format(p, 'UNIVERSITAS TRUNOJOYO MADURA')
    elif 'dengan 13 (tiga belas) use case yang saling terintegrasi' in t:
        set_para_text_preserve_format(
            p,
            'Use Case Diagram dirancang untuk memetakan kebutuhan fungsional Sistem Informasi Akademik Terintegrasi (SIAKAD + MBKM) UTM berdasarkan alur proses bisnis To-Be dan implementasi web sistem. Sistem ini melayani 3 (tiga) aktor utama, yakni Mahasiswa, Dosen Wali, dan Kaprodi, dengan 13 (tiga belas) use case yang saling terintegrasi melalui mekanisme Single Sign-On (SSO). Seluruh fitur terautentikasi (UC-02 hingga UC-13) memiliki relasi <<include>> terhadap UC-01 (Login SSO), sedangkan UC-03 memiliki relasi <<extend>> terhadap UC-02 saat kuota kelas penuh.'
        )
    elif 'menggunakan NIM/NIP atau akun Google kampus' in t:
        set_para_text_preserve_format(
            p,
            'Halaman Login SSO menyatukan akses SIAKAD dan modul MBKM ke dalam satu portal resmi. Pengguna (Mahasiswa, Dosen Wali, maupun Kaprodi) cukup melakukan satu kali login menggunakan Email Resmi UTM atau NIM/NIP serta kata sandi. Setelah diverifikasi terhadap Database Akun Pengguna (SSO), pengguna diarahkan otomatis ke portal sesuai perannya tanpa perlu login ulang.'
        )
    elif 'Mahasiswa dapat berpindah antara Jalur Reguler dan Jalur MBKM secara langsung' in t:
        set_para_text_preserve_format(
            p,
            'Pada halaman Pengisian KRS Reguler, banner notifikasi di bagian atas menampilkan jadwal perwalian otomatis dari Dosen Wali (menggantikan pengumuman WhatsApp HIMATIF). Mahasiswa dapat mengakses modul KRS Reguler maupun Jalur MBKM langsung dari sidebar yang sama, melakukan tambah (+ Ambil), ganti kelas paralel, serta batal mata kuliah. Status validasi kelas ditampilkan secara real-time (Tersedia, Sudah Diambil, Jadwal Bentrok, maupun Kuota Penuh dengan tombol Waiting List yang tervalidasi otomatis ke Kaprodi).'
        )
    elif "serta tombol 'ACC KRS Final'" in t:
        set_para_text_preserve_format(
            p,
            "Portal Dosen Wali menyatukan ringkasan akademik mahasiswa, pemeriksaan Form Progress Bimbingan Digital (100% paperless), persetujuan awal konversi MK MBKM, serta modal Tinjau KRS yang berisi kolom catatan bimbingan dan tombol 'Sahkan KRS (ACC Resmi)' maupun 'Minta Revisi KRS'. Saat KRS sudah disahkan (ACC), status mahasiswa otomatis menjadi 'Terkunci (Sudah ACC)' agar tidak diubah ulang, arsip digital tersimpan ke database, dan notifikasi real-time dikirim kepada mahasiswa."
        )
    elif 'Use Case Diagram (3 aktor dan 11 use case)' in t:
        set_para_text_preserve_format(
            p,
            'Use Case Diagram (3 aktor dan 13 use case) beserta rancangan antarmuka aplikasi web telah diselaraskan sepenuhnya dengan proses bisnis To-Be dan fitur sistem terimplementasi sehingga siap dijadikan acuan pengembangan dan bahan demonstrasi proyek akhir.'
        )

# 2. Fix minor typos in earlier tables
for tbl in doc.tables:
    if len(tbl.rows) >= 7 and len(tbl.columns) == 3 and 'Persetujuan Konversi MBKM' in tbl.rows[6].cells[0].text:
        set_cell_text_preserve_format(
            tbl.rows[6].cells[2],
            'Dosen Wali menyetujui mata kuliah konversi hasil MBKM. Jika setuju, Kaprodi memvalidasi dan menginput MK konversi ke KRS; jika ditolak, mahasiswa memperbaiki pengajuan.'
        )
    if len(tbl.rows) >= 5 and len(tbl.columns) == 3 and 'Ketiadaan notifikasi status KRS' in tbl.rows[4].cells[1].text:
        set_cell_text_preserve_format(
            tbl.rows[4].cells[2],
            'Waktu tunggu review & ACC mencapai 14,5 jam kerja; mahasiswa berisiko terlambat mengesahkan KRS.'
        )
    if len(tbl.rows) >= 5 and len(tbl.columns) == 4 and 'PP-7' in tbl.rows[4].cells[0].text:
        set_cell_text_preserve_format(tbl.rows[4].cells[2], 'Notifikasi status KRS/MBKM real-time serta tampilan review & ACC terpadu bagi Dosen Wali.')
        set_cell_text_preserve_format(tbl.rows[4].cells[3], 'Waktu tunggu review & ACC berkurang; kepatuhan SLA meningkat.')
    if len(tbl.rows) >= 6 and len(tbl.columns) == 4 and 'Menunggu kelengkapan dokumen' in tbl.rows[5].cells[0].text:
        set_cell_text_preserve_format(tbl.rows[5].cells[0], 'Menunggu kelengkapan dokumen & arsip')

# 3. Update Tabel 4.1 (Definisi Aktor pada Use Case Diagram)
for tbl in doc.tables:
    if len(tbl.rows) == 4 and len(tbl.columns) == 2 and tbl.rows[0].cells[0].text.strip() == 'Aktor':
        set_cell_text_preserve_format(
            tbl.rows[1].cells[1],
            'Melakukan login SSO (Email/NIM), mengisi KRS Reguler (tambah, ganti kelas paralel, batal), mengajukan Waiting List kuota penuh, mendaftar lowongan & menyusun konversi MBKM, mengisi Form Bimbingan Digital & memilih metode perwalian, memantau notifikasi jadwal & status KRS, serta mencetak Lembar KRS (per semester) dan Form Bimbingan dalam format PDF.'
        )
        set_cell_text_preserve_format(
            tbl.rows[2].cells[1],
            'Melakukan login SSO (Email/NIP), menginput jadwal & metode perwalian, meninjau & menyetujui mata kuliah konversi hasil MBKM, memeriksa/mengarsipkan Form Bimbingan Digital, memantau kapasitas kelas, serta meninjau KRS mahasiswa dan memberikan catatan atau ACC KRS final (terkunci setelah ACC).'
        )
        set_cell_text_preserve_format(
            tbl.rows[3].cells[1],
            'Melakukan login SSO (Email/NIP), mengelola mata kuliah & jadwal perkuliahan dengan validasi anti-bentrok serta rekomendasi ruang tersedia, memantau distribusi ruangan, membuka/menutup masa pengisian KRS (Auto-ACC saat ditutup), mengevaluasi rekap Waiting List untuk menambah kuota atau membuka kelas paralel, serta memvalidasi konversi MBKM (Auto-Sync ke KRS).'
        )

# 4. Update Tabel 4.2 (Penjelasan Skenario Use Case -> UC-01..UC-13)
uc_rows = [
    ('UC-01', 'Login SSO (SIAKAD & MBKM)', 'Mahasiswa, Dosen Wali, Kaprodi', 'Autentikasi tunggal menggunakan Email Resmi UTM atau NIM/NIP serta kata sandi untuk mengakses modul SIAKAD dan MBKM sesuai peran.'),
    ('UC-02', 'Pengisian KRS Reguler', 'Mahasiswa', 'Relasi <<include>> UC-01; memilih mata kuliah reguler (tambah, ganti kelas paralel, batal), memfilter kategori MK, melihat jadwal mingguan (grid/tabel), dengan validasi otomatis bentrok jadwal, prasyarat, batas SKS, dan kuota.'),
    ('UC-03', 'Ajukan Waiting List Kuota Penuh', 'Mahasiswa', 'Relasi <<include>> UC-01 dan <<extend>> dari UC-02 saat kelas penuh melalui tombol Waiting List atau menu Permintaan Kuota; sistem memvalidasi mahasiswa belum mengambil MK tersebut lalu memasukkannya ke antrean Kaprodi.'),
    ('UC-04', 'Daftar Lowongan & Konversi MBKM', 'Mahasiswa', 'Relasi <<include>> UC-01; memilih daftar lowongan MBKM Internal, mendaftar satu lowongan, mencentang rencana konversi mata kuliah di portal yang sama, dan memantau pelacak status 4 tahap.'),
    ('UC-05', 'Isi Form Bimbingan & Pilih Metode', 'Mahasiswa', 'Relasi <<include>> UC-01; mengisi Form Progress Bimbingan Digital (100% paperless) dan memilih metode perwalian Offline atau Online.'),
    ('UC-06', 'Lihat Notifikasi Jadwal & Status KRS', 'Mahasiswa', 'Relasi <<include>> UC-01; menerima notifikasi real-time jadwal perwalian, pembaruan kuota/kelas paralel, persetujuan MBKM, pembukaan/penutupan masa KRS, dan status ACC/Revisi KRS.'),
    ('UC-07', 'Input Jadwal & Metode Perwalian', 'Dosen Wali', 'Relasi <<include>> UC-01; menginput waktu dan metode perwalian (Offline/Online/Keduanya) serta melihat daftar jadwal yang sudah dibuat sehingga notifikasi otomatis terkirim ke mahasiswa bimbingan.'),
    ('UC-08', 'Setujui & Validasi MK Konversi Hasil MBKM', 'Dosen Wali, Kaprodi', 'Relasi <<include>> UC-01; persetujuan berjenjang mata kuliah konversi MBKM oleh Dosen Wali terlebih dahulu, lalu validasi Kaprodi yang memicu Auto-Sync mata kuliah konversi ke KRS.'),
    ('UC-09', 'Periksa Form, Review & ACC KRS Final', 'Dosen Wali', 'Relasi <<include>> UC-01; memeriksa dan mengarsipkan Form Bimbingan Digital, memantau kuota kelas, serta meninjau KRS (Reguler/MBKM) dalam satu modal untuk memberi catatan revisi atau ACC resmi (terkunci setelah ACC).'),
    ('UC-10', 'Kelola MK, Anti-Bentrok Ruang & Masa KRS', 'Kaprodi', 'Relasi <<include>> UC-01; menyusun jadwal/mata kuliah awal maupun kelas penuh dengan pengecekan anti-bentrok dan opsi ruang tersedia, memantau distribusi ruang/dosen, serta membuka/menutup masa KRS (Auto-ACC otomatis saat ditutup).'),
    ('UC-11', 'Evaluasi Waiting List & Tambah Kuota', 'Kaprodi', 'Relasi <<include>> UC-01; meninjau rekap otomatis peminat tervalidasi pada kelas penuh dan memutuskan penambahan kuota kursi atau membuka kelas paralel baru.'),
    ('UC-12', 'Cetak Lembar KRS & Form Bimbingan (PDF)', 'Mahasiswa', 'Relasi <<include>> UC-01; memilih semester pada menu Cetak Lembar KRS untuk pratinjau dan mencetak Lembar KRS PDF berstempel digital maupun mencetak Form Progress Bimbingan PDF.'),
    ('UC-13', 'Logout SSO (Keluar Sistem)', 'Mahasiswa, Dosen Wali, Kaprodi', 'Relasi <<include>> UC-01; mengakhiri sesi autentikasi tunggal secara aman dan mereset sesi pengguna dari seluruh modul SIAKAD dan MBKM.'),
]

for tbl in doc.tables:
    if len(tbl.columns) == 4 and len(tbl.rows) >= 12 and tbl.rows[0].cells[0].text.strip() == 'Kode' and tbl.rows[1].cells[0].text.strip() == 'UC-01':
        # Append 1 cloned row (preserving XML styling of UC-12) so total data rows = 13
        while len(tbl.rows) < 14:
            last_tr = copy.deepcopy(tbl.rows[-1]._tr)
            tbl._tbl.append(last_tr)
        for idx, data in enumerate(uc_rows, start=1):
            for c_idx, val in enumerate(data):
                set_cell_text_preserve_format(tbl.rows[idx].cells[c_idx], val)

doc.save('scratch/KELOMPOK_4_updated.docx')

# 5. Swap word/media/image5.png inside zip cleanly
with zipfile.ZipFile('scratch/KELOMPOK_4_updated.docx', 'r') as zin:
    with zipfile.ZipFile('KELOMPOK_4.docx', 'w', zipfile.ZIP_DEFLATED) as zout:
        for item in zin.infolist():
            if item.filename == 'word/media/image5.png':
                zout.write('scratch/k4_inspect/usecase_new.png', arcname='word/media/image5.png')
            else:
                zout.writestr(item, zin.read(item.filename))

print('Successfully updated KELOMPOK_4.docx')
