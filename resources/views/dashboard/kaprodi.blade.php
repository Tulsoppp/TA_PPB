@extends('layouts.app', ['title' => 'Portal Kaprodi — SIAKAD KRS UTM'])

@section('content')
<div class="space-y-8 animate-view">

    <!-- HERO LUXURY ICE BANNER -->
    <div class="hero-ice-gradient rounded-3xl p-6 sm:p-8 text-white shadow-ice relative overflow-hidden">
        <div class="relative z-10 flex flex-col md:flex-row md:items-center justify-between gap-6">
            <div class="space-y-2">
                <div class="inline-flex items-center gap-2 px-3.5 py-1 rounded-full bg-white/15 backdrop-blur-md text-[#ABD2FA] text-xs font-bold border border-white/20">
                    <i data-lucide="award" class="w-3.5 h-3.5"></i>
                    <span>Koordinator Program Studi S1 Teknik Informatika</span>
                </div>
                <h1 class="text-2xl sm:text-3xl font-extrabold tracking-tight text-white">
                    {{ $user->name }}
                </h1>
                <p class="text-xs sm:text-sm text-[#ABD2FA]/90">
                    NIP. {{ $user->identifier }} • Manajemen Kuota, Masa KRS, Distribusi Ruang & Validasi MBKM
                </p>
                <div class="flex flex-wrap gap-2 pt-1 text-xs">
                    <span class="px-2.5 py-1 rounded-xl {{ $isKrsOpen ? 'bg-emerald-500/20 text-emerald-200 border border-emerald-400/30' : 'bg-amber-500/20 text-amber-200 border border-amber-400/30' }}">
                        Masa Pengisian KRS: <strong>{{ $isKrsOpen ? 'DIBUKA' : 'DITUTUP' }}</strong>
                    </span>
                    <span class="px-2.5 py-1 rounded-xl bg-amber-400/20 text-amber-200 border border-amber-300/30">
                        Antrean Kuota: <strong>{{ $stats['pending_quota_requests'] }}</strong>
                    </span>
                    <span class="px-2.5 py-1 rounded-xl bg-[#ABD2FA]/20 text-[#ABD2FA] border border-[#ABD2FA]/30">
                        Total Kelas: <strong>{{ $stats['total_courses'] }}</strong>
                    </span>
                </div>
            </div>
            <div class="flex flex-wrap items-center gap-3">
                <button type="button" onclick="switchKaprodiTab('quota')" class="btn-ice-primary px-5 py-3 rounded-2xl text-white font-extrabold text-xs shadow-ice transition flex items-center gap-2">
                    <i data-lucide="trending-up" class="w-4 h-4"></i>
                    <span>Evaluasi Permintaan Kuota Penuh</span>
                </button>
            </div>
        </div>
    </div>

    <!-- 1. TOP STAT CARDS (Glassmorphism) -->
    <div class="grid grid-cols-1 md:grid-cols-4 gap-5">
        
        <!-- Card 1: Masa KRS Switcher Card -->
        <div class="glass-card rounded-3xl p-5 shadow-card-light dark:shadow-card-dark hover:shadow-ice-sm transition space-y-4">
            <div class="flex items-center justify-between">
                <div class="flex items-center gap-2 font-bold text-[#091540] dark:text-white text-sm">
                    <div class="w-8 h-8 rounded-xl bg-gradient-to-br from-[#1E3F96] to-[#7692FF] flex items-center justify-center text-white">
                        <i data-lucide="key" class="w-4 h-4 text-[#ABD2FA]"></i>
                    </div>
                    <span>Masa Pengisian KRS</span>
                </div>
                <i data-lucide="chevron-right" class="w-4 h-4 text-slate-400"></i>
            </div>

            <div>
                <div class="text-[11px] font-semibold text-slate-600 dark:text-slate-400 dark:text-slate-400">Otoritas Buka/Tutup Kaprodi</div>
                <div class="mt-1 flex items-center justify-between">
                    <span class="text-lg font-black {{ $isKrsOpen ? 'text-emerald-500 dark:text-emerald-400' : 'text-amber-500 dark:text-amber-400' }}">
                        {{ $isKrsOpen ? 'RESMI DIBUKA' : 'DITUTUP' }}
                    </span>
                    <button 
                        type="button" 
                        onclick="toggleMasaKrs()"
                        class="px-3 py-1 rounded-xl text-xs font-bold transition {{ $isKrsOpen ? 'bg-amber-100 dark:bg-amber-900/60 text-amber-900 dark:text-amber-200 hover:bg-amber-200' : 'bg-emerald-100 dark:bg-emerald-900/60 text-emerald-900 dark:text-emerald-200 hover:bg-emerald-200' }}"
                    >
                        {{ $isKrsOpen ? 'Tutup Masa KRS' : 'Buka Masa KRS' }}
                    </button>
                </div>
            </div>

            <div class="pt-2 border-t border-[#ABD2FA]/30 dark:border-[#ABD2FA]/15 text-xs text-slate-600 dark:text-slate-400 dark:text-slate-400">
                <span>Semester Gasal 2026/2027 • Tervalidasi Sistem</span>
            </div>
        </div>

        <!-- Card 2: Quota Requests Pending Evaluation -->
        <div class="glass-card rounded-3xl p-5 shadow-card-light dark:shadow-card-dark hover:shadow-ice-sm transition space-y-4">
            <div class="flex items-center justify-between">
                <div class="flex items-center gap-2 font-bold text-[#091540] dark:text-white text-sm">
                    <div class="w-8 h-8 rounded-xl bg-gradient-to-br from-[#1E3F96] to-amber-400 flex items-center justify-center text-white">
                        <i data-lucide="message-square" class="w-4 h-4 text-[#ABD2FA]"></i>
                    </div>
                    <span>Permintaan Kuota SIAKAD</span>
                </div>
                <i data-lucide="chevron-right" class="w-4 h-4 text-slate-400"></i>
            </div>

            <div>
                <div class="text-[11px] font-semibold text-slate-600 dark:text-slate-400 dark:text-slate-400">Antrean Evaluasi Kaprodi</div>
                <div class="text-3xl font-extrabold text-amber-500 dark:text-amber-400 mt-0.5 tracking-tight">
                    {{ $stats['pending_quota_requests'] }} <span class="text-sm font-semibold text-slate-400">Pengajuan</span>
                </div>
            </div>

            <div class="pt-2 border-t border-[#ABD2FA]/30 dark:border-[#ABD2FA]/15 flex items-center justify-between text-xs text-slate-600 dark:text-slate-300">
                <span class="font-medium">Terselesaikan</span>
                <span class="font-bold text-emerald-600 dark:text-emerald-400">{{ $stats['resolved_quota_requests'] }} Pengajuan</span>
            </div>
        </div>

        <!-- Card 3: MBKM Validation -->
        <div class="glass-card rounded-3xl p-5 shadow-card-light dark:shadow-card-dark hover:shadow-ice-sm transition space-y-4">
            <div class="flex items-center justify-between">
                <div class="flex items-center gap-2 font-bold text-[#091540] dark:text-white text-sm">
                    <div class="w-8 h-8 rounded-xl bg-gradient-to-br from-[#1E3F96] to-[#ABD2FA] flex items-center justify-center text-white">
                        <i data-lucide="sparkles" class="w-4 h-4 text-[#ABD2FA]"></i>
                    </div>
                    <span>Validasi Berkas MBKM</span>
                </div>
                <i data-lucide="chevron-right" class="w-4 h-4 text-slate-400"></i>
            </div>

            <div>
                <div class="text-[11px] font-semibold text-slate-600 dark:text-slate-400 dark:text-slate-400">Pengajuan Konversi 20 SKS</div>
                <div class="text-3xl font-extrabold text-[#1E3F96] dark:text-[#ABD2FA] mt-0.5 tracking-tight">
                    {{ $stats['pending_mbkm'] }} <span class="text-sm font-semibold text-slate-400">Berkas</span>
                </div>
            </div>

            <div class="pt-2 border-t border-[#ABD2FA]/30 dark:border-[#ABD2FA]/15 flex items-center justify-between text-xs text-slate-600 dark:text-slate-300">
                <span class="font-medium">MBKM Disetujui</span>
                <span class="font-bold text-emerald-600 dark:text-emerald-400">{{ $stats['approved_mbkm'] }} Mahasiswa</span>
            </div>
        </div>

        <!-- Card 4: Total Courses & Full Classes -->
        <div class="glass-card rounded-3xl p-5 shadow-card-light dark:shadow-card-dark hover:shadow-ice-sm transition space-y-4">
            <div class="flex items-center justify-between">
                <div class="flex items-center gap-2 font-bold text-[#091540] dark:text-white text-sm">
                    <div class="w-8 h-8 rounded-xl bg-gradient-to-br from-[#1E3F96] to-[#638BFF] flex items-center justify-center text-white">
                        <i data-lucide="book-open" class="w-4 h-4 text-[#ABD2FA]"></i>
                    </div>
                    <span>Katalog Kelas & Kuota</span>
                </div>
                <i data-lucide="chevron-right" class="w-4 h-4 text-slate-400"></i>
            </div>

            <div>
                <div class="text-[11px] font-semibold text-slate-600 dark:text-slate-400 dark:text-slate-400">Total Rombel Kelas Aktif</div>
                <div class="text-3xl font-extrabold text-[#091540] dark:text-white mt-0.5 tracking-tight">
                    {{ $stats['total_courses'] }} <span class="text-sm font-semibold text-slate-400">Kelas</span>
                </div>
            </div>

            <div class="pt-2 border-t border-[#ABD2FA]/30 dark:border-[#ABD2FA]/15 flex items-center justify-between text-xs text-slate-600 dark:text-slate-300">
                <span class="font-medium">Kelas Penuh (40/40)</span>
                <span class="font-bold text-rose-500 dark:text-rose-400">{{ $stats['full_classes'] }} Kelas</span>
            </div>
        </div>

    </div>

    <!-- 2. TAB 1: EVALUASI PERMINTAAN KUOTA PENUH (BPMN: Kaprodi Mengevaluasi Pengajuan -> Kuota Kelas Ditambah?) -->
    <div id="kpView_quota" class="kp-view space-y-6">
        <div class="glass-card rounded-3xl shadow-card-light dark:shadow-card-dark border border-[#ABD2FA]/30 dark:border-[#ABD2FA]/15 p-6 space-y-5">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                <div>
                    <h3 class="text-base font-extrabold text-[#091540] dark:text-white">Evaluasi Permintaan Kuota Penuh (Otomasi SIAKAD To-Be)</h3>
                    <p class="text-xs text-slate-600 dark:text-slate-400 mt-0.5">Sesuai Subbab 3.5.1 LAPORAN_TA: Peminat valid &lt; 10 mhs -> Tambah kuota (+15 kursi); Peminat &gt;= 10 mhs -> Buka kelas paralel baru.</p>
                </div>
                <span class="text-xs font-bold px-3 py-1.5 rounded-full bg-purple-50 text-purple-700 border border-purple-200">
                    Otoritas Kaprodi S1 TI
                </span>
            </div>

            <div class="space-y-4">
                @forelse($quotaRequests as $qr)
                    @php
                        $isPending = $qr->kaprodi_decision === 'pending';
                    @endphp
                    <div class="p-5 rounded-2xl border {{ $isPending ? 'border-amber-300/50 bg-amber-500/10 dark:bg-amber-500/10' : 'border-[#ABD2FA]/30 dark:border-[#ABD2FA]/15 bg-white/70 dark:bg-[#0E1A3B]/70' }} space-y-3 text-xs">
                        <div class="flex flex-col sm:flex-row sm:items-start justify-between gap-3">
                            <div>
                                <div class="flex items-center gap-2">
                                    <span class="font-mono text-[10px] font-bold px-2 py-0.5 rounded bg-blue-100 dark:bg-blue-950 text-[#091540] dark:text-[#ABD2FA] border border-[#ABD2FA]/40 dark:border-blue-700/50">{{ $qr->request_number }}</span>
                                    <span class="text-slate-400">•</span>
                                    <span class="font-bold text-slate-800 dark:text-slate-200">{{ $qr->user->name }} (NIM: {{ $qr->user->identifier }} • <span class="inline-flex items-center px-2 py-0.5 rounded-md font-black text-[11px] bg-[#D6E9FD] dark:bg-[#1E3F96] text-[#091540] dark:text-[#ABD2FA] border border-[#ABD2FA] dark:border-[#638BFF]/40">Kelas {{ $qr->user->kelas }}</span>)</span>
                                </div>
                                <h4 class="font-extrabold text-[#091540] dark:text-white text-sm mt-1">
                                    {{ $qr->course->name }} (<span class="font-mono text-[#1E3F96] dark:text-[#ABD2FA] font-black">{{ $qr->course->code }}</span>) — <span class="inline-flex items-center px-2.5 py-0.5 rounded-md font-black text-[11px] bg-[#D6E9FD] dark:bg-[#1E3F96] text-[#091540] dark:text-[#ABD2FA] border border-[#ABD2FA] dark:border-[#638BFF]/40">Kelas {{ $qr->course->kelas }}</span>
                                </h4>
                                <div class="text-[11px] text-slate-600 dark:text-slate-400 mt-0.5">
                                    Kapasitas Saat Ini: <strong class="text-rose-600 dark:text-rose-400 font-mono">{{ $qr->course->enrolled }}/{{ $qr->course->quota }} Kursi</strong> • Jadwal: <span class="text-slate-700 dark:text-slate-300">{{ $qr->course->schedule }} ({{ $qr->course->room }})</span>
                                </div>
                            </div>

                            <div class="flex sm:flex-col items-center sm:items-end justify-between gap-1.5">
                                <span class="px-3 py-1 rounded-full font-extrabold text-[10px] border {{ $isPending ? 'bg-amber-100 dark:bg-amber-950/50 text-amber-900 dark:text-amber-300 border-amber-300 dark:border-amber-700' : ($qr->kaprodi_decision === 'rejected' ? 'bg-rose-100 dark:bg-rose-950/50 text-rose-900 dark:text-rose-300 border-rose-300 dark:border-rose-700' : 'bg-emerald-100 dark:bg-emerald-950/50 text-emerald-900 dark:text-emerald-300 border-emerald-300 dark:border-emerald-700') }}">
                                    {{ $isPending ? 'Menunggu Evaluasi Kaprodi' : ($qr->kaprodi_decision === 'rejected' ? 'Ditolak' : 'Disetujui & Kuota Diperbarui') }}
                                </span>
                                <span class="text-[10px] font-mono text-slate-400">{{ $qr->created_at->diffForHumans() }}</span>
                            </div>
                        </div>

                        <!-- System Validation Detail -->
                        <div class="p-3 rounded-xl bg-sky-50 dark:bg-[#10245B]/60 border border-sky-200 dark:border-[#ABD2FA]/25 text-sky-900 dark:text-[#ABD2FA] text-[11px] flex items-center justify-between gap-2">
                            <div class="flex items-center gap-2">
                                <x-icon name="check-badge" class="w-4 h-4 text-sky-600 shrink-0" />
                                <span>{{ $qr->system_validation_note ?? 'Lolos Validasi Otomatis: Mahasiswa aktif Semester 5 & membutuhkan mata kuliah ini.' }}</span>
                            </div>
                            <span class="font-bold text-sky-800 dark:text-white shrink-0 font-mono bg-white dark:bg-[#091540] px-2 py-0.5 rounded border border-sky-200 dark:border-[#ABD2FA]/30">
                                Akumulasi Peminat: {{ $qr->system_peminat_count }} Mhs
                            </span>
                        </div>

                        <p class="text-slate-600 dark:text-slate-300 italic">"{{ $qr->notes }}"</p>

                        @if($qr->kaprodi_response_note)
                            <div class="p-3 rounded-xl bg-emerald-50 dark:bg-emerald-950/40 border border-emerald-200 dark:border-emerald-500/30 text-emerald-900 dark:text-emerald-200 text-[11px]">
                                <strong>Catatan Tindak Lanjut Kaprodi:</strong> {{ $qr->kaprodi_response_note }}
                            </div>
                        @endif

                        @if($isPending)
                            <div class="pt-2 border-t border-slate-200/60 flex flex-wrap items-center gap-2">
                                <!-- Option 1: Tambah Kuota Kelas (Pedoman < 10 Mahasiswa) -->
                                <button 
                                    type="button" 
                                    onclick="executeQuotaDecision('{{ $qr->id }}', 'tambah_kuota', '{{ addslashes($qr->course->name) }}', 15)"
                                    class="py-2 px-3.5 rounded-xl bg-blue-600 hover:bg-blue-700 text-white font-extrabold text-xs shadow-xs transition flex items-center gap-1.5"
                                >
                                    <x-icon name="plus-circle" class="w-4 h-4" />
                                    <span>Tambah Kuota (+15 Kursi)</span>
                                </button>

                                <!-- Option 2: Buka Kelas Paralel Baru (Pedoman >= 10 Mahasiswa) -->
                                <button 
                                    type="button" 
                                    onclick="executeQuotaDecision('{{ $qr->id }}', 'buka_paralel', '{{ addslashes($qr->course->name) }}', 40)"
                                    class="py-2 px-3.5 rounded-xl bg-purple-600 hover:bg-purple-700 text-white font-extrabold text-xs shadow-xs transition flex items-center gap-1.5"
                                >
                                    <x-icon name="sparkles" class="w-4 h-4" />
                                    <span>Buka Kelas Paralel Baru (IF 7C)</span>
                                </button>

                                <!-- Option 3: Tolak -->
                                <button 
                                    type="button" 
                                    onclick="promptRejectQuota('{{ $qr->id }}', '{{ addslashes($qr->course->name) }}')"
                                    class="py-2 px-3 rounded-xl border border-rose-300 dark:border-rose-700/60 hover:bg-rose-50 dark:hover:bg-rose-950/40 text-rose-700 dark:text-rose-300 font-bold text-xs transition"
                                >
                                    Tolak Pengajuan
                                </button>
                            </div>
                        @endif
                    </div>
                @empty
                    <div class="py-12 text-center text-slate-400 text-xs">
                        Tidak ada antrean permintaan kuota mata kuliah saat ini.
                    </div>
                @endforelse
            </div>
        </div>
    </div>

    <!-- 3. TAB 2: VALIDASI JALUR MBKM (BPMN: Kaprodi Memvalidasi Konversi MBKM & Menginput ke KRS) -->
    <div id="kpView_mbkm" class="kp-view hidden space-y-6">
        <div class="glass-card rounded-3xl shadow-card-light dark:shadow-card-dark border border-[#ABD2FA]/30 dark:border-[#ABD2FA]/15 p-6 space-y-5">
            <div>
                <h3 class="text-base font-extrabold text-[#091540] dark:text-white">Validasi Berkas & Konversi 20 SKS MBKM</h3>
                <p class="text-xs text-slate-600 dark:text-slate-400 mt-0.5">BPMN Gateway "Konversi Disetujui?": Kaprodi memeriksa berkas MBKM mahasiswa. Jika setuju -> paket 20 SKS otomatis masuk ke KRS mahasiswa; jika tolak -> mahasiswa memperbaiki berkas.</p>
            </div>

            <div class="space-y-4">
                @forelse($mbkmApplications as $mb)
                    @php
                        $isPending = $mb->status === 'pending';
                    @endphp
                    <div class="p-5 rounded-2xl border {{ $isPending ? 'border-purple-300/50 bg-purple-500/10 dark:bg-purple-950/20' : 'border-[#ABD2FA]/30 dark:border-[#ABD2FA]/15 bg-white/70 dark:bg-[#0E1A3B]/70' }} space-y-3 text-xs">
                        <div class="flex flex-col sm:flex-row sm:items-start justify-between gap-3">
                            <div>
                                <span class="font-bold text-slate-700 dark:text-slate-200">{{ $mb->user->name }} (NIM: {{ $mb->user->identifier }} • <span class="inline-flex items-center px-2 py-0.5 rounded-md font-black text-[11px] bg-blue-100 dark:bg-blue-900/60 text-blue-950 dark:text-sky-200 border border-blue-300 dark:border-blue-700">Kelas {{ $mb->user->kelas }}</span>)</span>
                                <h4 class="font-extrabold text-[#091540] dark:text-white text-sm mt-0.5">
                                    {{ $mb->program_name }} — {{ $mb->mitra }}
                                </h4>
                                <div class="text-[11px] text-slate-600 dark:text-slate-400 mt-0.5">
                                    Posisi: <strong class="text-[#091540] dark:text-white">{{ $mb->role_position }}</strong> • Durasi: {{ $mb->duration }}
                                </div>
                            </div>
                            <span class="px-3 py-1 rounded-full font-extrabold text-[10px] border {{ $mb->status === 'approved' ? 'bg-emerald-100 dark:bg-emerald-950/50 text-emerald-900 dark:text-emerald-300 border-emerald-300 dark:border-emerald-700' : ($mb->status === 'rejected' ? 'bg-rose-100 dark:bg-rose-950/50 text-rose-900 dark:text-rose-300 border-rose-300 dark:border-rose-700' : 'bg-purple-100 dark:bg-purple-950/50 text-purple-900 dark:text-purple-300 border-purple-300 dark:border-purple-700') }}">
                                {{ $mb->status === 'approved' ? 'Disahkan (20 SKS Diinput ke KRS)' : ($mb->status === 'rejected' ? 'Perlu Perbaikan' : 'Menunggu Validasi Kaprodi') }}
                            </span>
                        </div>

                        <div class="p-3 rounded-xl bg-white/80 dark:bg-[#0E1A3B] border border-[#ABD2FA]/40 dark:border-[#ABD2FA]/20 flex items-center justify-between">
                            <div class="flex items-center gap-2 text-slate-700 dark:text-slate-200">
                                <x-icon name="document-text" class="w-4 h-4 text-purple-600 dark:text-purple-400" />
                                <span>Lampiran Surat Penerimaan: <strong class="font-mono text-[#1E3F96] dark:text-[#ABD2FA]">{{ $mb->acceptance_letter_path }}</strong></span>
                            </div>
                            <span class="text-[10px] text-emerald-600 dark:text-emerald-400 font-extrabold bg-emerald-50 dark:bg-emerald-950/40 px-2 py-0.5 rounded border border-emerald-200 dark:border-emerald-700/40">Terverifikasi Otentik</span>
                        </div>

                        <!-- 20 SKS Conversion Package Preview -->
                        <div class="space-y-1">
                            <div class="font-bold text-slate-700 dark:text-slate-200 text-[11px]">Rancangan 5 Mata Kuliah Ekivalensi / Konversi (20 SKS):</div>
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-2 text-[10px]">
                                <div class="p-2.5 rounded-xl bg-slate-100 dark:bg-[#10245B]/60 text-slate-800 dark:text-[#ABD2FA] border border-[#ABD2FA]/25 font-medium">MBKM501 • Praktik Industri Telekomunikasi & Awan (4 SKS)</div>
                                <div class="p-2.5 rounded-xl bg-slate-100 dark:bg-[#10245B]/60 text-slate-800 dark:text-[#ABD2FA] border border-[#ABD2FA]/25 font-medium">MBKM502 • Proyek RPL Industri (6 SKS)</div>
                                <div class="p-2.5 rounded-xl bg-slate-100 dark:bg-[#10245B]/60 text-slate-800 dark:text-[#ABD2FA] border border-[#ABD2FA]/25 font-medium">MBKM503 • Analisis & Arsitektur Sistem Terapan (4 SKS)</div>
                                <div class="p-2.5 rounded-xl bg-slate-100 dark:bg-[#10245B]/60 text-slate-800 dark:text-[#ABD2FA] border border-[#ABD2FA]/25 font-medium">MBKM504 • Komunikasi Profesional & Budaya Kerja (3 SKS)</div>
                                <div class="p-2.5 rounded-xl bg-slate-100 dark:bg-[#10245B]/60 text-slate-800 dark:text-[#ABD2FA] border border-[#ABD2FA]/25 font-medium col-span-2">MBKM505 • Etika Profesi & Tata Kelola Digital (3 SKS)</div>
                            </div>
                        </div>

                        @if($mb->rejection_note)
                            <div class="p-2.5 rounded-xl bg-rose-50 dark:bg-rose-950/40 border border-rose-200 dark:border-rose-700/40 text-rose-900 dark:text-rose-200 text-[11px]">
                                <strong>Catatan Perbaikan:</strong> {{ $mb->rejection_note }}
                            </div>
                        @endif

                        @if($isPending)
                            <div class="pt-2 border-t border-slate-200/60 flex items-center gap-2">
                                <button 
                                    type="button" 
                                    onclick="validateMbkmAction('{{ $mb->id }}', 'setuju', '{{ addslashes($mb->user->name) }}')"
                                    class="py-2 px-4 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white font-extrabold text-xs shadow-xs transition flex items-center gap-1.5"
                                >
                                    <x-icon name="check-circle" class="w-4 h-4" />
                                    <span>Setujui & Inputkan 20 SKS Konversi ke KRS</span>
                                </button>
                                <button 
                                    type="button" 
                                    onclick="promptRejectMbkm('{{ $mb->id }}', '{{ addslashes($mb->user->name) }}')"
                                    class="py-2 px-3 rounded-xl border border-rose-200 hover:bg-rose-50 text-rose-700 font-bold text-xs transition"
                                >
                                    Minta Perbaikan Berkas
                                </button>
                            </div>
                        @endif
                    </div>
                @empty
                    <div class="py-12 text-center text-slate-400 text-xs">
                        Tidak ada pengajuan program MBKM saat ini.
                    </div>
                @endforelse
            </div>
        </div>
    </div>

    <!-- 4. TAB 3: MANAJEMEN MASA KRS & MATA KULIAH (BPMN Sub-process: Memasukkan Mata Kuliah) -->
    <div id="kpView_krs_management" class="kp-view hidden space-y-6">
        
        <!-- Top Action Card: Toggle Masa KRS -->
        <div class="glass-card rounded-3xl shadow-card-light dark:shadow-card-dark border border-[#ABD2FA]/30 dark:border-[#ABD2FA]/15 p-6 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div>
                <h3 class="text-base font-extrabold text-[#091540] dark:text-white">Kendali Pembukaan Masa Pengisian KRS</h3>
                <p class="text-xs text-slate-600 dark:text-slate-400 mt-0.5">BPMN Gateway "Masa KRS Sudah Dibuka?": Jika belum -> Kaprodi masukkan jadwal/kuota lalu buka; jika sudah -> mahasiswa dapat login dan mengisi KRS.</p>
            </div>
            <button 
                type="button" 
                onclick="toggleMasaKrs()"
                class="px-5 py-2.5 rounded-xl text-xs font-black transition flex items-center gap-2 {{ $isKrsOpen ? 'bg-amber-500 hover:bg-amber-600 text-slate-950' : 'bg-emerald-600 hover:bg-emerald-700 text-white' }}"
            >
                <x-icon name="key" class="w-4 h-4" />
                <span>{{ $isKrsOpen ? 'Tutup Masa KRS' : 'Buka Masa KRS Sekarang' }}</span>
            </button>
        </div>

        <!-- Add Course Form -->
        <div class="glass-card rounded-3xl shadow-card-light dark:shadow-card-dark border border-[#ABD2FA]/30 dark:border-[#ABD2FA]/15 p-6 space-y-5">
            <div class="flex items-center justify-between pb-3 border-b border-[#ABD2FA]/30 dark:border-[#ABD2FA]/15">
                <div>
                    <h3 class="text-base font-extrabold text-[#091540] dark:text-white">Sub-process: Memasukkan Mata Kuliah</h3>
                    <p class="text-xs text-slate-600 dark:text-slate-400">Menambah mata kuliah beserta jadwal, ruang, dan kuotanya ke basis data SIAKAD</p>
                </div>
            </div>

            <form onsubmit="handleStoreCourse(event)" class="space-y-4 text-xs">
                <div class="grid grid-cols-1 sm:grid-cols-4 gap-4">
                    <div>
                        <label class="block font-bold text-slate-700 dark:text-slate-200 mb-1">ID Unik MK</label>
                        <input type="text" id="addMkId" required placeholder="Contoh: MK10" class="w-full px-3.5 py-2 rounded-xl border border-slate-300 dark:border-[#ABD2FA]/30 font-mono bg-white dark:bg-[#091540] text-slate-900 dark:text-white focus:outline-none focus:ring-2 focus:ring-blue-600" />
                    </div>
                    <div>
                        <label class="block font-bold text-slate-700 dark:text-slate-200 mb-1">Kode Mata Kuliah</label>
                        <input type="text" id="addMkCode" required placeholder="Contoh: IF24510" class="w-full px-3.5 py-2 rounded-xl border border-slate-300 dark:border-[#ABD2FA]/30 font-mono bg-white dark:bg-[#091540] text-slate-900 dark:text-white focus:outline-none focus:ring-2 focus:ring-blue-600" />
                    </div>
                    <div class="sm:col-span-2">
                        <label class="block font-bold text-slate-700 dark:text-slate-200 mb-1">Nama Mata Kuliah</label>
                        <input type="text" id="addMkName" required placeholder="Contoh: Pemrograman Internet of Things" class="w-full px-3.5 py-2 rounded-xl border border-slate-300 dark:border-[#ABD2FA]/30 bg-white dark:bg-[#091540] text-slate-900 dark:text-white focus:outline-none focus:ring-2 focus:ring-blue-600" />
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-4 gap-4">
                    <div>
                        <label class="block font-bold text-slate-700 dark:text-slate-200 mb-1">Bobot SKS</label>
                        <input type="number" id="addMkSks" required min="1" max="6" value="3" class="w-full px-3.5 py-2 rounded-xl border border-slate-300 dark:border-[#ABD2FA]/30 bg-white dark:bg-[#091540] text-slate-900 dark:text-white focus:outline-none focus:ring-2 focus:ring-blue-600" />
                    </div>
                    <div>
                        <label class="block font-bold text-slate-700 dark:text-slate-200 mb-1">Rombel Kelas</label>
                        <input type="text" id="addMkKelas" required value="IF 7B" class="w-full px-3.5 py-2 rounded-xl border border-slate-300 dark:border-[#ABD2FA]/30 bg-white dark:bg-[#091540] text-slate-900 dark:text-white focus:outline-none focus:ring-2 focus:ring-blue-600" />
                    </div>
                    <div>
                        <label class="block font-bold text-slate-700 dark:text-slate-200 mb-1">Kapasitas Kursi (Kuota)</label>
                        <input type="number" id="addMkQuota" required min="10" max="100" value="40" class="w-full px-3.5 py-2 rounded-xl border border-slate-300 dark:border-[#ABD2FA]/30 bg-white dark:bg-[#091540] text-slate-900 dark:text-white focus:outline-none focus:ring-2 focus:ring-blue-600" />
                    </div>
                    <div>
                        <label class="block font-bold text-slate-700 dark:text-slate-200 mb-1">Sifat Mata Kuliah</label>
                        <select id="addMkMandatory" class="w-full px-3.5 py-2 rounded-xl border border-slate-300 dark:border-[#ABD2FA]/30 bg-white dark:bg-[#091540] text-slate-900 dark:text-white focus:outline-none focus:ring-2 focus:ring-blue-600">
                            <option value="1">Wajib</option>
                            <option value="0">Pilihan</option>
                        </select>
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-4 gap-4">
                    <div>
                        <label class="block font-bold text-slate-700 dark:text-slate-200 mb-1">Hari</label>
                        <select id="addMkDay" class="w-full px-3.5 py-2 rounded-xl border border-slate-300 dark:border-[#ABD2FA]/30 bg-white dark:bg-[#091540] text-slate-900 dark:text-white focus:outline-none focus:ring-2 focus:ring-blue-600">
                            <option value="Senin">Senin</option>
                            <option value="Selasa">Selasa</option>
                            <option value="Rabu">Rabu</option>
                            <option value="Kamis">Kamis</option>
                            <option value="Jumat">Jumat</option>
                        </select>
                    </div>
                    <div>
                        <label class="block font-bold text-slate-700 dark:text-slate-200 mb-1">Jam Mulai - Selesai</label>
                        <div class="flex items-center gap-1">
                            <input type="text" id="addMkStart" value="09:30" class="w-1/2 px-2 py-2 rounded-xl border border-slate-300 dark:border-[#ABD2FA]/30 text-center font-mono bg-white dark:bg-[#091540] text-slate-900 dark:text-white focus:outline-none focus:ring-2 focus:ring-blue-600" />
                            <span class="text-slate-400">-</span>
                            <input type="text" id="addMkEnd" value="12:00" class="w-1/2 px-2 py-2 rounded-xl border border-slate-300 dark:border-[#ABD2FA]/30 text-center font-mono bg-white dark:bg-[#091540] text-slate-900 dark:text-white focus:outline-none focus:ring-2 focus:ring-blue-600" />
                        </div>
                    </div>
                    <div>
                        <label class="block font-bold text-slate-700 dark:text-slate-200 mb-1">Ruangan / Laboratorium</label>
                        <input type="text" id="addMkRoom" required value="Lab Rekayasa Perangkat Lunak" class="w-full px-3.5 py-2 rounded-xl border border-slate-300 dark:border-[#ABD2FA]/30 bg-white dark:bg-[#091540] text-slate-900 dark:text-white focus:outline-none focus:ring-2 focus:ring-blue-600" />
                    </div>
                    <div>
                        <label class="block font-bold text-slate-700 dark:text-slate-200 mb-1">Dosen Pengampu</label>
                        <input type="text" id="addMkLecturer" required value="Dr. Arik Kurniawati, S.Kom., M.T." class="w-full px-3.5 py-2 rounded-xl border border-slate-300 dark:border-[#ABD2FA]/30 bg-white dark:bg-[#091540] text-slate-900 dark:text-white focus:outline-none focus:ring-2 focus:ring-blue-600" />
                    </div>
                </div>

                <div class="pt-2">
                    <button type="submit" class="py-2.5 px-5 rounded-2xl bg-blue-600 hover:bg-blue-700 text-white font-extrabold text-xs shadow-sm transition flex items-center gap-1.5">
                        <x-icon name="plus" class="w-4 h-4" />
                        <span>Simpan Mata Kuliah Baru</span>
                    </button>
                </div>
            </form>
        </div>

        <!-- Table of Existing Courses -->
        <div class="glass-card rounded-3xl shadow-card-light dark:shadow-card-dark border border-[#ABD2FA]/30 dark:border-[#ABD2FA]/15 overflow-hidden">
            <div class="p-5 border-b border-[#ABD2FA]/30 dark:border-[#ABD2FA]/15 font-extrabold text-[#091540] dark:text-white text-sm">
                Daftar Mata Kuliah Terdaftar di SIAKAD
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs border-collapse">
                    <thead>
                        <tr class="bg-[#D6E9FD]/40 dark:bg-[#0E1A3B]/80 border-b border-[#ABD2FA]/30 dark:border-[#ABD2FA]/15 text-[#091540] dark:text-[#ABD2FA] font-bold">
                            <th class="py-3 px-4">Kode & Mata Kuliah</th>
                            <th class="py-3 px-3 text-center">SKS</th>
                            <th class="py-3 px-3">Kelas</th>
                            <th class="py-3 px-4">Jadwal & Ruang</th>
                            <th class="py-3 px-4">Dosen Pengampu</th>
                            <th class="py-3 px-3 text-center">Kapasitas</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-[#ABD2FA]/20 dark:divide-[#ABD2FA]/10">
                        @foreach($allCourses as $c)
                            <tr class="hover:bg-[#D6E9FD]/20 dark:hover:bg-[#1E3F96]/20 transition border-b border-[#ABD2FA]/15 dark:border-[#ABD2FA]/10">
                                <td class="py-3 px-4">
                                    <div class="font-extrabold text-[#091540] dark:text-white">{{ $c->name }}</div>
                                    <div class="font-mono text-xs font-black tracking-wider text-[#1E3F96] dark:text-[#ABD2FA] mt-0.5">{{ $c->code }}</div>
                                </td>
                                <td class="py-3 px-3 text-center font-bold text-[#091540] dark:text-white font-mono">{{ $c->sks }}</td>
                                <td class="py-3 px-3">
                                    @if(str_contains($c->kelas, 'IF 7C'))
                                        <span class="inline-flex items-center justify-center px-3 py-1 rounded-lg font-black text-xs bg-emerald-100 dark:bg-emerald-950 text-emerald-950 dark:text-emerald-300 border border-emerald-300 dark:border-emerald-700 shadow-xs tracking-wider">
                                            {{ $c->kelas }}
                                        </span>
                                    @else
                                        <span class="inline-flex items-center justify-center px-3 py-1 rounded-lg font-black text-xs bg-[#D6E9FD] dark:bg-[#1E3F96] text-[#091540] dark:text-[#ABD2FA] border border-[#ABD2FA] dark:border-[#638BFF]/40 shadow-xs tracking-wider">
                                            {{ $c->kelas }}
                                        </span>
                                    @endif
                                </td>
                                <td class="py-3 px-4 text-slate-700 dark:text-slate-300 font-medium">{{ $c->schedule }} <span class="text-slate-500 dark:text-slate-400">({{ $c->room }})</span></td>
                                <td class="py-3 px-4 text-[#091540] dark:text-slate-200 font-medium">{{ $c->lecturer }}</td>
                                <td class="py-3 px-3 text-center font-mono font-bold {{ $c->enrolled >= $c->quota ? 'text-rose-600 dark:text-rose-400 font-extrabold' : 'text-[#091540] dark:text-white' }}">
                                    {{ $c->enrolled }}/{{ $c->quota }}
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

    </div>

    <!-- 5. TAB 4: ANALISIS RUANG & DOSEN -->
    <div id="kpView_analysis" class="kp-view hidden space-y-6">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <!-- Lab & Rooms -->
            <div class="glass-card rounded-3xl shadow-card-light dark:shadow-card-dark border border-[#ABD2FA]/30 dark:border-[#ABD2FA]/15 p-6 space-y-4">
                <div class="flex items-center gap-2">
                    <x-icon name="building-office" class="w-5 h-5 text-blue-600" />
                    <h3 class="font-extrabold text-sm text-[#091540] dark:text-white">Ketersediaan Laboratorium & Ruang Kuliah</h3>
                </div>
                <div class="divide-y divide-[#ABD2FA]/20 dark:divide-[#ABD2FA]/10 text-xs">
                    @foreach($rooms as $r)
                        <div class="py-3 flex items-center justify-between">
                            <div>
                                <div class="font-bold text-[#091540] dark:text-white">{{ $r->name }}</div>
                                <div class="text-[10px] text-slate-500 dark:text-slate-400">Kapasitas Maksimal: {{ $r->capacity }} Kursi • Slot: {{ $r->slot }}</div>
                            </div>
                            <span class="px-2 py-0.5 rounded text-[10px] font-extrabold bg-emerald-100 dark:bg-emerald-950/60 text-emerald-800 dark:text-emerald-300 border border-emerald-300/40">
                                {{ $r->status }}
                            </span>
                        </div>
                    @endforeach
                </div>
            </div>

            <!-- Lecturer Loading -->
            <div class="glass-card rounded-3xl shadow-card-light dark:shadow-card-dark border border-[#ABD2FA]/30 dark:border-[#ABD2FA]/15 p-6 space-y-4">
                <div class="flex items-center gap-2">
                    <x-icon name="academic-cap" class="w-5 h-5 text-purple-600" />
                    <h3 class="font-extrabold text-sm text-[#091540] dark:text-white">Beban Mengajar Dosen Pengampu S1 TI</h3>
                </div>
                <div class="divide-y divide-[#ABD2FA]/20 dark:divide-[#ABD2FA]/10 text-xs">
                    @foreach($lecturers as $l)
                        <div class="py-3 flex items-center justify-between">
                            <div>
                                <div class="font-bold text-[#091540] dark:text-white">{{ $l->name }}</div>
                                <div class="text-[10px] text-slate-500 dark:text-slate-400">{{ $l->field }} • Beban: {{ $l->load }}</div>
                            </div>
                            <span class="px-2 py-0.5 rounded text-[10px] font-extrabold bg-[#D6E9FD]/80 dark:bg-[#1E3F96]/40 text-[#091540] dark:text-[#ABD2FA] border border-[#ABD2FA]/40">
                                {{ $l->status }}
                            </span>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>

    <!-- 6. TAB 5: LOG SISTEM & AUDIT -->
    <div id="kpView_logs" class="kp-view hidden space-y-6">
        <div class="glass-card rounded-3xl shadow-card-light dark:shadow-card-dark border border-[#ABD2FA]/30 dark:border-[#ABD2FA]/15 p-6 space-y-4">
            <div class="flex items-center justify-between pb-3 border-b border-[#ABD2FA]/30 dark:border-[#ABD2FA]/15">
                <div>
                    <h3 class="text-base font-extrabold text-[#091540] dark:text-white">Audit Log Aktivitas Sistem & Kaprodi</h3>
                    <p class="text-xs text-slate-600 dark:text-slate-400 mt-0.5">Rekam jejak seluruh keputusan evaluasi kuota, pembukaan kelas paralel, dan status masa KRS</p>
                </div>
                <span class="text-xs font-mono font-bold px-3 py-1 rounded-full bg-[#D6E9FD]/70 dark:bg-[#1E3F96]/30 text-[#091540] dark:text-[#ABD2FA] border border-[#ABD2FA]/40 dark:border-[#ABD2FA]/25">
                    {{ count($logs ?? []) }} Log Tercatat
                </span>
            </div>

            <div class="space-y-3">
                @forelse($logs ?? [] as $log)
                    <div class="p-4 rounded-2xl bg-[#F2F8FF] dark:bg-[#0E1A3B]/80 border border-[#ABD2FA]/40 dark:border-[#ABD2FA]/20 space-y-1.5 text-xs">
                        <div class="flex items-center justify-between gap-2">
                            <span class="font-bold text-[#091540] dark:text-white text-sm flex items-center gap-2">
                                <i data-lucide="activity" class="w-4 h-4 text-[#1E3F96] dark:text-[#ABD2FA]"></i>
                                <span>{{ $log->title }}</span>
                            </span>
                            <span class="text-[10px] text-slate-500 dark:text-slate-400 font-mono">{{ $log->created_at->diffForHumans() }}</span>
                        </div>
                        <p class="text-slate-600 dark:text-slate-300 text-[11px] leading-relaxed">{{ $log->detail }}</p>
                    </div>
                @empty
                    <div class="py-12 text-center text-slate-400 text-xs">Belum ada riwayat aktivitas sistem.</div>
                @endforelse
            </div>
        </div>
    </div>

</div>

<script>
    function switchKaprodiTab(tab) {
        document.querySelectorAll('.kp-view').forEach(el => el.classList.add('hidden'));
        document.querySelectorAll('.sidebar-nav-btn').forEach(btn => {
            btn.classList.remove('nav-item-active');
            btn.classList.add('text-[#ABD2FA]/80');
        });

        const targetView = document.getElementById('kpView_' + tab);
        const targetBtn = document.getElementById('kpNavBtn_' + tab);

        if (targetView) targetView.classList.remove('hidden');
        if (targetBtn) {
            targetBtn.classList.add('nav-item-active');
            targetBtn.classList.remove('text-[#ABD2FA]/80');
        }

        const titles = {
            'quota': 'Evaluasi Permintaan Kuota Penuh',
            'mbkm': 'Validasi Jalur MBKM & Konversi 20 SKS',
            'krs_management': 'Masa Pengisian KRS & Katalog Mata Kuliah',
            'analysis': 'Analisis Distribusi Ruangan & Laboratorium',
            'logs': 'Audit Log Aktivitas Sistem'
        };
        const titleEl = document.getElementById('topbar-page-title');
        if (titleEl && titles[tab]) titleEl.textContent = titles[tab];

        if (window.lucide) lucide.createIcons();
        if (typeof toggleMobileSidebar === 'function' && window.innerWidth < 1024) {
            toggleMobileSidebar(false);
        }
    }

    function toggleMasaKrs() {
        Swal.fire({
            title: 'Ubah Status Masa Pengisian KRS?',
            text: 'Perubahan status masa KRS akan divalidasi oleh Sistem SIAKAD dan disiarkan ke seluruh portal aktor.',
            icon: 'question',
            showCancelButton: true,
            confirmButtonColor: '#9333ea',
            cancelButtonColor: '#64748b',
            confirmButtonText: 'Ya, Ubah Status',
            cancelButtonText: 'Batal'
        }).then((result) => {
            if (result.isConfirmed) {
                fetch('{{ route("kaprodi.toggle_krs") }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                        'Accept': 'application/json'
                    }
                })
                .then(res => res.json())
                .then(data => {
                    if (data.success) {
                        Swal.fire({
                            icon: 'success',
                            title: 'Status Masa KRS Diperbarui!',
                            text: data.message,
                            confirmButtonColor: '#9333ea'
                        }).then(() => window.location.reload());
                    } else {
                        Swal.fire('Gagal!', data.message, 'error');
                    }
                });
            }
        });
    }

    function executeQuotaDecision(requestId, action, courseName, addQuota) {
        const title = action === 'tambah_kuota' 
            ? `Tambah Kuota (+${addQuota} Kursi)?` 
            : `Buka Kelas Paralel Baru (${courseName} IF 7C)?`;
        
        const text = action === 'tambah_kuota'
            ? `Kapasitas kelas akan ditambah sebesar +${addQuota} kursi dan sistem otomatis menyiarkan notifikasi resmi ke mahasiswa.`
            : `Kelas paralel IF 7C baru akan dibuka dengan kuota ${addQuota} kursi di R. Gedung F-301.`;

        Swal.fire({
            title: title,
            text: text,
            icon: 'question',
            showCancelButton: true,
            confirmButtonColor: action === 'tambah_kuota' ? '#2563eb' : '#9333ea',
            cancelButtonColor: '#64748b',
            confirmButtonText: 'Ya, Eksekusi Sekarang',
            cancelButtonText: 'Batal'
        }).then((result) => {
            if (result.isConfirmed) {
                fetch(`/kaprodi/evaluate-quota/${requestId}`, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                        'Accept': 'application/json'
                    },
                    body: JSON.stringify({ action, add_quota: addQuota })
                })
                .then(res => res.json())
                .then(data => {
                    if (data.success) {
                        Swal.fire({
                            icon: 'success',
                            title: 'Keputusan Dieksekusi!',
                            text: data.message,
                            confirmButtonColor: '#2563eb'
                        }).then(() => window.location.reload());
                    } else {
                        Swal.fire('Gagal!', data.message, 'error');
                    }
                });
            }
        });
    }

    function promptRejectQuota(requestId, courseName) {
        Swal.fire({
            title: `Tolak Permintaan Kuota ${courseName}?`,
            input: 'textarea',
            inputLabel: 'Alasan Penolakan',
            inputPlaceholder: 'Contoh: Kapasitas laboratorium komputasi cerdas telah mencapai batas maksimal...',
            showCancelButton: true,
            confirmButtonColor: '#e11d48',
            confirmButtonText: 'Tolak Pengajuan',
            cancelButtonText: 'Batal'
        }).then((result) => {
            if (result.isConfirmed) {
                fetch(`/kaprodi/evaluate-quota/${requestId}`, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                        'Accept': 'application/json'
                    },
                    body: JSON.stringify({ action: 'tolak', note: result.value })
                })
                .then(res => res.json())
                .then(data => {
                    Swal.fire('Selesai', data.message, 'info').then(() => window.location.reload());
                });
            }
        });
    }

    function validateMbkmAction(mbkmId, action, studentName) {
        Swal.fire({
            title: `Setujui MBKM & Konversi 20 SKS?`,
            text: `Paket 20 SKS konversi program industri akan otomatis diinputkan ke KRS mahasiswa ${studentName}.`,
            icon: 'question',
            showCancelButton: true,
            confirmButtonColor: '#059669',
            cancelButtonColor: '#64748b',
            confirmButtonText: 'Ya, Sahkan Konversi',
            cancelButtonText: 'Batal'
        }).then((result) => {
            if (result.isConfirmed) {
                fetch(`/kaprodi/validate-mbkm/${mbkmId}`, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                        'Accept': 'application/json'
                    },
                    body: JSON.stringify({ action })
                })
                .then(res => res.json())
                .then(data => {
                    if (data.success) {
                        Swal.fire({
                            icon: 'success',
                            title: 'Konversi Disetujui!',
                            text: data.message,
                            confirmButtonColor: '#059669'
                        }).then(() => window.location.reload());
                    } else {
                        Swal.fire('Gagal!', data.message, 'error');
                    }
                });
            }
        });
    }

    function promptRejectMbkm(mbkmId, studentName) {
        Swal.fire({
            title: `Minta Perbaikan Berkas MBKM?`,
            input: 'textarea',
            inputLabel: 'Catatan Kekurangan LoA / Berkas MBKM',
            inputPlaceholder: 'Contoh: Surat LoA belum mencantumkan jam kerja dan rincian modul industri...',
            showCancelButton: true,
            confirmButtonColor: '#e11d48',
            confirmButtonText: 'Kembalikan untuk Perbaikan',
            cancelButtonText: 'Batal'
        }).then((result) => {
            if (result.isConfirmed) {
                fetch(`/kaprodi/validate-mbkm/${mbkmId}`, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                        'Accept': 'application/json'
                    },
                    body: JSON.stringify({ action: 'tolak', rejection_note: result.value })
                })
                .then(res => res.json())
                .then(data => {
                    Swal.fire('Terkirim', data.message, 'info').then(() => window.location.reload());
                });
            }
        });
    }

    function handleStoreCourse(e) {
        e.preventDefault();
        const id = document.getElementById('addMkId').value;
        const code = document.getElementById('addMkCode').value;
        const name = document.getElementById('addMkName').value;
        const sks = document.getElementById('addMkSks').value;
        const kelas = document.getElementById('addMkKelas').value;
        const quota = document.getElementById('addMkQuota').value;
        const is_mandatory = document.getElementById('addMkMandatory').value;
        const day = document.getElementById('addMkDay').value;
        const time_start = document.getElementById('addMkStart').value;
        const time_end = document.getElementById('addMkEnd').value;
        const room = document.getElementById('addMkRoom').value;
        const lecturer = document.getElementById('addMkLecturer').value;

        fetch('{{ route("kaprodi.store_course") }}', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                'Accept': 'application/json'
            },
            body: JSON.stringify({ id, code, name, sks, kelas, quota, is_mandatory, day, time_start, time_end, room, lecturer })
        })
        .then(res => res.json())
        .then(data => {
            if (data.success) {
                Swal.fire({
                    icon: 'success',
                    title: 'Mata Kuliah Disimpan!',
                    text: data.message,
                    confirmButtonColor: '#2563eb'
                }).then(() => window.location.reload());
            } else {
                Swal.fire('Gagal!', data.message, 'error');
            }
        });
    }
</script>
@endsection
