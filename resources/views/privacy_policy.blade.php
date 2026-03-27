@extends('layouts.app')

@section('title', 'Home - My Website')

@section('content')
<!-- content goes here-->
<style>
h1{
    font-size: 30px;
    margin-bottom: 10px;
    color: #700808;
}
p{
    font-size:16px;
    margin-bottom: 10px;
    color: #700808;
}
p {
    font-size: 16px;
    margin-bottom: 15px;
    color: #6e6b6d;
    font-weight: 500;
    line-height: 21px;
    margin-top: 10px;
}
ul{
    padding-left: 20px;
}
ul li{
    font-size: 16px;
    margin-bottom: 15px;
    color: #6e6b6d;
    font-weight: 500;
    line-height: 21px;
    margin-top: 10px;
}
      </style>
<div class="main-page">
{!!$privacy_policy!!}
</div>
@endsection