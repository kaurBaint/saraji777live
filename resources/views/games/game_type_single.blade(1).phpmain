@extends('layouts.app')

@section('title', 'Home - My Website')

@section('content')
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<!-- content goes here-->
          @php
               $gameName = $game_name;
                 $openTime = \Carbon\Carbon::createFromFormat('g:i a',$game_details['open_time']);
                  $currentTime = \Carbon\Carbon::now();        
                  $typeVal =   explode('_',$game_type)[1];
                  $phone = session('user_data')['phone_number'];
                  $gametype = str_replace('_',' ',$game_type);
                  $game_name = str_replace('_',' ',$game_name);
                  $setBidUrl = env('API_BASE_URL').'set_bid_new.php';

                  
            @endphp
            <style>
                  .points-section {
    display: flex;
    flex-wrap: wrap;
    gap: 20px;
    margin-bottom:20px;
}
.points-section input{
   background: linear-gradient(180deg, #fff, #e6e6e6);
    border-radius: 25px;
    box-shadow: inset 2px 2px 4px #0003, inset -2px -2px 4px #ffffffb3, 4px 4px 8px #0003;  
}
.points-section .select2-container--default .select2-selection--single {
    height: 40px !important;
    background: linear-gradient(180deg, #fff, #e6e6e6);
    border-radius: 25px;
    box-shadow: inset 2px 2px 4px #0003, inset -2px -2px 4px #ffffffb3, 4px 4px 8px #0003;
    border: 0;
}
.points-section .select2-container--default .select2-selection--single .select2-selection__clear {
    cursor: pointer;
    float: right;
    font-weight: bold;
    height: 40px;
    margin-right: 20px;
    padding-right: 0px;
}
.points-section .select2-container--default .select2-selection--single .select2-selection__rendered {
   color: #444;
    line-height: 40px;
    padding: 0px 11px;
    font-size: 14px;
}
.points-section .select2-container--default .select2-selection--single .select2-selection__arrow {
    height: 26px;
    position: absolute;
    top: 7px;
    right: 2px;
    width: 20px;
}
@media (max-width: 425px) {
   .points-section {
    gap: 15px;
    margin-bottom: 15px;
    display: grid;
}
.points-section input {
margin-bottom: 0px;
width: 100% !important;
}
.points-section .select2-container {
    width: 100% !important;
    max-width: 100% !important;
}
        }
               </style>
            <div class="main-page"> 
 <div class="points-section">
      <input type="text" class="date-input" readonly="" value="{{date('m/d/Y')}}">
      <select class="dropdown" id="Open" >
         @if($currentTime<$openTime)
         <option value="Open">OPEN</option>
         @endif
         @if($game_type!='Jodi_Digit' &&   $game_type!='Full_Sangam')
         <option value="Close">CLOSE</option>
         @endif
      </select>
      
   </div>
   <div class="points-section">
   @if(!empty($digits))
      <select class="dropdown" id="digit" >
         <option value="">Select Digit</option>
         @foreach($digits as $digit)
         <option value="{{$digit['value']}}">{{$digit['label']}}</option>
         @endforeach
      </select>
       @if(empty($panas))
      <input type="hidden" id="pana" value=""/>
      @endif
   @endif
      @if(!empty($panas))
            <select class="dropdown" id="pana" >
            <option value="">Select Pana</option>
            @foreach($panas as $pana)
            <option value="{{$pana['value']}}">{{$pana['label']}}</option>
            @endforeach
         </select>
         @if(empty($digits))
         <input type="hidden" id="digit" value=""/>
         @endif
      @endif
      <!--<input placeholder="{{str_replace('_',' ',$game_type)}}" type="number" id="type" class="date-input" value="">-->
      <input placeholder="Enter points" type="number" id="points" class="date-input" value="">
      <input type="hidden" value="{{$typeVal}}" id="valType"/>
      <input type="hidden" value="{{$game_type}}" id="game_type" />
   </div>
   <div class="add_body">
      <button class="continue-button" id="add_bid">ADD BID</button>
   </div>
   <div class="bids_table_div">
      <div class="table_header_bid">
         <div>Pana</div>
         <div>Points</div>
         <div>Game Type</div>
         <div>Action</div>
      </div>
      <br>
   </div>
   <br>
   <div class="button_container">
      <div class="footerBid"><span class="footerBid_span" id="total_bids">0</span><span>Bids</span></div>
      <div class="footerBid"><span class="footerBid_span" id="total_points">0</span><span>Points</span></div>
      <button class="continue-button" style="width: 40%;" onclick="submit_bid_place()">Submit BID</button>
   </div>
   <div></div>
</div>
   <br><br><br><br>
   <script>
      total_bids =0;
      total_points=0;
      let data_row = [];
      let totalAmount = 0; // Initialize total amount

       

          function addToTable(digit,pana,points,status,valType) {
               game_type = $('#game_type').val();
               let openDigit = "";
               let openPana = "";
               let closeDigit = "";
               let closePana = "";
               session = status.toLowerCase()
               if(game_type=="Jodi_Digit")
               {
                  var val = digit.trim();
                   openDigit = val[0];
                   closeDigit = val[1];
                  
               }
               else if(game_type=="Half_Sangam")
               {
                  status ="Open";
                  if(session=="open")
                     {
                           openDigit = digit;
                           closePana = pana;
                     }
                     else
                     {
                           closeDigit = digit;
                           openPana = pana;
                     }
               }
               else if(game_type=="Full_Sangam")
               {
                   openPana = digit;
                   closePana = pana;
               }
               else
               {
                     if(session=="close" && valType=="Digit")
                     {
                           closeDigit = digit;
                     }
                     else if(session=="close" && valType=="Pana")
                     {
                           closePana = pana;
                     }
                     else if(session=="open" && valType=="Pana")
                     {
                           openPana = pana;
                     }
                     else if(session=="open" && valType=="Digit")
                     {
                        openDigit = digit;
                     }
                  
               }
               
               const dataIndex = data_row.length;
               data_row.push({
                     points_action: points,
                     phone_number: '{{$phone}}',
                     game_name: '{{$game_name}}',
                     game_type: '{{$gametype}}',
                     session: status,
                     open_pana: openPana,
                     open_digit: openDigit,
                     close_pana: closePana,
                     close_digit: closeDigit
               });
               if(digit!="" && pana!="")
               {
                  type = digit+'-'+pana;
               }
               else
               {
                  type = digit==""?pana:digit;
               }
                  appendBid(type,points,status,dataIndex);                  
                  $('#digit').val(null).trigger('change'); 
                  $('#pana').val(null).trigger('change'); 
                  $('#points').val('');
          }
      $(document).ready(function(){
         $(document).on('click','#add_bid',function(){           
            digit = $('#digit').val();
            pana = $('#pana').val();
            points = $('#points').val();
            status = $('#Open').val();
            valType = $('#valType').val();
            if((digit=="" || pana=="") && (points=="" || isNaN(points)))
            {
               msg="Invalid values Please enter number only.";
               
            }
            else
            {
               if(points<10)
               {
                  msg ="Please enter greater then or equals 10 points";
               }
               else
               {
                  addToTable(digit,pana,points,status,valType);
                  msg="Bid Added";
               }
            }
            showToast(msg);
         });

         $(document).on('click','.remove',function(){
            
               parent = $(this).closest('.table_content_bid');
               bid = parseInt(parent.find('.bid').text());
               point = parseInt(parent.find('.point').text());  
               
               //reindex 

                 // Get the index from the data attribute
                  const dataIndex = parent.data("index");

                  // Remove the item from the data_row array
                  data_row.splice(dataIndex, 1);

                 

               total_bids = total_bids-1;
               total_points = total_points-point;
               updateTotal(total_bids,total_points);
               parent.remove();
                // Re-index data rows to keep them in sync
                  $(".bids_table_div .table_content_bid").each(function(index) {

                        $(this).attr("data-index", index);
                  });

                  console.log(data_row);
               showToast("Bid removed");

         });
      });

      function appendBid(type,points,status,dataIndex)
      { 
         total_bids = total_bids+1;
         total_points = total_points+parseInt(points);
         html = '<div class="table_content_bid" data-index="'+dataIndex+'"><div class="bid">'+type+'</div><div  class="point">'+points+'</div><div style="color: rgb(63, 221, 63);">'+status+'</div><div style="cursor: pointer;"><div class="remove" style="display: inline-flex; justify-content: center; align-items: center; border: 2px solid red; border-radius: 50%; padding: 6px; box-shadow: rgb(189, 189, 189) 5px 5px 5px; background-color: red;"><svg width="20" height="20" viewBox="0 0 24 24" fill="none"   xmlns="http://www.w3.org/2000/svg" aria-hidden="true">  <path d="M6 6L18 18M18 6L6 18"     stroke="#FFFFFF"  troke-width="2.5" stroke-linecap="round"/> </svg></div></div></div>';
            updateTotal(total_bids,total_points)
            $('.bids_table_div').append(html);
           
      }

      function updateTotal(total_bids,total_points)
      {
          $('#total_bids').html(total_bids);
            $('#total_points').html(total_points);
      }

       function submit_bid_place(){
                    //  alert("Sass")
                     $.ajax({
                        url: '{{$setBidUrl}}',
                        type: "POST",
                        dataType: "json", // Expect a JSON response from the server
                        data:JSON.stringify(data_row),
                        success: function(data) { 
                          
                             if(data.success == "1") {
                                 //location.href="{{route('bid_history')}}";
                                 data_row = [];
                                  $('.bids_table_div').html('');
                                  $('#total_bids').html(0);
                                 $('#total_points').html(0);
                                  Swal.fire({
                                    title:data.msg,
                                    text: "",
                                    icon: "success",
                                     showCancelButton: true,
                                       confirmButtonText: 'Play Again',
                                       cancelButtonText: 'Go To Home'
                                    // cencelButtonText: "No, Back on Home",
                                    // confirmButtonText: "Yes, I've paid"
                                 }).then((result) => {
                                    if (result.isConfirmed) {
                                       window.location.href = "{{route('game_type',$gameName)}}";
                                       
                                    } else if (result.dismiss === Swal.DismissReason.cancel) {
                                       window.location.href = "{{route('home')}}";
                                    }
                                 });
                              }
                             else
                             {
                                  showToast("Please place bid first");
                             }
                            
                        },
                        error: function(data) {
                            // Handle error during the AJAX request
                            $("#loader").hide();
                            $("#btnsubmit").show();
                            Swal.fire({
                                title: "Login Failed",
                                html: "Email and password wrong",
                                confirmButtonText: "<u>Ok</u>",
                                icon: 'error'
                            });
                        }
                    });
                 }

   </script>
  

   <script>
      $(document).ready(function() {
         $('.dropdown').select2({
            allowClear: true
         });
      });
   </script>
@endsection