<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Transaction;
use Illuminate\Http\Request;
admin/users/detail/39559
class SimpleReportController extends Controller
{
    public function transaction(Request $request)
    {
        try {
            $pageTitle = 'Transaction Logs';
            
            // Simple query without complex relationships
            $transactions = Transaction::orderBy('id', 'desc')->limit(50)->get();
            
            return view('admin.reports.simple_transactions', compact('pageTitle', 'transactions'));
            
        } catch (\Exception $e) {
            return response()->json([
                'error' => $e->getMessage(),
                'file' => $e->getFile(),
                'line' => $e->getLine()
            ], 500);
        }
    }
}