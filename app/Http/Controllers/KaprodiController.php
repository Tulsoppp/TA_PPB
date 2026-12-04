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
use App\Models\SystemSetting;
use App\Models\BroadcastMessage;
use App\Models\Room;
use App\Models\Lecturer;
use App\Models\ActivityLog;

class KaprodiController extends Controller
{
    public const EXTREME_WAITING_LIST_THRESHOLD = 3;

    public function evaluasiKuota(Request $request)
    {
        return $this->renderPage('quota', 'Evaluasi Permintaan Kuota Penuh', $request);
    }

    public function validasiMbkm(Request $request)
    {
        return $this->renderPage('mbkm', 'Validasi Jalur MBKM (20 SKS)', $request);
    }

    public function kendaliMasaKrs(Request $request)
    {
        return $this->renderPage('krs_period', 'Kendali Masa Pengisian KRS', $request);
    }

    public function jadwalMataKuliah(Request $request)
    {
        return $this->renderPage('krs_management', 'Jadwal & Tambah Mata Kuliah', $request);
    }

    public function distribusiRuangan(Request $request)
    {
        return $this->renderPage('analysis', 'Distribusi Ruangan & Beban Dosen', $request);
    }

    public function monitoringKuota(Request $request)
    {
        return $this->renderPage('monitoring', 'Monitoring Kapasitas Kelas', $request);
    }

    private function renderPage(string $activePage, string $heading, Request $request)
    {
        $user = Auth::user();
        $broadcast = BroadcastMessage::where('is_active', true)->latest()->first();
        $isKrsOpen = SystemSetting::isKrsOpen();

        $routeName = (string) optional($request->route())->getName();
        $routePrefix = str_starts_with($routeName, 'admin.') || ($user->role === 'admin' && !str_starts_with($routeName, 'kaprodi.'))
            ? 'admin'
            : 'kaprodi';
        $portalLabel = $routePrefix === 'admin' ? 'Portal Admin Akademik' : 'Portal Kaprodi';
        $pageTitle = "{$heading} | {$portalLabel} — SIAKAD UTM";

        $quotaRequests = QuotaRequest::with(['course', 'user'])->latest()->get();
        $pendingQueuesByCourse = QuotaRequest::where('kaprodi_decision', 'pending')
            ->orderBy('created_at')
            ->orderBy('id')
            ->get()
            ->groupBy('course_id');
        foreach ($quotaRequests as $qrItem) {
            if ($qrItem->kaprodi_decision === 'pending') {
                $courseQueue = $pendingQueuesByCourse->get($qrItem->course_id, collect())->values();
                $pos = $courseQueue->search(fn ($q) => $q->id === $qrItem->id);
                $qrItem->queue_position = $pos !== false ? ($pos + 1) : null;
                $qrItem->effective_waiting_count = max($courseQueue->count(), (int) $qrItem->system_peminat_count);
            } else {
                $qrItem->queue_position = null;
                $qrItem->effective_waiting_count = (int) $qrItem->system_peminat_count;
            }
            $qrItem->is_extreme_waiting = $qrItem->effective_waiting_count >= self::EXTREME_WAITING_LIST_THRESHOLD;
        }
        $pendingCountsByCourse = $pendingQueuesByCourse->map->count();
        $extremeWaitingThreshold = self::EXTREME_WAITING_LIST_THRESHOLD;
        $openAlternativeCourses = Course::whereRaw('enrolled < quota')
            ->orderBy('semester')
            ->orderBy('code')
            ->get();
        $recentConflictAlerts = ActivityLog::whereIn('portal', ['kaprodi', 'admin'])
            ->where('title', 'Notifikasi Bentrok Jadwal Kelas Baru')
            ->latest()
            ->take(3)
            ->get();
        $mbkmApplications = MbkmApplication::with('user')->latest()->get();
        $fullCourses = Course::whereRaw('enrolled >= quota')->get();
        $allCourses = Course::with('lecturerProfile')->orderBy('semester')->orderBy('code')->get();
        $coursePackages = $allCourses->groupBy('semester')->sortKeys();
        $selectedCoursePackage = (string) $request->query('paket', $coursePackages->has(5) ? '5' : (string) ($coursePackages->keys()->first() ?? '5'));
        if ($selectedCoursePackage !== 'all' && !$coursePackages->has((int) $selectedCoursePackage)) {
            $selectedCoursePackage = (string) ($coursePackages->keys()->first() ?? '5');
        }
        $prerequisiteOptions = collect(StudentController::historicalCourseCatalog())
            ->merge($allCourses->pluck('name', 'code'))
            ->sortKeys();
        $rooms = Room::all();
        $lecturers = Lecturer::orderBy('name')->get();
        $students = User::where('role', 'mahasiswa')->with('krs.courses')->get();

        $stats = [
            'is_krs_open' => $isKrsOpen,
            'full_classes' => $fullCourses->count(),
            'pending_quota_requests' => $quotaRequests->where('kaprodi_decision', 'pending')->count(),
            'resolved_quota_requests' => $quotaRequests->where('kaprodi_decision', '!=', 'pending')->count(),
            'pending_mbkm' => $mbkmApplications->whereIn('status', ['pending', 'advisor_approved'])->count(),
            'approved_mbkm' => $mbkmApplications->where('status', 'approved')->count(),
            'total_courses' => $allCourses->count(),
            'total_students' => $students->count(),
            'approved_krs' => $students->filter(fn ($s) => optional($s->krs)->status === 'approved')->count(),
            'unapproved_krs' => $students->filter(fn ($s) => optional($s->krs)->status !== 'approved')->count(),
        ];

        return view('dashboard.kaprodi', compact(
            'user', 'quotaRequests', 'mbkmApplications', 'fullCourses', 'allCourses',
            'coursePackages', 'selectedCoursePackage', 'prerequisiteOptions',
            'rooms', 'lecturers', 'students', 'stats', 'broadcast', 'isKrsOpen',
            'activePage', 'pageTitle', 'routePrefix', 'pendingCountsByCourse',
            'extremeWaitingThreshold', 'openAlternativeCourses', 'recentConflictAlerts'
        ));
    }

