<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Transaction;
use App\Models\User;
use App\Models\UserLogin;
use App\Models\NotificationLog;
use Illuminate\Http\Request;

class ReportController extends Controller
{
    public function transaction(Request $request)
    {
        $pageTitle = 'Transaction Logs';
        $emptyMessage = 'No transactions found';
        
        $transactions = Transaction::orderBy('id', 'desc')->with(['user', 'user.refBy']);
        
        if ($request->search) {
            $search = $request->search;
            $transactions = $transactions->where(function ($query) use ($search) {
                // Search by original TRX (alphanumeric)
                $query->where('trx', 'like', "%$search%")
                      // Search by transaction ID (for numeric TRX format)
                      ->orWhere('id', 'like', "%$search%")
                      // Search by username, email, or name
                      ->orWhereHas('user', function ($userQuery) use ($search) {
                          $userQuery->where('username', 'like', "%$search%")
                                   ->orWhere('email', 'like', "%$search%")
                                   ->orWhere('firstname', 'like', "%$search%")
                                   ->orWhere('lastname', 'like', "%$search%");
                      });
                      
                // If search is numeric, also search by timestamp-based patterns
                if (is_numeric($search)) {
                    $query->orWhere('id', $search)
                          ->orWhere(function($q) use ($search) {
                              // Handle cases where search might be part of the generated numeric TRX
                              $q->whereRaw("CONCAT(id, SUBSTRING(UNIX_TIMESTAMP(created_at), -6)) LIKE ?", ["%$search%"]);
                          });
                }
            });
            $pageTitle = 'Transaction Logs - ' . $search;
        }
        
        $transactions = $transactions->paginate(getPaginate());
        $general = gs();
        
        return view('admin.reports.transactions', compact('pageTitle', 'transactions', 'emptyMessage', 'general'));
    }

    public function loginHistory(Request $request)
    {
        $pageTitle = 'User Login History';
        $emptyMessage = 'No login history found';
        
        $loginLogs = UserLogin::orderBy('id', 'desc')->with('user');
        
        if ($request->search) {
            $search = $request->search;
            $loginLogs = $loginLogs->whereHas('user', function ($query) use ($search) {
                $query->where('username', 'like', "%$search%");
            });
        }
        
        $loginLogs = $loginLogs->paginate(getPaginate());
        
        return view('admin.reports.logins', compact('pageTitle', 'loginLogs', 'emptyMessage'));
    }

    public function notificationHistory(Request $request)
    {
        $pageTitle = 'Notification History';
        
        $logs = NotificationLog::orderBy('id', 'desc')->with('user');
        
        if ($request->search) {
            $search = $request->search;
            $logs = $logs->whereHas('user', function ($query) use ($search) {
                $query->where('username', 'like', "%$search%");
            });
        }
        
        $logs = $logs->paginate(getPaginate());
        
        return view('admin.reports.notification_history', compact('pageTitle', 'logs'));
    }

    public function loginIpHistory($ip)
    {
        $pageTitle = 'Login By - ' . $ip;
        $emptyMessage = 'No data found';
        $loginLogs = UserLogin::where('user_ip', $ip)->orderBy('id', 'desc')->with('user')->paginate(getPaginate());
        return view('admin.reports.logins', compact('pageTitle', 'loginLogs', 'emptyMessage'));
    }

    public function emailDetails($id)
    {
        $pageTitle = 'Email Details';
        $email = NotificationLog::findOrFail($id);
        return view('admin.reports.email_details', compact('pageTitle', 'email'));
    }

    public function ptcview(Request $request)
    {
        $pageTitle = 'PTC View Report';
        $emptyMessage = 'No PTC views found';
        $ptcViews = collect();
        return view('admin.reports.ptc_views', compact('pageTitle', 'ptcViews', 'emptyMessage'));
    }

    public function commissions(Request $request)
    {
        $pageTitle = 'Referral Commissions';
        $emptyMessage = 'No commissions found';
        $commissions = collect();
        return view('admin.reports.commissions', compact('pageTitle', 'commissions', 'emptyMessage'));
    }

    public function balanceDetails($userId)
    {
        $user = User::with('refBy')->findOrFail($userId);
        $pageTitle = 'Balance Details - ' . ($user->username ?? 'User #' . $userId);
        $emptyMessage = 'No balance transactions found';
        
        // Get all transactions for this user ordered by date
        $transactions = Transaction::where('user_id', $userId)
            ->orderBy('created_at', 'desc')
            ->with('user')
            ->paginate(getPaginate());
        
        // Calculate balance statistics
        $totalCredits = Transaction::where('user_id', $userId)
            ->where('trx_type', '+')
            ->sum('amount') ?? 0;
            
        $totalDebits = Transaction::where('user_id', $userId)
            ->where('trx_type', '-')
            ->sum('amount') ?? 0;
        
        // Balance by transaction types
        $balanceByType = Transaction::where('user_id', $userId)
            ->selectRaw('remark, trx_type, SUM(amount) as total_amount, COUNT(*) as count')
            ->groupBy('remark', 'trx_type')
            ->get();
        
        $general = gs();
        
        return view('admin.reports.balance_details', compact(
            'pageTitle', 
            'user', 
            'transactions', 
            'emptyMessage', 
            'totalCredits', 
            'totalDebits', 
            'balanceByType',
            'general'
        ));
    }
}
