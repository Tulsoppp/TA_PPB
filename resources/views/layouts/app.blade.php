<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $title ?? 'SIAKAD KRS | S1 Teknik Informatika UTM' }}</title>

    <!-- Google Fonts: Open Sans, Nunito, Poppins (NiceAdmin Design System) + JetBrains Mono -->
    <link href="https://fonts.gstatic.com" rel="preconnect">
    <link href="https://fonts.googleapis.com/css?family=Open+Sans:300,300i,400,400i,600,600i,700,700i|Nunito:300,300i,400,400i,600,600i,700,700i|Poppins:300,300i,400,400i,500,500i,600,600i,700,700i" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=JetBrains+Mono:wght@400;600;700&display=swap" rel="stylesheet">

    <!-- SweetAlert2 Styles -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">

    <!-- Tailwind CSS via Vite -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="antialiased selection:bg-[#f6f6fe] selection:text-[#012970]">

    <a href="#main" class="skip-link">Lewati ke konten utama</a>

    @php
        $currentUser = Auth::user();
        $currentRole = $currentUser->role ?? 'mahasiswa';
        $isKrsOpen = \App\Models\SystemSetting::isKrsOpen();
        $hasBroadcast = isset($broadcast) && $broadcast && $broadcast->is_active;
    @endphp

    <!-- ========================================================= -->
    <!-- HEADER (NICEADMIN FIXED TOP 60PX)                         -->
    <!-- ========================================================= -->
    <header id="header" class="nice-header">
        <div class="flex items-center justify-between gap-2">
            <a href="{{ route('dashboard') }}" class="nice-logo">
                <span class="nice-logo-mark">
                    <x-icon name="academic-cap" class="w-4 h-4" />
                </span>
                <span class="nice-logo-text hidden lg:block">SIAKAD UTM</span>
            </a>
            <button type="button" id="toggleSidebarBtn" onclick="toggleNiceSidebar()" class="toggle-sidebar-btn" aria-label="Toggle Menu Sidebar" aria-controls="sidebar">
                <x-icon name="bars-3" class="w-7 h-7" />
            </button>
        </div>

        <!-- Global Quick Search Bar -->
        <div id="headerSearchBar" class="nice-search-bar">
            <form class="nice-search-form" onsubmit="handleGlobalSearch(event)">
                <input type="text" id="globalSearchInput" name="query" placeholder="Cari mata kuliah, NIM, atau menu..." title="Masukkan kata kunci pencarian" onkeyup="liveFilterGlobal(this.value)">
                <button type="submit" title="Cari" aria-label="Cari">
                    <x-icon name="magnifying-glass" class="w-4 h-4" />
                </button>
            </form>
        </div>

        <!-- Header Right Navigation -->
        <nav class="nice-header-nav" aria-label="Navigasi Header">
            <!-- Mobile Search Trigger -->
            <button type="button" onclick="toggleMobileSearch()" class="nav-icon xl:hidden" aria-label="Tampilkan Pencarian">
                <x-icon name="magnifying-glass" class="w-5 h-5" />
            </button>

            <!-- Semester & KRS Period Indicator -->
            <div class="hidden md:flex items-center gap-2 mr-4 px-3 py-1 rounded bg-[#f6f9ff] border border-[#ebeef4] text-[13px]">
                <span class="font-semibold text-[#012970]">Ganjil 2026/2027</span>
                <span class="px-2 py-0.5 rounded text-[11px] font-bold {{ $isKrsOpen ? 'badge-soft-success' : 'badge-soft-warning' }}">
                    {{ $isKrsOpen ? 'KRS Dibuka' : 'KRS Ditutup' }}
                </span>
            </div>

            <!-- Notification Icon -->
            <button type="button" onclick="openNotificationModal()" title="Notifikasi" aria-label="Notifikasi" class="nav-icon mr-2">
                <x-icon name="bell" class="w-[22px] h-[22px]" />
                @if($hasBroadcast)
                    <span id="notif-badge" class="badge-number bg-[#4154f1] text-white">1</span>
                @endif
            </button>

            <!-- Profile Dropdown -->
            <div class="relative" id="profileDropdownWrapper">
                <button type="button" id="profileDropdownBtn" onclick="toggleProfileDropdown()" aria-expanded="false" aria-haspopup="true" class="nav-profile">
                    <span class="nav-profile-avatar">
                        {{ $currentUser->initials ?? strtoupper(substr($currentUser->name ?? 'US', 0, 2)) }}
                    </span>
                    <span class="nav-profile-name hidden md:inline max-w-[160px] truncate">{{ $currentUser->name }}</span>
                    <x-icon name="chevron-down" class="w-3.5 h-3.5 text-[#899bbd] hidden md:inline" />
                </button>

                <div id="profileDropdownMenu" class="hidden absolute right-0 mt-2 w-64 dropdown-menu-nice dropdown-menu-arrow z-[1000]" role="menu">
                    <div class="dropdown-header">
                        <h6 class="truncate">{{ $currentUser->name }}</h6>
                        <span class="block mt-0.5 font-mono">
                            @if($currentRole === 'mahasiswa')
                                NIM: {{ $currentUser->identifier }}
                            @elseif($currentRole === 'dosen_wali')
                                Dosen Wali · NIP {{ $currentUser->identifier }}
                            @elseif($currentRole === 'kaprodi' || $currentRole === 'admin')
                                Kaprodi S1 TI · NIP {{ $currentUser->identifier }}
                            @else
                                {{ $currentUser->role_label }}
                            @endif
                        </span>
                    </div>
                    <div class="dropdown-divider"></div>

                    <button type="button" onclick="showBpmnModal(); toggleProfileDropdown(false);" class="dropdown-item" role="menuitem">
                        <x-icon name="rectangle-stack" class="w-4 h-4 text-[#4154f1]" />
                        <span>Diagram BPMN</span>
                    </button>

                    <button type="button" onclick="confirmResetSimulation(); toggleProfileDropdown(false);" class="dropdown-item" role="menuitem">
                        <x-icon name="arrow-path" class="w-4 h-4 text-[#899bbd]" />
                        <span>Reset Data</span>
                    </button>

                    <div class="dropdown-divider"></div>

                    <button type="button" onclick="confirmLogoutResetSession()" class="dropdown-item text-[#dc3545]" role="menuitem">
                        <x-icon name="arrow-right-on-rectangle" class="w-4 h-4 text-[#dc3545]" />
                        <span class="font-semibold">Logout</span>
                    </button>
                </div>
            </div>
        </nav>
    </header>

    <!-- Mobile Sidebar Backdrop -->
    <div id="sidebar-backdrop" onclick="toggleMobileSidebar(false)" class="fixed inset-0 bg-[#012970]/40 z-[995] hidden xl:hidden" aria-hidden="true"></div>

    <!-- ========================================================= -->
    <!-- SIDEBAR (NICEADMIN 300PX FIXED LEFT)                      -->
    <!-- ========================================================= -->
    <aside id="sidebar" class="nice-sidebar" aria-label="Navigasi Utama">
        <!-- Role Switcher -->
        <div class="mb-4 p-3 rounded-[5px] bg-[#f6f9ff] border border-[#ebeef4]">
            <div class="mb-2">
                <label for="role-switcher" class="text-[11px] font-semibold uppercase tracking-wider text-[#899bbd]">
                    Ganti Peran
                </label>
            </div>

            <div class="relative">
                <select id="role-switcher" onchange="quickSwitchRole(this.value)"
                    class="w-full appearance-none rounded-[4px] bg-white border border-[#ebeef4] px-2.5 py-1.5 pr-8 text-[12px] font-semibold text-[#012970] focus:border-[#4154f1] focus:outline-none">
                    <option value="mahasiswa" {{ $currentRole === 'mahasiswa' ? 'selected' : '' }}>Mahasiswa: Ahmad Maulana Ishaq</option>
                    <option value="dosen_wali" {{ $currentRole === 'dosen_wali' ? 'selected' : '' }}>Dosen Wali: Dr. Rika Yunitarini</option>
                    <option value="kaprodi" {{ $currentRole === 'kaprodi' ? 'selected' : '' }}>Kaprodi: Dr. Arik Kurniawati</option>
                    <option value="admin" {{ ($currentUser->email ?? '') === 'admin.informatika@trunojoyo.ac.id' ? 'selected' : '' }}>Admin: Alias Kaprodi Prodi</option>
                </select>
                <x-icon name="arrows-up-down" class="w-3.5 h-3.5 text-[#899bbd] absolute right-2.5 top-1/2 -translate-y-1/2 pointer-events-none" />
            </div>

            <!-- Quick Role Pills -->
            <div class="grid grid-cols-4 gap-1 mt-2">
                @foreach(['mahasiswa' => 'Mhs', 'dosen_wali' => 'Dosen', 'kaprodi' => 'Kaprodi', 'admin' => 'Admin'] as $rKey => $rLabel)
                    @php
                        $isPillActive = ($rKey === 'admin')
                            ? (($currentUser->email ?? '') === 'admin.informatika@trunojoyo.ac.id')
                            : ($currentRole === $rKey && ($currentUser->email ?? '') !== 'admin.informatika@trunojoyo.ac.id');
                    @endphp
                    <button type="button" onclick="quickSwitchRole('{{ $rKey }}')"
                        class="py-1 px-1 rounded-[4px] text-[11px] font-semibold transition border {{ $isPillActive ? 'bg-[#4154f1] text-white border-[#4154f1]' : 'bg-white text-[#012970] border-[#ebeef4] hover:border-[#4154f1] hover:text-[#4154f1]' }}">
                        {{ $rLabel }}
                    </button>
                @endforeach
            </div>

            <form id="quickLoginForm" action="{{ route('login.quick') }}" method="POST" class="hidden">
                @csrf
                <input type="hidden" name="email" id="quickLoginEmail">
            </form>
        </div>

        <!-- Sidebar Menu List -->
        <ul class="sidebar-nav" id="sidebar-nav">
            <li class="nav-heading">Menu Portal</li>

            @if($currentRole === 'mahasiswa')
                <li class="nav-item">
                    <button type="button" onclick="switchMainTab('dashboard')" id="navBtn_dashboard" class="sidebar-nav-btn nav-link nav-item-active">
                        <span class="flex items-center">
                            <x-icon name="squares-2x2" class="nav-link-icon" />
                            <span>Dashboard &amp; Jadwal</span>
                        </span>
                    </button>
                </li>
                <li class="nav-item">
                    <button type="button" onclick="switchMainTab('krs')" id="navBtn_krs" class="sidebar-nav-btn nav-link collapsed">
                        <span class="flex items-center">
                            <x-icon name="book-open" class="nav-link-icon" />
                            <span>KRS Reguler</span>
                        </span>
                        <span class="px-2 py-0.5 rounded text-[11px] font-bold badge-soft-primary" id="sidebarCartBadge">
                            {{ isset($krs) && $krs->courses ? $krs->courses->count() : 0 }}
                        </span>
                    </button>
                </li>
                <li class="nav-item">
                    <button type="button" onclick="switchMainTab('mbkm')" id="navBtn_mbkm" class="sidebar-nav-btn nav-link collapsed">
                        <span class="flex items-center">
                            <x-icon name="academic-cap" class="nav-link-icon" />
                            <span>Jalur MBKM</span>
                        </span>
                        @if(isset($mbkm) && $mbkm)
                            <span class="px-2 py-0.5 rounded text-[11px] font-bold {{ $mbkm->status === 'approved' ? 'badge-soft-success' : 'badge-soft-primary' }}">
                                {{ $mbkm->status === 'approved' ? '20 SKS' : 'Diajukan' }}
                            </span>
                        @endif
                    </button>
                </li>
                <li class="nav-item">
                    <button type="button" onclick="switchMainTab('perwalian')" id="navBtn_perwalian" class="sidebar-nav-btn nav-link collapsed">
                        <span class="flex items-center">
                            <x-icon name="users" class="nav-link-icon" />
                            <span>Perwalian &amp; Form</span>
                        </span>
                        @if(isset($advisingProgress) && $advisingProgress->document_status === 'verified_archived')
                            <span class="px-2 py-0.5 rounded text-[11px] font-bold badge-soft-success">Arsip</span>
                        @endif
                    </button>
                </li>
                <li class="nav-item">
                    <button type="button" onclick="switchMainTab('kuota')" id="navBtn_kuota" class="sidebar-nav-btn nav-link collapsed">
                        <span class="flex items-center">
                            <x-icon name="chat-bubble" class="nav-link-icon" />
                            <span>Permintaan Kuota</span>
                        </span>
                        <span class="px-2 py-0.5 rounded text-[11px] font-bold badge-soft-warning">
                            {{ isset($quotaRequests) ? $quotaRequests->count() : 0 }}
                        </span>
                    </button>
                </li>
                <li class="nav-item">
                    <button type="button" onclick="switchMainTab('cetak')" id="navBtn_cetak" class="sidebar-nav-btn nav-link collapsed">
                        <span class="flex items-center">
                            <x-icon name="printer" class="nav-link-icon" />
                            <span>Cetak Lembar KRS</span>
                        </span>
                    </button>
                </li>

            @elseif($currentRole === 'dosen_wali')
                <li class="nav-item">
                    <button type="button" onclick="switchAdvisorTab('queue')" id="dsnNavBtn_queue" class="sidebar-nav-btn nav-link nav-item-active">
                        <span class="flex items-center">
                            <x-icon name="clipboard-check" class="nav-link-icon" />
                            <span>Antrean Validasi (ACC)</span>
                        </span>
                        <span class="px-2 py-0.5 rounded text-[11px] font-bold badge-soft-primary">
                            {{ $stats['pending'] ?? 0 }}
                        </span>
                    </button>
                </li>
                <li class="nav-item">
                    <button type="button" onclick="switchAdvisorTab('bimbingan')" id="dsnNavBtn_bimbingan" class="sidebar-nav-btn nav-link collapsed">
                        <span class="flex items-center">
                            <x-icon name="document-text" class="nav-link-icon" />
                            <span>Pemeriksaan Form</span>
                        </span>
                    </button>
                </li>
                <li class="nav-item">
                    <button type="button" onclick="switchAdvisorTab('schedule')" id="dsnNavBtn_schedule" class="sidebar-nav-btn nav-link collapsed">
                        <span class="flex items-center">
                            <x-icon name="calendar" class="nav-link-icon" />
                            <span>Jadwal Perwalian SIAKAD</span>
                        </span>
                    </button>
                </li>
                <li class="nav-item">
                    <button type="button" onclick="switchAdvisorTab('monitoring')" id="dsnNavBtn_monitoring" class="sidebar-nav-btn nav-link collapsed">
                        <span class="flex items-center">
                            <x-icon name="chart-bar" class="nav-link-icon" />
                            <span>Monitoring Kuota</span>
                        </span>
                    </button>
                </li>

            @elseif($currentRole === 'kaprodi' || $currentRole === 'admin')
                <li class="nav-item">
                    <button type="button" onclick="switchKaprodiTab('quota')" id="kpNavBtn_quota" class="sidebar-nav-btn nav-link nav-item-active">
                        <span class="flex items-center">
                            <x-icon name="arrow-trending-up" class="nav-link-icon" />
                            <span>Evaluasi Kuota Penuh</span>
                        </span>
                        <span class="px-2 py-0.5 rounded text-[11px] font-bold badge-soft-primary">
                            {{ $stats['pending_quota_requests'] ?? 0 }}
                        </span>
                    </button>
                </li>
                <li class="nav-item">
                    <button type="button" onclick="switchKaprodiTab('mbkm')" id="kpNavBtn_mbkm" class="sidebar-nav-btn nav-link collapsed">
                        <span class="flex items-center">
                            <x-icon name="academic-cap" class="nav-link-icon" />
                            <span>Validasi Jalur MBKM</span>
                        </span>
                        <span class="px-2 py-0.5 rounded text-[11px] font-bold badge-soft-primary">
                            {{ $stats['pending_mbkm'] ?? 0 }}
                        </span>
                    </button>
                </li>
                <li class="nav-item">
                    <button type="button" onclick="switchKaprodiTab('krs_management')" id="kpNavBtn_krs_management" class="sidebar-nav-btn nav-link collapsed">
                        <span class="flex items-center">
                            <x-icon name="adjustments-horizontal" class="nav-link-icon" />
                            <span>Masa KRS &amp; Mata Kuliah</span>
                        </span>
                    </button>
                </li>
                <li class="nav-item">
                    <button type="button" onclick="switchKaprodiTab('analysis')" id="kpNavBtn_analysis" class="sidebar-nav-btn nav-link collapsed">
                        <span class="flex items-center">
                            <x-icon name="building-office" class="nav-link-icon" />
                            <span>Distribusi Ruangan</span>
                        </span>
                    </button>
                </li>
                <li class="nav-item">
                    <button type="button" onclick="switchKaprodiTab('logs')" id="kpNavBtn_logs" class="sidebar-nav-btn nav-link collapsed">
                        <span class="flex items-center">
                            <x-icon name="clipboard-document-list" class="nav-link-icon" />
                            <span>Log Sistem &amp; Audit</span>
                        </span>
                    </button>
                </li>
            @endif

            <li class="nav-heading">Lainnya</li>

            <li class="nav-item">
                <button type="button" onclick="showBpmnModal()" class="nav-link collapsed">
                    <span class="flex items-center">
                        <x-icon name="rectangle-stack" class="nav-link-icon" />
                        <span>Diagram BPMN</span>
                    </span>
                </button>
            </li>
            <li class="nav-item">
                <button type="button" onclick="confirmResetSimulation()" class="nav-link collapsed">
                    <span class="flex items-center">
                        <x-icon name="arrow-path" class="nav-link-icon" />
                        <span>Reset Data</span>
                    </span>
                </button>
            </li>
            <li class="nav-item">
                <button type="button" onclick="confirmLogoutResetSession()" class="nav-link collapsed text-[#dc3545]!">
                    <span class="flex items-center">
                        <x-icon name="arrow-right-on-rectangle" class="nav-link-icon text-[#dc3545]!" />
                        <span>Logout</span>
                    </span>
                </button>
            </li>
        </ul>

        <form id="logoutForm" action="{{ route('logout') }}" method="POST" class="hidden">
            @csrf
        </form>
    </aside>

    <!-- ========================================================= -->
    <!-- MAIN WORKSPACE (NICEADMIN #main)                          -->
    <!-- ========================================================= -->
    <main id="main" class="nice-main" tabindex="-1">
        @yield('content')
    </main>

    <!-- ========================================================= -->
    <!-- FOOTER (NICEADMIN #footer)                                -->
    <!-- ========================================================= -->
    <footer id="footer" class="nice-footer">
        <div class="copyright">
            &copy; 2026 <strong><span>S1 Teknik Informatika UTM</span></strong>
        </div>
        <div class="credits">
            SIAKAD KRS &middot; Universitas Trunojoyo Madura
        </div>
    </footer>

    <!-- Back to Top Button -->
    <a href="#" id="backToTopBtn" onclick="scrollToTopNice(event)" class="back-to-top" aria-label="Kembali ke atas">
        <x-icon name="arrow-up" class="w-5 h-5" />
    </a>

    <!-- Notification Modal -->
    <div id="notificationModal" role="dialog" aria-modal="true" aria-labelledby="notificationModalTitle" class="fixed inset-0 z-[1050] hidden items-center justify-center p-4 bg-[#012970]/45 backdrop-blur-xs">
        <div class="nice-card max-w-lg w-full overflow-hidden animate-view mb-0!">
            <div class="nice-card-header flex items-center justify-between">
                <div class="flex items-center gap-2.5">
                    <span class="w-8 h-8 rounded-full bg-[#f6f6fe] text-[#4154f1] flex items-center justify-center">
                        <x-icon name="bell" class="w-4 h-4" />
                    </span>
                    <h3 id="notificationModalTitle" class="text-[16px] font-medium text-[#012970] font-['Poppins',sans-serif] m-0">Pusat Notifikasi &amp; Pengumuman</h3>
                </div>
                <button type="button" onclick="closeNotificationModal()" aria-label="Tutup Notifikasi" class="w-8 h-8 flex items-center justify-center rounded text-[#899bbd] hover:text-[#4154f1] hover:bg-[#f6f9ff] transition">
                    <x-icon name="x-mark" class="w-5 h-5" />
                </button>
            </div>
            <div class="p-5 text-[14px] space-y-3">
                @if($hasBroadcast)
                    <div class="p-4 rounded-[5px] bg-[#f6f9ff] border border-[#ebeef4] space-y-1.5">
                        <div class="flex items-center justify-between gap-2">
                            <span class="font-semibold text-[#012970] text-[13px]">Pengumuman: {{ $broadcast->sender_name ?? 'Kaprodi / Dosen Wali' }}</span>
                            <span class="text-[12px] text-[#919191] font-mono">{{ $broadcast->created_at->diffForHumans() }}</span>
                        </div>
                        <p class="text-[13px] text-[#444444] leading-relaxed">{{ $broadcast->message }}</p>
                    </div>
                @else
                    <div class="py-8 text-center text-[#899bbd] text-[13px] space-y-2">
                        <x-icon name="bell-slash" class="w-8 h-8 mx-auto text-[#aab7cf]" />
                        <p>Belum ada pengumuman baru saat ini.</p>
                    </div>
                @endif
            </div>
            <div class="nice-card-footer flex items-center justify-end">
                <button type="button" onclick="closeNotificationModal()" class="btn-nice-primary text-[13px] px-4 py-2">
                    Tutup
                </button>
            </div>
        </div>
    </div>

    <!-- BPMN FIX VIEWER MODAL -->
    <div id="bpmnModal" role="dialog" aria-modal="true" aria-labelledby="bpmnModalTitle" class="fixed inset-0 z-[1050] hidden items-center justify-center p-3 sm:p-6 bg-[#012970]/60 backdrop-blur-xs">
        <div class="nice-card max-w-6xl w-full h-[92vh] flex flex-col overflow-hidden animate-view mb-0!">
            <div class="nice-card-header flex flex-wrap items-center justify-between gap-3">
                <div class="flex items-center gap-3">
                    <div class="w-9 h-9 rounded-[4px] bg-[#4154f1] flex items-center justify-center text-white shrink-0">
                        <x-icon name="rectangle-stack" class="w-5 h-5" />
                    </div>
                    <div>
                        <h3 id="bpmnModalTitle" class="text-[16px] font-medium text-[#012970] font-['Poppins',sans-serif] leading-tight m-0">Pemodelan Proses Bisnis KRS Terintegrasi (BPMN To-Be)</h3>
                        <p class="text-[12px] text-[#899bbd] m-0">Diagram Alur Resmi BPMN_SIAKAD_FIX.png</p>
                    </div>
                </div>
                <div class="flex items-center gap-2">
                    <div class="hidden sm:flex items-center gap-1 bg-[#f6f9ff] px-2 py-1 rounded-[4px] border border-[#ebeef4]">
                        <button type="button" onclick="zoomBpmn(-0.15)" class="w-8 h-8 flex items-center justify-center text-[#012970] hover:text-[#4154f1] transition" title="Perkecil" aria-label="Perkecil diagram">
                            <x-icon name="magnifying-glass-minus" class="w-4 h-4" />
                        </button>
                        <span id="bpmnZoomLevel" class="text-xs font-mono font-bold text-[#012970] px-1.5 min-w-[44px] text-center">100%</span>
                        <button type="button" onclick="zoomBpmn(0.15)" class="w-8 h-8 flex items-center justify-center text-[#012970] hover:text-[#4154f1] transition" title="Perbesar" aria-label="Perbesar diagram">
                            <x-icon name="magnifying-glass-plus" class="w-4 h-4" />
                        </button>
                        <button type="button" onclick="resetBpmnZoom()" class="px-2 h-8 text-[#012970] hover:text-[#4154f1] transition text-xs font-semibold" title="Reset Zoom">
                            Reset
                        </button>
                    </div>

                    <a href="{{ asset('BPMN_SIAKAD_FIX.png') }}" target="_blank" rel="noopener" class="px-3.5 py-2 btn-nice-outline text-xs flex items-center gap-1.5">
                        <x-icon name="arrow-top-right-on-square" class="w-4 h-4" />
                        <span>Buka Penuh</span>
                    </a>
                    <button type="button" onclick="closeBpmnModal()" class="w-9 h-9 flex items-center justify-center rounded text-[#899bbd] hover:text-[#4154f1] hover:bg-[#f6f9ff] transition" title="Tutup Modal" aria-label="Tutup Diagram BPMN">
                        <x-icon name="x-mark" class="w-5 h-5" />
                    </button>
                </div>
            </div>

            <div id="bpmnScrollContainer" class="flex-1 bg-[#f6f9ff] overflow-auto p-4 flex items-center justify-center relative">
                <img
                    id="bpmnDiagramImg"
                    src="{{ asset('BPMN_SIAKAD_FIX.png') }}"
                    alt="Diagram alur BPMN SIAKAD To-Be"
                    width="15514"
                    height="2936"
                    class="max-w-none w-auto max-h-[80vh] rounded-[5px] shadow-md object-contain border border-[#ebeef4] transition-transform duration-150"
                    onerror="this.onerror=null; this.src='/BPMN_SIAKAD_FIX.png'; document.getElementById('bpmnFallbackBox').classList.remove('hidden');"
                />
                <div id="bpmnFallbackBox" class="hidden absolute p-6 nice-card text-center space-y-3 max-w-md">
                    <x-icon name="exclamation-circle" class="w-8 h-8 text-[#ff771d] mx-auto" />
                    <p class="text-xs text-[#444444] font-semibold">Diagram tersimpan di folder <code class="bg-[#f6f9ff] px-1 py-0.5 rounded">public/BPMN_SIAKAD_FIX.png</code>.</p>
                    <a href="/BPMN_SIAKAD_FIX.png" target="_blank" rel="noopener" class="inline-block px-4 py-2 btn-nice-primary text-xs">
                        Klik untuk Membuka Langsung
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- SweetAlert2 Script (non-blocking) -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11" defer></script>

    <!-- Core NiceAdmin Shell Scripts -->
    <script>
        function toggleNiceSidebar() {
            document.body.classList.toggle('toggle-sidebar');
            const backdrop = document.getElementById('sidebar-backdrop');
            if (backdrop && window.innerWidth < 1200) {
                if (document.body.classList.contains('toggle-sidebar')) {
                    backdrop.classList.remove('hidden');
                } else {
                    backdrop.classList.add('hidden');
                }
            }
        }

        function toggleMobileSidebar(open) {
            const backdrop = document.getElementById('sidebar-backdrop');
            if (window.innerWidth < 1200) {
                if (open) {
                    document.body.classList.add('toggle-sidebar');
                    if (backdrop) backdrop.classList.remove('hidden');
                } else {
                    document.body.classList.remove('toggle-sidebar');
                    if (backdrop) backdrop.classList.add('hidden');
                }
            }
        }

        function toggleMobileSearch() {
            const bar = document.getElementById('headerSearchBar');
            if (bar) bar.classList.toggle('search-bar-show');
        }

        function handleGlobalSearch(e) {
            e.preventDefault();
            const q = (document.getElementById('globalSearchInput')?.value || '').trim();
            liveFilterGlobal(q);
        }

        function liveFilterGlobal(query) {
            const q = (query || '').toLowerCase();
            // If advisee search exists (Dosen Wali), sync with it
            const adviseeInput = document.getElementById('adviseeSearchInput');
            if (adviseeInput) {
                adviseeInput.value = query;
                if (typeof searchAdvisees === 'function') searchAdvisees();
            }
            // Filter course rows if on Student KRS tab
            const courseRows = document.querySelectorAll('.course-row');
            if (courseRows.length > 0 && typeof filterCourses === 'function') {
                if (!q) {
                    filterCourses();
                } else {
                    courseRows.forEach(r => {
                        const text = r.textContent.toLowerCase();
                        r.style.display = text.includes(q) ? '' : 'none';
                    });
                }
            }
        }

        function toggleProfileDropdown(forceState = null) {
            const menu = document.getElementById('profileDropdownMenu');
            const btn = document.getElementById('profileDropdownBtn');
            if (!menu) return;
            const shouldOpen = forceState !== null ? forceState : menu.classList.contains('hidden');
            if (shouldOpen) {
                menu.classList.remove('hidden');
                if (btn) btn.setAttribute('aria-expanded', 'true');
            } else {
                menu.classList.add('hidden');
                if (btn) btn.setAttribute('aria-expanded', 'false');
            }
        }

        document.addEventListener('click', (e) => {
            const wrapper = document.getElementById('profileDropdownWrapper');
            if (wrapper && !wrapper.contains(e.target)) {
                toggleProfileDropdown(false);
            }
        });

        window.addEventListener('scroll', () => {
            const backToTop = document.getElementById('backToTopBtn');
            if (!backToTop) return;
            if (window.scrollY > 100) {
                backToTop.classList.add('active');
            } else {
                backToTop.classList.remove('active');
            }
        });

        function scrollToTopNice(e) {
            e.preventDefault();
            window.scrollTo({ top: 0, behavior: 'smooth' });
        }

        document.addEventListener('keydown', (e) => {
            if (e.key === 'Escape') {
                closeNotificationModal();
                closeBpmnModal();
                toggleProfileDropdown(false);
                toggleMobileSidebar(false);
                if (typeof closeReviewModal === 'function') {
                    closeReviewModal();
                }
            }
        });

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
            'admin': 'admin.informatika@trunojoyo.ac.id',
        };

        function quickSwitchRole(role) {
            const email = roleEmails[role] || roleEmails['mahasiswa'];
            document.getElementById('quickLoginEmail').value = email;
            document.getElementById('quickLoginForm').submit();
        }

        function setSidebarNavActive(targetBtnId) {
            document.querySelectorAll('.sidebar-nav-btn').forEach(btn => {
                btn.classList.remove('nav-item-active');
                btn.classList.add('collapsed');
            });
            const targetBtn = document.getElementById(targetBtnId);
            if (targetBtn) {
                targetBtn.classList.add('nav-item-active');
                targetBtn.classList.remove('collapsed');
            }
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
                title: 'Logout?',
                text: 'Anda akan keluar dari sesi saat ini.',
                icon: 'question',
                showCancelButton: true,
                confirmButtonColor: '#dc3545',
                cancelButtonColor: '#899bbd',
                confirmButtonText: 'Ya, Logout',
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
                title: 'Reset Data Simulasi?',
                text: 'Semua data akan dikembalikan ke kondisi awal.',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#4154f1',
                cancelButtonColor: '#899bbd',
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
                            confirmButtonColor: '#4154f1'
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
