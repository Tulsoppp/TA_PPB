@extends('layouts.app', ['title' => 'Portal Dosen Wali | SIAKAD KRS UTM'])

@section('content')
<div class="space-y-6 animate-view">

    <!-- Compact Page Header (June Style) -->
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
        <div class="space-y-1">
            <span class="june-tag">
                <span class="w-4 h-4 rounded-md bg-[#6868F7] text-white inline-flex items-center justify-center">
                    <x-icon name="clipboard-check" class="w-2.5 h-2.5" />
                </span>
                <span>Portal Dosen Wali · Validasi ACC</span>
            </span>
            <h1 class="text-xl sm:text-2xl font-extrabold tracking-tight text-[#151531] dark:text-white">
                {{ $user->name }}
            </h1>
            <p class="text-xs sm:text-sm text-[#5F5F5F] dark:text-[#A4A4FA] mt-0.5">
                Dosen Pembimbing Akademik | NIP. <span class="font-mono font-semibold">{{ $user->identifier }}</span> | Kelas Perwalian IF 7B
            </p>
        </div>
        <div class="flex items-center gap-2.5">
            <button type="button" onclick="switchAdvisorTab('queue')" class="min-h-[44px] btn-primary-june px-4 py-2.5 rounded-xl font-bold text-xs flex items-center gap-2">
                <x-icon name="clipboard-check" class="w-4 h-4" />
                <span>Antrean Pengesahan (ACC)</span>
            </button>
        </div>
    </div>

    <!-- 1. TOP SUMMARY CARDS (June Pure White & Airy Metric Tiles) -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 w-full">

        <!-- Card 1: Advisees Count -->
        <div class="surface-card rounded-2xl p-5 flex flex-col justify-between space-y-4">
            <div class="flex items-center justify-between">
                <div class="flex items-center gap-2.5 font-bold text-[#151531] dark:text-white text-sm">
                    <div class="w-8 h-8 rounded-lg bg-[#F0F0FE] dark:bg-[#252552] text-[#6868F7] dark:text-[#A4A4FA] flex items-center justify-center">
                        <x-icon name="users" class="w-4 h-4" />
                    </div>
                    <span>Mahasiswa Bimbingan</span>
                </div>
                <x-icon name="chevron-right" class="w-4 h-4 text-[#ADB5BD]" />
            </div>

            <div>
                <div class="text-xs font-medium text-[#5F5F5F] dark:text-[#A4A4FA]">Kelas Perwalian IF 7B</div>
                <div class="text-3xl font-extrabold text-[#151531] dark:text-white mt-0.5 tracking-tight font-mono tabular-nums">
                    {{ $stats['total'] }} <span class="text-xs font-sans font-semibold text-[#5F5F5F] dark:text-[#A4A4FA]">Mahasiswa</span>
                </div>
            </div>

            <div class="pt-3 border-t border-[#EAECEF] dark:border-[#2A2A63] flex items-center justify-between text-xs text-[#495057] dark:text-[#C3C3FC]">
                <span>Dosen Wali</span>
                <span class="font-bold text-[#151531] dark:text-white truncate max-w-[140px]">{{ $user->name }}</span>
            </div>
        </div>

        <!-- Card 2: Pending ACC Queue -->
        <div class="surface-card rounded-2xl p-5 flex flex-col justify-between space-y-4">
            <div class="flex items-center justify-between">
                <div class="flex items-center gap-2.5 font-bold text-[#151531] dark:text-white text-sm">
                    <div class="w-8 h-8 rounded-lg bg-amber-50 dark:bg-amber-950/60 text-amber-700 dark:text-amber-300 flex items-center justify-center">
                        <x-icon name="clipboard-check" class="w-4 h-4" />
                    </div>
                    <span>Antrean Pengesahan (ACC)</span>
                </div>
                <x-icon name="chevron-right" class="w-4 h-4 text-[#ADB5BD]" />
            </div>

            <div>
                <div class="text-xs font-medium text-[#5F5F5F] dark:text-[#A4A4FA]">Pengajuan Siap Divalidasi</div>
                <div class="text-3xl font-extrabold text-amber-600 dark:text-amber-400 mt-0.5 tracking-tight font-mono tabular-nums">
                    {{ $stats['pending'] }} <span class="text-xs font-sans font-semibold text-[#5F5F5F] dark:text-[#A4A4FA]">Berkas</span>
                </div>
            </div>

            <div class="pt-3 border-t border-[#EAECEF] dark:border-[#2A2A63] flex items-center justify-between text-xs text-[#495057] dark:text-[#C3C3FC]">
                <span>Perlu Revisi</span>
                <span class="font-bold text-[#DD595A] dark:text-rose-400">{{ $stats['revision'] }} Mahasiswa</span>
            </div>
        </div>

        <!-- Card 3: Validation Rate Progress -->
        <div class="surface-card rounded-2xl p-5 flex flex-col justify-between space-y-4">
            <div class="flex items-center justify-between">
                <div class="flex items-center gap-2.5 font-bold text-[#151531] dark:text-white text-sm">
                    <div class="w-8 h-8 rounded-lg bg-emerald-50 dark:bg-emerald-950/60 text-[#26A559] dark:text-emerald-300 flex items-center justify-center">
                        <x-icon name="check-circle" class="w-4 h-4" />
                    </div>
                    <span>KRS Disahkan (ACC)</span>
                </div>
                <x-icon name="chevron-right" class="w-4 h-4 text-[#ADB5BD]" />
            </div>

            <div>
                <div class="text-xs font-medium text-[#5F5F5F] dark:text-[#A4A4FA]">End Event: KRS Final ACC</div>
                <div class="text-3xl font-extrabold text-[#26A559] dark:text-emerald-400 mt-0.5 tracking-tight font-mono tabular-nums">
                    {{ $stats['approved'] }} <span class="text-xs font-sans font-semibold text-[#5F5F5F] dark:text-[#A4A4FA]">Mahasiswa</span>
                </div>
            </div>

            <div class="pt-3 border-t border-[#EAECEF] dark:border-[#2A2A63] flex items-center justify-between text-xs">
                @php
                    $rate = min(100, round(($stats['approved'] / max(1, $stats['total'])) * 100));
                @endphp
                <span class="font-medium text-[#495057] dark:text-[#C3C3FC]">Progress Validasi</span>
                <span class="font-bold text-[#26A559] dark:text-emerald-400 font-mono">{{ $rate }}% Tuntas</span>
            </div>
        </div>

        <!-- Card 4: Form Bimbingan Status -->
        <div class="surface-card rounded-2xl p-5 flex flex-col justify-between space-y-4">
            <div class="flex items-center justify-between">
                <div class="flex items-center gap-2.5 font-bold text-[#151531] dark:text-white text-sm">
                    <div class="w-8 h-8 rounded-lg bg-[#E1E1FD] dark:bg-[#2A2A63] text-[#5353C6] dark:text-[#C3C3FC] flex items-center justify-center">
                        <x-icon name="document-text" class="w-4 h-4" />
                    </div>
                    <span>Arsip Form Bimbingan</span>
                </div>
                <x-icon name="chevron-right" class="w-4 h-4 text-[#ADB5BD]" />
            </div>

            <div>
                <div class="text-xs font-medium text-[#5F5F5F] dark:text-[#A4A4FA]">Dokumen Lengkap &amp; Diarsipkan</div>
                <div class="text-3xl font-extrabold text-[#6868F7] dark:text-[#8686F9] mt-0.5 tracking-tight font-mono tabular-nums">
                    {{ $stats['bimbingan_verified'] }} <span class="text-xs font-sans font-semibold text-[#5F5F5F] dark:text-[#A4A4FA]">Arsip</span>
                </div>
            </div>

            <div class="pt-3 border-t border-[#EAECEF] dark:border-[#2A2A63] flex items-center justify-between text-xs text-[#495057] dark:text-[#C3C3FC]">
                <span>Total Bimbingan</span>
                <span class="font-bold text-[#151531] dark:text-white">{{ $stats['total'] }} Mahasiswa</span>
            </div>
        </div>

    </div>

    <!-- 2. TAB 1: ANTREAN VALIDASI & PENGESAHAN KRS -->
    <div id="dsnView_queue" class="dsn-view space-y-6">
        <div class="surface-card rounded-2xl overflow-hidden">
            <div class="p-5 border-b border-[#EAECEF] dark:border-[#2A2A63] flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                <div>
                    <h2 class="text-base font-extrabold text-[#151531] dark:text-white">Daftar Mahasiswa Bimbingan (KRS ACC)</h2>
                    <p class="text-xs text-[#5F5F5F] dark:text-[#A4A4FA] mt-0.5">Cari nama atau NIM mahasiswa bimbingan untuk meninjau KRS, memberi wejangan, dan melakukan pengesahan.</p>
                </div>
                <div class="w-full sm:w-64 relative">
                    <label for="adviseeSearchInput" class="sr-only">Cari Nama atau NIM</label>
                    <input
                        type="text"
                        id="adviseeSearchInput"
                        onkeyup="searchAdvisees()"
                        placeholder="Cari Nama atau NIM..."
                        class="w-full min-h-[40px] pl-9 pr-3 py-2 rounded-xl border border-[#DEE2E6] dark:border-[#2A2A63] text-xs font-semibold bg-white dark:bg-[#13132E] text-[#151531] dark:text-white"
                    />
                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-[#868E96]">
                        <x-icon name="magnifying-glass" class="w-4 h-4" />
                    </div>
                </div>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs border-collapse">
                    <thead>
                        <tr class="bg-[#F7F7F8] dark:bg-[#13132E] border-b border-[#EAECEF] dark:border-[#2A2A63] text-[#151531] dark:text-[#C3C3FC] font-bold">
                            <th class="py-3 px-4">Identitas Mahasiswa</th>
                            <th class="py-3 px-3 text-center">IPK / IPS</th>
                            <th class="py-3 px-3 text-center">Beban SKS</th>
                            <th class="py-3 px-3">Jalur &amp; Status Form</th>
                            <th class="py-3 px-3">Status Pengesahan</th>
                            <th class="py-3 px-4 text-center">Tindakan Review</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-[#EAECEF] dark:divide-[#2A2A63]" id="adviseeTableBody">
                        @foreach($advisees as $adv)
                            @php
                                $k = $adv->krs;
                                $p = $adv->advisingProgress;
                                $kStatus = $k->status ?? 'draft';
                                $sksTotal = $k ? $k->courses->sum('sks') : 0;
                            @endphp
                            <tr class="hover:bg-[#F7F7F8] dark:hover:bg-[#1D1D42]/40 transition advisee-row" data-name="{{ strtolower($adv->name) }}" data-nim="{{ $adv->identifier }}">
                                <td class="py-3.5 px-4">
                                    <div class="font-bold text-[#151531] dark:text-white text-sm">{{ $adv->name }}</div>
                                    <div class="text-xs text-[#5F5F5F] dark:text-[#A4A4FA] font-mono mt-1 flex flex-wrap items-center gap-2">
                                        <span>{{ $adv->identifier }}</span>
                                        <span class="inline-flex items-center px-2 py-0.5 rounded-md font-bold text-[11px] bg-[#F0F0FE] dark:bg-[#252552] text-[#5353C6] dark:text-[#C3C3FC] border border-[#E1E1FD] dark:border-[#3E3E94]">Kelas {{ $adv->kelas }}</span>
                                    </div>
                                </td>
                                <td class="py-3.5 px-3 text-center">
                                    <div class="font-mono font-bold text-[#151531] dark:text-white">{{ number_format($adv->ipk, 2) }}</div>
                                    <div class="text-[11px] text-[#5F5F5F] dark:text-[#A4A4FA]">IPS: {{ number_format($adv->ips, 2) }}</div>
                                </td>
                                <td class="py-3.5 px-3 text-center">
                                    <span class="font-mono font-bold text-[#5353C6] dark:text-[#C3C3FC] bg-[#F0F0FE] dark:bg-[#252552] border border-[#E1E1FD] dark:border-[#3E3E94] px-2.5 py-1 rounded-lg">
                                        {{ $sksTotal }} / {{ $adv->max_sks }} SKS
                                    </span>
                                </td>
                                <td class="py-3.5 px-3">
                                    <div class="flex flex-wrap items-center gap-1.5">
                                        <span class="px-2 py-0.5 rounded text-[11px] font-bold uppercase {{ ($k->path ?? 'reguler') === 'mbkm' ? 'bg-[#E1E1FD] dark:bg-[#2A2A63] text-[#3E3E94] dark:text-[#C3C3FC]' : 'bg-[#F7F7F8] dark:bg-[#1D1D42] text-[#495057] dark:text-[#E1E1FD] border border-[#EAECEF] dark:border-[#2A2A63]' }}">
                                            {{ $k->path ?? 'Reguler' }}
                                        </span>
                                        @if($p && $p->document_status === 'verified_archived')
                                            <span class="px-2 py-0.5 rounded text-[11px] font-bold bg-emerald-50 dark:bg-emerald-950 text-[#26A559] dark:text-emerald-300 border border-emerald-200 dark:border-emerald-800">Form Lengkap</span>
                                        @else
                                            <span class="px-2 py-0.5 rounded text-[11px] font-bold bg-amber-50 dark:bg-amber-950 text-amber-800 dark:text-amber-200 border border-amber-200 dark:border-amber-800">Form Belum Cek</span>
                                        @endif
                                    </div>
                                </td>
                                <td class="py-3.5 px-3">
                                    @php
                                        $badgeClass = [
                                            'draft' => 'bg-[#F7F7F8] dark:bg-[#1D1D42] text-[#495057] dark:text-[#E1E1FD] border-[#EAECEF] dark:border-[#2A2A63]',
                                            'submitted' => 'bg-amber-50 dark:bg-amber-950 text-amber-800 dark:text-amber-200 border-amber-200 dark:border-amber-700',
                                            'approved' => 'bg-emerald-50 dark:bg-emerald-950 text-[#26A559] dark:text-emerald-300 border-emerald-200 dark:border-emerald-700',
                                            'revision' => 'bg-rose-50 dark:bg-rose-950 text-[#DD595A] dark:text-rose-200 border-rose-200 dark:border-rose-700',
                                        ];
                                        $label = [
                                            'draft' => 'Draf (Belum Diajukan)',
                                            'submitted' => 'Menunggu ACC',
                                            'approved' => 'Telah Di-ACC (Resmi)',
                                            'revision' => 'Minta Revisi',
                                        ];
                                    @endphp
                                    <span class="inline-block text-[11px] font-bold px-2.5 py-0.5 rounded-lg border {{ $badgeClass[$kStatus] ?? 'bg-[#F7F7F8] text-[#151531]' }}">
                                        {{ $label[$kStatus] ?? $kStatus }}
                                    </span>
                                </td>
                                <td class="py-3.5 px-4 text-center">
                                    <button
                                        type="button"
                                        onclick="openReviewModal('{{ $adv->id }}')"
                                        class="min-h-[38px] px-3.5 py-1.5 rounded-xl btn-primary-june font-bold text-xs inline-flex items-center justify-center gap-1.5"
                                    >
                                        <x-icon name="clipboard-check" class="w-3.5 h-3.5" />
                                        <span>Tinjau KRS</span>
                                    </button>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- 3. TAB 2: PEMERIKSAAN FORM BIMBINGAN -->
    <div id="dsnView_bimbingan" class="dsn-view hidden space-y-6">
        <div class="surface-card rounded-2xl p-6 space-y-5">
            <div>
                <h2 class="text-base font-extrabold text-[#151531] dark:text-white">Pemeriksaan Form Progress Bimbingan Mahasiswa</h2>
                <p class="text-xs text-[#5F5F5F] dark:text-[#A4A4FA] mt-0.5">Periksa kelengkapan berkas bimbingan hard file dan digital sebelum mengarsipkan atau meminta kelengkapan.</p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                @foreach($advisees as $adv)
                    @php
                        $p = $adv->advisingProgress;
                        $isComplete = $p && $p->document_status === 'verified_archived';
                    @endphp
                    <div class="p-5 rounded-xl border {{ $isComplete ? 'border-emerald-300 dark:border-emerald-700 bg-emerald-50/40 dark:bg-emerald-950/20' : 'border-[#EAECEF] dark:border-[#2A2A63] bg-[#F7F7F8] dark:bg-[#13132E]' }} space-y-3 text-xs">
                        <div class="flex items-start justify-between gap-2">
                            <div>
                                <h3 class="font-extrabold text-[#151531] dark:text-white text-sm">{{ $adv->name }}</h3>
                                <div class="font-mono text-[11px] text-[#5F5F5F] dark:text-[#A4A4FA] mt-1 flex flex-wrap items-center gap-1.5">
                                    <span>{{ $adv->identifier }}</span>
                                    <span>|</span>
                                    <span class="font-bold text-[#6868F7] dark:text-[#A4A4FA]">Kelas {{ $adv->kelas }}</span>
                                    <span>|</span>
                                    <span>Semester {{ $adv->semester }} (SKS: {{ $p->sks_completed ?? 88 }})</span>
                                </div>
                            </div>
                            <span class="px-2.5 py-1 rounded-lg font-bold text-[11px] border {{ $isComplete ? 'bg-emerald-50 dark:bg-emerald-950 text-[#26A559] dark:text-emerald-300 border-emerald-200 dark:border-emerald-700' : 'bg-amber-50 dark:bg-amber-950 text-amber-800 dark:text-amber-200 border-amber-200 dark:border-amber-700' }}">
                                {{ $isComplete ? 'Arsip Lengkap' : 'Menunggu Verifikasi' }}
                            </span>
                        </div>

                        <div class="p-4 rounded-xl bg-white dark:bg-[#171736] border border-[#EAECEF] dark:border-[#2A2A63] space-y-2 text-[#151531] dark:text-[#F8F9FA]">
                            <div class="leading-relaxed">
                                <strong class="text-[#5353C6] dark:text-[#A4A4FA]">Rencana Studi &amp; TA:</strong>
                                <span class="ml-1">{{ $p->study_plan_notes ?? 'Belum mengisi rencana studi.' }}</span>
                            </div>
                            <div class="leading-relaxed">
                                <strong class="text-[#5353C6] dark:text-[#A4A4FA]">Kendala Perkuliahan:</strong>
                                <span class="ml-1">{{ $p->obstacles_encountered ?? 'Tidak ada kendala dicatat.' }}</span>
                            </div>
                            <div class="text-[11px] text-[#5F5F5F] dark:text-[#A4A4FA] pt-2 flex items-center gap-2 border-t border-[#EAECEF] dark:border-[#2A2A63]">
                                <span class="font-bold">Metode Diinginkan:</span>
                                <span class="px-2 py-0.5 rounded-md font-bold uppercase bg-[#F0F0FE] dark:bg-[#252552] text-[#5353C6] dark:text-[#C3C3FC] border border-[#E1E1FD] dark:border-[#3E3E94]">
                                    {{ $p->method ?? 'offline' }}
                                </span>
                            </div>
                        </div>

                        @if($p && $p->advisor_feedback)
                            <div class="p-3 rounded-xl bg-emerald-50 dark:bg-emerald-950/40 border border-emerald-200 dark:border-emerald-700 text-[#151531] dark:text-emerald-200 text-xs">
                                <strong>Feedback Dosen:</strong> {{ $p->advisor_feedback }}
                            </div>
                        @endif

                        <div class="flex flex-wrap items-center gap-2 pt-1">
                            @if(!$isComplete)
                                <button
                                    type="button"
                                    onclick="verifyBimbingan('{{ $adv->id }}', 'complete', '{{ addslashes($adv->name) }}')"
                                    class="flex-1 min-h-[40px] py-2 px-3 rounded-xl bg-[#26A559] hover:bg-emerald-700 text-white font-bold text-xs transition inline-flex items-center justify-center gap-1.5"
                                >
                                    <x-icon name="check-circle" class="w-4 h-4" />
                                    <span>Tandai Lengkap &amp; Simpan Arsip</span>
                                </button>
                                <button
                                    type="button"
                                    onclick="promptIncompleteBimbingan('{{ $adv->id }}', '{{ addslashes($adv->name) }}')"
                                    class="min-h-[40px] py-2 px-3.5 rounded-xl border border-rose-200 dark:border-rose-700 bg-rose-50 dark:bg-rose-950/40 hover:bg-rose-100 dark:hover:bg-rose-900/50 text-[#DD595A] dark:text-rose-200 font-bold text-xs transition"
                                >
                                    Minta Lengkapi
                                </button>
                            @else
                                <div class="w-full text-center py-2 text-[#26A559] dark:text-emerald-300 font-bold text-xs bg-emerald-50 dark:bg-emerald-950/50 border border-emerald-200 dark:border-emerald-700 rounded-xl">
                                    Dokumen telah diverifikasi dan tersimpan sebagai arsip resmi
                                </div>
                            @endif
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>

    <!-- 4. TAB 3: PENJADWALAN PERWALIAN SIAKAD -->
    <div id="dsnView_schedule" class="dsn-view hidden space-y-6">
        <div class="max-w-2xl surface-card rounded-2xl p-6 space-y-5">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 rounded-xl bg-[#F0F0FE] dark:bg-[#252552] text-[#6868F7] dark:text-[#A4A4FA] flex items-center justify-center shrink-0">
                    <x-icon name="calendar" class="w-5 h-5" />
                </div>
                <div>
                    <h2 class="text-base font-extrabold text-[#151531] dark:text-white leading-tight">Penjadwalan Perwalian SIAKAD</h2>
                    <p class="text-xs text-[#5F5F5F] dark:text-[#A4A4FA] mt-0.5">Input jadwal &amp; metode langsung ke sistem. SIAKAD otomatis menyiarkan pengumuman resmi ke mahasiswa.</p>
                </div>
            </div>

            <form onsubmit="saveScheduleForm(event)" class="space-y-4">
                <div>
                    <label for="schedTitle" class="block text-xs font-bold text-[#151531] dark:text-[#C3C3FC] mb-1">Judul / Agenda Perwalian</label>
                    <input
                        type="text"
                        id="schedTitle"
                        required
                        value="{{ $schedule->title ?? 'Perwalian Akademik Pengesahan KRS Semester Gasal 2026/2027' }}"
                        class="w-full min-h-[42px] px-3.5 py-2 rounded-xl border border-[#DEE2E6] dark:border-[#2A2A63] text-xs font-semibold bg-white dark:bg-[#13132E] text-[#151531] dark:text-white"
                    />
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label for="schedDate" class="block text-xs font-bold text-[#151531] dark:text-[#C3C3FC] mb-1">Hari &amp; Tanggal Pelaksanaan</label>
                        <input
                            type="text"
                            id="schedDate"
                            required
                            value="{{ $schedule->schedule_date ?? 'Senin - Rabu, 10 - 12 November 2026' }}"
                            class="w-full min-h-[42px] px-3.5 py-2 rounded-xl border border-[#DEE2E6] dark:border-[#2A2A63] text-xs font-semibold bg-white dark:bg-[#13132E] text-[#151531] dark:text-white"
                        />
                    </div>
                    <div>
                        <label for="schedTime" class="block text-xs font-bold text-[#151531] dark:text-[#C3C3FC] mb-1">Rentang Jam / Sesi</label>
                        <input
                            type="text"
                            id="schedTime"
                            required
                            value="{{ $schedule->time_range ?? '09.00 - 15.00 WIB' }}"
                            class="w-full min-h-[42px] px-3.5 py-2 rounded-xl border border-[#DEE2E6] dark:border-[#2A2A63] text-xs font-semibold bg-white dark:bg-[#13132E] text-[#151531] dark:text-white"
                        />
                    </div>
                </div>

                <div>
                    <label for="schedMethod" class="block text-xs font-bold text-[#151531] dark:text-[#C3C3FC] mb-1">Metode Perwalian</label>
                    <select id="schedMethod" class="w-full min-h-[42px] px-3.5 py-2 rounded-xl border border-[#DEE2E6] dark:border-[#2A2A63] text-xs font-semibold bg-white dark:bg-[#13132E] text-[#151531] dark:text-white">
                        <option value="both" {{ ($schedule->method ?? 'both') === 'both' ? 'selected' : '' }}>Hybrid (Tatap Muka &amp; Daring Tersedia)</option>
                        <option value="offline" {{ ($schedule->method ?? 'both') === 'offline' ? 'selected' : '' }}>Hanya Tatap Muka (Offline di Kampus)</option>
                        <option value="online" {{ ($schedule->method ?? 'both') === 'online' ? 'selected' : '' }}>Hanya Daring (Online via Google Meet)</option>
                    </select>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label for="schedOffline" class="block text-xs font-bold text-[#151531] dark:text-[#C3C3FC] mb-1">Lokasi Tatap Muka</label>
                        <input
                            type="text"
                            id="schedOffline"
                            value="{{ $schedule->location_offline ?? 'Ruang Dosen F-203, Gedung Fakultas Teknik UTM' }}"
                            class="w-full min-h-[42px] px-3.5 py-2 rounded-xl border border-[#DEE2E6] dark:border-[#2A2A63] text-xs font-semibold bg-white dark:bg-[#13132E] text-[#151531] dark:text-white"
                        />
                    </div>
                    <div>
                        <label for="schedOnline" class="block text-xs font-bold text-[#151531] dark:text-[#C3C3FC] mb-1">Tautan Daring (Online Meeting)</label>
                        <input
                            type="text"
                            id="schedOnline"
                            value="{{ $schedule->link_online ?? 'https://meet.google.com/utm-krs-wali' }}"
                            class="w-full min-h-[42px] px-3.5 py-2 rounded-xl border border-[#DEE2E6] dark:border-[#2A2A63] text-xs font-semibold bg-white dark:bg-[#13132E] text-[#151531] dark:text-white"
                        />
                    </div>
                </div>

                <div>
                    <label for="schedNotes" class="block text-xs font-bold text-[#151531] dark:text-[#C3C3FC] mb-1">Instruksi / Catatan Khusus untuk Mahasiswa</label>
                    <textarea id="schedNotes" rows="2" class="w-full px-3.5 py-2.5 rounded-xl border border-[#DEE2E6] dark:border-[#2A2A63] text-xs bg-white dark:bg-[#13132E] text-[#151531] dark:text-white">{{ $schedule->notes ?? 'Harap mahasiswa mengisi Form Progress Bimbingan Akademik digital, mencetak hard file form bimbingan, dan membawa draf KRS saat perwalian.' }}</textarea>
                </div>

                <div class="pt-1">
                    <button type="submit" class="w-full min-h-[44px] py-2.5 px-4 rounded-xl btn-primary-june font-bold text-xs flex items-center justify-center gap-2">
                        <x-icon name="paper-airplane" class="w-4 h-4" />
                        <span>Simpan Jadwal &amp; Siarkan Pengumuman ke Mahasiswa</span>
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- 5. TAB 4: MONITORING KELAS & KUOTA -->
    <div id="dsnView_monitoring" class="dsn-view hidden space-y-6">
        <div class="surface-card rounded-2xl p-6 space-y-4">
            <div>
                <h2 class="text-base font-extrabold text-[#151531] dark:text-white">Monitoring Kapasitas Kelas &amp; Kuota Mata Kuliah</h2>
                <p class="text-xs text-[#5F5F5F] dark:text-[#A4A4FA] mt-0.5">Pemantauan keterisian rombongan belajar kelas perwalian IF 7B</p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                @foreach($courses as $c)
                    @php
                        $isFull = $c->enrolled >= $c->quota;
                    @endphp
                    <div class="p-4 rounded-xl border {{ $isFull ? 'border-rose-300 dark:border-rose-700 bg-rose-50/40 dark:bg-rose-950/20' : 'border-[#EAECEF] dark:border-[#2A2A63] bg-[#F7F7F8] dark:bg-[#13132E]' }} space-y-2 text-xs">
                        <div class="flex items-start justify-between gap-2">
                            <div>
                                <span class="font-mono text-[11px] text-[#6868F7] dark:text-[#A4A4FA] font-bold">{{ $c->code }}</span>
                                <h3 class="font-bold text-[#151531] dark:text-white leading-snug">{{ $c->name }}</h3>
                            </div>
                            <span class="px-2 py-0.5 rounded text-[11px] font-bold shrink-0 {{ $isFull ? 'bg-rose-50 dark:bg-rose-950 text-[#DD595A] dark:text-rose-200 border border-rose-200 dark:border-rose-800' : 'bg-[#F0F0FE] dark:bg-[#252552] text-[#5353C6] dark:text-[#C3C3FC] border border-[#E1E1FD] dark:border-[#3E3E94]' }}">
                                {{ $c->enrolled }}/{{ $c->quota }}
                            </span>
                        </div>
                        <div class="text-[11px] text-[#5F5F5F] dark:text-[#C3C3FC]">{{ $c->schedule }} ({{ $c->room }})</div>
                        <div class="w-full june-progress-track h-1.5">
                            <div class="h-1.5 rounded-full {{ $isFull ? 'bg-[#DD595A]' : 'june-progress-fill' }}" style="width: {{ min(100, round(($c->enrolled/$c->quota)*100)) }}%"></div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>

</div>

<!-- REVIEW & ACC KRS MODAL DIALOG -->
<div id="reviewModal" role="dialog" aria-modal="true" aria-labelledby="revStudentName" class="fixed inset-0 bg-[#151531]/60 backdrop-blur-sm z-50 hidden items-center justify-center p-4">
    <div class="surface-card rounded-2xl max-w-3xl w-full max-h-[92vh] flex flex-col shadow-xl overflow-hidden animate-view">
        <div class="px-6 py-4 border-b border-[#EAECEF] dark:border-[#2A2A63] flex items-center justify-between">
            <div class="flex items-center gap-3">
                <div class="w-9 h-9 rounded-xl bg-[#6868F7] text-white flex items-center justify-center shrink-0">
                    <x-icon name="clipboard-check" class="w-5 h-5" />
                </div>
                <div>
                    <h3 class="font-extrabold text-sm text-[#151531] dark:text-white" id="revStudentName">Nama Mahasiswa</h3>
                    <p class="text-xs text-[#5F5F5F] dark:text-[#A4A4FA]" id="revStudentMeta">NIM | Kelas</p>
                </div>
            </div>
            <button type="button" onclick="closeReviewModal()" aria-label="Tutup Review KRS" class="min-w-[40px] min-h-[40px] flex items-center justify-center rounded-xl text-[#5F5F5F] dark:text-[#C3C3FC] hover:bg-[#F7F7F8] dark:hover:bg-[#1D1D42]">
                <x-icon name="x-mark" class="w-5 h-5" />
            </button>
        </div>

        <div class="flex-1 overflow-y-auto p-6 space-y-5 text-xs">
            <div class="grid grid-cols-2 sm:grid-cols-4 gap-3 p-4 rounded-xl bg-[#F7F7F8] dark:bg-[#13132E] border border-[#EAECEF] dark:border-[#2A2A63] text-center">
                <div>
                    <span class="text-[#5F5F5F] dark:text-[#A4A4FA] text-[11px] block font-bold">IPK Kumulatif</span>
                    <strong class="font-mono text-base text-[#151531] dark:text-white" id="revIpk">3.78</strong>
                </div>
                <div>
                    <span class="text-[#5F5F5F] dark:text-[#A4A4FA] text-[11px] block font-bold">IPS Terakhir</span>
                    <strong class="font-mono text-base text-[#151531] dark:text-white" id="revIps">3.82</strong>
                </div>
                <div>
                    <span class="text-[#5F5F5F] dark:text-[#A4A4FA] text-[11px] block font-bold">Beban SKS</span>
                    <strong class="font-mono text-base text-[#6868F7] dark:text-[#A4A4FA]" id="revTotalSks">18 SKS</strong>
                </div>
                <div>
                    <span class="text-[#5F5F5F] dark:text-[#A4A4FA] text-[11px] block font-bold">Status UKT</span>
                    <strong class="text-[#26A559] dark:text-emerald-400 text-xs font-bold block mt-1">Lunas (Valid)</strong>
                </div>
            </div>

            <div class="space-y-2">
                <div class="font-bold text-[#151531] dark:text-[#C3C3FC]">Daftar Mata Kuliah dalam KRS:</div>
                <div class="divide-y divide-[#EAECEF] dark:divide-[#2A2A63] border border-[#EAECEF] dark:border-[#2A2A63] rounded-xl overflow-hidden" id="revCoursesList">
                    <!-- Populated via JS -->
                </div>
            </div>

            <div class="p-4 rounded-xl bg-[#F0F0FE] dark:bg-[#1D1D42] border border-[#E1E1FD] dark:border-[#3E3E94] space-y-1.5" id="revProgressBox">
                <div class="font-bold text-[#151531] dark:text-[#C3C3FC] flex items-center justify-between gap-2">
                    <span>Catatan Form Progress Bimbingan Mahasiswa:</span>
                    <span id="revDocStatusBadge" class="text-[11px] px-2 py-0.5 rounded font-bold bg-emerald-50 dark:bg-emerald-950 text-[#26A559] dark:text-emerald-300 border border-emerald-200 dark:border-emerald-800">Lengkap</span>
                </div>
                <p class="text-xs text-[#495057] dark:text-[#E1E1FD]" id="revStudyNotes">-</p>
            </div>

            <div class="space-y-1.5">
                <label for="revAdvisorNote" class="block font-bold text-[#151531] dark:text-[#C3C3FC]">Wejangan / Arahan Pembimbing Akademik:</label>
                <textarea
                    id="revAdvisorNote"
                    rows="3"
                    placeholder="Tuliskan arahan, motivasi, atau wejangan akademik untuk mahasiswa bimbingan..."
                    class="w-full px-3.5 py-2.5 rounded-xl border border-[#DEE2E6] dark:border-[#2A2A63] text-xs bg-white dark:bg-[#13132E] text-[#151531] dark:text-white"
                >KRS telah ditinjau dan disetujui sesuai rencana studi. Pertahankan prestasi dan fokus pada capaian pembelajaran semester 5.</textarea>
            </div>
        </div>

        <div class="px-6 py-4 border-t border-[#EAECEF] dark:border-[#2A2A63] flex flex-wrap items-center justify-between gap-3">
            <button type="button" onclick="submitRevision()" class="min-h-[42px] px-4 py-2 rounded-xl border border-rose-200 dark:border-rose-700 hover:bg-rose-50 dark:hover:bg-rose-950/40 text-[#DD595A] dark:text-rose-200 font-bold text-xs transition inline-flex items-center gap-1.5">
                <x-icon name="arrow-path" class="w-4 h-4" />
                <span>Minta Revisi KRS</span>
            </button>
            <button type="button" onclick="submitApprove()" class="min-h-[42px] px-5 py-2 rounded-xl bg-[#26A559] hover:bg-emerald-700 text-white font-bold text-xs transition inline-flex items-center gap-1.5">
                <x-icon name="check-badge" class="w-4 h-4" />
                <span>Sahkan KRS (ACC Resmi)</span>
            </button>
        </div>
    </div>
</div>

<script>
    let activeStudentId = null;

    function switchAdvisorTab(tab) {
        document.querySelectorAll('.dsn-view').forEach(el => el.classList.add('hidden'));
        document.querySelectorAll('.sidebar-nav-btn').forEach(btn => {
            btn.classList.remove('nav-item-active');
            btn.classList.add('text-[#495057]', 'dark:text-[#C3C3FC]');
        });

        const targetView = document.getElementById('dsnView_' + tab);
        const targetBtn = document.getElementById('dsnNavBtn_' + tab);

        if (targetView) targetView.classList.remove('hidden');
        if (targetBtn) {
            targetBtn.classList.add('nav-item-active');
            targetBtn.classList.remove('text-[#495057]', 'dark:text-[#C3C3FC]');
        }

        if (typeof toggleMobileSidebar === 'function' && window.innerWidth < 1024) {
            toggleMobileSidebar(false);
        }
    }

    function searchAdvisees() {
        const query = document.getElementById('adviseeSearchInput').value.toLowerCase();
        document.querySelectorAll('.advisee-row').forEach(row => {
            const name = row.getAttribute('data-name');
            const nim = row.getAttribute('data-nim');
            row.style.display = (name.includes(query) || nim.includes(query)) ? '' : 'none';
        });
    }

    function openReviewModal(studentId) {
        activeStudentId = studentId;

        fetch(`/advisor/student/${studentId}`)
        .then(res => res.json())
        .then(data => {
            if (data.success) {
                const s = data.student;
                const k = data.krs;
                const p = data.progress;

                document.getElementById('revStudentName').textContent = s.name;
                document.getElementById('revStudentMeta').textContent = `NIM: ${s.nim} | Kelas ${s.kelas} | Semester ${s.semester}`;
                document.getElementById('revIpk').textContent = parseFloat(s.ipk).toFixed(2);
                document.getElementById('revIps').textContent = parseFloat(s.ips).toFixed(2);
                document.getElementById('revTotalSks').textContent = (k ? k.total_sks : 0) + ' SKS';

                const list = document.getElementById('revCoursesList');
                list.innerHTML = '';
                if (k && k.courses.length > 0) {
                    k.courses.forEach((c) => {
                        list.innerHTML += `
                            <div class="p-3 bg-white dark:bg-[#171736] flex items-center justify-between text-xs border-b border-[#EAECEF] dark:border-[#2A2A63] last:border-0">
                                <div>
                                    <div class="font-bold text-[#151531] dark:text-white">${c.name}</div>
                                    <div class="text-[11px] text-[#5F5F5F] dark:text-[#A4A4FA] font-mono mt-1 flex flex-wrap items-center gap-1.5">
                                        <span class="text-[#6868F7] dark:text-[#A4A4FA] font-bold">${c.code}</span>
                                        <span>|</span>
                                        <span class="font-bold text-[#151531] dark:text-[#E1E1FD]">${c.kelas || 'IF 7B'}</span>
                                        <span>|</span>
                                        <span>${c.schedule} (${c.room || '-'})</span>
                                    </div>
                                </div>
                                <span class="font-mono font-bold text-[#5353C6] dark:text-[#C3C3FC] bg-[#F0F0FE] dark:bg-[#252552] px-2.5 py-1 rounded-lg shrink-0">${c.sks} SKS</span>
                            </div>
                        `;
                    });
                } else {
                    list.innerHTML = '<div class="p-4 text-center text-[#5F5F5F] dark:text-[#A4A4FA]">Belum ada mata kuliah yang diambil.</div>';
                }

                if (p) {
                    document.getElementById('revStudyNotes').textContent = p.study_plan_notes || 'Tidak ada catatan khusus.';
                    document.getElementById('revDocStatusBadge').textContent = p.document_status === 'verified_archived' ? 'Dokumen Lengkap & Arsip' : 'Belum Diverifikasi';
                } else {
                    document.getElementById('revStudyNotes').textContent = 'Mahasiswa belum melengkapi form progress bimbingan digital.';
                    document.getElementById('revDocStatusBadge').textContent = 'Belum Ada Form';
                }

                if (k && k.advisor_note) {
                    document.getElementById('revAdvisorNote').value = k.advisor_note;
                }

                const modal = document.getElementById('reviewModal');
                modal.classList.remove('hidden');
                modal.classList.add('flex');
            }
        });
    }

    function closeReviewModal() {
        const modal = document.getElementById('reviewModal');
        if (!modal) return;
        modal.classList.add('hidden');
        modal.classList.remove('flex');
    }

    function submitApprove() {
        const note = document.getElementById('revAdvisorNote').value;

        Swal.fire({
            title: 'Sahkan KRS Mahasiswa?',
            text: 'KRS akan disetujui (ACC) dan lembar KRS resmi berstempel digital dapat langsung dicetak oleh mahasiswa.',
            icon: 'question',
            showCancelButton: true,
            confirmButtonColor: '#26A559',
            cancelButtonColor: '#868E96',
            confirmButtonText: 'Ya, ACC Sekarang',
            cancelButtonText: 'Batal'
        }).then((result) => {
            if (result.isConfirmed) {
                fetch(`/advisor/approve/${activeStudentId}`, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                        'Accept': 'application/json'
                    },
                    body: JSON.stringify({ note })
                })
                .then(res => res.json())
                .then(data => {
                    if (data.success) {
                        Swal.fire({
                            icon: 'success',
                            title: 'KRS Telah Di-ACC!',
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

    function submitRevision() {
        const note = document.getElementById('revAdvisorNote').value;

        if (!note || note.trim().length < 5) {
            Swal.fire('Perhatian', 'Harap masukkan catatan arahan revisi perbaikan untuk mahasiswa.', 'warning');
            return;
        }

        Swal.fire({
            title: 'Kirim Catatan Revisi?',
            text: 'Status KRS mahasiswa akan diubah menjadi Perlu Revisi agar mahasiswa dapat menyesuaikan mata kuliah.',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#DD595A',
            cancelButtonColor: '#868E96',
            confirmButtonText: 'Kirim Catatan Revisi',
            cancelButtonText: 'Batal'
        }).then((result) => {
            if (result.isConfirmed) {
                fetch(`/advisor/revision/${activeStudentId}`, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                        'Accept': 'application/json'
                    },
                    body: JSON.stringify({ note })
                })
                .then(res => res.json())
                .then(data => {
                    if (data.success) {
                        Swal.fire({
                            icon: 'success',
                            title: 'Catatan Revisi Terkirim',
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

    function verifyBimbingan(studentId, status) {
        fetch(`/advisor/verify-document/${studentId}`, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                'Accept': 'application/json'
            },
            body: JSON.stringify({ status })
        })
        .then(res => res.json())
        .then(data => {
            if (data.success) {
                Swal.fire({
                    icon: 'success',
                    title: 'Form Bimbingan Lengkap!',
                    text: data.message,
                    timer: 1800,
                    showConfirmButton: false
                }).then(() => window.location.reload());
            } else {
                Swal.fire('Gagal!', data.message, 'error');
            }
        });
    }

    function promptIncompleteBimbingan(studentId, studentName) {
        Swal.fire({
            title: `Minta Lengkapi Dokumen ${studentName}?`,
            input: 'textarea',
            inputLabel: 'Catatan Kekurangan Dokumen Bimbingan',
            inputPlaceholder: 'Contoh: Mohon melengkapi isian evaluasi capaian SKS dan mencetak hard file...',
            showCancelButton: true,
            confirmButtonColor: '#DD595A',
            confirmButtonText: 'Kirim Permintaan Kelengkapan',
            cancelButtonText: 'Batal'
        }).then((result) => {
            if (result.isConfirmed && result.value) {
                fetch(`/advisor/verify-document/${studentId}`, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                        'Accept': 'application/json'
                    },
                    body: JSON.stringify({ status: 'incomplete', feedback: result.value })
                })
                .then(res => res.json())
                .then(data => {
                    Swal.fire('Terkirim!', data.message, 'info').then(() => window.location.reload());
                });
            }
        });
    }

    function saveScheduleForm(e) {
        e.preventDefault();
        const title = document.getElementById('schedTitle').value;
        const schedule_date = document.getElementById('schedDate').value;
        const time_range = document.getElementById('schedTime').value;
        const method = document.getElementById('schedMethod').value;
        const location_offline = document.getElementById('schedOffline').value;
        const link_online = document.getElementById('schedOnline').value;
        const notes = document.getElementById('schedNotes').value;

        fetch('{{ route("advisor.save_schedule") }}', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                'Accept': 'application/json'
            },
            body: JSON.stringify({ title, schedule_date, time_range, method, location_offline, link_online, notes })
        })
        .then(res => res.json())
        .then(data => {
            if (data.success) {
                Swal.fire({
                    icon: 'success',
                    title: 'Jadwal Disimpan & Disiarkan!',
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
