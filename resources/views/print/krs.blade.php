@php
    $semNum = $semester ?? ($user->semester ?? 5);
    $metaYear = $selectedData['academic_year'] ?? '2026/2027 Ganjil';
    $metaPath = $selectedData['path'] ?? strtoupper($krs->path ?? 'REGULER');
    $metaStatus = $selectedData['status'] ?? $krs->status;
    $metaValidatedAt = $selectedData['validated_at'] ?? optional($krs->validated_at)->format('Y-m-d H:i');
    $printCourses = isset($selectedData['courses']) ? collect($selectedData['courses']) : $krs->courses;
    $printTotalSks = $selectedData['total_sks'] ?? $printCourses->sum('sks');
@endphp
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>KRS_Sem{{ $semNum }}_{{ $user->identifier }}_{{ str_replace(' ', '_', $user->name) }}</title>
    <link href="https://fonts.gstatic.com" rel="preconnect">
    <link href="https://fonts.googleapis.com/css?family=Open+Sans:400,600,700|Nunito:600,700,800|Poppins:500,600" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=JetBrains+Mono:wght@400;700&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: "Open Sans", sans-serif;
            color: #000000;
            margin: 0;
            padding: 30px;
            background: #ffffff;
            font-size: 11px;
            -webkit-font-smoothing: antialiased;
            -webkit-print-color-adjust: exact;
            print-color-adjust: exact;
        }
        .kop {
            text-align: center;
            border-bottom: 2px solid #000000;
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
            color: #000000;
        }
        .kop h3 {
            margin: 2px 0;
            font-family: "Nunito", sans-serif;
            font-size: 13px;
            font-weight: 700;
            color: #012970;
        }
        .kop p {
            margin: 0;
            font-size: 10px;
            color: #000000;
        }
        .badge-title {
            display: inline-block;
            margin-top: 10px;
            padding: 5px 16px;
            font-family: "Nunito", sans-serif;
            font-weight: 800;
            font-size: 12px;
            border: 2px solid #000000;
            border-radius: 4px;
            background: #f1f5f9;
            color: #000000;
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
            color: #000000;
        }
        .meta-label {
            width: 16%;
            color: #000000;
            font-weight: 700;
        }
        .krs-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 25px;
            font-size: 11px;
        }
        .krs-table th, .krs-table td {
            border: 1px solid #000000;
            padding: 7px 9px;
            color: #000000;
        }
        .krs-table th {
            background-color: #e2e8f0;
            color: #000000;
            border-color: #000000;
            font-weight: 800;
            text-align: left;
        }
        .signature-grid {
            display: grid;
            grid-template-columns: 1fr 1fr 1fr;
            text-align: center;
            font-size: 10px;
            margin-top: 30px;
            gap: 15px;
            color: #000000;
        }
        .stamp-box {
            height: 60px;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .stamp-verified {
            border: 2px solid #15803d;
            color: #14532d;
            background: #dcfce7;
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

    <div class="no-print" style="margin-bottom: 20px; padding: 12px 16px; background: #f1f5f9; border: 1px solid #cbd5e1; border-radius: 5px; display: flex; justify-content: space-between; align-items: center; color: #0f172a;">
        <div><strong>Pratinjau Cetak Lembar KRS Resmi (Semester {{ $semNum }}):</strong> Gunakan menu Cetak (Ctrl+P / Command+P) untuk menyimpan sebagai PDF.</div>
        <button onclick="window.print()" style="padding: 8px 16px; background: #1d4ed8; color: white; border: 1px solid #1d4ed8; border-radius: 4px; font-weight: 700; cursor: pointer;">Cetak Sekarang (PDF)</button>
    </div>

    <!-- Kop Surat Resmi -->
    <div class="kop">
        <p style="text-transform: uppercase; letter-spacing: 1px; font-weight: 700; color: #334155;">KEMENTERIAN PENDIDIKAN TINGGI, SAINS, DAN TEKNOLOGI</p>
        <h2>UNIVERSITAS TRUNOJOYO MADURA</h2>
        <h3>FAKULTAS TEKNIK | PROGRAM STUDI S1 TEKNIK INFORMATIKA</h3>
        <p>Jl. Raya Telang PO BOX 2 Kamal, Bangkalan 69162, Madura, Jawa Timur | Telp. (031) 3011146</p>
        <div class="badge-title">KARTU RENCANA STUDI (KRS)</div>
    </div>

    <!-- Identitas Mahasiswa -->
    <table class="meta-table">
        <tr>
            <td class="meta-label">Nama Mahasiswa</td>
            <td style="width: 34%;">: <strong>{{ $user->name }}</strong></td>
            <td class="meta-label">Tahun Akademik</td>
            <td style="width: 34%;">: <strong>{{ $metaYear }}</strong></td>
        </tr>
        <tr>
            <td class="meta-label">NIM</td>
            <td>: <strong>{{ $user->identifier }}</strong></td>
            <td class="meta-label">Semester / Kelas</td>
            <td>: <strong>Semester {{ $semNum }} / {{ $user->kelas ?? 'IF 7B' }}</strong></td>
        </tr>
        <tr>
            <td class="meta-label">Program Studi</td>
            <td>: <strong>S1 Teknik Informatika</strong></td>
            <td class="meta-label">Dosen Pembimbing</td>
            <td>: <strong>{{ optional($advisor)->name }}</strong></td>
        </tr>
        <tr>
            <td class="meta-label">Jalur KRS</td>
            <td>: <strong>{{ $metaPath }}</strong></td>
            <td class="meta-label">Status Pengesahan</td>
            <td>: <strong>{{ strtoupper($metaStatus) }} ({{ $metaStatus === 'approved' ? 'VALID & SAH (ACC)' : 'BELUM DI-ACC' }})</strong></td>
        </tr>
    </table>

    <!-- Tabel Pengambilan Mata Kuliah -->
    <table class="krs-table">
        <thead>
            <tr>
                <th style="text-align: center; width: 5%;">No</th>
                <th style="width: 12%;">Kode MK</th>
                <th style="width: 35%;">Nama Mata Kuliah</th>
                <th style="text-align: center; width: 9%;">Kelas</th>
                <th style="text-align: center; width: 7%;">SKS</th>
                <th style="width: 32%;">Dosen Pengampu</th>
            </tr>
        </thead>
        <tbody>
            @forelse($printCourses as $idx => $mk)
                @php $mkArr = is_array($mk) ? $mk : $mk->toArray(); @endphp
                <tr>
                    <td style="text-align: center;">{{ $idx + 1 }}</td>
                    <td style="font-family: 'JetBrains Mono', monospace; font-weight: bold; color: #1e3a8a;">{{ $mkArr['code'] }}</td>
                    <td style="color: #0f172a;"><strong>{{ $mkArr['name'] }}</strong></td>
                    <td style="text-align: center; font-weight: 700;">{{ $mkArr['kelas'] }}</td>
                    <td style="text-align: center; font-weight: bold;">{{ $mkArr['sks'] }}</td>
                    <td>{{ $mkArr['lecturer'] }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" style="text-align: center; color: #475569; padding: 16px;">Belum ada mata kuliah pada semester ini.</td>
                </tr>
            @endforelse
        </tbody>
        <tfoot>
            <tr style="background: #f1f5f9; font-weight: bold;">
                <td colspan="4" style="text-align: right; color: #000000;">TOTAL SKS DIAMBIL:</td>
                <td style="text-align: center; font-size: 12px; color: #000000;">{{ $printTotalSks }} SKS</td>
                <td style="font-size: 10px; color: #000000;">Maksimal Hak Beban: {{ $user->max_sks }} SKS</td>
            </tr>
        </tfoot>
    </table>

    <!-- Tanda Tangan 3 Kolom Resmi -->
    <div class="signature-grid">
        <div>
            <div>Bangkalan, {{ date('d F Y') }}</div>
            <div style="font-weight: bold; margin-top: 4px; color: #000000;">Mahasiswa Pemohon,</div>
            <div class="stamp-box">
                <span style="font-style: italic; color: #000000;">[Tanda Tangan Digital]</span>
            </div>
            <div style="font-weight: 800; text-decoration: underline; color: #000000;">{{ $user->name }}</div>
            <div style="font-family: 'JetBrains Mono', monospace; color: #000000;">NIM. {{ $user->identifier }}</div>
        </div>

        <div>
            <div>Menyetujui,</div>
            <div style="font-weight: bold; margin-top: 4px; color: #000000;">Dosen Pembimbing Akademik (Wali)</div>
            <div class="stamp-box">
                @if($metaStatus === 'approved')
                    <div class="stamp-verified">
                        TERVERIFIKASI &amp; DISAHKAN (ACC)<br>
                        UNIVERSITAS TRUNOJOYO MADURA<br>
                        {{ $metaValidatedAt }} WIB
                    </div>
                @else
                    <span style="color: #000000; font-style: italic; font-weight: 700;">[Belum Di-ACC Dosen Wali]</span>
                @endif
            </div>
            <div style="font-weight: 800; text-decoration: underline; color: #000000;">{{ optional($advisor)->name }}</div>
            <div style="font-family: 'JetBrains Mono', monospace; color: #000000;">NIP. {{ optional($advisor)->identifier }}</div>
        </div>

        <div>
            <div>Mengetahui,</div>
            <div style="font-weight: bold; margin-top: 4px; color: #000000;">Koordinator Program Studi S1 TI</div>
            <div class="stamp-box">
                <div class="stamp-verified" style="border-color: #000000; color: #000000; background: #eff6ff;">
                    TERDAFTAR RESMI<br>
                    SIAKAD UTM TEKNIK INFORMATIKA<br>
                    {{ strtoupper($metaYear) }}
                </div>
            </div>
            <div style="font-weight: 800; text-decoration: underline; color: #000000;">Fika Hastarita Rachman, S.T., M.Eng.</div>
            <div style="font-family: 'JetBrains Mono', monospace; color: #000000;">NIP. 197905142005012002</div>
        </div>
    </div>

</body>
</html>
