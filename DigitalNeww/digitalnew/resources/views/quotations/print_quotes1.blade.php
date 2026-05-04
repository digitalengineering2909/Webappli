@php
    use App\Models\CompanyGst;
    
    // Extract company name and the first two letters after the hyphen
    $company_name_gst = $quotation->company_name_gst;
    $hyphen_pos = strpos($company_name_gst, '-');
    if ($hyphen_pos !== false) {
        $company_name = trim(substr($company_name_gst, 0, $hyphen_pos));
        $after_hyphen = substr($company_name_gst, $hyphen_pos + 2, 2);
    } else {
        $company_name = $company_name_gst;
        $after_hyphen = '';
    }

    // Calculate amounts
    $amount = 0;
    $gst_amount = 0;
    $total_amount = 0;
    
    // Function to convert number to words
    function convertNumberToWord($number) {
        $no = round($number);
        $hundred = null;
        $digits_1 = strlen($no);
        $i = 0;
        $str = array();
        $words = array(
            '0' => '', '1' => 'One', '2' => 'Two', '3' => 'Three', '4' => 'Four', '5' => 'Five',
            '6' => 'Six', '7' => 'Seven', '8' => 'Eight', '9' => 'Nine', '10' => 'Ten',
            '11' => 'Eleven', '12' => 'Twelve', '13' => 'Thirteen', '14' => 'Fourteen',
            '15' => 'Fifteen', '16' => 'Sixteen', '17' => 'Seventeen', '18' => 'Eighteen',
            '19' => 'Nineteen', '20' => 'Twenty', '30' => 'Thirty', '40' => 'Forty',
            '50' => 'Fifty', '60' => 'Sixty', '70' => 'Seventy', '80' => 'Eighty', '90' => 'Ninety'
        );
        $digits = array('', 'Hundred', 'Thousand', 'Lakh', 'Crore', 'Arab', 'Kharab', 'Nil', 'Padma');

        while ($i < $digits_1) {
            $divider = ($i == 2) ? 10 : 100;
            $number = floor($no % $divider);
            $no = floor($no / $divider);
            $i += ($divider == 10) ? 1 : 2;
            if ($number) {
                $plural = (($counter = count($str)) && $number > 9) ? 's' : null;
                $hundred = ($counter == 1 && !empty($str[0])) ? ' and ' : null;
                $digit_label = isset($digits[$counter]) ? $digits[$counter] : '';
                $str[] = ($number < 21) ? $words[$number] . " " . $digit_label . $plural . " " . $hundred :
                    $words[floor($number / 10) * 10] . " " . $words[$number % 10] . " " . $digit_label . $plural . " " . $hundred;
            } else {
                $str[] = null;
            }
        }
        
        $str = array_reverse($str);
        return implode('', $str) . " Only";
    }

    function formatTitleCase($value) {
        if ($value === null) {
            return '';
        }

        return ucwords(strtolower((string) $value));
    }
@endphp

@if($format == 1)
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Quotation Details</title>
    <link href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f8f9fa;
            margin: 0;
            padding: 0;
        }

        .subject {
            text-transform: uppercase;
        }
        
        .quotation-container {
            font-size: 18px;
            max-width: 98%;
            margin: 5px auto;
            background: white;
            padding: 5px;
            border-radius: 5px;
            box-shadow: 0 0 15px rgba(0, 0, 0, 0.2);
            font-family: "Times New Roman", Times, serif;
        }
        
        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 10px;
        }
        
        .header .company-info {
            text-align: right;
        }
        
        .header img {
            width: 10%;
        }
        
        .header h1 {
            font-size: 45px;
            margin: 0;
            color: #0047AB;
            text-shadow: 2px 2px grey;
        }
        
        .header p {
            margin: 5px 0;
            font-size: 16px;
            color: #666;
        }
        
        .quotation-header {
            text-align: center;
            margin-bottom: 20px;
        }
        
        .quotation-header h2 {
            font-size: 28px;
            color: #333;
            margin: 0;
        }
        
        .quotation-details-container {
            display: flex;
            justify-content: space-between;
            margin-bottom: 0px;
        }
        
        .quotation-details {
            width: 74%;
        }
        
        .another-quotation-details {
            width: 25%;
        }
        
        .quotation-details p, .another-quotation-details p {
            margin: 0px 0;
            font-size: 16px;
            color: #333;
        }
        
        .quotation-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }
        
        .quotation-table th, .quotation-table td {
            border: 1px solid #ddd;
            padding: 5px;
        }
        
        .quotation-table th {
            background-color: #f8f8f8;
            font-weight: bold;
            color: #333;
        }
        
        .quotation-table td {
            color: #333;
        }
        
        .quotation-total {
            margin-top: 5px;
            text-align: right;
        }
        
        .quotation-total p {
            font-size: 18px;
            font-weight: bold;
            color: #333;
            margin: 0;
        }
        
        .footer {
            text-align: center;
            margin-top: 10px;
        }
        
        .footer h2 {
            font-size: 22px;
            color: #333;
            margin: 0;
        }
        
        .footer p {
            margin: 5px 0;
            font-size: 16px;
            color: #666;
        }

        @media print {
            .no-print {
                display: none;
            }
        }
        
        .firm-header {
        }
    </style>
</head>
<body>
    <div class="quotation-container">
        <div class="header">
            <div style="text-align:center; position:relative; width:95%;">
                <img src="{{ asset('storage/' . $global_data->header) }}" alt="Company Logo" 
                style="display:block; margin:auto; width:100%; object-fit:cover;">
            </div>
            <br>
            
            <div class="company-info">
                <div class="">
                </div>
            </div>
        </div>
       
        <div class="quotation-header">
            <h4>
            <p style="text-align:center;"<strong class="Subject"> <u><b>QUOTATION FOR:{{ $project_name }}</b></u></strong></p></h4>
        </div>
        <div class="quotation-details-container">
            <div class="quotation-details">
                <p><strong></strong> {{ $company->address }}</p>
                <p><strong></strong> {{ $company->designation . ' ' . strtoupper($company->state_name) . ' ' . $company->pin_code }}</p>
            </div>
            <div class="another-quotation-details">
                <p><strong>Financal Estimation No:</strong>111</p>
                <p><strong>Date:</strong> <span class="bq-date-display" style="display: none;">{{ $bqDateToShow ?? '' }}</span>{{ !empty($inquiry_no) ? ' | Inquiry No: ' . $inquiry_no : '' }}{{ !empty($inquiry_date) ? ' | Inquiry Date: ' . (is_string($inquiry_date) ? \Carbon\Carbon::parse($inquiry_date)->format('d-m-Y') : $inquiry_date) : '' }}</p>
            </div>
        </div>
        <table class="quotation-table">
            <tr>
                <th style="text-align:center">S NO</th>
                <th style="text-align:center"> DESCRIPTION</th>
                <th style="text-align:center">HSN - GST%</th>
                <th style="text-align:center">DENO</th>
                <th style="text-align:center">QTY</th>
                <th style="text-align:right">RATE</th>
                <th style="text-align:right">AMOUNT</th>
                <th style="display: none;text-align:right">igst</th>
                <th style="display: none;text-align:right">cgst</th>
                <th style="display: none;text-align:right">sgst</th>
            </tr>
            @php 
                $serial_number = 1;
                $amount = 0;
                $gst_amount = 0;
            @endphp
            
            @foreach($items as $item)
                @php
                    $lastSp = $item->selling_price;
                    $newSp = $lastSp + ($percentage * $lastSp)/100;
                    $quantity = $item->quantity;
                    $newAmount = $newSp * $quantity;
                    $amount += $newAmount;
                    $gst_amount += $item->igst + $item->cgst + $item->sgst;
                @endphp
                <tr>
                    <td style="width:50px;">{{ $serial_number++ }}</td>
                    <td style="text-align: justify;">{{ $item->description }}</td>
                    <td style="text-align:center;">{{ $item->hsn }}</td>
                    <td style="text-align:center;">{{ $item->denom }}</td>
                    <td style="text-align:center;">{{ $item->quantity }}</td>
                    <td style="text-align: right;">{{ number_format($newSp, 2) }}</td>
                    <td style="text-align: right;">{{ number_format($newAmount, 2) }}</td>
                    <td style="display: none;">{{ $item->igst }}</td>
                    <td style="display: none;">{{ $item->cgst }}</td>
                    <td style="display: none;">{{ $item->sgst }}</td>
                </tr>
            @endforeach
            
            @php
                $finalGst = $gst_amount + ($gst_amount * $percentage)/100;
                $grandTotal = round(($amount + $finalGst), 2);
            @endphp
        </table>
        <div class="quotation-total">
            <p><u>SUB TOTAL:</u> {{ number_format($amount, 2) }} (INR)</p>
            <p><u>GST AMOUNT:</u> {{ number_format($finalGst, 2) }} (INR)</p>
            <p><u>GRAND TOTAL: </u>{{ number_format($grandTotal, 2) }} (INR)</p>
        </div>
        <hr>
        
        <div class="inr-price">
            <p><h3>INR: {{ convertNumberToWord($grandTotal) }}<h3></p>
        </div>
        <hr>

        <h4 style="text-decoration: underline;">Special Quotation Terms:</h4>
        <ol type='a'>
            <li>Validity:{{ $quotation->validity}}</li>
            <li>Delivery:{{$quotation->delivery_days}}</li>
            <li style="margin:0px; padding:0px;">Jurisdiction : Visakhapatnam.</li>
            <li style="margin:0px; padding:0px;">Payment:30 Days</li>
        </ol>

        <div class="footer">
            <p>Thank You !: We are open to all your quiries .....</p>
        </div>
    </div>

    <div class="container mt-5 mb-5 pb-10 no-print">
        <div class="d-flex justify-content-between align-items-center">
            <div class="d-flex align-items-center">
                <button id="btnId" type="button" onclick="this.style.display='none'; printPage()" class="btn btn-success d-flex align-items-center mr-2">
                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-printer mr-2" viewBox="0 0 16 16">
                        <path d="M2.5 8a.5.5 0 1 0 0-1 .5.5 0 0 0 0 1"/>
                        <path d="M5 1a2 2 0 0 0-2 2v2H2a2 2 0 0 0-2 2v3a2 2 0 0 0 2 2h1v1a2 2 0 0 0 2 2h6a2 2 0 0 0 2-2v-1h1a2 2 0 0 0 2-2V7a2 2 0 0 0-2-2h-1V3a2 2 0 0 0-2-2zM4 3a1 1 0 0 1 1-1h6a1 1 0 0 1 1 1v2H4zm1 5a2 2 0 0 0-2 2v1H2a1 1 0 0 1-1-1V7a1 1 0 0 1 1-1h12a1 1 0 0 1 1 1v3a1 1 0 0 1-1 1h-1v-1a2 2 0 0 0-2-2zm7 2v3a1 1 0 0 1-1 1H5a1 1 0 0 1-1-1v-3a1 1 0 0 1 1-1h6a1 1 0 0 1 1 1"/>
                    </svg>
                    Print
                </button>
                <label class="d-flex align-items-center ml-2" style="margin: 0; cursor: pointer;">
                    <input type="checkbox" id="showBqDateCheckbox" onchange="toggleBqDateDisplay()" style="margin-right: 5px; cursor: pointer;">
                    <span>Show BQ Date</span>
                </label>
            </div>
            <div>
                <button onclick="history.back()" class="btn btn-secondary">Back</button>
            </div>
        </div>
    </div>

    <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.5.3/dist/umd/popper.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Check if checkbox should be checked from localStorage or default to false
            const showBqDateCheckbox = document.getElementById('showBqDateCheckbox');
            const bqDateDisplays = document.querySelectorAll('.bq-date-display');
            
            if (showBqDateCheckbox && bqDateDisplays.length > 0) {
                // Check localStorage for saved preference
                const savedPreference = localStorage.getItem('showBqDate_{{ $quotation->quotation_no }}');
                if (savedPreference === 'true') {
                    showBqDateCheckbox.checked = true;
                    bqDateDisplays.forEach(el => el.style.display = 'inline');
                } else {
                    showBqDateCheckbox.checked = false;
                    bqDateDisplays.forEach(el => el.style.display = 'none');
                }
            }
        });

        function toggleBqDateDisplay() {
            const checkbox = document.getElementById('showBqDateCheckbox');
            const bqDateDisplays = document.querySelectorAll('.bq-date-display');
            
            if (checkbox && bqDateDisplays.length > 0) {
                if (checkbox.checked) {
                    bqDateDisplays.forEach(el => el.style.display = 'inline');
                    // Save preference to localStorage
                    localStorage.setItem('showBqDate_{{ $quotation->quotation_no }}', 'true');
                } else {
                    bqDateDisplays.forEach(el => el.style.display = 'none');
                    // Save preference to localStorage
                    localStorage.setItem('showBqDate_{{ $quotation->quotation_no }}', 'false');
                }
            }
        }

        function printPage(){
            // Ensure BQ Date visibility is set before printing based on checkbox
            const checkbox = document.getElementById('showBqDateCheckbox');
            const bqDateDisplays = document.querySelectorAll('.bq-date-display');
            
            if (checkbox && bqDateDisplays.length > 0) {
                if (checkbox.checked) {
                    bqDateDisplays.forEach(el => el.style.display = 'inline');
                } else {
                    bqDateDisplays.forEach(el => el.style.display = 'none');
                }
            }
            
            var printButton = document.getElementById("btnId");
            printButton.style.visibility = 'hidden';
            window.print();
            printButton.style.visibility = 'visible';
        }

        function authorized(quotation_no) {
            if (confirm("Do you want to Authorize this Quote")) {
                const data = {
                    quotation: quotation_no
                };

                $.ajax({
                    type: "POST",
                    url: "all_quotes_authorize.php",
                    data: data,
                    success: function (response) {
                        if (response) {
                            location.reload();
                        }
                    }
                });
            }
        }
    </script>
    <style>
        @media print {
            .bq-date-display[style*="display: inline"],
            .bq-date-display[style*="display:inline"] {
                display: inline !important;
                visibility: visible !important;
            }
            
            .bq-date-display[style*="display: none"],
            .bq-date-display[style*="display:none"] {
                display: none !important;
            }
        }
    </style>
    <div class="no-print" style="position: fixed; bottom: 20px; right: 20px; z-index: 1000; background: white; padding: 15px; border-radius: 8px; box-shadow: 0 2px 10px rgba(0,0,0,0.2);">
        <div class="d-flex align-items-center">
            <button onclick="window.print()" class="btn btn-success mr-2">Print</button>
            <label class="d-flex align-items-center" style="margin: 0; cursor: pointer;">
                <input type="checkbox" id="showBqDateCheckbox" onchange="toggleBqDateDisplay()" style="margin-right: 5px; cursor: pointer;">
                <span>Show BQ Date</span>
            </label>
            <button onclick="history.back()" class="btn btn-secondary ml-2">Back</button>
        </div>
    </div>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const showBqDateCheckbox = document.getElementById('showBqDateCheckbox');
            const bqDateDisplays = document.querySelectorAll('.bq-date-display');
            if (showBqDateCheckbox && bqDateDisplays.length > 0) {
                const savedPreference = localStorage.getItem('showBqDate_{{ $quotation->quotation_no }}');
                if (savedPreference === 'true') {
                    showBqDateCheckbox.checked = true;
                    bqDateDisplays.forEach(el => el.style.display = 'inline');
                } else {
                    showBqDateCheckbox.checked = false;
                    bqDateDisplays.forEach(el => el.style.display = 'none');
                }
            }
        });
        function toggleBqDateDisplay() {
            const checkbox = document.getElementById('showBqDateCheckbox');
            const bqDateDisplays = document.querySelectorAll('.bq-date-display');
            if (checkbox && bqDateDisplays.length > 0) {
                if (checkbox.checked) {
                    bqDateDisplays.forEach(el => el.style.display = 'inline');
                    localStorage.setItem('showBqDate_{{ $quotation->quotation_no }}', 'true');
                } else {
                    bqDateDisplays.forEach(el => el.style.display = 'none');
                    localStorage.setItem('showBqDate_{{ $quotation->quotation_no }}', 'false');
                }
            }
        }
    </script>
    <style>
        @media print {
            .no-print { display: none !important; }
            .bq-date-display[style*="display: inline"],
            .bq-date-display[style*="display:inline"] {
                display: inline !important;
                visibility: visible !important;
            }
            .bq-date-display[style*="display: none"],
            .bq-date-display[style*="display:none"] {
                display: none !important;
            }
            
            /* Format 1: Add left and right margins */
            body {
                margin: 0 !important;
                padding: 0 !important;
            }
            
            .quotation-container {
                margin: 0 auto !important;
                padding: 5px 15px !important;
                box-shadow: none !important;
            }
        }
    </style>
