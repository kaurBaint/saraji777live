<?php

namespace App\Http\Controllers;
use Illuminate\Support\Facades\Http;
use Illuminate\Http\Request;

class AuthController extends Controller
{
    public function login() {
        return view('auth.login');
    }

    public function signInAjax(Request $request)
    {
         $response = Http::api()->post(env('API_BASE_URL').'login.php', [
            'phone_number' => 'John Doe',
            'password' => 'john@example.com',
        ]);

        // Handle the response
        if ($response->successful()) {
            return $response->json(); // or $response->body()
        } else {
            return response()->json(['error' => 'API call failed'], 500);
        }
    }


     public function signup() {
        return view('auth.signup');
    }

    public function signUpAjax(Request $request)
    {
         $response = Http::api()->post(env('API_BASE_URL').'signup.php', [
             'user_name' => $request->user_name,
             'user_phone' => $request->user_phone,
             'user_password' => $request->user_password,
             'user_mpin' => $request->user_mpin,
        ]);

        // Handle the response
        if ($response->successful()) {
            return $response->json(); // or $response->body()
        } else {
            return response()->json(['error' => 'API call failed'], 500);
        }
    }
   
}
