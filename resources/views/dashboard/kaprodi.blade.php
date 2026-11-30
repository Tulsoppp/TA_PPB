@extends('layouts.app', ['title' => 'Portal Kaprodi | SIAKAD KRS UTM'])

@section('content')
<div class="space-y-6 animate-view">

    <!-- Compact Page Header (June Style) -->
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
        <div class="space-y-1">
            <span class="june-tag">
                <span class="w-4 h-4 rounded-md bg-[#6868F7] text-white inline-flex items-center justify-center">
                    <x-icon name="adjustments-horizontal" class="w-2.5 h-2.5" />
                </span>
                <span>Portal Kaprodi · Otoritas Prodi</span>
            </span>
            <h1 class="text-xl sm:text-2xl font-extrabold tracking-tight text-[#151531] dark:text-white">
                {{ $user->name }}
            </h1>
            <p class="text-xs sm:text-sm text-[#5F5F5F] dark:text-[#A4A4FA] mt-0.5">
                Koordinator Program Studi S1 Teknik Informatika | NIP. <span class="font-mono font-semibold">{{ $user->identifier }}</span>
            </p>
        </div>
        <div class="flex items-center gap-2.5">
            <button type="button" onclick="switchKaprodiTab('quota')" class="min-h-[44px] btn-primary-june px-4 py-2.5 rounded-xl font-bold text-xs flex items-center gap-2">
                <x-icon name="arrow-trending-up" class="w-4 h-4" />
                <span>Evaluasi Permintaan Kuota Penuh</span>
            </button>
        </div>
    </div>

    <!-- 1. TOP SUMMARY CARDS -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">

        <!-- Card 1: Masa KRS Switcher Card -->
        <div class="surface-card rounded-2xl p-5 flex flex-col justify-between space-y-4">
            <div class="flex items-center justify-between">
                <div class="flex items-center gap-2.5 font-bold text-[#151531] dark:text-white text-sm">
                    <div class="w-8 h-8 rounded-lg bg-[#F0F0FE] dark:bg-[#252552] text-[#6868F7] dark:text-[#A4A4FA] flex items-center justify-center">
                        <x-icon name="key" class="w-4 h-4" />
                    </div>
                    <span>Masa Pengisian KRS</span>
                </div>
                <x-icon name="chevron-right" class="w-4 h-4 text-[#ADB5BD]" />
            </div>

            <div>
                <div class="text-xs font-medium text-[#5F5F5F] dark:text-[#A4A4FA]">Otoritas Kaprodi</div>
                <div class="mt-1.5 flex items-center justify-between gap-2">
                    <span class="text-base font-extrabold {{ $isKrsOpen ? 'text-[#26A559] dark:text-emerald-400' : 'text-amber-700 dark:text-amber-400' }}">
                        {{ $isKrsOpen ? 'DIBUKA' : 'DITUTUP' }}
                    </span>
                    <button
                        type="button"
                        onclick="toggleMasaKrs()"
                        class="min-h-[34px] px-3 py-1 rounded-lg text-xs font-bold transition {{ $isKrsOpen ? 'bg-amber-50 dark:bg-amber-950 text-amber-800 dark:text-amber-200 border border-amber-200 dark:border-amber-800 hover:bg-amber-100' : 'bg-emerald-50 dark:bg-emerald-950 text-[#26A559] dark:text-emerald-300 border border-emerald-200 dark:border-emerald-800 hover:bg-emerald-100' }}"
                    >
                        {{ $isKrsOpen ? 'Tutup' : 'Buka' }}
                    </button>
                </div>
            </div>

            <div class="pt-3 border-t border-[#EAECEF] dark:border-[#2A2A63] text-xs text-[#5F5F5F] dark:text-[#A4A4FA]">
                Semester Gasal 2026/2027
            </div>
        </div>

        <!-- Card 2: Quota Requests -->
        <div class="surface-card rounded-2xl p-5 flex flex-col justify-between space-y-4">
            <div class="flex items-center justify-between">
                <div class="flex items-center gap-2.5 font-bold text-[#151531] dark:text-white text-sm">
                    <div class="w-8 h-8 rounded-lg bg-amber-50 dark:bg-amber-950/60 text-amber-700 dark:text-amber-300 flex items-center justify-center">
                        <x-icon name="chat-bubble" class="w-4 h-4" />
                    </div>
                    <span>Permintaan Kuota</span>
                </div>
                <x-icon name="chevron-right" class="w-4 h-4 text-[#ADB5BD]" />
            </div>

            <div>
                <div class="text-xs font-medium text-[#5F5F5F] dark:text-[#A4A4FA]">Antrean Evaluasi Kaprodi</div>
                <div class="text-3xl font-extrabold text-amber-600 dark:text-amber-400 mt-0.5 tracking-tight font-mono tabular-nums">
                    {{ $stats['pending_quota_requests'] }} <span class="text-xs font-sans font-semibold text-[#5F5F5F] dark:text-[#A4A4FA]">Pengajuan</span>
                </div>
            </div>

            <div class="pt-3 border-t border-[#EAECEF] dark:border-[#2A2A63] flex items-center justify-between text-xs text-[#495057] dark:text-[#C3C3FC]">
                <span>Terselesaikan</span>
                <span class="font-bold text-[#26A559] dark:text-emerald-400">{{ $stats['resolved_quota_requests'] }} Pengajuan</span>
            </div>
        </div>

        <!-- Card 3: MBKM Validation -->
        <div class="surface-card rounded-2xl p-5 flex flex-col justify-between space-y-4">
            <div class="flex items-center justify-between">
                <div class="flex items-center gap-2.5 font-bold text-[#151531] dark:text-white text-sm">
                    <div class="w-8 h-8 rounded-lg bg-[#E1E1FD] dark:bg-[#2A2A63] text-[#5353C6] dark:text-[#C3C3FC] flex items-center justify-center">
                        <x-icon name="academic-cap" class="w-4 h-4" />
                    </div>
                    <span>Validasi MBKM</span>
                </div>
                <x-icon name="chevron-right" class="w-4 h-4 text-[#ADB5BD]" />
            </div>

            <div>
                <div class="text-xs font-medium text-[#5F5F5F] dark:text-[#A4A4FA]">Pengajuan Konversi 20 SKS</div>
                <div class="text-3xl font-extrabold text-[#6868F7] dark:text-[#8686F9] mt-0.5 tracking-tight font-mono tabular-nums">
                    {{ $stats['pending_mbkm'] }} <span class="text-xs font-sans font-semibold text-[#5F5F5F] dark:text-[#A4A4FA]">Berkas</span>
                </div>
            </div>

            <div class="pt-3 border-t border-[#EAECEF] dark:border-[#2A2A63] flex items-center justify-between text-xs text-[#495057] dark:text-[#C3C3FC]">
                <span>MBKM Disetujui</span>
                <span class="font-bold text-[#26A559] dark:text-emerald-400">{{ $stats['approved_mbkm'] }} Mahasiswa</span>
            </div>
        </div>

        <!-- Card 4: Total Courses -->
        <div class="surface-card rounded-2xl p-5 flex flex-col justify-between space-y-4">
            <div class="flex items-center justify-between">
                <div class="flex items-center gap-2.5 font-bold text-[#151531] dark:text-white text-sm">
                    <div class="w-8 h-8 rounded-lg bg-emerald-50 dark:bg-emerald-950/60 text-[#26A559] dark:text-emerald-300 flex items-center justify-center">
                        <x-icon name="book-open" class="w-4 h-4" />
                    </div>
                    <span>Katalog Kelas</span>
                </div>
                <x-icon name="chevron-right" class="w-4 h-4 text-[#ADB5BD]" />
            </div>

            <div>
                <div class="text-xs font-medium text-[#5F5F5F] dark:text-[#A4A4FA]">Total Rombel Kelas Aktif</div>
                <div class="text-3xl font-extrabold text-[#151531] dark:text-white mt-0.5 tracking-tight font-mono tabular-nums">
                    {{ $stats['total_courses'] }} <span class="text-xs font-sans font-semibold text-[#5F5F5F] dark:text-[#A4A4FA]">Kelas</span>
                </div>
            </div>

            <div class="pt-3 border-t border-[#EAECEF] dark:border-[#2A2A63] flex items-center justify-between text-xs text-[#495057] dark:text-[#C3C3FC]">
                <span>Kelas Penuh</span>
                <span class="font-bold text-[#DD595A] dark:text-rose-400">{{ $stats['full_classes'] }} Kelas</span>
            </div>
        </div>

    </div>

    <!-- 2. TAB 1: EVALUASI PERMINTAAN KUOTA PENUH -->
    <div id="kpView_quota" class="kp-view space-y-6">
        <div class="surface-card rounded-2xl p-6 space-y-5">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 pb-4 border-b border-[#EAECEF] dark:border-[#2A2A63]">
                <div>
                    <h2 class="text-base font-extrabold text-[#151531] dark:text-white">Evaluasi Permintaan Kuota Penuh (Otomasi SIAKAD To-Be)</h2>
                    <p class="text-xs text-[#5F5F5F] dark:text-[#A4A4FA] mt-0.5">Pedoman: Peminat valid &lt; 10 mahasiswa tambah kuota (+15 kursi); peminat &gt;= 10 mahasiswa buka kelas paralel baru.</p>
                </div>
                <span class="text-xs font-bold px-3 py-1 rounded-lg bg-[#F0F0FE] dark:bg-[#252552] text-[#5353C6] dark:text-[#C3C3FC] border border-[#E1E1FD] dark:border-[#3E3E94] shrink-0">
                    Otoritas Kaprodi S1 TI
                </span>
            </div>

            <div class="space-y-4">
                @forelse($quotaRequests as $qr)
                    @php
                        $isPending = $qr->kaprodi_decision === 'pending';
                    @endphp
                    <div class="p-5 rounded-xl border {{ $isPending ? 'border-amber-300 dark:border-amber-700 bg-amber-50/40 dark:bg-amber-950/20' : 'border-[#EAECEF] dark:border-[#2A2A63] bg-[#F7F7F8] dark:bg-[#13132E]' }} space-y-3 text-xs">
                        <div class="flex flex-col sm:flex-row sm:items-start justify-between gap-3">
                            <div>
                                <div class="flex flex-wrap items-center gap-2">
                                    <span class="font-mono text-[11px] font-bold px-2 py-0.5 rounded bg-[#E1E1FD] dark:bg-[#252552] text-[#5353C6] dark:text-[#C3C3FC]">{{ $qr->request_number }}</span>
                                    <span class="font-bold text-[#151531] dark:text-[#E1E1FD]">{{ $qr->user->name }} (NIM: {{ $qr->user->identifier }}, Kelas {{ $qr->user->kelas }})</span>
                                </div>
                                <h3 class="font-extrabold text-[#151531] dark:text-white text-sm mt-1.5">
                                    {{ $qr->course->name }} (<span class="font-mono text-[#6868F7] dark:text-[#A4A4FA]">{{ $qr->course->code }}</span>) | Kelas {{ $qr->course->kelas }}
                                </h3>
                                <div class="text-xs text-[#5F5F5F] dark:text-[#A4A4FA] mt-0.5">
                                    Kapasitas Saat Ini: <strong class="text-[#DD595A] dark:text-rose-400 font-mono">{{ $qr->course->enrolled }}/{{ $qr->course->quota }} Kursi</strong> | Jadwal: {{ $qr->course->schedule }} ({{ $qr->course->room }})
                                </div>
                            </div>

                            <div class="flex sm:flex-col items-center sm:items-end justify-between gap-1.5 shrink-0">
                                <span class="px-2.5 py-1 rounded-lg font-bold text-[11px] border {{ $isPending ? 'bg-amber-50 dark:bg-amber-950 text-amber-800 dark:text-amber-200 border-amber-200 dark:border-amber-700' : ($qr->kaprodi_decision === 'rejected' ? 'bg-rose-50 dark:bg-rose-950 text-[#DD595A] dark:text-rose-200 border-rose-200 dark:border-rose-700' : 'bg-emerald-50 dark:bg-emerald-950 text-[#26A559] dark:text-emerald-300 border-emerald-200 dark:border-emerald-700') }}">
                                    {{ $isPending ? 'Menunggu Evaluasi Kaprodi' : ($qr->kaprodi_decision === 'rejected' ? 'Ditolak' : 'Disetujui & Kuota Diperbarui') }}
                                </span>
                                <span class="text-[11px] font-mono text-[#5F5F5F] dark:text-[#A4A4FA]">{{ $qr->created_at->diffForHumans() }}</span>
                            </div>
                        </div>

                        <div class="p-3 rounded-lg bg-[#F0F0FE] dark:bg-[#1D1D42] border border-[#E1E1FD] dark:border-[#3E3E94] text-[#151531] dark:text-[#C3C3FC] text-xs flex flex-wrap items-center justify-between gap-2">
                            <div class="flex items-center gap-2">
                                <x-icon name="check-badge" class="w-4 h-4 text-[#6868F7] dark:text-[#A4A4FA] shrink-0" />
                                <span>{{ $qr->system_validation_note ?? 'Lolos Validasi Otomatis: Mahasiswa aktif Semester 5 & membutuhkan mata kuliah ini.' }}</span>
                            </div>
                            <span class="font-bold font-mono bg-white dark:bg-[#13132E] text-[#5353C6] dark:text-[#C3C3FC] px-2.5 py-0.5 rounded border border-[#E1E1FD] dark:border-[#3E3E94]">
                                Peminat: {{ $qr->system_peminat_count }} Mhs
                            </span>
                        </div>

                        <p class="text-[#495057] dark:text-[#C3C3FC] italic">"{{ $qr->notes }}"</p>

                        @if($qr->kaprodi_response_note)
                            <div class="p-3 rounded-lg bg-emerald-50 dark:bg-emerald-950/40 border border-emerald-200 dark:border-emerald-800 text-[#151531] dark:text-emerald-200 text-xs">
                                <strong>Catatan Tindak Lanjut Kaprodi:</strong> {{ $qr->kaprodi_response_note }}
                            </div>
                        @endif

                        @if($isPending)
                            <div class="pt-3 border-t border-[#EAECEF] dark:border-[#2A2A63] flex flex-wrap items-center gap-2">
                                <button
                                    type="button"
                                    onclick="executeQuotaDecision('{{ $qr->id }}', 'tambah_kuota', '{{ addslashes($qr->course->name) }}', 15)"
                                    class="min-h-[40px] py-2 px-3.5 rounded-xl btn-primary-june font-bold text-xs inline-flex items-center gap-1.5"
                                >
                                    <x-icon name="plus-circle" class="w-4 h-4" />
                                    <span>Tambah Kuota (+15 Kursi)</span>
                                </button>

                                <button
                                    type="button"
                                    onclick="executeQuotaDecision('{{ $qr->id }}', 'buka_paralel', '{{ addslashes($qr->course->name) }}', 40)"
                                    class="min-h-[40px] py-2 px-3.5 rounded-xl btn-navy-june font-bold text-xs transition inline-flex items-center gap-1.5"
                                >
                                    <x-icon name="plus" class="w-4 h-4" />
                                    <span>Buka Kelas Paralel Baru (IF 7C)</span>
                                </button>

                                <button
                                    type="button"
                                    onclick="promptRejectQuota('{{ $qr->id }}', '{{ addslashes($qr->course->name) }}')"
                                    class="min-h-[40px] py-2 px-3.5 rounded-xl border border-rose-200 dark:border-rose-700 hover:bg-rose-50 dark:hover:bg-rose-950/40 text-[#DD595A] dark:text-rose-200 font-bold text-xs transition"
                                >
                                    Tolak Pengajuan
                                </button>
                            </div>
                        @endif
                    </div>
                @empty
                    <div class="py-10 text-center text-[#5F5F5F] dark:text-[#A4A4FA] text-xs">
                        Tidak ada antrean permintaan kuota mata kuliah saat ini.
                    </div>
                @endforelse
            </div>
        </div>
    </div>

    <!-- 3. TAB 2: VALIDASI JALUR MBKM -->
    <div id="kpView_mbkm" class="kp-view hidden space-y-6">
        <div class="surface-card rounded-2xl p-6 space-y-5">
            <div>
                <h2 class="text-base font-extrabold text-[#151531] dark:text-white">Validasi Berkas &amp; Konversi 20 SKS MBKM</h2>
                <p class="text-xs text-[#5F5F5F] dark:text-[#A4A4FA] mt-0.5">Periksa berkas penerimaan MBKM mahasiswa untuk menyetujui konversi 20 SKS atau meminta perbaikan berkas.</p>
            </div>

            <div class="space-y-4">
                @forelse($mbkmApplications as $mb)
                    @php
                        $isPending = $mb->status === 'pending';
                    @endphp
                    <div class="p-5 rounded-xl border {{ $isPending ? 'border-[#C3C3FC] dark:border-[#5353C6] bg-[#F0F0FE]/60 dark:bg-[#1D1D42]' : 'border-[#EAECEF] dark:border-[#2A2A63] bg-[#F7F7F8] dark:bg-[#13132E]' }} space-y-3 text-xs">
                        <div class="flex flex-col sm:flex-row sm:items-start justify-between gap-3">
                            <div>
                                <span class="font-bold text-[#495057] dark:text-[#C3C3FC]">{{ $mb->user->name }} (NIM: {{ $mb->user->identifier }} | Kelas {{ $mb->user->kelas }})</span>
                                <h3 class="font-extrabold text-[#151531] dark:text-white text-sm mt-1">
                                    {{ $mb->program_name }} ({{ $mb->mitra }})
                                </h3>
                                <div class="text-xs text-[#5F5F5F] dark:text-[#A4A4FA] mt-0.5">
                                    Posisi: <strong class="text-[#151531] dark:text-white">{{ $mb->role_position }}</strong> | Durasi: {{ $mb->duration }}
                                </div>
                            </div>
                            <span class="px-2.5 py-1 rounded-lg font-bold text-[11px] border shrink-0 {{ $mb->status === 'approved' ? 'bg-emerald-50 dark:bg-emerald-950 text-[#26A559] dark:text-emerald-300 border-emerald-200 dark:border-emerald-700' : ($mb->status === 'rejected' ? 'bg-rose-50 dark:bg-rose-950 text-[#DD595A] dark:text-rose-200 border-rose-200 dark:border-rose-700' : 'bg-[#F0F0FE] dark:bg-[#252552] text-[#5353C6] dark:text-[#C3C3FC] border-[#E1E1FD] dark:border-[#3E3E94]') }}">
                                {{ $mb->status === 'approved' ? 'Disahkan (20 SKS Diinput ke KRS)' : ($mb->status === 'rejected' ? 'Perlu Perbaikan' : 'Menunggu Validasi Kaprodi') }}
                            </span>
                        </div>

                        <div class="p-3 rounded-lg bg-white dark:bg-[#171736] border border-[#EAECEF] dark:border-[#2A2A63] flex flex-wrap items-center justify-between gap-2">
                            <div class="flex items-center gap-2 text-[#151531] dark:text-[#E1E1FD]">
                                <x-icon name="document-text" class="w-4 h-4 text-[#6868F7] dark:text-[#A4A4FA]" />
                                <span>Lampiran Surat Penerimaan: <strong class="font-mono text-[#5353C6] dark:text-[#A4A4FA]">{{ $mb->acceptance_letter_path }}</strong></span>
                            </div>
                            <span class="text-[11px] text-[#26A559] dark:text-emerald-300 font-bold bg-emerald-50 dark:bg-emerald-950 px-2 py-0.5 rounded border border-emerald-200 dark:border-emerald-800">Terverifikasi Otentik</span>
                        </div>

                        <div class="space-y-1.5">
                            <div class="font-bold text-[#151531] dark:text-[#C3C3FC]">Rancangan 5 Mata Kuliah Ekivalensi / Konversi (20 SKS):</div>
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-2 text-xs">
                                <div class="p-2.5 rounded-lg bg-white dark:bg-[#171736] text-[#151531] dark:text-[#E1E1FD] border border-[#EAECEF] dark:border-[#2A2A63]">MBKM501 | Praktik Industri Telekomunikasi &amp; Awan (4 SKS)</div>
                                <div class="p-2.5 rounded-lg bg-white dark:bg-[#171736] text-[#151531] dark:text-[#E1E1FD] border border-[#EAECEF] dark:border-[#2A2A63]">MBKM502 | Proyek RPL Industri (6 SKS)</div>
                                <div class="p-2.5 rounded-lg bg-white dark:bg-[#171736] text-[#151531] dark:text-[#E1E1FD] border border-[#EAECEF] dark:border-[#2A2A63]">MBKM503 | Analisis &amp; Arsitektur Sistem Terapan (4 SKS)</div>
                                <div class="p-2.5 rounded-lg bg-white dark:bg-[#171736] text-[#151531] dark:text-[#E1E1FD] border border-[#EAECEF] dark:border-[#2A2A63]">MBKM504 | Komunikasi Profesional &amp; Budaya Kerja (3 SKS)</div>
                                <div class="p-2.5 rounded-lg bg-white dark:bg-[#171736] text-[#151531] dark:text-[#E1E1FD] border border-[#EAECEF] dark:border-[#2A2A63] sm:col-span-2">MBKM505 | Etika Profesi &amp; Tata Kelola Digital (3 SKS)</div>
                            </div>
                        </div>

                        @if($mb->rejection_note)
                            <div class="p-3 rounded-lg bg-rose-50 dark:bg-rose-950/40 border border-rose-200 dark:border-rose-800 text-[#151531] dark:text-rose-200 text-xs">
                                <strong>Catatan Perbaikan:</strong> {{ $mb->rejection_note }}
                            </div>
                        @endif

                        @if($isPending)
                            <div class="pt-3 border-t border-[#EAECEF] dark:border-[#2A2A63] flex flex-wrap items-center gap-2">
                                <button
                                    type="button"
                                    onclick="validateMbkmAction('{{ $mb->id }}', 'setuju', '{{ addslashes($mb->user->name) }}')"
                                    class="min-h-[40px] py-2 px-4 rounded-xl bg-[#26A559] hover:bg-emerald-700 text-white font-bold text-xs transition inline-flex items-center gap-1.5"
                                >
                                    <x-icon name="check-circle" class="w-4 h-4" />
                                    <span>Setujui &amp; Inputkan 20 SKS Konversi ke KRS</span>
                                </button>
                                <button
                                    type="button"
                                    onclick="promptRejectMbkm('{{ $mb->id }}', '{{ addslashes($mb->user->name) }}')"
                                    class="min-h-[40px] py-2 px-3.5 rounded-xl border border-rose-200 dark:border-rose-700 hover:bg-rose-50 dark:hover:bg-rose-950/40 text-[#DD595A] dark:text-rose-200 font-bold text-xs transition"
                                >
                                    Minta Perbaikan Berkas
                                </button>
                            </div>
                        @endif
                    </div>
                @empty
                    <div class="py-10 text-center text-[#5F5F5F] dark:text-[#A4A4FA] text-xs">
                        Tidak ada pengajuan program MBKM saat ini.
                    </div>
                @endforelse
            </div>
        </div>
    </div>

    <!-- 4. TAB 3: MANAJEMEN MASA KRS & MATA KULIAH -->
    <div id="kpView_krs_management" class="kp-view hidden space-y-6">

        <div class="surface-card rounded-2xl p-6 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div>
                <h2 class="text-base font-extrabold text-[#151531] dark:text-white">Kendali Pembukaan Masa Pengisian KRS</h2>
                <p class="text-xs text-[#5F5F5F] dark:text-[#A4A4FA] mt-0.5">Kaprodi mengendalikan pembukaan dan penutupan masa pengisian KRS setelah jadwal dan kuota disiapkan.</p>
            </div>
            <button
                type="button"
                onclick="toggleMasaKrs()"
                class="min-h-[42px] px-5 py-2.5 rounded-xl text-xs font-bold transition inline-flex items-center gap-2 shrink-0 {{ $isKrsOpen ? 'bg-amber-500 hover:bg-amber-600 text-[#151531]' : 'bg-[#26A559] hover:bg-emerald-700 text-white' }}"
            >
                <x-icon name="key" class="w-4 h-4" />
                <span>{{ $isKrsOpen ? 'Tutup Masa KRS' : 'Buka Masa KRS Sekarang' }}</span>
            </button>
        </div>

        <div class="surface-card rounded-2xl p-6 space-y-5">
            <div class="pb-3 border-b border-[#EAECEF] dark:border-[#2A2A63]">
                <h3 class="text-base font-extrabold text-[#151531] dark:text-white">Tambah Mata Kuliah &amp; Kuota</h3>
                <p class="text-xs text-[#5F5F5F] dark:text-[#A4A4FA]">Menambah mata kuliah beserta jadwal, ruang, dan kuotanya ke basis data SIAKAD</p>
            </div>

            <form onsubmit="handleStoreCourse(event)" class="space-y-4 text-xs">
                <div class="grid grid-cols-1 sm:grid-cols-4 gap-4">
                    <div>
                        <label for="addMkId" class="block font-bold text-[#151531] dark:text-[#C3C3FC] mb-1">ID Unik MK</label>
                        <input type="text" id="addMkId" required placeholder="Contoh: MK10" class="w-full min-h-[40px] px-3.5 py-2 rounded-xl border border-[#DEE2E6] dark:border-[#2A2A63] font-mono bg-white dark:bg-[#13132E] text-[#151531] dark:text-white" />
                    </div>
                    <div>
                        <label for="addMkCode" class="block font-bold text-[#151531] dark:text-[#C3C3FC] mb-1">Kode Mata Kuliah</label>
                        <input type="text" id="addMkCode" required placeholder="Contoh: IF24510" class="w-full min-h-[40px] px-3.5 py-2 rounded-xl border border-[#DEE2E6] dark:border-[#2A2A63] font-mono bg-white dark:bg-[#13132E] text-[#151531] dark:text-white" />
                    </div>
                    <div class="sm:col-span-2">
                        <label for="addMkName" class="block font-bold text-[#151531] dark:text-[#C3C3FC] mb-1">Nama Mata Kuliah</label>
                        <input type="text" id="addMkName" required placeholder="Contoh: Pemrograman Internet of Things" class="w-full min-h-[40px] px-3.5 py-2 rounded-xl border border-[#DEE2E6] dark:border-[#2A2A63] bg-white dark:bg-[#13132E] text-[#151531] dark:text-white" />
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-4 gap-4">
                    <div>
                        <label for="addMkSks" class="block font-bold text-[#151531] dark:text-[#C3C3FC] mb-1">Bobot SKS</label>
                        <input type="number" id="addMkSks" required min="1" max="6" value="3" class="w-full min-h-[40px] px-3.5 py-2 rounded-xl border border-[#DEE2E6] dark:border-[#2A2A63] bg-white dark:bg-[#13132E] text-[#151531] dark:text-white" />
                    </div>
                    <div>
                        <label for="addMkKelas" class="block font-bold text-[#151531] dark:text-[#C3C3FC] mb-1">Rombel Kelas</label>
                        <input type="text" id="addMkKelas" required value="IF 7B" class="w-full min-h-[40px] px-3.5 py-2 rounded-xl border border-[#DEE2E6] dark:border-[#2A2A63] bg-white dark:bg-[#13132E] text-[#151531] dark:text-white" />
                    </div>
                    <div>
                        <label for="addMkQuota" class="block font-bold text-[#151531] dark:text-[#C3C3FC] mb-1">Kapasitas Kursi (Kuota)</label>
                        <input type="number" id="addMkQuota" required min="10" max="100" value="40" class="w-full min-h-[40px] px-3.5 py-2 rounded-xl border border-[#DEE2E6] dark:border-[#2A2A63] bg-white dark:bg-[#13132E] text-[#151531] dark:text-white" />
                    </div>
                    <div>
                        <label for="addMkMandatory" class="block font-bold text-[#151531] dark:text-[#C3C3FC] mb-1">Sifat Mata Kuliah</label>
                        <select id="addMkMandatory" class="w-full min-h-[40px] px-3.5 py-2 rounded-xl border border-[#DEE2E6] dark:border-[#2A2A63] bg-white dark:bg-[#13132E] text-[#151531] dark:text-white">
                            <option value="1">Wajib</option>
                            <option value="0">Pilihan</option>
                        </select>
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-4 gap-4">
                    <div>
                        <label for="addMkDay" class="block font-bold text-[#151531] dark:text-[#C3C3FC] mb-1">Hari</label>
                        <select id="addMkDay" class="w-full min-h-[40px] px-3.5 py-2 rounded-xl border border-[#DEE2E6] dark:border-[#2A2A63] bg-white dark:bg-[#13132E] text-[#151531] dark:text-white">
                            <option value="Senin">Senin</option>
                            <option value="Selasa">Selasa</option>
                            <option value="Rabu">Rabu</option>
                            <option value="Kamis">Kamis</option>
                            <option value="Jumat">Jumat</option>
                        </select>
                    </div>
                    <div>
                        <label for="addMkStart" class="block font-bold text-[#151531] dark:text-[#C3C3FC] mb-1">Jam Mulai - Selesai</label>
                        <div class="flex items-center gap-1">
                            <input type="text" id="addMkStart" aria-label="Jam Mulai" value="09:30" class="w-1/2 min-h-[40px] px-2 py-2 rounded-xl border border-[#DEE2E6] dark:border-[#2A2A63] text-center font-mono bg-white dark:bg-[#13132E] text-[#151531] dark:text-white" />
                            <span class="text-[#868E96]">-</span>
                            <input type="text" id="addMkEnd" aria-label="Jam Selesai" value="12:00" class="w-1/2 min-h-[40px] px-2 py-2 rounded-xl border border-[#DEE2E6] dark:border-[#2A2A63] text-center font-mono bg-white dark:bg-[#13132E] text-[#151531] dark:text-white" />
                        </div>
                    </div>
                    <div>
                        <label for="addMkRoom" class="block font-bold text-[#151531] dark:text-[#C3C3FC] mb-1">Ruangan / Laboratorium</label>
                        <input type="text" id="addMkRoom" required value="Lab Rekayasa Perangkat Lunak" class="w-full min-h-[40px] px-3.5 py-2 rounded-xl border border-[#DEE2E6] dark:border-[#2A2A63] bg-white dark:bg-[#13132E] text-[#151531] dark:text-white" />
                    </div>
                    <div>
                        <label for="addMkLecturer" class="block font-bold text-[#151531] dark:text-[#C3C3FC] mb-1">Dosen Pengampu</label>
                        <input type="text" id="addMkLecturer" required value="Dr. Arik Kurniawati, S.Kom., M.T." class="w-full min-h-[40px] px-3.5 py-2 rounded-xl border border-[#DEE2E6] dark:border-[#2A2A63] bg-white dark:bg-[#13132E] text-[#151531] dark:text-white" />
                    </div>
                </div>

                <div class="pt-1">
                    <button type="submit" class="min-h-[42px] py-2.5 px-5 rounded-xl btn-primary-june font-bold text-xs inline-flex items-center gap-1.5">
                        <x-icon name="plus" class="w-4 h-4" />
                        <span>Simpan Mata Kuliah Baru</span>
                    </button>
                </div>
            </form>
        </div>

        <div class="surface-card rounded-2xl overflow-hidden">
            <div class="p-5 border-b border-[#EAECEF] dark:border-[#2A2A63] font-extrabold text-[#151531] dark:text-white text-sm">
                Daftar Mata Kuliah Terdaftar di SIAKAD
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs border-collapse">
                    <thead>
                        <tr class="bg-[#F7F7F8] dark:bg-[#13132E] border-b border-[#EAECEF] dark:border-[#2A2A63] text-[#151531] dark:text-[#C3C3FC] font-bold">
                            <th class="py-3 px-4">Kode &amp; Mata Kuliah</th>
                            <th class="py-3 px-3 text-center">SKS</th>
                            <th class="py-3 px-3">Kelas</th>
                            <th class="py-3 px-4">Jadwal &amp; Ruang</th>
                            <th class="py-3 px-4">Dosen Pengampu</th>
                            <th class="py-3 px-3 text-center">Kapasitas</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-[#EAECEF] dark:divide-[#2A2A63]">
                        @foreach($allCourses as $c)
                            <tr class="hover:bg-[#F7F7F8] dark:hover:bg-[#1D1D42]/40 transition">
                                <td class="py-3 px-4">
                                    <div class="font-bold text-[#151531] dark:text-white">{{ $c->name }}</div>
                                    <div class="font-mono text-[11px] font-bold text-[#6868F7] dark:text-[#A4A4FA] mt-0.5">{{ $c->code }}</div>
                                </td>
                                <td class="py-3 px-3 text-center font-bold text-[#151531] dark:text-white font-mono">{{ $c->sks }}</td>
                                <td class="py-3 px-3">
                                    @if(str_contains($c->kelas, 'IF 7C'))
                                        <span class="inline-flex px-2.5 py-1 rounded-lg font-bold text-xs bg-emerald-50 dark:bg-emerald-950 text-[#26A559] dark:text-emerald-300 border border-emerald-200 dark:border-emerald-700">{{ $c->kelas }}</span>
                                    @else
                                        <span class="inline-flex px-2.5 py-1 rounded-lg font-bold text-xs bg-[#F0F0FE] dark:bg-[#252552] text-[#5353C6] dark:text-[#C3C3FC] border border-[#E1E1FD] dark:border-[#3E3E94]">{{ $c->kelas }}</span>
                                    @endif
                                </td>
                                <td class="py-3 px-4 text-[#495057] dark:text-[#C3C3FC]">{{ $c->schedule }} ({{ $c->room }})</td>
                                <td class="py-3 px-4 text-[#151531] dark:text-[#E1E1FD]">{{ $c->lecturer }}</td>
                                <td class="py-3 px-3 text-center font-mono font-bold {{ $c->enrolled >= $c->quota ? 'text-[#DD595A] dark:text-rose-400' : 'text-[#151531] dark:text-white' }}">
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
            <div class="surface-card rounded-2xl p-6 space-y-4">
                <div class="flex items-center gap-2">
                    <x-icon name="building-office" class="w-5 h-5 text-[#6868F7] dark:text-[#A4A4FA]" />
                    <h2 class="font-extrabold text-sm text-[#151531] dark:text-white">Ketersediaan Laboratorium &amp; Ruang Kuliah</h2>
                </div>
                <div class="divide-y divide-[#EAECEF] dark:divide-[#2A2A63] text-xs">
                    @foreach($rooms as $r)
                        <div class="py-3 flex items-center justify-between gap-2">
                            <div>
                                <div class="font-bold text-[#151531] dark:text-white">{{ $r->name }}</div>
                                <div class="text-[11px] text-[#5F5F5F] dark:text-[#A4A4FA]">Kapasitas: {{ $r->capacity }} Kursi | Slot: {{ $r->slot }}</div>
                            </div>
                            <span class="px-2.5 py-0.5 rounded-lg text-[11px] font-bold bg-emerald-50 dark:bg-emerald-950 text-[#26A559] dark:text-emerald-300 border border-emerald-200 dark:border-emerald-800 shrink-0">
                                {{ $r->status }}
                            </span>
                        </div>
                    @endforeach
                </div>
            </div>

            <div class="surface-card rounded-2xl p-6 space-y-4">
                <div class="flex items-center gap-2">
                    <x-icon name="academic-cap" class="w-5 h-5 text-[#5353C6] dark:text-[#A4A4FA]" />
                    <h2 class="font-extrabold text-sm text-[#151531] dark:text-white">Beban Mengajar Dosen Pengampu S1 TI</h2>
                </div>
                <div class="divide-y divide-[#EAECEF] dark:divide-[#2A2A63] text-xs">
                    @foreach($lecturers as $l)
                        <div class="py-3 flex items-center justify-between gap-2">
                            <div>
                                <div class="font-bold text-[#151531] dark:text-white">{{ $l->name }}</div>
                                <div class="text-[11px] text-[#5F5F5F] dark:text-[#A4A4FA]">{{ $l->field }} | Beban: {{ $l->load }}</div>
                            </div>
                            <span class="px-2.5 py-0.5 rounded-lg text-[11px] font-bold bg-[#F0F0FE] dark:bg-[#252552] text-[#5353C6] dark:text-[#C3C3FC] border border-[#E1E1FD] dark:border-[#3E3E94] shrink-0">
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
        <div class="surface-card rounded-2xl p-6 space-y-4">
            <div class="flex items-center justify-between gap-3 pb-3 border-b border-[#EAECEF] dark:border-[#2A2A63]">
                <div>
                    <h2 class="text-base font-extrabold text-[#151531] dark:text-white">Audit Log Aktivitas Sistem &amp; Kaprodi</h2>
                    <p class="text-xs text-[#5F5F5F] dark:text-[#A4A4FA] mt-0.5">Rekam jejak keputusan evaluasi kuota, pembukaan kelas paralel, dan status masa KRS</p>
                </div>
                <span class="text-xs font-mono font-bold px-3 py-1 rounded-lg bg-[#F0F0FE] dark:bg-[#252552] text-[#5353C6] dark:text-[#C3C3FC] border border-[#E1E1FD] dark:border-[#3E3E94]">
                    {{ count($logs ?? []) }} Log
                </span>
            </div>

            <div class="space-y-3">
                @forelse($logs ?? [] as $log)
                    <div class="p-4 rounded-xl bg-[#F7F7F8] dark:bg-[#13132E] border border-[#EAECEF] dark:border-[#2A2A63] space-y-1 text-xs">
                        <div class="flex items-center justify-between gap-2">
                            <span class="font-bold text-[#151531] dark:text-white text-sm flex items-center gap-2">
                                <x-icon name="clipboard-document-list" class="w-4 h-4 text-[#6868F7] dark:text-[#A4A4FA]" />
                                <span>{{ $log->title }}</span>
                            </span>
                            <span class="text-[11px] text-[#5F5F5F] dark:text-[#A4A4FA] font-mono">{{ $log->created_at->diffForHumans() }}</span>
                        </div>
                        <p class="text-[#495057] dark:text-[#C3C3FC] leading-relaxed">{{ $log->detail }}</p>
                    </div>
                @empty
                    <div class="py-10 text-center text-[#5F5F5F] dark:text-[#A4A4FA] text-xs">Belum ada riwayat aktivitas sistem.</div>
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
            btn.classList.add('text-[#495057]', 'dark:text-[#C3C3FC]');
        });

        const targetView = document.getElementById('kpView_' + tab);
        const targetBtn = document.getElementById('kpNavBtn_' + tab);

        if (targetView) targetView.classList.remove('hidden');
        if (targetBtn) {
            targetBtn.classList.add('nav-item-active');
            targetBtn.classList.remove('text-[#495057]', 'dark:text-[#C3C3FC]');
        }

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
            confirmButtonColor: '#6868F7',
            cancelButtonColor: '#868E96',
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
                            confirmButtonColor: '#6868F7'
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
            confirmButtonColor: '#6868F7',
            cancelButtonColor: '#868E96',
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
                            confirmButtonColor: '#6868F7'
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
            confirmButtonColor: '#DD595A',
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
            title: 'Setujui MBKM & Konversi 20 SKS?',
            text: `Paket 20 SKS konversi program industri akan otomatis diinputkan ke KRS mahasiswa ${studentName}.`,
            icon: 'question',
            showCancelButton: true,
            confirmButtonColor: '#26A559',
            cancelButtonColor: '#868E96',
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
                            confirmButtonColor: '#26A559'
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
            title: 'Minta Perbaikan Berkas MBKM?',
            input: 'textarea',
            inputLabel: 'Catatan Kekurangan LoA / Berkas MBKM',
            inputPlaceholder: 'Contoh: Surat LoA belum mencantumkan jam kerja dan rincian modul industri...',
            showCancelButton: true,
            confirmButtonColor: '#DD595A',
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
                    confirmButtonColor: '#6868F7'
                }).then(() => window.location.reload());
            } else {
                Swal.fire('Gagal!', data.message, 'error');
            }
        });
    }
</script>
@endsection
