<?php

namespace App\Http\Controllers\Admin;

use App\Models\Deposit;
use App\Models\Gateway;
use App\Http\Controllers\Controller;
use App\Http\Controllers\Gateway\PaymentController;
use Carbon\Carbon;
use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Plan;
use Illuminate\Support\Facades\Auth;

class DepositController extends Controller
{
    public function pending()
    {
        $pageTitle = 'Pending Deposits';
        $deposits = $this->depositData('pending');
        return view('admin.deposit.log', compact('pageTitle', 'deposits'));
    }


    public function approved()
    {
        $pageTitle = 'Approved Deposits';
        $deposits = $this->depositData('approved');
        return view('admin.deposit.log', compact('pageTitle', 'deposits'));
    }

    public function successful()
    {
        $pageTitle = 'Successful Deposits';
        $deposits = $this->depositData('successful');
        return view('admin.deposit.log', compact('pageTitle', 'deposits'));
    }

    public function rejected()
    {
        $pageTitle = 'Rejected Deposits';
        $deposits = $this->depositData('rejected');
        return view('admin.deposit.log', compact('pageTitle', 'deposits'));
    }

    public function initiated()
    {
        $pageTitle = 'Initiated Deposits';
        $deposits = $this->depositData('initiated');
        return view('admin.deposit.log', compact('pageTitle', 'deposits'));
    }

    public function deposit()
    {
        $pageTitle = 'Deposit History';
        $depositData = $this->depositData($scope = null, $summery = true);
        $deposits = $depositData['data'];
        $summery = $depositData['summery'];
        $successful = $summery['successful'];
        $pending = $summery['pending'];
        $rejected = $summery['rejected'];
        $initiated = $summery['initiated'];
        return view('admin.deposit.log', compact('pageTitle', 'deposits','successful','pending','rejected','initiated'));
    }

