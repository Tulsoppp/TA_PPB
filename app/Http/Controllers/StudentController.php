<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use App\Models\User;
use App\Models\Course;
use App\Models\StudentKrs;
use App\Models\KrsItem;
use App\Models\QuotaRequest;
use App\Models\MbkmApplication;
use App\Models\AdvisingSchedule;
use App\Models\AdvisingProgress;
use App\Models\SystemSetting;
use App\Models\ActivityLog;
use App\Models\BroadcastMessage;

class StudentController extends Controller
{
    public function beranda(Request $request)
    {
        return $this->renderPage('dashboard', 'Beranda & Jadwal Kuliah | Portal Mahasiswa — SIAKAD UTM', $request);
    }

    public function krsReguler(Request $request)
    {
        return $this->renderPage('krs', 'Pengisian KRS Reguler | Portal Mahasiswa — SIAKAD UTM', $request);
    }

    public function jalurMbkm(Request $request)
    {
        return $this->renderPage('mbkm', 'Jalur MBKM (20 SKS) | Portal Mahasiswa — SIAKAD UTM', $request);
    }

    public function perwalian(Request $request)
    {
        return $this->renderPage('perwalian', 'Perwalian & Form Bimbingan | Portal Mahasiswa — SIAKAD UTM', $request);
    }

    public function permintaanKuota(Request $request)
    {
        return $this->renderPage('kuota', 'Permintaan Kuota Kelas | Portal Mahasiswa — SIAKAD UTM', $request);
    }

    public function cetakKrs(Request $request)
    {
        return $this->renderPage('cetak', 'Cetak Lembar KRS | Portal Mahasiswa — SIAKAD UTM', $request);
    }

    private function renderPage(string $activePage, string $pageTitle, Request $request)
    {
        $user = Auth::user();
        $broadcast = BroadcastMessage::where('is_active', true)->latest()->first();
        $isKrsOpen = SystemSetting::isKrsOpen();

        $krs = StudentKrs::firstOrCreate(
            ['user_id' => $user->id],
            ['status' => 'draft', 'advisor_id' => $user->advisor_id, 'path' => 'reguler']
        );
        $krs->load('courses');

        $courses = Course::orderBy('semester')->orderBy('code')->get();
        $coursePackages = $courses->groupBy('semester')->sortKeys();
        $selectedPackage = (string) $request->query('paket', (string) ($user->semester ?? 5));
        if ($selectedPackage !== 'all' && !$coursePackages->has((int) $selectedPackage)) {
            $selectedPackage = (string) ($coursePackages->keys()->first() ?? 5);
        }
        $selectedCourseIds = $krs->courses->pluck('id')->toArray();
        $totalSks = $krs->courses->sum('sks');

        $quotaRequests = QuotaRequest::where('user_id', $user->id)
            ->with('course')
            ->latest()
            ->get();

        $mbkm = MbkmApplication::where('user_id', $user->id)->first();

        $advisingSchedules = AdvisingSchedule::where('advisor_id', $user->advisor_id)
            ->where('is_active', true)
            ->orderBy('id')
            ->get();
        $advisingSchedule = $advisingSchedules->first();
        $allowedAdvisingMethods = AdvisingSchedule::allowedMethodsForAdvisor($user->advisor_id);

        $advisingProgress = AdvisingProgress::firstOrCreate(
            ['user_id' => $user->id],
            [
                'advisor_id' => $user->advisor_id,
                'current_ipk' => $user->ipk,
                'method' => $allowedAdvisingMethods[0] ?? 'offline',
                'document_status' => 'draft',
            ]
        );

        $semesterKrsMap = self::getSemesterKrsMap($user, $krs);
        $passedCourseCodes = self::passedCourseCodesFor($user);
        $selectedSemester = (int) $request->query('semester', $user->semester ?? 5);
        if (!isset($semesterKrsMap[$selectedSemester])) {
            $selectedSemester = 5;
        }

        $selectedCategory = $request->query('kategori', 'all');
        $allowedCategories = ['all', 'mandatory', 'elective', 'available', 'full'];
        if (!in_array($selectedCategory, $allowedCategories, true)) {
            $selectedCategory = 'all';
        }

        $timetableView = $request->query('tampilan', 'grid') === 'list' ? 'list' : 'grid';

        return view('dashboard.student', compact(
            'user', 'krs', 'courses', 'coursePackages', 'selectedPackage', 'selectedCourseIds', 'totalSks',
            'quotaRequests', 'mbkm', 'advisingSchedule', 'advisingSchedules', 'allowedAdvisingMethods',
            'advisingProgress', 'broadcast', 'isKrsOpen', 'semesterKrsMap', 'passedCourseCodes',
            'activePage', 'pageTitle', 'selectedSemester', 'selectedCategory', 'timetableView'
        ));
    }

