<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\PatientController;
use App\Http\Controllers\BhwController;
use App\Http\Controllers\StaffController;
use App\Http\Controllers\ClinicalEncodingController;
use App\Http\Controllers\PatientDatabaseController;
use App\Http\Controllers\PepComplianceController;
use App\Http\Controllers\visualAnalyticsController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\TreatmentTrackerController;
use App\Http\Controllers\ForecastingController;
use App\Http\Controllers\SystemToolsController;
use App\Http\Controllers\ItDashboardController;
use App\Http\Controllers\GisMapController;
use App\Http\Controllers\UserManagementController;
use Illuminate\Http\Request;

Route::get('/', function () {
    return view('welcome_portal');
});

// Hidden Login Portal (Blocked for already logged-in users)
Route::middleware('guest')->group(function () {
    Route::get('/cchd-secure-portal', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.submit');
});

Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');

Route::middleware('auth')->group(function () {
    Route::get('/keep-alive', fn() => response()->noContent())->name('keep-alive');
});

// Role Dashboards
// Everything under /admin needs a logged-in Admin (see App\Http\Middleware\EnsureAdmin)
Route::prefix('admin')->middleware('admin')->group(function () {
    Route::get('/dashboard', [App\Http\Controllers\AdminController::class, 'dashboard'])->name('admin.dashboard');

    Route::get('/spatial-map', [GisMapController::class, 'index'])->name('admin.gis_map');
    Route::get('/spatial-map/data', [GisMapController::class, 'data'])->name('admin.gis_map.data');

    Route::get('/analytics', [visualAnalyticsController::class, 'visualAnalytics'])->name('admin.analytics');

    Route::get('/export/monthly-csv', [visualAnalyticsController::class, 'exportMonthlyCsv'])
        ->name('admin.export.monthly');

    Route::get('/export/annual-report', [visualAnalyticsController::class, 'exportAnnualReport'])
        ->name('admin.export.annual');

    Route::get('/admin/generate-report', [visualAnalyticsController::class, 'generateReport'])->name('admin.generate.report');
    // Para sa pag-export sa CSV file
    Route::get('/report/export-csv', [visualAnalyticsController::class, 'exportCsv'])->name('report.export.csv');

    Route::get('/compliance', [App\Http\Controllers\AdminController::class, 'compliance'])->name('admin.compliance');
    Route::get('/compliance/export', [App\Http\Controllers\AdminController::class, 'complianceExport'])->name('admin.compliance.export');

    Route::get('/forecasting', [ForecastingController::class, 'index'])->name('admin.forecasting');
    Route::post('/forecasting/save', [ForecastingController::class, 'save'])->name('admin.forecasting.save');

    Route::get('/system-management', [AdminController::class, 'systemManagement'])->name('admin.usm');

    Route::post('/system-management/store-user', function (Illuminate\Http\Request $request) {
        $request->validate([
            'username'            => 'required|string|max:50|unique:users,username',
            'full_name'           => 'required|string|max:100',
            'role'                => ['required', \Illuminate\Validation\Rule::in(UserManagementController::ROLES)],
            'password'            => 'required|min:6',
            'barangay_assignment' => 'nullable|string|max:100',
        ], ['role.in' => 'Please choose a valid role. Only one Admin account is allowed.']);

        DB::table('users')->insert([
            'username'            => $request->username,
            'password_hash'       => bcrypt($request->password),
            'full_name'           => $request->full_name,
            'role'                => $request->role,
            'is_active'           => 1,
            'created_at'          => now(),
            'barangay_assignment' => $request->role === 'BHW' ? $request->barangay_assignment : null,
        ]);

        \App\Support\Audit::log('user_created', "Created {$request->role} account '{$request->username}' ({$request->full_name})");

        return redirect()->route('admin.usm')->with('success', 'User account created successfully!');
    })->name('admin.store-user');

    // Edit / delete user accounts, and the patient list
    Route::put('/system-management/users/{userId}', [UserManagementController::class, 'updateUser'])->whereNumber('userId')->name('admin.users.update');
    Route::delete('/system-management/users/{userId}', [UserManagementController::class, 'deleteUser'])->whereNumber('userId')->name('admin.users.delete');
    Route::get('/system-management/patients', [UserManagementController::class, 'patients'])->name('admin.patients');
    Route::get('/system-management/patients/{patientId}', [UserManagementController::class, 'showPatient'])->name('admin.patients.show');
    Route::delete('/system-management/patients/{patientId}', [UserManagementController::class, 'deletePatient'])->name('admin.patients.delete');

    // System tools (Admin only, enforced in the controller): backups, auto-backup, audit logs, import
    Route::prefix('system')->group(function () {
        Route::get('/backups', [SystemToolsController::class, 'backups'])->name('admin.system.backups');
        Route::post('/backups', [SystemToolsController::class, 'createBackup'])->name('admin.system.backups.create');
        Route::get('/backups/download', [SystemToolsController::class, 'downloadBackup'])->name('admin.system.backups.download');
        Route::delete('/backups/{file}', [SystemToolsController::class, 'deleteBackup'])->name('admin.system.backups.delete');
        Route::get('/auto-backup', [SystemToolsController::class, 'autoBackup'])->name('admin.system.auto-backup');
        Route::post('/auto-backup', [SystemToolsController::class, 'saveAutoBackup'])->name('admin.system.auto-backup.save');
        Route::get('/audit-logs', [SystemToolsController::class, 'auditLogs'])->name('admin.system.audit-logs');
        Route::get('/audit-logs/export', [SystemToolsController::class, 'exportAuditLogs'])->name('admin.system.audit-logs.export');
        Route::post('/import-cases/chunk', [SystemToolsController::class, 'importChunk'])->name('admin.system.import-cases.chunk');
        Route::post('/import-cases', [SystemToolsController::class, 'importCases'])->name('admin.system.import-cases');
        Route::get('/import-cases/template', [SystemToolsController::class, 'importTemplate'])->name('admin.system.import-cases.template');
    });
});

// Staff Routes
Route::prefix('staff')->middleware(['auth', 'role:Staff'])->group(function () {
    Route::get('/dashboard', [StaffController::class, 'newDashboard'])->name('staff.newdashboard');
    Route::get('/queue', [StaffController::class, 'dashboard'])->name('staff.dashboard');
    Route::post('/philhealth/{inflow_record_id}/verify', [StaffController::class, 'verifyPhilhealth'])->name('staff.philhealth.verify');
    Route::post('/staff/call-patient/{inflowRecordId}', [App\Http\Controllers\StaffController::class, 'callPatient'])
        ->name('staff.call-patient');

    Route::get('/case-encoding/{inflow_record_id?}', [StaffController::class, 'caseEncoding'])->name('staff.case-encoding');
    Route::post('/case-encoding/{inflow_record_id}/store', [StaffController::class, 'storeCaseEncoding'])->name('staff.store-case-encoding');

    Route::get('/patient-lookup', [StaffController::class, 'patientLookup'])->name('staff.patient-lookup');

    Route::get('/patient-verification', [StaffController::class, 'patientVerification'])->name('staff.patient-verification');
    Route::post('/verify-attendance/{inflow_record_id}', [StaffController::class, 'verifyAttendance'])->name('staff.verify-attendance');
    Route::post('/staff/bhw-referral/{referral_id}/verify', [StaffController::class, 'verifyBhwReferral'])->name('staff.verify-bhw-referral');
    Route::post('/queue/remove/{inflow_record_id}', [StaffController::class, 'removeFromQueue'])->name('staff.remove-from-queue');
});

// Healthworker Routes
Route::prefix('healthworker')->middleware(['auth', 'role:Health Worker'])->group(function () {
    Route::get('/dashboard', [ClinicalEncodingController::class, 'dashboard'])->name('healthworker.dashboard');
    Route::post('/cases/{bite_case_id}/claim', [ClinicalEncodingController::class, 'claim'])->name('healthworker.case.claim');
    Route::post('/cases/{bite_case_id}/release', [ClinicalEncodingController::class, 'release'])->name('healthworker.case.release');

    // Clinical Encoding (Sections VI-IX), connected to the real bite_cases queue
    Route::get('/clinical-encoding/{bite_case_id?}', [ClinicalEncodingController::class, 'sectionVI'])
        ->name('healthworker.clinical-encoding');
    Route::post('/clinical-encoding/{bite_case_id}', [ClinicalEncodingController::class, 'storeSectionVI']);

    Route::get('/clinical-encoding/section-vii/{bite_case_id?}', [ClinicalEncodingController::class, 'sectionVII'])
        ->name('healthworker.ce-vii');
    Route::post('/clinical-encoding/section-vii/{bite_case_id}', [ClinicalEncodingController::class, 'storeSectionVII']);

    Route::get('/clinical-encoding/section-viii/{bite_case_id?}', [ClinicalEncodingController::class, 'sectionVIII'])
        ->name('healthworker.ce-viii');
    Route::post('/clinical-encoding/section-viii/{bite_case_id}', [ClinicalEncodingController::class, 'storeSectionVIII']);

    Route::get('/clinical-encoding/section-ix/{bite_case_id?}', [ClinicalEncodingController::class, 'sectionIX'])
        ->name('healthworker.ce-ix');
    Route::post('/clinical-encoding/section-ix/{bite_case_id}', [ClinicalEncodingController::class, 'storeSectionIX']);

    Route::get('/treatment-tracker', [TreatmentTrackerController::class, 'index'])->name('healthworker.treatment-tracker');

    Route::get('/patient-database', [PatientDatabaseController::class, 'index'])->name('healthworker.patient-database');

    Route::get('/compliance', [PepComplianceController::class, 'index'])->name('healthworker.compliance');
    Route::get('/compliance/export', [PepComplianceController::class, 'export'])->name('healthworker.compliance.export');
});

// BHW Routes (referral dashboard, referral form, submission, print)
Route::prefix('bhw')->middleware(['auth', 'role:BHW'])->group(function () {
    Route::get('/dashboard', [BhwController::class, 'dashboard'])->name('bhw.dashboard');

    Route::get('/referral', function () {
        return view('bhw.referral_form');
    })->name('bhw.referral');

    Route::post('/referral/store', [BhwController::class, 'storeReferral'])->name('bhw.store');

    Route::get('/referral/{id}/print', [BhwController::class, 'printReferral'])->name('bhw.print');
});

// IT Routes
Route::prefix('it')->middleware(['auth', 'role:IT'])->group(function () {
    Route::get('/dashboard', [ItDashboardController::class, 'index'])->name('it.dashboard');
    Route::post('/sms/test', [ItDashboardController::class, 'sendTest'])->name('it.sms.test');
    Route::post('/sms/run', [ItDashboardController::class, 'runNow'])->name('it.sms.run');
    Route::post('/sms/{smsId}/retry', [ItDashboardController::class, 'retry'])->name('it.sms.retry');
    Route::post('/sms/late', [ItDashboardController::class, 'runLateNow'])->name('it.sms.late');
});

// Public Patient-Facing Pages
Route::get('/patient/register', function () {
    return view('patient.Patient_Registration_Dashboard');
})->name('patient.register');

Route::get('/patient/New_patient', function () {
    return view('patient.New_Record_Registration');
})->name('patient.new-patient');

Route::get('/get-referral-data/{referral_id}', [PatientController::class, 'getReferralData'])->name('get.referral.data');

Route::get('/patient/Returning_Patient', function () {
    return view('patient.Returning_Patient_Registration');
})->name('patient.returning-patient');

Route::get('/patient/tracking-portal', function (Request $request) {
    $request->session()->forget('tracking');   // opening the form again ends the previous look-up
    return view('patient.Tracking_Portal');
})->name('patient.tracking.portal');

// Tracking Portal lookup (Tracking ID + date of birth, POST so neither ends up in a URL or a log)
Route::post('/patient/tracking-portal/lookup', [PatientController::class, 'track'])->middleware('throttle:12,1')->name('patient.tracking.lookup');

// Tracking Portal result page (needs a successful look-up in the last 20 minutes)
Route::get('/patient/tracking-portal/result', [PatientController::class, 'trackResult'])->name('patient.tracking.result');

// Public map data (counts per barangay only, no patient details)
Route::get('/public/gis-data', [GisMapController::class, 'data'])->name('public.gis_data');

Route::get('/patient/queue/normal', function () {
    return view('patient.NQ_confirmation');
})->name('patient.queue.normal');

Route::get('/patient/queue/priority', function () {
    return view('patient.PQ_confirmation');
})->name('patient.queue.priority');

// Walk-in New Patient self-registration (Section I + II)
Route::post('/patient/new-submit', function (Request $request) {
    // BHW Referral ID must match a real referral on file and must not be used yet
    $referralId = trim((string) $request->input('bhw_referral_id'));
    $referral = DB::table('bhw_referral_info')
        ->where('reference_no', $referralId)
        ->first();

    if (!$referral) {
        return back()
            ->withErrors(['bhw_referral_id' => 'This BHW Referral ID was not found. Please check it and try again.'])
            ->withInput();
    }

    $alreadyUsed = DB::table('inflow_general_particulars')
        ->where('bhw_referral_id', $referralId)
        ->exists();

    if ($alreadyUsed || in_array($referral->status, ['Arrived', 'Completed'], true)) {
        return back()
            ->withErrors(['bhw_referral_id' => 'This BHW Referral ID has already been used for a registration and cannot be reused.'])
            ->withInput();
    }

    $isPriority = $request->input('priority_status') !== 'none';
    $prefix = $isPriority ? 'P' : 'N';
    $queueDate = now()->toDateString();

    // Highest queue number of today with this prefix (resets daily). Not a count: a deleted patient leaves a gap
    $lastToday = (int) DB::table('inflow_general_particulars')
        ->where('queue_date', $queueDate)
        ->where('queue_id', 'LIKE', $prefix . '%')
        ->max(DB::raw('CAST(SUBSTRING(queue_id, 2) AS UNSIGNED)'));
    $queueId = $prefix . ($lastToday + 1);

    // Section I: General Particulars
    $inflowRecordId = DB::table('inflow_general_particulars')->insertGetId([
        'queue_id' => $queueId,
        'queue_date' => $queueDate,
        'id_number' => $request->input('valid_id_number'),
        'bhw_referral_id' => $referralId,
        'patient_name' => $request->input('full_name'),
        'age' => $request->input('age'),
        'sex' => ucfirst($request->input('sex')),
        'date_of_birth' => $request->input('date_of_birth'),
        'civil_status' => ucfirst($request->input('civil_status')),
        'contact_num' => $request->input('contact_number'),
        'barangay' => $request->input('barangay_of_incidence'),
        'philhealth_member' => $request->input('philhealth_member') === 'yes' ? 1 : 0,
        'philhealth_name' => $request->input('philhealth_member_name'),
        'philhealth_dob' => $request->input('philhealth_member_dob'),
        'status' => 'Pending',
    ]);

    // Section II: Other Personal Data (illness/allergy history)
    DB::table('inflow_other_personal_data')->insert([
        'inflow_record_id' => $inflowRecordId,
        'illness_history' => $request->input('current_illnesses'),
        'allergy_history' => $request->input('known_allergies'),
    ]);

    // Mark the BHW referral as Arrived so it cannot be reused
    DB::table('bhw_referral_info')
        ->where('reference_no', $referralId)
        ->update(['status' => 'Arrived']);

    $confirmation = [
        'queueNumber'  => $queueId,
        'patientName'  => trim((string) $request->input('full_name')),
        'registeredAt' => now()->format('M j, Y \\a\\t g:i A'),
    ];

    return $isPriority
        ? view('patient.PQ_confirmation', $confirmation)
        : view('patient.NQ_confirmation', $confirmation);
})->name('patient.new-submit');

// Returning Patient — search for an existing patient record
Route::get('/patient/search', [PatientController::class, 'search'])->middleware('throttle:15,1')->name('patient.search');

// Returning Patient — handle the returning patient form submission
Route::post('/patient/submit-registration-returning', [PatientController::class, 'storeReturning'])->middleware('throttle:15,1')->name('patient.submit.returning');

// New Patient (via BHW referral) — handle the form submission using the controller
Route::post('/patient/submit-registration', [PatientController::class, 'registerPatient'])->name('patient.submit');
