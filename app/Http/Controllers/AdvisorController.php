<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\User;
use App\Models\StudentKrs;
use App\Models\AdvisingSchedule;
use App\Models\AdvisingProgress;
use App\Models\MbkmApplication;
use App\Models\BroadcastMessage;
use App\Models\ActivityLog;
use App\Models\Course;
use App\Models\SystemSetting;

class AdvisorController extends Controller
{
    public function antreanValidasi(Request $request)
    {
        return $this->renderPage('queue', 'Antrean Validasi KRS (ACC) | Portal Dosen Wali — SIAKAD UTM', $request);
    }

    public function pemeriksaanForm(Request $request)
    {
        return $this->renderPage('bimbingan', 'Pemeriksaan Form Bimbingan | Portal Dosen Wali — SIAKAD UTM', $request);
    }

    public function jadwalPerwalian(Request $request)
    {
        return $this->renderPage('schedule', 'Jadwal Perwalian SIAKAD | Portal Dosen Wali — SIAKAD UTM', $request);
    }

    public function persetujuanMbkm(Request $request)
    {
        return $this->renderPage('mbkm', 'Persetujuan Konversi MBKM | Portal Dosen Wali — SIAKAD UTM', $request);
    }

    public function monitoringKuota(Request $request)
    {
        return $this->renderPage('monitoring', 'Monitoring Kapasitas Kelas | Portal Dosen Wali — SIAKAD UTM', $request);
    }

    private function renderPage(string $activePage, string $pageTitle, Request $request)
    {
        $user = Auth::user();
        $broadcast = BroadcastMessage::where('is_active', true)->latest()->first();
        $isKrsOpen = SystemSetting::isKrsOpen();

        $advisees = User::where('role', 'mahasiswa')
            ->where('advisor_id', $user->id)
            ->with(['krs.courses', 'advisingProgress.advisingSchedule', 'mbkmApplication'])
            ->get();

        if ($advisees->isEmpty()) {
            $advisees = User::where('role', 'mahasiswa')
                ->with(['krs.courses', 'advisingProgress.advisingSchedule', 'mbkmApplication'])
                ->get();
        }

        $mbkmApplications = MbkmApplication::with('user')->latest()->get();

        $stats = [
            'total' => $advisees->count(),
            'pending' => $advisees->filter(fn ($m) => optional($m->krs)->status !== 'approved')->count(),
            'approved' => $advisees->filter(fn ($m) => optional($m->krs)->status === 'approved')->count(),
            'revision' => $advisees->filter(fn ($m) => optional($m->krs)->status === 'revision')->count(),
            'bimbingan_verified' => $advisees->filter(fn ($m) => optional($m->advisingProgress)->document_status === 'verified_archived')->count(),
            'pending_mbkm' => $mbkmApplications->whereIn('status', ['pending', 'advisor_approved'])->count(),
        ];

        $submittedProgressLoader = function ($query) {
            $query->where('document_status', '!=', 'draft')
                ->whereNotNull('study_plan_notes')
                ->with('user')
                ->orderByDesc('updated_at');
        };

        $activeSchedules = AdvisingSchedule::where('advisor_id', $user->id)
            ->where('is_active', true)
            ->with(['advisingProgresses' => $submittedProgressLoader])
            ->orderBy('id')
            ->get();
        $archivedSchedules = AdvisingSchedule::where('advisor_id', $user->id)
            ->where('is_active', false)
            ->with(['advisingProgresses' => $submittedProgressLoader])
            ->latest()
            ->get();
        $schedule = $activeSchedules->last();
        $allSchedules = AdvisingSchedule::where('advisor_id', $user->id)->latest()->get();
        $courses = Course::orderBy('code')->get();

        $selectedStatus = $request->query('status', 'all');
        if (!in_array($selectedStatus, ['all', 'pending', 'approved', 'revision'], true)) {
            $selectedStatus = 'all';
        }

        return view('dashboard.advisor', compact(
            'user', 'advisees', 'mbkmApplications', 'stats', 'schedule',
            'activeSchedules', 'archivedSchedules', 'allSchedules', 'courses', 'broadcast', 'isKrsOpen',
            'activePage', 'pageTitle', 'selectedStatus'
        ));
    }

