@extends('layouts.app', ['title' => 'Transformasi Proses Bisnis To-Be — SIAKAD UTM'])

@section('content')
<div class="space-y-8 max-w-5xl mx-auto animate-view">

    <!-- Hero Card Explanation -->
    <div class="hero-ice-gradient rounded-3xl p-6 sm:p-8 text-white shadow-ice relative overflow-hidden">
        <div class="relative z-10 flex flex-col md:flex-row md:items-center justify-between gap-6">
            <div class="space-y-2">
                <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-white/15 backdrop-blur-md text-[#ABD2FA] text-[10px] font-bold border border-white/20">
                    <i data-lucide="sparkles" class="w-3.5 h-3.5"></i>
                    <span>Business Process Improvement (BPI) — LAPORAN_TA.pdf Subbab 3.5</span>
                </span>
                <h1 class="text-2xl sm:text-3xl font-extrabold text-white tracking-tight leading-snug">
                    Otomasi Peran Himatif ke dalam SIAKAD Terpadu (Model To-Be)
                </h1>
                <p class="text-xs sm:text-sm text-[#ABD2FA]/90 leading-relaxed max-w-3xl">
                    Berdasarkan hasil analisis <em>Pain Point</em> dan usulan <strong>Business Process Improvement (BPI)</strong> pada Dokumen Proposal Proyek Akhir (Subbab 1.3 butir 6 dan Subbab 3.5.1), seluruh alur penampungan keluhan kuota dan penjadwalan perwalian yang sebelumnya dilakukan manual oleh organisasi mahasiswa (HIMATIF) melalui spreadsheet dan WhatsApp telah <strong>dieliminasi dan diotomasikan langsung ke dalam Sistem SIAKAD</strong>.
                </p>
            </div>
        </div>
    </div>

    <!-- 3 Pilar Perbaikan To-Be Grid -->
    <div class="glass-card rounded-3xl p-6 sm:p-8 shadow-card-light dark:shadow-card-dark space-y-6">
        <h3 class="text-base font-extrabold text-[#091540] dark:text-white">3 Pilar Efisiensi Pemodelan To-Be:</h3>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-4 text-xs">
            <!-- Pilar 1 -->
            <div class="p-5 rounded-2xl bg-rose-50/80 dark:bg-rose-950/30 border border-rose-200 dark:border-rose-900/40 space-y-2">
                <div class="font-extrabold text-rose-950 dark:text-rose-200 flex items-center gap-2">
                    <i data-lucide="x-circle" class="w-4 h-4 text-rose-500"></i>
                    <span>1. Eliminate (Subbab 3.5.1)</span>
                </div>
                <p class="text-rose-900 dark:text-rose-300 text-[11px] leading-relaxed">
                    Menghapus peran perantara Himatif dalam merekap aspirasi kuota mahasiswa. Mahasiswa kini mengirim permintaan kuota langsung ke sistem SIAKAD.
                </p>
            </div>

            <!-- Pilar 2 -->
            <div class="p-5 rounded-2xl bg-blue-50/80 dark:bg-blue-950/30 border border-blue-200 dark:border-blue-900/40 space-y-2">
                <div class="font-extrabold text-blue-950 dark:text-blue-200 flex items-center gap-2">
                    <i data-lucide="check-circle" class="w-4 h-4 text-blue-500"></i>
                    <span>2. Automate (Subbab 3.5.1)</span>
                </div>
                <p class="text-blue-900 dark:text-blue-300 text-[11px] leading-relaxed">
                    Sistem SIAKAD secara otomatis memverifikasi riwayat KRS dan membandingkan kebutuhan riil mahasiswa sehingga Kaprodi hanya menerima data valid.
                </p>
            </div>

            <!-- Pilar 3 -->
            <div class="p-5 rounded-2xl bg-emerald-50/80 dark:bg-emerald-950/30 border border-emerald-200 dark:border-emerald-900/40 space-y-2">
                <div class="font-extrabold text-emerald-950 dark:text-emerald-200 flex items-center gap-2">
                    <i data-lucide="calendar" class="w-4 h-4 text-emerald-500"></i>
                    <span>3. Integrate (Subbab 3.5.2)</span>
                </div>
                <p class="text-emerald-900 dark:text-emerald-300 text-[11px] leading-relaxed">
                    Penjadwalan perwalian diinputkan Dosen Wali langsung ke SIAKAD dan otomatis disiarkan ke dashboard mahasiswa tanpa spreadsheet terpisah.
                </p>
            </div>
        </div>

        <!-- Quick Jump to To-Be Portals -->
        <div class="pt-4 border-t border-[#ABD2FA]/30 dark:border-[#ABD2FA]/15 flex flex-col sm:flex-row items-center justify-between gap-4">
            <div class="text-xs text-slate-500 dark:text-slate-400">
                Pilih peran aktor di bawah untuk menguji alur proses bisnis To-Be pada SIAKAD:
            </div>
            <div class="flex items-center gap-2">
                @php
                    $mhsUser = \App\Models\User::where('role', 'mahasiswa')->first();
                    $dosenUser = \App\Models\User::where('role', 'dosen_wali')->first();
                    $kaprodiUser = \App\Models\User::where('role', 'kaprodi')->first();
                @endphp

                @if($kaprodiUser)
                    <form action="{{ route('login.quick') }}" method="POST">
                        @csrf
                        <input type="hidden" name="email" value="{{ $kaprodiUser->email }}">
                        <button type="submit" class="px-4 py-2 rounded-xl btn-ice-primary text-white font-extrabold text-xs shadow-ice-sm transition">
                            Portal Kaprodi
                        </button>
                    </form>
                @endif

                @if($dosenUser)
                    <form action="{{ route('login.quick') }}" method="POST">
                        @csrf
                        <input type="hidden" name="email" value="{{ $dosenUser->email }}">
                        <button type="submit" class="px-4 py-2 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white font-extrabold text-xs transition">
                            Portal Dosen Wali
                        </button>
                    </form>
                @endif

                @if($mhsUser)
                    <form action="{{ route('login.quick') }}" method="POST">
                        @csrf
                        <input type="hidden" name="email" value="{{ $mhsUser->email }}">
                        <button type="submit" class="px-4 py-2 rounded-xl bg-[#1E3F96] hover:bg-[#1E3F96]/80 text-white font-extrabold text-xs transition">
                            Portal Mahasiswa
                        </button>
                    </form>
                @endif
            </div>
        </div>
    </div>

</div>
@endsection
