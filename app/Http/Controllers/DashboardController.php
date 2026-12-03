<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\ApprovalStep;
use App\Models\Asset;
use App\Models\Client;
use App\Models\Department;
use App\Models\Employee;
use App\Models\EmployeeDocument;
use App\Models\ExpenseTransaction;
use App\Models\IncomeTransaction;
use App\Models\Invoice;
use App\Models\Letter;
use App\Models\Notification;
use App\Models\Project;
use App\Models\Request as RequestModel;
use App\Models\Task;

class DashboardController extends Controller
{
    public function index()
    {
        $userId = auth()->id();
        $user = auth()->user();
        $employee = $user->employee;

        $data = [
            'totalEmployees' => Employee::where('employment_status', 'active')->count(),
            'totalDepartments' => Department::count(),
            'pendingIncoming' => Letter::where('type', 'incoming')
                ->whereIn('status', ['received', 'dispositioned', 'in_progress'])->count(),
            'draftOutgoing' => Letter::where('type', 'outgoing')
                ->whereIn('status', ['draft', 'review'])->count(),
            'expiringDocuments' => EmployeeDocument::whereNotNull('expiry_date')
                ->whereDate('expiry_date', '<=', now()->addDays(30))->count(),
            'recentLetters' => Letter::latest('letter_date')->limit(5)->get(),

            'myPendingApprovals' => ApprovalStep::where('approver_id', $userId)->where('status', 'pending')->count(),
            'myOpenRequests' => RequestModel::whereHas('requester.user', fn ($q) => $q->where('users.id', $userId))
                ->whereIn('status', ['submitted', 'in_review'])->count(),
            'unreadNotifications' => Notification::where('user_id', $userId)->whereNull('read_at')->count(),
            'recentNotifications' => Notification::where('user_id', $userId)->latest('created_at')->limit(5)->get(),

            'totalClients' => Client::where('status', 'active')->count(),
            'activeProjects' => Project::whereIn('status', ['planning', 'in_progress', 'review', 'revision'])->count(),
            'myOpenTasks' => $employee
                ? Task::where('assigned_to', $employee->id)->whereIn('status', ['todo', 'in_progress', 'review'])->count()
                : 0,

            'outstandingInvoiceTotal' => Invoice::where('status', 'sent')->get()->sum(fn ($i) => $i->remaining()),
            'overdueInvoiceCount' => Invoice::where('status', 'sent')->whereDate('due_date', '<', now())->count(),
            'expenseThisMonth' => ExpenseTransaction::where('status', 'approved')
                ->whereMonth('transaction_date', now()->month)->whereYear('transaction_date', now()->year)->sum('amount'),
            'pendingExpenseCount' => ExpenseTransaction::where('status', 'pending')->count(),
            'assetsInUse' => Asset::where('status', 'in_use')->count(),
        ];

        // ===== Ringkasan Direktur (blueprint pasal 8) — hanya untuk Director / Super Admin =====
        $isExecutive = $user->hasRole('Director') || $user->hasRole('Super Admin');
        $data['isExecutive'] = $isExecutive;

        if ($isExecutive) {
            $data['execPendingApprovalsCount'] = ApprovalStep::where('status', 'pending')->count();
            $data['execPendingApprovalsList'] = ApprovalStep::with(['request.requester', 'approver'])
                ->where('status', 'pending')->latest('created_at')->limit(6)->get();

            $data['execActiveProjects'] = Project::with(['client', 'tasks'])
                ->whereIn('status', ['planning', 'in_progress', 'review', 'revision'])
                ->latest()->limit(6)->get();

            $year = now()->year;
            $data['execIncomeThisYear'] = IncomeTransaction::whereYear('transaction_date', $year)->sum('amount');
            $data['execExpenseThisYear'] = ExpenseTransaction::where('status', 'approved')
                ->whereYear('transaction_date', $year)->sum('amount');
            $data['execOutstandingReceivable'] = Invoice::where('status', 'sent')->get()->sum(fn ($i) => $i->remaining());

            $data['execRecentActivity'] = ActivityLog::with('user')->latest('created_at')->limit(8)->get();
        }

        return view('dashboard.index', $data);
    }
}