    public function addCourse(Request $request)
    {
        $request->validate(['course_id' => 'required|exists:courses,id']);
        $user = Auth::user();

        // 1. Verifikasi Pembayaran UKT (BPMN: Sistem Memverifikasi Pembayaran UKT)
        if ($user->ukt_status !== 'Lunas') {
            return response()->json([
                'success' => false,
                'error_type' => 'ukt_unpaid',
                'message' => 'Status pembayaran UKT Anda belum terverifikasi lunas oleh sistem keuangan universitas. Harap selesaikan pembayaran sebelum mengakses KRS.'
            ], 422);
        }

        // 2. Verifikasi Pembukaan Masa KRS (Dikelola oleh Kaprodi)
        if (!SystemSetting::isKrsOpen()) {
            return response()->json([
                'success' => false,
                'error_type' => 'krs_closed',
                'message' => 'Masa pengisian KRS Semester Gasal 2026/2027 saat ini ditutup oleh Kaprodi. Perubahan mata kuliah dikunci.'
            ], 422);
        }

        $krs = StudentKrs::firstOrCreate(
            ['user_id' => $user->id],
            ['status' => 'draft', 'advisor_id' => $user->advisor_id, 'path' => 'reguler']
        );

        if ($krs->status === 'approved') {
            return response()->json([
                'success' => false,
                'error_type' => 'krs_locked',
                'message' => 'KRS telah disahkan (ACC) oleh Dosen Wali / Sistem. Tidak dapat menambah mata kuliah.'
            ], 422);
        }

        $activeMbkm = $this->activeMbkmFor($user);
        if ($activeMbkm) {
            return response()->json([
                'success' => false,
                'error_type' => 'mbkm_active',
                'message' => "Anda sudah mengajukan KRS jalur MBKM ({$activeMbkm->program_name}), sehingga tidak dapat mengambil mata kuliah KRS Reguler."
            ], 422);
        }

        $course = Course::findOrFail($request->course_id);

        if ($krs->courses()->where('courses.id', $course->id)->exists()) {
            return response()->json([
                'success' => false,
                'error_type' => 'already_enrolled',
                'message' => "Mata kuliah {$course->name} ({$course->code} - Kelas {$course->kelas}) sudah ada di dalam draf KRS Anda."
            ], 422);
        }

        $swapOldCourse = $krs->courses()
            ->where('courses.code', $course->code)
            ->where('courses.id', '!=', $course->id)
            ->first();

        // 3. Pengecekan Batas Maksimum SKS (BPMN: Batas SKS Terlampaui)
        $currentSks = $krs->courses()->sum('sks') - ($swapOldCourse ? $swapOldCourse->sks : 0);
        if (($currentSks + $course->sks) > $user->max_sks) {
            return response()->json([
                'success' => false,
                'error_type' => 'sks_limit_exceeded',
                'message' => "Batas SKS terlampaui! Maksimum hak beban Anda semester ini adalah {$user->max_sks} SKS (IPS: {$user->ips}). Beban saat ini: {$currentSks} SKS + {$course->sks} SKS = " . ($currentSks + $course->sks) . " SKS."
            ], 422);
        }

        // 4. Pengecekan Prasyarat Mata Kuliah (BPMN: Belum Memenuhi Prasyarat)
        if ($course->prerequisite_course_code && !self::hasPassedPrerequisite($user, $course)) {
            $prereqDisplayName = $course->prerequisite_course_name ?: $course->prerequisite_course_code;
            return response()->json([
                'success' => false,
                'error_type' => 'prerequisite_not_met',
                'prerequisite_code' => $course->prerequisite_course_code,
                'prerequisite_name' => $prereqDisplayName,
                'message' => "Belum Memenuhi Prasyarat! Mata kuliah {$course->name} mensyaratkan kelulusan mata kuliah {$course->prerequisite_course_code} ({$prereqDisplayName}). Anda belum memenuhi kelulusan prasyarat minimum."
            ], 422);
        }

        // 5. Pengecekan Jadwal Bertabrakan (BPMN: Jadwal Bertabrakan dengan Mata Kuliah Lain)
        $enrolledCourses = $krs->courses->reject(fn ($ec) => $swapOldCourse && $ec->id === $swapOldCourse->id);
        foreach ($enrolledCourses as $ec) {
            if ($ec->day === $course->day) {
                // Periksa irisan waktu
                $ecStart = strtotime($ec->time_start);
                $ecEnd = strtotime($ec->time_end);
                $cStart = strtotime($course->time_start);
                $cEnd = strtotime($course->time_end);

                if (($cStart < $ecEnd) && ($cEnd > $ecStart)) {
                    return response()->json([
                        'success' => false,
                        'error_type' => 'schedule_clash',
                        'clashing_course' => $ec->name,
                        'message' => "Jadwal Bertabrakan! Mata kuliah {$course->name} bentrok pada hari {$course->day} ({$course->time_start} - {$course->time_end} WIB) dengan mata kuliah yang sudah Anda ambil: {$ec->name} ({$ec->time_start} - {$ec->time_end} WIB)."
                    ], 422);
                }
            }
        }

        // 6. Pengecekan Kuota Kelas Penuh (BPMN: Mata Kuliah Penuh)
        if ($course->enrolled >= $course->quota) {
            return response()->json([
                'success' => false,
                'error_type' => 'quota_full',
                'is_full' => true,
                'course_id' => $course->id,
                'course_name' => $course->name,
                'course_code' => $course->code,
                'enrolled' => $course->enrolled,
                'quota' => $course->quota,
                'message' => "Kapasitas kelas untuk mata kuliah {$course->name} ({$course->code}) sudah penuh ({$course->enrolled}/{$course->quota} kursi). Sesuai alur To-Be BPMN, Anda dapat langsung mengirim permintaan penambahan kuota ke SIAKAD untuk dievaluasi oleh Kaprodi!"
            ], 422);
        }

        // 7. Prioritas Waiting List (kursi tersedia diprioritaskan bagi pengantre lebih awal)
        $pendingWaitingUsers = QuotaRequest::where('course_id', $course->id)
            ->where('kaprodi_decision', 'pending')
            ->orderBy('created_at')
            ->orderBy('id')
            ->pluck('user_id');

        if ($pendingWaitingUsers->isNotEmpty()) {
            $availableSeats = max(0, $course->quota - $course->enrolled);
            $priorityUserIds = $pendingWaitingUsers->take($availableSeats);
            if (!$priorityUserIds->contains($user->id)) {
                return response()->json([
                    'success' => false,
                    'error_type' => 'waiting_list_priority',
                    'course_id' => $course->id,
                    'message' => "Kursi yang tersedia untuk {$course->name} ({$course->code}) saat ini diprioritaskan bagi {$pendingWaitingUsers->count()} mahasiswa yang telah mengisi waiting list terlebih dahulu."
                ], 422);
            }
        }

        // Lolos seluruh pengecekan sistem (BPMN: Hasil Sistem -> Berhasil)
        DB::transaction(function () use ($krs, $course, $swapOldCourse, $user) {
            if ($swapOldCourse) {
                KrsItem::where('student_krs_id', $krs->id)
                    ->where('course_id', $swapOldCourse->id)
                    ->delete();
                if ($swapOldCourse->enrolled > 0) {
                    $swapOldCourse->decrement('enrolled');
                }
            }
            KrsItem::create([
                'student_krs_id' => $krs->id,
                'course_id' => $course->id,
                'status' => 'enrolled',
            ]);
            $course->increment('enrolled');

            QuotaRequest::where('user_id', $user->id)
                ->where('course_id', $course->id)
                ->where('kaprodi_decision', 'pending')
                ->update([
                    'kaprodi_decision' => 'approved_quota',
                    'action_type' => 'tambah_kuota',
                    'kaprodi_response_note' => "Anda masuk ke kelas {$course->name} ({$course->kelas}) sesuai prioritas waiting list.",
                    'resolved_at' => now(),
                ]);
        });

        $msg = $swapOldCourse
            ? "Berhasil mengganti kelas {$course->name} dari {$swapOldCourse->kelas} ke {$course->kelas}."
            : "Mata kuliah {$course->name} berhasil ditambahkan ke KRS.";

        return response()->json([
            'success' => true,
            'message' => $msg,
            'swapped_from' => $swapOldCourse?->kelas,
            'course' => $course,
            'total_sks' => $krs->fresh()->courses()->sum('sks')
        ]);
    }

