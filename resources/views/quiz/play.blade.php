@extends('layouts.app')

@section('title', $cat . ' Quiz')

@section('content')

<style>
.quizBox{
    background:#fff;
    padding:20px;
    border-radius:18px;
    box-shadow:0 4px 18px rgba(0,0,0,0.12);
}
.q-title{
    font-size:18px;
    font-weight:700;
    margin-bottom:16px;
}
.opt{
    background:#f5f5f5;
    padding:12px;
    border-radius:12px;
    margin-bottom:10px;
    cursor:pointer;
    border:1px solid #ddd;
}
.opt:hover{
    background:#e6f0ff;
    border-color:#1f72f2;
}
.btn{
    background:linear-gradient(180deg,#1f72f2,#0c53c7);
    border:none;
    margin-top:10px;
    padding:12px;
    color:#fff;
    width:100%;
    border-radius:12px;
    font-size:16px;
    font-weight:700;
}
.resultBox{
    display:none;
    background:#fff;
    padding:20px;
    border-radius:18px;
    box-shadow:0 4px 18px rgba(0,0,0,0.12);
}
</style>

<div class="container">

    <div class="quizBox">

        <div class="q-title" id="qText"></div>
        <div id="optBox"></div>

        <button id="nextBtn" class="btn" style="display:none;">Next</button>
        <button id="submitBtn" class="btn" style="display:none;">Submit</button>
    </div>

    <!-- RESULT -->
    <div class="resultBox" id="resultBox">
        <h2 style="color:#1f72f2;font-weight:800;">Quiz Result</h2>
        <p id="scoreArea" style="font-size:16px;font-weight:700;margin-top:10px"></p>
        <button class="btn" onclick="location.reload()">Play Again</button>
    </div>

</div>

<script>
const data = @json($question_list['data']);

let index = 0;
let score = 0;

function loadQuestion(){
    const q = data[index];
    document.getElementById('qText').innerText = q.question;

    let html = "";
    q.options.forEach(opt=>{
        html += `<div class="opt" onclick="selectOption('${opt}')">${opt}</div>`;
    });
    document.getElementById('optBox').innerHTML = html;
}

let selected = null;
function selectOption(val){
    selected = val;

    if(index === data.length - 1){
        document.getElementById('submitBtn').style.display='block';
    } else {
        document.getElementById('nextBtn').style.display='block';
    }
}

document.getElementById('nextBtn').onclick = ()=>{
    const correct = data[index].answer;
    if(selected === correct) score++;

    index++;
    selected=null;
    document.getElementById('nextBtn').style.display='none';
    loadQuestion();
};

document.getElementById('submitBtn').onclick = ()=>{
    const correct = data[index].answer;
    if(selected === correct) score++;

    document.querySelector('.quizBox').style.display='none';
    document.getElementById('resultBox').style.display='block';

    document.getElementById('scoreArea').innerText =
        `Your Score: ${score} / ${data.length}`;
};

loadQuestion();
</script>

@endsection