</body>
</html>

@elseif($format == 2)
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Quotation</title>
    <link rel="stylesheet" href="styles.css">
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            margin: 0;
            padding: 0;
            background-color: #e9ecef;
        }

        .quotation-wrapper {
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
        }

        .quotation-card {
            width: 100%;
            max-width: 700px;
            background: #ffffff;
            border-radius: 12px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
            overflow: hidden;
            padding: 10px;
            margin: 0px;
        }

        :root {
        --company-color: {{ optional($global_data)->color }};
        }


    .quotation-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        border-bottom: 2px solid var(--company-color);
        padding-bottom: 10px;
        margin-bottom: 20px;
    }


        .logo img {
            max-width: 120px;
        }

        .header-info h1 {
            font-size: 28px;
            color: var(--company-color);
            margin: 0;
        }

        .header-info p {
            margin: 5px 0;
        }

        .section {
            margin-bottom: 20px;
        }

        .company-info h2, .client-info h2, .quotation-details h2, .total-amount h2 {
            font-size: 20px;
            color: var(--company-color);
            border-bottom: 2px solid var(--company-color);
            padding-bottom: 5px;
            margin-bottom: 10px;
        }

        .company-name {
            font-weight: bold;
            color: var(--company-color);
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }

        table th, table td {
            padding: 12px;
            border: 1px solid #ddd;
            text-align: left;
        }

        table th {
            color: black;
        }

        table td {
            color: #333;
        }

        .total-amount p {
            font-size: 18px;
            font-weight: bold;
            color: #333;
            margin: 5px 0;
        }

        .quotation-footer {
            text-align: center;
            font-size: 14px;
            color: #777;
            margin-top: 20px;
        }
    </style>
</head>
<body>
    <div class="quotation-wrapper">
        <div class="quotation-card">
            <div class="quotation-header">
                <div class="logo">
                    <img src="{{ asset('storage/' . $global_data->logo) }}" alt="Company Logo">
                </div>
                <div class="header-info">
                    <h1>BUDGETARY QUOTATION</h1>
                    <p><strong>Date:</strong> <span class="bq-date-display" style="display: none;">{{ $bqDateToShow ?? '' }}</span>{{ !empty($inquiry_no) ? ' | Inquiry No: ' . $inquiry_no : '' }}{{ !empty($inquiry_date) ? ' | Inquiry Date: ' . (is_string($inquiry_date) ? \Carbon\Carbon::parse($inquiry_date)->format('d-m-Y') : $inquiry_date) : '' }}</p>
                </div>
            </div>

            <div class="quotation-body">
                <div class="section company-info">
                    <h2>Company Information</h2>
                    <p><strong>Name:</strong> <span class="company-name">{{ $company->company_name }} - GST No - {{ $company->gst_number }}</span></p>
                    <p><strong>Address:</strong><br>
                    {!! nl2br(e($company->address)) !!}
                        {{ $company->designation }}
                        {{ $company->pin_code }}
                        
                    </p>

                </div>

                <div class="section client-info">
                    <h2>Client Information</h2>
                    <p><strong>Name:</strong> {{ $quotation->company_name }}</p>
                    <p><strong>Address:</strong><br>
                    {!! nl2br(e($client->address)) !!}
                        {{ $client->designation }}
                        {{ $client->pin_code }}
                    </p>
                </div>

                <div class="section quotation-details">
                    <h2>
                        <span style="color: var(--company-color);">Regarding:</span>
                        <span style="color: #000000;">{{ $project_name }}</span>
                    </h2>
                    <table>
                        <thead>
                            <tr>
                                <th>SR</th>
                                <th>Item Description</th>
                                <th>HSN Code</th>
                                <th>QTY</th>
                                <th>Unit Price</th>
                                <th>Total Price</th>
                            </tr>
                        </thead>
                        <tbody>
                            @php 
                                $serial_number = 1;
                                $amount = 0;
                                $gst_amount = 0;
                                $hsn = '';
                            @endphp
                            
                            @foreach($items as $item)
                                @php
                                    $lastSp = $item->selling_price;
                                    $newSp = $lastSp + ($percentage * $lastSp)/100;
                                    $quantity = $item->quantity;
                                    $newAmount = $newSp * $quantity;
                                    $amount += $newAmount;
                                    $gst_amount += $item->igst + $item->cgst + $item->sgst;
                                    
                                    $hsn_gst = $item->hsn;
                                    $part = explode('-', $hsn_gst);
                                    $hsn = end($part);
                                @endphp
                                <tr>
                                    <td style="width:50px;">{{ $serial_number++ }}</td>
                                    <td style="text-align: justify;">{{ $item->description }}</td>
                                    <td style="text-align: justify;">{{ explode('-', $item->hsn)[0] }}</td>
                                    <td style="text-align:center;">{{ $item->quantity }}</td>
                                    <td style="text-align: right;">{{ number_format($newSp, 2) }}</td>
                                    <td style="text-align: right;">{{ number_format($newAmount, 2) }}</td>
                                </tr>
                            @endforeach
                            
                            @php
                                $finalGst = $gst_amount + ($gst_amount * $percentage)/100;
                                $grandTotal = round($amount + $finalGst, 2);
                            @endphp
                        </tbody>
                    </table>
                </div>

                <div class="section total-amount">
                    <h2>Total: {{ $amount }}</h2>
                    <p><strong>Total Amount With ({{ $hsn }}%) GST:</strong> {{ number_format($grandTotal, 2) }}</p>
                </div>
            </div>

            <div class="quotation-footer">
                <p><strong>Terms:</strong> This quotation is valid for {{ $quotation->validity}} days. Delivery will be made within one Month.</p>
                <p><strong>Contact:</strong> {{ $company->email_id }}</p>
            </div>
        </div>
    </div>
    <div class="no-print" style="position: fixed; bottom: 20px; right: 20px; z-index: 1000; background: white; padding: 15px; border-radius: 8px; box-shadow: 0 2px 10px rgba(0,0,0,0.2);">
        <div class="d-flex align-items-center">
            <button onclick="window.print()" class="btn btn-success mr-2">Print</button>
            <label class="d-flex align-items-center" style="margin: 0; cursor: pointer;">
                <input type="checkbox" id="showBqDateCheckbox" onchange="toggleBqDateDisplay()" style="margin-right: 5px; cursor: pointer;">
                <span>Show BQ Date</span>
            </label>
            <button onclick="history.back()" class="btn btn-secondary ml-2">Back</button>
        </div>
    </div>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const showBqDateCheckbox = document.getElementById('showBqDateCheckbox');
            const bqDateDisplays = document.querySelectorAll('.bq-date-display');
            if (showBqDateCheckbox && bqDateDisplays.length > 0) {
                const savedPreference = localStorage.getItem('showBqDate_{{ $quotation->quotation_no }}');
                if (savedPreference === 'true') {
                    showBqDateCheckbox.checked = true;
                    bqDateDisplays.forEach(el => el.style.display = 'inline');
                } else {
                    showBqDateCheckbox.checked = false;
                    bqDateDisplays.forEach(el => el.style.display = 'none');
                }
            }
        });
        function toggleBqDateDisplay() {
            const checkbox = document.getElementById('showBqDateCheckbox');
            const bqDateDisplays = document.querySelectorAll('.bq-date-display');
            if (checkbox && bqDateDisplays.length > 0) {
                if (checkbox.checked) {
                    bqDateDisplays.forEach(el => el.style.display = 'inline');
                    localStorage.setItem('showBqDate_{{ $quotation->quotation_no }}', 'true');
                } else {
                    bqDateDisplays.forEach(el => el.style.display = 'none');
                    localStorage.setItem('showBqDate_{{ $quotation->quotation_no }}', 'false');
                }
            }
        }
    </script>
    <style>
        @media print {
            .no-print { display: none !important; }
            .bq-date-display[style*="display: inline"],
            .bq-date-display[style*="display:inline"] {
                display: inline !important;
                visibility: visible !important;
            }
            .bq-date-display[style*="display: none"],
            .bq-date-display[style*="display:none"] {
                display: none !important;
            }
            
            /* Remove excessive top spacing for format 2 */
            .quotation-wrapper {
                display: block !important;
                min-height: auto !important;
                align-items: flex-start !important;
                justify-content: flex-start !important;
                margin: 0 !important;
                padding: 10px 0 0 0 !important;
            }
            
            .quotation-card {
                margin: 0 auto !important;
                padding: 10px !important;
                box-shadow: none !important;
                border: none !important;
            }
            
            body {
                margin: 0 !important;
                padding: 0 !important;
            }
        }
    </style>
</body>
</html>

@elseif($format == 3)
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Quotation</title>
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;700&display=swap" rel="stylesheet">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Roboto', Arial, sans-serif;
            background-color: #f4f4f9;
            padding: 5px;
        }

        .quotation-container {
            max-width: 100%;
            margin: 5px auto;
            background-color: white;
            padding: 5px;
            border-radius: 10px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
        }

        .header img {
            width: 100%;
            height: auto;
        }

        .quotation-info,
        .client-info,
        .quotation-details {
            margin: 20px 0;
        }

        h1,
        h2 {
            color: #333;
            margin-bottom: 10px;
            font-weight: bold;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin: 20px 0;
        }

        table th,
        table td {
            border: 1px solid #ccc;
            padding: 10px;
            text-align: left;
        }

        .total-label {
            text-align: right;
            font-weight: bold;
        }

        .total-amount {
            font-weight: bold;
            color: #333;
        }

        .footer {
            text-align: center;
            margin-top: 30px;
            font-size: 14px;
            color: #777;
        }

        .amount-in-words {
            margin-top: 20px;
            font-style: italic;
            color: #333;
        }

        @media print {
            .totals-section {
                page-break-inside: avoid;
            }
            tr, td, th {
                page-break-inside: avoid;
                page-break-after: auto;
            }
            table {
                page-break-inside: auto;
            }
        }
    </style>
