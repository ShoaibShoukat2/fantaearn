<?php

namespace App\Http\Controllers\Gateway\Skrill;

use App\Models\Deposit;
use App\Http\Controllers\Gateway\PaymentController;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class ProcessController extends Controller
{

    /*
     * Skrill Gateway
     */
    public static function process($deposit)
    {
        $basic =  gs();
        $skrillAcc = json_decode($deposit->gatewayCurrency()->gateway_parameter);


        $val['pay_to_email'] = trim($skrillAcc->pay_to_email);
        $val['transaction_id'] = "$deposit->trx";

        $val['return_url'] = route(gatewayRedirectUrl(true));
        $val['return_url_text'] = "Return $basic->site_name";
        $val['cancel_url'] = route(gatewayRedirectUrl());
        $val['status_url'] = route('ipn.'.$deposit->gateway->alias);
        $val['language'] = 'EN';
        $val['amount'] = round($deposit->final_amo,2);
        $val['currency'] = "$deposit->method_currency";
        $val['detail1_description'] = "$basic->site_name";
        $val['detail1_text'] = "Pay To $basic->site_name";
        $val['logo_url'] = asset('assets/images/logoIcon/logo.png');

        $send['val'] = $val;
        $send['view'] = 'user.payment.redirect';
        $send['method'] = 'post';
        $send['url'] = 'https://www.moneybookers.com/app/payment.pl';
        return json_encode($send);
    }


    public function ipn(Request $request)
    {
        $deposit = Deposit::where('trx', $request->input('transaction_id'))->orderBy('id', 'DESC')->first();
        
        if (!$deposit) {
            return response('Deposit not found', 404);
        }
        
        $SkrillrAcc = json_decode($deposit->gatewayCurrency()->gateway_parameter);
        $concatFields = $request->input('merchant_id')
            . $request->input('transaction_id')
            . strtoupper(md5($SkrillrAcc->secret_key))
            . $request->input('mb_amount')
            . $request->input('mb_currency')
            . $request->input('status');

        if (strtoupper(md5($concatFields)) == $request->input('md5sig') 
            && $request->input('status') == 2 
            && $request->input('pay_to_email') == $SkrillrAcc->pay_to_email 
            && $deposit->status == '0') {
            PaymentController::userDataUpdate($deposit);
        }
        
        return response('OK', 200);
    }
}