    public function removeCourse(Request $request)
    {
        $request->validate(['course_id' => 'required|exists:courses,id']);
        $user = Auth::user();

        $krs = StudentKrs::where('user_id', $user->id)->firstOrFail();

        if ($krs->status === 'approved') {
            return response()->json([
                'success' => false,
                'message' => 'KRS telah disahkan (ACC). Tidak dapat membatalkan mata kuliah.'
            ], 422);
        }

        $course = Course::findOrFail($request->course_id);
        $item = KrsItem::where('student_krs_id', $krs->id)->where('course_id', $course->id)->first();

        if (!$item) {
            return response()->json([
                'success' => false,
                'message' => 'Mata kuliah tidak ditemukan dalam draf KRS.'
            ], 404);
        }

        DB::transaction(function () use ($item, $course) {
            $item->delete();
            if ($course->enrolled > 0) {
                $course->decrement('enrolled');
            }
        });

        return response()->json([
            'success' => true,
            'message' => "Mata kuliah {$course->name} berhasil dihapus dari KRS.",
            'course' => $course,
            'total_sks' => $krs->fresh()->courses()->sum('sks')
        ]);
    }

    // BPMN To-Be: Mahasiswa Mengirim Permintaan Matakuliah Penuh Ke SIAKAD
    public function submitQuotaRequest(Request $request)
    {
        $request->validate([
            'course_id' => 'required|exists:courses,id',
            'urgency' => 'required|string',
            'notes' => 'required|string|min:5',
        ]);

        $user = Auth::user();
        $activeMbkm = $this->activeMbkmFor($user);
        if ($activeMbkm) {
            return response()->json([
                'success' => false,
                'error_type' => 'mbkm_active',
                'message' => "Anda sudah mengajukan KRS jalur MBKM ({$activeMbkm->program_name}), sehingga tidak dapat mengajukan waiting list kelas KRS Reguler."
            ], 422);
        }

        $course = Course::findOrFail($request->course_id);

        $existing = QuotaRequest::where('user_id', $user->id)
            ->where('course_id', $course->id)
            ->where('kaprodi_decision', 'pending')
            ->first();

        if ($existing) {
            return response()->json([
                'success' => false,
                'message' => "Anda sudah pernah mengirimkan permintaan kuota untuk {$course->name} ({$existing->request_number}) dan saat ini sedang dalam antrean evaluasi Kaprodi."
            ], 422);
        }

        // Pengecekan Sistem Otomatis (BPMN: Sistem Memvalidasi dan Membandingkan KRS yang Sudah Diambil)
        // Pastikan mahasiswa belum mengambil mata kuliah ini (baik kelas yang sama maupun paralel)
        $krs = StudentKrs::where('user_id', $user->id)->first();
        if ($krs && $krs->courses()->where(fn ($q) => $q->where('courses.id', $course->id)->orWhere('courses.code', $course->code))->exists()) {
            return response()->json([
                'success' => false,
                'message' => 'Hasil Validasi Sistem SIAKAD: Anda sudah mengambil mata kuliah ini pada KRS Anda. Permintaan Waiting List hanya untuk mahasiswa yang belum mengambil mata kuliah tersebut.'
            ], 422);
        }

        if ($course->prerequisite_course_code && !self::hasPassedPrerequisite($user, $course)) {
            $prereqDisplayName = $course->prerequisite_course_name ?: $course->prerequisite_course_code;
            return response()->json([
                'success' => false,
                'error_type' => 'prerequisite_not_met',
                'message' => "Hasil Validasi Sistem SIAKAD: Anda belum lulus mata kuliah prasyarat {$course->prerequisite_course_code} ({$prereqDisplayName}) untuk mengambil {$course->name}."
            ], 422);
        }

        // Pastikan kelas yang diajukan memang penuh (atau seluruh sisa kursinya terkunci antrean waiting list)
        if ($course->enrolled < $course->quota) {
            $openSeats = $course->quota - $course->enrolled;
            $pendingQueueCount = QuotaRequest::where('course_id', $course->id)
                ->where('kaprodi_decision', 'pending')
                ->count();
            if ($pendingQueueCount < $openSeats) {
                return response()->json([
                    'success' => false,
                    'error_type' => 'course_still_available',
                    'message' => "Kelas {$course->name} ({$course->code} - {$course->kelas}) masih memiliki " . ($openSeats - $pendingQueueCount) . " kursi tersedia. Anda dapat langsung mengambil kelas ini pada halaman KRS Reguler tanpa masuk waiting list."
                ], 422);
            }
        }

        // Pastikan tidak ada kelas paralel mata kuliah yang sama yang kuotanya tersedia dan tidak bentrok jadwal
        $availableAlternatives = $this->findAvailableAlternativeClasses($user, $krs, $course);
        if ($availableAlternatives->isNotEmpty()) {
            $suggestions = $availableAlternatives->map(fn (Course $alt) => [
                'id' => $alt->id,
                'code' => $alt->code,
                'name' => $alt->name,
                'kelas' => $alt->kelas,
                'schedule' => $alt->schedule,
                'room' => $alt->room,
                'enrolled' => $alt->enrolled,
                'quota' => $alt->quota,
                'remaining' => max(0, $alt->quota - $alt->enrolled),
            ])->values()->all();

            $suggestionList = $availableAlternatives
                ->map(fn (Course $alt) => "Kelas {$alt->kelas} ({$alt->schedule}, {$alt->room}, sisa " . ($alt->quota - $alt->enrolled) . " kursi)")
                ->implode('; ');

            return response()->json([
                'success' => false,
                'error_type' => 'alternative_class_available',
                'suggested_classes' => $suggestions,
                'message' => "Tidak dapat masuk waiting list karena mata kuliah {$course->name} ({$course->code}) masih tersedia pada kelas lain yang tidak bentrok dengan jadwal Anda: {$suggestionList}. Silakan ambil kelas yang tersedia tersebut di KRS Reguler."
            ], 422);
        }

        // Hitung akumulasi peminat untuk mata kuliah ini di sistem (BPMN: Peminat Masih Banyak?)
        $currentPendingCount = QuotaRequest::where('course_id', $course->id)
            ->where('kaprodi_decision', 'pending')
            ->count() + 1;

        $reqNumber = 'REQ-KUOTA-' . date('Y') . '-' . str_pad(QuotaRequest::count() + 1, 3, '0', STR_PAD_LEFT);

        $validationNote = "Lolos Verifikasi Otomatis SIAKAD: Mahasiswa aktif Semester {$user->semester}, belum pernah menempuh mata kuliah ini, dan membutuhkan pemenuhan hak SKS wajib.";

        $quotaReq = QuotaRequest::create([
            'request_number' => $reqNumber,
            'user_id' => $user->id,
            'course_id' => $course->id,
            'urgency' => $request->urgency,
            'notes' => $request->notes,
            'system_peminat_count' => $currentPendingCount,
            'system_validation_passed' => true,
            'system_validation_note' => $validationNote,
            'kaprodi_decision' => 'pending',
        ]);

        // Catat ke Activity Log
        ActivityLog::create([
            'user_id' => $user->id,
            'portal' => 'kaprodi',
            'title' => 'Permintaan Kuota Penuh Baru (Validasi Sistem)',
            'detail' => "{$user->name} ({$user->identifier}) mengajukan permintaan kuota untuk {$course->code} - {$course->name}. Total antrean peminat valid: {$currentPendingCount} mahasiswa.",
            'badge_type' => 'warning',
        ]);

        ActivityLog::create([
            'user_id' => $user->id,
            'portal' => 'student',
            'title' => 'Permintaan Kuota SIAKAD Terkirim',
            'detail' => "Permintaan kuota {$course->name} berhasil divalidasi sistem dan diteruskan ke Kaprodi ({$reqNumber}).",
            'badge_type' => 'success',
        ]);

        return response()->json([
            'success' => true,
            'message' => "Permintaan kuota mata kuliah {$course->name} ({$reqNumber}) berhasil dikirim langsung ke SIAKAD dan telah divalidasi oleh sistem untuk dievaluasi Kaprodi.",
            'quota_request' => $quotaReq,
            'peminat_count' => $currentPendingCount
        ]);
    }