    // Kaprodi: Membuka / Menutup Masa Pengisian KRS (Auto-ACC saat ditutup)
    public function toggleMasaKrs(Request $request)
    {
        $user = Auth::user();
        if (!$user || !in_array($user->role, ['kaprodi', 'admin'])) {
            return response()->json([
                'success' => false,
                'message' => 'Akses ditolak. Pembukaan dan penutupan masa pengisian KRS hanya dapat dilakukan oleh Kaprodi.'
            ], 403);
        }

        $current = SystemSetting::isKrsOpen();
        $newStatus = !$current;
        SystemSetting::set('krs_open', $newStatus ? '1' : '0');

        $statusText = $newStatus ? 'RESMI DIBUKA' : 'DITUTUP';
        $autoAccCount = 0;

        if ($newStatus) {
            StudentKrs::where('status', 'approved')
                ->where('advisor_note', 'like', 'Disahkan otomatis (ACC) oleh Sistem SIAKAD%')
                ->update([
                    'status' => 'draft',
                    'validated_at' => null,
                    'advisor_note' => null,
                ]);

            BroadcastMessage::query()->update(['is_active' => false]);
            BroadcastMessage::create([
                'sender_id' => $user->id,
                'sender_name' => $user->name,
                'sender_role' => 'kaprodi',
                'type' => 'info_krs',
                'message' => "Pengumuman Kaprodi: Masa Pengisian Kartu Rencana Studi (KRS) Semester Gasal 2026/2027 telah RESMI DIBUKA. Mahasiswa dipersilakan memilih mata kuliah di SIAKAD.",
                'is_active' => true,
            ]);
        } else {
            // Masa KRS selesai/ditutup -> semua KRS aktif yang belum di-ACC otomatis disahkan (ACC)
            $pendingKrsList = StudentKrs::where('status', '!=', 'approved')->get();
            foreach ($pendingKrsList as $pendingKrs) {
                $pendingKrs->update([
                    'status' => 'approved',
                    'validated_at' => now(),
                    'advisor_note' => $pendingKrs->advisor_note ?: 'Disahkan otomatis (ACC) oleh Sistem SIAKAD karena masa pengisian KRS telah berakhir.',
                ]);
                $autoAccCount++;
            }

            BroadcastMessage::query()->update(['is_active' => false]);
            BroadcastMessage::create([
                'sender_id' => $user->id,
                'sender_name' => $user->name,
                'sender_role' => 'kaprodi',
                'type' => 'info_krs',
                'message' => "Pengumuman Kaprodi: Masa Pengisian KRS Semester Gasal 2026/2027 telah DITUTUP. Sebanyak {$autoAccCount} KRS mahasiswa yang belum disahkan telah di-ACC otomatis oleh sistem.",
                'is_active' => true,
            ]);
        }

        ActivityLog::create([
            'user_id' => $user->id,
            'portal' => 'kaprodi',
            'title' => "Masa KRS {$statusText}" . (!$newStatus ? " (Auto-ACC {$autoAccCount} KRS)" : ''),
            'detail' => $newStatus
                ? "Kaprodi telah membuka masa pengisian KRS Semester Gasal 2026/2027."
                : "Kaprodi telah menutup masa pengisian KRS. Sistem otomatis mengesahkan (ACC) {$autoAccCount} KRS mahasiswa yang belum disetujui.",
            'badge_type' => $newStatus ? 'success' : 'warning',
        ]);

        return response()->json([
            'success' => true,
            'is_open' => $newStatus,
            'auto_approved_count' => $autoAccCount,
            'message' => $newStatus
                ? "Masa pengisian KRS berhasil {$statusText} oleh Kaprodi."
                : "Masa pengisian KRS berhasil {$statusText}. Sebanyak {$autoAccCount} KRS mahasiswa otomatis di-ACC oleh sistem."
        ]);
    }

