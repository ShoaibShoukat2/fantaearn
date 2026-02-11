<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Lib\CurlRequest;
use App\Models\AdminNotification;
use App\Models\CommissionLog;
use App\Models\Deposit;
use App\Models\Ptc;
use App\Models\PtcView;
use App\Models\Transaction;
use App\Models\User;
use App\Models\UserLogin;
use App\Models\Withdrawal;
use App\Rules\FileTypeValidate;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AdminController extends Controller
{

    public function dashboard()
    {
$today = Carbon::today();

        $pageTitle = 'Dashboard';

        // User Info
        $widget['total_users']             = User::count();
        $widget['verified_users']          = User::where('status', 1)->where('ev',1)->where('sv',1)->count();
        $widget['email_unverified_users']  = User::emailUnverified()->count();
        $widget['mobile_unverified_users'] = User::mobileUnverified()->count();
        $widget['total_approved']           = Deposit::whereDate('created_at', Carbon::today())->where('status', 1)->count();
        $widget['total_verified_users']     = User::where('plan_id', '!=', 0)->count();


        // user Browsing, Country, Operating Log
        $userLoginData = UserLogin::where('created_at', '>=', Carbon::now()->subDay(30))->get(['browser', 'os', 'country']);

        $chart['user_browser_counter'] = $userLoginData->groupBy('browser')->map(function ($item, $key) {
            return collect($item)->count();
        });
        $chart['user_os_counter'] = $userLoginData->groupBy('os')->map(function ($item, $key) {
            return collect($item)->count();
        });
        $chart['user_country_counter'] = $userLoginData->groupBy('country')->map(function ($item, $key) {
            return collect($item)->count();
        })->sort()->reverse()->take(5);


        
        
        
// Total deposits
$deposit['total_deposit_amount']        = Deposit::successful()->sum('amount');
$deposit['total_deposit_pending']       = Deposit::pending()->count();
$deposit['total_deposit_rejected']      = Deposit::rejected()->count();
$deposit['total_deposit_charge']        = Deposit::successful()->sum('charge');

// Today's deposits
$deposit['today_total_deposit_amount']  = Deposit::successful()->whereDate('created_at', $today)->sum('amount');
$deposit['today_total_deposit_pending'] = Deposit::pending()->whereDate('created_at', $today)->count();
$deposit['today_total_deposit_rejected'] = Deposit::rejected()->whereDate('created_at', $today)->count();
$deposit['today_total_deposit_charge']  = Deposit::successful()->whereDate('created_at', $today)->sum('charge');

// Total withdrawals
$withdrawals['total_withdraw_amount']   = Withdrawal::approved()->sum('amount');
$withdrawals['total_withdraw_pending']  = Withdrawal::pending()->count();
$withdrawals['total_withdraw_rejected'] = Withdrawal::rejected()->count();
$withdrawals['total_withdraw_charge']   = Withdrawal::approved()->sum('charge');

// Today's withdrawals
$withdrawals['today_total_withdraw_amount']  = Withdrawal::approved()->whereDate('created_at', $today)->sum('amount');
$withdrawals['today_total_withdraw_pending'] = Withdrawal::pending()->whereDate('created_at', $today)->count();
$withdrawals['today_total_withdraw_rejected'] = Withdrawal::rejected()->whereDate('created_at', $today)->count();
$withdrawals['today_total_withdraw_charge']  = Withdrawal::approved()->whereDate('created_at', $today)->sum('charge');
        
        
        
        $widget['total_ads'] = Ptc::where('status',1)->addSelect(\DB::raw('(select amount * ptcs.max_show) as amo'))->get('amo')->sum('amo');
        $widget['total_view'] = PtcView::sum('amount');
        $widget['referral_commissions'] = CommissionLog::sum('amount');
        $widget['plan_purchased'] = Transaction::where('remark','subscribe_plan')->sum('amount');

        // Separate Task Earnings and Manual Additions
        $earnings['task_earnings'] = Transaction::where('remark', 'ptc_earn')->sum('amount');
        $earnings['manual_additions'] = Transaction::where('remark', 'balance_add')->sum('amount');
        $earnings['manual_subtractions'] = Transaction::where('remark', 'balance_subtract')->sum('amount');
        $earnings['total_task_earnings'] = PtcView::sum('amount'); // Total from PTC views
        $earnings['total_manual_balance'] = $earnings['manual_additions'] - $earnings['manual_subtractions'];

        // Today's earnings breakdown
        $earnings['today_task_earnings'] = Transaction::where('remark', 'ptc_earn')
            ->whereDate('created_at', $today)->sum('amount');
        $earnings['today_manual_additions'] = Transaction::where('remark', 'balance_add')
            ->whereDate('created_at', $today)->sum('amount');
        $earnings['today_manual_subtractions'] = Transaction::where('remark', 'balance_subtract')
            ->whereDate('created_at', $today)->sum('amount');


        $trxReport['date'] = collect([]);
        $plusTrx = Transaction::where('trx_type','+')->where('created_at', '>=', Carbon::now()->subDays(30))
                                       ->selectRaw("SUM(amount) as amount, DATE_FORMAT(created_at,'%Y-%m-%d') as date")
                                       ->orderBy('created_at')
                                       ->groupBy('date')
                                       ->get();

        $plusTrx->map(function ($trxData) use ($trxReport) {
            $trxReport['date']->push($trxData->date);
        });

        $minusTrx = Transaction::where('trx_type','-')->where('created_at', '>=', Carbon::now()->subDays(30))
                                       ->selectRaw("SUM(amount) as amount, DATE_FORMAT(created_at,'%Y-%m-%d') as date")
                                       ->orderBy('created_at')
                                       ->groupBy('date')
                                       ->get();

        $minusTrx->map(function ($trxData) use ($trxReport) {
            $trxReport['date']->push($trxData->date);
        });

        $trxReport['date'] = dateSorting($trxReport['date']->unique()->toArray());


        // Monthly Deposit & Withdraw Report Graph
        $report['months'] = collect([]);
        $report['deposit_month_amount'] = collect([]);
        $report['withdraw_month_amount'] = collect([]);

        $depositsMonth = Deposit::where('created_at', '>=', Carbon::now()->subYear())
            ->where('status', 1)
            ->selectRaw("SUM( CASE WHEN status = 1 THEN amount END) as depositAmount")
            ->selectRaw("DATE_FORMAT(created_at,'%M-%Y') as months")
            ->orderBy('created_at')
            ->groupBy('months')->get();

        $depositsMonth->map(function ($depositData) use ($report) {
            $report['months']->push($depositData->months);
            $report['deposit_month_amount']->push(getAmount($depositData->depositAmount));
        });
        $withdrawalMonth = Withdrawal::where('created_at', '>=', Carbon::now()->subYear())->where('status', 1)
            ->selectRaw("SUM( CASE WHEN status = 1 THEN amount END) as withdrawAmount")
            ->selectRaw("DATE_FORMAT(created_at,'%M-%Y') as months")
            ->orderBy('created_at')
            ->groupBy('months')->get();
        $withdrawalMonth->map(function ($withdrawData) use ($report){
            if (!in_array($withdrawData->months,$report['months']->toArray())) {
                $report['months']->push($withdrawData->months);
            }
            $report['withdraw_month_amount']->push(getAmount($withdrawData->withdrawAmount));
        });

        $months = $report['months'];

        for($i = 0; $i < $months->count(); ++$i) {
            $monthVal      = Carbon::parse($months[$i]);
            if(isset($months[$i+1])){
                $monthValNext = Carbon::parse($months[$i+1]);
                if($monthValNext < $monthVal){
                    $temp = $months[$i];
                    $months[$i]   = Carbon::parse($months[$i+1])->format('F-Y');
                    $months[$i+1] = Carbon::parse($temp)->format('F-Y');
                }else{
                    $months[$i]   = Carbon::parse($months[$i])->format('F-Y');
                }
            }
        }
        return view('admin.dashboard', compact('pageTitle', 'widget', 'chart','deposit','withdrawals','report','depositsMonth','withdrawalMonth','months','trxReport','plusTrx','minusTrx','widget','earnings'));
    }


    public function profile()
    {
        $pageTitle = 'Profile';
        $admin = auth('admin')->user();
        return view('admin.profile', compact('pageTitle', 'admin'));
    }

    public function profileUpdate(Request $request)
    {
        $this->validate($request, [
            'name' => 'required',
            'email' => 'required|email',
            'image' => ['nullable','image',new FileTypeValidate(['jpg','jpeg','png'])]
        ]);
        $user = auth('admin')->user();

        if ($request->hasFile('image')) {
            try {
                $old = $user->image;
                $user->image = fileUploader($request->image, getFilePath('adminProfile'), getFileSize('adminProfile'), $old);
            } catch (\Exception $exp) {
                $notify[] = ['error', 'Couldn\'t upload your image'];
                return back()->withNotify($notify);
            }
        }

        $user->name = $request->name;
        $user->email = $request->email;
        $user->save();
        $notify[] = ['success', 'Profile updated successfully'];
        return to_route('admin.profile')->withNotify($notify);
    }


    public function password()
    {
        $pageTitle = 'Password Setting';
        $admin = auth('admin')->user();
        return view('admin.password', compact('pageTitle', 'admin'));
    }

    public function passwordUpdate(Request $request)
    {
        $this->validate($request, [
            'old_password' => 'required',
            'password' => 'required|min:5|confirmed',
        ]);

        $user = auth('admin')->user();
        if (!Hash::check($request->old_password, $user->password)) {
            $notify[] = ['error', 'Password doesn\'t match!!'];
            return back()->withNotify($notify);
        }
        $user->password = bcrypt($request->password);
        $user->save();
        $notify[] = ['success', 'Password changed successfully.'];
        return to_route('admin.password')->withNotify($notify);
    }

    public function notifications(){
        $notifications = AdminNotification::orderBy('id','desc')->with('user')->paginate(getPaginate());
        $pageTitle = 'Notifications';
        return view('admin.notifications',compact('pageTitle','notifications'));
    }


    public function notificationRead($id){
        $notification = AdminNotification::findOrFail($id);
        $notification->read_status = 1;
        $notification->save();
        $url = $notification->click_url;
        if ($url == '#') {
            $url = url()->previous();
        }
        return redirect($url);
    }

    public function requestReport()
    {
        // SECURITY: Disabled external license server communication
        // This was sending data to viserlab.com which is a security risk
        
        $pageTitle = 'Support & Reports';
        $notify[] = ['info', 'External reporting system has been disabled for security reasons. Please contact support directly.'];
        return to_route('admin.dashboard')->withNotify($notify);
    }

    public function reportSubmit(Request $request)
    {
        // SECURITY: Disabled external license server communication
        
        $notify[] = ['info', 'External reporting system has been disabled for security reasons. Please contact support directly.'];
        return back()->withNotify($notify);
    }

    public function readAll(){
        AdminNotification::where('read_status',0)->update([
            'read_status'=>1
        ]);
        $notify[] = ['success','Notifications read successfully'];
        return back()->withNotify($notify);
    }

    public function downloadAttachment($fileHash)
    {
        $filePath = decrypt($fileHash);
        $extension = pathinfo($filePath, PATHINFO_EXTENSION);
        $general = gs();
        $title = slug($general->site_name).'- attachments.'.$extension;
        $mimetype = mime_content_type($filePath);
        header('Content-Disposition: attachment; filename="' . $title);
        header("Content-Type: " . $mimetype);
        return readfile($filePath);
    }


}
