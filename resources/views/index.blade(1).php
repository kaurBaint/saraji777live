@extends('layouts.app')

@section('title', 'Quiz Home')

@section('content')

<style>
.game-card{
    background:#fff;
    padding:18px;
    border-radius:18px;
    margin-bottom:16px;
    box-shadow:0 4px 18px rgba(0,0,0,0.12);
    transition:.2s;
}
.game-card:hover{transform:translateY(-3px)}
.game-title{font-size:18px;font-weight:700}
.game-time{margin-top:6px;color:#555;font-size:14px}
.playBtn{
    width:100%;margin-top:12px;padding:12px;
    background:linear-gradient(180deg,#1f72f2,#0c53c7);
    border:0;border-radius:14px;color:#fff;font-weight:700;
}
</style>
<script>
const baseUrl = "{{ url('/') }}/";
</script>

<div class="container">

    @foreach($games['result'] as $game)

    <div class="game-card">

        <div class="game-title">{{$game['games_name']}}</div>

        <div class="game-time">
            {{ \Carbon\Carbon::createFromFormat('g:i a',$game['open_time'])->format('h:i A') }}
            -
            {{ \Carbon\Carbon::createFromFormat('g:i a',$game['close_time'])->format('h:i A') }}
        </div>

          <button class="playBtn"
            onclick="window.location.href='{{ url('quiz') }}'"> Play Quiz
        </button>

    </div>

    @endforeach

@endsection