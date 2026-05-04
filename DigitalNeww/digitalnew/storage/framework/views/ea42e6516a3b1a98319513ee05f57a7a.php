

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
        align-items: flex-start;
        margin-bottom: 10px;
        flex-wrap: nowrap;
    }
    
    .header .logo {
        align-self: flex-start;
        margin-top: 0;
    }

    .header .company-info {
        text-align: right;
        flex: 1 1 auto;
        min-width: 0;
        margin-left: 20px;
        align-self: flex-start;
        margin-top: 0;
    }

    .header .logo {
        flex-shrink: 0;
        width: auto;
        max-width: 150px;
    }

    .header img {
        width: 120px;
        max-width: 120px;
    }

    .header h1 {
        font-size: 32px;
        font-weight: 400;
        margin: 0;
        padding: 0;
        color: #0047AB;
        white-space: nowrap;
        overflow: visible;
        line-height: 1.2;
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

    .warranty-intro {
        margin: 15px 0;
        text-align: justify;
        line-height: 1.6;
        font-size: 16px;
    }

    @media print {
        .no-print {
            display: none;
        }
    }
</style>

<div id="printArea" class="quotation-container">
    <!-- Header -->
    <div class="header">
        <div class="logo">
            <?php if(!empty($global_data->companyMain->logo)): ?>
                <img src="<?php echo e(asset('storage/' . $global_data->companyMain->logo)); ?>" 
                     alt="Company Logo" 
                     style="width: 120px; height: auto; object-fit: contain; margin: 0; padding: 0; vertical-align: top;"
                     onerror="console.error('Logo failed to load:', this.src);">
            <?php endif; ?>
        </div>
        <!-- Right side: Company Info -->
        <div class="company-info">
            <div class="firm-header">
                <h1 class="firm-title" data-color="<?php echo e($global_data->companyMain->color ?? '#000'); ?>" style="white-space: nowrap; overflow: visible; text-shadow: none !important; font-size: 24px !important; font-weight: 400 !important;"><?php echo e($global_data->company_name); ?></h1>
            </div>
            <p><?php echo e($global_data->address); ?>, <?php echo e($global_data->city); ?> - <?php echo e($global_data->pin_code); ?></p>
            <p>GST: <?php echo e($global_data->gst_number); ?></p>
            <p>Email: <?php echo e($global_data->email_id); ?> | Phone: <?php echo e($global_data->mobile_no); ?><?php echo e(!empty($global_data->companyMain->mobile_no2) ? ', ' . $global_data->companyMain->mobile_no2 : ''); ?></p>
        </div>
    </div>

    <!-- Warranty Certificate Title -->
    <div class="quotation-header">
        <h2><u>WARRANTY CERTIFICATE</u></h2>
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
            <!-- <p><strong>Warranty No:</strong> <?php echo e($warranty_no); ?></p> -->
            <p><strong>Invoice No:</strong> <?php echo e($totalData->invoice_no); ?>/Warranty</p>
            <p><strong>Invoice Date:</strong> <span id="invoice-date-value" style="display: none;"><?php echo e($displayInvoiceDate ?? ''); ?></span></p>
            <p><strong>GST Code:</strong> <?php echo e($gst_code); ?></p>
        </div>
    </div>

    <!-- Table -->
    <table class="quotation-table">
        <thead>
            <tr>
                <th>S No</th>
                <th>Description</th>
            </tr>
        </thead>
        <tbody>
            <!-- Certification Text Row -->
            <tr>
                <td style="width:50px; vertical-align: top;">1</td>
                <td style="text-align: justify; padding: 10px;">
                    This is to certify that the products/services mentioned below, supplied against Invoice No. <strong><?php echo e($totalData->invoice_no); ?></strong> 
                    <!-- dated <strong><?php echo e($formattedDate ?? $totalData->invoice_date); ?></strong>,  -->
                    are covered under our standard warranty terms and conditions as specified below.
                </td>
            </tr>
        </tbody>
    </table>

    <!-- Warranty Terms and Conditions -->
    <h4 style="text-decoration: underline; margin-top: 20px;">WARRANTY TERMS AND CONDITIONS:</h4>
    <ol type="1" style="line-height: 1.8;">
        <li style="margin:5px 0; padding:5px 0;">
            <strong>Warranty Period:</strong> All products/services supplied are warranted against manufacturing defects and workmanship for a period of <strong><?php echo e($warrantyPeriod); ?></strong> from the date of delivery or as specified in the purchase order, whichever is applicable.
        </li>
        <li style="margin:5px 0; padding:5px 0;">
            <strong>Coverage:</strong> This warranty covers defects in materials and workmanship under normal use and service conditions. The warranty includes repair or replacement of defective parts/components at no additional cost to the customer.
        </li>
        <li style="margin:5px 0; padding:5px 0;">
            <strong>Exclusions:</strong> This warranty does not cover:
            <ul type="a" style="margin:5px 0; padding-left: 20px;">
                <li>Damage caused by misuse, abuse, negligence, or accidents</li>
                <li>Damage resulting from improper installation, operation, or maintenance</li>
                <li>Normal wear and tear, consumables, or expendable parts</li>
                <li>Damage caused by unauthorized modifications or repairs</li>
                <li>Damage due to natural disasters, fire, water, or other external factors</li>
                <li>Consequential or indirect damages</li>
            </ul>
        </li>
        <li style="margin:5px 0; padding:5px 0;">
            <strong>Warranty Claim Process:</strong> In case of any defect or malfunction, the customer must notify us in writing within 7 days of discovery. The warranty claim should include:
            <ul type="a" style="margin:5px 0; padding-left: 20px;">
                <li>Warranty Certificate Number</li>
                <li>Invoice Number and Date</li>
                <li>Detailed description of the defect or issue</li>
                <li>Photographs or evidence of the defect (if applicable)</li>
            </ul>
        </li>
        <li style="margin:5px 0; padding:5px 0;">
            <strong>Inspection and Resolution:</strong> Upon receipt of a valid warranty claim, we will inspect the product/service within 15 working days. If the defect is confirmed and covered under warranty, we will either repair, replace, or provide a credit note at our discretion.
        </li>
        <li style="margin:5px 0; padding:5px 0;">
            <strong>Transportation:</strong> For warranty claims, the customer is responsible for transporting the defective product to our service center or authorized service location. However, if the product is large or immovable, we will arrange for inspection at the customer's location.
        </li>
        <li style="margin:5px 0; padding:5px 0;">
            <strong>Limitation of Liability:</strong> Our total liability under this warranty shall not exceed the invoice value of the defective product/service. We shall not be liable for any indirect, consequential, or special damages arising from the use or inability to use the product/service.
        </li>
        <li style="margin:5px 0; padding:5px 0;">
            <strong>Transferability:</strong> This warranty is non-transferable and applies only to the original purchaser mentioned in the invoice.
        </li>
        <li style="margin:5px 0; padding:5px 0;">
            <strong>Compliance:</strong> All products/services are supplied in compliance with applicable standards and regulations. The warranty is subject to proper use and maintenance as per our guidelines.
        </li>
        <li style="margin:5px 0; padding:5px 0;">
            <strong>Dispute Resolution:</strong> Any disputes arising from this warranty shall be resolved through mutual discussion. If unresolved, the matter shall be subject to the jurisdiction of the courts in the location where our company is registered.
        </li>
    </ol>

    <div style="margin-top: 30px; margin-bottom: 20px;">
        <p><strong>Note:</strong> This warranty certificate is valid only when presented along with the original invoice. Please retain this certificate for warranty claims.</p>
    </div>

    <!-- Footer -->
    <div class="footer" style="margin-top: 40px;">
        <div style="text-align: right; margin-top: 30px;">
            <p><strong>Authorized Signatory</strong></p>
            <p style="margin-top: 50px;"><?php echo e($global_data->company_name); ?></p>
        </div>
        <h2 style="margin-top: 30px;">Thank you for your business!</h2>
    </div>
</div>

<div class="container mt-5 mb-5 pb-10">
    <div class="d-flex justify-content-between align-items-center">
        <div class="d-flex align-items-center">
            <button id="btnId" type="button" onclick="this.style.display='none'; printPage()" class="btn btn-success d-flex align-items-center mr-2 no-print">
                Print
            </button>
            
            <div class="d-flex align-items-center mr-2 no-print">
                <input type="date" id="invoiceDateInput" value="<?php echo e($displayInvoiceDateInput ?? ''); ?>" class="form-control mr-2" style="width: auto; margin-right: 10px;">
                <button type="button" onclick="saveInvoiceDate('<?php echo e($totalData->invoice_no); ?>')" class="btn btn-info btn-sm mr-2">Save Invoice Date</button>
                <label class="d-flex align-items-center" style="margin: 0; cursor: pointer;">
                    <input type="checkbox" id="showInvoiceDateCheckbox" onchange="toggleInvoiceDateDisplay()" style="margin-right: 5px; cursor: pointer;">
                    <span>Show Invoice Date</span>
                </label>
            </div>
        </div>
        <div>
            <button onclick="history.back()" class="btn btn-secondary no-print">Back</button>
        </div>
    </div>
</div>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Check if checkbox should be checked from localStorage or default to false
    const showInvoiceDateCheckbox = document.getElementById('showInvoiceDateCheckbox');
    const invoiceDateValue = document.getElementById('invoice-date-value');
    
    if (showInvoiceDateCheckbox && invoiceDateValue) {
        // Check localStorage for saved preference
        const savedPreference = localStorage.getItem('showInvoiceDate_<?php echo e($totalData->invoice_no); ?>');
        if (savedPreference === 'true') {
            showInvoiceDateCheckbox.checked = true;
            invoiceDateValue.style.display = 'inline';
        } else {
            showInvoiceDateCheckbox.checked = false;
            invoiceDateValue.style.display = 'none';
        }
    }
});

