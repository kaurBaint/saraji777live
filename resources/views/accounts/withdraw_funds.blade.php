@extends('layouts.app')

@section('title', 'Withdraw - My Website')

@section('content')

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

<style>

/* Extra bottom space so footer doesn't hide content */
.main-page{
    padding-bottom:150px;
}

/* WALLET CARD */
.wallet-card {
    background: linear-gradient(180deg,#0a57c6,#063fa0);
    color: #fff;
    border-radius: 18px;
    padding: 22px;
    margin: 15px 12px;
    text-align: center;
    box-shadow: 0 8px 16px rgba(0,0,0,0.18);
}
.wallet-card h2 {
    font-size: 28px;
    margin: 0;
    font-weight: 800;
}
.wallet-card p {
    margin: 6px 0 0;
    font-size: 13px;
    opacity: .95;
}

/* FORM CARDS */
.rowCard{
    background:#fff;
    border-radius:16px;
    margin:12px 12px;
    padding:16px;
    box-shadow:0 3px 14px rgba(0,0,0,.12);
    border-left:6px solid #0a57c6;
}

/* Input Row Layout */
.row{
    display:flex;
    align-items:center;
    gap:14px;
    margin-bottom:12px;
}

/* Bubble Icon */
.bubble{
    width:50px;
    height:50px;
    border-radius:50%;
    background:#eaf1ff;
    display:flex;
    align-items:center;
    justify-content:center;
    box-shadow:inset 0 0 5px rgba(0,0,0,0.06);
}

/* input / select styling */
.rowField{
    flex:1;
}
.rowField select,
.rowField input{
    width:100%;
    font-size:15px;
    border:0;
    border-bottom:1.5px solid #ddd;
    padding:8px;
    outline:none;
}
.rowField select:focus,
.rowField input:focus{
    border-bottom:1.5px solid #0a57c6;
}

/* Notice warning */
.notice-box {
    background: #fff7d1;
    color: #9c6a00;
    border: 1px solid #ffe08f;
    border-radius: 12px;
    padding:12px;
    font-size:13px;
    margin: 0 14px;
    box-shadow:0 3px 8px rgba(255,198,55,.25);
}

/* remaining balance preview */
.remaining-box{
    background:#eef4ff;
    color:#0a57c6;
    padding:10px;
    text-align:center;
    font-size:14px;
    font-weight:700;
    border-radius:10px;
    margin:10px 14px;
    display:none;
}

/* Submit button */
.submit-btn {
    background: linear-gradient(180deg,#ff4343,#cc2727);
    color: #fff;
    border: none;
    padding: 14px;
    border-radius: 12px;
    width: 90%;
    font-size: 16px;
    font-weight: 700;
    cursor: pointer;
    margin:18px auto;
    display:block;
    box-shadow:0 4px 12px rgba(255,60,60,.30);
}
.submit-btn:hover{
    opacity:.9;
}

/* ✅ Toast Message System */
#toastBox {
   position: fixed;
   bottom: 95px;
   left: 50%;
   transform: translateX(-50%);
   z-index: 99999;
   display: flex;
   flex-direction: column;
   align-items: center;
}

.toastMsg {
   background: #ffffff;
   color: #111;
   padding: 12px 18px;
   border-left: 4px solid #0a57c6;
   box-shadow: 0 3px 10px rgba(0,0,0,0.15);
   border-radius: 8px;
   font-weight: 600;
   margin-top: 10px;
   min-width: 220px;
   text-align: center;
   animation: toastSlide .4s ease;
}

.toastError {
   border-left: 4px solid #dc2626;
}

@keyframes toastSlide {
   from { opacity: 0; transform: translateY(20px); }
   to   { opacity: 1; transform: translateY(0px); }
}

</style>


<div class="main-page">

    {{-- ✅ Wallet Card --}}
    <div class="wallet-card">
        <h2>₹ {{ session('admin_data')['wallet'] }}</h2>
        <p>Total Wallet Balance</p>
    </div>

    {{-- ✅ Payment Method --}}
    <div class="rowCard">
        <div class="row">
            <div class="bubble"><i class="fa-solid fa-wallet" style="color:#0a57c6;font-size:18px;"></i></div>
            <div class="rowField">
                <select id="paymentmethod">
                    <option value="">-- Select UPI Method --</option>
                    <option value="phonepe">PhonePe</option>
                    <option value="gpay">Google Pay</option>
                    <option value="paytm">Paytm</option>
                </select>
            </div>
        </div>
    </div>

    {{-- ✅ Withdraw Amount --}}
    <div class="rowCard">
        <div class="row">
            <div class="bubble"><i class="fa-solid fa-coins" style="color:#0a57c6;font-size:18px;"></i></div>
            <div class="rowField">
                <input type="number" id="amount" placeholder="Enter Withdrawal Amount" oninput="calculateRemaining()">
            </div>
        </div>
    </div>

    {{-- ✅ Remaining Balance --}}
    <div id="remainingBalance" class="remaining-box">
        Remaining Balance: ₹ 0
    </div>

    {{-- ✅ Notice Box --}}
    <div class="notice-box">
        ⚠ Minimum Withdrawal: ₹{{$appSettingData['min_withdraw']}} <br>
        ⏰ Withdrawals processed 10:00 AM - 6:00 PM
    </div>

    {{-- ✅ Submit Button --}}
    <button class="submit-btn" onclick="send_withdrawal()">Submit Request</button>

</div>

{{-- ✅ TOAST BOX --}}
<div id="toastBox"></div>



<script>

function calculateRemaining() {
    let wallet = parseFloat("{{ session('admin_data')['wallet'] }}");
    let amount = parseFloat(document.getElementById("amount").value) || 0;
    let remaining = wallet - amount;

    let box = document.getElementById("remainingBalance");
    if(amount > 0){
        box.style.display = "block";
        box.innerHTML = "Remaining Balance: ₹ " + remaining;
    } else {
        box.style.display = "none";
    }
}

function showToast(msg,error=false){
    let toast = document.createElement('div');
    toast.className = 'toastMsg' + (error ? ' toastError' : '');
    toast.innerText = msg;

    document.getElementById("toastBox").appendChild(toast);

    setTimeout(()=> toast.remove(), 3000);
}

function send_withdrawal(){
    let amount = parseFloat(document.getElementById("amount").value);
    let paymentmethod = document.getElementById("paymentmethod").value;
    let minWithdrawal = parseFloat("{{$appSettingData['min_withdraw']}}");
    let phone_number = "{{ session('admin_data')['phone_number'] }}";

    if(!paymentmethod){
        showToast("Please select a UPI method",true);
        return false;
    }
    if(amount < minWithdrawal){
        showToast("Minimum withdrawal is ₹" + minWithdrawal,true);
        return false;
    }

    var xhr = new XMLHttpRequest();
    xhr.open("POST","<?php echo $sendWithdrawRequest; ?>",true);
    xhr.setRequestHeader("Content-Type","application/x-www-form-urlencoded");

    xhr.onreadystatechange=()=>{
        if(xhr.readyState===4 && xhr.status===200){
            try{
                var data = JSON.parse(xhr.responseText);
                showToast(data.msg, data.success != "1");

                if(data.success=="1"){
                    setTimeout(()=>{
                        window.location.href="{{ route('withdrawal_history') }}";
                    },1200);
                }

            }catch(e){
                console.error("JSON Parse Error",e);
            }
        }
    }

    var req =
        "payment_method="+encodeURIComponent(paymentmethod)+
        "&amount="+encodeURIComponent(amount)+
        "&remark="+encodeURIComponent(paymentmethod)+
        "&phone_number="+encodeURIComponent(phone_number);

    xhr.send(req);
}

</script>

@endsection