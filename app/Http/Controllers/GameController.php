<?php

namespace App\Http\Controllers;
use Carbon\Carbon;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Session;
use Illuminate\Http\Request;
class GameController extends Controller
{
    public function index()
    {
        $response = Http::api()->asForm()->post(env('API_BASE_URL').'get_games.php', [ ]);
        $games = $response->json();
        $user_status = session('user_data')['status'];
        return view('index',compact('games','user_status'));
    }

    public function game_rates()
    {
        $response = Http::api()->asForm()->post(env('API_BASE_URL').'get_rates.php', []);
        $game_rates = $response->json();
        return view('games.game_rates',compact('game_rates'));
    }
    public function game_type($game_name)
    {   
        $game_details = $this->getGameDetails($game_name);
        
          $closeTime = Carbon::createFromFormat('g:i a', $game_details["close_time"]);
             $currentTime = Carbon::now();
             if($closeTime<$currentTime)
             {
                
                return redirect()->route('home');

             }
        return view('games.game_type',compact('game_name','game_details'));
    }
    public function game_type_single($game_name,$game_type)
    {
         $digits = [];
         $panas = [];
       $game_details = $this->getGameDetails($game_name);
       $closeTime = Carbon::createFromFormat('g:i a', $game_details["close_time"]);
             $currentTime = Carbon::now();
             if($closeTime<$currentTime)
             {
                
                return redirect()->route('home');

             }
            $game_ank_array = $this->getDigits(strtolower($game_type));
        if(!empty($game_ank_array))
        {
            if(!empty($game_ank_array['digit']))
            {
                $digits =   $game_ank_array['digit'];
            }
            
            if(!empty($game_ank_array['pana']))
            {
                $panas =    $game_ank_array['pana'];
                if($game_type=='Full_Sangam')
                {
                    $digits =$panas;
                }
            }
            
        }
        
           
        return view('games.game_type_single',compact('game_name','game_type','game_details','digits','panas'));
    }

    private function getGameDetails($game)
    {
        $response = Http::api()->asForm()->post(env('API_BASE_URL').'get_games.php', []);
        $games = collect($response->json()['result']);
        
        $game = str_replace('_',' ',$game);
        return collect($games->firstWhere('games_name', $game));
    }

    // charts

    public function jodi_chart($game_name)
    {
       $getGameChart = env('API_BASE_URL').'get_game_chart.php';
        $today = Carbon::today();
        $game = str_replace('_',' ',$game_name);

         
        $game_jodi = $this->getChart($game);
       
        $dataMap = collect($game_jodi['result'])->keyBy('result_date');

$calendar = [];
for ($i = 4; $i >= 0; $i--) {
    $weekStart = $today->copy()->subWeeks($i)->startOfWeek(Carbon::SUNDAY);
    $weekEnd   = $today->copy()->subWeeks($i)->endOfWeek(Carbon::SATURDAY);

                $weekDays = [];
                for ($d = 0; $d < 7; $d++) {
                    $day = $weekStart->copy()->addDays($d)->toDateString();

                    $row = $dataMap->get($day);

                    $weekDays[] = [
                        'date'  => $day,
                        'open_number'  => $row['open_number']  ?? null,
                        'close_number' => $row['close_number'] ?? null,
                    ];
                }

                $calendar[] = [
                    'week_start' => $weekStart->toDateString(),
                    'week_end'   => $weekEnd->toDateString(),
                    'days'       => $weekDays
                ];
            }
           // dd($calendar);
        return view('games.jodi_chart',compact('game_jodi','game','getGameChart'));
    } 


    // charts

    public function pana_chart($game_name)
    {
         $game = str_replace('_',' ',$game_name);
        $getGameChart = env('API_BASE_URL').'get_game_chart.php';
         return view('games.pana_chart',compact('game','getGameChart'));
    } 

    private function getChart($game)
    {
         $response = Http::api()->asForm()->post(env('API_BASE_URL').'get_game_chart.php', ['games_name'=>$game]);
       return $response->json();
    }

    //bids

    public function all_bids()
    {
        return view('bids.all_bids');
    }
    public function bid_history()
    {
        $getBidHistory = env('API_BASE_URL').'get_bid_history.php';
        return view('bids.bid_history',compact('getBidHistory'));
    }
    public function win_history()
    {
        $getWinningHistory = env('API_BASE_URL').'get_win_report.php';
        return view('bids.win_history',compact('getWinningHistory'));
    }

    //game type values array

    public function getDigits($game_type)
    {
       return $digits_array = config('mydata')[$game_type];
    }
}
