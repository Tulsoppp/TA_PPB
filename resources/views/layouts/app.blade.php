<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $title ?? 'SIAKAD KRS — S1 Teknik Informatika UTM' }}</title>

    <!-- Google Fonts: Plus Jakarta Sans & Inter -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@500;600;700;800&family=JetBrains+Mono:wght@400;600&display=swap" rel="stylesheet">

    <!-- SweetAlert2 -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <!-- Lucide Icons CDN -->
    <script src="https://unpkg.com/lucide@latest"></script>

    <!-- Tailwind CSS via Vite -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <!-- Init Theme early to prevent flash -->
    <script>
        if (localStorage.getItem('theme') === 'dark' || (!('theme' in localStorage) && window.matchMedia('(prefers-color-scheme: dark)').matches)) {
            document.documentElement.classList.add('dark');
        } else {
            document.documentElement.classList.remove('dark');
        }
    </script>
</head>
<body class="ambient-light-bg text-[#091540] dark:text-slate-100 transition-colors duration-300 antialiased selection:bg-[#ABD2FA] selection:text-[#091540]">

    <!-- Mobile Sidebar Backdrop -->
    <div id="sidebar-backdrop" onclick="toggleMobileSidebar(false)" class="fixed inset-0 bg-[#060D21]/65 backdrop-blur-sm z-40 hidden lg:hidden transition-opacity"></div>

    <div class="min-h-screen flex">
        <!-- ========================================================= -->
        <!-- SIDEBAR NAVIGASI (DEEP MIDNIGHT-SAPPHIRE & #ABD2FA)       -->
        <!-- ========================================================= -->
        <aside id="sidebar" class="sidebar-sapphire fixed lg:sticky top-0 left-0 z-50 h-screen w-72 shrink-0 text-white flex flex-col border-r border-[#ABD2FA]/20 transform -translate-x-full lg:translate-x-0 transition-transform duration-300 ease-out shadow-2xl">
            <!-- Brand Identity -->
            <div class="px-6 pt-6 pb-5 flex items-center justify-between border-b border-[#ABD2FA]/15">
                <a href="{{ route('dashboard') }}" class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-xl bg-gradient-to-br from-[#ABD2FA] via-[#7692FF] to-[#1E3F96] p-[1.5px] shadow-ice-sm">
                        <div class="w-full h-full rounded-[10px] bg-[#091540] flex items-center justify-center">
                            <i data-lucide="graduation-cap" class="w-5 h-5 text-[#ABD2FA]"></i>
                        </div>
                    </div>
                    <div>
                        <h1 class="text-base font-extrabold tracking-tight text-white">
                            SIAKAD <span class="text-[#ABD2FA]">TI UTM</span>
                        </h1>
                        <p class="text-[11px] font-medium text-[#ABD2FA]/75 tracking-wide">Teknik Informatika</p>
                    </div>
                </a>
                <button onclick="toggleMobileSidebar(false)" class="lg:hidden p-2 rounded-xl text-[#ABD2FA] hover:bg-white/10 transition" aria-label="Tutup Menu">
                    <i data-lucide="x" class="w-5 h-5"></i>
                </button>
            </div>

            <!-- Role Switcher (Simulasi 5 Peran Pengguna) -->
            <div class="px-4 py-4 border-b border-[#ABD2FA]/15">
                <div class="flex items-center justify-between mb-2 px-1">
                    <label for="role-switcher" class="text-[10px] font-bold uppercase tracking-widest text-[#ABD2FA]">
                        Simulasi Peran
                    </label>
                    <span class="text-[10px] font-semibold px-2 py-0.5 rounded-full bg-[#ABD2FA]/15 text-[#ABD2FA] border border-[#ABD2FA]/25">
                        5 Aktor
                    </span>
                </div>
                
                @php
                    $currentRole = Auth::user()->role ?? 'mahasiswa';
                    $roleEmails = [
                        'mahasiswa' => '240411100157@student.trunojoyo.ac.id',
                        'dosen_wali' => 'rika.yunitarini@trunojoyo.ac.id',
                        'kaprodi' => 'kaprodi.informatika@trunojoyo.ac.id',
                        'himatif' => 'himatif@student.trunojoyo.ac.id',
                        'admin' => 'admin.baak@trunojoyo.ac.id',
                    ];
                @endphp

                <div class="relative">
                    <select id="role-switcher" onchange="quickSwitchRole(this.value)"
                        class="w-full appearance-none rounded-xl sidebar-glass px-3.5 py-2.5 pr-9 text-xs font-semibold text-white focus:outline-none focus:ring-2 focus:ring-[#ABD2FA] cursor-pointer transition">
                        <option value="mahasiswa" {{ $currentRole === 'mahasiswa' ? 'selected' : '' }} class="bg-[#091540] text-white">Mahasiswa — Ahmad Fauzan</option>
                        <option value="dosen_wali" {{ $currentRole === 'dosen_wali' ? 'selected' : '' }} class="bg-[#091540] text-white">Dosen Wali — Dr. Rika Yunitarini</option>
                        <option value="kaprodi" {{ $currentRole === 'kaprodi' ? 'selected' : '' }} class="bg-[#091540] text-white">Kaprodi — Dr. Arik Kurniawati</option>
                        <option value="himatif" {{ $currentRole === 'himatif' ? 'selected' : '' }} class="bg-[#091540] text-white">HIMATIF — Pengurus UTM</option>
                        <option value="admin" {{ $currentRole === 'admin' ? 'selected' : '' }} class="bg-[#091540] text-white">Admin — BAAK TI UTM</option>
                    </select>
                    <i data-lucide="chevrons-up-down" class="w-4 h-4 text-[#ABD2FA] absolute right-3 top-1/2 -translate-y-1/2 pointer-events-none"></i>
                </div>

                <!-- Quick Role Pills -->
                <div class="flex flex-wrap gap-1.5 mt-2.5">
                    @foreach(['mahasiswa' => 'Mhs', 'dosen_wali' => 'Dosen', 'kaprodi' => 'Kaprodi', 'himatif' => 'HIMATIF', 'admin' => 'Admin'] as $rKey => $rLabel)
                        <button type="button" onclick="quickSwitchRole('{{ $rKey }}')"
                            class="px-2.5 py-1 rounded-lg text-[10px] font-bold transition border {{ $currentRole === $rKey ? 'bg-[#ABD2FA] text-[#091540] border-[#ABD2FA] shadow-ice-sm' : 'sidebar-glass text-[#ABD2FA]/90 border-[#ABD2FA]/20 hover:bg-[#ABD2FA]/20' }}">
                            {{ $rLabel }}
                        </button>
                    @endforeach
                </div>

                <!-- Hidden Quick Login Form for SSO Switching -->
                <form id="quickLoginForm" action="{{ route('login.quick') }}" method="POST" class="hidden">
                    @csrf
                    <input type="hidden" name="email" id="quickLoginEmail">
                </form>
            </div>

            <!-- Dynamic Sidebar Menu -->
            <nav id="sidebar-nav" class="flex-1 overflow-y-auto px-3.5 py-4 space-y-1.5">
                @if($currentRole === 'mahasiswa')
                    <button type="button" onclick="switchMainTab('dashboard')" id="navBtn_dashboard" class="sidebar-nav-btn nav-item-active w-full flex items-center justify-between px-3.5 py-2.5 rounded-xl text-xs font-bold transition">
                        <div class="flex items-center gap-3">
                            <i data-lucide="layout-dashboard" class="w-4 h-4"></i>
                            <span>Dashboard & Jadwal</span>
                        </div>
                    </button>

                    <button type="button" onclick="switchMainTab('krs')" id="navBtn_krs" class="sidebar-nav-btn text-[#ABD2FA]/80 hover:bg-white/10 hover:text-white w-full flex items-center justify-between px-3.5 py-2.5 rounded-xl text-xs font-bold transition">
                        <div class="flex items-center gap-3">
                            <i data-lucide="book-open" class="w-4 h-4"></i>
                            <span>KRS Reguler</span>
                        </div>
                        <span class="px-2 py-0.5 rounded-full text-[10px] font-extrabold bg-[#ABD2FA]/20 text-[#ABD2FA]" id="sidebarCartBadge">
                            {{ isset($krs) && $krs->courses ? $krs->courses->count() : 0 }}
                        </span>
                    </button>

                    <button type="button" onclick="switchMainTab('mbkm')" id="navBtn_mbkm" class="sidebar-nav-btn text-[#ABD2FA]/80 hover:bg-white/10 hover:text-white w-full flex items-center justify-between px-3.5 py-2.5 rounded-xl text-xs font-bold transition">
                        <div class="flex items-center gap-3">
                            <i data-lucide="sparkles" class="w-4 h-4"></i>
                            <span>Jalur MBKM</span>
                        </div>
                        @if(isset($mbkm) && $mbkm)
                            <span class="px-2 py-0.5 rounded-full text-[10px] font-extrabold {{ $mbkm->status === 'approved' ? 'bg-emerald-400/20 text-emerald-300' : 'bg-purple-400/20 text-purple-300' }}">
                                {{ $mbkm->status === 'approved' ? '20 SKS' : 'Diajukan' }}
                            </span>
                        @endif
                    </button>

                    <button type="button" onclick="switchMainTab('perwalian')" id="navBtn_perwalian" class="sidebar-nav-btn text-[#ABD2FA]/80 hover:bg-white/10 hover:text-white w-full flex items-center justify-between px-3.5 py-2.5 rounded-xl text-xs font-bold transition">
                        <div class="flex items-center gap-3">
                            <i data-lucide="users" class="w-4 h-4"></i>
                            <span>Perwalian & Form</span>
                        </div>
                        @if(isset($advisingProgress) && $advisingProgress->document_status === 'verified_archived')
                            <span class="px-2 py-0.5 rounded-full text-[10px] font-extrabold bg-emerald-400/20 text-emerald-300">Arsip</span>
                        @endif
                    </button>

                    <button type="button" onclick="switchMainTab('kuota')" id="navBtn_kuota" class="sidebar-nav-btn text-[#ABD2FA]/80 hover:bg-white/10 hover:text-white w-full flex items-center justify-between px-3.5 py-2.5 rounded-xl text-xs font-bold transition">
                        <div class="flex items-center gap-3">
                            <i data-lucide="message-square" class="w-4 h-4"></i>
                            <span>Permintaan Kuota</span>
                        </div>
                        <span class="px-2 py-0.5 rounded-full text-[10px] font-extrabold bg-amber-400/20 text-amber-300">
                            {{ isset($quotaRequests) ? $quotaRequests->count() : 0 }}
                        </span>
                    </button>

                    <button type="button" onclick="switchMainTab('cetak')" id="navBtn_cetak" class="sidebar-nav-btn text-[#ABD2FA]/80 hover:bg-white/10 hover:text-white w-full flex items-center justify-between px-3.5 py-2.5 rounded-xl text-xs font-bold transition">
                        <div class="flex items-center gap-3">
                            <i data-lucide="printer" class="w-4 h-4"></i>
                            <span>Cetak Lembar KRS</span>
                        </div>
                    </button>

                @elseif($currentRole === 'dosen_wali')
                    <button type="button" onclick="switchAdvisorTab('queue')" id="dsnNavBtn_queue" class="sidebar-nav-btn nav-item-active w-full flex items-center justify-between px-3.5 py-2.5 rounded-xl text-xs font-bold transition">
                        <div class="flex items-center gap-3">
                            <i data-lucide="user-check" class="w-4 h-4"></i>
                            <span>Antrean Validasi (ACC)</span>
                        </div>
                        <span class="px-2 py-0.5 rounded-full text-[10px] font-extrabold bg-[#091540] text-[#ABD2FA]">
                            {{ $stats['pending'] ?? 0 }}
                        </span>
                    </button>

                    <button type="button" onclick="switchAdvisorTab('bimbingan')" id="dsnNavBtn_bimbingan" class="sidebar-nav-btn text-[#ABD2FA]/80 hover:bg-white/10 hover:text-white w-full flex items-center justify-between px-3.5 py-2.5 rounded-xl text-xs font-bold transition">
                        <div class="flex items-center gap-3">
                            <i data-lucide="file-text" class="w-4 h-4"></i>
                            <span>Pemeriksaan Form</span>
                        </div>
                    </button>

                    <button type="button" onclick="switchAdvisorTab('schedule')" id="dsnNavBtn_schedule" class="sidebar-nav-btn text-[#ABD2FA]/80 hover:bg-white/10 hover:text-white w-full flex items-center justify-between px-3.5 py-2.5 rounded-xl text-xs font-bold transition">
                        <div class="flex items-center gap-3">
                            <i data-lucide="calendar" class="w-4 h-4"></i>
                            <span>Jadwal Perwalian SIAKAD</span>
                        </div>
                    </button>

                    <button type="button" onclick="switchAdvisorTab('monitoring')" id="dsnNavBtn_monitoring" class="sidebar-nav-btn text-[#ABD2FA]/80 hover:bg-white/10 hover:text-white w-full flex items-center justify-between px-3.5 py-2.5 rounded-xl text-xs font-bold transition">
                        <div class="flex items-center gap-3">
                            <i data-lucide="bar-chart-2" class="w-4 h-4"></i>
                            <span>Monitoring Kuota</span>
                        </div>
                    </button>

                @elseif($currentRole === 'kaprodi' || $currentRole === 'admin')
                    <button type="button" onclick="switchKaprodiTab('quota')" id="kpNavBtn_quota" class="sidebar-nav-btn nav-item-active w-full flex items-center justify-between px-3.5 py-2.5 rounded-xl text-xs font-bold transition">
                        <div class="flex items-center gap-3">
                            <i data-lucide="trending-up" class="w-4 h-4"></i>
                            <span>Evaluasi Kuota Penuh</span>
                        </div>
                        <span class="px-2 py-0.5 rounded-full text-[10px] font-extrabold bg-[#091540] text-[#ABD2FA]">
                            {{ $stats['pending_quota_requests'] ?? 0 }}
                        </span>
                    </button>

                    <button type="button" onclick="switchKaprodiTab('mbkm')" id="kpNavBtn_mbkm" class="sidebar-nav-btn text-[#ABD2FA]/80 hover:bg-white/10 hover:text-white w-full flex items-center justify-between px-3.5 py-2.5 rounded-xl text-xs font-bold transition">
                        <div class="flex items-center gap-3">
                            <i data-lucide="sparkles" class="w-4 h-4"></i>
                            <span>Validasi Jalur MBKM</span>
                        </div>
                        <span class="px-2 py-0.5 rounded-full text-[10px] font-extrabold bg-[#ABD2FA]/20 text-[#ABD2FA]">
                            {{ $stats['pending_mbkm'] ?? 0 }}
                        </span>
                    </button>

                    <button type="button" onclick="switchKaprodiTab('krs_management')" id="kpNavBtn_krs_management" class="sidebar-nav-btn text-[#ABD2FA]/80 hover:bg-white/10 hover:text-white w-full flex items-center justify-between px-3.5 py-2.5 rounded-xl text-xs font-bold transition">
                        <div class="flex items-center gap-3">
                            <i data-lucide="sliders" class="w-4 h-4"></i>
                            <span>Masa KRS & Mata Kuliah</span>
                        </div>
                    </button>

                    <button type="button" onclick="switchKaprodiTab('analysis')" id="kpNavBtn_analysis" class="sidebar-nav-btn text-[#ABD2FA]/80 hover:bg-white/10 hover:text-white w-full flex items-center justify-between px-3.5 py-2.5 rounded-xl text-xs font-bold transition">
                        <div class="flex items-center gap-3">
                            <i data-lucide="door-open" class="w-4 h-4"></i>
                            <span>Distribusi Ruangan</span>
                        </div>
                    </button>

                    <button type="button" onclick="switchKaprodiTab('logs')" id="kpNavBtn_logs" class="sidebar-nav-btn text-[#ABD2FA]/80 hover:bg-white/10 hover:text-white w-full flex items-center justify-between px-3.5 py-2.5 rounded-xl text-xs font-bold transition">
                        <div class="flex items-center gap-3">
                            <i data-lucide="activity" class="w-4 h-4"></i>
                            <span>Log Sistem & Audit</span>
                        </div>
                    </button>

                @elseif($currentRole === 'himatif')
                    <button type="button" class="sidebar-nav-btn nav-item-active w-full flex items-center justify-between px-3.5 py-2.5 rounded-xl text-xs font-bold transition">
                        <div class="flex items-center gap-3">
                            <i data-lucide="megaphone" class="w-4 h-4"></i>
                            <span>Advokasi Kuota Mahasiswa</span>
                        </div>
                    </button>
                @endif

                <!-- BPMN Diagram Button -->
                <div class="pt-4 mt-4 border-t border-[#ABD2FA]/15 space-y-2">
                    <button type="button" onclick="showBpmnModal()"
                        class="w-full flex items-center justify-center gap-2 px-3.5 py-2.5 rounded-xl text-xs font-extrabold bg-[#ABD2FA]/15 text-[#ABD2FA] hover:bg-[#ABD2FA]/25 border border-[#ABD2FA]/30 transition shadow-ice-sm">
                        <i data-lucide="workflow" class="w-4 h-4 text-[#ABD2FA]"></i>
                        <span>Alur BPMN To-Be</span>
                    </button>

                    <button type="button" onclick="confirmResetSimulation()"
                        class="w-full flex items-center justify-center gap-2 px-3.5 py-2 rounded-xl text-xs font-bold text-rose-300 hover:bg-rose-500/20 border border-rose-400/20 transition">
                        <i data-lucide="refresh-cw" class="w-3.5 h-3.5"></i>
                        <span>Reset Basis Data</span>
                    </button>
                </div>
            </nav>

            <!-- Active User Profile Footer -->
            <div class="p-4 border-t border-[#ABD2FA]/15">
                <div class="sidebar-glass rounded-2xl p-3 flex items-center gap-3">
                    <div id="sidebar-avatar" class="w-10 h-10 rounded-xl bg-gradient-to-br from-[#ABD2FA] to-[#638BFF] flex items-center justify-center font-extrabold text-[#091540] text-sm shrink-0 shadow-ice-sm">
                        {{ strtoupper(substr(Auth::user()->name ?? 'AF', 0, 2)) }}
                    </div>
                    <div class="min-w-0 flex-1">
                        <p id="sidebar-user-name" class="text-xs font-bold text-white truncate">{{ Auth::user()->name }}</p>
                        <p id="sidebar-user-id" class="text-[11px] text-[#ABD2FA]/80 truncate">
                            @if(Auth::user()->role === 'mahasiswa')
                                NIM. {{ Auth::user()->identifier }}
                            @elseif(Auth::user()->role === 'dosen_wali')
                                Dosen Pembimbing Akademik • NIP. {{ Auth::user()->identifier }}
                            @elseif(Auth::user()->role === 'kaprodi' || Auth::user()->role === 'admin')
                                Koordinator Program Studi • NIP. {{ Auth::user()->identifier }}
                            @else
                                {{ Auth::user()->role_label }}
                            @endif
                        </p>
                    </div>
                    <form action="{{ route('logout') }}" method="POST" class="inline">
                        @csrf
                        <button type="submit" class="p-1.5 rounded-lg text-[#ABD2FA]/70 hover:text-white hover:bg-white/10 transition" title="Keluar">
                            <i data-lucide="log-out" class="w-4 h-4"></i>
                        </button>
                    </form>
                </div>
            </div>
        </aside>

        <!-- ========================================================= -->
        <!-- MAIN WORKSPACE                                            -->
        <!-- ========================================================= -->
        <div class="flex-1 flex flex-col min-w-0">
            <!-- Sticky Glass Topbar -->
            <header class="sticky top-0 z-30 bg-white/80 dark:bg-[#060D21]/80 backdrop-blur-xl border-b border-[#ABD2FA]/45 dark:border-[#ABD2FA]/15 px-4 sm:px-6 lg:px-8 h-16 flex items-center justify-between gap-4 transition-colors">
                <div class="flex items-center gap-3 min-w-0">
                    <button onclick="toggleMobileSidebar(true)" class="lg:hidden p-2.5 rounded-xl bg-[#D6E9FD]/70 dark:bg-[#0E1A3B] text-[#091540] dark:text-[#ABD2FA] hover:bg-[#ABD2FA]/60 transition" aria-label="Buka Menu">
                        <i data-lucide="menu" class="w-5 h-5"></i>
                    </button>
                    <div class="min-w-0">
                        <div class="flex items-center gap-1.5 text-[11px] font-semibold text-slate-500 dark:text-slate-400">
                            <span>SIAKAD UTM</span>
                            <i data-lucide="chevron-right" class="w-3 h-3 text-[#638BFF]"></i>
                            <span id="topbar-role-label" class="text-[#1E3F96] dark:text-[#ABD2FA] font-bold">
                                {{ Auth::user()->role_label ?? ucfirst(Auth::user()->role) }}
                            </span>
                        </div>
                        <h2 id="topbar-page-title" class="text-base sm:text-lg font-extrabold text-[#091540] dark:text-white truncate">
                            Portal Akademik Terintegrasi
                        </h2>
                    </div>
                </div>

                <!-- Topbar Right Controls -->
                <div class="flex items-center gap-2 sm:gap-3 shrink-0">
                    <!-- Status Periode KRS & Semester Aktif -->
                    @php
                        $isKrsOpen = \App\Models\SystemSetting::isKrsOpen();
                    @endphp
                    <div class="hidden md:flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-[#D6E9FD]/70 dark:bg-[#0E1A3B] border border-[#ABD2FA]/70 dark:border-[#ABD2FA]/25">
                        <span class="w-2 h-2 rounded-full {{ $isKrsOpen ? 'bg-emerald-500 animate-pulse' : 'bg-amber-500' }}"></span>
                        <span class="text-xs font-bold text-[#091540] dark:text-[#ABD2FA]">Ganjil 2026/2027</span>
                        <span class="text-[10px] font-bold px-2 py-0.5 rounded-full {{ $isKrsOpen ? 'bg-emerald-500/15 text-emerald-700 dark:text-emerald-300' : 'bg-amber-500/15 text-amber-700 dark:text-amber-300' }}">
                            {{ $isKrsOpen ? 'KRS Dibuka' : 'KRS Ditutup' }}
                        </span>
                    </div>

                    <!-- Light / Dark Theme Toggle -->
                    <button onclick="toggleTheme()" title="Ganti Mode Terang / Gelap"
                        class="p-2.5 rounded-xl bg-[#D6E9FD]/65 dark:bg-[#0E1A3B] text-[#091540] dark:text-[#ABD2FA] hover:bg-[#ABD2FA]/60 dark:hover:bg-[#17347A] border border-[#ABD2FA]/60 dark:border-[#ABD2FA]/20 transition">
                        <i id="theme-icon" data-lucide="moon" class="w-4 h-4"></i>
                    </button>

                    <!-- Notification Modal Trigger -->
                    <button onclick="openNotificationModal()" title="Pengumuman & Notifikasi"
                        class="relative p-2.5 rounded-xl bg-[#D6E9FD]/65 dark:bg-[#0E1A3B] text-[#091540] dark:text-[#ABD2FA] hover:bg-[#ABD2FA]/60 dark:hover:bg-[#17347A] border border-[#ABD2FA]/60 dark:border-[#ABD2FA]/20 transition">
                        <i data-lucide="bell" class="w-4 h-4"></i>
                        @if(isset($broadcast) && $broadcast && $broadcast->is_active)
                            <span id="notif-badge" class="absolute -top-1 -right-1 w-4 h-4 rounded-full bg-gradient-to-r from-[#1E3F96] to-[#638BFF] text-[10px] font-bold text-white flex items-center justify-center shadow">
                                1
                            </span>
                        @endif
                    </button>

                    <!-- BPMN Modal Quick Pill -->
                    <button onclick="showBpmnModal()" title="Diagram BPMN To-Be"
                        class="hidden sm:flex items-center gap-1.5 px-3 py-1.5 rounded-xl btn-ice-primary text-white text-xs font-bold transition shadow-ice-sm">
                        <i data-lucide="git-pull-request" class="w-3.5 h-3.5"></i>
                        <span>BPMN</span>
                    </button>
                </div>
            </header>

            <!-- Dynamic Content Container -->
            <main id="main-content" class="flex-1 p-4 sm:p-6 lg:p-8 max-w-7xl w-full mx-auto space-y-6">
                @yield('content')
            </main>

            <!-- Footer -->
            <footer class="px-6 py-4 border-t border-[#ABD2FA]/40 dark:border-[#ABD2FA]/15 text-center sm:text-left flex flex-col sm:flex-row items-center justify-between gap-2 text-xs text-slate-600 dark:text-slate-400">
                <p>© 2026 <strong class="text-[#091540] dark:text-[#ABD2FA]">Teknik Informatika</strong> — Universitas Trunojoyo Madura.</p>
                <p class="flex items-center gap-2">
                    <span class="w-2 h-2 rounded-full bg-[#ABD2FA] ring-2 ring-[#638BFF]/40"></span>
                    SIAKAD KRS • Ice Sky Edition
                </p>
            </footer>
        </div>
    </div>

    <!-- Notification Modal -->
    <div id="notificationModal" class="fixed inset-0 z-50 hidden flex items-center justify-center p-4 bg-[#060D21]/70 backdrop-blur-sm">
        <div class="glass-card rounded-3xl shadow-2xl max-w-lg w-full overflow-hidden animate-view border border-[#ABD2FA]/40">
            <div class="px-6 py-4 border-b border-[#ABD2FA]/40 dark:border-[#ABD2FA]/15 flex items-center justify-between bg-gradient-to-r from-[#D6E9FD]/50 to-transparent dark:from-[#17347A]/40">
                <div class="flex items-center gap-2.5">
                    <div class="w-8 h-8 rounded-xl bg-gradient-to-br from-[#1E3F96] to-[#638BFF] flex items-center justify-center text-white">
                        <i data-lucide="bell" class="w-4 h-4 text-[#ABD2FA]"></i>
                    </div>
                    <h3 class="text-base font-extrabold text-[#091540] dark:text-white">Pusat Notifikasi & Pengumuman</h3>
                </div>
                <button onclick="closeNotificationModal()" class="p-1.5 rounded-xl text-slate-500 hover:bg-[#ABD2FA]/30 hover:text-[#091540] dark:text-slate-300 dark:hover:text-white transition">
                    <i data-lucide="x" class="w-4 h-4"></i>
                </button>
            </div>
            <div class="p-6 text-sm space-y-3">
                @if(isset($broadcast) && $broadcast && $broadcast->is_active)
                    <div class="p-4 rounded-2xl bg-gradient-to-r from-[#D6E9FD]/60 to-[#F2F8FF] dark:from-[#0E1A3B] dark:to-[#10245B] border border-[#ABD2FA]/50 space-y-1.5">
                        <div class="flex items-center justify-between">
                            <span class="font-bold text-[#091540] dark:text-[#ABD2FA] text-xs">Pengumuman: {{ $broadcast->sender_name ?? 'Kaprodi / Dosen Wali' }}</span>
                            <span class="text-[10px] text-slate-500 dark:text-slate-400 font-mono">{{ $broadcast->created_at->diffForHumans() }}</span>
                        </div>
                        <p class="text-xs text-[#091540]/90 dark:text-slate-200 leading-relaxed">{{ $broadcast->message }}</p>
                    </div>
                @else
                    <div class="py-8 text-center text-slate-400 dark:text-slate-500 text-xs">
                        <i data-lucide="bell-off" class="w-8 h-8 mx-auto mb-2 opacity-50"></i>
                        Tidak ada pengumuman baru saat ini.
                    </div>
                @endif
            </div>
            <div class="px-6 py-4 bg-[#F2F8FF]/80 dark:bg-[#060D21]/60 border-t border-[#ABD2FA]/30 dark:border-[#ABD2FA]/15 flex items-center justify-end">
                <button type="button" onclick="closeNotificationModal()" class="btn-ice-primary text-white text-xs font-bold px-4 py-2 rounded-xl">
                    Tutup
                </button>
            </div>
        </div>
    </div>

    <!-- BPMN FIX VIEWER MODAL -->
    <div id="bpmnModal" class="fixed inset-0 z-50 hidden items-center justify-center p-3 sm:p-6 bg-[#060D21]/85 backdrop-blur-md">
        <div class="glass-card rounded-3xl max-w-6xl w-full h-[92vh] flex flex-col shadow-2xl border border-[#ABD2FA]/50 dark:border-[#ABD2FA]/25 overflow-hidden animate-view">
            <!-- Modal Header -->
            <div class="px-6 py-4 border-b border-[#ABD2FA]/30 dark:border-[#ABD2FA]/15 flex items-center justify-between bg-gradient-to-r from-[#D6E9FD]/70 to-white/70 dark:from-[#17347A]/60 dark:to-[#0E1A3B]">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-2xl bg-gradient-to-br from-[#1E3F96] to-[#ABD2FA] flex items-center justify-center text-white shadow-xs">
                        <i data-lucide="workflow" class="w-5 h-5 text-white"></i>
                    </div>
                    <div>
                        <h3 class="font-extrabold text-sm text-[#091540] dark:text-white leading-tight">Pemodelan Proses Bisnis KRS Terintegrasi (BPMN To-Be)</h3>
                        <p class="text-[11px] text-slate-600 dark:text-slate-300">Diagram Alur Resmi Berdasarkan Dokumen BPMN_SIAKAD_FIX.png & LAPORAN_TA.pdf</p>
                    </div>
                </div>
                <!-- Controls & Close -->
                <div class="flex items-center gap-2">
                    <!-- Zoom Controls -->
                    <div class="hidden sm:flex items-center gap-1 bg-white dark:bg-[#0E1A3B] px-2 py-1 rounded-xl border border-[#ABD2FA]/40 dark:border-[#ABD2FA]/20">
                        <button type="button" onclick="zoomBpmn(-0.15)" class="p-1 text-slate-600 dark:text-slate-300 hover:text-blue-600 transition" title="Perkecil">
                            <i data-lucide="zoom-out" class="w-4 h-4"></i>
                        </button>
                        <span id="bpmnZoomLevel" class="text-[10px] font-mono font-bold text-slate-700 dark:text-slate-200 px-1.5 min-w-[38px] text-center">100%</span>
                        <button type="button" onclick="zoomBpmn(0.15)" class="p-1 text-slate-600 dark:text-slate-300 hover:text-blue-600 transition" title="Perbesar">
                            <i data-lucide="zoom-in" class="w-4 h-4"></i>
                        </button>
                        <button type="button" onclick="resetBpmnZoom()" class="p-1 text-slate-600 dark:text-slate-300 hover:text-blue-600 transition text-[10px] font-bold" title="Reset Zoom">
                            Reset
                        </button>
                    </div>

                    <a href="{{ asset('BPMN_SIAKAD_FIX.png') }}" target="_blank" class="px-3.5 py-1.5 rounded-xl bg-white dark:bg-[#0E1A3B] border border-[#ABD2FA]/60 text-xs font-bold text-[#091540] dark:text-[#ABD2FA] hover:bg-[#ABD2FA]/20 transition flex items-center gap-1.5 shadow-xs">
                        <i data-lucide="external-link" class="w-3.5 h-3.5"></i>
                        <span>Buka Gambar Penuh</span>
                    </a>
                    <button type="button" onclick="closeBpmnModal()" class="p-2 rounded-xl text-slate-500 dark:text-slate-400 hover:text-[#091540] dark:hover:text-white hover:bg-white/20 transition" title="Tutup Modal">
                        <i data-lucide="x" class="w-5 h-5"></i>
                    </button>
                </div>
            </div>

            <!-- Modal Image Body with Zoom Container -->
            <div id="bpmnScrollContainer" class="flex-1 bg-[#F2F8FF] dark:bg-[#060D21] overflow-auto p-4 flex items-center justify-center relative">
                <img 
                    id="bpmnDiagramImg"
                    src="{{ asset('BPMN_SIAKAD_FIX.png') }}" 
                    alt="BPMN SIAKAD FIX To-Be Diagram" 
                    class="max-w-none w-auto max-h-[80vh] rounded-xl shadow-2xl object-contain border border-[#ABD2FA]/30 dark:border-[#ABD2FA]/20 transition-transform duration-200" 
                    onerror="this.onerror=null; this.src='/BPMN_SIAKAD_FIX.png'; document.getElementById('bpmnFallbackBox').classList.remove('hidden');"
                />
                <!-- Error fallback box (if needed) -->
                <div id="bpmnFallbackBox" class="hidden absolute p-6 rounded-2xl bg-white dark:bg-[#0E1A3B] border border-[#ABD2FA] text-center shadow-2xl space-y-3 max-w-md">
                    <i data-lucide="alert-circle" class="w-8 h-8 text-amber-500 mx-auto"></i>
                    <p class="text-xs text-slate-700 dark:text-slate-200 font-semibold">Diagram tersimpan di folder <code class="bg-slate-100 dark:bg-slate-800 px-1 py-0.5 rounded">public/BPMN_SIAKAD_FIX.png</code>.</p>
                    <a href="/BPMN_SIAKAD_FIX.png" target="_blank" class="inline-block px-4 py-2 rounded-xl btn-ice-primary text-white font-bold text-xs">
                        Klik untuk Membuka Langsung
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- Scripts -->
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            if (window.lucide) {
                lucide.createIcons();
            }
            updateThemeIcon();
        });

        function toggleMobileSidebar(open) {
            const sidebar = document.getElementById('sidebar');
            const backdrop = document.getElementById('sidebar-backdrop');
            if (open) {
                sidebar.classList.remove('-translate-x-full');
                backdrop.classList.remove('hidden');
            } else {
                sidebar.classList.add('-translate-x-full');
                backdrop.classList.add('hidden');
            }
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
            const icon = document.getElementById('theme-icon');
            if (!icon) return;
            const isDark = document.documentElement.classList.contains('dark');
            icon.setAttribute('data-lucide', isDark ? 'sun' : 'moon');
            if (window.lucide) lucide.createIcons();
        }

        function openNotificationModal() {
            document.getElementById('notificationModal').classList.remove('hidden');
        }

        function closeNotificationModal() {
            document.getElementById('notificationModal').classList.add('hidden');
        }

        let currentBpmnScale = 1;
        function showBpmnModal() {
            const m = document.getElementById('bpmnModal');
            m.classList.remove('hidden');
            m.classList.add('flex');
            resetBpmnZoom();
            if (window.lucide) lucide.createIcons();
        }

        function closeBpmnModal() {
            const m = document.getElementById('bpmnModal');
            m.classList.add('hidden');
            m.classList.remove('flex');
        }

        function zoomBpmn(delta) {
            currentBpmnScale = Math.min(3, Math.max(0.5, currentBpmnScale + delta));
            const img = document.getElementById('bpmnDiagramImg');
            if (img) img.style.transform = `scale(${currentBpmnScale})`;
            const lbl = document.getElementById('bpmnZoomLevel');
            if (lbl) lbl.textContent = Math.round(currentBpmnScale * 100) + '%';
        }

        function resetBpmnZoom() {
            currentBpmnScale = 1;
            const img = document.getElementById('bpmnDiagramImg');
            if (img) img.style.transform = 'scale(1)';
            const lbl = document.getElementById('bpmnZoomLevel');
            if (lbl) lbl.textContent = '100%';
        }

        const roleEmails = {
            'mahasiswa': '240411100157@student.trunojoyo.ac.id',
            'dosen_wali': 'rika.yunitarini@trunojoyo.ac.id',
            'kaprodi': 'kaprodi.informatika@trunojoyo.ac.id',
            'himatif': 'himatif@student.trunojoyo.ac.id',
            'admin': 'admin.baak@trunojoyo.ac.id',
        };

        function quickSwitchRole(role) {
            const email = roleEmails[role] || roleEmails['mahasiswa'];
            document.getElementById('quickLoginEmail').value = email;
            document.getElementById('quickLoginForm').submit();
        }

        function confirmResetSimulation() {
            Swal.fire({
                title: 'Reset Basis Data Simulasi?',
                text: 'Semua draf KRS, permintaan kuota, jadwal perwalian, dan pendaftaran MBKM akan diinisialisasi ulang ke skenario awal.',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#1E3F96',
                cancelButtonColor: '#64748b',
                confirmButtonText: 'Ya, Reset Data',
                cancelButtonText: 'Batal'
            }).then((result) => {
                if (result.isConfirmed) {
                    fetch('{{ route('simulation.reset') }}', {
                        method: 'POST',
                        headers: {
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                            'Accept': 'application/json'
                        }
                    })
                    .then(res => res.json())
                    .then(data => {
                        Swal.fire({
                            title: 'Berhasil Direset!',
                            text: data.message || 'Basis data berhasil dipulihkan ke kondisi awal skenario.',
                            icon: 'success',
                            confirmButtonColor: '#1E3F96'
                        }).then(() => {
                            window.location.reload();
                        });
                    })
                    .catch(err => {
                        Swal.fire('Gagal!', 'Terjadi kesalahan jaringan.', 'error');
                    });
                }
            });
        }
    </script>

    @stack('scripts')
</body>
</html>