    // Memasukkan Mata Kuliah & Jadwal Baru (Kaprodi saat kelas penuh / Admin saat awal penjadwalan)
    public function storeCourse(Request $request)
    {
        $user = Auth::user();
        if (!$user || !in_array($user->role, ['kaprodi', 'admin'])) {
            return response()->json([
                'success' => false,
                'message' => 'Akses ditolak. Penambahan mata kuliah hanya dapat dilakukan oleh Kaprodi atau Admin.',
            ], 403);
        }

        $request->validate([
            'id' => 'required|string|max:20|unique:courses,id',
            'code' => 'required|string|max:20',
            'name' => 'required|string|max:255',
            'sks' => 'required|integer|min:1|max:6',
            'semester' => 'nullable|integer|min:1|max:8',
            'kelas' => 'required|string|max:20',
            'day' => 'required|string',
            'time_start' => 'required|date_format:H:i',
            'time_end' => 'required|date_format:H:i',
            'room' => 'required|string',
            'lecturer_id' => 'required_without:lecturer|nullable|exists:lecturers,id',
            'lecturer' => 'required_without:lecturer_id|nullable|string|max:255',
            'quota' => 'required|integer|min:10|max:100',
            'is_mandatory' => 'required|boolean',
            'prerequisite_course_code' => 'nullable|string|max:20',
            'prerequisite_course_name' => 'nullable|string|max:255',
        ]);

        if ($request->time_end <= $request->time_start) {
            return response()->json([
                'success' => false,
                'message' => 'Jam selesai harus lebih akhir daripada jam mulai.',
            ], 422);
        }

        $lecturerModel = $this->resolveLecturer(
            $request->input('lecturer_id') ? (int) $request->input('lecturer_id') : null,
            $request->input('lecturer')
        );

        $conflict = $this->detectScheduleConflicts(
            $request->day,
            $request->time_start,
            $request->time_end,
            $request->room,
            $lecturerModel
        );

        if ($conflict['has_conflict']) {
            ActivityLog::create([
                'user_id' => $user->id,
                'portal' => $user->role === 'admin' ? 'admin' : 'kaprodi',
                'title' => 'Notifikasi Bentrok Jadwal Kelas Baru',
                'detail' => "Rencana kelas baru {$request->code} - {$request->name} ({$request->kelas}, {$request->day} {$request->time_start}-{$request->time_end} WIB): {$conflict['message']}",
                'badge_type' => 'danger',
            ]);

            return response()->json([
                'success' => false,
                'error_type' => $conflict['error_type'],
                'room_conflict' => $conflict['room_conflict'],
                'lecturer_conflict' => $conflict['lecturer_conflict'],
                'available_rooms' => $conflict['available_rooms'],
                'available_lecturers' => $conflict['available_lecturers'],
                'notification' => [
                    'title' => 'Notifikasi Bentrok Jadwal Kelas Baru',
                    'type' => $conflict['error_type'],
                    'message' => $conflict['message'],
                ],
                'message' => $conflict['message'],
            ], 422);
        }

        $schedule = "{$request->day}, {$request->time_start} - {$request->time_end} WIB";

        $prereqCode = trim((string) $request->input('prerequisite_course_code', ''));
        $prereqName = trim((string) $request->input('prerequisite_course_name', ''));
        if ($prereqCode === '') {
            $prereqCode = null;
            $prereqName = null;
        } elseif ($prereqName === '') {
            $prereqName = Course::where('code', $prereqCode)->value('name')
                ?? (StudentController::historicalCourseCatalog()[$prereqCode] ?? $prereqCode);
        }

        $course = Course::create([
            'id' => $request->id,
            'code' => $request->code,
            'name' => $request->name,
            'sks' => $request->sks,
            'semester' => (int) $request->input('semester', 5),
            'kelas' => $request->kelas,
            'day' => $request->day,
            'time_start' => $request->time_start,
            'time_end' => $request->time_end,
            'schedule' => $schedule,
            'room' => $request->room,
            'lecturer_id' => $lecturerModel->id,
            'lecturer' => $lecturerModel->name,
            'quota' => $request->quota,
            'enrolled' => 0,
            'is_mandatory' => $request->is_mandatory,
            'prerequisite_course_code' => $prereqCode,
            'prerequisite_course_name' => $prereqName,
        ]);

        $actorLabel = $user->role === 'admin' ? 'Admin Prodi' : 'Kaprodi';
        ActivityLog::create([
            'user_id' => $user->id,
            'portal' => $user->role === 'admin' ? 'admin' : 'kaprodi',
            'title' => 'Input Mata Kuliah Baru',
            'detail' => "{$actorLabel} menambahkan mata kuliah {$course->code} - {$course->name} (Paket Semester {$course->semester}, Kelas {$course->kelas}, Kuota {$course->quota}, {$course->schedule} di {$course->room}).",
            'badge_type' => 'info',
        ]);

        return response()->json([
            'success' => true,
            'message' => "Mata kuliah {$course->name} berhasil ditambahkan dan disimpan ke database SIAKAD.",
            'course' => $course
        ]);
    }

