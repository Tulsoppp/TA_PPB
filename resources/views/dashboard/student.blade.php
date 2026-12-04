@extends('layouts.app', ['title' => $pageTitle ?? 'Portal Mahasiswa | SIAKAD KRS UTM'])

@section('content')
<section class="section dashboard animate-view">
    @php $currentPage = $activePage ?? 'dashboard'; @endphp

    @if($currentPage === 'dashboard')
    <!-- 2. VIEW TAB: DASHBOARD & JADWAL -->
    <div id="view_dashboard" class="main-view space-y-6">
        <div class="pagetitle no-print flex flex-col md:flex-row md:items-center justify-between gap-4">
            <div>
                <h1>Selamat Datang, {{ $user->name }}</h1>
                <nav aria-label="Breadcrumb">
                    <ol class="nice-breadcrumb mb-0!">
                        <li><a href="{{ route('mahasiswa.beranda') }}">Beranda</a></li>
                        <li class="breadcrumb-sep">/</li>
                        <li>Portal Mahasiswa</li>
                        <li class="breadcrumb-sep">/</li>
                        <li class="active">NIM. <span class="font-mono">{{ $user->identifier }}</span> &middot; Kelas {{ $user->kelas ?? 'IF 7B' }} &middot; Semester {{ $user->semester ?? 5 }}</li>
                    </ol>
                </nav>
            </div>
            <div class="flex flex-wrap items-center gap-2">
                <a href="{{ route('mahasiswa.krs') }}" class="px-4 py-2 btn-nice-primary text-[13px] inline-flex items-center gap-2">
                    <x-icon name="book-open" class="w-4 h-4" />
                    <span>Rencanakan KRS</span>
                </a>
            </div>
        </div>

        <!-- TOP 3 KPI INFO CARDS -->
        @php
            $percentSks = min(100, round(($totalSks / max(1, $user->max_sks)) * 100));
            $status = $krs->status;
            $statusBadge = [
                'draft' => 'badge-soft-warning',
                'submitted' => 'badge-soft-warning',
                'approved' => 'badge-soft-success',
                'revision' => 'badge-soft-danger',
            ];
            $statusText = [
                'draft' => 'Aktif (Menunggu ACC Dosen Wali)',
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
            <div role="alert" class="p-4 rounded-[5px] bg-[#fff3cd] border border-[#ffe69c] text-[#664d03] text-[13px] flex items-start sm:items-center gap-3">
                <x-icon name="exclamation-triangle" class="w-5 h-5 text-[#ff771d] shrink-0 mt-0.5 sm:mt-0" />
                <div>
                    <div class="font-bold">Perhatian: Masa Pengisian KRS Ditutup oleh Kaprodi</div>
                    <p class="mt-0.5 mb-0">Pengisian atau perubahan mata kuliah dikunci sementara karena masa pengisian KRS sedang ditutup oleh Kaprodi.</p>
                </div>
            </div>
        @endif

        <!-- Alert Wejangan Dosen Wali jika KRS telah disahkan (ACC) -->
        @if($krs->advisor_note && $krs->status === 'approved')
            <div role="status" class="p-4 rounded-[5px] border text-[13px] space-y-1 bg-[#e0f8e9] border-[#b8f0cd] text-[#0f5132]">
                <div class="font-bold flex items-center gap-1.5">
                    <x-icon name="check-circle" class="w-4 h-4 text-[#2eca6a]" />
                    <span>Pengesahan &amp; Wejangan Dosen Wali (ACC)</span>
                </div>
                <p class="italic m-0">"{{ $krs->advisor_note }}"</p>
                <div class="text-[11px] font-mono pt-1 opacity-80">
                    Dosen Pembimbing Akademik: {{ optional($user->advisor)->name }} @if($krs->validated_at) | {{ $krs->validated_at->timezone('Asia/Jakarta')->locale('id')->translatedFormat('l, d F Y, H:i') }} WIB @endif
                </div>
            </div>
        @endif

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">

        <!-- Full Width: Weekly Timetable -->
        <div class="lg:col-span-12 nice-card mb-0!">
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
        </div>

    </div>
    @endif

    @if($currentPage === 'krs')
    <!-- 3. VIEW TAB: PENGISIAN KRS REGULER -->
    <div id="view_krs" class="main-view space-y-6">
        <div class="pagetitle no-print">
            <h1>Pengisian KRS Reguler</h1>
            <nav aria-label="Breadcrumb">
                <ol class="nice-breadcrumb mb-0!">
                    <li><a href="{{ route('mahasiswa.beranda') }}">Beranda</a></li>
                    <li class="breadcrumb-sep">/</li>
                    <li class="active">KRS Reguler &middot; {{ $totalSks }}/{{ $user->max_sks }} SKS</li>
                </ol>
            </nav>
        </div>

        @php
            $isMbkmBlocked = isset($mbkm) && in_array($mbkm->status, ['pending', 'advisor_approved', 'approved'], true);
        @endphp

        @if(!$isKrsOpen)
            <div class="p-4 rounded-[5px] bg-[#fff3cd] border border-[#ffe69c] text-[#664d03] text-xs font-semibold">
                Masa pengisian KRS saat ini sedang ditutup oleh Kaprodi. Penambahan, penggantian, dan pembatalan mata kuliah dinonaktifkan sementara.
            </div>
        @elseif($krs->status === 'approved')
            <div class="p-4 rounded-[5px] bg-[#d1e7dd] border border-[#a3cfbb] text-[#0f5132] text-xs font-semibold">
                KRS Anda sudah berstatus Disahkan (ACC Resmi), sehingga pilihan mata kuliah telah dikunci dan tidak dapat ditambah, diganti, atau dibatalkan.
            </div>
        @elseif($isMbkmBlocked)
            <div class="p-4 rounded-[5px] bg-[#fff3cd] border border-[#ffe69c] text-[#664d03] text-xs font-semibold flex flex-wrap items-center justify-between gap-2">
                <span>
                    Anda sudah mengajukan KRS Jalur MBKM (<strong>{{ $mbkm->program_name }}</strong>), sehingga Anda tidak dapat mengambil mata kuliah KRS Reguler.
                </span>
                <a href="{{ route('mahasiswa.mbkm') }}" class="text-[#012970] font-bold underline shrink-0">Lihat Status MBKM &rarr;</a>
            </div>
        @endif

        @if(isset($advisingSchedules) && $advisingSchedules->isNotEmpty())
            <div class="p-3.5 rounded-[5px] bg-[#f6f6fe] border border-[#dfe2fe] text-[#012970] text-xs flex flex-wrap items-center justify-between gap-2">
                <div class="space-y-1">
                    @foreach($advisingSchedules as $idx => $sched)
                        <div class="flex items-center gap-2">
                            <x-icon name="calendar" class="w-4 h-4 text-[#4154f1] shrink-0" />
                            <span>
                                <strong>Jadwal Perwalian{{ $advisingSchedules->count() > 1 ? ' #' . ($idx + 1) : '' }} Dosen Wali:</strong>
                                {{ $sched->formattedDate() }} ({{ $sched->time_range }}) &middot; Metode: <strong>{{ $sched->methodLabel() }}</strong>
                            </span>
                        </div>
                    @endforeach
                </div>
                <a href="{{ route('mahasiswa.perwalian') }}" class="text-[#4154f1] font-bold hover:underline">Isi Form Bimbingan &rarr;</a>
            </div>
        @endif

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">

        <!-- Left 8 Cols: Offerings Table -->
        <div class="lg:col-span-8 nice-card mb-0! overflow-hidden">
            <div class="nice-card-body">
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 border-b border-[#ebeef4] pb-2 mb-3">
                    <h5 class="nice-card-title pb-1!">Daftar Mata Kuliah</h5>
                    <input type="hidden" id="activeCoursePackage" value="{{ $selectedPackage }}" />
                    <div class="flex items-center gap-2 my-2 sm:my-0">
                        <label for="courseCategoryFilter" class="sr-only">Filter Kategori Mata Kuliah</label>
                        <select id="courseCategoryFilter" onchange="filterCourses()" class="nice-select text-xs! font-semibold">
                            <option value="all" {{ ($selectedCategory ?? 'all') === 'all' ? 'selected' : '' }}>Semua Mata Kuliah</option>
                            <option value="mandatory" {{ ($selectedCategory ?? 'all') === 'mandatory' ? 'selected' : '' }}>Mata Kuliah Wajib</option>
                            <option value="elective" {{ ($selectedCategory ?? 'all') === 'elective' ? 'selected' : '' }}>Mata Kuliah Pilihan</option>
                            <option value="available" {{ ($selectedCategory ?? 'all') === 'available' ? 'selected' : '' }}>Hanya Kuota Tersedia</option>
                            <option value="full" {{ ($selectedCategory ?? 'all') === 'full' ? 'selected' : '' }}>Kelas Penuh (Kuota Habis)</option>
                        </select>
                    </div>
                </div>

                <!-- Pengelompokan Paket Semester (Klik untuk Membuka Paket yang Tersedia) -->
                <div class="mb-3 p-3 rounded-[5px] bg-[#f6f9ff] border border-[#ebeef4] flex flex-col items-start gap-1">
                    <div class="text-[11px] font-bold uppercase tracking-wider text-[#51678f] mb-0.5">
                        Paket Mata Kuliah Tersedia (Semua mahasiswa dapat membuka paket berikut):
                    </div>
                    @foreach($coursePackages as $pkgSem => $pkgCourses)
                        <button
                            type="button"
                            onclick="selectCoursePackage('{{ $pkgSem }}')"
                            data-package-btn="{{ $pkgSem }}"
                            class="course-package-link text-left text-[13px] underline transition cursor-pointer {{ (string) $selectedPackage === (string) $pkgSem ? 'text-[#012970] font-bold bg-[#dfe2fe]/60 px-2 py-0.5 rounded' : 'text-[#4154f1] font-semibold hover:text-[#012970]' }}"
                        >
                            Paket Semester {{ $pkgSem }} ({{ $pkgCourses->count() }} Kelas)
                        </button>
                    @endforeach
                </div>

                <div class="overflow-x-auto">
                    <table class="nice-table text-[13px]!">
                        <thead>
                            <tr>
                                <th class="text-center! w-10">No</th>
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
                            @foreach($courses as $idx => $c)
                                @php
                                    $isEnrolled = in_array($c->id, $selectedCourseIds);
                                    $isFull = $c->enrolled >= $c->quota;
                                    $clashingWith = !$isEnrolled ? $krs->courses->first(function($ec) use ($c) {
                                        if ($ec->id === $c->id || $ec->day !== $c->day) return false;
                                        return (strtotime($c->time_start) < strtotime($ec->time_end)) && (strtotime($c->time_end) > strtotime($ec->time_start));
                                    }) : null;
                                    $sameCodeEnrolled = !$isEnrolled ? $krs->courses->first(fn($ec) => $ec->code === $c->code && $ec->id !== $c->id) : null;
                                    $isHiddenPkg = ($selectedPackage !== 'all' && (string) $c->semester !== (string) $selectedPackage);
                                @endphp
                                <tr class="course-row {{ $clashingWith ? 'bg-[#f8d7da]/20' : '' }}"
                                    data-id="{{ $c->id }}"
                                    data-semester="{{ $c->semester }}"
                                    data-mandatory="{{ $c->is_mandatory ? '1' : '0' }}"
                                    data-full="{{ $isFull ? '1' : '0' }}"
                                    style="{{ $isHiddenPkg ? 'display: none;' : '' }}"
                                >
                                    <td class="student-course-no text-center font-mono text-xs text-[#51678f]">{{ $idx + 1 }}</td>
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
                                                @php
                                                    $prereqMet = in_array($c->prerequisite_course_code, $passedCourseCodes ?? [], true);
                                                @endphp
                                                <span class="text-[11px] px-1.5 py-0.5 rounded font-semibold {{ $prereqMet ? 'text-[#51678f]' : 'badge-soft-danger' }}">
                                                    Prasyarat: {{ $c->prerequisite_course_code }} ({{ $c->prerequisite_course_name }}) {{ $prereqMet ? '' : '— Belum Lulus' }}
                                                </span>
                                            @endif
                                        </div>
                                        @if($sameCodeEnrolled)
                                            <div class="mt-1 inline-flex items-center px-2 py-0.5 rounded text-[10px] font-bold badge-soft-primary">
                                                Sudah diambil di kelas {{ $sameCodeEnrolled->kelas }}
                                            </div>
                                        @endif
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
                                        <div class="text-[11px] text-[#51678f]">{{ $c->room }}</div>
                                        @if($clashingWith)
                                            <div class="mt-1 inline-flex items-center px-2 py-0.5 rounded text-[10px] font-bold badge-soft-danger">
                                                Bentrok: {{ $clashingWith->name }}
                                            </div>
                                        @endif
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
                                                class="px-3 py-1.5 btn-nice-danger-soft text-xs inline-flex items-center justify-center gap-1 disabled:opacity-50"
                                                {{ $krs->status === 'approved' || !$isKrsOpen ? 'disabled' : '' }}
                                            >
                                                <x-icon name="trash" class="w-3.5 h-3.5" />
                                                <span>Batal</span>
                                            </button>
                                        @elseif($isFull)
                                            @if(!$sameCodeEnrolled && $isKrsOpen && $krs->status !== 'approved' && !$isMbkmBlocked)
                                                <button
                                                    type="button"
                                                    onclick="quickWaitingList('{{ $c->id }}', '{{ addslashes($c->name) }}')"
                                                    class="px-2.5 py-1.5 btn-nice-warning text-xs inline-flex items-center justify-center gap-1"
                                                    title="Kelas penuh — ajukan masuk antrean Waiting List kuota ke Kaprodi"
                                                >
                                                    <x-icon name="clock" class="w-3.5 h-3.5" />
                                                    <span>Waiting List</span>
                                                </button>
                                            @else
                                                <span class="inline-flex items-center px-2.5 py-1 rounded-[4px] text-[11px] font-bold badge-soft-danger" title="Kelas penuh">
                                                    Penuh
                                                </span>
                                            @endif
                                        @else
                                            <button
                                                type="button"
                                                onclick="addCourse('{{ $c->id }}', '{{ addslashes($c->name) }}')"
                                                class="px-3 py-1.5 {{ $sameCodeEnrolled ? 'btn-nice-navy' : 'btn-nice-primary' }} text-xs inline-flex items-center justify-center gap-1 disabled:opacity-50"
                                                {{ $krs->status === 'approved' || !$isKrsOpen || $isMbkmBlocked ? 'disabled' : '' }}
                                            >
                                                <x-icon name="{{ $sameCodeEnrolled ? 'arrow-path' : 'plus' }}" class="w-3.5 h-3.5" />
                                                <span>{{ $sameCodeEnrolled ? 'Ganti ke ' . $c->kelas : 'Ambil' }}</span>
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

        <!-- Right 4 Cols: Selected Cart (Read-only status, no student submit button) -->
        <div class="lg:col-span-4 space-y-5">
            <div class="nice-card mb-0! border-t-4 border-t-[#4154f1]!">
                <div class="nice-card-body space-y-4">
                    <div class="flex items-center justify-between border-b border-[#ebeef4] pb-2">
                        <h5 class="nice-card-title pb-1!">Draf KRS Diambil</h5>
                        <span class="text-xs font-mono font-bold px-2.5 py-1 rounded-[4px] badge-soft-primary" id="cartTotalSksBadge">
                            {{ $totalSks }} SKS
                        </span>
                    </div>

                    <div class="space-y-2.5 max-h-[360px] overflow-y-auto" id="selectedCoursesList">
                        @forelse($krs->courses as $c)
                            <div class="p-3 rounded-[4px] bg-[#f6f9ff] border border-[#ebeef4] flex items-center justify-between gap-3 text-xs" id="cartItem_{{ $c->id }}">
                                <div class="min-w-0">
                                    <div class="font-bold text-[#012970] truncate">{{ $c->name }}</div>
                                    <div class="text-[11px] text-[#51678f] flex items-center gap-2 mt-1">
                                        <span class="font-mono text-[#4154f1] font-bold">{{ $c->code }}</span>
                                        <span>|</span>
                                        <span class="font-semibold">{{ $c->sks }} SKS</span>
                                        <span>|</span>
                                        <span class="font-bold text-[#012970]">{{ $c->kelas }}</span>
                                    </div>
                                </div>
                                @if($krs->status !== 'approved' && $isKrsOpen)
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
                            <span class="text-[#51678f]">Hak Beban Maksimal:</span>
                            <span class="font-bold text-[#012970]">{{ $user->max_sks }} SKS</span>
                        </div>
                        <div class="flex items-center justify-between text-xs">
                            <span class="text-[#51678f]">Sisa Kuota SKS:</span>
                            <span class="font-bold text-[#4154f1]" id="remainingSksText">{{ max(0, $user->max_sks - $totalSks) }} SKS</span>
                        </div>
                    </div>

                    <div class="pt-2">
                        @if($krs->status === 'approved')
                            <div class="p-3 rounded-[4px] badge-soft-success text-xs flex items-center gap-2">
                                <x-icon name="check-circle" class="w-4 h-4 shrink-0" />
                                <span>KRS telah disahkan resmi (ACC) oleh Dosen Wali / Sistem. Lembar KRS siap dicetak.</span>
                            </div>
                        @elseif($krs->status === 'revision')
                            <div class="p-3 rounded-[4px] badge-soft-danger text-xs flex items-center gap-2">
                                <x-icon name="exclamation-circle" class="w-4 h-4 shrink-0" />
                                <span>Dosen Wali meminta penyesuaian mata kuliah. Silakan perbarui pilihan KRS Anda.</span>
                            </div>
                        @else
                            <div class="p-3 rounded-[4px] bg-[#f6f6fe] border border-[#dfe2fe] text-[#012970] text-xs flex items-start gap-2">
                                <x-icon name="clock" class="w-4 h-4 text-[#4154f1] shrink-0 mt-0.5" />
                                <span>KRS tersimpan otomatis. Persetujuan (ACC) hanya dilakukan oleh Dosen Wali saat perwalian, atau otomatis ter-ACC ketika masa pengisian KRS ditutup oleh Kaprodi.</span>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
        </div>

    </div>
    @endif

    @if($currentPage === 'mbkm')
    <!-- 4. VIEW TAB: JALUR MBKM -->
    <div id="view_mbkm" class="main-view space-y-6">
        <div class="pagetitle no-print">
            <h1>Pendaftaran &amp; Konversi Jalur MBKM</h1>
            <nav aria-label="Breadcrumb">
                <ol class="nice-breadcrumb mb-0!">
                    <li><a href="{{ route('mahasiswa.beranda') }}">Beranda</a></li>
                    <li class="breadcrumb-sep">/</li>
                    <li class="active">Jalur MBKM (20 SKS)</li>
                </ol>
            </nav>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">

        <!-- Left: Formulir Pengajuan Program & Lowongan MBKM -->
        <div class="lg:col-span-5 nice-card mb-0!">
            <div class="nice-card-body space-y-4">
                <div>
                    <h5 class="nice-card-title pb-1!">Daftar Lowongan &amp; Konversi MBKM</h5>
                </div>

                <form onsubmit="submitMbkmForm(event)" class="space-y-4">
                    <div>
                        <label for="mbkmLowonganPreset" class="block text-[13px] font-semibold text-[#012970] mb-1">Pilih Lowongan MBKM Internal</label>
                        <select id="mbkmLowonganPreset" onchange="applyMbkmLowongan()" class="nice-select text-xs font-semibold">
                            <option value="msib">Magang Bersertifikat MSIB Batch 7 — PT Telkom Indonesia</option>
                            <option value="bangkit">Studi Independen Bangkit Academy — Google / GoTo / Traveloka</option>
                            <option value="pmm">Pertukaran Mahasiswa Merdeka (PMM) — PTN Mitra Kemdikbud</option>
                            <option value="riset">Proyek Riset &amp; Pengabdian Desa Informatika — LPPM UTM</option>
                            <option value="custom">Input Mandiri Lowongan Lainnya...</option>
                        </select>
                    </div>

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
                        <p class="text-[11px] text-[#899bbd] m-0">Berkas digital tersimpan pada pangkalan data verifikasi Dosen Wali &amp; Kaprodi.</p>
                    </div>

                    <div class="pt-1">
                        <button type="submit" class="w-full py-2.5 px-4 btn-nice-primary text-[13px] flex items-center justify-center gap-2">
                            <x-icon name="paper-airplane" class="w-4 h-4" />
                            <span>{{ isset($mbkm) && $mbkm->status === 'rejected' ? 'Perbaiki & Kirim Ulang Pengajuan MBKM' : 'Daftar Lowongan & Ajukan Konversi MBKM' }}</span>
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <!-- Right: Pelacak Berjenjang & Rincian Konversi SKS -->
        <div class="lg:col-span-7 nice-card mb-0!">
            <div class="nice-card-body space-y-4">
                @php
                    $mbkmStatus = $mbkm->status ?? null;
                    $mbkmBadgeClass = match($mbkmStatus) {
                        'approved' => 'badge-soft-success',
                        'advisor_approved' => 'badge-soft-primary',
                        'rejected' => 'badge-soft-danger',
                        'pending' => 'badge-soft-warning',
                        default => 'badge-soft-secondary',
                    };
                    $mbkmBadgeText = match($mbkmStatus) {
                        'approved' => 'Disahkan & Auto-Sync ke KRS',
                        'advisor_approved' => 'Disetujui Dosen Wali (Menunggu Kaprodi)',
                        'rejected' => 'Perlu Perbaikan',
                        'pending' => 'Menunggu Persetujuan Dosen Wali',
                        default => 'Belum Ada Pengajuan',
                    };
                    $step1Done = isset($mbkm);
                    $step2Done = in_array($mbkmStatus, ['advisor_approved', 'approved']);
                    $step3Done = ($mbkmStatus === 'approved');
                    $mbkmCatalog = \App\Models\MbkmApplication::conversionCatalog();
                    $chosenCodes = isset($mbkm) && is_array($mbkm->converted_courses)
                        ? collect($mbkm->converted_courses)->pluck('code')->all()
                        : collect(\App\Models\MbkmApplication::defaultConversions())->pluck('code')->all();
                    $initialMbkmSks = collect($mbkmCatalog)
                        ->filter(fn ($item) => in_array($item['code'], $chosenCodes, true))
                        ->sum('sks');
                @endphp
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 border-b border-[#ebeef4] pb-2">
                    <h5 class="nice-card-title pb-1!">Status Validasi &amp; Konversi <span>| Auto-Sync KRS</span></h5>
                    <span class="text-xs font-bold px-3 py-1 rounded-[4px] {{ $mbkmBadgeClass }}">
                        {{ $mbkmBadgeText }}
                    </span>
                </div>

                <!-- Pelacak Status Berjenjang 4 Tahap (Sesuai Subbab 4.2.3) -->
                <div class="grid grid-cols-2 sm:grid-cols-4 gap-2 text-[11px]">
                    <div class="p-2.5 rounded-[4px] border {{ $step1Done ? 'bg-[#e0f8e9] border-[#b8f0cd] text-[#0f5132]' : 'bg-[#f6f9ff] border-[#ebeef4] text-[#899bbd]' }} font-bold text-center">
                        1. Pengajuan<br><span class="font-normal">{{ $step1Done ? 'Terkirim' : 'Belum' }}</span>
                    </div>
                    <div class="p-2.5 rounded-[4px] border {{ $step2Done ? 'bg-[#e0f8e9] border-[#b8f0cd] text-[#0f5132]' : ($mbkmStatus === 'pending' ? 'bg-[#fff3cd] border-[#ffe69c] text-[#664d03]' : 'bg-[#f6f9ff] border-[#ebeef4] text-[#899bbd]') }} font-bold text-center">
                        2. Dosen Wali<br><span class="font-normal">{{ $step2Done ? 'Disetujui' : ($mbkmStatus === 'pending' ? 'Menunggu' : '-') }}</span>
                    </div>
                    <div class="p-2.5 rounded-[4px] border {{ $step3Done ? 'bg-[#e0f8e9] border-[#b8f0cd] text-[#0f5132]' : ($mbkmStatus === 'advisor_approved' ? 'bg-[#fff3cd] border-[#ffe69c] text-[#664d03]' : 'bg-[#f6f9ff] border-[#ebeef4] text-[#899bbd]') }} font-bold text-center">
                        3. Kaprodi<br><span class="font-normal">{{ $step3Done ? 'Tervalidasi' : ($mbkmStatus === 'advisor_approved' ? 'Menunggu' : '-') }}</span>
                    </div>
                    <div class="p-2.5 rounded-[4px] border {{ $step3Done ? 'bg-[#f6f6fe] border-[#4154f1] text-[#012970]' : 'bg-[#f6f9ff] border-[#ebeef4] text-[#899bbd]' }} font-bold text-center">
                        4. Auto-Sync KRS<br><span class="font-normal">{{ $step3Done ? 'Masuk KRS' : 'Menunggu' }}</span>
                    </div>
                </div>

                @if(isset($mbkm) && $mbkm->status === 'rejected')
                    <div class="p-3.5 rounded-[4px] bg-[#f8d7da] border border-[#f5c2c7] text-[#842029] text-xs space-y-1">
                        <div class="font-bold flex items-center gap-1.5">
                            <x-icon name="exclamation-circle" class="w-4 h-4 text-[#dc3545]" />
                            <span>Catatan Evaluasi (Perbaikan Diperlukan):</span>
                        </div>
                        <p class="m-0">{{ $mbkm->rejection_note }}</p>
                    </div>
                @endif

                @if(isset($mbkm) && $mbkm->status === 'advisor_approved')
                    <div class="p-3.5 rounded-[4px] bg-[#f6f6fe] border border-[#dfe2fe] text-[#012970] text-xs space-y-1">
                        <div class="font-bold flex items-center gap-1.5">
                            <x-icon name="check-circle" class="w-4 h-4 text-[#4154f1]" />
                            <span>Rencana Konversi Disetujui Dosen Wali</span>
                        </div>
                        <p class="m-0">Menunggu validasi akhir oleh Kaprodi agar mata kuliah konversi ter-Auto-Sync ke KRS Anda.</p>
                    </div>
                @endif

                @if(isset($mbkm) && $mbkm->status === 'approved')
                    <div class="p-3.5 rounded-[4px] bg-[#e0f8e9] border border-[#b8f0cd] text-[#0f5132] text-xs space-y-1">
                        <div class="font-bold flex items-center gap-1.5">
                            <x-icon name="check-circle" class="w-4 h-4 text-[#2eca6a]" />
                            <span>Konversi Telah Auto-Sync ke KRS Anda</span>
                        </div>
                        <p class="m-0">Mahasiswa dapat langsung melanjutkan pengisian Form Bimbingan Digital &amp; perwalian dengan Dosen Wali.</p>
                    </div>
                @endif

                <div class="space-y-2">
                    <div class="flex flex-wrap items-center justify-between gap-2">
                        <div class="text-xs font-bold text-[#012970]">Rencana Mata Kuliah Ekivalensi / Konversi MBKM ({{ count($mbkmCatalog) }} Opsi, Maksimal 20 SKS):</div>
                        <span id="mbkmSksCounterBadge" class="text-xs font-mono font-bold px-2.5 py-0.5 rounded-[4px] badge-soft-success">
                            Total Dipilih: <span id="mbkmSelectedSksText">{{ $initialMbkmSks }}</span> / 20 SKS
                        </span>
                    </div>
                    <div class="border border-[#ebeef4] rounded-[5px] overflow-hidden text-xs">
                        <div class="p-3 bg-[#f6f6fe] flex items-center justify-between font-bold text-[#012970] border-b border-[#ebeef4]">
                            <span>Pilih Mata Kuliah Konversi (2–3 SKS / MK)</span>
                            <span>Bobot</span>
                        </div>
                        <div class="divide-y divide-[#ebeef4] max-h-[380px] overflow-y-auto">
                            @foreach($mbkmCatalog as $item)
                                <label class="mbkm-convert-row p-3 flex items-center justify-between gap-3 cursor-pointer hover:bg-[#f6f9ff] transition">
                                    <span class="flex items-center gap-2.5 font-bold text-[#012970]">
                                        <input
                                            type="checkbox"
                                            name="mbkmConvertCheck"
                                            value="{{ $item['code'] }}"
                                            data-sks="{{ $item['sks'] }}"
                                            onchange="handleMbkmCheckboxChange(this)"
                                            class="rounded border-[#ced4da] text-[#4154f1]"
                                            {{ in_array($item['code'], $chosenCodes) ? 'checked' : '' }}
                                        >
                                        <span>{{ $item['code'] }} | {{ $item['name'] }}</span>
                                    </span>
                                    <span class="font-mono font-bold badge-soft-primary px-2.5 py-1 rounded shrink-0">{{ $item['sks'] }} SKS</span>
                                </label>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>
        </div>
        </div>

    </div>
    @endif

    @if($currentPage === 'perwalian')
    <!-- 5. VIEW TAB: PERWALIAN & FORM BIMBINGAN -->
    <div id="view_perwalian" class="main-view space-y-6">
        <div class="pagetitle no-print">
            <h1>Perwalian Akademik &amp; Form Bimbingan</h1>
            <nav aria-label="Breadcrumb">
                <ol class="nice-breadcrumb mb-0!">
                    <li><a href="{{ route('mahasiswa.beranda') }}">Beranda</a></li>
                    <li class="breadcrumb-sep">/</li>
                    <li class="active">Perwalian &amp; Form Bimbingan</li>
                </ol>
            </nav>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">

        <!-- Left: Jadwal Resmi Perwalian SIAKAD dari Dosen Wali -->
        <div class="lg:col-span-5 nice-card mb-0!">
            <div class="nice-card-body space-y-4">
                <div class="flex items-center justify-between gap-2">
                    <div>
                        <h5 class="nice-card-title pb-1!">Jadwal Perwalian SIAKAD <span>| Dosen Wali</span></h5>
                        <p class="text-[12px] text-[#899bbd] m-0">{{ optional($user->advisor)->name }}</p>
                    </div>
                    @if(isset($advisingSchedules) && $advisingSchedules->count() > 1)
                        <span class="px-2.5 py-0.5 rounded text-[11px] font-bold badge-soft-success shrink-0">
                            {{ $advisingSchedules->count() }} Jadwal
                        </span>
                    @endif
                </div>

                @php
                    $hasSubmittedForm = $advisingProgress
                        && $advisingProgress->document_status !== 'draft'
                        && !empty($advisingProgress->study_plan_notes);
                    $filledScheduleId = $hasSubmittedForm ? $advisingProgress->advising_schedule_id : null;
                @endphp

                @forelse($advisingSchedules ?? collect() as $idx => $sched)
                    @php
                        $isFilledSession = $filledScheduleId && (int) $filledScheduleId === (int) $sched->id;
                    @endphp
                    <div class="p-4 rounded-[5px] {{ $isFilledSession ? 'bg-[#e0f8e9] border-2 border-[#198754]' : 'bg-[#e0f8e9]/70 border border-[#b8f0cd]' }} text-[13px] space-y-2.5">
                        <div class="flex items-start justify-between gap-2">
                            <div class="font-bold text-[#012970] text-[14px]">
                                @if(($advisingSchedules ?? collect())->count() > 1)
                                    <span class="inline-block px-2 py-0.5 mr-1 rounded text-[10px] font-bold bg-[#198754]/15 text-[#0f5132]">Sesi #{{ $idx + 1 }}</span>
                                @endif
                                {{ $sched->title }}
                            </div>
                            <div class="flex flex-wrap items-center justify-end gap-1 shrink-0">
                                @if($isFilledSession)
                                    <span class="px-2 py-0.5 rounded text-[10px] font-bold badge-soft-success">✓ Sudah Diisi</span>
                                @endif
                                <span class="px-2 py-0.5 rounded text-[10px] font-bold badge-soft-primary">{{ $sched->methodLabel() }}</span>
                            </div>
                        </div>
                        @if($isFilledSession)
                            <div class="px-2.5 py-1.5 rounded-[4px] bg-white/80 border border-[#b8f0cd] text-[11px] font-semibold text-[#0f5132]">
                                Anda sudah mengisi form perwalian untuk sesi ini (Metode: <span class="uppercase">{{ $advisingProgress->method }}</span>).
                            </div>
                        @endif
                        <div class="space-y-1.5 text-[#012970]">
                            <div class="flex items-center gap-2">
                                <x-icon name="calendar" class="w-4 h-4 text-[#2eca6a] shrink-0" />
                                <span><strong>Tanggal:</strong> {{ $sched->formattedDate() }}</span>
                            </div>
                            <div class="flex items-center gap-2">
                                <x-icon name="clock" class="w-4 h-4 text-[#2eca6a] shrink-0" />
                                <span><strong>Waktu:</strong> {{ $sched->time_range }}</span>
                            </div>
                            @if($sched->allowsOffline() && $sched->location_offline)
                                <div class="flex items-center gap-2">
                                    <x-icon name="building-office" class="w-4 h-4 text-[#2eca6a] shrink-0" />
                                    <span><strong>Tatap Muka:</strong> {{ $sched->location_offline }}</span>
                                </div>
                            @endif
                            @if($sched->allowsOnline() && $sched->link_online)
                                <div class="flex items-center gap-2">
                                    <x-icon name="video-camera" class="w-4 h-4 text-[#2eca6a] shrink-0" />
                                    <span><strong>Daring:</strong> <a href="{{ $sched->link_online }}" target="_blank" rel="noopener" class="underline font-bold text-[#198754]">Tautan Google Meet</a></span>
                                </div>
                            @endif
                        </div>
                        @if($sched->notes)
                            <div class="pt-2 border-t border-[#b8f0cd] text-[#444444] italic text-xs">
                                "Catatan Dosen: {{ $sched->notes }}"
                            </div>
                        @endif
                    </div>
                @empty
                    <div class="py-6 text-center text-[#899bbd] text-[13px]">
                        Jadwal perwalian belum diinputkan oleh Dosen Wali.
                    </div>
                @endforelse
            </div>
        </div>

        <!-- Right: Form Progress Bimbingan & Cetak Hard File -->
        <div class="lg:col-span-7 nice-card mb-0!">
            <div class="nice-card-body space-y-4">
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 border-b border-[#ebeef4] pb-2">
                    <h5 class="nice-card-title pb-1!">Form Bimbingan Akademik</h5>
                    <a href="{{ route('mahasiswa.dokumen_bimbingan') }}" target="_blank" rel="noopener" class="px-3.5 py-2 btn-nice-navy text-xs inline-flex items-center gap-1.5 shrink-0 my-2 sm:my-0">
                        <x-icon name="printer" class="w-4 h-4" />
                        <span>Cetak Form (PDF)</span>
                    </a>
                </div>

                <form onsubmit="submitFormBimbingan(event)" class="space-y-4">
                    @php
                        $activeScheds = $advisingSchedules ?? collect();
                        $selectedSchedule = $activeScheds->firstWhere('id', $advisingProgress->advising_schedule_id) ?? $activeScheds->first();
                        if ($selectedSchedule) {
                            $allowedMethods = [];
                            if ($selectedSchedule->allowsOffline()) {
                                $allowedMethods[] = 'offline';
                            }
                            if ($selectedSchedule->allowsOnline()) {
                                $allowedMethods[] = 'online';
                            }
                        } else {
                            $allowedMethods = $allowedAdvisingMethods ?? ['offline', 'online'];
                        }
                        $allowsOffline = in_array('offline', $allowedMethods, true);
                        $allowsOnline = in_array('online', $allowedMethods, true);
                        $currentMethod = $advisingProgress->method ?? ($allowsOffline ? 'offline' : 'online');
                        if (!in_array($currentMethod, $allowedMethods, true)) {
                            $currentMethod = $allowedMethods[0] ?? 'offline';
                        }
                        $offlineLocationHint = $selectedSchedule?->location_offline
                            ?? optional($activeScheds->first(fn ($s) => $s->allowsOffline() && $s->location_offline))->location_offline
                            ?? 'R. Dosen F-203';
                    @endphp

                    @if($activeScheds->isNotEmpty())
                        <div>
                            <div class="flex items-center justify-between gap-2 mb-1">
                                <label for="formScheduleId" class="block text-[13px] font-semibold text-[#012970]">Pilih Sesi Perwalian</label>
                                @if($filledScheduleId && $activeScheds->contains('id', $filledScheduleId))
                                    <span id="formFilledSessionBadge" class="px-2 py-0.5 rounded text-[11px] font-bold badge-soft-success">
                                        ✓ Sudah Diisi pada Sesi Terpilih
                                    </span>
                                @endif
                            </div>
                            <select id="formScheduleId" data-filled-schedule-id="{{ $filledScheduleId ?? '' }}" data-filled-method="{{ $hasSubmittedForm ? strtoupper($advisingProgress->method ?? '') : '' }}" onchange="syncStudentMethodOptions()" class="nice-select font-semibold">
                                @foreach($activeScheds as $idx => $schedOpt)
                                    @php
                                        $isOptFilled = $filledScheduleId && (int) $filledScheduleId === (int) $schedOpt->id;
                                    @endphp
                                    <option
                                        value="{{ $schedOpt->id }}"
                                        data-method="{{ $schedOpt->method }}"
                                        data-location="{{ $schedOpt->location_offline ?? 'R. Dosen F-203' }}"
                                        data-filled="{{ $isOptFilled ? '1' : '0' }}"
                                        {{ ($selectedSchedule && $selectedSchedule->id === $schedOpt->id) ? 'selected' : '' }}
                                    >
                                        {{ $activeScheds->count() > 1 ? 'Sesi #' . ($idx + 1) . ' — ' : '' }}{{ $schedOpt->formattedDate() }} ({{ $schedOpt->time_range }}) &middot; {{ $schedOpt->methodLabel() }}{{ $isOptFilled ? ' [Sudah Diisi]' : '' }}
                                    </option>
                                @endforeach
                            </select>
                            @if($hasSubmittedForm && $selectedSchedule && (int) $filledScheduleId === (int) $selectedSchedule->id)
                                <p id="formScheduleFilledHint" class="text-[11px] font-semibold text-[#0f5132] mt-1 mb-0">
                                    ✓ Anda sudah mengisi form perwalian pada sesi ini (Metode: {{ strtoupper($advisingProgress->method ?? 'offline') }}).
                                </p>
                            @elseif($hasSubmittedForm && $advisingProgress->advisingSchedule)
                                <p id="formScheduleFilledHint" class="text-[11px] font-semibold text-[#51678f] mt-1 mb-0">
                                    Form sebelumnya telah diisi pada sesi: {{ $advisingProgress->advisingSchedule->formattedDate() }} ({{ $advisingProgress->advisingSchedule->time_range }}).
                                </p>
                            @else
                                <p id="formScheduleFilledHint" class="text-[11px] text-[#51678f] mt-1 mb-0 hidden"></p>
                            @endif
                        </div>
                    @endif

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
                                @if($allowsOffline)
                                    <option value="offline" {{ $currentMethod === 'offline' ? 'selected' : '' }}>Tatap Muka (Offline di {{ $offlineLocationHint }})</option>
                                @endif
                                @if($allowsOnline)
                                    <option value="online" {{ $currentMethod === 'online' ? 'selected' : '' }}>Daring (Online via Google Meet)</option>
                                @endif
                            </select>
                            <p id="formMethodHint" class="text-[11px] text-[#51678f] mt-1 mb-0">
                                @if($allowsOffline && !$allowsOnline)
                                    Dosen Wali hanya membuka metode Tatap Muka (Offline).
                                @elseif($allowsOnline && !$allowsOffline)
                                    Dosen Wali hanya membuka metode Daring (Online).
                                @else
                                    Tersedia pilihan Tatap Muka (Offline) dan Daring (Online).
                                @endif
                            </p>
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

    </div>
    @endif

    @if($currentPage === 'kuota')
    <!-- 6. VIEW TAB: PERMINTAAN KUOTA SIAKAD -->
    <div id="view_kuota" class="main-view space-y-6">
        <div class="pagetitle no-print">
            <h1>Permintaan Kuota Kelas Penuh</h1>
            <nav aria-label="Breadcrumb">
                <ol class="nice-breadcrumb mb-0!">
                    <li><a href="{{ route('mahasiswa.beranda') }}">Beranda</a></li>
                    <li class="breadcrumb-sep">/</li>
                    <li class="active">Permintaan Kuota SIAKAD</li>
                </ol>
            </nav>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">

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
                                    [Paket Sem {{ $c->semester }}] {{ $c->name }} ({{ $c->code }}) | {{ $c->enrolled }}/{{ $c->quota }} Kursi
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
                                <span>{{ $qr->created_at->timezone('Asia/Jakarta')->locale('id')->translatedFormat('l, d F Y, H:i') }} WIB</span>
                            </div>
                        </div>
                    @empty
                        <div class="py-10 text-center text-[#899bbd] text-[13px]">Belum ada riwayat permintaan kuota ke SIAKAD.</div>
                    @endforelse
                </div>
            </div>
        </div>
        </div>

    </div>
    @endif

    @if($currentPage === 'cetak')
    <!-- 7. VIEW TAB: CETAK LEMBAR KRS RESMI -->
    <div id="view_cetak" class="main-view space-y-6">
        <div class="pagetitle no-print">
            <h1>Cetak Lembar KRS Resmi</h1>
            <nav aria-label="Breadcrumb">
                <ol class="nice-breadcrumb mb-0!">
                    <li><a href="{{ route('mahasiswa.beranda') }}">Beranda</a></li>
                    <li class="breadcrumb-sep">/</li>
                    <li class="active">Cetak Lembar KRS</li>
                </ol>
            </nav>
        </div>

        <div id="cetakStatusBanner" class="no-print rounded-[5px] p-4 sm:p-5 border flex flex-col lg:flex-row lg:items-center justify-between gap-4 {{ $krs->status === 'approved' ? 'bg-[#e0f8e9] border-[#b8f0cd] text-[#0f5132]' : 'bg-[#fff3cd] border-[#ffe69c] text-[#664d03]' }}">
            <div class="flex items-center gap-3">
                <div id="cetakStatusIconWrap" class="w-10 h-10 rounded-full {{ $krs->status === 'approved' ? 'bg-[#2eca6a] text-white' : 'bg-[#ff771d] text-white' }} flex items-center justify-center shrink-0">
                    <x-icon name="{{ $krs->status === 'approved' ? 'shield-check' : 'clock' }}" class="w-5 h-5" />
                </div>
                <div>
                    <div class="font-bold text-sm flex flex-wrap items-center gap-2">
                        <span id="cetakStatusHeading">{{ $krs->status === 'approved' ? 'Kartu Rencana Studi Telah Disahkan (ACC Resmi)' : 'Status KRS: Belum Disahkan Resmi oleh Dosen Wali' }}</span>
                        <span id="cetakStatusBadge" class="text-[11px] font-bold px-2 py-0.5 rounded {{ $krs->status === 'approved' ? 'bg-[#198754] text-white' : 'bg-[#ff771d] text-white' }}">
                            {{ $krs->status === 'approved' ? 'VALID' : 'DRAF' }}
                        </span>
                    </div>
                    <p id="cetakStatusDesc" class="text-xs opacity-90 mt-0.5 mb-0">
                        {{ $krs->status === 'approved' ? 'Dokumen ini memiliki stempel verifikasi digital sah Universitas Trunojoyo Madura.' : 'Anda dapat memeriksa dan mencetak draf KRS ini untuk keperluan konsultasi bimbingan akademik.' }}
                    </p>
                </div>
            </div>
            <div class="flex flex-wrap items-center gap-2.5 shrink-0">
                <div class="flex items-center gap-2 bg-white px-2.5 py-1.5 rounded-[4px] border border-[#cbd5e1]">
                    <label for="cetakSemesterSelect" class="text-xs font-bold text-[#012970] whitespace-nowrap">Pilih Semester:</label>
                    <select id="cetakSemesterSelect" onchange="renderSelectedSemesterCetak()" class="nice-select py-1! text-xs! font-bold text-[#012970] min-w-[190px]">
                        @foreach($semesterKrsMap as $semNum => $semInfo)
                            <option value="{{ $semNum }}" {{ $semNum === ($selectedSemester ?? 5) ? 'selected' : '' }}>
                                {{ $semInfo['label'] }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <button type="button" onclick="window.print()" class="px-4 py-2 btn-nice-primary text-xs inline-flex items-center gap-2 font-bold">
                    <x-icon name="printer" class="w-4 h-4" />
                    <span>Cetak Lembar KRS (PDF)</span>
                </button>
            </div>
        </div>

        <!-- Official UTM Printable Sheet (High-Contrast Print-Safe 3-Column Layout) -->
        <div class="nice-card p-8 sm:p-12 max-w-4xl mx-auto printable-sheet bg-white text-black">
            <div class="border-b-2 border-black pb-4 mb-6 text-center space-y-1">
                <div class="text-xs uppercase font-bold tracking-wider text-black">Kementerian Pendidikan Tinggi, Sains, dan Teknologi</div>
                <div class="text-xl font-bold tracking-tight text-black font-['Nunito',sans-serif]">UNIVERSITAS TRUNOJOYO MADURA</div>
                <div class="text-sm font-bold text-[#012970]">FAKULTAS TEKNIK | PROGRAM STUDI S1 TEKNIK INFORMATIKA</div>
                <div class="text-xs font-medium text-black">Jl. Raya Telang PO BOX 2 Kamal, Bangkalan 69162, Madura, Jawa Timur | Telp. (031) 3011146</div>
                <div class="pt-3">
                    <span class="inline-block px-5 py-1.5 rounded-[4px] bg-[#f1f5f9] border-2 border-[#012970] text-[#012970] font-extrabold text-xs uppercase tracking-widest">
                        KARTU RENCANA STUDI (KRS)
                    </span>
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-x-6 gap-y-2 text-xs mb-6 border-b border-black pb-4 text-black">
                <div class="space-y-1.5">
                    <div class="flex"><span class="w-36 text-black font-bold">Nama Mahasiswa</span><span class="font-bold text-black">: {{ $user->name }}</span></div>
                    <div class="flex"><span class="w-36 text-black font-bold">NIM</span><span class="font-mono font-bold text-black">: {{ $user->identifier }}</span></div>
                    <div class="flex"><span class="w-36 text-black font-bold">Program Studi</span><span class="font-semibold text-black">: S1 Teknik Informatika</span></div>
                    <div class="flex"><span class="w-36 text-black font-bold">Jalur KRS</span><span class="font-bold text-black" id="cetakMetaPath">: {{ strtoupper($krs->path ?? 'REGULER') }}</span></div>
                </div>
                <div class="space-y-1.5">
                    <div class="flex"><span class="w-36 text-black font-bold">Tahun Akademik</span><span class="font-bold text-black" id="cetakMetaYear">: 2026/2027 Ganjil</span></div>
                    <div class="flex"><span class="w-36 text-black font-bold">Semester / Kelas</span><span class="font-bold text-black" id="cetakMetaSemKelas">: Semester {{ $user->semester ?? 5 }} / {{ $user->kelas ?? 'IF 7B' }}</span></div>
                    <div class="flex"><span class="w-36 text-black font-bold">Dosen Pembimbing</span><span class="font-bold text-black">: {{ optional($user->advisor)->name }}</span></div>
                    <div class="flex"><span class="w-36 text-black font-bold">Status Pengesahan</span><span class="font-bold text-black" id="cetakMetaStatus">: {{ strtoupper($krs->status) }} ({{ $krs->status === 'approved' ? 'VALID & SAH (ACC)' : 'BELUM DI-ACC' }})</span></div>
                </div>
            </div>

            <table class="w-full text-xs text-left border-collapse border border-black mb-6 text-black">
                <thead>
                    <tr class="bg-[#e2e8f0] text-black border-b-2 border-black">
                        <th class="p-2.5 border border-black text-center w-10 font-extrabold text-black">No</th>
                        <th class="p-2.5 border border-black text-center w-24 font-extrabold text-black">Kode MK</th>
                        <th class="p-2.5 border border-black font-extrabold text-black">Nama Mata Kuliah</th>
                        <th class="p-2.5 border border-black text-center w-16 font-extrabold text-black">Kelas</th>
                        <th class="p-2.5 border border-black text-center w-14 font-extrabold text-black">SKS</th>
                        <th class="p-2.5 border border-black font-extrabold text-black">Dosen Pengampu</th>
                    </tr>
                </thead>
                <tbody id="cetakCoursesTbody" class="divide-y divide-black">
                    @forelse($krs->courses as $index => $c)
                        <tr>
                            <td class="p-2.5 border border-black text-center font-mono font-bold text-black">{{ $index + 1 }}</td>
                            <td class="p-2.5 border border-black text-center font-mono font-bold text-[#012970]">{{ $c->code }}</td>
                            <td class="p-2.5 border border-black font-bold text-black">{{ $c->name }}</td>
                            <td class="p-2.5 border border-black text-center font-bold text-black">{{ $c->kelas }}</td>
                            <td class="p-2.5 border border-black text-center font-mono font-bold text-black">{{ $c->sks }}</td>
                            <td class="p-2.5 border border-black font-medium text-black">{{ $c->lecturer }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="p-6 text-center text-black italic">Belum ada mata kuliah dalam KRS semester ini.</td></tr>
                    @endforelse
                </tbody>
                <tfoot>
                    <tr class="bg-[#f1f5f9] font-bold border-t-2 border-black text-black">
                        <td colspan="4" class="p-2.5 border border-black text-right text-xs font-extrabold">TOTAL SKS DIAMBIL:</td>
                        <td id="cetakTotalSksCell" class="p-2.5 border border-black text-center font-mono text-sm font-extrabold text-black">{{ $totalSks }} SKS</td>
                        <td class="p-2.5 border border-black text-black text-xs font-bold">Maksimal Hak Beban: {{ $user->max_sks }} SKS</td>
                    </tr>
                </tfoot>
            </table>

            <!-- 3-Column Official Signatures matching Tab Cetak -->
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-6 pt-6 text-xs text-center text-black">
                <div>
                    <div class="text-black font-medium">Bangkalan, {{ date('d F Y') }}</div>
                    <div class="font-bold text-black mt-1">Mahasiswa Pemohon,</div>
                    <div class="h-20 flex items-center justify-center">
                        <span class="italic font-medium text-black">[Tanda Tangan Digital]</span>
                    </div>
                    <div class="font-bold underline text-black text-sm">{{ $user->name }}</div>
                    <div class="text-xs font-mono font-semibold text-black mt-0.5">NIM. {{ $user->identifier }}</div>
                </div>

                <div>
                    <div class="text-black font-medium">Menyetujui,</div>
                    <div class="font-bold text-black mt-1">Dosen Pembimbing Akademik (Wali)</div>
                    <div id="cetakAdvisorStampBox" class="h-20 flex items-center justify-center">
                        @if($krs->status === 'approved')
                            <div class="border-2 border-[#15803d] text-[#14532d] bg-[#dcfce7] px-2.5 py-1.5 rounded text-[9px] font-extrabold uppercase -rotate-2">
                                TERVERIFIKASI &amp; DISAHKAN (ACC)<br>
                                UNIVERSITAS TRUNOJOYO MADURA<br>
                                {{ $krs->validated_at ? $krs->validated_at->timezone('Asia/Jakarta')->locale('id')->translatedFormat('l, d F Y, H:i') . ' WIB' : '-' }}
                            </div>
                        @else
                            <span class="text-black italic font-bold">[Belum Di-ACC Dosen Wali]</span>
                        @endif
                    </div>
                    <div class="font-bold underline text-black text-sm">{{ optional($user->advisor)->name }}</div>
                    <div class="text-xs font-mono font-semibold text-black mt-0.5">NIP. {{ optional($user->advisor)->identifier }}</div>
                </div>

                <div>
                    <div class="text-black font-medium">Mengetahui,</div>
                    <div class="font-bold text-black mt-1">Koordinator Program Studi S1 TI</div>
                    <div id="cetakKaprodiStampBox" class="h-20 flex items-center justify-center">
                        <div class="border-2 border-[#012970] text-[#012970] bg-[#eff6ff] px-2.5 py-1.5 rounded text-[9px] font-extrabold uppercase -rotate-2">
                            TERDAFTAR RESMI<br>
                            SIAKAD UTM TEKNIK INFORMATIKA<br>
                            <span id="cetakKaprodiYearStamp">2026/2027 GANJIL</span>
                        </div>
                    </div>
                    <div class="font-bold underline text-black text-sm">Fika Hastarita Rachman, S.T., M.Eng.</div>
                    <div class="text-xs font-mono font-semibold text-black mt-0.5">NIP. 197905142005012002</div>
                </div>
            </div>
        </div>

    </div>
    @endif
</section>

<script>
    const semesterKrsData = @json($semesterKrsMap);
    const studentBaseKelas = @json($user->kelas ?? 'IF 7B');

    function updateUrlParam(key, value, defaultValue = null) {
        const url = new URL(window.location.href);
        if (value === null || value === '' || (defaultValue !== null && String(value) === String(defaultValue))) {
            url.searchParams.delete(key);
        } else {
            url.searchParams.set(key, value);
        }
        window.history.replaceState({}, '', url.toString());
    }

    function renderSelectedSemesterCetak(syncUrl = true) {
        const select = document.getElementById('cetakSemesterSelect');
        if (!select) return;
        const sem = select.value;
        if (syncUrl) {
            updateUrlParam('semester', sem, '5');
        }
        const data = semesterKrsData[sem];
        if (!data) return;

        const isApproved = data.status === 'approved';
        const banner = document.getElementById('cetakStatusBanner');
        const heading = document.getElementById('cetakStatusHeading');
        const badge = document.getElementById('cetakStatusBadge');
        const desc = document.getElementById('cetakStatusDesc');
        const iconWrap = document.getElementById('cetakStatusIconWrap');

        if (isApproved) {
            banner.className = 'no-print rounded-[5px] p-4 sm:p-5 border flex flex-col lg:flex-row lg:items-center justify-between gap-4 bg-[#e0f8e9] border-[#b8f0cd] text-[#0f5132]';
            iconWrap.className = 'w-10 h-10 rounded-full bg-[#2eca6a] text-white flex items-center justify-center shrink-0';
            heading.textContent = `Kartu Rencana Studi Semester ${sem} Telah Disahkan (ACC Resmi)`;
            badge.className = 'text-[11px] font-bold px-2 py-0.5 rounded bg-[#198754] text-white';
            badge.textContent = 'VALID';
            desc.textContent = 'Dokumen ini memiliki stempel verifikasi digital sah Universitas Trunojoyo Madura.';
        } else {
            banner.className = 'no-print rounded-[5px] p-4 sm:p-5 border flex flex-col lg:flex-row lg:items-center justify-between gap-4 bg-[#fff3cd] border-[#ffe69c] text-[#664d03]';
            iconWrap.className = 'w-10 h-10 rounded-full bg-[#ff771d] text-white flex items-center justify-center shrink-0';
            heading.textContent = `Status KRS Semester ${sem}: Belum Disahkan Resmi oleh Dosen Wali`;
            badge.className = 'text-[11px] font-bold px-2 py-0.5 rounded bg-[#ff771d] text-white';
            badge.textContent = 'DRAF';
            desc.textContent = 'Anda dapat memeriksa dan mencetak draf KRS ini untuk keperluan konsultasi bimbingan akademik.';
        }

        document.getElementById('cetakMetaPath').textContent = ': ' + (data.path || 'REGULER');
        document.getElementById('cetakMetaYear').textContent = ': ' + (data.academic_year || '2026/2027 Ganjil');
        document.getElementById('cetakMetaSemKelas').textContent = `: Semester ${sem} / ${studentBaseKelas}`;
        document.getElementById('cetakMetaStatus').textContent = ': ' + String(data.status).toUpperCase() + (isApproved ? ' (VALID & SAH (ACC))' : ' (BELUM DI-ACC)');
        document.getElementById('cetakKaprodiYearStamp').textContent = (data.academic_year || '2026/2027 GANJIL').toUpperCase();

        const tbody = document.getElementById('cetakCoursesTbody');
        tbody.innerHTML = '';
        if (data.courses && data.courses.length > 0) {
            data.courses.forEach((c, idx) => {
                tbody.innerHTML += `
                    <tr>
                        <td class="p-2.5 border border-black text-center font-mono font-bold text-black">${idx + 1}</td>
                        <td class="p-2.5 border border-black text-center font-mono font-bold text-[#012970]">${c.code}</td>
                        <td class="p-2.5 border border-black font-bold text-black">${c.name}</td>
                        <td class="p-2.5 border border-black text-center font-bold text-black">${c.kelas}</td>
                        <td class="p-2.5 border border-black text-center font-mono font-bold text-black">${c.sks}</td>
                        <td class="p-2.5 border border-black font-medium text-black">${c.lecturer}</td>
                    </tr>
                `;
            });
        } else {
            tbody.innerHTML = '<tr><td colspan="6" class="p-6 text-center text-black italic">Belum ada mata kuliah dalam KRS semester ini.</td></tr>';
        }

        document.getElementById('cetakTotalSksCell').textContent = (data.total_sks || 0) + ' SKS';

        const stampBox = document.getElementById('cetakAdvisorStampBox');
        if (isApproved) {
            stampBox.innerHTML = `
                <div class="border-2 border-[#15803d] text-[#14532d] bg-[#dcfce7] px-2.5 py-1.5 rounded text-[9px] font-extrabold uppercase -rotate-2">
                    TERVERIFIKASI &amp; DISAHKAN (ACC)<br>
                    UNIVERSITAS TRUNOJOYO MADURA<br>
                    ${data.validated_at || ''} WIB
                </div>
            `;
        } else {
            stampBox.innerHTML = '<span class="text-[#b45309] italic font-bold">[Belum Di-ACC Dosen Wali]</span>';
        }
    }
</script>

<script>
    function toggleTimetableView(view, syncUrl = true) {
        const btnGrid = document.getElementById('btnViewGrid');
        const btnList = document.getElementById('btnViewList');
        const gridWrapper = document.getElementById('timetableGridWrapper');
        const listWrapper = document.getElementById('timetableListWrapper');
        if (!btnGrid || !btnList || !gridWrapper || !listWrapper) return;

        if (syncUrl) {
            updateUrlParam('tampilan', view, 'grid');
        }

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

    function selectCoursePackage(pkg, syncUrl = true) {
        const pkgInput = document.getElementById('activeCoursePackage');
        if (pkgInput) {
            pkgInput.value = String(pkg);
        }

        document.querySelectorAll('.course-package-link').forEach(btn => {
            const isSelected = btn.getAttribute('data-package-btn') === String(pkg);
            btn.className = 'course-package-link text-left text-[13px] underline transition cursor-pointer ' + (
                isSelected
                    ? 'text-[#012970] font-bold bg-[#dfe2fe]/60 px-2 py-0.5 rounded'
                    : 'text-[#4154f1] font-semibold hover:text-[#012970]'
            );
        });

        if (syncUrl) {
            updateUrlParam('paket', String(pkg), String(@json((string) ($user->semester ?? 5))));
        }

        filterCourses(false);
    }

    function filterCourses(syncUrl = true) {
        const selectEl = document.getElementById('courseCategoryFilter');
        const pkgInput = document.getElementById('activeCoursePackage');
        if (!selectEl) return;
        const val = selectEl.value;
        const activePkg = pkgInput ? pkgInput.value : 'all';
        if (syncUrl) {
            updateUrlParam('kategori', val, 'all');
        }
        const rows = document.querySelectorAll('.course-row');

        let visibleNo = 0;
        rows.forEach(r => {
            const isMandatory = r.getAttribute('data-mandatory') === '1';
            const isFull = r.getAttribute('data-full') === '1';
            const rowSem = r.getAttribute('data-semester');

            const matchesPackage = activePkg === 'all' || rowSem === String(activePkg);
            let matchesCategory = true;
            if (val === 'mandatory') matchesCategory = isMandatory;
            else if (val === 'elective') matchesCategory = !isMandatory;
            else if (val === 'available') matchesCategory = !isFull;
            else if (val === 'full') matchesCategory = isFull;

            const show = matchesPackage && matchesCategory;
            r.style.display = show ? '' : 'none';
            if (show) {
                visibleNo++;
                const noCell = r.querySelector('.student-course-no');
                if (noCell) noCell.textContent = visibleNo;
            }
        });
    }

    document.addEventListener('DOMContentLoaded', () => {
        const initialTimetable = @json($timetableView ?? 'grid');
        if (initialTimetable === 'list') {
            toggleTimetableView('list', false);
        }
        filterCourses(false);
        renderSelectedSemesterCetak(false);
    });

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
                    title: body.swapped_from ? 'Kelas Berhasil Diganti!' : 'Berhasil Ditambahkan!',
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
                        text: 'Kapasitas kelas sudah penuh. Silakan ajukan penambahan kuota melalui menu Permintaan Kuota di sidebar.',
                        confirmButtonColor: '#4154f1',
                        confirmButtonText: 'Kembali Ke Tampilan KRS'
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
            } else if (body.error_type === 'alternative_class_available' && Array.isArray(body.suggested_classes)) {
                const listHtml = body.suggested_classes.map(c => `
                    <div class="p-2.5 rounded-[4px] bg-[#e0f8e9] border border-[#b8f0cd] text-[#0f5132] text-xs text-left flex items-center justify-between gap-2">
                        <div>
                            <div class="font-bold">${c.name} (${c.code}) &mdash; Kelas ${c.kelas}</div>
                            <div>${c.schedule} &middot; ${c.room} &middot; Sisa <strong>${c.remaining} kursi</strong></div>
                        </div>
                        <button type="button" onclick="Swal.close(); addCourse('${c.id}')" class="px-2.5 py-1.5 rounded bg-[#198754] text-white font-bold text-[11px] shrink-0 hover:opacity-90">
                            Ambil Kelas
                        </button>
                    </div>
                `).join('');
                Swal.fire({
                    icon: 'info',
                    title: 'Kelas Lain Masih Tersedia!',
                    html: `<p class="text-xs mb-3 text-[#444444]">${body.message}</p><div class="space-y-2">${listHtml}</div>`,
                    confirmButtonColor: '#4154f1',
                    confirmButtonText: 'Tutup'
                });
            } else {
                Swal.fire('Gagal!', body.message, 'error');
            }
        })
        .catch(() => {
            Swal.fire('Kesalahan!', 'Terjadi gangguan jaringan.', 'error');
        });
    }

    function quickWaitingList(courseId, courseName) {
        Swal.fire({
            title: `Masuk Waiting List ${courseName}?`,
            text: 'Sistem akan memvalidasi Anda belum mengambil mata kuliah ini dan mencatat pengajuan ke antrean evaluasi Kaprodi.',
            icon: 'question',
            showCancelButton: true,
            confirmButtonColor: '#4154f1',
            cancelButtonColor: '#899bbd',
            confirmButtonText: 'Ya, Ajukan Waiting List',
            cancelButtonText: 'Batal'
        }).then((result) => {
            if (result.isConfirmed) {
                sendQuotaRequest(
                    courseId,
                    'Wajib Semester Ini (Prioritas Utama)',
                    `Pengajuan Waiting List langsung dari KRS Reguler karena kuota kelas ${courseName} sudah penuh.`
                );
            }
        });
    }

    function applyMbkmLowongan() {
        const presets = {
            msib: {
                program: 'Magang Bersertifikat Kampus Merdeka (MSIB Batch 7)',
                mitra: 'PT Telkom Indonesia (Persero) Tbk',
                role: 'Software Engineer Intern - Cloud Platform Division',
                duration: '1 Semester (20 SKS Konversi)'
            },
            bangkit: {
                program: 'Studi Independen Bersertifikat Bangkit Academy',
                mitra: 'Google, GoTo & Traveloka',
                role: 'Cloud Computing Cohort',
                duration: '1 Semester (20 SKS Konversi)'
            },
            pmm: {
                program: 'Pertukaran Mahasiswa Merdeka (PMM Batch 5)',
                mitra: 'Universitas Mitra Kampus Merdeka',
                role: 'Pertukaran Perkuliahan Lintas PTN',
                duration: '1 Semester (20 SKS Konversi)'
            },
            riset: {
                program: 'Proyek Riset & Pengabdian Desa Informatika',
                mitra: 'LPPM Universitas Trunojoyo Madura',
                role: 'Peneliti & Pengembang Sistem Informasi Desa',
                duration: '1 Semester (20 SKS Konversi)'
            }
        };
        const key = document.getElementById('mbkmLowonganPreset')?.value;
        const p = presets[key];
        if (!p) return;
        document.getElementById('mbkmProgramName').value = p.program;
        document.getElementById('mbkmMitra').value = p.mitra;
        document.getElementById('mbkmRole').value = p.role;
        document.getElementById('mbkmDuration').value = p.duration;
    }

    function getMbkmSelectedSks() {
        return Array.from(document.querySelectorAll('input[name="mbkmConvertCheck"]:checked'))
            .reduce((sum, el) => sum + parseInt(el.getAttribute('data-sks') || '0', 10), 0);
    }

    function updateMbkmSksUI() {
        const boxes = document.querySelectorAll('input[name="mbkmConvertCheck"]');
        if (boxes.length === 0) return;

        const totalSks = getMbkmSelectedSks();
        const textEl = document.getElementById('mbkmSelectedSksText');
        const badgeEl = document.getElementById('mbkmSksCounterBadge');
        if (textEl) textEl.textContent = totalSks;
        if (badgeEl) {
            badgeEl.className = 'text-xs font-mono font-bold px-2.5 py-0.5 rounded-[4px] ' + (
                totalSks === 0 ? 'badge-soft-warning' : (totalSks <= 20 ? 'badge-soft-success' : 'badge-soft-danger')
            );
        }

        boxes.forEach(box => {
            const sks = parseInt(box.getAttribute('data-sks') || '0', 10);
            const wouldExceed = !box.checked && (totalSks + sks > 20);
            box.disabled = wouldExceed;
            const row = box.closest('.mbkm-convert-row');
            if (row) {
                row.classList.toggle('opacity-50', wouldExceed);
                row.classList.toggle('cursor-not-allowed', wouldExceed);
            }
        });
    }

    function handleMbkmCheckboxChange(checkbox) {
        const totalSks = getMbkmSelectedSks();
        if (totalSks > 20) {
            checkbox.checked = false;
            Swal.fire('Batas 20 SKS Tercapai', 'Total maksimal mata kuliah konversi MBKM yang dapat diambil adalah 20 SKS.', 'warning');
        }
        updateMbkmSksUI();
    }

    document.addEventListener('DOMContentLoaded', updateMbkmSksUI);

    function submitMbkmForm(e) {
        e.preventDefault();
        const program_name = document.getElementById('mbkmProgramName').value;
        const mitra = document.getElementById('mbkmMitra').value;
        const role_position = document.getElementById('mbkmRole').value;
        const duration = document.getElementById('mbkmDuration').value;
        const converted_codes = Array.from(document.querySelectorAll('input[name="mbkmConvertCheck"]:checked')).map(el => el.value);
        const totalSks = getMbkmSelectedSks();

        if (converted_codes.length === 0) {
            Swal.fire('Pilih Mata Kuliah', 'Silakan pilih minimal 1 mata kuliah konversi MBKM.', 'warning');
            return;
        }
        if (totalSks > 20) {
            Swal.fire('Batas SKS Terlampaui', `Total konversi MBKM (${totalSks} SKS) melebihi maksimal 20 SKS.`, 'warning');
            return;
        }

        Swal.fire({
            title: 'Ajukan Program & Konversi MBKM?',
            text: 'Pengajuan lowongan & rencana konversi akan dikirim ke Dosen Wali untuk persetujuan sebelum divalidasi Kaprodi.',
            icon: 'question',
            showCancelButton: true,
            confirmButtonColor: '#4154f1',
            cancelButtonColor: '#899bbd',
            confirmButtonText: 'Ya, Ajukan Sekarang',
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
                    body: JSON.stringify({ program_name, mitra, role_position, duration, converted_codes })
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

    function syncStudentMethodOptions() {
        const schedSelect = document.getElementById('formScheduleId');
        const methodSelect = document.getElementById('formMethod');
        const hintEl = document.getElementById('formMethodHint');
        if (!schedSelect || !methodSelect) return;

        const selectedOpt = schedSelect.options[schedSelect.selectedIndex];
        if (!selectedOpt) return;

        const schedMethod = selectedOpt.getAttribute('data-method') || 'both';
        const locHint = selectedOpt.getAttribute('data-location') || 'R. Dosen F-203';
        const prevValue = methodSelect.value;

        methodSelect.innerHTML = '';
        if (schedMethod === 'offline' || schedMethod === 'both') {
            const opt = document.createElement('option');
            opt.value = 'offline';
            opt.textContent = `Tatap Muka (Offline di ${locHint})`;
            methodSelect.appendChild(opt);
        }
        if (schedMethod === 'online' || schedMethod === 'both') {
            const opt = document.createElement('option');
            opt.value = 'online';
            opt.textContent = 'Daring (Online via Google Meet)';
            methodSelect.appendChild(opt);
        }

        if (Array.from(methodSelect.options).some(o => o.value === prevValue)) {
            methodSelect.value = prevValue;
        }

        if (hintEl) {
            if (schedMethod === 'offline') {
                hintEl.textContent = 'Dosen Wali hanya membuka metode Tatap Muka (Offline) pada sesi ini.';
            } else if (schedMethod === 'online') {
                hintEl.textContent = 'Dosen Wali hanya membuka metode Daring (Online) pada sesi ini.';
            } else {
                hintEl.textContent = 'Tersedia pilihan Tatap Muka (Offline) dan Daring (Online).';
            }
        }

        const filledBadge = document.getElementById('formFilledSessionBadge');
        const filledHint = document.getElementById('formScheduleFilledHint');
        const isFilled = selectedOpt.getAttribute('data-filled') === '1';
        const filledMethod = schedSelect.getAttribute('data-filled-method') || '';
        if (filledBadge) {
            filledBadge.classList.toggle('hidden', !isFilled);
        }
        if (filledHint && schedSelect.getAttribute('data-filled-schedule-id')) {
            filledHint.classList.remove('hidden');
            if (isFilled) {
                filledHint.className = 'text-[11px] font-semibold text-[#0f5132] mt-1 mb-0';
                filledHint.textContent = `✓ Anda sudah mengisi form perwalian pada sesi ini (Metode: ${filledMethod}).`;
            } else {
                filledHint.className = 'text-[11px] font-semibold text-[#51678f] mt-1 mb-0';
                filledHint.textContent = 'Anda belum mengisi form untuk sesi ini. Mengirim form akan memindahkan pilihan ke sesi ini.';
            }
        }
    }

    function submitFormBimbingan(e) {
        e.preventDefault();
        const advising_schedule_id = document.getElementById('formScheduleId')?.value || null;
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
            body: JSON.stringify({ advising_schedule_id, sks_completed, method, study_plan_notes, obstacles_encountered })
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
</script>
@endsection
