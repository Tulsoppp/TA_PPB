@extends('layouts.app', ['title' => $pageTitle ?? 'Portal Dosen Wali | SIAKAD KRS UTM'])

@section('content')
<section class="section dashboard animate-view">
    @php $currentPage = $activePage ?? 'queue'; @endphp

    @if($currentPage === 'queue')
    <!-- 2. TAB 1: ANTREAN VALIDASI & PENGESAHAN KRS -->
    <div id="dsnView_queue" class="dsn-view space-y-6">
        <div class="pagetitle flex flex-col md:flex-row md:items-center justify-between gap-4">
            <div>
                <h1>Portal Dosen Wali &mdash; {{ $user->name }}</h1>
                <nav aria-label="Breadcrumb">
                    <ol class="nice-breadcrumb mb-0!">
                        <li><a href="{{ route('dosen.antrean') }}">Beranda</a></li>
                        <li class="breadcrumb-sep">/</li>
                        <li>Dosen Pembimbing Akademik</li>
                        <li class="breadcrumb-sep">/</li>
                        <li class="active">NIP. <span class="font-mono">{{ $user->identifier }}</span> &middot; Kelas IF 7B</li>
                    </ol>
                </nav>
            </div>
            <div class="flex items-center gap-2">
                <button type="button" onclick="focusPendingQueue()" class="px-4 py-2 btn-nice-primary text-[13px] inline-flex items-center gap-2">
                    <x-icon name="clipboard-check" class="w-4 h-4" />
                    <span>Antrean Pengesahan (ACC) ({{ $stats['pending'] }})</span>
                </button>
            </div>
        </div>

        <!-- TOP KPI INFO CARDS -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 w-full">

            <!-- Card 1: Advisees Count -->
            <div class="nice-card info-card sales-card mb-0!">
                <div class="nice-card-body">
                    <h5 class="nice-card-title">Mahasiswa Bimbingan</h5>
                    <div class="flex items-center">
                        <div class="card-icon">
                            <x-icon name="users" class="w-7 h-7" />
                        </div>
                        <div class="ps-4">
                            <h6 class="tabular-nums">{{ $stats['total'] }}</h6>
                            <span class="text-[#4154f1] text-[13px] font-bold pt-1">Aktif</span>
                            <span class="text-[#899bbd] text-[13px] pt-1 ps-1">Mahasiswa</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Card 2: Pending ACC Queue -->
            <div class="nice-card info-card customers-card mb-0!">
                <div class="nice-card-body">
                    <h5 class="nice-card-title">Menunggu ACC</h5>
                    <div class="flex items-center">
                        <div class="card-icon">
                            <x-icon name="clipboard-check" class="w-7 h-7" />
                        </div>
                        <div class="ps-4">
                            <h6 class="tabular-nums">{{ $stats['pending'] }}</h6>
                            <span class="text-[#dc3545] text-[13px] font-bold pt-1">{{ $stats['revision'] }} Revisi</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Card 3: Validation Rate Progress -->
            @php
                $rate = min(100, round(($stats['approved'] / max(1, $stats['total'])) * 100));
            @endphp
            <div class="nice-card info-card revenue-card mb-0!">
                <div class="nice-card-body">
                    <h5 class="nice-card-title">KRS Disahkan</h5>
                    <div class="flex items-center">
                        <div class="card-icon">
                            <x-icon name="check-circle" class="w-7 h-7" />
                        </div>
                        <div class="ps-4">
                            <h6 class="tabular-nums">{{ $stats['approved'] }}</h6>
                            <span class="text-[#2eca6a] text-[13px] font-bold pt-1">{{ $rate }}%</span>
                            <span class="text-[#899bbd] text-[13px] pt-1 ps-1">tuntas</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Card 4: Form Bimbingan Status -->
            <div class="nice-card info-card sales-card mb-0!">
                <div class="nice-card-body">
                    <h5 class="nice-card-title">Arsip Bimbingan</h5>
                    <div class="flex items-center">
                        <div class="card-icon">
                            <x-icon name="document-text" class="w-7 h-7" />
                        </div>
                        <div class="ps-4">
                            <h6 class="tabular-nums">{{ $stats['bimbingan_verified'] }}</h6>
                            <span class="text-[#4154f1] text-[13px] font-bold pt-1">dari {{ $stats['total'] }}</span>
                            <span class="text-[#899bbd] text-[13px] pt-1 ps-1">arsip</span>
                        </div>
                    </div>
                </div>
            </div>

        </div>

        <div class="nice-card" id="adviseeQueueCard">
            <div class="nice-card-body">
                <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-4 mb-3">
                    <h5 class="nice-card-title pb-0!">Daftar Mahasiswa Bimbingan</h5>
                    <div class="flex flex-wrap items-center gap-2">
                        <select id="adviseeStatusFilter" onchange="searchAdvisees()" class="nice-select text-xs! font-semibold w-auto!">
                            <option value="all" {{ ($selectedStatus ?? 'all') === 'all' ? 'selected' : '' }}>Semua Status</option>
                            <option value="pending" {{ ($selectedStatus ?? 'all') === 'pending' ? 'selected' : '' }}>Menunggu ACC</option>
                            <option value="approved" {{ ($selectedStatus ?? 'all') === 'approved' ? 'selected' : '' }}>Telah Di-ACC</option>
                            <option value="revision" {{ ($selectedStatus ?? 'all') === 'revision' ? 'selected' : '' }}>Minta Revisi</option>
                        </select>
                    </div>
                </div>

                <div class="overflow-x-auto">
                    <table class="nice-table recent-sales">
                        <thead>
                            <tr>
                                <th>Identitas Mahasiswa</th>
                                <th class="text-center!">IPK / IPS</th>
                                <th class="text-center!">Beban SKS</th>
                                <th>Jalur &amp; Status Form</th>
                                <th>Status Pengesahan</th>
                                <th class="text-center!">Tindakan Review</th>
                            </tr>
                        </thead>
                        <tbody id="adviseeTableBody">
                            @foreach($advisees as $adv)
                                @php
                                    $k = $adv->krs;
                                    $p = $adv->advisingProgress;
                                    $kStatus = $k->status ?? 'draft';
                                    $filterStatus = $kStatus === 'approved' ? 'approved' : ($kStatus === 'revision' ? 'revision' : 'pending');
                                    $sksTotal = $k ? $k->courses->sum('sks') : 0;
                                @endphp
                                <tr class="advisee-row" data-name="{{ strtolower($adv->name) }}" data-nim="{{ $adv->identifier }}" data-status="{{ $filterStatus }}">
                                    <td>
                                        <div class="font-bold text-[#012970] text-[14px]">{{ $adv->name }}</div>
                                        <div class="text-xs text-[#51678f] font-mono mt-1 flex flex-wrap items-center gap-2">
                                            <span>{{ $adv->identifier }}</span>
                                            <span class="inline-flex items-center px-2 py-0.5 rounded font-bold text-[11px] badge-soft-primary">Kelas {{ $adv->kelas }}</span>
                                        </div>
                                    </td>
                                    <td class="text-center">
                                        <div class="font-mono font-bold text-[#012970]">{{ number_format($adv->ipk, 2) }}</div>
                                        <div class="text-[11px] text-[#51678f]">IPS: {{ number_format($adv->ips, 2) }}</div>
                                    </td>
                                    <td class="text-center">
                                        <span class="font-mono font-bold badge-soft-primary px-2.5 py-1 rounded-[4px] text-xs">
                                            {{ $sksTotal }} / {{ $adv->max_sks }} SKS
                                        </span>
                                    </td>
                                    <td>
                                        <div class="flex flex-wrap items-center gap-1.5">
                                            <span class="px-2 py-0.5 rounded text-[11px] font-bold uppercase {{ ($k->path ?? 'reguler') === 'mbkm' ? 'badge-soft-primary' : 'badge-soft-secondary' }}">
                                                {{ $k->path ?? 'Reguler' }}
                                            </span>
                                            @if($p && $p->document_status === 'verified_archived')
                                                <span class="px-2 py-0.5 rounded text-[11px] font-bold badge-soft-success">Form Lengkap</span>
                                            @else
                                                <span class="px-2 py-0.5 rounded text-[11px] font-bold badge-soft-warning">Form Belum Cek</span>
                                            @endif
                                        </div>
                                    </td>
                                    <td>
                                        @php
                                            $badgeClass = [
                                                'draft' => 'badge-soft-warning',
                                                'submitted' => 'badge-soft-warning',
                                                'approved' => 'badge-soft-success',
                                                'revision' => 'badge-soft-danger',
                                            ];
                                            $label = [
                                                'draft' => 'Menunggu ACC',
                                                'submitted' => 'Menunggu ACC',
                                                'approved' => 'Telah Di-ACC (Resmi)',
                                                'revision' => 'Minta Revisi',
                                            ];
                                        @endphp
                                        <span class="inline-block text-[11px] font-bold px-2.5 py-0.5 rounded-[4px] {{ $badgeClass[$kStatus] ?? 'badge-soft-warning' }}">
                                            {{ $label[$kStatus] ?? $kStatus }}
                                        </span>
                                    </td>
                                    <td class="text-center">
                                        @if($kStatus === 'approved')
                                            <span class="inline-flex items-center justify-center gap-1 px-3 py-1.5 rounded-[4px] text-xs font-bold badge-soft-success cursor-not-allowed" title="KRS sudah di-ACC dan tidak dapat ditinjau ulang">
                                                <x-icon name="lock-closed" class="w-3.5 h-3.5" />
                                                <span>Terkunci (Sudah ACC)</span>
                                            </span>
                                        @else
                                            <button
                                                type="button"
                                                onclick="openReviewModal('{{ $adv->id }}')"
                                                class="px-3.5 py-1.5 btn-nice-primary text-xs inline-flex items-center justify-center gap-1.5"
                                            >
                                                <x-icon name="clipboard-check" class="w-3.5 h-3.5" />
                                                <span>Tinjau KRS</span>
                                            </button>
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
    @endif

    @if($currentPage === 'bimbingan')
    <!-- 3. TAB 2: PEMERIKSAAN FORM BIMBINGAN -->
    <div id="dsnView_bimbingan" class="dsn-view space-y-6">
        <div class="pagetitle">
            <h1>Pemeriksaan Form Bimbingan</h1>
            <nav aria-label="Breadcrumb">
                <ol class="nice-breadcrumb mb-0!">
                    <li><a href="{{ route('dosen.antrean') }}">Beranda</a></li>
                    <li class="breadcrumb-sep">/</li>
                    <li class="active">Pemeriksaan Form Bimbingan</li>
                </ol>
            </nav>
        </div>

        <div class="nice-card">
            <div class="nice-card-body space-y-5">
                <h5 class="nice-card-title">Daftar Form Progress Bimbingan Mahasiswa</h5>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    @foreach($advisees as $adv)
                        @php
                            $p = $adv->advisingProgress;
                            $isComplete = $p && $p->document_status === 'verified_archived';
                        @endphp
                        <div class="p-5 rounded-[5px] border {{ $isComplete ? 'border-[#b8f0cd] bg-[#e0f8e9]/35' : 'border-[#ebeef4] bg-[#f6f9ff]' }} space-y-3 text-[13px]">
                            <div class="flex items-start justify-between gap-2">
                                <div>
                                    <h3 class="font-bold text-[#012970] text-[15px] m-0">{{ $adv->name }}</h3>
                                    <div class="font-mono text-[11px] text-[#899bbd] mt-1 flex flex-wrap items-center gap-1.5">
                                        <span>{{ $adv->identifier }}</span>
                                        <span>|</span>
                                        <span class="font-bold text-[#4154f1]">Kelas {{ $adv->kelas }}</span>
                                        <span>|</span>
                                        <span>Semester {{ $adv->semester }} (SKS: {{ $p->sks_completed ?? 88 }})</span>
                                    </div>
                                </div>
                                <span class="px-2.5 py-1 rounded-[4px] font-bold text-[11px] {{ $isComplete ? 'badge-soft-success' : 'badge-soft-warning' }}">
                                    {{ $isComplete ? 'Arsip Lengkap' : 'Menunggu Verifikasi' }}
                                </span>
                            </div>

                            <div class="p-4 rounded-[5px] bg-white border border-[#ebeef4] space-y-2 text-[#444444]">
                                <div class="leading-relaxed">
                                    <strong class="text-[#012970]">Rencana Studi &amp; TA:</strong>
                                    <span class="ml-1">{{ $p->study_plan_notes ?? 'Belum mengisi rencana studi.' }}</span>
                                </div>
                                <div class="leading-relaxed">
                                    <strong class="text-[#012970]">Kendala Perkuliahan:</strong>
                                    <span class="ml-1">{{ $p->obstacles_encountered ?? 'Tidak ada kendala dicatat.' }}</span>
                                </div>
                                <div class="text-[12px] text-[#899bbd] pt-2 flex flex-wrap items-center gap-2 border-t border-[#ebeef4]">
                                    <span class="font-bold">Metode Diinginkan:</span>
                                    <span class="px-2 py-0.5 rounded font-bold uppercase badge-soft-primary">
                                        {{ $p->method ?? 'offline' }}
                                    </span>
                                    @if($p && $p->advisingSchedule)
                                        <span class="text-[#51678f]">&middot; <strong>Sesi:</strong> {{ $p->advisingSchedule->formattedDate() }} ({{ $p->advisingSchedule->time_range }})</span>
                                    @endif
                                </div>
                            </div>

                            @if($p && $p->advisor_feedback)
                                <div class="p-3 rounded-[4px] bg-[#e0f8e9] border border-[#b8f0cd] text-[#198754] text-xs">
                                    <strong>Feedback Dosen:</strong> {{ $p->advisor_feedback }}
                                </div>
                            @endif

                            <div class="flex flex-wrap items-center gap-2 pt-1">
                                @if(!$isComplete)
                                    <button
                                        type="button"
                                        onclick="verifyBimbingan('{{ $adv->id }}', 'complete', '{{ addslashes($adv->name) }}')"
                                        class="flex-1 py-2 px-3 btn-nice-success text-xs inline-flex items-center justify-center gap-1.5"
                                    >
                                        <x-icon name="check-circle" class="w-4 h-4" />
                                        <span>Tandai Lengkap &amp; Simpan Arsip</span>
                                    </button>
                                    <button
                                        type="button"
                                        onclick="promptIncompleteBimbingan('{{ $adv->id }}', '{{ addslashes($adv->name) }}')"
                                        class="py-2 px-3.5 btn-nice-danger-soft text-xs"
                                    >
                                        Minta Lengkapi
                                    </button>
                                @else
                                    <div class="w-full text-center py-2 font-bold text-xs badge-soft-success rounded-[4px]">
                                        Dokumen telah diverifikasi dan tersimpan sebagai arsip resmi
                                    </div>
                                @endif
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
    @endif

    @if($currentPage === 'schedule')
    <!-- 4. TAB 3: PENJADWALAN PERWALIAN SIAKAD -->
    <div id="dsnView_schedule" class="dsn-view space-y-6">
        <div class="pagetitle">
            <h1>Jadwal Perwalian Akademik SIAKAD</h1>
            <nav aria-label="Breadcrumb">
                <ol class="nice-breadcrumb mb-0!">
                    <li><a href="{{ route('dosen.antrean') }}">Beranda</a></li>
                    <li class="breadcrumb-sep">/</li>
                    <li class="active">Jadwal Perwalian</li>
                </ol>
            </nav>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
            <div class="lg:col-span-7 nice-card mb-0!">
                <div class="nice-card-body space-y-4">
                    <h5 class="nice-card-title">Atur &amp; Siarkan Jadwal Perwalian</h5>

                    <form onsubmit="saveScheduleForm(event)" class="space-y-4">
                        <div>
                            <label for="schedTitle" class="block text-[13px] font-semibold text-[#012970] mb-1">Judul / Agenda Perwalian</label>
                            <input
                                type="text"
                                id="schedTitle"
                                required
                                value="{{ $schedule->title ?? 'Perwalian Akademik Pengesahan KRS Semester Gasal 2026/2027' }}"
                                class="nice-input font-semibold"
                            />
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                            <div>
                                <label for="schedDate" class="block text-[13px] font-semibold text-[#012970] mb-1">Tanggal Pelaksanaan</label>
                                <input
                                    type="date"
                                    id="schedDate"
                                    required
                                    value="{{ $schedule ? $schedule->inputDateValue() : '2026-11-10' }}"
                                    class="nice-input font-semibold"
                                />
                            </div>
                            <div>
                                <label for="schedTimeStart" class="block text-[13px] font-semibold text-[#012970] mb-1">Jam Mulai</label>
                                <input
                                    type="time"
                                    id="schedTimeStart"
                                    required
                                    value="{{ $schedule ? $schedule->inputTimeStart() : '09:00' }}"
                                    class="nice-input font-semibold"
                                />
                            </div>
                            <div>
                                <label for="schedTimeEnd" class="block text-[13px] font-semibold text-[#012970] mb-1">Jam Selesai</label>
                                <input
                                    type="time"
                                    id="schedTimeEnd"
                                    required
                                    value="{{ $schedule ? $schedule->inputTimeEnd() : '15:00' }}"
                                    class="nice-input font-semibold"
                                />
                            </div>
                        </div>

                        @php
                            $initialMethod = $schedule->method ?? 'both';
                        @endphp
                        <div>
                            <label for="schedMethod" class="block text-[13px] font-semibold text-[#012970] mb-1">Metode Perwalian</label>
                            <select id="schedMethod" onchange="toggleScheduleMethodFields()" class="nice-select font-semibold">
                                <option value="both" {{ $initialMethod === 'both' ? 'selected' : '' }}>Hybrid (Tatap Muka &amp; Daring Tersedia)</option>
                                <option value="offline" {{ $initialMethod === 'offline' ? 'selected' : '' }}>Hanya Tatap Muka (Offline di Kampus)</option>
                                <option value="online" {{ $initialMethod === 'online' ? 'selected' : '' }}>Hanya Daring (Online via Google Meet)</option>
                            </select>
                        </div>

                        <div id="schedLocationGrid" class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div id="schedOfflineGroup" class="{{ $initialMethod === 'online' ? 'hidden' : '' }} {{ $initialMethod === 'offline' ? 'sm:col-span-2' : '' }}">
                                <label for="schedOffline" class="block text-[13px] font-semibold text-[#012970] mb-1">Lokasi Tatap Muka</label>
                                <input
                                    type="text"
                                    id="schedOffline"
                                    {{ $initialMethod !== 'online' ? 'required' : '' }}
                                    value="{{ $schedule->location_offline ?? 'Ruang Dosen F-203, Gedung Fakultas Teknik UTM' }}"
                                    class="nice-input font-semibold"
                                />
                            </div>
                            <div id="schedOnlineGroup" class="{{ $initialMethod === 'offline' ? 'hidden' : '' }} {{ $initialMethod === 'online' ? 'sm:col-span-2' : '' }}">
                                <label for="schedOnline" class="block text-[13px] font-semibold text-[#012970] mb-1">Tautan Daring (Online Meeting)</label>
                                <input
                                    type="text"
                                    id="schedOnline"
                                    {{ $initialMethod !== 'offline' ? 'required' : '' }}
                                    value="{{ $schedule->link_online ?? 'https://meet.google.com/utm-krs-wali' }}"
                                    class="nice-input font-semibold"
                                />
                            </div>
                        </div>

                        <div>
                            <label for="schedNotes" class="block text-[13px] font-semibold text-[#012970] mb-1">Instruksi / Catatan Khusus untuk Mahasiswa</label>
                            <textarea id="schedNotes" rows="2" class="nice-textarea">{{ $schedule->notes ?? 'Harap mahasiswa mengisi Form Progress Bimbingan Akademik digital, mencetak hard file form bimbingan, dan membawa draf KRS saat perwalian.' }}</textarea>
                        </div>

                        <div class="p-3 rounded-[5px] bg-[#f6f9ff] border border-[#ebeef4] text-[12px] text-[#51678f]">
                            Anda dapat menyiarkan lebih dari satu jadwal perwalian (misalnya untuk 2 hari atau sesi berbeda). Jadwal baru akan ditambahkan ke daftar jadwal aktif tanpa menimpa jadwal yang sudah disiarkan.
                        </div>

                        <div class="pt-1">
                            <button type="submit" class="w-full py-2.5 px-4 btn-nice-primary text-[13px] flex items-center justify-center gap-2">
                                <x-icon name="paper-airplane" class="w-4 h-4" />
                                <span>Tambah &amp; Siarkan Jadwal Perwalian</span>
                            </button>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Panel Jadwal yang Sudah Dibuat -->
            <div class="lg:col-span-5 space-y-5">
                <div class="nice-card mb-0!">
                    <div class="nice-card-body space-y-4">
                        <div class="flex items-center justify-between border-b border-[#ebeef4] pb-2">
                            <h5 class="nice-card-title pb-0!">Jadwal yang Sudah Dibuat</h5>
                            @if($activeSchedules->isNotEmpty())
                                <span class="px-2.5 py-0.5 rounded text-[11px] font-bold badge-soft-success">{{ $activeSchedules->count() }} Jadwal Aktif</span>
                            @endif
                        </div>

                        @if($activeSchedules->isNotEmpty())
                            <div class="space-y-3">
                                @foreach($activeSchedules as $idx => $activeSched)
                                    <div class="p-4 rounded-[5px] bg-[#e0f8e9]/60 border border-[#b8f0cd] text-[13px] space-y-2.5">
                                        <div class="flex items-start justify-between gap-2">
                                            <div>
                                                @if($activeSchedules->count() > 1)
                                                    <span class="inline-block px-2 py-0.5 mb-1 rounded text-[10px] font-bold bg-[#198754]/15 text-[#0f5132]">Sesi #{{ $idx + 1 }}</span>
                                                @endif
                                                <div class="font-bold text-[#012970] text-[15px]">{{ $activeSched->title }}</div>
                                            </div>
                                            <button
                                                type="button"
                                                onclick="archiveSchedule({{ $activeSched->id }})"
                                                class="px-2 py-1 rounded text-[11px] font-bold bg-white border border-[#b8f0cd] text-[#51678f] hover:text-[#dc3545] hover:border-[#f5c2c7] transition shrink-0"
                                                title="Arsipkan jadwal ini"
                                            >
                                                Arsipkan
                                            </button>
                                        </div>
                                        <div class="space-y-1.5 text-[#012970]">
                                            <div class="flex items-center gap-2">
                                                <x-icon name="calendar" class="w-4 h-4 text-[#198754] shrink-0" />
                                                <span><strong>Tanggal:</strong> {{ $activeSched->formattedDate() }}</span>
                                            </div>
                                            <div class="flex items-center gap-2">
                                                <x-icon name="clock" class="w-4 h-4 text-[#198754] shrink-0" />
                                                <span><strong>Waktu:</strong> {{ $activeSched->time_range }}</span>
                                            </div>
                                            <div class="flex items-center gap-2">
                                                <x-icon name="adjustments-horizontal" class="w-4 h-4 text-[#198754] shrink-0" />
                                                <span><strong>Metode:</strong> {{ $activeSched->methodLabel() }}</span>
                                            </div>
                                            <div class="flex items-center gap-2">
                                                <x-icon name="users" class="w-4 h-4 text-[#198754] shrink-0" />
                                                <span>
                                                    <strong>Peserta Mengisi Form:</strong>
                                                    <a href="#rekap-sesi-{{ $activeSched->id }}" class="underline font-bold text-[#012970] hover:text-[#4154f1]">
                                                        {{ $activeSched->advisingProgresses->count() }} mahasiswa
                                                    </a>
                                                </span>
                                            </div>
                                            @if($activeSched->allowsOffline() && $activeSched->location_offline)
                                                <div class="flex items-center gap-2">
                                                    <x-icon name="building-office" class="w-4 h-4 text-[#198754] shrink-0" />
                                                    <span><strong>Tatap Muka:</strong> {{ $activeSched->location_offline }}</span>
                                                </div>
                                            @endif
                                            @if($activeSched->allowsOnline() && $activeSched->link_online)
                                                <div class="flex items-center gap-2">
                                                    <x-icon name="video-camera" class="w-4 h-4 text-[#198754] shrink-0" />
                                                    <span><strong>Daring:</strong> <a href="{{ $activeSched->link_online }}" target="_blank" rel="noopener" class="underline font-bold text-[#198754]">{{ $activeSched->link_online }}</a></span>
                                                </div>
                                            @endif
                                        </div>
                                        @if($activeSched->notes)
                                            <div class="pt-2 border-t border-[#b8f0cd] text-[#334155] text-xs italic">
                                                "{{ $activeSched->notes }}"
                                            </div>
                                        @endif
                                    </div>
                                @endforeach
                            </div>
                        @else
                            <div class="py-6 text-center text-[#899bbd] text-[13px]">
                                Belum ada jadwal perwalian yang aktif disiarkan.
                            </div>
                        @endif

                        @if($archivedSchedules->isNotEmpty())
                            <div class="pt-2 border-t border-[#ebeef4] space-y-2">
                                <div class="text-xs font-bold text-[#012970]">Riwayat Jadwal Diarsipkan ({{ $archivedSchedules->count() }})</div>
                                <div class="space-y-2 max-h-48 overflow-y-auto">
                                    @foreach($archivedSchedules as $oldSched)
                                        <div class="p-3 rounded-[4px] bg-[#f6f9ff] border border-[#ebeef4] text-xs space-y-0.5">
                                            <div class="flex items-center justify-between gap-2">
                                                <strong class="text-[#012970]">{{ $oldSched->title }}</strong>
                                                <span class="px-2 py-0.5 rounded text-[10px] font-bold badge-soft-secondary">Arsip</span>
                                            </div>
                                            <div class="text-[#51678f]">{{ $oldSched->formattedDate() }} | {{ $oldSched->time_range }} ({{ $oldSched->methodLabel() }}) &middot; {{ $oldSched->advisingProgresses->count() }} pengisi</div>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>

        <!-- Rekapitulasi Mahasiswa yang Sudah Mengisi Form Perwalian per Sesi -->
        @php
            $sessionsForRecap = $activeSchedules->concat(
                $archivedSchedules->filter(fn ($s) => $s->advisingProgresses->isNotEmpty())
            );
            $submittedUserIds = $sessionsForRecap
                ->flatMap(fn ($s) => $s->advisingProgresses->pluck('user_id'))
                ->unique();
            $notSubmittedAdvisees = $advisees->reject(fn ($a) => $submittedUserIds->contains($a->id));
        @endphp
        <div class="nice-card mb-0!">
            <div class="nice-card-body space-y-5">
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 border-b border-[#ebeef4] pb-2">
                    <div>
                        <h5 class="nice-card-title pb-0!">Daftar Mahasiswa Pengisi Form Perwalian per Sesi</h5>
                        <p class="text-[12px] text-[#899bbd] m-0">Pantau siapa saja mahasiswa bimbingan yang telah mengisi dan memilih masing-masing sesi perwalian.</p>
                    </div>
                    <a href="{{ route('dosen.bimbingan') }}" class="px-3 py-1.5 btn-nice-outline text-xs shrink-0 inline-flex items-center gap-1.5">
                        <x-icon name="document-check" class="w-4 h-4" />
                        <span>Buka Pemeriksaan Form</span>
                    </a>
                </div>

                @forelse($sessionsForRecap as $idx => $sess)
                    @php
                        $participants = $sess->advisingProgresses;
                    @endphp
                    <div id="rekap-sesi-{{ $sess->id }}" class="rounded-[5px] border border-[#ebeef4] overflow-hidden">
                        <div class="p-3.5 bg-[#f6f9ff] border-b border-[#ebeef4] flex flex-wrap items-center justify-between gap-2">
                            <div class="flex flex-wrap items-center gap-2 text-[13px]">
                                <span class="px-2 py-0.5 rounded text-[11px] font-bold {{ $sess->is_active ? 'badge-soft-success' : 'badge-soft-secondary' }}">
                                    {{ $sess->is_active ? 'Sesi #' . ($idx + 1) : 'Arsip' }}
                                </span>
                                <strong class="text-[#012970]">{{ $sess->title }}</strong>
                                <span class="text-[#51678f]">&middot; {{ $sess->formattedDate() }} ({{ $sess->time_range }})</span>
                                <span class="px-2 py-0.5 rounded text-[10px] font-bold badge-soft-primary">{{ $sess->methodLabel() }}</span>
                            </div>
                            <span class="px-2.5 py-1 rounded text-[11px] font-bold {{ $participants->isNotEmpty() ? 'badge-soft-success' : 'badge-soft-warning' }}">
                                {{ $participants->count() }} dari {{ $advisees->count() }} Mahasiswa Mengisi
                            </span>
                        </div>

                        @if($participants->isNotEmpty())
                            <div class="overflow-x-auto">
                                <table class="nice-table text-[13px]! mb-0!">
                                    <thead>
                                        <tr>
                                            <th>Mahasiswa</th>
                                            <th>Kelas / Sem</th>
                                            <th>Metode Dipilih</th>
                                            <th>Rencana Studi</th>
                                            <th>Status Berkas</th>
                                            <th>Waktu Pengisian</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($participants as $prog)
                                            @php
                                                $st = $prog->user;
                                            @endphp
                                            @if($st)
                                                <tr>
                                                    <td>
                                                        <div class="font-bold text-[#012970]">{{ $st->name }}</div>
                                                        <div class="font-mono text-[11px] text-[#899bbd]">{{ $st->identifier }}</div>
                                                    </td>
                                                    <td class="text-xs text-[#444444]">{{ $st->kelas }} / Sem {{ $st->semester }}</td>
                                                    <td>
                                                        <span class="px-2 py-0.5 rounded font-bold text-[11px] uppercase badge-soft-primary">
                                                            {{ $prog->method ?? 'offline' }}
                                                        </span>
                                                    </td>
                                                    <td class="max-w-xs text-xs text-[#444444]">
                                                        <div class="line-clamp-2">{{ $prog->study_plan_notes }}</div>
                                                    </td>
                                                    <td>
                                                        @if($prog->document_status === 'verified_archived')
                                                            <span class="px-2 py-0.5 rounded text-[11px] font-bold badge-soft-success">Arsip Lengkap</span>
                                                        @elseif($prog->document_status === 'incomplete')
                                                            <span class="px-2 py-0.5 rounded text-[11px] font-bold badge-soft-danger">Perlu Kelengkapan</span>
                                                        @else
                                                            <span class="px-2 py-0.5 rounded text-[11px] font-bold badge-soft-warning">Menunggu Verifikasi</span>
                                                        @endif
                                                    </td>
                                                    <td class="font-mono text-[11px] text-[#51678f]">
                                                        {{ optional($prog->updated_at)->timezone('Asia/Jakarta')->format('d/m/Y H:i') }} WIB
                                                    </td>
                                                </tr>
                                            @endif
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        @else
                            <div class="p-4 text-center text-[#899bbd] text-[13px] bg-white">
                                Belum ada mahasiswa yang mengisi form perwalian untuk sesi ini.
                            </div>
                        @endif
                    </div>
                @empty
                    <div class="py-6 text-center text-[#899bbd] text-[13px]">
                        Belum ada sesi jadwal perwalian yang dibuat.
                    </div>
                @endforelse

                @if($notSubmittedAdvisees->isNotEmpty())
                    <div class="p-3.5 rounded-[5px] bg-[#fff3cd]/60 border border-[#ffe69c] text-xs text-[#664d03] space-y-1">
                        <div class="font-bold">Mahasiswa Bimbingan yang Belum Mengisi / Memilih Sesi ({{ $notSubmittedAdvisees->count() }}):</div>
                        <div class="flex flex-wrap gap-1.5 pt-1">
                            @foreach($notSubmittedAdvisees as $pendingSt)
                                <span class="px-2 py-0.5 rounded bg-white border border-[#ffe69c] font-semibold text-[#664d03]">
                                    {{ $pendingSt->name }} ({{ $pendingSt->identifier }})
                                </span>
                            @endforeach
                        </div>
                    </div>
                @endif
            </div>
        </div>
    </div>
    @endif

    @if($currentPage === 'mbkm')
    <!-- 4B. TAB: PERSETUJUAN KONVERSI MBKM (UC-08) -->
    <div id="dsnView_mbkm" class="dsn-view space-y-6">
        <div class="pagetitle">
            <h1>Persetujuan Konversi Mata Kuliah MBKM</h1>
            <nav aria-label="Breadcrumb">
                <ol class="nice-breadcrumb mb-0!">
                    <li><a href="{{ route('dosen.antrean') }}">Beranda</a></li>
                    <li class="breadcrumb-sep">/</li>
                    <li class="active">Persetujuan MBKM</li>
                </ol>
            </nav>
        </div>

        <div class="nice-card">
            <div class="nice-card-body space-y-4">
                <h5 class="nice-card-title">Daftar Pengajuan Konversi MK MBKM Mahasiswa <span>| Persetujuan Tahap Dosen Wali</span></h5>

                <div class="space-y-4">
                    @forelse($mbkmApplications ?? [] as $mb)
                        @php
                            $isPendingAdvisor = $mb->status === 'pending';
                            $badgeClass = $mb->status === 'approved'
                                ? 'badge-soft-success'
                                : ($mb->status === 'advisor_approved'
                                    ? 'badge-soft-primary'
                                    : ($mb->status === 'rejected' ? 'badge-soft-danger' : 'badge-soft-warning'));
                            $statusLabel = $mb->status === 'approved'
                                ? 'Selesai (Divalidasi Kaprodi & Auto-Sync)'
                                : ($mb->status === 'advisor_approved'
                                    ? 'Disetujui Dosen Wali (Menunggu Kaprodi)'
                                    : ($mb->status === 'rejected' ? 'Ditolak / Perlu Revisi' : 'Menunggu Persetujuan Dosen Wali'));
                            $convCourses = is_array($mb->converted_courses) && count($mb->converted_courses) > 0 ? $mb->converted_courses : [
                                ['code' => 'MBKM501', 'name' => 'Praktik Industri Telekomunikasi & Awan', 'sks' => 4],
                                ['code' => 'MBKM502', 'name' => 'Proyek Rekayasa Perangkat Lunak Industri', 'sks' => 6],
                                ['code' => 'MBKM503', 'name' => 'Analisis dan Arsitektur Sistem Terapan', 'sks' => 4],
                                ['code' => 'MBKM504', 'name' => 'Komunikasi Profesional & Budaya Kerja TI', 'sks' => 3],
                                ['code' => 'MBKM505', 'name' => 'Etika Profesi & Tata Kelola Digital', 'sks' => 3],
                            ];
                        @endphp
                        <div class="p-5 rounded-[5px] border {{ $isPendingAdvisor ? 'border-[#dfe2fe] bg-[#f6f6fe]/60' : 'border-[#ebeef4] bg-[#f6f9ff]' }} space-y-3 text-[13px]">
                            <div class="flex flex-col sm:flex-row sm:items-start justify-between gap-3">
                                <div>
                                    <span class="font-bold text-[#444444]">{{ $mb->user->name }} (NIM: {{ $mb->user->identifier }} | Kelas {{ $mb->user->kelas }})</span>
                                    <h3 class="font-bold text-[#012970] text-[15px] mt-1 mb-0">{{ $mb->program_name }} ({{ $mb->mitra }})</h3>
                                    <div class="text-xs text-[#899bbd] mt-0.5">Posisi: <strong class="text-[#012970]">{{ $mb->role_position }}</strong> | Durasi: {{ $mb->duration }}</div>
                                </div>
                                <span class="px-2.5 py-1 rounded-[4px] font-bold text-[11px] shrink-0 {{ $badgeClass }}">{{ $statusLabel }}</span>
                            </div>

                            <div class="space-y-1.5">
                                <div class="font-bold text-[#012970]">Rencana Mata Kuliah Konversi ({{ collect($convCourses)->sum('sks') }} SKS):</div>
                                <div class="grid grid-cols-1 sm:grid-cols-2 gap-2 text-xs">
                                    @foreach($convCourses as $cv)
                                        <div class="p-2.5 rounded-[4px] bg-white text-[#012970] border border-[#ebeef4]">{{ $cv['code'] }} | {{ $cv['name'] }} ({{ $cv['sks'] }} SKS)</div>
                                    @endforeach
                                </div>
                            </div>

                            @if($isPendingAdvisor)
                                <div class="pt-3 border-t border-[#ebeef4] flex flex-wrap items-center gap-2">
                                    <button type="button" onclick="validateAdvisorMbkm('{{ $mb->id }}', 'setuju', '{{ addslashes($mb->user->name) }}')" class="py-2 px-4 btn-nice-success text-xs inline-flex items-center gap-1.5">
                                        <x-icon name="check-circle" class="w-4 h-4" />
                                        <span>Setujui Konversi MK MBKM</span>
                                    </button>
                                    <button type="button" onclick="promptRejectAdvisorMbkm('{{ $mb->id }}', '{{ addslashes($mb->user->name) }}')" class="py-2 px-3.5 btn-nice-danger-soft text-xs">
                                        Tolak / Minta Perbaikan
                                    </button>
                                </div>
                            @elseif($mb->advisor_note)
                                <div class="p-3 rounded-[4px] bg-[#e0f8e9] border border-[#b8f0cd] text-[#0f5132] text-xs">
                                    <strong>Catatan Dosen Wali:</strong> {{ $mb->advisor_note }}
                                </div>
                            @endif
                        </div>
                    @empty
                        <div class="py-10 text-center text-[#899bbd] text-[13px]">Belum ada pengajuan konversi MK MBKM dari mahasiswa bimbingan.</div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
    @endif

    @if($currentPage === 'monitoring')
    <!-- 5. TAB 4: MONITORING KELAS & KUOTA -->
    <div id="dsnView_monitoring" class="dsn-view space-y-6">
        <div class="pagetitle">
            <h1>Monitoring Kapasitas Kelas</h1>
            <nav aria-label="Breadcrumb">
                <ol class="nice-breadcrumb mb-0!">
                    <li><a href="{{ route('dosen.antrean') }}">Beranda</a></li>
                    <li class="breadcrumb-sep">/</li>
                    <li class="active">Monitoring Kuota</li>
                </ol>
            </nav>
        </div>

        <div class="nice-card">
            <div class="nice-card-body space-y-4">
                <h5 class="nice-card-title">Monitoring Kapasitas Kelas</h5>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    @foreach($courses as $c)
                        @php $isFull = $c->enrolled >= $c->quota; @endphp
                        <div class="p-4 rounded-[5px] border {{ $isFull ? 'border-[#f5c2c7] bg-[#f8d7da]/25' : 'border-[#ebeef4] bg-[#f6f9ff]' }} space-y-2 text-[13px]">
                            <div class="flex items-start justify-between gap-2">
                                <div>
                                    <span class="font-mono text-[11px] text-[#4154f1] font-bold">{{ $c->code }}</span>
                                    <h3 class="font-bold text-[#012970] leading-snug text-[14px] m-0">{{ $c->name }}</h3>
                                </div>
                                <span class="px-2 py-0.5 rounded text-[11px] font-bold shrink-0 {{ $isFull ? 'badge-soft-danger' : 'badge-soft-primary' }}">
                                    {{ $c->enrolled }}/{{ $c->quota }}
                                </span>
                            </div>
                            <div class="text-[12px] text-[#777777]">{{ $c->schedule }} ({{ $c->room }})</div>
                            <div class="w-full nice-progress-track h-1.5">
                                <div class="h-1.5 rounded-full {{ $isFull ? 'bg-[#dc3545]' : 'nice-progress-fill' }}" style="width: {{ min(100, round(($c->enrolled/$c->quota)*100)) }}%"></div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
    @endif
</section>

<!-- REVIEW & ACC KRS MODAL DIALOG -->
<div id="reviewModal" role="dialog" aria-modal="true" aria-labelledby="revStudentName" class="fixed inset-0 bg-[#012970]/50 backdrop-blur-xs z-[1050] hidden items-center justify-center p-4">
    <div class="nice-card max-w-3xl w-full max-h-[92vh] flex flex-col overflow-hidden animate-view mb-0!">
        <div class="nice-card-header flex items-center justify-between">
            <div class="flex items-center gap-3">
                <div class="w-9 h-9 rounded-full bg-[#f6f6fe] text-[#4154f1] flex items-center justify-center shrink-0">
                    <x-icon name="clipboard-check" class="w-5 h-5" />
                </div>
                <div>
                    <h3 class="font-bold text-[15px] text-[#012970] m-0" id="revStudentName">Nama Mahasiswa</h3>
                    <p class="text-xs text-[#899bbd] m-0" id="revStudentMeta">NIM | Kelas</p>
                </div>
            </div>
            <button type="button" onclick="closeReviewModal()" aria-label="Tutup Review KRS" class="w-8 h-8 flex items-center justify-center rounded text-[#899bbd] hover:text-[#4154f1] hover:bg-[#f6f9ff]">
                <x-icon name="x-mark" class="w-5 h-5" />
            </button>
        </div>

        <div class="flex-1 overflow-y-auto p-6 space-y-5 text-[13px]">
            <div class="grid grid-cols-2 sm:grid-cols-4 gap-3 p-4 rounded-[5px] bg-[#f6f9ff] border border-[#ebeef4] text-center">
                <div>
                    <span class="text-[#899bbd] text-[11px] block font-bold">IPK Kumulatif</span>
                    <strong class="font-mono text-base text-[#012970]" id="revIpk">3.78</strong>
                </div>
                <div>
                    <span class="text-[#899bbd] text-[11px] block font-bold">IPS Terakhir</span>
                    <strong class="font-mono text-base text-[#012970]" id="revIps">3.82</strong>
                </div>
                <div>
                    <span class="text-[#899bbd] text-[11px] block font-bold">Beban SKS</span>
                    <strong class="font-mono text-base text-[#4154f1]" id="revTotalSks">18 SKS</strong>
                </div>
                <div>
                    <span class="text-[#899bbd] text-[11px] block font-bold">Status UKT</span>
                    <strong class="text-[#2eca6a] text-xs font-bold block mt-1">Lunas (Valid)</strong>
                </div>
            </div>

            <div class="space-y-2">
                <div class="font-bold text-[#012970]">Daftar Mata Kuliah dalam KRS:</div>
                <div class="divide-y divide-[#ebeef4] border border-[#ebeef4] rounded-[5px] overflow-hidden" id="revCoursesList">
                    <!-- Populated via JS -->
                </div>
            </div>

            <div class="p-4 rounded-[5px] bg-[#f6f6fe] border border-[#ebeef4] space-y-1.5" id="revProgressBox">
                <div class="font-bold text-[#012970] flex items-center justify-between gap-2">
                    <span>Catatan Form Progress Bimbingan Mahasiswa:</span>
                    <span id="revDocStatusBadge" class="text-[11px] px-2 py-0.5 rounded font-bold badge-soft-success">Lengkap</span>
                </div>
                <p class="text-xs text-[#444444] m-0" id="revStudyNotes">-</p>
            </div>

            <div class="space-y-1.5">
                <label for="revAdvisorNote" class="block font-bold text-[#012970]">Wejangan / Arahan Pembimbing Akademik:</label>
                <textarea
                    id="revAdvisorNote"
                    rows="3"
                    placeholder="Tuliskan arahan, motivasi, atau wejangan akademik untuk mahasiswa bimbingan..."
                    class="nice-textarea"
                >KRS telah ditinjau dan disetujui sesuai rencana studi. Pertahankan prestasi dan fokus pada capaian pembelajaran semester 5.</textarea>
            </div>
        </div>

        <div id="modalReviewActions" class="nice-card-footer flex flex-wrap items-center justify-between gap-3">
            <button type="button" onclick="submitRevision()" class="px-4 py-2 btn-nice-danger-soft text-xs inline-flex items-center gap-1.5">
                <x-icon name="arrow-path" class="w-4 h-4" />
                <span>Minta Revisi KRS</span>
            </button>
            <button type="button" onclick="submitApprove()" class="px-5 py-2 btn-nice-success text-xs inline-flex items-center gap-1.5">
                <x-icon name="check-badge" class="w-4 h-4" />
                <span>Sahkan KRS (ACC Resmi)</span>
            </button>
        </div>
        <div id="modalReviewLocked" class="hidden nice-card-footer bg-[#e0f8e9] text-[#146c43] text-xs font-semibold flex items-center justify-between gap-3">
            <span>KRS mahasiswa ini sudah disahkan (ACC) dan terkunci. Tidak dapat ditinjau atau diubah kembali.</span>
            <button type="button" onclick="closeReviewModal()" class="px-4 py-1.5 btn-nice-navy text-xs">Tutup</button>
        </div>
    </div>
</div>

<script>
    let activeStudentId = null;

    function updateAdvisorUrlParam(key, value, defaultValue = null) {
        const url = new URL(window.location.href);
        if (value === null || value === '' || (defaultValue !== null && String(value) === String(defaultValue))) {
            url.searchParams.delete(key);
        } else {
            url.searchParams.set(key, value);
        }
        window.history.replaceState({}, '', url.toString());
    }

    function focusPendingQueue() {
        const statusSel = document.getElementById('adviseeStatusFilter');
        if (statusSel) {
            statusSel.value = 'pending';
        }
        searchAdvisees(true);
        const card = document.getElementById('adviseeQueueCard');
        if (card) {
            card.scrollIntoView({ behavior: 'smooth', block: 'start' });
        }
    }

    function searchAdvisees(syncUrl = true) {
        const statusEl = document.getElementById('adviseeStatusFilter');
        if (!statusEl) return;
        const statusFilter = statusEl.value || 'all';
        if (syncUrl) {
            updateAdvisorUrlParam('status', statusFilter, 'all');
        }
        document.querySelectorAll('.advisee-row').forEach(row => {
            const rowStatus = row.getAttribute('data-status') || '';
            const matchStatus = (statusFilter === 'all') || (rowStatus === statusFilter);
            row.style.display = matchStatus ? '' : 'none';
        });
    }

    document.addEventListener('DOMContentLoaded', () => {
        searchAdvisees(false);
    });

    function openReviewModal(studentId) {
        activeStudentId = studentId;

        fetch(`/advisor/student/${studentId}`, {
            headers: {
                'Accept': 'application/json'
            }
        })
        .then(async res => {
            if (!res.ok) {
                const text = await res.text();
                throw new Error(`HTTP ${res.status}: ${text.slice(0, 120)}`);
            }
            return res.json();
        })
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
                            <div class="p-3 bg-white flex items-center justify-between text-xs border-b border-[#ebeef4] last:border-0">
                                <div>
                                    <div class="font-bold text-[#012970]">${c.name}</div>
                                    <div class="text-[11px] text-[#51678f] font-mono mt-1 flex flex-wrap items-center gap-1.5">
                                        <span class="text-[#4154f1] font-bold">${c.code}</span>
                                        <span>|</span>
                                        <span class="font-bold text-[#012970]">${c.kelas || 'IF 7B'}</span>
                                        <span>|</span>
                                        <span>${c.schedule} (${c.room || '-'})</span>
                                    </div>
                                </div>
                                <span class="font-mono font-bold badge-soft-primary px-2.5 py-1 rounded shrink-0">${c.sks} SKS</span>
                            </div>
                        `;
                    });
                } else {
                    list.innerHTML = '<div class="p-4 text-center text-[#899bbd]">Belum ada mata kuliah yang diambil.</div>';
                }

                if (p) {
                    document.getElementById('revStudyNotes').textContent = p.study_plan_notes || 'Tidak ada catatan khusus.';
                    document.getElementById('revDocStatusBadge').textContent = p.document_status === 'verified_archived' ? 'Dokumen Lengkap & Arsip' : 'Belum Diverifikasi';
                } else {
                    document.getElementById('revStudyNotes').textContent = 'Mahasiswa belum melengkapi form progress bimbingan digital.';
                    document.getElementById('revDocStatusBadge').textContent = 'Belum Ada Form';
                }

                const defaultNote = 'KRS telah ditinjau dan disetujui sesuai rencana studi. Pertahankan prestasi dan fokus pada capaian pembelajaran semester 5.';
                document.getElementById('revAdvisorNote').value = (k && k.advisor_note) ? k.advisor_note : defaultNote;
                const isApproved = k && k.status === 'approved';
                document.getElementById('revAdvisorNote').readOnly = !!isApproved;
                document.getElementById('modalReviewActions').classList.toggle('hidden', !!isApproved);
                document.getElementById('modalReviewLocked').classList.toggle('hidden', !isApproved);

                const modal = document.getElementById('reviewModal');
                modal.classList.remove('hidden');
                modal.classList.add('flex');
            } else {
                Swal.fire('Gagal!', data.message || 'Data mahasiswa tidak dapat dimuat.', 'error');
            }
        })
        .catch((err) => {
            Swal.fire('Gagal Memuat Review!', 'Terjadi kesalahan saat mengambil data KRS mahasiswa: ' + err.message, 'error');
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
            confirmButtonColor: '#2eca6a',
            cancelButtonColor: '#899bbd',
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
                            confirmButtonColor: '#2eca6a'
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
            confirmButtonColor: '#dc3545',
            cancelButtonColor: '#899bbd',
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
                            confirmButtonColor: '#4154f1'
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
            confirmButtonColor: '#dc3545',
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

    function toggleScheduleMethodFields() {
        const methodEl = document.getElementById('schedMethod');
        if (!methodEl) return;

        const method = methodEl.value;
        const offlineGroup = document.getElementById('schedOfflineGroup');
        const onlineGroup = document.getElementById('schedOnlineGroup');
        const offlineInput = document.getElementById('schedOffline');
        const onlineInput = document.getElementById('schedOnline');

        const showOffline = method === 'offline' || method === 'both';
        const showOnline = method === 'online' || method === 'both';

        offlineGroup.classList.toggle('hidden', !showOffline);
        offlineGroup.classList.toggle('sm:col-span-2', method === 'offline');
        offlineInput.required = showOffline;

        onlineGroup.classList.toggle('hidden', !showOnline);
        onlineGroup.classList.toggle('sm:col-span-2', method === 'online');
        onlineInput.required = showOnline;
    }

    document.addEventListener('DOMContentLoaded', toggleScheduleMethodFields);

    function saveScheduleForm(e) {
        e.preventDefault();
        const title = document.getElementById('schedTitle').value;
        const schedule_date = document.getElementById('schedDate').value;
        const time_start = document.getElementById('schedTimeStart').value;
        const time_end = document.getElementById('schedTimeEnd').value;
        if (time_start && time_end && time_end <= time_start) {
            Swal.fire('Periksa Waktu!', 'Jam selesai harus lebih akhir daripada jam mulai.', 'warning');
            return;
        }
        const method = document.getElementById('schedMethod').value;
        const location_offline = (method === 'offline' || method === 'both')
            ? document.getElementById('schedOffline').value
            : null;
        const link_online = (method === 'online' || method === 'both')
            ? document.getElementById('schedOnline').value
            : null;
        const notes = document.getElementById('schedNotes').value;

        fetch('{{ route("advisor.save_schedule") }}', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                'Accept': 'application/json'
            },
            body: JSON.stringify({ title, schedule_date, time_start, time_end, method, location_offline, link_online, notes })
        })
        .then(res => res.json())
        .then(data => {
            if (data.success) {
                Swal.fire({
                    icon: 'success',
                    title: 'Jadwal Disimpan & Disiarkan!',
                    text: data.message,
                    confirmButtonColor: '#4154f1'
                }).then(() => window.location.reload());
            } else {
                const firstErr = data.errors ? Object.values(data.errors).flat()[0] : null;
                Swal.fire('Gagal!', firstErr || data.message || 'Terjadi kesalahan validasi.', 'error');
            }
        });
    }

    function archiveSchedule(scheduleId) {
        Swal.fire({
            title: 'Arsipkan Jadwal Perwalian?',
            text: 'Jadwal yang diarsipkan tidak lagi tampil pada daftar jadwal aktif mahasiswa.',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#4154f1',
            cancelButtonColor: '#899bbd',
            confirmButtonText: 'Ya, Arsipkan',
            cancelButtonText: 'Batal'
        }).then((result) => {
            if (result.isConfirmed) {
                fetch(`/advisor/schedule/${scheduleId}/deactivate`, {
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
                        Swal.fire('Diarsipkan!', data.message, 'success').then(() => window.location.reload());
                    } else {
                        Swal.fire('Gagal!', data.message || 'Tidak dapat mengarsipkan jadwal.', 'error');
                    }
                });
            }
        });
    }

    function validateAdvisorMbkm(mbkmId, action, studentName) {
        Swal.fire({
            title: `Setujui Konversi MK MBKM ${studentName}?`,
            text: 'Pengajuan konversi akan disetujui oleh Dosen Wali dan diteruskan ke Kaprodi untuk validasi akhir & Auto-Sync KRS.',
            icon: 'question',
            showCancelButton: true,
            confirmButtonColor: '#2eca6a',
            cancelButtonColor: '#899bbd',
            confirmButtonText: 'Ya, Setujui Konversi',
            cancelButtonText: 'Batal'
        }).then((result) => {
            if (result.isConfirmed) {
                fetch(`/advisor/mbkm/${mbkmId}`, {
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
                        Swal.fire({ icon: 'success', title: 'Disetujui Dosen Wali!', text: data.message, confirmButtonColor: '#4154f1' })
                            .then(() => window.location.reload());
                    } else {
                        Swal.fire('Gagal!', data.message, 'error');
                    }
                });
            }
        });
    }

    function promptRejectAdvisorMbkm(mbkmId, studentName) {
        Swal.fire({
            title: `Minta Perbaikan Konversi MBKM ${studentName}?`,
            input: 'textarea',
            inputLabel: 'Catatan Revisi Konversi MK',
            inputPlaceholder: 'Tuliskan penyesuaian mata kuliah konversi yang perlu diperbaiki mahasiswa...',
            showCancelButton: true,
            confirmButtonColor: '#dc3545',
            confirmButtonText: 'Kirim Revisi',
            cancelButtonText: 'Batal'
        }).then((result) => {
            if (result.isConfirmed) {
                fetch(`/advisor/mbkm/${mbkmId}`, {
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
                    Swal.fire('Dikembalikan', data.message, 'info').then(() => window.location.reload());
                });
            }
        });
    }
</script>
@endsection
