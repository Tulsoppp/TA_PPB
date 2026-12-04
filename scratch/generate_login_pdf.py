from reportlab.lib import colors
from reportlab.lib.pagesizes import A4
from reportlab.lib.styles import getSampleStyleSheet, ParagraphStyle
from reportlab.lib.units import mm
from reportlab.platypus import SimpleDocTemplate, Paragraph, Spacer, Table, TableStyle

out_path = 'Daftar_Akun_Login_SIAKAD_KRS_UTM.pdf'

doc = SimpleDocTemplate(
    out_path,
    pagesize=A4,
    leftMargin=12 * mm,
    rightMargin=12 * mm,
    topMargin=14 * mm,
    bottomMargin=14 * mm,
    title='Daftar Akun Login SIAKAD KRS UTM',
)

styles = getSampleStyleSheet()
navy = colors.HexColor('#012970')
primary = colors.HexColor('#4154f1')
soft_bg = colors.HexColor('#f6f9ff')
border_col = colors.HexColor('#dbe4f5')
body_col = colors.HexColor('#2c3e50')
muted_col = colors.HexColor('#51678f')

title_style = ParagraphStyle(
    'TitleCustom',
    parent=styles['Heading1'],
    fontName='Helvetica-Bold',
    fontSize=15,
    leading=19,
    textColor=navy,
    spaceAfter=2,
)
subtitle_style = ParagraphStyle(
    'SubCustom',
    parent=styles['Normal'],
    fontName='Helvetica',
    fontSize=9.5,
    leading=13,
    textColor=muted_col,
    spaceAfter=8,
)
sec_style = ParagraphStyle(
    'SecCustom',
    parent=styles['Heading2'],
    fontName='Helvetica-Bold',
    fontSize=11,
    leading=14,
    textColor=navy,
    spaceBefore=10,
    spaceAfter=4,
)
cell_style = ParagraphStyle(
    'Cell',
    parent=styles['Normal'],
    fontName='Helvetica',
    fontSize=8.5,
    leading=11,
    textColor=body_col,
)
cell_bold = ParagraphStyle(
    'CellBold',
    parent=cell_style,
    fontName='Helvetica-Bold',
    textColor=navy,
)
cell_mono = ParagraphStyle(
    'CellMono',
    parent=cell_style,
    fontName='Courier',
    fontSize=7.3,
    leading=10,
    textColor=colors.HexColor('#1e293b'),
)
cell_pass = ParagraphStyle(
    'CellPass',
    parent=cell_mono,
    fontName='Courier-Bold',
    fontSize=7.8,
    textColor=primary,
)
hdr_style = ParagraphStyle(
    'Hdr',
    parent=cell_style,
    fontName='Helvetica-Bold',
    fontSize=8.5,
    textColor=colors.white,
)
note_style = ParagraphStyle(
    'Note',
    parent=cell_style,
    fontSize=8.8,
    leading=12.5,
    textColor=navy,
)

def make_table(headers, rows, col_widths):
    data = [[Paragraph(h, hdr_style) for h in headers]]
    for row in rows:
        data.append(row)
    t = Table(data, colWidths=col_widths, repeatRows=1)
    t.setStyle(TableStyle([
        ('BACKGROUND', (0, 0), (-1, 0), navy),
        ('TEXTCOLOR', (0, 0), (-1, 0), colors.white),
        ('VALIGN', (0, 0), (-1, -1), 'MIDDLE'),
        ('ROWBACKGROUNDS', (0, 1), (-1, -1), [colors.white, soft_bg]),
        ('GRID', (0, 0), (-1, -1), 0.5, border_col),
        ('LEFTPADDING', (0, 0), (-1, -1), 6),
        ('RIGHTPADDING', (0, 0), (-1, -1), 6),
        ('TOPPADDING', (0, 0), (-1, -1), 5),
        ('BOTTOMPADDING', (0, 0), (-1, -1), 5),
    ]))
    return t

story = []
story.append(Paragraph('DAFTAR AKUN LOGIN SIAKAD KRS TERINTEGRASI', title_style))
story.append(Paragraph('S1 Teknik Informatika &middot; Universitas Trunojoyo Madura (SIAKAD + MBKM)', subtitle_style))

info_box = Table(
    [[Paragraph(
        '<b>Alamat Akses Lokal:</b> <font name="Courier">http://127.0.0.1:8000</font> &nbsp;|&nbsp; '
        '<b>Cara Login:</b> Dapat memasukkan <b>Email Resmi UTM</b> atau <b>NIM / NIP</b> beserta kata sandi.',
        note_style
    )]],
    colWidths=[186 * mm],
)
info_box.setStyle(TableStyle([
    ('BACKGROUND', (0, 0), (-1, -1), soft_bg),
    ('BOX', (0, 0), (-1, -1), 0.8, primary),
    ('LEFTPADDING', (0, 0), (-1, -1), 8),
    ('RIGHTPADDING', (0, 0), (-1, -1), 8),
    ('TOPPADDING', (0, 0), (-1, -1), 6),
    ('BOTTOMPADDING', (0, 0), (-1, -1), 6),
]))
story.append(info_box)
story.append(Spacer(1, 4))

