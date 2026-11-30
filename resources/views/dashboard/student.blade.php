@extends('layouts.app', ['title' => 'Portal Mahasiswa | SIAKAD KRS UTM'])

@section('content')
<div class="space-y-6 animate-view">

    <!-- Compact Page Header (June Style) -->
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
        <div class="space-y-1">
            <span class="june-tag">
                <span class="w-4 h-4 rounded-md bg-[#6868F7] text-white inline-flex items-center justify-center">
                    <x-icon name="academic-cap" class="w-2.5 h-2.5" />
                </span>
                <span>Portal Mahasiswa · SIAKAD To-Be</span>
            </span>
            <h1 class="text-xl sm:text-2xl font-extrabold tracking-tight text-[#151531] dark:text-white">
                Selamat Datang, <span class="text-[#6868F7] dark:text-[#8686F9]">{{ $user->name }}</span>
            </h1>
            <p class="text-xs sm:text-sm text-[#5F5F5F] dark:text-[#A4A4FA] mt-0.5">
                NIM. <span class="font-mono font-semibold">{{ $user->identifier }}</span> | Kelas {{ $user->kelas ?? 'IF 7B' }} | Semester {{ $user->semester ?? 5 }} Gasal 2026/2027
            </p>
        </div>
        <div class="flex flex-wrap items-center gap-2.5">
            <button type="button" onclick="switchMainTab('krs')" class="min-h-[44px] btn-primary-june px-4 py-2.5 rounded-xl font-bold text-xs flex items-center gap-2">
                <x-icon name="book-open" class="w-4 h-4" />
                <span>Rencanakan KRS</span>
            </button>
            <button type="button" onclick="switchMainTab('cetak')" class="min-h-[44px] px-4 py-2.5 rounded-xl bg-white dark:bg-[#1D1D42] border border-[#EAECEF] dark:border-[#2A2A63] hover:bg-[#F7F7F8] hover:border-[#C3C3FC] dark:hover:bg-[#252552] text-[#151531] dark:text-white font-bold text-xs transition flex items-center gap-2">
                <x-icon name="printer" class="w-4 h-4 text-[#6868F7] dark:text-[#A4A4FA]" />
                <span>Cetak Lembar</span>
            </button>
        </div>
    </div>

    <!-- 1. TOP 3 SUMMARY CARDS (June Pure White & Airy Metric Cards) -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-4 sm:gap-5">

        <!-- Card 1: GPA / IPK Card -->
        <div class="surface-card rounded-2xl p-5 flex flex-col justify-between space-y-4">
            <div class="flex items-center justify-between">
                <div class="flex items-center gap-2.5 font-bold text-[#151531] dark:text-white text-sm">
                    <div class="w-8 h-8 rounded-lg bg-amber-50 dark:bg-amber-950/60 text-amber-600 dark:text-amber-400 flex items-center justify-center">
                        <x-icon name="chart-bar" class="w-4 h-4" />
                    </div>
                    <span>Indeks Prestasi (GPA)</span>
                </div>
                <x-icon name="chevron-right" class="w-4 h-4 text-[#ADB5BD]" />
            </div>

            <div>
                <div class="text-xs font-medium text-[#5F5F5F] dark:text-[#A4A4FA]">IPK Kumulatif Saat Ini</div>
                <div class="text-3xl font-extrabold text-[#151531] dark:text-white mt-0.5 tracking-tight font-mono tabular-nums">
                    {{ number_format($user->ipk, 2) }}
                </div>
            </div>

            <div class="pt-3 border-t border-[#EAECEF] dark:border-[#2A2A63] space-y-1.5 text-xs">
                <div class="flex items-center justify-between text-[#495057] dark:text-[#C3C3FC]">
                    <span>IP Semester Terakhir (IPS)</span>
                    <span class="font-bold font-mono text-[#151531] dark:text-white">{{ number_format($user->ips, 2) }}</span>
                </div>
                <div class="flex items-center justify-between text-[#495057] dark:text-[#C3C3FC]">
                    <span>Maksimal Hak Beban</span>
                    <span class="font-bold text-[#6868F7] dark:text-[#A4A4FA]">{{ $user->max_sks }} SKS</span>
                </div>
            </div>
        </div>

        <!-- Card 2: Status UKT & KRS Card -->
        <div class="surface-card rounded-2xl p-5 flex flex-col justify-between space-y-4">
            <div class="flex items-center justify-between">
                <div class="flex items-center gap-2.5 font-bold text-[#151531] dark:text-white text-sm">
                    <div class="w-8 h-8 rounded-lg bg-[#F0F0FE] dark:bg-[#252552] text-[#6868F7] dark:text-[#A4A4FA] flex items-center justify-center">
                        <x-icon name="credit-card" class="w-4 h-4" />
                    </div>
                    <span>Status UKT &amp; KRS</span>
                </div>
                <x-icon name="chevron-right" class="w-4 h-4 text-[#ADB5BD]" />
            </div>

            <div>
                <div class="text-xs font-medium text-[#5F5F5F] dark:text-[#A4A4FA]">Status Validasi Dosen Wali</div>
                <div class="mt-1.5">
                    @php
                        $status = $krs->status;
                        $statusBadge = [
                            'draft' => 'bg-[#F7F7F8] dark:bg-[#1D1D42] text-[#495057] dark:text-[#E1E1FD] border-[#EAECEF] dark:border-[#2A2A63]',
                            'submitted' => 'bg-amber-50 dark:bg-amber-950/70 text-amber-800 dark:text-amber-200 border-amber-200 dark:border-amber-700',
                            'approved' => 'bg-emerald-50 dark:bg-emerald-950/70 text-[#26A559] dark:text-emerald-300 border-emerald-200 dark:border-emerald-700',
                            'revision' => 'bg-rose-50 dark:bg-rose-950/70 text-[#DD595A] dark:text-rose-200 border-rose-200 dark:border-rose-700',
                        ];
                        $statusText = [
                            'draft' => 'Draf Belum Diajukan',
                            'submitted' => 'Menunggu Validasi ACC',
                            'approved' => 'Terverifikasi & ACC (Resmi)',
                            'revision' => 'Perlu Perbaikan / Revisi',
                        ];
                    @endphp
                    <span class="inline-flex items-center text-xs font-bold px-3 py-1 rounded-lg border {{ $statusBadge[$status] ?? 'bg-[#F7F7F8] text-[#151531]' }}">
                        {{ $statusText[$status] ?? ucfirst($status) }}
                    </span>
                </div>
            </div>

            <div class="pt-3 border-t border-[#EAECEF] dark:border-[#2A2A63] space-y-1.5 text-xs text-[#495057] dark:text-[#C3C3FC]">
                <div class="flex items-center justify-between">
                    <span>Status Pembayaran UKT</span>
                    <span class="font-bold text-[#26A559] dark:text-emerald-400 inline-flex items-center gap-1">
                        <x-icon name="check-circle" class="w-4 h-4" />
                        <span>Lunas</span>
                    </span>
                </div>
                <div class="flex items-center justify-between">
                    <span>Jalur Pengambilan</span>
                    <span class="font-bold uppercase text-[#6868F7] dark:text-[#A4A4FA] font-mono">{{ $krs->path ?? 'Reguler' }}</span>
                </div>
            </div>
        </div>

        <!-- Card 3: My Progress / SKS Progress Card -->
        <div class="surface-card rounded-2xl p-5 flex flex-col justify-between space-y-4">
            <div class="flex items-center justify-between">
                <div class="flex items-center gap-2.5 font-bold text-[#151531] dark:text-white text-sm">
                    <div class="w-8 h-8 rounded-lg bg-emerald-50 dark:bg-emerald-950/60 text-[#26A559] dark:text-emerald-400 flex items-center justify-center">
                        <x-icon name="academic-cap" class="w-4 h-4" />
                    </div>
                    <span>Progress Beban Studi</span>
                </div>
                <x-icon name="chevron-right" class="w-4 h-4 text-[#ADB5BD]" />
            </div>

            <div>
                <p class="text-xs text-[#5F5F5F] dark:text-[#A4A4FA] leading-relaxed">
                    Akumulasi SKS mata kuliah yang diambil pada KRS semester aktif.
                </p>
                @php
                    $percentSks = min(100, round(($totalSks / max(1, $user->max_sks)) * 100));
                @endphp
                <div class="mt-3 w-full june-progress-track h-2.5" role="progressbar" aria-valuenow="{{ $percentSks }}" aria-valuemin="0" aria-valuemax="100" aria-label="Persentase SKS terisi">
                    <div class="h-2.5 june-progress-fill" style="width: {{ $percentSks }}%"></div>
                </div>
            </div>

            <div class="pt-3 border-t border-[#EAECEF] dark:border-[#2A2A63] flex items-center justify-between text-xs">
                <span class="font-bold text-[#151531] dark:text-white font-mono" id="topSksDisplay">{{ $totalSks }} / {{ $user->max_sks }} SKS</span>
                <span class="font-bold text-[#6868F7] dark:text-[#A4A4FA] font-mono" id="topSksPercentDisplay">{{ $percentSks }}%</span>
            </div>
        </div>

    </div>

    <!-- Alert jika Masa KRS Belum Dibuka -->
    @if(!$isKrsOpen)
        <div role="alert" class="p-4 rounded-2xl bg-amber-50 dark:bg-amber-950/50 border border-amber-200 dark:border-amber-700 text-[#151531] dark:text-amber-100 text-xs flex items-start sm:items-center gap-3">
            <x-icon name="exclamation-triangle" class="w-5 h-5 text-amber-600 dark:text-amber-400 shrink-0 mt-0.5 sm:mt-0" />
            <div>
                <div class="font-bold">Perhatian: Masa Pengisian KRS Belum Dibuka oleh Kaprodi</div>
                <p class="mt-0.5 text-amber-900 dark:text-amber-200">Anda dapat melihat jadwal penawaran mata kuliah, namun penambahan mata kuliah ke draf KRS dikunci hingga Kaprodi membuka masa KRS.</p>
            </div>
        </div>
    @endif

    <!-- Alert Wejangan / Catatan Dosen Wali jika ada -->
    @if($krs->advisor_note)
        <div role="status" class="p-4 rounded-2xl border text-xs space-y-1 {{ $krs->status === 'approved' ? 'bg-emerald-50 dark:bg-emerald-950/50 border-emerald-200 dark:border-emerald-700 text-[#151531] dark:text-emerald-100' : 'bg-rose-50 dark:bg-rose-950/50 border-rose-200 dark:border-rose-700 text-[#151531] dark:text-rose-100' }}">
            <div class="font-bold flex items-center gap-1.5">
                <x-icon name="{{ $krs->status === 'approved' ? 'check-circle' : 'exclamation-circle' }}" class="w-4 h-4 {{ $krs->status === 'approved' ? 'text-[#26A559] dark:text-emerald-400' : 'text-[#DD595A] dark:text-rose-400' }}" />
                <span>{{ $krs->status === 'approved' ? 'Pengesahan & Wejangan Dosen Wali (ACC)' : 'Catatan Revisi dari Dosen Wali' }}</span>
            </div>
            <p class="italic text-[#495057] dark:text-[#E1E1FD]">"{{ $krs->advisor_note }}"</p>
            <div class="text-[11px] text-[#5F5F5F] dark:text-[#A4A4FA] font-mono pt-1">
                Dosen Pembimbing Akademik: {{ optional($user->advisor)->name }} | {{ optional($krs->validated_at)->format('d M Y, H:i') }} WIB
            </div>
        </div>
    @endif

    <!-- 2. VIEW TAB: DASHBOARD & JADWAL -->
    <div id="view_dashboard" class="main-view space-y-6">

        <div class="surface-card rounded-2xl p-5 sm:p-6 space-y-5">
            <!-- Schedule Header Controls -->
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 pb-4 border-b border-[#EAECEF] dark:border-[#2A2A63]">
                <div class="flex items-center gap-3">
                    <div class="w-9 h-9 rounded-xl bg-[#F0F0FE] dark:bg-[#252552] text-[#6868F7] dark:text-[#A4A4FA] flex items-center justify-center shrink-0">
                        <x-icon name="calendar" class="w-5 h-5" />
                    </div>
                    <div>
                        <h2 class="text-base font-extrabold text-[#151531] dark:text-white">Jadwal Kuliah Mingguan</h2>
                        <p class="text-xs text-[#5F5F5F] dark:text-[#A4A4FA]">Semester Gasal 2026/2027 | Kelas {{ $user->kelas ?? 'IF 7B' }}</p>
                    </div>
                </div>

                <div class="flex flex-wrap items-center gap-2">
                    <span class="text-xs font-bold text-[#495057] dark:text-[#C3C3FC] bg-[#F7F7F8] dark:bg-[#1D1D42] border border-[#EAECEF] dark:border-[#2A2A63] px-3 py-2 rounded-xl">2026 Gasal</span>
                    <button type="button" onclick="switchMainTab('krs')" class="min-h-[40px] px-4 py-2 rounded-xl btn-primary-june font-bold text-xs flex items-center gap-1.5">
                        <x-icon name="plus" class="w-4 h-4" />
                        <span>Rencanakan KRS</span>
                    </button>
                    <div class="bg-[#F7F7F8] dark:bg-[#1D1D42] border border-[#EAECEF] dark:border-[#2A2A63] p-1 rounded-xl flex items-center gap-1">
                        <button type="button" onclick="toggleTimetableView('grid')" id="btnViewGrid" class="min-w-[36px] min-h-[36px] flex items-center justify-center rounded-lg bg-white dark:bg-[#252552] shadow-xs text-[#5353C6] dark:text-white" title="Tampilan Kalender Mingguan" aria-label="Tampilan Kalender Mingguan">
                            <x-icon name="table-cells" class="w-4 h-4" />
                        </button>
                        <button type="button" onclick="toggleTimetableView('list')" id="btnViewList" class="min-w-[36px] min-h-[36px] flex items-center justify-center rounded-lg text-[#5F5F5F] dark:text-[#A4A4FA] hover:text-[#151531] dark:hover:text-white" title="Tampilan Tabel" aria-label="Tampilan Tabel">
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
                        'bg-[#F0F0FE] dark:bg-[#252552] border-[#E1E1FD] dark:border-[#3E3E94] text-[#151531] dark:text-[#F0F0FE]',
                        'bg-sky-50 dark:bg-sky-950/50 border-sky-200 dark:border-sky-800 text-[#151531] dark:text-sky-100',
                        'bg-emerald-50 dark:bg-emerald-950/50 border-emerald-200 dark:border-emerald-800 text-[#151531] dark:text-emerald-100',
                        'bg-amber-50 dark:bg-amber-950/50 border-amber-200 dark:border-amber-800 text-[#151531] dark:text-amber-100',
                    ];
                @endphp

                <!-- Desktop Reference Timetable Grid -->
                <div class="hidden md:block overflow-x-auto rounded-xl border border-[#EAECEF] dark:border-[#2A2A63]">
                    <table class="w-full table-fixed border-collapse text-xs">
                        <thead>
                            <tr class="bg-[#F7F7F8] dark:bg-[#13132E] border-b border-[#EAECEF] dark:border-[#2A2A63]">
                                <th class="w-32 py-3 px-3 text-left font-bold text-[#5F5F5F] dark:text-[#C3C3FC] border-r border-[#EAECEF] dark:border-[#2A2A63]">
                                    Slot Waktu
                                </th>
                                @foreach($days as $day)
                                    @php $isToday = ($day === $todayDay); @endphp
                                    <th class="py-2.5 px-2 text-center border-r last:border-r-0 border-[#EAECEF] dark:border-[#2A2A63]">
                                        <span class="inline-block px-3 py-1 rounded-lg font-bold {{ $isToday ? 'bg-[#F0F0FE] dark:bg-[#252552] text-[#5353C6] dark:text-[#C3C3FC] border border-[#E1E1FD] dark:border-[#3E3E94]' : 'text-[#151531] dark:text-[#E1E1FD]' }}">
                                            {{ $day }}
                                        </span>
                                    </th>
                                @endforeach
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-[#EAECEF] dark:divide-[#2A2A63]">
                            @foreach($timeSlots as $slotIdx => $slot)
                                <tr>
                                    <td class="py-4 px-3 align-top bg-[#F7F7F8]/70 dark:bg-[#13132E]/50 border-r border-[#EAECEF] dark:border-[#2A2A63]">
                                        <div class="font-bold text-[#151531] dark:text-white">{{ $slot['label'] }}</div>
                                        <div class="text-[11px] font-mono text-[#5F5F5F] dark:text-[#A4A4FA] mt-0.5">{{ $slot['display'] }}</div>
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
                                        <td class="p-2 align-top border-r last:border-r-0 border-[#EAECEF] dark:border-[#2A2A63] min-h-[88px]">
                                            <div class="space-y-2">
                                                @foreach($slotCourses as $dc)
                                                    @php
                                                        $palette = $blockColors[($slotIdx + $dayIdx) % count($blockColors)];
                                                    @endphp
                                                    <div class="p-2.5 rounded-xl border {{ $palette }} space-y-1">
                                                        <div class="font-bold text-xs leading-snug">{{ $dc->name }}</div>
                                                        <div class="text-[11px] opacity-85 truncate">{{ $dc->room }}</div>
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
                        <div class="rounded-xl border border-[#EAECEF] dark:border-[#2A2A63] p-3.5 space-y-2.5 bg-[#F7F7F8] dark:bg-[#13132E]">
                            <div class="flex items-center justify-between">
                                <span class="font-bold text-sm text-[#151531] dark:text-white">{{ $day }}</span>
                                <span class="px-2 py-0.5 rounded-md text-[11px] font-bold {{ $dayCourses->isNotEmpty() ? 'bg-[#F0F0FE] dark:bg-[#252552] text-[#5353C6] dark:text-[#C3C3FC]' : 'bg-[#EFF1F5] dark:bg-[#1D1D42] text-[#5F5F5F] dark:text-[#A4A4FA]' }}">
                                    {{ $dayCourses->count() }} Kelas
                                </span>
                            </div>
                            @forelse($dayCourses as $cIdx => $dc)
                                @php $palette = $blockColors[($dayIdx + $cIdx) % count($blockColors)]; @endphp
                                <div class="p-3 rounded-xl border {{ $palette }} space-y-1">
                                    <div class="flex items-center justify-between text-[11px] font-mono font-bold">
                                        <span>{{ $dc->time_start && $dc->time_end ? $dc->time_start . ' - ' . $dc->time_end : $dc->schedule }}</span>
                                        <span>{{ $dc->sks }} SKS</span>
                                    </div>
                                    <div class="font-bold text-xs">{{ $dc->name }}</div>
                                    <div class="text-[11px] opacity-85">{{ $dc->room }} | {{ $dc->kelas }}</div>
                                </div>
                            @empty
                                <div class="py-3 text-center text-xs text-[#868E96] dark:text-[#A4A4FA]">Tidak ada jadwal kuliah.</div>
                            @endforelse
                        </div>
                    @endforeach
                </div>
            </div>

            <!-- List View (Alternatif) -->
            <div id="timetableListWrapper" class="hidden overflow-x-auto">
                <table class="w-full text-left text-xs border-collapse">
                    <thead>
                        <tr class="bg-[#F7F7F8] dark:bg-[#13132E] border-b border-[#EAECEF] dark:border-[#2A2A63] text-[#151531] dark:text-[#C3C3FC] font-bold">
                            <th class="py-3 px-4">Mata Kuliah Diambil</th>
                            <th class="py-3 px-3">Kode MK</th>
                            <th class="py-3 px-3 text-center">SKS</th>
                            <th class="py-3 px-3">Kelas</th>
                            <th class="py-3 px-4">Jadwal &amp; Ruang</th>
                            <th class="py-3 px-4">Dosen Pengampu</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-[#EAECEF] dark:divide-[#2A2A63]">
                        @forelse($krs->courses as $c)
                            <tr class="hover:bg-[#F7F7F8] dark:hover:bg-[#1D1D42]/40 transition">
                                <td class="py-3.5 px-4 font-bold text-[#151531] dark:text-white">{{ $c->name }}</td>
                                <td class="py-3.5 px-3 font-mono text-xs text-[#6868F7] dark:text-[#A4A4FA] font-bold">{{ $c->code }}</td>
                                <td class="py-3.5 px-3 text-center font-bold text-[#151531] dark:text-white font-mono">{{ $c->sks }}</td>
                                <td class="py-3.5 px-3">
                                    <span class="inline-flex items-center justify-center px-2.5 py-1 rounded-lg font-bold text-xs bg-[#F0F0FE] dark:bg-[#252552] text-[#5353C6] dark:text-[#C3C3FC] border border-[#E1E1FD] dark:border-[#3E3E94]">{{ $c->kelas }}</span>
                                </td>
                                <td class="py-3.5 px-4 text-[#495057] dark:text-[#C3C3FC]">{{ $c->schedule }} <span class="text-[#868E96] dark:text-[#A4A4FA]">({{ $c->room }})</span></td>
                                <td class="py-3.5 px-4 text-[#151531] dark:text-[#E1E1FD]">{{ $c->lecturer }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="6" class="py-8 text-center text-[#5F5F5F] dark:text-[#A4A4FA]">Belum ada mata kuliah yang diambil. Klik "Rencanakan KRS" untuk mulai memilih mata kuliah.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

        </div>

    </div>

    <!-- 3. VIEW TAB: PENGISIAN KRS REGULER -->
    <div id="view_krs" class="main-view hidden grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">

        <!-- Left 8 Cols: Offerings Table -->
        <div class="lg:col-span-8 surface-card rounded-2xl overflow-hidden">
            <div class="p-5 border-b border-[#EAECEF] dark:border-[#2A2A63] flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                <div>
                    <h2 class="text-base font-extrabold text-[#151531] dark:text-white">Daftar Mata Kuliah Ditawarkan</h2>
                    <p class="text-xs text-[#5F5F5F] dark:text-[#A4A4FA] mt-0.5">Pemilihan Paket Semester Gasal 2026/2027 | S1 Teknik Informatika</p>
                </div>
                <div class="flex items-center gap-2">
                    <label for="courseCategoryFilter" class="sr-only">Filter Kategori Mata Kuliah</label>
                    <select id="courseCategoryFilter" onchange="filterCourses()" class="min-h-[40px] text-xs border border-[#DEE2E6] dark:border-[#2A2A63] rounded-xl px-3.5 py-2 bg-white dark:bg-[#13132E] font-semibold text-[#151531] dark:text-white">
                        <option value="all">Semua Mata Kuliah</option>
                        <option value="mandatory">Mata Kuliah Wajib</option>
                        <option value="elective">Mata Kuliah Pilihan</option>
                        <option value="available">Hanya Kuota Tersedia</option>
                        <option value="full">Kelas Penuh (Kuota Habis)</option>
                    </select>
                </div>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse text-xs">
                    <thead>
                        <tr class="bg-[#F7F7F8] dark:bg-[#13132E] border-b border-[#EAECEF] dark:border-[#2A2A63] text-[#151531] dark:text-[#C3C3FC] font-bold">
                            <th class="py-3 px-4">Kode &amp; Mata Kuliah</th>
                            <th class="py-3 px-2 text-center">SKS</th>
                            <th class="py-3 px-2">Kelas</th>
                            <th class="py-3 px-3">Jadwal &amp; Ruang</th>
                            <th class="py-3 px-3">Dosen Pengampu</th>
                            <th class="py-3 px-3 text-center">Kapasitas</th>
                            <th class="py-3 px-4 text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-[#EAECEF] dark:divide-[#2A2A63]">
                        @foreach($courses as $c)
                            @php
                                $isEnrolled = in_array($c->id, $selectedCourseIds);
                                $isFull = $c->enrolled >= $c->quota;
                            @endphp
                            <tr class="hover:bg-[#F7F7F8] dark:hover:bg-[#1D1D42]/40 transition course-row"
                                data-id="{{ $c->id }}"
                                data-mandatory="{{ $c->is_mandatory ? '1' : '0' }}"
                                data-full="{{ $isFull ? '1' : '0' }}"
                            >
                                <td class="py-3.5 px-4">
                                    <div class="font-bold text-[#151531] dark:text-white">{{ $c->name }}</div>
                                    <div class="flex flex-wrap items-center gap-1.5 mt-1">
                                        <span class="font-mono text-[11px] text-[#6868F7] dark:text-[#A4A4FA] font-bold">{{ $c->code }}</span>
                                        @if($c->is_mandatory)
                                            <span class="text-[10px] font-bold px-1.5 py-0.5 rounded bg-[#F0F0FE] dark:bg-[#252552] text-[#5353C6] dark:text-[#C3C3FC]">Wajib</span>
                                        @else
                                            <span class="text-[10px] font-bold px-1.5 py-0.5 rounded bg-[#E1E1FD] dark:bg-[#2A2A63] text-[#3E3E94] dark:text-[#C3C3FC]">Pilihan</span>
                                        @endif
                                        @if($c->prerequisite_course_code)
                                            <span class="text-[11px] text-[#5F5F5F] dark:text-[#A4A4FA]">Prasyarat: {{ $c->prerequisite_course_name }}</span>
                                        @endif
                                    </div>
                                </td>
                                <td class="py-3.5 px-2 text-center font-bold text-[#151531] dark:text-white font-mono">{{ $c->sks }}</td>
                                <td class="py-3.5 px-2">
                                    @if(str_contains($c->kelas, 'IF 7C'))
                                        <span class="inline-flex items-center justify-center px-2.5 py-1 rounded-lg font-bold text-xs bg-emerald-50 dark:bg-emerald-950 text-[#26A559] dark:text-emerald-300 border border-emerald-200 dark:border-emerald-700">
                                            {{ $c->kelas }}
                                        </span>
                                    @else
                                        <span class="inline-flex items-center justify-center px-2.5 py-1 rounded-lg font-bold text-xs bg-[#F0F0FE] dark:bg-[#252552] text-[#5353C6] dark:text-[#C3C3FC] border border-[#E1E1FD] dark:border-[#3E3E94]">
                                            {{ $c->kelas }}
                                        </span>
                                    @endif
                                </td>
                                <td class="py-3.5 px-3">
                                    <div class="text-[#151531] dark:text-[#E1E1FD] font-medium">{{ $c->schedule }}</div>
                                    <div class="text-[11px] text-[#5F5F5F] dark:text-[#A4A4FA]">{{ $c->room }}</div>
                                </td>
                                <td class="py-3.5 px-3 text-[#495057] dark:text-[#E1E1FD]">
                                    {{ $c->lecturer }}
                                </td>
                                <td class="py-3.5 px-3 text-center">
                                    <div class="font-mono font-bold {{ $isFull ? 'text-[#DD595A] dark:text-rose-400' : 'text-[#151531] dark:text-white' }}">
                                        {{ $c->enrolled }}/{{ $c->quota }}
                                    </div>
                                    <div class="w-16 june-progress-track h-1.5 mx-auto mt-1">
                                        <div class="h-1.5 rounded-full {{ $isFull ? 'bg-[#DD595A]' : 'june-progress-fill' }}" style="width: {{ min(100, round(($c->enrolled/$c->quota)*100)) }}%"></div>
                                    </div>
                                    @if($isFull)
                                        <span class="text-[10px] font-bold text-[#DD595A] dark:text-rose-400 uppercase block mt-0.5">Penuh</span>
                                    @endif
                                </td>
                                <td class="py-3.5 px-4 text-center">
                                    @if($isEnrolled)
                                        <button
                                            type="button"
                                            onclick="removeCourse('{{ $c->id }}', '{{ addslashes($c->name) }}')"
                                            class="min-h-[38px] px-3 py-1.5 rounded-xl border border-rose-200 dark:border-rose-700 text-[#DD595A] dark:text-rose-300 hover:bg-rose-50 dark:hover:bg-rose-950/50 font-bold transition inline-flex items-center justify-center gap-1"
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
                                                class="min-h-[38px] px-3 py-1.5 rounded-xl bg-amber-500 hover:bg-amber-600 text-[#151531] font-bold transition inline-flex items-center justify-center gap-1"
                                                title="Kuota penuh! Kirim permintaan kuota langsung ke SIAKAD"
                                            >
                                                <x-icon name="chat-bubble" class="w-3.5 h-3.5" />
                                                <span>Request</span>
                                            </button>
                                        @else
                                            <button
                                                type="button"
                                                onclick="addCourse('{{ $c->id }}', '{{ addslashes($c->name) }}')"
                                                class="min-h-[38px] px-3 py-1.5 rounded-xl btn-primary-june font-bold inline-flex items-center justify-center gap-1 disabled:opacity-50"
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

        <!-- Right 4 Cols: Selected Cart & Submission -->
        <div class="lg:col-span-4 space-y-5">
            <div class="surface-card-featured rounded-2xl p-5 space-y-4">
                <div class="flex items-center justify-between pb-3 border-b border-[#EAECEF] dark:border-[#2A2A63]">
                    <div>
                        <h3 class="font-extrabold text-sm text-[#151531] dark:text-white">Draf KRS Anda</h3>
                        <p class="text-xs text-[#5F5F5F] dark:text-[#A4A4FA]">Semester Gasal 2026/2027</p>
                    </div>
                    <span class="text-xs font-mono font-bold px-2.5 py-1 rounded-lg bg-[#F0F0FE] dark:bg-[#252552] text-[#5353C6] dark:text-[#C3C3FC] border border-[#E1E1FD] dark:border-[#3E3E94]" id="cartTotalSksBadge">
                        {{ $totalSks }} SKS
                    </span>
                </div>

                <div class="space-y-2.5 max-h-[360px] overflow-y-auto" id="selectedCoursesList">
                    @forelse($krs->courses as $c)
                        <div class="p-3 rounded-xl bg-[#F7F7F8] dark:bg-[#13132E] border border-[#EAECEF] dark:border-[#2A2A63] flex items-center justify-between gap-3 text-xs" id="cartItem_{{ $c->id }}">
                            <div class="min-w-0">
                                <div class="font-bold text-[#151531] dark:text-white truncate">{{ $c->name }}</div>
                                <div class="text-[11px] text-[#5F5F5F] dark:text-[#A4A4FA] flex items-center gap-2 mt-1">
                                    <span class="font-mono text-[#6868F7] dark:text-[#A4A4FA] font-bold">{{ $c->code }}</span>
                                    <span>|</span>
                                    <span class="font-semibold">{{ $c->sks }} SKS</span>
                                    <span>|</span>
                                    <span class="font-bold text-[#151531] dark:text-[#E1E1FD]">{{ $c->kelas }}</span>
                                </div>
                            </div>
                            @if(!in_array($krs->status, ['submitted', 'approved']))
                                <button type="button" onclick="removeCourse('{{ $c->id }}', '{{ addslashes($c->name) }}')" class="min-w-[36px] min-h-[36px] flex items-center justify-center text-[#868E96] hover:text-[#DD595A] rounded-lg" title="Hapus dari KRS" aria-label="Hapus {{ $c->name }} dari KRS">
                                    <x-icon name="x-circle" class="w-4 h-4" />
                                </button>
                            @endif
                        </div>
                    @empty
                        <div class="py-8 text-center text-[#5F5F5F] dark:text-[#A4A4FA] text-xs">
                            Belum ada mata kuliah yang dipilih ke dalam draf. Pilih mata kuliah di tabel sebelah kiri.
                        </div>
                    @endforelse
                </div>

                <div class="pt-3 border-t border-[#EAECEF] dark:border-[#2A2A63] space-y-2">
                    <div class="flex items-center justify-between text-xs">
                        <span class="text-[#5F5F5F] dark:text-[#A4A4FA]">Hak Beban Maksimal:</span>
                        <span class="font-bold text-[#151531] dark:text-white">{{ $user->max_sks }} SKS</span>
                    </div>
                    <div class="flex items-center justify-between text-xs">
                        <span class="text-[#5F5F5F] dark:text-[#A4A4FA]">Sisa Kuota SKS:</span>
                        <span class="font-bold text-[#6868F7] dark:text-[#A4A4FA]" id="remainingSksText">{{ max(0, $user->max_sks - $totalSks) }} SKS</span>
                    </div>
                </div>

                <div class="pt-2">
                    @if($krs->status === 'draft' || $krs->status === 'revision')
                        <button
                            type="button"
                            onclick="submitKrsToAdvisor()"
                            class="w-full min-h-[44px] py-2.5 px-4 rounded-xl btn-primary-june font-bold text-xs flex items-center justify-center gap-2 {{ $krs->courses->count() === 0 ? 'opacity-50 pointer-events-none' : '' }}"
                            id="btnSubmitKrs"
                        >
                            <x-icon name="paper-airplane" class="w-4 h-4" />
                            <span>Ajukan KRS ke Dosen Wali</span>
                        </button>
                    @elseif($krs->status === 'submitted')
                        <div class="space-y-2">
                            <div class="p-3 rounded-xl bg-amber-50 dark:bg-amber-950/50 border border-amber-200 dark:border-amber-700 text-[#151531] dark:text-amber-100 text-xs flex items-center gap-2">
                                <x-icon name="clock" class="w-4 h-4 text-amber-600 dark:text-amber-400 shrink-0" />
                                <span>KRS sedang ditinjau Dosen Wali. Silakan lengkapi berkas perwalian.</span>
                            </div>
                            <button
                                type="button"
                                onclick="cancelKrsSubmission()"
                                class="w-full min-h-[44px] py-2.5 px-4 rounded-xl border border-[#EAECEF] dark:border-[#2A2A63] text-[#151531] dark:text-[#E1E1FD] hover:bg-[#F7F7F8] dark:hover:bg-[#1D1D42] font-bold text-xs transition"
                            >
                                Tarik Kembali Pengajuan (Batal Kirim)
                            </button>
                        </div>
                    @elseif($krs->status === 'approved')
                        <div class="p-3 rounded-xl bg-emerald-50 dark:bg-emerald-950/50 border border-emerald-200 dark:border-emerald-700 text-[#151531] dark:text-emerald-100 text-xs flex items-center gap-2">
                            <x-icon name="check-circle" class="w-4 h-4 text-[#26A559] dark:text-emerald-400 shrink-0" />
                            <span>KRS telah disahkan resmi oleh Dosen Wali (ACC). Lembar KRS siap dicetak.</span>
                        </div>
                    @endif
                </div>
            </div>
        </div>

    </div>

    <!-- 4. VIEW TAB: JALUR MBKM -->
    <div id="view_mbkm" class="main-view hidden grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">

        <!-- Left: Formulir Pengajuan Program MBKM -->
        <div class="lg:col-span-5 surface-card rounded-2xl p-6 space-y-5">
            <div>
                <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-lg bg-[#F0F0FE] dark:bg-[#252552] text-[#5353C6] dark:text-[#C3C3FC] text-[11px] font-bold uppercase tracking-wider border border-[#E1E1FD] dark:border-[#3E3E94]">
                    <x-icon name="academic-cap" class="w-3.5 h-3.5" />
                    <span>Jalur Alternatif BPMN MBKM</span>
                </span>
                <h2 class="text-base font-extrabold text-[#151531] dark:text-white mt-2">Pengajuan Program MBKM &amp; Bukti Penerimaan</h2>
                <p class="text-xs text-[#5F5F5F] dark:text-[#A4A4FA] mt-0.5">Mahasiswa program MSIB, Pertukaran, atau Studi Independen mengajukan konversi 20 SKS ke Kaprodi.</p>
            </div>

            <form onsubmit="submitMbkmForm(event)" class="space-y-4">
                <div>
                    <label for="mbkmProgramName" class="block text-xs font-bold text-[#151531] dark:text-[#C3C3FC] mb-1">Nama Program MBKM</label>
                    <input
                        type="text"
                        id="mbkmProgramName"
                        required
                        value="{{ $mbkm->program_name ?? 'Magang Bersertifikat Kampus Merdeka (MSIB Batch 7)' }}"
                        placeholder="Contoh: Magang Bersertifikat MSIB Batch 7"
                        class="w-full min-h-[42px] px-3.5 py-2 rounded-xl border border-[#DEE2E6] dark:border-[#2A2A63] text-xs font-semibold bg-white dark:bg-[#13132E] text-[#151531] dark:text-white"
                    />
                </div>

                <div>
                    <label for="mbkmMitra" class="block text-xs font-bold text-[#151531] dark:text-[#C3C3FC] mb-1">Mitra Industri / Instansi Penyelenggara</label>
                    <input
                        type="text"
                        id="mbkmMitra"
                        required
                        value="{{ $mbkm->mitra ?? 'PT Telkom Indonesia (Persero) Tbk' }}"
                        placeholder="Contoh: PT Telkom Indonesia, PT GoTo, Bangkit Academy"
                        class="w-full min-h-[42px] px-3.5 py-2 rounded-xl border border-[#DEE2E6] dark:border-[#2A2A63] text-xs font-semibold bg-white dark:bg-[#13132E] text-[#151531] dark:text-white"
                    />
                </div>

                <div>
                    <label for="mbkmRole" class="block text-xs font-bold text-[#151531] dark:text-[#C3C3FC] mb-1">Posisi / Kompetensi yang Ditempuh</label>
                    <input
                        type="text"
                        id="mbkmRole"
                        value="{{ $mbkm->role_position ?? 'Software Engineer Intern - Cloud Platform Division' }}"
                        placeholder="Contoh: Cloud Architecture & DevOps Specialist"
                        class="w-full min-h-[42px] px-3.5 py-2 rounded-xl border border-[#DEE2E6] dark:border-[#2A2A63] text-xs font-semibold bg-white dark:bg-[#13132E] text-[#151531] dark:text-white"
                    />
                </div>

                <div>
                    <label for="mbkmDuration" class="block text-xs font-bold text-[#151531] dark:text-[#C3C3FC] mb-1">Durasi Program &amp; Beban Konversi</label>
                    <input
                        type="text"
                        id="mbkmDuration"
                        required
                        value="{{ $mbkm->duration ?? '1 Semester (20 SKS Konversi)' }}"
                        class="w-full min-h-[42px] px-3.5 py-2 rounded-xl border border-[#DEE2E6] dark:border-[#2A2A63] text-xs font-semibold bg-white dark:bg-[#13132E] text-[#151531] dark:text-white"
                    />
                </div>

                <div class="p-3.5 rounded-xl bg-[#F7F7F8] dark:bg-[#13132E] border border-[#EAECEF] dark:border-[#2A2A63] space-y-1">
                    <div class="text-xs font-bold text-[#151531] dark:text-[#C3C3FC]">Lampiran Surat Penerimaan (LoA / Acceptance Letter)</div>
                    <div class="flex items-center gap-2 text-xs text-[#6868F7] dark:text-[#A4A4FA] font-mono font-bold">
                        <x-icon name="document-text" class="w-4 h-4 shrink-0" />
                        <span>{{ $mbkm->acceptance_letter_path ?? 'SURAT-PENERIMAAN-MSIB-2026.pdf' }}</span>
                    </div>
                    <p class="text-[11px] text-[#5F5F5F] dark:text-[#A4A4FA]">Berkas digital tersimpan pada pangkalan data verifikasi Kaprodi.</p>
                </div>

                <div class="pt-1">
                    <button type="submit" class="w-full min-h-[44px] py-2.5 px-4 rounded-xl btn-primary-june font-bold text-xs flex items-center justify-center gap-2">
                        <x-icon name="paper-airplane" class="w-4 h-4" />
                        <span>{{ isset($mbkm) && $mbkm->status === 'rejected' ? 'Perbaiki & Kirim Ulang Pengajuan MBKM' : 'Unggah & Ajukan Program MBKM' }}</span>
                    </button>
                </div>
            </form>
        </div>

        <!-- Right: Status Konversi & Rincian 20 SKS -->
        <div class="lg:col-span-7 space-y-5">
            <div class="surface-card rounded-2xl p-6 space-y-4">
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 pb-3 border-b border-[#EAECEF] dark:border-[#2A2A63]">
                    <div>
                        <h3 class="font-extrabold text-sm text-[#151531] dark:text-white">Status Validasi &amp; Konversi Mata Kuliah oleh Kaprodi</h3>
                        <p class="text-xs text-[#5F5F5F] dark:text-[#A4A4FA]">BPMN Gateway: Kaprodi Memvalidasi Konversi Mata Kuliah MBKM</p>
                    </div>
                    @if(isset($mbkm))
                        <span class="text-xs font-bold px-3 py-1 rounded-lg border {{ $mbkm->status === 'approved' ? 'bg-emerald-50 dark:bg-emerald-950 text-[#26A559] dark:text-emerald-300 border-emerald-200 dark:border-emerald-700' : ($mbkm->status === 'rejected' ? 'bg-rose-50 dark:bg-rose-950 text-[#DD595A] dark:text-rose-200 border-rose-200 dark:border-rose-700' : 'bg-amber-50 dark:bg-amber-950 text-amber-800 dark:text-amber-200 border-amber-200 dark:border-amber-700') }}">
                            {{ $mbkm->status === 'approved' ? 'Disetujui (20 SKS Diinput)' : ($mbkm->status === 'rejected' ? 'Perlu Perbaikan' : 'Menunggu Validasi Kaprodi') }}
                        </span>
                    @else
                        <span class="text-xs font-bold px-3 py-1 rounded-lg bg-[#F7F7F8] dark:bg-[#1D1D42] text-[#5F5F5F] dark:text-[#C3C3FC] border border-[#EAECEF] dark:border-[#2A2A63]">Belum Ada Pengajuan</span>
                    @endif
                </div>

                @if(isset($mbkm) && $mbkm->status === 'rejected')
                    <div class="p-3.5 rounded-xl bg-rose-50 dark:bg-rose-950/50 border border-rose-200 dark:border-rose-700 text-[#151531] dark:text-rose-100 text-xs space-y-1">
                        <div class="font-bold flex items-center gap-1.5">
                            <x-icon name="exclamation-circle" class="w-4 h-4 text-[#DD595A] dark:text-rose-400" />
                            <span>Catatan Evaluasi Kaprodi (Perbaikan Diperlukan):</span>
                        </div>
                        <p>{{ $mbkm->rejection_note }}</p>
                    </div>
                @endif

                @if(isset($mbkm) && $mbkm->status === 'approved')
                    <div class="p-3.5 rounded-xl bg-emerald-50 dark:bg-emerald-950/50 border border-emerald-200 dark:border-emerald-700 text-[#151531] dark:text-emerald-100 text-xs space-y-1">
                        <div class="font-bold flex items-center gap-1.5">
                            <x-icon name="check-circle" class="w-4 h-4 text-[#26A559] dark:text-emerald-400" />
                            <span>Paket 20 SKS Telah Diinputkan Kaprodi ke KRS Anda</span>
                        </div>
                        <p>Mahasiswa dapat langsung mengikuti proses perwalian dengan Dosen Wali.</p>
                    </div>
                @endif

                <div class="space-y-2">
                    <div class="text-xs font-bold text-[#151531] dark:text-[#C3C3FC]">Daftar Mata Kuliah Ekivalensi / Konversi MBKM (20 SKS):</div>
                    <div class="divide-y divide-[#EAECEF] dark:divide-[#2A2A63] border border-[#EAECEF] dark:border-[#2A2A63] rounded-xl overflow-hidden text-xs">
                        <div class="p-3 bg-[#F7F7F8] dark:bg-[#13132E] flex items-center justify-between font-bold text-[#151531] dark:text-[#C3C3FC]">
                            <span>Mata Kuliah Konversi</span>
                            <span>Bobot</span>
                        </div>
                        <div class="p-3 flex items-center justify-between gap-3">
                            <div>
                                <div class="font-bold text-[#151531] dark:text-white">MBKM501 | Praktik Industri Telekomunikasi &amp; Awan</div>
                                <div class="text-[11px] text-[#5F5F5F] dark:text-[#A4A4FA]">Pembelajaran langsung di lingkungan profesional mitra</div>
                            </div>
                            <span class="font-mono font-bold text-[#5353C6] dark:text-[#C3C3FC] bg-[#F0F0FE] dark:bg-[#252552] px-2.5 py-1 rounded-lg shrink-0">4 SKS</span>
                        </div>
                        <div class="p-3 flex items-center justify-between gap-3">
                            <div>
                                <div class="font-bold text-[#151531] dark:text-white">MBKM502 | Proyek Rekayasa Perangkat Lunak Industri</div>
                                <div class="text-[11px] text-[#5F5F5F] dark:text-[#A4A4FA]">Pengembangan aplikasi skala enterprise</div>
                            </div>
                            <span class="font-mono font-bold text-[#5353C6] dark:text-[#C3C3FC] bg-[#F0F0FE] dark:bg-[#252552] px-2.5 py-1 rounded-lg shrink-0">6 SKS</span>
                        </div>
                        <div class="p-3 flex items-center justify-between gap-3">
                            <div>
                                <div class="font-bold text-[#151531] dark:text-white">MBKM503 | Analisis dan Arsitektur Sistem Terapan</div>
                                <div class="text-[11px] text-[#5F5F5F] dark:text-[#A4A4FA]">Desain sistem dan integrasi infrastruktur</div>
                            </div>
                            <span class="font-mono font-bold text-[#5353C6] dark:text-[#C3C3FC] bg-[#F0F0FE] dark:bg-[#252552] px-2.5 py-1 rounded-lg shrink-0">4 SKS</span>
                        </div>
                        <div class="p-3 flex items-center justify-between gap-3">
                            <div>
                                <div class="font-bold text-[#151531] dark:text-white">MBKM504 | Komunikasi Profesional &amp; Budaya Kerja TI</div>
                                <div class="text-[11px] text-[#5F5F5F] dark:text-[#A4A4FA]">Softskill kolaborasi lintas divisi dan kepemimpinan</div>
                            </div>
                            <span class="font-mono font-bold text-[#5353C6] dark:text-[#C3C3FC] bg-[#F0F0FE] dark:bg-[#252552] px-2.5 py-1 rounded-lg shrink-0">3 SKS</span>
                        </div>
                        <div class="p-3 flex items-center justify-between gap-3">
                            <div>
                                <div class="font-bold text-[#151531] dark:text-white">MBKM505 | Etika Profesi &amp; Tata Kelola Digital</div>
                                <div class="text-[11px] text-[#5F5F5F] dark:text-[#A4A4FA]">Kepatuhan regulasi dan etika perekayasa perangkat lunak</div>
                            </div>
                            <span class="font-mono font-bold text-[#5353C6] dark:text-[#C3C3FC] bg-[#F0F0FE] dark:bg-[#252552] px-2.5 py-1 rounded-lg shrink-0">3 SKS</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

    </div>

    <!-- 5. VIEW TAB: PERWALIAN & FORM BIMBINGAN -->
    <div id="view_perwalian" class="main-view hidden grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">

        <!-- Left: Jadwal Resmi Perwalian SIAKAD dari Dosen Wali -->
        <div class="lg:col-span-5 space-y-5">
            <div class="surface-card rounded-2xl p-6 space-y-4">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-xl bg-emerald-50 dark:bg-emerald-950/60 text-[#26A559] dark:text-emerald-300 flex items-center justify-center shrink-0">
                        <x-icon name="calendar" class="w-5 h-5" />
                    </div>
                    <div>
                        <h2 class="text-base font-extrabold text-[#151531] dark:text-white leading-tight">Jadwal Perwalian SIAKAD</h2>
                        <p class="text-xs text-[#5F5F5F] dark:text-[#A4A4FA]">Dosen Wali: {{ optional($user->advisor)->name }}</p>
                    </div>
                </div>

                @if($advisingSchedule)
                    <div class="p-4 rounded-xl bg-emerald-50 dark:bg-emerald-950/40 border border-emerald-200 dark:border-emerald-800 text-xs space-y-2.5">
                        <div class="font-extrabold text-[#151531] dark:text-emerald-100 text-sm">{{ $advisingSchedule->title }}</div>
                        <div class="space-y-1.5 text-[#151531] dark:text-emerald-200">
                            <div class="flex items-center gap-2">
                                <x-icon name="calendar" class="w-4 h-4 text-[#26A559] dark:text-emerald-400 shrink-0" />
                                <span><strong>Tanggal:</strong> {{ $advisingSchedule->schedule_date }}</span>
                            </div>
                            <div class="flex items-center gap-2">
                                <x-icon name="clock" class="w-4 h-4 text-[#26A559] dark:text-emerald-400 shrink-0" />
                                <span><strong>Waktu:</strong> {{ $advisingSchedule->time_range }}</span>
                            </div>
                            <div class="flex items-center gap-2">
                                <x-icon name="building-office" class="w-4 h-4 text-[#26A559] dark:text-emerald-400 shrink-0" />
                                <span><strong>Tatap Muka:</strong> {{ $advisingSchedule->location_offline }}</span>
                            </div>
                            <div class="flex items-center gap-2">
                                <x-icon name="video-camera" class="w-4 h-4 text-[#26A559] dark:text-emerald-400 shrink-0" />
                                <span><strong>Daring:</strong> <a href="{{ $advisingSchedule->link_online }}" target="_blank" rel="noopener" class="underline font-bold text-[#26A559] dark:text-emerald-300">Tautan Google Meet</a></span>
                            </div>
                        </div>
                        @if($advisingSchedule->notes)
                            <div class="pt-2 border-t border-emerald-200 dark:border-emerald-800 text-[#495057] dark:text-emerald-200 italic">
                                "Catatan Dosen: {{ $advisingSchedule->notes }}"
                            </div>
                        @endif
                    </div>
                @else
                    <div class="py-6 text-center text-[#5F5F5F] dark:text-[#A4A4FA] text-xs">
                        Jadwal perwalian belum diinputkan oleh Dosen Wali.
                    </div>
                @endif

                <div class="p-4 rounded-xl bg-[#F0F0FE] dark:bg-[#1D1D42] border border-[#E1E1FD] dark:border-[#3E3E94] text-xs space-y-1">
                    <div class="font-bold text-[#151531] dark:text-[#C3C3FC] flex items-center gap-1.5">
                        <x-icon name="check-badge" class="w-4 h-4 text-[#6868F7] dark:text-[#A4A4FA]" />
                        <span>Integrasi Sistem To-Be</span>
                    </div>
                    <p class="text-[#495057] dark:text-[#C3C3FC] leading-relaxed">
                        Jadwal perwalian diinput dosen langsung ke SIAKAD dan otomatis disiarkan ke portal Anda, menggantikan spreadsheet dan grup terpisah.
                    </p>
                </div>
            </div>
        </div>

        <!-- Right: Form Progress Bimbingan & Cetak Hard File -->
        <div class="lg:col-span-7 space-y-5">
            <div class="surface-card rounded-2xl p-6 space-y-5">
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 pb-3 border-b border-[#EAECEF] dark:border-[#2A2A63]">
                    <div>
                        <h2 class="text-base font-extrabold text-[#151531] dark:text-white">Form Progress Bimbingan Akademik</h2>
                        <p class="text-xs text-[#5F5F5F] dark:text-[#A4A4FA] mt-0.5">Diisi digital dan dicetak sebagai Hard File saat perwalian</p>
                    </div>
                    <a href="{{ route('student.print_form_bimbingan') }}" target="_blank" rel="noopener" class="min-h-[40px] px-3.5 py-2 rounded-xl btn-navy-june font-bold text-xs transition inline-flex items-center gap-1.5 shrink-0">
                        <x-icon name="printer" class="w-4 h-4" />
                        <span>Cetak Hard File (PDF)</span>
                    </a>
                </div>

                <form onsubmit="submitFormBimbingan(event)" class="space-y-4">
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label for="formSksCompleted" class="block text-xs font-bold text-[#151531] dark:text-[#C3C3FC] mb-1">Total SKS Telah Ditempuh</label>
                            <input
                                type="number"
                                id="formSksCompleted"
                                value="{{ $advisingProgress->sks_completed ?? 88 }}"
                                class="w-full min-h-[42px] px-3.5 py-2 rounded-xl border border-[#DEE2E6] dark:border-[#2A2A63] text-xs font-semibold bg-white dark:bg-[#13132E] text-[#151531] dark:text-white"
                            />
                        </div>
                        <div>
                            <label for="formMethod" class="block text-xs font-bold text-[#151531] dark:text-[#C3C3FC] mb-1">Rencana Metode Perwalian</label>
                            <select id="formMethod" class="w-full min-h-[42px] px-3.5 py-2 rounded-xl border border-[#DEE2E6] dark:border-[#2A2A63] text-xs font-semibold bg-white dark:bg-[#13132E] text-[#151531] dark:text-white">
                                <option value="offline" {{ ($advisingProgress->method ?? 'offline') === 'offline' ? 'selected' : '' }}>Tatap Muka (Offline di R. Dosen F-203)</option>
                                <option value="online" {{ ($advisingProgress->method ?? 'offline') === 'online' ? 'selected' : '' }}>Daring (Online via Google Meet)</option>
                            </select>
                        </div>
                    </div>

                    <div>
                        <label for="formStudyPlan" class="block text-xs font-bold text-[#151531] dark:text-[#C3C3FC] mb-1">Rencana Studi &amp; Minat Tugas Akhir</label>
                        <textarea
                            id="formStudyPlan"
                            rows="2"
                            required
                            placeholder="Tuliskan target beban SKS, fokus bidang keahlian, dan rencana tema tugas akhir..."
                            class="w-full px-3.5 py-2.5 rounded-xl border border-[#DEE2E6] dark:border-[#2A2A63] text-xs bg-white dark:bg-[#13132E] text-[#151531] dark:text-white"
                        >{{ $advisingProgress->study_plan_notes ?? 'Rencana mengambil 18 SKS semester 5 dan mulai menyusun topik tugas akhir bidang Artificial Intelligence & Enterprise System.' }}</textarea>
                    </div>

                    <div>
                        <label for="formObstacles" class="block text-xs font-bold text-[#151531] dark:text-[#C3C3FC] mb-1">Kendala Akademik / Catatan untuk Dosen Wali</label>
                        <textarea
                            id="formObstacles"
                            rows="2"
                            placeholder="Tuliskan kendala perkuliahan yang dihadapi semester lalu (jika ada)..."
                            class="w-full px-3.5 py-2.5 rounded-xl border border-[#DEE2E6] dark:border-[#2A2A63] text-xs bg-white dark:bg-[#13132E] text-[#151531] dark:text-white"
                        >{{ $advisingProgress->obstacles_encountered ?? 'Kendala ketersediaan kuota kelas pada mata kuliah wajib semester 5.' }}</textarea>
                    </div>

                    <div class="p-3.5 rounded-xl border flex flex-col sm:flex-row sm:items-center justify-between gap-3 {{ ($advisingProgress->document_status ?? '') === 'verified_archived' ? 'bg-emerald-50 dark:bg-emerald-950/40 border-emerald-200 dark:border-emerald-700 text-[#151531] dark:text-emerald-100' : (($advisingProgress->document_status ?? '') === 'incomplete' ? 'bg-rose-50 dark:bg-rose-950/40 border-rose-200 dark:border-rose-700 text-[#151531] dark:text-rose-100' : 'bg-[#F7F7F8] dark:bg-[#13132E] border-[#EAECEF] dark:border-[#2A2A63] text-[#151531] dark:text-[#F8F9FA]') }}">
                        <div>
                            <div class="text-[11px] font-bold text-[#5F5F5F] dark:text-[#A4A4FA]">Status Form Bimbingan:</div>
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
                        <button type="submit" class="min-h-[40px] px-4 py-2 rounded-xl btn-primary-june font-bold text-xs shrink-0">
                            Simpan Form
                        </button>
                    </div>

                    @if($advisingProgress && $advisingProgress->advisor_feedback)
                        <div class="p-3 rounded-xl bg-[#F0F0FE] dark:bg-[#1D1D42] border border-[#E1E1FD] dark:border-[#3E3E94] text-xs text-[#151531] dark:text-[#C3C3FC]">
                            <strong>Umpan Balik Dosen Wali:</strong> {{ $advisingProgress->advisor_feedback }}
                        </div>
                    @endif
                </form>
            </div>
        </div>

    </div>

    <!-- 6. VIEW TAB: PERMINTAAN KUOTA SIAKAD -->
    <div id="view_kuota" class="main-view hidden grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">

        <!-- Left: Form Permintaan Kuota SIAKAD -->
        <div class="lg:col-span-5 surface-card rounded-2xl p-6 space-y-4">
            <div>
                <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-lg bg-amber-50 dark:bg-amber-950 text-amber-800 dark:text-amber-200 text-[11px] font-bold uppercase tracking-wider border border-amber-200 dark:border-amber-800">
                    <x-icon name="chat-bubble" class="w-3.5 h-3.5" />
                    <span>Penanganan Kuota Otomatis</span>
                </span>
                <h2 class="text-base font-extrabold text-[#151531] dark:text-white mt-2">Permintaan Kuota Penuh ke SIAKAD</h2>
                <p class="text-xs text-[#5F5F5F] dark:text-[#A4A4FA] mt-0.5">Kirim permintaan langsung ke sistem. SIAKAD memvalidasi riwayat studi Anda dan meneruskan antrean ke Kaprodi.</p>
            </div>

            <form onsubmit="submitDirectQuotaRequest(event)" class="space-y-4">
                <div>
                    <label for="reqCourseId" class="block text-xs font-bold text-[#151531] dark:text-[#C3C3FC] mb-1">Pilih Mata Kuliah yang Kuotanya Penuh</label>
                    <select id="reqCourseId" required class="w-full min-h-[42px] px-3.5 py-2 rounded-xl border border-[#DEE2E6] dark:border-[#2A2A63] text-xs font-semibold bg-white dark:bg-[#13132E] text-[#151531] dark:text-white">
                        @foreach($courses as $c)
                            <option value="{{ $c->id }}" {{ $c->id === 'MK02' ? 'selected' : '' }}>
                                {{ $c->name }} ({{ $c->code }}) | {{ $c->enrolled }}/{{ $c->quota }} Kursi
                            </option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label for="reqUrgency" class="block text-xs font-bold text-[#151531] dark:text-[#C3C3FC] mb-1">Tingkat Urgensi Pengambilan</label>
                    <select id="reqUrgency" required class="w-full min-h-[42px] px-3.5 py-2 rounded-xl border border-[#DEE2E6] dark:border-[#2A2A63] text-xs font-semibold bg-white dark:bg-[#13132E] text-[#151531] dark:text-white">
                        <option value="Wajib Semester Ini (Prioritas Utama)">Wajib Semester Ini (Prioritas Utama)</option>
                        <option value="Mata Kuliah Prasyarat Tugas Akhir">Mata Kuliah Prasyarat Tugas Akhir</option>
                        <option value="Mengulang Mata Kuliah Semester Lalu">Mengulang Mata Kuliah Semester Lalu</option>
                    </select>
                </div>

                <div>
                    <label for="reqNotes" class="block text-xs font-bold text-[#151531] dark:text-[#C3C3FC] mb-1">Alasan / Catatan Kebutuhan</label>
                    <textarea
                        id="reqNotes"
                        rows="3"
                        required
                        placeholder="Jelaskan kebutuhan mata kuliah wajib ini..."
                        class="w-full px-3.5 py-2.5 rounded-xl border border-[#DEE2E6] dark:border-[#2A2A63] text-xs bg-white dark:bg-[#13132E] text-[#151531] dark:text-white"
                    >Kuota kelas IF 7B penuh 40/40. Membutuhkan penambahan kapasitas kelas untuk semester 5.</textarea>
                </div>

                <div class="pt-1">
                    <button type="submit" class="w-full min-h-[44px] py-2.5 px-4 rounded-xl bg-amber-500 hover:bg-amber-600 text-[#151531] font-bold text-xs transition flex items-center justify-center gap-2">
                        <x-icon name="paper-airplane" class="w-4 h-4" />
                        <span>Kirim Permintaan Kuota ke SIAKAD</span>
                    </button>
                </div>
            </form>
        </div>

        <!-- Right: Riwayat Permintaan Kuota -->
        <div class="lg:col-span-7 surface-card rounded-2xl p-6 space-y-4">
            <div class="flex items-center justify-between pb-3 border-b border-[#EAECEF] dark:border-[#2A2A63]">
                <div>
                    <h3 class="text-base font-extrabold text-[#151531] dark:text-white">Riwayat Permintaan Kuota SIAKAD</h3>
                    <p class="text-xs text-[#5F5F5F] dark:text-[#A4A4FA] mt-0.5">Validasi sistem otomatis &amp; keputusan penambahan kuota Kaprodi</p>
                </div>
                <span class="text-xs font-bold px-3 py-1 rounded-lg bg-[#F0F0FE] dark:bg-[#252552] text-[#5353C6] dark:text-[#C3C3FC] border border-[#E1E1FD] dark:border-[#3E3E94]">
                    {{ $quotaRequests->count() }} Permintaan
                </span>
            </div>

            <div class="space-y-3">
                @forelse($quotaRequests as $qr)
                    <div class="p-4 rounded-xl bg-[#F7F7F8] dark:bg-[#13132E] border border-[#EAECEF] dark:border-[#2A2A63] space-y-2 text-xs">
                        <div class="flex flex-wrap items-start justify-between gap-2">
                            <div>
                                <span class="font-mono text-[11px] font-bold px-2 py-0.5 rounded bg-[#E1E1FD] dark:bg-[#252552] text-[#5353C6] dark:text-[#C3C3FC]">{{ $qr->request_number }}</span>
                                <h4 class="font-bold text-[#151531] dark:text-white mt-1">{{ $qr->course->name }} (<span class="font-mono text-[#6868F7] dark:text-[#A4A4FA]">{{ $qr->course->code }}</span>)</h4>
                            </div>
                            @php
                                $decisionBadge = [
                                    'pending' => 'bg-amber-50 dark:bg-amber-950 text-amber-800 dark:text-amber-200 border-amber-200 dark:border-amber-700',
                                    'approved_quota' => 'bg-emerald-50 dark:bg-emerald-950 text-[#26A559] dark:text-emerald-300 border-emerald-200 dark:border-emerald-700',
                                    'approved_parallel' => 'bg-emerald-50 dark:bg-emerald-950 text-[#26A559] dark:text-emerald-300 border-emerald-200 dark:border-emerald-700',
                                    'rejected' => 'bg-rose-50 dark:bg-rose-950 text-[#DD595A] dark:text-rose-200 border-rose-200 dark:border-rose-700',
                                ];
                                $decisionLabel = [
                                    'pending' => 'Menunggu Evaluasi Kaprodi',
                                    'approved_quota' => 'Disetujui: Kuota Ditambah',
                                    'approved_parallel' => 'Disetujui: Kelas Paralel Baru',
                                    'rejected' => 'Ditolak',
                                ];
                            @endphp
                            <span class="text-[11px] font-bold px-2.5 py-0.5 rounded-lg border {{ $decisionBadge[$qr->kaprodi_decision] ?? 'bg-[#F7F7F8] text-[#151531]' }}">
                                {{ $decisionLabel[$qr->kaprodi_decision] ?? $qr->kaprodi_decision }}
                            </span>
                        </div>

                        @if($qr->system_validation_passed)
                            <div class="p-2.5 rounded-lg bg-[#F0F0FE] dark:bg-[#1D1D42] border border-[#E1E1FD] dark:border-[#3E3E94] text-[#151531] dark:text-[#C3C3FC] text-xs flex items-center gap-1.5">
                                <x-icon name="check-badge" class="w-4 h-4 text-[#6868F7] dark:text-[#A4A4FA] shrink-0" />
                                <span>{{ $qr->system_validation_note ?? 'Lolos Validasi Otomatis Sistem SIAKAD' }}</span>
                            </div>
                        @endif

                        <p class="text-[#495057] dark:text-[#C3C3FC] italic">"{{ $qr->notes }}"</p>

                        @if($qr->kaprodi_response_note)
                            <div class="p-2.5 rounded-lg bg-emerald-50 dark:bg-emerald-950/40 border border-emerald-200 dark:border-emerald-800 text-[#151531] dark:text-emerald-200 text-xs">
                                <strong>Keputusan Kaprodi:</strong> {{ $qr->kaprodi_response_note }}
                            </div>
                        @endif

                        <div class="text-[11px] text-[#5F5F5F] dark:text-[#A4A4FA] font-mono flex items-center justify-between pt-2 border-t border-[#EAECEF] dark:border-[#2A2A63]">
                            <span>Antrean Peminat: {{ $qr->system_peminat_count }} Mhs</span>
                            <span>{{ $qr->created_at->format('d M Y, H:i') }} WIB</span>
                        </div>
                    </div>
                @empty
                    <div class="py-10 text-center text-[#5F5F5F] dark:text-[#A4A4FA] text-xs">Belum ada riwayat permintaan kuota ke SIAKAD.</div>
                @endforelse
            </div>
        </div>

    </div>

    <!-- 7. VIEW TAB: CETAK LEMBAR KRS RESMI -->
    <div id="view_cetak" class="main-view hidden space-y-6">

        <div class="no-print rounded-2xl p-4 sm:p-5 border flex flex-col sm:flex-row sm:items-center justify-between gap-4 {{ $krs->status === 'approved' ? 'bg-emerald-50 dark:bg-emerald-950/40 border-emerald-200 dark:border-emerald-700 text-[#151531] dark:text-emerald-100' : 'bg-amber-50 dark:bg-amber-950/40 border-amber-200 dark:border-amber-700 text-[#151531] dark:text-amber-100' }}">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 rounded-xl {{ $krs->status === 'approved' ? 'bg-emerald-100 dark:bg-emerald-900 text-[#26A559] dark:text-emerald-300' : 'bg-amber-100 dark:bg-amber-900 text-amber-700 dark:text-amber-300' }} flex items-center justify-center shrink-0">
                    <x-icon name="{{ $krs->status === 'approved' ? 'shield-check' : 'clock' }}" class="w-5 h-5" />
                </div>
                <div>
                    <div class="font-extrabold text-sm flex flex-wrap items-center gap-2">
                        <span>{{ $krs->status === 'approved' ? 'Kartu Rencana Studi Telah Disahkan (ACC Resmi)' : 'Status KRS: Belum Disahkan Resmi oleh Dosen Wali' }}</span>
                        <span class="text-[11px] font-bold px-2 py-0.5 rounded-md {{ $krs->status === 'approved' ? 'bg-emerald-200/70 dark:bg-emerald-900 text-emerald-900 dark:text-emerald-200' : 'bg-amber-200/70 dark:bg-amber-900 text-amber-900 dark:text-amber-200' }}">
                            {{ $krs->status === 'approved' ? 'VALID' : 'DRAF' }}
                        </span>
                    </div>
                    <p class="text-xs opacity-90 mt-0.5">
                        {{ $krs->status === 'approved' ? 'Dokumen ini memiliki stempel verifikasi digital sah Universitas Trunojoyo Madura.' : 'Anda dapat mencetak draf KRS ini untuk keperluan konsultasi bimbingan akademik.' }}
                    </p>
                </div>
            </div>
            <div class="flex items-center gap-2 shrink-0">
                <a href="{{ route('student.print_krs') }}" target="_blank" rel="noopener" class="min-h-[42px] px-4 py-2 rounded-xl bg-white dark:bg-[#1D1D42] border border-[#EAECEF] dark:border-[#2A2A63] text-xs font-bold text-[#151531] dark:text-white hover:bg-[#F7F7F8] dark:hover:bg-[#252552] transition inline-flex items-center gap-2">
                    <x-icon name="arrow-top-right-on-square" class="w-4 h-4" />
                    <span>Buka Tab Cetak</span>
                </a>
                <button type="button" onclick="window.print()" class="min-h-[42px] px-4 py-2 rounded-xl btn-primary-june font-bold text-xs inline-flex items-center gap-2">
                    <x-icon name="printer" class="w-4 h-4" />
                    <span>Cetak Lembar KRS (PDF)</span>
                </button>
            </div>
        </div>

        <!-- Official UTM Printable Sheet -->
        <div class="surface-card rounded-2xl shadow-sm p-8 sm:p-12 max-w-4xl mx-auto printable-sheet">
            <div class="border-b-2 border-[#151531] dark:border-[#3E3E94] pb-4 mb-6 text-center space-y-1">
                <div class="text-xs uppercase font-bold tracking-wider text-[#5F5F5F] dark:text-[#A4A4FA]">Kementerian Pendidikan Tinggi, Sains, dan Teknologi</div>
                <div class="text-xl font-black tracking-tight text-[#151531] dark:text-white">UNIVERSITAS TRUNOJOYO MADURA</div>
                <div class="text-sm font-extrabold text-[#5353C6] dark:text-[#A4A4FA]">FAKULTAS TEKNIK | PROGRAM STUDI S1 TEKNIK INFORMATIKA</div>
                <div class="text-xs text-[#5F5F5F] dark:text-[#A4A4FA]">Jl. Raya Telang PO BOX 2 Kamal, Bangkalan 69162, Madura, Jawa Timur | Telp. (031) 3011146</div>
                <div class="pt-3">
                    <span class="inline-block px-5 py-1.5 rounded-lg bg-[#151531] dark:bg-[#252552] text-white font-black text-xs uppercase tracking-widest border border-[#2A2A63]">
                        KARTU RENCANA STUDI (KRS)
                    </span>
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-x-6 gap-y-2 text-xs mb-6 border-b border-[#EAECEF] dark:border-[#2A2A63] pb-4">
                <div class="space-y-1.5">
                    <div class="flex"><span class="w-36 text-[#5F5F5F] dark:text-[#A4A4FA] font-bold">Nama Mahasiswa</span><span class="font-bold text-[#151531] dark:text-white">: {{ $user->name }}</span></div>
                    <div class="flex"><span class="w-36 text-[#5F5F5F] dark:text-[#A4A4FA] font-bold">Nomor Induk (NIM)</span><span class="font-mono font-bold text-[#151531] dark:text-white">: {{ $user->identifier }}</span></div>
                    <div class="flex"><span class="w-36 text-[#5F5F5F] dark:text-[#A4A4FA] font-bold">Program Studi</span><span class="font-medium text-[#151531] dark:text-white">: S1 Teknik Informatika</span></div>
                </div>
                <div class="space-y-1.5">
                    <div class="flex"><span class="w-36 text-[#5F5F5F] dark:text-[#A4A4FA] font-bold">Semester / Tahun</span><span class="font-medium text-[#151531] dark:text-white">: Semester Gasal 2026/2027</span></div>
                    <div class="flex"><span class="w-36 text-[#5F5F5F] dark:text-[#A4A4FA] font-bold">Dosen Pembimbing</span><span class="font-bold text-[#151531] dark:text-white">: {{ optional($user->advisor)->name }}</span></div>
                    <div class="flex"><span class="w-36 text-[#5F5F5F] dark:text-[#A4A4FA] font-bold">Status Pembayaran</span><span class="text-[#26A559] dark:text-emerald-400 font-extrabold">: UKT Lunas (Terverifikasi)</span></div>
                </div>
            </div>

            <table class="w-full text-xs text-left border-collapse border border-[#DEE2E6] dark:border-[#2A2A63] mb-6">
                <thead>
                    <tr class="bg-[#151531] dark:bg-[#13132E] text-white">
                        <th class="p-2.5 border border-[#2A2A63] text-center w-10 font-bold">No</th>
                        <th class="p-2.5 border border-[#2A2A63] text-center w-24 font-bold">Kode MK</th>
                        <th class="p-2.5 border border-[#2A2A63] font-bold">Nama Mata Kuliah</th>
                        <th class="p-2.5 border border-[#2A2A63] text-center w-14 font-bold">SKS</th>
                        <th class="p-2.5 border border-[#2A2A63] text-center w-20 font-bold">Kelas</th>
                        <th class="p-2.5 border border-[#2A2A63] font-bold">Jadwal &amp; Ruang</th>
                        <th class="p-2.5 border border-[#2A2A63] font-bold">Dosen Pengampu</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#EAECEF] dark:divide-[#2A2A63]">
                    @forelse($krs->courses as $index => $c)
                        <tr class="hover:bg-[#F7F7F8] dark:hover:bg-[#1D1D42]/40">
                            <td class="p-2.5 border border-[#DEE2E6] dark:border-[#2A2A63] text-center font-mono font-bold">{{ $index + 1 }}</td>
                            <td class="p-2.5 border border-[#DEE2E6] dark:border-[#2A2A63] text-center font-mono font-bold text-[#6868F7] dark:text-[#A4A4FA]">{{ $c->code }}</td>
                            <td class="p-2.5 border border-[#DEE2E6] dark:border-[#2A2A63] font-bold text-[#151531] dark:text-white">{{ $c->name }}</td>
                            <td class="p-2.5 border border-[#DEE2E6] dark:border-[#2A2A63] text-center font-mono font-bold">{{ $c->sks }}</td>
                            <td class="p-2.5 border border-[#DEE2E6] dark:border-[#2A2A63] text-center font-bold">{{ $c->kelas }}</td>
                            <td class="p-2.5 border border-[#DEE2E6] dark:border-[#2A2A63] text-[#495057] dark:text-[#C3C3FC]">{{ $c->schedule }} ({{ $c->room }})</td>
                            <td class="p-2.5 border border-[#DEE2E6] dark:border-[#2A2A63] text-[#151531] dark:text-[#E1E1FD]">{{ $c->lecturer }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="7" class="p-6 text-center text-[#5F5F5F] dark:text-[#A4A4FA] italic">Belum ada mata kuliah yang disetujui dalam KRS.</td></tr>
                    @endforelse
                </tbody>
                <tfoot>
                    <tr class="bg-[#F7F7F8] dark:bg-[#13132E] font-bold border-t-2 border-[#151531] dark:border-[#3E3E94] text-[#151531] dark:text-white">
                        <td colspan="3" class="p-2.5 text-right text-xs">Total Rencana Studi (SKS) :</td>
                        <td class="p-2.5 text-center font-mono text-sm text-[#6868F7] dark:text-[#A4A4FA]">{{ $totalSks }}</td>
                        <td colspan="3" class="p-2.5 text-[#5F5F5F] dark:text-[#C3C3FC] italic text-xs">Batas Beban Maksimal: {{ $user->max_sks }} SKS</td>
                    </tr>
                </tfoot>
            </table>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-8 pt-6 text-xs text-center">
                <div class="space-y-16">
                    <div class="text-[#495057] dark:text-[#C3C3FC] font-medium">Mahasiswa Pemohon,</div>
                    <div>
                        <div class="font-bold underline text-[#151531] dark:text-white text-sm">{{ $user->name }}</div>
                        <div class="text-xs font-mono text-[#5F5F5F] dark:text-[#A4A4FA] mt-0.5">NIM. {{ $user->identifier }}</div>
                    </div>
                </div>

                <div class="space-y-4">
                    <div>
                        <div class="text-[#5F5F5F] dark:text-[#A4A4FA]">Bangkalan, {{ date('d F Y') }}</div>
                        <div class="text-[#495057] dark:text-[#C3C3FC] font-medium">Dosen Pembimbing Akademik,</div>
                    </div>

                    @if($krs->status === 'approved')
                        <div class="w-32 h-32 mx-auto rounded-full border-2 border-dashed border-[#26A559] flex flex-col items-center justify-center p-2 text-[#26A559] dark:text-emerald-300 bg-emerald-50 dark:bg-emerald-950/40">
                            <x-icon name="check-badge" class="w-7 h-7 text-[#26A559] dark:text-emerald-400 mb-0.5" />
                            <span class="text-[10px] font-black uppercase tracking-wider">DISAHKAN (ACC)</span>
                            <span class="text-[10px] font-mono font-bold">DIGITAL SIGNED</span>
                            <span class="text-[10px] font-semibold">{{ optional($krs->validated_at)->format('d/m/Y') }}</span>
                        </div>
                    @else
                        <div class="h-24 flex items-center justify-center text-amber-700 dark:text-amber-300 text-xs italic font-semibold">
                            (Menunggu Pengesahan Dosen Wali)
                        </div>
                    @endif

                    <div>
                        <div class="font-bold underline text-[#151531] dark:text-white text-sm">{{ optional($user->advisor)->name }}</div>
                        <div class="text-xs font-mono text-[#5F5F5F] dark:text-[#A4A4FA] mt-0.5">NIP. {{ optional($user->advisor)->identifier }}</div>
                    </div>
                </div>
            </div>
        </div>

    </div>

</div>

<!-- Modal Dialog Permintaan Kuota SIAKAD -->
<div id="quotaRequestModal" role="dialog" aria-modal="true" aria-labelledby="quotaModalTitle" class="fixed inset-0 bg-[#151531]/60 backdrop-blur-sm z-50 hidden items-center justify-center p-4">
    <div class="surface-card rounded-2xl max-w-md w-full p-6 space-y-4 shadow-xl animate-view">
        <div class="flex items-center justify-between pb-2 border-b border-[#EAECEF] dark:border-[#2A2A63]">
            <div class="flex items-center gap-2">
                <x-icon name="chat-bubble" class="w-5 h-5 text-amber-600 dark:text-amber-400" />
                <h3 id="quotaModalTitle" class="font-extrabold text-sm text-[#151531] dark:text-white">Permintaan Kuota Penuh ke SIAKAD</h3>
            </div>
            <button type="button" onclick="closeQuotaModal()" aria-label="Tutup Modal Permintaan Kuota" class="min-w-[40px] min-h-[40px] flex items-center justify-center rounded-xl text-[#5F5F5F] dark:text-[#C3C3FC] hover:bg-[#F7F7F8] dark:hover:bg-[#1D1D42]">
                <x-icon name="x-mark" class="w-5 h-5" />
            </button>
        </div>

        <p class="text-xs text-[#5F5F5F] dark:text-[#A4A4FA] leading-relaxed">
            Kapasitas kelas untuk <strong id="modalCourseName" class="text-[#151531] dark:text-white">Mata Kuliah</strong> sudah penuh. Sesuai <strong>BPMN To-Be</strong>, Anda dapat mengirim permintaan langsung ke sistem tanpa perantara.
        </p>

        <form onsubmit="handleModalQuotaSubmit(event)" class="space-y-3.5">
            <input type="hidden" id="modalCourseId" value="">
            <div>
                <label for="modalUrgency" class="block text-xs font-bold text-[#151531] dark:text-[#C3C3FC] mb-1">Tingkat Urgensi</label>
                <select id="modalUrgency" required class="w-full min-h-[40px] px-3 py-2 rounded-xl border border-[#DEE2E6] dark:border-[#2A2A63] text-xs font-semibold bg-white dark:bg-[#13132E] text-[#151531] dark:text-white">
                    <option value="Wajib Semester Ini (Prioritas Utama)">Wajib Semester Ini (Prioritas Utama)</option>
                    <option value="Prasyarat Mata Kuliah Lanjutan">Prasyarat Mata Kuliah Lanjutan</option>
                    <option value="Mengulang Mata Kuliah Semester Lalu">Mengulang Mata Kuliah Semester Lalu</option>
                </select>
            </div>

            <div>
                <label for="modalNotes" class="block text-xs font-bold text-[#151531] dark:text-[#C3C3FC] mb-1">Alasan Kebutuhan</label>
                <textarea id="modalNotes" rows="3" required placeholder="Jelaskan kebutuhan Anda untuk mengambil mata kuliah ini..." class="w-full px-3 py-2 rounded-xl border border-[#DEE2E6] dark:border-[#2A2A63] text-xs bg-white dark:bg-[#13132E] text-[#151531] dark:text-white">Kuota kelas IF 7B penuh 40/40. Membutuhkan tambahan kuota untuk memenuhi hak SKS wajib semester 5.</textarea>
            </div>

            <div class="pt-2 flex items-center gap-2">
                <button type="button" onclick="closeQuotaModal()" class="flex-1 min-h-[42px] py-2 rounded-xl border border-[#EAECEF] dark:border-[#2A2A63] text-[#151531] dark:text-[#E1E1FD] hover:bg-[#F7F7F8] dark:hover:bg-[#1D1D42] font-bold text-xs transition">
                    Batal
                </button>
                <button type="submit" class="flex-1 min-h-[42px] py-2 rounded-xl bg-amber-500 hover:bg-amber-600 text-[#151531] font-bold text-xs transition">
                    Kirim Permintaan
                </button>
            </div>
        </form>
    </div>
</div>

<script>
    function switchMainTab(tab) {
        document.querySelectorAll('.main-view').forEach(el => el.classList.add('hidden'));
        document.querySelectorAll('.sidebar-nav-btn').forEach(btn => {
            btn.classList.remove('nav-item-active');
            btn.classList.add('text-[#495057]', 'dark:text-[#C3C3FC]');
        });

        const targetView = document.getElementById('view_' + tab);
        const targetBtn = document.getElementById('navBtn_' + tab);

        if (targetView) targetView.classList.remove('hidden');
        if (targetBtn) {
            targetBtn.classList.add('nav-item-active');
            targetBtn.classList.remove('text-[#495057]', 'dark:text-[#C3C3FC]');
        }

        if (typeof toggleMobileSidebar === 'function' && window.innerWidth < 1024) {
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
            btnGrid.className = 'min-w-[36px] min-h-[36px] flex items-center justify-center rounded-lg bg-white dark:bg-[#252552] shadow-xs text-[#5353C6] dark:text-white';
            btnList.className = 'min-w-[36px] min-h-[36px] flex items-center justify-center rounded-lg text-[#5F5F5F] dark:text-[#A4A4FA] hover:text-[#151531] dark:hover:text-white';
        } else {
            gridWrapper.classList.add('hidden');
            listWrapper.classList.remove('hidden');
            btnList.className = 'min-w-[36px] min-h-[36px] flex items-center justify-center rounded-lg bg-white dark:bg-[#252552] shadow-xs text-[#5353C6] dark:text-white';
            btnGrid.className = 'min-w-[36px] min-h-[36px] flex items-center justify-center rounded-lg text-[#5F5F5F] dark:text-[#A4A4FA] hover:text-[#151531] dark:hover:text-white';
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
                        html: `<p class="text-xs mb-2 text-[#5F5F5F]">${body.message}</p><div class="p-2.5 rounded-xl bg-amber-50 border border-amber-200 text-amber-900 text-xs">Mata kuliah bentrok dengan: <strong>${body.clashing_course}</strong></div>`,
                        confirmButtonColor: '#6868F7',
                        confirmButtonText: 'Kembali Ke Tampilan KRS'
                    });
                } else if (body.error_type === 'prerequisite_not_met') {
                    Swal.fire({
                        icon: 'error',
                        title: 'Belum Memenuhi Prasyarat Mata Kuliah!',
                        html: `<p class="text-xs mb-3 text-[#5F5F5F]">${body.message}</p><div class="p-3 rounded-xl bg-rose-50 border border-rose-200 text-rose-900 text-xs text-left"><strong>Prasyarat Wajib:</strong> ${body.prerequisite_code}: ${body.prerequisite_name}</div>`,
                        confirmButtonColor: '#6868F7',
                        confirmButtonText: 'Kembali Ke Tampilan KRS'
                    });
                } else if (body.error_type === 'quota_full') {
                    Swal.fire({
                        icon: 'warning',
                        title: 'Mata Kuliah Penuh (' + body.enrolled + '/' + body.quota + ' Kursi)',
                        text: body.message,
                        showCancelButton: true,
                        confirmButtonColor: '#EEA14C',
                        cancelButtonColor: '#868E96',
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
                        confirmButtonColor: '#6868F7',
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
            confirmButtonColor: '#DD595A',
            cancelButtonColor: '#868E96',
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
                    html: `<p class="text-xs mb-2">${body.message}</p><span class="inline-block px-3 py-1 bg-[#F0F0FE] text-[#5353C6] font-bold rounded-xl text-xs border border-[#E1E1FD]">Antrean Peminat: ${body.peminat_count} Mahasiswa</span>`,
                    confirmButtonColor: '#6868F7',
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
            confirmButtonColor: '#6868F7',
            cancelButtonColor: '#868E96',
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
                            confirmButtonColor: '#6868F7'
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
            confirmButtonColor: '#6868F7',
            cancelButtonColor: '#868E96',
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
                            confirmButtonColor: '#6868F7'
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
            confirmButtonColor: '#EEA14C',
            cancelButtonColor: '#868E96',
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
