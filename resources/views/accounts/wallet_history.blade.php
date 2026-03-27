@extends('layouts.app')

@section('title','Funds')

@section('content')

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
<style>
.fund-wrapper{
   margin:16px 10px 110px;
}

/* card layout */
.fund-card{
   display:flex;
   align-items:center;
   gap:14px;
   background:#fff;
   border-radius:14px;
   padding:14px;
   margin-bottom:14px;
   box-shadow:0 4px 12px rgba(0,0,0,0.10);
   border-left:5px solid #0a57c6;
   transition:.2s;
}

.fund-card:hover{
   transform:translateY(-3px);
   box-shadow:0 6px 16px rgba(0,0,0,0.15);
}

/* circle icon bubble */
.fund-icon{
   width:52px;
   height:52px;
   border-radius:50%;
   display:flex;
   align-items:center;
   justify-content:center;
   background:#f2f6ff;
   box-shadow:inset 0 0 6px rgba(0,0,0,0.05);
}

/* text block */
.fund-text h3{
   font-size:16px;
   font-weight:700;
   margin:0;
   color:#222;
}

.fund-text p{
   font-size:12px;
   margin:3px 0 0;
   color:#666;
}
</style>


<div class="fund-wrapper">

   <!-- Add Fund -->
   <a href="{{route('add_funds')}}">
   <div class="fund-card">
      <div class="fund-icon">
         <i class="fa-solid fa-indian-rupee-sign" style="font-size:20px;color:#0a57c6;"></i>
      </div>
      <div class="fund-text">
         <h3>Add Fund</h3>
         <p>You can add fund to your wallet</p>
      </div>
   </div>
   </a>

   <!-- Add Fund History -->
   <a href="{{route('all_bids')}}">
   <div class="fund-card">
      <div class="fund-icon">
         <i class="fa-regular fa-clock" style="font-size:20px;color:#0a57c6;"></i>
      </div>
      <div class="fund-text">
         <h3>Add History</h3>
         <p>You can check your add fund history</p>
      </div>
   </div>
   </a>

   <!-- Withdraw Funds -->
   <a href="{{route('withdraw_funds')}}">
   <div class="fund-card">
      <div class="fund-icon">
         <i class="fa-solid fa-money-bill-transfer" style="font-size:20px;color:#0a57c6;"></i>
      </div>
      <div class="fund-text">
         <h3>Withdraw Funds</h3>
         <p>You can add withdraw winnings</p>
      </div>
   </div>
   </a>

   <!-- Withdraw History -->
   <a href="{{route('withdrawal_history')}}">
   <div class="fund-card">
      <div class="fund-icon">
         <i class="fa-regular fa-clock" style="font-size:20px;color:#0a57c6;"></i>
      </div>
      <div class="fund-text">
         <h3>Withdraw History</h3>
         <p>You can check your withdraw history</p>
      </div>
   </div>
   </a>

   <!-- Add Bank -->
   <a href="{{route('add_bank')}}">
   <div class="fund-card">
      <div class="fund-icon">
         <i class="fa-solid fa-building-columns" style="font-size:20px;color:#0a57c6;"></i>
      </div>
      <div class="fund-text">
         <h3>Add Bank Details</h3>
         <p>Add your bank details for withdraw</p>
      </div>
   </div>
   </a>

</div>

@endsection