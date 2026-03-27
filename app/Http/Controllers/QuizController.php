<?php

namespace App\Http\Controllers;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Session;
use Illuminate\Http\Request;

class QuizController extends Controller
{
    public function quizList()
    {
        $phone = session('user_data')['phone_number'];
        $response = Http::api()->asForm()->post(env('Quiz_BASE_URL').'quiz_list.php', ['phone_number'=>$phone]);
        $quiz_list = $response->json();        
        return view('quiz.quiz_list',compact('quiz_list'));
    }

    public function play_quiz($cat)
    {
         $phone = session('user_data')['phone_number'];
        $response = Http::api()->asForm()->get(env('Quiz_BASE_URL').'quiz_questions.php', ['phone_number'=>$phone,'category'=>$cat]);
        $question_list = $response->json();        
       
        return view('quiz.play_quiz',compact('question_list'));
    }
}
