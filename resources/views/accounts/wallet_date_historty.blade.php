@extends('layouts.app')

@section('title', 'Home - My Website')

@section('content')
<style>
    .dashboard {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(160px, 1fr));
        gap: 18px;
        padding: 15px;
    }

    .dashboard-card {
        background: #fff;
        border-radius: 15px;
        padding: 25px 10px 18px;
        box-shadow: 0 3px 8px rgba(0,0,0,0.15);
        text-align: center;
        transition: all 0.3s ease;
        cursor: pointer;
    }

    .dashboard-card:hover {
        transform: translateY(-6px);
        box-shadow: 0 8px 18px rgba(0,0,0,0.25);
    }

    .dashboard-icon {
        width: 60px;
        height: 60px;
        margin: 0 auto 12px;
        border-radius: 50%;
        display: flex;
        justify-content: center;
        align-items: center;
        color: #fff;
        font-size