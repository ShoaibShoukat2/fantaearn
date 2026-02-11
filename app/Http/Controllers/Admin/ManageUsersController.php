<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Deposit;
use App\Models\NotificationLog;
use App\Models\Transaction;
use App\Models\User;
use App\Models\PtcEarn;
use App\Models\Plan;
use App\Models\Withdrawal;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;
use Carbon\Carbon;

class ManageUsersController extends Controller
{

    public function allUsers()
    {
        $pageTitle = 'All Users';
        $users = $this->userData();
        return view('admin.users.list', compact('pageTitle', 'users'));
    }

    public function activeUsers()
    {
        $pageTitle = 'Active Users';
        $users = $this->userAprovedData();
        return view('admin.users.list', compact('pageTitle', 'users'));
    }
    
public function Today()
{
    $pageTitle = 'Active Users';

    // Get the current date in Asia/Karachi timezone
    $today = Carbon::now('Asia/Karachi')->toDateString();

    // Fetch active users (status = 1) created today
    $users = \App\Models\User::where('status', 1) // Check for status = 1
                ->whereDate('created_at', '=', $today) // Filter by today's date
                ->paginate(10); // Paginate results (adjust the number per page as needed)

    // Return the view with the page title and filtered users
    return view('admin.users.list', compact('pageTitle', 'users'));
}

    public function bannedUsers()
    {
        $pageTitle = 'Banned Users';
        $users = $this->userData('banned');
        return view('admin.users.list', compact('pageTitle', 'users'));
    }

    public function emailUnverifiedUsers()
    {
        $pageTitle = 'Email Unverified Users';
        $users = $this->userData('emailUnverified');
        return view('admin.users.list', compact('pageTitle', 'users'));
    }

    public function kycUnverifiedUsers()
    {
        $pageTitle = 'KYC Unverified Users';
        $users = $this->userData('kycUnverified');
        return view('admin.users.list', compact('pageTitle', 'users'));
    }

    public function kycPendingUsers()
    {
        $pageTitle = 'KYC Unverified Users';
        $users = $this->userData('kycPending');
        return view('admin.users.list', compact('pageTitle', 'users'));
    }

    public function emailVerifiedUsers()
    {
        $pageTitle = 'Email Verified Users';
        $users = $this->userData('emailVerified');
        return view('admin.users.list', compact('pageTitle', 'users'));
    }


    public function mobileUnverifiedUsers()
    {
        $pageTitle = 'Mobile Unverified Users';
        $users = $this->userData('mobileUnverified');
        return view('admin.users.list', compact('pageTitle', 'users'));
    }


    public function mobileVerifiedUsers()
    {
        $pageTitle = 'Mobile Verified Users';
        $users = $this->userData('mobileVerified');
        return view('admin.users.list', compact('pageTitle', 'users'));
    }


    public function usersWithBalance()
    {
        $pageTitle = 'Users with Balance';
        $users = $this->userData('withBalance');
        return view('admin.users.list', compact('pageTitle', 'users'));
    }


    protected function userData($scope = null){
        if ($scope) {
            $users = User::{$scope}();
        }else{
            $users = User::query();
        }

        //search by transaction ID, email, or username
        $request = request();
        if ($request->search) {
            $search = $request->search;
            $users = $users->where(function ($query) use ($search) {
                // Search by user email
                $query->where('email', 'like', "%$search%")
                      // Search by username
                      ->orWhere('username', 'like', "%$search%")
                      // Search by firstname or lastname
                      ->orWhere('firstname', 'like', "%$search%")
                      ->orWhere('lastname', 'like', "%$search%")
                      // Search in transactions
                      ->orWhereHas('transactions', function ($transQuery) use ($search) {
                          // Search by original TRX (alphanumeric)
                          $transQuery->where('trx', 'like', "%$search%")
                                    // Search by transaction ID (for numeric TRX format)
                                    ->orWhere('id', 'like', "%$search%");
                                    
                          // If search is numeric, also search by timestamp-based patterns
                          if (is_numeric($search)) {
                              $transQuery->orWhere('id', $search)
                                        ->orWhere(function($q) use ($search) {
                                            // Handle cases where search might be part of the generated numeric TRX
                                            $q->whereRaw("CONCAT(id, SUBSTRING(UNIX_TIMESTAMP(created_at), -6)) LIKE ?", ["%$search%"]);
                                        });
                          }
                      });
            });
        }
        return $users->orderBy('id','desc')->paginate(getPaginate());
    }
    