</head>
<body>
    <div class="quotation-container">
        <header class="header">
            <img src="{{ asset('storage/' . $global_data->header) }}" alt="Header Image">
        </header>

        <section class="quotation-info">
            <h1 style="text-align:center;"><u>Quotation</u></h1>
            <p><strong>Date:</strong> <span class="bq-date-display" style="display: none;">{{ $bqDateToShow ?? '' }}</span>{{ !empty($inquiry_no) ? ' | Inquiry No: ' . $inquiry_no : '' }}{{ !empty($inquiry_date) ? ' | Inquiry Date: ' . (is_string($inquiry_date) ? \Carbon\Carbon::parse($inquiry_date)->format('d-m-Y') : $inquiry_date) : '' }}</p>
            <p style="padding-top:10px;"><strong>Quotes No:</strong> 11102</p>
        </section>

        <section class="client-info">
            <h2>Client Information</h2>
            <p style="padding-bottom:10px;"><strong>Name:</strong> {{ $quotation->company_name }}</p>
            <p><strong></strong><br>
                    {!! nl2br(e($client->address)) !!}
                        {{ $client->designation }}
                        {{ $client->pin_code }}
                    </p>
            <p><strong></strong> {{ $company->city . ' ' . $company->state_name . ' ' . $company->pin_code }}</p>
        </section>

        <section class="quotation-details">
            <h2>Quotation Details</h2>
            <table>
                <thead>
                    <tr>
                        <th>Item</th>
                        <th>HSN</th>
                        <th>Quantity</th>
                        <th>Price</th>
                        <th>Total</th>
                    </tr>
                </thead>
                <tbody>
                    @php 
                        $serial_number = 1;
                        $amount = 0;
                        $gst_amount = 0;
                        $hsn = '';
                    @endphp
                    
                    @foreach($items as $item)
                        @php
                            $lastSp = $item->selling_price;
                            $newSp = $lastSp + ($percentage * $lastSp)/100;
                            $quantity = $item->quantity;
                            $newAmount = $newSp * $quantity;
                            $amount += $newAmount;
                            $gst_amount += $item->igst + $item->cgst + $item->sgst;
                            
                            $hsn_gst = $item->hsn;
                            $part = explode('-', $hsn_gst);
                            $hsn = end($part);
                        @endphp
                        <tr>
                            <td style="text-align: justify;">{{ nl2br($item->description) }}</td>
                            <td style="text-align: justify;">{{ explode('-', $item->hsn)[0] }}</td>

                            <td style="text-align:center;">{{ $item->quantity }}</td>
                            <td style="text-align: right;">{{ number_format($newSp, 2) }}</td>
                            <td style="text-align: right;">{{ number_format($newAmount, 2) }}</td>
                        </tr>
                    @endforeach
                    
                    @php
                        $finalGst = $gst_amount + ($gst_amount * $percentage)/100;
                        $grandTotal = round($amount + $finalGst, 2);
                    @endphp
                </tbody>
            </table>

            <div class="totals-section">
                <p class="total-label">Total: <span class="total-amount" id="grand-total">{{ $amount }}</span></p>
                <p class="total-label">GST ({{ $hsn }}%): <span class="total-amount" id="gst-amount">{{ $finalGst }}</span></p>
                <p class="total-label">Total Amount: <span class="total-amount" id="total-with-gst">{{ $grandTotal }}</span></p>
                <p class="amount-in-words">INR: {{ convertNumberToWord($grandTotal) }}</p>
            </div>
        </section>

        <footer class="text-align:left;">
            <p>Quotation Validity: {{$quotation->validity}} Days</p>
            <p>Delivery Days: {{$quotation->delivery_days}} Days</p>
            <p>Paymenty: 45 Days</p>
            <p>Jusrisdiction: {{$client->designation}} </p>
        </footer>
    </div>
    <div class="no-print" style="position: fixed; bottom: 20px; right: 20px; z-index: 1000; background: white; padding: 15px; border-radius: 8px; box-shadow: 0 2px 10px rgba(0,0,0,0.2);">
        <div class="d-flex align-items-center">
            <button onclick="window.print()" class="btn btn-success mr-2">Print</button>
            <label class="d-flex align-items-center" style="margin: 0; cursor: pointer;">
                <input type="checkbox" id="showBqDateCheckbox" onchange="toggleBqDateDisplay()" style="margin-right: 5px; cursor: pointer;">
                <span>Show BQ Date</span>
            </label>
            <button onclick="history.back()" class="btn btn-secondary ml-2">Back</button>
        </div>
    </div>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const showBqDateCheckbox = document.getElementById('showBqDateCheckbox');
            const bqDateDisplays = document.querySelectorAll('.bq-date-display');
            if (showBqDateCheckbox && bqDateDisplays.length > 0) {
                const savedPreference = localStorage.getItem('showBqDate_{{ $quotation->quotation_no }}');
                if (savedPreference === 'true') {
                    showBqDateCheckbox.checked = true;
                    bqDateDisplays.forEach(el => el.style.display = 'inline');
                } else {
                    showBqDateCheckbox.checked = false;
                    bqDateDisplays.forEach(el => el.style.display = 'none');
                }
            }
        });
        function toggleBqDateDisplay() {
            const checkbox = document.getElementById('showBqDateCheckbox');
            const bqDateDisplays = document.querySelectorAll('.bq-date-display');
            if (checkbox && bqDateDisplays.length > 0) {
                if (checkbox.checked) {
                    bqDateDisplays.forEach(el => el.style.display = 'inline');
                    localStorage.setItem('showBqDate_{{ $quotation->quotation_no }}', 'true');
                } else {
                    bqDateDisplays.forEach(el => el.style.display = 'none');
                    localStorage.setItem('showBqDate_{{ $quotation->quotation_no }}', 'false');
                }
            }
        }
    </script>
    <style>
        @media print {
            .no-print { display: none !important; }
            .bq-date-display[style*="display: inline"],
            .bq-date-display[style*="display:inline"] {
                display: inline !important;
                visibility: visible !important;
            }
            .bq-date-display[style*="display: none"],
            .bq-date-display[style*="display:none"] {
                display: none !important;
            }
            
            /* Format 3: Add left and right margins */
            body {
                margin: 0 !important;
                padding: 0 !important;
            }
            
            .quotation-container {
                margin: 0 auto !important;
                padding: 5px 15px !important;
                box-shadow: none !important;
            }
        }
    </style>
</body>
</html>

@elseif($format == 4)
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Budgetary Quotation</title>
    <style>
        body {
            font-family: 'Trebuchet MS', 'Lucida Sans Unicode', 'Lucida Grande', sans-serif;
            margin: 0;
            padding: 0;
            background-color: #f8f9fa;
        }
        
        .quotation-container {
            max-width: 900px;
            margin: 0px auto;
            background-color: #ffffff;
            padding: 5px;
            border-radius: 10px;
            box-shadow: 0px 0px 15px rgba(0, 0, 0, 0.1);
            position: relative;
        }

        header {
            text-align: center;
            margin-bottom: 20px;
            color: #0056b3;
        }

        .logo {
            text-align: center;
            margin-bottom: 10px;
        }

        .logo img {
            max-width: 150px;
            height: auto;
        }

        h1 {
            font-size: 28px;
            margin: 0;
            color: var(--company-color);
            text-transform: uppercase;
        }

        .company-details {
            margin-top: 10px;
        }

        .company-details p {
            color: #555555;
        }

        h2 {
            font-size: 22px;
            color: var(--company-color);
            margin-top: 20px;
            border-bottom: 2px solid var(--company-color);
            padding-bottom: 5px;
        }

        .client-details, .quotation-details {
            margin-bottom: 20px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }

        table th {
            background-color: var(--company-color);
            color: #ffffff;
            padding: 10px;
            border: 1px solid #ddd;
        }

        table td {
            padding: 10px;
            border: 1px solid #ddd;
            color: #333333;
        }

        .gst, .total {
            font-size: 18px;
            color: #333333;
            margin-top: 10px;
        }

        .total p, .gst p {
            margin: 5px 0;
        }

        .total p span, .gst p span {
            font-weight: bold;
        }

        footer {
            text-align: center;
            margin-top: 30px;
            font-size: 14px;
            color: #777777;
        }

        footer p {
            margin: 5px 0;
        }

        footer p strong {
            color: var(--company-color);
        }

        :root {
        --company-color: {{ optional($global_data)->color }};
        }

    @media print {
        body {
            background-color: #f8f9fa !important;
        }
        .quotation-container {
            background-color: #ffffff !important;
            box-shadow: none !important;
        }
        table th {
            background-color: var(--company-color) !important;
            -webkit-print-color-adjust: exact;
        }
        table td, .gst, .total {
            color: #333333 !important;
            -webkit-print-color-adjust: exact;
        }
    }
    </style>
</head>
<body>
    <div class="quotation-container">
        <header>
            <h1>Budgetary Quotation</h1>
            <div class="company-details">
                <p><b style="font-size:20px;"> {{ formatTitleCase($company->company_name) }}</b></p>
                <p><strong>Address:</strong>
                        {{ formatTitleCase($company->address) }}
                        {{ formatTitleCase($company->designation) }}
                        {{ $company->pin_code }}
                    </p>
                <p>GST NO : {{ $company->gst_number }}</p>
                <p style="text-align:right;padding-right:20%;"><strong>Date:</strong> <span class="bq-date-display" style="display: none;">{{ $bqDateToShow ?? '' }}</span>{{ !empty($inquiry_no) ? ' | Inquiry No: ' . $inquiry_no : '' }}{{ !empty($inquiry_date) ? ' | Inquiry Date: ' . (is_string($inquiry_date) ? \Carbon\Carbon::parse($inquiry_date)->format('d-m-Y') : $inquiry_date) : '' }}</p>
            </div>
        </header>

        <section class="client-details">
            <h2>Client Details</h2>
            <p><strong>Name:</strong> {{ formatTitleCase($quotation->company_name) }}</p>
            <p><strong></strong>
                    {!! nl2br(e(formatTitleCase($client->address))) !!}
                        {{ formatTitleCase($client->designation) }}
                        {{ $client->pin_code }}
                    </p>
        </section>

        <section class="quotation-details">
            <h2>Quotation Details</h2>
            <table>
                <thead>
                    <tr>
                        <th>Description</th>
                        <th>HSN</th>
                        <th>Quantity</th>
                        <th>Rate</th>
                        <th>Total</th>
                    </tr>
                </thead>
                <tbody>
                    @php 
                        $serial_number = 1;
                        $amount = 0;
                        $gst_amount = 0;
                        $hsn = '';
                    @endphp
                    
                    @foreach($items as $item)
                        @php
                            $lastSp = $item->selling_price;
                            $newSp = $lastSp + ($percentage * $lastSp)/100;
                            $quantity = $item->quantity;
                            $newAmount = $newSp * $quantity;
                            $amount += $newAmount;
                            $gst_amount += $item->igst + $item->cgst + $item->sgst;
                            
                            $hsn_gst = $item->hsn;
                            $part = explode('-', $hsn_gst);
                            $hsn = end($part);
                        @endphp
                        <tr>
                            <td style="text-align: justify;">{{ formatTitleCase($item->description) }}</td>
                            <td style="text-align: justify;">{{ explode('-', $item->hsn)[0] }}</td>
                            <td style="text-align:center;">{{ $item->quantity }}</td>
                            <td style="text-align: right;">{{ number_format($newSp, 2) }}</td>
                            <td style="text-align: right;">{{ number_format($newAmount, 2) }}</td>
                        </tr>
                    @endforeach
                    
                    @php
                        $finalGst = $gst_amount + ($gst_amount * $percentage)/100;
                        $grandTotal = round($amount + $finalGst, 2);
                    @endphp
                </tbody>
            </table>

            <div class="gst">
                <p><span>Subtotal:</span> {{ number_format($amount, 2) }}</p>
                <p><span>GST ({{ $hsn }}%):</span> {{ number_format($finalGst, 2) }}</p>
            </div>

            <div class="total">
                <p><span>Total Amount (Including GST):</span> {{ number_format($grandTotal, 2) }}</p>
            </div>
        </section>

        <footer>
            <p><strong>Terms and Conditions:</strong> This is a budgetary quotation and subject to change. Valid for {{$quotation->validity}} days, Delivery will be made within {{$quotation->delivery_days}} Days, Jusrisdiction is under {{ formatTitleCase($client->designation) }} and Payment to be made within 45 Days</p>
        </footer>
    </div>
    <div class="no-print" style="position: fixed; bottom: 20px; right: 20px; z-index: 1000; background: white; padding: 15px; border-radius: 8px; box-shadow: 0 2px 10px rgba(0,0,0,0.2);">
        <div class="d-flex align-items-center">
            <button onclick="window.print()" class="btn btn-success mr-2">Print</button>
            <label class="d-flex align-items-center" style="margin: 0; cursor: pointer;">
                <input type="checkbox" id="showBqDateCheckbox" onchange="toggleBqDateDisplay()" style="margin-right: 5px; cursor: pointer;">
                <span>Show BQ Date</span>
            </label>
            <button onclick="history.back()" class="btn btn-secondary ml-2">Back</button>
        </div>
    </div>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const showBqDateCheckbox = document.getElementById('showBqDateCheckbox');
            const bqDateDisplays = document.querySelectorAll('.bq-date-display');
            if (showBqDateCheckbox && bqDateDisplays.length > 0) {
                const savedPreference = localStorage.getItem('showBqDate_{{ $quotation->quotation_no }}');
                if (savedPreference === 'true') {
                    showBqDateCheckbox.checked = true;
                    bqDateDisplays.forEach(el => el.style.display = 'inline');
                } else {
                    showBqDateCheckbox.checked = false;
                    bqDateDisplays.forEach(el => el.style.display = 'none');
                }
            }
        });
        function toggleBqDateDisplay() {
            const checkbox = document.getElementById('showBqDateCheckbox');
            const bqDateDisplays = document.querySelectorAll('.bq-date-display');
            if (checkbox && bqDateDisplays.length > 0) {
                if (checkbox.checked) {
                    bqDateDisplays.forEach(el => el.style.display = 'inline');
                    localStorage.setItem('showBqDate_{{ $quotation->quotation_no }}', 'true');
                } else {
                    bqDateDisplays.forEach(el => el.style.display = 'none');
                    localStorage.setItem('showBqDate_{{ $quotation->quotation_no }}', 'false');
                }
            }
        }
    </script>
    <style>
        @media print {
            .no-print { display: none !important; }
            .bq-date-display[style*="display: inline"],
            .bq-date-display[style*="display:inline"] {
                display: inline !important;
                visibility: visible !important;
            }
            .bq-date-display[style*="display: none"],
            .bq-date-display[style*="display:none"] {
                display: none !important;
            }
            
            /* Format 4: Add top, left, and right margins */
            body {
                margin: 0 !important;
                padding: 10px 0 0 0 !important;
            }
            
            .quotation-container {
                margin: 0 auto !important;
                padding: 10px 15px !important;
                box-shadow: none !important;
            }
        }
    </style>
