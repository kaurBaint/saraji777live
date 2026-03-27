@extends('layouts.app')

@section('title', 'Add Fund - My Website')

@section('content')
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<style>
    .wallet-card {
        display: flex;
        align-items: center;
        gap: 12px;
        background: linear-gradient(135deg, #f9fafb, #f3f4f6);
        padding: 16px;
        border-radius: 12px;
        box-shadow: 0 3px 8px rgba(0, 0, 0, 0.1);
        margin: 16px;
    }
    .wallet-card h3 {
        font-size: 22px;
        font-weight: 700;
        color: #f34b4e;
        margin: 0;
    }
    .wallet-card p {
        margin: 0;
        color: gray;
        font-size: 13px;
    }

    .input-group {
        display: flex;
        align-items: center;
        background: #fff;
        border-radius: 25px;
        box-shadow: inset 2px 2px 4px #0001, inset -2px -2px 4px #ffffffc9, 3px 3px 6px #0002;
        padding: 10px 16px;
        margin: 16px;
    }
    .input-group svg {
        margin-right: 10px;
        color: gray;
    }
    .input_lable_deep {
        border: none;
        outline: none;
        flex: 1;
        font-size: 15px;
        background: transparent;
    }

    /* Suggestions row */
    .suggestion-buttons {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 10px;
        margin: 10px 16px;
    }
    .suggestion-btn {
        background: blue;
        color: white;
        border: none;
        padding: 10px 0;
        border-radius: 25px;
        cursor: pointer;
        font-size: 14px;
        font-weight: 600;
        text-align: center;
        transition: 0.3s;
    }
    .suggestion-btn:hover,
    .suggestion-btn.active {
        background: #8a0a0a;
        transform: translateY(-2px);
        box-shadow: 0 4px 10px rgba(112, 8, 8, 0.3);
    }

    .continue-button {
        background: #blue;
        color: white;
        border: none;
        padding: 12px;
        border-radius: 25px;
        width: 80%;
        font-size: 16px;
        font-weight: 600;
        cursor: pointer;
        margin: 20px auto;
        display: block;
        transition: 0.3s;
    }
    .continue-button:hover {
        background: #8a0a0a;
        box-shadow: 0 4px 10px rgba(112, 8, 8, 0.3);
    }

    /* WhatsApp Support */
    .support-btn {
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 6px;
        margin: 10px auto 30px auto;
        padding: 8px 14px;
        border-radius: 20px;
        background: #25D366;
        color: white;
        font-size: 13px;
        font-weight: 600;
        text-decoration: none;
        width: fit-content;
        transition: 0.3s;
    }
    .support-btn:hover {
        background: #1ebc57;
        box-shadow: 0 4px 10px rgba(37, 211, 102, 0.3);
    }
</style>

<div class="main-page">

    <!-- Wallet Card -->
    <div class="wallet-card">
        <svg xmlns="http://www.w3.org/2000/svg" width="35" height="35" viewBox="0 0 512 512">
            <path fill="#f34b4e" d="M64 64h384c17.7 0 32 14.3 32 32v320c0 17.7-14.3 32-32 32H64c-17.7 0-32-14.3-32-32V96c0-17.7 14.3-32 32-32z"/>
        </svg>
        <div>
            <h3>₹ {{session('admin_data')['wallet']}}</h3>
            <p>Total Wallet Balance</p>
        </div>
    </div>

    <h4 style="text-align: left; padding: 14px;">💰 Add Fund</h4>

    <!-- Amount Input -->
    <div class="input-group">
        <svg xmlns="http://www.w3.org/2000/svg" width="20" viewBox="0 0 576 512">
            <path fill="gray" d="M64 64c-35.3 0-64 28.7-64 64v256c0 35.3 28.7 64 64 64h448c35.3 0 64-28.7 64-64V128c0-35.3-28.7-64-64-64H64z"/>
        </svg>
        <input class="input_lable_deep" type="number" id="amount-box" placeholder="Enter Points" />
        <input type="hidden" id="phone" value="{{session('user')}}" />
    </div>

    <!-- Suggestion Buttons -->
    <div class="suggestion-buttons">
        <button type="button" class="suggestion-btn" onclick="setAmount(500)">₹500</button>
        <button type="button" class="suggestion-btn" onclick="setAmount(1000)">₹1000</button>
        <button type="button" class="suggestion-btn" onclick="setAmount(2000)">₹2000</button>
        <button type="button" class="suggestion-btn" onclick="setAmount(5000)">₹5000</button>
    </div>

    <!-- Pay Button -->
    <button class="continue-button" onclick="openUPIPayment()">Proceed to Pay</button>

    <!-- WhatsApp Support -->
    <a class="support-btn" href="https://wa.me/{{session('admin_data')['admin_wp']}}?text=Hello%20Admin,%20I%20need%20help%20with%20wallet%20recharge." target="_blank">
        <svg xmlns="http://www.w3.org/2000/svg" width="16" viewBox="0 0 32 32" fill="white">
            <path d="M16 .395C7.207.395.078 7.525.078 16.316c0 2.873.756 5.692 2.191 8.191L.004 32l7.68-2.219a15.865 15.865 0 0 0 8.316 2.285c8.789 0 15.918-7.129 15.918-15.918C31.918 7.525 24.789.395 16 .395zm0 28.918c-2.789 0-5.504-.746-7.867-2.156l-.563-.332-4.555 1.32 1.344-4.437-.363-.563a13.23 13.23 0 0 1-2.082-7.434c0-7.313 5.941-13.254 13.254-13.254 7.309 0 13.254 5.941 13.254 13.254 0 7.313-5.941 13.254-13.254 13.254z"/>
        </svg>
        WhatsApp Support
    </a>
</div>

<script> 
function setAmount(amount) {
    document.getElementById('amount-box').value = amount;
    document.querySelectorAll('.suggestion-btn').forEach(btn => btn.classList.remove('active'));
    event.target.classList.add('active');
}

function openUPIPayment() { 
    var amount = document.getElementById('amount-box').value;
    var minDeposit = parseFloat("{{$appSettingData['min_deposite']}}");

    if (amount >= minDeposit) {
        var upiUrl = "upi://pay?pa={{$appSettingData['upi_phone']}}&pn=RecipientName&am=" + amount + "&cu=INR&tn=Wallet%20Recharge";
        window.location.href = upiUrl;

        setTimeout(function() {
            Swal.fire({
                title: "Payment Confirmation",
                text: "Did you complete the payment?",
                icon: "info",
                showCancelButton: true,
                confirmButtonText: "Yes, I've Paid",
                cancelButtonText: "No, Back to Home"
            }).then((result) => {
                if (result.isConfirmed) {
                    handleSuccess();
                } else {
                    handleFailure();
                }
            });
        }, 5000); 
    } else {
        Swal.fire("Invalid Amount", "Minimum deposit is ₹" + minDeposit, "error");
    }
}

function handleSuccess() {  
    Swal.fire("Processing", "Please wait while we confirm your payment...", "info");

    var phone = document.getElementById('phone').value;
    var amount = document.getElementById('amount-box').value;
    var body = new FormData();
    body.append("phone_number", phone);
    body.append("amount", amount);
    body.append("trans_detail", "Add amount in wallet");
    body.append("image", "");

    fetch("{{$addAmount}}", {
        method: 'POST',
        body: body
    })
    .then(response => response.json())
    .then(data => {
        window.location.href="{{route('payment_success')}}";
    })
    .catch(error => {
        Swal.fire("Error", "Something went wrong!", "error");
    });
}

function handleFailure() {
    Swal.fire("Payment Failed", "Please try again later.", "error");
}
</script>
@endsection