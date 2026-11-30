<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Formulir Progress Bimbingan Akademik | {{ $user->name }} ({{ $user->identifier }})</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=JetBrains+Mono:wght@400;600&family=SN+Pro:wght@600;700;800;900&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        body {
            font-family: 'Inter', system-ui, -apple-system, sans-serif;
            background: #FFFFFF;
            background-image: radial-gradient(ellipse 90% 42% at 50% -10%, rgba(104, 104, 247, 0.08), transparent 70%);
            color: #151531;
        }
        @media print {
            body {
                background: white !important;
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
<body class="p-4 sm:p-8 flex flex-col items-center justify-center text-[#151531] antialiased">

    <!-- Top Action Bar -->
    <div class="no-print w-full max-w-4xl mb-4 flex items-center justify-between surface-card p-4 rounded-2xl">
        <div class="flex items-center gap-2.5 text-xs">
            <div class="w-8 h-8 rounded-lg bg-[#F0F0FE] text-[#6868F7] flex items-center justify-center">
                <x-icon name="document-text" class="w-4 h-4" />
            </div>
            <span class="font-extrabold text-[#151531]">Formulir Progress Bimbingan Akademik (Hard File Resmi)</span>
        </div>
        <div class="flex items-center gap-2">
            <button onclick="window.print()" class="min-h-[40px] px-4 py-2 rounded-xl btn-primary-june font-bold text-xs flex items-center gap-1.5">
                <x-icon name="printer" class="w-4 h-4" />
                <span>Cetak / Simpan PDF (Ctrl+P)</span>
            </button>
            <button onclick="window.close()" class="min-h-[40px] px-3.5 py-2 rounded-xl border border-[#EAECEF] text-[#495057] hover:bg-[#F7F7F8] font-bold text-xs transition">
                Tutup
            </button>
        </div>
    </div>

    <!-- Official Sheet -->
    <div class="sheet w-full max-w-4xl surface-card june-hero-glow rounded-3xl p-8 sm:p-12 space-y-6">
        
        <!-- Header Kop Surat UTM -->
        <div class="border-b-2 border-[#151531] pb-4 text-center space-y-1">
            <div class="text-xs uppercase font-bold tracking-widest text-[#5F5F5F]">Kementerian Pendidikan Tinggi, Sains, dan Teknologi</div>
            <div class="font-display text-xl font-black tracking-tight text-[#151531]">UNIVERSITAS TRUNOJOYO MADURA</div>
            <div class="font-display text-sm font-extrabold text-[#5353C6]">FAKULTAS TEKNIK | PROGRAM STUDI S1 TEKNIK INFORMATIKA</div>
            <div class="text-[11px] text-[#5F5F5F]">Jl. Raya Telang PO BOX 2 Kamal, Bangkalan - Madura | Laman: trunojoyo.ac.id</div>
            <div class="pt-3">
                <span class="inline-block px-4 py-1.5 rounded-lg bg-[#151531] text-white font-black text-xs uppercase tracking-wider border border-[#2A2A63]">
                    FORMULIR EVALUASI &amp; PROGRESS BIMBINGAN PERWALIAN AKADEMIK
                </span>
            </div>
        </div>

        <!-- Student Details -->
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-xs text-[#151531] bg-[#F7F7F8] p-4 rounded-2xl border border-[#EAECEF]">
            <div class="space-y-1.5">
                <div class="flex"><span class="w-36 text-[#5F5F5F]">Nama Mahasiswa</span><span class="font-bold">: {{ $user->name }}</span></div>
                <div class="flex"><span class="w-36 text-[#5F5F5F]">Nomor Induk (NIM)</span><span class="font-mono font-bold">: {{ $user->identifier }}</span></div>
                <div class="flex"><span class="w-36 text-[#5F5F5F]">Kelas / Semester</span><span>: {{ $user->kelas ?? 'IF 7B' }} / Semester 5</span></div>
                <div class="flex"><span class="w-36 text-[#5F5F5F]">Program Studi</span><span>: S1 Teknik Informatika</span></div>
            </div>
            <div class="space-y-1.5">
                <div class="flex"><span class="w-36 text-[#5F5F5F]">IPK Kumulatif</span><span class="font-mono font-bold">: {{ number_format($user->ipk, 2) }}</span></div>
                <div class="flex"><span class="w-36 text-[#5F5F5F]">Total SKS Ditempuh</span><span class="font-mono font-bold">: {{ $progress->sks_completed ?? 88 }} SKS</span></div>
                <div class="flex"><span class="w-36 text-[#5F5F5F]">Dosen Pembimbing</span><span class="font-bold">: {{ optional($user->advisor)->name }}</span></div>
                <div class="flex"><span class="w-36 text-[#5F5F5F]">Metode Perwalian</span><span class="font-bold uppercase text-[#5353C6]">: {{ $progress->method ?? 'Offline' }}</span></div>
            </div>
        </div>

        <!-- Bagian 1: Rencana Studi Semester Berjalan -->
        <div class="space-y-2 text-xs">
            <h4 class="font-extrabold text-sm text-[#151531] border-b border-[#EAECEF] pb-1">1. Rencana Pengambilan Beban Studi (SKS) Semester Gasal 2026/2027</h4>
            <div class="p-3.5 rounded-xl border border-[#EAECEF] bg-white leading-relaxed">
                <p><strong>Fokus Bidang &amp; Capaian:</strong> {{ $progress->study_plan_notes ?? 'Mengambil 18 SKS semester 5 dan mulai menyusun topik tugas akhir bidang Artificial Intelligence & Enterprise Architecture.' }}</p>
            </div>
        </div>

        <!-- Bagian 2: Evaluasi & Kendala Studi -->
        <div class="space-y-2 text-xs">
            <h4 class="font-extrabold text-sm text-[#151531] border-b border-[#EAECEF] pb-1">2. Kendala Akademik / Catatan Evaluasi Perkuliahan</h4>
            <div class="p-3.5 rounded-xl border border-[#EAECEF] bg-white leading-relaxed">
                <p>{{ $progress->obstacles_encountered ?? 'Tidak ada kendala akademik yang signifikan pada semester sebelumnya.' }}</p>
            </div>
        </div>

        <!-- Bagian 3: Ringkasan Mata Kuliah Diajukan dalam KRS -->
        @if($krs && $krs->courses->count() > 0)
            <div class="space-y-2 text-xs">
                <h4 class="font-extrabold text-sm text-[#151531] border-b border-[#EAECEF] pb-1">3. Daftar Mata Kuliah yang Diajukan pada KRS (Total: {{ $krs->courses->sum('sks') }} SKS)</h4>
                <table class="w-full text-xs text-left border-collapse border border-[#EAECEF]">
                    <thead>
                        <tr class="bg-[#151531] text-white font-bold">
                            <th class="p-2 border border-[#2A2A63] text-center w-8">No</th>
                            <th class="p-2 border border-[#2A2A63]">Kode</th>
                            <th class="p-2 border border-[#2A2A63]">Nama Mata Kuliah</th>
                            <th class="p-2 border border-[#2A2A63] text-center">SKS</th>
                            <th class="p-2 border border-[#2A2A63]">Jadwal &amp; Ruang</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($krs->courses as $idx => $c)
                            <tr>
                                <td class="p-2 border border-[#EAECEF] text-center font-mono">{{ $idx + 1 }}</td>
                                <td class="p-2 border border-[#EAECEF] font-mono font-bold text-[#6868F7]">{{ $c->code }}</td>
                                <td class="p-2 border border-[#EAECEF] font-bold text-[#151531]">{{ $c->name }}</td>
                                <td class="p-2 border border-[#EAECEF] text-center font-mono">{{ $c->sks }}</td>
                                <td class="p-2 border border-[#EAECEF] text-[#5F5F5F]">{{ $c->schedule }} ({{ $c->room }})</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif

        <!-- Bagian 4: Catatan & Feedback Pembimbing Akademik -->
        <div class="space-y-2 text-xs">
            <h4 class="font-extrabold text-sm text-[#151531] border-b border-[#EAECEF] pb-1">4. Lembar Verifikasi &amp; Catatan Dosen Wali</h4>
            <div class="p-3.5 rounded-xl border border-[#EAECEF] bg-white min-h-[70px] leading-relaxed">
                <p class="italic text-[#495057]">{{ $progress->advisor_feedback ?? 'Dokumen progress bimbingan akademik lengkap dan telah diverifikasi dalam sesi perwalian tatap muka / daring.' }}</p>
            </div>
        </div>

        <!-- Tanda Tangan Pengesahan -->
        <div class="grid grid-cols-2 gap-8 pt-6 text-xs text-center">
            <div class="space-y-16">
                <div class="text-[#5F5F5F]">Mahasiswa Pemohon,</div>
                <div>
                    <div class="font-bold underline text-[#151531]">{{ $user->name }}</div>
                    <div class="text-[11px] font-mono text-[#5F5F5F]">NIM. {{ $user->identifier }}</div>
                </div>
            </div>

            <div class="space-y-16">
                <div>
                    <div class="text-[#5F5F5F]">Bangkalan, {{ date('d F Y') }}</div>
                    <div class="text-[#5F5F5F]">Dosen Pembimbing Akademik (Wali),</div>
                </div>
                <div>
                    <div class="font-bold underline text-[#151531]">{{ optional($user->advisor)->name }}</div>
                    <div class="text-[11px] font-mono text-[#5F5F5F]">NIP. {{ optional($user->advisor)->identifier }}</div>
                </div>
            </div>
        </div>

    </div>

</body>
</html>
