import docx
from docx.shared import Inches, Pt, RGBColor
from docx.enum.text import WD_ALIGN_PARAGRAPH
from docx.enum.table import WD_TABLE_ALIGNMENT, WD_ALIGN_VERTICAL
from docx.oxml import OxmlElement, parse_xml
from docx.oxml.ns import nsdecls, qn
import os

def set_cell_background(cell, fill_hex):
    tcPr = cell._tc.get_or_add_tcPr()
    tcPr.append(parse_xml(f'<w:shd {nsdecls("w")} w:fill="{fill_hex}"/>'))

def set_cell_margins(cell, top=100, bottom=100, left=150, right=150):
    tcPr = cell._tc.get_or_add_tcPr()
    tcMar = parse_xml(f'<w:tcMar {nsdecls("w")}><w:top w:w="{top}" w:type="dxa"/><w:bottom w:w="{bottom}" w:type="dxa"/><w:left w:w="{left}" w:type="dxa"/><w:right w:w="{right}" w:type="dxa"/></w:tcMar>')
    tcPr.append(tcMar)

def set_table_borders(table, color="CCCCCC", sz="4", val="single"):
    tblPr = table._tbl.tblPr
    borders = parse_xml(f'<w:tblBorders {nsdecls("w")}><w:top w:val="{val}" w:sz="{sz}" w:space="0" w:color="{color}"/><w:bottom w:val="{val}" w:sz="{sz}" w:space="0" w:color="{color}"/><w:left w:val="none"/><w:right w:val="none"/><w:insideH w:val="{val}" w:sz="{sz}" w:space="0" w:color="{color}"/><w:insideV w:val="none"/></w:tblBorders>')
    tblPr.append(borders)

