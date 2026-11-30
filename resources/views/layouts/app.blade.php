<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $title ?? 'SIAKAD KRS | S1 Teknik Informatika UTM' }}</title>

    <!-- Google Fonts: SN Pro (Headlines), Inter (Body) & JetBrains Mono -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=JetBrains+Mono:wght@400;600&family=SN+Pro:wght@600;700;800;900&display=swap" rel="stylesheet">

    <!-- SweetAlert2 Styles -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">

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
<body class="ambient-light-bg text-[#151531] dark:text-[#F8F9FA] transition-colors duration-200 antialiased selection:bg-[#E1E1FD] selection:text-[#151531]">

    <a href="#main-content" class="skip-link">Lewati ke konten utama</a>

    <!-- Mobile Sidebar Backdrop -->
    <div id="sidebar-backdrop" onclick="toggleMobileSidebar(false)" class="fixed inset-0 bg-[#151531]/50 z-40 hidden lg:hidden" aria-hidden="true"></div>

    <div class="min-h-screen flex">
        <!-- ========================================================= -->
        <!-- SIDEBAR NAVIGASI (JUNE DESIGN SYSTEM)                     -->
        <!-- ========================================================= -->
        <aside id="sidebar" aria-label="Navigasi Utama" class="sidebar-surface fixed lg:sticky top-0 left-0 z-50 h-screen w-72 shrink-0 flex flex-col border-r border-[#EAECEF] dark:border-[#2A2A63] transform -translate-x-full lg:translate-x-0 transition-transform duration-200 ease-out">
            <!-- Brand Identity -->
            <div class="px-5 py-4 flex items-center justify-between border-b border-[#EAECEF] dark:border-[#2A2A63]">
                <a href="{{ route('dashboard') }}" class="flex items-center gap-3 min-h-[44px]">
                    <div class="w-9 h-9 rounded-xl bg-[#6868F7] text-white flex items-center justify-center shrink-0 shadow-xs">
                        <x-icon name="academic-cap" class="w-5 h-5" />
                    </div>
                    <div>
                        <span class="font-display block text-base font-extrabold tracking-tight text-[#151531] dark:text-white leading-none">
                            SIAKAD <span class="text-[#6868F7] dark:text-[#8686F9]">UTM</span>
                        </span>
                        <span class="block text-[11px] font-medium text-[#5F5F5F] dark:text-[#A4A4FA] mt-1">Teknik Informatika</span>
                    </div>
                </a>
                <button type="button" onclick="toggleMobileSidebar(false)" class="lg:hidden min-w-[44px] min-h-[44px] flex items-center justify-center rounded-xl text-[#495057] dark:text-[#C3C3FC] hover:bg-[#F7F7F8] dark:hover:bg-[#1D1D42] transition" aria-label="Tutup Menu Navigasi">
                    <x-icon name="x-mark" class="w-5 h-5" />
                </button>
            </div>

            <!-- Role Switcher (Simulasi 5 Peran Pengguna) -->
            <div class="px-4 py-3.5 border-b border-[#EAECEF] dark:border-[#2A2A63]">
                <div class="flex items-center justify-between mb-2 px-0.5">
                    <label for="role-switcher" class="text-[11px] font-bold uppercase tracking-wider text-[#5353C6] dark:text-[#A4A4FA]">
                        Simulasi Peran
                    </label>
                    <span class="text-[11px] font-semibold px-2 py-0.5 rounded-md bg-[#F0F0FE] dark:bg-[#252552] text-[#5353C6] dark:text-[#C3C3FC] border border-[#E1E1FD] dark:border-[#3E3E94]">
                        5 Aktor
                    </span>
                </div>

                @php
                    $currentUser = Auth::user();
                    $currentRole = $currentUser->role ?? 'mahasiswa';
                    $roleEmails = [
                        'mahasiswa' => '240411100157@student.trunojoyo.ac.id',
                        'dosen_wali' => 'rika.yunitarini@trunojoyo.ac.id',
                        'kaprodi' => 'kaprodi.informatika@trunojoyo.ac.id',
                        'himatif' => 'advokasi.himatif@trunojoyo.ac.id',
                        'admin' => 'admin.informatika@trunojoyo.ac.id',
                    ];
                @endphp

                <div class="relative">
                    <select id="role-switcher" onchange="quickSwitchRole(this.value)"
                        class="w-full min-h-[40px] appearance-none rounded-xl bg-[#F7F7F8] dark:bg-[#1D1D42] border border-[#EAECEF] dark:border-[#2A2A63] px-3 py-2 pr-9 text-xs font-semibold text-[#151531] dark:text-white hover:border-[#C3C3FC] transition">
                        <option value="mahasiswa" {{ $currentRole === 'mahasiswa' ? 'selected' : '' }}>Mahasiswa: Ahmad Maulana Ishaq</option>
                        <option value="dosen_wali" {{ $currentRole === 'dosen_wali' ? 'selected' : '' }}>Dosen Wali: Dr. Rika Yunitarini</option>
                        <option value="kaprodi" {{ $currentRole === 'kaprodi' ? 'selected' : '' }}>Kaprodi: Dr. Arik Kurniawati</option>
                        <option value="himatif" {{ $currentRole === 'himatif' ? 'selected' : '' }}>HIMATIF: Pengurus Advokasi</option>
                        <option value="admin" {{ ($currentUser->email ?? '') === 'admin.informatika@trunojoyo.ac.id' ? 'selected' : '' }}>Admin: Alias Kaprodi Prodi</option>
                    </select>
                    <x-icon name="arrows-up-down" class="w-4 h-4 text-[#868E96] dark:text-[#A4A4FA] absolute right-3 top-1/2 -translate-y-1/2 pointer-events-none" />
                </div>

                <!-- Quick Role Pills -->
                <div class="grid grid-cols-5 gap-1 mt-2">
                    @foreach(['mahasiswa' => 'Mhs', 'dosen_wali' => 'Dosen', 'kaprodi' => 'Kaprodi', 'himatif' => 'Himatif', 'admin' => 'Admin'] as $rKey => $rLabel)
                        @php
                            $isPillActive = ($rKey === 'admin')
                                ? (($currentUser->email ?? '') === 'admin.informatika@trunojoyo.ac.id')
                                : ($currentRole === $rKey && ($currentUser->email ?? '') !== 'admin.informatika@trunojoyo.ac.id');
                        @endphp
                        <button type="button" onclick="quickSwitchRole('{{ $rKey }}')"
                            class="min-h-[32px] px-1.5 py-1 rounded-lg text-[11px] font-bold transition border {{ $isPillActive ? 'bg-[#6868F7] text-white border-[#5353C6] shadow-xs' : 'bg-[#F7F7F8] dark:bg-[#1D1D42] text-[#495057] dark:text-[#C3C3FC] border-[#EAECEF] dark:border-[#2A2A63] hover:bg-[#F0F0FE] hover:text-[#5353C6] dark:hover:bg-[#252552]' }}">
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
            <nav id="sidebar-nav" class="flex-1 overflow-y-auto px-3 py-4 space-y-1" aria-label="Menu Portal">
                <div class="px-3 pb-1 text-[10px] font-bold uppercase tracking-widest text-[#868E96] dark:text-[#A4A4FA]">
                    Menu Portal
                </div>

                @if($currentRole === 'mahasiswa')
                    <button type="button" onclick="switchMainTab('dashboard')" id="navBtn_dashboard" class="sidebar-nav-btn nav-item-active w-full min-h-[44px] flex items-center justify-between px-3 py-2.5 rounded-xl text-xs font-semibold transition">
                        <div class="flex items-center gap-3">
                            <x-icon name="squares-2x2" class="w-4 h-4" />
                            <span>Dashboard & Jadwal</span>
                        </div>
                    </button>

                    <button type="button" onclick="switchMainTab('krs')" id="navBtn_krs" class="sidebar-nav-btn text-[#495057] dark:text-[#C3C3FC] hover:bg-[#F7F7F8] dark:hover:bg-[#1D1D42] w-full min-h-[44px] flex items-center justify-between px-3 py-2.5 rounded-xl text-xs font-semibold transition">
                        <div class="flex items-center gap-3">
                            <x-icon name="book-open" class="w-4 h-4" />
                            <span>KRS Reguler</span>
                        </div>
                        <span class="px-2 py-0.5 rounded-md text-[11px] font-bold bg-[#F0F0FE] dark:bg-[#252552] text-[#5353C6] dark:text-[#C3C3FC] border border-[#E1E1FD] dark:border-[#3E3E94]" id="sidebarCartBadge">
                            {{ isset($krs) && $krs->courses ? $krs->courses->count() : 0 }}
                        </span>
                    </button>

                    <button type="button" onclick="switchMainTab('mbkm')" id="navBtn_mbkm" class="sidebar-nav-btn text-[#495057] dark:text-[#C3C3FC] hover:bg-[#F7F7F8] dark:hover:bg-[#1D1D42] w-full min-h-[44px] flex items-center justify-between px-3 py-2.5 rounded-xl text-xs font-semibold transition">
                        <div class="flex items-center gap-3">
                            <x-icon name="academic-cap" class="w-4 h-4" />
                            <span>Jalur MBKM</span>
                        </div>
                        @if(isset($mbkm) && $mbkm)
                            <span class="px-2 py-0.5 rounded-md text-[11px] font-bold {{ $mbkm->status === 'approved' ? 'bg-emerald-50 dark:bg-emerald-950/60 text-emerald-700 dark:text-emerald-300 border border-emerald-200 dark:border-emerald-800' : 'bg-[#F0F0FE] dark:bg-[#252552] text-[#5353C6] dark:text-[#C3C3FC] border border-[#E1E1FD] dark:border-[#3E3E94]' }}">
                                {{ $mbkm->status === 'approved' ? '20 SKS' : 'Diajukan' }}
                            </span>
                        @endif
                    </button>

                    <button type="button" onclick="switchMainTab('perwalian')" id="navBtn_perwalian" class="sidebar-nav-btn text-[#495057] dark:text-[#C3C3FC] hover:bg-[#F7F7F8] dark:hover:bg-[#1D1D42] w-full min-h-[44px] flex items-center justify-between px-3 py-2.5 rounded-xl text-xs font-semibold transition">
                        <div class="flex items-center gap-3">
                            <x-icon name="users" class="w-4 h-4" />
                            <span>Perwalian & Form</span>
                        </div>
                        @if(isset($advisingProgress) && $advisingProgress->document_status === 'verified_archived')
                            <span class="px-2 py-0.5 rounded-md text-[11px] font-bold bg-emerald-50 dark:bg-emerald-950/60 text-emerald-700 dark:text-emerald-300 border border-emerald-200 dark:border-emerald-800">Arsip</span>
                        @endif
                    </button>

                    <button type="button" onclick="switchMainTab('kuota')" id="navBtn_kuota" class="sidebar-nav-btn text-[#495057] dark:text-[#C3C3FC] hover:bg-[#F7F7F8] dark:hover:bg-[#1D1D42] w-full min-h-[44px] flex items-center justify-between px-3 py-2.5 rounded-xl text-xs font-semibold transition">
                        <div class="flex items-center gap-3">
                            <x-icon name="chat-bubble" class="w-4 h-4" />
                            <span>Permintaan Kuota</span>
                        </div>
                        <span class="px-2 py-0.5 rounded-md text-[11px] font-bold bg-amber-50 dark:bg-amber-950/60 text-amber-800 dark:text-amber-200 border border-amber-200 dark:border-amber-800">
                            {{ isset($quotaRequests) ? $quotaRequests->count() : 0 }}
                        </span>
                    </button>

                    <button type="button" onclick="switchMainTab('cetak')" id="navBtn_cetak" class="sidebar-nav-btn text-[#495057] dark:text-[#C3C3FC] hover:bg-[#F7F7F8] dark:hover:bg-[#1D1D42] w-full min-h-[44px] flex items-center justify-between px-3 py-2.5 rounded-xl text-xs font-semibold transition">
                        <div class="flex items-center gap-3">
                            <x-icon name="printer" class="w-4 h-4" />
                            <span>Cetak Lembar KRS</span>
                        </div>
                    </button>

                @elseif($currentRole === 'dosen_wali')
                    <button type="button" onclick="switchAdvisorTab('queue')" id="dsnNavBtn_queue" class="sidebar-nav-btn nav-item-active w-full min-h-[44px] flex items-center justify-between px-3 py-2.5 rounded-xl text-xs font-semibold transition">
                        <div class="flex items-center gap-3">
                            <x-icon name="clipboard-check" class="w-4 h-4" />
                            <span>Antrean Validasi (ACC)</span>
                        </div>
                        <span class="px-2 py-0.5 rounded-md text-[11px] font-bold bg-white dark:bg-[#1D1D42] text-[#5353C6] dark:text-[#C3C3FC] border border-[#E1E1FD] dark:border-[#3E3E94]">
                            {{ $stats['pending'] ?? 0 }}
                        </span>
                    </button>

                    <button type="button" onclick="switchAdvisorTab('bimbingan')" id="dsnNavBtn_bimbingan" class="sidebar-nav-btn text-[#495057] dark:text-[#C3C3FC] hover:bg-[#F7F7F8] dark:hover:bg-[#1D1D42] w-full min-h-[44px] flex items-center justify-between px-3 py-2.5 rounded-xl text-xs font-semibold transition">
                        <div class="flex items-center gap-3">
                            <x-icon name="document-text" class="w-4 h-4" />
                            <span>Pemeriksaan Form</span>
                        </div>
                    </button>

                    <button type="button" onclick="switchAdvisorTab('schedule')" id="dsnNavBtn_schedule" class="sidebar-nav-btn text-[#495057] dark:text-[#C3C3FC] hover:bg-[#F7F7F8] dark:hover:bg-[#1D1D42] w-full min-h-[44px] flex items-center justify-between px-3 py-2.5 rounded-xl text-xs font-semibold transition">
                        <div class="flex items-center gap-3">
                            <x-icon name="calendar" class="w-4 h-4" />
                            <span>Jadwal Perwalian SIAKAD</span>
                        </div>
                    </button>

                    <button type="button" onclick="switchAdvisorTab('monitoring')" id="dsnNavBtn_monitoring" class="sidebar-nav-btn text-[#495057] dark:text-[#C3C3FC] hover:bg-[#F7F7F8] dark:hover:bg-[#1D1D42] w-full min-h-[44px] flex items-center justify-between px-3 py-2.5 rounded-xl text-xs font-semibold transition">
                        <div class="flex items-center gap-3">
                            <x-icon name="chart-bar" class="w-4 h-4" />
                            <span>Monitoring Kuota</span>
                        </div>
                    </button>

                @elseif($currentRole === 'kaprodi' || $currentRole === 'admin')
                    <button type="button" onclick="switchKaprodiTab('quota')" id="kpNavBtn_quota" class="sidebar-nav-btn nav-item-active w-full min-h-[44px] flex items-center justify-between px-3 py-2.5 rounded-xl text-xs font-semibold transition">
                        <div class="flex items-center gap-3">
                            <x-icon name="arrow-trending-up" class="w-4 h-4" />
                            <span>Evaluasi Kuota Penuh</span>
                        </div>
                        <span class="px-2 py-0.5 rounded-md text-[11px] font-bold bg-white dark:bg-[#1D1D42] text-[#5353C6] dark:text-[#C3C3FC] border border-[#E1E1FD] dark:border-[#3E3E94]">
                            {{ $stats['pending_quota_requests'] ?? 0 }}
                        </span>
                    </button>

                    <button type="button" onclick="switchKaprodiTab('mbkm')" id="kpNavBtn_mbkm" class="sidebar-nav-btn text-[#495057] dark:text-[#C3C3FC] hover:bg-[#F7F7F8] dark:hover:bg-[#1D1D42] w-full min-h-[44px] flex items-center justify-between px-3 py-2.5 rounded-xl text-xs font-semibold transition">
                        <div class="flex items-center gap-3">
                            <x-icon name="academic-cap" class="w-4 h-4" />
                            <span>Validasi Jalur MBKM</span>
                        </div>
                        <span class="px-2 py-0.5 rounded-md text-[11px] font-bold bg-[#F0F0FE] dark:bg-[#252552] text-[#5353C6] dark:text-[#C3C3FC] border border-[#E1E1FD] dark:border-[#3E3E94]">
                            {{ $stats['pending_mbkm'] ?? 0 }}
                        </span>
                    </button>

                    <button type="button" onclick="switchKaprodiTab('krs_management')" id="kpNavBtn_krs_management" class="sidebar-nav-btn text-[#495057] dark:text-[#C3C3FC] hover:bg-[#F7F7F8] dark:hover:bg-[#1D1D42] w-full min-h-[44px] flex items-center justify-between px-3 py-2.5 rounded-xl text-xs font-semibold transition">
                        <div class="flex items-center gap-3">
                            <x-icon name="adjustments-horizontal" class="w-4 h-4" />
                            <span>Masa KRS & Mata Kuliah</span>
                        </div>
                    </button>

                    <button type="button" onclick="switchKaprodiTab('analysis')" id="kpNavBtn_analysis" class="sidebar-nav-btn text-[#495057] dark:text-[#C3C3FC] hover:bg-[#F7F7F8] dark:hover:bg-[#1D1D42] w-full min-h-[44px] flex items-center justify-between px-3 py-2.5 rounded-xl text-xs font-semibold transition">
                        <div class="flex items-center gap-3">
                            <x-icon name="building-office" class="w-4 h-4" />
                            <span>Distribusi Ruangan</span>
                        </div>
                    </button>

                    <button type="button" onclick="switchKaprodiTab('logs')" id="kpNavBtn_logs" class="sidebar-nav-btn text-[#495057] dark:text-[#C3C3FC] hover:bg-[#F7F7F8] dark:hover:bg-[#1D1D42] w-full min-h-[44px] flex items-center justify-between px-3 py-2.5 rounded-xl text-xs font-semibold transition">
                        <div class="flex items-center gap-3">
                            <x-icon name="clipboard-document-list" class="w-4 h-4" />
                            <span>Log Sistem & Audit</span>
                        </div>
                    </button>

                @elseif($currentRole === 'himatif')
                    <div class="sidebar-nav-btn nav-item-active w-full min-h-[44px] flex items-center justify-between px-3 py-2.5 rounded-xl text-xs font-semibold">
                        <div class="flex items-center gap-3">
                            <x-icon name="megaphone" class="w-4 h-4" />
                            <span>Transformasi To-Be</span>
                        </div>
                    </div>
                @endif

                <!-- System & Diagram Actions -->
                <div class="pt-4 mt-3 border-t border-[#EAECEF] dark:border-[#2A2A63] space-y-1.5">
                    <div class="px-3 pb-1 text-[10px] font-bold uppercase tracking-widest text-[#868E96] dark:text-[#A4A4FA]">
                        Utilitas Simulasi
                    </div>

                    <button type="button" onclick="showBpmnModal()"
                        class="w-full min-h-[44px] flex items-center gap-3 px-3 py-2 rounded-xl text-xs font-semibold text-[#495057] dark:text-[#C3C3FC] hover:bg-[#F7F7F8] dark:hover:bg-[#1D1D42] transition">
                        <x-icon name="rectangle-stack" class="w-4 h-4 text-[#6868F7] dark:text-[#8686F9]" />
                        <span>Diagram BPMN To-Be</span>
                    </button>

                    <button type="button" onclick="confirmResetSimulation()"
                        class="w-full min-h-[44px] flex items-center gap-3 px-3 py-2 rounded-xl text-xs font-semibold text-[#495057] dark:text-[#C3C3FC] hover:bg-[#F7F7F8] dark:hover:bg-[#1D1D42] transition">
                        <x-icon name="arrow-path" class="w-4 h-4 text-[#868E96] dark:text-[#A4A4FA]" />
                        <span>Reset Basis Data</span>
                    </button>

                    <button type="button" onclick="confirmLogoutResetSession()"
                        class="w-full min-h-[44px] flex items-center gap-3 px-3 py-2 rounded-xl text-xs font-bold text-[#DD595A] dark:text-rose-300 hover:bg-rose-50 dark:hover:bg-rose-950/40 transition">
                        <x-icon name="arrow-right-on-rectangle" class="w-4 h-4 text-[#DD595A] dark:text-rose-400" />
                        <span>Logout & Reset Sesi</span>
                    </button>
                </div>
            </nav>

            <!-- Light / Dark Mode Switcher (June Segmented Pill) & Hidden Logout Form -->
            <div class="p-4 border-t border-[#EAECEF] dark:border-[#2A2A63] space-y-3">
                <div class="p-1 rounded-xl bg-[#F7F7F8] dark:bg-[#1D1D42] border border-[#EAECEF] dark:border-[#2A2A63] grid grid-cols-2 gap-1" role="group" aria-label="Pilih Tema Tampilan">
                    <button type="button" id="themeBtnLight" onclick="setTheme('light')"
                        class="min-h-[38px] rounded-lg px-2.5 py-1.5 text-xs font-bold flex items-center justify-center gap-1.5 transition">
                        <x-icon name="sun" class="w-4 h-4" />
                        <span>Light</span>
                    </button>
                    <button type="button" id="themeBtnDark" onclick="setTheme('dark')"
                        class="min-h-[38px] rounded-lg px-2.5 py-1.5 text-xs font-bold flex items-center justify-center gap-1.5 transition">
                        <x-icon name="moon" class="w-4 h-4" />
                        <span>Dark</span>
                    </button>
                </div>

                <form id="logoutForm" action="{{ route('logout') }}" method="POST" class="hidden">
                    @csrf
                </form>
            </div>
        </aside>

        <!-- ========================================================= -->
        <!-- MAIN WORKSPACE                                            -->
        <!-- ========================================================= -->
        <div class="flex-1 flex flex-col min-w-0">
            <!-- Crisp Flat Topbar (June Pure White + #EAECEF Hairline) -->
            <header class="sticky top-0 z-30 bg-white/95 dark:bg-[#13132E]/95 backdrop-blur-md border-b border-[#EAECEF] dark:border-[#2A2A63] px-4 sm:px-6 lg:px-8 py-2.5 flex items-center justify-between gap-3">
                <div class="flex items-center gap-3 min-w-0">
                    <button type="button" id="mobileMenuBtn" onclick="toggleMobileSidebar(true)" aria-expanded="false" aria-controls="sidebar"
                        class="lg:hidden min-h-[44px] px-3 rounded-xl bg-[#F7F7F8] dark:bg-[#1D1D42] text-[#151531] dark:text-white hover:bg-[#F0F0FE] dark:hover:bg-[#252552] border border-[#EAECEF] dark:border-[#2A2A63] flex items-center gap-2 text-xs font-bold transition">
                        <x-icon name="bars-3" class="w-5 h-5" />
                        <span>Menu</span>
                    </button>

                    <!-- User Profile Identity Chip -->
                    <div class="flex items-center gap-3 min-w-0">
                        <div class="w-10 h-10 rounded-xl bg-[#F0F0FE] dark:bg-[#252552] text-[#5353C6] dark:text-[#C3C3FC] border border-[#E1E1FD] dark:border-[#3E3E94] flex items-center justify-center font-extrabold text-xs shrink-0">
                            {{ $currentUser->initials ?? strtoupper(substr($currentUser->name ?? 'US', 0, 2)) }}
                        </div>
                        <div class="min-w-0">
                            <div class="font-display text-sm font-bold text-[#151531] dark:text-white truncate">
                                {{ $currentUser->name }}
                            </div>
                            <div class="text-[11px] font-medium text-[#5F5F5F] dark:text-[#A4A4FA] truncate">
                                @if($currentRole === 'mahasiswa')
                                    NIM: <span class="font-mono">{{ $currentUser->identifier }}</span>
                                @elseif($currentRole === 'dosen_wali')
                                    Dosen Wali, NIP: <span class="font-mono">{{ $currentUser->identifier }}</span>
                                @elseif($currentRole === 'kaprodi' || $currentRole === 'admin')
                                    Kaprodi S1 TI, NIP: <span class="font-mono">{{ $currentUser->identifier }}</span>
                                @else
                                    {{ $currentUser->role_label }}
                                @endif
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Topbar Right Controls -->
                <div class="flex items-center gap-2 shrink-0">
                    @php
                        $isKrsOpen = \App\Models\SystemSetting::isKrsOpen();
                    @endphp
                    <div class="hidden xl:flex items-center gap-2 px-3 py-2 rounded-xl bg-[#F7F7F8] dark:bg-[#1D1D42] border border-[#EAECEF] dark:border-[#2A2A63] text-xs">
                        <span class="font-semibold text-[#495057] dark:text-[#C3C3FC]">Ganjil 2026/2027</span>
                        <span class="px-2 py-0.5 rounded-md text-[11px] font-bold {{ $isKrsOpen ? 'bg-emerald-50 dark:bg-emerald-950/70 text-[#26A559] dark:text-emerald-300 border border-emerald-200 dark:border-emerald-800' : 'bg-amber-50 dark:bg-amber-950/70 text-amber-800 dark:text-amber-200 border border-amber-200 dark:border-amber-800' }}">
                            {{ $isKrsOpen ? 'KRS Dibuka' : 'KRS Ditutup' }}
                        </span>
                    </div>

                    <!-- Notification Modal Trigger -->
                    <button type="button" onclick="openNotificationModal()" title="Pengumuman dan Notifikasi" aria-label="Pengumuman dan Notifikasi"
                        class="min-h-[44px] px-3 rounded-xl bg-white dark:bg-[#1D1D42] text-[#151531] dark:text-[#C3C3FC] hover:bg-[#F7F7F8] hover:border-[#C3C3FC] dark:hover:bg-[#252552] border border-[#EAECEF] dark:border-[#2A2A63] flex items-center gap-2 text-xs font-bold transition">
                        <x-icon name="bell" class="w-4 h-4 text-[#6868F7] dark:text-[#8686F9]" />
                        @if(isset($broadcast) && $broadcast && $broadcast->is_active)
                            <span id="notif-badge" class="px-1.5 py-0.5 rounded-md bg-[#6868F7] text-[10px] font-extrabold text-white">
                                BARU
                            </span>
                        @endif
                    </button>

                    <!-- BPMN Modal Quick Button -->
                    <button type="button" onclick="showBpmnModal()" title="Lihat Diagram BPMN To-Be"
                        class="hidden sm:flex min-h-[44px] items-center gap-1.5 px-3.5 py-2 rounded-xl bg-white dark:bg-[#1D1D42] border border-[#EAECEF] dark:border-[#2A2A63] hover:bg-[#F0F0FE]/60 hover:border-[#C3C3FC] dark:hover:bg-[#252552] text-[#151531] dark:text-white text-xs font-bold transition">
                        <x-icon name="rectangle-stack" class="w-4 h-4 text-[#6868F7] dark:text-[#8686F9]" />
                        <span>BPMN</span>
                    </button>

                    <!-- Logout & Reset Session Button -->
                    <button type="button" onclick="confirmLogoutResetSession()" title="Logout & Reset Sesi"
                        class="min-h-[44px] flex items-center gap-1.5 px-3.5 py-2 rounded-xl bg-rose-50 dark:bg-rose-950/50 text-[#DD595A] dark:text-rose-200 hover:bg-rose-100 dark:hover:bg-rose-900/60 border border-rose-200 dark:border-rose-800 text-xs font-bold transition">
                        <x-icon name="arrow-right-on-rectangle" class="w-4 h-4" />
                        <span class="hidden sm:inline">Logout</span>
                    </button>
                </div>
            </header>

            <!-- Dynamic Content Container -->
            <main id="main-content" tabindex="-1" class="flex-1 p-4 sm:p-6 lg:p-8 max-w-7xl w-full mx-auto space-y-6">
                @yield('content')
            </main>

            <!-- Footer -->
            <footer class="px-6 py-4 border-t border-[#EAECEF] dark:border-[#2A2A63] text-center sm:text-left flex flex-col sm:flex-row items-center justify-between gap-2 text-xs text-[#5F5F5F] dark:text-[#A4A4FA] bg-white/80 dark:bg-[#13132E]/80">
                <p>2026 <strong class="text-[#151531] dark:text-white">S1 Teknik Informatika</strong>, Universitas Trunojoyo Madura.</p>
                <p>SIAKAD KRS Terintegrasi (BPMN To-Be)</p>
            </footer>
        </div>
    </div>

    <!-- Notification Modal -->
    <div id="notificationModal" role="dialog" aria-modal="true" aria-labelledby="notificationModalTitle" class="fixed inset-0 z-50 hidden items-center justify-center p-4 bg-[#151531]/60 backdrop-blur-sm">
        <div class="surface-card rounded-2xl shadow-xl max-w-lg w-full overflow-hidden animate-view">
            <div class="px-6 py-4 border-b border-[#EAECEF] dark:border-[#2A2A63] flex items-center justify-between">
                <div class="flex items-center gap-2.5">
                    <div class="w-8 h-8 rounded-xl bg-[#F0F0FE] dark:bg-[#252552] text-[#6868F7] dark:text-[#A4A4FA] flex items-center justify-center">
                        <x-icon name="bell" class="w-4 h-4" />
                    </div>
                    <h3 id="notificationModalTitle" class="text-base font-extrabold text-[#151531] dark:text-white">Pusat Notifikasi & Pengumuman</h3>
                </div>
                <button type="button" onclick="closeNotificationModal()" aria-label="Tutup Notifikasi" class="min-w-[44px] min-h-[44px] flex items-center justify-center rounded-xl text-[#5F5F5F] hover:bg-[#F7F7F8] dark:text-[#C3C3FC] dark:hover:bg-[#1D1D42] transition">
                    <x-icon name="x-mark" class="w-5 h-5" />
                </button>
            </div>
            <div class="p-6 text-sm space-y-3">
                @if(isset($broadcast) && $broadcast && $broadcast->is_active)
                    <div class="p-4 rounded-xl bg-[#F0F0FE] dark:bg-[#1D1D42] border border-[#E1E1FD] dark:border-[#3E3E94] space-y-1.5">
                        <div class="flex items-center justify-between gap-2">
                            <span class="font-bold text-[#151531] dark:text-[#C3C3FC] text-xs">Pengumuman: {{ $broadcast->sender_name ?? 'Kaprodi / Dosen Wali' }}</span>
                            <span class="text-[11px] text-[#5F5F5F] dark:text-[#A4A4FA] font-mono">{{ $broadcast->created_at->diffForHumans() }}</span>
                        </div>
                        <p class="text-xs text-[#495057] dark:text-[#C3C3FC] leading-relaxed">{{ $broadcast->message }}</p>
                    </div>
                @else
                    <div class="py-8 text-center text-[#5F5F5F] dark:text-[#A4A4FA] text-xs space-y-2">
                        <x-icon name="bell-slash" class="w-8 h-8 mx-auto text-[#ADB5BD]" />
                        <p>Belum ada pengumuman baru saat ini.</p>
                    </div>
                @endif
            </div>
            <div class="px-6 py-3.5 bg-[#F7F7F8] dark:bg-[#13132E] border-t border-[#EAECEF] dark:border-[#2A2A63] flex items-center justify-end">
                <button type="button" onclick="closeNotificationModal()" class="btn-primary-june min-h-[40px] text-xs font-bold px-4 py-2 rounded-xl">
                    Tutup
                </button>
            </div>
        </div>
    </div>

    <!-- BPMN FIX VIEWER MODAL -->
    <div id="bpmnModal" role="dialog" aria-modal="true" aria-labelledby="bpmnModalTitle" class="fixed inset-0 z-50 hidden items-center justify-center p-3 sm:p-6 bg-[#151531]/75 backdrop-blur-sm">
        <div class="surface-card rounded-2xl max-w-6xl w-full h-[92vh] flex flex-col shadow-xl overflow-hidden animate-view">
            <!-- Modal Header -->
            <div class="px-5 py-3.5 border-b border-[#EAECEF] dark:border-[#2A2A63] flex flex-wrap items-center justify-between gap-3">
                <div class="flex items-center gap-3">
                    <div class="w-9 h-9 rounded-xl bg-[#6868F7] flex items-center justify-center text-white shrink-0">
                        <x-icon name="rectangle-stack" class="w-5 h-5" />
                    </div>
                    <div>
                        <h3 id="bpmnModalTitle" class="font-extrabold text-sm text-[#151531] dark:text-white leading-tight">Pemodelan Proses Bisnis KRS Terintegrasi (BPMN To-Be)</h3>
                        <p class="text-xs text-[#5F5F5F] dark:text-[#A4A4FA]">Diagram Alur Resmi BPMN_SIAKAD_FIX.png</p>
                    </div>
                </div>
                <!-- Controls & Close -->
                <div class="flex items-center gap-2">
                    <div class="hidden sm:flex items-center gap-1 bg-[#F7F7F8] dark:bg-[#1D1D42] px-2 py-1 rounded-xl border border-[#EAECEF] dark:border-[#2A2A63]">
                        <button type="button" onclick="zoomBpmn(-0.15)" class="min-w-[36px] min-h-[36px] flex items-center justify-center text-[#495057] dark:text-[#C3C3FC] hover:text-[#6868F7] transition" title="Perkecil" aria-label="Perkecil diagram">
                            <x-icon name="magnifying-glass-minus" class="w-4 h-4" />
                        </button>
                        <span id="bpmnZoomLevel" class="text-xs font-mono font-bold text-[#151531] dark:text-white px-1.5 min-w-[44px] text-center">100%</span>
                        <button type="button" onclick="zoomBpmn(0.15)" class="min-w-[36px] min-h-[36px] flex items-center justify-center text-[#495057] dark:text-[#C3C3FC] hover:text-[#6868F7] transition" title="Perbesar" aria-label="Perbesar diagram">
                            <x-icon name="magnifying-glass-plus" class="w-4 h-4" />
                        </button>
                        <button type="button" onclick="resetBpmnZoom()" class="px-2 min-h-[36px] text-[#495057] dark:text-[#C3C3FC] hover:text-[#6868F7] transition text-xs font-bold" title="Reset Zoom">
                            Reset
                        </button>
                    </div>

                    <a href="{{ asset('BPMN_SIAKAD_FIX.png') }}" target="_blank" rel="noopener" class="min-h-[40px] px-3.5 py-2 rounded-xl bg-white dark:bg-[#1D1D42] border border-[#EAECEF] dark:border-[#2A2A63] text-xs font-bold text-[#151531] dark:text-white hover:bg-[#F7F7F8] dark:hover:bg-[#252552] transition flex items-center gap-1.5">
                        <x-icon name="arrow-top-right-on-square" class="w-4 h-4" />
                        <span>Buka Penuh</span>
                    </a>
                    <button type="button" onclick="closeBpmnModal()" class="min-w-[44px] min-h-[44px] flex items-center justify-center rounded-xl text-[#5F5F5F] dark:text-[#C3C3FC] hover:bg-[#F7F7F8] dark:hover:bg-[#1D1D42] transition" title="Tutup Modal" aria-label="Tutup Diagram BPMN">
                        <x-icon name="x-mark" class="w-5 h-5" />
                    </button>
                </div>
            </div>

            <!-- Modal Image Body with Zoom Container -->
            <div id="bpmnScrollContainer" class="flex-1 bg-[#F7F7F8] dark:bg-[#0E0E24] overflow-auto p-4 flex items-center justify-center relative">
                <img
                    id="bpmnDiagramImg"
                    src="{{ asset('BPMN_SIAKAD_FIX.png') }}"
                    alt="Diagram alur BPMN SIAKAD To-Be"
                    width="15514"
                    height="2936"
                    class="max-w-none w-auto max-h-[80vh] rounded-xl shadow-md object-contain border border-[#EAECEF] dark:border-[#2A2A63] transition-transform duration-150"
                    onerror="this.onerror=null; this.src='/BPMN_SIAKAD_FIX.png'; document.getElementById('bpmnFallbackBox').classList.remove('hidden');"
                />
                <div id="bpmnFallbackBox" class="hidden absolute p-6 rounded-2xl surface-card text-center shadow-lg space-y-3 max-w-md">
                    <x-icon name="exclamation-circle" class="w-8 h-8 text-amber-600 mx-auto" />
                    <p class="text-xs text-[#495057] dark:text-[#C3C3FC] font-semibold">Diagram tersimpan di folder <code class="bg-[#F7F7F8] dark:bg-[#1D1D42] px-1 py-0.5 rounded">public/BPMN_SIAKAD_FIX.png</code>.</p>
                    <a href="/BPMN_SIAKAD_FIX.png" target="_blank" rel="noopener" class="inline-block px-4 py-2 rounded-xl btn-primary-june font-bold text-xs">
                        Klik untuk Membuka Langsung
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- SweetAlert2 Script (non-blocking) -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11" defer></script>

    <!-- Core Shell Scripts -->
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            updateThemeToggleUI();
        });

        document.addEventListener('keydown', (e) => {
            if (e.key === 'Escape') {
                closeNotificationModal();
                closeBpmnModal();
                toggleMobileSidebar(false);
                if (typeof closeReviewModal === 'function') {
                    closeReviewModal();
                }
            }
        });

        function toggleMobileSidebar(open) {
            const sidebar = document.getElementById('sidebar');
            const backdrop = document.getElementById('sidebar-backdrop');
            const btn = document.getElementById('mobileMenuBtn');
            if (open) {
                sidebar.classList.remove('-translate-x-full');
                backdrop.classList.remove('hidden');
                if (btn) btn.setAttribute('aria-expanded', 'true');
            } else {
                sidebar.classList.add('-translate-x-full');
                backdrop.classList.add('hidden');
                if (btn) btn.setAttribute('aria-expanded', 'false');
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
            updateThemeToggleUI();
        }

        function toggleTheme() {
            const isDark = document.documentElement.classList.contains('dark');
            setTheme(isDark ? 'light' : 'dark');
        }

        function updateThemeToggleUI() {
            const isDark = document.documentElement.classList.contains('dark');
            const lightBtn = document.getElementById('themeBtnLight');
            const darkBtn = document.getElementById('themeBtnDark');
            if (!lightBtn || !darkBtn) return;

            if (isDark) {
                darkBtn.className = 'min-h-[38px] rounded-lg px-2.5 py-1.5 text-xs font-bold flex items-center justify-center gap-1.5 transition bg-[#6868F7] text-white shadow-xs';
                lightBtn.className = 'min-h-[38px] rounded-lg px-2.5 py-1.5 text-xs font-bold flex items-center justify-center gap-1.5 transition text-[#C3C3FC] hover:bg-[#252552]';
            } else {
                lightBtn.className = 'min-h-[38px] rounded-lg px-2.5 py-1.5 text-xs font-bold flex items-center justify-center gap-1.5 transition bg-white text-[#5353C6] border border-[#E1E1FD] shadow-xs';
                darkBtn.className = 'min-h-[38px] rounded-lg px-2.5 py-1.5 text-xs font-bold flex items-center justify-center gap-1.5 transition text-[#5F5F5F] hover:bg-white/60';
            }
            lightBtn.setAttribute('aria-pressed', (!isDark).toString());
            darkBtn.setAttribute('aria-pressed', isDark.toString());
        }

        function openNotificationModal() {
            const modal = document.getElementById('notificationModal');
            modal.classList.remove('hidden');
            modal.classList.add('flex');
        }

        function closeNotificationModal() {
            const modal = document.getElementById('notificationModal');
            if (!modal) return;
            modal.classList.add('hidden');
            modal.classList.remove('flex');
        }

        let currentBpmnScale = 1;
        function showBpmnModal() {
            const m = document.getElementById('bpmnModal');
            m.classList.remove('hidden');
            m.classList.add('flex');
            resetBpmnZoom();
        }

        function closeBpmnModal() {
            const m = document.getElementById('bpmnModal');
            if (!m) return;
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
            'himatif': 'advokasi.himatif@trunojoyo.ac.id',
            'admin': 'admin.informatika@trunojoyo.ac.id',
        };

        function quickSwitchRole(role) {
            const email = roleEmails[role] || roleEmails['mahasiswa'];
            document.getElementById('quickLoginEmail').value = email;
            document.getElementById('quickLoginForm').submit();
        }

        function confirmLogoutResetSession() {
            const form = document.getElementById('logoutForm');
            if (!form) return;

            if (typeof Swal === 'undefined') {
                sessionStorage.clear();
                form.submit();
                return;
            }

            Swal.fire({
                title: 'Logout & Reset Sesi?',
                text: 'Sesi login Anda akan dihapus dan direset sepenuhnya, lalu Anda akan diarahkan ke halaman login.',
                icon: 'question',
                showCancelButton: true,
                confirmButtonColor: '#DD595A',
                cancelButtonColor: '#868E96',
                confirmButtonText: 'Ya, Logout & Reset Sesi',
                cancelButtonText: 'Batal'
            }).then((result) => {
                if (result.isConfirmed) {
                    sessionStorage.clear();
                    form.submit();
                }
            });
        }

        function confirmResetSimulation() {
            Swal.fire({
                title: 'Reset Basis Data Simulasi?',
                text: 'Semua draf KRS, permintaan kuota, jadwal perwalian, dan pendaftaran MBKM akan diinisialisasi ulang ke skenario awal.',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#6868F7',
                cancelButtonColor: '#868E96',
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
                            confirmButtonColor: '#6868F7'
                        }).then(() => {
                            window.location.reload();
                        });
                    })
                    .catch(() => {
                        Swal.fire('Gagal!', 'Terjadi kesalahan jaringan.', 'error');
                    });
                }
            });
        }
    </script>

    @stack('scripts')
</body>
</html>
