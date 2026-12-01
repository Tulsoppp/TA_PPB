<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>KRS_{{ $user->identifier }}_{{ str_replace(' ', '_', $user->name) }}</title>
    <link href="https://fonts.gstatic.com" rel="preconnect">
    <link href="https://fonts.googleapis.com/css?family=Open+Sans:400,600,700|Nunito:600,700,800|Poppins:500,600" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=JetBrains+Mono:wght@400;700&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: "Open Sans", sans-serif;
            color: #444444;
            margin: 0;
            padding: 30px;
            background: #ffffff;
            font-size: 11px;
            -webkit-font-smoothing: antialiased;
        }
        .kop {
            text-align: center;
            border-bottom: 2px solid #012970;
            padding-bottom: 12px;
            margin-bottom: 20px;
        }
        .kop h2 {
            margin: 0;
            font-family: "Nunito", sans-serif;
            font-size: 16px;
            font-weight: 800;
            letter-spacing: -0.01em;
            text-transform: uppercase;
            color: #012970;
        }
        .kop h3 {
            margin: 2px 0;
            font-family: "Nunito", sans-serif;
            font-size: 13px;
            font-weight: 700;
            color: #4154f1;
        }
        .kop p {
            margin: 0;
            font-size: 10px;
            color: #777777;
        }
        .badge-title {
            display: inline-block;
            margin-top: 10px;
            padding: 5px 16px;
            font-family: "Nunito", sans-serif;
            font-weight: 800;
            font-size: 12px;
            border: 1px solid #012970;
            border-radius: 4px;
            background: #012970;
            color: #ffffff;
            letter-spacing: 1px;
            text-transform: uppercase;
        }
        .meta-table {
            width: 100%;
            margin-bottom: 20px;
            font-size: 11px;
        }
        .meta-table td {
            padding: 3px 6px;
            vertical-align: top;
        }
        .krs-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 25px;
            font-size: 11px;
        }
        .krs-table th, .krs-table td {
            border: 1px solid #ebeef4;
            padding: 7px 9px;
        }
        .krs-table th {
            background-color: #012970;
            color: #ffffff;
            border-color: #012970;
            font-weight: 700;
            text-align: left;
        }
        .signature-grid {
            display: grid;
            grid-template-columns: 1fr 1fr 1fr;
            text-align: center;
            font-size: 10px;
            margin-top: 30px;
            gap: 15px;
        }
        .stamp-box {
            height: 60px;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .stamp-verified {
            border: 2px solid #2eca6a;
            color: #198754;
            background: #e0f8e9;
            padding: 4px 8px;
            border-radius: 4px;
            font-weight: 800;
            font-size: 8px;
            text-transform: uppercase;
            transform: rotate(-3deg);
        }
        @media print {
            body { padding: 0; }
            .no-print { display: none !important; }
        }
    </style>
</head>
<body onload="window.print()">

    <div class="no-print" style="margin-bottom: 20px; padding: 12px 16px; background: #f6f9ff; border: 1px solid #ebeef4; border-radius: 5px; display: flex; justify-content: space-between; align-items: center; color: #012970;">
        <div><strong>Pratinjau Cetak Lembar KRS Resmi:</strong> Gunakan menu Cetak (Ctrl+P / Command+P) untuk menyimpan sebagai PDF.</div>
        <button onclick="window.print()" style="padding: 8px 16px; background: #4154f1; color: white; border: 1px solid #4154f1; border-radius: 4px; font-weight: 600; cursor: pointer;">Cetak Sekarang</button>
    </div>

    <!-- Kop Surat Resmi -->
    <div class="kop">
        <p style="text-transform: uppercase; letter-spacing: 1px;">KEMENTERIAN PENDIDIKAN TINGGI, SAINS, DAN TEKNOLOGI</p>
        <h2>UNIVERSITAS TRUNOJOYO MADURA</h2>
        <h3>FAKULTAS TEKNIK | PROGRAM STUDI S1 TEKNIK INFORMATIKA</h3>
        <p>Jl. Raya Telang PO BOX 2 Kamal, Bangkalan 69162, Madura, Jawa Timur | Telp. (031) 3011146</p>
        <div class="badge-title">KARTU RENCANA STUDI (KRS)</div>
    </div>

    <!-- Identitas Mahasiswa -->
    <table class="meta-table">
        <tr>
            <td style="width: 15%; color: #899bbd; font-weight: 600;">Nama Mahasiswa</td>
            <td style="width: 35%; color: #012970;">: <strong>{{ $user->name }}</strong></td>
            <td style="width: 15%; color: #899bbd; font-weight: 600;">Tahun Akademik</td>
            <td style="width: 35%; color: #012970;">: <strong>2026/2027 Ganjil</strong></td>
        </tr>
        <tr>
            <td style="color: #899bbd; font-weight: 600;">NIM</td>
            <td style="color: #012970;">: <strong>{{ $user->identifier }}</strong></td>
            <td style="color: #899bbd; font-weight: 600;">Semester / Kelas</td>
            <td style="color: #012970;">: <strong>{{ $user->semester ?? 5 }} / {{ $user->kelas ?? 'IF 7B' }}</strong></td>
        </tr>
        <tr>
            <td style="color: #899bbd; font-weight: 600;">Program Studi</td>
            <td style="color: #012970;">: <strong>S1 Teknik Informatika</strong></td>
            <td style="color: #899bbd; font-weight: 600;">Dosen Pembimbing</td>
            <td style="color: #012970;">: <strong>{{ optional($advisor)->name }}</strong></td>
        </tr>
        <tr>
            <td style="color: #899bbd; font-weight: 600;">Jalur KRS</td>
            <td style="color: #012970;">: <strong>{{ strtoupper($krs->path ?? 'REGULER') }}</strong></td>
            <td style="color: #899bbd; font-weight: 600;">Status Pengesahan</td>
            <td style="color: #012970;">: <strong>{{ strtoupper($krs->status) }} ({{ $krs->status === 'approved' ? 'VALID & SAH (ACC)' : 'BELUM DI-ACC' }})</strong></td>
        </tr>
    </table>

    <!-- Tabel Pengambilan Mata Kuliah -->
    <table class="krs-table">
        <thead>
            <tr>
                <th style="text-align: center; width: 5%;">No</th>
                <th style="width: 12%;">Kode MK</th>
                <th style="width: 35%;">Nama Mata Kuliah</th>
                <th style="text-align: center; width: 8%;">Kelas</th>
                <th style="text-align: center; width: 8%;">SKS</th>
                <th style="width: 32%;">Dosen Pengampu</th>
            </tr>
        </thead>
        <tbody>
            @foreach($krs->courses as $idx => $mk)
                <tr>
                    <td style="text-align: center;">{{ $idx + 1 }}</td>
                    <td style="font-family: 'JetBrains Mono', monospace; font-weight: bold; color: #4154f1;">{{ $mk->code }}</td>
                    <td style="color: #012970;"><strong>{{ $mk->name }}</strong></td>
                    <td style="text-align: center;">{{ $mk->kelas }}</td>
                    <td style="text-align: center; font-weight: bold;">{{ $mk->sks }}</td>
                    <td>{{ $mk->lecturer }}</td>
                </tr>
            @endforeach
        </tbody>
        <tfoot>
            <tr style="background: #f6f6fe; font-weight: bold;">
                <td colspan="4" style="text-align: right; color: #012970;">TOTAL SKS DIAMBIL:</td>
                <td style="text-align: center; font-size: 12px; color: #4154f1;">{{ $krs->courses->sum('sks') }} SKS</td>
                <td style="font-size: 10px; color: #777777;">Maksimal Hak Beban: {{ $user->max_sks }} SKS</td>
            </tr>
        </tfoot>
    </table>

    <!-- Tanda Tangan 3 Kolom Resmi -->
    <div class="signature-grid">
        <div>
            <div>Bangkalan, {{ date('d F Y') }}</div>
            <div style="font-weight: bold; margin-top: 4px; color: #012970;">Mahasiswa Pemohon,</div>
            <div class="stamp-box">
                <span style="font-style: italic; color: #899bbd;">[Tanda Tangan Digital]</span>
            </div>
            <div style="font-weight: 800; text-decoration: underline; color: #012970;">{{ $user->name }}</div>
            <div style="font-family: 'JetBrains Mono', monospace; color: #899bbd;">NIM. {{ $user->identifier }}</div>
        </div>

        <div>
            <div>Menyetujui,</div>
            <div style="font-weight: bold; margin-top: 4px; color: #012970;">Dosen Pembimbing Akademik (Wali)</div>
            <div class="stamp-box">
                @if($krs->status === 'approved')
                    <div class="stamp-verified">
                        TERVERIFIKASI &amp; DISAHKAN (ACC)<br>
                        UNIVERSITAS TRUNOJOYO MADURA<br>
                        {{ optional($krs->validated_at)->format('Y-m-d H:i') }} WIB
                    </div>
                @else
                    <span style="color: #ff771d; font-style: italic;">[Belum Di-ACC Dosen Wali]</span>
                @endif
            </div>
            <div style="font-weight: 800; text-decoration: underline; color: #012970;">{{ optional($advisor)->name }}</div>
            <div style="font-family: 'JetBrains Mono', monospace; color: #899bbd;">NIP. {{ optional($advisor)->identifier }}</div>
        </div>

        <div>
            <div>Mengetahui,</div>
            <div style="font-weight: bold; margin-top: 4px; color: #012970;">Koordinator Program Studi S1 TI</div>
            <div class="stamp-box">
                <div class="stamp-verified" style="border-color: #4154f1; color: #4154f1; background: #f6f6fe;">
                    TERDAFTAR RESMI<br>
                    SIAKAD UTM TEKNIK INFORMATIKA<br>
                    SEMESTER GASAL 2026/2027
                </div>
            </div>
            <div style="font-weight: 800; text-decoration: underline; color: #012970;">Dr. Arik Kurniawati, S.Kom., M.T.</div>
            <div style="font-family: 'JetBrains Mono', monospace; color: #899bbd;">NIP. 197905142005012002</div>
        </div>
    </div>

</body>
</html>
