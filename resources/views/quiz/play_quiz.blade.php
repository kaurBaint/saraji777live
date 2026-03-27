@extends('layouts.app')

@section('title', 'Quiz - My Website')

@section('content')
<style>
    @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap');

    body {
        font-family: 'Poppins', sans-serif;
        background: #f9fafc;
        color: #333;
    }

    .quizArea {
        width: 95%;
        margin: auto;
        padding: 20px 10px;
        text-align: center;
    }

    .mc_quiz {
        font-size: 22px;
        font-weight: 700;
        color: #ff5722;
        margin-bottom: 10px;
    }

    /* Progress Bar */
    .my-progress {
        margin: 20px auto;
        width: 100%;
        max-width: 700px;
        height: 12px;
        background: #e0e0e0;
        border-radius: 20px;
        overflow: hidden;
    }
    .my-progress-bar {
        width: 0%;
        height: 100%;
        background: linear-gradient(90deg, #ff9800, #ff5722);
        transition: width 0.5s ease-in-out;
    }

    /* Quiz Box */
    .quizBox {
        width: 95%;
        margin: auto;
        background: #fff;
        padding: 20px;
        border-radius: 20px;
        box-shadow: 0px 4px 12px rgba(0,0,0,0.1);
        animation: fadeIn 0.6s ease-in-out;
    }

    .question {
        font-size: 18px;
        font-weight: 600;
        margin-bottom: 20px;
        color: #444;
    }

    ul {
        list-style-type: none;
        padding: 0;
    }

    .myoptions {
        background: #fafafa;
        margin: 10px 0;
        padding: 12px 16px;
        border-radius: 12px;
        font-size: 16px;
        cursor: pointer;
        transition: all 0.3s ease;
        border: 1px solid #ddd;
        text-align: left;
        display: flex;
        align-items: center;
    }

    .myoptions:hover {
        background: #ffe0cc;
        border-color: #ff5722;
        transform: scale(1.02);
    }

    .myoptions input {
        display: none;
    }

    .myoptions label {
        flex: 1;
        cursor: pointer;
    }

    /* Selected effect */
    .myoptions input:checked + label {
        font-weight: 600;
        color: #ff5722;
    }

    /* Buttons */
    .buttonArea {
        margin-top: 20px;
    }

    .quiz-btn {
        height: 50px;
        width: 160px;
        margin: 5px;
        border: none;
        border-radius: 25px;
        font-size: 16px;
        font-weight: 600;
        color: #fff;
        background: linear-gradient(90deg, #ff9800, #ff5722);
        cursor: pointer;
        transition: transform 0.2s ease, box-shadow 0.3s ease;
    }

    .quiz-btn:hover {
        transform: translateY(-2px);
        box-shadow: 0px 4px 10px rgba(255, 87, 34, 0.4);
    }

    .hidden {
        display: none;
    }

    /* Result Area */
    .resultArea {
        display: none;
        margin-top: 20px;
    }

    .resultBox {
        background: #fff;
        padding: 20px;
        border-radius: 15px;
        box-shadow: 0px 3px 10px rgba(0,0,0,0.1);
    }

    .resultBox h1 {
        font-size: 22px;
        color: #ff5722;
        margin-bottom: 15px;
    }

    .allAnswerBox ._resultboard {
        background: #fff;
        padding: 15px;
        margin: 10px 0;
        border-radius: 12px;
        box-shadow: 0px 2px 6px rgba(0,0,0,0.1);
    }

    ._header {
        font-weight: 600;
        margin-bottom: 6px;
    }

    ._yourans {
        font-size: 14px;
    }

    .h-correct { color: green; font-weight: 600; }
    .h-incorrect { color: red; font-weight: 600; }

    @keyframes fadeIn {
        from { opacity: 0; transform: translateY(15px); }
        to { opacity: 1; transform: translateY(0); }
    }
</style>

<div class="quizArea">
    <h1 class="mc_quiz">🔥 Quiz Time 🔥</h1>

    <div class="my-progress">
        <div class="my-progress-bar"></div>
    </div>

    <div class="quizBox">
        <div class="question"></div>
        <div class="answerOptions"></div>
        <div class="buttonArea">
            <button id="next" class="quiz-btn hidden">Next ➡</button>
            <button id="submit" class="quiz-btn hidden">Submit ✅</button>
        </div>
    </div>

    <!-- Result -->
    <div class="resultArea">
        <div class="resultBox">
            <h1>📊 Result Summary</h1>
            <p id="score"></p>
            <button class="quiz-btn replay">🔄 Replay</button>
        </div>

        <div class="resultPage3">
            <h2>📖 Your Answers</h2>
            <div class="allAnswerBox"></div>
        </div>
    </div>
</div>

<script>
    var $progressValue = 0;
    var resultList = [];
    const quizdata = @json($question_list["data"]);

    function generateQuestions(){
        return quizdata.sort(() => 0.5 - Math.random());
    }

    function returnOptionList(opts, i){
        return `
            <li class="myoptions">
                <input type="radio" name="optRdBtn" id="rd_${i}" value="${opts}">
                <label for="rd_${i}">${opts}</label>
            </li>`;
    }

    function renderOptions(optionList){
        let ulContainer = "<ul>";
        optionList.forEach((opt, i) => {
            ulContainer += returnOptionList(opt, i);
        });
        ulContainer += "</ul>";
        document.querySelector(".answerOptions").innerHTML = ulContainer;
    }

    function renderQuestion(question){
        document.querySelector(".question").innerHTML = `<h2>${question}</h2>`;
    }

    function renderQuiz(questions, index){ 
        let currentQuest = questions[index];  
        renderQuestion(currentQuest.question); 
        renderOptions(currentQuest.options); 
    }

    function addClickedAnswerToResult(questions,presentIndex,clicked ){
        let correct = questions[presentIndex].answer;
        resultList.push({
            question: questions[presentIndex].question,
            clicked: clicked,
            iscorrect: (clicked==correct),
            answer: correct
        });
    }

    function countAnswers(results){
        let correct = results.filter(r => r.iscorrect).length;
        let wrong = results.length - correct;
        return [correct, wrong];
    }

    function getAllAnswer(results){
        let innerhtml="";
        results.forEach(r=>{
            innerhtml+=`
                <div class="_resultboard">
                    <div class="_header">${r.question}</div>
                    <div class="_yourans ${r.iscorrect?'h-correct':'h-incorrect'}">
                        Your Answer : ${r.clicked}
                    </div>
                    ${!r.iscorrect ? `<div class="_correct">Correct Answer : ${r.answer}</div>` : ''}
                </div>`;
        });
        document.querySelector(".allAnswerBox").innerHTML = innerhtml;
    }

    document.addEventListener("DOMContentLoaded", function(){
        let presentIndex=0, clicked=null;
        let questions=generateQuestions();
        renderQuiz(questions, presentIndex);

        document.querySelector(".answerOptions").addEventListener("click", function(e){
            if(e.target.tagName==="INPUT"){
                clicked = e.target.value;
                if(questions.length==(presentIndex+1)){
                    document.querySelector("#submit").classList.remove("hidden");
                    document.querySelector("#next").classList.add("hidden");
                } else {
                    document.querySelector("#next").classList.remove("hidden");
                }
            }
        });

        document.querySelector("#next").addEventListener("click", function(){
            addClickedAnswerToResult(questions,presentIndex,clicked);
            presentIndex++;
            renderQuiz(questions, presentIndex);
            this.classList.add("hidden");
            document.querySelector(".my-progress-bar").style.width = `${((presentIndex)/questions.length)*100}%`;
        });

        document.querySelector("#submit").addEventListener("click", function(){
            addClickedAnswerToResult(questions,presentIndex,clicked);
            document.querySelector(".quizBox").style.display="none";
            document.querySelector(".resultArea").style.display="block";
            let [c,w] = countAnswers(resultList);
            document.querySelector("#score").innerText = `✅ Correct: ${c} | ❌ Wrong: ${w}`;
            getAllAnswer(resultList);
        });

        document.querySelector(".replay").addEventListener("click", function(){
            window.location.reload();
        });
    });
</script>
@endsection