</body>
</html>

@elseif($format == 5)
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Invoice</title>
    <style>
        @media print {
            body {
                background-color: #f4f4f4 !important;
                -webkit-print-color-adjust: exact;
                print-color-adjust: exact;
            }

            .invoice-container {
                background-color: #fff !important;
                box-shadow: none;
            }

                

            .invoice-body th {
                background-color: var(--company-color) !important;
                color: #fff !important;
            }

            .invoice-body tr:nth-child(even) {
                background-color: #f9f9f9 !important;
            }
        }

        body {
            font-family: 'Cambria', 'Times New Roman', serif;
            margin: 0;
            padding: 0;
            background-color: #f4f4f4;
        }
        
        .invoice-container {
            max-width: 800px;
            margin: 0px auto;
            background-color: #fff;
            padding: 10px;
            border-radius: 10px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
        }
        
        .invoice-header {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            border-bottom: 2px solid #3498db;
            padding-bottom: 20px;
        }
        
        .invoice-header img {
            max-width: 120px;
        }
        
        .company-details {
            text-align: left;
        }
        
        .company-details h1 {
            margin: 0;
            color: #3498db;
            font-family: 'Franklin Gothic Medium', 'Arial Narrow', Arial, sans-serif;
        }
        
        .company-details p {
            color: #7f8c8d;
            font-size: 14px;
            margin: 5px 0;
        }
        
        .invoice-info {
            text-align: right;
        }
        
        .invoice-info p {
            margin: 5px 0;
            color: #2c3e50;
            font-size: 14px;
        }
        
        .invoice-body {
            margin-top: 30px;
            font-family: 'Cambria', 'Times New Roman', serif;
        }
        
        .invoice-body h2 {
            color: #34495e;
            border-bottom: 2px solid #3498db;
            padding-bottom: 10px;
            font-family: 'Franklin Gothic Medium', 'Arial Narrow', Arial, sans-serif;
        }
        
        .invoice-body table {
            width: 100%;
            margin-top: 20px;
            border-collapse: collapse;
        }
        
        .invoice-body th, .invoice-body td {
            padding: 15px;
            text-align: left;
            border-bottom: 1px solid #ddd;
            font-family: 'Cambria', 'Times New Roman', serif;
        }
        :root {
        --company-color: {{ optional($global_data)->color }};
        }
        .invoice-body th {
            background-color: var(--company-color);
            color: #fff;
        }
        
        .invoice-body td {
            color: #2c3e50;
        }
        
        .invoice-body tr:nth-child(even) {
            background-color: #f9f9f9;
        }
        
        .total-row, .gst-row, .grand-total-row {
            font-weight: bold;
            color: #e74c3c;
        }
        
        .invoice-footer {
            text-align: right;
            margin-top: 30px;
            color: #7f8c8d;
            font-family: 'Cambria', 'Times New Roman', serif;
        }
        
        .invoice-footer p {
            margin: 0;
        }
    </style>
</head>
<body>

    <div class="invoice-container">
        <div class="invoice-header">
            <div class="company-details">
                <h1 style="color:var(--company-color)">{{ $company->company_name }}</h1>
                <h3 style="padding-bottom:10px; margin:0px; color:var(--company-color)">GST : {{ $company->gst_number }}</h3>
                <p>
                <p><strong>Address:</strong><br>
                    {!! nl2br(e($company->address)) !!}
                        {{ $company->designation }}
                        {{ $company->state_name }}
                        {{ $company->pin_code }}
                    </p>
                    <!-- <p><strong></strong> {{ nl2br($company->address) }}</p> -->
                    <!-- <p><strong></strong> {{ $company->designation . ' ' . strtoupper($company->state_name) . ' ' . $company->pin_code }}</p> -->
                </p>
                <h3 style="text-align:center; margin-left:70%; color:var(--company-color);"><B><u>QUOTATION</u></B></h3>
            </div>

            <div class="invoice-info">
                <img style="height:100px; width:100px; " src="{{ asset('storage/' . $global_data->logo) }}" alt="Company Logo">
                <p style="margin-right:32px;"><b>Quotation No:</b>299</p>
                <p style="margin-right:55px;"><b>Date:</b> <span class="bq-date-display" style="display: none;">{{ $bqDateToShow ?? '' }}</span>{{ !empty($inquiry_no) ? ' | Inquiry No: ' . $inquiry_no : '' }}{{ !empty($inquiry_date) ? ' | Inquiry Date: ' . (is_string($inquiry_date) ? \Carbon\Carbon::parse($inquiry_date)->format('d-m-Y') : $inquiry_date) : '' }}</p>
            </div>
        </div>

        <div class="invoice-body">
            <h4>SUBJECT: <b><u>{{ $project_name }}</u></b></h4>
            <table>
                <thead>
                    <tr>
                        <th>SRN</th>
                        <th>Item</th>
                        <th>HSN</th>
                        <th>Denom</th>
                        <th>Quantity</th>
                        <th style="text-align:center;">Rate</th>
                        <th>Total</th>
                    </tr>
                </thead>
                <tbody>
                    @php 
                        $serial_number = 1;
                        $amount = 0;
                        $gst_amount = 0;
                    @endphp
                    
                    @foreach($items as $item)
                        @php
                            $lastSp = $item->selling_price;
                            $newSp = $lastSp + ($percentage * $lastSp)/100;
                            $quantity = $item->quantity;
                            $newAmount = $newSp * $quantity;
                            $amount += $newAmount;
                            $gst_amount += $item->igst + $item->cgst + $item->sgst;

                            $hsn_gst = $item->hsn;
                            $part = explode('-', $hsn_gst);
                            $hsn = end($part);
                        @endphp
                        <tr>
                            <td style="width:50px;">{{ $serial_number++ }}</td>
                            <td style="text-align: justify;">{{ $item->description }}</td>
                            <td style="text-align: justify;">{{ explode('-', $item->hsn)[0] }}</td>
                            <td style="text-align:center;">{{ $item->denom }}</td>
                            <td style="text-align:center;">{{ $item->quantity }}</td>
                            <td style="text-align: center;">{{ number_format($newSp, 2) }}</td>
                            <td style="text-align: right;">{{ number_format($newAmount, 2) }}</td>
                        </tr>
                    @endforeach
                    
                    @php
                        $finalGst = $gst_amount + ($gst_amount * $percentage)/100;
                        $grandTotal = round(($amount + $finalGst), 2);
                    @endphp
                    
                    <tr class="total-row">
                        <td colspan="6" style="text-align:right;">Total:</td>
                        <td>{{ number_format($amount, 2) }}</td>
                    </tr>
                    <tr class="gst-row">
                        <td colspan="6" style="text-align:right;">{{ $hsn}}% GST:</td>
                        <td>{{ number_format($finalGst, 2) }}</td>
                    </tr>
                    <tr class="grand-total-row">
                        <td colspan="6" style="text-align:right;">Grand Total:</td>
                        <td>{{ number_format($grandTotal, 2) }}</td>
                    </tr>
                </tbody>
            </table>
        </div>

        <div class="invoice-footer">
            <p>Validity = {{$quotation->validity}} Days ; Delivery = {{$quotation->delivery_days}} Days; Payment = 45 Days; Jusrisdiction = {{$client->designation}}</p>
            <p>We are always available for your queries......</p>
        </div>
    </div>
    <div class="no-print" style="position: fixed; bottom: 20px; right: 20px; z-index: 1000; background: white; padding: 15px; border-radius: 8px; box-shadow: 0 2px 10px rgba(0,0,0,0.2);">
        <div class="d-flex align-items-center">
            <button onclick="window.print()" class="btn btn-success mr-2">Print</button>
            <label class="d-flex align-items-center" style="margin: 0; cursor: pointer;">
                <input type="checkbox" id="showBqDateCheckbox" onchange="toggleBqDateDisplay()" style="margin-right: 5px; cursor: pointer;">
                <span>Show BQ Date</span>
            </label>
            <button onclick="history.back()" class="btn btn-secondary ml-2">Back</button>
        </div>
    </div>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const showBqDateCheckbox = document.getElementById('showBqDateCheckbox');
            const bqDateDisplays = document.querySelectorAll('.bq-date-display');
            if (showBqDateCheckbox && bqDateDisplays.length > 0) {
                const savedPreference = localStorage.getItem('showBqDate_{{ $quotation->quotation_no }}');
                if (savedPreference === 'true') {
                    showBqDateCheckbox.checked = true;
                    bqDateDisplays.forEach(el => el.style.display = 'inline');
                } else {
                    showBqDateCheckbox.checked = false;
                    bqDateDisplays.forEach(el => el.style.display = 'none');
                }
            }
        });
        function toggleBqDateDisplay() {
            const checkbox = document.getElementById('showBqDateCheckbox');
            const bqDateDisplays = document.querySelectorAll('.bq-date-display');
            if (checkbox && bqDateDisplays.length > 0) {
                if (checkbox.checked) {
                    bqDateDisplays.forEach(el => el.style.display = 'inline');
                    localStorage.setItem('showBqDate_{{ $quotation->quotation_no }}', 'true');
                } else {
                    bqDateDisplays.forEach(el => el.style.display = 'none');
                    localStorage.setItem('showBqDate_{{ $quotation->quotation_no }}', 'false');
                }
            }
        }
    </script>
    <style>
        @media print {
            .no-print { display: none !important; }
            .bq-date-display[style*="display: inline"],
            .bq-date-display[style*="display:inline"] {
                display: inline !important;
                visibility: visible !important;
            }
            .bq-date-display[style*="display: none"],
            .bq-date-display[style*="display:none"] {
                display: none !important;
            }
            
            /* Format 5: Add top, left, and right margins */
            body {
                margin: 0 !important;
                padding: 10px 0 0 0 !important;
            }
            
            .invoice-container {
                margin: 0 auto !important;
                padding: 10px 30px !important;
                box-shadow: none !important;
            }
        }
    </style>
</body>
</html>








