@extends('layouts.app')

@section('title','Bank Details')

@section('content')

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

<style>
.pageTitle{
   padding: 12px;
   font-size:18px;
   font-weight:700;
}

.sectionHeader{
   font-size:15px;
   padding-left:12px;
   color:#0a57c6;
   font-weight:700;
   margin-top:12px;
}

.wrapper{
   margin:14px 10px 140px;
}

/* card */
.rowCard{
   background:#fff;
   border-radius:16px;
   padding:14px;
   box-shadow:0 4px 12px rgba(0,0,0,0.12);
   border-left:6px solid #0a57c6;
   margin-bottom:14px;
}

.row{
   display:flex;
   align-items:center;
   gap:12px;
}

.bubble{
   width:46px;
   height:46px;
   border-radius:50%;
   background:#eef4ff;
   display:flex;
   align-items:center;
   justify-content:center;
}

.rowField{
   flex:1;
}

.rowField input{
   width:100%;
   border:0;
   outline:none;
   border-bottom:1.5px solid #ddd;
   font-size:14px;
   padding:6px;
}

.saveBtn{
   margin-top:10px;
   width:100%;
   padding:10px;
   border:0;
   background:linear-gradient(180deg,#0a57c6,#063d8c);
   color:#fff;
   border-radius:12px;
   font-weight:700;
   font-size:14px;
}

/* BANK edit */
.rowField input:disabled{
   background:#f7f7f7;
   border-bottom:1.5px dashed #ddd;
}

.editBtn{
   margin-top:8px;
   border:0;
   padding:9px;
   background:#444;
   color:#fff;
   width:100%;
   border-radius:12px;
   font-weight:700;
   font-size:13px;
}
</style>


<h4 class="pageTitle">Bank / UPI Details</h4>

<div class="wrapper">

   <!-- ✅ GOOGLE PAY -->
   <p class="sectionHeader">UPI Details</p>

   <div class="rowCard">
      <div class="row">
         <div class="bubble"><i class="fa-brands fa-google-pay" style="font-size:18px;color:#0a57c6;"></i></div>
         <div class="rowField"><input type="number" id="gpay" placeholder="Google Pay Number"></div>
      </div>
      <button class="saveBtn" onclick="saveUPI('gpay')">Save GooglePay</button>
   </div>

   <!-- ✅ PHONE PE -->
   <div class="rowCard">
      <div class="row">
         <div class="bubble"><i class="fa-solid fa-credit-card" style="font-size:18px;color:#0a57c6;"></i></div>
         <div class="rowField"><input type="number" id="phonepe" placeholder="PhonePe Number"></div>
      </div>
      <button class="saveBtn" onclick="saveUPI('phonepe')">Save PhonePe</button>
   </div>

   <!-- ✅ PAYTM -->
   <div class="rowCard">
      <div class="row">
         <div class="bubble"><i class="fa-brands fa-cc-paypal" style="font-size:18px;color:#0a57c6;"></i></div>
         <div class="rowField"><input type="number" id="paytm" placeholder="PayTM Number"></div>
      </div>
      <button class="saveBtn" onclick="saveUPI('paytm')">Save PayTM</button>
   </div>


   <!-- ✅ BANK DETAILS -->
   <p class="sectionHeader">Bank Details (Saved Locally)</p>

   <div class="rowCard">
      <div class="row">
         <div class="bubble"><i class="fa-regular fa-user" style="font-size:17px;color:#0a57c6;"></i></div>
         <div class="rowField"><input disabled type="text" id="acc_holder" placeholder="Account Holder Name"></div>
      </div>

      <div class="row">
         <div class="bubble"><i class="fa-solid fa-building-columns" style="font-size:17px;color:#0a57c6;"></i></div>
         <div class="rowField"><input disabled type="text" id="bank_name" placeholder="Bank Name"></div>
      </div>

      <div class="row">
         <div class="bubble"><i class="fa-solid fa-hashtag" style="font-size:18px;color:#0a57c6;"></i></div>
         <div class="rowField"><input disabled type="number" id="acc_number" placeholder="Account Number"></div>
      </div>

      <div class="row">
         <div class="bubble"><i class="fa-solid fa-code" style="font-size:17px;color:#0a57c6;"></i></div>
         <div class="rowField"><input disabled type="text" id="ifsc" placeholder="IFSC Code"></div>
      </div>

      <button class="editBtn" onclick="editBank()">EDIT</button>
      <button class="saveBtn" onclick="saveBank()">SAVE</button>
   </div>

</div>


<script>
// ✅ Load saved bank fields
window.onload = ()=>{
   ["acc_holder","bank_name","acc_number","ifsc"].forEach(key=>{
      if(localStorage.getItem(key)){
         document.getElementById(key).value = localStorage.getItem(key);
      }
   });
};


// ✅ SERVER SAVE - UPI (NO local storage)
function saveUPI(field){

   var val = document.getElementById(field).value;

   var xhr = new XMLHttpRequest();
   xhr.open("POST","{{$updateUpi}}",true);
   xhr.setRequestHeader("Content-Type","application/x-www-form-urlencoded");

   xhr.onreadystatechange=()=>{
      if(xhr.readyState==4 && xhr.status==200){
         showToast("UPI Updated ✅");
      }
   }

   xhr.send(field + "=" + encodeURIComponent(val));
}


// ✅ Enable BANK edit
function editBank(){
   ["acc_holder","bank_name","acc_number","ifsc"].forEach(id=>{
      document.getElementById(id).disabled=false;
   });
}


// ✅ Local save BANK
function saveBank(){
   ["acc_holder","bank_name","acc_number","ifsc"].forEach(id=>{
      let v=document.getElementById(id).value;
      localStorage.setItem(id,v);
      document.getElementById(id).disabled=true;
   });
   showToast("Bank Saved Locally ✅");
}
</script>

@endsection