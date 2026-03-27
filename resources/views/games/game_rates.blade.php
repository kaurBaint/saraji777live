@extends('layouts.app')

@section('title', 'Home - My Website')

@section('content')
<style>
        .child_comp{
            border-radius: 9px; 
            box-shadow: rgb(238, 238, 238) 5px 5px 5px;
            justify-content: flex-start;
        }


        .sub-child_comp{
              display: inline-flex;
                    justify-content: center;
                    align-items: center;
                     border-radius: 50%;
                    padding: 6px;
        }
      </style>
            <div class="main-page">
     <h2 class="title">Main Game Win Ratio For All Bids</h2>
    <table class="rates-table">
        <thead>
            <tr>
                <th>Category</th>
                <th>Win Ratio</th>
            </tr>
        </thead>
        <tbody>
            @foreach($game_rates['result'] as $game_rate)
            <tr>
                <td>{{$game_rate['type']}}</td>
                <td>{{$game_rate['min_value']}} KA {{$game_rate['max_value']}}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
    </div>
@endsection