    /**
     * Find parallel classes of the same course that have unreserved seats and do not clash with the student's KRS.
     */
    private function findAvailableAlternativeClasses(User $user, ?StudentKrs $krs, Course $targetCourse)
    {
        $enrolledCourses = $krs ? $krs->courses()->get() : collect();

        return Course::where('code', $targetCourse->code)
            ->where('id', '!=', $targetCourse->id)
            ->orderBy('kelas')
            ->get()
            ->filter(function (Course $alt) use ($user, $enrolledCourses) {
                if ($alt->enrolled >= $alt->quota) {
                    return false;
                }

                $openSeats = $alt->quota - $alt->enrolled;
                $pendingQueueCount = QuotaRequest::where('course_id', $alt->id)
                    ->where('kaprodi_decision', 'pending')
                    ->count();
                if ($pendingQueueCount >= $openSeats) {
                    return false;
                }

                if ($alt->prerequisite_course_code && !self::hasPassedPrerequisite($user, $alt)) {
                    return false;
                }

                $altStart = strtotime((string) $alt->time_start);
                $altEnd = strtotime((string) $alt->time_end);
                foreach ($enrolledCourses as $ec) {
                    if ($ec->day === $alt->day) {
                        $ecStart = strtotime((string) $ec->time_start);
                        $ecEnd = strtotime((string) $ec->time_end);
                        if (($altStart < $ecEnd) && ($altEnd > $ecStart)) {
                            return false;
                        }
                    }
                }

                return true;
            })
            ->values();
    }

