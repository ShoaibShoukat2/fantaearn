<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Plan;
use App\Models\Deposit;
use App\Models\Withdrawal;
use App\Models\Transaction;

class DebugUserController extends Controller
{
    public function detail($id)
    {
        try {
            // Step 1: Find user
            $user = User::find($id);
            if (!$user) {
                return response()->json(['error' => 'User not found'], 404);
            }

            // Step 2: Basic data
            $pageTitle = 'User Detail - ' . $user->username;
            
            // Step 3: Get plans
            try {
                $plans = Plan::all();
            } catch (\Exception $e) {
                return response()->json(['error' => 'Plans error: ' . $e->getMessage()], 500);
            }

            // Step 4: Get totals
            try {
                $totalDeposit = Deposit::where('user_id', $user->id)->where('status', 1)->sum('amount');
                $totalWithdrawals = Withdrawal::where('user_id', $user->id)->where('status', 1)->sum('amount');
                $totalTransaction = Transaction::where('user_id', $user->id)->count();
            } catch (\Exception $e) {
                return response()->json(['error' => 'Totals error: ' . $e->getMessage()], 500);
            }

            // Step 5: Get general settings
            try {
                $general = gs();
            } catch (\Exception $e) {
                $general = (object) ['cur_sym' => '$', 'cur_text' => 'USD'];
            }

            // Step 6: Get countries
            try {
                $countries = json_decode(file_get_contents(resource_path('views/partials/country.json')));
            } catch (\Exception $e) {
                $countries = (object) ['US' => (object) ['country' => 'United States', 'dial_code' => '+1']];
            }

            // Step 7: Get user count
            try {
                $userCount = User::where('ref_by', $user->id)->count();
            } catch (\Exception $e) {
                $userCount = 0;
            }

            // Step 8: Basic earnings
            $userEarnings = [
                'task_earnings' => 0,
                'manual_additions' => 0,
                'manual_subtractions' => 0,
                'referral_earnings' => 0,
                'total_ptc_earnings' => 0,
                'net_manual_balance' => 0
            ];

            return view('admin.users.detail', compact(
                'pageTitle', 'plans', 'user', 'totalDeposit', 
                'totalWithdrawals', 'totalTransaction', 'countries', 
                'userCount', 'userEarnings', 'general'
            ));

        } catch (\Exception $e) {
            return response()->json([
                'error' => $e->getMessage(),
                'file' => $e->getFile(),
                'line' => $e->getLine(),
                'trace' => $e->getTraceAsString()
            ], 500);
        }
    }
}