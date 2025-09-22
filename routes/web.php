<?php

use App\Http\Controllers\MobileUpdateController;    
use App\Http\Controllers\demographicUpdateController;    
use App\Http\Controllers\ChildEnrollController;
use App\Http\Controllers\PendingRequestController;    
use App\Http\Controllers\TransactionHistoryController;
use App\Http\Controllers\ServiceStatusController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\AdminReportController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserController;

Route::get('/', function () {
    if (auth()->check()) {
        return redirect()->route('dashboard');
    }
    return view('auth.login');
});
  // Geo endpoints for state/district selects (AJAX)
  Route::get('/admin/geo/states', [\App\Http\Controllers\GeoController::class, 'states'])->name('admin.geo.states');
  Route::get('/admin/geo/districts', [\App\Http\Controllers\GeoController::class, 'districts'])->name('admin.geo.districts');


Route::middleware([
    'auth:sanctum',
    config('jetstream.auth_session'),
    'verified',
])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Mobile Update Routes - Available to both Admin and MobileEmail
    Route::middleware(['role:ADMIN,MOBILE_EMAIL,OPERATOR'])->group(function () {
        Route::get('admin/mobileUpdate', [MobileUpdateController::class, 'index'])->name('admin.mobileUpdate');
        Route::get('admin/mobileUpdate/create', [MobileUpdateController::class, 'create'])->name('admin.mobileUpdate.create');
        Route::post('admin/mobileUpdate', [MobileUpdateController::class, 'store'])->name('admin.mobileUpdate.store');
        Route::delete('admin/mobileUpdate/{id}', [MobileUpdateController::class, 'destroy'])->name('admin.mobileUpdate.destroy');
        Route::get('admin/mobileUpdate/{id}', [MobileUpdateController::class, 'show'])->name('admin.mobileUpdate.show');
        Route::get('admin/mobileUpdate/{id}/edit', [MobileUpdateController::class, 'edit'])->name('admin.mobileUpdate.edit');
        Route::put('admin/mobileUpdate/{id}', [MobileUpdateController::class, 'update'])->name('admin.mobileUpdate.update');
        Route::get('admin/mobileUpdate/{id}/finger', [MobileUpdateController::class, 'editFinger'])->name('admin.mobileUpdate.finger');
        Route::get('admin/mobileUpdate/{id}/fingerall', [MobileUpdateController::class, 'editFingerAll'])->name('admin.mobileUpdate.fingerall');
       
    });
    Route::middleware(['role:ADMIN,MOBILE_EMAIL'])->group(function () {
        Route::post('/admin/mobileUpdate/{id}/status', [MobileUpdateController::class, 'updateStatus'])->name('admin.mobileUpdate.status');
        Route::get('admin/mobileUpdate/{id}/status', [MobileUpdateController::class, 'status'])->name('admin.mobileUpdate.status.show');
    });

    // Demographic Update Routes (mirror Mobile Update)
    Route::middleware(['role:ADMIN,MOBILE_EMAIL,OPERATOR'])->group(function () {
        Route::get('admin/demographicUpdate', [demographicUpdateController::class, 'index'])->name('admin.demographicUpdate');
        Route::get('admin/demographicUpdate/create', [demographicUpdateController::class, 'create'])->name('admin.demographicUpdate.create');
        Route::post('admin/demographicUpdate', [demographicUpdateController::class, 'store'])->name('admin.demographicUpdate.store');
        Route::delete('admin/demographicUpdate/{id}', [demographicUpdateController::class, 'destroy'])->name('admin.demographicUpdate.destroy');
        Route::get('admin/demographicUpdate/{id}', [demographicUpdateController::class, 'show'])->name('admin.demographicUpdate.show');
        Route::get('admin/demographicUpdate/{id}/edit', [demographicUpdateController::class, 'edit'])->name('admin.demographicUpdate.edit');
        Route::put('admin/demographicUpdate/{id}', [demographicUpdateController::class, 'update'])->name('admin.demographicUpdate.update');
        Route::get('admin/demographicUpdate/{id}/finger', [demographicUpdateController::class, 'editFinger'])->name('admin.demographicUpdate.finger');
        Route::get('admin/demographicUpdate/{id}/fingerall', [demographicUpdateController::class, 'editFingerAll'])->name('admin.demographicUpdate.fingerall');
        Route::get('admin/demographicUpdate/{id}/file/{field}', [demographicUpdateController::class, 'viewFile'])->name('admin.demographicUpdate.file');
    });
    Route::middleware(['role:ADMIN,MOBILE_EMAIL'])->group(function () {
        Route::post('/admin/demographicUpdate/{id}/status', [demographicUpdateController::class, 'updateStatus'])->name('admin.demographicUpdate.status');
        Route::get('admin/demographicUpdate/{id}/status', [demographicUpdateController::class, 'status'])->name('admin.demographicUpdate.status.show');
    });

    // Child Enrollment Routes (mirror Mobile Update)
    Route::middleware(['role:ADMIN,MOBILE_EMAIL,OPERATOR'])->group(function () {
        Route::get('admin/childEnroll', [ChildEnrollController::class, 'index'])->name('admin.childEnroll');
        Route::get('admin/childEnroll/create', [ChildEnrollController::class, 'create'])->name('admin.childEnroll.create');
        Route::post('admin/childEnroll', [ChildEnrollController::class, 'store'])->name('admin.childEnroll.store');
        Route::delete('admin/childEnroll/{id}', [ChildEnrollController::class, 'destroy'])->name('admin.childEnroll.destroy');
        Route::get('admin/childEnroll/{id}', [ChildEnrollController::class, 'show'])->name('admin.childEnroll.show');
        Route::get('admin/childEnroll/{id}/edit', [ChildEnrollController::class, 'edit'])->name('admin.childEnroll.edit');
        Route::put('admin/childEnroll/{id}', [ChildEnrollController::class, 'update'])->name('admin.childEnroll.update');
        Route::get('admin/childEnroll/{id}/finger', [ChildEnrollController::class, 'editFinger'])->name('admin.childEnroll.finger');
        Route::get('admin/childEnroll/{id}/fingerall', [ChildEnrollController::class, 'editFingerAll'])->name('admin.childEnroll.fingerall');
        Route::get('admin/childEnroll/{id}/file/{field}', [ChildEnrollController::class, 'viewFile'])->name('admin.childEnroll.file');
    });
    Route::middleware(['role:ADMIN,MOBILE_EMAIL'])->group(function () {
        Route::post('/admin/childEnroll/{id}/status', [ChildEnrollController::class, 'updateStatus'])->name('admin.childEnroll.status');
    });

    // Admin routes
    Route::middleware(['role:ADMIN'])->group(function () {

        // Admin Report Routes
        Route::get('/admin/report', [AdminReportController::class, 'index'])->name('admin.report.index');
        Route::get('/admin/report/pending', [AdminReportController::class, 'pendingData'])->name('admin.report.pending');
        Route::get('/admin/report/rejected', [AdminReportController::class, 'rejectedData'])->name('admin.report.rejected');
        Route::get('/admin/report/success', [AdminReportController::class, 'successData'])->name('admin.report.success');
        Route::get('/admin/report/counts', [AdminReportController::class, 'getCounts'])->name('admin.report.counts');

        // Transaction History Routes
        Route::post('/admin/transactionHistory/addBalance', [TransactionHistoryController::class, 'addBalance'])->name('admin.transactionHistory.addBalance');
        Route::get('/admin/transactionHistory/userDetails', [TransactionHistoryController::class, 'getUserDetails'])->name('admin.transactionHistory.userDetails');
        Route::get('/admin/transactionHistory/stats', [TransactionHistoryController::class, 'getStats'])->name('admin.transactionHistory.stats');

        Route::match(['get','post'], 'admin/reject-reasons', [\App\Http\Controllers\RejectReasonController::class, 'rejectReasons'])->name('admin.rejectReasons');
        Route::match(['get','post'], 'admin/proof-of-data', [\App\Http\Controllers\ProofOfDataController::class, 'proofOfData'])->name('admin.proofOfData');
        // Reject Reasons and Proof Of Data
        // Route::match(['get','post'], 'admin/reject-reasons', [\App\Http\Controllers\RejectProofController::class, 'rejectReasons'])->name('admin.rejectReasons');
        // Route::match(['get','post'], 'admin/proof-of-data', [\App\Http\Controllers\RejectProofController::class, 'proofOfData'])->name('admin.proofOfData');

        // Pending Request Routes

        // Service Status Routes
        Route::get('admin/serviceStatus', [ServiceStatusController::class, 'index'])->name('admin.serviceStatus.index');
        Route::get('admin/serviceStatus/create', [ServiceStatusController::class, 'create'])->name('admin.serviceStatus.create');
        Route::post('admin/serviceStatus', [ServiceStatusController::class, 'store'])->name('admin.serviceStatus.store');
        Route::get('admin/serviceStatus/{serviceStatus}', [ServiceStatusController::class, 'show'])->name('admin.serviceStatus.show');
        Route::get('admin/serviceStatus/{serviceStatus}/edit', [ServiceStatusController::class, 'edit'])->name('admin.serviceStatus.edit');
        Route::put('admin/serviceStatus/{serviceStatus}', [ServiceStatusController::class, 'update'])->name('admin.serviceStatus.update');
        Route::delete('admin/serviceStatus/{serviceStatus}', [ServiceStatusController::class, 'destroy'])->name('admin.serviceStatus.destroy');
        Route::post('/admin/serviceStatus/{serviceStatus}/update-status', [ServiceStatusController::class, 'updateStatus'])->name('admin.serviceStatus.updateStatus');
        Route::post('/admin/serviceStatus/{serviceStatus}/use', [ServiceStatusController::class, 'useService'])->name('admin.serviceStatus.use');
        Route::get('/admin/serviceStatus/{serviceStatus}/pricing', [ServiceStatusController::class, 'getPricing'])->name('admin.serviceStatus.pricing');

        // User management routes
        Route::get('admin/users', [UserController::class, 'index'])->name('admin.users');
        Route::get('admin/users/create', [UserController::class, 'create'])->name('admin.users.create');
        Route::post('admin/users', [UserController::class, 'store'])->name('admin.users.store');
        Route::get('admin/users/{user}', [UserController::class, 'show'])->name('admin.users.show');
        Route::get('admin/users/{user}/edit', [UserController::class, 'edit'])->name('admin.users.edit');
        Route::put('admin/users/{user}', [UserController::class, 'update'])->name('admin.users.update');
        Route::delete('admin/users/{user}', [UserController::class, 'destroy'])->name('admin.users.destroy');
        Route::post('/admin/users/{user}/status', [UserController::class, 'updateStatus'])->name('admin.users.status');
        Route::get('/admin/users-statistics', [UserController::class, 'statistics'])->name('admin.users.statistics');
        Route::get('/admin/users-list', [UserController::class, 'getUsersList'])->name('admin.users.list');
    });

    // Assign Work Routes - Available to both Admin and Operator
    Route::middleware(['role:ADMIN,OPERATOR'])->group(function () {
        Route::get('/admin/transactionHistory', [TransactionHistoryController::class, 'index'])->name('admin.transactionHistory.index');
        Route::get('/admin/pendingRequest/', [PendingRequestController::class, 'index'])->name('admin.pendingRequest.index');


    });




    Route::middleware(['role:ADMIN'])->group(function () {
        Route::get('admin/assignWork', [App\Http\Controllers\AssignWorkController::class, 'index'])->name('admin.assignWork.index');
        Route::get('admin/assignWork/create/{operatorId?}', [App\Http\Controllers\AssignWorkController::class, 'create'])->name('admin.assignWork.create');
        Route::post('admin/assignWork', [App\Http\Controllers\AssignWorkController::class, 'store'])->name('admin.assignWork.store');
        Route::get('admin/assignWork/{assignWork}', [App\Http\Controllers\AssignWorkController::class, 'show'])->name('admin.assignWork.show');
        Route::delete('admin/assignWork/{assignWork}', [App\Http\Controllers\AssignWorkController::class, 'destroy'])->name('admin.assignWork.destroy');
        Route::post('admin/assignWork/{assignWork}/status', [App\Http\Controllers\AssignWorkController::class, 'updateStatus'])->name('admin.assignWork.updateStatus');
        Route::post('admin/assignWork/{assignWork}/process-item', [App\Http\Controllers\AssignWorkController::class, 'processItem'])->name('admin.assignWork.processItem');
    });

    // Operator routes
    Route::middleware(['role:OPERATOR'])->group(function () {
        // Operator specific routes can be added here
    });

    // Mobile Email routes
    Route::middleware(['role:MOBILE_EMAIL'])->group(function () {
        Route::get('operator/work', [App\Http\Controllers\AssignWorkController::class, 'operatorWork'])->name('operator.work');
        Route::post('operator/work/{assignWork}/process-item', [App\Http\Controllers\AssignWorkController::class, 'processItem'])->name('operator.work.processItem');
    });

    // All authenticated users
    Route::get('/profile', function () {
        return view('profile.index');
    })->name('profile.index');
});