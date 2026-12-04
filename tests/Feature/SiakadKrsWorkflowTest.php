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
            ['email' => '240411100157@student.trunojoyo.ac.id', 'password' => 'utm2026', 'role' => 'mahasiswa', 'expected_redirect' => '/mahasiswa/beranda'],
            ['email' => 'rika.yunitarini@trunojoyo.ac.id', 'password' => 'dosen2026', 'role' => 'dosen_wali', 'expected_redirect' => '/dosen-wali/antrean-validasi'],
            ['email' => 'kaprodi.informatika@trunojoyo.ac.id', 'password' => 'kaprodi2026', 'role' => 'kaprodi', 'expected_redirect' => '/kaprodi/evaluasi-kuota'],
            ['email' => 'admin.informatika@trunojoyo.ac.id', 'password' => 'admin2026', 'role' => 'admin', 'expected_redirect' => '/admin/kendali-masa-krs'],
            // UC-01 SSO via NIM / NIP
            ['email' => '240411100157', 'password' => 'utm2026', 'role' => 'mahasiswa', 'expected_redirect' => '/mahasiswa/beranda'],
            ['email' => '197905142005012002', 'password' => 'kaprodi2026', 'role' => 'kaprodi', 'expected_redirect' => '/kaprodi/evaluasi-kuota'],
        ];

        foreach ($actors as $actor) {
            $response = $this->post('/login', [
                'email' => $actor['email'],
                'password' => $actor['password'],
            ]);
            $response->assertRedirect($actor['expected_redirect']);
            $this->assertAuthenticated();
            $this->assertEquals($actor['role'], auth()->user()->role);
            auth()->logout();
        }
    }

    public function test_mahasiswa_can_login_and_view_dashboard(): void
    {
        $student = User::where('email', '240411100157@student.trunojoyo.ac.id')->first();
        $this->assertNotNull($student);

        // /dashboard redirects to informative URL /mahasiswa/beranda
        $this->actingAs($student)->get('/dashboard')->assertRedirect('/mahasiswa/beranda');

        $response = $this->actingAs($student)->get('/mahasiswa/beranda');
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

        $this->actingAs($dosen)->get('/dashboard')->assertRedirect('/dosen-wali/antrean-validasi');

        $response = $this->actingAs($dosen)->get('/dosen-wali/antrean-validasi');
        $response->assertStatus(200);
        $response->assertSee('Dosen Pembimbing Akademik');
        $response->assertSee('Muhammad Ali Murtadho');
        $response->assertSee('Antrean Pengesahan (ACC)');
    }

    public function test_kaprodi_can_login_and_view_dashboard(): void
    {
        $kaprodi = User::where('email', 'kaprodi.informatika@trunojoyo.ac.id')->first();
        $this->assertNotNull($kaprodi);

        $this->actingAs($kaprodi)->get('/dashboard')->assertRedirect('/kaprodi/evaluasi-kuota');

        $response = $this->actingAs($kaprodi)->get('/kaprodi/evaluasi-kuota');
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

        // 3. Kaprodi memiliki tampilan Kendali Masa KRS dan Jadwal Mata Kuliah pada URL khusus masing-masing
        $kpPeriod = $this->actingAs($kaprodi)->get('/kaprodi/kendali-masa-krs');
        $kpPeriod->assertStatus(200);
        $kpPeriod->assertSee('Kendali Masa Pengisian KRS');
        $kpPeriod->assertSee('Status KRS Mahasiswa Saat Ini');

        $kpCourses = $this->actingAs($kaprodi)->get('/kaprodi/jadwal-mata-kuliah');
        $kpCourses->assertStatus(200);
        $kpCourses->assertSee('Jadwal &amp; Tambah Mata Kuliah', false);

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
        $this->assertEquals(41, $fullCourse->enrolled);

        // 5. Ahmad otomatis masuk ke dalam kelas dari waiting list (dan mahasiswa lain bisa mengambil sisa kuota)
        $ahmadKrs = StudentKrs::where('user_id', $student->id)->firstOrFail();
        $this->assertDatabaseHas('krs_items', [
            'student_krs_id' => $ahmadKrs->id,
            'course_id' => $fullCourse->id,
        ]);
        $req->refresh();
        $this->assertEquals('approved_quota', $req->kaprodi_decision);

        $otherStudent = User::where('email', '240411100209@student.trunojoyo.ac.id')->firstOrFail();
        $addSuccessRes = $this->actingAs($otherStudent)->postJson('/student/add-course', [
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
        $loginResponse->assertRedirect('/mahasiswa/beranda');
        $this->assertAuthenticatedAs($student);

        $oldSessionId = session()->getId();
        $oldToken = session()->token();
        session()->put('custom_temp_state', 'should_be_cleared');

        // Portal page shows Logout controls
        $dashboardResponse = $this->get('/mahasiswa/beranda');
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

        // Subsequent request to protected routes redirects to login
        $this->get('/mahasiswa/beranda')->assertRedirect('/login');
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

        $advisorPage = $this->actingAs($dosen)->get('/dosen-wali/antrean-validasi');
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
        $actors = [
            ['email' => '240411100157@student.trunojoyo.ac.id', 'url' => '/mahasiswa/beranda'],
            ['email' => 'rika.yunitarini@trunojoyo.ac.id', 'url' => '/dosen-wali/antrean-validasi'],
            ['email' => 'kaprodi.informatika@trunojoyo.ac.id', 'url' => '/kaprodi/evaluasi-kuota'],
            ['email' => 'admin.informatika@trunojoyo.ac.id', 'url' => '/admin/kendali-masa-krs'],
        ];

        foreach ($actors as $actor) {
            $user = User::where('email', $actor['email'])->first();
            $res = $this->actingAs($user)->get($actor['url']);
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

    public function test_informative_subpage_routes_and_role_isolation(): void
    {
        $student = User::where('email', '240411100157@student.trunojoyo.ac.id')->first();
        $dosen = User::where('email', 'rika.yunitarini@trunojoyo.ac.id')->first();
        $kaprodi = User::where('email', 'kaprodi.informatika@trunojoyo.ac.id')->first();
        $admin = User::where('email', 'admin.informatika@trunojoyo.ac.id')->first();

        // Mahasiswa dedicated URLs
        foreach ([
            '/mahasiswa/beranda' => 'Jadwal Kuliah Mingguan',
            '/mahasiswa/krs-reguler' => 'Pengisian KRS Reguler',
            '/mahasiswa/jalur-mbkm' => 'Pendaftaran &amp; Konversi Jalur MBKM',
            '/mahasiswa/perwalian-bimbingan' => 'Perwalian Akademik &amp; Form Bimbingan',
            '/mahasiswa/permintaan-kuota' => 'Permintaan Kuota Kelas Penuh',
            '/mahasiswa/cetak-krs' => 'Cetak Lembar KRS Resmi',
            '/mahasiswa/cetak-krs?semester=1' => 'Algoritma',
        ] as $url => $expectedText) {
            $this->actingAs($student)->get($url)->assertStatus(200)->assertSee($expectedText, false);
        }

        // Dosen Wali dedicated URLs
        foreach ([
            '/dosen-wali/antrean-validasi' => 'Daftar Mahasiswa Bimbingan',
            '/dosen-wali/pemeriksaan-form' => 'Pemeriksaan Form Bimbingan',
            '/dosen-wali/jadwal-perwalian' => 'Jadwal Perwalian Akademik SIAKAD',
            '/dosen-wali/persetujuan-mbkm' => 'Persetujuan Konversi Mata Kuliah MBKM',
        ] as $url => $expectedText) {
            $this->actingAs($dosen)->get($url)->assertStatus(200)->assertSee($expectedText, false);
        }

        // Kaprodi dedicated URLs
        foreach ([
            '/kaprodi/evaluasi-kuota' => 'Evaluasi Permintaan Kuota Penuh',
            '/kaprodi/validasi-mbkm' => 'Validasi Konversi MBKM (20 SKS)',
            '/kaprodi/kendali-masa-krs' => 'Kendali Masa Pengisian KRS',
            '/kaprodi/jadwal-mata-kuliah' => 'Jadwal &amp; Tambah Mata Kuliah',
            '/kaprodi/distribusi-ruangan' => 'Distribusi Ruangan &amp; Beban Dosen',
            '/kaprodi/monitoring-kuota' => 'Monitoring Kapasitas Kelas',
        ] as $url => $expectedText) {
            $this->actingAs($kaprodi)->get($url)->assertStatus(200)->assertSee($expectedText, false);
        }

        // Admin dedicated URLs
        $this->actingAs($admin)->get('/admin/kendali-masa-krs')->assertStatus(200)->assertSee('Kendali Masa Pengisian KRS');
        $this->actingAs($admin)->get('/admin/jadwal-mata-kuliah')->assertStatus(200)->assertSee('Jadwal &amp; Tambah Mata Kuliah', false);
        $this->actingAs($admin)->get('/admin/monitoring-kuota')->assertStatus(200)->assertSee('Monitoring Kapasitas Kelas', false);

        // Role isolation checks (403 on unauthorized role portals)
        $this->actingAs($student)->get('/dosen-wali/antrean-validasi')->assertStatus(403);
        $this->actingAs($student)->get('/kaprodi/evaluasi-kuota')->assertStatus(403);
        $this->actingAs($dosen)->get('/mahasiswa/krs-reguler')->assertStatus(403);
        $this->actingAs($dosen)->get('/kaprodi/kendali-masa-krs')->assertStatus(403);
        $this->actingAs($kaprodi)->get('/mahasiswa/beranda')->assertStatus(403);
        $this->actingAs($kaprodi)->get('/dosen-wali/antrean-validasi')->assertStatus(403);

        // Base prefix redirects
        $this->actingAs($student)->get('/mahasiswa')->assertRedirect('/mahasiswa/beranda');
        $this->actingAs($dosen)->get('/dosen-wali')->assertRedirect('/dosen-wali/antrean-validasi');
        $this->actingAs($kaprodi)->get('/kaprodi')->assertRedirect('/kaprodi/evaluasi-kuota');
        $this->actingAs($admin)->get('/admin')->assertRedirect('/admin/kendali-masa-krs');
    }

    public function test_course_belongs_to_lecturer_and_searchable_dropdown_is_rendered(): void
    {
        $kaprodi = User::where('email', 'kaprodi.informatika@trunojoyo.ac.id')->firstOrFail();
        $lecturer = \App\Models\Lecturer::where('name', 'Hermawan ST., M.Kom.')->firstOrFail();

        // Seeder sets relational lecturer_id on courses
        $seededCourse = Course::findOrFail('MK05');
        $this->assertEquals($lecturer->id, $seededCourse->lecturer_id);
        $this->assertNotNull($seededCourse->lecturerProfile);
        $this->assertEquals($lecturer->name, $seededCourse->lecturerProfile->name);
        $this->assertTrue($lecturer->courses()->where('id', 'MK05')->exists());

        // Searchable dropdown is rendered on /kaprodi/jadwal-mata-kuliah
        $page = $this->actingAs($kaprodi)->get('/kaprodi/jadwal-mata-kuliah');
        $page->assertStatus(200);
        $page->assertSee('lecturerDropdownTrigger');
        $page->assertSee('lecturerLiveSearchInput');
        $page->assertSee('addMkLecturerId');
        $page->assertSee('Hermawan ST., M.Kom.');
        $page->assertSee('Achmad Jauhari ST., M.Kom.');

        // Storing a course with lecturer_id persists relation and synced name (non-clashing day/time)
        $res = $this->actingAs($kaprodi)->postJson('/kaprodi/store-course', [
            'id' => 'MK66',
            'code' => 'IF24566',
            'name' => 'Pemrograman Paralel',
            'sks' => 3,
            'kelas' => 'IF 7A',
            'day' => 'Kamis',
            'time_start' => '15:30',
            'time_end' => '17:30',
            'room' => 'R. Gedung F-301',
            'lecturer_id' => $lecturer->id,
            'quota' => 35,
            'is_mandatory' => 0,
        ]);
        $res->assertStatus(200)->assertJson(['success' => true]);
        $this->assertDatabaseHas('courses', [
            'id' => 'MK66',
            'lecturer_id' => $lecturer->id,
            'lecturer' => $lecturer->name,
        ]);

        // Invalid lecturer_id is rejected
        $badRes = $this->actingAs($kaprodi)->postJson('/kaprodi/store-course', [
            'id' => 'MK67',
            'code' => 'IF24567',
            'name' => 'Topik Khusus',
            'sks' => 2,
            'kelas' => 'IF 7B',
            'day' => 'Jumat',
            'time_start' => '13:00',
            'time_end' => '15:00',
            'room' => 'R. Gedung F-302',
            'lecturer_id' => 999999,
            'quota' => 30,
            'is_mandatory' => 0,
        ]);
        $badRes->assertStatus(422);
    }

    public function test_advising_schedule_method_hides_unused_field_and_restricts_student_form_options(): void
    {
        $dosen = User::where('email', 'rika.yunitarini@trunojoyo.ac.id')->firstOrFail();
        $student = User::where('email', '240411100157@student.trunojoyo.ac.id')->firstOrFail();

        // Hapus jadwal awal dari seeder agar pengujian skenario offline/online bersih
        AdvisingSchedule::where('advisor_id', $dosen->id)->delete();

        // 1. Dosen memilih OFFLINE -> link_online harus null & gmeet disembunyikan; mahasiswa hanya bisa memilih offline
        $offlineRes = $this->actingAs($dosen)->postJson('/advisor/schedule', [
            'title' => 'Perwalian Hari 1 (Offline)',
            'schedule_date' => 'Senin, 10 November 2026',
            'time_range' => '09.00 - 12.00 WIB',
            'method' => 'offline',
            'location_offline' => 'Ruang Dosen F-203',
            'link_online' => 'https://meet.google.com/should-be-ignored',
        ]);
        $offlineRes->assertStatus(200);
        $this->assertDatabaseHas('advising_schedules', [
            'advisor_id' => $dosen->id,
            'method' => 'offline',
            'location_offline' => 'Ruang Dosen F-203',
            'link_online' => null,
            'is_active' => 1,
        ]);

        $advisorOfflinePage = $this->actingAs($dosen)->get('/dosen-wali/jadwal-perwalian');
        $advisorOfflinePage->assertStatus(200);
        $advisorOfflinePage->assertSee('id="schedOnlineGroup" class="hidden', false);

        $studentOfflinePage = $this->actingAs($student)->get('/mahasiswa/perwalian-bimbingan');
        $studentOfflinePage->assertStatus(200);
        $studentOfflinePage->assertSee('Ruang Dosen F-203');
        $studentOfflinePage->assertDontSee('Tautan Google Meet');
        $studentOfflinePage->assertSee('<option value="offline"', false);
        $studentOfflinePage->assertDontSee('<option value="online"', false);

        // Mahasiswa ditolak jika mencoba mengirim method online saat jadwal hanya offline
        $this->actingAs($student)->postJson('/student/form-bimbingan', [
            'study_plan_notes' => 'Rencana studi semester 5 fokus AI.',
            'method' => 'online',
        ])->assertStatus(422);

        $this->actingAs($student)->postJson('/student/form-bimbingan', [
            'study_plan_notes' => 'Rencana studi semester 5 fokus AI.',
            'method' => 'offline',
        ])->assertStatus(200);

        // 2. Ganti ke jadwal ONLINE saja -> location_offline harus null & ruangan disembunyikan; mahasiswa hanya bisa memilih online
        AdvisingSchedule::where('advisor_id', $dosen->id)->delete();

        $onlineRes = $this->actingAs($dosen)->postJson('/advisor/schedule', [
            'title' => 'Perwalian Daring',
            'schedule_date' => 'Selasa, 11 November 2026',
            'time_range' => '13.00 - 15.00 WIB',
            'method' => 'online',
            'location_offline' => 'Ruang yang harus diabaikan',
            'link_online' => 'https://meet.google.com/utm-only-online',
        ]);
        $onlineRes->assertStatus(200);
        $this->assertDatabaseHas('advising_schedules', [
            'advisor_id' => $dosen->id,
            'method' => 'online',
            'location_offline' => null,
            'link_online' => 'https://meet.google.com/utm-only-online',
            'is_active' => 1,
        ]);

        $advisorOnlinePage = $this->actingAs($dosen)->get('/dosen-wali/jadwal-perwalian');
        $advisorOnlinePage->assertStatus(200);
        $advisorOnlinePage->assertSee('id="schedOfflineGroup" class="hidden', false);

        $studentOnlinePage = $this->actingAs($student)->get('/mahasiswa/perwalian-bimbingan');
        $studentOnlinePage->assertStatus(200);
        $studentOnlinePage->assertSee('https://meet.google.com/utm-only-online');
        $studentOnlinePage->assertDontSee('Tatap Muka:</strong>', false);
        $studentOnlinePage->assertSee('<option value="online"', false);
        $studentOnlinePage->assertDontSee('<option value="offline"', false);

        // Mahasiswa ditolak jika mencoba mengirim method offline saat jadwal hanya online
        $this->actingAs($student)->postJson('/student/form-bimbingan', [
            'study_plan_notes' => 'Rencana studi semester 5 fokus AI.',
            'method' => 'offline',
        ])->assertStatus(422);

        $this->actingAs($student)->postJson('/student/form-bimbingan', [
            'study_plan_notes' => 'Rencana studi semester 5 fokus AI.',
            'method' => 'online',
        ])->assertStatus(200);
    }

    public function test_dosen_wali_can_broadcast_multiple_schedules_for_different_days(): void
    {
        $dosen = User::where('email', 'rika.yunitarini@trunojoyo.ac.id')->firstOrFail();
        $student = User::where('email', '240411100157@student.trunojoyo.ac.id')->firstOrFail();

        AdvisingSchedule::where('advisor_id', $dosen->id)->delete();

        // Hari 1: Offline
        $this->actingAs($dosen)->postJson('/advisor/schedule', [
            'title' => 'Perwalian Hari Ke-1',
            'schedule_date' => 'Senin, 10 November 2026',
            'time_range' => '09.00 - 12.00 WIB',
            'method' => 'offline',
            'location_offline' => 'Ruang Dosen F-203',
        ])->assertStatus(200);

        // Hari 2: Online (harus tetap mempertahankan Hari 1 aktif)
        $this->actingAs($dosen)->postJson('/advisor/schedule', [
            'title' => 'Perwalian Hari Ke-2',
            'schedule_date' => 'Selasa, 11 November 2026',
            'time_range' => '13.00 - 15.00 WIB',
            'method' => 'online',
            'link_online' => 'https://meet.google.com/utm-hari-2',
        ])->assertStatus(200);

        $activeSchedules = AdvisingSchedule::where('advisor_id', $dosen->id)
            ->where('is_active', true)
            ->get();
        $this->assertCount(2, $activeSchedules);

        // Halaman dosen & mahasiswa menampilkan kedua jadwal aktif
        $advisorPage = $this->actingAs($dosen)->get('/dosen-wali/jadwal-perwalian');
        $advisorPage->assertStatus(200)
            ->assertSee('2 Jadwal Aktif')
            ->assertSee('Perwalian Hari Ke-1')
            ->assertSee('Perwalian Hari Ke-2');

        $studentPage = $this->actingAs($student)->get('/mahasiswa/perwalian-bimbingan');
        $studentPage->assertStatus(200)
            ->assertSee('2 Jadwal')
            ->assertSee('Perwalian Hari Ke-1')
            ->assertSee('Perwalian Hari Ke-2')
            ->assertSee('id="formScheduleId"', false)
            ->assertSee('data-method="offline"', false)
            ->assertSee('data-method="online"', false);

        // Jika Hari 2 diarsipkan, tersisa hanya Hari 1 (offline), maka mahasiswa hanya bisa offline
        $day2 = $activeSchedules->firstWhere('title', 'Perwalian Hari Ke-2');
        $this->actingAs($dosen)->postJson("/advisor/schedule/{$day2->id}/deactivate")->assertStatus(200);

        $studentAfterArchive = $this->actingAs($student)->get('/mahasiswa/perwalian-bimbingan');
        $studentAfterArchive->assertStatus(200)
            ->assertSee('Perwalian Hari Ke-1')
            ->assertDontSee('Perwalian Hari Ke-2')
            ->assertSee('<option value="offline"', false)
            ->assertDontSee('<option value="online"', false);
    }

    public function test_date_time_inputs_and_per_session_form_submission_recap(): void
    {
        $dosen = User::where('email', 'rika.yunitarini@trunojoyo.ac.id')->firstOrFail();
        $student1 = User::where('email', '240411100157@student.trunojoyo.ac.id')->firstOrFail(); // Ahmad Maulana
        $student2 = User::where('email', '240411100119@student.trunojoyo.ac.id')->firstOrFail(); // Ali Murtadho

        AdvisingSchedule::where('advisor_id', $dosen->id)->delete();

        // 0. Halaman dosen memakai input type="date" dan type="time"
        $advisorFormPage = $this->actingAs($dosen)->get('/dosen-wali/jadwal-perwalian');
        $advisorFormPage->assertStatus(200)
            ->assertSee('type="date"', false)
            ->assertSee('id="schedDate"', false)
            ->assertSee('type="time"', false)
            ->assertSee('id="schedTimeStart"', false)
            ->assertSee('id="schedTimeEnd"', false)
            ->assertSee('Daftar Mahasiswa Pengisi Form Perwalian per Sesi');

        // Jam selesai <= jam mulai harus ditolak (422)
        $this->actingAs($dosen)->postJson('/advisor/schedule', [
            'title' => 'Sesi Invalid Waktu',
            'schedule_date' => '2026-11-12',
            'time_start' => '14:00',
            'time_end' => '10:00',
            'method' => 'offline',
            'location_offline' => 'Ruang Dosen F-203',
        ])->assertStatus(422);

        // 1. Siarkan 2 sesi menggunakan format date (Y-m-d) & time (H:i)
        $s1Res = $this->actingAs($dosen)->postJson('/advisor/schedule', [
            'title' => 'Sesi Pagi Offline',
            'schedule_date' => '2026-11-12',
            'time_start' => '09:00',
            'time_end' => '11:30',
            'method' => 'offline',
            'location_offline' => 'Ruang Dosen F-203',
        ]);
        $s1Res->assertStatus(200);
        $session1Id = $s1Res->json('schedule.id');

        $s2Res = $this->actingAs($dosen)->postJson('/advisor/schedule', [
            'title' => 'Sesi Siang Online',
            'schedule_date' => '2026-11-13',
            'time_start' => '13:00',
            'time_end' => '15:00',
            'method' => 'online',
            'link_online' => 'https://meet.google.com/utm-sesi-2',
        ]);
        $s2Res->assertStatus(200);
        $session2Id = $s2Res->json('schedule.id');

        $this->assertDatabaseHas('advising_schedules', [
            'id' => $session1Id,
            'schedule_date' => '2026-11-12',
            'time_range' => '09.00 - 11.30 WIB',
        ]);

        // 2. Mahasiswa 1 mencoba memilih Sesi 1 (offline) dengan metode online -> ditolak 422
        $this->actingAs($student1)->postJson('/student/form-bimbingan', [
            'advising_schedule_id' => $session1Id,
            'study_plan_notes' => 'Rencana mengambil 18 SKS semester 5.',
            'method' => 'online',
        ])->assertStatus(422);

        // Mahasiswa 1 mengisi form untuk Sesi 1 (offline)
        $this->actingAs($student1)->postJson('/student/form-bimbingan', [
            'advising_schedule_id' => $session1Id,
            'study_plan_notes' => 'Rencana mengambil 18 SKS semester 5 (Sesi 1).',
            'method' => 'offline',
        ])->assertStatus(200);

        // Mahasiswa 2 mengisi form untuk Sesi 2 (online)
        $this->actingAs($student2)->postJson('/student/form-bimbingan', [
            'advising_schedule_id' => $session2Id,
            'study_plan_notes' => 'Rencana mengambil 20 SKS semester 5 (Sesi 2).',
            'method' => 'online',
        ])->assertStatus(200);

        $this->assertDatabaseHas('advising_progress', [
            'user_id' => $student1->id,
            'advising_schedule_id' => $session1Id,
            'method' => 'offline',
        ]);
        $this->assertDatabaseHas('advising_progress', [
            'user_id' => $student2->id,
            'advising_schedule_id' => $session2Id,
            'method' => 'online',
        ]);

        // 2b. Mahasiswa 1 melihat tanda "[Sudah Diisi]" pada sesi yang dipilihnya
        $student1Perwalian = $this->actingAs($student1)->get('/mahasiswa/perwalian-bimbingan');
        $student1Perwalian->assertStatus(200)
            ->assertSee('[Sudah Diisi]')
            ->assertSee('Anda sudah mengisi form perwalian pada sesi ini');

        // 3. Dosen melihat siapa saja yang sudah mengisi form di tiap sesi
        $recapPage = $this->actingAs($dosen)->get('/dosen-wali/jadwal-perwalian');
        $recapPage->assertStatus(200)
            ->assertSee("rekap-sesi-{$session1Id}")
            ->assertSee("rekap-sesi-{$session2Id}")
            ->assertSee($student1->name)
            ->assertSee($student2->name)
            ->assertSee('09.00 - 11.30 WIB')
            ->assertSee('13.00 - 15.00 WIB');
    }

    public function test_student_dashboard_hides_revision_notification_banner(): void
    {
        $dosen = User::where('email', 'rika.yunitarini@trunojoyo.ac.id')->firstOrFail();
        $student = User::where('email', '240411100209@student.trunojoyo.ac.id')->firstOrFail(); // M. Fatihul Umam

        $this->actingAs($dosen)->postJson("/advisor/revision/{$student->id}", [
            'note' => 'Silakan sesuaikan pilihan mata kuliah wajib.',
        ])->assertStatus(200);

        $dashboard = $this->actingAs($student)->get('/mahasiswa/beranda');
        $dashboard->assertStatus(200)
            ->assertDontSee('Catatan Revisi dari Dosen Wali')
            ->assertDontSee('Dosen Pembimbing Akademik:');

        // Pastikan pengesahan ACC tetap tampil saat status approved
        $this->actingAs($dosen)->postJson("/advisor/approve/{$student->id}", [
            'note' => 'KRS sudah sesuai dan disetujui.',
        ])->assertStatus(200);

        $approvedDashboard = $this->actingAs($student)->get('/mahasiswa/beranda');
        $approvedDashboard->assertStatus(200)
            ->assertSee('Pengesahan &amp; Wejangan Dosen Wali (ACC)', false)
            ->assertSee('KRS sudah sesuai dan disetujui.');
    }

    public function test_fatihul_umam_starts_with_empty_krs_in_seeder(): void
    {
        $studentUmam = User::where('email', '240411100209@student.trunojoyo.ac.id')->firstOrFail();
        $this->assertDatabaseMissing('student_krs', ['user_id' => $studentUmam->id]);

        $res = $this->actingAs($studentUmam)->get('/mahasiswa/krs-reguler');
        $res->assertStatus(200)
            ->assertSee('0/24 SKS');
    }

    public function test_kaprodi_can_customize_quota_addition_amount(): void
    {
        $kaprodi = User::where('email', 'kaprodi.informatika@trunojoyo.ac.id')->firstOrFail();
        $req = QuotaRequest::where('kaprodi_decision', 'pending')->firstOrFail();
        $course = $req->course;
        $initialQuota = $course->quota;

        // Halaman evaluasi menampilkan input custom jumlah kursi
        $page = $this->actingAs($kaprodi)->get('/kaprodi/evaluasi-kuota');
        $page->assertStatus(200)
            ->assertSee("customAddQuota_{$req->id}")
            ->assertSee('type="number"', false);

        // Angka < 1 ditolak (422)
        $this->actingAs($kaprodi)->postJson("/kaprodi/evaluate-quota/{$req->id}", [
            'action' => 'tambah_kuota',
            'add_quota' => 0,
        ])->assertStatus(422);

        // Angka custom misal +3 kursi berhasil ditambahkan (sebelumnya min:5)
        $res = $this->actingAs($kaprodi)->postJson("/kaprodi/evaluate-quota/{$req->id}", [
            'action' => 'tambah_kuota',
            'add_quota' => 3,
        ]);
        $res->assertStatus(200)->assertJson(['success' => true]);

        $course->refresh();
        $this->assertEquals($initialQuota + 3, $course->quota);
    }

    public function test_waiting_list_students_are_auto_enrolled_in_fifo_order_and_prioritized(): void
    {
        $kaprodi = User::where('email', 'kaprodi.informatika@trunojoyo.ac.id')->firstOrFail();
        $student1 = User::where('email', '240411100157@student.trunojoyo.ac.id')->firstOrFail(); // Ahmad (1st)
        $student2 = User::where('email', '240411100119@student.trunojoyo.ac.id')->firstOrFail(); // Ali (2nd)
        $student3 = User::where('email', '240411100131@student.trunojoyo.ac.id')->firstOrFail(); // Zaenal (3rd)
        $nonWaitingStudent = User::where('email', '240411100209@student.trunojoyo.ac.id')->firstOrFail(); // Umam

        $course = Course::findOrFail('MK03'); // Keamanan Informasi (40/40 penuh, tanpa request pending awal)
        $this->assertEquals(40, $course->enrolled);
        $this->assertEquals(40, $course->quota);

        // 1. Tiga mahasiswa mendaftar waiting list secara berurutan
        $this->actingAs($student1)->postJson('/student/quota-request', [
            'course_id' => $course->id,
            'urgency' => 'Wajib Semester 5',
            'notes' => 'Antrean pertama.',
        ])->assertStatus(200);

        $this->actingAs($student2)->postJson('/student/quota-request', [
            'course_id' => $course->id,
            'urgency' => 'Wajib Semester 5',
            'notes' => 'Antrean kedua.',
        ])->assertStatus(200);

        $this->actingAs($student3)->postJson('/student/quota-request', [
            'course_id' => $course->id,
            'urgency' => 'Wajib Semester 5',
            'notes' => 'Antrean ketiga.',
        ])->assertStatus(200);

        $req1 = QuotaRequest::where('user_id', $student1->id)->where('course_id', $course->id)->firstOrFail();
        $req2 = QuotaRequest::where('user_id', $student2->id)->where('course_id', $course->id)->firstOrFail();
        $req3 = QuotaRequest::where('user_id', $student3->id)->where('course_id', $course->id)->firstOrFail();

        // 2. Kaprodi menambah +2 kursi -> 2 pengantre pertama otomatis masuk, pengantre ke-3 tetap pending
        $this->actingAs($kaprodi)->postJson("/kaprodi/evaluate-quota/{$req1->id}", [
            'action' => 'tambah_kuota',
            'add_quota' => 2,
        ])->assertStatus(200);

        $course->refresh();
        $this->assertEquals(42, $course->quota);
        $this->assertEquals(42, $course->enrolled);

        $req1->refresh();
        $req2->refresh();
        $req3->refresh();
        $this->assertEquals('approved_quota', $req1->kaprodi_decision);
        $this->assertEquals('approved_quota', $req2->kaprodi_decision);
        $this->assertEquals('pending', $req3->kaprodi_decision);

        $krs1 = StudentKrs::where('user_id', $student1->id)->firstOrFail();
        $krs2 = StudentKrs::where('user_id', $student2->id)->firstOrFail();
        $krs3 = StudentKrs::firstOrCreate(['user_id' => $student3->id], ['status' => 'draft']);
        $this->assertDatabaseHas('krs_items', ['student_krs_id' => $krs1->id, 'course_id' => $course->id]);
        $this->assertDatabaseHas('krs_items', ['student_krs_id' => $krs2->id, 'course_id' => $course->id]);
        $this->assertDatabaseMissing('krs_items', ['student_krs_id' => $krs3->id, 'course_id' => $course->id]);

        // 3. Jika ada 1 kursi kosong (mis. student1 membatalkan kelas) sementara student3 masih di waiting list,
        // mahasiswa yang tidak masuk waiting list tidak boleh mendahului student3
        $this->actingAs($student1)->postJson('/student/remove-course', [
            'course_id' => $course->id,
        ])->assertStatus(200);

        $this->actingAs($nonWaitingStudent)->postJson('/student/add-course', [
            'course_id' => $course->id,
        ])->assertStatus(422)->assertJsonFragment(['error_type' => 'waiting_list_priority']);

        // 4. Kaprodi menambah +1 kursi lagi -> student3 otomatis masuk kelas
        $this->actingAs($kaprodi)->postJson("/kaprodi/evaluate-quota/{$req3->id}", [
            'action' => 'tambah_kuota',
            'add_quota' => 1,
        ])->assertStatus(200);

        $req3->refresh();
        $this->assertEquals('approved_quota', $req3->kaprodi_decision);
        $this->assertDatabaseHas('krs_items', ['student_krs_id' => $krs3->id, 'course_id' => $course->id]);
    }

    public function test_waiting_list_rejects_and_suggests_available_non_clashing_parallel_class(): void
    {
        $studentNoClash = User::where('email', '240411100209@student.trunojoyo.ac.id')->firstOrFail(); // M. Fatihul Umam (KRS kosong)
        $studentWithClash = User::where('email', '240411100119@student.trunojoyo.ac.id')->firstOrFail(); // Ali Murtadho

        // MK02 penuh (40/40), tambahkan kelas paralel MK02-C pada Jumat 13:00-15:30 dengan kuota tersedia
        $fullAi = Course::findOrFail('MK02');
        $parallelAi = Course::create([
            'id' => 'MK02-C',
            'code' => $fullAi->code,
            'name' => $fullAi->name,
            'sks' => $fullAi->sks,
            'kelas' => 'IF 7C',
            'semester' => 5,
            'day' => 'Jumat',
            'time_start' => '13:00',
            'time_end' => '15:30',
            'schedule' => 'Jumat, 13.00 - 15.30 WIB',
            'room' => 'R. Gedung F-301',
            'lecturer' => $fullAi->lecturer,
            'enrolled' => 5,
            'quota' => 40,
            'is_mandatory' => 1,
            'prerequisite_course_code' => $fullAi->prerequisite_course_code,
            'prerequisite_course_name' => $fullAi->prerequisite_course_name,
        ]);

        // 1. Mahasiswa yang belum mengambil MK09 (15/40 tersedia) ditolak masuk waiting list
        $this->actingAs($studentNoClash)->postJson('/student/quota-request', [
            'course_id' => 'MK09',
            'urgency' => 'Wajib Semester 5',
            'notes' => 'Mencoba waiting list padahal kuota tersedia.',
        ])->assertStatus(422)->assertJsonFragment(['error_type' => 'course_still_available']);

        // 2. Mahasiswa tanpa bentrok jadwal Jumat 13:00-15:30 ditolak masuk waiting list MK02 & disarankan MK02-C
        $rejectRes = $this->actingAs($studentNoClash)->postJson('/student/quota-request', [
            'course_id' => 'MK02',
            'urgency' => 'Wajib Semester 5',
            'notes' => 'Ingin ikut kelas IF 7B.',
        ]);
        $rejectRes->assertStatus(422)
            ->assertJsonFragment(['error_type' => 'alternative_class_available'])
            ->assertJsonFragment(['id' => 'MK02-C', 'kelas' => 'IF 7C']);

        // 3. Mahasiswa yang jadwal Jumat 13:00-15:30 sudah bentrok (ambil MK15 pada jam yang sama) tetap boleh masuk waiting list MK02
        $this->actingAs($studentWithClash)->postJson('/student/add-course', [
            'course_id' => 'MK15', // Jumat 13:00-15:30
        ])->assertStatus(200);

        $this->actingAs($studentWithClash)->postJson('/student/quota-request', [
            'course_id' => 'MK02',
            'urgency' => 'Wajib Semester 5',
            'notes' => 'Kelas paralel IF 7C bentrok dengan MK15 pada hari Jumat.',
        ])->assertStatus(200);

        // 4. Jika MK02-C juga penuh (40/40), mahasiswa tanpa bentrok sekarang diizinkan masuk waiting list MK02
        $parallelAi->update(['enrolled' => 40]);
        $this->actingAs($studentNoClash)->postJson('/student/quota-request', [
            'course_id' => 'MK02',
            'urgency' => 'Wajib Semester 5',
            'notes' => 'Semua kelas MK02 penuh, mohon tambah kuota.',
        ])->assertStatus(200);
    }

    public function test_course_semester_package_creation_and_student_package_switching(): void
    {
        $kaprodi = User::where('email', 'kaprodi.informatika@trunojoyo.ac.id')->firstOrFail();
        $student = User::where('email', '240411100209@student.trunojoyo.ac.id')->firstOrFail(); // M. Fatihul Umam (Sem 5)

        // 1. Form tambah MK Kaprodi memiliki field Paket Semester
        $kpPage = $this->actingAs($kaprodi)->get('/kaprodi/jadwal-mata-kuliah');
        $kpPage->assertStatus(200)
            ->assertSee('id="addMkSemester"', false)
            ->assertSee('Paket Semester 1')
            ->assertSee('Paket Semester 3')
            ->assertSee('Paket Semester 5');

        // 2. Kaprodi menambahkan mata kuliah baru ke Paket Semester 3
        $this->actingAs($kaprodi)->postJson('/kaprodi/store-course', [
            'id' => 'MK33',
            'code' => 'IF24333',
            'name' => 'Pemrograman Berbasis Objek Lanjut',
            'semester' => 3,
            'sks' => 3,
            'kelas' => 'IF 3C',
            'day' => 'Rabu',
            'time_start' => '13:00',
            'time_end' => '15:30',
            'room' => 'R. Gedung F-302',
            'lecturer' => 'Achmad Jauhari ST., M.Kom.',
            'quota' => 40,
            'is_mandatory' => 1,
        ])->assertStatus(200);

        $this->assertDatabaseHas('courses', [
            'id' => 'MK33',
            'semester' => 3,
        ]);

        // 3. Halaman KRS mahasiswa menampilkan daftar paket terbuka tanpa dropdown Paket Mata Kuliah
        $krsDefault = $this->actingAs($student)->get('/mahasiswa/krs-reguler');
        $krsDefault->assertStatus(200)
            ->assertDontSee('id="coursePackageFilter"', false)
            ->assertSee('id="activeCoursePackage"', false)
            ->assertSee('Paket Semester 1')
            ->assertSee('Paket Semester 3')
            ->assertSee('Paket Semester 5')
            ->assertSee('data-semester="3"', false)
            ->assertSee('data-semester="5"', false);

        // 4. Mahasiswa semester 5 bisa membuka Paket Semester 3 dan mengambil MK di dalamnya
        $krsPkg3 = $this->actingAs($student)->get('/mahasiswa/krs-reguler?paket=3');
        $krsPkg3->assertStatus(200)
            ->assertSee('Pemrograman Berbasis Objek Lanjut')
            ->assertSee('Basis Data 1');

        $this->actingAs($student)->postJson('/student/add-course', [
            'course_id' => 'MK33',
        ])->assertStatus(200)->assertJson(['success' => true]);
    }

    public function test_prerequisite_field_and_passed_course_enforcement_scenarios(): void
    {
        $kaprodi = User::where('email', 'kaprodi.informatika@trunojoyo.ac.id')->firstOrFail();
        $student = User::where('email', '240411100157@student.trunojoyo.ac.id')->firstOrFail(); // Ahmad (Sem 5)

        // 1. Form tambah MK menampilkan field input Mata Kuliah Prasyarat (opsional)
        $kpPage = $this->actingAs($kaprodi)->get('/kaprodi/jadwal-mata-kuliah');
        $kpPage->assertStatus(200)
            ->assertSee('id="addMkPrerequisite"', false)
            ->assertSee('Tanpa Prasyarat');

        // 2. Skenario bawaan: MK26 (Paket Sem 7) mensyaratkan IF24502 (belum lulus) -> ditolak, MK27 tanpa prasyarat -> lolos
        $this->actingAs($student)->postJson('/student/add-course', [
            'course_id' => 'MK26',
        ])->assertStatus(422)->assertJsonFragment(['error_type' => 'prerequisite_not_met']);

        $this->actingAs($student)->postJson('/student/add-course', [
            'course_id' => 'MK27',
        ])->assertStatus(200)->assertJson(['success' => true]);

        // 3. Kaprodi menambah MK71 dengan prasyarat mata kuliah yang belum lulus (IF24509) -> mahasiswa ditolak
        $this->actingAs($kaprodi)->postJson('/kaprodi/store-course', [
            'id' => 'MK71',
            'code' => 'IF24771',
            'name' => 'Arsitektur Cloud Lanjut',
            'semester' => 7,
            'sks' => 3,
            'kelas' => 'IF 7A',
            'day' => 'Selasa',
            'time_start' => '10:00',
            'time_end' => '12:30',
            'room' => 'R. Gedung F-302',
            'lecturer' => 'Dr. Kautsar Sophan ST., MT.',
            'quota' => 35,
            'is_mandatory' => 0,
            'prerequisite_course_code' => 'IF24509',
            'prerequisite_course_name' => 'Cloud Computing & Arsitektur Terdistribusi',
        ])->assertStatus(200);

        $this->actingAs($student)->postJson('/student/add-course', [
            'course_id' => 'MK71',
        ])->assertStatus(422)->assertJsonFragment(['error_type' => 'prerequisite_not_met']);

        // 4. Kaprodi menambah MK72 dengan prasyarat MK yang sudah lulus (IF24101) -> mahasiswa bisa mengambil
        $this->actingAs($kaprodi)->postJson('/kaprodi/store-course', [
            'id' => 'MK72',
            'code' => 'IF24772',
            'name' => 'Pemrograman Kompetitif',
            'semester' => 7,
            'sks' => 2,
            'kelas' => 'IF 7A',
            'day' => 'Rabu',
            'time_start' => '08:00',
            'time_end' => '09:40',
            'room' => 'R. Gedung F-302',
            'lecturer' => 'Achmad Jauhari ST., M.Kom.',
            'quota' => 35,
            'is_mandatory' => 0,
            'prerequisite_course_code' => 'IF24101',
        ])->assertStatus(200);

        $this->actingAs($student)->postJson('/student/add-course', [
            'course_id' => 'MK72',
        ])->assertStatus(200)->assertJson(['success' => true]);

        // 5. Kaprodi menambah MK73 dengan field prasyarat dikosongkan -> langsung bisa diambil
        $this->actingAs($kaprodi)->postJson('/kaprodi/store-course', [
            'id' => 'MK73',
            'code' => 'IF24773',
            'name' => 'Kewirausahaan Digital',
            'semester' => 7,
            'sks' => 2,
            'kelas' => 'IF 7A',
            'day' => 'Kamis',
            'time_start' => '15:30',
            'time_end' => '17:10',
            'room' => 'R. Gedung F-302',
            'lecturer' => 'Hermawan ST., M.Kom.',
            'quota' => 35,
            'is_mandatory' => 0,
            'prerequisite_course_code' => '',
            'prerequisite_course_name' => '',
        ])->assertStatus(200);

        $this->assertDatabaseHas('courses', [
            'id' => 'MK73',
            'prerequisite_course_code' => null,
            'prerequisite_course_name' => null,
        ]);

        $this->actingAs($student)->postJson('/student/add-course', [
            'course_id' => 'MK73',
        ])->assertStatus(200)->assertJson(['success' => true]);
    }

    public function test_student_with_mbkm_application_cannot_take_regular_krs(): void
    {
        $mbkmStudent = User::where('email', '240411100137@student.trunojoyo.ac.id')->firstOrFail(); // Deo Candra (pending MBKM)
        $dosen = User::where('email', 'rika.yunitarini@trunojoyo.ac.id')->firstOrFail();

        // 1. Mahasiswa yang sudah mengajukan MBKM tidak bisa mengambil MK KRS Reguler maupun Waiting List Reguler
        $this->actingAs($mbkmStudent)->postJson('/student/add-course', [
            'course_id' => 'MK09',
        ])->assertStatus(422)->assertJsonFragment(['error_type' => 'mbkm_active']);

        $this->actingAs($mbkmStudent)->postJson('/student/quota-request', [
            'course_id' => 'MK03',
            'urgency' => 'Wajib',
            'notes' => 'Mencoba waiting list reguler padahal sudah ajukan MBKM.',
        ])->assertStatus(422)->assertJsonFragment(['error_type' => 'mbkm_active']);

        // Halaman KRS reguler menampilkan pesan penonaktifan
        $krsPage = $this->actingAs($mbkmStudent)->get('/mahasiswa/krs-reguler');
        $krsPage->assertStatus(200)
            ->assertSee('Anda sudah mengajukan KRS Jalur MBKM');

        // 2. Jika pengajuan MBKM ditolak, mahasiswa dapat mengambil KRS reguler kembali
        $mbkm = MbkmApplication::where('user_id', $mbkmStudent->id)->firstOrFail();
        $this->actingAs($dosen)->postJson("/advisor/mbkm/{$mbkm->id}", [
            'action' => 'tolak',
            'note' => 'LoA belum sesuai.',
        ])->assertStatus(200);

        $this->actingAs($mbkmStudent)->postJson('/student/add-course', [
            'course_id' => 'MK09',
        ])->assertStatus(200)->assertJson(['success' => true]);

        // 3. Jika mengajukan ulang MBKM, draf KRS reguler dibersihkan dan KRS reguler terkunci kembali
        $this->actingAs($mbkmStudent)->postJson('/student/submit-mbkm', [
            'program_name' => 'Magang Bersertifikat MSIB',
            'mitra' => 'PT Telkom Indonesia',
            'duration' => '1 Semester',
        ])->assertStatus(200);

        $this->actingAs($mbkmStudent)->postJson('/student/add-course', [
            'course_id' => 'MK09',
        ])->assertStatus(422)->assertJsonFragment(['error_type' => 'mbkm_active']);
    }

    public function test_mbkm_conversion_has_20_options_of_2_to_3_sks_and_enforces_max_20_sks(): void
    {
        $catalog = MbkmApplication::conversionCatalog();
        $this->assertCount(20, $catalog);
        foreach ($catalog as $item) {
            $this->assertGreaterThanOrEqual(2, $item['sks']);
            $this->assertLessThanOrEqual(3, $item['sks']);
        }

        $student = User::where('email', '240411100209@student.trunojoyo.ac.id')->firstOrFail();

        // 1. Halaman jalur MBKM menampilkan ke-20 opsi mata kuliah konversi
        $mbkmPage = $this->actingAs($student)->get('/mahasiswa/jalur-mbkm');
        $mbkmPage->assertStatus(200)
            ->assertSee('Maksimal 20 SKS')
            ->assertSee('MBKM501')
            ->assertSee('MBKM520');

        // 2. Pilihan kosong ditolak (422)
        $this->actingAs($student)->postJson('/student/submit-mbkm', [
            'program_name' => 'Magang MSIB',
            'mitra' => 'PT Telkom',
            'duration' => '1 Semester',
            'converted_codes' => [],
        ])->assertStatus(422);

        // 3. Pilihan melebihi 20 SKS (7 x 3 SKS = 21 SKS) ditolak (422)
        $this->actingAs($student)->postJson('/student/submit-mbkm', [
            'program_name' => 'Magang MSIB',
            'mitra' => 'PT Telkom',
            'duration' => '1 Semester',
            'converted_codes' => ['MBKM501', 'MBKM502', 'MBKM503', 'MBKM506', 'MBKM507', 'MBKM508', 'MBKM509'],
        ])->assertStatus(422)->assertJsonFragment(['error_type' => 'mbkm_sks_limit_exceeded']);

        // 4. Pilihan valid <= 20 SKS (3+3+3+3+3+3+2 = 20 SKS) berhasil disimpan
        $validCodes = ['MBKM507', 'MBKM508', 'MBKM509', 'MBKM510', 'MBKM511', 'MBKM515', 'MBKM519'];
        $this->actingAs($student)->postJson('/student/submit-mbkm', [
            'program_name' => 'Bangkit Academy',
            'mitra' => 'Google / GoTo',
            'duration' => '1 Semester',
            'converted_codes' => $validCodes,
        ])->assertStatus(200);

        $app = MbkmApplication::where('user_id', $student->id)->firstOrFail();
        $this->assertEquals(20, collect($app->converted_courses)->sum('sks'));
        $this->assertCount(7, $app->converted_courses);
    }

    public function test_monitoring_kuota_moved_from_dosen_to_kaprodi_only(): void
    {
        $dosen = User::where('email', 'rika.yunitarini@trunojoyo.ac.id')->firstOrFail();
        $kaprodi = User::where('email', 'kaprodi.informatika@trunojoyo.ac.id')->firstOrFail();
        $admin = User::where('email', 'admin.informatika@trunojoyo.ac.id')->firstOrFail();

        // Dosen Wali tidak lagi memiliki menu & akses Monitoring Kuota
        $this->actingAs($dosen)->get('/dosen-wali/monitoring-kuota')->assertStatus(404);
        $this->actingAs($dosen)->get('/kaprodi/monitoring-kuota')->assertStatus(403);
        $this->actingAs($dosen)->get('/dosen-wali/antrean-validasi')
            ->assertStatus(200)
            ->assertDontSee('dsnNavBtn_monitoring');

        // Kaprodi dan Admin memiliki akses penuh ke Monitoring Kuota
        $this->actingAs($kaprodi)->get('/kaprodi/monitoring-kuota')
            ->assertStatus(200)
            ->assertSee('Monitoring Kapasitas Kelas')
            ->assertSee('kpNavBtn_monitoring');
        $this->actingAs($admin)->get('/admin/monitoring-kuota')
            ->assertStatus(200)
            ->assertSee('Monitoring Kapasitas Kelas');
    }

    public function test_quota_evaluation_extreme_waiting_list_lecturer_willingness_and_non_extreme_redirect(): void
    {
        $kaprodi = User::where('email', 'kaprodi.informatika@trunojoyo.ac.id')->firstOrFail();

        // 1. Seeded MK02 memiliki 2 antrean pending (< threshold 3 => Tidak Ekstrem)
        $nonExtremeReq = QuotaRequest::where('course_id', 'MK02')
            ->where('kaprodi_decision', 'pending')
            ->firstOrFail();

        // Tidak boleh buka kelas paralel saat waiting list tidak ekstrem
        $this->actingAs($kaprodi)->postJson("/kaprodi/evaluate-quota/{$nonExtremeReq->id}", [
            'action' => 'buka_paralel',
            'lecturer_willing' => true,
        ])->assertStatus(422)
          ->assertJsonFragment(['error_type' => 'waiting_list_not_extreme']);

        // Waiting list tidak ekstrem -> diarahkan mengambil mata kuliah lain yang masih tersedia
        $redirectRes = $this->actingAs($kaprodi)->postJson("/kaprodi/evaluate-quota/{$nonExtremeReq->id}", [
            'action' => 'arahkan_mk_lain',
        ]);
        $redirectRes->assertStatus(200)
            ->assertJson(['success' => true]);
        $this->assertNotEmpty($redirectRes->json('alternative_courses'));

        $nonExtremeReq->refresh();
        $this->assertEquals('rejected', $nonExtremeReq->kaprodi_decision);
        $this->assertEquals('arahkan_mk_lain', $nonExtremeReq->action_type);
        $this->assertStringContainsString('diarahkan untuk mengambil mata kuliah lain', $nonExtremeReq->kaprodi_response_note);

        // 2. Simulasikan kondisi waiting list ekstrem (>= 3 antrean) pada MK03 (Keamanan Informasi, 40/40)
        $students = [
            User::where('email', '240411100157@student.trunojoyo.ac.id')->firstOrFail(),
            User::where('email', '240411100119@student.trunojoyo.ac.id')->firstOrFail(),
            User::where('email', '240411100131@student.trunojoyo.ac.id')->firstOrFail(),
        ];

        $createdIds = [];
        foreach ($students as $st) {
            $res = $this->actingAs($st)->postJson('/student/quota-request', [
                'course_id' => 'MK03',
                'urgency' => 'Wajib Semester Ini',
                'notes' => 'Lonjakan ekstrem peminat Keamanan Informasi.',
            ]);
            $res->assertStatus(200);
            $createdIds[] = $res->json('quota_request.id');
        }

        $extremeReqId = $createdIds[0];

        // 2a. Jika belum ada dosen yang bersedia, pembukaan kelas paralel ditolak (422)
        $this->actingAs($kaprodi)->postJson("/kaprodi/evaluate-quota/{$extremeReqId}", [
            'action' => 'buka_paralel',
            'lecturer_willing' => false,
        ])->assertStatus(422)
          ->assertJsonFragment(['error_type' => 'no_willing_lecturer']);

        // 2b. Jika dosen atau ruangan bentrok di jadwal paralel, muncul notifikasi bentrok (422)
        // MK01 ada di Senin 07:30-10:00 R. Gedung F-301 oleh Prof. Dr. Arik Kurniawati
        $mk01 = Course::findOrFail('MK01');
        $this->actingAs($kaprodi)->postJson("/kaprodi/evaluate-quota/{$extremeReqId}", [
            'action' => 'buka_paralel',
            'lecturer_willing' => true,
            'parallel_class' => 'IF 7C',
            'parallel_day' => $mk01->day,
            'parallel_time_start' => $mk01->time_start,
            'parallel_time_end' => $mk01->time_end,
            'parallel_room' => $mk01->room,
            'parallel_lecturer_id' => $mk01->lecturer_id,
        ])->assertStatus(422)
          ->assertJsonFragment([
              'error_type' => 'schedule_conflict',
              'room_conflict' => true,
              'lecturer_conflict' => true,
          ])
          ->assertJsonPath('notification.title', 'Notifikasi Bentrok Jadwal Kelas Baru');

        // 2c. Dengan waiting list ekstrem + dosen bersedia + slot/ruang/dosen tidak bentrok => berhasil buka kelas paralel!
        $freeLecturer = \App\Models\Lecturer::where('name', 'Fika Hastarita Rachman ST., M.Eng.')->firstOrFail();
        $openRes = $this->actingAs($kaprodi)->postJson("/kaprodi/evaluate-quota/{$extremeReqId}", [
            'action' => 'buka_paralel',
            'lecturer_willing' => true,
            'parallel_class' => 'IF 7C',
            'add_quota' => 40,
            'parallel_day' => 'Jumat',
            'parallel_time_start' => '13:00',
            'parallel_time_end' => '15:30',
            'parallel_room' => 'R. Gedung F-301',
            'parallel_lecturer_id' => $freeLecturer->id,
        ]);
        $openRes->assertStatus(200)->assertJson(['success' => true]);

        $this->assertDatabaseHas('courses', [
            'id' => 'MK03-C',
            'kelas' => 'IF 7C',
            'lecturer_id' => $freeLecturer->id,
        ]);
        $this->assertEquals('approved_parallel', QuotaRequest::findOrFail($extremeReqId)->kaprodi_decision);
    }

    public function test_store_course_detects_lecturer_and_room_conflicts_with_notifications(): void
    {
        $kaprodi = User::where('email', 'kaprodi.informatika@trunojoyo.ac.id')->firstOrFail();
        $mk01 = Course::findOrFail('MK01'); // Senin 07:30-10:00, R. Gedung F-301, Prof. Dr. Arik

        // 1. Ruangan bebas (Lab Jaringan), tetapi Dosen Pengampu bentrok (Prof. Arik mengajar MK01 pada Senin 07:30-10:00)
        $lecConflictRes = $this->actingAs($kaprodi)->postJson('/kaprodi/store-course', [
            'id' => 'MK_LEC_CLASH',
            'code' => 'IF24991',
            'name' => 'Sistem Cerdas Uji Dosen',
            'sks' => 3,
            'semester' => 5,
            'kelas' => 'IF 7Z',
            'day' => $mk01->day,
            'time_start' => '08:00',
            'time_end' => '10:30',
            'room' => 'Lab Jaringan Komputer (Perluasan Ruang)',
            'lecturer_id' => $mk01->lecturer_id,
            'quota' => 40,
            'is_mandatory' => true,
        ]);

        $lecConflictRes->assertStatus(422)
            ->assertJsonFragment([
                'success' => false,
                'error_type' => 'lecturer_conflict',
                'room_conflict' => false,
                'lecturer_conflict' => true,
            ])
            ->assertJsonPath('notification.title', 'Notifikasi Bentrok Jadwal Kelas Baru');
        $this->assertNotEmpty($lecConflictRes->json('available_lecturers'));

        $this->assertDatabaseHas('activity_logs', [
            'title' => 'Notifikasi Bentrok Jadwal Kelas Baru',
            'badge_type' => 'danger',
        ]);

        // 2. Keduanya bentrok (Ruangan MK01 dan Dosen MK01 bentrok sekaligus)
        $bothConflictRes = $this->actingAs($kaprodi)->postJson('/kaprodi/store-course', [
            'id' => 'MK_BOTH_CLASH',
            'code' => 'IF24992',
            'name' => 'Uji Bentrok Ruangan & Dosen',
            'sks' => 3,
            'semester' => 5,
            'kelas' => 'IF 7Z',
            'day' => $mk01->day,
            'time_start' => $mk01->time_start,
            'time_end' => $mk01->time_end,
            'room' => $mk01->room,
            'lecturer_id' => $mk01->lecturer_id,
            'quota' => 40,
            'is_mandatory' => true,
        ]);

        $bothConflictRes->assertStatus(422)
            ->assertJsonFragment([
                'error_type' => 'schedule_conflict',
                'room_conflict' => true,
                'lecturer_conflict' => true,
            ]);
        $this->assertNotEmpty($bothConflictRes->json('available_rooms'));
        $this->assertNotEmpty($bothConflictRes->json('available_lecturers'));

        // 3. Dosen tersedia + Ruangan tersedia => berhasil disimpan
        $freeLecturer = \App\Models\Lecturer::where('id', '!=', $mk01->lecturer_id)
            ->where('name', 'Fika Hastarita Rachman ST., M.Eng.')
            ->firstOrFail();

        $okRes = $this->actingAs($kaprodi)->postJson('/kaprodi/store-course', [
            'id' => 'MK_VALID_NEW',
            'code' => 'IF24993',
            'name' => 'Pemrograman Paralel Lanjut',
            'sks' => 3,
            'semester' => 5,
            'kelas' => 'IF 7Z',
            'day' => 'Jumat',
            'time_start' => '13:00',
            'time_end' => '15:30',
            'room' => 'R. Gedung F-301',
            'lecturer_id' => $freeLecturer->id,
            'quota' => 40,
            'is_mandatory' => false,
        ]);

        $okRes->assertStatus(200)->assertJson(['success' => true]);
    }
}
