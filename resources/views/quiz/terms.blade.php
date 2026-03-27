@extends('layouts.app')

@section('title', 'Terms & Conditions')

@section('content')

<style>
body{background:#f5f6fa;font-family:system-ui,Roboto;color:#333;margin:0}
.terms-box{
    width:92%;margin:20px auto;background:#fff;padding:20px;
    border-radius:16px;box-shadow:0 6px 18px rgba(0,0,0,0.12);
    line-height:1.6;font-size:15px;
}
.terms-box h2{color:#ff5722;margin-bottom:14px}
.terms-box h3{margin-top:18px;color:#222;font-size:17px}
</style>

<div class="terms-box">
    <h2>📜 Terms & Conditions</h2>

    <p>
        Welcome to <strong>Dpboss567 Quiz App</strong>.  
        By using this application, you agree to the following terms and conditions.
    </p>

    <h3>1. Usage Rules</h3>
    <p>
        This app is designed only for knowledge, learning and entertainment purposes.  
        Any misuse, cheating or manipulation of the quiz system is strictly prohibited.
    </p>

    <h3>2. User Responsibility</h3>
    <p>
        - You must provide accurate information.  
        - You are responsible for maintaining the confidentiality of your device.  
        - The app should not be used for any illegal activity.
    </p>

    <h3>3. Quiz Content</h3>
    <p>
        All quiz questions are created for educational purpose only.  
        We do not guarantee 100% accuracy of every question.
    </p>

    <h3>4. Data & Privacy</h3>
    <p>
        The app may store your quiz history, score and usage details locally on your device  
        to improve your experience.  
        We do not collect or share your personal information.
    </p>

    <h3>5. App Changes</h3>
    <p>
        Features and content of this app may be updated or removed anytime  
        without prior notice.
    </p>

    <h3>6. Termination</h3>
    <p>
        We reserve the right to restrict or block access if harmful behavior is detected.
    </p>

    <h3>7. Disclaimer</h3>
    <p>
        This app is provided “as is”.  
        We are not responsible for any loss arising from the use of this app.
    </p>

    <p style="margin-top:12px;font-size:13px;color:#666">
        Last updated: {{ date('Y-m-d') }}
    </p>

</div>

@endsection