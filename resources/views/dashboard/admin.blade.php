@extends('layouts.app', ['title' => 'Portal Admin Akademik | SIAKAD KRS UTM'])

@section('content')
<section class="section dashboard animate-view">
    <!-- TAB 1: KENDALI MASA PENGISIAN KRS (Admin Authority + Auto-ACC on Close) -->
    <div id="admView_krs_period" class="adm-view space-y-6">
        <div class="pagetitle flex flex-col md:flex-row md:items-center justify-between gap-4">
            <div>
                <h1>Portal Admin Akademik &mdash; {{ $user->name }}</h1>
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
        </div>

        <!-- TOP KPI INFO CARDS (Only in Kendali Masa KRS tab) -->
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
                            <span class="text-[#51678f] text-[12px] pt-1 block">Otoritas Admin Akademik</span>
                        </div>
                    </div>
                </div>
            </div>

            <div class="nice-card info-card revenue-card mb-0!">
                <div class="nice-card-body">
                    <h5 class="nice-card-title">Status ACC Mahasiswa <span>| {{ $stats['total_students'] }} Mhs</span></h5>
                    <div class="flex items-center">
                        <div class="card-icon">
                            <x-icon name="check-circle" class="w-7 h-7" />
                        </div>
                        <div class="ps-4">
                            <h6 class="tabular-nums">{{ $stats['approved_krs'] }}</h6>
                            <span class="text-[#ff771d] text-[13px] font-bold pt-1">{{ $stats['unapproved_krs'] }} Belum ACC</span>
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
                            <h6 class="tabular-nums">{{ $stats['total_classes'] }}</h6>
                            <span class="text-[#dc3545] text-[13px] font-bold pt-1">{{ $stats['full_classes'] }} Penuh</span>
                            <span class="text-[#899bbd] text-[13px] pt-1 ps-1">kelas</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Kendali Masa KRS Card -->
        <div class="nice-card mb-0!">
            <div class="nice-card-body-padded flex flex-col md:flex-row md:items-center justify-between gap-4">
                <div class="space-y-1">
                    <h5 class="nice-card-title p-0!">Kendali Pembukaan &amp; Penutupan Masa Pengisian KRS</h5>
                    <p class="text-[13px] text-[#444444] m-0">
                        Admin menentukan kapan masa pengisian KRS dibuka dan ditutup. Apabila masa pengisian KRS <strong>ditutup/berakhir</strong>, seluruh KRS mahasiswa yang belum di-ACC akan <strong>ter-ACC otomatis oleh sistem</strong>.
                    </p>
                </div>
                <button
                    type="button"
                    onclick="toggleMasaKrsAdmin()"
                    class="px-5 py-2.5 text-xs font-bold inline-flex items-center gap-2 shrink-0 {{ $isKrsOpen ? 'btn-nice-warning' : 'btn-nice-success' }}"
                >
                    <x-icon name="key" class="w-4 h-4" />
                    <span>{{ $isKrsOpen ? 'Tutup Masa KRS (Auto-ACC)' : 'Buka Masa Pengisian KRS' }}</span>
                </button>
            </div>
        </div>

        <!-- Monitoring KRS Mahasiswa -->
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
                            @foreach($students as $st)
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

    <!-- TAB 2: JADWAL & MATA KULIAH -->
    <div id="admView_courses" class="adm-view hidden space-y-6">
        <div class="pagetitle">
            <h1>Jadwal &amp; Mata Kuliah Perkuliahan</h1>
            <nav aria-label="Breadcrumb">
                <ol class="nice-breadcrumb mb-0!">
                    <li><a href="{{ route('dashboard') }}">Home</a></li>
                    <li class="breadcrumb-sep">/</li>
                    <li class="active">Jadwal &amp; Mata Kuliah</li>
                </ol>
            </nav>
        </div>

        <!-- Form Penjadwalan Awal Mata Kuliah oleh Admin -->
        <div class="nice-card mb-0!">
            <div class="nice-card-body space-y-4">
                <div class="border-b border-[#ebeef4] pb-3">
                    <h5 class="nice-card-title p-0!">Tambah Mata Kuliah &amp; Jadwal Awal</h5>
                    <p class="text-xs text-[#51678f] m-0 mt-0.5">Admin menyusun jadwal perkuliahan dari awal semester. Sistem memeriksa bentrok ruangan dan menampilkan opsi ruangan yang tersedia.</p>
                </div>

                <form onsubmit="handleAdminStoreCourse(event)" class="space-y-4 text-[13px]">
                    <div class="grid grid-cols-1 sm:grid-cols-4 gap-4">
                        <div>
                            <label for="admMkId" class="block font-semibold text-[#012970] mb-1">ID Unik MK</label>
                            <input type="text" id="admMkId" required placeholder="Contoh: MK21" class="nice-input font-mono" />
                        </div>
                        <div>
                            <label for="admMkCode" class="block font-semibold text-[#012970] mb-1">Kode Mata Kuliah</label>
                            <input type="text" id="admMkCode" required placeholder="Contoh: IF24521" class="nice-input font-mono" />
                        </div>
                        <div class="sm:col-span-2">
                            <label for="admMkName" class="block font-semibold text-[#012970] mb-1">Nama Mata Kuliah</label>
                            <input type="text" id="admMkName" required placeholder="Contoh: Sistem Terdistribusi" class="nice-input" />
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-4 gap-4">
                        <div>
                            <label for="admMkSks" class="block font-semibold text-[#012970] mb-1">Bobot SKS</label>
                            <input type="number" id="admMkSks" min="1" max="6" required value="3" class="nice-input" />
                        </div>
                        <div>
                            <label for="admMkKelas" class="block font-semibold text-[#012970] mb-1">Rombel Kelas</label>
                            <input type="text" id="admMkKelas" required value="IF 7A" class="nice-input" />
                        </div>
                        <div>
                            <label for="admMkQuota" class="block font-semibold text-[#012970] mb-1">Kapasitas Kursi (Kuota)</label>
                            <input type="number" id="admMkQuota" min="10" max="100" required value="40" class="nice-input" />
                        </div>
                        <div>
                            <label for="admMkMandatory" class="block font-semibold text-[#012970] mb-1">Sifat Mata Kuliah</label>
                            <select id="admMkMandatory" class="nice-select">
                                <option value="1">Wajib</option>
                                <option value="0">Pilihan</option>
                            </select>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-4 gap-4">
                        <div>
                            <label for="admMkDay" class="block font-semibold text-[#012970] mb-1">Hari</label>
                            <select id="admMkDay" onchange="updateAdminRoomAvailability()" class="nice-select">
                                <option value="Senin">Senin</option>
                                <option value="Selasa">Selasa</option>
                                <option value="Rabu">Rabu</option>
                                <option value="Kamis">Kamis</option>
                                <option value="Jumat">Jumat</option>
                            </select>
                        </div>
                        <div>
                            <label for="admMkStart" class="block font-semibold text-[#012970] mb-1">Jam Mulai - Selesai</label>
                            <div class="flex items-center gap-1">
                                <input type="time" id="admMkStart" aria-label="Jam Mulai" value="07:30" onchange="updateAdminRoomAvailability()" class="nice-input text-center font-mono" />
                                <span class="text-[#899bbd]">-</span>
                                <input type="time" id="admMkEnd" aria-label="Jam Selesai" value="10:00" onchange="updateAdminRoomAvailability()" class="nice-input text-center font-mono" />
                            </div>
                        </div>
                        <div>
                            <label for="admMkRoom" class="block font-semibold text-[#012970] mb-1">Ruangan / Laboratorium</label>
                            @php
                                $admRoomOptions = $rooms->pluck('name')->merge($allCourses->pluck('room'))->unique()->sort()->values();
                            @endphp
                            <select id="admMkRoom" required onchange="updateAdminRoomAvailability(false)" class="nice-select">
                                @foreach($admRoomOptions as $roomName)
                                    <option value="{{ $roomName }}">{{ $roomName }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label for="admMkLecturer" class="block font-semibold text-[#012970] mb-1">Dosen Pengampu</label>
                            <input type="text" id="admMkLecturer" required value="Dr. RIKA YUNITARINI ST., MT." class="nice-input" />
                        </div>
                    </div>

                    <div id="admMkRoomStatus" class="p-3 rounded-[5px] text-xs border"></div>

                    <div class="pt-1">
                        <button type="submit" class="py-2.5 px-5 btn-nice-primary text-[13px] inline-flex items-center gap-1.5">
                            <x-icon name="plus" class="w-4 h-4" />
                            <span>Simpan Jadwal &amp; Mata Kuliah</span>
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <div class="nice-card mb-0!">
            <div class="nice-card-body">
                <h5 class="nice-card-title">Daftar Seluruh Kelas Aktif <span>| Pemantauan Kuota</span></h5>
                <div class="overflow-x-auto">
                    <table class="nice-table text-[13px]!">
                        <thead>
                            <tr>
                                <th>Kode &amp; Nama MK</th>
                                <th class="text-center!">Kelas</th>
                                <th class="text-center!">SKS</th>
                                <th>Jadwal &amp; Ruang</th>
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
                                        <div class="text-[11px] text-[#4154f1] font-mono font-bold mt-0.5">{{ $c->code }}</div>
                                    </td>
                                    <td class="text-center">
                                        <span class="inline-flex px-2.5 py-0.5 rounded-[4px] font-bold text-xs {{ str_contains($c->kelas, 'IF 7C') ? 'badge-soft-success' : 'badge-soft-primary' }}">
                                            {{ $c->kelas }}
                                        </span>
                                    </td>
                                    <td class="text-center font-bold text-[#012970] font-mono">{{ $c->sks }}</td>
                                    <td class="text-[#444444]">{{ $c->schedule }} ({{ $c->room }})</td>
                                    <td class="text-[#012970]">{{ $c->lecturer }}</td>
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
    </div>

</section>
@endsection

@php
    $adminSchedulesJson = $allCourses->map(fn($c) => [
        'code' => $c->code,
        'name' => $c->name,
        'kelas' => $c->kelas,
        'day' => $c->day,
        'time_start' => $c->time_start,
        'time_end' => $c->time_end,
        'room' => $c->room,
    ])->values();
@endphp

@push('scripts')
<script>
    const adminCoursesSchedule = @json($adminSchedulesJson);

    function updateAdminRoomAvailability(autoSelectFree = true) {
        const dayEl = document.getElementById('admMkDay');
        const startEl = document.getElementById('admMkStart');
        const endEl = document.getElementById('admMkEnd');
        const roomEl = document.getElementById('admMkRoom');
        const statusEl = document.getElementById('admMkRoomStatus');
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
        adminCoursesSchedule.forEach(c => {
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
            const buttonsHtml = freeRooms.map(r => `<button type="button" onclick="selectAdminRoom('${r.replace(/'/g, "\\'")}')" class="px-2 py-0.5 rounded bg-white border border-[#198754] text-[#146c43] font-semibold hover:bg-[#d1e7dd]">${r}</button>`).join(' ');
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

    function selectAdminRoom(roomName) {
        const roomEl = document.getElementById('admMkRoom');
        if (roomEl) {
            roomEl.value = roomName;
            updateAdminRoomAvailability(false);
        }
    }

    document.addEventListener('DOMContentLoaded', () => updateAdminRoomAvailability());

    function handleAdminStoreCourse(e) {
        e.preventDefault();
        const id = document.getElementById('admMkId').value;
        const code = document.getElementById('admMkCode').value;
        const name = document.getElementById('admMkName').value;
        const sks = document.getElementById('admMkSks').value;
        const kelas = document.getElementById('admMkKelas').value;
        const quota = document.getElementById('admMkQuota').value;
        const is_mandatory = document.getElementById('admMkMandatory').value;
        const day = document.getElementById('admMkDay').value;
        const time_start = document.getElementById('admMkStart').value;
        const time_end = document.getElementById('admMkEnd').value;
        const room = document.getElementById('admMkRoom').value;
        const lecturer = document.getElementById('admMkLecturer').value;

        fetch('{{ route("admin.store_course") }}', {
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
                    title: 'Jadwal & Mata Kuliah Disimpan!',
                    text: data.message,
                    confirmButtonColor: '#4154f1'
                }).then(() => window.location.reload());
            } else {
                Swal.fire('Gagal!', data.message || 'Periksa kembali isian jadwal dan ruangan.', 'error');
            }
        });
    }
    function switchAdminTab(tabName) {
        document.querySelectorAll('.adm-view').forEach(el => el.classList.add('hidden'));
        const target = document.getElementById(`admView_${tabName}`);
        if (target) target.classList.remove('hidden');

        if (typeof setSidebarNavActive === 'function') {
            setSidebarNavActive(`admNavBtn_${tabName}`);
        }
        if (typeof toggleMobileSidebar === 'function' && window.innerWidth < 1200) {
            toggleMobileSidebar(false);
        }
    }

    function toggleMasaKrsAdmin() {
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
                fetch('{{ route("admin.toggle_krs") }}', {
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
</script>
@endpush
