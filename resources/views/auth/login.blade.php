<!DOCTYPE html>
<html lang="id" class="h-full">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Masuk SIAKAD KRS — S1 Teknik Informatika UTM</title>

    <!-- Google Fonts: Plus Jakarta Sans & Inter -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@500;600;700;800&family=JetBrains+Mono:wght@400;600;700&display=swap" rel="stylesheet">

    <!-- Lucide Icons CDN -->
    <script src="https://unpkg.com/lucide@latest"></script>

    <!-- SweetAlert2 -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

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
<body class="ambient-light-bg min-h-screen p-4 sm:p-6 lg:p-8 flex items-center justify-center text-[#091540] dark:text-slate-100 antialiased selection:bg-[#ABD2FA] selection:text-[#091540]">

    <!-- Main Container -->
    <div class="max-w-6xl w-full glass-card rounded-[32px] shadow-2xl border border-[#ABD2FA]/40 dark:border-[#ABD2FA]/20 overflow-hidden grid grid-cols-1 lg:grid-cols-12 animate-view my-auto">
        
        <!-- Left Side: Deep Sapphire Branding & BPMN Process Mapping -->
        <div class="lg:col-span-5 sidebar-sapphire p-8 sm:p-10 text-white flex flex-col justify-between space-y-6 relative overflow-hidden">
            <!-- Decorative Glow Mesh -->
            <div class="absolute -top-24 -left-24 w-60 h-60 bg-[#ABD2FA]/15 rounded-full blur-3xl pointer-events-none"></div>
            <div class="absolute -bottom-24 -right-24 w-60 h-60 bg-[#638BFF]/20 rounded-full blur-3xl pointer-events-none"></div>

            <div class="space-y-6 relative z-10">
                <!-- University Logo Header -->
                <div class="flex items-center gap-3">
                    <div class="w-12 h-12 rounded-2xl bg-gradient-to-br from-[#ABD2FA] via-[#7692FF] to-[#1E3F96] p-[1.5px] shadow-ice">
                        <div class="w-full h-full rounded-[14px] bg-[#091540] flex items-center justify-center">
                            <i data-lucide="graduation-cap" class="w-6 h-6 text-[#ABD2FA]"></i>
                        </div>
                    </div>
                    <div>
                        <h1 class="text-base font-extrabold text-white tracking-tight leading-tight">
                            SIAKAD KRS Terintegrasi
                        </h1>
                        <p class="text-[11px] font-medium text-[#ABD2FA]/80">Universitas Trunojoyo Madura</p>
                    </div>
                </div>

                <div class="space-y-2">
                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-[#ABD2FA]/15 border border-[#ABD2FA]/25 text-[#ABD2FA] text-[10px] font-bold">
                        <i data-lucide="sparkles" class="w-3.5 h-3.5"></i>
                        <span>Sesuai BPMN To-Be (BPMN_SIAKAD_FIX)</span>
                    </span>
                    <h2 class="text-xl font-extrabold text-white tracking-tight leading-snug">
                        Sistem Informasi Pengambilan KRS & Penanganan Kapasitas Kelas
                    </h2>
                    <p class="text-xs text-[#ABD2FA]/80 leading-relaxed">
                        Implementasi terintegrasi proses bisnis pengisian KRS S1 Teknik Informatika UTM. Pengujian dapat dilakukan terpisah untuk setiap aktor berikut:
                    </p>
                </div>

                <!-- 5 Process Lanes Summary -->
                <div class="space-y-2 pt-1 text-xs">
                    <!-- Aktor 1: Mahasiswa -->
                    <button type="button" onclick="selectActor('mahasiswa')" class="w-full text-left flex items-center gap-3 p-2.5 rounded-2xl sidebar-glass border border-[#ABD2FA]/20 hover:bg-white/10 transition group">
                        <div class="w-8 h-8 rounded-xl bg-blue-500/20 text-[#ABD2FA] flex items-center justify-center shrink-0">
                            <i data-lucide="user" class="w-4 h-4"></i>
                        </div>
                        <div class="min-w-0 flex-1">
                            <div class="font-bold text-white text-xs group-hover:text-[#ABD2FA] transition">1. Mahasiswa (IF 7B)</div>
                            <div class="text-[10px] text-[#ABD2FA]/70 truncate">KRS Reguler, MBKM, Permintaan Kuota & Cetak KRS</div>
                        </div>
                        <i data-lucide="arrow-right" class="w-3.5 h-3.5 text-[#ABD2FA]/40 group-hover:text-[#ABD2FA] transition"></i>
                    </button>

                    <!-- Aktor 2: Dosen Wali -->
                    <button type="button" onclick="selectActor('dosen_wali')" class="w-full text-left flex items-center gap-3 p-2.5 rounded-2xl sidebar-glass border border-[#ABD2FA]/20 hover:bg-white/10 transition group">
                        <div class="w-8 h-8 rounded-xl bg-emerald-400/20 text-emerald-300 flex items-center justify-center shrink-0">
                            <i data-lucide="user-check" class="w-4 h-4"></i>
                        </div>
                        <div class="min-w-0 flex-1">
                            <div class="font-bold text-white text-xs group-hover:text-emerald-300 transition">2. Dosen Wali (Dr. Rika Yunitarini)</div>
                            <div class="text-[10px] text-[#ABD2FA]/70 truncate">Jadwal Perwalian SIAKAD, Cek Form Bimbingan & ACC Final</div>
                        </div>
                        <i data-lucide="arrow-right" class="w-3.5 h-3.5 text-[#ABD2FA]/40 group-hover:text-emerald-300 transition"></i>
                    </button>

                    <!-- Aktor 3: Kaprodi -->
                    <button type="button" onclick="selectActor('kaprodi')" class="w-full text-left flex items-center gap-3 p-2.5 rounded-2xl sidebar-glass border border-[#ABD2FA]/20 hover:bg-white/10 transition group">
                        <div class="w-8 h-8 rounded-xl bg-purple-400/20 text-purple-300 flex items-center justify-center shrink-0">
                            <i data-lucide="award" class="w-4 h-4"></i>
                        </div>
                        <div class="min-w-0 flex-1">
                            <div class="font-bold text-white text-xs group-hover:text-purple-300 transition">3. Kaprodi (Dr. Arik Kurniawati)</div>
                            <div class="text-[10px] text-[#ABD2FA]/70 truncate">Buka/Tutup Masa KRS, Evaluasi Kuota (+15/Paralel) & MBKM</div>
                        </div>
                        <i data-lucide="arrow-right" class="w-3.5 h-3.5 text-[#ABD2FA]/40 group-hover:text-purple-300 transition"></i>
                    </button>

                    <!-- Aktor 4: Admin BAAK -->
                    <button type="button" onclick="selectActor('admin')" class="w-full text-left flex items-center gap-3 p-2.5 rounded-2xl sidebar-glass border border-[#ABD2FA]/20 hover:bg-white/10 transition group">
                        <div class="w-8 h-8 rounded-xl bg-amber-400/20 text-amber-300 flex items-center justify-center shrink-0">
                            <i data-lucide="shield-check" class="w-4 h-4"></i>
                        </div>
                        <div class="min-w-0 flex-1">
                            <div class="font-bold text-white text-xs group-hover:text-amber-300 transition">4. Admin BAAK / Prodi</div>
                            <div class="text-[10px] text-[#ABD2FA]/70 truncate">Manajemen Jadwal, Ruang & Data Master SIAKAD</div>
                        </div>
                        <i data-lucide="arrow-right" class="w-3.5 h-3.5 text-[#ABD2FA]/40 group-hover:text-amber-300 transition"></i>
                    </button>

                    <!-- Aktor 5: HIMATIF -->
                    <button type="button" onclick="selectActor('himatif')" class="w-full text-left flex items-center gap-3 p-2.5 rounded-2xl sidebar-glass border border-[#ABD2FA]/20 hover:bg-white/10 transition group">
                        <div class="w-8 h-8 rounded-xl bg-rose-400/20 text-rose-300 flex items-center justify-center shrink-0">
                            <i data-lucide="megaphone" class="w-4 h-4"></i>
                        </div>
                        <div class="min-w-0 flex-1">
                            <div class="font-bold text-white text-xs group-hover:text-rose-300 transition">5. HIMATIF (Transformasi To-Be)</div>
                            <div class="text-[10px] text-[#ABD2FA]/70 truncate">Kajian Eliminasi Rekap Manual ke Otomasi Sistem</div>
                        </div>
                        <i data-lucide="arrow-right" class="w-3.5 h-3.5 text-[#ABD2FA]/40 group-hover:text-rose-300 transition"></i>
                    </button>
                </div>
            </div>

            <!-- Footer Meta -->
            <div class="pt-4 border-t border-[#ABD2FA]/15 text-[11px] text-[#ABD2FA]/60 relative z-10 flex items-center justify-between">
                <span>Mata Kuliah: Pemodelan Proses Bisnis (IF 7B)</span>
                <span class="font-mono text-[#ABD2FA]">Semester 5</span>
            </div>
        </div>

        <!-- Right Side: Dedicated Actor Login Workspace -->
        <div class="lg:col-span-7 p-6 sm:p-10 flex flex-col justify-between space-y-6 bg-white/70 dark:bg-[#0E1A3B]/70 backdrop-blur-md">
            
            <div class="space-y-6">
                
                <!-- Header & Theme Toggle -->
                <div class="flex items-center justify-between gap-4">
                    <div>
                        <div class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-md bg-blue-100 dark:bg-blue-900/60 text-blue-950 dark:text-sky-200 text-[10px] font-bold border border-blue-300 dark:border-blue-700">
                            <span>PORTAL AUTENTIKASI MULTI-AKTOR</span>
                        </div>
                        <h3 class="text-xl font-extrabold text-[#091540] dark:text-white tracking-tight mt-1">
                            Pilih Aktor untuk Pengujian Login
                        </h3>
                        <p class="text-xs text-slate-500 dark:text-slate-400 mt-0.5">
                            Pilih tab peran aktor di bawah untuk memuat kredensial resmi dan menguji alur masing-masing peran.
                        </p>
                    </div>

                    <!-- Theme Toggle Button -->
                    <button type="button" onclick="toggleTheme()" class="p-2.5 rounded-xl bg-slate-100 dark:bg-[#091540] text-[#091540] dark:text-[#ABD2FA] border border-slate-300 dark:border-[#ABD2FA]/30 hover:bg-[#ABD2FA]/20 transition shrink-0" title="Ganti Mode Terang / Gelap">
                        <i id="login-theme-icon" data-lucide="moon" class="w-4 h-4"></i>
                    </button>
                </div>

                <!-- 1. DEDICATED ACTOR SELECTOR TABS -->
                <div class="grid grid-cols-2 sm:grid-cols-5 gap-2 p-1.5 rounded-2xl bg-slate-100 dark:bg-[#091540] border border-slate-200 dark:border-[#ABD2FA]/20">
                    <button type="button" id="tab_mahasiswa" onclick="selectActor('mahasiswa')" 
                        class="actor-tab px-3 py-2 rounded-xl text-xs font-bold transition flex items-center justify-center gap-1.5 bg-[#ABD2FA] text-[#091540] shadow-sm">
                        <i data-lucide="user" class="w-3.5 h-3.5"></i>
                        <span>Mahasiswa</span>
                    </button>
                    <button type="button" id="tab_dosen_wali" onclick="selectActor('dosen_wali')" 
                        class="actor-tab px-3 py-2 rounded-xl text-xs font-bold transition flex items-center justify-center gap-1.5 text-slate-600 dark:text-slate-300 hover:text-slate-900 dark:hover:text-white">
                        <i data-lucide="user-check" class="w-3.5 h-3.5"></i>
                        <span>Dosen Wali</span>
                    </button>
                    <button type="button" id="tab_kaprodi" onclick="selectActor('kaprodi')" 
                        class="actor-tab px-3 py-2 rounded-xl text-xs font-bold transition flex items-center justify-center gap-1.5 text-slate-600 dark:text-slate-300 hover:text-slate-900 dark:hover:text-white">
                        <i data-lucide="award" class="w-3.5 h-3.5"></i>
                        <span>Kaprodi</span>
                    </button>
                    <button type="button" id="tab_admin" onclick="selectActor('admin')" 
                        class="actor-tab px-3 py-2 rounded-xl text-xs font-bold transition flex items-center justify-center gap-1.5 text-slate-600 dark:text-slate-300 hover:text-slate-900 dark:hover:text-white">
                        <i data-lucide="shield-check" class="w-3.5 h-3.5"></i>
                        <span>Admin</span>
                    </button>
                    <button type="button" id="tab_himatif" onclick="selectActor('himatif')" 
                        class="actor-tab px-3 py-2 rounded-xl text-xs font-bold transition flex items-center justify-center gap-1.5 text-slate-600 dark:text-slate-300 hover:text-slate-900 dark:hover:text-white col-span-2 sm:col-span-1">
                        <i data-lucide="megaphone" class="w-3.5 h-3.5"></i>
                        <span>HIMATIF</span>
                    </button>
                </div>

                <!-- 2. ACTIVE ACTOR DETAILS CARD -->
                <div id="actorInfoCard" class="p-4 rounded-2xl bg-gradient-to-r from-blue-50/80 via-white/80 to-blue-50/50 dark:from-[#10245B]/60 dark:via-[#091540]/80 dark:to-[#17347A]/40 border border-[#ABD2FA]/40 dark:border-[#ABD2FA]/25 flex flex-col sm:flex-row sm:items-center justify-between gap-4 transition-all">
                    <div class="flex items-center gap-3.5">
                        <div id="actorAvatar" class="w-12 h-12 rounded-2xl bg-gradient-to-br from-[#1E3F96] to-[#ABD2FA] text-white flex items-center justify-center font-extrabold text-base shadow-sm shrink-0">
                            AM
                        </div>
                        <div>
                            <div class="flex items-center gap-2">
                                <h4 id="actorName" class="font-extrabold text-sm text-[#091540] dark:text-white">Ahmad Maulana Ishaq</h4>
                                <span id="actorBadge" class="text-[10px] font-black px-2 py-0.5 rounded-md bg-blue-100 dark:bg-blue-900/60 text-blue-950 dark:text-sky-200 border border-blue-300 dark:border-blue-700">MAHASISWA</span>
                            </div>
                            <p id="actorMeta" class="text-[11px] text-slate-500 dark:text-slate-300 mt-0.5 font-mono">
                                NIM: 240411100157 • Kelas IF 7B • Semester 5
                            </p>
                            <p id="actorFocus" class="text-[10px] text-blue-700 dark:text-[#ABD2FA] font-medium mt-1">
                                Skenario: Mata kuliah AI penuh (40/40) & pengajuan permintaan kuota SIAKAD
                            </p>
                        </div>
                    </div>

                    <!-- Quick 1-Click Form Button inside card -->
                    <form action="{{ route('login.quick') }}" method="POST" id="quickLoginForm" class="shrink-0">
                        @csrf
                        <input type="hidden" name="email" id="quickLoginEmail" value="240411100157@student.trunojoyo.ac.id">
                        <button type="submit" id="btnQuickLogin" class="w-full sm:w-auto px-4 py-2.5 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white font-extrabold text-xs shadow-sm transition flex items-center justify-center gap-2">
                            <i data-lucide="zap" class="w-3.5 h-3.5"></i>
                            <span>1-Klik Masuk Langsung</span>
                        </button>
                    </form>
                </div>

                <!-- 3. MAHASISWA SUB-SELECTOR (Khusus Tab Mahasiswa) -->
                <div id="studentSubSelector" class="space-y-2">
                    <label class="block text-[11px] font-bold text-slate-700 dark:text-slate-300">
                        Pilih Mahasiswa Kelompok 4 (IF 7B) untuk Diuji:
                    </label>
                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-2">
                        @foreach($students as $st)
                            <button type="button" onclick="selectStudent('{{ $st->email }}', '{{ addslashes($st->name) }}', '{{ $st->identifier }}', '{{ $st->initials ?? 'M' }}', '{{ $st->identifier == '240411100157' ? 'Skenario: MK AI penuh (40/40) & permintaan kuota' : ($st->identifier == '240411100119' ? 'Skenario: Form bimbingan lengkap & siap di-ACC Dosen Wali' : ($st->identifier == '240411100137' ? 'Skenario: Pendaftaran MBKM 20 SKS terkonversi' : 'Skenario: Pengambilan mata kuliah KRS reguler')) }}')" 
                                class="student-pill text-left p-2.5 rounded-xl border {{ $st->identifier == '240411100157' ? 'border-blue-500 bg-blue-50 dark:bg-blue-950/40' : 'border-slate-200 dark:border-white/10 bg-white/60 dark:bg-[#091540]/60' }} hover:border-blue-400 transition"
                                data-email="{{ $st->email }}">
                                <div class="font-bold text-xs text-[#091540] dark:text-white truncate">{{ $st->name }}</div>
                                <div class="text-[10px] text-slate-500 dark:text-slate-400 font-mono flex items-center justify-between mt-0.5">
                                    <span>{{ $st->identifier }}</span>
                                    @if($st->identifier == '240411100157')
                                        <span class="text-[8px] font-bold px-1 rounded bg-amber-100 dark:bg-amber-900/60 text-amber-900 dark:text-amber-200">Kuota AI</span>
                                    @elseif($st->identifier == '240411100119')
                                        <span class="text-[8px] font-bold px-1 rounded bg-emerald-100 dark:bg-emerald-900/60 text-emerald-900 dark:text-emerald-200">Siap ACC</span>
                                    @elseif($st->identifier == '240411100137')
                                        <span class="text-[8px] font-bold px-1 rounded bg-purple-100 dark:bg-purple-900/60 text-purple-900 dark:text-purple-200">MBKM</span>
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
                        <label for="inputEmail" class="block text-xs font-bold text-[#091540] dark:text-slate-200 mb-1.5">
                            Alamat Email Resmi (<span id="emailLabelRole">Mahasiswa</span>)
                        </label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400">
                                <i data-lucide="mail" class="w-4 h-4"></i>
                            </div>
                            <input 
                                type="email" 
                                id="inputEmail" 
                                name="email" 
                                required 
                                value="{{ old('email', '240411100157@student.trunojoyo.ac.id') }}" 
                                placeholder="email@trunojoyo.ac.id" 
                                class="w-full pl-10 pr-4 py-2.5 rounded-xl border border-slate-300 dark:border-[#ABD2FA]/30 text-xs font-semibold focus:outline-none focus:ring-2 focus:ring-[#1E3F96] bg-white dark:bg-[#091540] text-slate-900 dark:text-white font-mono"
                            />
                        </div>
                        @error('email')
                            <p class="text-xs text-rose-500 mt-1 font-semibold">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <div class="flex items-center justify-between mb-1.5">
                            <label for="inputPassword" class="block text-xs font-bold text-[#091540] dark:text-slate-200">
                                Kata Sandi (Password Resmi)
                            </label>
                            <span id="passwordHint" class="text-[10px] font-mono text-blue-700 dark:text-sky-300 font-bold">
                                Default: utm2026
                            </span>
                        </div>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400">
                                <i data-lucide="lock" class="w-4 h-4"></i>
                            </div>
                            <input 
                                type="password" 
                                id="inputPassword" 
                                name="password" 
                                required 
                                value="utm2026" 
                                placeholder="••••••••" 
                                class="w-full pl-10 pr-10 py-2.5 rounded-xl border border-slate-300 dark:border-[#ABD2FA]/30 text-xs font-semibold focus:outline-none focus:ring-2 focus:ring-[#1E3F96] bg-white dark:bg-[#091540] text-slate-900 dark:text-white font-mono"
                            />
                            <button type="button" onclick="togglePasswordVisibility()" class="absolute inset-y-0 right-0 pr-3.5 flex items-center text-slate-400 hover:text-slate-600 dark:hover:text-white" title="Lihat / Sembunyikan Password">
                                <i id="eyeIcon" data-lucide="eye" class="w-4 h-4"></i>
                            </button>
                        </div>
                    </div>

                    <!-- Submit Buttons Group -->
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 pt-1">
                        <button type="submit" class="w-full py-3 px-4 rounded-xl btn-ice-primary text-white font-extrabold text-xs transition flex items-center justify-center gap-2 shadow-ice-sm">
                            <i data-lucide="log-in" class="w-4 h-4"></i>
                            <span id="btnSubmitText">Masuk (Submit Form)</span>
                        </button>
                        
                        <button type="button" onclick="autofillCurrentActor()" class="w-full py-3 px-4 rounded-xl border border-blue-300 dark:border-blue-700 bg-blue-50 dark:bg-blue-950/40 text-blue-900 dark:text-sky-200 hover:bg-blue-100 font-extrabold text-xs transition flex items-center justify-center gap-2">
                            <i data-lucide="refresh-cw" class="w-3.5 h-3.5"></i>
                            <span>Muat Ulang Kredensial Aktor</span>
                        </button>
                    </div>
                </form>

                <!-- 5. CHEATSHEET TABEL KREDENSIAL SEMUA AKTOR -->
                <div class="pt-2 border-t border-slate-200 dark:border-white/10 space-y-2">
                    <div class="flex items-center justify-between">
                        <span class="text-[11px] font-extrabold text-slate-700 dark:text-slate-300 uppercase tracking-wide">
                            Tabel Referensi Kredensial Pengujian (5 Aktor):
                        </span>
                        <span class="text-[10px] font-mono text-emerald-600 dark:text-emerald-400 font-bold bg-emerald-50 dark:bg-emerald-950/40 px-2 py-0.5 rounded border border-emerald-300/40">
                            Terverifikasi Aktif
                        </span>
                    </div>

                    <div class="overflow-x-auto rounded-xl border border-slate-200 dark:border-[#ABD2FA]/20">
                        <table class="w-full text-left text-xs border-collapse">
                            <thead>
                                <tr class="bg-slate-100 dark:bg-[#091540] text-[#091540] dark:text-[#ABD2FA] font-bold border-b border-slate-200 dark:border-[#ABD2FA]/20">
                                    <th class="py-2 px-3">Peran / Aktor</th>
                                    <th class="py-2 px-3">Nama Pengguna</th>
                                    <th class="py-2 px-3">Email Resmi (Login)</th>
                                    <th class="py-2 px-2 text-center">Password</th>
                                    <th class="py-2 px-2 text-center">Aksi Cepat</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-200 dark:divide-white/10 text-[11px]">
                                <!-- Row 1: Mahasiswa 1 -->
                                <tr class="hover:bg-blue-50/50 dark:hover:bg-white/5">
                                    <td class="py-2 px-3">
                                        <span class="inline-flex items-center px-2 py-0.5 rounded font-black text-[10px] bg-blue-100 dark:bg-blue-900/60 text-blue-950 dark:text-sky-200 border border-blue-300 dark:border-blue-700">Mahasiswa</span>
                                    </td>
                                    <td class="py-2 px-3 font-semibold text-slate-800 dark:text-white">Ahmad Maulana Ishaq</td>
                                    <td class="py-2 px-3 font-mono text-blue-700 dark:text-sky-300">240411100157@student.trunojoyo.ac.id</td>
                                    <td class="py-2 px-2 text-center font-mono font-bold text-slate-700 dark:text-slate-200">utm2026</td>
                                    <td class="py-2 px-2 text-center">
                                        <button type="button" onclick="selectActor('mahasiswa', '240411100157@student.trunojoyo.ac.id')" class="px-2 py-1 rounded bg-blue-600 hover:bg-blue-700 text-white font-bold text-[10px]">Pilih</button>
                                    </td>
                                </tr>

                                <!-- Row 2: Mahasiswa 2 (Siap ACC) -->
                                <tr class="hover:bg-blue-50/50 dark:hover:bg-white/5">
                                    <td class="py-2 px-3">
                                        <span class="inline-flex items-center px-2 py-0.5 rounded font-black text-[10px] bg-blue-100 dark:bg-blue-900/60 text-blue-950 dark:text-sky-200 border border-blue-300 dark:border-blue-700">Mahasiswa</span>
                                    </td>
                                    <td class="py-2 px-3 font-semibold text-slate-800 dark:text-white">Muhammad Ali Murtadho</td>
                                    <td class="py-2 px-3 font-mono text-blue-700 dark:text-sky-300">240411100119@student.trunojoyo.ac.id</td>
                                    <td class="py-2 px-2 text-center font-mono font-bold text-slate-700 dark:text-slate-200">utm2026</td>
                                    <td class="py-2 px-2 text-center">
                                        <button type="button" onclick="selectActor('mahasiswa', '240411100119@student.trunojoyo.ac.id')" class="px-2 py-1 rounded bg-blue-600 hover:bg-blue-700 text-white font-bold text-[10px]">Pilih</button>
                                    </td>
                                </tr>

                                <!-- Row 3: Dosen Wali -->
                                <tr class="hover:bg-blue-50/50 dark:hover:bg-white/5">
                                    <td class="py-2 px-3">
                                        <span class="inline-flex items-center px-2 py-0.5 rounded font-black text-[10px] bg-emerald-100 dark:bg-emerald-900/60 text-emerald-950 dark:text-emerald-200 border border-emerald-300 dark:border-emerald-700">Dosen Wali</span>
                                    </td>
                                    <td class="py-2 px-3 font-semibold text-slate-800 dark:text-white">Dr. RIKA YUNITARINI ST., MT.</td>
                                    <td class="py-2 px-3 font-mono text-emerald-700 dark:text-emerald-300">rika.yunitarini@trunojoyo.ac.id</td>
                                    <td class="py-2 px-2 text-center font-mono font-bold text-slate-700 dark:text-slate-200">dosen2026</td>
                                    <td class="py-2 px-2 text-center">
                                        <button type="button" onclick="selectActor('dosen_wali')" class="px-2 py-1 rounded bg-emerald-600 hover:bg-emerald-700 text-white font-bold text-[10px]">Pilih</button>
                                    </td>
                                </tr>

                                <!-- Row 4: Kaprodi -->
                                <tr class="hover:bg-blue-50/50 dark:hover:bg-white/5">
                                    <td class="py-2 px-3">
                                        <span class="inline-flex items-center px-2 py-0.5 rounded font-black text-[10px] bg-purple-100 dark:bg-purple-900/60 text-purple-950 dark:text-purple-200 border border-purple-300 dark:border-purple-700">Kaprodi</span>
                                    </td>
                                    <td class="py-2 px-3 font-semibold text-slate-800 dark:text-white">Dr. Arik Kurniawati, S.Kom., M.T.</td>
                                    <td class="py-2 px-3 font-mono text-purple-700 dark:text-purple-300">kaprodi.informatika@trunojoyo.ac.id</td>
                                    <td class="py-2 px-2 text-center font-mono font-bold text-slate-700 dark:text-slate-200">kaprodi2026</td>
                                    <td class="py-2 px-2 text-center">
                                        <button type="button" onclick="selectActor('kaprodi')" class="px-2 py-1 rounded bg-purple-600 hover:bg-purple-700 text-white font-bold text-[10px]">Pilih</button>
                                    </td>
                                </tr>

                                <!-- Row 5: Admin -->
                                <tr class="hover:bg-blue-50/50 dark:hover:bg-white/5">
                                    <td class="py-2 px-3">
                                        <span class="inline-flex items-center px-2 py-0.5 rounded font-black text-[10px] bg-amber-100 dark:bg-amber-900/60 text-amber-950 dark:text-amber-200 border border-amber-300 dark:border-amber-700">Admin</span>
                                    </td>
                                    <td class="py-2 px-3 font-semibold text-slate-800 dark:text-white">Administrator Prodi BAAK</td>
                                    <td class="py-2 px-3 font-mono text-amber-700 dark:text-amber-300">admin.informatika@trunojoyo.ac.id</td>
                                    <td class="py-2 px-2 text-center font-mono font-bold text-slate-700 dark:text-slate-200">admin2026</td>
                                    <td class="py-2 px-2 text-center">
                                        <button type="button" onclick="selectActor('admin')" class="px-2 py-1 rounded bg-amber-600 hover:bg-amber-700 text-white font-bold text-[10px]">Pilih</button>
                                    </td>
                                </tr>

                                <!-- Row 6: HIMATIF -->
                                <tr class="hover:bg-blue-50/50 dark:hover:bg-white/5">
                                    <td class="py-2 px-3">
                                        <span class="inline-flex items-center px-2 py-0.5 rounded font-black text-[10px] bg-rose-100 dark:bg-rose-900/60 text-rose-950 dark:text-rose-200 border border-rose-300 dark:border-rose-700">HIMATIF</span>
                                    </td>
                                    <td class="py-2 px-3 font-semibold text-slate-800 dark:text-white">Divisi Advokasi Himatif UTM</td>
                                    <td class="py-2 px-3 font-mono text-rose-700 dark:text-rose-300">advokasi.himatif@trunojoyo.ac.id</td>
                                    <td class="py-2 px-2 text-center font-mono font-bold text-slate-700 dark:text-slate-200">himatif2026</td>
                                    <td class="py-2 px-2 text-center">
                                        <button type="button" onclick="selectActor('himatif')" class="px-2 py-1 rounded bg-rose-600 hover:bg-rose-700 text-white font-bold text-[10px]">Pilih</button>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>

            </div>
            
            <!-- Bottom simulation reset info -->
            <div class="pt-2 text-center text-[11px] text-slate-400 dark:text-slate-400">
                Data simulasi berbasis SQLite terintegrasi penuh dengan 5 aktor pemodelan proses bisnis To-Be.
            </div>

        </div>

    </div>

    <!-- Scripts for Dynamic Actor Switching & Autofill -->
    <script>
        const actors = {
            'mahasiswa': {
                name: 'Ahmad Maulana Ishaq',
                badge: 'MAHASISWA',
                badgeClass: 'bg-blue-100 dark:bg-blue-900/60 text-blue-950 dark:text-sky-200 border-blue-300 dark:border-blue-700',
                meta: 'NIM: 240411100157 • Kelas IF 7B • Semester 5',
                focus: 'Skenario: Mata kuliah AI penuh (40/40) & pengajuan permintaan kuota SIAKAD',
                email: '240411100157@student.trunojoyo.ac.id',
                password: 'utm2026',
                initials: 'AM',
                roleLabel: 'Mahasiswa'
            },
            'dosen_wali': {
                name: 'Dr. RIKA YUNITARINI ST., MT.',
                badge: 'DOSEN WALI',
                badgeClass: 'bg-emerald-100 dark:bg-emerald-900/60 text-emerald-950 dark:text-emerald-200 border-emerald-300 dark:border-emerald-700',
                meta: 'NIP: 198306072006042001 • Koordinator Bimbingan Perwalian IF 7B',
                focus: 'Skenario: Penjadwalan perwalian SIAKAD, verifikasi form bimbingan, & ACC KRS',
                email: 'rika.yunitarini@trunojoyo.ac.id',
                password: 'dosen2026',
                initials: 'RY',
                roleLabel: 'Dosen Wali'
            },
            'kaprodi': {
                name: 'Dr. Arik Kurniawati, S.Kom., M.T.',
                badge: 'KAPRODI',
                badgeClass: 'bg-purple-100 dark:bg-purple-900/60 text-purple-950 dark:text-purple-200 border-purple-300 dark:border-purple-700',
                meta: 'NIP: 197905142005012002 • Koordinator Program Studi S1 Teknik Informatika',
                focus: 'Skenario: Buka masa KRS, evaluasi kuota (+15/Paralel IF 7C), & konversi 20 SKS MBKM',
                email: 'kaprodi.informatika@trunojoyo.ac.id',
                password: 'kaprodi2026',
                initials: 'AK',
                roleLabel: 'Kaprodi'
            },
            'admin': {
                name: 'Dr. Arik Kurniawati, S.Kom., M.T. (Admin Prodi)',
                badge: 'ADMIN PRODI',
                badgeClass: 'bg-amber-100 dark:bg-amber-900/60 text-amber-950 dark:text-amber-200 border-amber-300 dark:border-amber-700',
                meta: 'NIP: 197905142005012002 • Administrator BAAK & Tata Usaha Prodi',
                focus: 'Skenario: Pengelolaan katalog jadwal, ruang kelas, dan data induk SIAKAD',
                email: 'admin.informatika@trunojoyo.ac.id',
                password: 'admin2026',
                initials: 'AD',
                roleLabel: 'Admin BAAK'
            },
            'himatif': {
                name: 'Divisi Advokasi Himatif UTM',
                badge: 'HIMATIF',
                badgeClass: 'bg-rose-100 dark:bg-rose-900/60 text-rose-950 dark:text-rose-200 border-rose-300 dark:border-rose-700',
                meta: 'Organisasi Mahasiswa Teknik Informatika UTM • Model BPI To-Be',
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

            // Update Tab Active styling
            document.querySelectorAll('.actor-tab').forEach(tab => {
                tab.classList.remove('bg-[#ABD2FA]', 'text-[#091540]', 'shadow-sm');
                tab.classList.add('text-slate-600', 'dark:text-slate-300');
            });
            const activeTab = document.getElementById('tab_' + roleKey);
            if (activeTab) {
                activeTab.classList.add('bg-[#ABD2FA]', 'text-[#091540]', 'shadow-sm');
                activeTab.classList.remove('text-slate-600', 'dark:text-slate-300');
            }

            const data = actors[roleKey];
            if (!data) return;

            // Show or hide student sub-selector
            const studentSub = document.getElementById('studentSubSelector');
            if (roleKey === 'mahasiswa') {
                studentSub.classList.remove('hidden');
            } else {
                studentSub.classList.add('hidden');
            }

            // Update Info Card
            document.getElementById('actorAvatar').textContent = data.initials;
            document.getElementById('actorName').textContent = data.name;
            const badgeEl = document.getElementById('actorBadge');
            badgeEl.textContent = data.badge;
            badgeEl.className = 'text-[10px] font-black px-2 py-0.5 rounded-md border ' + data.badgeClass;
            document.getElementById('actorMeta').textContent = data.meta;
            document.getElementById('actorFocus').textContent = data.focus;

            // Form Inputs Autofill
            const emailInput = document.getElementById('inputEmail');
            const passInput = document.getElementById('inputPassword');
            const targetEmail = specificEmail || data.email;
            emailInput.value = targetEmail;
            passInput.value = data.password;

            document.getElementById('emailLabelRole').textContent = data.roleLabel;
            document.getElementById('passwordHint').textContent = 'Default: ' + data.password;
            document.getElementById('btnSubmitText').textContent = 'Masuk sebagai ' + data.roleLabel;

            // Quick Login button
            document.getElementById('quickLoginEmail').value = targetEmail;
            document.getElementById('btnQuickLogin').querySelector('span').textContent = '1-Klik Masuk (' + data.roleLabel + ')';

            if (roleKey === 'mahasiswa' && specificEmail) {
                document.querySelectorAll('.student-pill').forEach(p => {
                    if (p.getAttribute('data-email') === specificEmail) {
                        p.classList.add('border-blue-500', 'bg-blue-50', 'dark:bg-blue-950/40');
                        p.classList.remove('border-slate-200', 'dark:border-white/10', 'bg-white/60', 'dark:bg-[#091540]/60');
                    } else {
                        p.classList.remove('border-blue-500', 'bg-blue-50', 'dark:bg-blue-950/40');
                        p.classList.add('border-slate-200', 'dark:border-white/10', 'bg-white/60', 'dark:bg-[#091540]/60');
                    }
                });
            }
        }

        function selectStudent(email, name, nim, initials, focus) {
            document.getElementById('actorName').textContent = name;
            document.getElementById('actorAvatar').textContent = initials;
            document.getElementById('actorMeta').textContent = `NIM: ${nim} • Kelas IF 7B • Semester 5`;
            document.getElementById('actorFocus').textContent = focus;
            document.getElementById('inputEmail').value = email;
            document.getElementById('inputPassword').value = 'utm2026';
            document.getElementById('quickLoginEmail').value = email;

            document.querySelectorAll('.student-pill').forEach(p => {
                if (p.getAttribute('data-email') === email) {
                    p.classList.add('border-blue-500', 'bg-blue-50', 'dark:bg-blue-950/40');
                    p.classList.remove('border-slate-200', 'dark:border-white/10', 'bg-white/60', 'dark:bg-[#091540]/60');
                } else {
                    p.classList.remove('border-blue-500', 'bg-blue-50', 'dark:bg-blue-950/40');
                    p.classList.add('border-slate-200', 'dark:border-white/10', 'bg-white/60', 'dark:bg-[#091540]/60');
                }
            });
        }

        function autofillCurrentActor() {
            selectActor(currentActiveRole);
            Swal.fire({
                icon: 'info',
                title: 'Kredensial Dimuat',
                text: 'Email dan kata sandi aktor ' + actors[currentActiveRole].name + ' telah dimuat ke form input.',
                timer: 1200,
                showConfirmButton: false
            });
        }

        function togglePasswordVisibility() {
            const passInput = document.getElementById('inputPassword');
            const eyeIcon = document.getElementById('eyeIcon');
            if (passInput.type === 'password') {
                passInput.type = 'text';
                eyeIcon.setAttribute('data-lucide', 'eye-off');
            } else {
                passInput.type = 'password';
                eyeIcon.setAttribute('data-lucide', 'eye');
            }
            if (window.lucide) lucide.createIcons();
        }

        function toggleTheme() {
            const html = document.documentElement;
            if (html.classList.contains('dark')) {
                html.classList.remove('dark');
                localStorage.setItem('theme', 'light');
            } else {
                html.classList.add('dark');
                localStorage.setItem('theme', 'dark');
            }
            updateThemeIcon();
        }

        function updateThemeIcon() {
            const icon = document.getElementById('login-theme-icon');
            if (!icon) return;
            const isDark = document.documentElement.classList.contains('dark');
            icon.setAttribute('data-lucide', isDark ? 'sun' : 'moon');
            if (window.lucide) lucide.createIcons();
        }

        document.addEventListener('DOMContentLoaded', () => {
            if (window.lucide) {
                lucide.createIcons();
            }
            updateThemeIcon();
        });
    </script>
</body>
</html>