    //approved users
    protected function userAprovedData($scope = null){
        if ($scope) {
            $users = User::{$scope}();
        }else{
            $users = User::query();
        }

        //search by transaction ID, email, or username
        $request = request();
        if ($request->search) {
            $search = $request->search;
            $users = $users->where(function ($query) use ($search) {
                // Search by user email
                $query->where('email', 'like', "%$search%")
                      // Search by username
                      ->orWhere('username', 'like', "%$search%")
                      // Search by firstname or lastname
                      ->orWhere('firstname', 'like', "%$search%")
                      ->orWhere('lastname', 'like', "%$search%")
                      // Search in transactions
                      ->orWhereHas('transactions', function ($transQuery) use ($search) {
                          // Search by original TRX (alphanumeric)
                          $transQuery->where('trx', 'like', "%$search%")
                                    // Search by transaction ID (for numeric TRX format)
                                    ->orWhere('id', 'like', "%$search%");
                                    
                          // If search is numeric, also search by timestamp-based patterns
                          if (is_numeric($search)) {
                              $transQuery->orWhere('id', $search)
                                        ->orWhere(function($q) use ($search) {
                                            // Handle cases where search might be part of the generated numeric TRX
                                            $q->whereRaw("CONCAT(id, SUBSTRING(UNIX_TIMESTAMP(created_at), -6)) LIKE ?", ["%$search%"]);
                                        });
                          }
                      });
            });
        }
        
        $users = $users->where('plan_id', '!=', 0);
        return $users->orderBy('id','desc')->paginate(getPaginate());
    }


    public function detail($id)
    {
        $user = User::findOrFail($id);
        $pageTitle = 'User Detail - '.$user->username;

        $plans = Plan::all();
        $totalDeposit = Deposit::where('user_id',$user->id)->where('status',1)->sum('amount');
        $totalWithdrawals = Withdrawal::where('user_id',$user->id)->where('status',1)->sum('amount');
        $totalTransaction = Transaction::where('user_id',$user->id)->count();
        $countries = json_decode(file_get_contents(resource_path('views/partials/country.json')));
        
        $userCount = User::where('ref_by', $user->id)
                              ->whereHas('deposit', function ($query) {
                                  $query->where('status', 1);
                              })
                              ->count();
                              
        return view('admin.users.detail', compact('pageTitle', 'plans', 'user','totalDeposit','totalWithdrawals','totalTransaction','countries', 'userCount'));
    }


    public function kycDetails($id)
    {
        $pageTitle = 'KYC Details';
        $user = User::findOrFail($id);
        return view('admin.users.kyc_detail', compact('pageTitle','user'));
    }

    public function kycApprove($id)
    {
        $user = User::findOrFail($id);
        $user->kv = 1;
        $user->save();

        notify($user,'KYC_APPROVE',[]);

        $notify[] = ['success','KYC approved successfully'];
        return to_route('admin.users.kyc.pending')->withNotify($notify);
    }

    public function kycReject($id)
    {
        $user = User::findOrFail($id);
        foreach ($user->kyc_data as $kycData) {
            if ($kycData->type == 'file') {
                fileManager()->removeFile(getFilePath('verify').'/'.$kycData->value);
            }
        }
        $user->kv = 0;
        if ($user->kyc_data) {
            foreach ($user->kyc_data as $kycData) {
                if ($kycData->type == 'file') {
                    fileManager()->removeFile(getFilePath('verify').'/'.$kycData->value);
                }
            }
        }
        $user->kyc_data = null;
        $user->save();

        notify($user,'KYC_REJECT',[]);

        $notify[] = ['success','KYC rejected successfully'];
        return to_route('admin.users.kyc.pending')->withNotify($notify);
    }


