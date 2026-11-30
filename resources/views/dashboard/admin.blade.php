@extends('layouts.app', ['title' => 'Portal Admin Prodi | SIAKAD KRS UTM'])

@section('content')
<div class="space-y-6 animate-view">

    <!-- Compact Page Header (June Style) -->
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
        <div class="space-y-1">
            <span class="june-tag">
                <span class="w-4 h-4 rounded-md bg-[#6868F7] text-white inline-flex items-center justify-center">
                    <x-icon name="shield-check" class="w-2.5 h-2.5" />
                </span>
                <span>Portal Admin Prodi · BAAK &amp; Ruang</span>
            </span>
            <h1 class="text-xl sm:text-2xl font-extrabold tracking-tight text-[#151531] dark:text-white">
                {{ $user->name }}
            </h1>
            <p class="text-xs sm:text-sm text-[#5F5F5F] dark:text-[#A4A4FA] mt-0.5">
                Administrator BAAK &amp; Tata Usaha Prodi | NIP. <span class="font-mono font-semibold">{{ $user->identifier }}</span>
            </p>
        </div>
    </div>

    <!-- 1. TOP SUMMARY CARDS -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-4 sm:gap-5">

        <div class="surface-card rounded-2xl p-5 flex flex-col justify-between space-y-4">
            <div class="flex items-center justify-between">
                <div class="flex items-center gap-2.5 font-bold text-[#151531] dark:text-white text-sm">
                    <div class="w-8 h-8 rounded-lg bg-rose-50 dark:bg-rose-950/60 text-[#DD595A] dark:text-rose-300 flex items-center justify-center">
                        <x-icon name="exclamation-triangle" class="w-4 h-4" />
                    </div>
                    <span>Kelas Berstatus Penuh</span>
                </div>
                <x-icon name="chevron-right" class="w-4 h-4 text-[#ADB5BD]" />
            </div>

            <div>
                <div class="text-xs font-medium text-[#5F5F5F] dark:text-[#A4A4FA]">Kuota Habis Terpakai</div>
                <div class="text-3xl font-extrabold text-[#DD595A] dark:text-rose-400 mt-0.5 tracking-tight font-mono tabular-nums">
                    {{ $stats['full_classes'] }} <span class="text-xs font-sans font-semibold text-[#5F5F5F] dark:text-[#A4A4FA]">Kelas</span>
                </div>
            </div>

            <div class="pt-3 border-t border-[#EAECEF] dark:border-[#2A2A63] space-y-1.5 text-xs text-[#495057] dark:text-[#C3C3FC]">
                <div class="flex items-center justify-between">
                    <span>Prioritas Penanganan</span>
                    <span class="font-bold text-[#DD595A] dark:text-rose-400">Mendesak</span>
                </div>
            </div>
        </div>

        <div class="surface-card rounded-2xl p-5 flex flex-col justify-between space-y-4">
            <div class="flex items-center justify-between">
                <div class="flex items-center gap-2.5 font-bold text-[#151531] dark:text-white text-sm">
                    <div class="w-8 h-8 rounded-lg bg-amber-50 dark:bg-amber-950/60 text-amber-700 dark:text-amber-300 flex items-center justify-center">
                        <x-icon name="chat-bubble" class="w-4 h-4" />
                    </div>
                    <span>Usulan Advokasi</span>
                </div>
                <x-icon name="chevron-right" class="w-4 h-4 text-[#ADB5BD]" />
            </div>

            <div>
                <div class="text-xs font-medium text-[#5F5F5F] dark:text-[#A4A4FA]">Menunggu Tindak Lanjut Prodi</div>
                <div class="text-3xl font-extrabold text-amber-600 dark:text-amber-400 mt-0.5 tracking-tight font-mono tabular-nums">
                    {{ $stats['incoming_proposals'] }} <span class="text-xs font-sans font-semibold text-[#5F5F5F] dark:text-[#A4A4FA]">Berkas</span>
                </div>
            </div>

            <div class="pt-3 border-t border-[#EAECEF] dark:border-[#2A2A63] flex items-center justify-between text-xs text-[#495057] dark:text-[#C3C3FC]">
                <span>Terselesaikan</span>
                <span class="font-bold text-[#26A559] dark:text-emerald-400">{{ $stats['resolved'] }} Berkas</span>
            </div>
        </div>

        <div class="surface-card rounded-2xl p-5 flex flex-col justify-between space-y-4">
            <div class="flex items-center justify-between">
                <div class="flex items-center gap-2.5 font-bold text-[#151531] dark:text-white text-sm">
                    <div class="w-8 h-8 rounded-lg bg-[#F0F0FE] dark:bg-[#252552] text-[#6868F7] dark:text-[#A4A4FA] flex items-center justify-center">
                        <x-icon name="book-open" class="w-4 h-4" />
                    </div>
                    <span>Total Kelas Berjalan</span>
                </div>
                <x-icon name="chevron-right" class="w-4 h-4 text-[#ADB5BD]" />
            </div>

            <div>
                <div class="text-xs font-medium text-[#5F5F5F] dark:text-[#A4A4FA]">Rombel Aktif S1 TI</div>
                <div class="text-3xl font-extrabold text-[#151531] dark:text-white mt-0.5 tracking-tight font-mono tabular-nums">
                    {{ $stats['total_classes'] }} <span class="text-xs font-sans font-semibold text-[#5F5F5F] dark:text-[#A4A4FA]">Kelas</span>
                </div>
            </div>

            <div class="pt-3 border-t border-[#EAECEF] dark:border-[#2A2A63] flex items-center justify-between text-xs">
                <span class="text-[#5F5F5F] dark:text-[#A4A4FA]">Semester Aktif</span>
                <span class="font-bold text-[#6868F7] dark:text-[#A4A4FA]">Semester 5 Ganjil</span>
            </div>
        </div>

    </div>

    <!-- 2. TAB 1: USULAN -->
    <div id="admView_proposals" class="adm-view space-y-6">
        <div class="surface-card rounded-2xl p-6 space-y-4">
            <div>
                <h2 class="text-base font-extrabold text-[#151531] dark:text-white">Usulan Advokasi</h2>
                <p class="text-xs text-[#5F5F5F] dark:text-[#A4A4FA] mt-0.5">Daftar rekapitulasi keluhan mahasiswa yang diteruskan ke Tata Usaha Prodi</p>
            </div>

            <div class="space-y-3">
                @forelse($proposals as $prop)
                    <div class="p-5 rounded-xl bg-[#F7F7F8] dark:bg-[#13132E] border border-[#EAECEF] dark:border-[#2A2A63] flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                        <div class="space-y-1">
                            <div class="flex flex-wrap items-center gap-2">
                                <span class="font-mono text-xs font-bold text-[#6868F7] dark:text-[#A4A4FA]">{{ $prop->course->code }}</span>
                                <h3 class="text-sm font-extrabold text-[#151531] dark:text-white">{{ $prop->course->name }}</h3>
                                <span class="px-2.5 py-0.5 rounded-lg text-[11px] font-bold {{ $prop->status === 'Menunggu Keputusan Prodi' ? 'bg-amber-50 dark:bg-amber-950 text-amber-800 dark:text-amber-200 border border-amber-200 dark:border-amber-800' : 'bg-emerald-50 dark:bg-emerald-950 text-[#26A559] dark:text-emerald-300 border border-emerald-200 dark:border-emerald-800' }}">
                                    {{ $prop->status }}
                                </span>
                            </div>
                            <p class="text-xs text-[#495057] dark:text-[#C3C3FC] leading-relaxed">{{ $prop->notes }}</p>
                            <div class="text-xs text-[#5F5F5F] dark:text-[#A4A4FA] font-mono">
                                Mahasiswa Terdampak: <strong class="text-[#151531] dark:text-white">{{ $prop->student_count }} Orang</strong> | Kuota: {{ $prop->course->enrolled }}/{{ $prop->course->quota }}
                            </div>
                        </div>

                        <div class="shrink-0">
                            @if($prop->status === 'Menunggu Keputusan Prodi')
                                <button type="button" onclick="openAnalysisForCourse('{{ $prop->course->id }}')" class="min-h-[40px] px-4 py-2 rounded-xl btn-primary-june font-bold text-xs inline-flex items-center gap-2">
                                    <x-icon name="adjustments-horizontal" class="w-4 h-4" />
                                    <span>Analisis &amp; Eksekusi</span>
                                </button>
                            @else
                                <span class="text-xs font-bold text-[#26A559] dark:text-emerald-300 inline-flex items-center gap-1.5 bg-emerald-50 dark:bg-emerald-950 px-3 py-1.5 rounded-xl border border-emerald-200 dark:border-emerald-800">
                                    <x-icon name="check-circle" class="w-4 h-4 text-[#26A559] dark:text-emerald-400" />
                                    <span>Telah Ditindaklanjuti</span>
                                </span>
                            @endif
                        </div>
                    </div>
                @empty
                    <div class="py-8 text-center text-[#5F5F5F] dark:text-[#A4A4FA] text-xs">Belum ada usulan advokasi saat ini.</div>
                @endforelse
            </div>
        </div>
    </div>

    <!-- 3. TAB 2: ANALISIS RUANG/DOSEN & FORM EKSEKUSI -->
    <div id="admView_analysis" class="adm-view hidden grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
        <div class="lg:col-span-6 space-y-6">
            <div class="surface-card rounded-2xl p-5 space-y-3">
                <div class="flex items-center justify-between">
                    <div>
                        <h3 class="text-sm font-extrabold text-[#151531] dark:text-white">Kapasitas Ruang &amp; Laboratorium</h3>
                        <p class="text-xs text-[#5F5F5F] dark:text-[#A4A4FA]">Data ketersediaan ruang untuk ekspansi kuota</p>
                    </div>
                    <span class="text-[11px] font-bold px-2.5 py-0.5 rounded-lg bg-emerald-50 dark:bg-emerald-950 text-[#26A559] dark:text-emerald-300 border border-emerald-200 dark:border-emerald-800">Tersedia</span>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full text-left text-xs border-collapse">
                        <thead>
                            <tr class="bg-[#F7F7F8] dark:bg-[#13132E] border-b border-[#EAECEF] dark:border-[#2A2A63] text-[#151531] dark:text-[#C3C3FC] font-bold">
                                <th class="py-2.5 px-3">Ruang / Lab</th>
                                <th class="py-2.5 px-2 text-center">Kapasitas</th>
                                <th class="py-2.5 px-3">Slot Waktu</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-[#EAECEF] dark:divide-[#2A2A63]">
                            @foreach($rooms as $rm)
                                <tr class="hover:bg-[#F7F7F8] dark:hover:bg-[#1D1D42]/40">
                                    <td class="py-2.5 px-3 font-bold text-[#151531] dark:text-white">{{ $rm->name }}</td>
                                    <td class="py-2.5 px-2 text-center font-bold text-[#6868F7] dark:text-[#A4A4FA] font-mono">{{ $rm->capacity }} Kursi</td>
                                    <td class="py-2.5 px-3 text-[#5F5F5F] dark:text-[#C3C3FC]">{{ $rm->slot }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="surface-card rounded-2xl p-5 space-y-3">
                <div class="flex items-center justify-between">
                    <div>
                        <h3 class="text-sm font-extrabold text-[#151531] dark:text-white">Kesiapan &amp; Beban Dosen Pengampu</h3>
                        <p class="text-xs text-[#5F5F5F] dark:text-[#A4A4FA]">Evaluasi SKS mengajar dosen calon kelas paralel</p>
                    </div>
                    <span class="text-[11px] font-bold px-2.5 py-0.5 rounded-lg bg-[#F0F0FE] dark:bg-[#252552] text-[#5353C6] dark:text-[#C3C3FC] border border-[#E1E1FD] dark:border-[#3E3E94]">Siap</span>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full text-left text-xs border-collapse">
                        <thead>
                            <tr class="bg-[#F7F7F8] dark:bg-[#13132E] border-b border-[#EAECEF] dark:border-[#2A2A63] text-[#151531] dark:text-[#C3C3FC] font-bold">
                                <th class="py-2.5 px-3">Nama Dosen</th>
                                <th class="py-2.5 px-2 text-center">Beban</th>
                                <th class="py-2.5 px-3">Bidang Keahlian</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-[#EAECEF] dark:divide-[#2A2A63]">
                            @foreach($lecturers as $lec)
                                <tr class="hover:bg-[#F7F7F8] dark:hover:bg-[#1D1D42]/40">
                                    <td class="py-2.5 px-3 font-bold text-[#151531] dark:text-white">{{ $lec->name }}</td>
                                    <td class="py-2.5 px-2 text-center font-bold text-[#495057] dark:text-[#E1E1FD]">{{ $lec->load }}</td>
                                    <td class="py-2.5 px-3 text-[#5F5F5F] dark:text-[#C3C3FC]">{{ $lec->field }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <div class="lg:col-span-6 surface-card rounded-2xl p-6 space-y-5">
            <div>
                <h2 class="text-base font-extrabold text-[#151531] dark:text-white">Formulir Eksekusi Keputusan Prodi</h2>
                <p class="text-xs text-[#5F5F5F] dark:text-[#A4A4FA] mt-0.5">Terapkan penambahan kuota (+15 kursi) atau pembukaan rombel paralel baru</p>
            </div>

            <div>
                <label for="admTargetCourse" class="block text-xs font-bold text-[#151531] dark:text-[#C3C3FC] mb-1">Mata Kuliah Terdampak</label>
                <select id="admTargetCourse" onchange="updateCourseSummary()" class="w-full min-h-[42px] px-3.5 py-2 rounded-xl border border-[#DEE2E6] dark:border-[#2A2A63] text-xs font-bold text-[#151531] dark:text-white bg-white dark:bg-[#13132E]">
                    @foreach($allCourses as $c)
                        <option value="{{ $c->id }}" data-quota="{{ $c->quota }}" data-enrolled="{{ $c->enrolled }}" data-kelas="{{ $c->kelas }}" data-code="{{ $c->code }}">
                            {{ $c->code }} - {{ $c->name }} ({{ $c->enrolled }}/{{ $c->quota }} {{ $c->enrolled >= $c->quota ? '| PENUH' : '' }})
                        </option>
                    @endforeach
                </select>
            </div>

            <div id="courseSummaryBox" class="p-3.5 rounded-xl bg-[#F0F0FE] dark:bg-[#1D1D42] border border-[#E1E1FD] dark:border-[#3E3E94] text-xs space-y-1 text-[#151531] dark:text-[#C3C3FC]"></div>

            <div>
                <span class="block text-xs font-bold text-[#151531] dark:text-[#C3C3FC] mb-2">Pilihan Bentuk Keputusan:</span>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 text-xs">
                    <label class="p-3.5 rounded-xl border transition flex items-start gap-2.5 solution-option bg-[#F0F0FE] dark:bg-[#252552] border-[#6868F7]" id="optLabelQuota">
                        <input type="radio" name="solutionType" value="add_quota" checked onchange="toggleSolutionForm('add_quota')" class="mt-0.5 accent-[#6868F7]" />
                        <div>
                            <div class="font-bold text-[#151531] dark:text-white">Tambah Kuota (+15 Kursi)</div>
                            <div class="text-[11px] text-[#5F5F5F] dark:text-[#A4A4FA] mt-0.5">Ekspansi kuota kelas berjalan.</div>
                        </div>
                    </label>

                    <label class="p-3.5 rounded-xl border transition flex items-start gap-2.5 solution-option bg-[#F7F7F8] dark:bg-[#13132E] border-[#EAECEF] dark:border-[#2A2A63]" id="optLabelParallel">
                        <input type="radio" name="solutionType" value="new_parallel" onchange="toggleSolutionForm('new_parallel')" class="mt-0.5 accent-[#6868F7]" />
                        <div>
                            <div class="font-bold text-[#151531] dark:text-white">Buka Kelas Baru (IF 7C)</div>
                            <div class="text-[11px] text-[#5F5F5F] dark:text-[#A4A4FA] mt-0.5">Rombel paralel jadwal baru.</div>
                        </div>
                    </label>
                </div>
            </div>

            <div id="formAddQuotaSection" class="space-y-4">
                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label for="addQuotaAmount" class="block text-xs font-bold text-[#151531] dark:text-[#C3C3FC] mb-1">Jumlah Tambahan</label>
                        <input type="number" id="addQuotaAmount" value="15" min="5" max="30" class="w-full min-h-[40px] px-3.5 py-2 rounded-xl border border-[#DEE2E6] dark:border-[#2A2A63] text-xs font-bold text-[#151531] dark:text-white bg-white dark:bg-[#13132E]" />
                    </div>
                    <div>
                        <label for="addQuotaRoom" class="block text-xs font-bold text-[#151531] dark:text-[#C3C3FC] mb-1">Ruang Laboratorium</label>
                        <select id="addQuotaRoom" class="w-full min-h-[40px] px-3.5 py-2 rounded-xl border border-[#DEE2E6] dark:border-[#2A2A63] text-xs font-semibold text-[#151531] dark:text-white bg-white dark:bg-[#13132E]">
                            @foreach($rooms as $rm)
                                <option value="{{ $rm->id }}">{{ $rm->name }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
            </div>

            <div id="formNewParallelSection" class="hidden space-y-3">
                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label for="newClassName" class="block text-xs font-bold text-[#151531] dark:text-[#C3C3FC] mb-1">Nama Kelas Baru</label>
                        <input type="text" id="newClassName" value="IF 7C" class="w-full min-h-[40px] px-3.5 py-2 rounded-xl border border-[#DEE2E6] dark:border-[#2A2A63] text-xs font-bold text-[#151531] dark:text-white bg-white dark:bg-[#13132E]" />
                    </div>
                    <div>
                        <label for="newClassQuota" class="block text-xs font-bold text-[#151531] dark:text-[#C3C3FC] mb-1">Kapasitas Kursi</label>
                        <input type="number" id="newClassQuota" value="35" min="15" max="50" class="w-full min-h-[40px] px-3.5 py-2 rounded-xl border border-[#DEE2E6] dark:border-[#2A2A63] text-xs font-bold text-[#151531] dark:text-white bg-white dark:bg-[#13132E]" />
                    </div>
                </div>
                <div>
                    <label for="newClassSchedule" class="block text-xs font-bold text-[#151531] dark:text-[#C3C3FC] mb-1">Jadwal &amp; Ruang Baru</label>
                    <select id="newClassSchedule" class="w-full min-h-[40px] px-3.5 py-2 rounded-xl border border-[#DEE2E6] dark:border-[#2A2A63] text-xs font-semibold text-[#151531] dark:text-white bg-white dark:bg-[#13132E]">
                        <option value="Jumat, 13.00 - 15.30 | R. Gedung F-301">Jumat, 13.00 - 15.30 | R. Gedung F-301</option>
                        <option value="Sabtu, 08.00 - 10.30 | R. Gedung F-302">Sabtu, 08.00 - 10.30 | R. Gedung F-302</option>
                    </select>
                </div>
                <div>
                    <label for="newClassLecturer" class="block text-xs font-bold text-[#151531] dark:text-[#C3C3FC] mb-1">Dosen Pengampu</label>
                    <select id="newClassLecturer" class="w-full min-h-[40px] px-3.5 py-2 rounded-xl border border-[#DEE2E6] dark:border-[#2A2A63] text-xs font-semibold text-[#151531] dark:text-white bg-white dark:bg-[#13132E]">
                        @foreach($lecturers as $lec)
                            <option value="{{ $lec->name }}">{{ $lec->name }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div>
                <label for="adminDecisionNote" class="block text-xs font-bold text-[#151531] dark:text-[#C3C3FC] mb-1">Catatan Keputusan Resmi:</label>
                <textarea id="adminDecisionNote" rows="2" class="w-full px-3.5 py-2.5 rounded-xl border border-[#DEE2E6] dark:border-[#2A2A63] text-xs bg-white dark:bg-[#13132E] text-[#151531] dark:text-white">Kapasitas kuota mata kuliah telah ditambah +15 kursi. Mahasiswa dipersilakan mengisi KRS.</textarea>
            </div>

            <button type="button" onclick="executeAdminAction()" class="w-full min-h-[44px] py-2.5 px-4 rounded-xl btn-primary-june font-bold text-xs flex items-center justify-center gap-2">
                <x-icon name="check-badge" class="w-4 h-4" />
                <span>Eksekusi Keputusan</span>
            </button>
        </div>
    </div>

    <!-- 4. TAB 3: MANAJEMEN KELAS & LOG -->
    <div id="admView_courses" class="adm-view hidden grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
        <div class="lg:col-span-8 surface-card rounded-2xl p-6 space-y-4">
            <div>
                <h2 class="text-base font-extrabold text-[#151531] dark:text-white">Daftar Seluruh Kelas Aktif</h2>
                <p class="text-xs text-[#5F5F5F] dark:text-[#A4A4FA] mt-0.5">Pemantauan keterisian kuota seluruh mata kuliah prodi</p>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse text-xs">
                    <thead>
                        <tr class="bg-[#F7F7F8] dark:bg-[#13132E] border-b border-[#EAECEF] dark:border-[#2A2A63] text-[#151531] dark:text-[#C3C3FC] font-bold">
                            <th class="py-2.5 px-3">Kode &amp; Nama MK</th>
                            <th class="py-2.5 px-2 text-center">Kelas</th>
                            <th class="py-2.5 px-2 text-center">SKS</th>
                            <th class="py-2.5 px-3">Dosen</th>
                            <th class="py-2.5 px-3 text-center">Kapasitas</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-[#EAECEF] dark:divide-[#2A2A63]">
                        @foreach($allCourses as $c)
                            @php $isFull = $c->enrolled >= $c->quota; @endphp
                            <tr class="hover:bg-[#F7F7F8] dark:hover:bg-[#1D1D42]/40">
                                <td class="py-3 px-3">
                                    <div class="font-bold text-[#151531] dark:text-white">{{ $c->name }}</div>
                                    <div class="text-[11px] text-[#6868F7] dark:text-[#A4A4FA] font-mono font-bold mt-0.5">{{ $c->code }} | {{ $c->schedule }}</div>
                                </td>
                                <td class="py-3 px-2 text-center">
                                    <span class="inline-flex px-2.5 py-0.5 rounded-lg font-bold text-xs bg-[#F0F0FE] dark:bg-[#252552] text-[#5353C6] dark:text-[#C3C3FC] border border-[#E1E1FD] dark:border-[#3E3E94]">
                                        {{ $c->kelas }}
                                    </span>
                                </td>
                                <td class="py-3 px-2 text-center font-bold text-[#151531] dark:text-white font-mono">{{ $c->sks }}</td>
                                <td class="py-3 px-3 text-[#495057] dark:text-[#E1E1FD]">{{ $c->lecturer }}</td>
                                <td class="py-3 px-3 text-center font-mono font-bold {{ $isFull ? 'text-[#DD595A] dark:text-rose-400' : 'text-[#151531] dark:text-white' }}">
                                    {{ $c->enrolled }}/{{ $c->quota }}
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        <div class="lg:col-span-4 surface-card rounded-2xl p-6 space-y-4">
            <div>
                <h2 class="text-base font-extrabold text-[#151531] dark:text-white">Rekam Jejak Admin Prodi</h2>
                <p class="text-xs text-[#5F5F5F] dark:text-[#A4A4FA] mt-0.5">Audit log penambahan kuota dan pembukaan kelas</p>
            </div>

            <div class="space-y-3 max-h-96 overflow-y-auto pr-1">
                @forelse($logs as $log)
                    <div class="p-3.5 rounded-xl bg-[#F7F7F8] dark:bg-[#13132E] border border-[#EAECEF] dark:border-[#2A2A63] text-xs space-y-1">
                        <div class="flex items-center justify-between gap-2">
                            <span class="font-bold text-[#151531] dark:text-white">{{ $log->title }}</span>
                            <span class="text-[11px] text-[#5F5F5F] dark:text-[#A4A4FA] font-mono">{{ $log->created_at->diffForHumans() }}</span>
                        </div>
                        <p class="text-[#495057] dark:text-[#C3C3FC] leading-relaxed">{{ $log->detail }}</p>
                    </div>
                @empty
                    <div class="py-8 text-center text-[#5F5F5F] dark:text-[#A4A4FA] text-xs">Belum ada riwayat aktivitas.</div>
                @endforelse
            </div>
        </div>
    </div>

</div>
@endsection

@push('scripts')
<script>
    function switchAdminTab(tabName) {
        ['proposals', 'analysis', 'courses'].forEach(t => {
            const el = document.getElementById(`admView_${t}`);
            const btn = document.getElementById(`admNavBtn_${t}`);
            if (t === tabName) {
                if (el) el.classList.remove('hidden');
                if (btn) btn.classList.add('nav-item-active');
            } else {
                if (el) el.classList.add('hidden');
                if (btn) btn.classList.remove('nav-item-active');
            }
        });
    }

    function openAnalysisForCourse(courseId) {
        switchAdminTab('analysis');
        const sel = document.getElementById('admTargetCourse');
        if (sel) {
            sel.value = courseId;
            updateCourseSummary();
        }
    }

    function updateCourseSummary() {
        const sel = document.getElementById('admTargetCourse');
        if (!sel || sel.selectedIndex < 0) return;
        const opt = sel.options[sel.selectedIndex];
        const quota = opt.getAttribute('data-quota');
        const enrolled = opt.getAttribute('data-enrolled');
        const kelas = opt.getAttribute('data-kelas');
        const code = opt.getAttribute('data-code');

        const box = document.getElementById('courseSummaryBox');
        box.innerHTML = `
            <div class="flex items-center justify-between font-bold text-[#151531] dark:text-white">
                <span>Status Kelas: <span class="px-2 py-0.5 rounded bg-[#E1E1FD] dark:bg-[#252552] text-[#5353C6] dark:text-[#C3C3FC]">${kelas}</span></span>
                <span class="${enrolled >= quota ? 'text-[#DD595A] dark:text-rose-400' : 'text-[#6868F7] dark:text-[#A4A4FA]'}">${enrolled} / ${quota} Kursi</span>
            </div>
            <div class="text-xs text-[#495057] dark:text-[#C3C3FC] mt-1">Kode: <strong class="font-mono">${code}</strong> | Sisa Kuota: <strong>${Math.max(0, quota - enrolled)} kursi</strong></div>
        `;
    }

    function toggleSolutionForm(type) {
        const addSection = document.getElementById('formAddQuotaSection');
        const parallelSection = document.getElementById('formNewParallelSection');
        const labelQuota = document.getElementById('optLabelQuota');
        const labelParallel = document.getElementById('optLabelParallel');

        if (type === 'add_quota') {
            addSection.classList.remove('hidden');
            parallelSection.classList.add('hidden');
            labelQuota.className = 'p-3.5 rounded-xl border transition flex items-start gap-2.5 solution-option bg-[#F0F0FE] dark:bg-[#252552] border-[#6868F7]';
            labelParallel.className = 'p-3.5 rounded-xl border transition flex items-start gap-2.5 solution-option bg-[#F7F7F8] dark:bg-[#13132E] border-[#EAECEF] dark:border-[#2A2A63]';
        } else {
            addSection.classList.add('hidden');
            parallelSection.classList.remove('hidden');
            labelParallel.className = 'p-3.5 rounded-xl border transition flex items-start gap-2.5 solution-option bg-[#F0F0FE] dark:bg-[#252552] border-[#6868F7]';
            labelQuota.className = 'p-3.5 rounded-xl border transition flex items-start gap-2.5 solution-option bg-[#F7F7F8] dark:bg-[#13132E] border-[#EAECEF] dark:border-[#2A2A63]';
        }
    }

    function executeAdminAction() {
        const courseId = document.getElementById('admTargetCourse').value;
        const addQuota = document.getElementById('addQuotaAmount').value;
        const roomId = document.getElementById('addQuotaRoom').value;
        const note = document.getElementById('adminDecisionNote').value;

        Swal.fire({
            title: 'Eksekusi Tambah Kuota?',
            text: `Kapasitas kuota kelas akan ditambah sebesar +${addQuota} kursi.`,
            icon: 'question',
            showCancelButton: true,
            confirmButtonColor: '#6868F7',
            cancelButtonColor: '#868E96',
            confirmButtonText: 'Ya, Tambah Kuota',
            cancelButtonText: 'Batal'
        }).then((result) => {
            if (result.isConfirmed) {
                fetch('{{ route("admin.execute_quota") }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                        'Accept': 'application/json'
                    },
                    body: JSON.stringify({ course_id: courseId, add_quota: addQuota, room_id: roomId, note: note })
                })
                .then(res => res.json())
                .then(data => {
                    if (data.success) {
                        Swal.fire('Berhasil Ditambahkan', data.message, 'success')
                            .then(() => window.location.reload());
                    }
                });
            }
        });
    }

    document.addEventListener('DOMContentLoaded', () => {
        updateCourseSummary();
    });
</script>
@endpush