    // BPMN: Dosen Wali Menentukan Jadwal & Metode Perwalian -> Menginput ke SIAKAD
    public function saveSchedule(Request $request)
    {
        $usesTimeInputs = $request->filled('time_start') || $request->filled('time_end');

        $rules = [
            'title' => 'required|string|max:255',
            'schedule_date' => 'required|string|max:255',
            'method' => 'required|in:offline,online,both',
            'location_offline' => 'required_if:method,offline,both|nullable|string|max:255',
            'link_online' => 'required_if:method,online,both|nullable|string|max:255',
            'notes' => 'nullable|string',
        ];

        if ($usesTimeInputs) {
            $rules['time_start'] = 'required|date_format:H:i';
            $rules['time_end'] = 'required|date_format:H:i|after:time_start';
        } else {
            $rules['time_range'] = 'required|string|max:100';
        }

        $validated = $request->validate($rules, [
            'location_offline.required_if' => 'Lokasi tatap muka wajib diisi untuk metode Offline atau Hybrid.',
            'link_online.required_if' => 'Tautan Google Meet wajib diisi untuk metode Online atau Hybrid.',
            'time_start.date_format' => 'Format jam mulai harus HH:MM.',
            'time_end.date_format' => 'Format jam selesai harus HH:MM.',
            'time_end.after' => 'Jam selesai harus lebih akhir daripada jam mulai.',
        ]);

        if (preg_match('/^\d{4}-\d{2}-\d{2}$/', $validated['schedule_date'])) {
            $request->validate(['schedule_date' => 'date_format:Y-m-d']);
        }

        $timeRange = $usesTimeInputs
            ? str_replace(':', '.', $validated['time_start']) . ' - ' . str_replace(':', '.', $validated['time_end']) . ' WIB'
            : $validated['time_range'];

        $advisor = Auth::user();

        $locationOffline = in_array($validated['method'], ['offline', 'both'], true)
            ? trim((string) $validated['location_offline'])
            : null;
        $linkOnline = in_array($validated['method'], ['online', 'both'], true)
            ? trim((string) $validated['link_online'])
            : null;

        $schedule = AdvisingSchedule::create([
            'advisor_id' => $advisor->id,
            'title' => $validated['title'],
            'schedule_date' => $validated['schedule_date'],
            'time_range' => $timeRange,
            'method' => $validated['method'],
            'location_offline' => $locationOffline,
            'link_online' => $linkOnline,
            'notes' => $validated['notes'] ?? null,
            'is_active' => true,
        ]);

        $this->syncScheduleBroadcast($advisor);

        ActivityLog::create([
            'user_id' => $advisor->id,
            'portal' => 'advisor',
            'title' => 'Input Jadwal Perwalian SIAKAD',
            'detail' => "Dosen Wali menginput jadwal perwalian ({$schedule->formattedDate()}). Sistem menyimpan data dan menyiarkan notifikasi resmi ke seluruh mahasiswa bimbingan.",
            'badge_type' => 'info',
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Jadwal dan metode perwalian berhasil disimpan ke SIAKAD dan telah disiarkan ke mahasiswa bimbingan.',
            'schedule' => $schedule
        ]);
    }

    /**
     * Archive an individual advising schedule so it is no longer broadcasted to students.
     */
    public function deactivateSchedule(AdvisingSchedule $schedule)
    {
        $advisor = Auth::user();
        if ($schedule->advisor_id !== $advisor->id) {
            abort(403, 'Anda tidak berhak mengubah jadwal perwalian milik dosen lain.');
        }

        $schedule->update(['is_active' => false]);
        $this->syncScheduleBroadcast($advisor);

        return response()->json([
            'success' => true,
            'message' => "Jadwal perwalian ({$schedule->formattedDate()}) berhasil diarsipkan.",
        ]);
    }

    /**
     * Refresh the active broadcast announcement to reflect all currently active advising schedules.
     */
    private function syncScheduleBroadcast(User $advisor): void
    {
        $activeSchedules = AdvisingSchedule::where('advisor_id', $advisor->id)
            ->where('is_active', true)
            ->orderBy('id')
            ->get();

        BroadcastMessage::query()->update(['is_active' => false]);

        if ($activeSchedules->isEmpty()) {
            return;
        }

        $summary = $activeSchedules
            ->map(fn (AdvisingSchedule $s) => "{$s->formattedDate()} ({$s->time_range}) [" . $s->methodLabel() . "]")
            ->implode('; ');

        BroadcastMessage::create([
            'sender_id' => $advisor->id,
            'sender_name' => $advisor->name,
            'sender_role' => 'dosen_wali',
            'type' => 'jadwal_perwalian',
            'message' => "Pengumuman Dosen Wali ({$advisor->name}): Jadwal perwalian akademik KRS telah disiarkan ({$activeSchedules->count()} jadwal aktif): {$summary}. Mahasiswa dipersilakan melengkapi form progress bimbingan sesuai metode yang tersedia dan menyiapkan draf KRS.",
            'is_active' => true,
        ]);
    }