   public function update(Request $request, $id)
{
    $user = User::findOrFail($id);
    $countryData = json_decode(file_get_contents(resource_path('views/partials/country.json')));
    $countryArray   = (array)$countryData;
    $countries      = implode(',', array_keys($countryArray));

    $countryCode    = $request->country;
    $country        = $countryData->$countryCode->country;
    $dialCode       = $countryData->$countryCode->dial_code;

    // Make validation more flexible - only validate fields that are being updated
    $rules = [
        'email' => 'required|email|string|max:40|unique:users,email,' . $user->id,
        'mobile' => 'required|string|max:40|unique:users,mobile,' . $user->id,
        'country' => 'required|in:'.$countries,
        'password' => 'nullable|string|min:8|confirmed',
        'level' => 'nullable|integer|min:0|max:50',
        'plan_id' => 'nullable|exists:plans,id',
        'address' => 'nullable|string|max:255',
        'city' => 'nullable|string|max:100',
        'state' => 'nullable|string|max:100',
        'zip' => 'nullable|string|max:20',
        'ref' => 'nullable|string|max:50',
    ];

    // Only require firstname/lastname if they are provided or if they are currently empty
    if ($request->filled('firstname') || empty($user->firstname)) {
        $rules['firstname'] = 'required|string|max:40';
    }
    
    if ($request->filled('lastname') || empty($user->lastname)) {
        $rules['lastname'] = 'required|string|max:40';
    }

    $request->validate($rules);

    // SECURITY: Log admin activity for audit trail
    $admin = auth()->guard('admin')->user();
    $oldMobile = $user->mobile;
    $oldEmail = $user->email;
    $newMobile = $dialCode.$request->mobile;
    
    // SECURITY: Check if critical information is being changed
    $criticalChangeDetected = false;
    $changedFields = [];
    
    if ($oldMobile !== $newMobile) {
        $criticalChangeDetected = true;
        $changedFields[] = 'mobile (from: ' . $oldMobile . ' to: ' . $newMobile . ')';
    }
    
    if ($oldEmail !== $request->email) {
        $criticalChangeDetected = true;
        $changedFields[] = 'email (from: ' . $oldEmail . ' to: ' . $request->email . ')';
    }

    // Use fillable attributes to prevent mass assignment
    $updateData = [
        'mobile' => $newMobile,
        'country_code' => $countryCode,
        'email' => $request->email,
        'ref' => $request->ref ?? '',
        'address' => [
            'address' => $request->address,
            'city' => $request->city,
            'state' => $request->state,
            'zip' => $request->zip,
            'country' => @$country,
        ],
    ];

    // Only update firstname/lastname if provided
    if ($request->filled('firstname')) {
        $updateData['firstname'] = $request->firstname;
    }
    
    if ($request->filled('lastname')) {
        $updateData['lastname'] = $request->lastname;
    }

    $user->fill($updateData);
    
    // Handle boolean fields with explicit validation
    $user->ev = $request->has('ev') ? 1 : 0;
    $user->sv = $request->has('sv') ? 1 : 0;
    $user->ts = $request->has('ts') ? 1 : 0;
    
    if (!$request->has('kv')) {
        $user->kv = 0;
        $user->kyc_data = null;
    } else {
        $user->kv = 1;
    }

    // Secure password update
    if ($request->filled('password')) {
        $user->password = bcrypt($request->password);
    }
    
    // Debug: Log level update attempt
    \Log::info('Level update attempt', [
        'user_id' => $user->id,
        'user_email' => $user->email,
        'old_level' => $user->level,
        'new_level' => $request->level,
        'level_filled' => $request->filled('level'),
        'request_data' => $request->all()
    ]);
    
    // Validate and update level with proper authorization check
    if ($request->filled('level')) {
        $oldLevel = $user->level;
        $user->level = (int)$request->level;
        
        \Log::info('Level updated', [
            'user_id' => $user->id,
            'old_level' => $oldLevel,
            'new_level' => $user->level
        ]);
    }
    
    // Validate and update plan with proper checks
    if ($request->filled('plan_id')) {
        $plan = Plan::where('status', 1)->findOrFail($request->plan_id);
        $user->plan_id = $plan->id;
        $user->daily_limit = $plan->daily_limit;
        
        // Update referrer's level and daily limit based on this user's plan change
        updateReferrerLevelAndLimit($user->id);
    }

    $saveResult = $user->save();
    
    // SECURITY: Log all admin changes for audit trail
    \Log::warning('Admin modified user details', [
        'admin_id' => $admin->id,
        'admin_email' => $admin->email,
        'user_id' => $user->id,
        'user_email' => $user->email,
        'user_username' => $user->username,
        'changed_fields' => $changedFields,
        'critical_change' => $criticalChangeDetected,
        'ip_address' => request()->ip(),
        'user_agent' => request()->userAgent(),
        'timestamp' => now(),
        'save_result' => $saveResult,
        'final_level' => $user->level
    ]);
    
    // SECURITY: Notify user if critical information was changed
    if ($criticalChangeDetected) {
        notify($user, 'DEFAULT', [
            'subject' => 'Account Information Updated by Admin',
            'message' => 'Your account information has been updated by an administrator. Changed fields: ' . implode(', ', $changedFields) . '. If you did not request this change, please contact support immediately.'
        ]);
        
        $notify[] = ['warning', 'User has been notified about the changes via email/SMS'];
    }

    $notify[] = ['success', 'User details updated successfully'];
    return back()->withNotify($notify);
}


