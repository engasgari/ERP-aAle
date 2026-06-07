<?php
use App\Http\Controllers\ProjectController;
use App\Http\Controllers\EmployeeController;
use App\Http\Controllers\SalaryController;
use App\Http\Controllers\WarehouseController;
use App\Http\Controllers\WarehouseTransactionController;
use App\Http\Controllers\WorkLogController;
use App\Http\Controllers\FinancialTransactionController;
use App\Http\Controllers\ManagementReportController;
use App\Http\Controllers\AccessRoleController;
use App\Http\Controllers\AccessUserController;
use App\Http\Controllers\DashboardController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProfileController;

Route::get('/', function () {
    if (auth()->check()) {
        return redirect()->route('dashboard');
    }

    return redirect()->route('login');
});


Route::middleware('auth')->group(function () {
    Route::middleware('permission:users.manage')->prefix('access')->name('access.')->group(function () {
        Route::resource('users', AccessUserController::class)->except(['show']);
        Route::get('users/{user}/employee-access', [AccessUserController::class, 'employeeAccess'])
            ->name('users.employee-access');
        Route::put('users/{user}/employee-access', [AccessUserController::class, 'updateEmployeeAccess'])
            ->name('users.employee-access.update');
        Route::resource('roles', AccessRoleController::class)->except(['show']);
    });

    Route::get('/management-reports', [ManagementReportController::class, 'index'])
        ->middleware('permission:reports.view')
        ->name('management-reports.index');

    Route::get('/management-reports/trial-balance', [ManagementReportController::class, 'trialBalance'])
        ->middleware('permission:reports.view')
        ->name('management-reports.trial-balance');
    Route::get('/management-reports/trial-balance/print', [ManagementReportController::class, 'printTrialBalance'])
        ->middleware('permission:reports.view')
        ->name('management-reports.trial-balance.print');

    Route::get('/management-reports/warehouse-cardex', [ManagementReportController::class, 'warehouseCardex'])
        ->middleware('permission:reports.view')
        ->name('management-reports.warehouse-cardex');
    Route::get('/management-reports/warehouse-cardex/print', [ManagementReportController::class, 'printWarehouseCardex'])
        ->middleware('permission:reports.view')
        ->name('management-reports.warehouse-cardex.print');

    Route::get('/management-reports/warehouse-inventory', [ManagementReportController::class, 'warehouseInventory'])
        ->middleware('permission:reports.view')
        ->name('management-reports.warehouse-inventory');
    Route::get('/management-reports/warehouse-inventory/print', [ManagementReportController::class, 'printWarehouseInventory'])
        ->middleware('permission:reports.view')
        ->name('management-reports.warehouse-inventory.print');

    Route::resource('projects', ProjectController::class)->except(['index', 'show'])->middleware('permission:projects.manage');
    Route::resource('projects', ProjectController::class)->only(['index', 'show'])->middleware('permission:projects.view');
    Route::resource('employees', EmployeeController::class)->except(['index', 'show'])->middleware('permission:employees.manage');
    Route::resource('employees', EmployeeController::class)->only(['index', 'show'])->middleware('permission:employees.view');
    Route::resource('work-logs', WorkLogController::class)->except(['index', 'show'])->middleware('permission:worklogs.manage');
    Route::resource('financial-transactions', FinancialTransactionController::class)->except(['index', 'show'])->middleware('permission:financial.manage');

// گزارش‌های مالی
    Route::get('/financial-transactions/project/{project}',
        [FinancialTransactionController::class, 'projectReport'])
        ->middleware('permission:financial.view')
        ->name('financial-transactions.project-report');
    Route::resource('financial-transactions', FinancialTransactionController::class)->only(['index', 'show'])->middleware('permission:financial.view');

// گزارش‌های کارکرد
    Route::get('/work-logs/employee/{employee}',
        [WorkLogController::class, 'employeeReport'])
        ->middleware('permission:worklogs.view')
        ->name('work-logs.employee-report');

    Route::get('/work-logs/project/{project}',
        [WorkLogController::class, 'projectReport'])
        ->middleware('permission:worklogs.view')
        ->name('work-logs.project-report');
    Route::resource('work-logs', WorkLogController::class)->only(['index', 'show'])->middleware('permission:worklogs.view');


// انبار
    Route::resource('warehouses', WarehouseController::class)->except(['index', 'show'])->middleware('permission:warehouse.manage');
    Route::resource('warehouse-transactions', WarehouseTransactionController::class)->except(['index', 'show'])->middleware('permission:warehouse.manage');

// Route برای دریافت کالاهای موجود در انبار
    Route::get('/warehouses/{warehouse}/available-items', [WarehouseTransactionController::class, 'availableItems'])
        ->middleware('permission:warehouse.manage');

// قبل از همه Routeها این را اضافه کنید
    Route::get('last-prices', [WarehouseTransactionController::class, 'getLastPrices'])->middleware('permission:warehouse.manage');
    Route::resource('warehouses', WarehouseController::class)->only(['index', 'show'])->middleware('permission:warehouse.view');
    Route::resource('warehouse-transactions', WarehouseTransactionController::class)->only(['index', 'show'])->middleware('permission:warehouse.view');

    // پرداخت حقوق و محاسبه حقوق
    Route::resource('salaries', SalaryController::class)->except(['index', 'show'])->middleware('permission:salaries.manage');
    Route::post('salaries/calculate', [SalaryController::class, 'calculate'])->middleware('permission:salaries.manage')->name('salaries.calculate');
    Route::post('salaries/{salary}/payments', [SalaryController::class, 'storePayment'])->middleware('permission:salaries.manage')->name('salaries.payments.store');
// routes/web.php
    Route::get('bulk-delete', [SalaryController::class, 'bulkDeleteForm'])->middleware('permission:salaries.manage')->name('salaries.bulk-delete');
    Route::delete('salaries/destroy-multiple', [SalaryController::class, 'destroyMultiple'])->middleware('permission:salaries.manage')->name('salaries.destroy-multiple');
    // routes/web.php
    Route::get('financial-report', [SalaryController::class, 'financialReport'])->middleware('permission:salaries.view')->name('salaries.financial-report');
    Route::get('employee-statement/{employee}', [SalaryController::class, 'employeeStatement'])->middleware('permission:salaries.view')->name('salaries.employee-statement');
    // routes/web.php
    Route::get('/salaries/{salary}/print', [SalaryController::class, 'printSalarySlip'])->middleware('permission:salaries.view')->name('salaries.print-slip');
    Route::get('/salaries/{salary}/download', [SalaryController::class, 'downloadSalarySlip'])->middleware('permission:salaries.view')->name('salaries.download-slip');
    Route::resource('salaries', SalaryController::class)->only(['index', 'show'])->middleware('permission:salaries.view');


});

Route::get('/dashboard', DashboardController::class)->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});


use App\Http\Controllers\ExcelController;


Route::middleware(['auth', 'permission:projects.manage'])->group(function () {
    Route::get('/excel/import', [ExcelController::class, 'importView'])->name('import.view');
    Route::post('/excel/import', [ExcelController::class, 'import'])->name('import');
    Route::get('/excel/export', [ExcelController::class, 'export'])->name('export');
    Route::get('/excel/template', [ExcelController::class, 'downloadTemplate'])->name('template');
});

use App\Http\Controllers\WorkLogExcelController;

Route::middleware(['auth', 'permission:worklogs.manage'])->prefix('worklog')->group(function () {
    Route::get('/import', [WorkLogExcelController::class, 'importView'])->name('worklog.import.view');
    Route::post('/import', [WorkLogExcelController::class, 'import'])->name('worklog.import');
    Route::get('/export', [WorkLogExcelController::class, 'export'])->name('worklog.export');
    Route::get('/template', [WorkLogExcelController::class, 'downloadTemplate'])->name('worklog.template');
});

require __DIR__ . '/auth.php';