    // BPMN To-Be: Mahasiswa Mengajukan Program MBKM & Bukti Penerimaan (Jalur MBKM)
    public function submitMbkm(Request $request)
    {
        $request->validate([
            'program_name' => 'required|string|max:255',
            'mitra' => 'required|string|max:255',
            'role_position' => 'nullable|string|max:255',
            'duration' => 'required|string|max:100',
            'notes' => 'nullable|string',
            'converted_codes' => 'nullable|array',
        ]);

        $user = Auth::user();

        $catalogConversions = MbkmApplication::conversionCatalog();
        $selectedCodes = $request->input('converted_codes');

        if (is_array($selectedCodes)) {
            $chosenConversions = array_values(array_filter(
                $catalogConversions,
                fn ($c) => in_array($c['code'], $selectedCodes, true)
            ));

            if (empty($chosenConversions)) {
                return response()->json([
                    'success' => false,
                    'message' => 'Pilih minimal 1 mata kuliah konversi MBKM (maksimal 20 SKS).'
                ], 422);
            }

            $totalSelectedSks = collect($chosenConversions)->sum('sks');
            if ($totalSelectedSks > MbkmApplication::MAX_CONVERSION_SKS) {
                return response()->json([
                    'success' => false,
                    'error_type' => 'mbkm_sks_limit_exceeded',
                    'message' => "Total SKS konversi MBKM yang dipilih ({$totalSelectedSks} SKS) melebihi batas maksimal " . MbkmApplication::MAX_CONVERSION_SKS . " SKS."
                ], 422);
            }
        } else {
            $chosenConversions = MbkmApplication::defaultConversions();
        }

        // Cari atau buat MBKM Application (Tahap 1 -> Menunggu Persetujuan Dosen Wali)
        $krs = StudentKrs::firstOrCreate(['user_id' => $user->id], ['advisor_id' => $user->advisor_id]);
        if ($krs->status === 'approved') {
            return response()->json([
                'success' => false,
                'message' => 'KRS Anda telah disahkan (ACC) dan terkunci. Tidak dapat mengajukan jalur MBKM.'
            ], 422);
        }

        $mbkm = DB::transaction(function () use ($request, $user, $krs, $chosenConversions) {
            // Lepaskan draf mata kuliah reguler jika sebelumnya sempat memilih sebelum beralih ke MBKM
            $draftCourses = $krs->courses()->where('courses.code', 'not like', 'MBKM%')->get();
            foreach ($draftCourses as $dc) {
                KrsItem::where('student_krs_id', $krs->id)->where('course_id', $dc->id)->delete();
                if ($dc->enrolled > 0) {
                    $dc->decrement('enrolled');
                }
            }

            $krs->update(['path' => 'mbkm']);

            return MbkmApplication::updateOrCreate(
                ['user_id' => $user->id],
                [
                    'program_name' => $request->program_name,
                    'mitra' => $request->mitra,
                    'role_position' => $request->role_position ?? 'Peserta Program',
                    'duration' => $request->duration,
                    'acceptance_letter_path' => 'SURAT-PENERIMAAN-' . strtoupper(str_replace(' ', '-', $request->mitra)) . '-' . $user->identifier . '.pdf',
                    'status' => 'pending',
                    'rejection_note' => null,
                    'converted_courses' => $chosenConversions,
                    'advisor_approved_by' => null,
                    'advisor_approved_at' => null,
                    'advisor_note' => null,
                ]
            );
        });

        ActivityLog::create([
            'user_id' => $user->id,
            'portal' => 'advisor',
            'title' => 'Pengajuan Program & Konversi MBKM Mahasiswa',
            'detail' => "{$user->name} ({$user->identifier}) mengajukan lowongan MBKM: {$request->program_name} di {$request->mitra} beserta rencana konversi mata kuliah untuk persetujuan Dosen Wali.",
            'badge_type' => 'proposal',
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Pengajuan lowongan MBKM & rencana konversi mata kuliah berhasil dikirim. Menunggu persetujuan Dosen Wali sebelum validasi Kaprodi.',
            'mbkm' => $mbkm
        ]);
    }

