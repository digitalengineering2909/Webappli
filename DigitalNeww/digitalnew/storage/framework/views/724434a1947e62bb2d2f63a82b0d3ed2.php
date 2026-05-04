

<?php $__env->startSection('content'); ?>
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



<div class="quotation-container">
    <!-- Header -->
    <div class="header">
        <div class="logo">
            <?php if(!empty($global_data->companyMain->logo)): ?>
                <img src="<?php echo e(asset('storage/' . $global_data->companyMain->logo)); ?>" 
                     alt="Company Logo" 
                     style="width: 120px; height: auto; object-fit: contain;">
            <?php endif; ?>
        </div>
        <!-- Right side: Company Info -->
        <div class="company-info">
            <div class="firm-header">
                <h1 class="firm-title" data-color="<?php echo e($global_data->companyMain->color ?? '#000'); ?>"><?php echo e($global_data->company_name); ?></h1>
            </div>
            <p><?php echo e($global_data->address); ?>, <?php echo e($global_data->city); ?> - <?php echo e($global_data->pin_code); ?></p>
            <p>GST: <?php echo e($global_data->gst_number); ?></p>
            <p>Email: <?php echo e($global_data->email_id); ?> | Phone: <?php echo e($global_data->mobile_no); ?><?php echo e(!empty($global_data->companyMain->mobile_no2) ? ', ' . $global_data->companyMain->mobile_no2 : ''); ?></p>
        </div>
    </div>

    <!-- Invoice Title -->
    <div class="quotation-header">
        <h2><u>Tax Invoice</u></h2>
    </div>

    <!-- Details -->
    <div class="quotation-details-container">
        <div class="quotation-details">
            <p><strong><?php echo e($companyData['company_name']); ?></strong></p>
            <p><?php echo nl2br($companyData['address'] ?? ''); ?></p>
            <p><?php echo e($companyData['designation'] ?? ''); ?> <?php echo e($companyData['state_name'] ?? ''); ?> <?php echo e($companyData['pin_code'] ?? ''); ?></p>
            <p><strong>Kind Attn:</strong> <?php echo e($department_name); ?></p>
            <p><strong style="text-decoration: underline;">Subject:</strong> <?php echo e($project_name); ?></p>
        </div>

        <div class="another-quotation-details">
            <p><strong>Invoice No:</strong> <?php echo e($companyData['invoice_no'] ?? 'TEMP'); ?></p>
            <p><strong>Invoice Date:</strong> <input type="date" onchange="dateInput()" id="invoice_date" style="border: none; padding: 0;"></p>
            <p><strong>GST Code:</strong> <?php echo e($gst_code); ?></p>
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
            <?php $__currentLoopData = $items; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $i => $row): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <tr>
                <td style="width:50px;"><?php echo e($i+1); ?></td>
                <td style="text-align: justify;"><?php echo nl2br($row['description']); ?></td>
                <td style="text-align:center;"><?php echo e($row['denom']); ?></td>
                <td style="text-align:center;"><?php echo e($row['quantity']); ?></td>
                <td style="text-align:right;"><?php echo e(number_format($row['rate'], 2)); ?></td>
                <td style="text-align:right;"><?php echo e(number_format($row['amount'], 2)); ?></td>
            </tr>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </tbody>
    </table>

    <!-- Totals -->
    <div class="quotation-total">
        <p>Amount: <?php echo e(number_format($amount, 2)); ?></p>
        <p>GST Amount: <?php echo e(number_format($gstAmount, 2)); ?></p>
        <p>Total Amount: <?php echo e(number_format($totalAmount, 2)); ?></p>
    </div>

    <!-- Amount in words -->
    <hr>
    <div class="inr-price">
        <p>INR Price(in words): <?php echo e($amountInWords); ?></p>
        
        <?php if(!empty($companyData['additional_remarks'])): ?>
            <p>Notes: <?php echo e($companyData['additional_remarks']); ?></p>
        <?php endif; ?>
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
        <?php $__currentLoopData = $hsnGstDetails; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $detail): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <tr>
            <td><?php echo e($index + 1); ?></td>
            <td><?php echo e($detail['hsn']); ?></td>
            <td><?php echo e(number_format($detail['igst'], 2)); ?></td>
            <td><?php echo e(number_format($detail['cgst'], 2)); ?></td>
            <td><?php echo e(number_format($detail['sgst'], 2)); ?></td>
        </tr>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </table>
    <div class="quotation-total">
        <p>Total GST: <?php echo e(number_format($totalGst, 2)); ?></p>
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
            <?php if(auth()->user()->hasPermission('create_invoices')): ?>
                <button disabled id="btnId" type="button" onclick="create_invoice()" class="btn btn-success d-flex align-items-center mr-2 no-print">
                    Create New Invoice
                </button>
            <?php endif; ?>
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
        url: "<?php echo e(route('invoice.storeDraft')); ?>",
        method: "POST",
        data: {
            _token: "<?php echo e(csrf_token()); ?>",
            invoice_date: invoiceDate,
            project_no: "<?php echo e($firstItem->project_no ?? ''); ?>",
            quotation_no: "<?php echo e($firstItem->quotation_no ?? ''); ?>",
            company_name: "<?php echo e($companyData['company_name'] ?? ''); ?>",
            address: `<?php echo str_replace("\n", "\\n", addslashes($companyData['address'] ?? '')); ?>`,
            address2: "<?php echo e($companyData['designation'] ?? ''); ?> <?php echo e($companyData['state_name'] ?? ''); ?> <?php echo e($companyData['pin_code'] ?? ''); ?>",
            kind_attn: "<?php echo e($department_name); ?>",
            project_name: "<?php echo e($project_name); ?>",
            items: <?php echo json_encode($items); ?>
        },
        success: function (response) {
            if (response.status === 'success') {
                alert("✅ Invoice Created Successfully! Invoice No: " + response.invoice_no);
                window.location.href = "<?php echo e(route('invoices.index')); ?>"; // redirect after save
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
<?php $__env->stopSection(); ?>

<?php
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
?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\DigitalNeww\digitalnew\resources\views/invoice/draft.blade.php ENDPATH**/ ?>