@elseif($format == 6)


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Quotation</title>
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            margin: 0;
            padding: 0;
            background-color: #f7f9fb;
        }

        :root {
            --company-color: {{ optional($global_data)->color ?? '#3498db' }};
        }

        .quotation-container {
            max-width: 850px;
            margin: 20px auto;
            background: #fff;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 3px 15px rgba(0,0,0,0.15);
        }

        /* HEADER */
        .quotation-header {
            background: var(--company-color);
            color: #fff;
            display: flex;
            justify-content: space-between;
            padding: 20px;
        }
        .quotation-header h1 {
            margin: 0;
            font-size: 28px;
        }
        .quotation-header img {
            height: 80px;
            width: 80px;
            border-radius: 8px;
            object-fit: contain;
            background: #fff;
            padding: 5px;
        }

        /* DETAILS */
        .company-details {
            padding: 20px;
            font-size: 14px;
            color: #333;
        }
        .company-details strong {
            color: var(--company-color);
        }

        /* QUOTATION INFO */
        .quotation-info {
            background: #ecf5ff;
            padding: 15px 20px;
            border-left: 5px solid var(--company-color);
            margin: 0 20px;
            border-radius: 8px;
        }
        .quotation-info p {
            margin: 5px 0;
            font-size: 14px;
        }

        /* ITEMS TABLE */
        .items-table {
            width: 100%;
            border-collapse: collapse;
            margin: 20px;
        }
        .items-table th, .items-table td {
            border: 1px solid #ddd;
            padding: 12px;
            font-size: 14px;
        }
        .items-table th {
            background: var(--company-color);
            color: #fff;
            text-align: center;
        }
        .items-table tr:nth-child(even) {
            background: #f9f9f9;
        }
        .items-table td {
            text-align: center;
        }
        .items-table td:nth-child(2) {
            text-align: left;
        }

        /* TOTALS */
        .totals {
            text-align: right;
            margin: 20px;
        }
        .totals div {
            padding: 8px 15px;
            font-weight: bold;
            border-radius: 6px;
            margin-top: 8px;
        }
        .totals .total { background: #f0f0f0; }
        .totals .gst { background: #fdecea; color: #c0392b; }
        .totals .grand-total { background: var(--company-color); color: #fff; }

        /* FOOTER */
        .quotation-footer {
            background: #f7f9fb;
            padding: 15px;
            text-align: center;
            font-size: 13px;
            color: #555;
            border-top: 1px solid #ddd;
        }

        /* PRINT FIX */
        @media print {
            body { 
                background: #fff !important; 
                -webkit-print-color-adjust: exact !important;
                print-color-adjust: exact !important;
            }
            .quotation-container { 
                box-shadow: none; 
                border-radius: 0; 
            }
            .quotation-header, 
            .items-table th, 
            .totals .grand-total { 
                -webkit-print-color-adjust: exact !important; 
                print-color-adjust: exact !important; 
            }
        }
    </style>
</head>
<body>
    <div class="quotation-container">
        <!-- HEADER -->
        <div class="quotation-header">
            <div>
                <h1>{{ $company->company_name }}</h1>
                <p>GST: {{ $company->gst_number }}</p>
                <p><strong>Company Address:</strong><br>
                {!! nl2br(e($company->address)) !!}, {{ $company->designation }}, {{ $company->state_name }} - {{ $company->pin_code }}
            </p>
            </div>
            <div>
                <img src="{{ asset('storage/' . $global_data->logo) }}" alt="Logo">
            </div>
        </div>

        <!-- COMPANY DETAILS (TOP) -->
        <!-- <div class="company-details">
            <p><strong>Company Address:</strong><br>
                {!! nl2br(e($company->address)) !!}, {{ $company->designation }}, {{ $company->state_name }} - {{ $company->pin_code }}
            </p>
            <p><strong>Company GST:</strong> {{ $company->gst_number }}</p>
        </div> -->

        <!-- CLIENT DETAILS -->
        <div class="company-details">
            <p><strong>Client Name:</strong> {{ $client->company_name }}</p>
            <p><strong>Client Address:</strong><br>
                {!! nl2br(e($client->address)) !!}, {{ $client->state_name }} - {{ $client->pin_code }}
            </p>
            <!-- <p><strong>Client GST:</strong> {{ $client->gst_number }}</p> -->
        </div>

        <!-- QUOTATION INFO -->
        <div class="quotation-info">
            <p><strong>Quotation No:</strong> 299</p>
            <p><strong>Date:</strong> <span class="bq-date-display" style="display: none;">{{ $bqDateToShow ?? '' }}</span>{{ !empty($inquiry_no) ? ' | Inquiry No: ' . $inquiry_no : '' }}{{ !empty($inquiry_date) ? ' | Inquiry Date: ' . (is_string($inquiry_date) ? \Carbon\Carbon::parse($inquiry_date)->format('d-m-Y') : $inquiry_date) : '' }}</p>
            <p><strong>Quotation For:</strong> {{ $project_name }}</p>
        </div>

        <!-- ITEMS TABLE -->
        <table class="items-table">
            <thead>
                <tr>
                    <th>SRN</th>
                    <th>Item</th>
                    <th>Denom</th>
                    <th>HSN Code</th>
                    <th>Qty</th>
                    <th>Rate</th>
                    <th>Total</th>
                </tr>
            </thead>
            <tbody>
                @php 
                    $serial_number = 1;
                    $amount = 0;
                    $gst_amount = 0;
                @endphp
                @foreach($items as $item)
                    @php
                        $lastSp = $item->selling_price;
                        $newSp = $lastSp + ($percentage * $lastSp)/100;
                        $quantity = $item->quantity;
                        $newAmount = $newSp * $quantity;
                        $amount += $newAmount;
                        $gst_amount += $item->igst + $item->cgst + $item->sgst;
                    @endphp
                    <tr>
                        <td>{{ $serial_number++ }}</td>
                        <td>{{ $item->description }}</td>
                        <td>{{ $item->denom }}</td>
                        <td>{{ explode('-', $item->hsn)[0] }}</td>
                        <td>{{ $quantity }}</td>
                        <td>{{ number_format($newSp, 2) }}</td>
                        <td>{{ number_format($newAmount, 2) }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        <!-- TOTALS -->
        @php
            $finalGst = $gst_amount + ($gst_amount * $percentage)/100;
            $grandTotal = round(($amount + $finalGst), 2);
            $hsn_gst = $item->hsn;
            $part = explode('-', $hsn_gst);
            $hsn = end($part);
        @endphp
        <div class="totals">
            <div class="total">Total: {{ number_format($amount, 2) }}</div>
            <div class="gst">GST:({{ $hsn }}%) {{ number_format($finalGst, 2) }}</div>
            <div class="grand-total">Grand Total: {{ number_format($grandTotal, 2) }}</div>
        </div>

        <!-- FOOTER -->
        <div class="quotation-footer">
            <p>Validity = {{$quotation->validity}} Days ; Delivery = {{$quotation->delivery_days}} Days ; Payment = 45 Days ; Jurisdiction = {{$client->designation}}</p>
            <p>We are always available for your queries.</p>
        </div>
    </div>
    <div class="no-print" style="position: fixed; bottom: 20px; right: 20px; z-index: 1000; background: white; padding: 15px; border-radius: 8px; box-shadow: 0 2px 10px rgba(0,0,0,0.2);">
        <div class="d-flex align-items-center">
            <button onclick="window.print()" class="btn btn-success mr-2">Print</button>
            <label class="d-flex align-items-center" style="margin: 0; cursor: pointer;">
                <input type="checkbox" id="showBqDateCheckbox" onchange="toggleBqDateDisplay()" style="margin-right: 5px; cursor: pointer;">
                <span>Show BQ Date</span>
            </label>
            <button onclick="history.back()" class="btn btn-secondary ml-2">Back</button>
        </div>
    </div>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const showBqDateCheckbox = document.getElementById('showBqDateCheckbox');
            const bqDateDisplays = document.querySelectorAll('.bq-date-display');
            if (showBqDateCheckbox && bqDateDisplays.length > 0) {
                const savedPreference = localStorage.getItem('showBqDate_{{ $quotation->quotation_no }}');
                if (savedPreference === 'true') {
                    showBqDateCheckbox.checked = true;
                    bqDateDisplays.forEach(el => el.style.display = 'inline');
                } else {
                    showBqDateCheckbox.checked = false;
                    bqDateDisplays.forEach(el => el.style.display = 'none');
                }
            }
        });
        function toggleBqDateDisplay() {
            const checkbox = document.getElementById('showBqDateCheckbox');
            const bqDateDisplays = document.querySelectorAll('.bq-date-display');
            if (checkbox && bqDateDisplays.length > 0) {
                if (checkbox.checked) {
                    bqDateDisplays.forEach(el => el.style.display = 'inline');
                    localStorage.setItem('showBqDate_{{ $quotation->quotation_no }}', 'true');
                } else {
                    bqDateDisplays.forEach(el => el.style.display = 'none');
                    localStorage.setItem('showBqDate_{{ $quotation->quotation_no }}', 'false');
                }
            }
        }
    </script>
    <style>
        @media print {
            .no-print { display: none !important; }
            .bq-date-display[style*="display: inline"],
            .bq-date-display[style*="display:inline"] {
                display: inline !important;
                visibility: visible !important;
            }
            .bq-date-display[style*="display: none"],
            .bq-date-display[style*="display:none"] {
                display: none !important;
            }
            
            /* Format 6: Add left and right margins only */
            body {
                margin: 0 !important;
                padding: 0 !important;
            }
            
            .quotation-container {
                margin: 0 auto !important;
                padding: 0 15px !important;
                box-shadow: none !important;
            }
        }
    </style>
</body>
</html>




@elseif($format == 7)

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Professional Quotation</title>
    <style>
        @media print {
            body {
                background-color: #fff !important;
                -webkit-print-color-adjust: exact;
                print-color-adjust: exact;
            }
            .container {
                box-shadow: none;
                margin: 0;
                padding: 0;
            }
        }
        
        body {
            font-family: 'Palatino Linotype', 'Book Antiqua', Palatino, serif;
            margin: 0;
            padding: 20px;
            background-color: #f8f9fa;
            color: #333;
        }
        
        .container {
            max-width: 800px;
            margin: 0 auto;
            background: #fff;
            padding: 30px;
            border-radius: 8px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.1);
            border: 1px solid #e0e0e0;
        }
        
        .header {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            margin-bottom: 30px;
            padding-bottom: 20px;
            border-bottom: 2px solid #2c3e50;
        }
        
        .company-info {
            flex: 1;
        }
        
        .company-info h1 {
            color: #2c3e50;
            margin: 0 0 5px 0;
            font-size: 24px;
            font-family: 'Gill Sans', 'Gill Sans MT', Calibri, 'Trebuchet MS', sans-serif;
        }
        
        .company-details {
            color: #7f8c8d;
            font-size: 14px;
            line-height: 1.5;
        }
        
        .quotation-info {
            text-align: right;
        }
        
        .quotation-info h2 {
            color: #2c3e50;
            margin: 0 0 15px 0;
            font-size: 28px;
            text-transform: uppercase;
            font-family: 'Gill Sans', 'Gill Sans MT', Calibri, 'Trebuchet MS', sans-serif;
        }
        
        .quotation-details {
            font-size: 14px;
            color: #7f8c8d;
        }
        
        .quotation-details p {
            margin: 5px 0;
        }
        
        .logo-container {
            margin-bottom: 15px;
        }
        
        .logo-container img {
            max-height: 80px;
            width: auto;
        }
        
        .client-info {
            margin-bottom: 25px;
            padding: 15px;
            background-color: #f8f9fa;
            border-radius: 6px;
            border-left: 4px solid #2c3e50;
        }
        
        .client-info h3 {
            margin: 0 0 10px 0;
            color: #2c3e50;
            font-size: 16px;
            font-family: 'Gill Sans', 'Gill Sans MT', Calibri, 'Trebuchet MS', sans-serif;
        }
        
        .subject-section {
            margin-bottom: 20px;
        }
        
        .subject-section h3 {
            color: #2c3e50;
            margin: 0 0 10px 0;
            font-size: 18px;
            font-family: 'Gill Sans', 'Gill Sans MT', Calibri, 'Trebuchet MS', sans-serif;
        }
        
        .items-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 25px;
        }
        
        .items-table th {
            background-color: #2c3e50;
            color: #fff;
            padding: 12px 15px;
            text-align: left;
            font-weight: 600;
            font-family: 'Gill Sans', 'Gill Sans MT', Calibri, 'Trebuchet MS', sans-serif;
        }
        
        .items-table td {
            padding: 12px 15px;
            border-bottom: 1px solid #e0e0e0;
            font-family: 'Palatino Linotype', 'Book Antiqua', Palatino, serif;
        }
        
        .items-table tr:nth-child(even) {
            background-color: #f8f9fa;
        }
        
        .summary-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 25px;
        }
        
        .summary-table td {
            padding: 8px 15px;
            font-family: 'Palatino Linotype', 'Book Antiqua', Palatino, serif;
        }
        
        .summary-table .label {
            text-align: right;
            font-weight: 600;
            color: #2c3e50;
            font-family: 'Gill Sans', 'Gill Sans MT', Calibri, 'Trebuchet MS', sans-serif;
        }
        
        .summary-table .amount {
            text-align: right;
        }
        
        .total-row {
            font-weight: bold;
            border-top: 2px solid #e0e0e0;
        }
        
        .gst-row {
            color: #e74c3c;
        }
        
        .grand-total-row {
            font-weight: bold;
            color: #e74c3c;
            font-size: 16px;
            border-top: 2px solid #2c3e50;
            border-bottom: 2px solid #2c3e50;
        }
        
        .terms-conditions {
            margin-bottom: 25px;
            padding: 15px;
            background-color: #f8f9fa;
            border-radius: 6px;
        }
        
        .terms-conditions h3 {
            color: #2c3e50;
            margin: 0 0 10px 0;
            font-size: 16px;
            font-family: 'Gill Sans', 'Gill Sans MT', Calibri, 'Trebuchet MS', sans-serif;
        }
        
        .terms-list {
            margin: 0;
            padding-left: 20px;
            color: #7f8c8d;
        }
        
        .terms-list li {
            margin-bottom: 5px;
            font-size: 14px;
            font-family: 'Palatino Linotype', 'Book Antiqua', Palatino, serif;
        }
        
        .acceptance-section {
            margin-top: 30px;
            padding-top: 20px;
            border-top: 1px dashed #e0e0e0;
        }
        
        .acceptance-section h3 {
            color: #2c3e50;
            margin: 0 0 15px 0;
            font-size: 16px;
            font-family: 'Gill Sans', 'Gill Sans MT', Calibri, 'Trebuchet MS', sans-serif;
        }
        
        .signature-area {
            display: flex;
            justify-content: space-between;
            margin-top: 40px;
        }
        
        .signature-box {
            width: 45%;
            border-top: 1px solid #7f8c8d;
            padding-top: 10px;
            text-align: center;
            font-size: 14px;
            color: #7f8c8d;
            font-family: 'Palatino Linotype', 'Book Antiqua', Palatino, serif;
        }
        
        .footer {
            margin-top: 40px;
            text-align: center;
            color: #7f8c8d;
            font-size: 14px;
            padding-top: 20px;
            border-top: 1px solid #e0e0e0;
            font-family: 'Palatino Linotype', 'Book Antiqua', Palatino, serif;
        }
        
        .thank-you {
            font-style: italic;
            margin-top: 15px;
            color: #2c3e50;
            font-family: 'Gill Sans', 'Gill Sans MT', Calibri, 'Trebuchet MS', sans-serif;
        }
        
        .text-right {
            text-align: right;
        }
        
        .text-center {
            text-align: center;
        }
        
        .mb-0 {
            margin-bottom: 0;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <div class="company-info">
                <h1>{{ formatTitleCase($company->company_name) }}</h1>
                <div class="company-details">
                    <p>{!! nl2br(e(formatTitleCase($company->address))) !!}<br>
                    {{ formatTitleCase($company->designation) }}, {{ formatTitleCase($company->state_name) }} - {{ $company->pin_code }}<br>
                    <strong>GST:</strong> {{ $company->gst_number }}</p>
                </div>
            </div>
            
            <div class="quotation-info">
                <div class="logo-container">
                    <img src="{{ asset('storage/' . $global_data->logo) }}" alt="Company Logo">
                </div>
                <h2>QUOTATION</h2>
                <div class="quotation-details">
                <p><strong>Quotation No:</strong> {{ rand(100, 2000) }}</p>
                    <p><strong>Date:</strong> <span class="bq-date-display" style="display: none;">{{ $bqDateToShow ?? '' }}</span>{{ !empty($inquiry_no) ? ' | Inquiry No: ' . $inquiry_no : '' }}{{ !empty($inquiry_date) ? ' | Inquiry Date: ' . (is_string($inquiry_date) ? \Carbon\Carbon::parse($inquiry_date)->format('d-m-Y') : $inquiry_date) : '' }}</p>
                </div>
            </div>
        </div>
        
        <div class="client-info">
            <h3>TO:</h3>
            <p>{{ formatTitleCase($quotation->company_name) }}<br>
            {!! nl2br(e(formatTitleCase($client->address))) !!}<br>
            {{ formatTitleCase($client->designation) }} {{ $client->pin_code }} <br>
            
        </div>
        
        <div class="subject-section">
            <h3>Work Description: <u>{{ formatTitleCase($project_name) }}</u></h3>
        </div>
        
        <table class="items-table">
            <thead>
                <tr>
                    <th>SR No</th>
                    <th>Item Description</th>
                    <th>Denom</th>
                    <th>HSN</th>
                    <th>Qty</th>
                    <th>Rate (₹)</th>
                    <th>Amount (₹)</th>
                </tr>
            </thead>
            <tbody>
                @php 
                    $serial_number = 1;
                    $amount = 0;
                    $gst_amount = 0;
                @endphp
                
                @foreach($items as $item)
                    @php
                        $lastSp = $item->selling_price;
                        $newSp = $lastSp + ($percentage * $lastSp)/100;
                        $quantity = $item->quantity;
                        $newAmount = $newSp * $quantity;
                        $amount += $newAmount;
                        $gst_amount += $item->igst + $item->cgst + $item->sgst;
                    @endphp
                    <tr>
                        <td>{{ $serial_number++ }}</td>
                        <td>{{ formatTitleCase($item->description) }}</td>
                        <td class="text-center">{{ formatTitleCase($item->denom) }}</td>
                        <td style="text-align: justify;">{{ explode('-', $item->hsn)[0] }}</td>
                        <td class="text-center">{{ $item->quantity }}</td>
                        <td class="text-right">{{ number_format($newSp, 2) }}</td>
                        <td class="text-right">{{ number_format($newAmount, 2) }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        @php
            $finalGst = $gst_amount + ($gst_amount * $percentage)/100;
            $grandTotal = round(($amount + $finalGst), 2);
        @endphp
        
        <table class="summary-table">
            <tr class="total-row">
                <td colspan="4" class="label">Subtotal:</td>
                <td colspan="2" class="amount">{{ number_format($amount, 2) }}</td>
            </tr>
            <tr class="gst-row">
                <td colspan="4" class="label">GST:</td>
                <td colspan="2" class="amount">{{ number_format($finalGst, 2) }}</td>
            </tr>
            <tr class="grand-total-row">
                <td colspan="4" class="label">GRAND TOTAL:</td>
                <td colspan="2" class="amount">₹{{ number_format($grandTotal, 2) }}</td>
            </tr>
        </table>
        
        <div class="terms-conditions">
            <h3>Terms & Conditions:</h3>
            <ul class="terms-list">
                <li>Quotation Validity: {{$quotation->validity}} Days from date of issue</li>
                <li>Delivery Time: {{$quotation->delivery_days}} Days from order confirmation</li>
                <li>Payment Terms: 45 Days from invoice date</li>
                <li>Jurisdiction: {{ formatTitleCase($client->designation) }}</li>
                <li>Prices subject to change without prior notice</li>
                <li>Terms of payment: Advance 50%, Balance before delivery</li>
            </ul>
        </div>
        
        
        
        <div class="footer">
            <p>Thank you for your business! We look forward to serving you.</p>
            <p class="thank-you">We are always available for your queries. Please contact us for any clarification.</p>
            <p class="mb-0"><strong>Phone:</strong> {{$company->mobile_no}} | <strong>Email:</strong> {{$company->email_id}} </p>
        </div>
    </div>
    <div class="no-print" style="position: fixed; bottom: 20px; right: 20px; z-index: 1000; background: white; padding: 15px; border-radius: 8px; box-shadow: 0 2px 10px rgba(0,0,0,0.2);">
        <div class="d-flex align-items-center">
            <button onclick="window.print()" class="btn btn-success mr-2">Print</button>
            <label class="d-flex align-items-center" style="margin: 0; cursor: pointer;">
                <input type="checkbox" id="showBqDateCheckbox" onchange="toggleBqDateDisplay()" style="margin-right: 5px; cursor: pointer;">
                <span>Show BQ Date</span>
            </label>
            <button onclick="history.back()" class="btn btn-secondary ml-2">Back</button>
        </div>
    </div>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const showBqDateCheckbox = document.getElementById('showBqDateCheckbox');
            const bqDateDisplays = document.querySelectorAll('.bq-date-display');
            if (showBqDateCheckbox && bqDateDisplays.length > 0) {
                const savedPreference = localStorage.getItem('showBqDate_{{ $quotation->quotation_no }}');
                if (savedPreference === 'true') {
                    showBqDateCheckbox.checked = true;
                    bqDateDisplays.forEach(el => el.style.display = 'inline');
                } else {
                    showBqDateCheckbox.checked = false;
                    bqDateDisplays.forEach(el => el.style.display = 'none');
                }
            }
        });
        function toggleBqDateDisplay() {
            const checkbox = document.getElementById('showBqDateCheckbox');
            const bqDateDisplays = document.querySelectorAll('.bq-date-display');
            if (checkbox && bqDateDisplays.length > 0) {
                if (checkbox.checked) {
                    bqDateDisplays.forEach(el => el.style.display = 'inline');
                    localStorage.setItem('showBqDate_{{ $quotation->quotation_no }}', 'true');
                } else {
                    bqDateDisplays.forEach(el => el.style.display = 'none');
                    localStorage.setItem('showBqDate_{{ $quotation->quotation_no }}', 'false');
                }
            }
        }
    </script>
    <style>
        @media print {
            .no-print { display: none !important; }
            .bq-date-display[style*="display: inline"],
            .bq-date-display[style*="display:inline"] {
                display: inline !important;
                visibility: visible !important;
            }
            .bq-date-display[style*="display: none"],
            .bq-date-display[style*="display:none"] {
                display: none !important;
            }
        }
    </style>