    // BPMN To-Be: Persiapan Perwalian - Pengisian Form Progress Bimbingan & Cetak Hardfile
    public function updateFormBimbingan(Request $request)
    {
        $user = Auth::user();
        $activeSchedules = AdvisingSchedule::where('advisor_id', $user->advisor_id)
            ->where('is_active', true)
            ->orderBy('id')
            ->get();

        $chosenSchedule = null;
        if ($request->filled('advising_schedule_id')) {
            $chosenSchedule = $activeSchedules->firstWhere('id', (int) $request->input('advising_schedule_id'));
            if (!$chosenSchedule) {
                return response()->json([
                    'success' => false,
                    'message' => 'Sesi perwalian yang dipilih tidak valid atau sudah diarsipkan.',
                ], 422);
            }

            $allowedMethods = [];
            if ($chosenSchedule->allowsOffline()) {
                $allowedMethods[] = 'offline';
            }
            if ($chosenSchedule->allowsOnline()) {
                $allowedMethods[] = 'online';
            }
        } else {
            $allowedMethods = AdvisingSchedule::allowedMethodsForAdvisor($user->advisor_id);
        }

        $request->validate([
            'advising_schedule_id' => 'nullable|integer',
            'sks_completed' => 'nullable|integer|min:0|max:200',
            'study_plan_notes' => 'required|string|min:5',
            'obstacles_encountered' => 'nullable|string',
            'method' => ['required', 'in:' . implode(',', $allowedMethods)],
        ], [
            'method.in' => 'Metode perwalian yang dipilih tidak tersedia pada sesi jadwal yang disiarkan oleh Dosen Wali.',
        ]);

        if (!$chosenSchedule && $activeSchedules->isNotEmpty()) {
            $chosenSchedule = $activeSchedules->first(function (AdvisingSchedule $sched) use ($request) {
                return $request->method === 'offline' ? $sched->allowsOffline() : $sched->allowsOnline();
            }) ?? $activeSchedules->first();
        }

        $progress = AdvisingProgress::firstOrCreate(
            ['user_id' => $user->id],
            ['advisor_id' => $user->advisor_id]
        );

        $progress->update([
            'advising_schedule_id' => $chosenSchedule?->id,
            'current_ipk' => $user->ipk,
            'sks_completed' => $request->filled('sks_completed') ? (int) $request->sks_completed : ($progress->sks_completed ?? 88),
            'study_plan_notes' => $request->study_plan_notes,
            'obstacles_encountered' => $request->obstacles_encountered,
            'method' => $request->method,
            'is_hardfile_printed' => true,
            'document_status' => 'submitted',
        ]);

        $sessionInfo = $chosenSchedule
            ? " pada sesi {$chosenSchedule->formattedDate()} ({$chosenSchedule->time_range})"
            : '';

        ActivityLog::create([
            'user_id' => $user->id,
            'portal' => 'advisor',
            'title' => 'Form Bimbingan Diisi & Diserahkan',
            'detail' => "{$user->name} ({$user->identifier}) telah mengisi form bimbingan akademik dan mencetak hard file untuk perwalian " . strtoupper($request->method) . "{$sessionInfo}.",
            'badge_type' => 'info',
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Form progress bimbingan akademik digital berhasil disimpan dan dicatat siap untuk perwalian.',
            'progress' => $progress
        ]);
    }

    public function submitKrs(Request $request)
    {
        return response()->json([
            'success' => false,
            'message' => 'Mahasiswa tidak perlu mengajukan KRS secara manual. Pengesahan (ACC) dilakukan oleh Dosen Wali atau otomatis saat masa KRS ditutup oleh Kaprodi.'
        ], 403);
    }

    public function cancelKrs(Request $request)
    {
        $user = Auth::user();
        $krs = StudentKrs::where('user_id', $user->id)->firstOrFail();

        if ($krs->status !== 'submitted') {
            return response()->json([
                'success' => false,
                'message' => 'Hanya KRS berstatus diajukan yang dapat ditarik kembali.'
            ], 422);
        }

        $krs->update([
            'status' => 'draft',
            'submitted_at' => null,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Pengajuan KRS ditarik kembali ke draf. Anda dapat mengubah pilihan mata kuliah.',
        ]);
    }

