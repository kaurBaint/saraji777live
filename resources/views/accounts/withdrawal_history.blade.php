@extends('layouts.app')

@section('title', 'Withdraw History - My Website')

@section('content')
<style>
.main-page {
    padding: 14px;
}
.bids_table_div {
    display: grid;
    gap: 14px;
}
.table_header_bid {
    display: grid;
    grid-template-columns: 1.2fr 1.2fr 1fr 1.6fr; /* proportion adjust */
    font-weight: 600;
    background: #f1f1f1;
    padding: 10px;
    border-radius: 8px;
    font-size: 14px;
}
.table_content_bid {
    display: grid;
    grid-template-columns: 1.2fr 1.2fr 1fr 1.6fr; /* same proportion */
    align-items: center;
    background: #fff;
    padding: 12px;
    border-radius: 10px;
    box-shadow: 0 2px 6px rgba(0,0,0,0.08);
    font-size: 13px;
}
.text-success {
    color: #16a34a;
    font-weight: 600;
}
.text-danger {
    color: #dc2626;
    font-weight: 600;
}
.text-pending {
    color: #d97706;
    font-weight: 600;
}
.points-green {
    color: #16a34a;
    font-weight: 700;
}
.points-red {
    color: #dc2626;
    font-weight: 700;
}
</style>

<div class="main-page">
    <div class="bids_table_div">
        <!-- Table Header -->
        <div class="table_header_bid">
            <div>📅 Date</div>
            <div>⚡ Status</div>
            <div>💰 Points</div>
            <div>📌 Remark</div>
        </div>
        <!-- Data Rows will append here -->
    </div>
</div>

<script>
var phone_number = "{{session('user')}}";

// AJAX Call
var xhr = new XMLHttpRequest();
xhr.open("POST", "{{$getWithdrawHistory}}", true); 
xhr.setRequestHeader("Content-Type", "application/x-www-form-urlencoded");

xhr.onreadystatechange = function() {
  if (xhr.readyState === 4 && xhr.status === 200) {
    try {
      var items = JSON.parse(xhr.responseText);

      if (items.result && Array.isArray(items.result)) {
        items.result.forEach(function(item) {
          let statusHtml = '';
          let pointsHtml = '';

          if (item.status == "1") {
              statusHtml = '<span class="text-success">✅ Approved</span>';
              pointsHtml = `<span class="points-green">+${item.points}</span>`;
          } else if (item.status == "-1") {
              statusHtml = '<span class="text-danger">❌ Rejected</span>';
              pointsHtml = `<span class="points-red">-${item.points}</span>`;
          } else {
              statusHtml = '<span class="text-pending">⏳ Pending</span>';
              pointsHtml = `<span class="points-red">-${item.points}</span>`;
          }

          let html = `
            <div class="table_content_bid">
              <div>${item.date}</div>
              <div>${statusHtml}</div>
              <div>${pointsHtml}</div>
              <div>${item.remark}</div>
            </div>
          `;
          document.querySelector('.bids_table_div').insertAdjacentHTML('beforeend', html);
        });
      } else {
        console.error('Unexpected response format:', xhr.responseText);
      }
    } catch (e) {
      console.error('Error parsing JSON:', e, xhr.responseText);
    }
  }
};

var requestData = "phone_number=" + encodeURIComponent(phone_number);
xhr.send(requestData);
</script>
@endsection