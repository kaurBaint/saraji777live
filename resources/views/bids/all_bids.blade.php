@extends('layouts.app')

@section('title', 'History - My Website')

@section('content')

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

<style>

/* Blue Section Title */
.pageTitle{
    padding:14px 18px;
    font-weight:800;
    font-size:18px;
    color:#0a57c6;
}

/* Cards */
.history-card{
    background:#fff;
    border-radius:16px;
    margin:14px 12px;
    padding:16px;
    border-left:6px solid #0a57c6;
    box-shadow:0 4px 14px rgba(0,0,0,0.12);
    display:flex;
    justify-content:space-between;
    align-items:center;
    cursor:pointer;
    transition:.25s;
    animation:fadeInUp .5s ease;
}

.history-card:hover{
    transform:translateY(-4px) scale(1.02);
    box-shadow:0 6px 18px rgba(0,0,0,0.18);
}

/* Left Section */
.card-left{
    display:flex;
    align-items:center;
    gap:12px;
    font-weight:700;
    color:#222;
}

/* Icon bubble */
.bubble{
    width:50px;
    height:50px;
    border-radius:50%;
    background:#eaf1ff;
    display:flex;
    align-items:center;
    justify-content:center;
    box-shadow:inset 0 0 6px rgba(0,0,0,0.06);
    color:#0a57c6;
    font-size:20px;
}

/* Right Arrow */
.history-card i{
    font-size:18px;
    color:#aaa;
    transition:.25s;
}

.history-card:hover i{
    transform:translateX(6px);
    color:#0a57c6;
}

/* Fade Animation */
@keyframes fadeInUp{
    from{opacity:0; transform:translateY(20px);}
    to  {opacity:1; transform:translateY(0);}
}

</style>


<div class="main-page">
    
    <h4 class="pageTitle">Your History</h4>

    <a href="{{route('bid_history')}}">
    <div class="history-card">
        <div class="card-left">
            <div class="bubble"><i class="fa-solid fa-chart-simple"></i></div>
            Bid History
        </div>
        <i class="fa-solid fa-angle-right"></i>
    </div>
    </a>

    <a href="{{route('win_history')}}">
    <div class="history-card">
        <div class="card-left">
            <div class="bubble"><i class="fa-solid fa-trophy"></i></div>
            Win History
        </div>
        <i class="fa-solid fa-angle-right"></i>
    </div>
    </a>

</div>

@endsection