    public static function getSemesterKrsMap(User $user, StudentKrs $activeKrs): array
    {
        $activeCourses = $activeKrs->courses->map(fn ($c) => [
            'code' => $c->code,
            'name' => $c->name,
            'sks' => $c->sks,
            'kelas' => $c->kelas,
            'schedule' => $c->schedule,
            'room' => $c->room,
            'lecturer' => $c->lecturer,
        ])->values()->all();

        $historical = [
            1 => [
                'semester' => 1,
                'label' => 'Semester 1 (Gasal 2024/2025)',
                'academic_year' => '2024/2025 Ganjil',
                'path' => 'REGULER',
                'status' => 'approved',
                'validated_at' => '2024-09-05 14:10',
                'courses' => [
                    ['code' => 'IF24101', 'name' => 'Algoritma & Pemrograman', 'sks' => 4, 'kelas' => 'IF 1B', 'schedule' => 'Senin, 07.30 - 10.50 WIB', 'room' => 'Lab Dasar Pemrograman', 'lecturer' => 'Achmad Jauhari ST., M.Kom.'],
                    ['code' => 'IF24102', 'name' => 'Matematika Diskrit', 'sks' => 3, 'kelas' => 'IF 1B', 'schedule' => 'Selasa, 08.00 - 10.30 WIB', 'room' => 'R. Gedung F-101', 'lecturer' => 'Dr. Arif Muntasa S.Si., M.T.'],
                    ['code' => 'IF24103', 'name' => 'Pengantar Teknologi Informasi', 'sks' => 3, 'kelas' => 'IF 1B', 'schedule' => 'Rabu, 10.00 - 12.30 WIB', 'room' => 'R. Gedung F-102', 'lecturer' => 'Hermawan ST., M.Kom.'],
                    ['code' => 'IF24104', 'name' => 'Organisasi & Arsitektur Komputer', 'sks' => 3, 'kelas' => 'IF 1B', 'schedule' => 'Kamis, 08.00 - 10.30 WIB', 'room' => 'R. Gedung F-103', 'lecturer' => 'Dr. Kautsar Sophan ST., MT.'],
                    ['code' => 'UN24101', 'name' => 'Pendidikan Pancasila & Kewarganegaraan', 'sks' => 2, 'kelas' => 'IF 1B', 'schedule' => 'Jumat, 08.00 - 09.40 WIB', 'room' => 'R. Gedung C-201', 'lecturer' => 'Tim Dosen MKU UTM'],
                    ['code' => 'IF24105', 'name' => 'Bahasa Inggris Teknik', 'sks' => 3, 'kelas' => 'IF 1B', 'schedule' => 'Jumat, 13.00 - 15.30 WIB', 'room' => 'R. Gedung F-104', 'lecturer' => 'Fika Hastarita Rachman ST., M.Eng.'],
                ],
            ],
            2 => [
                'semester' => 2,
                'label' => 'Semester 2 (Genap 2024/2025)',
                'academic_year' => '2024/2025 Genap',
                'path' => 'REGULER',
                'status' => 'approved',
                'validated_at' => '2025-02-14 10:25',
                'courses' => [
                    ['code' => 'IF24201', 'name' => 'Struktur Data', 'sks' => 4, 'kelas' => 'IF 2B', 'schedule' => 'Senin, 07.30 - 10.50 WIB', 'room' => 'Lab Pemrograman Lanjut', 'lecturer' => 'Dr. Budi Dwi Satoto ST., M.Kom.'],
                    ['code' => 'IF24202', 'name' => 'Logika Informatika', 'sks' => 3, 'kelas' => 'IF 2B', 'schedule' => 'Selasa, 09.30 - 12.00 WIB', 'room' => 'R. Gedung F-201', 'lecturer' => 'Dr. RIKA YUNITARINI ST., MT.'],
                    ['code' => 'IF24203', 'name' => 'Basis Data', 'sks' => 4, 'kelas' => 'IF 2B', 'schedule' => 'Rabu, 08.00 - 11.20 WIB', 'room' => 'Lab Basis Data', 'lecturer' => 'Dr. Arik Kurniawati, S.Kom., M.T.'],
                    ['code' => 'IF24204', 'name' => 'Matematika Komputasi', 'sks' => 3, 'kelas' => 'IF 2B', 'schedule' => 'Kamis, 08.00 - 10.30 WIB', 'room' => 'R. Gedung F-202', 'lecturer' => 'Dr. Arif Muntasa S.Si., M.T.'],
                    ['code' => 'IF24205', 'name' => 'Sistem Digital', 'sks' => 3, 'kelas' => 'IF 2B', 'schedule' => 'Jumat, 08.00 - 10.30 WIB', 'room' => 'Lab Sistem Tertanam', 'lecturer' => 'Dr. Kautsar Sophan ST., MT.'],
                    ['code' => 'UN24201', 'name' => 'Bahasa Indonesia Akademik', 'sks' => 2, 'kelas' => 'IF 2B', 'schedule' => 'Jumat, 13.00 - 14.40 WIB', 'room' => 'R. Gedung C-102', 'lecturer' => 'Tim Dosen MKU UTM'],
                ],
            ],
            3 => [
                'semester' => 3,
                'label' => 'Semester 3 (Gasal 2025/2026)',
                'academic_year' => '2025/2026 Ganjil',
                'path' => 'REGULER',
                'status' => 'approved',
                'validated_at' => '2025-09-08 11:40',
                'courses' => [
                    ['code' => 'IF24301', 'name' => 'Sistem Informasi Manajemen', 'sks' => 3, 'kelas' => 'IF 3B', 'schedule' => 'Senin, 08.00 - 10.30 WIB', 'room' => 'R. Gedung F-201', 'lecturer' => 'Dr. RIKA YUNITARINI ST., MT.'],
                    ['code' => 'IF24302', 'name' => 'Desain & Analisis Algoritma', 'sks' => 3, 'kelas' => 'IF 3B', 'schedule' => 'Selasa, 09.30 - 12.00 WIB', 'room' => 'R. Gedung F-203', 'lecturer' => 'Dr. Budi Dwi Satoto ST., M.Kom.'],
                    ['code' => 'IF24303', 'name' => 'Pemrograman Berorientasi Objek', 'sks' => 4, 'kelas' => 'IF 3B', 'schedule' => 'Rabu, 08.00 - 11.20 WIB', 'room' => 'Lab Rekayasa Perangkat Lunak', 'lecturer' => 'Achmad Jauhari ST., M.Kom.'],
                    ['code' => 'IF24304', 'name' => 'Jaringan Komputer Lanjut', 'sks' => 4, 'kelas' => 'IF 3B', 'schedule' => 'Kamis, 08.00 - 11.20 WIB', 'room' => 'Lab Jaringan Komputer', 'lecturer' => 'Dr. Kautsar Sophan ST., MT.'],
                    ['code' => 'IF24305', 'name' => 'Sistem Operasi', 'sks' => 3, 'kelas' => 'IF 3B', 'schedule' => 'Jumat, 08.00 - 10.30 WIB', 'room' => 'Lab Jaringan Komputer', 'lecturer' => 'Hermawan ST., M.Kom.'],
                    ['code' => 'IF24306', 'name' => 'Interaksi Manusia & Komputer', 'sks' => 3, 'kelas' => 'IF 3B', 'schedule' => 'Senin, 13.00 - 15.30 WIB', 'room' => 'R. Gedung F-205', 'lecturer' => 'Fika Hastarita Rachman ST., M.Eng.'],
                ],
            ],
            4 => [
                'semester' => 4,
                'label' => 'Semester 4 (Genap 2025/2026)',
                'academic_year' => '2025/2026 Genap',
                'path' => 'REGULER',
                'status' => 'approved',
                'validated_at' => '2026-02-12 15:05',
                'courses' => [
                    ['code' => 'IF24401', 'name' => 'Rekayasa Perangkat Lunak', 'sks' => 4, 'kelas' => 'IF 4B', 'schedule' => 'Senin, 07.30 - 10.50 WIB', 'room' => 'Lab Rekayasa Perangkat Lunak', 'lecturer' => 'Fika Hastarita Rachman ST., M.Eng.'],
                    ['code' => 'IF24402', 'name' => 'Pemrograman Web', 'sks' => 3, 'kelas' => 'IF 4B', 'schedule' => 'Selasa, 09.30 - 12.00 WIB', 'room' => 'Lab Pemrograman Web', 'lecturer' => 'Achmad Jauhari ST., M.Kom.'],
                    ['code' => 'IF24403', 'name' => 'Grafika Komputer', 'sks' => 3, 'kelas' => 'IF 4B', 'schedule' => 'Rabu, 10.00 - 12.30 WIB', 'room' => 'Lab Komputer Multimedia', 'lecturer' => 'Dr. Arif Muntasa S.Si., M.T.'],
                    ['code' => 'IF24404', 'name' => 'Teori Bahasa & Automata', 'sks' => 3, 'kelas' => 'IF 4B', 'schedule' => 'Kamis, 08.00 - 10.30 WIB', 'room' => 'R. Gedung F-204', 'lecturer' => 'Dr. Arik Kurniawati, S.Kom., M.T.'],
                    ['code' => 'IF24405', 'name' => 'Statistika & Probabilitas', 'sks' => 3, 'kelas' => 'IF 4B', 'schedule' => 'Jumat, 08.00 - 10.30 WIB', 'room' => 'R. Gedung F-202', 'lecturer' => 'Hermawan ST., M.Kom.'],
                    ['code' => 'IF24406', 'name' => 'Komputasi Numerik', 'sks' => 3, 'kelas' => 'IF 4B', 'schedule' => 'Jumat, 13.00 - 15.30 WIB', 'room' => 'R. Gedung F-205', 'lecturer' => 'Dr. Budi Dwi Satoto ST., M.Kom.'],
                ],
            ],
            5 => [
                'semester' => 5,
                'label' => 'Semester 5 (Gasal 2026/2027 — Aktif)',
                'academic_year' => '2026/2027 Ganjil',
                'path' => strtoupper($activeKrs->path ?? 'REGULER'),
                'status' => $activeKrs->status,
                'validated_at' => optional($activeKrs->validated_at)->format('Y-m-d H:i'),
                'courses' => $activeCourses,
            ],
        ];

        foreach ($historical as $sem => &$entry) {
            $entry['total_sks'] = collect($entry['courses'])->sum('sks');
        }

        return $historical;
    }

