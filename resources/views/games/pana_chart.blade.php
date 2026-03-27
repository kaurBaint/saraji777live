@extends('layouts.app')

@section('title', 'Home - My Website')

@section('content')
<!-- content goes here-->
 <style>
    
    .bonus-box .left p:last-child {
        font-size: 14px;
    }

    
    
    #listContainer .group {
        display: flex;
        width:50%;
        justify-content: center;
        margin-bottom:20px;
    }
    
    .item {
        max-width: 100%;
        display: flex; 
        justify-content: space-between;
        align-items: center;
    }
     .item1 {
        width: 100%;
        border: 1px solid #f00;
    }
    .item p {
        margin: 0;
        padding: 0;
        width: 30%;
        text-align: center;
    }
    .item p:first-child {
        border-right: 2px solid #f00;
    }
    .item p:last-child {
        border-left: 2px solid #f00;
    }
    .day-and-date {
        font-size: 14px;
        text-align: center;
        padding-top: 10px;
        padding-bottom: 10px;
        border-bottom: 1px solid #f00;
    }
    div#listContainer {
        display: flex;
        flex-direction: row;
    }
    @media (min-width: 250px) {
        #listContainer {
            flex-direction: row;
            flex-wrap: wrap;
            justify-content: center; /* Center items */
        }
    }
    @media screen and (min-width:768.98px) and (max-width:1200px){
        div#listContainer {
            display: flex;
            flex-direction: column;
        }
        #listContainer .group {
            display: flex;
            width: 100%;
            margin-bottom: 30px;
        }
        .day-and-date {
            font-size: 16px;
        }
        .item p {
            font-size: 18px;
        }
    }
    @media screen and (max-width:768px){
        div#listContainer {
            display: flex;
            flex-direction: column;
        }
        #listContainer .group {
            display: flex;
            width: 100%;
            margin-bottom: 20px;
        }
        .day-and-date {
            font-size: 10px;
        }
        .item p {
            font-size: 12px;
        }
    }
    </style>
<div class="main-page"> 
<h4 style="text-align: left;">{{$game}}</h4>
    <br />
<div id="listContainer"></div>
</div>

        <script>
            function applyHistory() {
                function getDayOfWeek(dateString) {
                  const date = new Date(dateString); // Create a Date object
                  const options = { weekday: 'short' }; // Options to get abbreviated day (Sun, Mon, Tue, etc.)
                  return date.toLocaleDateString('en-US', options); // Format the date to show the weekday
                }
                
                function formatDate(dateString) {
                  const date = new Date(dateString); // Create a Date object
                  const day = date.toLocaleDateString('en-GB', { day: '2-digit' }); // Get day with leading zero
                  const month = date.toLocaleDateString('en-GB', { month: 'short' }); // Get abbreviated month (Jan, Feb, etc.)
                  const year = date.getFullYear(); // Get full year
                  return `${day} ${month} ${year}`; // Format as '07 Feb 2024'
                }

                var games_name = '<?php echo $game ?>';
                var url = '<?php echo $getGameChart ?>';
                console.log(url)
                // Make AJAX call to the PHP script
                var xhr = new XMLHttpRequest();
                xhr.open("POST", "<?php echo $getGameChart; ?>", true);
                xhr.setRequestHeader("Content-Type", "application/x-www-form-urlencoded");

                xhr.onreadystatechange = function() {
                    if (xhr.readyState === 4) {
                        if (xhr.status === 200) {
                            try {
                                // Parse JSON response from the server
                                var response = JSON.parse(xhr.responseText);
                                console.log('Server response:', response); // Debugging: Check the server response
                
                                // Check if the result exists and is an array
                                if (response.result && Array.isArray(response.result)) {
                                    // Get the container to display the list
                                    var listContainer = document.getElementById("listContainer");
                                    listContainer.innerHTML = ""; // Clear previous list items
                
                                    let wrapperDiv = ''; // String to hold the current group of 7 items
                                    let itemCount = 0; // Counter to track items in the current group
                
                                    // Generate and append new list items
                                    response.result.forEach(function(item, index) {
                                        // Ensure data is properly split
                                        const open_number = item.open_number ? item.open_number.split("") : [];
                                        const open_digit = item.open_number ? item.open_number.split("-") : [];
                                        const close_number = item.close_number ? item.close_number.split("") : [];
                                        const close_digit = item.close_number ? item.close_number.split("-") : [];
                                        const dateString = item.result_date;
                                        const dayOfWeek = getDayOfWeek(dateString);
                                        const formattedDate = formatDate(dateString);
                                        
                                        const highlightNumbers = [
                                        "11","22","33","44","55","66","77","88","99","00",
                                        "16","61","27","72","38","83","49","94","50","05"
                                        ];

                                        // 🎯 Check for match
                                        const currentNumber = `${open_digit[1]}${close_digit[1]}`;
                                        const isHighlighted = highlightNumbers.includes(currentNumber);

                                        // 🎯 Apply red style if match
                                        const numberHtml = `<b style="color:${isHighlighted ? 'red' : 'black'}">${currentNumber}</b>`;
                                        
                                        var listItem = `
                                            <div class="item1">
                                                <div class="day-and-date">${dayOfWeek} <br/>(${formattedDate})</div>
                                                <div class="item">
                                                    <p>${open_number[0]}<br>${open_number[1]}<br>${open_number[2]}</p>
                                                    <p><b>${numberHtml}</b></p>
                                                    <p>${close_number[0] || '-'}<br>${close_number[1] || '-'}<br>${close_number[2] || '-'}</p>
                                                </div>
                                            </div>
                                        `;
                
                                        wrapperDiv += listItem;
                                        itemCount++;
                
                                        // If 7 items are added or it's the last item, wrap them in a div and reset the wrapper
                                        if (itemCount === 7 || index === response.result.length - 1) {
                                            listContainer.innerHTML += `<div class="group">${wrapperDiv}</div>`;
                                            wrapperDiv = ''; // Reset for the next group
                                            itemCount = 0;   // Reset item counter
                                        }
                                    });
                                } else {
                                    console.error('Unexpected response format:', xhr.responseText);
                                }
                            } catch (e) {
                                console.error('Error parsing JSON:', e, xhr.responseText);
                            }
                        } else {
                            console.error('Request failed with status:', xhr.status); // Debugging: Check for request failure
                        }
                    }
                };


                // Send data to PHP script
                var requestData = "games_name=" + encodeURIComponent(games_name);
                xhr.send(requestData);
            }

            // Execute function on load
            applyHistory();
        </script>  
@endsection