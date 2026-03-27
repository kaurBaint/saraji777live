@extends('layouts.app')

@section('title', 'Home - My Website')

@section('content')

   @php
      $openTime = \Carbon\Carbon::createFromFormat('g:i a',$game_details['open_time']);
      $closeTime = \Carbon\Carbon::createFromFormat('g:i a',$game_details['close_time']);
      $currentTime = \Carbon\Carbon::now();
      if($currentTime>$openTime){
         $open =0;
      } else {
         $open=1;
      }
   @endphp

<style>
   .main-page {
      display: grid;
      gap: 20px;
      padding: 15px;
      grid-template-columns: repeat(auto-fit, minmax(150px, 1fr));
      justify-items: center;
   }
   .game_type_box {
      background: #fff;
      border-radius: 18px;
      box-shadow: 0 4px 8px rgba(0,0,0,0.15);
      display: flex;
      flex-direction: column;
      align-items: center;
      justify-content: center;
      aspect-ratio: 1/1;
      min-width: 150px;
      max-width: 180px;
      width: 100%;
      cursor: pointer;
      transition: transform 0.25s ease-in-out;
   }
   .game_type_box:hover {
      transform: scale(1.07);
   }
   .icon-circle {
      width: 90px;
      height: 90px;
      border-radius: 50%;
      display: flex;
      align-items: center;
      justify-content: center;
      margin-bottom: 12px;
      font-size: 34px;
      font-weight: bold;
      color: #fff;
      text-align: center;
      line-height: 1.2;
      padding: 5px;
      overflow: hidden;
   }
   .game_type_box p {
      margin: 0;
      font-size: 15px;
      font-weight: 600;
      color: #333;
      text-align: center;
   }

   /* Colors */
   .digit      { border: 2px solid #f34b4e; }
   .digit .icon-circle { background:#f34b4e; }

   .jodi       { border: 2px solid #2471fd; }
   .jodi .icon-circle { background:#2471fd; }

   .singlepana { border: 2px solid #15c62d; }
   .singlepana .icon-circle { background:#15c62d; }

   .doublepana { border: 2px solid #8419d7; }
   .doublepana .icon-circle { background:#8419d7; }

   .triplepana { border: 2px solid #fe7600; }
   .triplepana .icon-circle { background:#fe7600; }

   .half       { border: 2px solid #86bf00; }
   .half .icon-circle { background:linear-gradient(135deg,#86bf00,#15c62d); font-size:28px; }

   .full       { border: 2px solid #01b1b1; }
   .full .icon-circle { background:linear-gradient(135deg,#01b1b1,#2471fd); font-size:26px; }

   /* Responsive */
   @media (max-width:480px) {
      .game_type_box {
         min-width: 130px;
         max-width: 150px;
      }
      .icon-circle { width: 75px; height: 75px; font-size: 24px; }
      .game_type_box p { font-size: 13px; }
   }
</style>

<div class="main-page">

<!-- Single Digit -->
<a href="javascript:void(0)" class="game_type_box digit">
   <div class="icon-circle">🎲</div>
   <p>Single Digit</p>
</a>

<!-- Jodi Digit -->
@if($open==1)
<a href="javascript:void(0)" class="game_type_box jodi">
   <div class="icon-circle">🎲🎲</div>
   <p>Jodi Digit</p>
</a>
@endif

<!-- Single Pana -->
<a href="javascript:void(0)" class="game_type_box singlepana">
   <div class="icon-circle">♠</div>
   <p>Single Pana</p>
</a>

<!-- Double Pana -->
<a href="javascript:void(0)" class="game_type_box doublepana">
   <div class="icon-circle">♠♠</div>
   <p>Double Pana</p>
</a>

<!-- Triple Pana -->
<a href="javascript:void(0)" class="game_type_box triplepana">
   <div class="icon-circle">♠♠♠</div>
   <p>Triple Pana</p>
</a>

<!-- Half Sangam -->
@if($open==1)
<a href="javascript:void(0)" class="game_type_box half">
   <div class="icon-circle">🎲 + ♠</div>
   <p>Half Sangam</p>
</a>
@endif

<!-- Full Sangam -->
@if($open==1)
<a href="javascript:void(0)" class="game_type_box full">
   <div class="icon-circle">🎲🎲 + ♠♠</div>
   <p>Full Sangam</p>
</a>
@endif

<div style="height:80px;"></div>

<script>
   $(document).ready(function(){
      $(document).on('click','.game_type_box',function(){
         let type = $(this).find('p').text();
         type = type.replace(/\s+/g, '_');
         $(location).prop('href', baseUrl+'game_type_single/{{$game_name}}/'+type)
      });
   });
</script>

@endsection