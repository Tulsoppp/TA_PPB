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
        $homeUrl = \App\Http\Controllers\DashboardController::homeUrlFor($currentUser);
        $navPrefix = $routePrefix ?? ($currentRole === 'admin' ? 'admin' : 'kaprodi');
        $isKrsOpen = \App\Models\SystemSetting::isKrsOpen();
        $hasBroadcast = isset($broadcast) && $broadcast && $broadcast->is_active;
    @endphp

    <!-- ========================================================= -->
    <!-- HEADER (NICEADMIN FIXED TOP 60PX)                         -->
    <!-- ========================================================= -->
    <header id="header" class="nice-header">
        <div class="flex items-center justify-between gap-2">
            <a href="{{ $homeUrl }}" class="nice-logo">
                <span class="nice-logo-mark">
                    <x-icon name="academic-cap" class="w-4 h-4" />
                </span>
                <span class="nice-logo-text hidden lg:block">SIAKAD UTM</span>
            </a>
            <button type="button" id="toggleSidebarBtn" onclick="toggleNiceSidebar()" class="toggle-sidebar-btn" aria-label="Toggle Menu Sidebar" aria-controls="sidebar">
                <x-icon name="bars-3" class="w-7 h-7" />
            </button>
        </div>

        <!-- Header Right Navigation -->
        <nav class="nice-header-nav" aria-label="Navigasi Header">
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
                            @elseif($currentRole === 'kaprodi')
                                Kaprodi S1 TI &middot; NIP {{ $currentUser->identifier }}
                            @elseif($currentRole === 'admin')
                                Admin Akademik &middot; NIP {{ $currentUser->identifier }}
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
        <!-- Sidebar Menu List -->
        <ul class="sidebar-nav" id="sidebar-nav">
            <li class="nav-heading">Menu Portal</li>

            @if($currentRole === 'mahasiswa')
                <li class="nav-item">
                    <a href="{{ route('mahasiswa.beranda') }}" id="navBtn_dashboard" class="sidebar-nav-btn nav-link {{ request()->routeIs('mahasiswa.beranda') ? 'nav-item-active' : 'collapsed' }}">
                        <span class="flex items-center">
                            <x-icon name="squares-2x2" class="nav-link-icon" />
                            <span>Dashboard &amp; Jadwal</span>
                        </span>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="{{ route('mahasiswa.krs') }}" id="navBtn_krs" class="sidebar-nav-btn nav-link {{ request()->routeIs('mahasiswa.krs') ? 'nav-item-active' : 'collapsed' }}">
                        <span class="flex items-center">
                            <x-icon name="book-open" class="nav-link-icon" />
                            <span>KRS Reguler</span>
                        </span>
                        <span class="px-2 py-0.5 rounded text-[11px] font-bold badge-soft-primary" id="sidebarCartBadge">
                            {{ isset($krs) && $krs->courses ? $krs->courses->count() : 0 }}
                        </span>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="{{ route('mahasiswa.mbkm') }}" id="navBtn_mbkm" class="sidebar-nav-btn nav-link {{ request()->routeIs('mahasiswa.mbkm') ? 'nav-item-active' : 'collapsed' }}">
                        <span class="flex items-center">
                            <x-icon name="academic-cap" class="nav-link-icon" />
                            <span>Jalur MBKM</span>
                        </span>
                        @if(isset($mbkm) && $mbkm)
                            <span class="px-2 py-0.5 rounded text-[11px] font-bold {{ $mbkm->status === 'approved' ? 'badge-soft-success' : 'badge-soft-primary' }}">
                                {{ $mbkm->status === 'approved' ? '20 SKS' : 'Diajukan' }}
                            </span>
                        @endif
                    </a>
                </li>
                <li class="nav-item">
                    <a href="{{ route('mahasiswa.perwalian') }}" id="navBtn_perwalian" class="sidebar-nav-btn nav-link {{ request()->routeIs('mahasiswa.perwalian') ? 'nav-item-active' : 'collapsed' }}">
                        <span class="flex items-center">
                            <x-icon name="users" class="nav-link-icon" />
                            <span>Perwalian &amp; Form</span>
                        </span>
                        @if(isset($advisingProgress) && $advisingProgress->document_status === 'verified_archived')
                            <span class="px-2 py-0.5 rounded text-[11px] font-bold badge-soft-success">Arsip</span>
                        @endif
                    </a>
                </li>
                <li class="nav-item">
                    <a href="{{ route('mahasiswa.kuota') }}" id="navBtn_kuota" class="sidebar-nav-btn nav-link {{ request()->routeIs('mahasiswa.kuota') ? 'nav-item-active' : 'collapsed' }}">
                        <span class="flex items-center">
                            <x-icon name="chat-bubble" class="nav-link-icon" />
                            <span>Permintaan Kuota</span>
                        </span>
                        <span class="px-2 py-0.5 rounded text-[11px] font-bold badge-soft-warning">
                            {{ isset($quotaRequests) ? $quotaRequests->count() : 0 }}
                        </span>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="{{ route('mahasiswa.cetak') }}" id="navBtn_cetak" class="sidebar-nav-btn nav-link {{ request()->routeIs('mahasiswa.cetak') ? 'nav-item-active' : 'collapsed' }}">
                        <span class="flex items-center">
                            <x-icon name="printer" class="nav-link-icon" />
                            <span>Cetak Lembar KRS</span>
                        </span>
                    </a>
                </li>

            @elseif($currentRole === 'dosen_wali')
                <li class="nav-item">
                    <a href="{{ route('dosen.antrean') }}" id="dsnNavBtn_queue" class="sidebar-nav-btn nav-link {{ request()->routeIs('dosen.antrean') ? 'nav-item-active' : 'collapsed' }}">
                        <span class="flex items-center">
                            <x-icon name="clipboard-check" class="nav-link-icon" />
                            <span>Antrean Validasi (ACC)</span>
                        </span>
                        <span class="px-2 py-0.5 rounded text-[11px] font-bold badge-soft-primary">
                            {{ $stats['pending'] ?? 0 }}
                        </span>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="{{ route('dosen.bimbingan') }}" id="dsnNavBtn_bimbingan" class="sidebar-nav-btn nav-link {{ request()->routeIs('dosen.bimbingan') ? 'nav-item-active' : 'collapsed' }}">
                        <span class="flex items-center">
                            <x-icon name="document-text" class="nav-link-icon" />
                            <span>Pemeriksaan Form</span>
                        </span>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="{{ route('dosen.schedule') }}" id="dsnNavBtn_schedule" class="sidebar-nav-btn nav-link {{ request()->routeIs('dosen.schedule') ? 'nav-item-active' : 'collapsed' }}">
                        <span class="flex items-center">
                            <x-icon name="calendar" class="nav-link-icon" />
                            <span>Jadwal Perwalian SIAKAD</span>
                        </span>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="{{ route('dosen.mbkm') }}" id="dsnNavBtn_mbkm" class="sidebar-nav-btn nav-link {{ request()->routeIs('dosen.mbkm') ? 'nav-item-active' : 'collapsed' }}">
                        <span class="flex items-center">
                            <x-icon name="academic-cap" class="nav-link-icon" />
                            <span>Persetujuan MBKM</span>
                        </span>
                        <span class="px-2 py-0.5 rounded text-[11px] font-bold badge-soft-primary">
                            {{ $stats['pending_mbkm'] ?? 0 }}
                        </span>
                    </a>
                </li>
            @elseif(in_array($currentRole, ['kaprodi', 'admin']))
                <li class="nav-item">
                    <a href="{{ route($navPrefix . '.kuota') }}" id="kpNavBtn_quota" class="sidebar-nav-btn nav-link {{ request()->routeIs('*.kuota') ? 'nav-item-active' : 'collapsed' }}">
                        <span class="flex items-center">
                            <x-icon name="arrow-trending-up" class="nav-link-icon" />
                            <span>Evaluasi Kuota Penuh</span>
                        </span>
                        <span class="px-2 py-0.5 rounded text-[11px] font-bold badge-soft-primary">
                            {{ $stats['pending_quota_requests'] ?? 0 }}
                        </span>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="{{ route($navPrefix . '.mbkm') }}" id="kpNavBtn_mbkm" class="sidebar-nav-btn nav-link {{ request()->routeIs('*.mbkm') ? 'nav-item-active' : 'collapsed' }}">
                        <span class="flex items-center">
                            <x-icon name="academic-cap" class="nav-link-icon" />
                            <span>Validasi Jalur MBKM</span>
                        </span>
                        <span class="px-2 py-0.5 rounded text-[11px] font-bold badge-soft-primary">
                            {{ $stats['pending_mbkm'] ?? 0 }}
                        </span>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="{{ route($navPrefix . '.masa_krs') }}" id="kpNavBtn_krs_period" class="sidebar-nav-btn nav-link {{ request()->routeIs('*.masa_krs') ? 'nav-item-active' : 'collapsed' }}">
                        <span class="flex items-center">
                            <x-icon name="key" class="nav-link-icon" />
                            <span>Kendali Masa KRS</span>
                        </span>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="{{ route($navPrefix . '.jadwal_mk') }}" id="kpNavBtn_krs_management" class="sidebar-nav-btn nav-link {{ request()->routeIs('*.jadwal_mk') ? 'nav-item-active' : 'collapsed' }}">
                        <span class="flex items-center">
                            <x-icon name="plus-circle" class="nav-link-icon" />
                            <span>Jadwal &amp; Tambah MK</span>
                        </span>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="{{ route($navPrefix . '.ruangan') }}" id="kpNavBtn_analysis" class="sidebar-nav-btn nav-link {{ request()->routeIs('*.ruangan') ? 'nav-item-active' : 'collapsed' }}">
                        <span class="flex items-center">
                            <x-icon name="building-office" class="nav-link-icon" />
                            <span>Distribusi Ruangan</span>
                        </span>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="{{ route($navPrefix . '.monitoring') }}" id="kpNavBtn_monitoring" class="sidebar-nav-btn nav-link {{ request()->routeIs('*.monitoring') ? 'nav-item-active' : 'collapsed' }}">
                        <span class="flex items-center">
                            <x-icon name="chart-bar" class="nav-link-icon" />
                            <span>Monitoring Kuota</span>
                        </span>
                    </a>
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
                            <span class="text-[12px] text-[#919191] font-mono">{{ $broadcast->created_at->timezone('Asia/Jakarta')->locale('id')->translatedFormat('l, d F Y, H:i') }} WIB</span>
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

    <!-- BPMN AS-IS & TO-BE VIEWER MODAL -->
    <div id="bpmnModal" role="dialog" aria-modal="true" aria-labelledby="bpmnModalTitle" class="fixed inset-0 z-[1050] hidden items-center justify-center p-3 sm:p-6 bg-[#012970]/60 backdrop-blur-xs">
        <div class="nice-card max-w-6xl w-full h-[92vh] flex flex-col overflow-hidden animate-view mb-0!">
            <div class="nice-card-header flex flex-wrap items-center justify-between gap-3">
                <div class="flex items-center gap-3">
                    <div class="w-9 h-9 rounded-[4px] bg-[#4154f1] flex items-center justify-center text-white shrink-0">
                        <x-icon name="rectangle-stack" class="w-5 h-5" />
                    </div>
                    <div>
                        <h3 id="bpmnModalTitle" class="text-[16px] font-medium text-[#012970] font-['Poppins',sans-serif] leading-tight m-0">Pemodelan Proses Bisnis KRS Terintegrasi (BPMN To-Be)</h3>
                        <p id="bpmnModalSubtitle" class="text-[12px] text-[#899bbd] m-0">Diagram Alur Terbaru: BPMN_SIAKAD_TO-BE.png</p>
                    </div>
                </div>
                <div class="flex flex-wrap items-center gap-2">
                    <div class="inline-flex items-center rounded-[4px] bg-[#f6f9ff] p-1 border border-[#ebeef4]" role="tablist" aria-label="Pilih Jenis BPMN">
                        <button type="button" onclick="switchBpmnDiagram('tobe')" id="bpmnTabBtn_tobe" class="px-3 py-1.5 rounded-[3px] text-xs font-bold bg-[#4154f1] text-white transition">
                            BPMN To-Be
                        </button>
                        <button type="button" onclick="switchBpmnDiagram('asis')" id="bpmnTabBtn_asis" class="px-3 py-1.5 rounded-[3px] text-xs font-bold text-[#012970] hover:text-[#4154f1] transition">
                            BPMN As-Is
                        </button>
                    </div>

                    <div class="flex items-center gap-1 bg-[#f6f9ff] px-2 py-1 rounded-[4px] border border-[#ebeef4]">
                        <button type="button" onclick="zoomBpmn(-50)" class="w-8 h-8 flex items-center justify-center text-[#012970] hover:text-[#4154f1] transition" title="Perkecil" aria-label="Perkecil diagram">
                            <x-icon name="magnifying-glass-minus" class="w-4 h-4" />
                        </button>
                        <span id="bpmnZoomLevel" class="text-xs font-mono font-bold text-[#012970] px-1.5 min-w-[48px] text-center">Fit</span>
                        <button type="button" onclick="zoomBpmn(50)" class="w-8 h-8 flex items-center justify-center text-[#012970] hover:text-[#4154f1] transition" title="Perbesar" aria-label="Perbesar diagram">
                            <x-icon name="magnifying-glass-plus" class="w-4 h-4" />
                        </button>
                        <button type="button" onclick="resetBpmnZoom()" class="px-2 h-8 text-[#012970] hover:text-[#4154f1] transition text-xs font-semibold" title="Sesuaikan Layar">
                            Fit Layar
                        </button>
                    </div>

                    <a id="bpmnOpenFullLink" href="{{ asset('BPMN_SIAKAD_TO-BE.png') }}" target="_blank" rel="noopener" class="px-3.5 py-2 btn-nice-outline text-xs flex items-center gap-1.5">
                        <x-icon name="arrow-top-right-on-square" class="w-4 h-4" />
                        <span>Buka Penuh</span>
                    </a>
                    <button type="button" onclick="closeBpmnModal()" class="w-9 h-9 flex items-center justify-center rounded text-[#899bbd] hover:text-[#4154f1] hover:bg-[#f6f9ff] transition" title="Tutup Modal" aria-label="Tutup Diagram BPMN">
                        <x-icon name="x-mark" class="w-5 h-5" />
                    </button>
                </div>
            </div>

            <div id="bpmnScrollContainer" class="flex-1 bg-[#f6f9ff] overflow-auto p-4 relative">
                <div class="min-w-full min-h-full flex items-center justify-start">
                    <img
                        id="bpmnDiagramImg"
                        src="{{ asset('BPMN_SIAKAD_TO-BE.png') }}"
                        alt="Diagram alur BPMN SIAKAD To-Be"
                        class="block w-full max-w-none h-auto object-contain rounded-[5px] shadow-md border border-[#ebeef4] bg-white"
                        onerror="this.onerror=null; document.getElementById('bpmnFallbackBox').classList.remove('hidden');"
                    />
                </div>
                <div id="bpmnFallbackBox" class="hidden absolute p-6 nice-card text-center space-y-3 max-w-md">
                    <x-icon name="exclamation-circle" class="w-8 h-8 text-[#ff771d] mx-auto" />
                    <p class="text-xs text-[#444444] font-semibold">Diagram tersimpan di folder <code class="bg-[#f6f9ff] px-1 py-0.5 rounded">public/</code> (<code class="bg-[#f6f9ff] px-1 py-0.5 rounded">BPMN_SIAKAD_TO-BE.png</code> &amp; <code class="bg-[#f6f9ff] px-1 py-0.5 rounded">BPMN_SIAKAD_AS-IS.png</code>).</p>
                    <a id="bpmnFallbackLink" href="/BPMN_SIAKAD_TO-BE.png" target="_blank" rel="noopener" class="inline-block px-4 py-2 btn-nice-primary text-xs">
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

        let currentBpmnWidthPct = 100;
        const bpmnSources = {
            tobe: {
                src: "{{ asset('BPMN_SIAKAD_TO-BE.png') }}",
                title: 'Pemodelan Proses Bisnis KRS Terintegrasi (BPMN To-Be)',
                subtitle: 'Diagram Alur Terbaru: BPMN_SIAKAD_TO-BE.png (10460 × 3430 px)',
                alt: 'Diagram alur BPMN SIAKAD To-Be'
            },
            asis: {
                src: "{{ asset('BPMN_SIAKAD_AS-IS.png') }}",
                title: 'Pemodelan Proses Bisnis KRS Kondisi Awal (BPMN As-Is)',
                subtitle: 'Diagram Alur Terbaru: BPMN_SIAKAD_AS-IS.png (16160 × 4268 px)',
                alt: 'Diagram alur BPMN SIAKAD As-Is'
            }
        };

        function switchBpmnDiagram(mode) {
            const cfg = bpmnSources[mode] || bpmnSources.tobe;
            const img = document.getElementById('bpmnDiagramImg');
            const title = document.getElementById('bpmnModalTitle');
            const subtitle = document.getElementById('bpmnModalSubtitle');
            const openLink = document.getElementById('bpmnOpenFullLink');
            const fallbackLink = document.getElementById('bpmnFallbackLink');
            const fallbackBox = document.getElementById('bpmnFallbackBox');

            if (fallbackBox) fallbackBox.classList.add('hidden');
            if (img) {
                img.src = cfg.src;
                img.alt = cfg.alt;
            }
            if (title) title.textContent = cfg.title;
            if (subtitle) subtitle.textContent = cfg.subtitle;
            if (openLink) openLink.href = cfg.src;
            if (fallbackLink) fallbackLink.href = cfg.src;

            const btnTobe = document.getElementById('bpmnTabBtn_tobe');
            const btnAsis = document.getElementById('bpmnTabBtn_asis');
            if (btnTobe && btnAsis) {
                if (mode === 'tobe') {
                    btnTobe.className = 'px-3 py-1.5 rounded-[3px] text-xs font-bold bg-[#4154f1] text-white transition';
                    btnAsis.className = 'px-3 py-1.5 rounded-[3px] text-xs font-bold text-[#012970] hover:text-[#4154f1] transition';
                } else {
                    btnAsis.className = 'px-3 py-1.5 rounded-[3px] text-xs font-bold bg-[#4154f1] text-white transition';
                    btnTobe.className = 'px-3 py-1.5 rounded-[3px] text-xs font-bold text-[#012970] hover:text-[#4154f1] transition';
                }
            }
            resetBpmnZoom();
        }

        function showBpmnModal() {
            const m = document.getElementById('bpmnModal');
            m.classList.remove('hidden');
            m.classList.add('flex');
            switchBpmnDiagram('tobe');
        }

        function closeBpmnModal() {
            const m = document.getElementById('bpmnModal');
            if (!m) return;
            m.classList.add('hidden');
            m.classList.remove('flex');
        }

        function zoomBpmn(deltaPct) {
            currentBpmnWidthPct = Math.min(800, Math.max(50, currentBpmnWidthPct + deltaPct));
            const img = document.getElementById('bpmnDiagramImg');
            if (img) {
                img.style.width = currentBpmnWidthPct + '%';
                img.style.maxHeight = 'none';
                img.style.height = 'auto';
            }
            const lbl = document.getElementById('bpmnZoomLevel');
            if (lbl) lbl.textContent = currentBpmnWidthPct === 100 ? 'Fit' : (currentBpmnWidthPct + '%');
        }

        function resetBpmnZoom() {
            currentBpmnWidthPct = 100;
            const img = document.getElementById('bpmnDiagramImg');
            if (img) {
                img.style.width = '100%';
                img.style.maxHeight = '100%';
                img.style.height = 'auto';
            }
            const container = document.getElementById('bpmnScrollContainer');
            if (container) {
                container.scrollLeft = 0;
                container.scrollTop = 0;
            }
            const lbl = document.getElementById('bpmnZoomLevel');
            if (lbl) lbl.textContent = 'Fit';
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
