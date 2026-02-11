<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Artisan;

class SystemController extends Controller
{
    public function systemInfo(){
        $laravelVersion = app()->version();
        $timeZone = config('app.timezone');
        $pageTitle = 'Application Information';
        return view('admin.system.info',compact('pageTitle', 'laravelVersion','timeZone'));
    }

    public function optimize(){
        $pageTitle = 'Clear System Cache';
        return view('admin.system.optimize',compact('pageTitle'));
    }

    public function optimizeClear(){
        Artisan::call('optimize:clear');
        $notify[] = ['success','Cache cleared successfully'];
        return back()->withNotify($notify);
    }

    public function systemServerInfo(){
        $currentPHP = phpversion();
        $pageTitle = 'Server Information';
        
        // Filter sensitive server information
        $allowedKeys = [
            'SERVER_SOFTWARE',
            'REQUEST_METHOD',
            'HTTP_HOST',
            'SERVER_NAME',
            'SERVER_PORT',
            'HTTPS',
            'DOCUMENT_ROOT',
            'PHP_SELF',
            'REQUEST_TIME',
            'REQUEST_TIME_FLOAT'
        ];
        
        $serverDetails = array_intersect_key($_SERVER, array_flip($allowedKeys));
        
        // Add safe system information
        $serverDetails['PHP_VERSION'] = $currentPHP;
        $serverDetails['LARAVEL_VERSION'] = app()->version();
        $serverDetails['TIMEZONE'] = config('app.timezone');
        $serverDetails['ENVIRONMENT'] = app()->environment();
        
        return view('admin.system.server',compact('pageTitle', 'currentPHP', 'serverDetails'));
    }
}
