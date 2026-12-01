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
        <div class="max-w-5xl mx-auto px-4">
            <section class="min-h-screen flex flex-col items-center justify-center py-8">

                <!-- Centered NiceAdmin Logo Above Card -->
                <div class="flex flex-col items-center mb-6 text-center">
                    <a href="{{ route('login') }}" class="nice-logo justify-center mb-1.5">
                        <span class="nice-logo-mark">
                            <x-icon name="academic-cap" class="w-4 h-4" />
                        </span>
                        <span class="nice-logo-text">SIAKAD UTM</span>
                    </a>
                    <p class="text-[13px] font-semibold text-[#798eb3] m-0">
                        SIAKAD KRS Terintegrasi &middot; Universitas Trunojoyo Madura
                    </p>
                </div>

                <!-- Main NiceAdmin Card -->
                <div class="w-full nice-card overflow-hidden grid grid-cols-1 lg:grid-cols-12 mb-4! animate-view">

                    <!-- Left Panel: Process Information (Clean, No Actor Cards) -->
                    <div class="lg:col-span-5 bg-[#f6f9ff] p-6 sm:p-10 flex flex-col justify-center space-y-4 border-b lg:border-b-0 lg:border-r border-[#ebeef4]">
                        <div class="space-y-3">
                            <span class="inline-flex items-center px-2.5 py-1 rounded-[4px] bg-[#f6f6fe] text-[#4154f1] text-[11px] font-bold uppercase tracking-wider border border-[#ebeef4]">
                                BPMN_SIAKAD_FIX
                            </span>
                            <h1 class="text-[22px] font-bold text-[#012970] leading-snug font-['Nunito',sans-serif] m-0">
                                Sistem Pengambilan KRS &amp; <span class="text-[#4154f1]">Kapasitas Kelas</span>
                            </h1>
                            <p class="text-[13px] text-[#51678f] leading-relaxed m-0">
                                Masuk menggunakan akun resmi SIAKAD UTM Anda. Sistem akan mendeteksi peran akun dan mengarahkan secara otomatis ke portal akademik Anda.
                            </p>
                        </div>
                    </div>

                    <!-- Right Panel: Clean Manual Authentication Form -->
                    <div class="lg:col-span-7 p-6 sm:p-10 flex flex-col justify-center space-y-5 bg-white">
                        <div class="space-y-2">
                            <h2 class="nice-card-title pt-0! pb-0! text-xl!">
                                Masuk ke Portal SIAKAD
                            </h2>
                            <p class="text-[13px] text-[#798eb3] m-0">
                                Masukkan email dan kata sandi akun Anda. Sistem akan mendeteksi peran akun secara otomatis.
                            </p>
                        </div>

                        @if(session('status'))
                            <div role="status" class="flex items-center gap-2.5 px-4 py-3 rounded-[4px] bg-[#e0f8e9] border border-[#b8f0cd] text-[#198754] text-[13px] font-semibold">
                                <x-icon name="check-circle" class="w-4 h-4 shrink-0" />
                                <span>{{ session('status') }}</span>
                            </div>
                        @endif

                        @if($errors->any())
                            <div role="alert" class="flex items-center gap-2.5 px-4 py-3 rounded-[4px] bg-[#f8d7da] border border-[#f5c2c7] text-[#842029] text-[13px] font-semibold">
                                <x-icon name="exclamation-circle" class="w-4 h-4 shrink-0" />
                                <span>{{ $errors->first() }}</span>
                            </div>
                        @endif

                        <form action="{{ route('login.post') }}" method="POST" id="mainLoginForm" class="space-y-4 needs-validation" novalidate>
                            @csrf

                            <div>
                                <label for="inputEmail" class="block text-[13px] font-semibold text-[#012970] mb-1.5">
                                    Email Resmi UTM / NIM / NIP
                                </label>
                                <div class="relative">
                                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-[#899bbd]">
                                        <x-icon name="envelope" class="w-4 h-4" />
                                    </div>
                                    <input
                                        type="text"
                                        id="inputEmail"
                                        name="email"
                                        required
                                        autofocus
                                        autocomplete="username"
                                        value="{{ old('email') }}"
                                        placeholder="NIM / NIP atau contoh@trunojoyo.ac.id"
                                        class="nice-input pl-9! font-mono text-[13px]!"
                                    />
                                </div>
                            </div>

                            <div>
                                <label for="inputPassword" class="block text-[13px] font-semibold text-[#012970] mb-1.5">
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
                                        placeholder="Masukkan kata sandi"
                                        class="nice-input pl-9! pr-10! font-mono text-[13px]!"
                                    />
                                    <button type="button" onclick="togglePasswordVisibility()" class="absolute inset-y-0 right-0 px-3 flex items-center text-[#899bbd] hover:text-[#4154f1]" title="Lihat atau sembunyikan kata sandi" aria-label="Lihat atau sembunyikan kata sandi">
                                        <span id="eyeOpenWrap"><x-icon name="eye" class="w-4 h-4" /></span>
                                        <span id="eyeSlashWrap" class="hidden"><x-icon name="eye-slash" class="w-4 h-4" /></span>
                                    </button>
                                </div>
                            </div>

                            <div class="pt-2">
                                <button type="submit" class="w-full py-2.5 px-4 btn-nice-primary text-[14px] font-bold flex items-center justify-center gap-2">
                                    <x-icon name="arrow-right-on-rectangle" class="w-4 h-4" />
                                    <span>Masuk ke Portal</span>
                                </button>
                            </div>
                        </form>
                    </div>
                </div>

                <!-- Credits Block Below Card -->
                <div class="credits text-[13px] text-[#798eb3] text-center">
                    S1 Teknik Informatika &middot; Universitas Trunojoyo Madura
                </div>

            </section>
        </div>
    </main>

    <!-- SweetAlert2 Script -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11" defer></script>

    <script>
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
