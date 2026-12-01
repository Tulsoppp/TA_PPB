@extends('layouts.app', ['title' => 'Portal Admin Prodi | SIAKAD KRS UTM'])

@section('content')
<div class="pagetitle flex flex-col md:flex-row md:items-center justify-between gap-4 animate-view">
    <div>
        <h1>Portal Admin Prodi &mdash; {{ $user->name }}</h1>
        <nav aria-label="Breadcrumb">
            <ol class="nice-breadcrumb mb-0!">
                <li><a href="{{ route('dashboard') }}">Home</a></li>
                <li class="breadcrumb-sep">/</li>
                <li>Admin BAAK</li>
                <li class="breadcrumb-sep">/</li>
                <li class="active">NIP. <span class="font-mono">{{ $user->identifier }}</span></li>
            </ol>
        </nav>
    </div>
    <div class="flex flex-wrap items-center gap-2">
        <button type="button" onclick="switchAdminTab('proposals')" id="admNavBtn_proposals" class="adm-tab-btn px-3.5 py-2 btn-nice-primary text-[13px]">Usulan Advokasi</button>
        <button type="button" onclick="switchAdminTab('analysis')" id="admNavBtn_analysis" class="adm-tab-btn px-3.5 py-2 btn-nice-outline text-[13px]">Analisis &amp; Eksekusi</button>
        <button type="button" onclick="switchAdminTab('courses')" id="admNavBtn_courses" class="adm-tab-btn px-3.5 py-2 btn-nice-outline text-[13px]">Daftar Kelas &amp; Log</button>
    </div>
</div>

