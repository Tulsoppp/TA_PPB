@extends('layouts.app', ['title' => 'Portal Mahasiswa | SIAKAD KRS UTM'])

@section('content')
<div class="pagetitle flex flex-col md:flex-row md:items-center justify-between gap-4 animate-view">
    <div>
        <h1>Selamat Datang, {{ $user->name }}</h1>
        <nav aria-label="Breadcrumb">
            <ol class="nice-breadcrumb mb-0!">
                <li><a href="{{ route('dashboard') }}">Home</a></li>
                <li class="breadcrumb-sep">/</li>
                <li>Portal Mahasiswa</li>
                <li class="breadcrumb-sep">/</li>
                <li class="active">NIM. <span class="font-mono">{{ $user->identifier }}</span> &middot; Kelas {{ $user->kelas ?? 'IF 7B' }} &middot; Semester {{ $user->semester ?? 5 }}</li>
            </ol>
        </nav>
    </div>
    <div class="flex flex-wrap items-center gap-2">
        <button type="button" onclick="switchMainTab('krs')" class="px-4 py-2 btn-nice-primary text-[13px] inline-flex items-center gap-2">
            <x-icon name="book-open" class="w-4 h-4" />
            <span>Rencanakan KRS</span>
        </button>
        <button type="button" onclick="switchMainTab('cetak')" class="px-4 py-2 btn-nice-outline text-[13px] inline-flex items-center gap-2">
            <x-icon name="printer" class="w-4 h-4 text-[#4154f1]" />
            <span>Cetak Lembar</span>
        </button>
    </div>
</div>

