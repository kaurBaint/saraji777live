@extends('layouts.app')

@section('title', 'Wallet History')

@section('content')
<style>
    .play-btn {
        border-radius: 25px;
        font-weight: 600;
        height: 46px;
        width: 80%;
        font-size: 16px;
        background: linear-gradient(90deg, #e01212, #ff5252);
        color: #fff;
        border: none;
        cursor: pointer;
        transition: 0.3s ease;
    }
    .play-btn:hover {
        transform: scale(1.03);
        box-shadow: 0 4px 10px rgba(224,18,18,0.4);
    }

    .points-section {
        display: flex;
        flex-wrap: wrap;
        gap: 15px;
        margin-bottom: 20px;
    }
    .points-section input {
        flex: 1;
        min-width: 130px;
        background: #f8f9fa;
        border-radius: 25px;
        border: 1px solid #ddd;
        padding: 10px 14px;
        font-size: 14px;
        outline: none;
    }

    .table-wrapper {
        margin-top: 20px;
        border-radius: 10px;
        overflow-x: auto;
        box-shadow: 0 2px 8px rgba(0,0,0,0.1);
    }

    .bid-history-table {
        width: 100%;
        border-collapse: collapse;
        font-size: 14px;
    }
    .bid-history-table thead th {
        background: #e01212;
        color: #fff;
        font-weight: 600;
        padding: 12px;
        text-align: center;
        position: sticky;
        top: 0;
    }
    .bid-history-table tbody tr:nth-child(even) {
        background: #fafafa;
    }
    .bid-history-table tbody td {
        padding: 10px;
        text-align: center;
        border-bottom: 1px solid #eee;
    }

    /* Credit / Debit styling */
    .amount-credit {
        color: green;
        font-weight: 700;
    }
    .amount-debit {
        color: red;
        font-weight: 700;
    }
</style>

<div class="main-page">
    <!-- Date Filter -->
    <div class="points-section">
        <input type="date" id="fromDate" value="{{ \Carbon\Carbon::now()->subDays(7)->toDateString() }}">
        <input type="date" id="toDate" value="{{ \Carbon\Carbon::now()->format('Y-m-d') }}">
        <input type="hidden" value="{{session('user_data')['phone_number']}}" id="phone" />
    </div>

    <!-- Submit Button -->
    <div style="text-align:center;">
        <button class="play-btn" onclick="applyHistory()">Submit</button>
    </div>

    <!-- History Table -->
    <div class="table-wrapper">
        <table class="bid-history-table">
            <thead>
                <tr>
                    <th>Trans. Date</th>
                    <th>Perticular</th>
                    <th>Transaction</th>
                    <th>Balance</th>
                </tr>
            </thead>
            <tbody></tbody>
        </table>
    </div>
</div>

<script>
    function applyHistory() {
        var date1 = document.getElementById("fromDate").value;
        var date2 = document.getElementById("toDate").value;
        var phone_number = document.getElementById("phone").value;

        var xhr = new XMLHttpRequest();
        xhr.open("POST", "<?php echo $getWalletHistory; ?>", true);
        xhr.setRequestHeader("Content-Type", "application/x-www-form-urlencoded");

        xhr.onreadystatechange = function() {
            if (xhr.readyState === 4 && xhr.status === 200) {
                try {
                    var items = JSON.parse(xhr.responseText);
                    if (items.result && Array.isArray(items.result)) {
                        var tbody = document.querySelector('.bid-history-table tbody');
                        tbody.innerHTML = ""; // reset

                        items.result.forEach(function(item) {
                            let sign = (parseFloat(item.amount) >= 0) ? '+' : '-';
                            let amountClass = (parseFloat(item.amount) >= 0) ? 'amount-credit' : 'amount-debit';

                            let html = `
                                <tr>
                                    <td>${item.date} ${item.time}</td>
                                    <td>${item.remark}</td>
                                    <td class="${amountClass}">${sign}${Math.abs(item.amount)}</td>
                                    <td><b>${item.updated_amount}</b></td>
                                </tr>
                            `;
                            tbody.innerHTML += html;
                        });
                    }
                } catch (e) {
                    console.error('Error parsing JSON:', e, xhr.responseText);
                }
            }
        };

        var requestData = "date1=" + encodeURIComponent(date1) +
                          "&date2=" + encodeURIComponent(date2) +
                          "&phone_number=" + encodeURIComponent(phone_number);
        xhr.send(requestData);
    }
    applyHistory();
</script>
@endsection