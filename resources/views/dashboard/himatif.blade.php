@extends('layouts.app', ['title' => 'Transformasi Proses Bisnis To-Be | SIAKAD UTM'])

@section('content')
<div class="space-y-6 max-w-5xl mx-auto animate-view">

    <!-- Compact Header (June Style) -->
    <div class="surface-card june-grid-bg rounded-2xl p-6 sm:p-7 space-y-2.5">
        <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-lg bg-[#F0F0FE] dark:bg-[#252552] text-[#5353C6] dark:text-[#C3C3FC] text-[11px] font-bold uppercase tracking-wider border border-[#E1E1FD] dark:border-[#3E3E94]">
            <x-icon name="megaphone" class="w-4 h-4" />
            <span>Business Process Improvement (BPI) | LAPORAN_TA.pdf Subbab 3.5</span>
        </span>
        <h1 class="text-xl sm:text-2xl font-extrabold text-[#151531] dark:text-white tracking-tight leading-snug">
            Otomasi Peran Himatif ke dalam <span class="text-[#6868F7] dark:text-[#8686F9]">SIAKAD Terpadu</span> (Model To-Be)
        </h1>
        <p class="text-xs sm:text-sm text-[#5F5F5F] dark:text-[#C3C3FC]/85 leading-relaxed max-w-3xl">
            Berdasarkan analisis <em>Pain Point</em> dan usulan <strong>Business Process Improvement (BPI)</strong> (Subbab 1.3 butir 6 dan Subbab 3.5.1), alur penampungan keluhan kuota dan penjadwalan perwalian yang sebelumnya manual melalui spreadsheet dan WhatsApp telah <strong>dieliminasi dan diotomasikan ke dalam Sistem SIAKAD</strong>.
        </p>
    </div>

    <!-- 3 Pilar Perbaikan To-Be Grid -->
    <div class="surface-card rounded-2xl p-6 space-y-6">
        <h2 class="text-base font-extrabold text-[#151531] dark:text-white">3 Pilar Efisiensi Pemodelan To-Be</h2>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-4 text-xs">
            <div class="p-5 rounded-xl bg-rose-50/70 dark:bg-rose-950/30 border border-rose-200 dark:border-rose-800 space-y-2">
                <div class="font-extrabold text-[#151531] dark:text-rose-200 flex items-center gap-2">
                    <x-icon name="x-circle" class="w-4 h-4 text-[#DD595A] dark:text-rose-400" />
                    <span>1. Eliminate (Subbab 3.5.1)</span>
                </div>
                <p class="text-[#495057] dark:text-rose-200/90 leading-relaxed">
                    Menghapus peran perantara Himatif dalam merekap aspirasi kuota mahasiswa. Mahasiswa kini mengirim permintaan kuota langsung ke sistem SIAKAD.
                </p>
            </div>

            <div class="p-5 rounded-xl bg-[#F0F0FE] dark:bg-[#1D1D42] border border-[#E1E1FD] dark:border-[#3E3E94] space-y-2">
                <div class="font-extrabold text-[#151531] dark:text-[#C3C3FC] flex items-center gap-2">
                    <x-icon name="check-circle" class="w-4 h-4 text-[#6868F7] dark:text-[#A4A4FA]" />
                    <span>2. Automate (Subbab 3.5.1)</span>
                </div>
                <p class="text-[#495057] dark:text-[#C3C3FC]/90 leading-relaxed">
                    Sistem SIAKAD otomatis memverifikasi riwayat KRS dan kebutuhan riil mahasiswa sehingga Kaprodi hanya menerima antrean yang valid.
                </p>
            </div>

            <div class="p-5 rounded-xl bg-emerald-50/70 dark:bg-emerald-950/30 border border-emerald-200 dark:border-emerald-800 space-y-2">
                <div class="font-extrabold text-[#151531] dark:text-emerald-200 flex items-center gap-2">
                    <x-icon name="calendar" class="w-4 h-4 text-[#26A559] dark:text-emerald-400" />
                    <span>3. Integrate (Subbab 3.5.2)</span>
                </div>
                <p class="text-[#495057] dark:text-emerald-200/90 leading-relaxed">
                    Penjadwalan perwalian diinputkan Dosen Wali langsung ke SIAKAD dan otomatis disiarkan ke dashboard mahasiswa tanpa spreadsheet terpisah.
                </p>
            </div>
        </div>

        <div class="pt-4 border-t border-[#EAECEF] dark:border-[#2A2A63] flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div class="text-xs text-[#5F5F5F] dark:text-[#A4A4FA]">
                Pilih peran aktor untuk menguji alur proses bisnis To-Be pada SIAKAD:
            </div>
            <div class="flex flex-wrap items-center gap-2">
                @php
                    $mhsUser = \App\Models\User::where('role', 'mahasiswa')->first();
                    $dosenUser = \App\Models\User::where('role', 'dosen_wali')->first();
                    $kaprodiUser = \App\Models\User::where('role', 'kaprodi')->first();
                @endphp

                @if($kaprodiUser)
                    <form action="{{ route('login.quick') }}" method="POST">
                        @csrf
                        <input type="hidden" name="email" value="{{ $kaprodiUser->email }}">
                        <button type="submit" class="min-h-[40px] px-4 py-2 rounded-xl btn-primary-june font-bold text-xs">
                            Portal Kaprodi
                        </button>
                    </form>
                @endif

                @if($dosenUser)
                    <form action="{{ route('login.quick') }}" method="POST">
                        @csrf
                        <input type="hidden" name="email" value="{{ $dosenUser->email }}">
                        <button type="submit" class="min-h-[40px] px-4 py-2 rounded-xl bg-[#26A559] hover:bg-emerald-700 text-white font-bold text-xs transition">
                            Portal Dosen Wali
                        </button>
                    </form>
                @endif

                @if($mhsUser)
                    <form action="{{ route('login.quick') }}" method="POST">
                        @csrf
                        <input type="hidden" name="email" value="{{ $mhsUser->email }}">
                        <button type="submit" class="min-h-[40px] px-4 py-2 rounded-xl btn-navy-june font-bold text-xs transition">
                            Portal Mahasiswa
                        </button>
                    </form>
                @endif
            </div>
        </div>
    </div>

</div>
@endsection
