@extends('layouts.app')

@section('title', 'Quiz Home')

@section('content')

<style>
.cat-card{
    background:#fff;
    padding:18px;
    border-radius:18px;
    margin-bottom:16px;
    box-shadow:0 4px 18px rgba(0,0,0,0.12);
    transition:.2s;
}
.cat-card:hover{transform:translateY(-3px)}
.cat-title{font-size:18px;font-weight:700}
.playBtn{
    width:100%;margin-top:12px;padding:12px;
    background:linear-gradient(180deg,#1f72f2,#0c53c7);
    border:0;border-radius:14px;color:#fff;font-weight:700;
}
</style>

<div class="container">

    @foreach($quiz_list['categories'] as $cat)
    <div class="cat-card">
        <div class="cat-title">{{$cat}}</div>
        <button class="playBtn"
            onclick="window.location.href='{{ url('quiz/play/'.$cat) }}'">
            Start Quiz
        </button>
    </div>
    @endforeach

</div>
@endsection