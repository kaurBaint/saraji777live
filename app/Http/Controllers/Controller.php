<?php

namespace App\Http\Controllers;

use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Foundation\Validation\ValidatesRequests;
use Illuminate\Routing\Controller as BaseController;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Session;
use Illuminate\Http\Request;

class Controller extends BaseController
{
    use AuthorizesRequests, ValidatesRequests;
    public function __construct()
    {
        $this->middleware(function ($request, $next) {
       
         $phone =$request->session()->get('user');
         $data = Http::api()->asForm()->post(env('API_BASE_URL').'get_wallet.php', ['phone_number'=>$phone])->json(); 
            view()->share('apiData', $data);
          //  dd($apiData);
         return $next($request);
    });
       
        
        
         
    }
}