    // BPMN To-Be: Kaprodi Mengevaluasi Pengajuan Kuota Penuh (Gateway: Kuota Kelas Ditambah?)
    public function evaluateQuota(Request $request, QuotaRequest $quotaRequest)
    {
        $request->validate([
            'action' => 'required|in:tambah_kuota,buka_paralel,arahkan_mk_lain,tolak',
            'add_quota' => 'nullable|integer|min:1|max:200',
            'note' => 'nullable|string',
            'lecturer_willing' => 'nullable|boolean',
            'parallel_class' => 'nullable|string|max:20',
            'parallel_day' => 'nullable|string|max:20',
            'parallel_time_start' => 'nullable|date_format:H:i',
            'parallel_time_end' => 'nullable|date_format:H:i',
            'parallel_room' => 'nullable|string|max:255',
            'parallel_lecturer_id' => 'nullable|exists:lecturers,id',
            'parallel_lecturer' => 'nullable|string|max:255',
            'parallel_schedule' => 'nullable|string|max:255',
        ], [
            'add_quota.integer' => 'Jumlah penambahan kuota harus berupa angka bulat.',
            'add_quota.min' => 'Jumlah penambahan kuota minimal 1 kursi.',
            'add_quota.max' => 'Jumlah penambahan kuota maksimal 200 kursi.',
        ]);

        $kaprodi = Auth::user();
        $course = $quotaRequest->course;
        $action = $request->action;
        $note = $request->note ?? '';
        $summaryMessage = '';

        $pendingCount = QuotaRequest::where('course_id', $course->id)
            ->where('kaprodi_decision', 'pending')
            ->count();
        $effectiveWaitingCount = max($pendingCount, (int) $quotaRequest->system_peminat_count);
        $alternativeCourses = $this->findAlternativeOpenCourses($course);
        $alternativePayload = $alternativeCourses->map(fn (Course $alt) => [
            'id' => $alt->id,
            'code' => $alt->code,
            'name' => $alt->name,
            'kelas' => $alt->kelas,
            'semester' => $alt->semester,
            'remaining_seats' => max(0, $alt->quota - $alt->enrolled),
            'schedule' => $alt->schedule,
            'room' => $alt->room,
        ])->values();

        $parallelConfig = null;
        if ($action === 'buka_paralel') {
            if ($effectiveWaitingCount < self::EXTREME_WAITING_LIST_THRESHOLD) {
                return response()->json([
                    'success' => false,
                    'error_type' => 'waiting_list_not_extreme',
                    'waiting_count' => $effectiveWaitingCount,
                    'threshold' => self::EXTREME_WAITING_LIST_THRESHOLD,
                    'alternative_courses' => $alternativePayload,
                    'message' => "Kelas paralel baru belum dapat dibuka karena jumlah waiting list ({$effectiveWaitingCount} mahasiswa) belum ekstrem (minimal " . self::EXTREME_WAITING_LIST_THRESHOLD . " mahasiswa). Arahkan mahasiswa untuk mengambil mata kuliah lain yang masih tersedia.",
                ], 422);
            }

            if (!$request->boolean('lecturer_willing')) {
                return response()->json([
                    'success' => false,
                    'error_type' => 'no_willing_lecturer',
                    'alternative_courses' => $alternativePayload,
                    'message' => 'Pembukaan kelas paralel baru dibatalkan karena belum ada dosen yang menyatakan bersedia mengampu kelas tambahan. Konfirmasikan kesediaan dosen atau arahkan mahasiswa mengambil mata kuliah lain.',
                ], 422);
            }

            $parallelDay = trim((string) ($request->input('parallel_day') ?: 'Jumat'));
            $parallelStart = trim((string) ($request->input('parallel_time_start') ?: '13:00'));
            $parallelEnd = trim((string) ($request->input('parallel_time_end') ?: '15:30'));

            if ($parallelEnd <= $parallelStart) {
                return response()->json([
                    'success' => false,
                    'message' => 'Jam selesai kelas paralel harus lebih akhir daripada jam mulai.',
                ], 422);
            }

            $parallelLecturerModel = $this->resolveLecturer(
                $request->input('parallel_lecturer_id') ? (int) $request->input('parallel_lecturer_id') : $course->lecturer_id,
                $request->parallel_lecturer ?? $course->lecturer ?? 'Dr. Budi Dwi Satoto ST., M.Kom.'
            );
            $newRoom = trim((string) ($request->parallel_room ?: 'R. Gedung F-301'));

            $conflict = $this->detectScheduleConflicts(
                $parallelDay,
                $parallelStart,
                $parallelEnd,
                $newRoom,
                $parallelLecturerModel
            );

            if ($conflict['has_conflict']) {
                ActivityLog::create([
                    'user_id' => $kaprodi->id,
                    'portal' => 'kaprodi',
                    'title' => 'Notifikasi Bentrok Jadwal Kelas Baru',
                    'detail' => "Rencana kelas paralel {$course->code} - {$course->name} ({$parallelDay} {$parallelStart}-{$parallelEnd} WIB): {$conflict['message']}",
                    'badge_type' => 'danger',
                ]);

                return response()->json([
                    'success' => false,
                    'error_type' => $conflict['error_type'],
                    'room_conflict' => $conflict['room_conflict'],
                    'lecturer_conflict' => $conflict['lecturer_conflict'],
                    'available_rooms' => $conflict['available_rooms'],
                    'available_lecturers' => $conflict['available_lecturers'],
                    'notification' => [
                        'title' => 'Notifikasi Bentrok Jadwal Kelas Baru',
                        'type' => $conflict['error_type'],
                        'message' => $conflict['message'],
                    ],
                    'message' => $conflict['message'],
                ], 422);
            }

            $parallelSchedule = $request->parallel_schedule
                ?: "{$parallelDay}, " . str_replace(':', '.', $parallelStart) . ' - ' . str_replace(':', '.', $parallelEnd) . ' WIB';

            $parallelConfig = [
                'class' => $request->parallel_class ?: 'IF 7C',
                'quota' => (int) ($request->add_quota ?? 40),
                'lecturer_model' => $parallelLecturerModel,
                'room' => $newRoom,
                'day' => $parallelDay,
                'time_start' => $parallelStart,
                'time_end' => $parallelEnd,
                'schedule' => $parallelSchedule,
            ];
        }

        DB::transaction(function () use ($quotaRequest, $course, $action, $note, $request, $kaprodi, &$summaryMessage, $parallelConfig, $alternativeCourses, $effectiveWaitingCount) {
            if ($action === 'tambah_kuota') {
                $addQuota = (int) ($request->add_quota ?? 15);
                $oldQuota = $course->quota;
                $course->quota += $addQuota;
                $course->save();

                $waitingQueue = QuotaRequest::where('course_id', $course->id)
                    ->where('kaprodi_decision', 'pending')
                    ->with('user')
                    ->orderBy('created_at')
                    ->orderBy('id')
                    ->get();

                $autoEnrolledNames = [];
                $queueRank = 0;

                foreach ($waitingQueue as $waitReq) {
                    $course->refresh();
                    if ($course->enrolled >= $course->quota) {
                        break;
                    }

                    $waitStudent = $waitReq->user;
                    if (!$waitStudent) {
                        continue;
                    }

                    $studentKrs = StudentKrs::firstOrCreate(
                        ['user_id' => $waitStudent->id],
                        ['status' => 'draft', 'advisor_id' => $waitStudent->advisor_id, 'path' => 'reguler']
                    );
                    $studentKrs->load('courses');

                    if ($studentKrs->courses->contains('id', $course->id)) {
                        $waitReq->update([
                            'kaprodi_decision' => 'approved_quota',
                            'action_type' => 'tambah_kuota',
                            'kaprodi_response_note' => "Kaprodi menyetujui penambahan kuota (+{$addQuota} kursi). Anda sudah terdaftar pada kelas {$course->name} ({$course->kelas}).",
                            'resolved_at' => now(),
                        ]);
                        continue;
                    }

                    $skipReason = $this->autoEnrollIneligibilityReason($waitStudent, $studentKrs, $course);
                    if ($skipReason !== null) {
                        $waitReq->update([
                            'kaprodi_decision' => 'rejected',
                            'action_type' => 'tambah_kuota',
                            'kaprodi_response_note' => "Kuota kelas bertambah (+{$addQuota} kursi), namun pendaftaran otomatis dilewati: {$skipReason}",
                            'resolved_at' => now(),
                        ]);
                        continue;
                    }

                    $queueRank++;
                    KrsItem::create([
                        'student_krs_id' => $studentKrs->id,
                        'course_id' => $course->id,
                        'status' => 'enrolled',
                    ]);
                    $course->increment('enrolled');

                    $waitReq->update([
                        'kaprodi_decision' => 'approved_quota',
                        'action_type' => 'tambah_kuota',
                        'kaprodi_response_note' => trim("Kaprodi menyetujui penambahan kuota (+{$addQuota} kursi, {$oldQuota} -> {$course->quota}). Anda masuk prioritas antrean #{$queueRank} dan otomatis terdaftar ke dalam kelas {$course->name} ({$course->kelas}). {$note}"),
                        'resolved_at' => now(),
                    ]);

                    ActivityLog::create([
                        'user_id' => $waitStudent->id,
                        'portal' => 'student',
                        'title' => 'Otomatis Masuk Kelas (Waiting List)',
                        'detail' => "Anda masuk prioritas antrean #{$queueRank} dan otomatis terdaftar ke kelas {$course->code} - {$course->name} ({$course->kelas}) setelah kuota ditambah +{$addQuota} kursi.",
                        'badge_type' => 'success',
                    ]);

                    $autoEnrolledNames[] = "{$waitStudent->name} ({$waitStudent->identifier})";
                }

                $remainingPending = QuotaRequest::where('course_id', $course->id)
                    ->where('kaprodi_decision', 'pending')
                    ->get();
                if ($remainingPending->isNotEmpty()) {
                    QuotaRequest::where('course_id', $course->id)
                        ->where('kaprodi_decision', 'pending')
                        ->update(['system_peminat_count' => $remainingPending->count()]);
                }

                $autoEnrolledCount = count($autoEnrolledNames);
                $remainingCount = $remainingPending->count();
                $autoInfo = $autoEnrolledCount > 0
                    ? " Sebanyak {$autoEnrolledCount} mahasiswa waiting list prioritas awal otomatis masuk ke kelas (" . implode(', ', $autoEnrolledNames) . ")."
                    : '';
                $remainingInfo = $remainingCount > 0
                    ? " {$remainingCount} mahasiswa lainnya masih menunggu di antrean waiting list."
                    : '';

                $summaryMessage = "Keputusan Kaprodi berhasil dieksekusi untuk {$course->name}: kuota bertambah dari {$oldQuota} menjadi {$course->quota} kursi.{$autoInfo}{$remainingInfo}";

                // Sistem SIAKAD kirim broadcast pengumuman resmi ke seluruh mahasiswa
                BroadcastMessage::query()->update(['is_active' => false]);
                BroadcastMessage::create([
                    'sender_id' => $kaprodi->id,
                    'sender_name' => $kaprodi->name,
                    'sender_role' => 'kaprodi',
                    'type' => 'kuota_dibuka',
                    'message' => "Pengumuman Kaprodi: Kuota mata kuliah {$course->name} ({$course->code}) telah ditambah +{$addQuota} kursi (Total Kuota: {$course->quota}).{$autoInfo}{$remainingInfo}",
                    'is_active' => true,
                ]);

                ActivityLog::create([
                    'user_id' => $kaprodi->id,
                    'portal' => 'kaprodi',
                    'title' => 'Penambahan Kuota Disetujui',
                    'detail' => "Kaprodi menambah kapasitas {$course->name} sebanyak +{$addQuota} kursi.{$autoInfo}{$remainingInfo}",
                    'badge_type' => 'success',
                ]);

            } elseif ($action === 'buka_paralel') {
                $newClass = $parallelConfig['class'];
                $newQuota = $parallelConfig['quota'];
                $parallelLecturerModel = $parallelConfig['lecturer_model'];
                $newLecturer = $parallelLecturerModel->name;
                $newRoom = $parallelConfig['room'];
                $newSchedule = $parallelConfig['schedule'];

                $parallelId = $this->generateParallelCourseId($course);
                Course::create([
                    'id' => $parallelId,
                    'code' => $course->code,
                    'name' => $course->name,
                    'sks' => $course->sks,
                    'kelas' => $newClass,
                    'semester' => $course->semester,
                    'day' => $parallelConfig['day'],
                    'time_start' => $parallelConfig['time_start'],
                    'time_end' => $parallelConfig['time_end'],
                    'schedule' => $newSchedule,
                    'room' => $newRoom,
                    'lecturer_id' => $parallelLecturerModel->id,
                    'lecturer' => $newLecturer,
                    'enrolled' => 0,
                    'quota' => $newQuota,
                    'is_mandatory' => $course->is_mandatory,
                    'prerequisite_course_code' => $course->prerequisite_course_code,
                    'prerequisite_course_name' => $course->prerequisite_course_name,
                ]);

                $decisionNote = trim("Waiting list ekstrem ({$effectiveWaitingCount} mahasiswa >= " . self::EXTREME_WAITING_LIST_THRESHOLD . ") dan dosen bersedia mengampu: Kaprodi membuka kelas paralel baru ({$newClass}) dengan kuota {$newQuota} kursi di {$newRoom} ({$newSchedule}). Pengampu: {$newLecturer}. {$note}");

                QuotaRequest::where('course_id', $course->id)
                    ->where('kaprodi_decision', 'pending')
                    ->update([
                        'kaprodi_decision' => 'approved_parallel',
                        'action_type' => 'buka_paralel',
                        'kaprodi_response_note' => $decisionNote,
                        'resolved_at' => now(),
                    ]);

                BroadcastMessage::query()->update(['is_active' => false]);
                BroadcastMessage::create([
                    'sender_id' => $kaprodi->id,
                    'sender_name' => $kaprodi->name,
                    'sender_role' => 'kaprodi',
                    'type' => 'kuota_dibuka',
                    'message' => "Pengumuman Kaprodi: Karena lonjakan waiting list ekstrem, Kelas Paralel Baru ({$newClass}) untuk mata kuliah {$course->name} resmi dibuka! Kuota: {$newQuota} kursi. Pengampu: {$newLecturer}. Jadwal: {$newSchedule} ({$newRoom}). Mahasiswa dipersilakan mengambil kelas di SIAKAD.",
                    'is_active' => true,
                ]);

                ActivityLog::create([
                    'user_id' => $kaprodi->id,
                    'portal' => 'kaprodi',
                    'title' => 'Pembukaan Kelas Paralel Baru',
                    'detail' => "Kaprodi membuka kelas paralel {$newClass} untuk {$course->name} ({$newQuota} kursi, pengampu {$newLecturer}, jadwal {$newSchedule} di {$newRoom}). Sistem memperbarui katalog kelas.",
                    'badge_type' => 'success',
                ]);

                $summaryMessage = "Kelas paralel {$newClass} untuk {$course->name} berhasil dibuka (Pengampu: {$newLecturer}, Jadwal: {$newSchedule} di {$newRoom}).";

            } else {
                // Waiting list tidak ekstrem / ditolak -> arahkan mahasiswa ke mata kuliah lain yang masih tersedia
                $altText = $alternativeCourses->isNotEmpty()
                    ? $alternativeCourses->map(fn (Course $alt) => "{$alt->code} - {$alt->name} ({$alt->kelas}, sisa " . max(0, $alt->quota - $alt->enrolled) . " kursi)")->implode('; ')
                    : 'mata kuliah pilihan lain pada semester yang masih memiliki sisa kuota di katalog KRS';

                $reasonPrefix = $effectiveWaitingCount < self::EXTREME_WAITING_LIST_THRESHOLD
                    ? "Jumlah waiting list masih {$effectiveWaitingCount} mahasiswa (belum ekstrem, batas buka kelas baru minimal " . self::EXTREME_WAITING_LIST_THRESHOLD . " mahasiswa)."
                    : 'Kapasitas kelas, ruangan, atau ketersediaan dosen belum memungkinkan penambahan kelas.';

                $redirectNote = trim("{$reasonPrefix} Mahasiswa diarahkan untuk mengambil mata kuliah lain yang masih tersedia: {$altText}. {$note}");

                $quotaRequest->update([
                    'kaprodi_decision' => 'rejected',
                    'action_type' => $action === 'arahkan_mk_lain' ? 'arahkan_mk_lain' : 'ditolak',
                    'kaprodi_response_note' => $redirectNote,
                    'resolved_at' => now(),
                ]);

                if ($quotaRequest->user_id) {
                    ActivityLog::create([
                        'user_id' => $quotaRequest->user_id,
                        'portal' => 'student',
                        'title' => 'Arahan Pengambilan Mata Kuliah Lain',
                        'detail' => "Pengajuan {$course->code} - {$course->name}: {$redirectNote}",
                        'badge_type' => 'warning',
                    ]);
                }

                ActivityLog::create([
                    'user_id' => $kaprodi->id,
                    'portal' => 'kaprodi',
                    'title' => 'Evaluasi Kuota: Diarahkan ke MK Lain',
                    'detail' => "Pengajuan {$course->name} ({$quotaRequest->request_number}) diarahkan ke mata kuliah alternatif ({$altText}).",
                    'badge_type' => 'warning',
                ]);

                $summaryMessage = "Pengajuan berhasil ditindaklanjuti: mahasiswa diarahkan mengambil mata kuliah alternatif ({$altText}).";
            }
        });

        return response()->json([
            'success' => true,
            'message' => $summaryMessage ?: 'Evaluasi pengajuan kuota berhasil diproses dan disimpan ke Sistem SIAKAD.',
            'alternative_courses' => $alternativePayload,
            'course' => $course->fresh()
        ]);
    }

