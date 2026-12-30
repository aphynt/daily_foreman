<?php

use App\Http\Controllers\Produksi\AlatSupportController;
use App\Http\Controllers\Produksi\BBCatatanPengawasController;
use App\Http\Controllers\Produksi\BBLoadingPointController;
use App\Http\Controllers\Produksi\BBUnitSupportController;
use App\Http\Controllers\Produksi\CatatanPengawasController;
use App\Http\Controllers\Produksi\FormPengawasBatuBaraController;
use App\Http\Controllers\Produksi\FormPengawasController;
use App\Http\Controllers\Produksi\FormPengawasNewController;
use App\Http\Controllers\Produksi\FormPengawasSAPController;
use App\Http\Controllers\Produksi\FrontLoadingController;
use App\Http\Controllers\Produksi\JobPendingController;
use App\Http\Controllers\Produksi\KKHController;
use App\Http\Controllers\Produksi\KLKHBatuBaraController;
use App\Http\Controllers\Produksi\KLKHDisposalController;
use App\Http\Controllers\Produksi\KLKHHaulRoadController;
use App\Http\Controllers\Produksi\KLKHLoadingPointController;
use App\Http\Controllers\Produksi\KLKHLumpurController;
use App\Http\Controllers\Produksi\KLKHOGSController;
use App\Http\Controllers\Produksi\KLKHSimpangEmpatController;
use App\Http\Controllers\Produksi\LaporanKataSandiController;
use App\Http\Controllers\Produksi\MonitoringLaporanKerjaKLKHController;
use App\Http\Controllers\Produksi\MonitoringPayloadController;
use App\Http\Controllers\Produksi\P2HController;
use App\Http\Controllers\Produksi\PayloadRitationController;
use App\Http\Controllers\Produksi\PengawasPitstopController;
use App\Http\Controllers\Produksi\PengawasProduksiPitstopController;
use App\Http\Controllers\Produksi\ProductionController;
use App\Http\Controllers\Produksi\RosterKerjaController;
use App\Http\Controllers\Produksi\SOPProduksiController;
use App\Http\Controllers\Produksi\VerifikasiKLKHController;
use App\Http\Controllers\Produksi\MatchingFleetController;


use App\Http\Controllers\Engineering\StagingPlanController;
use App\Http\Controllers\TrainingCenter\DiggibilityController;

use App\Http\Controllers\IT\KLKHITController;

use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;

use App\Http\Controllers\HazardReportController;
use App\Http\Controllers\InspeksiTidakTerencanaController;
use App\Http\Controllers\LogController;
use App\Http\Controllers\MappingRouteController;
use App\Http\Controllers\OprAssigntmentController;

use App\Http\Controllers\PermissionController;
use App\Http\Controllers\Produksi\JobPendingProduksiController;
use App\Http\Controllers\Produksi\RosterKerjaProduksiController;

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ReferenceController;

use App\Http\Controllers\Safety\ERTController;
use App\Http\Controllers\Safety\PatrolController;
use App\Http\Controllers\Safety\InspeksiDisposalController;
use App\Http\Controllers\Safety\InspeksiJalanTambangController;
use App\Http\Controllers\Safety\InspeksiOGSController;
use App\Http\Controllers\Safety\InspeksiSlurryPumpController;
use App\Http\Controllers\Safety\InspeksiFrontLoadingController;
use App\Http\Controllers\Safety\InspeksiWorkshopController;
use App\Http\Controllers\Safety\InspeksiMessMalamController;
use App\Http\Controllers\Safety\InspeksiRuangOfficeController;
use App\Http\Controllers\Safety\InspeksiFuelSkidController;
use App\Http\Controllers\Safety\InspeksiTPSLimbahB3Controller;
use App\Http\Controllers\Safety\InspeksiGudangB3Controller;
use App\Http\Controllers\Safety\InspeksiTempatBBCController;
use App\Http\Controllers\Safety\InspeksiPitStopController;
use App\Http\Controllers\Safety\InspeksiPengangkutanLumpurController;
use App\Http\Controllers\Safety\InspeksiPenimbunanDiKolamLumpurController;
use App\Http\Controllers\Safety\InspeksiAreaOfficeController;
use App\Http\Controllers\Safety\InspeksiAreaMessController;
use App\Http\Controllers\Safety\InspeksiAreaKantinController;
use App\Http\Controllers\Safety\InspeksiAreaLimbahB3Controller;
use App\Http\Controllers\Safety\InspeksiDTHDController;
use App\Http\Controllers\Safety\InspeksiSumpController;
use App\Http\Controllers\Safety\InspeksiPenilaianTerhadapKantin;
use App\Http\Controllers\Safety\DashboardSafetyController;
use App\Http\Controllers\Safety\InspeksiElementPenilaianTerhadapKantinController;
use App\Http\Controllers\Safety\InspeksiWorksopController;
use App\Http\Controllers\Safety\JobPendingSafetyController;
use App\Http\Controllers\Safety\ObservasiBankController;
use App\Http\Controllers\Safety\RosterKerjaSafetyController;
use App\Http\Controllers\Safety\SOPSafetyController;

use App\Http\Controllers\SAPController;
use App\Http\Controllers\SOPController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\VerifiedController;
use App\Http\Controllers\EmployeeAvatarController;

use App\Http\Controllers\Workshop\KLKHKantorWorkshopController;
use App\Http\Controllers\Workshop\KLKHWorkshopLVSupportController;
use App\Http\Controllers\Workshop\KLKHWorkshopRebuildController;
use App\Http\Controllers\Workshop\KLKHWorkshopTyreController;
use App\Http\Controllers\Workshop\KLKHWorkshopElectricController;
use App\Http\Controllers\Workshop\KLKHWorkshopHEController;
use App\Http\Controllers\Workshop\KLKHWashingBayController;
use App\Http\Controllers\Workshop\KLKHPITController;

use App\Http\Controllers\Engineering\KLKHAreaBlastingController;
use App\Http\Controllers\Engineering\KLKHPekerjaanGeneralController;
use App\Http\Controllers\Engineering\InspeksiDrillingBlastingController;
use App\Http\Controllers\Engineering\InspeksiPersiapanPeledakanController;

use App\Http\Controllers\Dewatering\KLKHDewateringController;
use App\Http\Controllers\Dewatering\InspeksiInternalAreaSumpController;
use App\Http\Controllers\Dewatering\InspeksiInternalAreaTandemController;
use App\Http\Middleware\CheckRole;
use App\Http\Middleware\isAdmin;
use App\Models\SOP;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Request;
use Illuminate\Support\Facades\Response;
use App\Models\StagingPlan;
use Illuminate\Support\Facades\Http;


// Route::get('/dashboards/index', function () {
//     return redirect('/');
// });
Route::get('/', [DashboardController::class, 'index'])->name('dashboard.index')->middleware('auth');
Route::get('/employee-avatar/{filename}', [EmployeeAvatarController::class, 'show'])->middleware('auth')->name('employee.avatar');

Route::get('/login', [AuthController::class, 'login'])->name('login');
Route::get('/privacy-policy', [AuthController::class, 'privacyPolicy'])->name('privacy.policy');
Route::post('/login/post', [AuthController::class, 'login_post'])->name('login.post');
Route::get('/logout', [AuthController::class, 'logout'])->name('logout');
Route::post('/logout-session', [AuthController::class, 'logout_session'])->name('session.logout');
Route::get('/lupa-password', [AuthController::class, 'forgotPassword'])->name('password.recovery');
Route::post('/lupa-password/satu-sims', [AuthController::class, 'resetFromSatuSims'])->name('password.recovery.satu-sims');
Route::post('/lupa-password/verifikasi-manual', [AuthController::class, 'verifyManualReset'])->name('password.recovery.manual.verify');
Route::get('/lupa-password/password-baru', [AuthController::class, 'manualResetForm'])->name('password.recovery.manual.form');
Route::post('/lupa-password/password-baru', [AuthController::class, 'updateManualPassword'])->name('password.recovery.manual.update');

//Payload & Ritation API
Route::get('/payloadritation/api', [PayloadRitationController::class, 'api'])->name('payloadritation.api');

//Operator Assignment
Route::get('/OprAssignment/B1', [OprAssigntmentController::class, 'b1'])->name('opr.b1');
Route::get('/OprAssignment/B1/api', [OprAssigntmentController::class, 'b1_api'])->name('opr.b1.api');
Route::get('/OprAssignment/B2', [OprAssigntmentController::class, 'b2'])->name('opr.b2');
Route::get('/OprAssignment/B2/api', [OprAssigntmentController::class, 'b2_api'])->name('opr.b2.api');
Route::get('/OprAssignment/A3', [OprAssigntmentController::class, 'a3'])->name('opr.a3');
Route::get('/OprAssignment/A3/api', [OprAssigntmentController::class, 'a3_api'])->name('opr.a3.api');

Route::get('/test-storage', function () {

    dd([
        'is_dir' => is_dir('W:\\storage\\app\\public'),
        'is_writable' => is_writable('W:\\storage\\app\\public'),
        'realpath' => realpath('W:\\storage\\app\\public'),
        'user' => get_current_user(),
    ]);

});

Route::get('/test-user', function () {
    dd([
        'user' => get_current_user(),
        'is_dir' => is_dir('\\\\10.72.4.208\\daily_foreman\\storage\\app\\public'),
        'writable' => is_writable('\\\\10.72.4.208\\daily_foreman\\storage\\app\\public'),
    ]);
});

