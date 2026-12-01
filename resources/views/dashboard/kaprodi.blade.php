@extends('layouts.app', ['title' => 'Portal Kaprodi | SIAKAD KRS UTM'])

@section('content')
<div class="pagetitle flex flex-col md:flex-row md:items-center justify-between gap-4 animate-view">
    <div>
        <h1>Portal Kaprodi &mdash; {{ $user->name }}</h1>
        <nav aria-label="Breadcrumb">
            <ol class="nice-breadcrumb mb-0!">
                <li><a href="{{ route('dashboard') }}">Home</a></li>
                <li class="breadcrumb-sep">/</li>
                <li>Koordinator Program Studi S1 Teknik Informatika</li>
                <li class="breadcrumb-sep">/</li>
                <li class="active">NIP. <span class="font-mono">{{ $user->identifier }}</span></li>
            </ol>
        </nav>
    </div>
    <div class="flex items-center gap-2">
        <button type="button" onclick="switchKaprodiTab('quota')" class="px-4 py-2 btn-nice-primary text-[13px] inline-flex items-center gap-2">
            <x-icon name="arrow-trending-up" class="w-4 h-4" />
            <span>Evaluasi Permintaan Kuota Penuh</span>
        </button>
    </div>
</div>

<section class="section dashboard animate-view mt-4">
    <!-- 1. TOP KPI INFO CARDS -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">

        <!-- Card 1: Masa KRS -->
        <div class="nice-card info-card sales-card mb-0!">
            <div class="nice-card-body">
                <div class="flex items-center justify-between">
                    <h5 class="nice-card-title">Masa Pengisian KRS <span>| Ganjil</span></h5>
                    <button
                        type="button"
                        onclick="toggleMasaKrs()"
                        class="px-2.5 py-1 rounded-[4px] text-[11px] font-bold transition {{ $isKrsOpen ? 'badge-soft-warning hover:opacity-80' : 'badge-soft-success hover:opacity-80' }}"
                    >
                        {{ $isKrsOpen ? 'Tutup' : 'Buka' }}
                    </button>
                </div>
                <div class="flex items-center">
                    <div class="card-icon">
                        <x-icon name="key" class="w-7 h-7" />
                    </div>
                    <div class="ps-4">
                        <h6 class="{{ $isKrsOpen ? 'text-[#2eca6a]!' : 'text-[#ff771d]!' }} text-[22px]!">{{ $isKrsOpen ? 'DIBUKA' : 'DITUTUP' }}</h6>
                        <span class="text-[#899bbd] text-[12px] pt-1 block">Otoritas Kaprodi</span>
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

    <!-- 2. TAB 1: EVALUASI PERMINTAAN KUOTA PENUH -->
    <div id="kpView_quota" class="kp-view mt-7">
        <div class="nice-card">
            <div class="nice-card-body space-y-4">
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 border-b border-[#ebeef4] pb-2">
                    <div>
                        <h5 class="nice-card-title pb-1!">Evaluasi Permintaan Kuota Penuh</h5>
                        <p class="text-[12px] text-[#899bbd] m-0">&lt; 10 peminat: tambah kuota (+15) &middot; &ge; 10 peminat: buka kelas paralel</p>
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
                                    <span class="px-2.5 py-1 rounded-[4px] font-bold text-[11px] {{ $isPending ? 'badge-soft-warning' : ($qr->kaprodi_decision === 'rejected' ? 'badge-soft-danger' : 'badge-soft-success') }}">
                                        {{ $isPending ? 'Menunggu Evaluasi Kaprodi' : ($qr->kaprodi_decision === 'rejected' ? 'Ditolak' : 'Disetujui & Kuota Diperbarui') }}
                                    </span>
                                    <span class="text-[11px] font-mono text-[#919191]">{{ $qr->created_at->diffForHumans() }}</span>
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
                                    <button
                                        type="button"
                                        onclick="executeQuotaDecision('{{ $qr->id }}', 'tambah_kuota', '{{ addslashes($qr->course->name) }}', 15)"
                                        class="py-2 px-3.5 btn-nice-primary text-xs inline-flex items-center gap-1.5"
                                    >
                                        <x-icon name="plus-circle" class="w-4 h-4" />
                                        <span>Tambah Kuota (+15 Kursi)</span>
                                    </button>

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

    <!-- 3. TAB 2: VALIDASI JALUR MBKM -->
    <div id="kpView_mbkm" class="kp-view hidden mt-7">
        <div class="nice-card">
            <div class="nice-card-body space-y-4">
                <h5 class="nice-card-title">Validasi Konversi MBKM <span>| 20 SKS</span></h5>

                <div class="space-y-4">
                    @forelse($mbkmApplications as $mb)
                        @php $isPending = $mb->status === 'pending'; @endphp
                        <div class="p-5 rounded-[5px] border {{ $isPending ? 'border-[#dfe2fe] bg-[#f6f6fe]/60' : 'border-[#ebeef4] bg-[#f6f9ff]' }} space-y-3 text-[13px]">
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
                                <span class="px-2.5 py-1 rounded-[4px] font-bold text-[11px] shrink-0 {{ $mb->status === 'approved' ? 'badge-soft-success' : ($mb->status === 'rejected' ? 'badge-soft-danger' : 'badge-soft-primary') }}">
                                    {{ $mb->status === 'approved' ? 'Disahkan (20 SKS Diinput ke KRS)' : ($mb->status === 'rejected' ? 'Perlu Perbaikan' : 'Menunggu Validasi Kaprodi') }}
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
                                <div class="font-bold text-[#012970]">Rancangan 5 Mata Kuliah Ekivalensi / Konversi (20 SKS):</div>
                                <div class="grid grid-cols-1 sm:grid-cols-2 gap-2 text-xs">
                                    <div class="p-2.5 rounded-[4px] bg-white text-[#012970] border border-[#ebeef4]">MBKM501 | Praktik Industri Telekomunikasi &amp; Awan (4 SKS)</div>
                                    <div class="p-2.5 rounded-[4px] bg-white text-[#012970] border border-[#ebeef4]">MBKM502 | Proyek RPL Industri (6 SKS)</div>
                                    <div class="p-2.5 rounded-[4px] bg-white text-[#012970] border border-[#ebeef4]">MBKM503 | Analisis &amp; Arsitektur Sistem Terapan (4 SKS)</div>
                                    <div class="p-2.5 rounded-[4px] bg-white text-[#012970] border border-[#ebeef4]">MBKM504 | Komunikasi Profesional &amp; Budaya Kerja (3 SKS)</div>
                                    <div class="p-2.5 rounded-[4px] bg-white text-[#012970] border border-[#ebeef4] sm:col-span-2">MBKM505 | Etika Profesi &amp; Tata Kelola Digital (3 SKS)</div>
                                </div>
                            </div>

                            @if($mb->rejection_note)
                                <div class="p-3 rounded-[4px] bg-[#f8d7da] border border-[#f5c2c7] text-[#b02a37] text-xs">
                                    <strong>Catatan Perbaikan:</strong> {{ $mb->rejection_note }}
                                </div>
                            @endif

                            @if($isPending)
                                <div class="pt-3 border-t border-[#ebeef4] flex flex-wrap items-center gap-2">
                                    <button
                                        type="button"
                                        onclick="validateMbkmAction('{{ $mb->id }}', 'setuju', '{{ addslashes($mb->user->name) }}')"
                                        class="py-2 px-4 btn-nice-success text-xs inline-flex items-center gap-1.5"
                                    >
                                        <x-icon name="check-circle" class="w-4 h-4" />
                                        <span>Setujui &amp; Inputkan 20 SKS Konversi ke KRS</span>
                                    </button>
                                    <button
                                        type="button"
                                        onclick="promptRejectMbkm('{{ $mb->id }}', '{{ addslashes($mb->user->name) }}')"
                                        class="py-2 px-3.5 btn-nice-danger-soft text-xs"
                                    >
                                        Minta Perbaikan Berkas
                                    </button>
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

    <!-- 4. TAB 3: MANAJEMEN MASA KRS & MATA KULIAH -->
    <div id="kpView_krs_management" class="kp-view hidden mt-7 space-y-6">

        <div class="nice-card mb-0!">
            <div class="nice-card-body-padded flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                <div>
                    <h5 class="nice-card-title p-0!">Kendali Masa Pengisian KRS</h5>
                </div>
                <button
                    type="button"
                    onclick="toggleMasaKrs()"
                    class="px-5 py-2.5 text-xs font-bold inline-flex items-center gap-2 shrink-0 {{ $isKrsOpen ? 'btn-nice-warning' : 'btn-nice-success' }}"
                >
                    <x-icon name="key" class="w-4 h-4" />
                    <span>{{ $isKrsOpen ? 'Tutup Masa KRS' : 'Buka Masa KRS' }}</span>
                </button>
            </div>
        </div>

        <div class="nice-card mb-0!">
            <div class="nice-card-body space-y-4">
                <h5 class="nice-card-title border-b border-[#ebeef4] pb-3!">Tambah Mata Kuliah</h5>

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

                    <div class="grid grid-cols-1 sm:grid-cols-4 gap-4">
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
                            <select id="addMkDay" class="nice-select">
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
                                <input type="text" id="addMkStart" aria-label="Jam Mulai" value="09:30" class="nice-input text-center font-mono" />
                                <span class="text-[#899bbd]">-</span>
                                <input type="text" id="addMkEnd" aria-label="Jam Selesai" value="12:00" class="nice-input text-center font-mono" />
                            </div>
                        </div>
                        <div>
                            <label for="addMkRoom" class="block font-semibold text-[#012970] mb-1">Ruangan / Laboratorium</label>
                            <input type="text" id="addMkRoom" required value="Lab Rekayasa Perangkat Lunak" class="nice-input" />
                        </div>
                        <div>
                            <label for="addMkLecturer" class="block font-semibold text-[#012970] mb-1">Dosen Pengampu</label>
                            <input type="text" id="addMkLecturer" required value="Dr. Arik Kurniawati, S.Kom., M.T." class="nice-input" />
                        </div>
                    </div>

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
            <div class="nice-card-body">
                <h5 class="nice-card-title">Daftar Mata Kuliah</h5>
                <div class="overflow-x-auto">
                    <table class="nice-table">
                        <thead>
                            <tr>
                                <th>Kode &amp; Mata Kuliah</th>
                                <th class="text-center!">SKS</th>
                                <th>Kelas</th>
                                <th>Jadwal &amp; Ruang</th>
                                <th>Dosen Pengampu</th>
                                <th class="text-center!">Kapasitas</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($allCourses as $c)
                                <tr>
                                    <td>
                                        <div class="font-bold text-[#012970]">{{ $c->name }}</div>
                                        <div class="font-mono text-[11px] font-bold text-[#4154f1] mt-0.5">{{ $c->code }}</div>
                                    </td>
                                    <td class="text-center font-bold text-[#012970] font-mono">{{ $c->sks }}</td>
                                    <td>
                                        @if(str_contains($c->kelas, 'IF 7C'))
                                            <span class="inline-flex px-2.5 py-0.5 rounded-[4px] font-bold text-xs badge-soft-success">{{ $c->kelas }}</span>
                                        @else
                                            <span class="inline-flex px-2.5 py-0.5 rounded-[4px] font-bold text-xs badge-soft-primary">{{ $c->kelas }}</span>
                                        @endif
                                    </td>
                                    <td class="text-[#444444]">{{ $c->schedule }} ({{ $c->room }})</td>
                                    <td class="text-[#012970]">{{ $c->lecturer }}</td>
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

    <!-- 5. TAB 4: ANALISIS RUANG & DOSEN -->
    <div id="kpView_analysis" class="kp-view hidden mt-7">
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

    <!-- 6. TAB 5: LOG SISTEM & AUDIT -->
    <div id="kpView_logs" class="kp-view hidden mt-7">
        <div class="nice-card">
            <div class="nice-card-body space-y-4">
                <div class="flex items-center justify-between gap-3 border-b border-[#ebeef4] pb-2">
                    <h5 class="nice-card-title pb-1!">Audit Log Aktivitas Sistem &amp; Kaprodi <span>| {{ count($logs ?? []) }} Log</span></h5>
                </div>

                <div class="activity">
                    @forelse($logs ?? [] as $log)
                        <div class="activity-item">
                            <div class="activite-label">{{ $log->created_at->diffForHumans(null, true) }}</div>
                            <span class="activity-badge bg-[#4154f1]"></span>
                            <div class="activity-content">
                                <strong class="text-[#012970] text-[14px] block">{{ $log->title }}</strong>
                                <span class="text-[#444444] text-[13px]">{{ $log->detail }}</span>
                            </div>
                        </div>
                    @empty
                        <div class="py-10 text-center text-[#899bbd] text-[13px]">Belum ada riwayat aktivitas sistem.</div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
</section>

<script>
    function switchKaprodiTab(tab) {
        document.querySelectorAll('.kp-view').forEach(el => el.classList.add('hidden'));
        const targetView = document.getElementById('kpView_' + tab);
        if (targetView) targetView.classList.remove('hidden');

        if (typeof setSidebarNavActive === 'function') {
            setSidebarNavActive('kpNavBtn_' + tab);
        }
        if (typeof toggleMobileSidebar === 'function' && window.innerWidth < 1200) {
            toggleMobileSidebar(false);
        }
    }

    function toggleMasaKrs() {
        Swal.fire({
            title: 'Ubah Status Masa Pengisian KRS?',
            text: 'Perubahan status masa KRS akan divalidasi oleh Sistem SIAKAD dan disiarkan ke seluruh portal aktor.',
            icon: 'question',
            showCancelButton: true,
            confirmButtonColor: '#4154f1',
            cancelButtonColor: '#899bbd',
            confirmButtonText: 'Ya, Ubah Status',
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

    function executeQuotaDecision(requestId, action, courseName, addQuota) {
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

    function handleStoreCourse(e) {
        e.preventDefault();
        const id = document.getElementById('addMkId').value;
        const code = document.getElementById('addMkCode').value;
        const name = document.getElementById('addMkName').value;
        const sks = document.getElementById('addMkSks').value;
        const kelas = document.getElementById('addMkKelas').value;
        const quota = document.getElementById('addMkQuota').value;
        const is_mandatory = document.getElementById('addMkMandatory').value;
        const day = document.getElementById('addMkDay').value;
        const time_start = document.getElementById('addMkStart').value;
        const time_end = document.getElementById('addMkEnd').value;
        const room = document.getElementById('addMkRoom').value;
        const lecturer = document.getElementById('addMkLecturer').value;

        fetch('{{ route("kaprodi.store_course") }}', {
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