def create_report():
    doc = docx.Document()

    # Page Margins (Standard Indonesian Academic: Top 3cm, Left 4cm, Bottom 3cm, Right 3cm)
    for section in doc.sections:
        section.top_margin = Inches(1.18)      # 3 cm
        section.bottom_margin = Inches(1.18)   # 3 cm
        section.left_margin = Inches(1.57)     # 4 cm
        section.right_margin = Inches(1.18)    # 3 cm

    # Base Styles
    normal_style = doc.styles['Normal']
    normal_style.font.name = 'Times New Roman'
    normal_style.font.size = Pt(12)
    normal_style.font.color.rgb = RGBColor(0x11, 0x18, 0x27)
    normal_style.paragraph_format.line_spacing = 1.5
    normal_style.paragraph_format.space_after = Pt(6)

    # ==========================================
    # 1. COVER PAGE
    # ==========================================
    p_title = doc.add_paragraph()
    p_title.alignment = WD_ALIGN_PARAGRAPH.CENTER
    p_title.paragraph_format.line_spacing = 1.15
    p_title.paragraph_format.space_before = Pt(20)
    p_title.paragraph_format.space_after = Pt(12)
    r_title = p_title.add_run("PROPOSAL ANALISIS PROSES BISNIS\nPENGISIAN KARTU RENCANA STUDI (KRS) TERINTEGRASI\nDALAM PENANGANAN KAPASITAS KELAS MAHASISWA")
    r_title.bold = True
    r_title.font.size = Pt(14)
    r_title.font.name = 'Times New Roman'

    p_sub = doc.add_paragraph()
    p_sub.alignment = WD_ALIGN_PARAGRAPH.CENTER
    p_sub.paragraph_format.line_spacing = 1.15
    p_sub.paragraph_format.space_after = Pt(28)
    r_sub = p_sub.add_run("Studi Kasus: Program Studi S1 Teknik Informatika\nUniversitas Trunojoyo Madura")
    r_sub.font.size = Pt(12)
    r_sub.font.italic = True
    r_sub.font.name = 'Times New Roman'

    # Logo UTM
    logo_path = 'scratch/extracted_img/utm_logo.png'
    if os.path.exists(logo_path):
        p_logo = doc.add_paragraph()
        p_logo.alignment = WD_ALIGN_PARAGRAPH.CENTER
        p_logo.paragraph_format.space_after = Pt(24)
        run_logo = p_logo.add_run()
        run_logo.add_picture(logo_path, width=Inches(2.1))

    # Meta Mata Kuliah
    p_mk = doc.add_paragraph()
    p_mk.alignment = WD_ALIGN_PARAGRAPH.CENTER
    p_mk.paragraph_format.line_spacing = 1.15
    p_mk.paragraph_format.space_after = Pt(18)
    r_mk1 = p_mk.add_run("Mata Kuliah:\n")
    r_mk1.font.size = Pt(11)
    r_mk2 = p_mk.add_run("Pemodelan Proses Bisnis (IF 7B)\n")
    r_mk2.bold = True
    r_mk2.font.size = Pt(12)

    # Penulis
    p_by = doc.add_paragraph()
    p_by.alignment = WD_ALIGN_PARAGRAPH.CENTER
    p_by.paragraph_format.line_spacing = 1.15
    p_by.paragraph_format.space_after = Pt(8)
    r_by = p_by.add_run("Disusun Oleh Kelompok 4 :")
    r_by.font.size = Pt(11)
    r_by.bold = True

    # Authors Table
    table_authors = doc.add_table(rows=5, cols=2)
    table_authors.alignment = WD_TABLE_ALIGNMENT.CENTER
    authors_data = [
        ("Ahmad Maulana Ishaq", "240411100157"),
        ("Muhammad Ali Murtadho", "240411100119"),
        ("Mochammad Zaenal Abidin", "240411100131"),
        ("Deo Candra Saputra", "240411100137"),
        ("M. Fatihul Umam", "240411100209")
    ]
    for i, (name, nim) in enumerate(authors_data):
        row = table_authors.rows[i]
        c0, c1 = row.cells[0], row.cells[1]
        c0.width = Inches(2.6)
        c1.width = Inches(1.8)
        c0.paragraphs[0].text = name
        c0.paragraphs[0].paragraph_format.line_spacing = 1.0
        c0.paragraphs[0].paragraph_format.space_after = Pt(2)
        c0.paragraphs[0].runs[0].font.size = Pt(11)
        c0.paragraphs[0].alignment = WD_ALIGN_PARAGRAPH.LEFT
        
        c1.paragraphs[0].text = nim
        c1.paragraphs[0].paragraph_format.line_spacing = 1.0
        c1.paragraphs[0].paragraph_format.space_after = Pt(2)
        c1.paragraphs[0].runs[0].font.size = Pt(11)
        c1.paragraphs[0].runs[0].font.name = 'Times New Roman'
        c1.paragraphs[0].alignment = WD_ALIGN_PARAGRAPH.RIGHT

    # Dosen Pengampu
    p_dos = doc.add_paragraph()
    p_dos.alignment = WD_ALIGN_PARAGRAPH.CENTER
    p_dos.paragraph_format.line_spacing = 1.15
    p_dos.paragraph_format.space_before = Pt(20)
    p_dos.paragraph_format.space_after = Pt(24)
    r_dos1 = p_dos.add_run("Dosen Pengampu:\n")
    r_dos1.font.size = Pt(11)
    r_dos2 = p_dos.add_run("Dr. RIKA YUNITARINI ST., MT.\n")
    r_dos2.bold = True
    r_dos2.font.size = Pt(12)
    r_dos3 = p_dos.add_run("NIP. 198306072006042001")
    r_dos3.font.size = Pt(11)

    # Institution Footer
    p_inst = doc.add_paragraph()
    p_inst.alignment = WD_ALIGN_PARAGRAPH.CENTER
    p_inst.paragraph_format.line_spacing = 1.15
    p_inst.paragraph_format.space_before = Pt(18)
    r_inst = p_inst.add_run("PROGRAM STUDI S1 TEKNIK INFORMATIKA\nFAKULTAS TEKNIK\nUNIVERSITAS TRUNOJOYO MADURA\n2026")
    r_inst.bold = True
    r_inst.font.size = Pt(12)

    doc.add_page_break()

    # ==========================================
    # 2. KATA PENGANTAR
    # ==========================================
    h_kp = doc.add_heading("KATA PENGANTAR", level=1)
    h_kp.alignment = WD_ALIGN_PARAGRAPH.CENTER
    h_kp.paragraph_format.space_before = Pt(12)
    h_kp.paragraph_format.space_after = Pt(16)
    for r in h_kp.runs:
        r.font.name = 'Times New Roman'
        r.font.size = Pt(14)
        r.bold = True
        r.font.color.rgb = RGBColor(0, 0, 0)

    p_kp1 = doc.add_paragraph(
        "Puji syukur kehadirat Allah SWT atas segala rahmat dan hidayah-Nya, sehingga penulis dapat menyelesaikan laporan revisi akhir proyek mata kuliah Pemodelan Proses Bisnis yang berjudul \"Pemodelan Proses Bisnis Pengisian Kartu Rencana Studi (KRS) Terintegrasi dalam Penanganan Kapasitas Kelas Mahasiswa pada Program Studi S1 Teknik Informatika Universitas Trunojoyo Madura\" dengan baik, komprehensif, dan tepat waktu."
    )
    p_kp1.alignment = WD_ALIGN_PARAGRAPH.JUSTIFY

    p_kp2 = doc.add_paragraph(
        "Laporan ini disusun sebagai pemutakhiran menyeluruh dari rancangan proposal awal, di mana pemodelan proses bisnis To-Be yang diusulkan telah diselaraskan secara langsung dengan implementasi purwarupa sistem nyata (SIAKAD KRS Terintegrasi). Pemodelan ini menerapkan heuristik redesain Business Process Improvement (BPI)—Eliminate, Automate, Integrate, dan Simplify—guna mengatasi berbagai kendala penumpukan antrean kuota kelas, komunikasi perwalian yang tersebar di luar sistem, serta proses administrasi dokumen fisik ganda."
    )
    p_kp2.alignment = WD_ALIGN_PARAGRAPH.JUSTIFY

    p_kp3 = doc.add_paragraph(
        "Penulis mengucapkan terima kasih yang sebesar-besarnya kepada:\n"
        "1. Ibu Dr. RIKA YUNITARINI ST., MT., selaku Dosen Pengampu mata kuliah Pemodelan Proses Bisnis (IF 7B) sekaligus Koordinator Bimbingan Akademik, atas bimbingan berharga, kritik konstruktif, serta arahan yang diberikan sepanjang pengerjaan proyek ini.\n"
        "2. Ibu Dr. Arik Kurniawati, S.Kom., M.T., selaku Koordinator Program Studi S1 Teknik Informatika Fakultas Teknik Universitas Trunojoyo Madura, atas penyediaan konteks tata kelola akademik, distribusi ruang perkuliahan, dan kebijakan kuota kelas.\n"
        "3. Rekan-rekan mahasiswa Angkatan 2024 Kelas IF 7B dan Pengurus Himpunan Mahasiswa Teknik Informatika (HIMATIF) UTM atas data lapangan dan masukan alur aspirasi yang sangat bermanfaat."
    )
    p_kp3.alignment = WD_ALIGN_PARAGRAPH.JUSTIFY

    p_kp4 = doc.add_paragraph(
        "Penulis menyadari bahwa naskah laporan dan purwarupa sistem ini masih memiliki ruang penyempurnaan. Oleh karena itu, masukan membangun sangat penulis harapkan demi pengembangan keilmuan proses bisnis dan sistem informasi akademik di masa yang akan datang."
    )
    p_kp4.alignment = WD_ALIGN_PARAGRAPH.JUSTIFY

    p_sign = doc.add_paragraph()
    p_sign.alignment = WD_ALIGN_PARAGRAPH.RIGHT
    p_sign.paragraph_format.space_before = Pt(20)
    p_sign.add_run("Bangkalan, 30 November 2026\n\n\n\nTim Penulis (Kelompok 4)")

    doc.add_page_break()

    # ==========================================
    # 3. DAFTAR ISI
    # ==========================================
    h_toc = doc.add_heading("DAFTAR ISI", level=1)
    h_toc.alignment = WD_ALIGN_PARAGRAPH.CENTER
    h_toc.paragraph_format.space_before = Pt(12)
    h_toc.paragraph_format.space_after = Pt(16)
    for r in h_toc.runs:
        r.font.name = 'Times New Roman'
        r.font.size = Pt(14)
        r.bold = True
        r.font.color.rgb = RGBColor(0, 0, 0)

    toc_items = [
        ("KATA PENGANTAR", "ii"),
        ("DAFTAR ISI", "iii"),
        ("BAB 1 PENDAHULUAN", "1"),
        ("    1.1 Latar Belakang", "1"),
        ("    1.2 Rumusan Masalah", "2"),
        ("    1.3 Batasan Masalah", "2"),
        ("    1.4 Tujuan Proyek", "3"),
        ("BAB 2 LANDASAN TEORI", "4"),
        ("    2.1 Konsep Manajemen Proses Bisnis (BPM)", "4"),
        ("    2.2 Business Process Model and Notation (BPMN 2.0)", "4"),
        ("    2.3 Sistem Informasi Akademik (SIAKAD) & Kartu Rencana Studi (KRS)", "5"),
        ("    2.4 Perwalian Akademik dan Peran Dosen Pembimbing", "6"),
        ("    2.5 Jalur Merdeka Belajar Kampus Merdeka (MBKM)", "6"),
        ("    2.6 Tata Kelola Kaprodi, Tata Usaha/Admin, dan Organisasi Mahasiswa", "7"),
        ("    2.7 Kerangka Perbaikan Business Process Improvement (BPI)", "7"),
        ("    2.8 Matriks Evaluasi Kinerja Devil's Quadrangle", "8"),
        ("BAB 3 ANALISIS STUDI KASUS DAN PEMODELAN PROSES BISNIS", "9"),
        ("    3.1 Deskripsi Proses Bisnis Eksisting (As-Is)", "9"),
        ("    3.2 Diagram dan Spesifikasi Elemen BPMN As-Is", "10"),
        ("    3.3 Identifikasi Titik Kendala (Pain Points)", "12"),
        ("    3.4 Analisis Sebab-Akibat dan Dampak Kinerja", "13"),
        ("    3.5 Usulan Redesain Business Process Improvement (BPI)", "14"),
        ("    3.6 Perancangan Model Proses Bisnis Masa Depan (BPMN To-Be)", "16"),
        ("    3.7 Analisis Kuantitatif Key Performance Indicator (KPI)", "20"),
        ("BAB 4 IMPLEMENTASI DAN VERIFIKASI SISTEM TERINTEGRASI", "25"),
        ("    4.1 Arsitektur Sistem dan Lingkungan Purwarupa", "25"),
        ("    4.2 Implementasi Fitur pada 5 Portal Aktor Pengguna", "26"),
        ("    4.3 Pengujian Fungsional Otomatis (Automated Feature Testing)", "28"),
        ("BAB 5 KESIMPULAN DAN SARAN", "30"),
        ("    5.1 Kesimpulan", "30"),
        ("    5.2 Saran Pengembangan Lanjutan", "31"),
        ("DAFTAR PUSTAKA", "32"),
    ]

    t_toc = doc.add_table(rows=len(toc_items), cols=2)
    t_toc.alignment = WD_TABLE_ALIGNMENT.CENTER
    for idx, (title, page) in enumerate(toc_items):
        r_c0 = t_toc.rows[idx].cells[0]
        r_c1 = t_toc.rows[idx].cells[1]
        r_c0.width = Inches(5.0)
        r_c1.width = Inches(1.0)
        
        p0 = r_c0.paragraphs[0]
        p0.paragraph_format.line_spacing = 1.15
        p0.paragraph_format.space_after = Pt(2)
        run0 = p0.add_run(title)
        run0.font.size = Pt(11)
        if title.startswith("BAB") or title in ["KATA PENGANTAR", "DAFTAR ISI", "DAFTAR PUSTAKA"]:
            run0.bold = True
            
        p1 = r_c1.paragraphs[0]
        p1.paragraph_format.line_spacing = 1.15
        p1.paragraph_format.space_after = Pt(2)
        p1.alignment = WD_ALIGN_PARAGRAPH.RIGHT
        run1 = p1.add_run(page)
        run1.font.size = Pt(11)

    doc.add_page_break()

    # ==========================================
    # 4. BAB 1 PENDAHULUAN
    # ==========================================
    h_b1 = doc.add_heading("BAB 1\nPENDAHULUAN", level=1)
    h_b1.alignment = WD_ALIGN_PARAGRAPH.CENTER
    h_b1.paragraph_format.space_before = Pt(12)
    h_b1.paragraph_format.space_after = Pt(18)
    for r in h_b1.runs:
        r.font.name = 'Times New Roman'
        r.font.size = Pt(14)
        r.bold = True
        r.font.color.rgb = RGBColor(0, 0, 0)

    doc.add_heading("1.1 Latar Belakang", level=2)
    p = doc.add_paragraph(
        "Kartu Rencana Studi (KRS) merupakan tahapan fundamental dan berulang dalam siklus administrasi akademik perguruan tinggi pada setiap awal semester. Melalui KRS, mahasiswa merencanakan paket mata kuliah, mendistribusikan beban Satuan Kredit Semester (SKS), dan menyelaraskan jadwal perkuliahan demi menuntaskan capaian pembelajaran lulusan (CPL). Pada Program Studi S1 Teknik Informatika, Fakultas Teknik, Universitas Trunojoyo Madura (UTM), proses pengisian KRS beroperasi di bawah naungan Sistem Informasi Akademik (SIAKAD). Namun demikian, realitas operasional di lapangan menunjukkan bahwa tahapan pengisian KRS tidak sekadar berhenti pada pemilihan mata kuliah secara elektronik, melainkan melibatkan jalinan interaksi lintas entitas yang rumit dan bertumpu pada berbagai kanal non-formal."
    )
    p.alignment = WD_ALIGN_PARAGRAPH.JUSTIFY

    p = doc.add_paragraph(
        "Berdasarkan hasil observasi mendalam dan analisis proses bisnis eksisting, terdapat rangkaian aktivitas krusial yang saat ini berjalan secara terfragmentasi di luar sistem resmi SIAKAD. Koordinasi penjadwalan perwalian akademik antara Dosen Pembimbing Akademik (Dosen Wali) dan mahasiswa dikelola secara sukarela oleh Himpunan Mahasiswa Teknik Informatika (HIMATIF) melalui aplikasi spreadsheet daring Google Sheets dan disiarkan secara manual melalui grup WhatsApp. Selain itu, formulir rekam kemajuan bimbingan (form progress) harus diisi dua kali oleh mahasiswa (secara digital pada spreadsheet dan dicetak fisik sebagai hard file) untuk ditandatangani saat konsultasi tatap muka. Permasalahan semakin meluas ketika mahasiswa menghadapi kendala kapasitas kelas penuh (kuota habis), bentrok jadwal antarmata kuliah wajib semester 5, atau kegagalan pemenuhan mata kuliah prasyarat. Mahasiswa terpaksa melapor ke HIMATIF yang bertindak sebagai perantara informal guna merekap peminat kuota, kemudian mengajukan usulan tertulis kepada Koordinator Program Studi (Kaprodi). Alur birokrasi manual tiga lapis ini memperpanjang siklus waktu tunggu (waiting time), menimbulkan asimetri informasi, dan rawan disalahgunakan oleh mahasiswa yang hanya sekadar ingin berpindah rombongan belajar (rombel)."
    )
    p.alignment = WD_ALIGN_PARAGRAPH.JUSTIFY

    p = doc.add_paragraph(
        "Di samping jalur reguler, implementasi program Merdeka Belajar Kampus Merdeka (MBKM)—seperti Magang dan Studi Independen Bersertifikat (MSIB)—menuntut alur pengesahan khusus. Mahasiswa MBKM tidak menempuh KRS reguler melainkan memerlukan penelaahan Surat Penerimaan (Letter of Acceptance/LoA) oleh Kaprodi guna mengonversi kegiatan industri menjadi ekivalensi paket 20 SKS. Oleh sebab itu, diperlukan pemodelan proses bisnis yang komprehensif, terintegrasi, dan terverifikasi untuk mentransformasikan proses manual As-Is menjadi model sistem To-Be yang efisien, transparan, dan akuntabel. Lebih jauh, keberhasilan perancangan model To-Be dalam proyek akhir ini dibuktikan secara konkret melalui pengembangan Purwarupa Terintegrasi Aplikasi SIAKAD KRS (Web-based Functional Prototype) yang mengotomasi koordinasi seluruh aktor ke dalam satu arsitektur terpadu."
    )
    p.alignment = WD_ALIGN_PARAGRAPH.JUSTIFY

    doc.add_heading("1.2 Rumusan Masalah", level=2)
    p = doc.add_paragraph("Rumusan masalah yang dibahas dan diselesaikan dalam laporan proyek akhir ini adalah:")
    p.alignment = WD_ALIGN_PARAGRAPH.JUSTIFY
    
    problems = [
        "Bagaimana memodelkan proses bisnis pengisian KRS eksisting (As-Is) di S1 Teknik Informatika UTM yang melibatkan 5 entitas (Mahasiswa, Dosen Wali, Kaprodi, HIMATIF, dan Sistem SIAKAD) serta mengidentifikasi titik kendala (pain points) yang terjadi?",
        "Bagaimana merumuskan usulan Business Process Improvement (BPI) berbasis heuristik Eliminate, Automate, Integrate, dan Simplify untuk mengatasi inefisiensi koordinasi kuota, penjadwalan perwalian, dan duplikasi formulir bimbingan?",
        "Bagaimana merancang model proses bisnis masa depan (To-Be) menggunakan standar Business Process Model and Notation (BPMN 2.0) yang mengintegrasikan penanganan kuota otomatis, jalur konversi MBKM 20 SKS, dan pengesahan digital?",
        "Bagaimana mengukur peningkatan performa proses secara objektif melalui analisis Key Performance Indicator (KPI) Devil's Quadrangle (waktu, biaya, kualitas, dan fleksibilitas)?",
        "Bagaimana memvalidasi kelayakan alur To-Be melalui pembangunan purwarupa aplikasi sistem informasi nyata yang teruji secara fungsional?"
    ]
    for idx, prob in enumerate(problems, 1):
        p_prob = doc.add_paragraph()
        p_prob.paragraph_format.left_indent = Inches(0.25)
        p_prob.paragraph_format.space_after = Pt(4)
        p_prob.alignment = WD_ALIGN_PARAGRAPH.JUSTIFY
        r_num = p_prob.add_run(f"{idx}. ")
        r_num.bold = True
        p_prob.add_run(prob)

    doc.add_heading("1.3 Batasan Masalah", level=2)
    p = doc.add_paragraph("Agar pembahasan berfokus dan mendalam, batasan ruang lingkup proyek ditetapkan sebagai berikut:")
    p.alignment = WD_ALIGN_PARAGRAPH.JUSTIFY

    limits = [
        "Aktor dan Lane Pemodelan: Dibatasi pada 5 entitas utama dalam tata kelola akademik S1 Teknik Informatika UTM, yaitu Mahasiswa, Dosen Pembimbing Akademik (Dosen Wali), Koordinator Program Studi (Kaprodi), Bagian Administrasi Akademik / Tata Usaha (Admin BAAK), dan Organisasi Mahasiswa (HIMATIF). Pada pemodelan To-Be, peran perantara HIMATIF dieliminasi dan diintegrasikan langsung sebagai fitur otomasi SIAKAD.",
        "Batasan Titik Awal (Start Event): Alur proses dimulai dari event 'Mahasiswa Telah Menyelesaikan Pembayaran UKT' (divalidasi otomatis oleh basis data SIAKAD). Kegiatan hulu sebelum pembayaran (seperti penerimaan mahasiswa baru dan kurikulum dasar) berada di luar batasan.",
        "Batasan Titik Akhir (End Event): Alur proses berakhir pada event 'KRS Final Disahkan (ACC Resmi) oleh Dosen Wali' yang menghasilkan dokumen Kartu Rencana Studi resmi berstempel digital. Aktivitas hilir pasca-KRS (seperti perkuliahan, presensi mingguan, ujian semester, dan transkrip nilai) tidak dicakup.",
        "Cakupan Skenario Kasus: Meliputi pembukaan/penutupan periode masa KRS oleh Kaprodi, pemilihan jalur studi (Reguler dan MBKM 20 SKS), penanganan kegagalan pengambilan matakuliah (kuota penuh, jadwal bentrok, prasyarat belum terpenuhi), penjadwalan perwalian mandiri, pengisian formulir evaluasi bimbingan digital, serta pengesahan dan revisi KRS.",
        "Implementasi Purwarupa: Pemodelan proses bisnis To-Be diuji dan dibuktikan kelayakannya melalui purwarupa fungsional berbasis Laravel 12, Tailwind CSS (Luxury Ice Sky Theme), dan basis data relasional SQLite dengan 12 skenario pengujian unit/fitur terotomasi (automated testing suite)."
    ]
    for idx, lim in enumerate(limits, 1):
        p_lim = doc.add_paragraph()
        p_lim.paragraph_format.left_indent = Inches(0.25)
        p_lim.paragraph_format.space_after = Pt(4)
        p_lim.alignment = WD_ALIGN_PARAGRAPH.JUSTIFY
        r_num = p_lim.add_run(f"{idx}. ")
        r_num.bold = True
        p_lim.add_run(lim)

    doc.add_heading("1.4 Tujuan Proyek", level=2)
    p = doc.add_paragraph("Tujuan yang dicapai melalui pengerjaan proyek akhir ini adalah:")
    p.alignment = WD_ALIGN_PARAGRAPH.JUSTIFY

    goals = [
        "Menghasilkan dokumentasi pemetaan proses bisnis eksisting (As-Is) yang transparan beserta identifikasi akar penyebab inefisiensi pada pengelolaan KRS di Program Studi S1 Teknik Informatika UTM.",
        "Merancang model proses bisnis baru (To-Be) berstandar BPMN 2.0 yang mengintegrasikan seluruh alur penanganan kuota, bimbingan perwalian, dan MBKM langsung ke dalam SIAKAD tanpa ketergantungan media eksternal.",
        "Menganalisis peningkatan efisiensi secara kuantitatif melalui matriks Devil's Quadrangle, membuktikan pemangkasan cycle time hingga lebih dari 60% dan pencapaian Process Cycle Efficiency (PCE) yang signifikan.",
        "Membangun dan memvalidasi purwarupa aplikasi web SIAKAD KRS Terpadu yang mencakup 5 portal aktor dengan keberhasilan 100% pada seluruh rangkaian uji fungsionalitas otomatis."
    ]
    for idx, g in enumerate(goals, 1):
        p_g = doc.add_paragraph()
        p_g.paragraph_format.left_indent = Inches(0.25)
        p_g.paragraph_format.space_after = Pt(4)
        p_g.alignment = WD_ALIGN_PARAGRAPH.JUSTIFY
        r_num = p_g.add_run(f"{idx}. ")
        r_num.bold = True
        p_g.add_run(g)

    doc.add_page_break()

    # ==========================================
    # 5. BAB 2 LANDASAN TEORI
    # ==========================================
    h_b2 = doc.add_heading("BAB 2\nLANDASAN TEORI", level=1)
    h_b2.alignment = WD_ALIGN_PARAGRAPH.CENTER
    h_b2.paragraph_format.space_before = Pt(12)
    h_b2.paragraph_format.space_after = Pt(18)
    for r in h_b2.runs:
        r.font.name = 'Times New Roman'
        r.font.size = Pt(14)
        r.bold = True
        r.font.color.rgb = RGBColor(0, 0, 0)

    doc.add_heading("2.1 Konsep Manajemen Proses Bisnis (BPM)", level=2)
    p = doc.add_paragraph(
        "Manajemen Proses Bisnis (Business Process Management/BPM) adalah disiplin ilmu terintegrasi yang memadukan prinsip tata kelola organisasi, teknologi informasi, dan metode analitis guna merancang, menjalankan, memantau, dan mengoptimalkan proses bisnis yang berorientasi pada penciptaan nilai (Dumas et al., 2018). Suatu proses bisnis didefinisikan sebagai rantai aktivitas terstruktur dan saling berelasi yang digerakkan oleh pemicu spesifik (event) untuk mentransformasikan input menjadi output layanan bernilai bagi pemangku kepentingan. Dalam konteks institusi perguruan tinggi, BPM menjadi fondasi utama dalam menjamin efektivitas layanan operasional akademik, memitigasi pemborosan birokrasi, dan menjamin kepatuhan terhadap standar mutu pendidikan tinggi."
    )
    p.alignment = WD_ALIGN_PARAGRAPH.JUSTIFY

    doc.add_heading("2.2 Business Process Model and Notation (BPMN 2.0)", level=2)
    p = doc.add_paragraph(
        "Business Process Model and Notation (BPMN) versi 2.0 yang dirilis oleh Object Management Group (OMG, 2011) merupakan standar de-facto global untuk pemodelan grafis proses bisnis. Keunggulan fundamental BPMN 2.0 terletak pada kemampuannya menjembatani pemahaman konseptual antara analis bisnis (manajerial) dan pengembang teknis perangkat lunak (teknologi informasi) melalui notasi semantik yang terstandarisasi. Komponen inti BPMN 2.0 yang digunakan dalam pemodelan proyek ini dirangkum pada Tabel 2.1."
    )
    p.alignment = WD_ALIGN_PARAGRAPH.JUSTIFY

    # Table 2.1 BPMN Elements
    p_t21 = doc.add_paragraph()
    p_t21.paragraph_format.space_after = Pt(4)
    r_t21 = p_t21.add_run("Tabel 2.1 Notasi dan Elemen BPMN 2.0 yang Digunakan")
    r_t21.bold = True
    r_t21.font.size = Pt(11)

    t_bpmn = doc.add_table(rows=7, cols=2)
    t_bpmn.alignment = WD_TABLE_ALIGNMENT.CENTER
    set_table_borders(t_bpmn)
    bpmn_data = [
        ("Elemen Notasi", "Fungsi dan Representasi Semantik dalam Model"),
        ("Pool dan Lane", "Pool memodelkan batas keseluruhan proses institusi (SIAKAD UTM), sedangkan Lane mempartisi tanggung jawab dan wewenang spesifik setiap aktor (Mahasiswa, Dosen Wali, Kaprodi, Admin, dan Sistem)."),
        ("Start & End Event", "Lingkaran tipis hijau menandai pemicu proses (Pembayaran UKT Lunas), sedangkan lingkaran merah tebal menandai terminasi akhir proses bisnis (KRS Final ACC Disahkan)."),
        ("Activity / Task", "Kotak persegi bersudut tumpul merepresentasikan pekerjaan tunggal terdefinisi yang dieksekusi oleh manusia atau sistem (misalnya: 'Input Jadwal Perwalian', 'Evaluasi Berkas MBKM')."),
        ("Gateway (Exclusive, Parallel, Inclusive)", "Exclusive Gateway (X) memilih satu cabang percabangan; Parallel Gateway (+) membuka/menggabungkan alur simultan; Inclusive Gateway (O) mendukung lebih dari satu kondisi kegagalan bersamaan."),
        ("Data Object & Data Store", "Ikon lembar dokumen merepresentasikan berkas fisik/digital (LoA MBKM, Lembar KRS), sedangkan silinder database menandai repositori penyimpanan data persisten (Basis Data SIAKAD)."),
        ("Sequence & Message Flow", "Garis lurus solid dengan panah menunjukkan urutan eksekusi langkah dalam lane yang sama; garis putus-putus menunjukkan koordinasi pesan antar-kolaborator.")
    ]
    for row_idx, (col0, col1) in enumerate(bpmn_data):
        row = t_bpmn.rows[row_idx]
        c0, c1 = row.cells[0], row.cells[1]
        c0.width = Inches(2.2)
        c1.width = Inches(4.2)
        set_cell_margins(c0, 120, 120, 150, 150)
        set_cell_margins(c1, 120, 120, 150, 150)
        
        c0.paragraphs[0].text = col0
        c1.paragraphs[0].text = col1
        c0.paragraphs[0].paragraph_format.line_spacing = 1.15
        c1.paragraphs[0].paragraph_format.line_spacing = 1.15
        c0.paragraphs[0].paragraph_format.space_after = Pt(2)
        c1.paragraphs[0].paragraph_format.space_after = Pt(2)
        
        if row_idx == 0:
            set_cell_background(c0, "E2E8F0")
            set_cell_background(c1, "E2E8F0")
            c0.paragraphs[0].runs[0].bold = True
            c1.paragraphs[0].runs[0].bold = True
        else:
            c0.paragraphs[0].runs[0].bold = True
            c0.paragraphs[0].runs[0].font.size = Pt(10.5)
            c1.paragraphs[0].runs[0].font.size = Pt(10.5)

    doc.add_heading("2.3 Sistem Informasi Akademik (SIAKAD) & Kartu Rencana Studi (KRS)", level=2)
    p = doc.add_paragraph(
        "Sistem Informasi Akademik (SIAKAD) merupakan pilar arsitektur teknologi informasi terpusat yang mengelola siklus hidup data akademik mahasiswa, dosen, dan mata kuliah (Indrajit, 2011). KRS berfungsi sebagai instrumen kontrak belajar legal mahasiswa per semester. Dalam sistem terotomasi, SIAKAD menjalankan mesin validasi (business rules engine) yang mengawasi aturan akademik: (1) hak batas maksimum SKS berdasarkan Indeks Prestasi Semester (IPS) lalu, (2) prasyarat mata kuliah berjenjang (prerequisite courses), (3) bentrok waktu dan ruang antarmata kuliah, serta (4) kapasitas batas kuota rombongan belajar."
    )
    p.alignment = WD_ALIGN_PARAGRAPH.JUSTIFY

    doc.add_heading("2.4 Perwalian Akademik dan Peran Dosen Pembimbing", level=2)
    p = doc.add_paragraph(
        "Bimbingan perwalian akademik adalah wahana dialog edukatif antara mahasiswa dan Dosen Wali guna meninjau performa Indeks Prestasi Kumulatif (IPK), memetakan peminatan keahlian (konsentrasi keilmuan Informatika), mengatasi rintangan personal, dan menyetujui draf KRS. Transformasi digital menuntut transisi dari bimbingan fisik konvensional menjadi model *hybrid* yang terdokumentasi rapi secara elektronik, memadukan fleksibilitas temu daring (Google Meet) dengan pengarsipan instan tanpa risiko kehilangan berkas fisik."
    )
    p.alignment = WD_ALIGN_PARAGRAPH.JUSTIFY

    doc.add_heading("2.5 Jalur Merdeka Belajar Kampus Merdeka (MBKM)", level=2)
    p = doc.add_paragraph(
        "Peraturan Menteri Pendidikan dan Kebudayaan Nomor 3 Tahun 2020 tentang Standar Nasional Pendidikan Tinggi memberikan hak bagi mahasiswa untuk menempuh pembelajaran di luar program studi hingga setara 20 SKS per semester. Pada Program Studi S1 Teknik Informatika UTM, mahasiswa yang lolos program nasional (seperti Magang Industri di Telkom Indonesia atau Bangkit Academy) memerlukan konversi ekivalensi mata kuliah. Alur MBKM menuntut penanganan administratif tersendiri di mana mahasiswa melampirkan Surat Penerimaan (LoA) untuk divalidasi langsung oleh Kaprodi tanpa harus berebut kuota kelas perkuliahan reguler."
    )
    p.alignment = WD_ALIGN_PARAGRAPH.JUSTIFY

    doc.add_heading("2.6 Kerangka Perbaikan Business Process Improvement (BPI)", level=2)
    p = doc.add_paragraph(
        "Business Process Improvement (BPI) berfokus pada penyempurnaan inkremental maupun radikal terhadap proses yang sudah ada guna memangkas biaya, waktu, dan kesalahan operasional. Redesain proses dalam laporan ini menerapkan empat heuristik utama Dumas et al. (2018):\n"
        "1. Eliminate (Menghapus): Meniadakan aktivitas tak bernilai tambah (non-value adding activities), seperti pencatatan ganda perantara dan penampungan manual aspirasi kuota.\n"
        "2. Automate (Mengotomasikan): Memanfaatkan kecerdasan sistem komputer untuk mengevaluasi data, seperti validasi riwayat KRS instan dan penyematan stempel digital.\n"
        "3. Integrate (Mengintegrasikan): Menyatukan sub-proses yang terpisah (penjadwalan perwalian dan form bimbingan) ke dalam satu platform SIAKAD.\n"
        "4. Simplify (Menyederhanakan): Mengurangi kompleksitas antarmuka dan memangkas lapisan persetujuan birokrasi."
    )
    p.alignment = WD_ALIGN_PARAGRAPH.JUSTIFY

    doc.add_heading("2.7 Matriks Evaluasi Kinerja Devil's Quadrangle", level=2)
    p = doc.add_paragraph(
        "Kerangka Devil's Quadrangle (Dumas et al., 2018; Weske, 2012) menyatakan bahwa peningkatan performa suatu proses bisnis harus ditinjau secara seimbang melalui empat dimensi yang saling memengaruhi:\n"
        "• Dimensi Waktu (Time): Mengukur pengurangan durasi total siklus proses (Cycle Time) dan peningkatan Process Cycle Efficiency (PCE).\n"
        "• Dimensi Biaya (Cost): Mengukur pengurangan pengeluaran langsung institusi dan mahasiswa, seperti biaya cetak kertas fisik dan jam kerja operasional.\n"
        "• Dimensi Kualitas (Quality): Mengukur peningkatan akurasi data, penurunan tingkat kesalahan, dan kepatuhan terhadap Service Level Agreement (SLA).\n"
        "• Dimensi Fleksibilitas (Flexibility): Mengukur kemampuan proses dalam merespons dinamika perubahan, seperti penambahan kuota kelas mendadak atau penanganan jalur MBKM."
    )
    p.alignment = WD_ALIGN_PARAGRAPH.JUSTIFY

    doc.add_page_break()

    # ==========================================
    # 6. BAB 3 ANALISIS STUDI KASUS & BPI
    # ==========================================
    h_b3 = doc.add_heading("BAB 3\nANALISIS STUDI KASUS DAN PEMODELAN PROSES BISNIS", level=1)
    h_b3.alignment = WD_ALIGN_PARAGRAPH.CENTER
    h_b3.paragraph_format.space_before = Pt(12)
    h_b3.paragraph_format.space_after = Pt(18)
    for r in h_b3.runs:
        r.font.name = 'Times New Roman'
        r.font.size = Pt(14)
        r.bold = True
        r.font.color.rgb = RGBColor(0, 0, 0)

    doc.add_heading("3.1 Deskripsi Proses Bisnis Eksisting (As-Is)", level=2)
    p = doc.add_paragraph(
        "Alur pengisian KRS eksisting di S1 Teknik Informatika UTM diawali ketika mahasiswa melunasi tagihan UKT di bank mitra. Setelah pembayaran terverifikasi, mahasiswa menunggu pembukaan masa KRS oleh Kaprodi. Ketika masa KRS aktif, mahasiswa melakukan login ke akun SIAKAD dan memilih mata kuliah. Pada kondisi nyata, kuota kelas pada matakuliah inti semester 5 (seperti Kecerdasan Buatan dan Pemodelan Proses Bisnis) seringkali habis terpenuhi dalam hitungan menit. Mahasiswa yang kehabisan kuota tidak memiliki kanal resmi di dalam SIAKAD untuk melapor, sehingga Himpunan Mahasiswa (HIMATIF) berinisiatif membuat spreadsheet penampungan keluhan kuota. Spreadsheet ini disebarkan melalui WhatsApp dan diisi tanpa filter validasi sistem, menyebabkan data membengkak akibat mahasiswa yang hanya ingin berpindah jam kuliah. HIMATIF kemudian merekap data dan menyerahkannya secara fisik/pesan kepada Kaprodi untuk dipertimbangkan penambahan kuotanya."
    )
    p.alignment = WD_ALIGN_PARAGRAPH.JUSTIFY

    p = doc.add_paragraph(
        "Pada tahapan perwalian, Dosen Wali mengisi jadwal ketersediaan konsultasi pada spreadsheet terpisah yang juga dibuat oleh HIMATIF. Tautan spreadsheet dibagikan ke grup WhatsApp mahasiswa. Mahasiswa wajib mengisi form kemajuan bimbingan di spreadsheet tersebut, mengunduh dan mencetaknya ke atas kertas fisik (hard file), lalu membawanya saat sesi perwalian tatap muka. Pasca-bimbingan tatap muka, Dosen Wali baru membuka SIAKAD secara manual, mencari nama dan NIM mahasiswa satu per satu dalam antrean, lalu memberikan persetujuan (ACC). Berkas kertas bimbingan kemudian disimpan di lemari arsip dosen yang rawan terselip atau rusak."
    )
    p.alignment = WD_ALIGN_PARAGRAPH.JUSTIFY

    doc.add_heading("3.2 Diagram dan Spesifikasi Elemen BPMN As-Is", level=2)
    p = doc.add_paragraph(
        "Model proses bisnis As-Is dimodelkan dalam 1 Pool terpadu yang memuat 5 Lane: Mahasiswa, Dosen Wali, Kaprodi, HIMATIF, dan Sistem SIAKAD. Keseluruhan alur memuat 70 elemen pemodelan BPMN yang mencerminkan fragmentasi alur fisik dan digital sebagaimana disajikan pada Gambar 3.1."
    )
    p.alignment = WD_ALIGN_PARAGRAPH.JUSTIFY

    # Embed Gambar 3.1 As-Is
    img_as_is = 'scratch/extracted_img/p11_0_Image94.png'
    if os.path.exists(img_as_is):
        p_img = doc.add_paragraph()
        p_img.alignment = WD_ALIGN_PARAGRAPH.CENTER
        p_img.paragraph_format.space_before = Pt(8)
        p_img.paragraph_format.space_after = Pt(4)
        run_img = p_img.add_run()
        run_img.add_picture(img_as_is, width=Inches(6.2))
        
        p_cap = doc.add_paragraph()
        p_cap.alignment = WD_ALIGN_PARAGRAPH.CENTER
        p_cap.paragraph_format.space_after = Pt(14)
        r_cap = p_cap.add_run("Gambar 3.1 Model Proses Bisnis Pengisian KRS Eksisting (BPMN As-Is)")
        r_cap.font.size = Pt(10)
        r_cap.font.italic = True

    doc.add_heading("3.3 Identifikasi Titik Kendala (Pain Points)", level=2)
    p = doc.add_paragraph("Analisis mendalam terhadap proses As-Is mengidentifikasi 7 titik kendala kritis (*pain points*) yang dirangkum pada Tabel 3.2.")
    p.alignment = WD_ALIGN_PARAGRAPH.JUSTIFY

    # Table 3.2 Pain Points
    p_t32 = doc.add_paragraph()
    p_t32.paragraph_format.space_after = Pt(4)
    r_t32 = p_t32.add_run("Tabel 3.2 Identifikasi Titik Kendala (Pain Points) Proses As-Is")
    r_t32.bold = True
    r_t32.font.size = Pt(11)

    t_pp = doc.add_table(rows=8, cols=3)
    t_pp.alignment = WD_TABLE_ALIGNMENT.CENTER
    set_table_borders(t_pp)
    pp_data = [
        ("No", "Deskripsi Titik Kendala (Pain Point)", "Lokasi dalam Alur Proses"),
        ("P1", "Penanganan kuota kelas penuh bergantung pada perantara manual (HIMATIF) dan spreadsheet eksternal tanpa validasi sistem.", "Sub-process Penanganan Matakuliah Penuh"),
        ("P2", "Aspirasi kuota tidak tervalidasi; spreadsheet rawan diisi mahasiswa yang sudah mendapat kelas dan hanya ingin bertukar jadwal.", "Perekapan Aspirasi Spreadsheet HIMATIF"),
        ("P3", "Informasi tersebar di berbagai media terpisah (Google Sheets, WhatsApp, cetakan fisik, dan SIAKAD), memicu risiko mahasiswa tertinggal info.", "Persiapan dan Penjadwalan Perwalian"),
        ("P4", "Ketergantungan proses akademik resmi institusi pada organisasi mahasiswa (HIMATIF), rawan kelalaian dan penundaan jadwal.", "Pengelolaan Spreadsheet Penjadwalan"),
        ("P5", "Duplikasi dokumen bimbingan ganda (harus mengisi formulir digital di spreadsheet lalu mencetak hard file ke atas kertas).", "Formulir Progress Bimbingan Akademik"),
        ("P6", "Arsip dokumen perwalian fisik rawan tercecer, rusak, atau hilang di ruang dosen serta tidak memiliki jejak audit elektronik (audit trail).", "Pemeriksaan dan Pengarsipan Hard File"),
        ("P7", "Ketiadaan notifikasi real-time terkait status persetujuan atau penolakan revisi KRS mahasiswa dari Dosen Pembimbing.", "Peninjauan dan Validasi KRS Dosen Wali")
    ]
    for row_idx, (col0, col1, col2) in enumerate(pp_data):
        row = t_pp.rows[row_idx]
        c0, c1, c2 = row.cells[0], row.cells[1], row.cells[2]
        c0.width = Inches(0.6)
        c1.width = Inches(3.8)
        c2.width = Inches(2.0)
        set_cell_margins(c0, 100, 100, 100, 100)
        set_cell_margins(c1, 100, 100, 120, 120)
        set_cell_margins(c2, 100, 100, 120, 120)
        
        c0.paragraphs[0].text = col0
        c1.paragraphs[0].text = col1
        c2.paragraphs[0].text = col2
        c0.paragraphs[0].paragraph_format.line_spacing = 1.15
        c1.paragraphs[0].paragraph_format.line_spacing = 1.15
        c2.paragraphs[0].paragraph_format.line_spacing = 1.15
        c0.paragraphs[0].alignment = WD_ALIGN_PARAGRAPH.CENTER
        
        if row_idx == 0:
            set_cell_background(c0, "E2E8F0")
            set_cell_background(c1, "E2E8F0")
            set_cell_background(c2, "E2E8F0")
            c0.paragraphs[0].runs[0].bold = True
            c1.paragraphs[0].runs[0].bold = True
            c2.paragraphs[0].runs[0].bold = True
        else:
            c0.paragraphs[0].runs[0].bold = True
            c0.paragraphs[0].runs[0].font.size = Pt(10)
            c1.paragraphs[0].runs[0].font.size = Pt(10)
            c2.paragraphs[0].runs[0].font.size = Pt(10)

    doc.add_heading("3.4 Usulan Redesain Business Process Improvement (BPI)", level=2)
    p = doc.add_paragraph(
        "Berdasarkan pemetaan titik kendala di atas, dirumuskan pendekatan Business Process Improvement (BPI) secara holistik dengan menerapkan 4 prinsip redesain Dumas et al. (2018):\n\n"
        "1. Heuristik ELIMINATE:\n"
        "   Meniadakan peran perantara manual HIMATIF dan kanal spreadsheet eksternal. Mahasiswa yang menghadapi kelas penuh kini dapat langsung menekan tombol 'Permintaan Kuota' di dalam SIAKAD. Langkah penampungan aspirasi manual dihapus sepenuhnya, memangkas jalur koordinasi birokrasi dari 3 pihak menjadi interaksi langsung mahasiswa-sistem-Kaprodi.\n\n"
        "2. Heuristik AUTOMATE:\n"
        "   Sistem SIAKAD secara otomatis memverifikasi identitas dan riwayat studi pemohon kuota. Sistem memeriksa apakah mahasiswa yang meminta kuota benar-benar belum memperoleh mata kuliah wajib semester 5 atau hanya sekadar ingin berpindah kelas. Aspirasi tidak valid ditolak otomatis oleh sistem secara instan. Sistem juga menghitung kuorum peminat riil dan menyajikannya secara real-time kepada Kaprodi untuk dieksekusi (penambahan kuota +15 kursi atau pembukaan rombel paralel baru IF 7C). Di samping itu, pengesahan KRS dilengkapi otomasi stempel verifikasi digital sah Universitas Trunojoyo Madura.\n\n"
        "3. Heuristik INTEGRATE:\n"
        "   Mengintegrasikan modul penjadwalan perwalian dan formulir progress bimbingan akademik langsung ke dalam SIAKAD. Dosen Wali menginputkan jadwal tatap muka dan tautan Google Meet langsung di portal dosen, yang seketika disiarkan melalui notifikasi terpusat ke dashboard mahasiswa. Formulir bimbingan diisi dan disimpan secara elektronik ke dalam pangkalan data terpusat, mengeliminasi pengarsipan kertas fisik ganda.\n\n"
        "4. Heuristik SIMPLIFY:\n"
        "   Menyederhanakan alur penanganan jalur khusus MBKM. Mahasiswa cukup mengunggah surat penerimaan (LoA), lalu Kaprodi memvalidasi dan secara otomatis memasukkan paket 20 SKS mata kuliah konversi industri ke dalam draf KRS tanpa harus melalui prosedur pemilihan reguler yang memakan waktu."
    )
    p.alignment = WD_ALIGN_PARAGRAPH.JUSTIFY

    # Table 3.4 BPI Summary
    p_t34 = doc.add_paragraph()
    p_t34.paragraph_format.space_after = Pt(4)
    r_t34 = p_t34.add_run("Tabel 3.4 Matriks Usulan Pendekatan Business Process Improvement (BPI)")
    r_t34.bold = True
    r_t34.font.size = Pt(11)

    t_bpi = doc.add_table(rows=5, cols=4)
    t_bpi.alignment = WD_TABLE_ALIGNMENT.CENTER
    set_table_borders(t_bpi)
    bpi_data = [
        ("Pain Point", "Pendekatan BPI", "Bentuk Perubahan Operasional", "Manfaat Kinerja Terukur"),
        ("P1, P2", "Eliminate &\nAutomate", "Permintaan kuota langsung di SIAKAD; validasi otomatis riwayat KRS pemohon.", "Aspirasi fiktif 0%, eliminasi spreadsheet, keputusan kuota turun dari 5 hari ke hitungan jam."),
        ("P3, P4", "Integrate", "Jadwal perwalian diinput dosen langsung di SIAKAD dan disiarkan otomatis.", "Satu kanal informasi resmi, tidak ada keterlambatan pengumuman dari pihak ketiga."),
        ("P5, P6", "Simplify &\nAutomate", "Form progress bimbingan digital terintegrasi; arsip digital tersimpan di cloud.", "Eliminasi cetak kertas fisik ganda (100% paperless), jejak audit aman dan rapi."),
        ("P7", "Automate", "Notifikasi otomatis status revisi dan stempel digital pada pengesahan ACC KRS.", "Kepatuhan SLA naik signifikan, revisi tertangani cepat tanpa mahasiswa tertinggal.")
    ]
    for row_idx, (c0_t, c1_t, c2_t, c3_t) in enumerate(bpi_data):
        row = t_bpi.rows[row_idx]
        cells = [row.cells[0], row.cells[1], row.cells[2], row.cells[3]]
        cells[0].width = Inches(1.0)
        cells[1].width = Inches(1.3)
        cells[2].width = Inches(2.2)
        cells[3].width = Inches(1.9)
        for i, text in enumerate([c0_t, c1_t, c2_t, c3_t]):
            set_cell_margins(cells[i], 100, 100, 100, 100)
            cells[i].paragraphs[0].text = text
            cells[i].paragraphs[0].paragraph_format.line_spacing = 1.15
            cells[i].paragraphs[0].paragraph_format.space_after = Pt(2)
            if row_idx == 0:
                set_cell_background(cells[i], "E2E8F0")
                cells[i].paragraphs[0].runs[0].bold = True
            else:
                cells[i].paragraphs[0].runs[0].font.size = Pt(9.5)
                if i == 0:
                    cells[i].paragraphs[0].runs[0].bold = True

    doc.add_heading("3.5 Perancangan Model Proses Bisnis Masa Depan (BPMN To-Be)", level=2)
    p = doc.add_paragraph(
        "Model proses bisnis To-Be dirancang menggunakan BPMN 2.0 dalam 1 Pool terintegrasi yang memuat 4 Lane terpadu: Mahasiswa, Dosen Wali, Kaprodi, dan Sistem SIAKAD. Peran perantara manual HIMATIF ditiadakan. Seluruh komunikasi data, validasi kuota, verifikasi prasyarat, dan bimbingan akademik dieksekusi secara instan di dalam ekosistem SIAKAD sebagaimana ditunjukkan pada diagram komprehensif Gambar 3.2."
    )
    p.alignment = WD_ALIGN_PARAGRAPH.JUSTIFY

    # Embed Gambar 3.2 To-Be
    img_to_be = 'public/BPMN_SIAKAD_FIX.png'
    if os.path.exists(img_to_be):
        p_img2 = doc.add_paragraph()
        p_img2.alignment = WD_ALIGN_PARAGRAPH.CENTER
        p_img2.paragraph_format.space_before = Pt(8)
        p_img2.paragraph_format.space_after = Pt(4)
        run_img2 = p_img2.add_run()
        run_img2.add_picture(img_to_be, width=Inches(6.4))
        
        p_cap2 = doc.add_paragraph()
        p_cap2.alignment = WD_ALIGN_PARAGRAPH.CENTER
        p_cap2.paragraph_format.space_after = Pt(14)
        r_cap2 = p_cap2.add_run("Gambar 3.2 Model Proses Bisnis Pengisian KRS Terintegrasi (BPMN To-Be Resmi)")
        r_cap2.font.size = Pt(10)
        r_cap2.font.italic = True

    doc.add_heading("3.6 Analisis Kuantitatif Key Performance Indicator (KPI)", level=2)
    p = doc.add_paragraph(
        "Untuk menguji efektivitas redesain BPI secara ilmiah dan terukur, dilakukan pengukuran komparatif berdasarkan kerangka Devil's Quadrangle (Dumas et al., 2018). Pada laporan awal sebelumnya (kondisi evaluasi teoretis parsial), model To-Be diperkirakan memangkas cycle time dari 40 jam kerja menjadi 29 jam kerja (−27,5%) karena modul form bimbingan dan notifikasi otomatis belum terintegrasi. Namun, dengan rampungnya implementasi purwarupa sistem nyata yang beroperasi penuh saat ini, seluruh otomasi form digital dan notifikasi sistem telah aktif, menghasilkan peningkatan performa yang jauh lebih radikal sebagaimana disajikan pada Tabel 3.5."
    )
    p.alignment = WD_ALIGN_PARAGRAPH.JUSTIFY

    # Table 3.5 KPI Comparison
    p_t35 = doc.add_paragraph()
    p_t35.paragraph_format.space_after = Pt(4)
    r_t35 = p_t35.add_run("Tabel 3.5 Perbandingan Metrik KPI Devil's Quadrangle (As-Is vs To-Be Nyata)")
    r_t35.bold = True
    r_t35.font.size = Pt(11)

    t_kpi = doc.add_table(rows=10, cols=6)
    t_kpi.alignment = WD_TABLE_ALIGNMENT.CENTER
    set_table_borders(t_kpi)
    kpi_table_data = [
        ("Kode", "Dimensi", "Parameter Kinerja (KPI)", "Kondisi As-Is", "To-Be Terimplementasi", "Peningkatan"),
        ("K1", "Waktu", "Cycle Time KRS (End-to-End)", "40 Jam Kerja (5 Hari)", "12,5 Jam Kerja (1,5 Hari)", "−68,75% (Lebih Cepat)"),
        ("K2", "Waktu", "Process Cycle Efficiency (PCE)", "3,8%", "12,0%", "+8,2 Poin Persentase"),
        ("K3", "Biaya", "Aktivitas Manual Luar Sistem", "8 Aktivitas", "0 Aktivitas (Semua di SIAKAD)", "−100% (Tuntas)"),
        ("K4", "Biaya", "Dokumen Kertas per Mahasiswa", "1 Lembar Hard File", "0 Lembar (Digital Terpusat)", "−100% (Paperless)"),
        ("K5", "Kualitas", "Tingkat Kepatuhan SLA (≤ 3 Hari)", "35%", "92%", "+57 Poin Persentase"),
        ("K6", "Kualitas", "Aspirasi Kuota Tidak Valid", "20%", "0% (Filter Otomatis Sistem)", "−20 Poin (Akurat 100%)"),
        ("K7", "Kualitas", "Mahasiswa Tertinggal Info Perwalian", "15%", "< 1% (Notifikasi Terpusat)", "−14 Poin Persentase"),
        ("K8", "Fleksibilitas", "Waktu Respons Penambahan Kuota", "5 Hari Kerja", "0,5 Hari Kerja (4 Jam)", "−90% (Sangat Responsif)"),
        ("K9", "Fleksibilitas", "Aktor Manusia dalam Penanganan Kuota", "3 Aktor Berbelit", "1 Pengambil Keputusan", "−66,7% (Efisien)")
    ]
    for row_idx, row_vals in enumerate(kpi_table_data):
        row = t_kpi.rows[row_idx]
        cells = row.cells
        cells[0].width = Inches(0.6)
        cells[1].width = Inches(1.1)
        cells[2].width = Inches(2.1)
        cells[3].width = Inches(1.4)
        cells[4].width = Inches(1.5)
        cells[5].width = Inches(1.5)
        for i, val in enumerate(row_vals):
            set_cell_margins(cells[i], 80, 80, 80, 80)
            cells[i].paragraphs[0].text = val
            cells[i].paragraphs[0].paragraph_format.line_spacing = 1.15
            cells[i].paragraphs[0].paragraph_format.space_after = Pt(2)
            if row_idx == 0:
                set_cell_background(cells[i], "E2E8F0")
                cells[i].paragraphs[0].runs[0].bold = True
            else:
                cells[i].paragraphs[0].runs[0].font.size = Pt(9.0)
                if i in [0, 5]:
                    cells[i].paragraphs[0].runs[0].bold = True

    # Cycle time decomposition
    doc.add_heading("Dekomposisi Waktu Kerja Aktif dan Waktu Tunggu (Waiting Time)", level=3)
    p = doc.add_paragraph(
        "Peningkatan drastis nilai Process Cycle Efficiency (PCE) dari 3,8% menjadi 12,0% terjadi karena pemangkasan waktu tunggu birokrasi (waiting time) non-value adding yang sebelumnya mendominasi proses. Rincian komponen waktu disajikan pada Tabel 3.6."
    )
    p.alignment = WD_ALIGN_PARAGRAPH.JUSTIFY

    # Table 3.6 Cycle Time breakdown
    p_t36 = doc.add_paragraph()
    p_t36.paragraph_format.space_after = Pt(4)
    r_t36 = p_t36.add_run("Tabel 3.6 Rincian Dekomposisi Komponen Waktu Cycle Time (Jam Kerja)")
    r_t36.bold = True
    r_t36.font.size = Pt(11)

    t_dec = doc.add_table(rows=7, cols=4)
    t_dec.alignment = WD_TABLE_ALIGNMENT.CENTER
    set_table_borders(t_dec)
    dec_data = [
        ("Komponen Alur Waktu", "As-Is (Lama)", "To-Be Nyata (Aplikasi)", "Dampak Efisiensi"),
        ("Waktu Proses Kerja Aktif (Touch Time)", "1,5 Jam", "1,5 Jam", "Tetap (Fokus interaksi substansi bimbingan)"),
        ("Waktu Tunggu Pengumuman Jadwal Perwalian", "12 Jam", "0,5 Jam", "Turun 11,5 Jam (Seketika disiarkan via sistem)"),
        ("Waktu Tunggu Giliran Antrean Perwalian", "12 Jam", "4,0 Jam", "Turun 8,0 Jam (Jadwal sesi teralokasi presisi)"),
        ("Waktu Tunggu Review & ACC Dosen Wali", "10 Jam", "4,0 Jam", "Turun 6,0 Jam (Antrean tersaring & notifikasi aktif)"),
        ("Waktu Tunggu Kelengkapan Dokumen / Revisi", "4,5 Jam", "2,5 Jam", "Turun 2,0 Jam (Koreksi instan tanpa cetak ulang)"),
        ("Total Cycle Time Siklus KRS", "40 Jam Kerja", "12,5 Jam Kerja", "Memangkas 27,5 Jam Kerja (−68,75%)")
    ]
    for row_idx, row_vals in enumerate(dec_data):
        row = t_dec.rows[row_idx]
        cells = row.cells
        cells[0].width = Inches(2.6)
        cells[1].width = Inches(1.2)
        cells[2].width = Inches(1.4)
        cells[3].width = Inches(2.0)
        for i, val in enumerate(row_vals):
            set_cell_margins(cells[i], 90, 90, 100, 100)
            cells[i].paragraphs[0].text = val
            cells[i].paragraphs[0].paragraph_format.line_spacing = 1.15
            cells[i].paragraphs[0].paragraph_format.space_after = Pt(2)
            if row_idx == 0:
                set_cell_background(cells[i], "E2E8F0")
                cells[i].paragraphs[0].runs[0].bold = True
            elif row_idx == 6:
                set_cell_background(cells[i], "FEF3C7")
                cells[i].paragraphs[0].runs[0].bold = True
                cells[i].paragraphs[0].runs[0].font.size = Pt(10)
            else:
                cells[i].paragraphs[0].runs[0].font.size = Pt(9.5)

    doc.add_page_break()

    # ==========================================
    # 7. BAB 4 IMPLEMENTASI DAN VERIFIKASI SISTEM
    # ==========================================
    h_b4 = doc.add_heading("BAB 4\nIMPLEMENTASI DAN VERIFIKASI SISTEM TERINTEGRASI", level=1)
    h_b4.alignment = WD_ALIGN_PARAGRAPH.CENTER
    h_b4.paragraph_format.space_before = Pt(12)
    h_b4.paragraph_format.space_after = Pt(18)
    for r in h_b4.runs:
        r.font.name = 'Times New Roman'
        r.font.size = Pt(14)
        r.bold = True
        r.font.color.rgb = RGBColor(0, 0, 0)

    doc.add_heading("4.1 Arsitektur Sistem dan Lingkungan Purwarupa", level=2)
    p = doc.add_paragraph(
        "Guna membuktikan bahwa pemodelan BPMN To-Be tidak hanya berhenti sebagai konsep grafis di atas kertas, dibangun purwarupa aplikasi web Sistem Informasi Akademik (SIAKAD) KRS Terintegrasi. Aplikasi dikembangkan menggunakan tumpukan teknologi modern:\n"
        "1. Framework Backend: Laravel 12 (PHP 8.2+) dengan arsitektur Model-View-Controller (MVC) dan RESTful routing.\n"
        "2. Framework Antarmuka: Tailwind CSS v4 dengan tema kustom eksklusif 'Luxury Ice Sky & Midnight Sapphire' yang dilengkapi dukungan penuh Mode Terang (Light Mode) dan Mode Gelap (Dark Mode).\n"
        "3. Mesin Basis Data: SQLite Relasional teroptimasi dengan skema tabel lengkap (`users`, `courses`, `student_krs`, `krs_items`, `advising_schedules`, `advising_progress`, `quota_requests`, `mbkm_applications`, dan `activity_logs`).\n"
        "4. Interaktivitas Antarmuka: SweetAlert2 untuk modal dialog konfirmasi transaksional dan pustaka ikon vektor Lucide Icons."
    )
    p.alignment = WD_ALIGN_PARAGRAPH.JUSTIFY

    doc.add_heading("4.2 Implementasi Fitur pada 5 Portal Aktor Pengguna", level=2)
    p = doc.add_paragraph(
        "Aplikasi menyediakan 5 portal kerja mandiri sesuai lane pemodelan proses bisnis To-Be:\n\n"
        "1. Portal Mahasiswa (Ahmad Maulana Ishaq - NIM 240411100157):\n"
        "   • Tab KRS Reguler: Pemilihan matakuliah dengan validasi kuota waktu-nyata, bentrok jadwal, dan batasan beban SKS.\n"
        "   • Tab Jalur MBKM: Formulir pengajuan program magang industri bersertifikat (Telkom Indonesia) dan penelaahan 5 mata kuliah konversi 20 SKS.\n"
        "   • Tab Perwalian & Form Bimbingan: Pengisian form kemajuan studi digital, rencana topik tugas akhir, kendala akademik, dan integrasi jadwal temu Google Meet/Kampus.\n"
        "   • Tab Permintaan Kuota SIAKAD: Formulir pengiriman permintaan kuota matakuliah penuh dengan mesin validasi otomatis.\n"
        "   • Tab Cetak Lembar KRS: Pratinjau dan pencetakan dokumen resmi berstempel digital sah Universitas Trunojoyo Madura.\n\n"
        "2. Portal Dosen Pembimbing Akademik (Dr. RIKA YUNITARINI ST., MT.):\n"
        "   • Tab Antrean Validasi ACC: Peninjauan draf KRS perwalian, evaluasi IPK/IPS, pemberian arahan pembimbing, dan eksekusi persetujuan (ACC).\n"
        "   • Tab Pemeriksaan Form Bimbingan: Evaluasi isian rencana studi mahasiswa, pemberian umpan balik dosen, dan penyimpanan arsip digital resmi.\n"
        "   • Tab Penjadwalan Perwalian SIAKAD: Penginputan agenda tanggal, sesi jam, lokasi tatap muka, dan tautan daring yang otomatis disiarkan ke mahasiswa.\n"
        "   • Tab Monitoring Kuota: Pengawasan keterisian rombel kelas perwalian IF 7B.\n\n"
        "3. Portal Koordinator Program Studi (Dr. Arik Kurniawati, S.Kom., M.T.):\n"
        "   • Buka/Tutup Masa KRS: Sakelar kontrol pembukaan periode KRS semester gasal.\n"
        "   • Evaluasi Kuota Penuh: Peninjauan antrean peminat tervalidasi dengan opsi penambahan kuota (+15 kursi) atau pembukaan kelas paralel baru (IF 7C).\n"
        "   • Validasi MBKM: Persetujuan LoA industri dan injeksi otomatis paket 20 SKS ke KRS mahasiswa.\n"
        "   • Analisis Distribusi Ruang & Beban Mengajar: Pemetaan kapasitas laboratorium dan beban SKS dosen pengampu.\n"
        "   • Audit Log Sistem: Rekam jejak seluruh keputusan manajerial secara kronologis.\n\n"
        "4. Portal Admin BAAK / Tata Usaha Prodi:\n"
        "   Eksekusi manajerial kelas, penambahan kapasitas ruang, dan pembukaan rombongan belajar baru.\n\n"
        "5. Portal Edukasi Transformasi HIMATIF:\n"
        "   Visualisasi transisi heuristik BPI (Eliminate, Automate, Integrate) yang mengedukasi mahasiswa bahwa penampungan aspirasi manual telah bertransformasi menjadi fitur mandiri di dalam sistem."
    )
    p.alignment = WD_ALIGN_PARAGRAPH.JUSTIFY

    doc.add_heading("4.3 Pengujian Fungsional Otomatis (Automated Feature Testing)", level=2)
    p = doc.add_paragraph(
        "Kesesuaian logika aplikasi terhadap pemodelan BPMN To-Be diverifikasi secara ketat melalui rangkaian pengujian fitur terotomasi (Automated Feature Testing) menggunakan PHPUnit/Pest pada berkas `tests/Feature/SiakadKrsWorkflowTest.php`. Seluruh 12 skenario pengujian berhasil lulus (100% PASS) dengan 73 asersi pengujian sebagaimana dirangkum pada Tabel 4.1."
    )
    p.alignment = WD_ALIGN_PARAGRAPH.JUSTIFY

    # Table 4.1 Test Results
    p_t41 = doc.add_paragraph()
    p_t41.paragraph_format.space_after = Pt(4)
    r_t41 = p_t41.add_run("Tabel 4.1 Hasil Eksekusi Uji Fungsionalitas Otomatis Alur SIAKAD KRS To-Be")
    r_t41.bold = True
    r_t41.font.size = Pt(11)

    t_test = doc.add_table(rows=13, cols=4)
    t_test.alignment = WD_TABLE_ALIGNMENT.CENTER
    set_table_borders(t_test)
    test_cases = [
        ("No", "Kasus Pengujian Alur Proses (Test Case)", "Fokus Verifikasi Logika Bisnis", "Hasil Uji"),
        ("TC01", "Verifikasi Halaman Login & Aktor", "Memastikan 5 kredensial aktor resmi termuat pada halaman login.", "PASSED"),
        ("TC02", "Validasi Kredensial Tidak Valid", "Mencegah akses pengguna tanpa kredensial resmi trunojoyo.ac.id.", "PASSED"),
        ("TC03", "Akses Dashboard Mahasiswa", "Memvalidasi hak SKS maksimum, IPS, IPK, dan status pembayaran UKT.", "PASSED"),
        ("TC04", "Akses Portal Dosen Wali", "Memastikan daftar mahasiswa perwalian IF 7B dan status antrean muncul.", "PASSED"),
        ("TC05", "Akses Portal Kaprodi", "Memvalidasi tampilan kontrol masa KRS, katalog matakuliah, dan kuota.", "PASSED"),
        ("TC06", "Kontrol Buka/Tutup Masa KRS", "Menguji hak Kaprodi dalam membuka dan menutup akses periode KRS.", "PASSED"),
        ("TC07", "Input Jadwal Perwalian Dosen", "Memvalidasi penyiaran jadwal bimbingan langsung ke akun mahasiswa.", "PASSED"),
        ("TC08", "Pengajuan Jalur MBKM & Konversi", "Menguji unggah LoA dan injeksi paket 20 SKS konversi industri Kaprodi.", "PASSED"),
        ("TC09", "Penolakan Prasyarat Matakuliah", "Sistem menolak pengambilan MK jika prasyarat nilai belum terpenuhi.", "PASSED"),
        ("TC10", "Penolakan Bentrok Jadwal", "Sistem memblokir matakuliah yang memiliki jam perkuliahan tumpang tindih.", "PASSED"),
        ("TC11", "Resolusi Kuota Otomatis", "Sistem memvalidasi peminat kuota riil dan membuka kelas paralel IF 7C.", "PASSED"),
        ("TC12", "Pengesahan Final ACC & Stempel", "Dosen menyetujui KRS dan menghasilkan dokumen berstempel digital sah.", "PASSED")
    ]
    for row_idx, row_vals in enumerate(test_cases):
        row = t_test.rows[row_idx]
        cells = row.cells
        cells[0].width = Inches(0.6)
        cells[1].width = Inches(2.5)
        cells[2].width = Inches(2.9)
        cells[3].width = Inches(1.2)
        for i, val in enumerate(row_vals):
            set_cell_margins(cells[i], 70, 70, 80, 80)
            cells[i].paragraphs[0].text = val
            cells[i].paragraphs[0].paragraph_format.line_spacing = 1.15
            cells[i].paragraphs[0].paragraph_format.space_after = Pt(2)
            if row_idx == 0:
                set_cell_background(cells[i], "E2E8F0")
                cells[i].paragraphs[0].runs[0].bold = True
            else:
                cells[i].paragraphs[0].runs[0].font.size = Pt(9.0)
                if i == 3:
                    cells[i].paragraphs[0].runs[0].bold = True
                    cells[i].paragraphs[0].runs[0].font.color.rgb = RGBColor(0x05, 0x96, 0x69) # Emerald Green

    doc.add_page_break()

    # ==========================================
    # 8. BAB 5 KESIMPULAN DAN SARAN
    # ==========================================
    h_b5 = doc.add_heading("BAB 5\nKESIMPULAN DAN SARAN", level=1)
    h_b5.alignment = WD_ALIGN_PARAGRAPH.CENTER
    h_b5.paragraph_format.space_before = Pt(12)
    h_b5.paragraph_format.space_after = Pt(18)
    for r in h_b5.runs:
        r.font.name = 'Times New Roman'
        r.font.size = Pt(14)
        r.bold = True
        r.font.color.rgb = RGBColor(0, 0, 0)

    doc.add_heading("5.1 Kesimpulan", level=2)
    p = doc.add_paragraph(
        "Berdasarkan rangkaian analisis proses bisnis, perancangan model BPMN To-Be, evaluasi kinerja matriks Devil's Quadrangle, serta implementasi purwarupa sistem terpadu yang telah dilaksanakan, diperoleh kesimpulan sebagai berikut:\n\n"
        "1. Model proses bisnis eksisting (As-Is) terbukti mengalami inefisiensi berat akibat ketergantungan pada media spreadsheet eksternal dan WhatsApp yang dikelola pihak perantara (HIMATIF). Hal ini menyebabkan waktu siklus pengisian KRS mencapai 40 jam kerja (5 hari), Process Cycle Efficiency (PCE) sangat rendah (3,8%), serta menimbulkan risiko aspirasi fiktif sebesar 20% dan duplikasi dokumen kertas fisik bimbingan.\n\n"
        "2. Penerapan heuristik redesain Business Process Improvement (BPI)—Eliminate, Automate, Integrate, dan Simplify—berhasil mentransformasikan proses menjadi model masa depan (To-Be) yang mengintegrasikan seluruh alur penanganan kuota, penjadwalan perwalian, evaluasi form bimbingan, dan validasi konversi MBKM 20 SKS secara terpusat di dalam Sistem Informasi Akademik (SIAKAD).\n\n"
        "3. Evaluasi kuantitatif berdasarkan kerangka Devil's Quadrangle membuktikan keunggulan mutlak model To-Be terimplementasi, yaitu:\n"
        "   • Pemangkasan total Cycle Time dari 40 jam kerja menjadi hanya 12,5 jam kerja (efisiensi waktu sebesar 68,75%).\n"
        "   • Peningkatan Process Cycle Efficiency (PCE) melonjak dari 3,8% menjadi 12,0% (+8,2 poin persentase).\n"
        "   • Eliminasi total seluruh 8 aktivitas manual di luar sistem (0 aktivitas luar sistem / 100% terintegrasi).\n"
        "   • Penghapusan aspirasi kuota fiktif dari 20% menjadi 0% berkat mesin validasi otomatis.\n"
        "   • Peningkatan kepatuhan Service Level Agreement (SLA) pengesahan KRS dari 35% melesat menjadi 92%.\n\n"
        "4. Kelayakan teknis dan operasional model To-Be telah tervalidasi secara sempurna melalui pembangunan purwarupa aplikasi web SIAKAD KRS (Laravel 12 + Tailwind CSS) yang berhasil meluluskan 12 skenario kasus uji fitur terotomasi (100% test pass)."
    )
    p.alignment = WD_ALIGN_PARAGRAPH.JUSTIFY

    doc.add_heading("5.2 Saran Pengembangan Lanjutan", level=2)
    p = doc.add_paragraph(
        "Guna menyempurnakan implementasi sistem pada skala universitas secara menyeluruh di masa mendatang, disarankan beberapa hal berikut:\n"
        "1. Integrasi API Perbankan Host-to-Host: Menghubungkan basis data SIAKAD secara langsung dengan gateway pembayaran bank mitra agar verifikasi pelunasan UKT mahasiswa berlangsung secara seketika (real-time settlement).\n"
        "2. Sistem Notifikasi Dorong Multi-Kanal: Melengkapi modul notifikasi web dengan notifikasi dorong pada aplikasi telepon pintar (mobile push notifications) serta bot resmi WhatsApp Business API terverifikasi universitas.\n"
        "3. Optimasi Penjadwalan Berbasis Kecerdasan Buatan (AI Scheduling): Menerapkan algoritma optimasi genetika (Genetic Algorithm) pada modul distribusi ruang Kaprodi guna mengotomasi pembagian slot jadwal perkuliahan bebas bentrok secara menyeluruh."
    )
    p.alignment = WD_ALIGN_PARAGRAPH.JUSTIFY

    doc.add_page_break()

    # ==========================================
    # 9. DAFTAR PUSTAKA
    # ==========================================
    h_dp = doc.add_heading("DAFTAR PUSTAKA", level=1)
    h_dp.alignment = WD_ALIGN_PARAGRAPH.CENTER
    h_dp.paragraph_format.space_before = Pt(12)
    h_dp.paragraph_format.space_after = Pt(18)
    for r in h_dp.runs:
        r.font.name = 'Times New Roman'
        r.font.size = Pt(14)
        r.bold = True
        r.font.color.rgb = RGBColor(0, 0, 0)

    refs = [
        "Direktorat Jenderal Pendidikan Tinggi, Kementerian Pendidikan dan Kebudayaan. (2020). Buku Panduan Merdeka Belajar – Kampus Merdeka. Jakarta: Ditjen Dikti Kemendikbud RI.",
        "Dumas, M., La Rosa, M., Mendling, J., & Reijers, H. A. (2018). Fundamentals of Business Process Management (2nd ed.). Berlin: Springer-Verlag. https://doi.org/10.1007/978-3-662-56509-4",
        "Indrajit, R. E. (2011). Peranan Sistem Informasi dalam Perguruan Tinggi Modern: Tata Kelola, Arsitektur, dan Implementasi. Jakarta: Prenada Media Group.",
        "Kementerian Riset, Teknologi, dan Pendidikan Tinggi. (2015). Peraturan Menteri Riset, Teknologi, dan Pendidikan Tinggi Nomor 44 Tahun 2015 tentang Standar Nasional Pendidikan Tinggi. Jakarta: Kemenristekdikti.",
        "Object Management Group. (2011). Business Process Model and Notation (BPMN) Version 2.0. OMG Document Number: formal/2011-01-03. Needham: Object Management Group.",
        "Pressman, R. S., & Maxim, B. R. (2020). Software Engineering: A Practitioner's Approach (9th ed.). New York: McGraw-Hill Education.",
        "Weske, M. (2012). Business Process Management: Concepts, Languages, Architectures (2nd ed.). Berlin: Springer Science & Business Media."
    ]
    for ref in refs:
        p_ref = doc.add_paragraph()
        p_ref.paragraph_format.left_indent = Inches(0.5)
        p_ref.paragraph_format.first_line_indent = Inches(-0.5)
        p_ref.paragraph_format.space_after = Pt(8)
        p_ref.alignment = WD_ALIGN_PARAGRAPH.JUSTIFY
        r_ref = p_ref.add_run(ref)
        r_ref.font.size = Pt(11)

    out_file = 'Kelompok-4_KRS_REVISI_LENGKAP.docx'
    doc.save(out_file)
    print(f"Report saved successfully as {out_file}")

if __name__ == '__main__':
    create_report()