Route::group(['middleware' => ['auth']], function(){
    //dashboard
    // Route::get('/dashboards/index', [DashboardController::class, 'index'])->name('dashboard.index');


    Route::get('/operator/{nik}', [FormPengawasController::class, 'getOperatorByNIK']);

    Route::get('/production/index', [ProductionController::class, 'index'])->name('production.index')->middleware('canAccess');
    Route::get('/production/ex/index', [ProductionController::class, 'ex'])->name('production.ex')->middleware('canAccess');


    //Form Pengawas Baru
    Route::get('/form-pengawas-new/search-users', [FormPengawasNewController::class, 'users'])->name('cariUsers');
    Route::get('/form-pengawas-new/show', [FormPengawasNewController::class, 'show'])->name('form-pengawas-new.show');
    Route::get('/form-pengawas-new/index', [FormPengawasNewController::class, 'index'])->name('form-pengawas-new.index')->middleware('canAccess');
    Route::get('/form-pengawas-new/preview/{uuid}', [FormPengawasNewController::class, 'preview'])->name('form-pengawas-new.preview');
    Route::post('/save-draft', [FormPengawasNewController::class, 'saveAsDraft'])->name('daily-report.saveAsDraft');
    Route::get('/form-pengawas-new/get-draft/{uuid}', [FormPengawasNewController::class, 'getDraft'])->name('get-draft');
    Route::get('/form-pengawas-new/post', [FormPengawasNewController::class, 'post'])->name('form-pengawas-new.post');
    Route::get('/form-pengawas-new/download/pdf/{uuid}', [FormPengawasNewController::class, 'pdf'])->name('form-pengawas-new.pdf');
    Route::get('/form-pengawas-new/download/{uuid}', [FormPengawasNewController::class, 'download'])->name('form-pengawas-new.download');
    Route::get('/form-pengawas-new/verified/all/{uuid}', [FormPengawasNewController::class, 'verifiedAll'])->name('form-pengawas-new.verified.all');
    Route::get('/form-pengawas-new/verified/foreman/{uuid}', [FormPengawasNewController::class, 'verifiedForeman'])->name('form-pengawas-new.verified.foreman');
    Route::get('/form-pengawas-new/verified/supervisor/{uuid}', [FormPengawasNewController::class, 'verifiedSupervisor'])->name('form-pengawas-new.verified.supervisor');
    Route::get('/form-pengawas-new/verified/superintendent/{uuid}', [FormPengawasNewController::class, 'verifiedSuperintendent'])->name('form-pengawas-new.verified.superintendent');
    Route::get('/form-pengawas-new/delete/{uuid}', [FormPengawasNewController::class, 'delete'])->name('form-pengawas-new.delete');
    Route::get('/form-pengawas-new/bundlepdf', [FormPengawasNewController::class, 'bundlepdf'])->name('form-pengawas-new.bundlepdf');

    //Form Pengawas Batu Bara
    Route::get('/form-pengawas-batubara/show', [FormPengawasBatuBaraController::class, 'show'])->name('form-pengawas-batubara.show');
    Route::get('/form-pengawas-batubara/index', [FormPengawasBatuBaraController::class, 'index'])->name('form-pengawas-batubara.index')->middleware('canAccess');
    Route::post('/form-pengawas-batubara/post', [FormPengawasBatuBaraController::class, 'post'])->name('form-pengawas-batubara.post');
    Route::post('/save-draft-form-pengawas-batubara', [FormPengawasBatuBaraController::class, 'saveAsDraft'])->name('form-pengawas-batubara.saveAsDraft');
    Route::get('/form-pengawas-batubara/preview/{uuid}', [FormPengawasBatuBaraController::class, 'preview'])->name('form-pengawas-batubara.preview');
    Route::get('/form-pengawas-batubara/delete/{uuid}', [FormPengawasBatuBaraController::class, 'delete'])->name('form-pengawas-batubara.delete');
    Route::get('/form-pengawas-batubara/verified/all/{uuid}', [FormPengawasBatuBaraController::class, 'verifiedAll'])->name('form-pengawas-batubara.verified.all');
    Route::get('/form-pengawas-batubara/verified/foreman/{uuid}', [FormPengawasBatuBaraController::class, 'verifiedForeman'])->name('form-pengawas-batubara.verified.foreman');
    Route::get('/form-pengawas-batubara/verified/supervisor/{uuid}', [FormPengawasBatuBaraController::class, 'verifiedSupervisor'])->name('form-pengawas-batubara.verified.supervisor');
    Route::get('/form-pengawas-batubara/verified/superintendent/{uuid}', [FormPengawasBatuBaraController::class, 'verifiedSuperintendent'])->name('form-pengawas-batubara.verified.superintendent');
    Route::get('/form-pengawas-batubara/download/pdf/{uuid}', [FormPengawasBatuBaraController::class, 'pdf'])->name('form-pengawas-batubara.pdf');
    Route::get('/form-pengawas-batubara/download/{uuid}', [FormPengawasBatuBaraController::class, 'download'])->name('form-pengawas-batubara.download');
    Route::get('/form-pengawas-batubara/bundlepdf', [FormPengawasBatuBaraController::class, 'bundlepdf'])->name('form-pengawas-batubara.bundlepdf');

    //Pengawas Produksi & Pitstop
    Route::get('/pengawas-produksi-pitstop', [PengawasProduksiPitstopController::class, 'index'])->name('pengawas-produksi-pitstop.index');

    //Form Pengawas Pitstop
    Route::get('/pengawas-pitstop/show', [PengawasPitstopController::class, 'show'])->name('pengawas-pitstop.show');
    Route::get('/pengawas-pitstop/operator', [PengawasPitstopController::class, 'operator'])->name('pengawas-pitstop.operator');
    Route::get('/pengawas-pitstop/operator/api', [PengawasPitstopController::class, 'operatorAPI'])->name('pengawas-pitstop.operatorAPI');
    Route::get('/pengawas-pitstop/index', [PengawasPitstopController::class, 'index'])->name('pengawas-pitstop.index')->middleware('canAccess');
    Route::post('/pengawas-pitstop/post', [PengawasPitstopController::class, 'post'])->name('pengawas-pitstop.post');
    Route::get('/pengawas-pitstop/excel', [PengawasPitstopController::class, 'excel'])->name('pengawas-pitstop.excel');
    Route::post('/save-draft-pengawas-pitstop', [PengawasPitstopController::class, 'saveAsDraft'])->name('pengawas-pitstop.saveAsDraft');
    Route::get('/pengawas-pitstop/preview/{uuid}', [PengawasPitstopController::class, 'preview'])->name('pengawas-pitstop.preview');
    Route::get('/pengawas-pitstop/delete/{uuid}', [PengawasPitstopController::class, 'delete'])->name('pengawas-pitstop.delete');
    Route::get('/pengawas-pitstop/verified/all/{uuid}', [PengawasPitstopController::class, 'verifiedAll'])->name('pengawas-pitstop.verified.all');
    Route::get('/pengawas-pitstop/verified/foreman/{uuid}', [PengawasPitstopController::class, 'verifiedForeman'])->name('pengawas-pitstop.verified.foreman');
    Route::get('/pengawas-pitstop/verified/supervisor/{uuid}', [PengawasPitstopController::class, 'verifiedSupervisor'])->name('pengawas-pitstop.verified.supervisor');
    Route::get('/pengawas-pitstop/verified/superintendent/{uuid}', [PengawasPitstopController::class, 'verifiedSuperintendent'])->name('pengawas-pitstop.verified.superintendent');
    Route::get('/pengawas-pitstop/cetak/{uuid}', [PengawasPitstopController::class, 'cetak'])->name('pengawas-pitstop.cetak');
    Route::get('/pengawas-pitstop/download/{uuid}', [PengawasPitstopController::class, 'download'])->name('pengawas-pitstop.download');
    Route::get('/pengawas-pitstop/bundlepdf', [PengawasPitstopController::class, 'bundlepdf'])->name('pengawas-pitstop.bundlepdf');
    Route::delete('/pengawas-pitstop/delete-pitstop/{id}', [PengawasPitstopController::class, 'destroyPitstop']);

    // Route::get('/form-pengawas-pitstop/show', [FormPengawasPitstopController::class, 'show'])->name('form-pengawas-pitstop.show');
    // Route::get('/form-pengawas-pitstop/insert', [FormPengawasPitstopController::class, 'insert'])->name('form-pengawas-pitstop.insert');
    // Route::post('/form-pengawas-pitstop/save-draft', [FormPengawasPitstopController::class, 'saveAsDraft'])->name('form-pengawas-pitstop.saveAsDraft');
    // Route::post('/form-pengawas-pitstop/save-finish', [FormPengawasPitstopController::class, 'saveAsFinish'])->name('form-pengawas-pitstop.saveAsFinish');



    //Form Pengawas SAP
    Route::get('/form-pengawas-sap/index', [FormPengawasSAPController::class, 'index'])->name('form-pengawas-sap.index');
    Route::post('/form-pengawas-sap/post', [FormPengawasSAPController::class, 'post'])->name('form-pengawas-sap.post');
    Route::post('/form-pengawas-sap/verify-scc/{uuid}', [FormPengawasSAPController::class, 'verifySCC'])->name('form-pengawas-sap.verify-scc');
    Route::get('/form-pengawas-sap/show', [FormPengawasSAPController::class, 'show'])->name('form-pengawas-sap.show');
    Route::get('/form-pengawas-sap/delete/{uuid}', [FormPengawasSAPController::class, 'delete'])->name('form-pengawas-sap.delete');
    Route::get('/form-pengawas-sap/rincian/{uuid}', [FormPengawasSAPController::class, 'rincian'])->name('form-pengawas-sap.rincian');
    Route::get('/form-pengawas-sap/open/{uuid}', [FormPengawasSAPController::class, 'open'])->name('form-pengawas-sap.open');
    Route::post('/form-pengawas-sap/update/{uuid}', [FormPengawasSAPController::class, 'update'])->name('form-pengawas-sap.update');
    Route::get('/form-pengawas-sap/cetak/{uuid}', [FormPengawasSAPController::class, 'cetak'])->name('form-pengawas-sap.cetak');

    //Hazard Report
    Route::get('/hazard-report/index', [HazardReportController::class, 'index'])->name('hazard-report.index')->middleware('canAccess');
    Route::get('/hazard-report/insert', [HazardReportController::class, 'insert'])->name('hazard-report.insert')->middleware('canAccess');
    Route::post('/hazard-report/post', [HazardReportController::class, 'post'])->name('hazard-report.post');
    Route::get('/hazard-report/cetak/{uuid}', [HazardReportController::class, 'cetak'])->name('hazard-report.cetak');
    Route::get('/hazard-report/review/{uuid}', [HazardReportController::class, 'review'])->name('hazard-report.review');
    Route::put('/hazard-report/update/{uuid}', [HazardReportController::class, 'update'])->name('hazard-report.update');
    Route::get('/hazard-report/delete/{uuid}', [HazardReportController::class, 'delete'])->name('hazard-report.delete');
    Route::put('/hazard-report/update-departemen/{uuid}', [HazardReportController::class, 'updateDepartemen'])->name('hazard-report.update.departemen');
    Route::get('/hazard-report/close/{uuid}', [HazardReportController::class, 'closeHazard'])->name('hazard-report.close');
    Route::post('/hazard-report/verifySCC', [HazardReportController::class, 'verifySCC'])->name('hazard-report.verify.scc');
    Route::post('/hazard-report/restore/{uuid}', [HazardReportController::class, 'restore'])->name('hazard-report.restore');
    Route::get('/hazard-report/riwayat-ga', [HazardReportController::class, 'riwayatGa'])->name('hazard-report.riwayat-ga');
    Route::get('/hazard-report/riwayat-ga/{uuid}', [HazardReportController::class, 'showRiwayatGa'])->name('hazard-report.riwayat-ga.show');

    //Laporan Kata Sandi
    Route::get('/laporan-kata-sandi/index', [LaporanKataSandiController::class, 'index'])->name('laporan-kata-sandi.index');
    Route::post('/laporan-kata-sandi/post', [LaporanKataSandiController::class, 'post'])->name('laporan-kata-sandi.post');
    Route::get('/laporan-kata-sandi/show', [LaporanKataSandiController::class, 'show'])->name('laporan-kata-sandi.show');
    Route::get('/laporan-kata-sandi/delete/{uuid}', [LaporanKataSandiController::class, 'delete'])->name('laporan-kata-sandi.delete');
    Route::get('/laporan-kata-sandi/preview/{uuid}', [LaporanKataSandiController::class, 'preview'])->name('laporan-kata-sandi.preview');
    Route::get('/laporan-kata-sandi/cetak/{uuid}', [LaporanKataSandiController::class, 'cetak'])->name('laporan-kata-sandi.cetak');
    Route::get('/laporan-kata-sandi/pdf/{uuid}', [LaporanKataSandiController::class, 'pdf'])->name('laporan-kata-sandi.pdf');
    Route::get('/laporan-kata-sandi/jamMonitor', [LaporanKataSandiController::class, 'jamMonitor'])->name('laporan-kata-sandi.jamMonitor');

    //Form Laporan Safety ERT
    Route::get('/ert/show', [ERTController::class, 'show'])->name('ert.show')->middleware('canAccess');
    Route::get('/ert/index', [ERTController::class, 'index'])->name('ert.index')->middleware('canAccess');
    Route::post('/ert/post', [ERTController::class, 'post'])->name('ert.post');
    Route::post('/save-draft-ert', [ERTController::class, 'saveAsDraft'])->name('ert.saveAsDraft');
    Route::get('/ert/preview/{uuid}', [ERTController::class, 'preview'])->name('ert.preview');
    Route::get('/ert/delete/{uuid}', [ERTController::class, 'delete'])->name('ert.delete');
    Route::get('/ert/verified/petugas/{uuid}', [ERTController::class, 'verifiedPetugas'])->name('ert.verified.petugas');
    Route::get('/ert/verified/penerima/{uuid}', [ERTController::class, 'verifiedPenerima'])->name('ert.verified.penerima');
    Route::get('/ert/verified/superintendent/{uuid}', [ERTController::class, 'verifiedSuperintendent'])->name('ert.verified.superintendent');
    Route::get('/ert/download/pdf/{uuid}', [ERTController::class, 'pdf'])->name('ert.pdf');
    Route::get('/ert/download/{uuid}', [ERTController::class, 'download'])->name('ert.download');
    Route::get('/ert/bundlepdf', [ERTController::class, 'bundlepdf'])->name('ert.bundlepdf');
    Route::delete('/delete-ert-subKegiatan/{id}', [ERTController::class, 'destroySubKegiatan']);
    Route::delete('/delete-ert-temuanTindakLanjut/{id}', [ERTController::class, 'destroyTemuanTindakLanjut']);
    Route::delete('/delete-ert-jobPending/{id}', [ERTController::class, 'destroyJobPending']);

    //Form Laporan Safety Patrol
    Route::get('/patrol/show', [PatrolController::class, 'show'])->name('patrol.show')->middleware('canAccess');
    Route::get('/patrol/index', [PatrolController::class, 'index'])->name('patrol.index')->middleware('canAccess');
    Route::post('/patrol/post', [PatrolController::class, 'post'])->name('patrol.post');
    Route::post('/save-draft-patrol', [PatrolController::class, 'saveAsDraft'])->name('patrol.saveAsDraft');
    Route::get('/patrol/preview/{uuid}', [PatrolController::class, 'preview'])->name('patrol.preview');
    Route::get('/patrol/delete/{uuid}', [PatrolController::class, 'delete'])->name('patrol.delete');
    Route::get('/patrol/verified/petugas/{uuid}', [PatrolController::class, 'verifiedPetugas'])->name('patrol.verified.petugas');
    Route::get('/patrol/verified/penerima/{uuid}', [PatrolController::class, 'verifiedPenerima'])->name('patrol.verified.penerima');
    Route::get('/patrol/verified/superintendent/{uuid}', [PatrolController::class, 'verifiedSuperintendent'])->name('patrol.verified.superintendent');
    Route::get('/patrol/download/pdf/{uuid}', [PatrolController::class, 'pdf'])->name('patrol.pdf');
    Route::get('/patrol/download/{uuid}', [PatrolController::class, 'download'])->name('patrol.download');
    Route::get('/patrol/bundlepdf', [PatrolController::class, 'bundlepdf'])->name('patrol.bundlepdf');
    Route::delete('/delete-patrol-subKegiatan/{id}', [PatrolController::class, 'destroySubKegiatan']);
    Route::delete('/delete-patrol-temuanTindakLanjut/{id}', [PatrolController::class, 'destroyTemuanTindakLanjut']);
    Route::delete('/delete-patrol-jobPending/{id}', [PatrolController::class, 'destroyJobPending']);

    //Front Loading
    Route::get('/front-loading/index', [FrontLoadingController::class, 'index'])->name('front-loading.index');
    Route::get('/front-loading/export/excel', [FrontLoadingController::class, 'excel'])->name('front-loading.excel');
    Route::delete('/delete-front-loading/{uuid}', [FrontLoadingController::class, 'destroy'])->name('front-loading.destroy');

    //BB Loading Point
    Route::get('/batu-bara/loading-point/index', [BBLoadingPointController::class, 'index'])->name('bb.loading-point.index');
    Route::get('/batu-bara/loading-point/export/excel', [BBLoadingPointController::class, 'excel'])->name('bb.loading-point.excel');
    Route::delete('/batu-bara/delete-loading-point/{uuid}', [BBLoadingPointController::class, 'destroy'])->name('bb.loading-point.destroy');

    //Alat Support
    Route::get('/alat-support/index', [AlatSupportController::class, 'index'])->name('alat-support.index');
    Route::get('/alat-support/api', [AlatSupportController::class, 'api'])->name('alat-support.api');
    Route::get('/alat-support/excel', [AlatSupportController::class, 'excel'])->name('alat-support.excel');
    Route::post('/alat-support/update/{uuid}', [AlatSupportController::class, 'update'])->name('alat-support.update');
    Route::delete('/alat-support/{id}', [AlatSupportController::class, 'destroy']);
    Route::delete('/delete-support/{id}', [AlatSupportController::class, 'destroy']);

    //SOP
    Route::get('/sop/index', [SOPController::class, 'index'])->name('sop.index');
    Route::get('/sop/preview/{uuid}', [SOPController::class, 'preview'])->name('sop.preview');
    Route::get('/sop/{uuid}', function ($uuid) {

        $data = SOP::where('uuid', $uuid)
            ->where('statusenabled', true)
            ->firstOrFail();

        $pdfUrl = $data->url;

        $response = Http::withOptions([
            'verify' => false,
            'timeout' => 30,
        ])->get($pdfUrl);

        if (!$response->ok()) {
            abort(404);
        }

       $contentType = $response->header('Content-Type');
        return Response::make(
            $response->body(),
            200,
            [
                'Content-Type'         => $contentType,
                'Content-Disposition' => 'inline',
            ]
        );

    })->name('sop.show');


    Route::get('/files/{name}', function ($name) {
        $path = public_path('sop/' . $name);  // sesuaikan lokasi Anda
        abort_unless(File::exists($path), 404);
        return Response::file($path, ['Content-Type' => 'application/pdf']);
    })->where('name', '.*')->name('files.show');

    //BB Unit Support
    Route::get('/batu-bara/unit-support/index', [BBUnitSupportController::class, 'index'])->name('bb.unit-support.index');
    Route::get('/batu-bara/unit-support/api', [BBUnitSupportController::class, 'api'])->name('bb.unit-support.api');
    Route::get('/batu-bara/unit-support/excel', [BBUnitSupportController::class, 'excel'])->name('bb.unit-support.excel');
    Route::post('/batu-bara/unit-support/update/{uuid}', [BBUnitSupportController::class, 'update'])->name('bb.unit-support.update');
    Route::delete('/batu-bara/unit-support/{id}', [BBUnitSupportController::class, 'destroy']);
    Route::delete('/batu-bara/delete-support/{id}', [BBUnitSupportController::class, 'destroy']);

    //Catatan Pengawas
    Route::get('/catatan-pengawas/index', [CatatanPengawasController::class, 'index'])->name('catatan-pengawas.index');
    Route::delete('/delete/catatan-pengawas/{id}', [CatatanPengawasController::class, 'destroy'])->name('catatan-pengawas.destroy');

    //BB Catatan Pengawas
    Route::get('/batu-bara/catatan-pengawas/index', [BBCatatanPengawasController::class, 'index'])->name('bb.catatan-pengawas.index');
    Route::delete('/batu-bara/delete/catatan-pengawas/{id}', [BBCatatanPengawasController::class, 'destroy'])->name('bb.catatan-pengawas.destroy');

    //SAP
    Route::get('/sap/index', [SAPController::class, 'index'])->name('sap.index');
    Route::get('/sap/show', [SAPController::class, 'show'])->name('sap.show');

    //KLKH Loading Point
    Route::get('/klkh/loading-point', [KLKHLoadingPointController::class, 'index'])->name('klkh.loading-point');
    Route::get('/klkh/loading-point/insert', [KLKHLoadingPointController::class, 'insert'])->name('klkh.loading-point.insert')->middleware('canAccess');
    Route::post('/klkh/loading-point/post', [KLKHLoadingPointController::class, 'post'])->name('klkh.loading-point.post');
    Route::get('/klkh/loading-point/delete/{id}', [KLKHLoadingPointController::class, 'delete'])->name('klkh.loading-point.delete');
    Route::get('/klkh/loading-point/preview/{uuid}', [KLKHLoadingPointController::class, 'preview'])->name('klkh.loading-point.preview');
    Route::get('/klkh/loading-point/bundlepdf', [KLKHLoadingPointController::class, 'bundlepdf'])->name('klkh.loading-point.bundlepdf');
    Route::get('/klkh/loading-point/cetak/{uuid}', [KLKHLoadingPointController::class, 'cetak'])->name('klkh.loading-point.cetak');
    Route::get('/klkh/loading-point/download/{uuid}', [KLKHLoadingPointController::class, 'download'])->name('klkh.loading-point.download');
    Route::post('/klkh/loading-point/verified/all/{uuid}', [KLKHLoadingPointController::class, 'verifiedAll'])->name('klkh.loading-point.verified.all');
    Route::post('/klkh/loading-point/verified/foreman/{uuid}', [KLKHLoadingPointController::class, 'verifiedForeman'])->name('klkh.loading-point.verified.foreman');
    Route::post('/klkh/loading-point/verified/supervisor/{uuid}', [KLKHLoadingPointController::class, 'verifiedSupervisor'])->name('klkh.loading-point.verified.supervisor');
    Route::post('/klkh/loading-point/verified/superintendent/{uuid}', [KLKHLoadingPointController::class, 'verifiedSuperintendent'])->name('klkh.loading-point.verified.superintendent');

    //KLKH Haul Road
    Route::get('/klkh/haul-road', [KLKHHaulRoadController::class, 'index'])->name('klkh.haul-road');
    Route::get('/klkh/haul-road/insert', [KLKHHaulRoadController::class, 'insert'])->name('klkh.haul-road.insert')->middleware('canAccess');
    Route::post('/klkh/haul-road/post', [KLKHHaulRoadController::class, 'post'])->name('klkh.haul-road.post');
    Route::get('/klkh/haul-road/delete/{id}', [KLKHHaulRoadController::class, 'delete'])->name('klkh.haul-road.delete');
    Route::get('/klkh/haul-road/preview/{uuid}', [KLKHHaulRoadController::class, 'preview'])->name('klkh.haul-road.preview');
    Route::get('/klkh/haul-road/bundlepdf', [KLKHHaulRoadController::class, 'bundlepdf'])->name('klkh.haul-road.bundlepdf');
    Route::get('/klkh/haul-road/cetak/{uuid}', [KLKHHaulRoadController::class, 'cetak'])->name('klkh.haul-road.cetak');
    Route::get('/klkh/haul-road/download/{uuid}', [KLKHHaulRoadController::class, 'download'])->name('klkh.haul-road.download');
    Route::post('/klkh/haul-road/verified/all/{uuid}', [KLKHHaulRoadController::class, 'verifiedAll'])->name('klkh.haul-road.verified.all');
    Route::post('/klkh/haul-road/verified/foreman/{uuid}', [KLKHHaulRoadController::class, 'verifiedForeman'])->name('klkh.haul-road.verified.foreman');
    Route::post('/klkh/haul-road/verified/supervisor/{uuid}', [KLKHHaulRoadController::class, 'verifiedSupervisor'])->name('klkh.haul-road.verified.supervisor');
    Route::post('/klkh/haul-road/verified/superintendent/{uuid}', [KLKHHaulRoadController::class, 'verifiedSuperintendent'])->name('klkh.haul-road.verified.superintendent');

    //KLKH Disposal
    Route::get('/klkh/disposal', [KLKHDisposalController::class, 'index'])->name('klkh.disposal');
    Route::get('/klkh/disposal/insert', [KLKHDisposalController::class, 'insert'])->name('klkh.disposal.insert')->middleware('canAccess');
    Route::post('/klkh/disposal/post', [KLKHDisposalController::class, 'post'])->name('klkh.disposal.post');
    Route::get('/klkh/disposal/delete/{id}', [KLKHDisposalController::class, 'delete'])->name('klkh.disposal.delete');
    Route::get('/klkh/disposal/preview/{uuid}', [KLKHDisposalController::class, 'preview'])->name('klkh.disposal.preview');
    Route::get('/klkh/disposal/bundlepdf', [KLKHDisposalController::class, 'bundlepdf'])->name('klkh.disposal.bundlepdf');
    Route::get('/klkh/disposal/cetak/{uuid}', [KLKHDisposalController::class, 'cetak'])->name('klkh.disposal.cetak');
    Route::get('/klkh/disposal/download/{uuid}', [KLKHDisposalController::class, 'download'])->name('klkh.disposal.download');
    Route::post('/klkh/disposal/verified/all/{uuid}', [KLKHDisposalController::class, 'verifiedAll'])->name('klkh.disposal.verified.all');
    Route::post('/klkh/disposal/verified/foreman/{uuid}', [KLKHDisposalController::class, 'verifiedForeman'])->name('klkh.disposal.verified.foreman');
    Route::post('/klkh/disposal/verified/supervisor/{uuid}', [KLKHDisposalController::class, 'verifiedSupervisor'])->name('klkh.disposal.verified.supervisor');
    Route::post('/klkh/disposal/verified/superintendent/{uuid}', [KLKHDisposalController::class, 'verifiedSuperintendent'])->name('klkh.disposal.verified.superintendent');

    //KLKH Lumpur
    Route::get('/klkh/lumpur', [KLKHLumpurController::class, 'index'])->name('klkh.lumpur');
    Route::get('/klkh/lumpur/insert', [KLKHLumpurController::class, 'insert'])->name('klkh.lumpur.insert')->middleware('canAccess');
    Route::post('/klkh/lumpur/post', [KLKHLumpurController::class, 'post'])->name('klkh.lumpur.post');
    Route::get('/klkh/lumpur/delete/{id}', [KLKHLumpurController::class, 'delete'])->name('klkh.lumpur.delete');
    Route::get('/klkh/lumpur/preview/{uuid}', [KLKHLumpurController::class, 'preview'])->name('klkh.lumpur.preview');
    Route::get('/klkh/lumpur/bundlepdf', [KLKHLumpurController::class, 'bundlepdf'])->name('klkh.lumpur.bundlepdf');
    Route::get('/klkh/lumpur/cetak/{uuid}', [KLKHLumpurController::class, 'cetak'])->name('klkh.lumpur.cetak');
    Route::get('/klkh/lumpur/download/{uuid}', [KLKHLumpurController::class, 'download'])->name('klkh.lumpur.download');
    Route::post('/klkh/lumpur/verified/all/{uuid}', [KLKHLumpurController::class, 'verifiedAll'])->name('klkh.lumpur.verified.all');
    Route::post('/klkh/lumpur/verified/foreman/{uuid}', [KLKHLumpurController::class, 'verifiedForeman'])->name('klkh.lumpur.verified.foreman');
    Route::post('/klkh/lumpur/verified/supervisor/{uuid}', [KLKHLumpurController::class, 'verifiedSupervisor'])->name('klkh.lumpur.verified.supervisor');
    Route::post('/klkh/lumpur/verified/superintendent/{uuid}', [KLKHLumpurController::class, 'verifiedSuperintendent'])->name('klkh.lumpur.verified.superintendent');

    //KLKH OGS
    Route::get('/klkh/ogs', [KLKHOGSController::class, 'index'])->name('klkh.ogs');
    Route::get('/klkh/ogs/insert', [KLKHOGSController::class, 'insert'])->name('klkh.ogs.insert')->middleware('canAccess');
    Route::post('/klkh/ogs/post', [KLKHOGSController::class, 'post'])->name('klkh.ogs.post');
    Route::get('/klkh/ogs/delete/{id}', [KLKHOGSController::class, 'delete'])->name('klkh.ogs.delete');
    Route::get('/klkh/ogs/preview/{uuid}', [KLKHOGSController::class, 'preview'])->name('klkh.ogs.preview');
    Route::get('/klkh/ogs/bundlepdf', [KLKHOGSController::class, 'bundlepdf'])->name('klkh.ogs.bundlepdf');
    Route::get('/klkh/ogs/cetak/{uuid}', [KLKHOGSController::class, 'cetak'])->name('klkh.ogs.cetak');
    Route::get('/klkh/ogs/download/{uuid}', [KLKHOGSController::class, 'download'])->name('klkh.ogs.download');
    Route::post('/klkh/ogs/verified/all/{uuid}', [KLKHOGSController::class, 'verifiedAll'])->name('klkh.ogs.verified.all');
    Route::post('/klkh/ogs/verified/foreman/{uuid}', [KLKHOGSController::class, 'verifiedForeman'])->name('klkh.ogs.verified.foreman');
    Route::post('/klkh/ogs/verified/supervisor/{uuid}', [KLKHOGSController::class, 'verifiedSupervisor'])->name('klkh.ogs.verified.supervisor');
    Route::post('/klkh/ogs/verified/superintendent/{uuid}', [KLKHOGSController::class, 'verifiedSuperintendent'])->name('klkh.ogs.verified.superintendent');

    //KLKH Batu Bara
    Route::get('/klkh/batubara', [KLKHBatuBaraController::class, 'index'])->name('klkh.batubara');
    Route::get('/klkh/batubara/insert', [KLKHBatuBaraController::class, 'insert'])->name('klkh.batubara.insert')->middleware('canAccess');
    Route::post('/klkh/batubara/post', [KLKHBatuBaraController::class, 'post'])->name('klkh.batubara.post');
    Route::get('/klkh/batubara/delete/{id}', [KLKHBatuBaraController::class, 'delete'])->name('klkh.batubara.delete');
    Route::get('/klkh/batubara/preview/{uuid}', [KLKHBatuBaraController::class, 'preview'])->name('klkh.batubara.preview');
    Route::get('/klkh/batubara/bundlepdf', [KLKHBatuBaraController::class, 'bundlepdf'])->name('klkh.batubara.bundlepdf');
    Route::get('/klkh/batubara/cetak/{uuid}', [KLKHBatuBaraController::class, 'cetak'])->name('klkh.batubara.cetak');
    Route::get('/klkh/batubara/download/{uuid}', [KLKHBatuBaraController::class, 'download'])->name('klkh.batubara.download');
    Route::post('/klkh/batubara/verified/all/{uuid}', [KLKHBatuBaraController::class, 'verifiedAll'])->name('klkh.batubara.verified.all');
    Route::post('/klkh/batubara/verified/foreman/{uuid}', [KLKHBatuBaraController::class, 'verifiedForeman'])->name('klkh.batubara.verified.foreman');
    Route::post('/klkh/batubara/verified/supervisor/{uuid}', [KLKHBatuBaraController::class, 'verifiedSupervisor'])->name('klkh.batubara.verified.supervisor');
    Route::post('/klkh/batubara/verified/superintendent/{uuid}', [KLKHBatuBaraController::class, 'verifiedSuperintendent'])->name('klkh.batubara.verified.superintendent');

    //KLKH Simpang Empat
    Route::get('/klkh/simpangempat', [KLKHSimpangEmpatController::class, 'index'])->name('klkh.simpangempat');
    Route::get('/klkh/simpangempat/insert', [KLKHSimpangEmpatController::class, 'insert'])->name('klkh.simpangempat.insert')->middleware('canAccess');
    Route::post('/klkh/simpangempat/post', [KLKHSimpangEmpatController::class, 'post'])->name('klkh.simpangempat.post');
    Route::get('/klkh/simpangempat/delete/{id}', [KLKHSimpangEmpatController::class, 'delete'])->name('klkh.simpangempat.delete');
    Route::get('/klkh/simpangempat/preview/{uuid}', [KLKHSimpangEmpatController::class, 'preview'])->name('klkh.simpangempat.preview');
    Route::get('/klkh/simpangempat/bundlepdf', [KLKHSimpangEmpatController::class, 'bundlepdf'])->name('klkh.simpangempat.bundlepdf');
    Route::get('/klkh/simpangempat/cetak/{uuid}', [KLKHSimpangEmpatController::class, 'cetak'])->name('klkh.simpangempat.cetak');
    Route::get('/klkh/simpangempat/download/{uuid}', [KLKHSimpangEmpatController::class, 'download'])->name('klkh.simpangempat.download');
    Route::post('/klkh/simpangempat/verified/all/{uuid}', [KLKHSimpangEmpatController::class, 'verifiedAll'])->name('klkh.simpangempat.verified.all');
    Route::post('/klkh/simpangempat/verified/foreman/{uuid}', [KLKHSimpangEmpatController::class, 'verifiedForeman'])->name('klkh.simpangempat.verified.foreman');
    Route::post('/klkh/simpangempat/verified/supervisor/{uuid}', [KLKHSimpangEmpatController::class, 'verifiedSupervisor'])->name('klkh.simpangempat.verified.supervisor');
    Route::post('/klkh/simpangempat/verified/superintendent/{uuid}', [KLKHSimpangEmpatController::class, 'verifiedSuperintendent'])->name('klkh.simpangempat.verified.superintendent');

    //KLKH IT
    Route::get('/klkh/it', [KLKHITController::class, 'index'])->name('klkh.it');
    Route::get('/klkh/it/insert', [KLKHITController::class, 'insert'])->name('klkh.it.insert')->middleware('canAccess');
    Route::post('/klkh/it/post', [KLKHITController::class, 'post'])->name('klkh.it.post');
    Route::get('/klkh/it/delete/{id}', [KLKHITController::class, 'delete'])->name('klkh.it.delete');
    Route::get('/klkh/it/preview/{uuid}', [KLKHITController::class, 'preview'])->name('klkh.it.preview');
    Route::get('/klkh/it/bundlepdf', [KLKHITController::class, 'bundlepdf'])->name('klkh.it.bundlepdf');
    Route::get('/klkh/it/cetak/{uuid}', [KLKHITController::class, 'cetak'])->name('klkh.it.cetak');
    Route::get('/klkh/it/download/{uuid}', [KLKHITController::class, 'download'])->name('klkh.it.download');
    Route::post('/klkh/it/verified/all/{uuid}', [KLKHITController::class, 'verifiedAll'])->name('klkh.it.verified.all');
    Route::post('/klkh/it/verified/pengawas/{uuid}', [KLKHITController::class, 'verifiedPengawas'])->name('klkh.it.verified.pengawas');
    Route::post('/klkh/it/verified/diketahui/{uuid}', [KLKHITController::class, 'verifiedDiketahui'])->name('klkh.it.verified.diketahui');

    //KLKH Kantor Workshop
    Route::get('/klkh/kantorworkshop', [KLKHKantorWorkshopController::class, 'index'])->name('klkh.kantorworkshop');
    Route::get('/klkh/kantorworkshop/insert', [KLKHKantorWorkshopController::class, 'insert'])->name('klkh.kantorworkshop.insert')->middleware('canAccess');
    Route::post('/klkh/kantorworkshop/post', [KLKHKantorWorkshopController::class, 'post'])->name('klkh.kantorworkshop.post');
    Route::get('/klkh/kantorworkshop/delete/{id}', [KLKHKantorWorkshopController::class, 'delete'])->name('klkh.kantorworkshop.delete');
    Route::get('/klkh/kantorworkshop/preview/{uuid}', [KLKHKantorWorkshopController::class, 'preview'])->name('klkh.kantorworkshop.preview');
    Route::get('/klkh/kantorworkshop/bundlepdf', [KLKHKantorWorkshopController::class, 'bundlepdf'])->name('klkh.kantorworkshop.bundlepdf');
    Route::get('/klkh/kantorworkshop/cetak/{uuid}', [KLKHKantorWorkshopController::class, 'cetak'])->name('klkh.kantorworkshop.cetak');
    Route::get('/klkh/kantorworkshop/download/{uuid}', [KLKHKantorWorkshopController::class, 'download'])->name('klkh.kantorworkshop.download');
    Route::post('/klkh/kantorworkshop/verified/all/{uuid}', [KLKHKantorWorkshopController::class, 'verifiedAll'])->name('klkh.kantorworkshop.verified.all');
    Route::post('/klkh/kantorworkshop/verified/pengawas/{uuid}', [KLKHKantorWorkshopController::class, 'verifiedPengawas'])->name('klkh.kantorworkshop.verified.pengawas');
    Route::post('/klkh/kantorworkshop/verified/diketahui/{uuid}', [KLKHKantorWorkshopController::class, 'verifiedDiketahui'])->name('klkh.kantorworkshop.verified.diketahui');

    //KLKH Workshop LV & Support
    Route::get('/klkh/workshoplvsupport', [KLKHWorkshopLVSupportController::class, 'index'])->name('klkh.workshoplvsupport');
    Route::get('/klkh/workshoplvsupport/insert', [KLKHWorkshopLVSupportController::class, 'insert'])->name('klkh.workshoplvsupport.insert')->middleware('canAccess');
    Route::post('/klkh/workshoplvsupport/post', [KLKHWorkshopLVSupportController::class, 'post'])->name('klkh.workshoplvsupport.post');
    Route::get('/klkh/workshoplvsupport/delete/{id}', [KLKHWorkshopLVSupportController::class, 'delete'])->name('klkh.workshoplvsupport.delete');
    Route::get('/klkh/workshoplvsupport/preview/{uuid}', [KLKHWorkshopLVSupportController::class, 'preview'])->name('klkh.workshoplvsupport.preview');
    Route::get('/klkh/workshoplvsupport/bundlepdf', [KLKHWorkshopLVSupportController::class, 'bundlepdf'])->name('klkh.workshoplvsupport.bundlepdf');
    Route::get('/klkh/workshoplvsupport/cetak/{uuid}', [KLKHWorkshopLVSupportController::class, 'cetak'])->name('klkh.workshoplvsupport.cetak');
    Route::get('/klkh/workshoplvsupport/download/{uuid}', [KLKHWorkshopLVSupportController::class, 'download'])->name('klkh.workshoplvsupport.download');
    Route::post('/klkh/workshoplvsupport/verified/all/{uuid}', [KLKHWorkshopLVSupportController::class, 'verifiedAll'])->name('klkh.workshoplvsupport.verified.all');
    Route::post('/klkh/workshoplvsupport/verified/pengawas/{uuid}', [KLKHWorkshopLVSupportController::class, 'verifiedPengawas'])->name('klkh.workshoplvsupport.verified.pengawas');
    Route::post('/klkh/workshoplvsupport/verified/diketahui/{uuid}', [KLKHWorkshopLVSupportController::class, 'verifiedDiketahui'])->name('klkh.workshoplvsupport.verified.diketahui');

    //KLKH Workshop Rebuild
    Route::get('/klkh/workshoprebuild', [KLKHWorkshopRebuildController::class, 'index'])->name('klkh.workshoprebuild');
    Route::get('/klkh/workshoprebuild/insert', [KLKHWorkshopRebuildController::class, 'insert'])->name('klkh.workshoprebuild.insert')->middleware('canAccess');
    Route::post('/klkh/workshoprebuild/post', [KLKHWorkshopRebuildController::class, 'post'])->name('klkh.workshoprebuild.post');
    Route::get('/klkh/workshoprebuild/delete/{id}', [KLKHWorkshopRebuildController::class, 'delete'])->name('klkh.workshoprebuild.delete');
    Route::get('/klkh/workshoprebuild/preview/{uuid}', [KLKHWorkshopRebuildController::class, 'preview'])->name('klkh.workshoprebuild.preview');
    Route::get('/klkh/workshoprebuild/bundlepdf', [KLKHWorkshopRebuildController::class, 'bundlepdf'])->name('klkh.workshoprebuild.bundlepdf');
    Route::get('/klkh/workshoprebuild/cetak/{uuid}', [KLKHWorkshopRebuildController::class, 'cetak'])->name('klkh.workshoprebuild.cetak');
    Route::get('/klkh/workshoprebuild/download/{uuid}', [KLKHWorkshopRebuildController::class, 'download'])->name('klkh.workshoprebuild.download');
    Route::post('/klkh/workshoprebuild/verified/all/{uuid}', [KLKHWorkshopRebuildController::class, 'verifiedAll'])->name('klkh.workshoprebuild.verified.all');
    Route::post('/klkh/workshoprebuild/verified/pengawas/{uuid}', [KLKHWorkshopRebuildController::class, 'verifiedPengawas'])->name('klkh.workshoprebuild.verified.pengawas');
    Route::post('/klkh/workshoprebuild/verified/diketahui/{uuid}', [KLKHWorkshopRebuildController::class, 'verifiedDiketahui'])->name('klkh.workshoprebuild.verified.diketahui');

    //KLKH Workshop Tyre
    Route::get('/klkh/workshoptyre', [KLKHWorkshopTyreController::class, 'index'])->name('klkh.workshoptyre');
    Route::get('/klkh/workshoptyre/insert', [KLKHWorkshopTyreController::class, 'insert'])->name('klkh.workshoptyre.insert')->middleware('canAccess');
    Route::post('/klkh/workshoptyre/post', [KLKHWorkshopTyreController::class, 'post'])->name('klkh.workshoptyre.post');
    Route::get('/klkh/workshoptyre/delete/{id}', [KLKHWorkshopTyreController::class, 'delete'])->name('klkh.workshoptyre.delete');
    Route::get('/klkh/workshoptyre/preview/{uuid}', [KLKHWorkshopTyreController::class, 'preview'])->name('klkh.workshoptyre.preview');
    Route::get('/klkh/workshoptyre/bundlepdf', [KLKHWorkshopTyreController::class, 'bundlepdf'])->name('klkh.workshoptyre.bundlepdf');
    Route::get('/klkh/workshoptyre/cetak/{uuid}', [KLKHWorkshopTyreController::class, 'cetak'])->name('klkh.workshoptyre.cetak');
    Route::get('/klkh/workshoptyre/download/{uuid}', [KLKHWorkshopTyreController::class, 'download'])->name('klkh.workshoptyre.download');
    Route::post('/klkh/workshoptyre/verified/all/{uuid}', [KLKHWorkshopTyreController::class, 'verifiedAll'])->name('klkh.workshoptyre.verified.all');
    Route::post('/klkh/workshoptyre/verified/pengawas/{uuid}', [KLKHWorkshopTyreController::class, 'verifiedPengawas'])->name('klkh.workshoptyre.verified.pengawas');
    Route::post('/klkh/workshoptyre/verified/diketahui/{uuid}', [KLKHWorkshopTyreController::class, 'verifiedDiketahui'])->name('klkh.workshoptyre.verified.diketahui');

    //KLKH Workshop Electric
    Route::get('/klkh/workshopelectric', [KLKHWorkshopElectricController::class, 'index'])->name('klkh.workshopelectric');
    Route::get('/klkh/workshopelectric/insert', [KLKHWorkshopElectricController::class, 'insert'])->name('klkh.workshopelectric.insert')->middleware('canAccess');
    Route::post('/klkh/workshopelectric/post', [KLKHWorkshopElectricController::class, 'post'])->name('klkh.workshopelectric.post');
    Route::get('/klkh/workshopelectric/delete/{id}', [KLKHWorkshopElectricController::class, 'delete'])->name('klkh.workshopelectric.delete');
    Route::get('/klkh/workshopelectric/preview/{uuid}', [KLKHWorkshopElectricController::class, 'preview'])->name('klkh.workshopelectric.preview');
    Route::get('/klkh/workshopelectric/bundlepdf', [KLKHWorkshopElectricController::class, 'bundlepdf'])->name('klkh.workshopelectric.bundlepdf');
    Route::get('/klkh/workshopelectric/cetak/{uuid}', [KLKHWorkshopElectricController::class, 'cetak'])->name('klkh.workshopelectric.cetak');
    Route::get('/klkh/workshopelectric/download/{uuid}', [KLKHWorkshopElectricController::class, 'download'])->name('klkh.workshopelectric.download');
    Route::post('/klkh/workshopelectric/verified/all/{uuid}', [KLKHWorkshopElectricController::class, 'verifiedAll'])->name('klkh.workshopelectric.verified.all');
    Route::post('/klkh/workshopelectric/verified/pengawas/{uuid}', [KLKHWorkshopElectricController::class, 'verifiedPengawas'])->name('klkh.workshopelectric.verified.pengawas');
    Route::post('/klkh/workshopelectric/verified/diketahui/{uuid}', [KLKHWorkshopElectricController::class, 'verifiedDiketahui'])->name('klkh.workshopelectric.verified.diketahui');

    //KLKH Workshop Electric
    Route::get('/klkh/workshophe', [KLKHWorkshopHEController::class, 'index'])->name('klkh.workshophe');
    Route::get('/klkh/workshophe/insert', [KLKHWorkshopHEController::class, 'insert'])->name('klkh.workshophe.insert')->middleware('canAccess');
    Route::post('/klkh/workshophe/post', [KLKHWorkshopHEController::class, 'post'])->name('klkh.workshophe.post');
    Route::get('/klkh/workshophe/delete/{id}', [KLKHWorkshopHEController::class, 'delete'])->name('klkh.workshophe.delete');
    Route::get('/klkh/workshophe/preview/{uuid}', [KLKHWorkshopHEController::class, 'preview'])->name('klkh.workshophe.preview');
    Route::get('/klkh/workshophe/bundlepdf', [KLKHWorkshopHEController::class, 'bundlepdf'])->name('klkh.workshophe.bundlepdf');
    Route::get('/klkh/workshophe/cetak/{uuid}', [KLKHWorkshopHEController::class, 'cetak'])->name('klkh.workshophe.cetak');
    Route::get('/klkh/workshophe/download/{uuid}', [KLKHWorkshopHEController::class, 'download'])->name('klkh.workshophe.download');
    Route::post('/klkh/workshophe/verified/all/{uuid}', [KLKHWorkshopHEController::class, 'verifiedAll'])->name('klkh.workshophe.verified.all');
    Route::post('/klkh/workshophe/verified/pengawas/{uuid}', [KLKHWorkshopHEController::class, 'verifiedPengawas'])->name('klkh.workshophe.verified.pengawas');
    Route::post('/klkh/workshophe/verified/diketahui/{uuid}', [KLKHWorkshopHEController::class, 'verifiedDiketahui'])->name('klkh.workshophe.verified.diketahui');

    //KLKH Area Blasting
    Route::get('/klkh/areablasting', [KLKHAreaBlastingController::class, 'index'])->name('klkh.areablasting');
    Route::get('/klkh/areablasting/insert', [KLKHAreaBlastingController::class, 'insert'])->name('klkh.areablasting.insert')->middleware('canAccess');
    Route::post('/klkh/areablasting/post', [KLKHAreaBlastingController::class, 'post'])->name('klkh.areablasting.post');
    Route::get('/klkh/areablasting/delete/{id}', [KLKHAreaBlastingController::class, 'delete'])->name('klkh.areablasting.delete');
    Route::get('/klkh/areablasting/preview/{uuid}', [KLKHAreaBlastingController::class, 'preview'])->name('klkh.areablasting.preview');
    Route::get('/klkh/areablasting/bundlepdf', [KLKHAreaBlastingController::class, 'bundlepdf'])->name('klkh.areablasting.bundlepdf');
    Route::get('/klkh/areablasting/cetak/{uuid}', [KLKHAreaBlastingController::class, 'cetak'])->name('klkh.areablasting.cetak');
    Route::get('/klkh/areablasting/download/{uuid}', [KLKHAreaBlastingController::class, 'download'])->name('klkh.areablasting.download');
    Route::post('/klkh/areablasting/verified/all/{uuid}', [KLKHAreaBlastingController::class, 'verifiedAll'])->name('klkh.areablasting.verified.all');
    Route::post('/klkh/areablasting/verified/pengawas/{uuid}', [KLKHAreaBlastingController::class, 'verifiedPengawas'])->name('klkh.areablasting.verified.pengawas');
    Route::post('/klkh/areablasting/verified/diketahui/{uuid}', [KLKHAreaBlastingController::class, 'verifiedDiketahui'])->name('klkh.areablasting.verified.diketahui');
    Route::post('/klkh/areablasting/verified/disetujui/{uuid}', [KLKHAreaBlastingController::class, 'verifiedDisetujui'])->name('klkh.areablasting.verified.disetujui');

    //KLKH Washing Bay
    Route::get('/klkh/washingbay', [KLKHWashingBayController::class, 'index'])->name('klkh.washingbay');
    Route::get('/klkh/washingbay/insert', [KLKHWashingBayController::class, 'insert'])->name('klkh.washingbay.insert')->middleware('canAccess');
    Route::post('/klkh/washingbay/post', [KLKHWashingBayController::class, 'post'])->name('klkh.washingbay.post');
    Route::get('/klkh/washingbay/delete/{id}', [KLKHWashingBayController::class, 'delete'])->name('klkh.washingbay.delete');
    Route::get('/klkh/washingbay/preview/{uuid}', [KLKHWashingBayController::class, 'preview'])->name('klkh.washingbay.preview');
    Route::get('/klkh/washingbay/bundlepdf', [KLKHWashingBayController::class, 'bundlepdf'])->name('klkh.washingbay.bundlepdf');
    Route::get('/klkh/washingbay/cetak/{uuid}', [KLKHWashingBayController::class, 'cetak'])->name('klkh.washingbay.cetak');
    Route::get('/klkh/washingbay/download/{uuid}', [KLKHWashingBayController::class, 'download'])->name('klkh.washingbay.download');
    Route::post('/klkh/washingbay/verified/all/{uuid}', [KLKHWashingBayController::class, 'verifiedAll'])->name('klkh.washingbay.verified.all');
    Route::post('/klkh/washingbay/verified/pengawas/{uuid}', [KLKHWashingBayController::class, 'verifiedPengawas'])->name('klkh.washingbay.verified.pengawas');
    Route::post('/klkh/washingbay/verified/diketahui/{uuid}', [KLKHWashingBayController::class, 'verifiedDiketahui'])->name('klkh.washingbay.verified.diketahui');
    Route::post('/klkh/washingbay/verified/disetujui/{uuid}', [KLKHWashingBayController::class, 'verifiedDisetujui'])->name('klkh.washingbay.verified.disetujui');

    Route::get('/klkh/pit', [KLKHPITController::class, 'index'])->name('klkh.pit');
    Route::get('/klkh/pit/insert', [KLKHPITController::class, 'insert'])->name('klkh.pit.insert')->middleware('canAccess');
    Route::post('/klkh/pit/post', [KLKHPITController::class, 'post'])->name('klkh.pit.post');
    Route::get('/klkh/pit/delete/{id}', [KLKHPITController::class, 'delete'])->name('klkh.pit.delete');
    Route::get('/klkh/pit/preview/{uuid}', [KLKHPITController::class, 'preview'])->name('klkh.pit.preview');
    Route::get('/klkh/pit/bundlepdf', [KLKHPITController::class, 'bundlepdf'])->name('klkh.pit.bundlepdf');
    Route::get('/klkh/pit/cetak/{uuid}', [KLKHPITController::class, 'cetak'])->name('klkh.pit.cetak');
    Route::get('/klkh/pit/download/{uuid}', [KLKHPITController::class, 'download'])->name('klkh.pit.download');
    Route::post('/klkh/pit/verified/all/{uuid}', [KLKHPITController::class, 'verifiedAll'])->name('klkh.pit.verified.all');
    Route::post('/klkh/pit/verified/pengawas/{uuid}', [KLKHPITController::class, 'verifiedPengawas'])->name('klkh.pit.verified.pengawas');
    Route::post('/klkh/pit/verified/diketahui/{uuid}', [KLKHPITController::class, 'verifiedDiketahui'])->name('klkh.pit.verified.diketahui');

    //KLKH Washing Bay
    Route::get('/klkh/pekerjaangeneral', [KLKHPekerjaanGeneralController::class, 'index'])->name('klkh.pekerjaangeneral');
    Route::get('/klkh/pekerjaangeneral/insert', [KLKHPekerjaanGeneralController::class, 'insert'])->name('klkh.pekerjaangeneral.insert')->middleware('canAccess');
    Route::post('/klkh/pekerjaangeneral/post', [KLKHPekerjaanGeneralController::class, 'post'])->name('klkh.pekerjaangeneral.post');
    Route::get('/klkh/pekerjaangeneral/delete/{id}', [KLKHPekerjaanGeneralController::class, 'delete'])->name('klkh.pekerjaangeneral.delete');
    Route::get('/klkh/pekerjaangeneral/preview/{uuid}', [KLKHPekerjaanGeneralController::class, 'preview'])->name('klkh.pekerjaangeneral.preview');
    Route::get('/klkh/pekerjaangeneral/bundlepdf', [KLKHPekerjaanGeneralController::class, 'bundlepdf'])->name('klkh.pekerjaangeneral.bundlepdf');
    Route::get('/klkh/pekerjaangeneral/cetak/{uuid}', [KLKHPekerjaanGeneralController::class, 'cetak'])->name('klkh.pekerjaangeneral.cetak');
    Route::get('/klkh/pekerjaangeneral/download/{uuid}', [KLKHPekerjaanGeneralController::class, 'download'])->name('klkh.pekerjaangeneral.download');
    Route::post('/klkh/pekerjaangeneral/verified/all/{uuid}', [KLKHPekerjaanGeneralController::class, 'verifiedAll'])->name('klkh.pekerjaangeneral.verified.all');
    Route::post('/klkh/pekerjaangeneral/verified/pengawas/{uuid}', [KLKHPekerjaanGeneralController::class, 'verifiedPengawas'])->name('klkh.pekerjaangeneral.verified.pengawas');
    Route::post('/klkh/pekerjaangeneral/verified/diketahui/{uuid}', [KLKHPekerjaanGeneralController::class, 'verifiedDiketahui'])->name('klkh.pekerjaangeneral.verified.diketahui');
    Route::post('/klkh/pekerjaangeneral/verified/disetujui/{uuid}', [KLKHPekerjaanGeneralController::class, 'verifiedDisetujui'])->name('klkh.pekerjaangeneral.verified.disetujui');

    //KLKH Dewatering
    Route::get('/klkh/dewatering', [KLKHDewateringController::class, 'index'])->name('klkh.dewatering');
    Route::get('/klkh/dewatering/insert', [KLKHDewateringController::class, 'insert'])->name('klkh.dewatering.insert')->middleware('canAccess');
    Route::post('/klkh/dewatering/post', [KLKHDewateringController::class, 'post'])->name('klkh.dewatering.post');
    Route::get('/klkh/dewatering/delete/{id}', [KLKHDewateringController::class, 'delete'])->name('klkh.dewatering.delete');
    Route::get('/klkh/dewatering/preview/{uuid}', [KLKHDewateringController::class, 'preview'])->name('klkh.dewatering.preview');
    Route::get('/klkh/dewatering/bundlepdf', [KLKHDewateringController::class, 'bundlepdf'])->name('klkh.dewatering.bundlepdf');
    Route::get('/klkh/dewatering/cetak/{uuid}', [KLKHDewateringController::class, 'cetak'])->name('klkh.dewatering.cetak');
    Route::get('/klkh/dewatering/download/{uuid}', [KLKHDewateringController::class, 'download'])->name('klkh.dewatering.download');
    Route::post('/klkh/dewatering/verified/all/{uuid}', [KLKHDewateringController::class, 'verifiedAll'])->name('klkh.dewatering.verified.all');
    Route::post('/klkh/dewatering/verified/pengawas/{uuid}', [KLKHDewateringController::class, 'verifiedPengawas'])->name('klkh.dewatering.verified.pengawas');
    Route::post('/klkh/dewatering/verified/diketahui/{uuid}', [KLKHDewateringController::class, 'verifiedDiketahui'])->name('klkh.dewatering.verified.diketahui');
    Route::post('/klkh/dewatering/verified/disetujui/{uuid}', [KLKHDewateringController::class, 'verifiedDisetujui'])->name('klkh.dewatering.verified.disetujui');

    //Inspeksi Tambang - Jalan Tambang
    Route::get('/inspeksi/jalantambang', [InspeksiJalanTambangController::class, 'index'])->name('inspeksi.jalantambang');
    Route::get('/inspeksi/jalantambang/insert', [InspeksiJalanTambangController::class, 'insert'])->name('inspeksi.jalantambang.insert')->middleware('canAccess');
    Route::post('/inspeksi/jalantambang/post', [InspeksiJalanTambangController::class, 'post'])->name('inspeksi.jalantambang.post');
    Route::get('/inspeksi/jalantambang/delete/{id}', [InspeksiJalanTambangController::class, 'delete'])->name('inspeksi.jalantambang.delete');
    Route::get('/inspeksi/jalantambang/preview/{uuid}', [InspeksiJalanTambangController::class, 'preview'])->name('inspeksi.jalantambang.preview');
    Route::get('/inspeksi/jalantambang/bundlepdf', [InspeksiJalanTambangController::class, 'bundlepdf'])->name('inspeksi.jalantambang.bundlepdf');
    Route::get('/inspeksi/jalantambang/cetak/{uuid}', [InspeksiJalanTambangController::class, 'cetak'])->name('inspeksi.jalantambang.cetak');
    Route::get('/inspeksi/jalantambang/download/{uuid}', [InspeksiJalanTambangController::class, 'download'])->name('inspeksi.jalantambang.download');

    //Inspeksi Tambang - Disposal
    Route::get('/inspeksi/disposal', [InspeksiDisposalController::class, 'index'])->name('inspeksi.disposal');
    Route::get('/inspeksi/disposal/insert', [InspeksiDisposalController::class, 'insert'])->name('inspeksi.disposal.insert')->middleware('canAccess');
    Route::post('/inspeksi/disposal/post', [InspeksiDisposalController::class, 'post'])->name('inspeksi.disposal.post');
    Route::get('/inspeksi/disposal/delete/{id}', [InspeksiDisposalController::class, 'delete'])->name('inspeksi.disposal.delete');
    Route::get('/inspeksi/disposal/preview/{uuid}', [InspeksiDisposalController::class, 'preview'])->name('inspeksi.disposal.preview');
    Route::get('/inspeksi/disposal/bundlepdf', [InspeksiDisposalController::class, 'bundlepdf'])->name('inspeksi.disposal.bundlepdf');
    Route::get('/inspeksi/disposal/cetak/{uuid}', [InspeksiDisposalController::class, 'cetak'])->name('inspeksi.disposal.cetak');
    Route::get('/inspeksi/disposal/download/{uuid}', [InspeksiDisposalController::class, 'download'])->name('inspeksi.disposal.download');

    //Inspeksi Tambang - OGS
    Route::get('/inspeksi/ogs', [InspeksiOGSController::class, 'index'])->name('inspeksi.ogs');
    Route::get('/inspeksi/ogs/insert', [InspeksiOGSController::class, 'insert'])->name('inspeksi.ogs.insert')->middleware('canAccess');
    Route::post('/inspeksi/ogs/post', [InspeksiOGSController::class, 'post'])->name('inspeksi.ogs.post');
    Route::get('/inspeksi/ogs/delete/{id}', [InspeksiOGSController::class, 'delete'])->name('inspeksi.ogs.delete');
    Route::get('/inspeksi/ogs/preview/{uuid}', [InspeksiOGSController::class, 'preview'])->name('inspeksi.ogs.preview');
    Route::get('/inspeksi/ogs/bundlepdf', [InspeksiOGSController::class, 'bundlepdf'])->name('inspeksi.ogs.bundlepdf');
    Route::get('/inspeksi/ogs/cetak/{uuid}', [InspeksiOGSController::class, 'cetak'])->name('inspeksi.ogs.cetak');
    Route::get('/inspeksi/ogs/download/{uuid}', [InspeksiOGSController::class, 'download'])->name('inspeksi.ogs.download');

    //Inspeksi Slurry Pump
    Route::get('/inspeksi/slurrypump', [InspeksiSlurryPumpController::class, 'index'])->name('inspeksi.slurrypump');
    Route::get('/inspeksi/slurrypump/insert', [InspeksiSlurryPumpController::class, 'insert'])->name('inspeksi.slurrypump.insert')->middleware('canAccess');
    Route::post('/inspeksi/slurrypump/post', [InspeksiSlurryPumpController::class, 'post'])->name('inspeksi.slurrypump.post');
    Route::get('/inspeksi/slurrypump/delete/{id}', [InspeksiSlurryPumpController::class, 'delete'])->name('inspeksi.slurrypump.delete');
    Route::get('/inspeksi/slurrypump/preview/{uuid}', [InspeksiSlurryPumpController::class, 'preview'])->name('inspeksi.slurrypump.preview');
    Route::get('/inspeksi/slurrypump/bundlepdf', [InspeksiSlurryPumpController::class, 'bundlepdf'])->name('inspeksi.slurrypump.bundlepdf');
    Route::get('/inspeksi/slurrypump/cetak/{uuid}', [InspeksiSlurryPumpController::class, 'cetak'])->name('inspeksi.slurrypump.cetak');
    Route::get('/inspeksi/slurrypump/download/{uuid}', [InspeksiSlurryPumpController::class, 'download'])->name('inspeksi.slurrypump.download');

    //Inspeksi Tambang - Front Loading
    Route::get('/inspeksi/frontloading', [InspeksiFrontLoadingController::class, 'index'])->name('inspeksi.frontloading');
    Route::get('/inspeksi/frontloading/insert', [InspeksiFrontLoadingController::class, 'insert'])->name('inspeksi.frontloading.insert')->middleware('canAccess');
    Route::post('/inspeksi/frontloading/post', [InspeksiFrontLoadingController::class, 'post'])->name('inspeksi.frontloading.post');
    Route::get('/inspeksi/frontloading/delete/{id}', [InspeksiFrontLoadingController::class, 'delete'])->name('inspeksi.frontloading.delete');
    Route::get('/inspeksi/frontloading/preview/{uuid}', [InspeksiFrontLoadingController::class, 'preview'])->name('inspeksi.frontloading.preview');
    Route::get('/inspeksi/frontloading/bundlepdf', [InspeksiFrontLoadingController::class, 'bundlepdf'])->name('inspeksi.frontloading.bundlepdf');
    Route::get('/inspeksi/frontloading/cetak/{uuid}', [InspeksiFrontLoadingController::class, 'cetak'])->name('inspeksi.frontloading.cetak');
    Route::get('/inspeksi/frontloading/download/{uuid}', [InspeksiFrontLoadingController::class, 'download'])->name('inspeksi.frontloading.download');

    //Inspeksi Workshop
    Route::get('/inspeksi/workshop', [InspeksiWorkshopController::class, 'index'])->name('inspeksi.workshop');
    Route::get('/inspeksi/workshop/insert', [InspeksiWorkshopController::class, 'insert'])->name('inspeksi.workshop.insert')->middleware('canAccess');
    Route::post('/inspeksi/workshop/post', [InspeksiWorkshopController::class, 'post'])->name('inspeksi.workshop.post');
    Route::get('/inspeksi/workshop/delete/{id}', [InspeksiWorkshopController::class, 'delete'])->name('inspeksi.workshop.delete');
    Route::get('/inspeksi/workshop/preview/{uuid}', [InspeksiWorkshopController::class, 'preview'])->name('inspeksi.workshop.preview');
    Route::get('/inspeksi/workshop/bundlepdf', [InspeksiWorkshopController::class, 'bundlepdf'])->name('inspeksi.workshop.bundlepdf');
    Route::get('/inspeksi/workshop/cetak/{uuid}', [InspeksiWorkshopController::class, 'cetak'])->name('inspeksi.workshop.cetak');
    Route::get('/inspeksi/workshop/download/{uuid}', [InspeksiWorkshopController::class, 'download'])->name('inspeksi.workshop.download');

    //Inspeksi Workshop
    Route::get('/inspeksi/tidakterencana', [InspeksiTidakTerencanaController::class, 'index'])->name('inspeksi.tidakterencana');
    Route::get('/inspeksi/tidakterencana/operatorFocus/{unit}', [InspeksiTidakTerencanaController::class, 'operatorFocus'])->name('inspeksi.tidakterencana.operatorFocus');
    Route::get('/inspeksi/tidakterencana/insert', [InspeksiTidakTerencanaController::class, 'insert'])->name('inspeksi.tidakterencana.insert')->middleware('canAccess');
    Route::post('/inspeksi/tidakterencana/post', [InspeksiTidakTerencanaController::class, 'post'])->name('inspeksi.tidakterencana.post');
    Route::get('/inspeksi/tidakterencana/delete/{uuid}', [InspeksiTidakTerencanaController::class, 'delete'])->name('inspeksi.tidakterencana.delete');
    Route::get('/inspeksi/tidakterencana/preview/{uuid}', [InspeksiTidakTerencanaController::class, 'preview'])->name('inspeksi.tidakterencana.preview');
    Route::get('/inspeksi/tidakterencana/bundlepdf', [InspeksiTidakTerencanaController::class, 'bundlepdf'])->name('inspeksi.tidakterencana.bundlepdf');
    Route::get('/inspeksi/tidakterencana/cetak/{uuid}', [InspeksiTidakTerencanaController::class, 'cetak'])->name('inspeksi.tidakterencana.cetak');
    Route::get('/inspeksi/tidakterencana/download/{uuid}', [InspeksiTidakTerencanaController::class, 'download'])->name('inspeksi.tidakterencana.download');

    //Inspeksi Mess Malam
    Route::get('/inspeksi/messmalam', [InspeksiMessMalamController::class, 'index'])->name('inspeksi.messmalam');
    Route::get('/inspeksi/messmalam/insert', [InspeksiMessMalamController::class, 'insert'])->name('inspeksi.messmalam.insert')->middleware('canAccess');
    Route::post('/inspeksi/messmalam/post', [InspeksiMessMalamController::class, 'post'])->name('inspeksi.messmalam.post');
    Route::get('/inspeksi/messmalam/delete/{uuid}', [InspeksiMessMalamController::class, 'delete'])->name('inspeksi.messmalam.delete');
    Route::get('/inspeksi/messmalam/preview/{uuid}', [InspeksiMessMalamController::class, 'preview'])->name('inspeksi.messmalam.preview');
    Route::get('/inspeksi/messmalam/bundlepdf', [InspeksiMessMalamController::class, 'bundlepdf'])->name('inspeksi.messmalam.bundlepdf');
    Route::get('/inspeksi/messmalam/cetak/{uuid}', [InspeksiMessMalamController::class, 'cetak'])->name('inspeksi.messmalam.cetak');
    Route::get('/inspeksi/messmalam/download/{uuid}', [InspeksiMessMalamController::class, 'download'])->name('inspeksi.messmalam.download');

    //Inspeksi Ruang Office
    Route::get('/inspeksi/ruangoffice', [InspeksiRuangOfficeController::class, 'index'])->name('inspeksi.ruangoffice');
    Route::get('/inspeksi/ruangoffice/insert', [InspeksiRuangOfficeController::class, 'insert'])->name('inspeksi.ruangoffice.insert')->middleware('canAccess');
    Route::post('/inspeksi/ruangoffice/post', [InspeksiRuangOfficeController::class, 'post'])->name('inspeksi.ruangoffice.post');
    Route::get('/inspeksi/ruangoffice/delete/{uuid}', [InspeksiRuangOfficeController::class, 'delete'])->name('inspeksi.ruangoffice.delete');
    Route::get('/inspeksi/ruangoffice/preview/{uuid}', [InspeksiRuangOfficeController::class, 'preview'])->name('inspeksi.ruangoffice.preview');
    Route::get('/inspeksi/ruangoffice/bundlepdf', [InspeksiRuangOfficeController::class, 'bundlepdf'])->name('inspeksi.ruangoffice.bundlepdf');
    Route::get('/inspeksi/ruangoffice/cetak/{uuid}', [InspeksiRuangOfficeController::class, 'cetak'])->name('inspeksi.ruangoffice.cetak');
    Route::get('/inspeksi/ruangoffice/download/{uuid}', [InspeksiRuangOfficeController::class, 'download'])->name('inspeksi.ruangoffice.download');

    //Inspeksi Fuel Skid
    Route::get('/inspeksi/fuelskid', [InspeksiFuelSkidController::class, 'index'])->name('inspeksi.fuelskid');
    Route::get('/inspeksi/fuelskid/insert', [InspeksiFuelSkidController::class, 'insert'])->name('inspeksi.fuelskid.insert')->middleware('canAccess');
    Route::post('/inspeksi/fuelskid/post', [InspeksiFuelSkidController::class, 'post'])->name('inspeksi.fuelskid.post');
    Route::get('/inspeksi/fuelskid/delete/{uuid}', [InspeksiFuelSkidController::class, 'delete'])->name('inspeksi.fuelskid.delete');
    Route::get('/inspeksi/fuelskid/preview/{uuid}', [InspeksiFuelSkidController::class, 'preview'])->name('inspeksi.fuelskid.preview');
    Route::get('/inspeksi/fuelskid/bundlepdf', [InspeksiFuelSkidController::class, 'bundlepdf'])->name('inspeksi.fuelskid.bundlepdf');
    Route::get('/inspeksi/fuelskid/cetak/{uuid}', [InspeksiFuelSkidController::class, 'cetak'])->name('inspeksi.fuelskid.cetak');
    Route::get('/inspeksi/fuelskid/download/{uuid}', [InspeksiFuelSkidController::class, 'download'])->name('inspeksi.fuelskid.download');

    //Inspeksi TPS Limbah B3
    Route::get('/inspeksi/tpslimbahb3', [InspeksiTPSLimbahB3Controller::class, 'index'])->name('inspeksi.tpslimbahb3');
    Route::get('/inspeksi/tpslimbahb3/insert', [InspeksiTPSLimbahB3Controller::class, 'insert'])->name('inspeksi.tpslimbahb3.insert')->middleware('canAccess');
    Route::post('/inspeksi/tpslimbahb3/post', [InspeksiTPSLimbahB3Controller::class, 'post'])->name('inspeksi.tpslimbahb3.post');
    Route::get('/inspeksi/tpslimbahb3/delete/{uuid}', [InspeksiTPSLimbahB3Controller::class, 'delete'])->name('inspeksi.tpslimbahb3.delete');
    Route::get('/inspeksi/tpslimbahb3/preview/{uuid}', [InspeksiTPSLimbahB3Controller::class, 'preview'])->name('inspeksi.tpslimbahb3.preview');
    Route::get('/inspeksi/tpslimbahb3/bundlepdf', [InspeksiTPSLimbahB3Controller::class, 'bundlepdf'])->name('inspeksi.tpslimbahb3.bundlepdf');
    Route::get('/inspeksi/tpslimbahb3/cetak/{uuid}', [InspeksiTPSLimbahB3Controller::class, 'cetak'])->name('inspeksi.tpslimbahb3.cetak');
    Route::get('/inspeksi/tpslimbahb3/download/{uuid}', [InspeksiTPSLimbahB3Controller::class, 'download'])->name('inspeksi.tpslimbahb3.download');

    //Inspeksi Gudang B3
    Route::get('/inspeksi/gudangb3', [InspeksiGudangB3Controller::class, 'index'])->name('inspeksi.gudangb3');
    Route::get('/inspeksi/gudangb3/insert', [InspeksiGudangB3Controller::class, 'insert'])->name('inspeksi.gudangb3.insert')->middleware('canAccess');
    Route::post('/inspeksi/gudangb3/post', [InspeksiGudangB3Controller::class, 'post'])->name('inspeksi.gudangb3.post');
    Route::get('/inspeksi/gudangb3/delete/{uuid}', [InspeksiGudangB3Controller::class, 'delete'])->name('inspeksi.gudangb3.delete');
    Route::get('/inspeksi/gudangb3/preview/{uuid}', [InspeksiGudangB3Controller::class, 'preview'])->name('inspeksi.gudangb3.preview');
    Route::get('/inspeksi/gudangb3/bundlepdf', [InspeksiGudangB3Controller::class, 'bundlepdf'])->name('inspeksi.gudangb3.bundlepdf');
    Route::get('/inspeksi/gudangb3/cetak/{uuid}', [InspeksiGudangB3Controller::class, 'cetak'])->name('inspeksi.gudangb3.cetak');
    Route::get('/inspeksi/gudangb3/download/{uuid}', [InspeksiGudangB3Controller::class, 'download'])->name('inspeksi.gudangb3.download');

    //Inspeksi Internal Area Sump
    Route::get('/inspeksi/internalareasump', [InspeksiInternalAreaSumpController::class, 'index'])->name('inspeksi.internalareasump');
    Route::get('/inspeksi/internalareasump/insert', [InspeksiInternalAreaSumpController::class, 'insert'])->name('inspeksi.internalareasump.insert')->middleware('canAccess');
    Route::post('/inspeksi/internalareasump/post', [InspeksiInternalAreaSumpController::class, 'post'])->name('inspeksi.internalareasump.post');
    Route::get('/inspeksi/internalareasump/delete/{uuid}', [InspeksiInternalAreaSumpController::class, 'delete'])->name('inspeksi.internalareasump.delete');
    Route::get('/inspeksi/internalareasump/preview/{uuid}', [InspeksiInternalAreaSumpController::class, 'preview'])->name('inspeksi.internalareasump.preview');
    Route::get('/inspeksi/internalareasump/bundlepdf', [InspeksiInternalAreaSumpController::class, 'bundlepdf'])->name('inspeksi.internalareasump.bundlepdf');
    Route::get('/inspeksi/internalareasump/cetak/{uuid}', [InspeksiInternalAreaSumpController::class, 'cetak'])->name('inspeksi.internalareasump.cetak');
    Route::get('/inspeksi/internalareasump/download/{uuid}', [InspeksiInternalAreaSumpController::class, 'download'])->name('inspeksi.internalareasump.download');

    //Inspeksi Internal Area Tandem
    Route::get('/inspeksi/internalareatandem', [InspeksiInternalAreaTandemController::class, 'index'])->name('inspeksi.internalareatandem');
    Route::get('/inspeksi/internalareatandem/insert', [InspeksiInternalAreaTandemController::class, 'insert'])->name('inspeksi.internalareatandem.insert')->middleware('canAccess');
    Route::post('/inspeksi/internalareatandem/post', [InspeksiInternalAreaTandemController::class, 'post'])->name('inspeksi.internalareatandem.post');
    Route::get('/inspeksi/internalareatandem/delete/{uuid}', [InspeksiInternalAreaTandemController::class, 'delete'])->name('inspeksi.internalareatandem.delete');
    Route::get('/inspeksi/internalareatandem/preview/{uuid}', [InspeksiInternalAreaTandemController::class, 'preview'])->name('inspeksi.internalareatandem.preview');
    Route::get('/inspeksi/internalareatandem/bundlepdf', [InspeksiInternalAreaTandemController::class, 'bundlepdf'])->name('inspeksi.internalareatandem.bundlepdf');
    Route::get('/inspeksi/internalareatandem/cetak/{uuid}', [InspeksiInternalAreaTandemController::class, 'cetak'])->name('inspeksi.internalareatandem.cetak');
    Route::get('/inspeksi/internalareatandem/download/{uuid}', [InspeksiInternalAreaTandemController::class, 'download'])->name('inspeksi.internalareatandem.download');

    //Inspeksi Tempat BBC
    Route::get('/inspeksi/tempatbbc', [InspeksiTempatBBCController::class, 'index'])->name('inspeksi.tempatbbc');
    Route::get('/inspeksi/tempatbbc/insert', [InspeksiTempatBBCController::class, 'insert'])->name('inspeksi.tempatbbc.insert')->middleware('canAccess');
    Route::post('/inspeksi/tempatbbc/post', [InspeksiTempatBBCController::class, 'post'])->name('inspeksi.tempatbbc.post');
    Route::get('/inspeksi/tempatbbc/delete/{uuid}', [InspeksiTempatBBCController::class, 'delete'])->name('inspeksi.tempatbbc.delete');
    Route::get('/inspeksi/tempatbbc/preview/{uuid}', [InspeksiTempatBBCController::class, 'preview'])->name('inspeksi.tempatbbc.preview');
    Route::get('/inspeksi/tempatbbc/bundlepdf', [InspeksiTempatBBCController::class, 'bundlepdf'])->name('inspeksi.tempatbbc.bundlepdf');
    Route::get('/inspeksi/tempatbbc/cetak/{uuid}', [InspeksiTempatBBCController::class, 'cetak'])->name('inspeksi.tempatbbc.cetak');
    Route::get('/inspeksi/tempatbbc/download/{uuid}', [InspeksiTempatBBCController::class, 'download'])->name('inspeksi.tempatbbc.download');

    //Inspeksi Pit Stop
    Route::get('/inspeksi/pitstop', [InspeksiPitStopController::class, 'index'])->name('inspeksi.pitstop');
    Route::get('/inspeksi/pitstop/insert', [InspeksiPitStopController::class, 'insert'])->name('inspeksi.pitstop.insert')->middleware('canAccess');
    Route::post('/inspeksi/pitstop/post', [InspeksiPitStopController::class, 'post'])->name('inspeksi.pitstop.post');
    Route::get('/inspeksi/pitstop/delete/{uuid}', [InspeksiPitStopController::class, 'delete'])->name('inspeksi.pitstop.delete');
    Route::get('/inspeksi/pitstop/preview/{uuid}', [InspeksiPitStopController::class, 'preview'])->name('inspeksi.pitstop.preview');
    Route::get('/inspeksi/pitstop/bundlepdf', [InspeksiPitStopController::class, 'bundlepdf'])->name('inspeksi.pitstop.bundlepdf');
    Route::get('/inspeksi/pitstop/cetak/{uuid}', [InspeksiPitStopController::class, 'cetak'])->name('inspeksi.pitstop.cetak');
    Route::get('/inspeksi/pitstop/download/{uuid}', [InspeksiPitStopController::class, 'download'])->name('inspeksi.pitstop.download');

    //Inspeksi Pengangkutan Lumpur
    Route::get('/inspeksi/pengangkutanlumpur', [InspeksiPengangkutanLumpurController::class, 'index'])->name('inspeksi.pengangkutanlumpur');
    Route::get('/inspeksi/pengangkutanlumpur/insert', [InspeksiPengangkutanLumpurController::class, 'insert'])->name('inspeksi.pengangkutanlumpur.insert')->middleware('canAccess');
    Route::post('/inspeksi/pengangkutanlumpur/post', [InspeksiPengangkutanLumpurController::class, 'post'])->name('inspeksi.pengangkutanlumpur.post');
    Route::get('/inspeksi/pengangkutanlumpur/delete/{uuid}', [InspeksiPengangkutanLumpurController::class, 'delete'])->name('inspeksi.pengangkutanlumpur.delete');
    Route::get('/inspeksi/pengangkutanlumpur/preview/{uuid}', [InspeksiPengangkutanLumpurController::class, 'preview'])->name('inspeksi.pengangkutanlumpur.preview');
    Route::get('/inspeksi/pengangkutanlumpur/bundlepdf', [InspeksiPengangkutanLumpurController::class, 'bundlepdf'])->name('inspeksi.pengangkutanlumpur.bundlepdf');
    Route::get('/inspeksi/pengangkutanlumpur/cetak/{uuid}', [InspeksiPengangkutanLumpurController::class, 'cetak'])->name('inspeksi.pengangkutanlumpur.cetak');
    Route::get('/inspeksi/pengangkutanlumpur/download/{uuid}', [InspeksiPengangkutanLumpurController::class, 'download'])->name('inspeksi.pengangkutanlumpur.download');

    //Inspeksi Penimbunan di Kolam Lumpur
    Route::get('/inspeksi/penimbunandikolamlumpur', [InspeksiPenimbunanDiKolamLumpurController::class, 'index'])->name('inspeksi.penimbunandikolamlumpur');
    Route::get('/inspeksi/penimbunandikolamlumpur/insert', [InspeksiPenimbunanDiKolamLumpurController::class, 'insert'])->name('inspeksi.penimbunandikolamlumpur.insert')->middleware('canAccess');
    Route::post('/inspeksi/penimbunandikolamlumpur/post', [InspeksiPenimbunanDiKolamLumpurController::class, 'post'])->name('inspeksi.penimbunandikolamlumpur.post');
    Route::get('/inspeksi/penimbunandikolamlumpur/delete/{uuid}', [InspeksiPenimbunanDiKolamLumpurController::class, 'delete'])->name('inspeksi.penimbunandikolamlumpur.delete');
    Route::get('/inspeksi/penimbunandikolamlumpur/preview/{uuid}', [InspeksiPenimbunanDiKolamLumpurController::class, 'preview'])->name('inspeksi.penimbunandikolamlumpur.preview');
    Route::get('/inspeksi/penimbunandikolamlumpur/bundlepdf', [InspeksiPenimbunanDiKolamLumpurController::class, 'bundlepdf'])->name('inspeksi.penimbunandikolamlumpur.bundlepdf');
    Route::get('/inspeksi/penimbunandikolamlumpur/cetak/{uuid}', [InspeksiPenimbunanDiKolamLumpurController::class, 'cetak'])->name('inspeksi.penimbunandikolamlumpur.cetak');
    Route::get('/inspeksi/penimbunandikolamlumpur/download/{uuid}', [InspeksiPenimbunanDiKolamLumpurController::class, 'download'])->name('inspeksi.penimbunandikolamlumpur.download');

    //Inspeksi Area Office / Perkantoran
    Route::get('/inspeksi/areaoffice', [InspeksiAreaOfficeController::class, 'index'])->name('inspeksi.areaoffice');
    Route::get('/inspeksi/areaoffice/insert', [InspeksiAreaOfficeController::class, 'insert'])->name('inspeksi.areaoffice.insert')->middleware('canAccess');
    Route::post('/inspeksi/areaoffice/post', [InspeksiAreaOfficeController::class, 'post'])->name('inspeksi.areaoffice.post');
    Route::get('/inspeksi/areaoffice/delete/{uuid}', [InspeksiAreaOfficeController::class, 'delete'])->name('inspeksi.areaoffice.delete');
    Route::get('/inspeksi/areaoffice/preview/{uuid}', [InspeksiAreaOfficeController::class, 'preview'])->name('inspeksi.areaoffice.preview');
    Route::get('/inspeksi/areaoffice/bundlepdf', [InspeksiAreaOfficeController::class, 'bundlepdf'])->name('inspeksi.areaoffice.bundlepdf');
    Route::get('/inspeksi/areaoffice/cetak/{uuid}', [InspeksiAreaOfficeController::class, 'cetak'])->name('inspeksi.areaoffice.cetak');
    Route::get('/inspeksi/areaoffice/download/{uuid}', [InspeksiAreaOfficeController::class, 'download'])->name('inspeksi.areaoffice.download');

    //Inspeksi Area Mess / Basecamp
    Route::get('/inspeksi/areamess', [InspeksiAreaMessController::class, 'index'])->name('inspeksi.areamess');
    Route::get('/inspeksi/areamess/insert', [InspeksiAreaMessController::class, 'insert'])->name('inspeksi.areamess.insert')->middleware('canAccess');
    Route::post('/inspeksi/areamess/post', [InspeksiAreaMessController::class, 'post'])->name('inspeksi.areamess.post');
    Route::get('/inspeksi/areamess/delete/{uuid}', [InspeksiAreaMessController::class, 'delete'])->name('inspeksi.areamess.delete');
    Route::get('/inspeksi/areamess/preview/{uuid}', [InspeksiAreaMessController::class, 'preview'])->name('inspeksi.areamess.preview');
    Route::get('/inspeksi/areamess/bundlepdf', [InspeksiAreaMessController::class, 'bundlepdf'])->name('inspeksi.areamess.bundlepdf');
    Route::get('/inspeksi/areamess/cetak/{uuid}', [InspeksiAreaMessController::class, 'cetak'])->name('inspeksi.areamess.cetak');
    Route::get('/inspeksi/areamess/download/{uuid}', [InspeksiAreaMessController::class, 'download'])->name('inspeksi.areamess.download');

    //Inspeksi Area Kantin dan Laundry
    Route::get('/inspeksi/areakantin', [InspeksiAreaKantinController::class, 'index'])->name('inspeksi.areakantin');
    Route::get('/inspeksi/areakantin/insert', [InspeksiAreaKantinController::class, 'insert'])->name('inspeksi.areakantin.insert')->middleware('canAccess');
    Route::post('/inspeksi/areakantin/post', [InspeksiAreaKantinController::class, 'post'])->name('inspeksi.areakantin.post');
    Route::get('/inspeksi/areakantin/delete/{uuid}', [InspeksiAreaKantinController::class, 'delete'])->name('inspeksi.areakantin.delete');
    Route::get('/inspeksi/areakantin/preview/{uuid}', [InspeksiAreaKantinController::class, 'preview'])->name('inspeksi.areakantin.preview');
    Route::get('/inspeksi/areakantin/bundlepdf', [InspeksiAreaKantinController::class, 'bundlepdf'])->name('inspeksi.areakantin.bundlepdf');
    Route::get('/inspeksi/areakantin/cetak/{uuid}', [InspeksiAreaKantinController::class, 'cetak'])->name('inspeksi.areakantin.cetak');
    Route::get('/inspeksi/areakantin/download/{uuid}', [InspeksiAreaKantinController::class, 'download'])->name('inspeksi.areakantin.download');

    //Inspeksi Area Kantin dan Laundry
    Route::get('/inspeksi/arealimbahb3', [InspeksiAreaLimbahB3Controller::class, 'index'])->name('inspeksi.arealimbahb3');
    Route::get('/inspeksi/arealimbahb3/insert', [InspeksiAreaLimbahB3Controller::class, 'insert'])->name('inspeksi.arealimbahb3.insert')->middleware('canAccess');
    Route::post('/inspeksi/arealimbahb3/post', [InspeksiAreaLimbahB3Controller::class, 'post'])->name('inspeksi.arealimbahb3.post');
    Route::get('/inspeksi/arealimbahb3/delete/{uuid}', [InspeksiAreaLimbahB3Controller::class, 'delete'])->name('inspeksi.arealimbahb3.delete');
    Route::get('/inspeksi/arealimbahb3/preview/{uuid}', [InspeksiAreaLimbahB3Controller::class, 'preview'])->name('inspeksi.arealimbahb3.preview');
    Route::get('/inspeksi/arealimbahb3/bundlepdf', [InspeksiAreaLimbahB3Controller::class, 'bundlepdf'])->name('inspeksi.arealimbahb3.bundlepdf');
    Route::get('/inspeksi/arealimbahb3/cetak/{uuid}', [InspeksiAreaLimbahB3Controller::class, 'cetak'])->name('inspeksi.arealimbahb3.cetak');
    Route::get('/inspeksi/arealimbahb3/download/{uuid}', [InspeksiAreaLimbahB3Controller::class, 'download'])->name('inspeksi.arealimbahb3.download');

    //Inspeksi DT & HD
    Route::get('/inspeksi/dthd', [InspeksiDTHDController::class, 'index'])->name('inspeksi.dthd');
    Route::get('/inspeksi/dthd/insert', [InspeksiDTHDController::class, 'insert'])->name('inspeksi.dthd.insert')->middleware('canAccess');
    Route::post('/inspeksi/dthd/post', [InspeksiDTHDController::class, 'post'])->name('inspeksi.dthd.post');
    Route::get('/inspeksi/dthd/delete/{uuid}', [InspeksiDTHDController::class, 'delete'])->name('inspeksi.dthd.delete');
    Route::get('/inspeksi/dthd/preview/{uuid}', [InspeksiDTHDController::class, 'preview'])->name('inspeksi.dthd.preview');
    Route::get('/inspeksi/dthd/bundlepdf', [InspeksiDTHDController::class, 'bundlepdf'])->name('inspeksi.dthd.bundlepdf');
    Route::get('/inspeksi/dthd/cetak/{uuid}', [InspeksiDTHDController::class, 'cetak'])->name('inspeksi.dthd.cetak');
    Route::get('/inspeksi/dthd/download/{uuid}', [InspeksiDTHDController::class, 'download'])->name('inspeksi.dthd.download');

    //Inspeksi Drilling & Blasting
    Route::get('/inspeksi/drillingblasting', [InspeksiDrillingBlastingController::class, 'index'])->name('inspeksi.drillingblasting');
    Route::get('/inspeksi/drillingblasting/insert', [InspeksiDrillingBlastingController::class, 'insert'])->name('inspeksi.drillingblasting.insert')->middleware('canAccess');
    Route::post('/inspeksi/drillingblasting/post', [InspeksiDrillingBlastingController::class, 'post'])->name('inspeksi.drillingblasting.post');
    Route::get('/inspeksi/drillingblasting/delete/{uuid}', [InspeksiDrillingBlastingController::class, 'delete'])->name('inspeksi.drillingblasting.delete');
    Route::get('/inspeksi/drillingblasting/preview/{uuid}', [InspeksiDrillingBlastingController::class, 'preview'])->name('inspeksi.drillingblasting.preview');
    Route::get('/inspeksi/drillingblasting/bundlepdf', [InspeksiDrillingBlastingController::class, 'bundlepdf'])->name('inspeksi.drillingblasting.bundlepdf');
    Route::get('/inspeksi/drillingblasting/cetak/{uuid}', [InspeksiDrillingBlastingController::class, 'cetak'])->name('inspeksi.drillingblasting.cetak');
    Route::get('/inspeksi/drillingblasting/download/{uuid}', [InspeksiDrillingBlastingController::class, 'download'])->name('inspeksi.drillingblasting.download');

    //Inspeksi Persiapan Peledakan
    Route::get('/inspeksi/persiapanpeledakan', [InspeksiPersiapanPeledakanController::class, 'index'])->name('inspeksi.persiapanpeledakan');
    Route::get('/inspeksi/persiapanpeledakan/insert', [InspeksiPersiapanPeledakanController::class, 'insert'])->name('inspeksi.persiapanpeledakan.insert')->middleware('canAccess');
    Route::post('/inspeksi/persiapanpeledakan/post', [InspeksiPersiapanPeledakanController::class, 'post'])->name('inspeksi.persiapanpeledakan.post');
    Route::get('/inspeksi/persiapanpeledakan/delete/{uuid}', [InspeksiPersiapanPeledakanController::class, 'delete'])->name('inspeksi.persiapanpeledakan.delete');
    Route::get('/inspeksi/persiapanpeledakan/preview/{uuid}', [InspeksiPersiapanPeledakanController::class, 'preview'])->name('inspeksi.persiapanpeledakan.preview');
    Route::get('/inspeksi/persiapanpeledakan/bundlepdf', [InspeksiPersiapanPeledakanController::class, 'bundlepdf'])->name('inspeksi.persiapanpeledakan.bundlepdf');
    Route::get('/inspeksi/persiapanpeledakan/cetak/{uuid}', [InspeksiPersiapanPeledakanController::class, 'cetak'])->name('inspeksi.persiapanpeledakan.cetak');
    Route::get('/inspeksi/persiapanpeledakan/download/{uuid}', [InspeksiPersiapanPeledakanController::class, 'download'])->name('inspeksi.persiapanpeledakan.download');
    Route::post('/inspeksi/persiapanpeledakan/verified/all/{uuid}', [InspeksiPersiapanPeledakanController::class, 'verifiedAll'])->name('inspeksi.persiapanpeledakan.verified.all');
    Route::post('/inspeksi/persiapanpeledakan/verified/pengawas/{uuid}', [InspeksiPersiapanPeledakanController::class, 'verifiedPengawas'])->name('inspeksi.persiapanpeledakan.verified.pengawas');
    Route::post('/inspeksi/persiapanpeledakan/verified/diketahui/{uuid}', [InspeksiPersiapanPeledakanController::class, 'verifiedDiketahui'])->name('inspeksi.persiapanpeledakan.verified.diketahui');
    Route::post('/inspeksi/persiapanpeledakan/verified/disetujui/{uuid}', [InspeksiPersiapanPeledakanController::class, 'verifiedDisetujui'])->name('inspeksi.persiapanpeledakan.verified.disetujui');


    //Inspeksi Sump
    // Route::get('/inspeksi/sump', [InspeksiSumpController::class, 'index'])->name('inspeksi.sump');
    // Route::get('/inspeksi/sump/insert', [InspeksiSumpController::class, 'insert'])->name('inspeksi.sump.insert')->middleware('canAccess');
    // Route::post('/inspeksi/sump/post', [InspeksiSumpController::class, 'post'])->name('inspeksi.sump.post');
    // Route::get('/inspeksi/sump/delete/{uuid}', [InspeksiSumpController::class, 'delete'])->name('inspeksi.sump.delete');
    // Route::get('/inspeksi/sump/preview/{uuid}', [InspeksiSumpController::class, 'preview'])->name('inspeksi.sump.preview');
    // Route::get('/inspeksi/sump/bundlepdf', [InspeksiSumpController::class, 'bundlepdf'])->name('inspeksi.sump.bundlepdf');
    // Route::get('/inspeksi/sump/cetak/{uuid}', [InspeksiSumpController::class, 'cetak'])->name('inspeksi.sump.cetak');
    // Route::get('/inspeksi/sump/download/{uuid}', [InspeksiSumpController::class, 'download'])->name('inspeksi.sump.download');

    //Inspeksi Element Penilaian Terhadap Kantin
    Route::get('/inspeksi/penilaianterhadapkantin', [InspeksiElementPenilaianTerhadapKantinController::class, 'index'])->name('inspeksi.penilaianterhadapkantin');
    Route::get('/inspeksi/penilaianterhadapkantin/insert', [InspeksiElementPenilaianTerhadapKantinController::class, 'insert'])->name('inspeksi.penilaianterhadapkantin.insert')->middleware('canAccess');
    Route::post('/inspeksi/penilaianterhadapkantin/post', [InspeksiElementPenilaianTerhadapKantinController::class, 'post'])->name('inspeksi.penilaianterhadapkantin.post');
    Route::get('/inspeksi/penilaianterhadapkantin/delete/{uuid}', [InspeksiElementPenilaianTerhadapKantinController::class, 'delete'])->name('inspeksi.penilaianterhadapkantin.delete');
    Route::get('/inspeksi/penilaianterhadapkantin/preview/{uuid}', [InspeksiElementPenilaianTerhadapKantinController::class, 'preview'])->name('inspeksi.penilaianterhadapkantin.preview');
    Route::get('/inspeksi/penilaianterhadapkantin/bundlepdf', [InspeksiElementPenilaianTerhadapKantinController::class, 'bundlepdf'])->name('inspeksi.penilaianterhadapkantin.bundlepdf');
    Route::get('/inspeksi/penilaianterhadapkantin/cetak/{uuid}', [InspeksiElementPenilaianTerhadapKantinController::class, 'cetak'])->name('inspeksi.penilaianterhadapkantin.cetak');
    Route::get('/inspeksi/penilaianterhadapkantin/download/{uuid}', [InspeksiElementPenilaianTerhadapKantinController::class, 'download'])->name('inspeksi.penilaianterhadapkantin.download');

    //Dashboard Safety
    Route::get('/safety/dashboard', [DashboardSafetyController::class, 'index'])->name('safety.dashboard');

    //Observasi Bank
    Route::get('/observasibank', [ObservasiBankController::class, 'index'])->name('observasibank');
    Route::get('/observasibank/insert', [ObservasiBankController::class, 'insert'])->name('observasibank.insert')->middleware('canAccess');
    Route::post('/observasibank/post', [ObservasiBankController::class, 'post'])->name('observasibank.post');
    Route::get('/observasibank/delete/{id}', [ObservasiBankController::class, 'delete'])->name('observasibank.delete');
    Route::get('/observasibank/preview/{uuid}', [ObservasiBankController::class, 'preview'])->name('observasibank.preview');
    Route::get('/observasibank/download/{uuid}', [ObservasiBankController::class, 'download'])->name('observasibank.download');
    Route::get('/observasibank/cetak/{uuid}', [ObservasiBankController::class, 'cetak'])->name('observasibank.cetak');
    Route::get('/observasi-bank/{uuid}/edit', [ObservasiBankController::class, 'edit'])->name('observasibank.edit');
    Route::put('/observasi-bank/{uuid}', [ObservasiBankController::class, 'update'])->name('observasibank.update');

    //Paylaod & Ritation
    Route::get('/payloadritation/all', [PayloadRitationController::class, 'index'])->name('payloadritation.index');
    Route::get('/payloadritation/exa', [PayloadRitationController::class, 'exa_new'])->name('payloadritation.exa');

    // Profile
    Route::post('/profile/change-password', [ProfileController::class, 'changePassword'])->name('profile.change-password');

    //Verifikasi Semua KLKH
    Route::get('/verifikasi/klkh', [VerifikasiKLKHController::class, 'index'])->name('verifikasi.klkh');
    Route::get('/verifikasi/klkh/preview/{uuid}', [VerifikasiKLKHController::class, 'preview'])->name('verifikasi.klkh.preview');
    Route::get('/verifikasi/klkh/all', [VerifikasiKLKHController::class, 'all'])->name('verifikasi.klkh.all');


    //Monitoring Laporan Kerja & KLKH
    Route::get('/monitoring-laporan-kerja-klkh', [MonitoringLaporanKerjaKLKHController::class, 'index'])->name('monitoringlaporankerjaklkh');

    //Roster Kerja Produksi
    Route::get('/roster-kerja/produksi', [RosterKerjaProduksiController::class, 'index'])->name('rosterkerja.produksi');
    Route::post('/roster-kerja/produksi/import', [RosterKerjaProduksiController::class, 'import'])->name('rosterkerja.produksi.import');
    Route::post('/roster-kerja/produksi/delete', [RosterKerjaProduksiController::class, 'delete'])->name('rosterkerja.produksi.delete');
    Route::get('/roster-kerja/produksi/export', [RosterKerjaProduksiController::class, 'export'])->name('rosterkerja.produksi.export');
    Route::get('/roster-kerja/produksi/templateExcel', [RosterKerjaProduksiController::class, 'templateExcel'])->name('rosterkerja.produksi.templateExcel');

    //Roster Kerja Safety
    Route::get('/roster-kerja/safety', [RosterKerjaSafetyController::class, 'index'])->name('rosterkerja.safety');
    Route::post('/roster-kerja/safety/import', [RosterKerjaSafetyController::class, 'import'])->name('rosterkerja.safety.import');
    Route::post('/roster-kerja/safety/delete', [RosterKerjaSafetyController::class, 'delete'])->name('rosterkerja.safety.delete');
    Route::get('/roster-kerja/safety/export', [RosterKerjaSafetyController::class, 'export'])->name('rosterkerja.safety.export');
    Route::get('/roster-kerja/safety/templateExcel', [RosterKerjaSafetyController::class, 'templateExcel'])->name('rosterkerja.safety.templateExcel');

    //Monitoring Payload
    Route::get('/monitoring-payload', [MonitoringPayloadController::class, 'index'])->name('monitoringpayload');

    // User
    Route::get('/user/index', [UserController::class, 'index'])->name('user.index')->middleware('canAccess');
    Route::post('/user/insert', [UserController::class, 'insert'])->name('user.insert');
    Route::post('/user/change-role/{id}', [UserController::class, 'changeRole'])->name('user.change-role');
    Route::get('/user/reset-password/{id}', [UserController::class, 'resetPassword'])->name('user.reset-password');
    Route::get('/user/status-enabled/{id}', [UserController::class, 'statusEnabled'])->name('user.status-enabled');

    //P2H
    Route::get('/safety/p2h', [P2HController::class, 'index'])->name('p2h.index');
    Route::get('/safety/p2h/dashboard', [P2HController::class, 'dashboard'])->name('p2h.dashboard');
    Route::get('/safety/p2h/api', [P2HController::class, 'api'])->name('p2h.api');
    Route::get('/safety/p2h/detail', [P2HController::class, 'detail'])->name('p2h.detail');
    Route::get('/safety/p2h/monitoring', [P2HController::class, 'monitoring'])->name('monitoring.p2h')->middleware('canAccess');
    Route::get('/safety/p2h/api/monitoring', [P2HController::class, 'api_monitoring'])->name('p2h.api_monitoring');
    Route::get('/safety/p2h/detail_monitoring', [P2HController::class, 'detail_monitoring'])->name('p2h.detail_monitoring');
    Route::post('/safety/p2h/verifikasi', [P2HController::class, 'verifikasi'])->name('p2h.verifikasi');
    Route::get('/safety/p2h/show', [P2HController::class, 'show'])->name('p2h.show');
    Route::post('/safety/p2h/detail/post', [P2HController::class, 'detail_post'])->name('p2h.detail.post');
    Route::get('/safety/p2h/preview/{uuid}', [P2HController::class, 'preview'])->name('p2h.preview');
    Route::get('/safety/p2h/verified/superintendent/{uuid}', [P2HController::class, 'verifiedSuperintendent'])->name('p2h.verified.superintendent');
    Route::get('/safety/p2h/cetak/{uuid}', [P2HController::class, 'cetak'])->name('p2h.cetak');
    Route::get('/safety/p2h/download/{uuid}', [P2HController::class, 'download'])->name('p2h.download');
    Route::get('/safety/p2h/login-operator', [P2HController::class, 'login_operator'])->name('p2h.login_operator');
    Route::get('/safety/p2h/api/login-operator', [P2HController::class, 'apiLogin_operator'])->name('p2h.apiLoginOperator');


    //KKH
    Route::get('/kkh/all', [KKHController::class, 'all'])->name('kkh.all')->middleware('canAccess');
    Route::get('/kkh/all/api', [KKHController::class, 'all_api'])->name('kkh.all_api');
    Route::get('/kkh/all/name', [KKHController::class, 'all_name'])->name('kkh.all_name');
    Route::get('/kkh/name', [KKHController::class, 'name'])->name('kkh.name')->middleware('canAccess');
    Route::post('/kkh/verifikasi', [KKHController::class, 'verifikasi'])->name('kkh.verifikasi');
    Route::post('/kkh/verifikasi_p3k', [KKHController::class, 'verifikasiP3K'])->name('kkh.verifikasi_p3k');
    Route::get('/kkh/download', [KKHController::class, 'download'])->name('kkh.download');
    Route::get('/kkh/dashboard', [KKHController::class, 'dashboard'])->name('kkh.dashboard');

    //Job Pending Produksi
    Route::get('/job-pending/produksi', [JobPendingProduksiController::class, 'index'])->name('jobpending.produksi')->middleware('canAccess');
    Route::get('/job-pending/produksi/insert', [JobPendingProduksiController::class, 'insert'])->name('jobpending.produksi.insert')->middleware('canAccess');
    Route::post('/job-pending/produksi/post', [JobPendingProduksiController::class, 'post'])->name('jobpending.produksi.post');
    Route::post('/job-pending/produksi/catatanPenerima/{uuid}', [JobPendingProduksiController::class, 'catatanPenerima'])->name('jobpending.produksi.catatanPenerima');
    Route::get('/job-pending/produksi/show/{uuid}', [JobPendingProduksiController::class, 'show'])->name('jobpending.produksi.show');
    Route::get('/job-pending/produksi/cetak/{uuid}', [JobPendingProduksiController::class, 'cetak'])->name('jobpending.produksi.cetak');
    Route::get('/job-pending/produksi/download/{uuid}', [JobPendingProduksiController::class, 'download'])->name('jobpending.produksi.download');
    Route::get('/job-pending/produksi/verifikasi/{uuid}', [JobPendingProduksiController::class, 'verifikasi'])->name('jobpending.produksi.verifikasi');
    Route::get('/job-pending/produksi/detail', [JobPendingProduksiController::class, 'detail'])->name('jobpending.produksi.detail')->middleware('canAccess');
    Route::get('/job-pending/produksi/apiDetail', [JobPendingProduksiController::class, 'apiDetail'])->name('jobpending.produksi.apiDetail');
    Route::get('/job-pending/produksi/excelDetail', [JobPendingProduksiController::class, 'excelDetail'])->name('jobpending.produksi.excelDetail');

    //Job Pending Safety
    Route::get('/job-pending/safety', [JobPendingSafetyController::class, 'index'])->name('jobpending.safety')->middleware('canAccess');
    Route::get('/job-pending/safety/insert', [JobPendingSafetyController::class, 'insert'])->name('jobpending.safety.insert')->middleware('canAccess');
    Route::post('/job-pending/safety/post', [JobPendingSafetyController::class, 'post'])->name('jobpending.safety.post');
    Route::post('/job-pending/safety/catatanPenerima/{uuid}', [JobPendingSafetyController::class, 'catatanPenerima'])->name('jobpending.safety.catatanPenerima');
    Route::get('/job-pending/safety/show/{uuid}', [JobPendingSafetyController::class, 'show'])->name('jobpending.safety.show');
    Route::get('/job-pending/safety/cetak/{uuid}', [JobPendingSafetyController::class, 'cetak'])->name('jobpending.safety.cetak');
    Route::get('/job-pending/safety/download/{uuid}', [JobPendingSafetyController::class, 'download'])->name('jobpending.safety.download');
    Route::get('/job-pending/safety/verifikasi/{uuid}', [JobPendingSafetyController::class, 'verifikasi'])->name('jobpending.safety.verifikasi');
    Route::get('/job-pending/safety/detail', [JobPendingSafetyController::class, 'detail'])->name('jobpending.safety.detail')->middleware('canAccess');
    Route::get('/job-pending/safety/apiDetail', [JobPendingSafetyController::class, 'apiDetail'])->name('jobpending.safety.apiDetail');
    Route::get('/job-pending/safety/excelDetail', [JobPendingSafetyController::class, 'excelDetail'])->name('jobpending.safety.excelDetail');

    //Staging Plan
    Route::get('/staging-plan', [StagingPlanController::class, 'index'])->name('stagingplan')->middleware('canAccess');
    Route::get('/staging-plan/insert', [StagingPlanController::class, 'insert'])->name('stagingplan.insert');
    Route::get('/staging-plan/delete/{uuid}', [StagingPlanController::class, 'delete'])->name('stagingplan.delete');
    Route::post('/staging-plan/post', [StagingPlanController::class, 'post'])->name('stagingplan.post');
    Route::get('/staging-plan/preview/{uuid}', [StagingPlanController::class, 'preview'])->name('stagingplan.preview');
    Route::get('/file-staging-plan/{uuid}', function ($uuid) {

        $data = StagingPlan::where('uuid', $uuid)
            ->where('statusenabled', true)
            ->firstOrFail();

        $pdfUrl = $data->document;

        $response = Http::withOptions([
            'verify' => false,
            'timeout' => 30,
        ])->get($pdfUrl);

        if (!$response->ok()) {
            abort(404);
        }

       $contentType = $response->header('Content-Type');
        return Response::make(
            $response->body(),
            200,
            [
                'Content-Type'         => $contentType,
                'Content-Disposition' => 'inline',
            ]
        );

    })->name('fileStagingPlan.show');

    //Matching Fleet
    Route::get('/matching-fleet', [MatchingFleetController::class, 'index'])->name('matchingfleet')->middleware('canAccess');

    //Diggibility
    Route::get('/diggibility', [DiggibilityController::class, 'index'])->name('diggibility')->middleware('canAccess');
    Route::get('/diggibility/insert', [DiggibilityController::class, 'insert'])->name('diggibility.insert');
    Route::get('/diggibility/download/{id}', [DiggibilityController::class, 'download'])->name('diggibility.download');
    Route::get('/diggibility/preview/{id}', [DiggibilityController::class, 'previewTemplate'])->name('diggibility.preview');
    Route::post('/diggibility/send-whatsapp/{id}', [DiggibilityController::class, 'sendWhatsapp'])->name('diggibility.sendWhatsapp');
    Route::get('/diggibility/wa/{id}', [DiggibilityController::class, 'wa'])->name('diggibility.wa');
    Route::post('/diggibility/post', [DiggibilityController::class, 'post'])->name('diggibility.post');
    Route::get('/diggibility/show/{id}', [DiggibilityController::class, 'show'])->name('diggibility.show');
    Route::delete('/diggibility/destroy/{id}', [DiggibilityController::class, 'destroy'])->name('diggibility.destroy');
    Route::post('/diggibility/{id}/follow-up', [DiggibilityController::class, 'saveFollowUp'])->name('diggibility.followup');

    // Log
    Route::get('/log/index', [LogController::class, 'index'])->name('log.index')->middleware('canAccess');

    //Permisision
    Route::get('/permission', [PermissionController::class, 'index'])->name('permission.index');
    Route::post('/permission/save-role', [PermissionController::class, 'saveRole'])->name('permission.saveRole');
    Route::post('/permission/save-dept', [PermissionController::class, 'saveDept'])->name('permission.saveDept');

    //Reference Config
    Route::get('/reference', [ReferenceController::class, 'index'])->name('reference.index')->middleware('canAccess');
    Route::post('/reference/insert', [ReferenceController::class, 'insert'])->name('reference.insert');
    Route::post('/reference/update/{id}', [ReferenceController::class, 'update'])->name('reference.update');

    //Profile
    Route::get('/profile', [ProfileController::class, 'index'])->name('profile.index');
});
Route::get('/verified/{encodedNik}', [VerifiedController::class, 'index'])->name('verified.index');