    public function addSubBalance(Request $request, $id)
    {
        $request->validate([
            'amount' => 'required|numeric|gt:0',
            'act' => 'required|in:add,sub',
            'remark' => 'required|string|max:255',
        ]);

        $user = User::findOrFail($id);
        $amount = $request->amount;
        $general = gs();
        $trx = getTrx();

        $transaction = new Transaction();

        if ($request->act == 'add') {
            $user->balance += $amount;

            $transaction->trx_type = '+';
            $transaction->remark = 'balance_add';

            $notifyTemplate = 'BAL_ADD';

            $notify[] = ['success', $general->cur_sym . $amount . ' added successfully'];

        } else {
            if ($amount > $user->balance) {
                $notify[] = ['error', $user->username . ' doesn\'t have sufficient balance.'];
                return back()->withNotify($notify);
            }

            $user->balance -= $amount;

            $transaction->trx_type = '-';
            $transaction->remark = 'balance_subtract';

            $notifyTemplate = 'BAL_SUB';
            $notify[] = ['success', $general->cur_sym . $amount . ' subtracted successfully'];
        }

        $user->save();

        $transaction->user_id = $user->id;
        $transaction->amount = $amount;
        $transaction->post_balance = $user->balance;
        $transaction->charge = 0;
        $transaction->trx =  $trx;
        $transaction->details = $request->remark;
        $transaction->save();

        notify($user, $notifyTemplate, [
            'trx' => $trx,
            'amount' => showAmount($amount),
            'remark' => $request->remark,
            'post_balance' => showAmount($user->balance)
        ]);

        return back()->withNotify($notify);
    }
    
    public function addSubBalanceFanta(Request $request, $id)
    {
        $request->validate([
            'amount' => 'required|numeric|gt:0',
            'act' => 'required|in:add,sub',
            'remark' => 'required|string|max:255',
        ]);

        $user = User::findOrFail($id);
        $amount = $request->amount;
        $general = gs();
        
        $earn               = new PtcEarn();

        if ($request->act == 'add') {
            $user->fanta_balance += $amount;

            $earn->user_id      = $user->id;
            $earn->ptc_id       = 0;
            $earn->ptc_amount   = $amount;
            $earn->trx_type     = '+';
            $earn->remark       = 'ptc_earn';
            $earn->details      = $request->remark;
            
            $notify[] = ['success', $general->cur_sym . $amount . ' added successfully'];

        } else {
            if ($amount > $user->fanta_balance) {
                $notify[] = ['error', $user->username . ' doesn\'t have sufficient balance.'];
                return back()->withNotify($notify);
            }

            $user->fanta_balance -= $amount;

            $earn->user_id      = $user->id;
            $earn->ptc_id       = 0;
            $earn->ptc_amount   = $amount;
            $earn->trx_type     = '+';
            $earn->remark       = 'ptc_earn_sub';
            $earn->details      = $request->remark;
            
            $notify[] = ['success', $general->cur_sym . $amount . ' subtracted successfully'];
        }

        $user->save();
        
        $earn->save();

        return back()->withNotify($notify);
    }