    // BPMN: Dosen Wali Memeriksa Form (Hard File & Digital) -> Gateway "Dokumen Lengkap?"
    public function verifyBimbinganDocument(Request $request, User $student)
    {
        $request->validate([
            'status' => 'required|in:complete,incomplete',
            'feedback' => 'nullable|string',
        ]);

        $advisor = Auth::user();
        $progress = AdvisingProgress::firstOrCreate(
            ['user_id' => $student->id],
            ['advisor_id' => $advisor->id, 'current_ipk' => $student->ipk]
        );

        if ($request->status === 'complete') {
            $feedback = $request->feedback ?? 'Dokumen progress bimbingan lengkap dan telah diverifikasi. Hard file disimpan sebagai arsip dosen wali.';

            $progress->update([
                'document_status' => 'verified_archived',
                'advisor_feedback' => $feedback,
                'verified_at' => now(),
                'archived_at' => now(),
            ]);

            ActivityLog::create([
                'user_id' => $advisor->id,
                'portal' => 'advisor',
                'title' => 'Form Bimbingan Lengkap (Diarsipkan)',
                'detail' => "Dosen Wali memvalidasi form bimbingan {$student->name} ({$student->identifier}) dan menyimpannya sebagai arsip resmi.",
                'badge_type' => 'success',
            ]);

            return response()->json([
                'success' => true,
                'message' => "Form bimbingan mahasiswa {$student->name} dinyatakan LENGKAP dan berhasil diarsipkan.",
                'progress' => $progress
            ]);
        } else {
            $feedback = $request->feedback ?? 'Dokumen bimbingan belum lengkap. Mohon melengkapi isian evaluasi capaian SKS dan rencana topik tugas akhir.';

            $progress->update([
                'document_status' => 'incomplete',
                'advisor_feedback' => $feedback,
            ]);

            ActivityLog::create([
                'user_id' => $advisor->id,
                'portal' => 'advisor',
                'title' => 'Dokumen Bimbingan Belum Lengkap',
                'detail' => "Dosen Wali meminta kelengkapan dokumen bimbingan untuk {$student->name}: {$feedback}",
                'badge_type' => 'warning',
            ]);

            return response()->json([
                'success' => true,
                'message' => "Permintaan kelengkapan dokumen telah dikirim ke mahasiswa {$student->name}.",
                'progress' => $progress
            ]);
        }
    }

    public function getStudentKrs(User $student)
    {
        $krs = StudentKrs::where('user_id', $student->id)->with('courses')->first();
        $progress = AdvisingProgress::where('user_id', $student->id)->with('advisingSchedule')->first();
        $mbkm = MbkmApplication::where('user_id', $student->id)->first();

        return response()->json([
            'success' => true,
            'student' => [
                'id' => $student->id,
                'name' => $student->name,
                'nim' => $student->identifier,
                'kelas' => $student->kelas,
                'semester' => $student->semester,
                'ips' => $student->ips,
                'ipk' => $student->ipk,
                'max_sks' => $student->max_sks,
                'ukt_status' => $student->ukt_status ?? 'Lunas',
            ],
            'progress' => $progress ? [
                'document_status' => $progress->document_status,
                'study_plan_notes' => $progress->study_plan_notes,
                'obstacles_encountered' => $progress->obstacles_encountered,
                'method' => $progress->method,
                'schedule_label' => $progress->advisingSchedule
                    ? "{$progress->advisingSchedule->formattedDate()} ({$progress->advisingSchedule->time_range})"
                    : null,
                'advisor_feedback' => $progress->advisor_feedback,
                'is_hardfile_printed' => $progress->is_hardfile_printed,
                'archived_at' => $progress->archived_at ? $progress->archived_at->format('d M Y, H:i') . ' WIB' : null,
            ] : null,
            'mbkm' => $mbkm ? [
                'program_name' => $mbkm->program_name,
                'mitra' => $mbkm->mitra,
                'role_position' => $mbkm->role_position,
                'duration' => $mbkm->duration,
                'status' => $mbkm->status,
                'converted_courses' => $mbkm->converted_courses,
            ] : null,
            'krs' => $krs ? [
                'id' => $krs->id,
                'status' => $krs->status,
                'path' => $krs->path ?? 'reguler',
                'submitted_at' => $krs->submitted_at ? $krs->submitted_at->format('d M Y, H:i') . ' WIB' : null,
                'validated_at' => $krs->validated_at ? $krs->validated_at->format('d M Y, H:i') . ' WIB' : null,
                'advisor_note' => $krs->advisor_note,
                'total_sks' => $krs->courses->sum('sks'),
                'courses' => $krs->courses->map(fn($c) => [
                    'id' => $c->id,
                    'code' => $c->code,
                    'name' => $c->name,
                    'sks' => $c->sks,
                    'kelas' => $c->kelas,
                    'schedule' => $c->schedule,
                    'room' => $c->room,
                    'lecturer' => $c->lecturer,
                    'is_mandatory' => $c->is_mandatory,
                ]),
            ] : null,
        ]);
    }

