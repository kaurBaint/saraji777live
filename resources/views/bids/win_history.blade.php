@extends('layouts.app')

@section('title', 'Winning History - My Website')

@section('content')
<style>
.main-page {
    padding: 12px;
}
.points-section {
    display: flex;
    gap: 10px;
    margin-bottom: 14px;
}
.points-section input {
    flex: 1;
    background: #fff;
    border: 1px solid #ddd;
    border-radius: 6px;
    padding: 8px 12px;
    font-size: 14px;
}
.cardi {
    width: 100%;
    border-radius: 10px;
    background: #fff;
    box-shadow: 0 3px 8px rgba(0,0,0,0.1);
    margin-bottom: 12px;
    overflow: hidden;
}
.headercardi {
    background: linear-gradient(90deg,#059669,#047857);
    color: white;
    text-align: center;
    padding: 6px 12px;
}
.headercardi h2 {
    font-size: 14px;
    font-weight: 600;
}
.contentp {
    padding: 8px 10px;
}
.info-grid {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 6px;
}
.info-item {
    text-align: center;
    background: #f9fafb;
    border-radius: 6px;
    padding: 6px;
}
.info-label {
    color: #6b7280;
    font-size: 10px;
}
.info-value {
    color: #111827;
    font-size: 13px;
    font-weight: 600;
}
.transaction-time {
    text-align: center;
    color: #6b7280;
    font-size: 11px;
    margin-top: 6px;
}
</style>

<div class="main-page">
    <!-- Date Filter -->
    <div class="points-section">
        <input type="date" id="fromDate" value="{{ \Carbon\Carbon::now()->subDays(7)->toDateString() }}">
        <input type="date" id="toDate" value="{{ \Carbon\Carbon::now()->format('Y-m-d') }}">
        <input type="hidden" value="{{session('user_data')['phone_number']}}" id="phone" />
    </div>
    <div style="text-align:center; margin-bottom:14px;">
        <a href="javascript:void(0)" class="continue-button play-btn" onclick="applyHistory()" style="width:70%;">Submit</a>
    </div>

    <!-- History List -->
    <div id="listContainer"></div>
</div>

<script>
function applyHistory() {
    var date1 = document.getElementById("fromDate").value;
    var date2 = document.getElementById("toDate").value;
    var phone_number = document.getElementById("phone").value;

    var xhr = new XMLHttpRequest();
    xhr.open("POST", "<?php echo $getWinningHistory; ?>", true);
    xhr.setRequestHeader("Content-Type", "application/x-www-form-urlencoded");

    xhr.onreadystatechange = function() {
      if (xhr.readyState === 4 && xhr.status === 200) {
        try {
          var items = JSON.parse(xhr.responseText);
          if (items.result && Array.isArray(items.result)) {
              var listContainer = document.getElementById("listContainer");
              listContainer.innerHTML = "";

              items.result.forEach(function(item) {
                  var listItem = `
                    <div class="cardi">
                        <div class="headercardi"><h2>🏆 ${item.game_name}</h2></div>
                        <div class="contentp">
                            <div class="info-grid">
                                <div class="info-item">
                                    <div class="info-label">🎲 Type</div>
                                    <div class="info-value">${item.game_type}</div>
                                </div>
                                <div class="info-item">
                                    <div class="info-label">⏱ Session</div>
                                    <div class="info-value">${item.session}</div>
                                </div>
                                <div class="info-item">
                                    <div class="info-label">💰 Bid</div>
                                    <div class="info-value">${item.points_action}</div>
                                </div>
                                <div class="info-item">
                                    <div class="info-label">🏅 Win</div>
                                    <div class="info-value">${item.winning_points}</div>
                                </div>
                                ${item.open_digit !== "N/A" ? `<div class="info-item"><div class="info-label">🔢 Open Digit</div><div class="info-value">${item.open_digit}</div></div>` : ""}
                                ${item.close_digit !== "N/A" ? `<div class="info-item"><div class="info-label">🔢 Close Digit</div><div class="info-value">${item.close_digit}</div></div>` : ""}
                                ${item.open_pana !== "N/A" ? `<div class="info-item"><div class="info-label">🎯 Open Pana</div><div class="info-value">${item.open_pana}</div></div>` : ""}
                                ${item.close_pana !== "N/A" ? `<div class="info-item"><div class="info-label">🎯 Close Pana</div><div class="info-value">${item.close_pana}</div></div>` : ""}
                            </div>
                            <div class="transaction-time">📅 ${item.date}</div>
                        </div>
                    </div>`;
                  listContainer.innerHTML += listItem;
              });
          }
        } catch (e) {
          console.error('Error parsing JSON:', e, xhr.responseText);
        }
      }
    };

    var requestData = "date1=" + encodeURIComponent(date1) + "&date2=" + encodeURIComponent(date2) + "&phone_number=" + encodeURIComponent(phone_number);
    xhr.send(requestData);
}
applyHistory();
</script>
@endsection