</body>
</html>




@elseif($format == 8)

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Quotation</title>
    <style>
        body {
            font-family: 'Candara', 'Calibri', 'Trebuchet MS', sans-serif;
            margin: 0;
            padding: 0;
            background: #f4f6f9;
        }

        :root {
            --company-color: {{ optional($global_data)->color ?? '#2c3e50' }};
        }

        .quotation-container {
            max-width: 900px;
            margin: 20px auto;
            background: #fff;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 4px 20px rgba(0,0,0,0.12);
        }

        /* HEADER */
        .header {
    text-align: center;
    padding: 25px;
    border-bottom: 4px solid var(--company-color);
}
.header h1 {
    margin: 0;
    color: var(--company-color);
    font-size: 28px;
}
.company-info {
    font-size: 14px;
    color: #555;
    margin-top: 10px;
}

        .header h1 {
            margin: 0;
            color: var(--company-color);
            font-size: 28px;
            font-family: 'Garamond', 'Times New Roman', serif;
        }
        .header img {
            height: 90px;
            width: 90px;
            object-fit: contain;
            border-radius: 8px;
        }
        .company-info {
            font-size: 14px;
            color: #555;
            margin-top: 10px;
        }

        /* CLIENT SECTION */
        .client-box {
            margin: 20px;
            padding: 15px 20px;
            border: 1px solid #ddd;
            border-left: 6px solid var(--company-color);
            border-radius: 8px;
            background: #f9fbfd;
        }
        .client-box h3 {
            margin-top: 0;
            margin-bottom: 10px;
            color: var(--company-color);
            font-family: 'Garamond', 'Times New Roman', serif;
            letter-spacing: 0.5px;
        }
        .client-box p {
            margin: 4px 0;
            font-size: 14px;
        }

        /* QUOTATION INFO */
        .quotation-info {
            display: flex;
            justify-content: space-between;
            background: var(--company-color);
            color: #fff;
            padding: 12px 20px;
            font-size: 14px;
        }

        .quotation-info p strong {
            font-family: 'Garamond', 'Times New Roman', serif;
            letter-spacing: 0.5px;
        }

        /* ITEMS TABLE */
        .items-table {
            width: 100%;
            border-collapse: collapse;
            margin: 20px;
        }
        .items-table th, .items-table td {
            border: 1px solid #e0e0e0;
            padding: 12px;
            font-size: 14px;
        }
        .items-table th {
            background: var(--company-color);
            color: #fff;
            text-align: center;
            font-family: 'Garamond', 'Times New Roman', serif;
            letter-spacing: 0.5px;
        }
        .items-table td {
            text-align: center;
        }
        .items-table td:nth-child(2) {
            text-align: left;
        }
        .items-table tr:nth-child(even) {
            background: #fafafa;
        }

        /* TOTALS */
        .totals {
            margin: 20px;
            text-align: right;
        }
        .totals div {
            font-size: 15px;
            padding: 8px 15px;
            margin: 5px 0;
            font-weight: bold;
            border-radius: 6px;
            display: inline-block;
            min-width: 200px;
            font-family: 'Garamond', 'Times New Roman', serif;
            letter-spacing: 0.4px;
        }
        .total { background: #f0f0f0; }
        .gst { background: #fdecea; color: #c0392b; }
        .grand-total { background: var(--company-color); color: #fff; }

        /* FOOTER */
        .footer {
            background: #f7f9fb;
            padding: 15px 20px;
            text-align: center;
            font-size: 13px;
            color: #555;
            border-top: 1px solid #ddd;
            font-family: 'Candara', 'Calibri', 'Trebuchet MS', sans-serif;
        }

        
        @media print {
    body { background: #fff; }
    .quotation-container { box-shadow: none; border-radius: 0; }

    /* Force backgrounds and colors */
    * {
        -webkit-print-color-adjust: exact !important; /* For Chrome/Safari */
        color-adjust: exact !important;               /* For Firefox */
        print-color-adjust: exact !important;         /* Modern browsers */
    }
}

    </style>
</head>
<body>
<div class="quotation-container">

    <!-- HEADER -->
<div class="header">
    <div class="company-header">
        <h1>{{ $company->company_name }}</h1>
        <div class="company-info">
            <p><strong>GST:</strong> {{ $company->gst_number }}</p>
            <p>{!! nl2br(e($company->address)) !!}, {{ $company->designation }}, {{ $company->state_name }} - {{ $company->pin_code }}</p>
        </div>
    </div>
</div>
    <!-- CLIENT DETAILS -->
    <div class="client-box">
        <h3>Quotation For</h3>
        <p><strong>{{ $client->name ?? 'Client Name' }}</strong></p>
        <p><strong>GST:</strong> {{ $client->gst_number ?? 'N/A' }}</p>
        <p>{!! nl2br(e($client->address ?? 'Client Address')) !!}</p>
    </div>

    <!-- QUOTATION INFO -->
    <div class="quotation-info">
        <p><strong>Quotation No:</strong> {{ rand(100, 2000) }}</p>
        <p><strong>Date:</strong> {{ now()->format('d-m-Y') }}</p>
        <p><strong>Subject:</strong> {{ $project_name }}</p>
    </div>

    <!-- ITEMS TABLE -->
    <table class="items-table">
        <thead>
            <tr>
                <th>SRN</th>
                <th>Item</th>
                <th>HSN</th>
                <th>Denom</th>
                <th>Qty</th>
                <th>Rate</th>
                <th>Total</th>
            </tr>
        </thead>
        <tbody>
            @php 
                $serial_number = 1;
                $amount = 0;
                $gst_amount = 0;
            @endphp
            @foreach($items as $item)
                @php
                    $lastSp = $item->selling_price;
                    $newSp = $lastSp + ($percentage * $lastSp)/100;
                    $quantity = $item->quantity;
                    $newAmount = $newSp * $quantity;
                    $amount += $newAmount;
                    $gst_amount += $item->igst + $item->cgst + $item->sgst;
                @endphp
                <tr>
                    <td>{{ $serial_number++ }}</td>
                    <td>{{ $item->description }}</td>
                    <td>{{ explode('-', $item->hsn)[0] }}</td>
                    <td>{{ $item->denom }}</td>
                    <td>{{ $quantity }}</td>
                    <td>{{ number_format($newSp, 2) }}</td>
                    <td>{{ number_format($newAmount, 2) }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <!-- TOTALS -->
    @php
        $finalGst = $gst_amount + ($gst_amount * $percentage)/100;
        $grandTotal = round(($amount + $finalGst), 2);
        $hsn_gst = $item->hsn;
        $part = explode('-', $hsn_gst);
        $hsn = end($part);
    @endphp
    <div class="totals">
        <div class="total">Total: {{ number_format($amount, 2) }}</div>
        <div class="gst">{{$hsn}}% GST: {{ number_format($finalGst, 2) }}</div>
        <div class="grand-total">Grand Total: {{ number_format($grandTotal, 2) }}</div>
    </div>

    <!-- FOOTER -->
    <div class="footer">
        <p>Validity = {{$quotation->validity}} Days ; Delivery in = {{$quotation->delivery_days}} Days ; Payment = 45 Days ; Jurisdiction = {{$client->designation}}</p>
        <p>We are always available for your queries.</p>
    </div>
</div>
    <div class="no-print" style="position: fixed; bottom: 20px; right: 20px; z-index: 1000; background: white; padding: 15px; border-radius: 8px; box-shadow: 0 2px 10px rgba(0,0,0,0.2);">
        <div class="d-flex align-items-center">
            <button onclick="window.print()" class="btn btn-success mr-2">Print</button>
            <label class="d-flex align-items-center" style="margin: 0; cursor: pointer;">
                <input type="checkbox" id="showBqDateCheckbox" onchange="toggleBqDateDisplay()" style="margin-right: 5px; cursor: pointer;">
                <span>Show BQ Date</span>
            </label>
            <button onclick="history.back()" class="btn btn-secondary ml-2">Back</button>
        </div>
    </div>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const showBqDateCheckbox = document.getElementById('showBqDateCheckbox');
            const bqDateDisplays = document.querySelectorAll('.bq-date-display');
            if (showBqDateCheckbox && bqDateDisplays.length > 0) {
                const savedPreference = localStorage.getItem('showBqDate_{{ $quotation->quotation_no }}');
                if (savedPreference === 'true') {
                    showBqDateCheckbox.checked = true;
                    bqDateDisplays.forEach(el => el.style.display = 'inline');
                } else {
                    showBqDateCheckbox.checked = false;
                    bqDateDisplays.forEach(el => el.style.display = 'none');
                }
            }
        });
        function toggleBqDateDisplay() {
            const checkbox = document.getElementById('showBqDateCheckbox');
            const bqDateDisplays = document.querySelectorAll('.bq-date-display');
            if (checkbox && bqDateDisplays.length > 0) {
                if (checkbox.checked) {
                    bqDateDisplays.forEach(el => el.style.display = 'inline');
                    localStorage.setItem('showBqDate_{{ $quotation->quotation_no }}', 'true');
                } else {
                    bqDateDisplays.forEach(el => el.style.display = 'none');
                    localStorage.setItem('showBqDate_{{ $quotation->quotation_no }}', 'false');
                }
            }
        }
    </script>
    <style>
        @media print {
            .no-print { display: none !important; }
            .bq-date-display[style*="display: inline"],
            .bq-date-display[style*="display:inline"] {
                display: inline !important;
                visibility: visible !important;
            }
            .bq-date-display[style*="display: none"],
            .bq-date-display[style*="display:none"] {
                display: none !important;
            }
            
            /* Format 8: Add left and right margins only */
            body {
                margin: 0 !important;
                padding: 0 !important;
            }
            
            .quotation-container {
                margin: 0 auto !important;
                padding: 0 15px !important;
                box-shadow: none !important;
            }
        }
    </style>
</body>
</html>




@elseif($format == 9)

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Professional Quotation</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root {
            --primary-color: #3498db;
            --secondary-color: #2c3e50;
            --accent-color: #e74c3c;
            --light-bg: #f8f9fa;
            --border-color: #e0e0e0;
            --text-color: #333;
            --text-light: #7f8c8d;
        }
        
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #f4f6f9;
            color: var(--text-color);
            line-height: 1.6;
            padding: 20px;
        }
        
        .quotation-container {
            max-width: 1000px;
            margin: 0 auto;
            background: white;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
        }
        
        .header {
            background: linear-gradient(135deg, var(--secondary-color) 0%, var(--primary-color) 100%);
            color: white;
            padding: 30px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        
        .company-info h1 {
            font-size: 28px;
            margin-bottom: 5px;
        }
        
        .company-details {
            font-size: 14px;
            opacity: 0.9;
        }
        
        .quotation-label {
            text-align: right;
        }
        
        .quotation-label h2 {
            font-size: 36px;
            margin-bottom: 10px;
            font-weight: 700;
        }
        
        /* CLIENT INFO SECTION ADDED */
        .client-info-section {
            display: flex;
            justify-content: space-between;
            padding: 25px 30px;
            background: #f8f9fa;
            border-bottom: 1px solid var(--border-color);
        }
        
        .client-details, .company-contact {
            flex: 1;
        }
        
        .client-details {
            border-right: 1px solid var(--border-color);
            padding-right: 30px;
        }
        
        .company-contact {
            padding-left: 30px;
        }
        
        .info-title {
            font-size: 16px;
            color: var(--primary-color);
            margin-bottom: 15px;
            display: flex;
            align-items: center;
        }
        
        .info-title i {
            margin-right: 10px;
            font-size: 18px;
        }
        
        .info-content {
            font-size: 14px;
        }
        
        .info-row {
            margin-bottom: 8px;
            display: flex;
        }
        
        .info-label {
            font-weight: 600;
            min-width: 100px;
            color: var(--secondary-color);
        }
        
        .info-value {
            color: var(--text-color);
        }
        
        .quotation-meta {
            background: var(--light-bg);
            padding: 20px 30px;
            display: flex;
            justify-content: space-between;
            border-bottom: 1px solid var(--border-color);
        }
        
        .meta-box {
            display: flex;
            align-items: center;
        }
        
        .meta-box i {
            margin-right: 10px;
            color: var(--primary-color);
            font-size: 20px;
        }
        
        .meta-content h4 {
            font-size: 14px;
            color: var(--text-light);
            margin-bottom: 5px;
        }
        
        .meta-content p {
            font-weight: 600;
            color: var(--secondary-color);
        }
        
        .content {
            padding: 30px;
        }
        
        .subject {
            margin-bottom: 25px;
            padding-bottom: 15px;
            border-bottom: 1px solid var(--border-color);
        }
        
        .subject h3 {
            font-size: 18px;
            color: var(--secondary-color);
        }
        
        .items-table {
            width: 100%;
            border-collapse: collapse;
            margin: 25px 0;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.05);
        }
        
        .items-table th {
            background-color: var(--primary-color);
            color: white;
            text-align: left;
            padding: 15px;
            font-weight: 600;
        }
        
        .items-table td {
            padding: 15px;
            border-bottom: 1px solid var(--border-color);
        }
        
        .items-table tr:nth-child(even) {
            background-color: var(--light-bg);
        }
        
        .items-table tr:last-child td {
            border-bottom: none;
        }
        
        .text-center {
            text-align: center;
        }
        
        .text-right {
            text-align: right;
        }
        
        .summary {
            background: var(--light-bg);
            padding: 20px;
            border-radius: 8px;
            margin: 30px 0;
        }
        
        .summary-row {
            display: flex;
            justify-content: space-between;
            padding: 10px 0;
            border-bottom: 1px dashed var(--border-color);
        }
        
        .summary-row:last-child {
            border-bottom: none;
        }
        
        .total {
            font-weight: 700;
            font-size: 18px;
        }
        
        .gst {
            color: var(--accent-color);
        }
        
        .grand-total {
            font-weight: 800;
            font-size: 22px;
            color: var(--accent-color);
        }
        
        .terms {
            margin: 30px 0;
            padding: 20px;
            background: var(--light-bg);
            border-radius: 8px;
        }
        
        .terms h3 {
            margin-bottom: 15px;
            color: var(--secondary-color);
            display: flex;
            align-items: center;
        }
        
        .terms h3 i {
            margin-right: 10px;
            color: var(--primary-color);
        }
        
        .terms-list {
            list-style-type: none;
        }
        
        .terms-list li {
            margin-bottom: 10px;
            padding-left: 25px;
            position: relative;
        }
        
        .terms-list li i {
            position: absolute;
            left: 0;
            color: var(--primary-color);
        }
        
        .footer {
            background: var(--secondary-color);
            color: white;
            padding: 20px 30px;
            text-align: center;
        }
        
        .contact-info {
            display: flex;
            justify-content: center;
            margin-bottom: 15px;
        }
        
        .contact-item {
            display: flex;
            align-items: center;
            margin: 0 15px;
        }
        
        .contact-item i {
            margin-right: 10px;
            color: var(--primary-color);
        }
        
        .thank-you {
            font-style: italic;
            opacity: 0.9;
            margin-top: 10px;
        }
        
        @media (max-width: 768px) {
            .header {
                flex-direction: column;
                text-align: center;
            }
            
            .quotation-label {
                text-align: center;
                margin-top: 20px;
            }
            
            .client-info-section {
                flex-direction: column;
            }
            
            .client-details {
                border-right: none;
                border-bottom: 1px solid var(--border-color);
                padding-right: 0;
                padding-bottom: 20px;
                margin-bottom: 20px;
            }
            
            .company-contact {
                padding-left: 0;
            }
            
            .quotation-meta {
                flex-direction: column;
            }
            
            .meta-box {
                margin-bottom: 15px;
            }
            
            .contact-info {
                flex-direction: column;
            }
            
            .contact-item {
                margin-bottom: 10px;
                justify-content: center;
            }
        }
        
        /* Print-specific styles */
        @media print {
            body {
                background: white;
                padding: 0;
                font-size: 12pt;
                color: black;
            }
            
            .quotation-container {
                box-shadow: none;
                border-radius: 0;
                max-width: 100%;
                margin: 0;
            }
            
            /* Force color visibility in print */
            .header {
                background: linear-gradient(135deg, var(--secondary-color) 0%, var(--primary-color) 100%) !important;
                color: white !important;
                -webkit-print-color-adjust: exact;
                print-color-adjust: exact;
            }
            
            .items-table th {
                background-color: var(--primary-color) !important;
                color: white !important;
                -webkit-print-color-adjust: exact;
                print-color-adjust: exact;
            }
            
            .items-table tr:nth-child(even) {
                background-color: var(--light-bg) !important;
                -webkit-print-color-adjust: exact;
                print-color-adjust: exact;
            }
            
            .summary {
                background: var(--light-bg) !important;
                -webkit-print-color-adjust: exact;
                print-color-adjust: exact;
            }
            
            .terms {
                background: var(--light-bg) !important;
                -webkit-print-color-adjust: exact;
                print-color-adjust: exact;
            }
            
            .footer {
                background: var(--secondary-color) !important;
                color: white !important;
                -webkit-print-color-adjust: exact;
                print-color-adjust: exact;
            }
            
            .gst, .grand-total {
                color: var(--accent-color) !important;
                -webkit-print-color-adjust: exact;
                print-color-adjust: exact;
            }
            
            /* Hide unnecessary elements for print */
            .meta-box i, .terms h3 i, .terms-list li i, .contact-item i {
                display: none !important;
            }
            
            /* Adjust spacing for print */
            .header, .content, .footer {
                padding: 15px;
            }
            
            .quotation-meta {
                padding: 10px 15px;
            }
            
            /* Ensure text is black for better print contrast */
            .company-details, .meta-content h4, .subject h3, 
            .terms h3, .terms-list li {
                color: black !important;
            }
            
            .meta-content p {
                color: var(--secondary-color) !important;
            }
            
            .info-title {
                color: var(--primary-color) !important;
            }
            
            .info-label {
                color: var(--secondary-color) !important;
            }
        }
    </style>
</head>
<body>
    <div class="quotation-container">
        <div class="header">
            <div class="company-info">
                <h1>{{$company->company_name}}</h1>
                <div class="company-details">
                    <p>{{$company->gst_number}}</p>
                    <p>{!! nl2br(e($company->address)) !!}, {{ $company->designation }}, {{ $company->state_name }} - {{ $company->pin_code }}</p>
                </div>
            </div>
            <div class="quotation-label">
                <h2>QUOTATION</h2>
                <p>We appreciate your business</p>
            </div>
        </div>
        
        <!-- CLIENT INFO SECTION ADDED HERE -->
        <div class="client-info-section">
            <div class="client-details">
                <div class="info-title">
                    <i class="fas fa-user-tie"></i>
                    <span>BILL TO</span>
                </div>
                <div class="info-content">
                    <div class="info-row">
                        <span class="info-label">Client:</span>
                        <span class="info-value">{{ $client->client_name }}</span>
                    </div>
                    <div class="info-row">
                        <span class="info-label">Company:</span>
                        <span class="info-value">{{ $client->company_name }}</span>
                    </div>
                    <div class="info-row">
                        <span class="info-label">Address:</span>
                        <span class="info-value">{!! nl2br(e($client->address)) !!}</span>
                    </div>
                    <div class="info-row">
                        <span class="info-label">City/State:</span>
                        <span class="info-value">{{ $client->designation }}, {{ $client->state_name }} - {{ $client->pin_code }}</span>
                    </div>
                    @if($client->gst_number)
                    <div class="info-row">
                        <span class="info-label">GST No:</span>
                        <span class="info-value">{{ $client->gst_number }}</span>
                    </div>
                    @endif
                </div>
            </div>
            
            <div class="company-contact">
                <div class="info-title">
                    <i class="fas fa-building"></i>
                    <span>FROM</span>
                </div>
                <div class="info-content">
                    <div class="info-row">
                        <span class="info-label">Phone:</span>
                        <span class="info-value">{{$company->mobile_no}}</span>
                    </div>
                    <div class="info-row">
                        <span class="info-label">Email:</span>
                        <span class="info-value">{{$company->email_id}}</span>
                    </div>
                    <div class="info-row">
                        <span class="info-label">Website:</span>
                        <span class="info-value">{{$company->website ?? 'www.example.com'}}</span>
                    </div>
                    <div class="info-row">
                        <span class="info-label">Contact Person:</span>
                        <span class="info-value">{{$company->contact_person ?? 'Sales Department'}}</span>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="quotation-meta">
            <div class="meta-box">
                <i class="fas fa-file-invoice"></i>
                <div class="meta-content">
                    <h4>QUOTATION NO</h4>
                    <p>{{ $quotation->quotation_no ?? rand(100, 2000) }}</p>
                </div>
            </div>
            <div class="meta-box">
                <i class="fas fa-calendar-alt"></i>
                <div class="meta-content">
                    <h4>ISSUE DATE</h4>
                    <p><span class="bq-date-display" style="display: none;">{{ $bqDateToShow ?? '' }}</span>{{ !empty($inquiry_no) ? ' | Inquiry No: ' . $inquiry_no : '' }}{{ !empty($inquiry_date) ? ' | Inquiry Date: ' . (is_string($inquiry_date) ? \Carbon\Carbon::parse($inquiry_date)->format('d-m-Y') : $inquiry_date) : '' }}</p>
                </div>
            </div>
            <div class="meta-box">
                <i class="fas fa-user-tie"></i>
                <div class="meta-content">
                    <h4>PREPARED FOR</h4>
                    <p>{{ $client->client_name }}</p>
                </div>
            </div>
        </div>
        
        <div class="content">
            <div class="subject">
                <h3><i class="fas fa-project-diagram"></i> PROJECT: {{ $project_name }}</h3>
            </div>
            
            <table class="items-table">
                <thead>
                    <tr>
                        <th>SRN</th>
                        <th>Item Description</th>
                        <th>HSN</th>
                        <th class="text-center">Denom</th>
                        <th class="text-center">Quantity</th>
                        <th class="text-right">Rate (₹)</th>
                        <th class="text-right">Total (₹)</th>
                    </tr>
                </thead>
                <tbody>
            @php 
                $serial_number = 1;
                $amount = 0;
                $gst_amount = 0;
            @endphp
            @foreach($items as $item)
                @php
                    $lastSp = $item->selling_price;
                    $newSp = $lastSp + ($percentage * $lastSp)/100;
                    $quantity = $item->quantity;
                    $newAmount = $newSp * $quantity;
                    $amount += $newAmount;
                    $gst_amount += $item->igst + $item->cgst + $item->sgst;
                @endphp
                <tr>
                    <td>{{ $serial_number++ }}</td>
                    <td>{{ $item->description }}</td>
                    <td>{{ explode('-', $item->hsn)[0] }}</td>
                    <td>{{ $item->denom }}</td>
                    <td>{{ $quantity }}</td>
                    <td>{{ number_format($newSp, 2) }}</td>
                    <td>{{ number_format($newAmount, 2) }}</td>
                </tr>
            @endforeach
        </tbody>
            </table>
            @php
        $finalGst = $gst_amount + ($gst_amount * $percentage)/100;
        $grandTotal = round(($amount + $finalGst), 2);
        $hsn_gst = $item->hsn;
        $part = explode('-', $hsn_gst);
        $hsn = end($part);
        @endphp
            <div class="summary">
                <div class="summary-row">
                    <span>Subtotal:</span>
                    <span class="text-right">₹{{ number_format($amount, 2) }}</span>
                </div>
                <div class="summary-row gst">
                    <span>GST ({{$hsn}}%):</span>
                    <span class="text-right">₹{{ number_format($finalGst, 2) }}</span>
                </div>
                <div class="summary-row grand-total">
                    <span>GRAND TOTAL:</span>
                    <span class="text-right">₹{{ number_format($grandTotal, 2) }}</span>
                </div>
            </div>
            
            <div class="terms">
                <h3><i class="fas fa-file-contract"></i> TERMS & CONDITIONS</h3>
                <ul class="terms-list">
                    <li><i class="fas fa-check-circle"></i> Quotation validity: {{$quotation->validity}} days from issue date</li>
                    <li><i class="fas fa-check-circle"></i> Delivery time: {{$quotation->delivery_days}} days from order confirmation</li>
                    <li><i class="fas fa-check-circle"></i> Payment terms: 45 days from invoice date</li>
                    <li><i class="fas fa-check-circle"></i> Jurisdiction: {{$client->designation}}</li>
                    <li><i class="fas fa-check-circle"></i> Prices subject to change without prior notice</li>
                </ul>
            </div>
        </div>
        
        <div class="footer">
            <div class="contact-info">
                <div class="contact-item">
                    <i class="fas fa-phone"></i>
                    <span>{{$company->mobile_no}}</span>
                </div>
                <div class="contact-item">
                    <i class="fas fa-envelope"></i>
                    <span>{{$company->email_id}}</span>
                </div>
                @if($company->website)
                <div class="contact-item">
                    <i class="fas fa-globe"></i>
                    <span>{{$company->website}}</span>
                </div>
                @endif
            </div>
            <p class="thank-you">We are always available for your queries. Thank you for your business!</p>
        </div>
    </div>

    <div class="no-print" style="position: fixed; bottom: 20px; right: 20px; z-index: 1000; background: white; padding: 15px; border-radius: 8px; box-shadow: 0 2px 10px rgba(0,0,0,0.2);">
        <div class="d-flex align-items-center">
            <button onclick="window.print()" class="btn btn-success mr-2" style="background: #28a745; color: white; border: none; padding: 8px 16px; border-radius: 4px; cursor: pointer;">Print</button>
            <label class="d-flex align-items-center" style="margin: 0; cursor: pointer;">
                <input type="checkbox" id="showBqDateCheckbox" onchange="toggleBqDateDisplay()" style="margin-right: 5px; cursor: pointer;">
                <span>Show BQ Date</span>
            </label>
            <button onclick="history.back()" class="btn btn-secondary ml-2" style="background: #6c757d; color: white; border: none; padding: 8px 16px; border-radius: 4px; cursor: pointer;">Back</button>
        </div>
    </div>
    
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const showBqDateCheckbox = document.getElementById('showBqDateCheckbox');
            const bqDateDisplays = document.querySelectorAll('.bq-date-display');
            if (showBqDateCheckbox && bqDateDisplays.length > 0) {
                const savedPreference = localStorage.getItem('showBqDate_{{ $quotation->quotation_no }}');
                if (savedPreference === 'true') {
                    showBqDateCheckbox.checked = true;
                    bqDateDisplays.forEach(el => el.style.display = 'inline');
                } else {
                    showBqDateCheckbox.checked = false;
                    bqDateDisplays.forEach(el => el.style.display = 'none');
                }
            }
        });
        
        function toggleBqDateDisplay() {
            const checkbox = document.getElementById('showBqDateCheckbox');
            const bqDateDisplays = document.querySelectorAll('.bq-date-display');
            if (checkbox && bqDateDisplays.length > 0) {
                if (checkbox.checked) {
                    bqDateDisplays.forEach(el => el.style.display = 'inline');
                    localStorage.setItem('showBqDate_{{ $quotation->quotation_no }}', 'true');
                } else {
                    bqDateDisplays.forEach(el => el.style.display = 'none');
                    localStorage.setItem('showBqDate_{{ $quotation->quotation_no }}', 'false');
                }
            }
        }
    </script>
    
    <style>
        @media print {
            .no-print { display: none !important; }
            .bq-date-display[style*="display: inline"],
            .bq-date-display[style*="display:inline"] {
                display: inline !important;
                visibility: visible !important;
            }
            .bq-date-display[style*="display: none"],
            .bq-date-display[style*="display:none"] {
                display: none !important;
            }
        }
    </style>