    // BPMN: Dosen Wali Meninjau KRS Mahasiswa & Memberi Wejangan -> Menyetujui KRS (KRS di ACC -> End Event)
    public function approveKrs(Request $request, User $student)
    {
        $advisor = Auth::user();
        $krs = StudentKrs::firstOrCreate(
            ['user_id' => $student->id],
            ['advisor_id' => $advisor->id, 'status' => 'draft', 'path' => 'reguler']
        );
        if ($krs->status === 'approved') {
            return response()->json([
                'success' => false,
                'message' => 'KRS mahasiswa ini sudah disahkan (ACC) dan terkunci. Tidak dapat ditinjau atau diubah kembali.',
            ], 422);
        }
        $krs->load('courses');

        $note = $request->input('note', 'KRS telah ditinjau dan disetujui sesuai rencana studi. Pertahankan prestasi dan fokus pada capaian pembelajaran semester 5.');

        $krs->update([
            'status' => 'approved',
            'validated_at' => now(),
            'advisor_id' => $advisor->id,
            'advisor_note' => $note,
        ]);

        $totalSks = $krs->courses->sum('sks');

        ActivityLog::create([
            'user_id' => $advisor->id,
            'portal' => 'advisor',
            'title' => 'Pengesahan KRS (ACC Berhasil)',
            'detail' => "Dosen Wali menyetujui KRS {$student->name} ({$student->identifier}) sejumlah {$totalSks} SKS dengan arahan: \"{$note}\"",
            'badge_type' => 'success',
        ]);

        ActivityLog::create([
            'user_id' => $student->id,
            'portal' => 'student',
            'title' => 'KRS Telah Di-ACC Dosen Wali',
            'detail' => "KRS Anda resmi disahkan oleh Dr. RIKA YUNITARINI ST., MT. Lembar KRS resmi kini dapat dicetak.",
            'badge_type' => 'success',
        ]);

        BroadcastMessage::query()->update(['is_active' => false]);
        BroadcastMessage::create([
            'sender_id' => $advisor->id,
            'sender_name' => $advisor->name,
            'sender_role' => 'dosen_wali',
            'type' => 'status_krs',
            'message' => "Notifikasi Status KRS ({$student->name}): KRS Anda sejumlah {$totalSks} SKS telah resmi di-ACC oleh Dosen Wali ({$advisor->name}).",
            'is_active' => true,
        ]);

        return response()->json([
            'success' => true,
            'message' => "KRS Mahasiswa {$student->name} resmi disahkan (ACC). Lembar KRS berstempel digital siap dicetak.",
            'krs' => $krs
        ]);
    }

