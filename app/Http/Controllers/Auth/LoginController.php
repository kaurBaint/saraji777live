<?php

namespace App\Http\Controllers\Auth;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Session;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Validator;

class LoginController extends Controller
{
    public function login() {
        if(!empty(session('user')))
        {
            return redirect('home');
        }
        //echo env('API_BASE_URL'); die;
        return view('auth.login');
    }

    public function signInAjax(Request $request)
    {
        //dd($request['user_phone']);
         $response = Http::api()->asForm()->post(env('API_BASE_URL').'login.php', [
            'phone_number' => $request['user_phone'],
            'password' => $request['user_password'],
        ]);

        // Handle the response
        if ($response->successful()) {
            // Store user info and token in session
            
            $user_data =  $response->json(); // or $response->body()
           
           
            if($user_data['success']==1)
            {
                //get admin settings
                $phone = $user_data['data']["phone_number"];
                $response = Http::api()->asForm()->post(env('API_BASE_URL').'get_wallet.php', ['phone_number'=>$phone]);        
                $results = $response->json();
                if($results['success']==1)
                    {
                         Session::put('admin_data', $results['data']);
                    }                
                 Session::put('user', $phone);
                 Session::put('user_data', $user_data['data']);
            }
            return $response->json();
        } else {
            return response()->json(['error' => 'API call failed'], 500);
        }
    }


     public function signup() {
        if(!empty(session('user')))
        {
            return redirect('home');
        }
        return view('auth.signup');
    }

   

    public function signUpAjax(Request $request)
    {

         $validated = Validator::make($request->all(),[
                'user_name'     => 'required|string|max:255',
                'user_phone'    => 'required|numeric|digits:10|starts_with:6,7,8,9',
                'user_password'      => 'required|min:6',
            ]);

             if ($validated->fails()) {
                return response()->json([
                    'status' => 'error',
                    'errors' => $validated->errors()
                ], 422);
             }
         $response = Http::api()->asForm()->post(env('API_BASE_URL').'signup.php', [
             'user_name' => $request->user_name,
             'user_phone' => $request->user_phone,
             'user_password' => $request->user_password,
             'user_mpin' => $request->user_mpin,
        ]);

        // Handle the response
        if($response->successful()) {
            $user_data = $response->json();
            if($user_data['success'] == 1)
            {
                 Session::put('user', $request->user_phone);
                 Session::put('user_data', $user_data['data']);
                 $phone = $user_data['data']["phone_number"];
                $response1 = Http::api()->asForm()->post(env('API_BASE_URL').'get_wallet.php', ['phone_number'=>$phone]);        
                $results = $response1->json();
                if($results['success']==1)
                    {
                         Session::put('admin_data', $results['data']);
                    }   
            }
           
           
            return $response->json(); // or $response->body()
        } else {
            return response()->json(['error' => 'API call failed'], 500);
        }
    }

    public function logout()
    {
        Session::flush();
        return redirect('/login');
    }
}
