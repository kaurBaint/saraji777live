@extends('layouts.app')

@section('title', 'Home - My Website')

@section('content')
<!-- content goes here-->
    <div class="">
    <div class="header_div_table">
        <div class="tbl_header">SITA MORNING </div>
        <br>
        <div>
            <button class="tbl_button">Go to bottom</button>
        </div>
    </div>
    <br>
    <div class="table-wrapper">
        <table class=" table_borderChart_history_table bid-history-table">
            <thead class=" table_border tbl_head_new">
                <tr class="table_border">
                    <th class="table_border">Mon</th>
                    <th class="table_border">Tue</th>
                    <th class="table_border">Wed</th>
                    <th class="table_border">Thu</th>
                    <th class="table_border">Fri</th>
                    <th class="table_border">Sat</th>
                    <th class="table_border">Sun</th>
                </tr>
            </thead>
            <tbody class="table_border">
                <tr>
                    <td class="table_border">74</td>
                    <td class="table_border">06</td>
                    <td class="table_border">27</td>
                    <td class="table_border">18</td>
                    <td class="table_border">74</td>
                    <td class="table_border">99</td>
                    <td class="table_border">05</td>
                </tr>
                <tr>
                    <td class="table_border">78</td>
                    <td class="table_border">38</td>
                    <td class="table_border">93</td>
                    <td class="table_border">71</td>
                    <td class="table_border">31</td>
                    <td class="table_border">47</td>
                    <td class="table_border">42</td>
                </tr>
                <tr>
                    <td class="table_border">93</td>
                    <td class="table_border">76</td>
                    <td class="table_border">05</td>
                    <td class="table_border">04</td>
                    <td class="table_border">41</td>
                    <td class="table_border">35</td>
                    <td class="table_border">90</td>
                </tr>
                <tr>
                    <td class="table_border">70</td>
                    <td class="table_border">30</td>
                    <td class="table_border">87</td>
                    <td class="table_border">32</td>
                    <td class="table_border">71</td>
                    <td class="table_border">23</td>
                    <td class="table_border">76</td>
                </tr>
                <tr>
                    <td class="table_border">93</td>
                    <td class="table_border">13</td>
                    <td class="table_border">**</td>
                    <td class="table_border">**</td>
                    <td class="table_border">**</td>
                    <td class="table_border">**</td>
                    <td class="table_border">**</td>
                </tr>
            </tbody>
        </table>
        <br>
        <div>
            <button class="tbl_button">Go to top</button>
        </div>
    </div>
    <br>
    <br>
    <br>
</div>
@endsection