    /**
     * Catalog of completed curriculum courses (code => name) from semesters 1-4.
     *
     * @return array<string, string>
     */
    public static function historicalCourseCatalog(): array
    {
        $dummyUser = new User(['semester' => 5]);
        $dummyKrs = new StudentKrs(['path' => 'reguler', 'status' => 'draft']);
        $dummyKrs->setRelation('courses', collect());
        $map = self::getSemesterKrsMap($dummyUser, $dummyKrs);

        $catalog = [];
        foreach ($map as $sem => $entry) {
            if ($sem >= 5) {
                continue;
            }
            foreach ($entry['courses'] as $c) {
                $catalog[$c['code']] = $c['name'];
            }
        }

        return $catalog;
    }

    /**
     * Return course codes that the student has passed based on completed semesters minus unmet prerequisites.
     *
     * @return array<int, string>
     */
    public static function passedCourseCodesFor(User $user): array
    {
        $unmet = $user->unmet_prerequisites ?? [];
        if (is_string($unmet)) {
            $unmet = json_decode($unmet, true) ?: [];
        }
        $unmet = is_array($unmet) ? $unmet : [];

        $dummyKrs = new StudentKrs(['path' => 'reguler', 'status' => 'draft']);
        $dummyKrs->setRelation('courses', collect());
        $map = self::getSemesterKrsMap($user, $dummyKrs);

        $currentSem = (int) ($user->semester ?? 5);
        $passed = [];
        foreach ($map as $sem => $entry) {
            if ($sem >= $currentSem || ($entry['status'] ?? '') !== 'approved') {
                continue;
            }
            foreach ($entry['courses'] as $c) {
                if (!in_array($c['code'], $unmet, true)) {
                    $passed[] = $c['code'];
                }
            }
        }

        return array_values(array_unique($passed));
    }

    /**
     * Determine whether a student meets a course's prerequisite requirement.
     */
    public static function hasPassedPrerequisite(User $user, Course $course): bool
    {
        if (!$course->prerequisite_course_code) {
            return true;
        }

        return in_array($course->prerequisite_course_code, self::passedCourseCodesFor($user), true);
    }

    /**
     * Return active (non-rejected) MBKM application if the student has already submitted MBKM KRS.
     */
    private function activeMbkmFor(User $user): ?MbkmApplication
    {
        return MbkmApplication::where('user_id', $user->id)
            ->whereIn('status', ['pending', 'advisor_approved', 'approved'])
            ->first();
    }

    public function printKrs(Request $request)
    {
        $user = Auth::user();
        $krs = StudentKrs::where('user_id', $user->id)->with('courses')->firstOrFail();
        $advisor = $user->advisor;
        $kaprodi = User::where('role', 'kaprodi')->first();

        $semester = (int) $request->query('semester', $user->semester ?? 5);
        $semesterMap = self::getSemesterKrsMap($user, $krs);
        $selectedData = $semesterMap[$semester] ?? $semesterMap[5];

        return view('print.krs', compact('user', 'krs', 'advisor', 'kaprodi', 'selectedData', 'semester'));
    }

    public function printFormBimbingan()
    {
        $user = Auth::user();
        $advisor = $user->advisor;
        $allowedMethods = AdvisingSchedule::allowedMethodsForAdvisor($user->advisor_id);
        $progress = AdvisingProgress::firstOrCreate(
            ['user_id' => $user->id],
            [
                'advisor_id' => $user->advisor_id,
                'current_ipk' => $user->ipk,
                'method' => $allowedMethods[0] ?? 'offline',
                'document_status' => 'draft',
            ]
        );
        $progress->load('advisingSchedule');
        $effectiveMethod = count($allowedMethods) === 1
            ? $allowedMethods[0]
            : ($progress->method ?? 'offline');
        $krs = StudentKrs::where('user_id', $user->id)->with('courses')->first();

        return view('print.form_bimbingan', compact('user', 'advisor', 'progress', 'krs', 'effectiveMethod'));
    }
}
