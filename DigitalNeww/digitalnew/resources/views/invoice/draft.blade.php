@extends('layouts.app')

@section('content')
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
        max-width: 98%;
        margin: 5px auto;
        background: white;
        padding: 5px;
        border-radius: 5px;
        box-shadow: 0 0 15px rgba(0, 0, 0, 0.2);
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
        text-align: center;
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
</style>

{{-- Removed Blade-in-CSS to avoid parser errors; apply inline style on the H1 instead. --}}

<div class="quotation-container">
    <!-- Header -->
    <div class="header">
        <div class="logo">
            @if(!empty($global_data->companyMain->logo))
                <img src="{{ asset('storage/' . $global_data->companyMain->logo) }}" 
                     alt="Company Logo" 
                     style="width: 120px; height: auto; object-fit: contain;">
            @endif
        </div>
        <!-- Right side: Company Info -->
        <div class="company-info">
            <div class="firm-header">
                <h1 class="firm-title" data-color="{{ $global_data->companyMain->color ?? '#000' }}">{{ $global_data->company_name }}</h1>
            </div>
            <p>{{ $global_data->address }}, {{ $global_data->city }} - {{ $global_data->pin_code }}</p>
            <p>GST: {{ $global_data->gst_number }}</p>
            <p>Email: {{ $global_data->email_id }} | Phone: {{ $global_data->mobile_no }}{{ !empty($global_data->companyMain->mobile_no2) ? ', ' . $global_data->companyMain->mobile_no2 : '' }}</p>
        </div>
    </div>

    <!-- Invoice Title -->
    <div class="quotation-header">
        <h2><u>Tax Invoice</u></h2>
    </div>

    <!-- Details -->
    <div class="quotation-details-container">
        <div class="quotation-details">
            <p><strong>{{ $companyData['company_name'] }}</strong></p>
            <p>{!! nl2br($companyData['address'] ?? '') !!}</p>
            <p>{{ $companyData['designation'] ?? '' }} {{ $companyData['state_name'] ?? '' }} {{ $companyData['pin_code'] ?? '' }}</p>
            <p><strong>Kind Attn:</strong> {{ $department_name }}</p>
            <p><strong style="text-decoration: underline;">Subject:</strong> {{ $project_name }}</p>
        </div>

        <div class="another-quotation-details">
            <p><strong>Invoice No:</strong> {{ $companyData['invoice_no'] ?? 'TEMP' }}</p>
            <p><strong>Invoice Date:</strong> <input type="date" onchange="dateInput()" id="invoice_date" style="border: none; padding: 0;"></p>
            <p><strong>GST Code:</strong> {{ $gst_code }}</p>
        </div>
    </div>

    <!-- Table -->
    <table class="quotation-table">
        <thead>
            <tr>
                <th>S No</th>
                <th>Item Description</th>
                <th>Denom</th>
                <th>Quantity</th>
                <th>Unit Price</th>
                <th>Amount</th>
            </tr>
        </thead>
        <tbody>
            @foreach($items as $i => $row)
            <tr>
                <td style="width:50px;">{{ $i+1 }}</td>
                <td style="text-align: justify;">{!! nl2br($row['description']) !!}</td>
                <td style="text-align:center;">{{ $row['denom'] }}</td>
                <td style="text-align:center;">{{ $row['quantity'] }}</td>
                <td style="text-align:right;">{{ number_format($row['rate'], 2) }}</td>
                <td style="text-align:right;">{{ number_format($row['amount'], 2) }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <!-- Totals -->
    <div class="quotation-total">
        <p>Amount: {{ number_format($amount, 2) }}</p>
        <p>GST Amount: {{ number_format($gstAmount, 2) }}</p>
        <p>Total Amount: {{ number_format($totalAmount, 2) }}</p>
    </div>

    <!-- Amount in words -->
    <hr>
    <div class="inr-price">
        <p>INR Price(in words): {{ $amountInWords }}</p>
        
        @if(!empty($companyData['additional_remarks']))
            <p>Notes: {{ $companyData['additional_remarks'] }}</p>
        @endif
    </div>
    <hr>

    <!-- HSN and GST Table -->
    <h4 style="text-decoration: underline;">HSN and GST%:</h4>
    <table class="quotation-table">
        <tr>
            <th>S No</th>
            <th>HSN code and GST%</th>
            <th>IGST</th>
            <th>CGST</th>
            <th>SGST</th>
        </tr>
        @foreach($hsnGstDetails as $index => $detail)
        <tr>
            <td>{{ $index + 1 }}</td>
            <td>{{ $detail['hsn'] }}</td>
            <td>{{ number_format($detail['igst'], 2) }}</td>
            <td>{{ number_format($detail['cgst'], 2) }}</td>
            <td>{{ number_format($detail['sgst'], 2) }}</td>
        </tr>
        @endforeach
    </table>
    <div class="quotation-total">
        <p>Total GST: {{ number_format($totalGst, 2) }}</p>
    </div>

    <!-- Bank Details -->
    <h4 style="text-decoration: underline;">Bank Account Details:</h4>
    <ol type="a">
        <li style="margin:0px; padding:0px;">Bank Name: State Bank Of India</li>
        <li style="margin:0px; padding:0px;">Branch Name: INDUSTRIAL ESTATE</li>
        <li style="margin:0px; padding:0px;">Account No: 11166057264</li>
        <li style="margin:0px; padding:0px;">IFSC Code: SBIN0001611</li>
    </ol>

    <!-- T&C -->
    <h4 style="text-decoration: underline;">Terms and Conditions:</h4>
    <ol type="a">
        <li style="margin:0px; padding:0px;">Payment to be made within 45 days as per MSME guidelines.</li>
        <li style="margin:0px; padding:0px;">All Supply and Work related to this invoice has been accepted satisfactorily.</li>
    </ol>

    <!-- Footer -->
    <div class="footer">
        <h2>Thank you for believing us!</h2>
    </div>
</div>

<div class="container mt-5 mb-5 pb-10">
    <div class="d-flex justify-content-between align-items-center">
        <div class="d-flex align-items-center">
            @if(auth()->user()->hasPermission('create_invoices'))
                <button disabled id="btnId" type="button" onclick="create_invoice()" class="btn btn-success d-flex align-items-center mr-2 no-print">
                    Create New Invoice
                </button>
            @endif
        </div>
        <div>
            <button onclick="history.back()" class="btn btn-secondary no-print">Back</button>
        </div>
    </div>
</div>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
    // You'll need to implement these functions based on your PHP logic
    function dateInput() {
        document.getElementById("btnId").disabled = false;
    }

    function create_invoice() {
    let invoiceDate = document.getElementById("invoice_date").value;
    if (!invoiceDate) {
        alert("Please select invoice date");
        return;
    }

    $.ajax({
        url: "{{ route('invoice.storeDraft') }}",
        method: "POST",
        data: {
            _token: "{{ csrf_token() }}",
            invoice_date: invoiceDate,
            project_no: "{{ $firstItem->project_no ?? '' }}",
            quotation_no: "{{ $firstItem->quotation_no ?? '' }}",
            company_name: "{{ $companyData['company_name'] ?? '' }}",
            address: `{!! str_replace("\n", "\\n", addslashes($companyData['address'] ?? '')) !!}`,
            address2: "{{ $companyData['designation'] ?? '' }} {{ $companyData['state_name'] ?? '' }} {{ $companyData['pin_code'] ?? '' }}",
            kind_attn: "{{$department_name}}",
            project_name: "{{$project_name}}",
            items: <?php echo json_encode($items); ?>
        },
        success: function (response) {
            if (response.status === 'success') {
                alert("✅ Invoice Created Successfully! Invoice No: " + response.invoice_no);
                window.location.href = "{{ route('invoices.index') }}"; // redirect after save
            } else {
                alert("❌ Error: " + response.message);
            }
        },
        error: function (xhr) {
            alert("Something went wrong!");
            console.log(xhr.responseText);
        }
    });
}
</script>
<script>
    document.addEventListener('DOMContentLoaded', function () {
        var title = document.querySelector('.firm-title');
        if (title) {
            var color = title.getAttribute('data-color') || '#000';
            title.style.color = color;
            title.style.textShadow = '2px 2px grey';
        }
    });
</script>
@endsection

@php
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
        } else $str[] = null;
    }
    
    $str = array_reverse($str);
    $result = implode('', $str);
    
    return "Rupees " . $result . "Only";
}
@endphp