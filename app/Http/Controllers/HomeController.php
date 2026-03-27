<?php

namespace App\Http\Controllers;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Session;
use Illuminate\Http\Request;

class HomeController extends Controller
{
   
    public function privacy_policy()
    {
         $response = Http::api()->get(env('API_BASE_URL').'privacy_policy.php');
       $privacy_policy = html_entity_decode($response->body());
        
        return view('privacy_policy',compact('privacy_policy'));
    }

    public function video()
    {
         $response = Http::api()->asForm()->get(env('API_BASE_URL').'privacy_policy.php', []);
        $privacy_policy = $response->json();
        
        return view('privacy_policy',compact('privacy_policy'));
    }
    
  
}