    /**
     * Check whether a waiting-list student can be safely auto-enrolled into the course.
     */
    private function autoEnrollIneligibilityReason(User $student, StudentKrs $krs, Course $course): ?string
    {
        if ($krs->status === 'approved') {
            return 'KRS sudah disahkan (ACC) dan terkunci.';
        }

        if (MbkmApplication::where('user_id', $student->id)->whereIn('status', ['pending', 'advisor_approved', 'approved'])->exists()) {
            return 'Mahasiswa telah mengajukan jalur MBKM.';
        }

        if ($krs->courses->contains('code', $course->code)) {
            return 'Anda sudah mengambil kelas paralel lain untuk mata kuliah ini.';
        }

        $currentSks = $krs->courses->sum('sks');
        if (($currentSks + $course->sks) > $student->max_sks) {
            return "Batas maksimum SKS ({$student->max_sks} SKS) akan terlampaui.";
        }

        $cStart = strtotime((string) $course->time_start);
        $cEnd = strtotime((string) $course->time_end);
        foreach ($krs->courses as $ec) {
            if ($ec->day === $course->day) {
                $ecStart = strtotime((string) $ec->time_start);
                $ecEnd = strtotime((string) $ec->time_end);
                if (($cStart < $ecEnd) && ($cEnd > $ecStart)) {
                    return "Jadwal bentrok dengan {$ec->name} ({$ec->schedule}).";
                }
            }
        }

        return null;
    }

