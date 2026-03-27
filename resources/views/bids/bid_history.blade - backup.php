@extends('layouts.app')

@section('title', 'Home - My Website')

@section('content')
<style>
    .play-btn {
    border-radius: 6px;
    color: #0c1743;
    font-weight: 600;
    height: 50px;
    width: 100%;
    font-size: 18px;
}
    .center-bx,.right-bx{
  width: 30%;
  display: inline-block;
}

.left-bx{
   width: 35%;
  display: inline-block;
}

.right-bx {
    text-align: right;
}

.center-bx {
    text-align: center;
}

.left-bx p:first-child, .center-bx p:first-child, .right-bx p:first-child {
    font-size: 12px;
    font-weight: 700;
}

.left-bx p:last-child, .center-bx p:last-child, .right-bx p:last-child {
    font-size: 13px;
}
</style>
     <div class="points-section" style="text-align: left; padding-left: 6%;">
      
      <input placeholder="" type="date" id="fromDate" class="date-input" value="2025-01-01">
      <input placeholder="Enter points" type="date"  id="toDate" class="date-input" value="{{\Carbon\Carbon::now()->format('Y-m-d')}}">
      <input type="hidden" value="{{session('user_data')['phone_number']}}" id="phone" />
     
   </div>
   <div class="add_body" style="text-align:center;">
      <a href="javascript:void(0)" class="continue-button play-btn" id="add_bid"  onclick="applyHistory()">Submit</a>
   </div>
   <br><br>
     <div id="listContainer" class="px-2 pt-3"></div>

   <script>
                  function applyHistory() {
                    // Capture the input values
                    var date1 = document.getElementById("fromDate").value;
                    var date2 = document.getElementById("toDate").value;
                    var phone_number = document.getElementById("phone").value;
                    
                    // Make AJAX call to the PHP script
                    var xhr = new XMLHttpRequest();
                    xhr.open("POST", "<?php echo $getBidHistory; ?>", true); // Replace 'your_php_script.php' with your actual PHP script name
                    xhr.setRequestHeader("Content-Type", "application/x-www-form-urlencoded");
                
                    xhr.onreadystatechange = function() {
                      if (xhr.readyState === 4 && xhr.status === 200) {
                        try {
                          // Parse JSON response from the server
                          var items = JSON.parse(xhr.responseText);
                
                          // Check if the result exists and is an array
                          if (items.result && Array.isArray(items.result)) {
                            // Get the container to display the list
                            var listContainer = document.getElementById("listContainer");
                            listContainer.innerHTML = ""; // Clear previous list items
                        //  console.log(items.result.length)
                            // Generate and append new list items
                            items.result.forEach(function(item) {
                              var listItem = `
                                <div class="main-bx d-flex justify-content-between">
                                  <div class="left-bx">
                                    <p class="mb-1">${item.game_name}</p>
                                    <p class="mb-1">${item.date}</p>
                                  </div>
                                
                                  <div class="center-bx">
                                    <p class="mb-1">${item.game_type}</p>
                                    <p class="mb-1">
                                      ${item.game_type === "Single Pana" && item.session === "Open" ? "Open Pana :- " + item.open_pana : ''}
                                      ${item.game_type === "Single Pana" && item.session === "Close" ? "Close Pana :- " + item.close_pana : ''}
                                
                                      ${item.game_type === "Single Digit" && item.session === "Open" ? "Open Digit :- " + item.open_digit : ''}
                                      ${item.game_type === "Single Digit" && item.session === "Close" ? "Close Digit :- " + item.close_digit : ''}
                                
                                      ${item.game_type === "Jodi Digit" && item.session === "Open" ? "Open Digit :- " + item.open_digit : ''}
                                      ${item.game_type === "Jodi Digit" && item.session === "Open" ? "Close Digit :- " + item.close_digit : ''}
                                
                                      ${item.game_type === "Double Pana" && item.session === "Open" ? "Open Pana :- " + item.open_pana : ''}
                                      ${item.game_type === "Double Pana" && item.session === "Close" ? "Close Pana :- " + item.close_pana : ''}
                                
                                      ${item.game_type === "Triple Pana" && item.session === "Open" ? "Open Pana :- " + item.open_pana : ''}
                                      ${item.game_type === "Triple Pana" && item.session === "Close" ? "Close Pana :- " + item.close_pana : ''}
                                
                                      ${item.game_type === "Half Sangam" && item.session === "Open" && item.open_pana !== "NA" ? "Open Pana :- " + item.open_pana + '\n' : ''}
                                      ${item.game_type === "Half Sangam" && item.session === "Open" && item.close_digit !== "NA" ? "Close Digit :- " + item.close_digit : ''}
                                
                                      ${item.game_type === "Half Sangam" && item.session === "Open" && item.close_pana !== "NA" ? "Open Pana :- " + item.close_pana + '\n' : ''}
                                      ${item.game_type === "Half Sangam" && item.session === "Open" && item.open_digit !== "NA" ? "Close Digit :- " + item.open_digit : ''}
                                
                                      ${item.game_type === "Full Sangam" && item.session === "Open" ? "Open Pana :- " + item.open_pana + '\n' : ''}
                                      ${item.game_type === "Full Sangam" && item.session === "Open" ? "Close Pana :- " + item.close_pana : ''}
                                
                                      ${item.game_type === "SP Motor" && item.session === "Open" && item.open_pana !== "NA" ? "Open Pana :- " + item.open_pana : ''}
                                      ${item.game_type === "SP Motor" && item.session === "Open" && item.close_digit !== "NA" ? "Close Digit :- " + item.close_digit : ''}
                                
                                      ${item.game_type === "SP Motor" && item.session === "Open" && item.close_pana !== "NA" ? "Open Pana :- " + item.close_pana : ''}
                                      ${item.game_type === "SP Motor" && item.session === "Open" && item.open_digit !== "NA" ? "Close Digit :- " + item.open_digit : ''}
                                
                                      ${item.game_type === "SP Motor" && item.session === "Close" && item.open_pana !== "NA" ? "Open Pana :- " + item.open_pana : ''}
                                      ${item.game_type === "SP Motor" && item.session === "Close" && item.close_digit !== "NA" ? "Close Digit :- " + item.close_digit : ''}
                                
                                      ${item.game_type === "SP Motor" && item.session === "Close" && item.close_pana !== "NA" ? "Open Pana :- " + item.close_pana : ''}
                                      ${item.game_type === "SP Motor" && item.session === "Close" && item.open_digit !== "NA" ? "Close Digit :- " + item.open_digit : ''}
                                
                                      ${item.game_type === "DP Motor" && item.session === "Open" && item.open_pana !== "NA" ? "Open Pana :- " + item.open_pana : ''}
                                      ${item.game_type === "DP Motor" && item.session === "Open" && item.close_digit !== "NA" ? "Close Digit :- " + item.close_digit : ''}
                                
                                      ${item.game_type === "DP Motor" && item.session === "Open" && item.close_pana !== "NA" ? "Open Pana :- " + item.close_pana : ''}
                                      ${item.game_type === "DP Motor" && item.session === "Open" && item.open_digit !== "NA" ? "Close Digit :- " + item.open_digit : ''}
                                
                                      ${item.game_type === "DP Motor" && item.session === "Close" && item.open_pana !== "NA" ? "Open Pana :- " + item.open_pana : ''}
                                      ${item.game_type === "DP Motor" && item.session === "Close" && item.close_digit !== "NA" ? "Close Digit :- " + item.close_digit : ''}
                                
                                      ${item.game_type === "DP Motor" && item.session === "Close" && item.close_pana !== "NA" ? "Open Pana :- " + item.close_pana : ''}
                                      ${item.game_type === "DP Motor" && item.session === "Close" && item.open_digit !== "NA" ? "Close Digit :- " + item.open_digit : ''}
                                    </p>
                                  </div>
                                
                                  <div class="right-bx">
                                    <p class="mb-1">Session: ${item.session}</p>
                                    <p class="mb-1">${item.points_action} Points</p>
                                  </div>
                                </div>

                              `;
                              listContainer.innerHTML += listItem;
                            });
                          } else {
                            console.error('Unexpected response format:', xhr.responseText);
                          }
                        } catch (e) {
                          console.error('Error parsing JSON:', e, xhr.responseText);
                        }
                      }
                    };
                
                    // Send data to PHP script
                    var requestData = "date1=" + encodeURIComponent(date1) + "&date2=" + encodeURIComponent(date2) + "&phone_number=" + encodeURIComponent(phone_number);
                    xhr.send(requestData);
                  }
                  applyHistory()
                </script>
@endsection