    // BPMN: Sub-process "Revisi KRS" (Dosen Wali meminta revisi catatan perbaikan)
    public function revisionKrs(Request $request, User $student)
    {
        $request->validate([
            'note' => 'required|string|min:5',
        ]);

        $advisor = Auth::user();
        $krs = StudentKrs::firstOrCreate(
            ['user_id' => $student->id],
            ['advisor_id' => $advisor->id, 'status' => 'draft', 'path' => 'reguler']
        );

        if ($krs->status === 'approved') {
            return response()->json([
                'success' => false,
                'message' => 'KRS mahasiswa ini sudah disahkan (ACC) dan terkunci. Tidak dapat diminta revisi kembali.',
            ], 422);
        }

        $krs->update([
            'status' => 'revision',
            'advisor_id' => $advisor->id,
            'advisor_note' => $request->note,
        ]);

        ActivityLog::create([
            'user_id' => $advisor->id,
            'portal' => 'advisor',
            'title' => 'Catatan Revisi KRS Dikirim',
            'detail' => "Meminta revisi KRS {$student->name} ({$student->identifier}): {$request->note}",
            'badge_type' => 'warning',
        ]);

        ActivityLog::create([
            'user_id' => $student->id,
            'portal' => 'student',
            'title' => 'Revisi KRS dari Dosen Wali',
            'detail' => "Dosen Wali memberikan arahan perbaikan: {$request->note}. Silakan sesuaikan pilihan mata kuliah Anda.",
            'badge_type' => 'warning',
        ]);

        BroadcastMessage::query()->update(['is_active' => false]);
        BroadcastMessage::create([
            'sender_id' => $advisor->id,
            'sender_name' => $advisor->name,
            'sender_role' => 'dosen_wali',
            'type' => 'status_krs',
            'message' => "Notifikasi Revisi KRS ({$student->name}): Dosen Wali meminta perbaikan KRS — {$request->note}.",
            'is_active' => true,
        ]);

        return response()->json([
            'success' => true,
            'message' => "Catatan revisi berhasil dikirim kepada {$student->name}.",
            'krs' => $krs
        ]);
    }

    // BPMN To-Be & UC-08: Dosen Wali Meninjau & Menyetujui Mata Kuliah Konversi Hasil MBKM
    public function validateMbkm(Request $request, MbkmApplication $mbkm)
    {
        $request->validate([
            'action' => 'required|in:setuju,tolak',
            'note' => 'nullable|string',
        ]);

        $advisor = Auth::user();
        $student = $mbkm->user;

        if ($request->action === 'setuju') {
            $note = $request->input('note', 'Rencana konversi mata kuliah MBKM disetujui oleh Dosen Wali dan diteruskan ke Kaprodi untuk validasi akhir.');

            $mbkm->update([
                'status' => 'advisor_approved',
                'advisor_approved_by' => $advisor->id,
                'advisor_approved_at' => now(),
                'advisor_note' => $note,
                'rejection_note' => null,
            ]);

            BroadcastMessage::query()->update(['is_active' => false]);
            BroadcastMessage::create([
                'sender_id' => $advisor->id,
                'sender_name' => $advisor->name,
                'sender_role' => 'dosen_wali',
                'type' => 'mbkm_status',
                'message' => "Notifikasi MBKM ({$student->name}): Dosen Wali menyetujui konversi MK MBKM Anda ({$mbkm->program_name}). Pengajuan diteruskan untuk validasi Kaprodi.",
                'is_active' => true,
            ]);

            return response()->json([
                'success' => true,
                'message' => "Konversi MK MBKM {$student->name} disetujui Dosen Wali dan diteruskan ke Kaprodi untuk Auto-Sync ke KRS.",
                'mbkm' => $mbkm->fresh()
            ]);
        }

        $note = $request->input('note') ?: 'Rencana konversi mata kuliah MBKM perlu disesuaikan kembali dengan capaian pembelajaran semester 5.';

        $mbkm->update([
            'status' => 'rejected',
            'rejection_note' => $note,
        ]);

        BroadcastMessage::query()->update(['is_active' => false]);
        BroadcastMessage::create([
            'sender_id' => $advisor->id,
            'sender_name' => $advisor->name,
            'sender_role' => 'dosen_wali',
            'type' => 'mbkm_status',
            'message' => "Notifikasi Perbaikan MBKM ({$student->name}): Dosen Wali meminta revisi konversi MK MBKM — {$note}.",
            'is_active' => true,
        ]);

        return response()->json([
            'success' => true,
            'message' => "Pengajuan konversi MBKM dikembalikan kepada {$student->name} untuk perbaikan.",
            'mbkm' => $mbkm->fresh()
        ]);
    }
}