    // BPMN: Kaprodi Memvalidasi Konversi Mata Kuliah MBKM & Menginput ke KRS
    public function validateMbkm(Request $request, MbkmApplication $mbkm)
    {
        $request->validate([
            'action' => 'required|in:setuju,tolak',
            'rejection_note' => 'nullable|string',
        ]);

        $kaprodi = Auth::user();
        $student = $mbkm->user;

        if ($request->action === 'setuju') {
            if ($mbkm->status === 'pending') {
                return response()->json([
                    'success' => false,
                    'message' => 'Konversi mata kuliah MBKM ini harus disetujui terlebih dahulu oleh Dosen Wali sebelum divalidasi oleh Kaprodi.'
                ], 422);
            }

            DB::transaction(function () use ($mbkm, $student, $kaprodi) {
                $defaultConversions = MbkmApplication::defaultConversions();
                $conversions = (is_array($mbkm->converted_courses) && count($mbkm->converted_courses) > 0)
                    ? $mbkm->converted_courses
                    : $defaultConversions;

                $mbkm->update([
                    'status' => 'approved',
                    'approved_by' => $kaprodi->id,
                    'approved_at' => now(),
                    'converted_courses' => $conversions,
                ]);

                // Buat/ambil student KRS dan Auto-Sync mata kuliah konversi
                $krs = StudentKrs::firstOrCreate(
                    ['user_id' => $student->id],
                    ['advisor_id' => $student->advisor_id, 'path' => 'mbkm', 'status' => 'draft']
                );
                $krs->update(['path' => 'mbkm']);

                // Tambahkan atau pastikan course konversi ada di table courses
                foreach ($conversions as $conv) {
                    $c = Course::firstOrCreate(
                        ['id' => $conv['code']],
                        [
                            'code' => $conv['code'],
                            'name' => $conv['name'] . ' (Konversi MBKM)',
                            'sks' => $conv['sks'],
                            'kelas' => 'MBKM',
                            'semester' => 5,
                            'day' => 'Senin - Jumat',
                            'time_start' => '08:00',
                            'time_end' => '17:00',
                            'schedule' => 'Program Industri MSIB (' . $mbkm->mitra . ')',
                            'room' => 'Mitra Industri Eksternal',
                            'lecturer' => 'Mentor Industri & Kaprodi',
                            'enrolled' => 1,
                            'quota' => 50,
                            'is_mandatory' => true,
                        ]
                    );

                    KrsItem::firstOrCreate([
                        'student_krs_id' => $krs->id,
                        'course_id' => $c->id,
                    ], [
                        'status' => 'converted_mbkm',
                    ]);
                }

                BroadcastMessage::query()->update(['is_active' => false]);
                BroadcastMessage::create([
                    'sender_id' => $kaprodi->id,
                    'sender_name' => $kaprodi->name,
                    'sender_role' => 'kaprodi',
                    'type' => 'mbkm_approved',
                    'message' => "Notifikasi Auto-Sync MBKM ({$student->name}): Kaprodi telah memvalidasi konversi MK MBKM Anda dan sistem otomatis melakukan sinkronisasi ke KRS SIAKAD.",
                    'is_active' => true,
                ]);

                ActivityLog::create([
                    'user_id' => $kaprodi->id,
                    'portal' => 'kaprodi',
                    'title' => 'Konversi Mata Kuliah MBKM Disetujui & Auto-Sync',
                    'detail' => "Kaprodi memvalidasi konversi program {$mbkm->program_name} ({$mbkm->mitra}) untuk mahasiswa {$student->name} ({$student->identifier}). Sistem Auto-Sync ke KRS.",
                    'badge_type' => 'success',
                ]);
            });

            return response()->json([
                'success' => true,
                'message' => "Pengajuan MBKM {$student->name} berhasil divalidasi Kaprodi. Paket konversi mata kuliah telah otomatis Auto-Sync ke KRS mahasiswa.",
                'mbkm' => $mbkm->fresh()
            ]);
        } else {
            // Tolak MBKM -> Mahasiswa Memperbaiki Pengajuan MBKM
            $note = $request->rejection_note ?? 'Surat LoA atau portofolio penempatan industri belum memenuhi kriteria konversi 20 SKS Prodi S1 Teknik Informatika.';

            $mbkm->update([
                'status' => 'rejected',
                'rejection_note' => $note,
            ]);

            ActivityLog::create([
                'user_id' => $kaprodi->id,
                'portal' => 'kaprodi',
                'title' => 'Pengajuan MBKM Perlu Perbaikan',
                'detail' => "Kaprodi meminta perbaikan berkas MBKM {$student->name}: {$note}",
                'badge_type' => 'warning',
            ]);

            return response()->json([
                'success' => true,
                'message' => "Pengajuan MBKM dikembalikan ke mahasiswa untuk perbaikan berkas.",
                'mbkm' => $mbkm->fresh()
            ]);
        }
    }

