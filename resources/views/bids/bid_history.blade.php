@extends('layouts.app')

@section('title', 'Bid History')

@section('content')
<style>
.contains { 
    max-width: 100%;   /* pehle 520px tha */
    margin: 0; 
    padding: 10px;     /* thoda andar padding */
}

#listContainer {
    padding-bottom: 80px;  /* footer height jitna gap */
}
.cardi {
    background: #fff;
    border-radius: 12px;
    box-shadow: 0 2px 8px rgba(0,0,0,.12);
    margin-bottom: 15px;
    padding: 12px;
    position: relative;
}
.cardi::before {
    content: "";
    position: absolute;
    left: -8px;
    top: 15px;
    bottom: 15px;
    width: 3px;
    background: #ff7b00;
    border-radius: 2px;
}
.headercardi {
    background: linear-gradient(90deg,#ff7b00,#ff5500);
    color: #fff;
    padding: 6px 14px;
    border-radius: 10px 10px 0 0;
    text-align:center;
}
.headercardi h2 { font-size: 14px; font-weight: 700; margin:0; }

.info-grid {
    display: grid;
    grid-template-columns: 1fr 1fr 1fr;
    gap: 8px;
    margin: 10px 0;
}
.info-label { font-size: 11px; color: #666; }
.info-value { font-size: 13px; font-weight: 600; color: #111; }
.info-value.amount { color:#ff5500; font-weight: 800; }

.badge-open {
  background:#10b981; color:#fff; padding:2px 8px;
  border-radius:6px; font-size:11px; font-weight:600;
}
.badge-close {
  background:#ef4444; color:#fff; padding:2px 8px;
  border-radius:6px; font-size:11px; font-weight:600;
}

.digit-grid {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 6px;
    margin-bottom: 6px;
}
.digit-item { text-align:center; background:#f9f9f9; padding:6px; border-radius:6px; }
.digit-label { font-size:11px; color:#666; margin-bottom:2px; }
.digit-value { font-size:15px; font-weight:800; color:#111; }

.transaction-time {
    text-align:center;
    font-size:11px;
    color:#666;
    margin-top:6px;
}
.empty-msg {
    text-align:center;
    padding:30px;
    color:#999;
    font-size:14px;
}
.points-section {
    display:flex; flex-wrap:wrap; gap:15px; margin-bottom:20px;
}
.points-section input {
    flex:1;
    background: linear-gradient(180deg,#fff,#e6e6e6);
    border-radius:25px;
    box-shadow: inset 2px 2px 4px #0003, inset -2px -2px 4px #fff6, 4px 4px 8px #0002;
    font-size:14px;
    padding:10px 14px;
    outline:none;
}
</style>

<div class="main-page contains">
   <!-- Filter Section -->
   <div class="points-section">
      <input type="date" id="fromDate" value="{{ \Carbon\Carbon::now()->subDays(7)->toDateString() }}">
      <input type="date" id="toDate" value="{{ \Carbon\Carbon::now()->format('Y-m-d') }}">
      <input type="hidden" value="{{session('user_data')['phone_number']}}" id="phone" />
   </div>
   <div class="add_body" style="text-align:center;">
      <button class="continue-button" style="width:80%" onclick="applyHistory()">Submit</button>
   </div>
   <br>

   <!-- History List -->
   <div id="listContainer"></div>
</div>

<script>
function applyHistory() {
  var date1 = document.getElementById("fromDate").value;
  var date2 = document.getElementById("toDate").value;
  var phone_number = document.getElementById("phone").value;

  var xhr = new XMLHttpRequest();
  xhr.open("POST", "{{ $getBidHistory }}", true);
  xhr.setRequestHeader("Content-Type", "application/x-www-form-urlencoded");

  xhr.onreadystatechange = function() {
    if (xhr.readyState === 4 && xhr.status === 200) {
      try {
        var items = JSON.parse(xhr.responseText);
        var listContainer = document.getElementById("listContainer");
        listContainer.innerHTML = "";

        if (items.result && Array.isArray(items.result) && items.result.length > 0) {
          let html = "";
          items.result.forEach(function(item) {
            // Session badge
            let sessionBadge = item.session === "Open" 
               ? `<span class="badge-open">OPEN</span>`
               : `<span class="badge-close">CLOSE</span>`;

            html += `
              <div class="cardi">
                <div class="headercardi">
                   <h2>🎲 ${item.game_name}</h2>
                </div>
                <div class="contentp">
                  <div class="info-grid">
                    <div>
                      <div class="info-label">Game Type</div>
                      <div class="info-value">${item.game_type}</div>
                    </div>
                    <div>
                      <div class="info-label">Session</div>
                      <div class="info-value">${sessionBadge}</div>
                    </div>
                    <div>
                      <div class="info-label">Bid Amount</div>
                      <div class="info-value amount">₹${item.points_action}</div>
                    </div>
                  </div>
                  <div class="digit-grid">
                    ${item.open_digit !== "NA" ? `<div class="digit-item"><div class="digit-label">Open Digit</div><div class="digit-value">${item.open_digit}</div></div>` : ""}
                    ${item.close_digit !== "NA" ? `<div class="digit-item"><div class="digit-label">Close Digit</div><div class="digit-value">${item.close_digit}</div></div>` : ""}
                    ${item.open_pana !== "NA" ? `<div class="digit-item"><div class="digit-label">Open Pana</div><div class="digit-value">${item.open_pana}</div></div>` : ""}
                    ${item.close_pana !== "NA" ? `<div class="digit-item"><div class="digit-label">Close Pana</div><div class="digit-value">${item.close_pana}</div></div>` : ""}
                  </div>
                  <div class="transaction-time">🕒 ${item.date}</div>
                </div>
              </div>
            `;
          });
          listContainer.innerHTML = html;
        } else {
          listContainer.innerHTML = `<div class="empty-msg">📭 No Bid History Found</div>`;
        }
      } catch (e) {
        console.error("Error parsing JSON:", e, xhr.responseText);
      }
    }
  };

  var requestData = "date1=" + encodeURIComponent(date1) + "&date2=" + encodeURIComponent(date2) + "&phone_number=" + encodeURIComponent(phone_number);
  xhr.send(requestData);
}
applyHistory();
</script>
@endsection