<?php
$kaprodiUser = $users->first(fn($u) => in_array($u->role, ['kaprodi', 'admin']));
$dosenUser = $users->first(fn($u) => $u->role === 'dosen_wali');
$students = $users->filter(fn($u) => $u->role === 'mahasiswa');
$himatifUser = $users->first(fn($u) => $u->role === 'himatif');
?>
<!DOCTYPE html>
<html lang="id" class="h-full">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Masuk SIAKAD KRS | S1 Teknik Informatika UTM</title>

    <!-- Google Fonts: SN Pro (Headlines), Inter (Body) & JetBrains Mono -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=JetBrains+Mono:wght@400;600&family=SN+Pro:wght@600;700;800;900&display=swap" rel="stylesheet">

    <!-- SweetAlert2 Styles -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">

    <!-- Tailwind CSS via Vite -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <!-- Init Theme early -->
    <script>
        if (localStorage.getItem('theme') === 'dark' || (!('theme' in localStorage) && window.matchMedia('(prefers-color-scheme: dark)').matches)) {
            document.documentElement.classList.add('dark');
        } else {
            document.documentElement.classList.remove('dark');
        }
    </script>
</head>
<body class="ambient-light-bg min-h-screen p-4 sm:p-6 lg:p-8 flex items-center justify-center text-[#151531] dark:text-[#F8F9FA] antialiased selection:bg-[#E1E1FD] selection:text-[#151531]">

    <main class="max-w-6xl w-full surface-card june-hero-glow rounded-3xl overflow-hidden grid grid-cols-1 lg:grid-cols-12 animate-view">

        <!-- Left Side: June Light Canvas + Subtle Grid Navigation/Overview Panel -->
        <div class="lg:col-span-5 bg-[#F7F7F8] dark:bg-[#13132E] june-grid-bg p-6 sm:p-8 flex flex-col justify-between space-y-6 border-b lg:border-b-0 lg:border-r border-[#EAECEF] dark:border-[#2A2A63]">

            <div class="space-y-5">
                <!-- University Header -->
                <div class="flex items-center gap-3">
                    <div class="w-11 h-11 rounded-xl bg-[#6868F7] text-white flex items-center justify-center shrink-0 shadow-xs">
                        <x-icon name="academic-cap" class="w-6 h-6" />
                    </div>
                    <div>
                        <h1 class="text-base font-extrabold text-[#151531] dark:text-white tracking-tight leading-tight">
                            SIAKAD KRS Terintegrasi
                        </h1>
                        <p class="text-xs font-medium text-[#5F5F5F] dark:text-[#A4A4FA]">Universitas Trunojoyo Madura</p>
                    </div>
                </div>

                <div class="space-y-2.5">
                    <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-lg bg-[#F0F0FE] dark:bg-[#252552] text-[#5353C6] dark:text-[#C3C3FC] text-[11px] font-bold uppercase tracking-wider border border-[#E1E1FD] dark:border-[#3E3E94]">
                        <x-icon name="rectangle-stack" class="w-3.5 h-3.5" />
                        <span>Sesuai BPMN To-Be (BPMN_SIAKAD_FIX)</span>
                    </span>
                    <h2 class="text-2xl font-extrabold text-[#151531] dark:text-white tracking-tight leading-snug">
                        Sistem Pengambilan KRS &amp; <span class="text-[#6868F7] dark:text-[#8686F9]">Kapasitas Kelas</span>
                    </h2>
                    <p class="text-xs text-[#5F5F5F] dark:text-[#C3C3FC]/80 leading-relaxed">
                        Pilih peran di bawah untuk menguji alur proses bisnis pengisian KRS S1 Teknik Informatika UTM.
                    </p>
                </div>

                <!-- 5 Process Lanes Summary -->
                <div class="space-y-2 text-xs">
                    <button type="button" onclick="selectActor('mahasiswa')" class="w-full min-h-[52px] text-left flex items-center gap-3 p-3 rounded-xl bg-white dark:bg-[#171736] border border-[#EAECEF] dark:border-[#2A2A63] hover:border-[#6868F7] dark:hover:border-[#8686F9] transition group shadow-2xs">
                        <div class="w-9 h-9 rounded-lg bg-[#F0F0FE] dark:bg-[#252552] text-[#6868F7] dark:text-[#A4A4FA] flex items-center justify-center shrink-0">
                            <x-icon name="user" class="w-4 h-4" />
                        </div>
                        <div class="min-w-0 flex-1">
                            <div class="font-bold text-[#151531] dark:text-white text-xs group-hover:text-[#5353C6] dark:group-hover:text-[#A4A4FA] transition">1. Mahasiswa (IF 7B)</div>
                            <div class="text-[11px] text-[#5F5F5F] dark:text-[#A4A4FA]/80 truncate">KRS Reguler, MBKM, Permintaan Kuota &amp; Cetak</div>
                        </div>
                        <x-icon name="chevron-right" class="w-4 h-4 text-[#ADB5BD] group-hover:text-[#6868F7] transition" />
                    </button>

                    <button type="button" onclick="selectActor('dosen_wali')" class="w-full min-h-[52px] text-left flex items-center gap-3 p-3 rounded-xl bg-white dark:bg-[#171736] border border-[#EAECEF] dark:border-[#2A2A63] hover:border-[#6868F7] dark:hover:border-[#8686F9] transition group shadow-2xs">
                        <div class="w-9 h-9 rounded-lg bg-emerald-50 dark:bg-emerald-950/70 text-[#26A559] dark:text-emerald-300 flex items-center justify-center shrink-0">
                            <x-icon name="clipboard-check" class="w-4 h-4" />
                        </div>
                        <div class="min-w-0 flex-1">
                            <div class="font-bold text-[#151531] dark:text-white text-xs group-hover:text-[#5353C6] dark:group-hover:text-[#A4A4FA] transition">2. Dosen Wali (Dr. Rika Yunitarini)</div>
                            <div class="text-[11px] text-[#5F5F5F] dark:text-[#A4A4FA]/80 truncate">Jadwal Perwalian, Cek Form &amp; ACC Final</div>
                        </div>
                        <x-icon name="chevron-right" class="w-4 h-4 text-[#ADB5BD] group-hover:text-[#6868F7] transition" />
                    </button>

                    <button type="button" onclick="selectActor('kaprodi')" class="w-full min-h-[52px] text-left flex items-center gap-3 p-3 rounded-xl bg-white dark:bg-[#171736] border border-[#EAECEF] dark:border-[#2A2A63] hover:border-[#6868F7] dark:hover:border-[#8686F9] transition group shadow-2xs">
                        <div class="w-9 h-9 rounded-lg bg-[#E1E1FD] dark:bg-[#2A2A63] text-[#5353C6] dark:text-[#C3C3FC] flex items-center justify-center shrink-0">
                            <x-icon name="adjustments-horizontal" class="w-4 h-4" />
                        </div>
                        <div class="min-w-0 flex-1">
                            <div class="font-bold text-[#151531] dark:text-white text-xs group-hover:text-[#5353C6] dark:group-hover:text-[#A4A4FA] transition">3. Kaprodi (Dr. Arik Kurniawati)</div>
                            <div class="text-[11px] text-[#5F5F5F] dark:text-[#A4A4FA]/80 truncate">Masa KRS, Evaluasi Kuota &amp; Validasi MBKM</div>
                        </div>
                        <x-icon name="chevron-right" class="w-4 h-4 text-[#ADB5BD] group-hover:text-[#6868F7] transition" />
                    </button>

                    <button type="button" onclick="selectActor('admin')" class="w-full min-h-[52px] text-left flex items-center gap-3 p-3 rounded-xl bg-white dark:bg-[#171736] border border-[#EAECEF] dark:border-[#2A2A63] hover:border-[#6868F7] dark:hover:border-[#8686F9] transition group shadow-2xs">
                        <div class="w-9 h-9 rounded-lg bg-amber-50 dark:bg-amber-950/70 text-amber-700 dark:text-amber-300 flex items-center justify-center shrink-0">
                            <x-icon name="shield-check" class="w-4 h-4" />
                        </div>
                        <div class="min-w-0 flex-1">
                            <div class="font-bold text-[#151531] dark:text-white text-xs group-hover:text-[#5353C6] dark:group-hover:text-[#A4A4FA] transition">4. Admin BAAK / Prodi</div>
                            <div class="text-[11px] text-[#5F5F5F] dark:text-[#A4A4FA]/80 truncate">Manajemen Jadwal, Ruang &amp; Data Master</div>
                        </div>
                        <x-icon name="chevron-right" class="w-4 h-4 text-[#ADB5BD] group-hover:text-[#6868F7] transition" />
                    </button>

                    <button type="button" onclick="selectActor('himatif')" class="w-full min-h-[52px] text-left flex items-center gap-3 p-3 rounded-xl bg-white dark:bg-[#171736] border border-[#EAECEF] dark:border-[#2A2A63] hover:border-[#6868F7] dark:hover:border-[#8686F9] transition group shadow-2xs">
                        <div class="w-9 h-9 rounded-lg bg-rose-50 dark:bg-rose-950/70 text-[#DD595A] dark:text-rose-300 flex items-center justify-center shrink-0">
                            <x-icon name="megaphone" class="w-4 h-4" />
                        </div>
                        <div class="min-w-0 flex-1">
                            <div class="font-bold text-[#151531] dark:text-white text-xs group-hover:text-[#5353C6] dark:group-hover:text-[#A4A4FA] transition">5. HIMATIF (Transformasi To-Be)</div>
                            <div class="text-[11px] text-[#5F5F5F] dark:text-[#A4A4FA]/80 truncate">Eliminasi Rekap Manual ke Otomasi Sistem</div>
                        </div>
                        <x-icon name="chevron-right" class="w-4 h-4 text-[#ADB5BD] group-hover:text-[#6868F7] transition" />
                    </button>
                </div>
            </div>

            <!-- Light / Dark Theme Switcher -->
            <div class="pt-4 border-t border-[#EAECEF] dark:border-[#2A2A63] flex items-center justify-between gap-3">
                <span class="text-xs font-semibold text-[#5F5F5F] dark:text-[#A4A4FA]">Pemodelan Proses Bisnis (IF 7B)</span>
                <div class="p-1 rounded-xl bg-white dark:bg-[#171736] border border-[#EAECEF] dark:border-[#2A2A63] grid grid-cols-2 gap-1" role="group" aria-label="Tema Tampilan">
                    <button type="button" id="loginThemeLight" onclick="setTheme('light')" class="min-h-[34px] rounded-lg px-2.5 py-1 text-xs font-bold flex items-center gap-1 transition">
                        <x-icon name="sun" class="w-3.5 h-3.5" />
                        <span>Light</span>
                    </button>
                    <button type="button" id="loginThemeDark" onclick="setTheme('dark')" class="min-h-[34px] rounded-lg px-2.5 py-1 text-xs font-bold flex items-center gap-1 transition">
                        <x-icon name="moon" class="w-3.5 h-3.5" />
                        <span>Dark</span>
                    </button>
                </div>
            </div>
        </div>

        <!-- Right Side: Dedicated Actor Login Workspace -->
        <div class="lg:col-span-7 p-6 sm:p-10 flex flex-col justify-between space-y-6 bg-white dark:bg-[#171736]">

            <div class="space-y-5">

                <!-- Header -->
                <div>
                    <p class="text-[11px] font-bold uppercase tracking-wider text-[#6868F7] dark:text-[#A4A4FA]">Portal Autentikasi Multi-Aktor</p>
                    <h3 class="text-2xl font-extrabold text-[#151531] dark:text-white tracking-tight mt-0.5">
                        Masuk ke Portal <span class="text-[#6868F7] dark:text-[#8686F9]">SIAKAD KRS</span>
                    </h3>
                    <p class="text-xs text-[#5F5F5F] dark:text-[#C3C3FC]/80 mt-1">
                        Pilih tab peran aktor untuk memuat kredensial resmi dan menguji alur masing-masing peran.
                    </p>
                </div>

                @if(session('status'))
                    <div role="status" class="flex items-center gap-2.5 px-4 py-3 rounded-xl bg-emerald-50 dark:bg-emerald-950/50 border border-emerald-300 dark:border-emerald-700/60 text-emerald-900 dark:text-emerald-200 text-xs font-semibold">
                        <x-icon name="check-circle" class="w-4 h-4 text-emerald-600 dark:text-emerald-400 shrink-0" />
                        <span>{{ session('status') }}</span>
                    </div>
                @endif

                <!-- 1. DEDICATED ACTOR SELECTOR TABS -->
                <div class="grid grid-cols-2 sm:grid-cols-5 gap-1.5 p-1.5 rounded-xl bg-[#F7F7F8] dark:bg-[#13132E] border border-[#EAECEF] dark:border-[#2A2A63]" role="tablist" aria-label="Pilih Peran Aktor">
                    <button type="button" role="tab" aria-selected="true" id="tab_mahasiswa" onclick="selectActor('mahasiswa')"
                        class="actor-tab min-h-[40px] px-2.5 py-2 rounded-lg text-xs font-bold transition flex items-center justify-center gap-1.5 bg-white dark:bg-[#6868F7] text-[#5353C6] dark:text-white border border-[#E1E1FD] dark:border-[#6868F7] shadow-2xs">
                        <x-icon name="user" class="w-3.5 h-3.5" />
                        <span>Mahasiswa</span>
                    </button>
                    <button type="button" role="tab" aria-selected="false" id="tab_dosen_wali" onclick="selectActor('dosen_wali')"
                        class="actor-tab min-h-[40px] px-2.5 py-2 rounded-lg text-xs font-bold transition flex items-center justify-center gap-1.5 text-[#495057] dark:text-[#C3C3FC] hover:bg-white/70 dark:hover:bg-[#1D1D42]">
                        <x-icon name="clipboard-check" class="w-3.5 h-3.5" />
                        <span>Dosen Wali</span>
                    </button>
                    <button type="button" role="tab" aria-selected="false" id="tab_kaprodi" onclick="selectActor('kaprodi')"
                        class="actor-tab min-h-[40px] px-2.5 py-2 rounded-lg text-xs font-bold transition flex items-center justify-center gap-1.5 text-[#495057] dark:text-[#C3C3FC] hover:bg-white/70 dark:hover:bg-[#1D1D42]">
                        <x-icon name="adjustments-horizontal" class="w-3.5 h-3.5" />
                        <span>Kaprodi</span>
                    </button>
                    <button type="button" role="tab" aria-selected="false" id="tab_admin" onclick="selectActor('admin')"
                        class="actor-tab min-h-[40px] px-2.5 py-2 rounded-lg text-xs font-bold transition flex items-center justify-center gap-1.5 text-[#495057] dark:text-[#C3C3FC] hover:bg-white/70 dark:hover:bg-[#1D1D42]">
                        <x-icon name="shield-check" class="w-3.5 h-3.5" />
                        <span>Admin</span>
                    </button>
                    <button type="button" role="tab" aria-selected="false" id="tab_himatif" onclick="selectActor('himatif')"
                        class="actor-tab min-h-[40px] px-2.5 py-2 rounded-lg text-xs font-bold transition flex items-center justify-center gap-1.5 text-[#495057] dark:text-[#C3C3FC] hover:bg-white/70 dark:hover:bg-[#1D1D42] col-span-2 sm:col-span-1">
                        <x-icon name="megaphone" class="w-3.5 h-3.5" />
                        <span>HIMATIF</span>
                    </button>
                </div>

                <!-- 2. ACTIVE ACTOR DETAILS CARD -->
                <div id="actorInfoCard" class="p-4 rounded-2xl bg-[#F7F7F8] dark:bg-[#13132E] border border-[#EAECEF] dark:border-[#2A2A63] flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                    <div class="flex items-center gap-3.5">
                        <div id="actorAvatar" class="w-11 h-11 rounded-xl bg-[#6868F7] text-white flex items-center justify-center font-extrabold text-sm shrink-0 shadow-xs">
                            AM
                        </div>
                        <div>
                            <div class="flex flex-wrap items-center gap-2">
                                <h4 id="actorName" class="font-extrabold text-sm text-[#151531] dark:text-white">Ahmad Maulana Ishaq</h4>
                                <span id="actorBadge" class="text-[11px] font-bold px-2 py-0.5 rounded-md bg-[#F0F0FE] dark:bg-[#252552] text-[#5353C6] dark:text-[#C3C3FC] border border-[#E1E1FD] dark:border-[#3E3E94]">MAHASISWA</span>
                            </div>
                            <p id="actorMeta" class="text-[11px] text-[#5F5F5F] dark:text-[#A4A4FA] mt-0.5 font-mono">
                                NIM: 240411100157 | Kelas IF 7B | Semester 5
                            </p>
                            <p id="actorFocus" class="text-xs text-[#5353C6] dark:text-[#A4A4FA] font-medium mt-1">
                                Skenario: Mata kuliah AI penuh (40/40) &amp; pengajuan permintaan kuota SIAKAD
                            </p>
                        </div>
                    </div>

                    <!-- Quick 1-Click Form Button inside card -->
                    <form action="{{ route('login.quick') }}" method="POST" id="quickLoginForm" class="shrink-0">
                        @csrf
                        <input type="hidden" name="email" id="quickLoginEmail" value="240411100157@student.trunojoyo.ac.id">
                        <button type="submit" id="btnQuickLogin" class="w-full sm:w-auto min-h-[44px] px-4 py-2.5 rounded-xl btn-navy-june font-bold text-xs transition flex items-center justify-center gap-2">
                            <x-icon name="bolt" class="w-4 h-4 text-[#8686F9]" />
                            <span>1-Klik Masuk (Mahasiswa)</span>
                        </button>
                    </form>
                </div>

                <!-- 3. MAHASISWA SUB-SELECTOR -->
                <div id="studentSubSelector" class="space-y-2">
                    <div class="text-xs font-bold text-[#151531] dark:text-[#C3C3FC]">
                        Pilih Mahasiswa (IF 7B) untuk Diuji:
                    </div>
                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-2">
                        @foreach($students as $st)
                            <button type="button" onclick="selectStudent('{{ $st->email }}', '{{ addslashes($st->name) }}', '{{ $st->identifier }}', '{{ $st->initials ?? 'M' }}', '{{ $st->identifier == '240411100157' ? 'Skenario: MK AI penuh (40/40) & permintaan kuota' : ($st->identifier == '240411100119' ? 'Skenario: Form bimbingan lengkap & siap di-ACC Dosen Wali' : ($st->identifier == '240411100137' ? 'Skenario: Pendaftaran MBKM 20 SKS terkonversi' : 'Skenario: Pengambilan mata kuliah KRS reguler')) }}')"
                                class="student-pill min-h-[52px] text-left p-2.5 rounded-xl border {{ $st->identifier == '240411100157' ? 'border-[#6868F7] bg-[#F0F0FE] dark:bg-[#252552]' : 'border-[#EAECEF] dark:border-[#2A2A63] bg-white dark:bg-[#13132E]' }} hover:border-[#6868F7] transition"
                                data-email="{{ $st->email }}">
                                <div class="font-bold text-xs text-[#151531] dark:text-white truncate">{{ $st->name }}</div>
                                <div class="text-[11px] text-[#5F5F5F] dark:text-[#A4A4FA] font-mono flex items-center justify-between gap-1 mt-0.5">
                                    <span>{{ $st->identifier }}</span>
                                    @if($st->identifier == '240411100157')
                                        <span class="text-[10px] font-bold px-1.5 py-0.5 rounded bg-amber-50 dark:bg-amber-950 text-amber-800 dark:text-amber-200 border border-amber-200 dark:border-amber-800">Kuota AI</span>
                                    @elseif($st->identifier == '240411100119')
                                        <span class="text-[10px] font-bold px-1.5 py-0.5 rounded bg-emerald-50 dark:bg-emerald-950 text-[#26A559] dark:text-emerald-300 border border-emerald-200 dark:border-emerald-800">Siap ACC</span>
                                    @elseif($st->identifier == '240411100137')
                                        <span class="text-[10px] font-bold px-1.5 py-0.5 rounded bg-[#E1E1FD] dark:bg-[#2A2A63] text-[#5353C6] dark:text-[#C3C3FC] border border-[#C3C3FC] dark:border-[#3E3E94]">MBKM</span>
                                    @endif
                                </div>
                            </button>
                        @endforeach
                    </div>
                </div>

                <!-- 4. DEDICATED FORM INPUTS FOR MANUAL AUTHENTICATION -->
                <form action="{{ route('login.post') }}" method="POST" id="mainLoginForm" class="space-y-4 pt-1">
                    @csrf

                    <div>
                        <label for="inputEmail" class="block text-xs font-bold text-[#151531] dark:text-[#C3C3FC] mb-1.5">
                            Alamat Email Resmi (<span id="emailLabelRole">Mahasiswa</span>)
                        </label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-[#868E96]">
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
                                class="w-full min-h-[44px] pl-10 pr-4 py-2.5 rounded-xl border border-[#DEE2E6] dark:border-[#2A2A63] text-xs font-semibold bg-white dark:bg-[#13132E] text-[#151531] dark:text-white font-mono"
                            />
                        </div>
                        @error('email')
                            <p class="text-xs text-[#DD595A] dark:text-rose-400 mt-1 font-semibold" role="alert">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <div class="flex items-center justify-between mb-1.5">
                            <label for="inputPassword" class="block text-xs font-bold text-[#151531] dark:text-[#C3C3FC]">
                                Kata Sandi (Password Resmi)
                            </label>
                            <span id="passwordHint" class="text-[11px] font-mono text-[#5353C6] dark:text-[#A4A4FA] font-bold">
                                Default: utm2026
                            </span>
                        </div>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-[#868E96]">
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
                                class="w-full min-h-[44px] pl-10 pr-11 py-2.5 rounded-xl border border-[#DEE2E6] dark:border-[#2A2A63] text-xs font-semibold bg-white dark:bg-[#13132E] text-[#151531] dark:text-white font-mono"
                            />
                            <button type="button" onclick="togglePasswordVisibility()" class="absolute inset-y-0 right-0 px-3 flex items-center text-[#5F5F5F] hover:text-[#151531] dark:text-[#A4A4FA] dark:hover:text-white" title="Lihat atau sembunyikan kata sandi" aria-label="Lihat atau sembunyikan kata sandi">
                                <span id="eyeOpenWrap"><x-icon name="eye" class="w-4 h-4" /></span>
                                <span id="eyeSlashWrap" class="hidden"><x-icon name="eye-slash" class="w-4 h-4" /></span>
                            </button>
                        </div>
                    </div>

                    <!-- Submit Buttons Group -->
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 pt-1">
                        <button type="submit" class="w-full min-h-[44px] py-2.5 px-4 rounded-xl btn-primary-june font-bold text-xs flex items-center justify-center gap-2">
                            <x-icon name="arrow-right-on-rectangle" class="w-4 h-4" />
                            <span id="btnSubmitText">Masuk sebagai Mahasiswa</span>
                        </button>

                        <button type="button" onclick="autofillCurrentActor()" class="w-full min-h-[44px] py-2.5 px-4 rounded-xl border border-[#EAECEF] dark:border-[#2A2A63] bg-[#F7F7F8] dark:bg-[#1D1D42] text-[#151531] dark:text-white hover:bg-[#F0F0FE] hover:border-[#C3C3FC] dark:hover:bg-[#252552] font-bold text-xs transition flex items-center justify-center gap-2">
                            <x-icon name="arrow-path" class="w-4 h-4" />
                            <span>Muat Ulang Kredensial Aktor</span>
                        </button>
                    </div>
                </form>

                <!-- 5. CHEATSHEET TABEL KREDENSIAL SEMUA AKTOR -->
                <div class="pt-3 border-t border-[#EAECEF] dark:border-[#2A2A63] space-y-2">
                    <div class="flex items-center justify-between gap-2">
                        <span class="text-xs font-bold text-[#151531] dark:text-white">
                            Referensi Kredensial Pengujian (5 Aktor)
                        </span>
                        <span class="text-[11px] font-semibold text-[#26A559] dark:text-emerald-300 bg-emerald-50 dark:bg-emerald-950/60 px-2 py-0.5 rounded-md border border-emerald-200 dark:border-emerald-800">
                            Terverifikasi Aktif
                        </span>
                    </div>

                    <div class="overflow-x-auto rounded-xl border border-[#EAECEF] dark:border-[#2A2A63]">
                        <table class="w-full text-left text-xs border-collapse">
                            <thead>
                                <tr class="bg-[#F7F7F8] dark:bg-[#13132E] text-[#151531] dark:text-[#C3C3FC] font-bold border-b border-[#EAECEF] dark:border-[#2A2A63]">
                                    <th class="py-2 px-3">Peran</th>
                                    <th class="py-2 px-3">Nama Pengguna</th>
                                    <th class="py-2 px-3">Email Resmi</th>
                                    <th class="py-2 px-2 text-center">Password</th>
                                    <th class="py-2 px-2 text-center">Aksi</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-[#EAECEF] dark:divide-[#2A2A63] text-xs">
                                <tr class="hover:bg-[#F7F7F8] dark:hover:bg-[#1D1D42]/60">
                                    <td class="py-2 px-3"><span class="inline-flex px-2 py-0.5 rounded-md font-bold text-[11px] bg-[#F0F0FE] dark:bg-[#252552] text-[#5353C6] dark:text-[#C3C3FC]">Mahasiswa</span></td>
                                    <td class="py-2 px-3 font-semibold text-[#151531] dark:text-white">Ahmad Maulana Ishaq</td>
                                    <td class="py-2 px-3 font-mono text-[11px] text-[#5353C6] dark:text-[#A4A4FA]">240411100157@student.trunojoyo.ac.id</td>
                                    <td class="py-2 px-2 text-center font-mono font-bold text-[#495057] dark:text-[#E1E1FD]">utm2026</td>
                                    <td class="py-2 px-2 text-center">
                                        <button type="button" onclick="selectActor('mahasiswa', '240411100157@student.trunojoyo.ac.id')" class="min-h-[32px] px-2.5 py-1 rounded-lg bg-[#6868F7] hover:bg-[#5353C6] text-white font-bold text-[11px]">Pilih</button>
                                    </td>
                                </tr>
                                <tr class="hover:bg-[#F7F7F8] dark:hover:bg-[#1D1D42]/60">
                                    <td class="py-2 px-3"><span class="inline-flex px-2 py-0.5 rounded-md font-bold text-[11px] bg-[#F0F0FE] dark:bg-[#252552] text-[#5353C6] dark:text-[#C3C3FC]">Mahasiswa</span></td>
                                    <td class="py-2 px-3 font-semibold text-[#151531] dark:text-white">Muhammad Ali Murtadho</td>
                                    <td class="py-2 px-3 font-mono text-[11px] text-[#5353C6] dark:text-[#A4A4FA]">240411100119@student.trunojoyo.ac.id</td>
                                    <td class="py-2 px-2 text-center font-mono font-bold text-[#495057] dark:text-[#E1E1FD]">utm2026</td>
                                    <td class="py-2 px-2 text-center">
                                        <button type="button" onclick="selectActor('mahasiswa', '240411100119@student.trunojoyo.ac.id')" class="min-h-[32px] px-2.5 py-1 rounded-lg bg-[#6868F7] hover:bg-[#5353C6] text-white font-bold text-[11px]">Pilih</button>
                                    </td>
                                </tr>
                                <tr class="hover:bg-[#F7F7F8] dark:hover:bg-[#1D1D42]/60">
                                    <td class="py-2 px-3"><span class="inline-flex px-2 py-0.5 rounded-md font-bold text-[11px] bg-emerald-50 dark:bg-emerald-950 text-[#26A559] dark:text-emerald-300">Dosen Wali</span></td>
                                    <td class="py-2 px-3 font-semibold text-[#151531] dark:text-white">Dr. RIKA YUNITARINI ST., MT.</td>
                                    <td class="py-2 px-3 font-mono text-[11px] text-[#26A559] dark:text-emerald-300">rika.yunitarini@trunojoyo.ac.id</td>
                                    <td class="py-2 px-2 text-center font-mono font-bold text-[#495057] dark:text-[#E1E1FD]">dosen2026</td>
                                    <td class="py-2 px-2 text-center">
                                        <button type="button" onclick="selectActor('dosen_wali')" class="min-h-[32px] px-2.5 py-1 rounded-lg bg-[#26A559] hover:bg-emerald-700 text-white font-bold text-[11px]">Pilih</button>
                                    </td>
                                </tr>
                                <tr class="hover:bg-[#F7F7F8] dark:hover:bg-[#1D1D42]/60">
                                    <td class="py-2 px-3"><span class="inline-flex px-2 py-0.5 rounded-md font-bold text-[11px] bg-[#E1E1FD] dark:bg-[#2A2A63] text-[#3E3E94] dark:text-[#C3C3FC]">Kaprodi</span></td>
                                    <td class="py-2 px-3 font-semibold text-[#151531] dark:text-white">Dr. Arik Kurniawati, S.Kom., M.T.</td>
                                    <td class="py-2 px-3 font-mono text-[11px] text-[#5353C6] dark:text-[#A4A4FA]">kaprodi.informatika@trunojoyo.ac.id</td>
                                    <td class="py-2 px-2 text-center font-mono font-bold text-[#495057] dark:text-[#E1E1FD]">kaprodi2026</td>
                                    <td class="py-2 px-2 text-center">
                                        <button type="button" onclick="selectActor('kaprodi')" class="min-h-[32px] px-2.5 py-1 rounded-lg bg-[#151531] hover:bg-[#2A2A63] dark:bg-[#6868F7] text-white font-bold text-[11px]">Pilih</button>
                                    </td>
                                </tr>
                                <tr class="hover:bg-[#F7F7F8] dark:hover:bg-[#1D1D42]/60">
                                    <td class="py-2 px-3"><span class="inline-flex px-2 py-0.5 rounded-md font-bold text-[11px] bg-amber-50 dark:bg-amber-950 text-amber-800 dark:text-amber-200">Admin</span></td>
                                    <td class="py-2 px-3 font-semibold text-[#151531] dark:text-white">Administrator Prodi BAAK</td>
                                    <td class="py-2 px-3 font-mono text-[11px] text-amber-800 dark:text-amber-300">admin.informatika@trunojoyo.ac.id</td>
                                    <td class="py-2 px-2 text-center font-mono font-bold text-[#495057] dark:text-[#E1E1FD]">admin2026</td>
                                    <td class="py-2 px-2 text-center">
                                        <button type="button" onclick="selectActor('admin')" class="min-h-[32px] px-2.5 py-1 rounded-lg bg-amber-600 hover:bg-amber-700 text-white font-bold text-[11px]">Pilih</button>
                                    </td>
                                </tr>
                                <tr class="hover:bg-[#F7F7F8] dark:hover:bg-[#1D1D42]/60">
                                    <td class="py-2 px-3"><span class="inline-flex px-2 py-0.5 rounded-md font-bold text-[11px] bg-rose-50 dark:bg-rose-950 text-[#DD595A] dark:text-rose-200">HIMATIF</span></td>
                                    <td class="py-2 px-3 font-semibold text-[#151531] dark:text-white">Divisi Advokasi Himatif UTM</td>
                                    <td class="py-2 px-3 font-mono text-[11px] text-[#DD595A] dark:text-rose-300">advokasi.himatif@trunojoyo.ac.id</td>
                                    <td class="py-2 px-2 text-center font-mono font-bold text-[#495057] dark:text-[#E1E1FD]">himatif2026</td>
                                    <td class="py-2 px-2 text-center">
                                        <button type="button" onclick="selectActor('himatif')" class="min-h-[32px] px-2.5 py-1 rounded-lg bg-[#DD595A] hover:bg-rose-700 text-white font-bold text-[11px]">Pilih</button>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <div class="pt-2 text-center text-xs text-[#5F5F5F] dark:text-[#A4A4FA]">
                Data simulasi terintegrasi penuh dengan 5 aktor pemodelan proses bisnis To-Be.
            </div>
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
                badgeClass: 'bg-[#F0F0FE] dark:bg-[#252552] text-[#5353C6] dark:text-[#C3C3FC] border-[#E1E1FD] dark:border-[#3E3E94]',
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
                badgeClass: 'bg-emerald-50 dark:bg-emerald-950 text-[#26A559] dark:text-emerald-300 border-emerald-200 dark:border-emerald-800',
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
                badgeClass: 'bg-[#E1E1FD] dark:bg-[#2A2A63] text-[#3E3E94] dark:text-[#C3C3FC] border-[#C3C3FC] dark:border-[#3E3E94]',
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
                badgeClass: 'bg-amber-50 dark:bg-amber-950 text-amber-800 dark:text-amber-200 border-amber-200 dark:border-amber-800',
                meta: 'NIP: 197905142005012002 | Administrator BAAK & Tata Usaha Prodi',
                focus: 'Skenario: Pengelolaan katalog jadwal, ruang kelas, dan data induk SIAKAD',
                email: 'admin.informatika@trunojoyo.ac.id',
                password: 'admin2026',
                initials: 'AD',
                roleLabel: 'Admin BAAK'
            },
            'himatif': {
                name: 'Divisi Advokasi Himatif UTM',
                badge: 'HIMATIF',
                badgeClass: 'bg-rose-50 dark:bg-rose-950 text-[#DD595A] dark:text-rose-200 border-rose-200 dark:border-rose-800',
                meta: 'Organisasi Mahasiswa Teknik Informatika UTM | Model BPI To-Be',
                focus: 'Skenario: Eksplanasi transformasi To-Be (rekap manual spreadsheet dieliminasi ke SIAKAD)',
                email: 'advokasi.himatif@trunojoyo.ac.id',
                password: 'himatif2026',
                initials: 'HM',
                roleLabel: 'HIMATIF'
            }
        };

        let currentActiveRole = 'mahasiswa';

        function selectActor(roleKey, specificEmail = null) {
            currentActiveRole = roleKey;

            document.querySelectorAll('.actor-tab').forEach(tab => {
                tab.classList.remove('bg-white', 'dark:bg-[#6868F7]', 'text-[#5353C6]', 'dark:text-white', 'border', 'border-[#E1E1FD]', 'dark:border-[#6868F7]', 'shadow-2xs');
                tab.classList.add('text-[#495057]', 'dark:text-[#C3C3FC]');
                tab.setAttribute('aria-selected', 'false');
            });
            const activeTab = document.getElementById('tab_' + roleKey);
            if (activeTab) {
                activeTab.classList.add('bg-white', 'dark:bg-[#6868F7]', 'text-[#5353C6]', 'dark:text-white', 'border', 'border-[#E1E1FD]', 'dark:border-[#6868F7]', 'shadow-2xs');
                activeTab.classList.remove('text-[#495057]', 'dark:text-[#C3C3FC]');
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
            badgeEl.className = 'text-[11px] font-bold px-2 py-0.5 rounded-md border ' + data.badgeClass;
            document.getElementById('actorMeta').textContent = data.meta;
            document.getElementById('actorFocus').textContent = data.focus;

            const emailInput = document.getElementById('inputEmail');
            const passInput = document.getElementById('inputPassword');
            const targetEmail = specificEmail || data.email;
            emailInput.value = targetEmail;
            passInput.value = data.password;

            document.getElementById('emailLabelRole').textContent = data.roleLabel;
            document.getElementById('passwordHint').textContent = 'Default: ' + data.password;
            document.getElementById('btnSubmitText').textContent = 'Masuk sebagai ' + data.roleLabel;

            document.getElementById('quickLoginEmail').value = targetEmail;
            document.getElementById('btnQuickLogin').querySelector('span').textContent = '1-Klik Masuk (' + data.roleLabel + ')';

            if (roleKey === 'mahasiswa' && specificEmail) {
                document.querySelectorAll('.student-pill').forEach(p => {
                    if (p.getAttribute('data-email') === specificEmail) {
                        p.classList.add('border-[#6868F7]', 'bg-[#F0F0FE]', 'dark:bg-[#252552]');
                        p.classList.remove('border-[#EAECEF]', 'dark:border-[#2A2A63]', 'bg-white', 'dark:bg-[#13132E]');
                    } else {
                        p.classList.remove('border-[#6868F7]', 'bg-[#F0F0FE]', 'dark:bg-[#252552]');
                        p.classList.add('border-[#EAECEF]', 'dark:border-[#2A2A63]', 'bg-white', 'dark:bg-[#13132E]');
                    }
                });
            }
        }

        function selectStudent(email, name, nim, initials, focus) {
            document.getElementById('actorName').textContent = name;
            document.getElementById('actorAvatar').textContent = initials;
            document.getElementById('actorMeta').textContent = `NIM: ${nim} | Kelas IF 7B | Semester 5`;
            document.getElementById('actorFocus').textContent = focus;
            document.getElementById('inputEmail').value = email;
            document.getElementById('inputPassword').value = 'utm2026';
            document.getElementById('quickLoginEmail').value = email;

            document.querySelectorAll('.student-pill').forEach(p => {
                if (p.getAttribute('data-email') === email) {
                    p.classList.add('border-[#6868F7]', 'bg-[#F0F0FE]', 'dark:bg-[#252552]');
                    p.classList.remove('border-[#EAECEF]', 'dark:border-[#2A2A63]', 'bg-white', 'dark:bg-[#13132E]');
                } else {
                    p.classList.remove('border-[#6868F7]', 'bg-[#F0F0FE]', 'dark:bg-[#252552]');
                    p.classList.add('border-[#EAECEF]', 'dark:border-[#2A2A63]', 'bg-white', 'dark:bg-[#13132E]');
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

        function setTheme(mode) {
            const html = document.documentElement;
            if (mode === 'dark') {
                html.classList.add('dark');
                localStorage.setItem('theme', 'dark');
            } else {
                html.classList.remove('dark');
                localStorage.setItem('theme', 'light');
            }
            updateLoginThemeUI();
        }

        function updateLoginThemeUI() {
            const isDark = document.documentElement.classList.contains('dark');
            const lightBtn = document.getElementById('loginThemeLight');
            const darkBtn = document.getElementById('loginThemeDark');
            if (!lightBtn || !darkBtn) return;

            if (isDark) {
                darkBtn.className = 'min-h-[34px] rounded-lg px-2.5 py-1 text-xs font-bold flex items-center gap-1 transition bg-[#6868F7] text-white shadow-xs';
                lightBtn.className = 'min-h-[34px] rounded-lg px-2.5 py-1 text-xs font-bold flex items-center gap-1 transition text-[#C3C3FC] hover:bg-[#252552]';
            } else {
                lightBtn.className = 'min-h-[34px] rounded-lg px-2.5 py-1 text-xs font-bold flex items-center gap-1 transition bg-[#F0F0FE] text-[#5353C6] border border-[#E1E1FD]';
                darkBtn.className = 'min-h-[34px] rounded-lg px-2.5 py-1 text-xs font-bold flex items-center gap-1 transition text-[#5F5F5F] hover:bg-[#F7F7F8]';
            }
            lightBtn.setAttribute('aria-pressed', (!isDark).toString());
            darkBtn.setAttribute('aria-pressed', isDark.toString());
        }

        document.addEventListener('DOMContentLoaded', () => {
            updateLoginThemeUI();
        });
    </script>
</body>
</html>