<section class="section dashboard animate-view mt-4">
    <!-- 1. TOP KPI INFO CARDS -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        <div class="nice-card info-card danger-card mb-0!">
            <div class="nice-card-body">
                <h5 class="nice-card-title">Kelas Penuh <span>| Mendesak</span></h5>
                <div class="flex items-center">
                    <div class="card-icon">
                        <x-icon name="exclamation-triangle" class="w-7 h-7" />
                    </div>
                    <div class="ps-4">
                        <h6 class="tabular-nums">{{ $stats['full_classes'] }}</h6>
                        <span class="text-[#dc3545] text-[13px] font-bold pt-1">Kuota Habis</span>
                        <span class="text-[#899bbd] text-[13px] pt-1 ps-1">Kelas Terpakai</span>
                    </div>
                </div>
            </div>
        </div>

        <div class="nice-card info-card customers-card mb-0!">
            <div class="nice-card-body">
                <h5 class="nice-card-title">Usulan Advokasi <span>| Antrean</span></h5>
                <div class="flex items-center">
                    <div class="card-icon">
                        <x-icon name="chat-bubble" class="w-7 h-7" />
                    </div>
                    <div class="ps-4">
                        <h6 class="tabular-nums">{{ $stats['incoming_proposals'] }}</h6>
                        <span class="text-[#2eca6a] text-[13px] font-bold pt-1">{{ $stats['resolved'] }} Berkas</span>
                        <span class="text-[#899bbd] text-[13px] pt-1 ps-1">terselesaikan</span>
                    </div>
                </div>
            </div>
        </div>

        <div class="nice-card info-card sales-card mb-0!">
            <div class="nice-card-body">
                <h5 class="nice-card-title">Total Kelas Berjalan <span>| S1 TI</span></h5>
                <div class="flex items-center">
                    <div class="card-icon">
                        <x-icon name="book-open" class="w-7 h-7" />
                    </div>
                    <div class="ps-4">
                        <h6 class="tabular-nums">{{ $stats['total_classes'] }}</h6>
                        <span class="text-[#4154f1] text-[13px] font-bold pt-1">Semester 5</span>
                        <span class="text-[#899bbd] text-[13px] pt-1 ps-1">Ganjil</span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- 2. TAB 1: USULAN -->
    <div id="admView_proposals" class="adm-view mt-7">
        <div class="nice-card">
            <div class="nice-card-body">
                <h5 class="nice-card-title">Usulan Advokasi <span>| Rekapitulasi Keluhan Mahasiswa</span></h5>

                <div class="space-y-3">
                    @forelse($proposals as $prop)
                        <div class="p-4 rounded-[5px] bg-[#f6f9ff] border border-[#ebeef4] flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                            <div class="space-y-1">
                                <div class="flex flex-wrap items-center gap-2">
                                    <span class="font-mono text-xs font-bold text-[#4154f1]">{{ $prop->course->code }}</span>
                                    <h3 class="text-[15px] font-bold text-[#012970] m-0">{{ $prop->course->name }}</h3>
                                    <span class="px-2.5 py-0.5 rounded-[4px] text-[11px] font-bold {{ $prop->status === 'Menunggu Keputusan Prodi' ? 'badge-soft-warning' : 'badge-soft-success' }}">
                                        {{ $prop->status }}
                                    </span>
                                </div>
                                <p class="text-[13px] text-[#444444] leading-relaxed m-0">{{ $prop->notes }}</p>
                                <div class="text-xs text-[#899bbd] font-mono">
                                    Mahasiswa Terdampak: <strong class="text-[#012970]">{{ $prop->student_count }} Orang</strong> | Kuota: {{ $prop->course->enrolled }}/{{ $prop->course->quota }}
                                </div>
                            </div>

                            <div class="shrink-0">
                                @if($prop->status === 'Menunggu Keputusan Prodi')
                                    <button type="button" onclick="openAnalysisForCourse('{{ $prop->course->id }}')" class="px-4 py-2 btn-nice-primary text-xs inline-flex items-center gap-2">
                                        <x-icon name="adjustments-horizontal" class="w-4 h-4" />
                                        <span>Analisis &amp; Eksekusi</span>
                                    </button>
                                @else
                                    <span class="text-xs font-bold inline-flex items-center gap-1.5 badge-soft-success px-3 py-1.5 rounded-[4px]">
                                        <x-icon name="check-circle" class="w-4 h-4" />
                                        <span>Telah Ditindaklanjuti</span>
                                    </span>
                                @endif
                            </div>
                        </div>
                    @empty
                        <div class="py-8 text-center text-[#899bbd] text-[13px]">Belum ada usulan advokasi saat ini.</div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>

    <!-- 3. TAB 2: ANALISIS RUANG/DOSEN & FORM EKSEKUSI -->
    <div id="admView_analysis" class="adm-view hidden mt-7 grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
        <div class="lg:col-span-6 space-y-6">
            <div class="nice-card mb-0!">
                <div class="nice-card-body">
                    <div class="flex items-center justify-between">
                        <h5 class="nice-card-title">Kapasitas Ruang &amp; Lab <span>| Ekspansi Kuota</span></h5>
                        <span class="text-[11px] font-bold px-2.5 py-0.5 rounded-[4px] badge-soft-success">Tersedia</span>
                    </div>

                    <div class="overflow-x-auto">
                        <table class="nice-table text-[13px]!">
                            <thead>
                                <tr>
                                    <th>Ruang / Lab</th>
                                    <th class="text-center!">Kapasitas</th>
                                    <th>Slot Waktu</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($rooms as $rm)
                                    <tr>
                                        <td class="font-bold text-[#012970]">{{ $rm->name }}</td>
                                        <td class="text-center font-bold text-[#4154f1] font-mono">{{ $rm->capacity }} Kursi</td>
                                        <td class="text-[#777777]">{{ $rm->slot }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <div class="nice-card mb-0!">
                <div class="nice-card-body">
                    <div class="flex items-center justify-between">
                        <h5 class="nice-card-title">Beban Dosen Pengampu <span>| Kelas Paralel</span></h5>
                        <span class="text-[11px] font-bold px-2.5 py-0.5 rounded-[4px] badge-soft-primary">Siap</span>
                    </div>

                    <div class="overflow-x-auto">
                        <table class="nice-table text-[13px]!">
                            <thead>
                                <tr>
                                    <th>Nama Dosen</th>
                                    <th class="text-center!">Beban</th>
                                    <th>Bidang Keahlian</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($lecturers as $lec)
                                    <tr>
                                        <td class="font-bold text-[#012970]">{{ $lec->name }}</td>
                                        <td class="text-center font-bold text-[#444444]">{{ $lec->load }}</td>
                                        <td class="text-[#777777]">{{ $lec->field }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <div class="lg:col-span-6 nice-card mb-0!">
            <div class="nice-card-body space-y-4">
                <h5 class="nice-card-title pb-1!">Formulir Eksekusi Keputusan Prodi <span>| Tambah Kuota / Paralel</span></h5>

                <div>
                    <label for="admTargetCourse" class="block text-[13px] font-semibold text-[#012970] mb-1">Mata Kuliah Terdampak</label>
                    <select id="admTargetCourse" onchange="updateCourseSummary()" class="nice-select font-semibold text-[13px]!">
                        @foreach($allCourses as $c)
                            <option value="{{ $c->id }}" data-quota="{{ $c->quota }}" data-enrolled="{{ $c->enrolled }}" data-kelas="{{ $c->kelas }}" data-code="{{ $c->code }}">
                                {{ $c->code }} - {{ $c->name }} ({{ $c->enrolled }}/{{ $c->quota }} {{ $c->enrolled >= $c->quota ? '| PENUH' : '' }})
                            </option>
                        @endforeach
                    </select>
                </div>

                <div id="courseSummaryBox" class="p-3.5 rounded-[5px] bg-[#f6f6fe] border border-[#ebeef4] text-[13px] space-y-1 text-[#012970]"></div>

                <div>
                    <span class="block text-[13px] font-semibold text-[#012970] mb-2">Pilihan Bentuk Keputusan:</span>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 text-[13px]">
                        <label class="p-3.5 rounded-[5px] border transition flex items-start gap-2.5 solution-option bg-[#f6f6fe] border-[#4154f1]" id="optLabelQuota">
                            <input type="radio" name="solutionType" value="add_quota" checked onchange="toggleSolutionForm('add_quota')" class="mt-1 accent-[#4154f1]" />
                            <div>
                                <div class="font-bold text-[#012970]">Tambah Kuota (+15 Kursi)</div>
                                <div class="text-[12px] text-[#899bbd] mt-0.5">Ekspansi kuota kelas berjalan.</div>
                            </div>
                        </label>

                        <label class="p-3.5 rounded-[5px] border transition flex items-start gap-2.5 solution-option bg-[#f6f9ff] border-[#ebeef4]" id="optLabelParallel">
                            <input type="radio" name="solutionType" value="new_parallel" onchange="toggleSolutionForm('new_parallel')" class="mt-1 accent-[#4154f1]" />
                            <div>
                                <div class="font-bold text-[#012970]">Buka Kelas Baru (IF 7C)</div>
                                <div class="text-[12px] text-[#899bbd] mt-0.5">Rombel paralel jadwal baru.</div>
                            </div>
                        </label>
                    </div>
                </div>

                <div id="formAddQuotaSection" class="space-y-4">
                    <div class="grid grid-cols-2 gap-3">
                        <div>
                            <label for="addQuotaAmount" class="block text-[13px] font-semibold text-[#012970] mb-1">Jumlah Tambahan</label>
                            <input type="number" id="addQuotaAmount" value="15" min="5" max="30" class="nice-input font-semibold" />
                        </div>
                        <div>
                            <label for="addQuotaRoom" class="block text-[13px] font-semibold text-[#012970] mb-1">Ruang Laboratorium</label>
                            <select id="addQuotaRoom" class="nice-select">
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
                            <label for="newClassName" class="block text-[13px] font-semibold text-[#012970] mb-1">Nama Kelas Baru</label>
                            <input type="text" id="newClassName" value="IF 7C" class="nice-input font-semibold" />
                        </div>
                        <div>
                            <label for="newClassQuota" class="block text-[13px] font-semibold text-[#012970] mb-1">Kapasitas Kursi</label>
                            <input type="number" id="newClassQuota" value="35" min="15" max="50" class="nice-input font-semibold" />
                        </div>
                    </div>
                    <div>
                        <label for="newClassSchedule" class="block text-[13px] font-semibold text-[#012970] mb-1">Jadwal &amp; Ruang Baru</label>
                        <select id="newClassSchedule" class="nice-select">
                            <option value="Jumat, 13.00 - 15.30 | R. Gedung F-301">Jumat, 13.00 - 15.30 | R. Gedung F-301</option>
                            <option value="Sabtu, 08.00 - 10.30 | R. Gedung F-302">Sabtu, 08.00 - 10.30 | R. Gedung F-302</option>
                        </select>
                    </div>
                    <div>
                        <label for="newClassLecturer" class="block text-[13px] font-semibold text-[#012970] mb-1">Dosen Pengampu</label>
                        <select id="newClassLecturer" class="nice-select">
                            @foreach($lecturers as $lec)
                                <option value="{{ $lec->name }}">{{ $lec->name }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div>
                    <label for="adminDecisionNote" class="block text-[13px] font-semibold text-[#012970] mb-1">Catatan Keputusan Resmi:</label>
                    <textarea id="adminDecisionNote" rows="2" class="nice-textarea">Kapasitas kuota mata kuliah telah ditambah +15 kursi. Mahasiswa dipersilakan mengisi KRS.</textarea>
                </div>

                <button type="button" onclick="executeAdminAction()" class="w-full py-2.5 px-4 btn-nice-primary text-[13px] flex items-center justify-center gap-2">
                    <x-icon name="check-badge" class="w-4 h-4" />
                    <span>Eksekusi Keputusan</span>
                </button>
            </div>
        </div>
    </div>

    <!-- 4. TAB 3: MANAJEMEN KELAS & LOG -->
    <div id="admView_courses" class="adm-view hidden mt-7 grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
        <div class="lg:col-span-8 nice-card mb-0!">
            <div class="nice-card-body">
                <h5 class="nice-card-title">Daftar Seluruh Kelas Aktif <span>| Pemantauan Kuota</span></h5>

                <div class="overflow-x-auto">
                    <table class="nice-table text-[13px]!">
                        <thead>
                            <tr>
                                <th>Kode &amp; Nama MK</th>
                                <th class="text-center!">Kelas</th>
                                <th class="text-center!">SKS</th>
                                <th>Dosen</th>
                                <th class="text-center!">Kapasitas</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($allCourses as $c)
                                @php $isFull = $c->enrolled >= $c->quota; @endphp
                                <tr>
                                    <td>
                                        <div class="font-bold text-[#012970]">{{ $c->name }}</div>
                                        <div class="text-[11px] text-[#4154f1] font-mono font-bold mt-0.5">{{ $c->code }} | {{ $c->schedule }}</div>
                                    </td>
                                    <td class="text-center">
                                        <span class="inline-flex px-2.5 py-0.5 rounded-[4px] font-bold text-xs badge-soft-primary">
                                            {{ $c->kelas }}
                                        </span>
                                    </td>
                                    <td class="text-center font-bold text-[#012970] font-mono">{{ $c->sks }}</td>
                                    <td class="text-[#444444]">{{ $c->lecturer }}</td>
                                    <td class="text-center font-mono font-bold {{ $isFull ? 'text-[#dc3545]' : 'text-[#012970]' }}">
                                        {{ $c->enrolled }}/{{ $c->quota }}
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <div class="lg:col-span-4 nice-card mb-0!">
            <div class="nice-card-body">
                <h5 class="nice-card-title">Rekam Jejak Admin Prodi <span>| Audit Log</span></h5>

                <div class="activity max-h-96 overflow-y-auto pr-1">
                    @forelse($logs as $log)
                        <div class="activity-item">
                            <div class="activite-label">{{ $log->created_at->diffForHumans(null, true) }}</div>
                            <span class="activity-badge bg-[#4154f1]"></span>
                            <div class="activity-content">
                                <strong class="text-[#012970] block text-[13px]">{{ $log->title }}</strong>
                                <span class="text-[#444444] text-[13px]">{{ $log->detail }}</span>
                            </div>
                        </div>
                    @empty
                        <div class="py-8 text-center text-[#899bbd] text-[13px]">Belum ada riwayat aktivitas.</div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
</section>
@endsection

@push('scripts')
<script>
    function switchAdminTab(tabName) {
        ['proposals', 'analysis', 'courses'].forEach(t => {
            const el = document.getElementById(`admView_${t}`);
            const btn = document.getElementById(`admNavBtn_${t}`);
            if (t === tabName) {
                if (el) el.classList.remove('hidden');
                if (btn) {
                    btn.classList.remove('btn-nice-outline');
                    btn.classList.add('btn-nice-primary');
                }
            } else {
                if (el) el.classList.add('hidden');
                if (btn) {
                    btn.classList.remove('btn-nice-primary');
                    btn.classList.add('btn-nice-outline');
                }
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
            <div class="flex items-center justify-between font-bold text-[#012970]">
                <span>Status Kelas: <span class="px-2 py-0.5 rounded badge-soft-primary">${kelas}</span></span>
                <span class="${enrolled >= quota ? 'text-[#dc3545]' : 'text-[#4154f1]'}">${enrolled} / ${quota} Kursi</span>
            </div>
            <div class="text-xs text-[#444444] mt-1">Kode: <strong class="font-mono">${code}</strong> | Sisa Kuota: <strong>${Math.max(0, quota - enrolled)} kursi</strong></div>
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
            labelQuota.className = 'p-3.5 rounded-[5px] border transition flex items-start gap-2.5 solution-option bg-[#f6f6fe] border-[#4154f1]';
            labelParallel.className = 'p-3.5 rounded-[5px] border transition flex items-start gap-2.5 solution-option bg-[#f6f9ff] border-[#ebeef4]';
        } else {
            addSection.classList.add('hidden');
            parallelSection.classList.remove('hidden');
            labelParallel.className = 'p-3.5 rounded-[5px] border transition flex items-start gap-2.5 solution-option bg-[#f6f6fe] border-[#4154f1]';
            labelQuota.className = 'p-3.5 rounded-[5px] border transition flex items-start gap-2.5 solution-option bg-[#f6f9ff] border-[#ebeef4]';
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
            confirmButtonColor: '#4154f1',
            cancelButtonColor: '#899bbd',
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