</body>
</html>


@elseif($format == 10)

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Quotation</title>
    <style>
        @media print {
            body {
                background-color: #fff !important;
                -webkit-print-color-adjust: exact;
                print-color-adjust: exact;
            }
            .container {
                box-shadow: none !important;
            }
            .table-header {
                background-color: var(--company-color) !important;
                color: #fff !important;
            }
            .table-row:nth-child(even) {
                background-color: #f5f5f5 !important;
            }
        }
        body {
            font-family: 'Helvetica', Arial, sans-serif;
            margin: 0;
            padding: 20px;
            background-color: #f5f5f5;
            color: #333;
        }
        .container {
            max-width: 800px;
            margin: 0 auto;
            background: #fff;
            padding: 25px;
            border: 1px solid #ddd;
            border-radius: 5px;
        }
        .header {
            text-align: center;
            border-bottom: 3px solid var(--company-color);
            padding-bottom: 15px;
            margin-bottom: 20px;
        }
        .header img {
            max-height: 100px;
            margin-bottom: 10px;
        }
        .header h1 {
            color: var(--company-color);
            margin: 0;
            font-size: 28px;
        }
        .header h3 {
            color: var(--company-color);
            margin: 5px 0;
            font-size: 16px;
        }
        .company-address {
            text-align: center;
            color: #666;
            font-size: 14px;
            margin-bottom: 20px;
        }
        .invoice-details {
            text-align: right;
            margin-bottom: 20px;
            color: #444;
            font-size: 14px;
        }
        .invoice-details p {
            margin: 5px 0;
        }
        .subject {
            color: #2c3e50;
            font-size: 18px;
            margin-bottom: 15px;
            text-align: center;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }
        .table-header {
            background-color: var(--company-color);
            color: #fff;
            font-weight: bold;
        }
        th, td {
            padding: 10px;
            text-align: left;
            border-bottom: 1px solid #ddd;
        }
        .table-row:nth-child(even) {
            background-color: #f5f5f5;
        }
        .total-row, .gst-row, .grand-total-row {
            font-weight: bold;
            color: #e74c3c;
        }
        .total-row td, .gst-row td, .grand-total-row td {
            text-align: right;
        }
        .total-row td:first-child, .gst-row td:first-child, .grand-total-row td:first-child {
            text-align: left;
        }
        .footer {
            text-align: center;
            color: #666;
            font-size: 14px;
            padding-top: 20px;
            border-top: 1px solid #ddd;
        }
        :root {
            --company-color: {{ optional($global_data)->color }};
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <img src="{{ asset('storage/' . $global_data->logo) }}" alt="Company Logo">
            <h1>{{ $company->company_name }}</h1>
            <h3>GST : {{ $company->gst_number }}</h3>
        </div>
        <div class="company-address">
            <p><strong>Address:</strong>{{$company->address }} 
            {{ $company->designation }}, 
            {{ strtoupper($company->state_name) }}, {{ $company->pin_code }}</p>
        </div>
        <div class="invoice-details">
            <p><b>Quotation No:</b> {{ rand(100, 2000) }}</p>
            <p><b>Date:</b> <span class="bq-date-display" style="display: none;">{{ $bqDateToShow ?? '' }}</span>{{ !empty($inquiry_no) ? ' | Inquiry No: ' . $inquiry_no : '' }}{{ !empty($inquiry_date) ? ' | Inquiry Date: ' . (is_string($inquiry_date) ? \Carbon\Carbon::parse($inquiry_date)->format('d-m-Y') : $inquiry_date) : '' }}</p>
        </div>
        <div class="subject">SUBJECT: <u>{{ $project_name }}</u></div>
        <table>
            <thead>
                <tr class="table-header">
                    <th>SRN</th>
                    <th>Item</th>
                    <th>HSN</th>
                    <th>Denom</th>
                    <th>Quantity</th>
                    <th style="text-align: center;">Rate</th>
                    <th style="text-align: center;">Total</th>
                </tr>
            </thead>
            <tbody>
                @php
                    $serial_number = 1;
                    $amount = 0;
                    $gst_amount = 0;
                @endphp
                @foreach($items as $item)
                    @php
                        $lastSp = $item->selling_price;
                        $newSp = $lastSp + ($percentage * $lastSp)/100;
                        $quantity = $item->quantity;
                        $newAmount = $newSp * $quantity;
                        $amount += $newAmount;
                        $gst_amount += $item->igst + $item->cgst + $item->sgst;
                    @endphp
                    <tr class="table-row">
                        <td>{{ $serial_number++ }}</td>
                        <td style="text-align: justify;">{{ $item->description }}</td>
                        <td>{{ explode('-', $item->hsn)[0] }}</td>
                        <td style="text-align: center;">{{ $item->denom }}</td>
                        <td style="text-align: center;">{{ $item->quantity }}</td>
                        <td style="text-align: center;">{{ number_format($newSp, 2) }}</td>
                        <td style="text-align: center;">{{ number_format($newAmount, 2) }}</td>
                    </tr>
                @endforeach
                @php
                    $finalGst = $gst_amount + ($gst_amount * $percentage)/100;
                    $grandTotal = round(($amount + $finalGst), 2);$hsn_gst = $item->hsn;
                    $part = explode('-', $hsn_gst);
                    $hsn = end($part);

                @endphp
                <tr class="total-row">
                    <td colspan="6">Total:</td>
                    <td>{{ number_format($amount, 2) }}</td>
                </tr>
                <tr class="gst-row">
                    <td colspan="6">GST:{{$hsn}}%</td>
                    <td>{{ number_format($finalGst, 2) }}</td>
                </tr>
                <tr class="grand-total-row">
                    <td colspan="6">Grand Total:</td>
                    <td>{{ number_format($grandTotal, 2) }}</td>
                </tr>
            </tbody>
        </table>
        <div class="footer">
            <p>Validity = {{$quotation->validity}} Days ; Delivery = {{$quotation->delivery_days}} Days; Payment = 45 Days; Jurisdiction = {{$client->designation}}</p>
            <p>We are always available for your queries...</p>
            <p>Inquery No {{$inquiry_no}}</p>
            <p>Inquery Date {{$inquiry_date}}</p>
        </div>
    </div>
    <div class="no-print" style="position: fixed; bottom: 20px; right: 20px; z-index: 1000; background: white; padding: 15px; border-radius: 8px; box-shadow: 0 2px 10px rgba(0,0,0,0.2);">
        <div class="d-flex align-items-center">
            <button onclick="window.print()" class="btn btn-success mr-2">Print</button>
            <label class="d-flex align-items-center" style="margin: 0; cursor: pointer;">
                <input type="checkbox" id="showBqDateCheckbox" onchange="toggleBqDateDisplay()" style="margin-right: 5px; cursor: pointer;">
                <span>Show BQ Date</span>
            </label>
            <button onclick="history.back()" class="btn btn-secondary ml-2">Back</button>
        </div>
    </div>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const showBqDateCheckbox = document.getElementById('showBqDateCheckbox');
            const bqDateDisplays = document.querySelectorAll('.bq-date-display');
            if (showBqDateCheckbox && bqDateDisplays.length > 0) {
                const savedPreference = localStorage.getItem('showBqDate_{{ $quotation->quotation_no }}');
                if (savedPreference === 'true') {
                    showBqDateCheckbox.checked = true;
                    bqDateDisplays.forEach(el => el.style.display = 'inline');
                } else {
                    showBqDateCheckbox.checked = false;
                    bqDateDisplays.forEach(el => el.style.display = 'none');
                }
            }
        });
        function toggleBqDateDisplay() {
            const checkbox = document.getElementById('showBqDateCheckbox');
            const bqDateDisplays = document.querySelectorAll('.bq-date-display');
            if (checkbox && bqDateDisplays.length > 0) {
                if (checkbox.checked) {
                    bqDateDisplays.forEach(el => el.style.display = 'inline');
                    localStorage.setItem('showBqDate_{{ $quotation->quotation_no }}', 'true');
                } else {
                    bqDateDisplays.forEach(el => el.style.display = 'none');
                    localStorage.setItem('showBqDate_{{ $quotation->quotation_no }}', 'false');
                }
            }
        }
    </script>
    <style>
        @media print {
            .no-print { display: none !important; }
            .bq-date-display[style*="display: inline"],
            .bq-date-display[style*="display:inline"] {
                display: inline !important;
                visibility: visible !important;
            }
            .bq-date-display[style*="display: none"],
            .bq-date-display[style*="display:none"] {
                display: none !important;
            }
        }
    </style>
</body>
</html>



@else
    <h1>Quotation Clauses</h1>
    <p>Validity = 60 Days ; Delivery = 45 Days; Payment = 45 Days; Jusrisdiction = Visakhapatnam</p>
    <p>We are always available for your queries......</p>
@endif