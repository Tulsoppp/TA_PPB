<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\Models\User;
use App\Models\Course;
use App\Models\StudentKrs;
use App\Models\QuotaRequest;
use App\Models\MbkmApplication;
use App\Models\AdvisingSchedule;
use App\Models\AdvisingProgress;
use App\Models\SystemSetting;
use App\Models\BroadcastMessage;
use Illuminate\Foundation\Testing\RefreshDatabase;

class SiakadKrsWorkflowTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();
        $this->artisan('migrate:fresh --seed');
    }

    public function test_login_page_renders_with_bpmn_actors(): void
    {
        $response = $this->get('/login');
        $response->assertStatus(200);
        $response->assertSee('SIAKAD KRS Terintegrasi');
        $response->assertSee('Universitas Trunojoyo Madura');
        $response->assertSee('BPMN_SIAKAD_FIX');
        $response->assertSee('Masuk ke Portal SIAKAD');
        $response->assertSee('Email Resmi UTM');
        $response->assertSee('Kata Sandi');
    }

    public function test_login_validation_invalid_credentials(): void
    {
        $response = $this->from('/login')->post('/login', [
            'email' => 'wrong.email@trunojoyo.ac.id',
            'password' => 'wrongpass',
        ]);
        $response->assertRedirect('/login');
        $response->assertSessionHasErrors('email');
    }

    public function test_every_actor_can_login_via_credentials(): void
    {
        $actors = [
            ['email' => '240411100157@student.trunojoyo.ac.id', 'password' => 'utm2026', 'role' => 'mahasiswa'],
            ['email' => 'rika.yunitarini@trunojoyo.ac.id', 'password' => 'dosen2026', 'role' => 'dosen_wali'],
            ['email' => 'kaprodi.informatika@trunojoyo.ac.id', 'password' => 'kaprodi2026', 'role' => 'kaprodi'],
            ['email' => 'admin.informatika@trunojoyo.ac.id', 'password' => 'admin2026', 'role' => 'admin'],
            // UC-01 SSO via NIM / NIP
            ['email' => '240411100157', 'password' => 'utm2026', 'role' => 'mahasiswa'],
            ['email' => '197905142005012002', 'password' => 'kaprodi2026', 'role' => 'kaprodi'],
        ];

        foreach ($actors as $actor) {
            $response = $this->post('/login', [
                'email' => $actor['email'],
                'password' => $actor['password'],
            ]);
            $response->assertRedirect('/dashboard');
            $this->assertAuthenticated();
            $this->assertEquals($actor['role'], auth()->user()->role);
            auth()->logout();
        }
    }

    public function test_mahasiswa_can_login_and_view_dashboard(): void
    {
        $student = User::where('email', '240411100157@student.trunojoyo.ac.id')->first();
        $this->assertNotNull($student);

        $response = $this->actingAs($student)->get('/dashboard');
        $response->assertStatus(200);
        $response->assertSee($student->name);
        $response->assertSee('240411100157');
        $response->assertSee('IF 7B');
        $response->assertSee('Jadwal Kuliah Mingguan');
    }

    public function test_dosen_wali_can_login_and_view_advisees(): void
    {
        $dosen = User::where('email', 'rika.yunitarini@trunojoyo.ac.id')->first();
        $this->assertNotNull($dosen);

        $response = $this->actingAs($dosen)->get('/dashboard');
        $response->assertStatus(200);
        $response->assertSee('Dosen Pembimbing Akademik');
        $response->assertSee('Muhammad Ali Murtadho');
        $response->assertSee('Antrean Pengesahan (ACC)');
    }

    public function test_kaprodi_can_login_and_view_dashboard(): void
    {
        $kaprodi = User::where('email', 'kaprodi.informatika@trunojoyo.ac.id')->first();
        $this->assertNotNull($kaprodi);

        $response = $this->actingAs($kaprodi)->get('/dashboard');
        $response->assertStatus(200);
        $response->assertSee('Koordinator Program Studi');
        $response->assertSee('Masa Pengisian KRS');
        $response->assertSee('Evaluasi Permintaan Kuota Penuh');
    }

    public function test_kaprodi_can_toggle_krs_and_store_course(): void
    {
        $kaprodi = User::where('email', 'kaprodi.informatika@trunojoyo.ac.id')->first();
        $student = User::where('email', '240411100157@student.trunojoyo.ac.id')->first();

        // 1. Mahasiswa tidak memiliki otoritas buka/tutup masa KRS (hanya Kaprodi)
        $studentToggleRes = $this->actingAs($student)->postJson('/kaprodi/toggle-krs');
        $studentToggleRes->assertStatus(403);

        // 2. Kaprodi menutup masa KRS -> otomatis meng-ACC KRS mahasiswa yang belum disahkan
        $kaprodiCloseRes = $this->actingAs($kaprodi)->postJson('/kaprodi/toggle-krs');
        $kaprodiCloseRes->assertStatus(200);
        $kaprodiCloseRes->assertJsonFragment(['success' => true, 'is_open' => false]);
        $this->assertEquals(0, StudentKrs::where('status', '!=', 'approved')->count());

        // Buka kembali masa KRS oleh Kaprodi
        $kaprodiOpenRes = $this->actingAs($kaprodi)->postJson('/kaprodi/toggle-krs');
        $kaprodiOpenRes->assertStatus(200);
        $this->assertTrue(SystemSetting::isKrsOpen());

        // 3. Kaprodi memiliki tampilan Kendali Masa KRS dan Status KRS Mahasiswa di portalnya
        $kpDashboard = $this->actingAs($kaprodi)->get('/dashboard');
        $kpDashboard->assertStatus(200);
        $kpDashboard->assertSee('Kendali Masa Pengisian KRS');
        $kpDashboard->assertSee('Status KRS Mahasiswa Saat Ini');
        $kpDashboard->assertSee('Jadwal &amp; Tambah Mata Kuliah', false);

        // 4. Kaprodi menambahkan mata kuliah / jadwal baru
        $storeRes = $this->actingAs($kaprodi)->postJson('/kaprodi/store-course', [
            'id' => 'MK99',
            'code' => 'IF24599',
            'name' => 'Kapita Selekta Informatika',
            'sks' => 3,
            'kelas' => 'IF 7B',
            'day' => 'Kamis',
            'time_start' => '15:30',
            'time_end' => '18:00',
            'room' => 'R. Gedung F-205',
            'lecturer' => 'Fika Hastarita Rachman, S.T., M.Eng.',
            'quota' => 35,
            'is_mandatory' => 0,
        ]);
        $storeRes->assertStatus(200);
        $this->assertDatabaseHas('courses', ['id' => 'MK99', 'code' => 'IF24599']);
    }

    public function test_dosen_wali_can_input_advising_schedule_and_system_broadcasts(): void
    {
        $dosen = User::where('email', 'rika.yunitarini@trunojoyo.ac.id')->first();

        $scheduleRes = $this->actingAs($dosen)->postJson('/advisor/schedule', [
            'title' => 'Perwalian Akademik KRS Semester Gasal 2026/2027',
            'schedule_date' => 'Kamis - Jumat, 12 - 13 November 2026',
            'time_range' => '09.00 - 15.00 WIB',
            'method' => 'both',
            'location_offline' => 'Ruang Dosen F-203, Gedung Fakultas Teknik UTM',
            'link_online' => 'https://meet.google.com/utm-krs-wali',
            'notes' => 'Harap membawa hard file form bimbingan yang telah diisi.',
        ]);
        $scheduleRes->assertStatus(200);
        $this->assertDatabaseHas('advising_schedules', ['advisor_id' => $dosen->id, 'method' => 'both']);

        // Check broadcast created
        $this->assertDatabaseHas('broadcast_messages', [
            'sender_id' => $dosen->id,
            'type' => 'jadwal_perwalian',
        ]);
    }

    public function test_mbkm_path_application_and_kaprodi_conversion(): void
    {
        $student = User::where('email', '240411100137@student.trunojoyo.ac.id')->first(); // Deo Candra

        // 1. Mahasiswa mengajukan MBKM + rencana konversi (UC-04)
        $mbkmRes = $this->actingAs($student)->postJson('/student/submit-mbkm', [
            'program_name' => 'Magang Bersertifikat MSIB Batch 7',
            'mitra' => 'PT Telekomunikasi Indonesia (Persero) Tbk',
            'role_position' => 'Fullstack Cloud Developer',
            'duration' => '1 Semester (20 SKS Konversi)',
        ]);
        $mbkmRes->assertStatus(200);
        $mbkm = MbkmApplication::where('user_id', $student->id)->first();
        $this->assertNotNull($mbkm);
        $this->assertEquals('pending', $mbkm->status);

        // Kaprodi tidak dapat memvalidasi sebelum Dosen Wali menyetujui konversi (UC-08)
        $kaprodi = User::where('email', 'kaprodi.informatika@trunojoyo.ac.id')->first();
        $earlyValRes = $this->actingAs($kaprodi)->postJson("/kaprodi/validate-mbkm/{$mbkm->id}", [
            'action' => 'setuju',
        ]);
        $earlyValRes->assertStatus(422);

        // 2. Dosen Wali menyetujui mata kuliah konversi MBKM (UC-08 tahap 1)
        $dosen = User::where('email', 'rika.yunitarini@trunojoyo.ac.id')->first();
        $advValRes = $this->actingAs($dosen)->postJson("/advisor/mbkm/{$mbkm->id}", [
            'action' => 'setuju',
        ]);
        $advValRes->assertStatus(200);
        $mbkm->refresh();
        $this->assertEquals('advisor_approved', $mbkm->status);

        // 3. Kaprodi memvalidasi & sistem Auto-Sync 20 SKS ke KRS (UC-08 tahap 2)
        $valRes = $this->actingAs($kaprodi)->postJson("/kaprodi/validate-mbkm/{$mbkm->id}", [
            'action' => 'setuju',
        ]);
        $valRes->assertStatus(200);

        $mbkm->refresh();
        $this->assertEquals('approved', $mbkm->status);

        // Check converted courses enrolled in Student KRS
        $studentKrs = StudentKrs::where('user_id', $student->id)->first();
        $this->assertEquals('mbkm', $studentKrs->path);
        $this->assertEquals(20, $studentKrs->courses()->sum('sks'));
    }

    public function test_reguler_krs_error_handling_and_automated_quota_resolution(): void
    {
        $student = User::where('email', '240411100157@student.trunojoyo.ac.id')->first(); // Ahmad
        $fullCourse = Course::find('MK03'); // Keamanan Informasi (Quota 40/40)

        // 1. Error: Mata Kuliah Penuh
        $addFullRes = $this->actingAs($student)->postJson('/student/add-course', [
            'course_id' => $fullCourse->id
        ]);
        $addFullRes->assertStatus(422);
        $addFullRes->assertJsonFragment(['is_full' => true, 'error_type' => 'quota_full']);

        // 2. Error: Belum Memenuhi Prasyarat
        $studentUmam = User::where('email', '240411100209@student.trunojoyo.ac.id')->first(); // Has unmet prerequisite IF24204
        $courseWithPrereq = Course::find('MK08'); // Requires IF24204
        $prereqRes = $this->actingAs($studentUmam)->postJson('/student/add-course', [
            'course_id' => $courseWithPrereq->id
        ]);
        $prereqRes->assertStatus(422);
        $prereqRes->assertJsonFragment(['error_type' => 'prerequisite_not_met']);

        // 3. Automated Quota Request directly to SIAKAD (BPI: Eliminating Himatif!)
        $quotaReqRes = $this->actingAs($student)->postJson('/student/quota-request', [
            'course_id' => $fullCourse->id,
            'urgency' => 'Mata Kuliah Wajib Semester 5 (Kelulusan Tepat Waktu)',
            'notes' => 'Kuota kelas penuh 40/40 kursi, mohon penambahan kuota agar dapat memenuhi hak 24 SKS.',
        ]);
        $quotaReqRes->assertStatus(200);

        $req = QuotaRequest::where('user_id', $student->id)->where('course_id', $fullCourse->id)->first();
        $this->assertNotNull($req);
        $this->assertTrue((bool)$req->system_validation_passed);

        // 3b. PP-2 Validation: Mahasiswa yang sudah mengambil MK IF24501 (IF 7B) tidak boleh masuk Waiting List kelas paralel MK yang sama
        $parallelSameCode = Course::where('code', 'IF24501')->where('kelas', '!=', 'IF 7B')->firstOrFail();
        $dupWaitRes = $this->actingAs($student)->postJson('/student/quota-request', [
            'course_id' => $parallelSameCode->id,
            'urgency' => 'Pindah kelas',
            'notes' => 'Ingin pindah kelas paralel saja.',
        ]);
        $dupWaitRes->assertStatus(422);

        // 4. Kaprodi evaluates and approves (+15 seats)
        $kaprodi = User::where('email', 'kaprodi.informatika@trunojoyo.ac.id')->first();
        $evalRes = $this->actingAs($kaprodi)->postJson("/kaprodi/evaluate-quota/{$req->id}", [
            'action' => 'tambah_kuota',
            'add_quota' => 15,
            'note' => 'Disetujui penambahan 15 kursi di Lab Jaringan Komputer.',
        ]);
        $evalRes->assertStatus(200);

        $fullCourse->refresh();
        $this->assertEquals(55, $fullCourse->quota);

        // 5. Ahmad can now successfully add the course!
        $addSuccessRes = $this->actingAs($student)->postJson('/student/add-course', [
            'course_id' => $fullCourse->id
        ]);
        $addSuccessRes->assertStatus(200);
        $addSuccessRes->assertJsonFragment(['success' => true]);

        // 6. Error: Jadwal Bertabrakan (Bentrok)
        // Student Ahmad already has MK01 on Senin 07:30 - 10:00 WIB in seeder.
        // Create an overlapping course on Senin morning to test schedule clash:
        $clashCourse = Course::create([
            'id' => 'MK_BENTROK_SENIN',
            'code' => 'IF24588',
            'name' => 'Seminar Komputasi Terapan',
            'sks' => 2,
            'kelas' => 'IF 7B',
            'semester' => 5,
            'day' => 'Senin',
            'time_start' => '08:00',
            'time_end' => '10:00',
            'schedule' => 'Senin, 08.00 - 10.00 WIB',
            'room' => 'R. Gedung F-201',
            'lecturer' => 'Dr. RIKA YUNITARINI ST., MT.',
            'enrolled' => 5,
            'quota' => 40,
            'is_mandatory' => false,
        ]);

        $clashRes = $this->actingAs($student)->postJson('/student/add-course', [
            'course_id' => $clashCourse->id
        ]);
        $clashRes->assertStatus(422);
        $clashRes->assertJsonFragment(['error_type' => 'schedule_clash']);
    }

    public function test_perwalian_form_bimbingan_and_final_acc_workflow(): void
    {
        $student = User::where('email', '240411100119@student.trunojoyo.ac.id')->first(); // Ali Murtadho
        $dosen = User::where('email', 'rika.yunitarini@trunojoyo.ac.id')->first();

        // 1. Mahasiswa mengisi Form Bimbingan Digital & Cetak Hard File
        $formRes = $this->actingAs($student)->postJson('/student/form-bimbingan', [
            'study_plan_notes' => 'Fokus semester 5 pada mata kuliah basis data lanjut dan rekayasa perangkat lunak.',
            'obstacles_encountered' => 'Tidak ada kendala akademik yang signifikan.',
            'method' => 'offline',
        ]);
        $formRes->assertStatus(200);

        // 2. Mahasiswa tidak dapat mengajukan KRS secara manual (ACC hanya dilakukan Dosen Wali / sistem)
        $submitKrsRes = $this->actingAs($student)->postJson('/student/submit-krs');
        $submitKrsRes->assertStatus(403);

        // 2b. Dosen Wali dapat langsung meninjau detail KRS mahasiswa via API modal review
        $reviewDetailRes = $this->actingAs($dosen)->getJson("/advisor/student/{$student->id}");
        $reviewDetailRes->assertStatus(200);
        $reviewDetailRes->assertJsonFragment(['success' => true, 'nim' => $student->identifier]);

        // 3. Dosen Wali memeriksa Form Bimbingan (BPMN: Dokumen Lengkap? -> Simpan sebagai Arsip)
        $verifyDocRes = $this->actingAs($dosen)->postJson("/advisor/verify-document/{$student->id}", [
            'status' => 'complete',
            'feedback' => 'Dokumen bimbingan lengkap dan telah diarsipkan.',
        ]);
        $verifyDocRes->assertStatus(200);

        $progress = AdvisingProgress::where('user_id', $student->id)->first();
        $this->assertEquals('verified_archived', $progress->document_status);

        // 4. Dosen Wali meninjau KRS, memberi wejangan, dan memberi ACC (End Event: KRS Final Disetujui)
        $approveRes = $this->actingAs($dosen)->postJson("/advisor/approve/{$student->id}", [
            'note' => 'KRS disetujui. Pertahankan IPK dan sukses menempuh semester 5.',
        ]);
        $approveRes->assertStatus(200);

        $studentKrs = StudentKrs::where('user_id', $student->id)->first();
        $this->assertEquals('approved', $studentKrs->status);
        $this->assertNotNull($studentKrs->validated_at);
        $this->assertEquals('KRS disetujui. Pertahankan IPK dan sukses menempuh semester 5.', $studentKrs->advisor_note);

        // 5. Mahasiswa dapat mencetak dokumen resmi KRS berstempel digital (termasuk pilih semester)
        $printKrsRes = $this->actingAs($student)->get('/student/print-krs?semester=5');
        $printKrsRes->assertStatus(200);
        $printKrsRes->assertSee('KARTU RENCANA STUDI');
        $printKrsRes->assertSee('TERVERIFIKASI');

        $printSem1Res = $this->actingAs($student)->get('/student/print-krs?semester=1');
        $printSem1Res->assertStatus(200);
        $printSem1Res->assertSee('Algoritma');

        // 6. Mahasiswa dapat mencetak dokumen resmi Form Progress Bimbingan
        $printFormRes = $this->actingAs($student)->get('/student/print-form-bimbingan');
        $printFormRes->assertStatus(200);
        $printFormRes->assertSee('FORMULIR EVALUASI', false);
        $printFormRes->assertSee('PROGRESS BIMBINGAN PERWALIAN AKADEMIK', false);
    }

    public function test_logout_resets_session_and_redirects_to_login(): void
    {
        $student = User::where('email', '240411100157@student.trunojoyo.ac.id')->first();
        $this->assertNotNull($student);

        // Login via POST so a real session and CSRF token are created
        $loginResponse = $this->post('/login', [
            'email' => $student->email,
            'password' => 'utm2026',
        ]);
        $loginResponse->assertRedirect('/dashboard');
        $this->assertAuthenticatedAs($student);

        $oldSessionId = session()->getId();
        $oldToken = session()->token();
        session()->put('custom_temp_state', 'should_be_cleared');

        // Dashboard shows Logout controls
        $dashboardResponse = $this->get('/dashboard');
        $dashboardResponse->assertStatus(200);
        $dashboardResponse->assertSee('Logout', false);
        $dashboardResponse->assertSee(route('logout'), false);

        // Perform POST logout
        $logoutResponse = $this->post('/logout');
        $logoutResponse->assertRedirect('/login');
        $logoutResponse->assertSessionHas('status', 'Anda telah keluar dan sesi berhasil direset.');

        $this->assertGuest();
        $this->assertNotEquals($oldSessionId, session()->getId());
        $this->assertNotEquals($oldToken, session()->token());
        $this->assertFalse(session()->has('custom_temp_state'));

        // Login page shows session reset status message
        $this->get('/login')
            ->assertStatus(200)
            ->assertSee('Anda telah keluar dan sesi berhasil direset.');

        // Subsequent request to protected route redirects to login
        $this->get('/dashboard')->assertRedirect('/login');
    }

    public function test_logout_json_resets_session(): void
    {
        $student = User::where('email', '240411100157@student.trunojoyo.ac.id')->first();
        $this->actingAs($student);
        session()->put('custom_temp_state', 'should_be_cleared');

        $response = $this->postJson('/logout');
        $response->assertStatus(200);
        $response->assertJson([
            'success' => true,
            'redirect' => route('login'),
        ]);

        $this->assertGuest();
        $this->assertFalse(session()->has('custom_temp_state'));
    }

    public function test_dosen_wali_cannot_review_or_modify_krs_after_acc(): void
    {
        $dosen = User::where('email', 'rika.yunitarini@trunojoyo.ac.id')->first();
        $student = User::where('email', '240411100157@student.trunojoyo.ac.id')->first();

        $approveRes = $this->actingAs($dosen)->postJson("/advisor/approve/{$student->id}", [
            'note' => 'ACC resmi pertama.',
        ]);
        $approveRes->assertStatus(200)->assertJson(['success' => true]);

        // Setelah ACC, tidak dapat di-ACC ulang maupun diminta revisi
        $reApproveRes = $this->actingAs($dosen)->postJson("/advisor/approve/{$student->id}", [
            'note' => 'Mencoba ACC ulang.',
        ]);
        $reApproveRes->assertStatus(422)->assertJson(['success' => false]);

        $reRevisionRes = $this->actingAs($dosen)->postJson("/advisor/revision/{$student->id}", [
            'note' => 'Mencoba revisi setelah ACC.',
        ]);
        $reRevisionRes->assertStatus(422)->assertJson(['success' => false]);

        $advisorPage = $this->actingAs($dosen)->get('/dashboard');
        $advisorPage->assertStatus(200);
        $advisorPage->assertSee('Terkunci (Sudah ACC)');
    }

    public function test_mahasiswa_can_add_swap_and_remove_courses_after_kaprodi_reopens_krs(): void
    {
        $kaprodi = User::where('email', 'kaprodi.informatika@trunojoyo.ac.id')->first();
        $student = User::where('email', '240411100157@student.trunojoyo.ac.id')->first();

        // Kaprodi menutup masa KRS (auto-ACC), lalu membuka kembali
        $this->actingAs($kaprodi)->postJson('/kaprodi/toggle-krs')->assertStatus(200);
        $this->actingAs($kaprodi)->postJson('/kaprodi/toggle-krs')->assertStatus(200);

        // Mahasiswa dapat mengganti kelas paralel IF24501 (IF 7B -> kelas paralel lain)
        $altCourse = \App\Models\Course::where('code', 'IF24501')->where('kelas', '!=', 'IF 7B')->firstOrFail();
        $swapRes = $this->actingAs($student)->postJson('/student/add-course', [
            'course_id' => $altCourse->id,
        ]);
        $swapRes->assertStatus(200)->assertJsonFragment(['success' => true, 'swapped_from' => 'IF 7B']);

        // Mahasiswa dapat menambah mata kuliah lain & menghapusnya
        $addRes = $this->actingAs($student)->postJson('/student/add-course', [
            'course_id' => 'MK09',
        ]);
        $addRes->assertStatus(200)->assertJson(['success' => true]);

        $removeRes = $this->actingAs($student)->postJson('/student/remove-course', [
            'course_id' => 'MK09',
        ]);
        $removeRes->assertStatus(200)->assertJson(['success' => true]);
    }

    public function test_kaprodi_can_create_initial_schedule_and_room_conflicts_are_rejected(): void
    {
        $kaprodi = User::where('email', 'kaprodi.informatika@trunojoyo.ac.id')->first();

        // Jadwal bentrok dengan MK01 (Senin, 07:30 - 10:00, R. Gedung F-201) harus ditolak + beri opsi ruang tersedia
        $conflictRes = $this->actingAs($kaprodi)->postJson('/kaprodi/store-course', [
            'id' => 'MK88',
            'code' => 'IF24588',
            'name' => 'Kecerdasan Komputasional',
            'sks' => 3,
            'kelas' => 'IF 7C',
            'day' => 'Senin',
            'time_start' => '08:00',
            'time_end' => '09:30',
            'room' => 'R. Gedung F-201',
            'lecturer' => 'Fika Hastarita Rachman, S.T., M.Eng.',
            'quota' => 40,
            'is_mandatory' => 1,
        ]);
        $conflictRes->assertStatus(422)
            ->assertJson(['success' => false, 'error_type' => 'room_conflict'])
            ->assertJsonStructure(['available_rooms']);

        // Kaprodi dapat menambahkan jadwal mata kuliah awal pada ruangan & jam kosong
        $kpStoreRes = $this->actingAs($kaprodi)->postJson('/kaprodi/store-course', [
            'id' => 'MK77',
            'code' => 'IF24577',
            'name' => 'Sistem Informasi Geografis',
            'sks' => 3,
            'kelas' => 'IF 7A',
            'day' => 'Jumat',
            'time_start' => '09:30',
            'time_end' => '12:00',
            'room' => 'R. Gedung F-301',
            'lecturer' => 'Dr. RIKA YUNITARINI ST., MT.',
            'quota' => 40,
            'is_mandatory' => 0,
        ]);
        $kpStoreRes->assertStatus(200)->assertJson(['success' => true]);
        $this->assertDatabaseHas('courses', ['id' => 'MK77', 'room' => 'R. Gedung F-301']);
    }

    public function test_search_and_activity_logs_removed_from_all_portals(): void
    {
        $emails = [
            '240411100157@student.trunojoyo.ac.id',
            'rika.yunitarini@trunojoyo.ac.id',
            'kaprodi.informatika@trunojoyo.ac.id',
            'admin.informatika@trunojoyo.ac.id',
        ];

        foreach ($emails as $email) {
            $user = User::where('email', $email)->first();
            $res = $this->actingAs($user)->get('/dashboard');
            $res->assertStatus(200);
            $res->assertDontSee('globalSearchInput');
            $res->assertDontSee('adviseeSearchInput');
            $res->assertDontSee('Log Sistem &amp; Audit', false);
            $res->assertDontSee('Rekam Jejak Sistem', false);
            $res->assertDontSee('Aktivitas Terbaru', false);
            $res->assertSee('BPMN_SIAKAD_TO-BE.png');
            $res->assertSee('BPMN_SIAKAD_AS-IS.png');
        }
        $this->assertFileExists(public_path('BPMN_SIAKAD_TO-BE.png'));
        $this->assertFileExists(public_path('BPMN_SIAKAD_AS-IS.png'));
    }
}