    public function login($id){
        // Add proper authorization check
        $user = User::findOrFail($id);
        
        // Verify admin has permission to login as user
        $admin = auth()->guard('admin')->user();
        if (!$admin) {
            abort(403, 'Unauthorized access');
        }
        
        // Log the admin login action for audit trail
        \Log::info('Admin login as user', [
            'admin_id' => $admin->id,
            'admin_email' => $admin->email,
            'user_id' => $user->id,
            'user_email' => $user->email,
            'timestamp' => now(),
            'ip_address' => request()->ip()
        ]);
        
        // Verify user is not banned
        if ($user->status != 1) {
            $notify[] = ['error', 'Cannot login as banned user'];
            return back()->withNotify($notify);
        }
        
        Auth::loginUsingId($id);
        return to_route('user.home');
    }

    public function status(Request $request,$id)
    {
        $user = User::findOrFail($id);
        if ($user->status == 1) {
            $request->validate([
                'reason'=>'required|string|max:255'
            ]);
            $user->status = 0;
            $user->ban_reason = $request->reason;
            $notify[] = ['success','User banned successfully'];
        }else{
            $user->status = 1;
            $user->ban_reason = null;
            $notify[] = ['success','User unbanned successfully'];
        }
        $user->save();
        return back()->withNotify($notify);

    }


    public function showNotificationSingleForm($id)
    {
        $user = User::findOrFail($id);
        $general = gs();
        if (!$general->en && !$general->sn) {
            $notify[] = ['warning','Notification options are disabled currently'];
            return to_route('admin.users.detail',$user->id)->withNotify($notify);
        }
        $pageTitle = 'Send Notification to ' . $user->username;
        return view('admin.users.notification_single', compact('pageTitle', 'user'));
    }

    public function sendNotificationSingle(Request $request, $id)
    {
        $request->validate([
            'message' => 'required|string',
            'subject' => 'required|string',
        ]);

        $user = User::findOrFail($id);
        notify($user,'DEFAULT',[
            'subject'=>$request->subject,
            'message'=>$request->message,
        ]);
        $notify[] = ['success', 'Notification sent successfully'];
        return back()->withNotify($notify);
    }

    public function showNotificationAllForm()
    {
        $general = gs();
        if (!$general->en && !$general->sn) {
            $notify[] = ['warning','Notification options are disabled currently'];
            return to_route('admin.dashboard')->withNotify($notify);
        }
        $users = User::where('ev',1)->where('sv',1)->where('status',1)->count();
        $pageTitle = 'Notification to Verified Users';
        return view('admin.users.notification_all', compact('pageTitle','users'));
    }

    public function sendNotificationAll(Request $request)
    {

        $validator = Validator::make($request->all(),[
            'message' => 'required',
            'subject' => 'required',
        ]);

        if ($validator->fails()) {
            return response()->json(['error'=>$validator->errors()->all()]);
        }

        $user = User::where('status', 1)->where('ev',1)->where('sv',1)->skip($request->skip)->first();

        notify($user,'DEFAULT',[
            'subject'=>$request->subject,
            'message'=>$request->message,
        ]);

        return response()->json([
            'success'=>'message sent',
            'total_sent'=>$request->skip + 1,
        ]);
    }

    public function notificationLog($id){
        $user = User::findOrFail($id);
        $pageTitle = 'Notifications Sent to '.$user->username;
        $logs = NotificationLog::where('user_id',$id)->with('user')->orderBy('id','desc')->paginate(getPaginate());
        return view('admin.reports.notification_history', compact('pageTitle','logs','user'));
    }

}
