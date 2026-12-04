<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Formulir Progress Bimbingan Akademik | {{ $user->name }} ({{ $user->identifier }})</title>

    <link href="https://fonts.gstatic.com" rel="preconnect">
    <link href="https://fonts.googleapis.com/css?family=Open+Sans:400,600,700|Nunito:600,700,800|Poppins:500,600" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=JetBrains+Mono:wght@400;600;700&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        body {
            font-family: "Open Sans", sans-serif;
            background: #f6f9ff;
            color: #444444;
        }
        @media print {
            body {
                background: #ffffff !important;
                padding: 0 !important;
            }
            .no-print {
                display: none !important;
            }
            .sheet {
                box-shadow: none !important;
                border: none !important;
                border-radius: 0 !important;
                width: 100% !important;
                margin: 0 !important;
                padding: 0 !important;
            }
        }
    </style>
</head>
<body class="p-4 sm:p-8 flex flex-col items-center justify-center antialiased">

    <!-- Top Action Bar -->
    <div class="no-print w-full max-w-4xl mb-4 flex items-center justify-between nice-card p-4">
        <div class="flex items-center gap-2.5 text-[13px]">
            <div class="w-8 h-8 rounded-full bg-[#f6f6fe] text-[#4154f1] flex items-center justify-center">
                <x-icon name="document-text" class="w-4 h-4" />
            </div>
            <span class="font-bold text-[#012970]">Formulir Progress Bimbingan Akademik (Hard File Resmi)</span>
        </div>
        <div class="flex items-center gap-2">
            <button onclick="window.print()" class="px-4 py-2 btn-nice-primary text-xs flex items-center gap-1.5">
                <x-icon name="printer" class="w-4 h-4" />
                <span>Cetak / Simpan PDF (Ctrl+P)</span>
            </button>
            <button onclick="window.close()" class="px-3.5 py-2 btn-nice-outline text-xs">
                Tutup
            </button>
        </div>
    </div>

    <!-- Official Sheet -->
    <div class="sheet w-full max-w-4xl nice-card p-8 sm:p-12 space-y-6">

        <!-- Header Kop Surat UTM -->
        <div class="border-b-2 border-black pb-4 text-center space-y-1 text-black">
            <div class="text-xs uppercase font-bold tracking-widest text-black">Kementerian Pendidikan Tinggi, Sains, dan Teknologi</div>
            <div class="text-xl font-bold tracking-tight text-black font-['Nunito',sans-serif]">UNIVERSITAS TRUNOJOYO MADURA</div>
            <div class="text-sm font-bold text-[#012970]">FAKULTAS TEKNIK | PROGRAM STUDI S1 TEKNIK INFORMATIKA</div>
            <div class="text-[11px] text-black">Jl. Raya Telang PO BOX 2 Kamal, Bangkalan - Madura | Laman: trunojoyo.ac.id</div>
            <div class="pt-3">
                <span class="inline-block px-4 py-1.5 rounded-[4px] bg-[#f1f5f9] border-2 border-black text-black font-extrabold text-xs uppercase tracking-wider">
                    FORMULIR EVALUASI &amp; PROGRESS BIMBINGAN PERWALIAN AKADEMIK
                </span>
            </div>
        </div>

        <!-- Student Details -->
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-xs text-black bg-[#f8fafc] p-4 rounded-[5px] border border-black">
            <div class="space-y-1.5">
                <div class="flex"><span class="w-36 text-black font-bold">Nama Mahasiswa</span><span class="font-bold">: {{ $user->name }}</span></div>
                <div class="flex"><span class="w-36 text-black font-bold">Nomor Induk (NIM)</span><span class="font-mono font-bold">: {{ $user->identifier }}</span></div>
                <div class="flex"><span class="w-36 text-black font-bold">Kelas / Semester</span><span>: {{ $user->kelas ?? 'IF 7B' }} / Semester 5</span></div>
                <div class="flex"><span class="w-36 text-black font-bold">Program Studi</span><span>: S1 Teknik Informatika</span></div>
            </div>
            <div class="space-y-1.5">
                <div class="flex"><span class="w-36 text-black font-bold">IPK Kumulatif</span><span class="font-mono font-bold">: {{ number_format($user->ipk, 2) }}</span></div>
                <div class="flex"><span class="w-36 text-black font-bold">Total SKS Ditempuh</span><span class="font-mono font-bold">: {{ $progress->sks_completed ?? 88 }} SKS</span></div>
                <div class="flex"><span class="w-36 text-black font-bold">Dosen Pembimbing</span><span class="font-bold">: {{ optional($user->advisor)->name }}</span></div>
                <div class="flex"><span class="w-36 text-black font-bold">Metode Perwalian</span><span class="font-bold uppercase text-black">: {{ $effectiveMethod ?? $progress->method ?? 'Offline' }}</span></div>
                @if($progress->advisingSchedule)
                    <div class="flex"><span class="w-36 text-black font-bold">Sesi Perwalian</span><span>: {{ $progress->advisingSchedule->formattedDate() }} ({{ $progress->advisingSchedule->time_range }})</span></div>
                @endif
            </div>
        </div>

        <!-- Bagian 1: Rencana Studi Semester Berjalan -->
        <div class="space-y-2 text-xs">
            <h4 class="font-bold text-sm text-[#012970] border-b border-[#ebeef4] pb-1">1. Rencana Pengambilan Beban Studi (SKS) Semester Gasal 2026/2027</h4>
            <div class="p-3.5 rounded-[4px] border border-[#ebeef4] bg-white leading-relaxed">
                <p class="m-0"><strong>Fokus Bidang &amp; Capaian:</strong> {{ $progress->study_plan_notes ?? 'Mengambil 18 SKS semester 5 dan mulai menyusun topik tugas akhir bidang Artificial Intelligence & Enterprise Architecture.' }}</p>
            </div>
        </div>

        <!-- Bagian 2: Evaluasi & Kendala Studi -->
        <div class="space-y-2 text-xs">
            <h4 class="font-bold text-sm text-[#012970] border-b border-[#ebeef4] pb-1">2. Kendala Akademik / Catatan Evaluasi Perkuliahan</h4>
            <div class="p-3.5 rounded-[4px] border border-[#ebeef4] bg-white leading-relaxed">
                <p class="m-0">{{ $progress->obstacles_encountered ?? 'Tidak ada kendala akademik yang signifikan pada semester sebelumnya.' }}</p>
            </div>
        </div>

        <!-- Bagian 3: Ringkasan Mata Kuliah Diajukan dalam KRS -->
        @if($krs && $krs->courses->count() > 0)
            <div class="space-y-2 text-xs">
                <h4 class="font-bold text-sm text-[#012970] border-b border-[#ebeef4] pb-1">3. Daftar Mata Kuliah yang Diajukan pada KRS (Total: {{ $krs->courses->sum('sks') }} SKS)</h4>
                <table class="w-full text-xs text-left border-collapse border border-black text-black">
                    <thead>
                        <tr class="bg-[#e2e8f0] text-black font-bold">
                            <th class="p-2 border border-black text-center w-8">No</th>
                            <th class="p-2 border border-black">Kode</th>
                            <th class="p-2 border border-black">Nama Mata Kuliah</th>
                            <th class="p-2 border border-black text-center">SKS</th>
                            <th class="p-2 border border-black">Jadwal &amp; Ruang</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($krs->courses as $idx => $c)
                            <tr>
                                <td class="p-2 border border-black text-center font-mono">{{ $idx + 1 }}</td>
                                <td class="p-2 border border-black font-mono font-bold text-black">{{ $c->code }}</td>
                                <td class="p-2 border border-black font-bold text-black">{{ $c->name }}</td>
                                <td class="p-2 border border-black text-center font-mono">{{ $c->sks }}</td>
                                <td class="p-2 border border-black text-black">{{ $c->schedule }} ({{ $c->room }})</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif

        <!-- Bagian 4: Catatan & Feedback Pembimbing Akademik -->
        <div class="space-y-2 text-xs">
            <h4 class="font-bold text-sm text-[#012970] border-b border-[#ebeef4] pb-1">4. Lembar Verifikasi &amp; Catatan Dosen Wali</h4>
            <div class="p-3.5 rounded-[4px] border border-[#ebeef4] bg-white min-h-[70px] leading-relaxed">
                <p class="italic text-[#444444] m-0">{{ $progress->advisor_feedback ?? 'Dokumen progress bimbingan akademik lengkap dan telah diverifikasi dalam sesi perwalian tatap muka / daring.' }}</p>
            </div>
        </div>

        <!-- Tanda Tangan Pengesahan -->
        <div class="grid grid-cols-2 gap-8 pt-6 text-xs text-center text-black">
            <div class="space-y-16">
                <div class="text-black font-semibold">Mahasiswa Pemohon,</div>
                <div>
                    <div class="font-bold underline text-black">{{ $user->name }}</div>
                    <div class="text-[11px] font-mono font-semibold text-black">NIM. {{ $user->identifier }}</div>
                </div>
            </div>

            <div class="space-y-16">
                <div>
                    <div class="text-black">Bangkalan, {{ date('d F Y') }}</div>
                    <div class="text-black font-semibold">Dosen Pembimbing Akademik (Wali),</div>
                </div>
                <div>
                    <div class="font-bold underline text-black">{{ optional($user->advisor)->name }}</div>
                    <div class="text-[11px] font-mono font-semibold text-black">NIP. {{ optional($user->advisor)->identifier }}</div>
                </div>
            </div>
        </div>

    </div>

</body>
</html>
