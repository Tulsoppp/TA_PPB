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
    <title>Masuk SIAKAD KRS — S1 Teknik Informatika UTM</title>

    <!-- Google Fonts: Plus Jakarta Sans & Inter -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@500;600;700;800&family=JetBrains+Mono:wght@400;600&display=swap" rel="stylesheet">

    <!-- Lucide Icons CDN -->
    <script src="https://unpkg.com/lucide@latest"></script>

    <!-- Tailwind CSS via Vite -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="ambient-light-bg min-h-screen p-4 sm:p-6 lg:p-8 flex items-center justify-center text-[#091540] dark:text-slate-100 antialiased selection:bg-[#ABD2FA] selection:text-[#091540]">

    <!-- Main Card in Luxury Glassmorphism & Sapphire Aesthetic -->
    <div class="max-w-5xl w-full glass-card rounded-[32px] shadow-2xl border border-[#ABD2FA]/40 dark:border-[#ABD2FA]/15 overflow-hidden grid grid-cols-1 md:grid-cols-12 animate-view">
        
        <!-- Left Side: Deep Sapphire Branding & BPMN Summary -->
        <div class="md:col-span-5 sidebar-sapphire p-8 sm:p-10 text-white flex flex-col justify-between space-y-6 relative overflow-hidden">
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
                    <p class="text-xs text-[#ABD2FA]/75 leading-relaxed">
                        Implementasi terintegrasi proses bisnis pengisian KRS S1 Teknik Informatika UTM berpedoman pada <strong>Laporan TA</strong> dan diagram proses bisnis <strong>BPMN To-Be</strong>.
                    </p>
                </div>

                <!-- 4 Process Lanes Summary -->
                <div class="space-y-2.5 pt-2">
                    <div class="flex items-center gap-3 p-3 rounded-2xl sidebar-glass border border-[#ABD2FA]/20 text-xs">
                        <div class="w-8 h-8 rounded-xl bg-[#ABD2FA]/20 text-[#ABD2FA] flex items-center justify-center shrink-0">
                            <i data-lucide="user" class="w-4 h-4"></i>
                        </div>
                        <div>
                            <div class="font-bold text-white">1. Mahasiswa (IF 7B)</div>
                            <div class="text-[10px] text-[#ABD2FA]/70">Jalur Reguler & MBKM, Permintaan Kuota SIAKAD, Form Bimbingan</div>
                        </div>
                    </div>

                    <div class="flex items-center gap-3 p-3 rounded-2xl sidebar-glass border border-[#ABD2FA]/20 text-xs">
                        <div class="w-8 h-8 rounded-xl bg-emerald-400/20 text-emerald-300 flex items-center justify-center shrink-0">
                            <i data-lucide="user-check" class="w-4 h-4"></i>
                        </div>
                        <div>
                            <div class="font-bold text-white">2. Dosen Wali (Dr. Rika Yunitarini)</div>
                            <div class="text-[10px] text-[#ABD2FA]/70">Jadwal Perwalian SIAKAD, Periksa Form, ACC KRS Final</div>
                        </div>
                    </div>

                    <div class="flex items-center gap-3 p-3 rounded-2xl sidebar-glass border border-[#ABD2FA]/20 text-xs">
                        <div class="w-8 h-8 rounded-xl bg-purple-400/20 text-purple-300 flex items-center justify-center shrink-0">
                            <i data-lucide="award" class="w-4 h-4"></i>
                        </div>
                        <div>
                            <div class="font-bold text-white">3. Kaprodi (Dr. Arik Kurniawati)</div>
                            <div class="text-[10px] text-[#ABD2FA]/70">Buka/Tutup Masa KRS, Evaluasi Kuota (+15/Paralel), Validasi MBKM</div>
                        </div>
                    </div>

                    <div class="flex items-center gap-3 p-3 rounded-2xl sidebar-glass border border-[#ABD2FA]/20 text-xs">
                        <div class="w-8 h-8 rounded-xl bg-[#638BFF]/20 text-[#ABD2FA] flex items-center justify-center shrink-0">
                            <i data-lucide="shield-check" class="w-4 h-4"></i>
                        </div>
                        <div>
                            <div class="font-bold text-white">4. Sistem SIAKAD (Otomatis)</div>
                            <div class="text-[10px] text-[#ABD2FA]/70">Verifikasi Pembayaran UKT, Cek Bentrok/Prasyarat/Kuota, Notifikasi</div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Footer Meta -->
            <div class="pt-4 border-t border-[#ABD2FA]/15 text-[11px] text-[#ABD2FA]/60 relative z-10 flex items-center justify-between">
                <span>Mata Kuliah: Pemodelan Proses Bisnis (IF 7B)</span>
                <span class="font-mono text-[#ABD2FA]">2026/2027</span>
            </div>
        </div>

        <!-- Right Side: Standard Login Form + 1-Click Quick Demo Login -->
        <div class="md:col-span-7 p-8 sm:p-10 flex flex-col justify-between space-y-6 bg-white/60 dark:bg-[#0E1A3B]/60 backdrop-blur-md">
            
            <div class="space-y-6">
                <div>
                    <h3 class="text-xl font-extrabold text-[#091540] dark:text-white tracking-tight">Masuk ke Sistem</h3>
                    <p class="text-xs text-slate-500 dark:text-slate-400 mt-1">Gunakan akun resmi Universitas Trunojoyo Madura atau gunakan tombol 1-Klik Simulasi di bawah.</p>
                </div>

                <!-- Standard Email & Password Form -->
                <form action="{{ route('login.post') }}" method="POST" id="mainLoginForm" class="space-y-4">
                    @csrf
                    <div>
                        <label for="inputEmail" class="block text-xs font-bold text-[#091540] dark:text-slate-200 mb-1.5">Alamat Email Resmi (Username)</label>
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
                                placeholder="nim@student.trunojoyo.ac.id" 
                                class="w-full pl-10 pr-4 py-2.5 rounded-xl border border-[#ABD2FA]/60 dark:border-[#ABD2FA]/25 text-xs font-semibold focus:outline-none focus:ring-2 focus:ring-[#ABD2FA] bg-white/80 dark:bg-[#091540]/80 text-[#091540] dark:text-white"
                            />
                        </div>
                        @error('email')
                            <p class="text-xs text-rose-500 mt-1 font-semibold">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="inputPassword" class="block text-xs font-bold text-[#091540] dark:text-slate-200 mb-1.5">Kata Sandi (Password)</label>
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
                                class="w-full pl-10 pr-4 py-2.5 rounded-xl border border-[#ABD2FA]/60 dark:border-[#ABD2FA]/25 text-xs font-semibold focus:outline-none focus:ring-2 focus:ring-[#ABD2FA] bg-white/80 dark:bg-[#091540]/80 text-[#091540] dark:text-white"
                            />
                        </div>
                    </div>

                    <button type="submit" class="w-full py-3 px-4 rounded-xl btn-ice-primary text-white font-extrabold text-xs transition flex items-center justify-center gap-2 shadow-ice-sm">
                        <i data-lucide="log-in" class="w-4 h-4"></i>
                        <span>Masuk ke SIAKAD</span>
                    </button>
                </form>

                <!-- Divider -->
                <div class="relative flex items-center justify-center">
                    <div class="border-t border-[#ABD2FA]/30 dark:border-[#ABD2FA]/15 w-full"></div>
                    <span class="bg-white/80 dark:bg-[#0E1A3B] px-3 text-[10px] uppercase font-extrabold text-slate-400 dark:text-slate-400 tracking-wider absolute">
                        Pilih Cepat Peran Aktor (1-Klik Demo)
                    </span>
                </div>

                <!-- 1-Click Role Switcher Grid -->
                <div class="space-y-2.5">
                    
                    <!-- Kaprodi Button -->
                    @if($kaprodiUser)
                        <form action="{{ route('login.quick') }}" method="POST">
                            @csrf
                            <input type="hidden" name="email" value="{{ $kaprodiUser->email }}">
                            <button type="submit" class="w-full text-left p-3 rounded-2xl border border-purple-200 dark:border-purple-800/40 bg-purple-50/70 dark:bg-purple-950/30 hover:bg-purple-100/80 dark:hover:bg-purple-900/40 transition flex items-center justify-between group">
                                <div class="flex items-center gap-3">
                                    <div class="w-8 h-8 rounded-xl bg-purple-600 text-white flex items-center justify-center font-bold text-xs shrink-0 shadow-xs">
                                        KP
                                    </div>
                                    <div>
                                        <div class="font-bold text-xs text-purple-950 dark:text-purple-200 flex items-center gap-1.5">
                                            <span>{{ $kaprodiUser->name }}</span>
                                            <span class="text-[9px] font-extrabold px-1.5 py-0.5 rounded bg-purple-200 dark:bg-purple-800 text-purple-900 dark:text-purple-100">KAPRODI</span>
                                        </div>
                                        <div class="text-[10px] text-purple-700 dark:text-purple-300">Masa KRS, Evaluasi Kuota Kelas, & Validasi MBKM</div>
                                    </div>
                                </div>
                                <i data-lucide="chevron-right" class="w-4 h-4 text-purple-400 group-hover:translate-x-1 transition"></i>
                            </button>
                        </form>
                    @endif

                    <!-- Dosen Wali Button -->
                    @if($dosenUser)
                        <form action="{{ route('login.quick') }}" method="POST">
                            @csrf
                            <input type="hidden" name="email" value="{{ $dosenUser->email }}">
                            <button type="submit" class="w-full text-left p-3 rounded-2xl border border-emerald-200 dark:border-emerald-800/40 bg-emerald-50/70 dark:bg-emerald-950/30 hover:bg-emerald-100/80 dark:hover:bg-emerald-900/40 transition flex items-center justify-between group">
                                <div class="flex items-center gap-3">
                                    <div class="w-8 h-8 rounded-xl bg-emerald-600 text-white flex items-center justify-center font-bold text-xs shrink-0 shadow-xs">
                                        RY
                                    </div>
                                    <div>
                                        <div class="font-bold text-xs text-emerald-950 dark:text-emerald-200 flex items-center gap-1.5">
                                            <span>{{ $dosenUser->name }}</span>
                                            <span class="text-[9px] font-extrabold px-1.5 py-0.5 rounded bg-emerald-200 dark:bg-emerald-800 text-emerald-900 dark:text-emerald-100">DOSEN WALI</span>
                                        </div>
                                        <div class="text-[10px] text-emerald-700 dark:text-emerald-300">Penjadwalan Perwalian SIAKAD, Cek Form, & ACC KRS</div>
                                    </div>
                                </div>
                                <i data-lucide="chevron-right" class="w-4 h-4 text-emerald-400 group-hover:translate-x-1 transition"></i>
                            </button>
                        </form>
                    @endif

                    <!-- Mahasiswa Selector Accordion / Pills -->
                    <div class="pt-1">
                        <div class="text-[10px] font-extrabold uppercase tracking-wider text-slate-400 dark:text-slate-400 mb-1.5">
                            Pilih Akun Mahasiswa (IF 7B - Semester 5):
                        </div>
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-2">
                            @foreach($students as $st)
                                <form action="{{ route('login.quick') }}" method="POST">
                                    @csrf
                                    <input type="hidden" name="email" value="{{ $st->email }}">
                                    <button type="submit" class="w-full text-left p-2.5 rounded-xl border border-[#ABD2FA]/40 dark:border-[#ABD2FA]/20 bg-white/70 dark:bg-[#091540]/60 hover:border-[#638BFF] hover:bg-[#D6E9FD]/40 dark:hover:bg-[#1E3F96]/30 transition group flex items-center justify-between">
                                        <div class="truncate">
                                            <div class="font-bold text-xs text-[#091540] dark:text-white group-hover:text-[#1E3F96] dark:group-hover:text-[#ABD2FA] truncate">{{ $st->name }}</div>
                                            <div class="text-[10px] text-slate-400 dark:text-slate-400 font-mono">{{ $st->identifier }}</div>
                                        </div>
                                        @if($st->identifier == '240411100157')
                                            <span class="text-[8px] font-bold px-1.5 py-0.5 rounded bg-amber-100 dark:bg-amber-900/60 text-amber-800 dark:text-amber-200 shrink-0">Kuota AI</span>
                                        @elseif($st->identifier == '240411100119')
                                            <span class="text-[8px] font-bold px-1.5 py-0.5 rounded bg-emerald-100 dark:bg-emerald-900/60 text-emerald-800 dark:text-emerald-200 shrink-0">Siap ACC</span>
                                        @elseif($st->identifier == '240411100137')
                                            <span class="text-[8px] font-bold px-1.5 py-0.5 rounded bg-purple-100 dark:bg-purple-900/60 text-purple-800 dark:text-purple-200 shrink-0">Jalur MBKM</span>
                                        @endif
                                    </button>
                                </form>
                            @endforeach
                        </div>
                    </div>

                </div>
            </div>

            <!-- Simulation Reset Notification -->
            <div class="pt-2 text-center text-[11px] text-slate-400 dark:text-slate-400">
                Basis data SQLite siap uji skenario BPMN To-Be. Kata sandi mahasiswa: <code class="font-mono font-bold text-[#1E3F96] dark:text-[#ABD2FA]">utm2026</code>.
            </div>

        </div>

    </div>

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            if (window.lucide) {
                lucide.createIcons();
            }
        });
    </script>
</body>
</html>