<section class="section dashboard animate-view mt-4">
    <!-- 1. TOP 3 KPI INFO CARDS (NiceAdmin .info-card) -->
    @php
        $percentSks = min(100, round(($totalSks / max(1, $user->max_sks)) * 100));
        $status = $krs->status;
        $statusBadge = [
            'draft' => 'badge-soft-secondary',
            'submitted' => 'badge-soft-warning',
            'approved' => 'badge-soft-success',
            'revision' => 'badge-soft-danger',
        ];
        $statusText = [
            'draft' => 'Draf Belum Diajukan',
            'submitted' => 'Menunggu Validasi ACC',
            'approved' => 'Terverifikasi & ACC (Resmi)',
            'revision' => 'Perlu Perbaikan / Revisi',
        ];
    @endphp
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">

        <!-- Card 1: GPA / IPK Card -->
        <div class="nice-card info-card customers-card mb-0!">
            <div class="nice-card-body">
                <h5 class="nice-card-title">IPK</h5>
                <div class="flex items-center">
                    <div class="card-icon">
                        <x-icon name="chart-bar" class="w-7 h-7" />
                    </div>
                    <div class="ps-4">
                        <h6 class="tabular-nums">{{ number_format($user->ipk, 2) }}</h6>
                        <span class="text-[#012970] text-[13px] font-bold pt-1">IPS {{ number_format($user->ips, 2) }}</span>
                        <span class="text-[#899bbd] text-[13px] pt-1 ps-1">&middot; Maks {{ $user->max_sks }} SKS</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Card 2: Status UKT & KRS Card -->
        <div class="nice-card info-card sales-card mb-0!">
            <div class="nice-card-body">
                <h5 class="nice-card-title">Status KRS <span>| {{ strtoupper($krs->path ?? 'Reguler') }}</span></h5>
                <div class="flex items-center">
                    <div class="card-icon">
                        <x-icon name="credit-card" class="w-7 h-7" />
                    </div>
                    <div class="ps-4 min-w-0">
                        <span class="inline-flex items-center text-xs font-bold px-2.5 py-1 rounded-[4px] {{ $statusBadge[$status] ?? 'badge-soft-secondary' }}">
                            {{ $statusText[$status] ?? ucfirst($status) }}
                        </span>
                        <div class="mt-1.5 text-[13px]">
                            <span class="font-bold {{ ($user->ukt_status ?? 'Lunas') === 'Lunas' ? 'text-[#2eca6a]' : 'text-[#dc3545]' }}">UKT {{ $user->ukt_status ?? 'Lunas' }}</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Card 3: Progress Beban Studi -->
        <div class="nice-card info-card revenue-card mb-0!">
            <div class="nice-card-body">
                <h5 class="nice-card-title">Beban SKS</h5>
                <div class="flex items-center">
                    <div class="card-icon">
                        <x-icon name="academic-cap" class="w-7 h-7" />
                    </div>
                    <div class="ps-4 flex-1">
                        <div class="flex items-baseline gap-2">
                            <h6 class="tabular-nums" id="topSksDisplay">{{ $totalSks }} / {{ $user->max_sks }}</h6>
                            <span class="text-[#4154f1] text-[13px] font-bold" id="topSksPercentDisplay">{{ $percentSks }}%</span>
                        </div>
                        <div class="mt-2 w-full nice-progress-track h-2" role="progressbar" aria-valuenow="{{ $percentSks }}" aria-valuemin="0" aria-valuemax="100" aria-label="Persentase SKS terisi">
                            <div class="h-2 nice-progress-fill" style="width: {{ $percentSks }}%"></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

    </div>

    <!-- Alert jika Masa KRS Belum Dibuka -->
    @if(!$isKrsOpen)
        <div role="alert" class="mt-6 p-4 rounded-[5px] bg-[#fff3cd] border border-[#ffe69c] text-[#664d03] text-[13px] flex items-start sm:items-center gap-3">
            <x-icon name="exclamation-triangle" class="w-5 h-5 text-[#ff771d] shrink-0 mt-0.5 sm:mt-0" />
            <div>
                <div class="font-bold">Perhatian: Masa Pengisian KRS Belum Dibuka oleh Kaprodi</div>
                <p class="mt-0.5 mb-0">Anda dapat melihat jadwal penawaran mata kuliah, namun penambahan mata kuliah ke draf KRS dikunci hingga Kaprodi membuka masa KRS.</p>
            </div>
        </div>
    @endif

    <!-- Alert Wejangan / Catatan Dosen Wali jika ada -->
    @if($krs->advisor_note)
        <div role="status" class="mt-6 p-4 rounded-[5px] border text-[13px] space-y-1 {{ $krs->status === 'approved' ? 'bg-[#e0f8e9] border-[#b8f0cd] text-[#0f5132]' : 'bg-[#f8d7da] border-[#f5c2c7] text-[#842029]' }}">
            <div class="font-bold flex items-center gap-1.5">
                <x-icon name="{{ $krs->status === 'approved' ? 'check-circle' : 'exclamation-circle' }}" class="w-4 h-4 {{ $krs->status === 'approved' ? 'text-[#2eca6a]' : 'text-[#dc3545]' }}" />
                <span>{{ $krs->status === 'approved' ? 'Pengesahan & Wejangan Dosen Wali (ACC)' : 'Catatan Revisi dari Dosen Wali' }}</span>
            </div>
            <p class="italic m-0">"{{ $krs->advisor_note }}"</p>
            <div class="text-[11px] font-mono pt-1 opacity-80">
                Dosen Pembimbing Akademik: {{ optional($user->advisor)->name }} | {{ optional($krs->validated_at)->format('d M Y, H:i') }} WIB
            </div>
        </div>
    @endif

    <!-- 2. VIEW TAB: DASHBOARD & JADWAL (NiceAdmin col-lg-8 + col-lg-4) -->
    <div id="view_dashboard" class="main-view mt-7 grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">

        <!-- Left 8 Cols: Weekly Timetable -->
        <div class="lg:col-span-8 nice-card mb-0!">
            <div class="nice-card-body space-y-4">
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 border-b border-[#ebeef4] pb-2">
                    <h5 class="nice-card-title pb-1!">Jadwal Kuliah Mingguan <span>| Gasal 2026/2027</span></h5>

                    <div class="flex flex-wrap items-center gap-2 my-2 sm:my-0">
                        <div class="bg-[#f6f9ff] border border-[#ebeef4] p-1 rounded-[4px] flex items-center gap-1">
                            <button type="button" onclick="toggleTimetableView('grid')" id="btnViewGrid" class="w-8 h-8 flex items-center justify-center rounded-[3px] bg-white shadow-2xs text-[#4154f1]" title="Tampilan Kalender Mingguan" aria-label="Tampilan Kalender Mingguan">
                                <x-icon name="table-cells" class="w-4 h-4" />
                            </button>
                            <button type="button" onclick="toggleTimetableView('list')" id="btnViewList" class="w-8 h-8 flex items-center justify-center rounded-[3px] text-[#899bbd] hover:text-[#012970]" title="Tampilan Tabel" aria-label="Tampilan Tabel">
                                <x-icon name="bars-3" class="w-4 h-4" />
                            </button>
                        </div>
                    </div>
                </div>

                <!-- Timetable Grid -->
                <div id="timetableGridWrapper" class="space-y-4">
                    @php
                        $days = ['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat'];
                        $dayMap = [1 => 'Senin', 2 => 'Selasa', 3 => 'Rabu', 4 => 'Kamis', 5 => 'Jumat'];
                        $todayDay = $dayMap[(int) date('N')] ?? 'Rabu';
                        $timeSlots = [
                            ['label' => 'Sesi 1', 'start' => '07:00', 'end' => '09:30', 'display' => '07:30 - 09:30'],
                            ['label' => 'Sesi 2', 'start' => '09:31', 'end' => '12:30', 'display' => '09:30 - 12:30'],
                            ['label' => 'Sesi 3', 'start' => '12:31', 'end' => '15:30', 'display' => '13:00 - 15:30'],
                            ['label' => 'Sesi 4', 'start' => '15:31', 'end' => '18:30', 'display' => '15:30 - 18:00'],
                        ];
                        $blockColors = [
                            'bg-[#f6f6fe] border-[#dfe2fe] text-[#012970]',
                            'bg-[#cff4fc]/60 border-[#b6effb] text-[#055160]',
                            'bg-[#e0f8e9] border-[#b8f0cd] text-[#0f5132]',
                            'bg-[#ffecdf] border-[#ffd5b8] text-[#663c00]',
                        ];
                    @endphp

                    <div class="hidden md:block overflow-x-auto rounded-[4px] border border-[#ebeef4]">
                        <table class="w-full table-fixed border-collapse text-xs">
                            <thead>
                                <tr class="bg-[#f6f6fe] border-b border-[#ebeef4]">
                                    <th class="w-28 py-3 px-3 text-left font-bold text-[#012970] border-r border-[#ebeef4]">
                                        Slot Waktu
                                    </th>
                                    @foreach($days as $day)
                                        @php $isToday = ($day === $todayDay); @endphp
                                        <th class="py-2.5 px-2 text-center border-r last:border-r-0 border-[#ebeef4]">
                                            <span class="inline-block px-2.5 py-1 rounded-[4px] font-bold {{ $isToday ? 'bg-[#4154f1] text-white' : 'text-[#012970]' }}">
                                                {{ $day }}
                                            </span>
                                        </th>
                                    @endforeach
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-[#ebeef4]">
                                @foreach($timeSlots as $slotIdx => $slot)
                                    <tr>
                                        <td class="py-3.5 px-3 align-top bg-[#f6f9ff] border-r border-[#ebeef4]">
                                            <div class="font-bold text-[#012970]">{{ $slot['label'] }}</div>
                                            <div class="text-[11px] font-mono text-[#899bbd] mt-0.5">{{ $slot['display'] }}</div>
                                        </td>
                                        @foreach($days as $dayIdx => $day)
                                            @php
                                                $slotCourses = $krs->courses->filter(function($c) use ($day, $slot) {
                                                    $matchesDay = str_contains($c->day ?? $c->schedule, $day);
                                                    if (!$matchesDay) return false;
                                                    $start = str_replace('.', ':', $c->time_start ?? '');
                                                    if (!$start && preg_match('/(\d{2})[:.](\d{2})/', $c->schedule, $m)) {
                                                        $start = $m[1] . ':' . $m[2];
                                                    }
                                                    if (!$start) return $slot['label'] === 'Sesi 1';
                                                    return $start >= $slot['start'] && $start <= $slot['end'];
                                                });
                                            @endphp
                                            <td class="p-2 align-top border-r last:border-r-0 border-[#ebeef4] min-h-[82px]">
                                                <div class="space-y-2">
                                                    @foreach($slotCourses as $dc)
                                                        @php $palette = $blockColors[($slotIdx + $dayIdx) % count($blockColors)]; @endphp
                                                        <div class="p-2.5 rounded-[4px] border {{ $palette }} space-y-1">
                                                            <div class="font-bold text-xs leading-snug">{{ $dc->name }}</div>
                                                            <div class="text-[11px] opacity-80 truncate">{{ $dc->room }}</div>
                                                            <div class="flex items-center justify-between gap-1 pt-0.5 text-[10px] font-mono font-semibold opacity-90">
                                                                <span>{{ $dc->time_start && $dc->time_end ? $dc->time_start . '-' . $dc->time_end : $dc->kelas }}</span>
                                                                <span>{{ $dc->sks }} SKS</span>
                                                            </div>
                                                        </div>
                                                    @endforeach
                                                </div>
                                            </td>
                                        @endforeach
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    <!-- Mobile Reflow Stack -->
                    <div class="grid grid-cols-1 gap-3 md:hidden">
                        @foreach($days as $dayIdx => $day)
                            @php
                                $dayCourses = $krs->courses->filter(function($c) use ($day) {
                                    return str_contains($c->day ?? $c->schedule, $day);
                                });
                            @endphp
                            <div class="rounded-[5px] border border-[#ebeef4] p-3.5 space-y-2.5 bg-[#f6f9ff]">
                                <div class="flex items-center justify-between">
                                    <span class="font-bold text-sm text-[#012970]">{{ $day }}</span>
                                    <span class="px-2 py-0.5 rounded text-[11px] font-bold {{ $dayCourses->isNotEmpty() ? 'badge-soft-primary' : 'badge-soft-secondary' }}">
                                        {{ $dayCourses->count() }} Kelas
                                    </span>
                                </div>
                                @forelse($dayCourses as $cIdx => $dc)
                                    @php $palette = $blockColors[($dayIdx + $cIdx) % count($blockColors)]; @endphp
                                    <div class="p-3 rounded-[4px] border {{ $palette }} space-y-1">
                                        <div class="flex items-center justify-between text-[11px] font-mono font-bold">
                                            <span>{{ $dc->time_start && $dc->time_end ? $dc->time_start . ' - ' . $dc->time_end : $dc->schedule }}</span>
                                            <span>{{ $dc->sks }} SKS</span>
                                        </div>
                                        <div class="font-bold text-xs">{{ $dc->name }}</div>
                                        <div class="text-[11px] opacity-85">{{ $dc->room }} | {{ $dc->kelas }}</div>
                                    </div>
                                @empty
                                    <div class="py-3 text-center text-xs text-[#899bbd]">Tidak ada jadwal kuliah.</div>
                                @endforelse
                            </div>
                        @endforeach
                    </div>
                </div>

                <!-- List View (Alternatif) -->
                <div id="timetableListWrapper" class="hidden overflow-x-auto">
                    <table class="nice-table">
                        <thead>
                            <tr>
                                <th>Mata Kuliah Diambil</th>
                                <th>Kode MK</th>
                                <th class="text-center!">SKS</th>
                                <th>Kelas</th>
                                <th>Jadwal &amp; Ruang</th>
                                <th>Dosen Pengampu</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($krs->courses as $c)
                                <tr>
                                    <td class="font-bold text-[#012970]">{{ $c->name }}</td>
                                    <td class="font-mono text-xs text-[#4154f1] font-bold">{{ $c->code }}</td>
                                    <td class="text-center font-bold text-[#012970] font-mono">{{ $c->sks }}</td>
                                    <td>
                                        <span class="inline-flex items-center justify-center px-2.5 py-0.5 rounded-[4px] font-bold text-xs badge-soft-primary">{{ $c->kelas }}</span>
                                    </td>
                                    <td class="text-[#444444]">{{ $c->schedule }} <span class="text-[#899bbd]">({{ $c->room }})</span></td>
                                    <td class="text-[#012970]">{{ $c->lecturer }}</td>
                                </tr>
                            @empty
                                <tr><td colspan="6" class="py-8 text-center text-[#899bbd]">Belum ada mata kuliah yang diambil. Klik "Rencanakan KRS" untuk mulai memilih mata kuliah.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- Right 4 Cols: Recent Activity Timeline -->
        <div class="lg:col-span-4 nice-card mb-0!">
            <div class="nice-card-body">
                <h5 class="nice-card-title">Aktivitas Terbaru</h5>

                <div class="activity">
                    @forelse($studentLogs ?? [] as $sLog)
                        <div class="activity-item">
                            <div class="activite-label">{{ $sLog->created_at->diffForHumans(null, true) }}</div>
                            <span class="activity-badge bg-[#4154f1]"></span>
                            <div class="activity-content">
                                <strong class="text-[#012970] block text-[13px]">{{ $sLog->title }}</strong>
                                <span class="text-[#444444] text-[13px]">{{ $sLog->detail }}</span>
                            </div>
                        </div>
                    @empty
                        <div class="activity-item">
                            <div class="activite-label">Aktif</div>
                            <span class="activity-badge bg-[#2eca6a]"></span>
                            <div class="activity-content">
                                <strong class="text-[#012970] block text-[13px]">Portal SIAKAD Siap</strong>
                                <span class="text-[#444444] text-[13px]">Silakan pilih mata kuliah di menu KRS Reguler atau ajukan MBKM.</span>
                            </div>
                        </div>
                    @endforelse
                </div>
            </div>
        </div>

    </div>

    <!-- 3. VIEW TAB: PENGISIAN KRS REGULER -->
    <div id="view_krs" class="main-view hidden mt-7 grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">

        <!-- Left 8 Cols: Offerings Table -->
        <div class="lg:col-span-8 nice-card mb-0! overflow-hidden">
            <div class="nice-card-body">
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 border-b border-[#ebeef4] pb-2 mb-3">
                    <h5 class="nice-card-title pb-1!">Daftar Mata Kuliah</h5>
                    <div class="flex items-center gap-2 my-2 sm:my-0">
                        <label for="courseCategoryFilter" class="sr-only">Filter Kategori Mata Kuliah</label>
                        <select id="courseCategoryFilter" onchange="filterCourses()" class="nice-select text-xs! font-semibold">
                            <option value="all">Semua Mata Kuliah</option>
                            <option value="mandatory">Mata Kuliah Wajib</option>
                            <option value="elective">Mata Kuliah Pilihan</option>
                            <option value="available">Hanya Kuota Tersedia</option>
                            <option value="full">Kelas Penuh (Kuota Habis)</option>
                        </select>
                    </div>
                </div>

                <div class="overflow-x-auto">
                    <table class="nice-table text-[13px]!">
                        <thead>
                            <tr>
                                <th>Kode &amp; Mata Kuliah</th>
                                <th class="text-center!">SKS</th>
                                <th>Kelas</th>
                                <th>Jadwal &amp; Ruang</th>
                                <th>Dosen Pengampu</th>
                                <th class="text-center!">Kapasitas</th>
                                <th class="text-center!">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($courses as $c)
                                @php
                                    $isEnrolled = in_array($c->id, $selectedCourseIds);
                                    $isFull = $c->enrolled >= $c->quota;
                                @endphp
                                <tr class="course-row"
                                    data-id="{{ $c->id }}"
                                    data-mandatory="{{ $c->is_mandatory ? '1' : '0' }}"
                                    data-full="{{ $isFull ? '1' : '0' }}"
                                >
                                    <td>
                                        <div class="font-bold text-[#012970]">{{ $c->name }}</div>
                                        <div class="flex flex-wrap items-center gap-1.5 mt-1">
                                            <span class="font-mono text-[11px] text-[#4154f1] font-bold">{{ $c->code }}</span>
                                            @if($c->is_mandatory)
                                                <span class="text-[10px] font-bold px-1.5 py-0.5 rounded badge-soft-primary">Wajib</span>
                                            @else
                                                <span class="text-[10px] font-bold px-1.5 py-0.5 rounded badge-soft-secondary">Pilihan</span>
                                            @endif
                                            @if($c->prerequisite_course_code)
                                                <span class="text-[11px] text-[#899bbd]">Prasyarat: {{ $c->prerequisite_course_name }}</span>
                                            @endif
                                        </div>
                                    </td>
                                    <td class="text-center font-bold text-[#012970] font-mono">{{ $c->sks }}</td>
                                    <td>
                                        @if(str_contains($c->kelas, 'IF 7C'))
                                            <span class="inline-flex items-center justify-center px-2.5 py-0.5 rounded-[4px] font-bold text-xs badge-soft-success">
                                                {{ $c->kelas }}
                                            </span>
                                        @else
                                            <span class="inline-flex items-center justify-center px-2.5 py-0.5 rounded-[4px] font-bold text-xs badge-soft-primary">
                                                {{ $c->kelas }}
                                            </span>
                                        @endif
                                    </td>
                                    <td>
                                        <div class="text-[#012970] font-medium">{{ $c->schedule }}</div>
                                        <div class="text-[11px] text-[#899bbd]">{{ $c->room }}</div>
                                    </td>
                                    <td class="text-[#444444]">
                                        {{ $c->lecturer }}
                                    </td>
                                    <td class="text-center">
                                        <div class="font-mono font-bold {{ $isFull ? 'text-[#dc3545]' : 'text-[#012970]' }}">
                                            {{ $c->enrolled }}/{{ $c->quota }}
                                        </div>
                                        <div class="w-16 nice-progress-track h-1.5 mx-auto mt-1">
                                            <div class="h-1.5 rounded-full {{ $isFull ? 'bg-[#dc3545]' : 'nice-progress-fill' }}" style="width: {{ min(100, round(($c->enrolled/$c->quota)*100)) }}%"></div>
                                        </div>
                                        @if($isFull)
                                            <span class="text-[10px] font-bold text-[#dc3545] uppercase block mt-0.5">Penuh</span>
                                        @endif
                                    </td>
                                    <td class="text-center">
                                        @if($isEnrolled)
                                            <button
                                                type="button"
                                                onclick="removeCourse('{{ $c->id }}', '{{ addslashes($c->name) }}')"
                                                class="px-3 py-1.5 btn-nice-danger-soft text-xs inline-flex items-center justify-center gap-1"
                                                {{ in_array($krs->status, ['submitted', 'approved']) ? 'disabled' : '' }}
                                            >
                                                <x-icon name="trash" class="w-3.5 h-3.5" />
                                                <span>Batal</span>
                                            </button>
                                        @else
                                            @if($isFull)
                                                <button
                                                    type="button"
                                                    onclick="promptQuotaRequest('{{ $c->id }}', '{{ addslashes($c->name) }}', '{{ $c->code }}')"
                                                    class="px-3 py-1.5 btn-nice-warning text-xs inline-flex items-center justify-center gap-1"
                                                    title="Kuota penuh! Kirim permintaan kuota langsung ke SIAKAD"
                                                >
                                                    <x-icon name="chat-bubble" class="w-3.5 h-3.5" />
                                                    <span>Request</span>
                                                </button>
                                            @else
                                                <button
                                                    type="button"
                                                    onclick="addCourse('{{ $c->id }}', '{{ addslashes($c->name) }}')"
                                                    class="px-3 py-1.5 btn-nice-primary text-xs inline-flex items-center justify-center gap-1 disabled:opacity-50"
                                                    {{ in_array($krs->status, ['submitted', 'approved']) || !$isKrsOpen ? 'disabled' : '' }}
                                                >
                                                    <x-icon name="plus" class="w-3.5 h-3.5" />
                                                    <span>Ambil</span>
                                                </button>
                                            @endif
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- Right 4 Cols: Selected Cart & Submission -->
        <div class="lg:col-span-4 space-y-5">
            <div class="nice-card mb-0! border-t-4 border-t-[#4154f1]!">
                <div class="nice-card-body space-y-4">
                    <div class="flex items-center justify-between border-b border-[#ebeef4] pb-2">
                        <h5 class="nice-card-title pb-1!">Draf KRS</h5>
                        <span class="text-xs font-mono font-bold px-2.5 py-1 rounded-[4px] badge-soft-primary" id="cartTotalSksBadge">
                            {{ $totalSks }} SKS
                        </span>
                    </div>

                    <div class="space-y-2.5 max-h-[360px] overflow-y-auto" id="selectedCoursesList">
                        @forelse($krs->courses as $c)
                            <div class="p-3 rounded-[4px] bg-[#f6f9ff] border border-[#ebeef4] flex items-center justify-between gap-3 text-xs" id="cartItem_{{ $c->id }}">
                                <div class="min-w-0">
                                    <div class="font-bold text-[#012970] truncate">{{ $c->name }}</div>
                                    <div class="text-[11px] text-[#899bbd] flex items-center gap-2 mt-1">
                                        <span class="font-mono text-[#4154f1] font-bold">{{ $c->code }}</span>
                                        <span>|</span>
                                        <span class="font-semibold">{{ $c->sks }} SKS</span>
                                        <span>|</span>
                                        <span class="font-bold text-[#012970]">{{ $c->kelas }}</span>
                                    </div>
                                </div>
                                @if(!in_array($krs->status, ['submitted', 'approved']))
                                    <button type="button" onclick="removeCourse('{{ $c->id }}', '{{ addslashes($c->name) }}')" class="w-8 h-8 flex items-center justify-center text-[#899bbd] hover:text-[#dc3545] rounded" title="Hapus dari KRS" aria-label="Hapus {{ $c->name }} dari KRS">
                                        <x-icon name="x-circle" class="w-4 h-4" />
                                    </button>
                                @endif
                            </div>
                        @empty
                            <div class="py-8 text-center text-[#899bbd] text-xs">
                                Belum ada mata kuliah yang dipilih ke dalam draf. Pilih mata kuliah di tabel sebelah kiri.
                            </div>
                        @endforelse
                    </div>

                    <div class="pt-3 border-t border-[#ebeef4] space-y-2">
                        <div class="flex items-center justify-between text-xs">
                            <span class="text-[#899bbd]">Hak Beban Maksimal:</span>
                            <span class="font-bold text-[#012970]">{{ $user->max_sks }} SKS</span>
                        </div>
                        <div class="flex items-center justify-between text-xs">
                            <span class="text-[#899bbd]">Sisa Kuota SKS:</span>
                            <span class="font-bold text-[#4154f1]" id="remainingSksText">{{ max(0, $user->max_sks - $totalSks) }} SKS</span>
                        </div>
                    </div>

                    <div class="pt-2">
                        @if($krs->status === 'draft' || $krs->status === 'revision')
                            <button
                                type="button"
                                onclick="submitKrsToAdvisor()"
                                class="w-full py-2.5 px-4 btn-nice-primary text-[13px] flex items-center justify-center gap-2 {{ $krs->courses->count() === 0 ? 'opacity-50 pointer-events-none' : '' }}"
                                id="btnSubmitKrs"
                            >
                                <x-icon name="paper-airplane" class="w-4 h-4" />
                                <span>Ajukan KRS ke Dosen Wali</span>
                            </button>
                        @elseif($krs->status === 'submitted')
                            <div class="space-y-2">
                                <div class="p-3 rounded-[4px] badge-soft-warning text-xs flex items-center gap-2">
                                    <x-icon name="clock" class="w-4 h-4 shrink-0" />
                                    <span>KRS sedang ditinjau Dosen Wali. Silakan lengkapi berkas perwalian.</span>
                                </div>
                                <button
                                    type="button"
                                    onclick="cancelKrsSubmission()"
                                    class="w-full py-2.5 px-4 btn-nice-outline text-xs"
                                >
                                    Tarik Kembali Pengajuan (Batal Kirim)
                                </button>
                            </div>
                        @elseif($krs->status === 'approved')
                            <div class="p-3 rounded-[4px] badge-soft-success text-xs flex items-center gap-2">
                                <x-icon name="check-circle" class="w-4 h-4 shrink-0" />
                                <span>KRS telah disahkan resmi oleh Dosen Wali (ACC). Lembar KRS siap dicetak.</span>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>

    </div>

    <!-- 4. VIEW TAB: JALUR MBKM -->
    <div id="view_mbkm" class="main-view hidden mt-7 grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">

        <!-- Left: Formulir Pengajuan Program MBKM -->
        <div class="lg:col-span-5 nice-card mb-0!">
            <div class="nice-card-body space-y-4">
                <div>
                    <h5 class="nice-card-title pb-1!">Pengajuan Program MBKM</h5>
                </div>

                <form onsubmit="submitMbkmForm(event)" class="space-y-4">
                    <div>
                        <label for="mbkmProgramName" class="block text-[13px] font-semibold text-[#012970] mb-1">Nama Program MBKM</label>
                        <input
                            type="text"
                            id="mbkmProgramName"
                            required
                            value="{{ $mbkm->program_name ?? 'Magang Bersertifikat Kampus Merdeka (MSIB Batch 7)' }}"
                            placeholder="Contoh: Magang Bersertifikat MSIB Batch 7"
                            class="nice-input font-semibold"
                        />
                    </div>

                    <div>
                        <label for="mbkmMitra" class="block text-[13px] font-semibold text-[#012970] mb-1">Mitra Industri / Instansi Penyelenggara</label>
                        <input
                            type="text"
                            id="mbkmMitra"
                            required
                            value="{{ $mbkm->mitra ?? 'PT Telkom Indonesia (Persero) Tbk' }}"
                            placeholder="Contoh: PT Telkom Indonesia, PT GoTo, Bangkit Academy"
                            class="nice-input font-semibold"
                        />
                    </div>

                    <div>
                        <label for="mbkmRole" class="block text-[13px] font-semibold text-[#012970] mb-1">Posisi / Kompetensi yang Ditempuh</label>
                        <input
                            type="text"
                            id="mbkmRole"
                            value="{{ $mbkm->role_position ?? 'Software Engineer Intern - Cloud Platform Division' }}"
                            placeholder="Contoh: Cloud Architecture & DevOps Specialist"
                            class="nice-input font-semibold"
                        />
                    </div>

                    <div>
                        <label for="mbkmDuration" class="block text-[13px] font-semibold text-[#012970] mb-1">Durasi Program &amp; Beban Konversi</label>
                        <input
                            type="text"
                            id="mbkmDuration"
                            required
                            value="{{ $mbkm->duration ?? '1 Semester (20 SKS Konversi)' }}"
                            class="nice-input font-semibold"
                        />
                    </div>

                    <div class="p-3.5 rounded-[5px] bg-[#f6f9ff] border border-[#ebeef4] space-y-1">
                        <div class="text-xs font-bold text-[#012970]">Lampiran Surat Penerimaan (LoA / Acceptance Letter)</div>
                        <div class="flex items-center gap-2 text-xs text-[#4154f1] font-mono font-bold">
                            <x-icon name="document-text" class="w-4 h-4 shrink-0" />
                            <span>{{ $mbkm->acceptance_letter_path ?? 'SURAT-PENERIMAAN-MSIB-2026.pdf' }}</span>
                        </div>
                        <p class="text-[11px] text-[#899bbd] m-0">Berkas digital tersimpan pada pangkalan data verifikasi Kaprodi.</p>
                    </div>

                    <div class="pt-1">
                        <button type="submit" class="w-full py-2.5 px-4 btn-nice-primary text-[13px] flex items-center justify-center gap-2">
                            <x-icon name="paper-airplane" class="w-4 h-4" />
                            <span>{{ isset($mbkm) && $mbkm->status === 'rejected' ? 'Perbaiki & Kirim Ulang Pengajuan MBKM' : 'Unggah & Ajukan Program MBKM' }}</span>
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <!-- Right: Status Konversi & Rincian 20 SKS -->
        <div class="lg:col-span-7 nice-card mb-0!">
            <div class="nice-card-body space-y-4">
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 border-b border-[#ebeef4] pb-2">
                    <h5 class="nice-card-title pb-1!">Status Validasi &amp; Konversi <span>| 20 SKS</span></h5>
                    @if(isset($mbkm))
                        <span class="text-xs font-bold px-3 py-1 rounded-[4px] {{ $mbkm->status === 'approved' ? 'badge-soft-success' : ($mbkm->status === 'rejected' ? 'badge-soft-danger' : 'badge-soft-warning') }}">
                            {{ $mbkm->status === 'approved' ? 'Disetujui (20 SKS Diinput)' : ($mbkm->status === 'rejected' ? 'Perlu Perbaikan' : 'Menunggu Validasi Kaprodi') }}
                        </span>
                    @else
                        <span class="text-xs font-bold px-3 py-1 rounded-[4px] badge-soft-secondary">Belum Ada Pengajuan</span>
                    @endif
                </div>

                @if(isset($mbkm) && $mbkm->status === 'rejected')
                    <div class="p-3.5 rounded-[4px] bg-[#f8d7da] border border-[#f5c2c7] text-[#842029] text-xs space-y-1">
                        <div class="font-bold flex items-center gap-1.5">
                            <x-icon name="exclamation-circle" class="w-4 h-4 text-[#dc3545]" />
                            <span>Catatan Evaluasi Kaprodi (Perbaikan Diperlukan):</span>
                        </div>
                        <p class="m-0">{{ $mbkm->rejection_note }}</p>
                    </div>
                @endif

                @if(isset($mbkm) && $mbkm->status === 'approved')
                    <div class="p-3.5 rounded-[4px] bg-[#e0f8e9] border border-[#b8f0cd] text-[#0f5132] text-xs space-y-1">
                        <div class="font-bold flex items-center gap-1.5">
                            <x-icon name="check-circle" class="w-4 h-4 text-[#2eca6a]" />
                            <span>Paket 20 SKS Telah Diinputkan Kaprodi ke KRS Anda</span>
                        </div>
                        <p class="m-0">Mahasiswa dapat langsung mengikuti proses perwalian dengan Dosen Wali.</p>
                    </div>
                @endif

                <div class="space-y-2">
                    <div class="text-xs font-bold text-[#012970]">Daftar Mata Kuliah Ekivalensi / Konversi MBKM (20 SKS):</div>
                    <div class="divide-y divide-[#ebeef4] border border-[#ebeef4] rounded-[5px] overflow-hidden text-xs">
                        <div class="p-3 bg-[#f6f6fe] flex items-center justify-between font-bold text-[#012970]">
                            <span>Mata Kuliah Konversi</span>
                            <span>Bobot</span>
                        </div>
                        <div class="p-3 flex items-center justify-between gap-3">
                            <div class="font-bold text-[#012970]">MBKM501 | Praktik Industri Telekomunikasi &amp; Awan</div>
                            <span class="font-mono font-bold badge-soft-primary px-2.5 py-1 rounded shrink-0">4 SKS</span>
                        </div>
                        <div class="p-3 flex items-center justify-between gap-3">
                            <div class="font-bold text-[#012970]">MBKM502 | Proyek Rekayasa Perangkat Lunak Industri</div>
                            <span class="font-mono font-bold badge-soft-primary px-2.5 py-1 rounded shrink-0">6 SKS</span>
                        </div>
                        <div class="p-3 flex items-center justify-between gap-3">
                            <div class="font-bold text-[#012970]">MBKM503 | Analisis dan Arsitektur Sistem Terapan</div>
                            <span class="font-mono font-bold badge-soft-primary px-2.5 py-1 rounded shrink-0">4 SKS</span>
                        </div>
                        <div class="p-3 flex items-center justify-between gap-3">
                            <div class="font-bold text-[#012970]">MBKM504 | Komunikasi Profesional &amp; Budaya Kerja TI</div>
                            <span class="font-mono font-bold badge-soft-primary px-2.5 py-1 rounded shrink-0">3 SKS</span>
                        </div>
                        <div class="p-3 flex items-center justify-between gap-3">
                            <div class="font-bold text-[#012970]">MBKM505 | Etika Profesi &amp; Tata Kelola Digital</div>
                            <span class="font-mono font-bold badge-soft-primary px-2.5 py-1 rounded shrink-0">3 SKS</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

    </div>

    <!-- 5. VIEW TAB: PERWALIAN & FORM BIMBINGAN -->
    <div id="view_perwalian" class="main-view hidden mt-7 grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">

        <!-- Left: Jadwal Resmi Perwalian SIAKAD dari Dosen Wali -->
        <div class="lg:col-span-5 nice-card mb-0!">
            <div class="nice-card-body space-y-4">
                <div>
                    <h5 class="nice-card-title pb-1!">Jadwal Perwalian SIAKAD <span>| Dosen Wali</span></h5>
                    <p class="text-[12px] text-[#899bbd] m-0">{{ optional($user->advisor)->name }}</p>
                </div>

                @if($advisingSchedule)
                    <div class="p-4 rounded-[5px] bg-[#e0f8e9]/70 border border-[#b8f0cd] text-[13px] space-y-2.5">
                        <div class="font-bold text-[#012970] text-[14px]">{{ $advisingSchedule->title }}</div>
                        <div class="space-y-1.5 text-[#012970]">
                            <div class="flex items-center gap-2">
                                <x-icon name="calendar" class="w-4 h-4 text-[#2eca6a] shrink-0" />
                                <span><strong>Tanggal:</strong> {{ $advisingSchedule->schedule_date }}</span>
                            </div>
                            <div class="flex items-center gap-2">
                                <x-icon name="clock" class="w-4 h-4 text-[#2eca6a] shrink-0" />
                                <span><strong>Waktu:</strong> {{ $advisingSchedule->time_range }}</span>
                            </div>
                            <div class="flex items-center gap-2">
                                <x-icon name="building-office" class="w-4 h-4 text-[#2eca6a] shrink-0" />
                                <span><strong>Tatap Muka:</strong> {{ $advisingSchedule->location_offline }}</span>
                            </div>
                            <div class="flex items-center gap-2">
                                <x-icon name="video-camera" class="w-4 h-4 text-[#2eca6a] shrink-0" />
                                <span><strong>Daring:</strong> <a href="{{ $advisingSchedule->link_online }}" target="_blank" rel="noopener" class="underline font-bold text-[#198754]">Tautan Google Meet</a></span>
                            </div>
                        </div>
                        @if($advisingSchedule->notes)
                            <div class="pt-2 border-t border-[#b8f0cd] text-[#444444] italic text-xs">
                                "Catatan Dosen: {{ $advisingSchedule->notes }}"
                            </div>
                        @endif
                    </div>
                @else
                    <div class="py-6 text-center text-[#899bbd] text-[13px]">
                        Jadwal perwalian belum diinputkan oleh Dosen Wali.
                    </div>
                @endif
            </div>
        </div>

        <!-- Right: Form Progress Bimbingan & Cetak Hard File -->
        <div class="lg:col-span-7 nice-card mb-0!">
            <div class="nice-card-body space-y-4">
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 border-b border-[#ebeef4] pb-2">
                    <h5 class="nice-card-title pb-1!">Form Bimbingan Akademik</h5>
                    <a href="{{ route('student.print_form_bimbingan') }}" target="_blank" rel="noopener" class="px-3.5 py-2 btn-nice-navy text-xs inline-flex items-center gap-1.5 shrink-0 my-2 sm:my-0">
                        <x-icon name="printer" class="w-4 h-4" />
                        <span>Cetak Form (PDF)</span>
                    </a>
                </div>

                <form onsubmit="submitFormBimbingan(event)" class="space-y-4">
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label for="formSksCompleted" class="block text-[13px] font-semibold text-[#012970] mb-1">Total SKS Telah Ditempuh</label>
                            <input
                                type="number"
                                id="formSksCompleted"
                                value="{{ $advisingProgress->sks_completed ?? 88 }}"
                                class="nice-input font-semibold"
                            />
                        </div>
                        <div>
                            <label for="formMethod" class="block text-[13px] font-semibold text-[#012970] mb-1">Rencana Metode Perwalian</label>
                            <select id="formMethod" class="nice-select font-semibold">
                                <option value="offline" {{ ($advisingProgress->method ?? 'offline') === 'offline' ? 'selected' : '' }}>Tatap Muka (Offline di R. Dosen F-203)</option>
                                <option value="online" {{ ($advisingProgress->method ?? 'offline') === 'online' ? 'selected' : '' }}>Daring (Online via Google Meet)</option>
                            </select>
                        </div>
                    </div>

                    <div>
                        <label for="formStudyPlan" class="block text-[13px] font-semibold text-[#012970] mb-1">Rencana Studi &amp; Minat Tugas Akhir</label>
                        <textarea
                            id="formStudyPlan"
                            rows="2"
                            required
                            placeholder="Tuliskan target beban SKS, fokus bidang keahlian, dan rencana tema tugas akhir..."
                            class="nice-textarea"
                        >{{ $advisingProgress->study_plan_notes ?? 'Rencana mengambil 18 SKS semester 5 dan mulai menyusun topik tugas akhir bidang Artificial Intelligence & Enterprise System.' }}</textarea>
                    </div>

                    <div>
                        <label for="formObstacles" class="block text-[13px] font-semibold text-[#012970] mb-1">Kendala Akademik / Catatan untuk Dosen Wali</label>
                        <textarea
                            id="formObstacles"
                            rows="2"
                            placeholder="Tuliskan kendala perkuliahan yang dihadapi semester lalu (jika ada)..."
                            class="nice-textarea"
                        >{{ $advisingProgress->obstacles_encountered ?? 'Kendala ketersediaan kuota kelas pada mata kuliah wajib semester 5.' }}</textarea>
                    </div>

                    <div class="p-3.5 rounded-[5px] border flex flex-col sm:flex-row sm:items-center justify-between gap-3 {{ ($advisingProgress->document_status ?? '') === 'verified_archived' ? 'bg-[#e0f8e9] border-[#b8f0cd] text-[#0f5132]' : (($advisingProgress->document_status ?? '') === 'incomplete' ? 'bg-[#f8d7da] border-[#f5c2c7] text-[#842029]' : 'bg-[#f6f9ff] border-[#ebeef4] text-[#012970]') }}">
                        <div>
                            <div class="text-[11px] font-bold text-[#899bbd]">Status Form Bimbingan:</div>
                            <div class="font-bold text-xs mt-0.5">
                                @if(($advisingProgress->document_status ?? '') === 'verified_archived')
                                    Lengkap, telah diperiksa dan diarsipkan Dosen Wali
                                @elseif(($advisingProgress->document_status ?? '') === 'incomplete')
                                    Belum lengkap, Dosen Wali meminta kelengkapan berkas
                                @else
                                    Tersimpan &amp; siap diserahkan saat perwalian
                                @endif
                            </div>
                        </div>
                        <button type="submit" class="px-4 py-2 btn-nice-primary text-xs shrink-0">
                            Simpan Form
                        </button>
                    </div>

                    @if($advisingProgress && $advisingProgress->advisor_feedback)
                        <div class="p-3 rounded-[4px] bg-[#f6f6fe] border border-[#ebeef4] text-xs text-[#012970]">
                            <strong>Umpan Balik Dosen Wali:</strong> {{ $advisingProgress->advisor_feedback }}
                        </div>
                    @endif
                </form>
            </div>
        </div>

    </div>

    <!-- 6. VIEW TAB: PERMINTAAN KUOTA SIAKAD -->
    <div id="view_kuota" class="main-view hidden mt-7 grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">

        <!-- Left: Form Permintaan Kuota SIAKAD -->
        <div class="lg:col-span-5 nice-card mb-0!">
            <div class="nice-card-body space-y-4">
                <h5 class="nice-card-title pb-1!">Permintaan Kuota Kelas</h5>

                <form onsubmit="submitDirectQuotaRequest(event)" class="space-y-4">
                    <div>
                        <label for="reqCourseId" class="block text-[13px] font-semibold text-[#012970] mb-1">Pilih Mata Kuliah yang Kuotanya Penuh</label>
                        <select id="reqCourseId" required class="nice-select font-semibold">
                            @foreach($courses as $c)
                                <option value="{{ $c->id }}" {{ $c->id === 'MK02' ? 'selected' : '' }}>
                                    {{ $c->name }} ({{ $c->code }}) | {{ $c->enrolled }}/{{ $c->quota }} Kursi
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label for="reqUrgency" class="block text-[13px] font-semibold text-[#012970] mb-1">Tingkat Urgensi Pengambilan</label>
                        <select id="reqUrgency" required class="nice-select font-semibold">
                            <option value="Wajib Semester Ini (Prioritas Utama)">Wajib Semester Ini (Prioritas Utama)</option>
                            <option value="Mata Kuliah Prasyarat Tugas Akhir">Mata Kuliah Prasyarat Tugas Akhir</option>
                            <option value="Mengulang Mata Kuliah Semester Lalu">Mengulang Mata Kuliah Semester Lalu</option>
                        </select>
                    </div>

                    <div>
                        <label for="reqNotes" class="block text-[13px] font-semibold text-[#012970] mb-1">Alasan / Catatan Kebutuhan</label>
                        <textarea
                            id="reqNotes"
                            rows="3"
                            required
                            placeholder="Jelaskan kebutuhan mata kuliah wajib ini..."
                            class="nice-textarea"
                        >Kuota kelas IF 7B penuh 40/40. Membutuhkan penambahan kapasitas kelas untuk semester 5.</textarea>
                    </div>

                    <div class="pt-1">
                        <button type="submit" class="w-full py-2.5 px-4 btn-nice-warning text-[13px] flex items-center justify-center gap-2">
                            <x-icon name="paper-airplane" class="w-4 h-4" />
                            <span>Kirim Permintaan Kuota ke SIAKAD</span>
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <!-- Right: Riwayat Permintaan Kuota -->
        <div class="lg:col-span-7 nice-card mb-0!">
            <div class="nice-card-body space-y-4">
                <div class="flex items-center justify-between border-b border-[#ebeef4] pb-2">
                    <h5 class="nice-card-title pb-1!">Riwayat Permintaan Kuota</h5>
                    <span class="text-xs font-bold px-3 py-1 rounded-[4px] badge-soft-primary">
                        {{ $quotaRequests->count() }} Permintaan
                    </span>
                </div>

                <div class="space-y-3">
                    @forelse($quotaRequests as $qr)
                        <div class="p-4 rounded-[5px] bg-[#f6f9ff] border border-[#ebeef4] space-y-2 text-[13px]">
                            <div class="flex flex-wrap items-start justify-between gap-2">
                                <div>
                                    <span class="font-mono text-[11px] font-bold px-2 py-0.5 rounded badge-soft-primary">{{ $qr->request_number }}</span>
                                    <h4 class="font-bold text-[#012970] mt-1 mb-0 text-[14px]">{{ $qr->course->name }} (<span class="font-mono text-[#4154f1]">{{ $qr->course->code }}</span>)</h4>
                                </div>
                                @php
                                    $decisionBadge = [
                                        'pending' => 'badge-soft-warning',
                                        'approved_quota' => 'badge-soft-success',
                                        'approved_parallel' => 'badge-soft-success',
                                        'rejected' => 'badge-soft-danger',
                                    ];
                                    $decisionLabel = [
                                        'pending' => 'Menunggu Evaluasi Kaprodi',
                                        'approved_quota' => 'Disetujui: Kuota Ditambah',
                                        'approved_parallel' => 'Disetujui: Kelas Paralel Baru',
                                        'rejected' => 'Ditolak',
                                    ];
                                @endphp
                                <span class="text-[11px] font-bold px-2.5 py-0.5 rounded-[4px] {{ $decisionBadge[$qr->kaprodi_decision] ?? 'badge-soft-secondary' }}">
                                    {{ $decisionLabel[$qr->kaprodi_decision] ?? $qr->kaprodi_decision }}
                                </span>
                            </div>

                            @if($qr->system_validation_passed)
                                <div class="p-2.5 rounded-[4px] bg-white border border-[#ebeef4] text-[#012970] text-xs flex items-center gap-1.5">
                                    <x-icon name="check-badge" class="w-4 h-4 text-[#4154f1] shrink-0" />
                                    <span>{{ $qr->system_validation_note ?? 'Lolos Validasi Otomatis Sistem SIAKAD' }}</span>
                                </div>
                            @endif

                            <p class="text-[#444444] italic m-0">"{{ $qr->notes }}"</p>

                            @if($qr->kaprodi_response_note)
                                <div class="p-2.5 rounded-[4px] bg-[#e0f8e9] border border-[#b8f0cd] text-[#0f5132] text-xs">
                                    <strong>Keputusan Kaprodi:</strong> {{ $qr->kaprodi_response_note }}
                                </div>
                            @endif

                            <div class="text-[11px] text-[#919191] font-mono flex items-center justify-between pt-2 border-t border-[#ebeef4]">
                                <span>Antrean Peminat: {{ $qr->system_peminat_count }} Mhs</span>
                                <span>{{ $qr->created_at->format('d M Y, H:i') }} WIB</span>
                            </div>
                        </div>
                    @empty
                        <div class="py-10 text-center text-[#899bbd] text-[13px]">Belum ada riwayat permintaan kuota ke SIAKAD.</div>
                    @endforelse
                </div>
            </div>
        </div>

    </div>

    <!-- 7. VIEW TAB: CETAK LEMBAR KRS RESMI -->
    <div id="view_cetak" class="main-view hidden mt-7 space-y-6">

        <div class="no-print rounded-[5px] p-4 sm:p-5 border flex flex-col sm:flex-row sm:items-center justify-between gap-4 {{ $krs->status === 'approved' ? 'bg-[#e0f8e9] border-[#b8f0cd] text-[#0f5132]' : 'bg-[#fff3cd] border-[#ffe69c] text-[#664d03]' }}">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 rounded-full {{ $krs->status === 'approved' ? 'bg-[#2eca6a] text-white' : 'bg-[#ff771d] text-white' }} flex items-center justify-center shrink-0">
                    <x-icon name="{{ $krs->status === 'approved' ? 'shield-check' : 'clock' }}" class="w-5 h-5" />
                </div>
                <div>
                    <div class="font-bold text-sm flex flex-wrap items-center gap-2">
                        <span>{{ $krs->status === 'approved' ? 'Kartu Rencana Studi Telah Disahkan (ACC Resmi)' : 'Status KRS: Belum Disahkan Resmi oleh Dosen Wali' }}</span>
                        <span class="text-[11px] font-bold px-2 py-0.5 rounded {{ $krs->status === 'approved' ? 'bg-[#198754] text-white' : 'bg-[#ff771d] text-white' }}">
                            {{ $krs->status === 'approved' ? 'VALID' : 'DRAF' }}
                        </span>
                    </div>
                    <p class="text-xs opacity-90 mt-0.5 mb-0">
                        {{ $krs->status === 'approved' ? 'Dokumen ini memiliki stempel verifikasi digital sah Universitas Trunojoyo Madura.' : 'Anda dapat mencetak draf KRS ini untuk keperluan konsultasi bimbingan akademik.' }}
                    </p>
                </div>
            </div>
            <div class="flex items-center gap-2 shrink-0">
                <a href="{{ route('student.print_krs') }}" target="_blank" rel="noopener" class="px-4 py-2 btn-nice-outline text-xs inline-flex items-center gap-2">
                    <x-icon name="arrow-top-right-on-square" class="w-4 h-4" />
                    <span>Buka Tab Cetak</span>
                </a>
                <button type="button" onclick="window.print()" class="px-4 py-2 btn-nice-primary text-xs inline-flex items-center gap-2">
                    <x-icon name="printer" class="w-4 h-4" />
                    <span>Cetak Lembar KRS (PDF)</span>
                </button>
            </div>
        </div>

        <!-- Official UTM Printable Sheet -->
        <div class="nice-card p-8 sm:p-12 max-w-4xl mx-auto printable-sheet">
            <div class="border-b-2 border-[#012970] pb-4 mb-6 text-center space-y-1">
                <div class="text-xs uppercase font-bold tracking-wider text-[#899bbd]">Kementerian Pendidikan Tinggi, Sains, dan Teknologi</div>
                <div class="text-xl font-bold tracking-tight text-[#012970] font-['Nunito',sans-serif]">UNIVERSITAS TRUNOJOYO MADURA</div>
                <div class="text-sm font-bold text-[#4154f1]">FAKULTAS TEKNIK | PROGRAM STUDI S1 TEKNIK INFORMATIKA</div>
                <div class="text-xs text-[#777777]">Jl. Raya Telang PO BOX 2 Kamal, Bangkalan 69162, Madura, Jawa Timur | Telp. (031) 3011146</div>
                <div class="pt-3">
                    <span class="inline-block px-5 py-1.5 rounded-[4px] bg-[#012970] text-white font-bold text-xs uppercase tracking-widest">
                        KARTU RENCANA STUDI (KRS)
                    </span>
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-x-6 gap-y-2 text-xs mb-6 border-b border-[#ebeef4] pb-4">
                <div class="space-y-1.5">
                    <div class="flex"><span class="w-36 text-[#899bbd] font-bold">Nama Mahasiswa</span><span class="font-bold text-[#012970]">: {{ $user->name }}</span></div>
                    <div class="flex"><span class="w-36 text-[#899bbd] font-bold">Nomor Induk (NIM)</span><span class="font-mono font-bold text-[#012970]">: {{ $user->identifier }}</span></div>
                    <div class="flex"><span class="w-36 text-[#899bbd] font-bold">Program Studi</span><span class="font-medium text-[#012970]">: S1 Teknik Informatika</span></div>
                </div>
                <div class="space-y-1.5">
                    <div class="flex"><span class="w-36 text-[#899bbd] font-bold">Semester / Tahun</span><span class="font-medium text-[#012970]">: Semester Gasal 2026/2027</span></div>
                    <div class="flex"><span class="w-36 text-[#899bbd] font-bold">Dosen Pembimbing</span><span class="font-bold text-[#012970]">: {{ optional($user->advisor)->name }}</span></div>
                    <div class="flex"><span class="w-36 text-[#899bbd] font-bold">Status Pembayaran</span><span class="text-[#2eca6a] font-bold">: UKT Lunas (Terverifikasi)</span></div>
                </div>
            </div>

            <table class="w-full text-xs text-left border-collapse border border-[#ebeef4] mb-6">
                <thead>
                    <tr class="bg-[#012970] text-white">
                        <th class="p-2.5 border border-[#012970] text-center w-10 font-bold">No</th>
                        <th class="p-2.5 border border-[#012970] text-center w-24 font-bold">Kode MK</th>
                        <th class="p-2.5 border border-[#012970] font-bold">Nama Mata Kuliah</th>
                        <th class="p-2.5 border border-[#012970] text-center w-14 font-bold">SKS</th>
                        <th class="p-2.5 border border-[#012970] text-center w-20 font-bold">Kelas</th>
                        <th class="p-2.5 border border-[#012970] font-bold">Jadwal &amp; Ruang</th>
                        <th class="p-2.5 border border-[#012970] font-bold">Dosen Pengampu</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#ebeef4]">
                    @forelse($krs->courses as $index => $c)
                        <tr>
                            <td class="p-2.5 border border-[#ebeef4] text-center font-mono font-bold">{{ $index + 1 }}</td>
                            <td class="p-2.5 border border-[#ebeef4] text-center font-mono font-bold text-[#4154f1]">{{ $c->code }}</td>
                            <td class="p-2.5 border border-[#ebeef4] font-bold text-[#012970]">{{ $c->name }}</td>
                            <td class="p-2.5 border border-[#ebeef4] text-center font-mono font-bold">{{ $c->sks }}</td>
                            <td class="p-2.5 border border-[#ebeef4] text-center font-bold">{{ $c->kelas }}</td>
                            <td class="p-2.5 border border-[#ebeef4] text-[#444444]">{{ $c->schedule }} ({{ $c->room }})</td>
                            <td class="p-2.5 border border-[#ebeef4] text-[#012970]">{{ $c->lecturer }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="7" class="p-6 text-center text-[#899bbd] italic">Belum ada mata kuliah yang disetujui dalam KRS.</td></tr>
                    @endforelse
                </tbody>
                <tfoot>
                    <tr class="bg-[#f6f6fe] font-bold border-t-2 border-[#012970] text-[#012970]">
                        <td colspan="3" class="p-2.5 text-right text-xs">Total Rencana Studi (SKS) :</td>
                        <td class="p-2.5 text-center font-mono text-sm text-[#4154f1]">{{ $totalSks }}</td>
                        <td colspan="3" class="p-2.5 text-[#777777] italic text-xs">Batas Beban Maksimal: {{ $user->max_sks }} SKS</td>
                    </tr>
                </tfoot>
            </table>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-8 pt-6 text-xs text-center">
                <div class="space-y-16">
                    <div class="text-[#444444] font-medium">Mahasiswa Pemohon,</div>
                    <div>
                        <div class="font-bold underline text-[#012970] text-sm">{{ $user->name }}</div>
                        <div class="text-xs font-mono text-[#899bbd] mt-0.5">NIM. {{ $user->identifier }}</div>
                    </div>
                </div>

                <div class="space-y-4">
                    <div>
                        <div class="text-[#899bbd]">Bangkalan, {{ date('d F Y') }}</div>
                        <div class="text-[#444444] font-medium">Dosen Pembimbing Akademik,</div>
                    </div>

                    @if($krs->status === 'approved')
                        <div class="w-32 h-32 mx-auto rounded-full border-2 border-dashed border-[#2eca6a] flex flex-col items-center justify-center p-2 text-[#198754] bg-[#e0f8e9]">
                            <x-icon name="check-badge" class="w-7 h-7 text-[#2eca6a] mb-0.5" />
                            <span class="text-[10px] font-bold uppercase tracking-wider">DISAHKAN (ACC)</span>
                            <span class="text-[10px] font-mono font-bold">DIGITAL SIGNED</span>
                            <span class="text-[10px] font-semibold">{{ optional($krs->validated_at)->format('d/m/Y') }}</span>
                        </div>
                    @else
                        <div class="h-24 flex items-center justify-center text-[#ff771d] text-xs italic font-semibold">
                            (Menunggu Pengesahan Dosen Wali)
                        </div>
                    @endif

                    <div>
                        <div class="font-bold underline text-[#012970] text-sm">{{ optional($user->advisor)->name }}</div>
                        <div class="text-xs font-mono text-[#899bbd] mt-0.5">NIP. {{ optional($user->advisor)->identifier }}</div>
                    </div>
                </div>
            </div>
        </div>

    </div>
</section>

<!-- Modal Dialog Permintaan Kuota SIAKAD -->
<div id="quotaRequestModal" role="dialog" aria-modal="true" aria-labelledby="quotaModalTitle" class="fixed inset-0 bg-[#012970]/50 backdrop-blur-xs z-[1050] hidden items-center justify-center p-4">
    <div class="nice-card max-w-md w-full p-6 space-y-4 animate-view mb-0!">
        <div class="flex items-center justify-between pb-2 border-b border-[#ebeef4]">
            <div class="flex items-center gap-2">
                <x-icon name="chat-bubble" class="w-5 h-5 text-[#ff771d]" />
                <h3 id="quotaModalTitle" class="font-bold text-[15px] text-[#012970] m-0">Permintaan Kuota Penuh ke SIAKAD</h3>
            </div>
            <button type="button" onclick="closeQuotaModal()" aria-label="Tutup Modal Permintaan Kuota" class="w-8 h-8 flex items-center justify-center rounded text-[#899bbd] hover:text-[#4154f1] hover:bg-[#f6f9ff]">
                <x-icon name="x-mark" class="w-5 h-5" />
            </button>
        </div>

        <p class="text-[13px] text-[#444444] leading-relaxed m-0">
            Kapasitas kelas untuk <strong id="modalCourseName" class="text-[#012970]">Mata Kuliah</strong> sudah penuh. Kirim permintaan penambahan kuota ke Kaprodi.
        </p>

        <form onsubmit="handleModalQuotaSubmit(event)" class="space-y-3.5">
            <input type="hidden" id="modalCourseId" value="">
            <div>
                <label for="modalUrgency" class="block text-[13px] font-semibold text-[#012970] mb-1">Tingkat Urgensi</label>
                <select id="modalUrgency" required class="nice-select font-semibold">
                    <option value="Wajib Semester Ini (Prioritas Utama)">Wajib Semester Ini (Prioritas Utama)</option>
                    <option value="Prasyarat Mata Kuliah Lanjutan">Prasyarat Mata Kuliah Lanjutan</option>
                    <option value="Mengulang Mata Kuliah Semester Lalu">Mengulang Mata Kuliah Semester Lalu</option>
                </select>
            </div>

            <div>
                <label for="modalNotes" class="block text-[13px] font-semibold text-[#012970] mb-1">Alasan Kebutuhan</label>
                <textarea id="modalNotes" rows="3" required placeholder="Jelaskan kebutuhan Anda untuk mengambil mata kuliah ini..." class="nice-textarea">Kuota kelas IF 7B penuh 40/40. Membutuhkan tambahan kuota untuk memenuhi hak SKS wajib semester 5.</textarea>
            </div>

            <div class="pt-2 flex items-center gap-2">
                <button type="button" onclick="closeQuotaModal()" class="flex-1 py-2 btn-nice-outline text-xs">
                    Batal
                </button>
                <button type="submit" class="flex-1 py-2 btn-nice-warning text-xs">
                    Kirim Permintaan
                </button>
            </div>
        </form>
    </div>
</div>

<script>
    function switchMainTab(tab) {
        document.querySelectorAll('.main-view').forEach(el => el.classList.add('hidden'));
        const targetView = document.getElementById('view_' + tab);
        if (targetView) targetView.classList.remove('hidden');

        if (typeof setSidebarNavActive === 'function') {
            setSidebarNavActive('navBtn_' + tab);
        }
        if (typeof toggleMobileSidebar === 'function' && window.innerWidth < 1200) {
            toggleMobileSidebar(false);
        }
    }

    function toggleTimetableView(view) {
        const btnGrid = document.getElementById('btnViewGrid');
        const btnList = document.getElementById('btnViewList');
        const gridWrapper = document.getElementById('timetableGridWrapper');
        const listWrapper = document.getElementById('timetableListWrapper');

        if (view === 'grid') {
            gridWrapper.classList.remove('hidden');
            listWrapper.classList.add('hidden');
            btnGrid.className = 'w-8 h-8 flex items-center justify-center rounded-[3px] bg-white shadow-2xs text-[#4154f1]';
            btnList.className = 'w-8 h-8 flex items-center justify-center rounded-[3px] text-[#899bbd] hover:text-[#012970]';
        } else {
            gridWrapper.classList.add('hidden');
            listWrapper.classList.remove('hidden');
            btnList.className = 'w-8 h-8 flex items-center justify-center rounded-[3px] bg-white shadow-2xs text-[#4154f1]';
            btnGrid.className = 'w-8 h-8 flex items-center justify-center rounded-[3px] text-[#899bbd] hover:text-[#012970]';
        }
    }

    function filterCourses() {
        const val = document.getElementById('courseCategoryFilter').value;
        const rows = document.querySelectorAll('.course-row');

        rows.forEach(r => {
            const isMandatory = r.getAttribute('data-mandatory') === '1';
            const isFull = r.getAttribute('data-full') === '1';

            if (val === 'all') r.style.display = '';
            else if (val === 'mandatory') r.style.display = isMandatory ? '' : 'none';
            else if (val === 'elective') r.style.display = !isMandatory ? '' : 'none';
            else if (val === 'available') r.style.display = !isFull ? '' : 'none';
            else if (val === 'full') r.style.display = isFull ? '' : 'none';
        });
    }

    function addCourse(courseId, courseName) {
        fetch('{{ route("student.add_course") }}', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                'Accept': 'application/json'
            },
            body: JSON.stringify({ course_id: courseId })
        })
        .then(res => res.json().then(data => ({ status: res.status, body: data })))
        .then(({ status, body }) => {
            if (status === 200 && body.success) {
                Swal.fire({
                    icon: 'success',
                    title: 'Berhasil Ditambahkan!',
                    text: body.message,
                    timer: 1500,
                    showConfirmButton: false
                }).then(() => window.location.reload());
            } else {
                if (body.error_type === 'schedule_clash') {
                    Swal.fire({
                        icon: 'error',
                        title: 'Jadwal Bertabrakan (Bentrok)!',
                        html: `<p class="text-xs mb-2 text-[#444444]">${body.message}</p><div class="p-2.5 rounded-[4px] bg-[#fff3cd] border border-[#ffe69c] text-[#664d03] text-xs">Mata kuliah bentrok dengan: <strong>${body.clashing_course}</strong></div>`,
                        confirmButtonColor: '#4154f1',
                        confirmButtonText: 'Kembali Ke Tampilan KRS'
                    });
                } else if (body.error_type === 'prerequisite_not_met') {
                    Swal.fire({
                        icon: 'error',
                        title: 'Belum Memenuhi Prasyarat Mata Kuliah!',
                        html: `<p class="text-xs mb-3 text-[#444444]">${body.message}</p><div class="p-3 rounded-[4px] bg-[#f8d7da] border border-[#f5c2c7] text-[#842029] text-xs text-left"><strong>Prasyarat Wajib:</strong> ${body.prerequisite_code}: ${body.prerequisite_name}</div>`,
                        confirmButtonColor: '#4154f1',
                        confirmButtonText: 'Kembali Ke Tampilan KRS'
                    });
                } else if (body.error_type === 'quota_full') {
                    Swal.fire({
                        icon: 'warning',
                        title: 'Mata Kuliah Penuh (' + body.enrolled + '/' + body.quota + ' Kursi)',
                        text: body.message,
                        showCancelButton: true,
                        confirmButtonColor: '#ff771d',
                        cancelButtonColor: '#899bbd',
                        confirmButtonText: 'Kirim Permintaan Matakuliah Penuh Ke SIAKAD',
                        cancelButtonText: 'Kembali Ke Tampilan KRS'
                    }).then((result) => {
                        if (result.isConfirmed) {
                            promptQuotaRequest(courseId, courseName, body.course_code || '');
                        }
                    });
                } else {
                    Swal.fire({
                        icon: 'error',
                        title: 'Tidak Dapat Menambah Mata Kuliah',
                        text: body.message,
                        confirmButtonColor: '#4154f1',
                        confirmButtonText: 'Kembali Ke Tampilan KRS'
                    });
                }
            }
        })
        .catch(() => {
            Swal.fire('Kesalahan!', 'Terjadi gangguan jaringan.', 'error');
        });
    }

    function removeCourse(courseId, courseName) {
        Swal.fire({
            title: 'Hapus Mata Kuliah?',
            text: `Yakin ingin menghapus ${courseName} dari draf KRS?`,
            icon: 'question',
            showCancelButton: true,
            confirmButtonColor: '#dc3545',
            cancelButtonColor: '#899bbd',
            confirmButtonText: 'Ya, Hapus',
            cancelButtonText: 'Batal'
        }).then((result) => {
            if (result.isConfirmed) {
                fetch('{{ route("student.remove_course") }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                        'Accept': 'application/json'
                    },
                    body: JSON.stringify({ course_id: courseId })
                })
                .then(res => res.json())
                .then(data => {
                    if (data.success) {
                        Swal.fire({
                            icon: 'success',
                            title: 'Dihapus!',
                            text: data.message,
                            timer: 1500,
                            showConfirmButton: false
                        }).then(() => window.location.reload());
                    } else {
                        Swal.fire('Gagal!', data.message, 'error');
                    }
                });
            }
        });
    }

    function promptQuotaRequest(courseId, courseName, courseCode) {
        document.getElementById('modalCourseId').value = courseId;
        document.getElementById('modalCourseName').textContent = courseName + (courseCode ? ' (' + courseCode + ')' : '');
        const modal = document.getElementById('quotaRequestModal');
        modal.classList.remove('hidden');
        modal.classList.add('flex');
    }

    function closeQuotaModal() {
        const modal = document.getElementById('quotaRequestModal');
        if (!modal) return;
        modal.classList.add('hidden');
        modal.classList.remove('flex');
    }

    document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape') closeQuotaModal();
    });

    function handleModalQuotaSubmit(e) {
        e.preventDefault();
        const courseId = document.getElementById('modalCourseId').value;
        const urgency = document.getElementById('modalUrgency').value;
        const notes = document.getElementById('modalNotes').value;

        sendQuotaRequest(courseId, urgency, notes);
        closeQuotaModal();
    }

    function submitDirectQuotaRequest(e) {
        e.preventDefault();
        const courseId = document.getElementById('reqCourseId').value;
        const urgency = document.getElementById('reqUrgency').value;
        const notes = document.getElementById('reqNotes').value;

        sendQuotaRequest(courseId, urgency, notes);
    }

    function sendQuotaRequest(courseId, urgency, notes) {
        Swal.fire({
            title: 'SIAKAD Memvalidasi...',
            text: 'Sistem sedang memverifikasi peminat & riwayat KRS Anda secara otomatis...',
            allowOutsideClick: false,
            didOpen: () => Swal.showLoading()
        });

        fetch('{{ route("student.quota_request") }}', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                'Accept': 'application/json'
            },
            body: JSON.stringify({ course_id: courseId, urgency: urgency, notes: notes })
        })
        .then(res => res.json().then(data => ({ status: res.status, body: data })))
        .then(({ status, body }) => {
            if (status === 200 && body.success) {
                Swal.fire({
                    icon: 'success',
                    title: 'Validasi Sistem Lolos!',
                    html: `<p class="text-xs mb-2">${body.message}</p><span class="inline-block px-3 py-1 bg-[#f6f6fe] text-[#4154f1] font-bold rounded-[4px] text-xs border border-[#dfe2fe]">Antrean Peminat: ${body.peminat_count} Mahasiswa</span>`,
                    confirmButtonColor: '#4154f1',
                    confirmButtonText: 'OK'
                }).then(() => window.location.reload());
            } else {
                Swal.fire('Gagal!', body.message, 'error');
            }
        })
        .catch(() => {
            Swal.fire('Kesalahan!', 'Terjadi gangguan jaringan.', 'error');
        });
    }

    function submitMbkmForm(e) {
        e.preventDefault();
        const program_name = document.getElementById('mbkmProgramName').value;
        const mitra = document.getElementById('mbkmMitra').value;
        const role_position = document.getElementById('mbkmRole').value;
        const duration = document.getElementById('mbkmDuration').value;

        Swal.fire({
            title: 'Mengajukan Program MBKM?',
            text: 'Berkas dan LoA akan dikirim ke Kaprodi untuk validasi konversi 20 SKS.',
            icon: 'question',
            showCancelButton: true,
            confirmButtonColor: '#4154f1',
            cancelButtonColor: '#899bbd',
            confirmButtonText: 'Ya, Ajukan ke Kaprodi',
            cancelButtonText: 'Batal'
        }).then((result) => {
            if (result.isConfirmed) {
                fetch('{{ route("student.submit_mbkm") }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                        'Accept': 'application/json'
                    },
                    body: JSON.stringify({ program_name, mitra, role_position, duration })
                })
                .then(res => res.json())
                .then(data => {
                    if (data.success) {
                        Swal.fire({
                            icon: 'success',
                            title: 'Pengajuan Terkirim!',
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

    function submitFormBimbingan(e) {
        e.preventDefault();
        const sks_completed = document.getElementById('formSksCompleted').value;
        const method = document.getElementById('formMethod').value;
        const study_plan_notes = document.getElementById('formStudyPlan').value;
        const obstacles_encountered = document.getElementById('formObstacles').value;

        fetch('{{ route("student.form_bimbingan") }}', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                'Accept': 'application/json'
            },
            body: JSON.stringify({ sks_completed, method, study_plan_notes, obstacles_encountered })
        })
        .then(res => res.json())
        .then(data => {
            if (data.success) {
                Swal.fire({
                    icon: 'success',
                    title: 'Form Tersimpan!',
                    text: data.message,
                    timer: 1800,
                    showConfirmButton: false
                }).then(() => window.location.reload());
            } else {
                Swal.fire('Gagal!', data.message, 'error');
            }
        });
    }

    function submitKrsToAdvisor() {
        Swal.fire({
            title: 'Ajukan KRS ke Dosen Wali?',
            text: 'Setelah diajukan, KRS akan ditinjau dan divalidasi oleh Dr. RIKA YUNITARINI ST., MT.',
            icon: 'question',
            showCancelButton: true,
            confirmButtonColor: '#4154f1',
            cancelButtonColor: '#899bbd',
            confirmButtonText: 'Ya, Ajukan Sekarang',
            cancelButtonText: 'Periksa Lagi'
        }).then((result) => {
            if (result.isConfirmed) {
                fetch('{{ route("student.submit_krs") }}', {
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
                            title: 'KRS Berhasil Diajukan!',
                            text: data.message,
                            confirmButtonColor: '#4154f1'
                        }).then(() => window.location.reload());
                    } else {
                        Swal.fire('Gagal Mengajukan!', data.message, 'error');
                    }
                });
            }
        });
    }

    function cancelKrsSubmission() {
        Swal.fire({
            title: 'Tarik Pengajuan KRS?',
            text: 'Status KRS akan kembali ke Draf sehingga Anda dapat mengubah pilihan mata kuliah.',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#ff771d',
            cancelButtonColor: '#899bbd',
            confirmButtonText: 'Ya, Tarik Pengajuan',
            cancelButtonText: 'Batal'
        }).then((result) => {
            if (result.isConfirmed) {
                fetch('{{ route("student.cancel_krs") }}', {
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
                            title: 'Pengajuan Ditarik',
                            text: data.message,
                            timer: 1500,
                            showConfirmButton: false
                        }).then(() => window.location.reload());
                    } else {
                        Swal.fire('Gagal!', data.message, 'error');
                    }
                });
            }
        });
    }
</script>
@endsection
