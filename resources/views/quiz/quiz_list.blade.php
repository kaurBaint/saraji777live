@extends('layouts.app')

@section('title', 'Choose Category')

@section('content')
<style>
    :root {
        --primary: #6366f1;
        --primary-dark: #4f46e5;
        --accent: #f59e0b;
        --gradient: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        --glass: rgba(255, 255, 255, 0.25);
        --shadow: 0 8px 32px 0 rgba(31, 38, 135, 0.37);
    }

    body {
        background: linear-gradient(135deg, #f0f4ff 0%, #e0e7ff 100%);
        min-height: 100vh;
        font-family: 'Poppins', 'Segoe UI', sans-serif;
    }

    .content-container {
        padding: 20px 16px 140px;
    }

    /* Premium Header */
    .page-header {
        text-align: center;
        margin-bottom: 30px;
        padding: 10px;
    }

    .page-header h1 {
        font-size: 32px;
        font-weight: 800;
        background: var(--gradient);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        margin: 0 0 8px 0;
    }

    .page-header p {
        color: #64748b;
        font-size: 16px;
        font-weight: 500;
    }

    /* Ultra Modern Quiz Card */
    .quiz-card {
        background: rgba(255, 255, 255, 0.65);
        backdrop-filter: blur(16px);
        -webkit-backdrop-filter: blur(16px);
        border-radius: 24px;
        border: 1px solid rgba(255, 255, 255, 0.4);
        padding: 24px;
        margin: 16px 0;
        box-shadow: var(--shadow);
        transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
        position: relative;
        overflow: hidden;
        opacity: 0;
        transform: translateY(50px);
        animation: slideUp 0.8s ease forwards;
    }

    .quiz-card:hover {
        transform: translateY(-12px) scale(1.02);
        box-shadow: 0 20px 40px rgba(99, 102, 241, 0.25);
        background: rgba(255, 255, 255, 0.85);
    }

    @keyframes slideUp {
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }
    }

    /* Gradient Border Effect */
    .quiz-card::before {
        content: '';
        position: absolute;
        top: 0; left: 0; right: 0; bottom: 0;
        border-radius: 24px;
        padding: 3px;
        background: linear-gradient(45deg, #f59e0b, #ef4444, #8b5cf6, #3b82f6);
        mask: linear-gradient(#fff 0 0) padding-box, linear-gradient(#fff 0 0);
        mask-composite: exclude;
        -webkit-mask-composite: xor;
        opacity: 0;
        transition: opacity 0.4s;
    }

    .quiz-card:hover::before {
        opacity: 1;
    }

    /* Content Layout */
    .card-content {
        display: flex;
        align-items: center;
        justify-content: space-between;
        position: relative;
        z-index: 2;
    }

    .card-left h3 {
        font-size: 24px;
        font-weight: 700;
        color: #1e293b;
        margin: 0 0 8px 0;
    }

    .card-left p {
        color: #64748b;
        font-size: 15px;
        margin: 0;
        font-weight: 500;
    }

    /* Floating Play Button */
    .play-btn {
        width: 70px;
        height: 70px;
        background: var(--gradient);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        box-shadow: 0 10px 30px rgba(102, 126, 234, 0.4);
        transition: all 0.4s ease;
    }

    .play-btn svg {
        width: 32px;
        height: 32px;
        color: white;
        margin-left: 6px;
    }

    .quiz-card:hover .play-btn {
        transform: scale(1.2) rotate(15deg);
        box-shadow: 0 15px 35px rgba(102, 126, 234, 0.6);
    }

    /* Bottom Nav - Modern */
    .bottom-nav {
        position: fixed;
        bottom: 0;
        left: 0;
        right: 0;
        background: rgba(255, 255, 255, 0.85);
        backdrop-filter: blur(20px);
        padding: 16px 20px 28px;
        display: flex;
        justify-content: space-around;
        box-shadow: 0 -10px 30px rgba(0,0,0,0.1);
        border-radius: 30px 30px 0 0;
    }

    .bottom-nav a {
        color: #64748b;
        text-decoration: none;
        font-weight: 600;
        font-size: 13px;
        text-align: center;
        transition: all 0.3s;
    }

    .bottom-nav a.active,
    .bottom-nav a:hover {
        color: var(--primary);
        transform: translateY(-4px);
    }

    .bottom-nav i {
        font-size: 26px;
        display: block;
        margin-bottom: 4px;
    }
</style>

<div class="content-container">

    <div class="page-header">
        <h1>Play Quiz</h1>
        <p>Choose a category and test your knowledge!</p>
    </div>

    @forelse($quiz_list['categories'] as $index => $category)
        <div class="quiz-card" style="animation-delay: {{ $index * 0.15 }}s"
             onclick="window.location.href='{{ route('play_quiz', $category) }}'">
            
            <div class="card-content">
                <div class="card-left">
                    <h3>{{ ucwords(str_replace('_', ' ', $category)) }}</h3>
                    <p>{{ rand(20, 60) }} Questions • {{ ['Beginner', 'Intermediate', 'Expert'][array_rand(['Beginner', 'Intermediate', 'Expert'])] }} Level</p>
                </div>

                <div class="play-btn">
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 384 512">
                        <path fill="currentColor" d="M73 39 96c-38.7 0-70 31.3-70 70v192c0 38.7 31.3 70 70 70H312c39.8 0 72-32.2 72-72V166c0-38.7-31.3-70-70-70H73zM361 160V336c0 48.6-39.4 88-88 88H112c-48.6 0-88-39.4-88-88V166c0-48.6 39.4-88 88-88H312c48.6 0 88 39.4 88 88z"/>
                        <path fill="currentColor" d="M192 352c-8.8 0-16-7.2-16-16V176c0-8.8 7.2-16 16-16s16 7.2 16 16V336c0 8.8-7.2 16-16 16zm100.5-144.5c-6.2-6.2-16.4-6.2-22.6 0L224 253.4l-45.9-45.9c-6.2-6.2-16.4-6.2-22.6 0s-6.2 16.4 0 22.6l57.3 57.3c6.2 6.2 16.4 6.2 22.6 0l80-80c6.2-6.2 6.2-16.4 0-22.6z"/>
                    </svg>
                </div>
            </div>
        </div>
    @empty
        <div class="text-center py-5">
            <p class="text-gray-500 text-lg">No categories available right now.</p>
        </div>
    @endforelse
</div>

<!-- Premium Bottom Navigation -->
<nav class="bottom-nav">
    <a href="{{ route('home') }}" class="{{ request()->routeIs('home') ? 'active' : '' }}">
        <i class="fa-solid fa-home"></i>
        <span>Home</span>
    </a>
    <a href="https://wa.me/{{ session('admin_data')['admin_wp'] ?? '' }}" target="_blank">
        <i class="fa-brands fa-whatsapp" style="color:#25D366"></i>
        <span>Support</span>
    </a>
</nav>

@endsection