    private function detectScheduleConflicts(string $day, string $timeStart, string $timeEnd, string $room, Lecturer $lecturer): array
    {
        $dayCourses = Course::where('day', $day)->get();
        $overlapCheck = fn (Course $c) => $c->time_start < $timeEnd && $c->time_end > $timeStart;
        $overlappingCourses = $dayCourses->filter($overlapCheck);

        $clashingRoomCourse = $overlappingCourses->firstWhere('room', $room);
        $clashingLecturerCourse = $overlappingCourses->first(function (Course $c) use ($lecturer) {
            return $c->lecturer_id === $lecturer->id
                || strcasecmp(trim((string) $c->lecturer), trim($lecturer->name)) === 0;
        });

        if (!$clashingRoomCourse && !$clashingLecturerCourse) {
            return [
                'has_conflict' => false,
                'room_conflict' => false,
                'lecturer_conflict' => false,
                'error_type' => null,
                'available_rooms' => [],
                'available_lecturers' => [],
                'message' => '',
            ];
        }

        $allRooms = Room::pluck('name')
            ->merge(Course::pluck('room'))
            ->unique()
            ->sort()
            ->values();
        $busyRooms = $overlappingCourses->pluck('room')->unique();
        $availableRooms = $allRooms->diff($busyRooms)->values();

        $busyLecturerIds = $overlappingCourses->pluck('lecturer_id')->filter()->unique();
        $busyLecturerNames = $overlappingCourses->pluck('lecturer')->filter()->map(fn ($n) => strtolower(trim((string) $n)))->unique();
        $availableLecturers = Lecturer::orderBy('name')->get()
            ->reject(function (Lecturer $lec) use ($busyLecturerIds, $busyLecturerNames) {
                return $busyLecturerIds->contains($lec->id)
                    || $busyLecturerNames->contains(strtolower(trim($lec->name)));
            })
            ->map(fn (Lecturer $lec) => ['id' => $lec->id, 'name' => $lec->name])
            ->values();

        $parts = [];
        if ($clashingRoomCourse) {
            $roomSuggestion = $availableRooms->isNotEmpty()
                ? 'Ruangan tersedia di slot ini: ' . $availableRooms->implode(', ') . '.'
                : 'Semua ruangan terpakai pada hari & jam tersebut.';
            $parts[] = "Bentrok ruangan! {$room} sudah dipakai oleh {$clashingRoomCourse->code} - {$clashingRoomCourse->name} (Kelas {$clashingRoomCourse->kelas}, {$clashingRoomCourse->schedule}). {$roomSuggestion}";
        }

        if ($clashingLecturerCourse) {
            $lecturerSuggestion = $availableLecturers->isNotEmpty()
                ? 'Dosen yang tersedia di slot ini: ' . $availableLecturers->pluck('name')->implode(', ') . '.'
                : 'Semua dosen terdaftar memiliki jadwal bentrok pada hari & jam tersebut.';
            $parts[] = "Bentrok dosen! {$lecturer->name} sedang mengajar {$clashingLecturerCourse->code} - {$clashingLecturerCourse->name} (Kelas {$clashingLecturerCourse->kelas}, {$clashingLecturerCourse->schedule} di {$clashingLecturerCourse->room}). {$lecturerSuggestion}";
        }

        $errorType = match (true) {
            $clashingRoomCourse && $clashingLecturerCourse => 'schedule_conflict',
            (bool) $clashingRoomCourse => 'room_conflict',
            default => 'lecturer_conflict',
        };

        return [
            'has_conflict' => true,
            'room_conflict' => (bool) $clashingRoomCourse,
            'lecturer_conflict' => (bool) $clashingLecturerCourse,
            'error_type' => $errorType,
            'available_rooms' => $availableRooms,
            'available_lecturers' => $availableLecturers,
            'message' => implode(' ', $parts),
        ];
    }

