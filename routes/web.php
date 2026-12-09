<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\LoginController;

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\PatientsController;
use App\Http\Controllers\PatientEmpController;
use App\Http\Controllers\MedicineController;
use App\Http\Controllers\ChiefComplaintController;
use App\Http\Controllers\CategoryComplaintController;
use App\Http\Controllers\MedicalServicesController;
use App\Http\Controllers\AccidentInjuryController;

use App\Http\Controllers\AdConfirmApplicantController;

use App\Http\Controllers\AppointmentsController;
use App\Http\Controllers\LogbookController;
use App\Http\Controllers\PDFreportController;
use App\Http\Controllers\ReportsController;
use App\Http\Controllers\ReportsMedicalStatisticController;
use App\Http\Controllers\ReportsMedicineController;
use App\Http\Controllers\ReportsStockMedicineController;
use App\Http\Controllers\UserController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

Route::group(['middleware'=>['guest']],function(){
    Route::get('/', function () {
        return view('login');
    });

    Route::get('/login',[LoginController::class,'loginView'])->name('getLogin');
    Route::post('/login/auth',[LoginController::class,'loginAuthenticate'])->name('postLogin');
});

Route::group(['middleware'=>['login_auth']],function(){
    Route::get('/dashboard',[DashboardController::class,'index'])->name('dashboard.index');
    Route::get('/dashboard/data',[DashboardController::class,'data'])->name('dashboard.data');
    Route::get('/logout',[DashboardController::class,'logout'])->name('logout');

    Route::prefix('/patient')->group(function () {
        Route::get('/students',[PatientsController::class,'index'])->name('patients.students');
        Route::get('/students/search',[PatientsController::class,'show'])->name('patients.show');
        Route::get('/students/{adid}',[PatientsController::class,'showdetails'])->name('patients.details');
        Route::post('/student/show/moreinfo/update', [PatientsController::class, 'update'])->name('patients.update');
        Route::post('/student/show/moreinfo/historyupdate', [PatientsController::class, 'studentsHistory'])->name('patients.studentsHistory');

        Route::get('/guest',[PatientsController::class,'showguest'])->name('patients.showguest');
        Route::get('/guest/search',[PatientsController::class,'searchguest'])->name('patients.guest.search');
        Route::post('/guest/add',[PatientsController::class,'create'])->name('patients.create');
        Route::post('/guest/update',[PatientsController::class,'updateguest'])->name('patients.guest.update');

        Route::get('/employee/search', [PatientEmpController::class, 'search'])->name('patients.employee.search');
        Route::get('/employee/details/{id}',[PatientEmpController::class,'showempdetails'])->name('patients.employee.empdetails');

        Route::get('/portal/provinces/{region_id}', [PatientsController::class, 'getPortalProvinces'])->name('getPortalProvinces');
        Route::get('/portal/cities/{province_id}', [PatientsController::class, 'getPortalCities'])->name('getPortalCities');
        Route::get('/portal/barangays/{city_id}', [PatientsController::class, 'getPortalBarangays'])->name('getPortalBarangays');

        Route::get('/students/prehe-report/{id}', [PDFreportController::class,'showprehepdf'])->name('showprehepdf');
    });

    Route::prefix('/all')->group(function () {
        Route::get('/medicine',[MedicineController::class,'index'])->name('medicine.index');
        Route::get('/medicine/list/ajax', [MedicineController::class, 'getmedicineRead'])->name('getmedicineRead');
        Route::get('/medicine/batches/{id}', [MedicineController::class, 'medicineBatchesRead'])->name('medicineBatchesRead');
        Route::post('/medicine/add', [MedicineController::class, 'medicineCreate'])->name('medicineCreate');
        Route::post('/medicine/batch/add', [MedicineController::class, 'medicineBatchCreate'])->name('medicineBatchCreate');
        Route::post('/medicine/batch/update', [MedicineController::class, 'medicineBatchUpdate'])->name('medicineBatchUpdate');
        Route::post('/medicineUpdate', [MedicineController::class, 'medicineUpdate'])->name('medicineUpdate');
        Route::post('/medicineDelete/{id}', [MedicineController::class, 'medicineDelete'])->name('medicineDelete');
    });

    Route::prefix('/complaints')->group(function () {
        Route::get('/chief',[ChiefComplaintController::class,'index'])->name('complaint.index');
        Route::get('/chief/show',[ChiefComplaintController::class,'show'])->name('complaint.show');
        Route::post('/chief/add',[ChiefComplaintController::class,'create'])->name('complaint.create');
        Route::post('/chief/update',[ChiefComplaintController::class,'update'])->name('complaint.update');
        Route::post('/chief/destroy/{id}',[ChiefComplaintController::class,'delete'])->name('complaint.delete');

        Route::get('/categorylist/view/fetch',[CategoryComplaintController::class,'show'])->name('category.show');
        Route::post('/categorylist/view/add',[CategoryComplaintController::class,'create'])->name('category.create');
        Route::post('/categorylist/view/update',[CategoryComplaintController::class,'update'])->name('category.update');
    });

    Route::prefix('/medical')->group(function () {
        Route::get('services/list',[MedicalServicesController::class,'index'])->name('medservices.index');
        Route::get('services/show',[MedicalServicesController::class,'show'])->name('medservices.show');
        Route::post('services/add',[MedicalServicesController::class,'create'])->name('medservices.create');
        Route::post('/services/update',[MedicalServicesController::class,'update'])->name('medservices.update');
        Route::post('services/destroy/{id}',[MedicalServicesController::class,'delete'])->name('medservices.delete');
    });

    Route::prefix('/nature')->group(function () {
        Route::get('injury/list',[AccidentInjuryController::class,'index'])->name('accident.index');
        Route::get('injury/show',[AccidentInjuryController::class,'show'])->name('accident.show');
        Route::post('injury/add',[AccidentInjuryController::class,'create'])->name('accident.create');
        Route::post('injury/update',[AccidentInjuryController::class,'update'])->name('accident.update');
    });

    Route::prefix('/admission')->group(function () {
        Route::get('/pre-enrollment',[AdConfirmApplicantController::class,'index'])->name('admission.index');
        Route::get('/pre-enrollment/search',[AdConfirmApplicantController::class,'store'])->name('admission.store');
        Route::get('/pre-enrollment/search/fetch',[AdConfirmApplicantController::class,'show'])->name('admission.show');
        Route::post('/pre-enrollment/search/update',[AdConfirmApplicantController::class,'updateMDHUdocs'])->name('admission.updateMDHUdocs');
        Route::post('/collegelist/encrypt', [AdConfirmApplicantController::class, 'idcrypt'])->name('idcrypt');
        Route::get('/pre-enrollment/search/view/{id}',[PatientsController::class,'showdetails'])->name('patients.pehedetails');
    });

    Route::prefix('/appointment')->group(function () {
        Route::get('/walkins',[AppointmentsController::class,'index'])->name('appointment.walkin');
        Route::get('/walkins/details/{adid}',[AppointmentsController::class,'walkinconsultdetails'])->name('appointment.walkin.details');
        Route::get('/walkins/empdetails/{emp_ID}',[AppointmentsController::class,'walkinconsultempdetails'])->name('appointment.walkin.empdetails');
        Route::get('/walkins/guestdetails/{patientID}',[AppointmentsController::class,'walkinconsultguestdetails'])->name('appointment.walkin.guestdetails');
        Route::get('/walkins/fetchguest/{patientID}',[AppointmentsController::class,'getwalkinguestconsult'])->name('getwalkinguestconsult.walkin');
        Route::get('/walkins/referralfetchguest/{patientID}',[AppointmentsController::class,'getwalkinguestreferral'])->name('getwalkinguestreferral.walkin');
        Route::get('/walkins/fetch/{adid}',[AppointmentsController::class,'getwalkinconsult'])->name('getwalkinconsult.walkin');
        Route::get('/walkins/fetchemp/{emp_ID}',[AppointmentsController::class,'getwalkinempconsult'])->name('getwalkinempconsult.walkin');
        Route::post('/walkins/add',[AppointmentsController::class,'createWalkinConsultation'])->name('appointment.walkinconsult.store');
        Route::post('/walkins/update',[AppointmentsController::class,'updateWalkinConsultation'])->name('appointment.walkinconsult.update');
        Route::get('/walkins/delete/{id}', [AppointmentsController::class, 'walkinConsultDelete'])->name('appointment.walkinconsult.delete');

        Route::get('/walkins/referralfetch/{adid}',[AppointmentsController::class,'getwalkinreferral'])->name('getwalkinreferral.walkin');
        Route::get('/walkins/referralfetchemp/{emp_ID}',[AppointmentsController::class,'getwalkinempreferral'])->name('getwalkinempreferral.walkin');
        Route::post('/walkins/referral/add',[AppointmentsController::class,'createWalkinReferral'])->name('appointment.walkinreferral.store');
        Route::post('/walkins/referral/update',[AppointmentsController::class,'updateWalkinReferral'])->name('appointment.walkinreferral.update');
        Route::post('/walkins/referral/delete/{id}', [AppointmentsController::class, 'walkinReferralDelete'])->name('appointment.walkinreferral.delete');

        Route::get('/online',[AppointmentsController::class,'onlineappoint'])->name('appointment.online');
    });

    Route::prefix('/logbook')->group(function () {
        Route::get('/',[LogbookController::class,'index'])->name('logbook.index');
        Route::get('/fetch',[LogbookController::class,'show'])->name('logbook.show');
        Route::get('/pdf',[LogbookController::class,'pdf'])->name('logbook.pdf');
    });

    Route::prefix('/generate')->group(function () {
        Route::get('/reports/consultation',[ReportsController::class,'walkinsearch'])->name('reports.walkinsearch');
        Route::get('/reports/consultation/show/walkin-search-result',[ReportsController::class,'walkinsearchresult'])->name('walkin.search.result');
        Route::get('/reports/consultation/show/walkin-search-result/json',[ReportsController::class,'walkinsearchresultJson'])->name('walkin.search.result.json');

        Route::get('/reports/medical/statistic',[ReportsMedicalStatisticController::class,'index'])->name('reports.medical.statistic');
        Route::get('/reports/medical/statistic/view',[ReportsMedicalStatisticController::class,'store'])->name('reports.medical.statistic.store');
        Route::get('/reports/medical/statistic/generate',[ReportsMedicalStatisticController::class,'generate'])->name('reports.medical.statistic.generate');
        Route::get('/reports/medical/statistic/newcase/generate',[ReportsMedicalStatisticController::class,'generateNewCase'])->name('reports.medical.statistic.newcase.generate');

        Route::get('/reports/medicine',[ReportsMedicineController::class,'index'])->name('reports.medicine');
        Route::get('/reports/medicine/view',[ReportsMedicineController::class,'store'])->name('reports.medicine.store');
        Route::get('/reports/medicine/generate',[ReportsMedicineController::class,'generate'])->name('reports.medicine.generate');

        Route::get('/reports/stock/medicine',[ReportsStockMedicineController::class,'index'])->name('reports.stockmedicine');
        Route::get('/reports/stock/medicine/fetch',[ReportsStockMedicineController::class,'fetch'])->name('getStockMedicines');
        Route::get('/reports/stock/medicine/view',[ReportsStockMedicineController::class,'store'])->name('reports.stockmedicine.store');
        Route::get('/reports/stock/medicine/generate',[ReportsStockMedicineController::class,'generate'])->name('reports.stockmedicine.generate');
    });

    Route::prefix('/users')->group(function () {
        Route::get('/list',[UserController::class,'index'])->name('users.list');
        Route::post('/list/add', [UserController::class, 'create'])->name('user.create');
        Route::get('/list/add', [UserController::class, 'create'])->name('user.create');
        Route::get('/list/ajax', [UserController::class, 'show'])->name('user.show');
        Route::post('/list/update', [UserController::class, 'update'])->name('user.update');
        Route::post('/list/update/pass', [UserController::class, 'userPassUpdate'])->name('userPassUpdate');
        Route::post('/list/update/status', [UserController::class, 'userStatusUpdate'])->name('userStatusUpdate');
    });
});
