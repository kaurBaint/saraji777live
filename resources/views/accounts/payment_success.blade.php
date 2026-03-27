<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Payment Success</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f5f5f5;
            margin: 0;
            padding: 0;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
        }
        .success-container {
            background-color: #fff;
            padding: 20px 40px;
            border-radius: 8px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
            text-align: center;
        }
        .success-container h1 {
            color: #4CAF50;
            font-size: 2em;
            margin: 0 0 10px;
        }
        .success-container p {
            font-size: 1.2em;
            margin: 10px 0;
            color: #555;
        }
        .success-container .details {
            margin: 20px 0;
            padding: 10px;
            background-color: #f9f9f9;
            border: 1px solid #ddd;
            border-radius: 4px;
            text-align: left;
        }
        .success-container .details p {
            margin: 5px 0;
        }
        .success-container button {
            background-color: #4CAF50;
            color: #fff;
            border: none;
            padding: 10px 20px;
            border-radius: 5px;
            cursor: pointer;
            font-size: 1em;
        }
        .success-container button:hover {
            background-color: #45a049;
        }
    </style>
</head>
<body>

<div class="success-container">
    <img src="https://cdn.uxhack.co/static/Hacks/images/success-tick.gif" jsaction="" class="sFlh5c pT0Scc iPVvYb" style="max-width: 227px; height: 227px; margin: 82px 0px; width: 227px;" alt="Amazon Pay - Case Studies, UX Ratings | UXHack" jsname="kn3ccd">
    <h1>Payment Successful!</h1>
    <p>Thank you for your payment.</p>
    <div class="details">
        <!--<p><strong>Payment ID:</strong> <span id="payment-id">1234567890</span></p>-->
        <!--<p><strong>Amount:</strong> ₹<span id="amount">1000.00</span></p>-->
    </div>
    <a href="{{route('home')}}"><button  >Go to Homepage</button></a>
</div>

</body>
</html>