    protected function depositData($scope = null,$summery = false)
    {
        if ($scope) {
            $deposits = Deposit::{$scope}()->with(['user', 'gateway']);
        }else{
            $deposits = Deposit::with(['user', 'gateway']);
        }
        
        $request = request();
        //search by transaction ID, email, or username
        if ($request->search) {
            $search = request()->search;
            $deposits = $deposits->where(function($query) use ($search) {
                // Search by original TRX (alphanumeric)
                $query->where('trx', 'like', "%$search%")
                      // Search by deposit ID (for numeric TRX format)
                      ->orWhere('id', 'like', "%$search%")
                      // Search by user email or username
                      ->orWhereHas('user', function ($userQuery) use ($search) {
                          $userQuery->where('email', 'like', "%$search%")
                                   ->orWhere('username', 'like', "%$search%")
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
        }

        //date search
        if($request->date) {
            $date = explode('-',$request->date);
            $request->merge([
                'start_date'=> trim(@$date[0]),
                'end_date'  => trim(@$date[1])
            ]);
            $request->validate([
                'start_date'    => 'required|date_format:m/d/Y',
                'end_date'      => 'nullable|date_format:m/d/Y'
            ]);
            if($request->end_date) {
                $endDate = Carbon::parse($request->end_date)->addHours(23)->addMinutes(59)->addSecond(59);
                $deposits   = $deposits->whereBetween('created_at', [Carbon::parse($request->start_date), $endDate]);
            }else{
                $deposits   = $deposits->whereDate('created_at', Carbon::parse($request->start_date));
            }
        }

        //vai method
        if ($request->method) {
            $method = Gateway::where('alias',$request->method)->firstOrFail();
            $deposits = $deposits->where('method_code',$method->code);
        }

        if (!$summery) {
            return $deposits->orderBy('id','desc')->paginate(getPaginate());
        }else{
            $successful = clone $deposits;
            $pending = clone $deposits;
            $rejected = clone $deposits;
            $initiated = clone $deposits;

            $successfulSummery = $successful->where('status',1)->sum('amount');
            $pendingSummery = $pending->where('status',2)->sum('amount');
            $rejectedSummery = $rejected->where('status',3)->sum('amount');
            $initiatedSummery = $initiated->where('status',0)->sum('amount');

            return [
                'data'=>$deposits->orderBy('id','desc')->paginate(getPaginate()),
                'summery'=>[
                    'successful'=>$successfulSummery,
                    'pending'=>$pendingSummery,
                    'rejected'=>$rejectedSummery,
                    'initiated'=>$initiatedSummery,
                ]
            ];
        }
    }

    public function details($id)
    {
        $general = gs();
        $deposit = Deposit::where('id', $id)->with(['user', 'gateway'])->firstOrFail();
        $pageTitle = $deposit->user->username.' requested ' . showAmount($deposit->amount) . ' '.$general->cur_text;
        $details = ($deposit->detail != null) ? json_encode($deposit->detail) : null;
        return view('admin.deposit.detail', compact('pageTitle', 'deposit','details'));
    }


    public function approve($id)
    {
        $deposit = Deposit::where('id', $id)->where('status', 2)->firstOrFail();

        $user = User::findOrFail($deposit->user_id);
        $plan = Plan::where('price', $deposit->amount)->first();

        if ($plan) {
            $user->plan_id = $plan->id;
            $user->daily_limit = $plan->daily_limit;
            $user->pv = $plan->id . 'p';
            $user->save();
        }

        PaymentController::userDataUpdateFirstDeposit($deposit, true);

        $user = User::where('id', $deposit->user_id)->first();
        updateReferrerLevelAndLimit($user->id);

        $notify[] = ['success', 'Deposit request approved successfully'];
        return redirect()->route('admin.deposit.pending')->withNotify($notify);

    }

    public function reject(Request $request)
    {
        $request->validate([
            'id' => 'required|integer',
            'message' => 'required|string|max:255'
        ]);
        $deposit = Deposit::where('id',$request->id)->where('status',2)->firstOrFail();

        $deposit->admin_feedback = $request->message;
        $deposit->status = 3;
        $deposit->save();

        $user = User::findOrFail($deposit->user_id);
        $user->pv = 're';
        $user->save();

        notify($deposit->user, 'DEPOSIT_REJECT', [
            'method_name' => $deposit->gatewayCurrency()->name,
            'method_currency' => $deposit->method_currency,
            'method_amount' => showAmount($deposit->final_amo),
            'amount' => showAmount($deposit->amount),
            'charge' => showAmount($deposit->charge),
            'rate' => showAmount($deposit->rate),
            'trx' => $deposit->trx,
            'rejection_message' => $request->message
        ]);

        $notify[] = ['success', 'Deposit request rejected successfully'];
        return  to_route('admin.deposit.pending')->withNotify($notify);

    }
    
    public function edit($id)
    {
        $plans = Plan::all();
        $general = gs();
        $deposit = Deposit::where('id', $id)->with(['user', 'gateway'])->firstOrFail();
        $pageTitle = $deposit->user->username.' requested ' . showAmount($deposit->amount) . ' '.$general->cur_text;
        $details = ($deposit->detail != null) ? json_encode($deposit->detail) : null;
        return view('admin.deposit.edit_deposit', compact('pageTitle', 'deposit','details', 'plans'));
    }
    
    public function update(Request $request, $id)
    {
        $deposit = Deposit::where('id', $id)->where('status', 2)->firstOrFail();

        $user = User::findOrFail($deposit->user_id);
        $plan = Plan::where('id', $request->plan_id)->first();

        if ($plan) {
            $user->plan_id = $plan->id;
            $user->daily_limit = $plan->daily_limit;
            $user->pv = $plan->id . 'p';
            $user->save();
            
            $deposit->amount = $plan->price;
            $deposit->final_amo = $plan->price;
            $deposit->save();
        }

        PaymentController::userDataUpdate($deposit, true);

        $user = User::where('id', $deposit->user_id)->first();
        updateReferrerLevelAndLimit($user->id);

        $notify[] = ['success', 'Deposit request approved successfully'];
        return redirect()->route('admin.deposit.pending')->withNotify($notify);
    }
    
}
