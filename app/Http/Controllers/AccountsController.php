<?php

namespace App\Http\Controllers;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Session;
use Illuminate\Http\Request;

class AccountsController extends Controller
{
    public function add_funds()
    {
        $phone = session('user_data')['phone_number'];
        $appSettingData =session('admin_data');
        
        $addAmount=env('API_BASE_URL')."add_amount.php";
        return view('accounts.add_funds',compact('appSettingData','addAmount'));
    }

    public function withdraw_funds()
    {
         $appSettingData =session('admin_data');
         $phone = session('user');
        $response = Http::api()->asForm()->post(env('API_BASE_URL').'get_profile.php', ['phone_number'=>$phone]);
        $profileData =  $response->json()['data'];        
        $sendWithdrawRequest=env('API_BASE_URL')."withdraw_request.php";
        return view('accounts.withdraw_funds',compact('appSettingData','sendWithdrawRequest','profileData'));
    }

    public function payment_success()
    {
        return view('accounts.payment_success');
    }

    public function withdrawal_history()
    {
        $getWithdrawHistory = env('API_BASE_URL')."get_request_history.php";
        return view('accounts.withdrawal_history',compact('getWithdrawHistory'));
    }

    

    public function wallet_history()
    {
        return view('accounts.wallet_history');
    }

    public function account_statement()
    {
        $getWalletHistory= env('API_BASE_URL')."get_wallet_history.php";;
        return view('accounts.account_statement',compact('getWalletHistory'));
    }

    
    
    public function add_bank()
    {
        $phone = session('user');
        $response = Http::api()->asForm()->post(env('API_BASE_URL').'get_profile.php', ['phone_number'=>$phone]);
        $profileData =  $response->json()['data'];
        
        $updateUpi = env('API_BASE_URL')."edit_profile.php";
        return view('accounts.add_bank_details',compact('updateUpi','profileData'));
    }

 

}
