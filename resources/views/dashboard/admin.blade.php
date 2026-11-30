@extends('layouts.app', ['title' => 'Portal Admin Prodi — SIAKAD KRS UTM'])

@section('content')
<div class="space-y-8 animate-view">

    <!-- HERO LUXURY ICE BANNER -->
    <div class="hero-ice-gradient rounded-3xl p-6 sm:p-8 text-white shadow-ice relative overflow-hidden">
        <div class="relative z-10 flex flex-col md:flex-row md:items-center justify-between gap-6">
            <div class="space-y-2">
                <div class="inline-flex items-center gap-2 px-3.5 py-1 rounded-full bg-white/15 backdrop-blur-md text-[#ABD2FA] text-xs font-bold border border-white/20">
                    <i data-lucide="shield-check" class="w-3.5 h-3.5"></i>
                    <span>Administrator BAAK & Tata Usaha Prodi</span>
                </div>
                <h1 class="text-2xl sm:text-3xl font-extrabold tracking-tight text-white">
                    {{ $user->name }}
                </h1>
                <p class="text-xs sm:text-sm text-[#ABD2FA]/90">
                    NIP. {{ $user->identifier }} • Pengelolaan Data Induk, Evaluasi Usulan Advokasi, & Manajemen Kuota
                </p>
                <div class="flex flex-wrap gap-2 pt-1 text-xs">
                    <span class="px-2.5 py-1 rounded-xl bg-white/10 text-white border border-white/15">
                        Total Kelas: <strong>{{ $stats['total_classes'] }}</strong>
                    </span>
                    <span class="px-2.5 py-1 rounded-xl bg-rose-500/20 text-rose-200 border border-rose-400/30">
                        Kelas Penuh: <strong>{{ $stats['full_classes'] }}</strong>
                    </span>
                    <span class="px-2.5 py-1 rounded-xl bg-amber-400/20 text-amber-200 border border-amber-300/30">
                        Usulan Himatif: <strong>{{ $stats['incoming_proposals'] }}</strong>
                    </span>
                </div>
            </div>
        </div>
    </div>

    <!-- 1. TOP STAT CARDS (Glassmorphism) -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-5">
        
        <!-- Card 1: Full Classes Count -->
        <div class="glass-card rounded-3xl p-5 shadow-card-light dark:shadow-card-dark hover:shadow-ice-sm transition space-y-4">
            <div class="flex items-center justify-between">
                <div class="flex items-center gap-2 font-bold text-[#091540] dark:text-white text-sm">
                    <div class="w-8 h-8 rounded-xl bg-gradient-to-br from-[#1E3F96] to-rose-500 flex items-center justify-center text-white">
                        <i data-lucide="alert-triangle" class="w-4 h-4 text-white"></i>
                    </div>
                    <span>Kelas Berstatus Penuh</span>
                </div>
                <i data-lucide="chevron-right" class="w-4 h-4 text-slate-400"></i>
            </div>

            <div>
                <div class="text-[11px] font-semibold text-slate-500 dark:text-slate-400">Kuota Habis Terpakai (40/40)</div>
                <div class="text-3xl font-extrabold text-rose-500 dark:text-rose-400 mt-0.5 tracking-tight">
                    {{ $stats['full_classes'] }} <span class="text-sm font-semibold text-slate-400">Kelas</span>
                </div>
            </div>

            <div class="pt-2 border-t border-[#ABD2FA]/30 dark:border-[#ABD2FA]/15 space-y-1.5 text-xs text-slate-600 dark:text-slate-300">
                <div class="flex items-center justify-between">
                    <span class="font-medium">Prioritas Penanganan</span>
                    <span class="font-bold text-rose-500 dark:text-rose-400">Mendesak</span>
                </div>
                <div class="flex items-center justify-between">
                    <span class="font-medium">MK Terdampak</span>
                    <span class="font-bold text-[#091540] dark:text-white">Kecerdasan Buatan</span>
                </div>
            </div>
        </div>

        <!-- Card 2: Incoming Himatif Proposals -->
        <div class="glass-card rounded-3xl p-5 shadow-card-light dark:shadow-card-dark hover:shadow-ice-sm transition space-y-4">
            <div class="flex items-center justify-between">
                <div class="flex items-center gap-2 font-bold text-[#091540] dark:text-white text-sm">
                    <div class="w-8 h-8 rounded-xl bg-gradient-to-br from-[#1E3F96] to-amber-500 flex items-center justify-center text-white">
                        <i data-lucide="message-square" class="w-4 h-4 text-white"></i>
                    </div>
                    <span>Usulan Advokasi Himatif</span>
                </div>
                <i data-lucide="chevron-right" class="w-4 h-4 text-slate-400"></i>
            </div>

            <div>
                <div class="text-[11px] font-semibold text-slate-500 dark:text-slate-400">Menunggu Tindak Lanjut Prodi</div>
                <div class="text-3xl font-extrabold text-amber-500 dark:text-amber-400 mt-0.5 tracking-tight">
                    {{ $stats['incoming_proposals'] }} <span class="text-sm font-semibold text-slate-400">Berkas</span>
                </div>
            </div>

            <div class="pt-2 border-t border-[#ABD2FA]/30 dark:border-[#ABD2FA]/15 space-y-1.5 text-xs text-slate-600 dark:text-slate-300">
                <div class="flex items-center justify-between">
                    <span class="font-medium">Opsi Tindakan</span>
                    <span class="font-bold text-[#1E3F96] dark:text-[#ABD2FA]">Ekspansi Kuota / Kelas Baru</span>
                </div>
                <div class="flex items-center justify-between">
                    <span class="font-medium">Terselesaikan</span>
                    <span class="font-bold text-emerald-600 dark:text-emerald-400">{{ $stats['resolved'] }} Berkas</span>
                </div>
            </div>
        </div>

        <!-- Card 3: Total Active Classes -->
        <div class="glass-card rounded-3xl p-5 shadow-card-light dark:shadow-card-dark hover:shadow-ice-sm transition space-y-4">
            <div class="flex items-center justify-between">
                <div class="flex items-center gap-2 font-bold text-[#091540] dark:text-white text-sm">
                    <div class="w-8 h-8 rounded-xl bg-gradient-to-br from-[#1E3F96] to-[#ABD2FA] flex items-center justify-center text-white">
                        <i data-lucide="book-open" class="w-4 h-4 text-[#ABD2FA]"></i>
                    </div>
                    <span>Total Kelas Berjalan</span>
                </div>
                <i data-lucide="chevron-right" class="w-4 h-4 text-slate-400"></i>
            </div>

            <div>
                <p class="text-[11px] text-slate-500 dark:text-slate-400 leading-relaxed">
                    Jumlah rombongan belajar aktif pada Program Studi S1 Teknik Informatika.
                </p>
                <div class="mt-3 w-full bg-[#D6E9FD]/60 dark:bg-[#0E1A3B] rounded-full h-3 overflow-hidden border border-[#ABD2FA]/40">
                    <div class="h-3 rounded-full bg-gradient-to-r from-[#1E3F96] to-[#638BFF] transition-all duration-500" style="width: 85%"></div>
                </div>
            </div>

            <div class="pt-2 border-t border-[#ABD2FA]/30 dark:border-[#ABD2FA]/15 flex items-center justify-between text-xs">
                <span class="font-extrabold text-[#091540] dark:text-white">{{ $stats['total_classes'] }} Kelas Aktif</span>
                <span class="font-bold text-[#1E3F96] dark:text-[#ABD2FA]">Semester 5 Ganjil</span>
            </div>
        </div>

    </div>

    <!-- 2. TAB 1: USULAN DARI HIMATIF -->
    <div id="admView_proposals" class="adm-view space-y-6">
        <div class="glass-card rounded-3xl shadow-card-light dark:shadow-card-dark border border-[#ABD2FA]/30 dark:border-[#ABD2FA]/15 p-6 space-y-4">
            <div>
                <h3 class="text-base font-extrabold text-[#091540] dark:text-white">Usulan Advokasi dari Himatif</h3>
                <p class="text-xs text-slate-600 dark:text-slate-400 mt-0.5">Daftar rekapitulasi keluhan mahasiswa yang diteruskan ke Tata Usaha Prodi</p>
            </div>

            <div class="space-y-3">
                @forelse($proposals as $prop)
                    <div class="p-5 rounded-2xl bg-[#F2F8FF] dark:bg-[#0E1A3B]/80 border border-[#ABD2FA]/40 dark:border-[#ABD2FA]/20 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                        <div class="space-y-1">
                            <div class="flex items-center gap-2">
                                <span class="font-mono text-xs font-bold text-[#1E3F96] dark:text-[#ABD2FA]">{{ $prop->course->code }}</span>
                                <h4 class="text-base font-black text-[#091540] dark:text-white">{{ $prop->course->name }}</h4>
                                <span class="px-2.5 py-0.5 rounded-full text-[10px] font-extrabold {{ $prop->status === 'Menunggu Keputusan Prodi' ? 'bg-amber-100 dark:bg-amber-950/60 text-amber-900 dark:text-amber-300 border border-amber-300 dark:border-amber-700' : 'bg-emerald-100 dark:bg-emerald-950/60 text-emerald-900 dark:text-emerald-300 border border-emerald-300 dark:border-emerald-700' }}">
                                    {{ $prop->status }}
                                </span>
                            </div>
                            <p class="text-xs text-slate-700 dark:text-slate-300 leading-relaxed">{{ $prop->notes }}</p>
                            <div class="text-[11px] text-slate-500 dark:text-slate-400 font-mono">
                                Mahasiswa Terdampak: <strong class="text-[#091540] dark:text-white">{{ $prop->student_count }} Orang</strong> • Kuota Saat Ini: {{ $prop->course->enrolled }}/{{ $prop->course->quota }}
                            </div>
                        </div>

                        <div class="shrink-0">
                            @if($prop->status === 'Menunggu Keputusan Prodi')
                                <button type="button" 
                                    onclick="openAnalysisForCourse('{{ $prop->course->id }}')" 
                                    class="px-4 py-2.5 rounded-xl btn-ice-primary text-white font-extrabold text-xs shadow-ice-sm transition flex items-center gap-2"
                                >
                                    <x-icon name="sparkles" class="w-4 h-4 text-white" />
                                    <span>Analisis & Eksekusi</span>
                                </button>
                            @else
                                <span class="text-xs font-extrabold text-emerald-700 dark:text-emerald-400 flex items-center gap-1 bg-emerald-50 dark:bg-emerald-950/50 px-3 py-1.5 rounded-xl border border-emerald-300 dark:border-emerald-700/50">
                                    <x-icon name="check-circle" class="w-4 h-4 text-emerald-600 dark:text-emerald-400" />
                                    <span>Telah Ditindaklanjuti</span>
                                </span>
                            @endif
                        </div>
                    </div>
                @empty
                    <div class="py-8 text-center text-slate-400 text-xs">Belum ada usulan advokasi dari Himatif.</div>
                @endforelse
            </div>
        </div>
    </div>

    <!-- 3. TAB 2: ANALISIS RUANG/DOSEN & FORM EKSEKUSI -->
    <div id="admView_analysis" class="adm-view hidden grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
        
        <!-- Left: Capacity Data -->
        <div class="lg:col-span-6 space-y-6">
            
            <div class="glass-card rounded-3xl border border-[#ABD2FA]/30 dark:border-[#ABD2FA]/15 shadow-card-light dark:shadow-card-dark p-5 space-y-3">
                <div class="flex items-center justify-between">
                    <div>
                        <h4 class="text-sm font-extrabold text-[#091540] dark:text-white">Kapasitas Ruang & Laboratorium</h4>
                        <p class="text-[11px] text-slate-500 dark:text-slate-400">Data ketersediaan ruang untuk ekspansi kuota</p>
                    </div>
                    <span class="text-[10px] font-bold px-2 py-0.5 rounded bg-emerald-100 dark:bg-emerald-950/60 text-emerald-800 dark:text-emerald-300 border border-emerald-300/40">Tersedia</span>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full text-left text-xs border-collapse">
                        <thead>
                            <tr class="bg-[#D6E9FD]/40 dark:bg-[#0E1A3B]/80 border-b border-[#ABD2FA]/30 dark:border-[#ABD2FA]/15 text-[#091540] dark:text-[#ABD2FA] font-bold">
                                <th class="py-2.5 px-3">Ruang / Lab</th>
                                <th class="py-2.5 px-2 text-center">Kapasitas</th>
                                <th class="py-2.5 px-3">Slot Waktu</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-[#ABD2FA]/20 dark:divide-[#ABD2FA]/10">
                            @foreach($rooms as $rm)
                                <tr class="hover:bg-[#D6E9FD]/20 dark:hover:bg-[#1E3F96]/20">
                                    <td class="py-2.5 px-3 font-bold text-[#091540] dark:text-white">{{ $rm->name }}</td>
                                    <td class="py-2.5 px-2 text-center font-extrabold text-[#1E3F96] dark:text-[#ABD2FA] font-mono">{{ $rm->capacity }} Kursi</td>
                                    <td class="py-2.5 px-3 text-slate-600 dark:text-slate-300 text-[11px]">{{ $rm->slot }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="glass-card rounded-3xl border border-[#ABD2FA]/30 dark:border-[#ABD2FA]/15 shadow-card-light dark:shadow-card-dark p-5 space-y-3">
                <div class="flex items-center justify-between">
                    <div>
                        <h4 class="text-sm font-extrabold text-[#091540] dark:text-white">Kesiapan & Beban Dosen Pengampu</h4>
                        <p class="text-[11px] text-slate-500 dark:text-slate-400">Evaluasi SKS mengajar dosen calon kelas paralel</p>
                    </div>
                    <span class="text-[10px] font-bold px-2 py-0.5 rounded bg-blue-100 dark:bg-blue-950/60 text-blue-800 dark:text-[#ABD2FA] border border-blue-300/40">Siap</span>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full text-left text-xs border-collapse">
                        <thead>
                            <tr class="bg-[#D6E9FD]/40 dark:bg-[#0E1A3B]/80 border-b border-[#ABD2FA]/30 dark:border-[#ABD2FA]/15 text-[#091540] dark:text-[#ABD2FA] font-bold">
                                <th class="py-2.5 px-3">Nama Dosen</th>
                                <th class="py-2.5 px-2 text-center">Beban</th>
                                <th class="py-2.5 px-3">Bidang Keahlian</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-[#ABD2FA]/20 dark:divide-[#ABD2FA]/10">
                            @foreach($lecturers as $lec)
                                <tr class="hover:bg-[#D6E9FD]/20 dark:hover:bg-[#1E3F96]/20">
                                    <td class="py-2.5 px-3 font-bold text-[#091540] dark:text-white">{{ $lec->name }}</td>
                                    <td class="py-2.5 px-2 text-center font-bold text-slate-700 dark:text-slate-200">{{ $lec->load }}</td>
                                    <td class="py-2.5 px-3 text-slate-600 dark:text-slate-300 text-[11px]">{{ $lec->field }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>

        </div>

        <!-- Right: Execution Form -->
        <div class="lg:col-span-6 glass-card rounded-3xl border border-[#ABD2FA]/30 dark:border-[#ABD2FA]/15 shadow-card-light dark:shadow-card-dark p-6 space-y-5">
            <div>
                <h3 class="text-base font-extrabold text-[#091540] dark:text-white">Formulir Eksekusi Keputusan Prodi</h3>
                <p class="text-xs text-slate-600 dark:text-slate-400 mt-0.5">Terapkan penambahan kuota (+15 kursi) atau pembukaan rombel paralel baru</p>
            </div>

            <div>
                <label for="admTargetCourse" class="block text-xs font-bold text-slate-700 dark:text-slate-200 mb-1">Mata Kuliah Terdampak</label>
                <select id="admTargetCourse" onchange="updateCourseSummary()" class="w-full px-3.5 py-2.5 rounded-xl border border-[#ABD2FA]/40 dark:border-[#ABD2FA]/20 text-xs font-bold text-[#091540] dark:text-white focus:outline-none focus:ring-2 focus:ring-blue-600 bg-white/70 dark:bg-[#091540]/70">
                    @foreach($allCourses as $c)
                        <option value="{{ $c->id }}" data-quota="{{ $c->quota }}" data-enrolled="{{ $c->enrolled }}" data-kelas="{{ $c->kelas }}" data-code="{{ $c->code }}">
                            {{ $c->code }} - {{ $c->name }} ({{ $c->enrolled }}/{{ $c->quota }} {{ $c->enrolled >= $c->quota ? '• PENUH' : '' }})
                        </option>
                    @endforeach
                </select>
            </div>

            <div id="courseSummaryBox" class="p-3.5 rounded-2xl bg-blue-50 dark:bg-blue-950/40 border border-blue-200 dark:border-blue-700/40 text-xs space-y-1 text-blue-950 dark:text-blue-200"></div>

            <div>
                <label class="block text-xs font-bold text-slate-700 dark:text-slate-200 mb-2">Pilihan Bentuk Keputusan:</label>
                <div class="grid grid-cols-2 gap-3 text-xs">
                    <label class="p-3.5 rounded-2xl border cursor-pointer transition flex items-start gap-2.5 solution-option bg-blue-50 dark:bg-blue-950/50 border-blue-300 dark:border-blue-600 ring-2 ring-blue-500/20" id="optLabelQuota">
                        <input type="radio" name="solutionType" value="add_quota" checked onchange="toggleSolutionForm('add_quota')" class="mt-0.5" />
                        <div>
                            <div class="font-extrabold text-[#091540] dark:text-white">Tambah Kuota (+15 Kursi)</div>
                            <div class="text-[10px] text-slate-500 dark:text-slate-400 mt-0.5">Ekspansi kuota kelas berjalan.</div>
                        </div>
                    </label>

                    <label class="p-3.5 rounded-2xl border cursor-pointer transition flex items-start gap-2.5 solution-option bg-slate-50 dark:bg-[#0E1A3B]/80 border-slate-200 dark:border-[#ABD2FA]/20 hover:bg-slate-100" id="optLabelParallel">
                        <input type="radio" name="solutionType" value="new_parallel" onchange="toggleSolutionForm('new_parallel')" class="mt-0.5" />
                        <div>
                            <div class="font-extrabold text-[#091540] dark:text-white">Buka Kelas Baru (IF 7C)</div>
                            <div class="text-[10px] text-slate-500 dark:text-slate-400 mt-0.5">Rombel paralel jadwal baru.</div>
                        </div>
                    </label>
                </div>
            </div>

            <!-- Option A Fields -->
            <div id="formAddQuotaSection" class="space-y-4">
                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-bold text-slate-700 dark:text-slate-200 mb-1">Jumlah Tambahan</label>
                        <input type="number" id="addQuotaAmount" value="15" min="5" max="30" class="w-full px-3.5 py-2.5 rounded-xl border border-[#ABD2FA]/40 dark:border-[#ABD2FA]/20 text-xs font-bold text-[#091540] dark:text-white bg-white/70 dark:bg-[#091540]/70" />
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-700 dark:text-slate-200 mb-1">Ruang Laboratorium</label>
                        <select id="addQuotaRoom" class="w-full px-3.5 py-2.5 rounded-xl border border-[#ABD2FA]/40 dark:border-[#ABD2FA]/20 text-xs font-semibold text-[#091540] dark:text-white bg-white/70 dark:bg-[#091540]/70">
                            @foreach($rooms as $rm)
                                <option value="{{ $rm->id }}">{{ $rm->name }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
            </div>

            <!-- Option B Fields -->
            <div id="formNewParallelSection" class="hidden space-y-3">
                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-bold text-slate-700 dark:text-slate-200 mb-1">Nama Kelas Baru</label>
                        <input type="text" id="newClassName" value="IF 7C" class="w-full px-3.5 py-2.5 rounded-xl border border-[#ABD2FA]/40 dark:border-[#ABD2FA]/20 text-xs font-bold text-[#091540] dark:text-white bg-white/70 dark:bg-[#091540]/70" />
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-700 dark:text-slate-200 mb-1">Kapasitas Kursi</label>
                        <input type="number" id="newClassQuota" value="35" min="15" max="50" class="w-full px-3.5 py-2.5 rounded-xl border border-[#ABD2FA]/40 dark:border-[#ABD2FA]/20 text-xs font-bold text-[#091540] dark:text-white bg-white/70 dark:bg-[#091540]/70" />
                    </div>
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 dark:text-slate-200 mb-1">Jadwal & Ruang Baru</label>
                    <select id="newClassSchedule" class="w-full px-3.5 py-2.5 rounded-xl border border-[#ABD2FA]/40 dark:border-[#ABD2FA]/20 text-xs font-semibold text-[#091540] dark:text-white bg-white/70 dark:bg-[#091540]/70">
                        <option value="Jumat, 13.00 - 15.30 • R. Gedung F-301">Jumat, 13.00 - 15.30 • R. Gedung F-301</option>
                        <option value="Sabtu, 08.00 - 10.30 • R. Gedung F-302">Sabtu, 08.00 - 10.30 • R. Gedung F-302</option>
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 dark:text-slate-200 mb-1">Dosen Pengampu</label>
                    <select id="newClassLecturer" class="w-full px-3.5 py-2.5 rounded-xl border border-[#ABD2FA]/40 dark:border-[#ABD2FA]/20 text-xs font-semibold text-[#091540] dark:text-white bg-white/70 dark:bg-[#091540]/70">
                        @foreach($lecturers as $lec)
                            <option value="{{ $lec->name }}">{{ $lec->name }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div>
                <label class="block text-xs font-bold text-slate-700 dark:text-slate-200 mb-1">Catatan Keputusan Resmi:</label>
                <textarea id="adminDecisionNote" rows="2" class="w-full px-3.5 py-2.5 rounded-xl border border-[#ABD2FA]/40 dark:border-[#ABD2FA]/20 text-xs focus:ring-2 focus:ring-blue-600 bg-white/70 dark:bg-[#091540]/70 text-[#091540] dark:text-white">Kapasitas kuota mata kuliah telah ditambah +15 kursi. Mahasiswa dipersilakan mengisi KRS.</textarea>
            </div>

            <button type="button" onclick="executeAdminAction()" class="w-full py-3 px-4 rounded-2xl btn-ice-primary text-white font-extrabold text-xs shadow-ice-sm transition flex items-center justify-center gap-2">
                <x-icon name="sparkles" class="w-4 h-4 text-white" />
                <span>Eksekusi Keputusan & Beri Tahu Himatif</span>
            </button>
        </div>

    </div>

    <!-- 4. TAB 3: MANAJEMEN KELAS & LOG -->
    <div id="admView_courses" class="adm-view hidden grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
        
        <div class="lg:col-span-8 glass-card rounded-3xl border border-[#ABD2FA]/30 dark:border-[#ABD2FA]/15 shadow-card-light dark:shadow-card-dark p-6 space-y-4">
            <div>
                <h3 class="text-base font-extrabold text-[#091540] dark:text-white">Daftar Seluruh Kelas Aktif</h3>
                <p class="text-xs text-slate-600 dark:text-slate-400 mt-0.5">Pemantauan keterisian kuota seluruh mata kuliah prodi</p>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse text-xs">
                    <thead>
                        <tr class="bg-[#D6E9FD]/40 dark:bg-[#0E1A3B]/80 border-b border-[#ABD2FA]/30 dark:border-[#ABD2FA]/15 text-[#091540] dark:text-[#ABD2FA] font-bold">
                            <th class="py-2.5 px-3">Kode & Nama MK</th>
                            <th class="py-2.5 px-2 text-center">Kelas</th>
                            <th class="py-2.5 px-2 text-center">SKS</th>
                            <th class="py-2.5 px-3">Dosen</th>
                            <th class="py-2.5 px-3 text-center">Kapasitas</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-[#ABD2FA]/20 dark:divide-[#ABD2FA]/10">
                        @foreach($allCourses as $c)
                            @php
                                $isFull = $c->enrolled >= $c->quota;
                            @endphp
                            <tr class="hover:bg-[#D6E9FD]/20 dark:hover:bg-[#1E3F96]/20">
                                <td class="py-3 px-3">
                                    <div class="font-bold text-[#091540] dark:text-white">{{ $c->name }}</div>
                                    <div class="text-[10px] text-[#1E3F96] dark:text-[#ABD2FA] font-mono font-bold mt-0.5">{{ $c->code }} • {{ $c->schedule }}</div>
                                </td>
                                <td class="py-3 px-2 text-center">
                                    @if(str_contains($c->kelas, 'IF 7C'))
                                        <span class="inline-flex items-center justify-center px-2.5 py-1 rounded-lg font-black text-xs bg-emerald-100 dark:bg-emerald-950 text-emerald-950 dark:text-emerald-300 border border-emerald-300 dark:border-emerald-700 shadow-xs tracking-wider">
                                            {{ $c->kelas }}
                                        </span>
                                    @else
                                        <span class="inline-flex items-center justify-center px-2.5 py-1 rounded-lg font-black text-xs bg-[#D6E9FD] dark:bg-[#1E3F96] text-[#091540] dark:text-[#ABD2FA] border border-[#ABD2FA] dark:border-[#638BFF]/40 shadow-xs tracking-wider">
                                            {{ $c->kelas }}
                                        </span>
                                    @endif
                                </td>
                                <td class="py-3 px-2 text-center font-bold text-[#091540] dark:text-white font-mono">{{ $c->sks }}</td>
                                <td class="py-3 px-3 text-slate-700 dark:text-slate-200 font-medium">{{ $c->lecturer }}</td>
                                <td class="py-3 px-3 text-center">
                                    <span class="font-mono font-bold {{ $isFull ? 'text-rose-600 dark:text-rose-400 font-extrabold' : 'text-[#091540] dark:text-white' }}">{{ $c->enrolled }}/{{ $c->quota }}</span>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        <div class="lg:col-span-4 glass-card rounded-3xl border border-[#ABD2FA]/30 dark:border-[#ABD2FA]/15 shadow-card-light dark:shadow-card-dark p-6 space-y-4">
            <div>
                <h3 class="text-base font-extrabold text-[#091540] dark:text-white">Rekam Jejak Admin Prodi</h3>
                <p class="text-xs text-slate-600 dark:text-slate-400 mt-0.5">Audit log penambahan kuota dan pembukaan kelas</p>
            </div>

            <div class="space-y-3 max-h-96 overflow-y-auto pr-1">
                @forelse($logs as $log)
                    <div class="p-3.5 rounded-2xl bg-[#F2F8FF] dark:bg-[#0E1A3B]/80 border border-[#ABD2FA]/40 dark:border-[#ABD2FA]/20 text-xs space-y-1">
                        <div class="flex items-center justify-between">
                            <span class="font-extrabold text-[#091540] dark:text-white">{{ $log->title }}</span>
                            <span class="text-[10px] text-slate-500 dark:text-slate-400 font-mono">{{ $log->created_at->diffForHumans() }}</span>
                        </div>
                        <p class="text-slate-600 dark:text-slate-300 text-[11px] leading-relaxed">{{ $log->detail }}</p>
                    </div>
                @empty
                    <div class="py-8 text-center text-slate-400 text-xs">Belum ada riwayat aktivitas.</div>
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
                if (btn) btn.className = 'sidebar-nav-btn w-full flex items-center justify-between px-3.5 py-3 rounded-2xl font-bold text-xs transition bg-blue-50 text-blue-600';
            } else {
                if (el) el.classList.add('hidden');
                if (btn) btn.className = 'sidebar-nav-btn w-full flex items-center justify-between px-3.5 py-3 rounded-2xl font-bold text-xs transition text-slate-600 hover:bg-slate-50 hover:text-slate-900';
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
        const opt = sel.options[sel.selectedIndex];
        const quota = opt.getAttribute('data-quota');
        const enrolled = opt.getAttribute('data-enrolled');
        const kelas = opt.getAttribute('data-kelas');
        const code = opt.getAttribute('data-code');

        const box = document.getElementById('courseSummaryBox');
        box.innerHTML = `
            <div class="flex items-center justify-between font-bold text-[#091540] dark:text-white">
                <span class="flex items-center gap-1.5">
                    <span>Status Kelas:</span>
                    <span class="px-2 py-0.5 rounded-lg font-black text-[10px] bg-[#D6E9FD] dark:bg-[#1E3F96] text-[#091540] dark:text-[#ABD2FA] border border-[#ABD2FA]/30">${kelas}</span>
                </span>
                <span class="${enrolled >= quota ? 'text-rose-600 dark:text-rose-400 font-black' : 'text-[#1E3F96] dark:text-[#ABD2FA] font-bold'}">${enrolled} / ${quota} Kursi</span>
            </div>
            <div class="text-[11px] text-slate-600 dark:text-slate-300 mt-1">Kode: <strong class="text-[#1E3F96] dark:text-[#ABD2FA] font-mono">${code}</strong> • Sisa Kuota: <strong class="text-[#091540] dark:text-white">${Math.max(0, quota - enrolled)} kursi</strong></div>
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
            labelQuota.className = 'p-3.5 rounded-2xl border cursor-pointer transition flex items-start gap-2.5 solution-option bg-blue-50 dark:bg-blue-950/50 border-blue-300 dark:border-blue-600 ring-2 ring-blue-500/20';
            labelParallel.className = 'p-3.5 rounded-2xl border cursor-pointer transition flex items-start gap-2.5 solution-option bg-white/60 dark:bg-[#0E1A3B]/80 border-[#ABD2FA]/40 dark:border-[#ABD2FA]/20 hover:bg-[#D6E9FD]/30';
        } else {
            addSection.classList.add('hidden');
            parallelSection.classList.remove('hidden');
            labelParallel.className = 'p-3.5 rounded-2xl border cursor-pointer transition flex items-start gap-2.5 solution-option bg-blue-50 dark:bg-blue-950/50 border-blue-300 dark:border-blue-600 ring-2 ring-blue-500/20';
            labelQuota.className = 'p-3.5 rounded-2xl border cursor-pointer transition flex items-start gap-2.5 solution-option bg-white/60 dark:bg-[#0E1A3B]/80 border-[#ABD2FA]/40 dark:border-[#ABD2FA]/20 hover:bg-[#D6E9FD]/30';
        }
    }

    function executeAdminAction() {
        const courseId = document.getElementById('admTargetCourse').value;
        const solutionType = document.querySelector('input[name="solutionType"]:checked').value;
        const note = document.getElementById('adminDecisionNote').value;

        if (solutionType === 'add_quota') {
            const addQuota = document.getElementById('addQuotaAmount').value;
            const roomId = document.getElementById('addQuotaRoom').value;

            Swal.fire({
                title: 'Eksekusi Tambah Kuota (+15)?',
                text: `Kapasitas kuota kelas akan ditambah sebesar +${addQuota} kursi.`,
                icon: 'question',
                showCancelButton: true,
                confirmButtonColor: '#2563eb',
                cancelButtonColor: '#64748b',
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
                        body: JSON.stringify({
                            course_id: courseId,
                            add_quota: addQuota,
                            room_id: roomId,
                            note: note
                        })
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
        } else {
            const newClassName = document.getElementById('newClassName').value;
            const newClassQuota = document.getElementById('newClassQuota').value;
            const newSchedule = document.getElementById('newClassSchedule').value;
            const newLecturer = document.getElementById('newClassLecturer').value;

            Swal.fire({
                title: `Buka Kelas Baru (${newClassName})?`,
                text: `Kelas paralel baru akan dibuka dengan kuota ${newClassQuota} kursi.`,
                icon: 'question',
                showCancelButton: true,
                confirmButtonColor: '#2563eb',
                cancelButtonColor: '#64748b',
                confirmButtonText: 'Ya, Buka Kelas',
                cancelButtonText: 'Batal'
            }).then((result) => {
                if (result.isConfirmed) {
                    fetch('{{ route("admin.execute_parallel") }}', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                            'Accept': 'application/json'
                        },
                        body: JSON.stringify({
                            base_course_id: courseId,
                            new_class_name: newClassName,
                            new_class_quota: newClassQuota,
                            new_class_schedule: newSchedule,
                            new_class_lecturer: newLecturer,
                            note: note
                        })
                    })
                    .then(res => res.json())
                    .then(data => {
                        if (data.success) {
                            Swal.fire('Kelas Dibuka', data.message, 'success')
                                .then(() => window.location.reload());
                        }
                    });
                }
            });
        }
    }

    document.addEventListener('DOMContentLoaded', () => {
        updateCourseSummary();
    });
</script>
@endpush