# 1. Kaprodi
story.append(Paragraph('1. Kaprodi (Evaluasi Kuota, Validasi MBKM, Jadwal &amp; Kendali Masa KRS)', sec_style))
story.append(make_table(
    ['Peran', 'Nama Lengkap', 'Email Resmi UTM', 'NIP', 'Kata Sandi'],
    [
        [
            Paragraph('Kaprodi<br/>(Utama)', cell_bold),
            Paragraph('Fika Hastarita Rachman, S.T., M.Eng.', cell_style),
            Paragraph('kaprodi.informatika@trunojoyo.ac.id', cell_mono),
            Paragraph('197905142005012002', cell_mono),
            Paragraph('kaprodi2026', cell_pass),
        ],
        [
            Paragraph('Akun Sekunder<br/>(Portal Kaprodi)', cell_style),
            Paragraph('Administrator Akademik (BAAK)', cell_style),
            Paragraph('admin.informatika@trunojoyo.ac.id', cell_mono),
            Paragraph('198503122010121001', cell_mono),
            Paragraph('admin2026', cell_pass),
        ],
    ],
    [25 * mm, 42 * mm, 59 * mm, 35 * mm, 25 * mm],
))

# 2. Dosen Wali
story.append(Paragraph('2. Dosen Wali / Pembimbing Akademik (Perwalian, Persetujuan MBKM &amp; ACC KRS)', sec_style))
story.append(make_table(
    ['Peran', 'Nama Lengkap', 'Email Resmi UTM', 'NIP', 'Kata Sandi'],
    [
        [
            Paragraph('Dosen Wali<br/>(IF 7B)', cell_bold),
            Paragraph('Dr. RIKA YUNITARINI ST., MT.', cell_style),
            Paragraph('rika.yunitarini@trunojoyo.ac.id', cell_mono),
            Paragraph('198306072006042001', cell_mono),
            Paragraph('dosen2026', cell_pass),
        ],
    ],
    [25 * mm, 42 * mm, 59 * mm, 35 * mm, 25 * mm],
))

# 3. Mahasiswa
story.append(Paragraph('3. Mahasiswa (KRS Reguler, Waiting List, Jalur MBKM, Form Digital &amp; Cetak KRS)', sec_style))
students = [
    ('Ahmad Maulana Ishaq', '240411100157', '240411100157@student.trunojoyo.ac.id', 'utm2026', 'Jalur Reguler (draft awal)'),
    ('Muhammad Ali Murtadho', '240411100119', '240411100119@student.trunojoyo.ac.id', 'utm2026', 'Jalur Reguler (submitted, siap ACC Dosen Wali)'),
    ('Mochammad Zaenal Abidin', '240411100131', '240411100131@student.trunojoyo.ac.id', 'utm2026', 'Jalur Reguler (draft awal)'),
    ('Deo Candra Saputra', '240411100137', '240411100137@student.trunojoyo.ac.id', 'utm2026', 'Jalur MBKM (pending Dosen Wali -> Kaprodi)'),
    ('M. Fatihul Umam', '240411100209', '240411100209@student.trunojoyo.ac.id', 'utm2026', 'Belum lulus prasyarat IF24204 (uji validasi)'),
]
story.append(make_table(
    ['Nama Mahasiswa', 'NIM', 'Email Resmi UTM', 'Sandi', 'Keterangan Skenario Uji'],
    [
        [
            Paragraph(n, cell_bold),
            Paragraph(nim, cell_mono),
            Paragraph(em, cell_mono),
            Paragraph(pw, cell_pass),
            Paragraph(ket, cell_style),
        ]
        for n, nim, em, pw, ket in students
    ],
    [35 * mm, 25 * mm, 62 * mm, 19 * mm, 45 * mm],
))

story.append(Spacer(1, 10))
story.append(Paragraph(
    '<i>Catatan: Untuk mengembalikan seluruh data uji ke kondisi semula, gunakan menu <b>Reset Data</b> di sidebar atau jalankan perintah <font name="Courier">php artisan migrate:fresh --seed --force</font>.</i>',
    ParagraphStyle('Footer', parent=cell_style, fontSize=8, textColor=muted_col),
))

doc.build(story)
print('Generated:', out_path)
