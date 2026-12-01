<?php
$kaprodiUser = $users->first(fn($u) => in_array($u->role, ['kaprodi', 'admin']));
$dosenUser = $users->first(fn($u) => $u->role === 'dosen_wali');
$students = $users->filter(fn($u) => $u->role === 'mahasiswa');
?>
<!DOCTYPE html>
<html lang="id" class="h-full">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Masuk SIAKAD KRS | S1 Teknik Informatika UTM</title>

    <!-- Google Fonts: Open Sans, Nunito, Poppins (NiceAdmin Design System) + JetBrains Mono -->
    <link href="https://fonts.gstatic.com" rel="preconnect">
    <link href="https://fonts.googleapis.com/css?family=Open+Sans:300,300i,400,400i,600,600i,700,700i|Nunito:300,300i,400,400i,600,600i,700,700i|Poppins:300,300i,400,400i,500,500i,600,600i,700,700i" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=JetBrains+Mono:wght@400;600;700&display=swap" rel="stylesheet">

    <!-- SweetAlert2 Styles -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">

    <!-- Tailwind CSS via Vite -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-[#f6f9ff] text-[#444444] antialiased selection:bg-[#f6f6fe] selection:text-[#012970]">

    <main>
        <div class="max-w-6xl mx-auto px-4">
            <section class="min-h-screen flex flex-col items-center justify-center py-8">

                <!-- Centered NiceAdmin Logo Above Card (Section 3.3) -->
                <div class="flex flex-col items-center mb-6 text-center">
                    <a href="{{ route('login') }}" class="nice-logo justify-center mb-1.5">
                        <span class="nice-logo-mark">
                            <x-icon name="academic-cap" class="w-4 h-4" />
                        </span>
                        <span class="nice-logo-text">SIAKAD UTM</span>
                    </a>
                    <p class="text-[13px] font-semibold text-[#899bbd] m-0">
                        SIAKAD KRS Terintegrasi &middot; Universitas Trunojoyo Madura
                    </p>
                </div>

                <!-- Main NiceAdmin Card -->
                <div class="w-full nice-card overflow-hidden grid grid-cols-1 lg:grid-cols-12 mb-4! animate-view">

                    <!-- Left Panel: Process Lanes -->
                    <div class="lg:col-span-5 bg-[#f6f9ff] p-6 sm:p-8 flex flex-col justify-between space-y-6 border-b lg:border-b-0 lg:border-r border-[#ebeef4]">
                        <div class="space-y-5">
                            <div class="space-y-2">
                                <span class="inline-flex items-center px-2.5 py-1 rounded-[4px] bg-[#f6f6fe] text-[#4154f1] text-[11px] font-bold uppercase tracking-wider border border-[#ebeef4]">
                                    BPMN_SIAKAD_FIX
                                </span>
                                <h1 class="text-[22px] font-bold text-[#012970] leading-snug font-['Nunito',sans-serif] m-0">
                                    Sistem Pengambilan KRS &amp; <span class="text-[#4154f1]">Kapasitas Kelas</span>
                                </h1>
                            </div>

                            <!-- Process Lanes -->
                            <div class="space-y-2.5 text-xs">
                                <button type="button" onclick="selectActor('mahasiswa')" class="w-full text-left flex items-center gap-3 p-3 rounded-[5px] bg-white border border-[#ebeef4] hover:border-[#4154f1] transition group shadow-[0_0_15px_rgba(1,41,112,0.05)]">
                                    <div class="w-9 h-9 rounded-full bg-[#f6f6fe] text-[#4154f1] flex items-center justify-center shrink-0">
                                        <x-icon name="user" class="w-4 h-4" />
                                    </div>
                                    <div class="min-w-0 flex-1">
                                        <div class="font-bold text-[#012970] text-[13px] group-hover:text-[#4154f1] transition">Mahasiswa</div>
                                        <div class="text-[12px] text-[#899bbd] truncate">KRS Reguler, MBKM &amp; Bimbingan</div>
                                    </div>
                                </button>

                                <button type="button" onclick="selectActor('dosen_wali')" class="w-full text-left flex items-center gap-3 p-3 rounded-[5px] bg-white border border-[#ebeef4] hover:border-[#4154f1] transition group shadow-[0_0_15px_rgba(1,41,112,0.05)]">
                                    <div class="w-9 h-9 rounded-full bg-[#e0f8e9] text-[#2eca6a] flex items-center justify-center shrink-0">
                                        <x-icon name="clipboard-check" class="w-4 h-4" />
                                    </div>
                                    <div class="min-w-0 flex-1">
                                        <div class="font-bold text-[#012970] text-[13px] group-hover:text-[#4154f1] transition">Dosen Wali</div>
                                        <div class="text-[12px] text-[#899bbd] truncate">Jadwal Perwalian, Form &amp; ACC KRS</div>
                                    </div>
                                </button>

                                <button type="button" onclick="selectActor('kaprodi')" class="w-full text-left flex items-center gap-3 p-3 rounded-[5px] bg-white border border-[#ebeef4] hover:border-[#4154f1] transition group shadow-[0_0_15px_rgba(1,41,112,0.05)]">
                                    <div class="w-9 h-9 rounded-full bg-[#f6f6fe] text-[#4154f1] flex items-center justify-center shrink-0">
                                        <x-icon name="adjustments-horizontal" class="w-4 h-4" />
                                    </div>
                                    <div class="min-w-0 flex-1">
                                        <div class="font-bold text-[#012970] text-[13px] group-hover:text-[#4154f1] transition">Kaprodi</div>
                                        <div class="text-[12px] text-[#899bbd] truncate">Masa KRS, Kuota &amp; Validasi MBKM</div>
                                    </div>
                                </button>

                                <button type="button" onclick="selectActor('admin')" class="w-full text-left flex items-center gap-3 p-3 rounded-[5px] bg-white border border-[#ebeef4] hover:border-[#4154f1] transition group shadow-[0_0_15px_rgba(1,41,112,0.05)]">
                                    <div class="w-9 h-9 rounded-full bg-[#ffecdf] text-[#ff771d] flex items-center justify-center shrink-0">
                                        <x-icon name="shield-check" class="w-4 h-4" />
                                    </div>
                                    <div class="min-w-0 flex-1">
                                        <div class="font-bold text-[#012970] text-[13px] group-hover:text-[#4154f1] transition">Admin Prodi</div>
                                        <div class="text-[12px] text-[#899bbd] truncate">Jadwal, Ruang &amp; Data Master</div>
                                    </div>
                                </button>
                            </div>
                        </div>
                    </div>

                    <!-- Right Panel: Actor Authentication Workspace -->
                    <div class="lg:col-span-7 p-6 sm:p-8 flex flex-col justify-between space-y-5 bg-white">
                        <div class="space-y-4">
                            <div>
                                <h2 class="nice-card-title pt-0! pb-0!">
                                    Masuk ke Portal
                                </h2>
                            </div>

                            @if(session('status'))
                                <div role="status" class="flex items-center gap-2.5 px-4 py-3 rounded-[4px] bg-[#e0f8e9] border border-[#b8f0cd] text-[#198754] text-[13px] font-semibold">
                                    <x-icon name="check-circle" class="w-4 h-4 shrink-0" />
                                    <span>{{ session('status') }}</span>
                                </div>
                            @endif

                            <!-- 1. ACTOR TABS -->
                            <div class="nav-tabs-bordered" role="tablist" aria-label="Pilih Peran Aktor">
                                <button type="button" role="tab" aria-selected="true" id="tab_mahasiswa" onclick="selectActor('mahasiswa')" class="actor-tab nav-link active">
                                    Mahasiswa
                                </button>
                                <button type="button" role="tab" aria-selected="false" id="tab_dosen_wali" onclick="selectActor('dosen_wali')" class="actor-tab nav-link">
                                    Dosen Wali
                                </button>
                                <button type="button" role="tab" aria-selected="false" id="tab_kaprodi" onclick="selectActor('kaprodi')" class="actor-tab nav-link">
                                    Kaprodi
                                </button>
                                <button type="button" role="tab" aria-selected="false" id="tab_admin" onclick="selectActor('admin')" class="actor-tab nav-link">
                                    Admin
                                </button>
                            </div>

                            <!-- 2. ACTIVE ACTOR DETAILS -->
                            <div id="actorInfoCard" class="p-3.5 rounded-[5px] bg-[#f6f9ff] border border-[#ebeef4] flex items-center gap-3.5">
                                <div id="actorAvatar" class="w-10 h-10 rounded-full bg-[#4154f1] text-white flex items-center justify-center font-bold text-sm shrink-0 font-['Nunito',sans-serif]">
                                    AM
                                </div>
                                <div class="min-w-0">
                                    <div class="flex flex-wrap items-center gap-2">
                                        <h3 id="actorName" class="font-bold text-[14px] text-[#012970] m-0">Ahmad Maulana Ishaq</h3>
                                        <span id="actorBadge" class="text-[10px] font-bold px-2 py-0.5 rounded badge-soft-primary">MAHASISWA</span>
                                    </div>
                                    <p id="actorMeta" class="text-[12px] text-[#798eb3] mt-0.5 font-mono mb-0 truncate">
                                        NIM: 240411100157 | Kelas IF 7B | Semester 5
                                    </p>
                                </div>
                            </div>

                            <!-- 3. MAHASISWA SUB-SELECTOR -->
                            <div id="studentSubSelector" class="space-y-2">
                                <div class="text-xs font-bold text-[#012970]">
                                    Pilih Mahasiswa:
                                </div>
                                <div class="grid grid-cols-1 sm:grid-cols-3 gap-2">
                                    @foreach($students as $st)
                                        <button type="button" onclick="selectStudent('{{ $st->email }}', '{{ addslashes($st->name) }}', '{{ $st->identifier }}', '{{ $st->initials ?? 'M' }}')"
                                            class="student-pill text-left p-2.5 rounded-[4px] border {{ $st->identifier == '240411100157' ? 'border-[#4154f1] bg-[#f6f6fe]' : 'border-[#ebeef4] bg-white' }} hover:border-[#4154f1] transition"
                                            data-email="{{ $st->email }}">
                                            <div class="font-bold text-xs text-[#012970] truncate">{{ $st->name }}</div>
                                            <div class="text-[11px] text-[#899bbd] font-mono mt-0.5">{{ $st->identifier }}</div>
                                        </button>
                                    @endforeach
                                </div>
                            </div>

                            <!-- 4. MANUAL AUTHENTICATION FORM -->
                            <form action="{{ route('login.post') }}" method="POST" id="mainLoginForm" class="space-y-3.5 needs-validation" novalidate>
                                @csrf

                                <div>
                                    <label for="inputEmail" class="block text-[13px] font-semibold text-[#012970] mb-1">
                                        Email (<span id="emailLabelRole">Mahasiswa</span>)
                                    </label>
                                    <div class="relative">
                                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-[#899bbd]">
                                            <x-icon name="envelope" class="w-4 h-4" />
                                        </div>
                                        <input
                                            type="email"
                                            id="inputEmail"
                                            name="email"
                                            required
                                            autocomplete="email"
                                            value="{{ old('email', '240411100157@student.trunojoyo.ac.id') }}"
                                            placeholder="email@trunojoyo.ac.id"
                                            class="nice-input pl-9! font-mono text-[13px]!"
                                        />
                                    </div>
                                    @error('email')
                                        <p class="text-xs text-[#dc3545] mt-1 font-semibold" role="alert">{{ $message }}</p>
                                    @enderror
                                </div>

                                <div>
                                    <label for="inputPassword" class="block text-[13px] font-semibold text-[#012970] mb-1">
                                        Kata Sandi
                                    </label>
                                    <div class="relative">
                                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-[#899bbd]">
                                            <x-icon name="lock-closed" class="w-4 h-4" />
                                        </div>
                                        <input
                                            type="password"
                                            id="inputPassword"
                                            name="password"
                                            required
                                            autocomplete="current-password"
                                            value="utm2026"
                                            placeholder="Masukkan kata sandi"
                                            class="nice-input pl-9! pr-10! font-mono text-[13px]!"
                                        />
                                        <button type="button" onclick="togglePasswordVisibility()" class="absolute inset-y-0 right-0 px-3 flex items-center text-[#899bbd] hover:text-[#4154f1]" title="Lihat atau sembunyikan kata sandi" aria-label="Lihat atau sembunyikan kata sandi">
                                            <span id="eyeOpenWrap"><x-icon name="eye" class="w-4 h-4" /></span>
                                            <span id="eyeSlashWrap" class="hidden"><x-icon name="eye-slash" class="w-4 h-4" /></span>
                                        </button>
                                    </div>
                                </div>

                                <div class="pt-1">
                                    <button type="submit" class="w-full py-2.5 px-4 btn-nice-primary text-[13px] flex items-center justify-center gap-2">
                                        <span id="btnSubmitText">Masuk sebagai Mahasiswa</span>
                                    </button>
                                </div>
                            </form>

                            <!-- 5. CHEATSHEET TABLE -->
                            <div class="pt-3 border-t border-[#ebeef4] space-y-2">
                                <div class="text-[13px] font-bold text-[#012970]">
                                    Akun Pengujian
                                </div>

                                <div class="overflow-x-auto rounded-[4px] border border-[#ebeef4]">
                                    <table class="nice-table text-[12px]!">
                                        <thead>
                                            <tr>
                                                <th class="py-2! px-3!">Peran</th>
                                                <th class="py-2! px-3!">Nama Pengguna</th>
                                                <th class="py-2! px-3!">Email Resmi</th>
                                                <th class="py-2! px-2! text-center!">Password</th>
                                                <th class="py-2! px-2! text-center!">Aksi</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <tr>
                                                <td class="py-2! px-3!"><span class="inline-flex px-2 py-0.5 rounded font-bold text-[11px] badge-soft-primary">Mahasiswa</span></td>
                                                <td class="py-2! px-3! font-semibold text-[#012970]">Ahmad Maulana Ishaq</td>
                                                <td class="py-2! px-3! font-mono text-[11px] text-[#4154f1]">240411100157@student.trunojoyo.ac.id</td>
                                                <td class="py-2! px-2! text-center font-mono font-bold text-[#444444]">utm2026</td>
                                                <td class="py-2! px-2! text-center">
                                                    <button type="button" onclick="selectActor('mahasiswa', '240411100157@student.trunojoyo.ac.id')" class="px-2.5 py-1 btn-nice-primary text-[11px]">Pilih</button>
                                                </td>
                                            </tr>
                                            <tr>
                                                <td class="py-2! px-3!"><span class="inline-flex px-2 py-0.5 rounded font-bold text-[11px] badge-soft-primary">Mahasiswa</span></td>
                                                <td class="py-2! px-3! font-semibold text-[#012970]">Muhammad Ali Murtadho</td>
                                                <td class="py-2! px-3! font-mono text-[11px] text-[#4154f1]">240411100119@student.trunojoyo.ac.id</td>
                                                <td class="py-2! px-2! text-center font-mono font-bold text-[#444444]">utm2026</td>
                                                <td class="py-2! px-2! text-center">
                                                    <button type="button" onclick="selectActor('mahasiswa', '240411100119@student.trunojoyo.ac.id')" class="px-2.5 py-1 btn-nice-primary text-[11px]">Pilih</button>
                                                </td>
                                            </tr>
                                            <tr>
                                                <td class="py-2! px-3!"><span class="inline-flex px-2 py-0.5 rounded font-bold text-[11px] badge-soft-success">Dosen Wali</span></td>
                                                <td class="py-2! px-3! font-semibold text-[#012970]">Dr. RIKA YUNITARINI ST., MT.</td>
                                                <td class="py-2! px-3! font-mono text-[11px] text-[#198754]">rika.yunitarini@trunojoyo.ac.id</td>
                                                <td class="py-2! px-2! text-center font-mono font-bold text-[#444444]">dosen2026</td>
                                                <td class="py-2! px-2! text-center">
                                                    <button type="button" onclick="selectActor('dosen_wali')" class="px-2.5 py-1 btn-nice-success text-[11px]">Pilih</button>
                                                </td>
                                            </tr>
                                            <tr>
                                                <td class="py-2! px-3!"><span class="inline-flex px-2 py-0.5 rounded font-bold text-[11px] badge-soft-primary">Kaprodi</span></td>
                                                <td class="py-2! px-3! font-semibold text-[#012970]">Dr. Arik Kurniawati, S.Kom., M.T.</td>
                                                <td class="py-2! px-3! font-mono text-[11px] text-[#4154f1]">kaprodi.informatika@trunojoyo.ac.id</td>
                                                <td class="py-2! px-2! text-center font-mono font-bold text-[#444444]">kaprodi2026</td>
                                                <td class="py-2! px-2! text-center">
                                                    <button type="button" onclick="selectActor('kaprodi')" class="px-2.5 py-1 btn-nice-navy text-[11px]">Pilih</button>
                                                </td>
                                            </tr>
                                            <tr>
                                                <td class="py-2! px-3!"><span class="inline-flex px-2 py-0.5 rounded font-bold text-[11px] badge-soft-warning">Admin</span></td>
                                                <td class="py-2! px-3! font-semibold text-[#012970]">Administrator Prodi BAAK</td>
                                                <td class="py-2! px-3! font-mono text-[11px] text-[#c75307]">admin.informatika@trunojoyo.ac.id</td>
                                                <td class="py-2! px-2! text-center font-mono font-bold text-[#444444]">admin2026</td>
                                                <td class="py-2! px-2! text-center">
                                                    <button type="button" onclick="selectActor('admin')" class="px-2.5 py-1 btn-nice-warning text-[11px]">Pilih</button>
                                                </td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Credits Block Below Card -->
                <div class="credits text-[13px] text-[#899bbd] text-center">
                    S1 Teknik Informatika &middot; Universitas Trunojoyo Madura
                </div>

            </section>
        </div>
    </main>

    <!-- SweetAlert2 Script -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11" defer></script>

    <!-- Scripts for Dynamic Actor Switching & Autofill -->
    <script>
        const actors = {
            'mahasiswa': {
                name: 'Ahmad Maulana Ishaq',
                badge: 'MAHASISWA',
                badgeClass: 'badge-soft-primary',
                meta: 'NIM: 240411100157 | Kelas IF 7B | Semester 5',
                focus: 'Skenario: Mata kuliah AI penuh (40/40) & pengajuan permintaan kuota SIAKAD',
                email: '240411100157@student.trunojoyo.ac.id',
                password: 'utm2026',
                initials: 'AM',
                roleLabel: 'Mahasiswa'
            },
            'dosen_wali': {
                name: 'Dr. RIKA YUNITARINI ST., MT.',
                badge: 'DOSEN WALI',
                badgeClass: 'badge-soft-success',
                meta: 'NIP: 198306072006042001 | Koordinator Bimbingan Perwalian IF 7B',
                focus: 'Skenario: Penjadwalan perwalian SIAKAD, verifikasi form bimbingan, & ACC KRS',
                email: 'rika.yunitarini@trunojoyo.ac.id',
                password: 'dosen2026',
                initials: 'RY',
                roleLabel: 'Dosen Wali'
            },
            'kaprodi': {
                name: 'Dr. Arik Kurniawati, S.Kom., M.T.',
                badge: 'KAPRODI',
                badgeClass: 'badge-soft-primary',
                meta: 'NIP: 197905142005012002 | Koordinator Program Studi S1 Teknik Informatika',
                focus: 'Skenario: Buka masa KRS, evaluasi kuota (+15/Paralel IF 7C), & konversi 20 SKS MBKM',
                email: 'kaprodi.informatika@trunojoyo.ac.id',
                password: 'kaprodi2026',
                initials: 'AK',
                roleLabel: 'Kaprodi'
            },
            'admin': {
                name: 'Dr. Arik Kurniawati, S.Kom., M.T. (Admin Prodi)',
                badge: 'ADMIN PRODI',
                badgeClass: 'badge-soft-warning',
                meta: 'NIP: 197905142005012002 | Administrator BAAK & Tata Usaha Prodi',
                focus: 'Skenario: Pengelolaan katalog jadwal, ruang kelas, dan data induk SIAKAD',
                email: 'admin.informatika@trunojoyo.ac.id',
                password: 'admin2026',
                initials: 'AD',
                roleLabel: 'Admin BAAK'
            }
        };

        let currentActiveRole = 'mahasiswa';

        function selectActor(roleKey, specificEmail = null) {
            currentActiveRole = roleKey;

            document.querySelectorAll('.actor-tab').forEach(tab => {
                tab.classList.remove('active');
                tab.setAttribute('aria-selected', 'false');
            });
            const activeTab = document.getElementById('tab_' + roleKey);
            if (activeTab) {
                activeTab.classList.add('active');
                activeTab.setAttribute('aria-selected', 'true');
            }

            const data = actors[roleKey];
            if (!data) return;

            const studentSub = document.getElementById('studentSubSelector');
            if (roleKey === 'mahasiswa') {
                studentSub.classList.remove('hidden');
            } else {
                studentSub.classList.add('hidden');
            }

            document.getElementById('actorAvatar').textContent = data.initials;
            document.getElementById('actorName').textContent = data.name;
            const badgeEl = document.getElementById('actorBadge');
            badgeEl.textContent = data.badge;
            badgeEl.className = 'text-[10px] font-bold px-2 py-0.5 rounded ' + data.badgeClass;
            document.getElementById('actorMeta').textContent = data.meta;

            const emailInput = document.getElementById('inputEmail');
            const passInput = document.getElementById('inputPassword');
            const targetEmail = specificEmail || data.email;
            emailInput.value = targetEmail;
            passInput.value = data.password;

            document.getElementById('emailLabelRole').textContent = data.roleLabel;
            document.getElementById('btnSubmitText').textContent = 'Masuk sebagai ' + data.roleLabel;

            if (roleKey === 'mahasiswa' && specificEmail) {
                document.querySelectorAll('.student-pill').forEach(p => {
                    if (p.getAttribute('data-email') === specificEmail) {
                        p.classList.add('border-[#4154f1]', 'bg-[#f6f6fe]');
                        p.classList.remove('border-[#ebeef4]', 'bg-white');
                    } else {
                        p.classList.remove('border-[#4154f1]', 'bg-[#f6f6fe]');
                        p.classList.add('border-[#ebeef4]', 'bg-white');
                    }
                });
            }
        }

        function selectStudent(email, name, nim, initials) {
            document.getElementById('actorName').textContent = name;
            document.getElementById('actorAvatar').textContent = initials;
            document.getElementById('actorMeta').textContent = `NIM: ${nim} | Kelas IF 7B | Semester 5`;
            document.getElementById('inputEmail').value = email;
            document.getElementById('inputPassword').value = 'utm2026';

            document.querySelectorAll('.student-pill').forEach(p => {
                if (p.getAttribute('data-email') === email) {
                    p.classList.add('border-[#4154f1]', 'bg-[#f6f6fe]');
                    p.classList.remove('border-[#ebeef4]', 'bg-white');
                } else {
                    p.classList.remove('border-[#4154f1]', 'bg-[#f6f6fe]');
                    p.classList.add('border-[#ebeef4]', 'bg-white');
                }
            });
        }

        function autofillCurrentActor() {
            selectActor(currentActiveRole);
            if (typeof Swal !== 'undefined') {
                Swal.fire({
                    icon: 'info',
                    title: 'Kredensial Dimuat',
                    text: 'Email dan kata sandi aktor ' + actors[currentActiveRole].name + ' telah dimuat ke form input.',
                    timer: 1300,
                    showConfirmButton: false
                });
            }
        }

        function togglePasswordVisibility() {
            const passInput = document.getElementById('inputPassword');
            const eyeOpen = document.getElementById('eyeOpenWrap');
            const eyeSlash = document.getElementById('eyeSlashWrap');
            if (passInput.type === 'password') {
                passInput.type = 'text';
                eyeOpen.classList.add('hidden');
                eyeSlash.classList.remove('hidden');
            } else {
                passInput.type = 'password';
                eyeOpen.classList.remove('hidden');
                eyeSlash.classList.add('hidden');
            }
        }

        // NiceAdmin Form Validation pattern (.needs-validation -> .was-validated)
        document.getElementById('mainLoginForm')?.addEventListener('submit', function (event) {
            if (!this.checkValidity()) {
                event.preventDefault();
                event.stopPropagation();
            }
            this.classList.add('was-validated');
        });
    </script>
</body>
</html>