    private function findAlternativeOpenCourses(Course $excludedCourse, int $limit = 3)
    {
        return Course::where('id', '!=', $excludedCourse->id)
            ->whereRaw('enrolled < quota')
            ->orderByRaw('CASE WHEN semester = ? THEN 0 ELSE 1 END', [$excludedCourse->semester])
            ->orderBy('semester')
            ->orderBy('code')
            ->take($limit)
            ->get();
    }

    private function generateParallelCourseId(Course $course): string
    {
        foreach (['C', 'D', 'E', 'F', 'G'] as $suffix) {
            $candidate = "{$course->id}-{$suffix}";
            if (!Course::where('id', $candidate)->exists()) {
                return $candidate;
            }
        }

        return "{$course->id}-" . strtoupper(substr(uniqid(), -3));
    }

    private function resolveLecturer(?int $lecturerId, ?string $lecturerName): Lecturer
    {
        if ($lecturerId) {
            return Lecturer::findOrFail($lecturerId);
        }

        $cleanName = trim((string) $lecturerName);

        return Lecturer::where('name', $cleanName)->first()
            ?? Lecturer::firstOrCreate(
                ['name' => $cleanName],
                [
                    'field' => 'Teknik Informatika',
                    'load' => '3 SKS',
                    'status' => 'Siap Mengampu',
                ]
            );
    }
}
