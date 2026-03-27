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
                    xhr.open("POST", "<?php echo $getWinningHistory; ?>", true); // Replace 'your_php_script.php' with your actual PHP script name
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
                                              <div class="main-bx d-flex align-items-start">
                                            
                                              <div class="left-bx">
                                                <p class="mb-2">+${item.winning_points}</p>
                                              </div>
                                             
                                              <div class="center-bx">
                                                <p class="mb-2"></p>
                                                 
                                                <p class="mb-0">${item.session}</p>
                                              </div>
                                             
                                              <div class="right-bx">
                                                <p class="mb-2">₹ ${item.points_action}</p>
                                                <p class="mb-0">${item.game_name}</p>
                                                <p class="mb-0">
                                                  ${item.game_type}:
                                                  ${item.close_digit !== 'N/A' ? item.close_digit : ''}
                                                  ${item.close_pana !== 'N/A' ? item.close_pana : ''}
                                                  ${item.open_digit !== 'N/A' ? item.open_digit : ''}
                                                  ${item.open_pana !== 'N/A' ? item.open_pana : ''}
                                                </p>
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