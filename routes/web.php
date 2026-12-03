<?php

use App\Http\Controllers\ApprovalController;
use App\Http\Controllers\AssetCategoryController;
use App\Http\Controllers\AssetController;
use App\Http\Controllers\AuditLogController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ClientController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DepartmentController;
use App\Http\Controllers\DispositionController;
use App\Http\Controllers\DocumentCategoryController;
use App\Http\Controllers\DocumentController;
use App\Http\Controllers\EmployeeController;
use App\Http\Controllers\EmployeeDocumentController;
use App\Http\Controllers\ExpenseCategoryController;
use App\Http\Controllers\ExpenseTransactionController;
use App\Http\Controllers\InvoiceController;
use App\Http\Controllers\LetterController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\PositionController;
use App\Http\Controllers\ProcurementRequestController;
use App\Http\Controllers\ProjectController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\RequestController;
use App\Http\Controllers\RoleController;
use App\Http\Controllers\TaskController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\VendorController;
use Illuminate\Support\Facades\Route;

// ---------- Guest ----------
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
});

// ---------- Authenticated ----------
Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

    // ===== Phase 1: SDM & Akses =====
    Route::resource('departments', DepartmentController::class)
        ->middleware('permission:department.view')->except(['show']);
    Route::resource('positions', PositionController::class)
        ->middleware('permission:position.view')->except(['show']);
    Route::resource('employees', EmployeeController::class)
        ->middleware('permission:employee.view')->except(['show']);
    Route::resource('roles', RoleController::class)
        ->middleware('permission:role.view')->except(['show']);
    Route::resource('users', UserController::class)
        ->middleware('permission:user.view')->except(['show']);

    // ===== Phase 2: Surat, Disposisi, Dokumen =====
    Route::resource('letters', LetterController::class)
        ->middleware('permission:letter.view');
    Route::post('/letters/{letter}/approve', [LetterController::class, 'approve'])
        ->middleware('permission:letter.approve')->name('letters.approve');
    Route::post('/letters/{letter}/send', [LetterController::class, 'send'])
        ->middleware('permission:letter.update')->name('letters.send');
    Route::post('/letters/{letter}/complete', [LetterController::class, 'complete'])
        ->middleware('permission:letter.update')->name('letters.complete');
    Route::post('/letters/{letter}/archive', [LetterController::class, 'archive'])
        ->middleware('permission:letter.update')->name('letters.archive');

    Route::post('/letters/{letter}/dispositions', [DispositionController::class, 'store'])
        ->middleware('permission:disposition.create')->name('dispositions.store');
    Route::patch('/dispositions/{disposition}', [DispositionController::class, 'update'])
        ->middleware('permission:disposition.update')->name('dispositions.update');
    Route::delete('/dispositions/{disposition}', [DispositionController::class, 'destroy'])
        ->middleware('permission:disposition.delete')->name('dispositions.destroy');

    Route::resource('documents', DocumentController::class)
        ->middleware('permission:document.view')->except(['show']);
    Route::resource('document-categories', DocumentCategoryController::class)
        ->middleware('permission:document.view')->only(['index', 'store', 'update', 'destroy']);

    Route::get('/employee-documents', [EmployeeDocumentController::class, 'index'])
        ->middleware('permission:employee_document.view')->name('employee-documents.index');
    Route::post('/employee-documents', [EmployeeDocumentController::class, 'store'])
        ->middleware('permission:employee_document.create')->name('employee-documents.store');
    Route::delete('/employee-documents/{employeeDocument}', [EmployeeDocumentController::class, 'destroy'])
        ->middleware('permission:employee_document.delete')->name('employee-documents.destroy');

    // ===== Phase 3: Request, Approval Engine, Notifikasi, Audit Log =====
    Route::get('/requests', [RequestController::class, 'index'])
        ->middleware('permission:request.view')->name('requests.index');
    Route::get('/requests/create', [RequestController::class, 'create'])
        ->middleware('permission:request.create')->name('requests.create');
    Route::post('/requests', [RequestController::class, 'store'])
        ->middleware('permission:request.create')->name('requests.store');
    Route::get('/requests/{requestModel}', [RequestController::class, 'show'])
        ->middleware('permission:request.view')->name('requests.show');
    Route::post('/requests/{requestModel}/resubmit', [RequestController::class, 'resubmit'])
        ->middleware('permission:request.create')->name('requests.resubmit');

    Route::get('/approvals', [ApprovalController::class, 'index'])->name('approvals.index');
    Route::post('/approvals/{approvalStep}/decide', [ApprovalController::class, 'decide'])->name('approvals.decide');

    Route::get('/notifications', [NotificationController::class, 'index'])->name('notifications.index');
    Route::post('/notifications/{notification}/read', [NotificationController::class, 'markRead'])->name('notifications.read');
    Route::post('/notifications/read-all', [NotificationController::class, 'markAllRead'])->name('notifications.read-all');

    Route::get('/audit-logs', [AuditLogController::class, 'index'])
        ->middleware('permission:audit.view')->name('audit-logs.index');

    // ===== Phase 4: Client, Project, Task =====
    Route::resource('clients', ClientController::class)
        ->middleware('permission:client.view');

    Route::resource('projects', ProjectController::class)
        ->middleware('permission:project.view');
    Route::post('/projects/{project}/status', [ProjectController::class, 'updateStatus'])
        ->middleware('permission:project.update')->name('projects.status');
    Route::post('/projects/{project}/members', [ProjectController::class, 'addMember'])
        ->middleware('permission:project.update')->name('projects.members.store');
    Route::delete('/projects/{project}/members/{member}', [ProjectController::class, 'removeMember'])
        ->middleware('permission:project.update')->name('projects.members.destroy');

    Route::get('/projects/{project}/tasks/create', [TaskController::class, 'create'])
        ->middleware('permission:task.create')->name('tasks.create');
    Route::post('/projects/{project}/tasks', [TaskController::class, 'store'])
        ->middleware('permission:task.create')->name('tasks.store');
    Route::get('/my-tasks', [TaskController::class, 'mine'])->name('tasks.mine');
    Route::get('/tasks/{task}/edit', [TaskController::class, 'edit'])
        ->middleware('permission:task.update')->name('tasks.edit');
    Route::put('/tasks/{task}', [TaskController::class, 'updateDetails'])
        ->middleware('permission:task.update')->name('tasks.update-details');
    Route::patch('/tasks/{task}/status', [TaskController::class, 'update'])->name('tasks.status');
    Route::delete('/tasks/{task}', [TaskController::class, 'destroy'])
        ->middleware('permission:task.delete')->name('tasks.destroy');

    // ===== Phase 5: Finance, Procurement, Asset =====

    // -- Finance --
    Route::resource('expense-categories', ExpenseCategoryController::class)
        ->middleware('permission:expense.view')->only(['index', 'store', 'update', 'destroy']);

    Route::get('/expense-transactions', [ExpenseTransactionController::class, 'index'])
        ->middleware('permission:expense.view')->name('expense-transactions.index');
    Route::get('/expense-transactions/create', [ExpenseTransactionController::class, 'create'])
        ->middleware('permission:expense.create')->name('expense-transactions.create');
    Route::post('/expense-transactions', [ExpenseTransactionController::class, 'store'])
        ->middleware('permission:expense.create')->name('expense-transactions.store');
    Route::post('/expense-transactions/{expenseTransaction}/decide', [ExpenseTransactionController::class, 'decide'])
        ->middleware('permission:expense.approve')->name('expense-transactions.decide');
    Route::delete('/expense-transactions/{expenseTransaction}', [ExpenseTransactionController::class, 'destroy'])
        ->middleware('permission:expense.delete')->name('expense-transactions.destroy');

    Route::get('/invoices', [InvoiceController::class, 'index'])
        ->middleware('permission:invoice.view')->name('invoices.index');
    Route::get('/invoices/create', [InvoiceController::class, 'create'])
        ->middleware('permission:invoice.create')->name('invoices.create');
    Route::post('/invoices', [InvoiceController::class, 'store'])
        ->middleware('permission:invoice.create')->name('invoices.store');
    Route::get('/invoices/{invoice}', [InvoiceController::class, 'show'])
        ->middleware('permission:invoice.view')->name('invoices.show');
    Route::post('/invoices/{invoice}/send', [InvoiceController::class, 'markSent'])
        ->middleware('permission:invoice.update')->name('invoices.send');
    Route::post('/invoices/{invoice}/cancel', [InvoiceController::class, 'cancel'])
        ->middleware('permission:invoice.update')->name('invoices.cancel');
    Route::post('/invoices/{invoice}/payments', [InvoiceController::class, 'recordPayment'])
        ->middleware('permission:invoice.update')->name('invoices.payments.store');

    // -- Procurement --
    Route::resource('vendors', VendorController::class)
        ->middleware('permission:vendor.view');

    Route::get('/procurement-requests', [ProcurementRequestController::class, 'index'])
        ->middleware('permission:procurement.view')->name('procurement-requests.index');
    Route::get('/procurement-requests/create', [ProcurementRequestController::class, 'create'])
        ->middleware('permission:procurement.create')->name('procurement-requests.create');
    Route::post('/procurement-requests', [ProcurementRequestController::class, 'store'])
        ->middleware('permission:procurement.create')->name('procurement-requests.store');
    Route::get('/procurement-requests/{procurementRequest}', [ProcurementRequestController::class, 'show'])
        ->middleware('permission:procurement.view')->name('procurement-requests.show');
    Route::post('/procurement-requests/{procurementRequest}/purchasing', [ProcurementRequestController::class, 'markPurchasing'])
        ->middleware('permission:procurement.manage')->name('procurement-requests.purchasing');
    Route::post('/procurement-requests/{procurementRequest}/complete', [ProcurementRequestController::class, 'markCompleted'])
        ->middleware('permission:procurement.manage')->name('procurement-requests.complete');

    // -- Asset --
    Route::resource('asset-categories', AssetCategoryController::class)
        ->middleware('permission:asset.view')->only(['index', 'store', 'update', 'destroy']);

    Route::resource('assets', AssetController::class)
        ->middleware('permission:asset.view');
    Route::post('/assets/{asset}/assign', [AssetController::class, 'assign'])
        ->middleware('permission:asset.assign')->name('assets.assign');
    Route::post('/assets/{asset}/assignments/{assignment}/return', [AssetController::class, 'returnAsset'])
        ->middleware('permission:asset.assign')->name('assets.assignments.return');

    // ===== Phase 6: Laporan =====
    Route::get('/reports', [ReportController::class, 'index'])
        ->middleware('permission:report.view')->name('reports.index');
});
