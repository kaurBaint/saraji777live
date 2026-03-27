<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Session;

class PaymentController extends Controller
{
    public function createOrder(Request $request)
    {
        $order_id = uniqid().now();
        $amount = $request->amount;
        Session::put('orderId', $order_id);
        $phone = session('user_data')['phone_number'];
        $name  = session('user_data')['name'];
        // Normally you'd take amount, name, mobile from request
        $postData = [
            'customer_mobile' => $phone,
            'customer_name'   => $name,
            'user_token'      => env('PAY0_API_KEY'),
            'amount'          => $amount,
            'order_id'        => $order_id, // unique order id
            'redirect_url'    => env('PAY0_REDIRECT_URL'),
            'remark1'         => 'testremark',
            'remark2'         => 'testremark2'
        ];

        // Send request using Laravel HTTP Client
        $response = Http::api()->asForm()->post(env('PAY0_API_URL'), $postData);

        if($response->successful()) { 
            return $response->json(); // Gateway response (likely contains payment link)
        } else {
            return response()->json([
                'status' => 'error',
                'message' => $response->body()
            ], 400);
        }
    }

    public function paymentCallback(Request $request)
    {
        // Handle success/failure callback from pay0.shop
        // You will get order_id, transaction_id, status, etc.
        $postData = [
           
            'user_token'      => env('PAY0_API_KEY'),
            'order_id'        => session('orderId'), // unique order id
            
        ];
          $response = Http::api()->asForm()->post(env('PAY0_ORDER_STATUS'), $postData);
          $data  = $response->json();
          if($data['status']==true)
          {
                $phone = session('user');
                $amount = $data['result']['amount'];
                $date = $data['result']['date'];
                $trans_detail = 'Payment Getway';
                $payData = array(
                    'phone_number' =>$phone,
                    'amount' => $amount,
                    'trans_detail' =>$trans_detail
                );
                $addData  = Http::api()->asForm()->post(env('API_BASE_URL').'add_amount.php', $payData);
                //dd($addData->json());
                if($addData->json()['success']==1)
                {
                    session()->forget('orderId');
                    return redirect()->route('payment_success');
                }
                return redirect()->route('home');
          }
          else
          {
              return redirect()->route('home');
          }
    }
}