function toggleInvoiceDateDisplay() {
    const checkbox = document.getElementById('showInvoiceDateCheckbox');
    const invoiceDateValue = document.getElementById('invoice-date-value');
    
    if (checkbox && invoiceDateValue) {
        if (checkbox.checked) {
            invoiceDateValue.style.display = 'inline';
            // Save preference to localStorage
            localStorage.setItem('showInvoiceDate_<?php echo e($totalData->invoice_no); ?>', 'true');
        } else {
            invoiceDateValue.style.display = 'none';
            // Save preference to localStorage
            localStorage.setItem('showInvoiceDate_<?php echo e($totalData->invoice_no); ?>', 'false');
        }
    }
}

function saveInvoiceDate(invoice_no) {
    const dateInput = document.getElementById('invoiceDateInput');
    const dateValue = dateInput.value;
    
    if (!dateValue) {
        alert('Please select a date');
        return;
    }
    
    const data = {
        invoice_no: invoice_no,
        display_invoice_date: dateValue,
        _token: '<?php echo e(csrf_token()); ?>'
    };
    
    fetch("<?php echo e(route('invoice.save-invoice-date')); ?>", {
        method: "POST",
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': '<?php echo e(csrf_token()); ?>'
        },
        body: JSON.stringify(data)
    })
    .then(response => response.json())
    .then(data => {
        if(data.success) {
            alert('Invoice Date saved successfully!');
            location.reload();
        } else {
            alert('Error: ' + (data.message || 'Failed to save Invoice Date'));
        }
    })
    .catch(error => {
        console.error('Error:', error);
        alert('An error occurred while saving the date');
    });
}

