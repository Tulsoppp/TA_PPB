<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\StudentController;
use App\Http\Controllers\AdvisorController;
use App\Http\Controllers\KaprodiController;
use App\Http\Controllers\SimulationController;

// Root & Authentication Routes
Route::get('/', function () {
    return auth()->check()
        ? redirect()->to(DashboardController::homeUrlFor(auth()->user()))
        : redirect()->route('login');
});

Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');
Route::post('/quick-login', [AuthController::class, 'quickLogin'])->name('login.quick');
Route::match(['get', 'post'], '/logout', [AuthController::class, 'logout'])->name('logout');

// Authenticated Routes
Route::middleware('auth')->group(function () {
    // Backward-compatible entry point that redirects to the role-specific informative URL
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // =========================================================================
    // PORTAL MAHASISWA (Informative Page Routes)
    // =========================================================================
    Route::middleware('role:mahasiswa')->prefix('mahasiswa')->name('mahasiswa.')->group(function () {
        Route::get('/', fn () => redirect()->route('mahasiswa.beranda'));
        Route::get('/beranda', [StudentController::class, 'beranda'])->name('beranda');
        Route::get('/krs-reguler', [StudentController::class, 'krsReguler'])->name('krs');
        Route::get('/jalur-mbkm', [StudentController::class, 'jalurMbkm'])->name('mbkm');
        Route::get('/perwalian-bimbingan', [StudentController::class, 'perwalian'])->name('perwalian');
        Route::get('/permintaan-kuota', [StudentController::class, 'permintaanKuota'])->name('kuota');
        Route::get('/cetak-krs', [StudentController::class, 'cetakKrs'])->name('cetak');
        Route::get('/cetak-krs/dokumen', [StudentController::class, 'printKrs'])->name('dokumen_krs');
        Route::get('/cetak-form-bimbingan/dokumen', [StudentController::class, 'printFormBimbingan'])->name('dokumen_bimbingan');
    });

    // Mahasiswa Action Endpoints (BPMN: Lane Mahasiswa)
    Route::middleware('role:mahasiswa')->prefix('student')->name('student.')->group(function () {
        Route::post('/add-course', [StudentController::class, 'addCourse'])->name('add_course');
        Route::post('/remove-course', [StudentController::class, 'removeCourse'])->name('remove_course');
        Route::post('/submit-krs', [StudentController::class, 'submitKrs'])->name('submit_krs');
        Route::post('/cancel-krs', [StudentController::class, 'cancelKrs'])->name('cancel_krs');
        Route::post('/quota-request', [StudentController::class, 'submitQuotaRequest'])->name('quota_request');
        Route::post('/submit-mbkm', [StudentController::class, 'submitMbkm'])->name('submit_mbkm');
        Route::post('/form-bimbingan', [StudentController::class, 'updateFormBimbingan'])->name('form_bimbingan');
        Route::get('/print-krs', [StudentController::class, 'printKrs'])->name('print_krs');
        Route::get('/print-form-bimbingan', [StudentController::class, 'printFormBimbingan'])->name('print_form_bimbingan');
    });

    // =========================================================================
    // PORTAL DOSEN WALI (Informative Page Routes)
    // =========================================================================
    Route::middleware('role:dosen_wali')->prefix('dosen-wali')->name('dosen.')->group(function () {
        Route::get('/', fn () => redirect()->route('dosen.antrean'));
        Route::get('/antrean-validasi', [AdvisorController::class, 'antreanValidasi'])->name('antrean');
        Route::get('/pemeriksaan-form', [AdvisorController::class, 'pemeriksaanForm'])->name('bimbingan');
        Route::get('/jadwal-perwalian', [AdvisorController::class, 'jadwalPerwalian'])->name('schedule');
        Route::get('/persetujuan-mbkm', [AdvisorController::class, 'persetujuanMbkm'])->name('mbkm');
    });

    // Dosen Wali Action Endpoints (BPMN: Lane Dosen Wali)
    Route::middleware('role:dosen_wali')->prefix('advisor')->name('advisor.')->group(function () {
        Route::post('/schedule', [AdvisorController::class, 'saveSchedule'])->name('save_schedule');
        Route::post('/schedule/{schedule}/deactivate', [AdvisorController::class, 'deactivateSchedule'])->name('deactivate_schedule');
        Route::get('/student/{student}', [AdvisorController::class, 'getStudentKrs'])->name('get_student');
        Route::post('/verify-document/{student}', [AdvisorController::class, 'verifyBimbinganDocument'])->name('verify_document');
        Route::post('/approve/{student}', [AdvisorController::class, 'approveKrs'])->name('approve');
        Route::post('/revision/{student}', [AdvisorController::class, 'revisionKrs'])->name('revision');
        Route::post('/mbkm/{mbkm}', [AdvisorController::class, 'validateMbkm'])->name('validate_mbkm');
    });

    // =========================================================================
    // PORTAL KAPRODI (Informative Page Routes + Actions)
    // =========================================================================
    Route::middleware('role:kaprodi,admin')->prefix('kaprodi')->name('kaprodi.')->group(function () {
        Route::get('/', fn () => redirect()->route('kaprodi.kuota'));
        Route::get('/evaluasi-kuota', [KaprodiController::class, 'evaluasiKuota'])->name('kuota');
        Route::get('/validasi-mbkm', [KaprodiController::class, 'validasiMbkm'])->name('mbkm');
        Route::get('/kendali-masa-krs', [KaprodiController::class, 'kendaliMasaKrs'])->name('masa_krs');
        Route::get('/jadwal-mata-kuliah', [KaprodiController::class, 'jadwalMataKuliah'])->name('jadwal_mk');
        Route::get('/distribusi-ruangan', [KaprodiController::class, 'distribusiRuangan'])->name('ruangan');
        Route::get('/monitoring-kuota', [KaprodiController::class, 'monitoringKuota'])->name('monitoring');
    });

    Route::prefix('kaprodi')->name('kaprodi.')->group(function () {
        Route::post('/toggle-krs', [KaprodiController::class, 'toggleMasaKrs'])->name('toggle_krs');
        Route::post('/store-course', [KaprodiController::class, 'storeCourse'])->name('store_course');
        Route::post('/evaluate-quota/{quotaRequest}', [KaprodiController::class, 'evaluateQuota'])->name('evaluate_quota');
        Route::post('/validate-mbkm/{mbkm}', [KaprodiController::class, 'validateMbkm'])->name('validate_mbkm');
    });

    // =========================================================================
    // PORTAL ADMIN (Informative Page Routes + Actions)
    // =========================================================================
    Route::middleware('role:admin,kaprodi')->prefix('admin')->name('admin.')->group(function () {
        Route::get('/', fn () => redirect()->route('admin.masa_krs'));
        Route::get('/kendali-masa-krs', [KaprodiController::class, 'kendaliMasaKrs'])->name('masa_krs');
        Route::get('/evaluasi-kuota', [KaprodiController::class, 'evaluasiKuota'])->name('kuota');
        Route::get('/validasi-mbkm', [KaprodiController::class, 'validasiMbkm'])->name('mbkm');
        Route::get('/jadwal-mata-kuliah', [KaprodiController::class, 'jadwalMataKuliah'])->name('jadwal_mk');
        Route::get('/distribusi-ruangan', [KaprodiController::class, 'distribusiRuangan'])->name('ruangan');
        Route::get('/monitoring-kuota', [KaprodiController::class, 'monitoringKuota'])->name('monitoring');
    });

    Route::prefix('admin')->name('admin.')->group(function () {
        Route::post('/toggle-krs', [KaprodiController::class, 'toggleMasaKrs'])->name('toggle_krs');
        Route::post('/store-course', [KaprodiController::class, 'storeCourse'])->name('store_course');
        Route::post('/execute-quota', function (\Illuminate\Http\Request $request) {
            $qr = \App\Models\QuotaRequest::where('course_id', $request->course_id)->first();
            if ($qr) {
                return app(KaprodiController::class)->evaluateQuota($request, $qr);
            }
            return response()->json(['success' => false, 'message' => 'Request not found'], 404);
        })->name('execute_quota');
    });

    // Simulation Reset
    Route::post('/simulation/reset', [SimulationController::class, 'reset'])->name('simulation.reset');
});
