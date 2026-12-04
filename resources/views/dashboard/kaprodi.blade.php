@extends('layouts.app', ['title' => $pageTitle ?? 'Portal Kaprodi | SIAKAD KRS UTM'])

@section('content')
<section class="section dashboard animate-view">
    @php
        $currentPage = $activePage ?? 'quota';
        $prefix = $routePrefix ?? 'kaprodi';
        $portalHomeRoute = $prefix === 'admin' ? 'admin.masa_krs' : 'kaprodi.kuota';
        $portalHeading = $prefix === 'admin' ? 'Portal Admin Akademik' : 'Portal Kaprodi';
        $portalRoleDesc = $prefix === 'admin' ? 'Administrator Akademik & Masa KRS S1 Teknik Informatika' : 'Koordinator Program Studi S1 Teknik Informatika';
    @endphp

    @if($currentPage === 'quota')
    <!-- 2. TAB 1: EVALUASI PERMINTAAN KUOTA PENUH -->
    <div id="kpView_quota" class="kp-view space-y-6">
        <div class="pagetitle flex flex-col md:flex-row md:items-center justify-between gap-4">
            <div>
                <h1>{{ $portalHeading }} &mdash; {{ $user->name }}</h1>
                <nav aria-label="Breadcrumb">
                    <ol class="nice-breadcrumb mb-0!">
                        <li><a href="{{ route($portalHomeRoute) }}">Beranda</a></li>
                        <li class="breadcrumb-sep">/</li>
                        <li>{{ $portalRoleDesc }}</li>
                        <li class="breadcrumb-sep">/</li>
                        <li class="active">NIP. <span class="font-mono">{{ $user->identifier }}</span></li>
                    </ol>
                </nav>
            </div>
        </div>

        <!-- TOP KPI INFO CARDS -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">

            <!-- Card 1: Masa KRS Status (Otoritas Kaprodi) -->
            <div class="nice-card info-card sales-card mb-0!">
                <div class="nice-card-body">
                    <h5 class="nice-card-title">Masa Pengisian KRS <span>| Ganjil</span></h5>
                    <div class="flex items-center">
                        <div class="card-icon">
                            <x-icon name="key" class="w-7 h-7" />
                        </div>
                        <div class="ps-4">
                            <h6 class="{{ $isKrsOpen ? 'text-[#2eca6a]!' : 'text-[#ff771d]!' }} text-[22px]!">{{ $isKrsOpen ? 'DIBUKA' : 'DITUTUP' }}</h6>
                            <a href="{{ route($prefix . '.masa_krs') }}" class="text-[#4154f1] hover:underline text-[12px] font-semibold pt-1 block">
                                Kelola Masa KRS &rarr;
                            </a>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Card 2: Quota Requests -->
            <div class="nice-card info-card customers-card mb-0!">
                <div class="nice-card-body">
                    <h5 class="nice-card-title">Permintaan Kuota</h5>
                    <div class="flex items-center">
                        <div class="card-icon">
                            <x-icon name="chat-bubble" class="w-7 h-7" />
                        </div>
                        <div class="ps-4">
                            <h6 class="tabular-nums">{{ $stats['pending_quota_requests'] }}</h6>
                            <span class="text-[#2eca6a] text-[13px] font-bold pt-1">{{ $stats['resolved_quota_requests'] }} selesai</span>
                            <span class="text-[#899bbd] text-[13px] pt-1 ps-1">pengajuan</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Card 3: MBKM Validation -->
            <div class="nice-card info-card sales-card mb-0!">
                <div class="nice-card-body">
                    <h5 class="nice-card-title">Validasi MBKM <span>| 20 SKS</span></h5>
                    <div class="flex items-center">
                        <div class="card-icon">
                            <x-icon name="academic-cap" class="w-7 h-7" />
                        </div>
                        <div class="ps-4">
                            <h6 class="tabular-nums">{{ $stats['pending_mbkm'] }}</h6>
                            <span class="text-[#2eca6a] text-[13px] font-bold pt-1">{{ $stats['approved_mbkm'] }} ACC</span>
                            <span class="text-[#899bbd] text-[13px] pt-1 ps-1">berkas</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Card 4: Total Courses -->
            <div class="nice-card info-card revenue-card mb-0!">
                <div class="nice-card-body">
                    <h5 class="nice-card-title">Katalog Kelas</h5>
                    <div class="flex items-center">
                        <div class="card-icon">
                            <x-icon name="book-open" class="w-7 h-7" />
                        </div>
                        <div class="ps-4">
                            <h6 class="tabular-nums">{{ $stats['total_courses'] }}</h6>
                            <span class="text-[#dc3545] text-[13px] font-bold pt-1">{{ $stats['full_classes'] }} Penuh</span>
                            <span class="text-[#899bbd] text-[13px] pt-1 ps-1">kelas</span>
                        </div>
                    </div>
                </div>
            </div>

        </div>

        <div class="nice-card">
            <div class="nice-card-body space-y-4">
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 border-b border-[#ebeef4] pb-2">
                    <div>
                        <h5 class="nice-card-title pb-1!">Evaluasi Permintaan Kuota Penuh</h5>
                        <p class="text-[12px] text-[#899bbd] m-0">&lt; 10 peminat: tambah kuota (jumlah kursi custom) &middot; &ge; 10 peminat: buka kelas paralel</p>
                    </div>
                </div>

                <div class="space-y-4">
                    @forelse($quotaRequests as $qr)
                        @php $isPending = $qr->kaprodi_decision === 'pending'; @endphp
                        <div class="p-5 rounded-[5px] border {{ $isPending ? 'border-[#ffd5b8] bg-[#ffecdf]/35' : 'border-[#ebeef4] bg-[#f6f9ff]' }} space-y-3 text-[13px]">
                            <div class="flex flex-col sm:flex-row sm:items-start justify-between gap-3">
                                <div>
                                    <div class="flex flex-wrap items-center gap-2">
                                        <span class="font-mono text-[11px] font-bold px-2 py-0.5 rounded badge-soft-primary">{{ $qr->request_number }}</span>
                                        <span class="font-bold text-[#012970]">{{ $qr->user->name }} (NIM: {{ $qr->user->identifier }}, Kelas {{ $qr->user->kelas }})</span>
                                    </div>
                                    <h3 class="font-bold text-[#012970] text-[15px] mt-1.5 mb-0">
                                        {{ $qr->course->name }} (<span class="font-mono text-[#4154f1]">{{ $qr->course->code }}</span>) | Kelas {{ $qr->course->kelas }}
                                    </h3>
                                    <div class="text-xs text-[#899bbd] mt-0.5">
                                        Kapasitas Saat Ini: <strong class="text-[#dc3545] font-mono">{{ $qr->course->enrolled }}/{{ $qr->course->quota }} Kursi</strong> | Jadwal: {{ $qr->course->schedule }} ({{ $qr->course->room }})
                                    </div>
                                </div>

                                <div class="flex sm:flex-col items-center sm:items-end justify-between gap-1.5 shrink-0">
                                    <div class="flex flex-wrap items-center gap-1.5 justify-end">
                                        @if($isPending && !empty($qr->queue_position))
                                            <span class="px-2.5 py-1 rounded-[4px] font-bold text-[11px] badge-soft-primary">
                                                Prioritas Antrean #{{ $qr->queue_position }}
                                            </span>
                                        @endif
                                        <span class="px-2.5 py-1 rounded-[4px] font-bold text-[11px] {{ $isPending ? 'badge-soft-warning' : ($qr->kaprodi_decision === 'rejected' ? 'badge-soft-danger' : 'badge-soft-success') }}">
                                            {{ $isPending ? 'Menunggu Evaluasi Kaprodi' : ($qr->kaprodi_decision === 'rejected' ? 'Ditolak' : 'Disetujui & Kuota Diperbarui') }}
                                        </span>
                                    </div>
                                    <span class="text-[11px] font-mono text-[#919191]">{{ $qr->created_at->timezone('Asia/Jakarta')->locale('id')->translatedFormat('l, d F Y, H:i') }} WIB</span>
                                </div>
                            </div>

                            <div class="p-3 rounded-[4px] bg-white border border-[#ebeef4] text-[#012970] text-xs flex flex-wrap items-center justify-between gap-2">
                                <div class="flex items-center gap-2">
                                    <x-icon name="check-badge" class="w-4 h-4 text-[#4154f1] shrink-0" />
                                    <span>{{ $qr->system_validation_note ?? 'Lolos Validasi Otomatis: Mahasiswa aktif Semester 5 & membutuhkan mata kuliah ini.' }}</span>
                                </div>
                                <span class="font-bold font-mono badge-soft-primary px-2.5 py-0.5 rounded">
                                    Peminat: {{ $qr->system_peminat_count }} Mhs
                                </span>
                            </div>

                            <p class="text-[#444444] italic m-0">"{{ $qr->notes }}"</p>

                            @if($qr->kaprodi_response_note)
                                <div class="p-3 rounded-[4px] bg-[#e0f8e9] border border-[#b8f0cd] text-[#198754] text-xs">
                                    <strong>Catatan Tindak Lanjut Kaprodi:</strong> {{ $qr->kaprodi_response_note }}
                                </div>
                            @endif

                            @if($isPending)
                                <div class="pt-3 border-t border-[#ebeef4] flex flex-wrap items-center gap-2">
                                    <div class="inline-flex items-center gap-1.5 bg-white border border-[#dfe2fe] rounded-[4px] p-1">
                                        <label for="customAddQuota_{{ $qr->id }}" class="text-[11px] font-bold text-[#012970] pl-2">Tambah</label>
                                        <input
                                            type="number"
                                            id="customAddQuota_{{ $qr->id }}"
                                            min="1"
                                            max="200"
                                            value="15"
                                            aria-label="Jumlah penambahan kuota kursi"
                                            class="w-16 px-2 py-1 text-xs font-mono font-bold text-[#012970] border border-[#ced4da] rounded-[3px] focus:outline-none focus:border-[#4154f1]"
                                        />
                                        <span class="text-[11px] font-semibold text-[#51678f] pr-1">Kursi</span>
                                        <button
                                            type="button"
                                            onclick="executeQuotaDecision('{{ $qr->id }}', 'tambah_kuota', '{{ addslashes($qr->course->name) }}')"
                                            class="py-1.5 px-3 btn-nice-primary text-xs inline-flex items-center gap-1.5"
                                        >
                                            <x-icon name="plus-circle" class="w-4 h-4" />
                                            <span>Tambah Kuota</span>
                                        </button>
                                    </div>

                                    <button
                                        type="button"
                                        onclick="executeQuotaDecision('{{ $qr->id }}', 'buka_paralel', '{{ addslashes($qr->course->name) }}', 40)"
                                        class="py-2 px-3.5 btn-nice-navy text-xs inline-flex items-center gap-1.5"
                                    >
                                        <x-icon name="plus" class="w-4 h-4" />
                                        <span>Buka Kelas Paralel Baru (IF 7C)</span>
                                    </button>

                                    <button
                                        type="button"
                                        onclick="promptRejectQuota('{{ $qr->id }}', '{{ addslashes($qr->course->name) }}')"
                                        class="py-2 px-3.5 btn-nice-danger-soft text-xs"
                                    >
                                        Tolak Pengajuan
                                    </button>
                                </div>
                            @endif
                        </div>
                    @empty
                        <div class="py-10 text-center text-[#899bbd] text-[13px]">
                            Tidak ada antrean permintaan kuota mata kuliah saat ini.
                        </div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
    @endif

    @if($currentPage === 'mbkm')
    <!-- 3. TAB 2: VALIDASI JALUR MBKM -->
    <div id="kpView_mbkm" class="kp-view space-y-6">
        <div class="pagetitle">
            <h1>Validasi Konversi MBKM (20 SKS)</h1>
            <nav aria-label="Breadcrumb">
                <ol class="nice-breadcrumb mb-0!">
                    <li><a href="{{ route($portalHomeRoute) }}">Beranda</a></li>
                    <li class="breadcrumb-sep">/</li>
                    <li class="active">Validasi Jalur MBKM</li>
                </ol>
            </nav>
        </div>

        <div class="nice-card">
            <div class="nice-card-body space-y-4">
                <h5 class="nice-card-title">Validasi Konversi MBKM <span>| 20 SKS</span></h5>

                <div class="space-y-4">
                    @forelse($mbkmApplications as $mb)
                        @php
                            $isPendingAdvisor = $mb->status === 'pending';
                            $isReadyKaprodi = $mb->status === 'advisor_approved';
                            $badgeClass = $mb->status === 'approved'
                                ? 'badge-soft-success'
                                : ($mb->status === 'rejected'
                                    ? 'badge-soft-danger'
                                    : ($isReadyKaprodi ? 'badge-soft-primary' : 'badge-soft-warning'));
                            $statusLabel = $mb->status === 'approved'
                                ? 'Disahkan & Auto-Sync ke KRS'
                                : ($mb->status === 'rejected'
                                    ? 'Perlu Perbaikan'
                                    : ($isReadyKaprodi ? 'Disetujui Dosen Wali • Siap Validasi Kaprodi' : 'Menunggu Persetujuan Dosen Wali'));
                            $convList = is_array($mb->converted_courses) && count($mb->converted_courses) > 0
                                ? $mb->converted_courses
                                : \App\Models\MbkmApplication::defaultConversions();
                        @endphp
                        <div class="p-5 rounded-[5px] border {{ $isReadyKaprodi ? 'border-[#dfe2fe] bg-[#f6f6fe]/60' : 'border-[#ebeef4] bg-[#f6f9ff]' }} space-y-3 text-[13px]">
                            <div class="flex flex-col sm:flex-row sm:items-start justify-between gap-3">
                                <div>
                                    <span class="font-bold text-[#444444]">{{ $mb->user->name }} (NIM: {{ $mb->user->identifier }} | Kelas {{ $mb->user->kelas }})</span>
                                    <h3 class="font-bold text-[#012970] text-[15px] mt-1 mb-0">
                                        {{ $mb->program_name }} ({{ $mb->mitra }})
                                    </h3>
                                    <div class="text-xs text-[#899bbd] mt-0.5">
                                        Posisi: <strong class="text-[#012970]">{{ $mb->role_position }}</strong> | Durasi: {{ $mb->duration }}
                                    </div>
                                </div>
                                <span class="px-2.5 py-1 rounded-[4px] font-bold text-[11px] shrink-0 {{ $badgeClass }}">
                                    {{ $statusLabel }}
                                </span>
                            </div>

                            <div class="p-3 rounded-[4px] bg-white border border-[#ebeef4] flex flex-wrap items-center justify-between gap-2">
                                <div class="flex items-center gap-2 text-[#012970]">
                                    <x-icon name="document-text" class="w-4 h-4 text-[#4154f1]" />
                                    <span>Lampiran Surat Penerimaan: <strong class="font-mono text-[#4154f1]">{{ $mb->acceptance_letter_path }}</strong></span>
                                </div>
                                <span class="text-[11px] font-bold badge-soft-success px-2 py-0.5 rounded">Terverifikasi Otentik</span>
                            </div>

                            <div class="space-y-1.5">
                                <div class="font-bold text-[#012970]">Rancangan Mata Kuliah Ekivalensi / Konversi ({{ collect($convList)->sum('sks') }} SKS):</div>
                                <div class="grid grid-cols-1 sm:grid-cols-2 gap-2 text-xs">
                                    @foreach($convList as $cv)
                                        <div class="p-2.5 rounded-[4px] bg-white text-[#012970] border border-[#ebeef4]">{{ $cv['code'] }} | {{ $cv['name'] }} ({{ $cv['sks'] }} SKS)</div>
                                    @endforeach
                                </div>
                            </div>

                            @if($mb->advisor_note)
                                <div class="p-3 rounded-[4px] bg-[#e0f8e9] border border-[#b8f0cd] text-[#0f5132] text-xs">
                                    <strong>Persetujuan Dosen Wali:</strong> {{ $mb->advisor_note }}
                                </div>
                            @endif

                            @if($mb->rejection_note)
                                <div class="p-3 rounded-[4px] bg-[#f8d7da] border border-[#f5c2c7] text-[#b02a37] text-xs">
                                    <strong>Catatan Perbaikan:</strong> {{ $mb->rejection_note }}
                                </div>
                            @endif

                            @if($isReadyKaprodi)
                                <div class="pt-3 border-t border-[#ebeef4] flex flex-wrap items-center gap-2">
                                    <button
                                        type="button"
                                        onclick="validateMbkmAction('{{ $mb->id }}', 'setuju', '{{ addslashes($mb->user->name) }}')"
                                        class="py-2 px-4 btn-nice-success text-xs inline-flex items-center gap-1.5"
                                    >
                                        <x-icon name="check-circle" class="w-4 h-4" />
                                        <span>Validasi &amp; Auto-Sync Konversi ke KRS</span>
                                    </button>
                                    <button
                                        type="button"
                                        onclick="promptRejectMbkm('{{ $mb->id }}', '{{ addslashes($mb->user->name) }}')"
                                        class="py-2 px-3.5 btn-nice-danger-soft text-xs"
                                    >
                                        Minta Perbaikan Berkas
                                    </button>
                                </div>
                            @elseif($isPendingAdvisor)
                                <div class="pt-2 border-t border-[#ebeef4] text-xs text-[#664d03] font-semibold">
                                    Menunggu persetujuan rencana mata kuliah konversi dari Dosen Wali sebelum divalidasi Kaprodi.
                                </div>
                            @endif
                        </div>
                    @empty
                        <div class="py-10 text-center text-[#899bbd] text-[13px]">
                            Tidak ada pengajuan program MBKM saat ini.
                        </div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
    @endif

    @if($currentPage === 'krs_period')
    <!-- 3B. TAB: KENDALI MASA PENGISIAN KRS (Otoritas Kaprodi + Auto-ACC saat ditutup) -->
    <div id="kpView_krs_period" class="kp-view space-y-6">
        <div class="pagetitle">
            <h1>Kendali Masa Pengisian KRS</h1>
            <nav aria-label="Breadcrumb">
                <ol class="nice-breadcrumb mb-0!">
                    <li><a href="{{ route($portalHomeRoute) }}">Beranda</a></li>
                    <li class="breadcrumb-sep">/</li>
                    <li class="active">Kendali Masa KRS</li>
                </ol>
            </nav>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <div class="nice-card info-card sales-card mb-0!">
                <div class="nice-card-body">
                    <h5 class="nice-card-title">Status Masa KRS <span>| Ganjil 2026/2027</span></h5>
                    <div class="flex items-center">
                        <div class="card-icon">
                            <x-icon name="key" class="w-7 h-7" />
                        </div>
                        <div class="ps-4">
                            <h6 class="{{ $isKrsOpen ? 'text-[#2eca6a]!' : 'text-[#ff771d]!' }} text-[22px]!">{{ $isKrsOpen ? 'DIBUKA' : 'DITUTUP' }}</h6>
                            <span class="text-[#51678f] text-[12px] pt-1 block">Otoritas Kaprodi S1 TI</span>
                        </div>
                    </div>
                </div>
            </div>

            <div class="nice-card info-card revenue-card mb-0!">
                <div class="nice-card-body">
                    <h5 class="nice-card-title">Status ACC Mahasiswa <span>| {{ $stats['total_students'] ?? 0 }} Mhs</span></h5>
                    <div class="flex items-center">
                        <div class="card-icon">
                            <x-icon name="check-circle" class="w-7 h-7" />
                        </div>
                        <div class="ps-4">
                            <h6 class="tabular-nums">{{ $stats['approved_krs'] ?? 0 }}</h6>
                            <span class="text-[#ff771d] text-[13px] font-bold pt-1">{{ $stats['unapproved_krs'] ?? 0 }} Belum ACC</span>
                        </div>
                    </div>
                </div>
            </div>

            <div class="nice-card info-card customers-card mb-0!">
                <div class="nice-card-body">
                    <h5 class="nice-card-title">Katalog Kelas Aktif <span>| S1 TI</span></h5>
                    <div class="flex items-center">
                        <div class="card-icon">
                            <x-icon name="book-open" class="w-7 h-7" />
                        </div>
                        <div class="ps-4">
                            <h6 class="tabular-nums">{{ $stats['total_courses'] ?? 0 }}</h6>
                            <span class="text-[#dc3545] text-[13px] font-bold pt-1">{{ $stats['full_classes'] ?? 0 }} Penuh</span>
                            <span class="text-[#899bbd] text-[13px] pt-1 ps-1">kelas</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="nice-card mb-0!">
            <div class="nice-card-body-padded flex flex-col md:flex-row md:items-center justify-between gap-4">
                <div class="space-y-1">
                    <h5 class="nice-card-title p-0!">Kendali Pembukaan &amp; Penutupan Masa Pengisian KRS</h5>
                    <p class="text-[13px] text-[#444444] m-0">
                        Kaprodi menentukan kapan masa pengisian KRS dibuka dan ditutup. Apabila masa pengisian KRS <strong>ditutup/berakhir</strong>, seluruh KRS mahasiswa yang belum di-ACC akan <strong>ter-ACC otomatis oleh sistem</strong>.
                    </p>
                </div>
                <button
                    type="button"
                    onclick="toggleMasaKrsKaprodi()"
                    class="px-5 py-2.5 text-xs font-bold inline-flex items-center gap-2 shrink-0 {{ $isKrsOpen ? 'btn-nice-warning' : 'btn-nice-success' }}"
                >
                    <x-icon name="key" class="w-4 h-4" />
                    <span>{{ $isKrsOpen ? 'Tutup Masa KRS (Auto-ACC)' : 'Buka Masa Pengisian KRS' }}</span>
                </button>
            </div>
        </div>

        <div class="nice-card mb-0!">
            <div class="nice-card-body">
                <h5 class="nice-card-title">Status KRS Mahasiswa Saat Ini</h5>
                <div class="overflow-x-auto">
                    <table class="nice-table text-[13px]!">
                        <thead>
                            <tr>
                                <th>Mahasiswa</th>
                                <th>NIM</th>
                                <th>Jalur</th>
                                <th class="text-center!">Beban SKS</th>
                                <th>Status Pengesahan</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($students ?? [] as $st)
                                @php
                                    $stKrs = $st->krs;
                                    $stStatus = $stKrs->status ?? 'draft';
                                    $stSks = $stKrs ? $stKrs->courses->sum('sks') : 0;
                                @endphp
                                <tr>
                                    <td class="font-bold text-[#012970]">{{ $st->name }}</td>
                                    <td class="font-mono text-[#4154f1] font-bold">{{ $st->identifier }}</td>
                                    <td><span class="px-2 py-0.5 rounded text-[11px] font-bold uppercase badge-soft-primary">{{ $stKrs->path ?? 'reguler' }}</span></td>
                                    <td class="text-center font-mono font-bold text-[#012970]">{{ $stSks }} SKS</td>
                                    <td>
                                        <span class="px-2.5 py-0.5 rounded text-[11px] font-bold {{ $stStatus === 'approved' ? 'badge-soft-success' : ($stStatus === 'revision' ? 'badge-soft-danger' : 'badge-soft-warning') }}">
                                            {{ $stStatus === 'approved' ? 'Sudah ACC (Resmi)' : ($stStatus === 'revision' ? 'Perlu Revisi' : 'Menunggu ACC') }}
                                        </span>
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

    @if($currentPage === 'krs_management')
    <!-- 4. TAB 3: JADWAL & TAMBAH MATA KULIAH (Awal & Kelas Penuh) -->
    <div id="kpView_krs_management" class="kp-view space-y-6">
        <div class="pagetitle">
            <h1>Jadwal &amp; Tambah Mata Kuliah</h1>
            <nav aria-label="Breadcrumb">
                <ol class="nice-breadcrumb mb-0!">
                    <li><a href="{{ route($portalHomeRoute) }}">Beranda</a></li>
                    <li class="breadcrumb-sep">/</li>
                    <li class="active">Jadwal &amp; Tambah MK</li>
                </ol>
            </nav>
        </div>

        <div class="nice-card mb-0!">
            <div class="nice-card-body space-y-4">
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 border-b border-[#ebeef4] pb-3">
                    <div>
                        <h5 class="nice-card-title p-0!">Tambah Mata Kuliah &amp; Penyusunan Jadwal Perkuliahan</h5>
                        <p class="text-xs text-[#51678f] m-0 mt-0.5">Kaprodi menyusun jadwal perkuliahan dari awal semester maupun membuka kelas/rombel tambahan saat kelas penuh. Sistem memeriksa bentrok ruangan dan menampilkan opsi ruangan yang tersedia.</p>
                    </div>
                    @if($fullCourses->isNotEmpty())
                        <select id="prefillFullCourse" onchange="prefillFromFullCourse()" class="nice-select text-xs! font-semibold w-auto!">
                            <option value="">-- Isi Cepat dari Kelas Penuh ({{ $fullCourses->count() }}) --</option>
                            @foreach($fullCourses as $fc)
                                <option value="{{ $fc->id }}"
                                    data-code="{{ $fc->code }}"
                                    data-name="{{ $fc->name }}"
                                    data-sks="{{ $fc->sks }}"
                                    data-semester="{{ $fc->semester }}"
                                    data-prereq-code="{{ $fc->prerequisite_course_code ?? '' }}"
                                    data-lecturer-id="{{ $fc->lecturer_id }}"
                                    data-lecturer="{{ $fc->lecturer }}"
                                    data-mandatory="{{ $fc->is_mandatory ? '1' : '0' }}">
                                    {{ $fc->code }} - {{ $fc->name }} ({{ $fc->enrolled }}/{{ $fc->quota }})
                                </option>
                            @endforeach
                        </select>
                    @endif
                </div>

                <form onsubmit="handleStoreCourse(event)" class="space-y-4 text-[13px]">
                    <div class="grid grid-cols-1 sm:grid-cols-4 gap-4">
                        <div>
                            <label for="addMkId" class="block font-semibold text-[#012970] mb-1">ID Unik MK</label>
                            <input type="text" id="addMkId" required placeholder="Contoh: MK10" class="nice-input font-mono" />
                        </div>
                        <div>
                            <label for="addMkCode" class="block font-semibold text-[#012970] mb-1">Kode Mata Kuliah</label>
                            <input type="text" id="addMkCode" required placeholder="Contoh: IF24510" class="nice-input font-mono" />
                        </div>
                        <div class="sm:col-span-2">
                            <label for="addMkName" class="block font-semibold text-[#012970] mb-1">Nama Mata Kuliah</label>
                            <input type="text" id="addMkName" required placeholder="Contoh: Pemrograman Internet of Things" class="nice-input" />
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-5 gap-4">
                        <div>
                            <label for="addMkSemester" class="block font-semibold text-[#012970] mb-1">Paket Semester</label>
                            <select id="addMkSemester" required class="nice-select">
                                @for($sem = 1; $sem <= 8; $sem++)
                                    <option value="{{ $sem }}" {{ $sem === 5 ? 'selected' : '' }}>Paket Semester {{ $sem }}</option>
                                @endfor
                            </select>
                        </div>
                        <div>
                            <label for="addMkSks" class="block font-semibold text-[#012970] mb-1">Bobot SKS</label>
                            <input type="number" id="addMkSks" required min="1" max="6" value="3" class="nice-input" />
                        </div>
                        <div>
                            <label for="addMkKelas" class="block font-semibold text-[#012970] mb-1">Rombel Kelas</label>
                            <input type="text" id="addMkKelas" required value="IF 7B" class="nice-input" />
                        </div>
                        <div>
                            <label for="addMkQuota" class="block font-semibold text-[#012970] mb-1">Kapasitas Kursi (Kuota)</label>
                            <input type="number" id="addMkQuota" required min="10" max="100" value="40" class="nice-input" />
                        </div>
                        <div>
                            <label for="addMkMandatory" class="block font-semibold text-[#012970] mb-1">Sifat Mata Kuliah</label>
                            <select id="addMkMandatory" class="nice-select">
                                <option value="1">Wajib</option>
                                <option value="0">Pilihan</option>
                            </select>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-4 gap-4">
                        <div>
                            <label for="addMkDay" class="block font-semibold text-[#012970] mb-1">Hari</label>
                            <select id="addMkDay" onchange="updateKaprodiRoomAvailability()" class="nice-select">
                                <option value="Senin">Senin</option>
                                <option value="Selasa">Selasa</option>
                                <option value="Rabu">Rabu</option>
                                <option value="Kamis">Kamis</option>
                                <option value="Jumat">Jumat</option>
                            </select>
                        </div>
                        <div>
                            <label for="addMkStart" class="block font-semibold text-[#012970] mb-1">Jam Mulai - Selesai</label>
                            <div class="flex items-center gap-1">
                                <input type="time" id="addMkStart" aria-label="Jam Mulai" value="09:30" onchange="updateKaprodiRoomAvailability()" class="nice-input text-center font-mono" />
                                <span class="text-[#899bbd]">-</span>
                                <input type="time" id="addMkEnd" aria-label="Jam Selesai" value="12:00" onchange="updateKaprodiRoomAvailability()" class="nice-input text-center font-mono" />
                            </div>
                        </div>
                        <div>
                            <label for="addMkRoom" class="block font-semibold text-[#012970] mb-1">Ruangan / Laboratorium</label>
                            @php
                                $kpRoomOptions = $rooms->pluck('name')->merge($allCourses->pluck('room'))->unique()->sort()->values();
                            @endphp
                            <select id="addMkRoom" required onchange="updateKaprodiRoomAvailability(false)" class="nice-select">
                                @foreach($kpRoomOptions as $roomName)
                                    <option value="{{ $roomName }}">{{ $roomName }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            @php
                                $defaultLecturer = $lecturers->first(fn($l) => str_contains(strtolower($l->name), 'fika')) ?? $lecturers->first();
                            @endphp
                            <label for="lecturerDropdownTrigger" class="block font-semibold text-[#012970] mb-1">Dosen Pengampu</label>
                            <div class="relative" id="lecturerDropdownWrapper">
                                <input type="hidden" id="addMkLecturerId" value="{{ $defaultLecturer->id ?? '' }}" />
                                <button
                                    type="button"
                                    id="lecturerDropdownTrigger"
                                    onclick="toggleLecturerDropdown()"
                                    aria-expanded="false"
                                    aria-haspopup="listbox"
                                    class="nice-input flex items-center justify-between gap-2 text-left cursor-pointer"
                                >
                                    <span id="addMkLecturerLabel" class="truncate text-[#012970] font-medium">
                                        {{ $defaultLecturer->name ?? 'Pilih Dosen Pengampu...' }}
                                    </span>
                                    <x-icon name="chevron-down" class="w-4 h-4 text-[#899bbd] shrink-0" />
                                </button>

                                <div id="lecturerDropdownPanel" class="hidden absolute left-0 right-0 mt-1 z-[1040] bg-white border border-[#cbd5e1] rounded-[5px] shadow-lg overflow-hidden">
                                    <div class="p-2 bg-[#f6f9ff] border-b border-[#ebeef4] space-y-1.5">
                                        <div class="relative">
                                            <span class="absolute inset-y-0 left-0 pl-2.5 flex items-center pointer-events-none text-[#899bbd]">
                                                <x-icon name="magnifying-glass" class="w-3.5 h-3.5" />
                                            </span>
                                            <input
                                                type="text"
                                                id="lecturerLiveSearchInput"
                                                placeholder="Cari nama dosen..."
                                                oninput="filterLecturerOptions()"
                                                onkeydown="handleLecturerSearchKeydown(event)"
                                                autocomplete="off"
                                                aria-label="Cari nama dosen"
                                                class="nice-input pl-8! py-1.5! text-xs!"
                                            />
                                        </div>
                                        <div id="lecturerFilterCount" class="text-[11px] text-[#51678f] font-semibold px-0.5">
                                            Menampilkan {{ $lecturers->count() }} dari {{ $lecturers->count() }} dosen
                                        </div>
                                    </div>

                                    <div id="lecturerOptionsList" role="listbox" class="max-h-56 overflow-y-auto divide-y divide-[#ebeef4]">
                                        @foreach($lecturers as $lec)
                                            @php $isLecSelected = $defaultLecturer && $defaultLecturer->id === $lec->id; @endphp
                                            <button
                                                type="button"
                                                role="option"
                                                aria-selected="{{ $isLecSelected ? 'true' : 'false' }}"
                                                data-id="{{ $lec->id }}"
                                                data-name="{{ $lec->name }}"
                                                onclick="selectKaprodiLecturer('{{ $lec->id }}')"
                                                class="lecturer-option-btn w-full text-left px-3 py-2 transition flex items-center justify-between gap-2 {{ $isLecSelected ? 'bg-[#f6f6fe]' : 'hover:bg-[#f6f9ff]' }}"
                                            >
                                                <span class="font-semibold text-xs text-[#012970] leading-snug truncate">{{ $lec->name }}</span>
                                                <span class="lecturer-check-icon {{ $isLecSelected ? '' : 'hidden' }} text-[#4154f1] shrink-0">
                                                    <x-icon name="check" class="w-4 h-4" />
                                                </span>
                                            </button>
                                        @endforeach
                                    </div>

                                    <div id="lecturerEmptyState" class="hidden py-5 px-3 text-center text-xs text-[#899bbd]">
                                        Tidak ada dosen yang cocok dengan pencarian.
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div>
                        <label for="addMkPrerequisite" class="block font-semibold text-[#012970] mb-1">
                            Mata Kuliah Prasyarat <span class="text-[#899bbd] font-normal">(Opsional &mdash; kosongkan jika tanpa prasyarat)</span>
                        </label>
                        <select id="addMkPrerequisite" class="nice-select">
                            <option value="" data-name="">-- Tanpa Prasyarat (Kosong / Langsung Dapat Diambil) --</option>
                            @foreach($prerequisiteOptions ?? [] as $prCode => $prName)
                                <option value="{{ $prCode }}" data-name="{{ $prName }}">{{ $prCode }} &mdash; {{ $prName }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div id="addMkRoomStatus" class="p-3 rounded-[5px] text-xs border"></div>

                    <div class="pt-1">
                        <button type="submit" class="py-2.5 px-5 btn-nice-primary text-[13px] inline-flex items-center gap-1.5">
                            <x-icon name="plus" class="w-4 h-4" />
                            <span>Simpan Mata Kuliah Baru</span>
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <div class="nice-card mb-0!">
            <div class="nice-card-body space-y-4">
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 border-b border-[#ebeef4] pb-2">
                    <h5 class="nice-card-title pb-0!">Daftar Mata Kuliah</h5>
                    <div class="flex items-center gap-2">
                        <label for="kpCoursePackageSelect" class="text-xs font-semibold text-[#012970] shrink-0">Paket Mata Kuliah:</label>
                        <select id="kpCoursePackageSelect" onchange="selectKaprodiCoursePackage(this.value)" class="nice-select text-xs! font-semibold">
                            @foreach($coursePackages as $pkgSem => $pkgCourses)
                                <option value="{{ $pkgSem }}" {{ (string) $selectedCoursePackage === (string) $pkgSem ? 'selected' : '' }}>
                                    Paket Semester {{ $pkgSem }} ({{ $pkgCourses->count() }} MK)
                                </option>
                            @endforeach
                            <option value="all" {{ (string) $selectedCoursePackage === 'all' ? 'selected' : '' }}>
                                Semua Paket ({{ $allCourses->count() }} MK)
                            </option>
                        </select>
                    </div>
                </div>

                <div class="p-3 rounded-[5px] bg-[#f6f9ff] border border-[#ebeef4] flex flex-col items-start gap-1">
                    @foreach($coursePackages as $pkgSem => $pkgCourses)
                        <button
                            type="button"
                            onclick="selectKaprodiCoursePackage('{{ $pkgSem }}')"
                            data-kp-package-btn="{{ $pkgSem }}"
                            class="kp-package-link text-left text-[13px] underline transition cursor-pointer {{ (string) $selectedCoursePackage === (string) $pkgSem ? 'text-[#012970] font-bold bg-[#dfe2fe]/60 px-2 py-0.5 rounded' : 'text-[#4154f1] font-semibold hover:text-[#012970]' }}"
                        >
                            Paket Semester {{ $pkgSem }} ({{ $pkgCourses->count() }} Kelas)
                        </button>
                    @endforeach
                </div>

                <div class="overflow-x-auto">
                    <table class="nice-table">
                        <thead>
                            <tr>
                                <th class="text-center! w-10">No</th>
                                <th>Kode</th>
                                <th>Mata Kuliah</th>
                                <th>Dosen Pengampu</th>
                                <th>Kelas</th>
                                <th class="text-center!">W/P</th>
                                <th class="text-center!">SKS</th>
                                <th>Jadwal &amp; Ruang</th>
                                <th class="text-center!">Kapasitas</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($allCourses as $idx => $c)
                                <tr class="kp-course-row" data-semester="{{ $c->semester }}" style="{{ ($selectedCoursePackage !== 'all' && (string) $c->semester !== (string) $selectedCoursePackage) ? 'display: none;' : '' }}">
                                    <td class="kp-row-no text-center font-mono text-xs text-[#51678f]">{{ $idx + 1 }}</td>
                                    <td class="font-mono text-[12px] font-bold text-[#4154f1]">{{ $c->code }}</td>
                                    <td>
                                        <div class="font-bold text-[#012970]">{{ $c->name }}</div>
                                        <div class="text-[10px] font-semibold text-[#51678f]">
                                            Paket Semester {{ $c->semester }}
                                            @if($c->prerequisite_course_code)
                                                &middot; <span class="text-[#ff771d]">Prasyarat: {{ $c->prerequisite_course_code }} ({{ $c->prerequisite_course_name }})</span>
                                            @else
                                                &middot; <span class="text-[#198754]">Tanpa Prasyarat</span>
                                            @endif
                                        </div>
                                    </td>
                                    <td class="text-[#012970]">{{ $c->lecturer }}</td>
                                    <td>
                                        @if(str_contains($c->kelas, 'IF 7C'))
                                            <span class="inline-flex px-2.5 py-0.5 rounded-[4px] font-bold text-xs badge-soft-success">{{ $c->kelas }}</span>
                                        @else
                                            <span class="inline-flex px-2.5 py-0.5 rounded-[4px] font-bold text-xs badge-soft-primary">{{ $c->kelas }}</span>
                                        @endif
                                    </td>
                                    <td class="text-center font-bold text-xs {{ $c->is_mandatory ? 'text-[#4154f1]' : 'text-[#51678f]' }}">
                                        {{ $c->is_mandatory ? 'W' : 'P' }}
                                    </td>
                                    <td class="text-center font-bold text-[#012970] font-mono">{{ $c->sks }}</td>
                                    <td class="text-[#444444]">{{ $c->schedule }} ({{ $c->room }})</td>
                                    <td class="text-center font-mono font-bold {{ $c->enrolled >= $c->quota ? 'text-[#dc3545]' : 'text-[#012970]' }}">
                                        {{ $c->enrolled }}/{{ $c->quota }}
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

    @if($currentPage === 'analysis')
    <!-- 5. TAB 4: ANALISIS RUANG & DOSEN -->
    <div id="kpView_analysis" class="kp-view space-y-6">
        <div class="pagetitle">
            <h1>Distribusi Ruangan &amp; Beban Dosen</h1>
            <nav aria-label="Breadcrumb">
                <ol class="nice-breadcrumb mb-0!">
                    <li><a href="{{ route($portalHomeRoute) }}">Beranda</a></li>
                    <li class="breadcrumb-sep">/</li>
                    <li class="active">Distribusi Ruangan</li>
                </ol>
            </nav>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div class="nice-card mb-0!">
                <div class="nice-card-body">
                    <h5 class="nice-card-title">Ketersediaan Lab &amp; Ruang Kuliah <span>| Gedung F</span></h5>
                    <div class="divide-y divide-[#ebeef4] text-[13px]">
                        @foreach($rooms as $r)
                            <div class="py-3 flex items-center justify-between gap-2">
                                <div>
                                    <div class="font-bold text-[#012970]">{{ $r->name }}</div>
                                    <div class="text-[12px] text-[#899bbd]">Kapasitas: {{ $r->capacity }} Kursi | Slot: {{ $r->slot }}</div>
                                </div>
                                <span class="px-2.5 py-0.5 rounded-[4px] text-[11px] font-bold badge-soft-success shrink-0">
                                    {{ $r->status }}
                                </span>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>

            <div class="nice-card mb-0!">
                <div class="nice-card-body">
                    <h5 class="nice-card-title">Beban Mengajar Dosen Pengampu <span>| S1 TI</span></h5>
                    <div class="divide-y divide-[#ebeef4] text-[13px]">
                        @foreach($lecturers as $l)
                            <div class="py-3 flex items-center justify-between gap-2">
                                <div>
                                    <div class="font-bold text-[#012970]">{{ $l->name }}</div>
                                    <div class="text-[12px] text-[#899bbd]">{{ $l->field }} | Beban: {{ $l->load }}</div>
                                </div>
                                <span class="px-2.5 py-0.5 rounded-[4px] text-[11px] font-bold badge-soft-primary shrink-0">
                                    {{ $l->status }}
                                </span>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </div>
    @endif

</section>

@php
    $kaprodiSchedulesJson = $allCourses->map(fn($c) => [
        'code' => $c->code,
        'name' => $c->name,
        'kelas' => $c->kelas,
        'day' => $c->day,
        'time_start' => $c->time_start,
        'time_end' => $c->time_end,
        'room' => $c->room,
    ])->values();
@endphp

<script>
    const kaprodiCoursesSchedule = @json($kaprodiSchedulesJson);

    function updateKaprodiRoomAvailability(autoSelectFree = true) {
        const dayEl = document.getElementById('addMkDay');
        const startEl = document.getElementById('addMkStart');
        const endEl = document.getElementById('addMkEnd');
        const roomEl = document.getElementById('addMkRoom');
        const statusEl = document.getElementById('addMkRoomStatus');
        if (!dayEl || !startEl || !endEl || !roomEl || !statusEl) return;

        const day = dayEl.value;
        const start = startEl.value;
        const end = endEl.value;

        if (!start || !end || end <= start) {
            statusEl.className = 'p-3 rounded-[5px] text-xs border bg-[#fff3cd] border-[#ffe69c] text-[#664d03]';
            statusEl.textContent = 'Pastikan Jam Selesai lebih akhir daripada Jam Mulai untuk memeriksa ketersediaan ruangan.';
            return;
        }

        const busyMap = {};
        kaprodiCoursesSchedule.forEach(c => {
            if (c.day === day && start < c.time_end && end > c.time_start) {
                busyMap[c.room] = c;
            }
        });

        const freeRooms = [];
        Array.from(roomEl.options).forEach(opt => {
            const roomName = opt.value;
            if (busyMap[roomName]) {
                opt.disabled = true;
                opt.textContent = `${roomName} — Terpakai (${busyMap[roomName].code} ${busyMap[roomName].kelas})`;
            } else {
                opt.disabled = false;
                opt.textContent = `${roomName} (Tersedia)`;
                freeRooms.push(roomName);
            }
        });

        if (autoSelectFree && busyMap[roomEl.value] && freeRooms.length > 0) {
            roomEl.value = freeRooms[0];
        }

        const currentRoom = roomEl.value;
        if (busyMap[currentRoom]) {
            const c = busyMap[currentRoom];
            const buttonsHtml = freeRooms.map(r => `<button type="button" onclick="selectKaprodiRoom('${r.replace(/'/g, "\\'")}')" class="px-2 py-0.5 rounded bg-white border border-[#198754] text-[#146c43] font-semibold hover:bg-[#d1e7dd]">${r}</button>`).join(' ');
            statusEl.className = 'p-3 rounded-[5px] text-xs border bg-[#f8d7da] border-[#f5c2c7] text-[#842029] space-y-2';
            statusEl.innerHTML = `<div><strong>Bentrok Ruangan:</strong> ${currentRoom} terpakai oleh <strong>${c.code} - ${c.name}</strong> (${c.kelas}, ${c.time_start}-${c.time_end} WIB).</div>` +
                (freeRooms.length > 0
                    ? `<div class="flex flex-wrap items-center gap-1.5"><span>Opsi ruangan tersedia:</span> ${buttonsHtml}</div>`
                    : `<div>Semua ruangan sedang terpakai pada jam tersebut. Silakan pilih hari atau jam lain.</div>`);
        } else {
            const freeListText = freeRooms.length > 0 ? freeRooms.join(', ') : '-';
            statusEl.className = 'p-3 rounded-[5px] text-xs border bg-[#e0f8e9] border-[#b8f0cd] text-[#146c43]';
            statusEl.innerHTML = `<strong>Ruangan Tersedia:</strong> ${currentRoom} kosong pada ${day}, ${start} - ${end} WIB. Opsi kosong lainnya: <span class="font-semibold">${freeListText}</span>.`;
        }
    }

    function selectKaprodiRoom(roomName) {
        const roomEl = document.getElementById('addMkRoom');
        if (roomEl) {
            roomEl.value = roomName;
            updateKaprodiRoomAvailability(false);
        }
    }

    document.addEventListener('DOMContentLoaded', () => updateKaprodiRoomAvailability());

    function toggleMasaKrsKaprodi() {
        const isOpen = @json($isKrsOpen);
        Swal.fire({
            title: isOpen ? 'Tutup Masa Pengisian KRS?' : 'Buka Masa Pengisian KRS?',
            text: isOpen
                ? 'Menutup masa pengisian KRS akan mengunci pengubahan mata kuliah dan meng-ACC otomatis seluruh KRS mahasiswa yang belum disahkan.'
                : 'Membuka masa pengisian KRS akan mengizinkan mahasiswa memilih dan mengubah mata kuliah di SIAKAD.',
            icon: 'question',
            showCancelButton: true,
            confirmButtonColor: '#4154f1',
            cancelButtonColor: '#899bbd',
            confirmButtonText: isOpen ? 'Ya, Tutup & Auto-ACC' : 'Ya, Buka Masa KRS',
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
                            confirmButtonColor: '#4154f1'
                        }).then(() => window.location.reload());
                    } else {
                        Swal.fire('Gagal!', data.message, 'error');
                    }
                });
            }
        });
    }

    function prefillFromFullCourse() {
        const sel = document.getElementById('prefillFullCourse');
        if (!sel || !sel.value) return;
        const opt = sel.options[sel.selectedIndex];
        document.getElementById('addMkId').value = sel.value + '-C';
        document.getElementById('addMkCode').value = opt.getAttribute('data-code') || '';
        document.getElementById('addMkName').value = opt.getAttribute('data-name') || '';
        document.getElementById('addMkSemester').value = opt.getAttribute('data-semester') || '5';
        const prereqSelect = document.getElementById('addMkPrerequisite');
        if (prereqSelect) {
            prereqSelect.value = opt.getAttribute('data-prereq-code') || '';
        }
        document.getElementById('addMkSks').value = opt.getAttribute('data-sks') || 3;
        document.getElementById('addMkKelas').value = 'IF 7C';
        document.getElementById('addMkMandatory').value = opt.getAttribute('data-mandatory') || '1';
        if (opt.getAttribute('data-lecturer-id') || opt.getAttribute('data-lecturer')) {
            selectKaprodiLecturer(opt.getAttribute('data-lecturer-id'), opt.getAttribute('data-lecturer'));
        }
        updateKaprodiRoomAvailability();
    }

    function toggleLecturerDropdown(forceState = null) {
        const panel = document.getElementById('lecturerDropdownPanel');
        const trigger = document.getElementById('lecturerDropdownTrigger');
        const searchInput = document.getElementById('lecturerLiveSearchInput');
        if (!panel || !trigger) return;

        const shouldOpen = forceState !== null ? forceState : panel.classList.contains('hidden');
        if (shouldOpen) {
            panel.classList.remove('hidden');
            trigger.setAttribute('aria-expanded', 'true');
            if (searchInput) {
                searchInput.value = '';
                filterLecturerOptions();
                setTimeout(() => searchInput.focus(), 10);
            }
        } else {
            panel.classList.add('hidden');
            trigger.setAttribute('aria-expanded', 'false');
        }
    }

    function filterLecturerOptions() {
        const searchInput = document.getElementById('lecturerLiveSearchInput');
        const countEl = document.getElementById('lecturerFilterCount');
        const emptyEl = document.getElementById('lecturerEmptyState');
        const options = Array.from(document.querySelectorAll('.lecturer-option-btn'));
        if (!searchInput || options.length === 0) return;

        const query = searchInput.value.trim().toLowerCase();
        let visibleCount = 0;

        options.forEach(btn => {
            const name = (btn.getAttribute('data-name') || '').toLowerCase();
            const matched = !query || name.includes(query);
            btn.classList.toggle('hidden', !matched);
            if (matched) visibleCount++;
        });

        if (countEl) {
            countEl.textContent = `Menampilkan ${visibleCount} dari ${options.length} dosen`;
        }
        if (emptyEl) {
            emptyEl.classList.toggle('hidden', visibleCount > 0);
        }
    }

    function selectKaprodiLecturer(lecturerId, fallbackName = null) {
        const hiddenInput = document.getElementById('addMkLecturerId');
        const labelEl = document.getElementById('addMkLecturerLabel');
        const options = Array.from(document.querySelectorAll('.lecturer-option-btn'));
        if (!hiddenInput || !labelEl || options.length === 0) return;

        let targetBtn = lecturerId
            ? options.find(btn => String(btn.getAttribute('data-id')) === String(lecturerId))
            : null;

        if (!targetBtn && fallbackName) {
            const targetNameLower = fallbackName.trim().toLowerCase();
            targetBtn = options.find(btn => (btn.getAttribute('data-name') || '').trim().toLowerCase() === targetNameLower);
        }

        if (!targetBtn) return;

        const selectedId = targetBtn.getAttribute('data-id');
        const selectedName = targetBtn.getAttribute('data-name');

        hiddenInput.value = selectedId;
        labelEl.textContent = selectedName;

        options.forEach(btn => {
            const isSelected = btn.getAttribute('data-id') === selectedId;
            btn.setAttribute('aria-selected', isSelected ? 'true' : 'false');
            btn.classList.toggle('bg-[#f6f6fe]', isSelected);
            btn.classList.toggle('hover:bg-[#f6f9ff]', !isSelected);
            const checkIcon = btn.querySelector('.lecturer-check-icon');
            if (checkIcon) {
                checkIcon.classList.toggle('hidden', !isSelected);
            }
        });

        toggleLecturerDropdown(false);
    }

    function handleLecturerSearchKeydown(event) {
        if (event.key === 'Escape') {
            event.preventDefault();
            toggleLecturerDropdown(false);
            return;
        }
        if (event.key === 'Enter') {
            event.preventDefault();
            const firstVisible = document.querySelector('.lecturer-option-btn:not(.hidden)');
            if (firstVisible) {
                selectKaprodiLecturer(firstVisible.getAttribute('data-id'));
            }
        }
    }

    document.addEventListener('click', (e) => {
        const wrapper = document.getElementById('lecturerDropdownWrapper');
        if (wrapper && !wrapper.contains(e.target)) {
            toggleLecturerDropdown(false);
        }
    });

    function executeQuotaDecision(requestId, action, courseName, defaultQuota = 40) {
        let addQuota = defaultQuota;
        if (action === 'tambah_kuota') {
            const inputEl = document.getElementById(`customAddQuota_${requestId}`);
            const parsed = inputEl ? parseInt(inputEl.value, 10) : defaultQuota;
            if (!Number.isInteger(parsed) || parsed < 1 || parsed > 200) {
                Swal.fire('Jumlah Tidak Valid', 'Masukkan jumlah penambahan kuota antara 1 hingga 200 kursi.', 'warning');
                return;
            }
            addQuota = parsed;
        }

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
            confirmButtonColor: '#4154f1',
            cancelButtonColor: '#899bbd',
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
                            confirmButtonColor: '#4154f1'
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
            confirmButtonColor: '#dc3545',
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
            confirmButtonColor: '#2eca6a',
            cancelButtonColor: '#899bbd',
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
                            confirmButtonColor: '#2eca6a'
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
            confirmButtonColor: '#dc3545',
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

    function selectKaprodiCoursePackage(pkg) {
        const sel = document.getElementById('kpCoursePackageSelect');
        if (sel && sel.value !== String(pkg)) {
            sel.value = String(pkg);
        }

        document.querySelectorAll('.kp-package-link').forEach(btn => {
            const isSelected = btn.getAttribute('data-kp-package-btn') === String(pkg);
            btn.className = 'kp-package-link text-left text-[13px] underline transition cursor-pointer ' + (
                isSelected
                    ? 'text-[#012970] font-bold bg-[#dfe2fe]/60 px-2 py-0.5 rounded'
                    : 'text-[#4154f1] font-semibold hover:text-[#012970]'
            );
        });

        let visibleIndex = 0;
        document.querySelectorAll('.kp-course-row').forEach(row => {
            const show = String(pkg) === 'all' || row.getAttribute('data-semester') === String(pkg);
            row.style.display = show ? '' : 'none';
            if (show) {
                visibleIndex++;
                const noCell = row.querySelector('.kp-row-no');
                if (noCell) noCell.textContent = visibleIndex;
            }
        });
    }

    document.addEventListener('DOMContentLoaded', () => {
        const sel = document.getElementById('kpCoursePackageSelect');
        if (sel) selectKaprodiCoursePackage(sel.value);
    });

    function handleStoreCourse(e) {
        e.preventDefault();
        const id = document.getElementById('addMkId').value;
        const code = document.getElementById('addMkCode').value;
        const name = document.getElementById('addMkName').value;
        const semester = document.getElementById('addMkSemester').value;
        const sks = document.getElementById('addMkSks').value;
        const kelas = document.getElementById('addMkKelas').value;
        const quota = document.getElementById('addMkQuota').value;
        const is_mandatory = document.getElementById('addMkMandatory').value;
        const day = document.getElementById('addMkDay').value;
        const time_start = document.getElementById('addMkStart').value;
        const time_end = document.getElementById('addMkEnd').value;
        const room = document.getElementById('addMkRoom').value;
        const lecturer_id = document.getElementById('addMkLecturerId').value;
        const prereqEl = document.getElementById('addMkPrerequisite');
        const prerequisite_course_code = prereqEl ? prereqEl.value : '';
        const prerequisite_course_name = (prereqEl && prereqEl.value && prereqEl.selectedIndex >= 0)
            ? (prereqEl.options[prereqEl.selectedIndex].getAttribute('data-name') || '')
            : '';

        if (!lecturer_id) {
            Swal.fire('Perhatian', 'Silakan pilih Dosen Pengampu dari daftar dropdown.', 'warning');
            return;
        }

        fetch('{{ route("kaprodi.store_course") }}', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                'Accept': 'application/json'
            },
            body: JSON.stringify({
                id, code, name, semester, sks, kelas, quota, is_mandatory,
                day, time_start, time_end, room, lecturer_id,
                prerequisite_course_code: prerequisite_course_code || null,
                prerequisite_course_name: prerequisite_course_name || null
            })
        })
        .then(res => res.json())
        .then(data => {
            if (data.success) {
                Swal.fire({
                    icon: 'success',
                    title: 'Mata Kuliah Disimpan!',
                    text: data.message,
                    confirmButtonColor: '#4154f1'
                }).then(() => window.location.reload());
            } else {
                Swal.fire('Gagal!', data.message, 'error');
            }
        });
    }
</script>
@endsection