function printPage() {
    // Ensure Invoice Date visibility is set before printing based on checkbox
    const checkbox = document.getElementById('showInvoiceDateCheckbox');
    const invoiceDateValue = document.getElementById('invoice-date-value');
    
    if (checkbox && invoiceDateValue) {
        if (checkbox.checked) {
            invoiceDateValue.style.display = 'inline';
        } else {
            invoiceDateValue.style.display = 'none';
        }
    }
    
    window.print();
}
</script>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        var title = document.querySelector('.firm-title');
        if (title) {
            var color = title.getAttribute('data-color') || '#000';
            title.style.color = color;
        }
    });
</script>
<style>
/* Force print to show only the warranty certificate main container */
@page { 
    size: A4; 
    margin: 0 !important;
}

@media print {
    /* Hide browser print headers and footers */
    @page {
        margin: 0 !important;
    }
    
    /* Reduce overall font size for entire page */
    body, #printArea, .quotation-container {
        font-size: 14px !important;
    }
    
    /* Force remove text-shadow and set font size for company name in print */
    h1.firm-title,
    .header h1.firm-title,
    .header .firm-title,
    .company-info h1,
    .header .company-info h1 {
        text-shadow: none !important;
        font-size: 32px !important;
        font-weight: 400 !important;
    }
    
    /* hide interactive UI */
    .no-print { display: none !important; }
    
    /* Hide navigation and sidebar */
    nav, 
    .navbar, 
    .sidebar, 
    #layoutSidenav_nav {
        display: none !important;
    }
    
    /* Hide footer but keep .footer class inside printArea */
    body > footer,
    #layoutSidenav_content > footer {
        display: none !important;
    }
    
    /* Hide container with buttons */
    .container.mt-5 {
        display: none !important;
    }

    /* Make body and html clean for print */
    body {
        background-color: white !important;
        margin: 0 !important;
        padding: 0 !important;
        overflow: visible !important;
    }
    
    html {
        margin: 0 !important;
        padding: 0 !important;
    }
    
    /* Remove padding from container-fluid and main when printing */
    .container-fluid {
        padding: 0 !important;
        margin: 0 !important;
    }
    
    main {
        padding: 0 !important;
        margin: 0 !important;
    }
    
    #layoutSidenav_content {
        margin: 0 !important;
        padding: 0 !important;
    }

    /* Keep print area exactly as it appears on screen - full width and height */
    #printArea {
        position: relative !important;
        display: block !important;
        width: 100% !important;
        max-width: 100% !important;
        margin: 0 !important;
        padding: 0mm 10mm 10mm 10mm !important;
        padding-top: 0mm !important;
        background: white !important;
        border-radius: 0 !important;
        box-shadow: none !important;
        -webkit-print-color-adjust: exact !important;
        print-color-adjust: exact !important;
        page-break-after: auto !important;
        visibility: visible !important;
    }
    
    /* Ensure header starts from absolute top */
    #printArea > .header {
        margin-top: 0 !important;
        margin-bottom: 10px !important;
        padding-top: 0 !important;
        position: relative !important;
    }
    
    /* Ensure logo is at absolute top with spacing */
    #printArea > .header > .logo {
        margin-top: 0 !important;
        margin-bottom: 0 !important;
        margin-right: 20px !important;
        padding-top: 0 !important;
        padding-bottom: 0 !important;
        position: relative !important;
        top: 0 !important;
        align-self: flex-start !important;
    }
    
    #printArea > .header > .logo > img {
        margin-top: 0 !important;
        margin-bottom: 0 !important;
        padding-top: 0 !important;
        padding-bottom: 0 !important;
        vertical-align: top !important;
        display: block !important;
        position: relative !important;
        top: 0 !important;
    }
    
    /* Company info also at top with spacing from logo */
    #printArea > .header > .company-info {
        margin-top: 0 !important;
        margin-left: 20px !important;
        padding-top: 0 !important;
        align-self: flex-start !important;
    }
    
    #printArea > .header > .company-info > .firm-header {
        margin-top: 0 !important;
        padding-top: 0 !important;
    }
    
    #printArea > .header > .company-info > .firm-header > h1 {
        margin-top: 0 !important;
        padding-top: 0 !important;
    }
    
    /* Ensure all content inside printArea is visible */
    #printArea,
    #printArea * {
        visibility: visible !important;
    }
    
    #printArea table {
        display: table !important;
    }
    
    #printArea tr {
        display: table-row !important;
    }
    
    #printArea td,
    #printArea th {
        display: table-cell !important;
    }
    
    #printArea .header {
        display: flex !important;
    }
    
    #printArea .quotation-details-container {
        display: flex !important;
    }

    /* Preserve header layout exactly */
    .header {
        display: flex !important;
        justify-content: space-between !important;
        align-items: flex-start !important;
        margin-top: 0 !important;
        margin-bottom: 10px !important;
        flex-wrap: nowrap !important;
        padding-top: 0 !important;
    }
    
    /* Align logo to top */
    .header .logo {
        align-self: flex-start !important;
        margin-top: 0 !important;
        padding-top: 0 !important;
        display: block !important;
        visibility: visible !important;
        flex-shrink: 0 !important;
        width: auto !important;
        max-width: 150px !important;
    }
    
    .header .logo img {
        margin-top: 0 !important;
        padding-top: 0 !important;
        vertical-align: top !important;
        display: block !important;
    }
    
    /* Align company info to top */
    .header .company-info {
        align-self: flex-start !important;
        margin-top: 0 !important;
        padding-top: 0 !important;
        text-align: right !important;
        flex: 1 1 auto !important;
        min-width: 0 !important;
        margin-left: 20px !important;
    }

    .header .logo img {
        display: block !important;
        visibility: visible !important;
        width: 120px !important;
        max-width: 120px !important;
        height: auto !important;
        object-fit: contain !important;
        -webkit-print-color-adjust: exact !important;
        print-color-adjust: exact !important;
    }

    .header h1,
    .header .firm-title,
    .firm-title {
        font-size: 32px !important;
        font-weight: 400 !important;
        margin: 0 !important;
        padding: 0 !important;
        color: #0047AB !important;
        text-shadow: none !important;
        white-space: nowrap !important;
        overflow: visible !important;
        text-overflow: clip !important;
        line-height: 1.2 !important;
    }

    .header p {
        margin: 5px 0 !important;
        font-size: 13px !important;
        color: #666 !important;
    }

    /* Preserve all other styles */
    .quotation-header {
        text-align: center !important;
        margin-bottom: 20px !important;
    }

    .quotation-header h2 {
        font-size: 24px !important;
        color: #333 !important;
        margin: 0 !important;
    }

    .quotation-details-container {
        display: flex !important;
        justify-content: space-between !important;
        margin-bottom: 0px !important;
    }

    .quotation-details {
        width: 74% !important;
    }

    .another-quotation-details {
        width: 25% !important;
    }

    .quotation-details p, 
    .another-quotation-details p {
        margin: 0px 0 !important;
        font-size: 13px !important;
        color: #333 !important;
    }
    
    /* Invoice Date value visibility in print - controlled by checkbox state */
    .another-quotation-details #invoice-date-value[style*="display: inline"],
    .another-quotation-details #invoice-date-value[style*="display:inline"] {
        display: inline !important;
        visibility: visible !important;
    }
    
    .another-quotation-details #invoice-date-value[style*="display: none"],
    .another-quotation-details #invoice-date-value[style*="display:none"] {
        display: none !important;
    }
    
    /* Reduce table font size */
    .quotation-table th,
    .quotation-table td {
        font-size: 12px !important;
    }

    .quotation-table {
        width: 100% !important;
        border-collapse: collapse !important;
        margin-top: 10px !important;
    }

    .quotation-table th, 
    .quotation-table td {
        border: 1px solid #ddd !important;
        padding: 5px !important;
    }

    .quotation-table th {
        background-color: #f8f8f8 !important;
        font-weight: bold !important;
        color: #333 !important;
        text-align: center !important;
        -webkit-print-color-adjust: exact !important;
        print-color-adjust: exact !important;
    }

    .quotation-table td {
        color: #333 !important;
    }

    .quotation-total {
        margin-top: 5px !important;
        text-align: right !important;
    }

    .quotation-total p {
        font-size: 15px !important;
        font-weight: bold !important;
        color: #333 !important;
        margin: 0 !important;
    }

    .footer {
        text-align: center !important;
        margin-top: 10px !important;
    }

    .footer h2 {
        font-size: 18px !important;
        color: #333 !important;
        margin: 0 !important;
    }

    .footer p {
        margin: 5px 0 !important;
        font-size: 13px !important;
        color: #666 !important;
    }
    
    /* Reduce h4 and list font sizes */
    h4 {
        font-size: 14px !important;
    }
    
    ol, ul, li {
        font-size: 13px !important;
    }
    
    .inr-price p,
    .warranty-intro p {
        font-size: 13px !important;
    }

    .warranty-intro {
        margin: 15px 0 !important;
        text-align: justify !important;
        line-height: 1.6 !important;
        font-size: 16px !important;
    }

    /* Preserve Bootstrap flex classes */
    .d-flex {
        display: flex !important;
    }

    .align-items-center {
        align-items: center !important;
    }

    .justify-content-between {
        justify-content: space-between !important;
    }

    .text-end {
        text-align: right !important;
    }

    /* Table printing rules */
    table { 
        page-break-inside: auto !important; 
        border-collapse: collapse !important; 
    }
    
    thead { 
        display: table-header-group !important; 
    }
    
    tfoot { 
        display: table-footer-group !important; 
    }
    
    tr { 
        page-break-inside: avoid !important; 
        page-break-after: auto !important; 
    }

    img { 
        max-width: 100% !important; 
        height: auto !important; 
        display: block !important;
        visibility: visible !important;
        -webkit-print-color-adjust: exact !important;
        print-color-adjust: exact !important;
    }

    p { 
        orphans: 3 !important; 
        widows: 3 !important; 
    }

    hr {
        border: 1px solid #ddd !important;
        margin: 10px 0 !important;
    }

    ol {
        margin: 10px 0 !important;
        padding-left: 20px !important;
    }

    ol li {
        margin: 5px 0 !important;
        padding: 5px 0 !important;
    }

    ul {
        margin: 5px 0 !important;
        padding-left: 20px !important;
    }

    ul li {
        margin: 2px 0 !important;
    }

    h4 {
        text-decoration: underline !important;
        margin: 10px 0 !important;
    }
    
    /* Invoice Date value visibility in print - respect inline style from checkbox */
    #invoice-date-value[style*="display: inline"],
    #invoice-date-value[style*="display:inline"] {
        display: inline !important;
        visibility: visible !important;
    }
    
    #invoice-date-value[style*="display: none"],
    #invoice-date-value[style*="display:none"] {
        display: none !important;
    }
}
</style>

<?php $__env->stopSection(); ?>


<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\DigitalNeww\digitalnew\resources\views/invoice/warranty_certificate.blade.php ENDPATH**/ ?>