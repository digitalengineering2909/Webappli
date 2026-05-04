<?php $__env->startSection('content'); ?>
<div class="quotation-container" style="margin-top:0; padding-top:0;">

<div class="header d-flex align-items-center justify-content-between">
    <!-- Left side: Logo -->
    <div class="logo">
        <?php if(!empty($global_data->companyMain->logo)): ?>
            <?php
                $logoPath = $global_data->companyMain->logo;
                $finalLogoUrl = str_starts_with($logoPath, 'storage/') ? asset($logoPath) : asset('storage/' . $logoPath);
            ?>
            <img src="<?php echo e($finalLogoUrl); ?>" 
                 alt="Company Logo" 
                 style="width: 120px; height: auto; object-fit: contain; display: block; margin: 0; padding: 0; vertical-align: top;"
                 onerror="console.error('Logo failed to load:', this.src);">
        <?php endif; ?>
    </div>

    <!-- Right side: Company Info -->
    <div class="company-info text-end">
        <h1 <?php if(!empty($global_data->companyMain->color)): ?> style="color: <?php echo e($global_data->companyMain->color); ?>; white-space: nowrap; overflow: visible; text-shadow: none !important; font-size: 32px !important; font-weight: 400 !important;" <?php else: ?> style="white-space: nowrap; overflow: visible; text-shadow: none !important; font-size: 32px !important; font-weight: 400 !important;" <?php endif; ?>>
            <?php echo e($global_data->company_name); ?>

        </h1>
        <p><?php echo nl2br(e($global_data->address)); ?>, <?php echo e($global_data->city); ?> - <?php echo e($global_data->pin_code); ?></p>
        <p>GST: <?php echo e($global_data->gst_number); ?></p>
        <p>Email: <?php echo e($global_data->email_id); ?> | Phone: <?php echo e($global_data->mobile_no); ?><?php echo e(!empty($global_data->companyMain->mobile_no2) ? ', ' . $global_data->companyMain->mobile_no2 : ''); ?></p>
    </div>
</div>

    
    <div class="quotation-header">
        <h2><u>Quotation</u></h2>
    </div>
    
    <div class="quotation-details-container">
        <div class="quotation-details">
        <p style="margin-bottom: 5px;"><strong><?php echo e($company_name); ?></strong></p>
        
            <!-- <p><?php echo e($company->designation ?? ''); ?></p> -->
            <p><?php echo e($company->time_attension ?? ''); ?></p>
            <p><?php echo nl2br(e($company->address ?? '')); ?></p>
            <p><?php echo e($company->designation ?? ''); ?> <?php echo e($company->state_name ?? ''); ?> <?php echo e($company->pin_code ?? ''); ?></p>
            <?php if($company->company_gst_type == 'GST'): ?>
                <p><strong>GST NO:</strong> <?php echo e($company->gst_number); ?></p>
            <?php endif; ?>
            <p><strong>Kind Attn:</strong> <?php echo e($department_name); ?></p>
            <!-- <?php if(!empty($quotation->inquiry_no)): ?>
                <p><strong>Enquiry No:</strong> <?php echo e($quotation->inquiry_no); ?></p>
            <?php endif; ?> -->
            <p><strong class="subject">Subject : <u><b><?php echo e($project_name); ?></b></u></strong></p>

        </div>
        
        <div class="another-quotation-details">
            <p><strong>BQ NO:</strong> <?php echo e($quotation->quotation_no); ?></p>
            <p><strong>BQ Date:</strong> <span id="bq-date-value" style="display: none;"><?php echo e($bqDateToShow ?? ''); ?></span></p>
            <p><strong>GST Code:</strong> <?php echo e($state_code); ?></p>
            <?php if(!empty($quotation->inquiry_no)): ?>
                <p><strong>Inquiry No:</strong> <?php echo e($quotation->inquiry_no); ?></p>
            <?php endif; ?>
        </div>
    </div>

    <table class="quotation-table">

            <th>S No</th>
            <th>Item Description</th>
            <th style="text-align:center;">Denom</th>
            <th style="text-align:center;">Quantity</th>
            <th style="text-align:center;">Unit Price</th>
            <th style="text-align:center;">Amount</th>
            <th style="display: none;">igst</th>
            <th style="display: none;">cgst</th>
            <th style="display: none;">sgst</th>
        </tr>
        <?php
            $amount = 0;
            $gst_amount = 0;
            $total_amount = 0;
        ?>
        <?php $__currentLoopData = $items; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <tr>
                <td><?php echo e($index + 1); ?></td>
                <td style="text-align: justify;"><?php echo e($item->description); ?></td>
                <td style="text-align:center;"><?php echo e($item->denom); ?></td>
                <td style="text-align:center;"><?php echo e($item->quantity); ?></td>
                <td style="text-align:right;"><?php echo e(number_format($item->selling_price, 2)); ?></td>
                <td style="text-align:right;"><?php echo e(number_format($item->amount, 2)); ?></td>
            </tr>
            <?php
                $amount += $item->amount;
                $gst_amount += $item->igst + $item->cgst + $item->sgst;
                $total_amount = $amount + $gst_amount;
            ?>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

    </table>
    
    <div class="quotation-total">
        <p>Amount: <?php echo e(number_format($amount, 2)); ?></p>
        <p>GST Amount: <?php echo e(number_format($gst_amount, 2)); ?></p>
        <p>Total Amount: <?php echo e(number_format(round($total_amount, 2))); ?></p>
    </div>
    
    <hr>
    
    <div class="inr-price">
        <p>INR Price(in words): <?php echo e(convertNumberToWord(round($total_amount,2))); ?></p>

        <?php if(!empty($items->first()->additional_remarks)): ?>
            <p>Notes: <?php echo e($items->first()->additional_remarks); ?></p>
        <?php endif; ?>
    </div>
    
    <hr>

    <h4 style="text-decoration: underline;">Terms and Conditions:</h4>
    <ol type='a'>
        <li style="margin:0px; padding:0px;">Quotation is fixed price and can not be altered after acceptance.</li>
        <li>Quotation validity: <?php echo e($quotation->validity); ?> Days.</li>
        <li>Delivery period: <?php echo e($quotation->delivery_days); ?> Days.</li>
        <li style="margin:0px; padding:0px;">Jurisdiction : Visakhapatnam.</li>
        <li style="margin:0px; padding:0px;">Payment within 45 day as per MS ME guidlines.</li>
    </ol>

    <h4 style="text-decoration: underline;">HSN and GST%:</h4>
    
    <table class="quotation-table">
        <tr>
            <th>S No</th>
            <th>HSN code and GST%</th>
            <th>IGST</th>
            <th>CGST</th>
            <th>SGST</th>
        </tr>
        <?php 
            $serial_numbe = 1;
            $igst = 0;
            $cgst = 0;
            $sgst = 0;
        ?>
        <?php $__currentLoopData = $items; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <tr>
            <td><?php echo e($serial_numbe++); ?></td>
            <td><?php echo e($item->hsn); ?>%</td>
            <td style="text-align: right;"><?php echo e(number_format($item->igst,2)); ?></td>
            <td style="text-align: right;"><?php echo e(number_format($item->cgst,2)); ?></td>
            <td style="text-align: right;"><?php echo e(number_format($item->sgst,2)); ?></td>
        </tr>
        <?php
            $igst += $item->igst;
            $cgst += $item->cgst;
            $sgst += $item->sgst;
        ?>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </table>  
    
    <div class="quotation-total">
        <p>Total GST: <?php echo e(round(($igst + $cgst + $sgst),2)); ?></p>
    </div>

    <div class="footer">
        <h2>Your purchase order is our motivation</h2>
        <p>Feel free to contact us for any query.</p>
    </div>
</div>

<div class="container mt-5 mb-5 pb-10">
    <div class="d-flex justify-content-between align-items-center">
        <div class="d-flex align-items-center">
            <button id="btnId" type="button" onclick="this.style.display='none'; printPage()" class="btn btn-success d-flex align-items-center mr-2 no-print">
                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-printer mr-2" viewBox="0 0 16 16">
                    <path d="M2.5 8a.5.5 0 1 0 0-1 .5.5 0 0 0 0 1"/>
                    <path d="M5 1a2 2 0 0 0-2 2v2H2a2 2 0 0 0-2 2v3a2 2 0 0 0 2 2h1v1a2 2 0 0 0 2 2h6a2 2 0 0 0 2-2v-1h1a2 2 0 0 0 2-2V7a2 2 0 0 0-2-2h-1V3a2 2 0 0 0-2-2zM4 3a1 1 0 0 1 1-1h6a1 1 0 0 1 1 1v2H4zm1 5a2 2 0 0 0-2 2v1H2a1 1 0 0 1-1-1V7a1 1 0 0 1 1-1h12a1 1 0 0 1 1 1v3a1 1 0 0 1-1 1h-1v-1a2 2 0 0 0-2-2zm7 2v3a1 1 0 0 1-1 1H5a1 1 0 0 1-1-1v-3a1 1 0 0 1 1-1h6a1 1 0 0 1 1 1"/>
                </svg>
                Print
            </button>
            
            <div class="d-flex align-items-center mr-2 no-print">
                <input type="date" id="bqDateInput" value="<?php echo e($quotation->display_bq_date ? $quotation->display_bq_date->format('Y-m-d') : ''); ?>" class="form-control mr-2" style="width: auto; margin-right: 10px;">
                <button type="button" onclick="saveBqDate('<?php echo e($quotation->quotation_no); ?>')" class="btn btn-info btn-sm mr-2">Save BQ Date</button>
                <label class="d-flex align-items-center" style="margin: 0; cursor: pointer;">
                    <input type="checkbox" id="showBqDateCheckbox" onchange="toggleBqDateDisplay()" style="margin-right: 5px; cursor: pointer;">
                    <span>Show BQ Date</span>
                </label>
            </div>
            
            <?php if($quotation->authorized != 1 && auth()->user()->hasPermission('authorize_quotations')): ?>
            <button disabled onclick="authorized('<?php echo e($quotation->quotation_no); ?>')" class="btn btn-primary no-print" id="authorizedBtn">AUTHORIZED</button>
            <?php endif; ?>
        </div>
        
        <select class="btn btn-primary no-print" name="quotation_type" id="quotation_type">
            <option selected disabled>Select</option>
            <option value="payments">Payments</option>
            <option value="payments and works">Payments And Works</option>
        </select>
        
        <div>
            <button onclick="history.back()" class="btn btn-secondary no-print">Back</button>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    document.getElementById('quotation_type').addEventListener('change', function () {
        if(this.value){
            document.getElementById('authorizedBtn').disabled=false;
        }else{
            document.getElementById('authorizedBtn').disabled=true;
        }
    });

    // Check if checkbox should be checked from localStorage or default to false
    const showBqDateCheckbox = document.getElementById('showBqDateCheckbox');
    const bqDateValue = document.getElementById('bq-date-value');
    
    if (showBqDateCheckbox && bqDateValue) {
        // Check localStorage for saved preference
        const savedPreference = localStorage.getItem('showBqDate_<?php echo e($quotation->quotation_no); ?>');
        if (savedPreference === 'true') {
            showBqDateCheckbox.checked = true;
            bqDateValue.style.display = 'inline';
        } else {
            showBqDateCheckbox.checked = false;
            bqDateValue.style.display = 'none';
        }
    }
});

function toggleBqDateDisplay() {
    const checkbox = document.getElementById('showBqDateCheckbox');
    const bqDateValue = document.getElementById('bq-date-value');
    
    if (checkbox && bqDateValue) {
        if (checkbox.checked) {
            bqDateValue.style.display = 'inline';
            // Save preference to localStorage
            localStorage.setItem('showBqDate_<?php echo e($quotation->quotation_no); ?>', 'true');
        } else {
            bqDateValue.style.display = 'none';
            // Save preference to localStorage
            localStorage.setItem('showBqDate_<?php echo e($quotation->quotation_no); ?>', 'false');
        }
    }
}

function saveBqDate(quotation_no) {
    const dateInput = document.getElementById('bqDateInput');
    const dateValue = dateInput.value;
    
    if (!dateValue) {
        alert('Please select a date');
        return;
    }
    
    const data = {
        quotation_no: quotation_no,
        display_bq_date: dateValue,
        _token: '<?php echo e(csrf_token()); ?>'
    };
    
    fetch("<?php echo e(route('quotes.save-bq-date')); ?>", {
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
            // Update the displayed date
            const bqDateValue = document.getElementById('bq-date-value');
            if (bqDateValue && data.display_bq_date) {
                // Format date for display (YYYY-MM-DD to DD-MM-YYYY or keep as is)
                bqDateValue.textContent = data.display_bq_date;
            }
            alert('BQ Date saved successfully!');
            location.reload();
        } else {
            alert('Error: ' + (data.message || 'Failed to save BQ Date'));
        }
    })
    .catch(error => {
        console.error('Error:', error);
        alert('An error occurred while saving the date');
    });
}

function authorized(quotation_no) {
    if (confirm("Do you want to Authorize this Quote")) {
        let quotation_type = document.getElementById('quotation_type').value;
        if(!quotation_type){
            return;
        }
        const data = {
            quotation: quotation_no,
            quotation_type: quotation_type,
            _token: '<?php echo e(csrf_token()); ?>'
        };
        
        fetch("<?php echo e(route('quotes.authorize')); ?>", {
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
                location.reload();
            }
        });
    }
}

function printPage() {
    // Ensure BQ Date visibility is set before printing based on checkbox
    const checkbox = document.getElementById('showBqDateCheckbox');
    const bqDateValue = document.getElementById('bq-date-value');
    
    if (checkbox && bqDateValue) {
        if (checkbox.checked) {
            bqDateValue.style.display = 'inline';
        } else {
            bqDateValue.style.display = 'none';
        }
    }
    
    // Create a print-friendly version
    const printContent = document.querySelector('.quotation-container').innerHTML;
    const originalContent = document.body.innerHTML;
    
    // Replace entire body with just the quotation container
    document.body.innerHTML = `
        <!DOCTYPE html>
        <html>
        <head>
            <title>Quotation - <?php echo e($quotation->quotation_no); ?></title>
            <style>
                @page { margin: 10mm !important; size: A4; }
                * { margin: 0 !important; padding: 0 !important; box-sizing: border-box !important; }
                html, body { margin: 0 !important; padding: 0 !important; width: 100% !important; min-height: 100vh !important; }
                body { font-family: Arial, sans-serif !important; }
                .quotation-container { 
                    margin: 0 auto !important; 
                    padding: 10mm 10mm !important;
                    width: 100% !important;
                    max-width: 210mm !important;
                    height: auto !important;
                    min-height: auto !important;
                    box-shadow: none !important;
                    border: none !important;
                    background: white !important;
                }
                .header { 
                    display: flex !important;
                    justify-content: space-between !important;
                    align-items: flex-start !important;
                    margin: 0 !important;
                    padding: 0 !important;
                }
                .logo { margin: 0 !important; padding: 0 !important; }
                .logo img { width: 120px !important; height: auto !important; margin: 0 !important; padding: 0 !important; }
                .company-info { margin: 0 !important; padding: 0 !important; text-align: right !important; }
                .company-info h1 { 
                    margin: 0 !important; 
                    padding: 0 !important; 
                    font-size: 32px !important; 
                    color: #0047AB !important;
                    line-height: 1 !important;
                }
                .company-info p { margin: 2px 0 !important; padding: 0 !important; font-size: 14px !important; line-height: 1.2 !important; }
                .quotation-header { text-align: center !important; margin: 10px 0 !important; padding: 0 !important; }
                .quotation-header h2 { margin: 0 !important; padding: 0 !important; font-size: 24px !important; }
                .quotation-details-container { 
                    display: flex !important; 
                    justify-content: space-between !important; 
                    margin: 0 !important; 
                    padding: 0 !important; 
                }
                .quotation-details {
                    flex: 1 !important;
                    width: auto !important;
                    padding-right: 20px !important;
                    display: block !important;
                }
                .another-quotation-details {
                    flex: 0 0 auto !important;
                    width: auto !important;
                    display: block !important;
                    text-align: left !important;
                }
                .quotation-details p, .another-quotation-details p {
                    margin: 0 !important;
                    padding: 0 !important;
                    font-size: 11px !important;
                    line-height: 1.2 !important;
                }
                .another-quotation-details p {
                    white-space: nowrap !important;
                }
                table { width: 100% !important; border-collapse: collapse !important; margin: 10px 0 !important; }
                th, td { border: 1px solid #ddd !important; padding: 5px !important; font-size: 12px !important; }
                th { background-color: #f8f8f8 !important; }
                .quotation-total { text-align: right !important; margin: 5px 0 !important; padding: 0 !important; }
                .footer { text-align: center !important; margin: 15px 0 0 0 !important; padding: 0 !important; }
            </style>
        </head>
        <body>
            <div class="quotation-container">
                ${printContent}
            </div>
        </body>
        </html>
    `;
    
    window.print();
    
    // Restore original content
    document.body.innerHTML = originalContent;
    
    // Re-attach event listeners
    document.addEventListener('DOMContentLoaded', function() {
        document.getElementById('quotation_type').addEventListener('change', function () {
            if(this.value){
                document.getElementById('authorizedBtn').disabled=false;
            }else{
                document.getElementById('authorizedBtn').disabled=true;
            }
        });
    });
}

</script>

<style>
/* Screen styles */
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

/* PRINT STYLES - COMPLETE OVERHAUL */
@media print {
    /* COMPLETELY RESET EVERYTHING */
    * {
        margin: 0 !important;
        padding: 0 !important;
        box-sizing: border-box !important;
    }
    
    /* A4 page setup with proper margins to prevent clipping */
    @page {
        margin: 10mm !important;
        size: A4;
    }
    
    /* Hide entire page except quotation */
    body,
    html,
    #app,
    #root,
    .container-fluid,
    #layoutSidenav_content,
    main {
        margin: 0 !important;
        padding: 0 !important;
        width: 100% !important;
        min-height: 100vh !important;
        background: white !important;
    }
    
    /* Hide all layout elements */
    nav,
    .navbar,
    .sidebar,
    header,
    footer,
    .no-print,
    .container.mt-5,
    .btn,
    input,
    select,
    label,
    .d-flex.align-items-center {
        display: none !important;
        visibility: hidden !important;
        height: 0 !important;
        width: 0 !important;
        opacity: 0 !important;
    }
    
    /* Show ONLY the quotation container with proper margins */
    .quotation-container {
        display: block !important;
        visibility: visible !important;
        position: relative !important;
        margin: 0 auto !important;
        padding: 10mm 10mm !important;
        width: 100% !important;
        max-width: 210mm !important;
        height: auto !important;
        min-height: auto !important;
        background: white !important;
        box-shadow: none !important;
        border: none !important;
        border-radius: 0 !important;
        page-break-inside: avoid !important;
        page-break-after: avoid !important;
        -webkit-print-color-adjust: exact !important;
        print-color-adjust: exact !important;
    }
    
    /* Direct child styling - start from absolute top */
    .quotation-container > .header {
        display: flex !important;
        visibility: visible !important;
        margin: 0 !important;
        padding: 0 !important;
        position: relative !important;
        top: 0 !important;
        width: 100% !important;
        min-height: auto !important;
        border: none !important;
        justify-content: space-between !important;
        align-items: flex-start !important;
        page-break-inside: avoid !important;
    }
    
    /* Logo at absolute top-left */
    .quotation-container > .header > .logo {
        display: block !important;
        visibility: visible !important;
        margin: 0 !important;
        padding: 0 !important;
        width: auto !important;
        max-width: 150px !important;
        position: relative !important;
        top: 0 !important;
        left: 0 !important;
    }
    
    .quotation-container > .header > .logo > img {
        display: block !important;
        visibility: visible !important;
        margin: 0 !important;
        padding: 0 !important;
        width: 120px !important;
        max-width: 120px !important;
        height: auto !important;
        object-fit: contain !important;
        border: none !important;
    }
    
    /* Company info at top-right */
    .quotation-container > .header > .company-info {
        display: block !important;
        visibility: visible !important;
        margin: 0 !important;
        padding: 0 !important;
        text-align: right !important;
        position: relative !important;
        top: 0 !important;
        right: 0 !important;
    }
    
    .quotation-container > .header > .company-info > h1 {
        margin: 0 !important;
        padding: 0 !important;
        font-size: 28px !important;
        font-weight: 400 !important;
        color: #0047AB !important;
        white-space: nowrap !important;
        overflow: visible !important;
        line-height: 1 !important;
    }
    
    .quotation-container > .header > .company-info > p {
        margin: 0 !important;
        padding: 0 !important;
        font-size: 12px !important;
        line-height: 1.2 !important;
    }
    
    /* Quotation header */
    .quotation-container > .quotation-header {
        display: block !important;
        visibility: visible !important;
        margin: 5px 0 !important;
        padding: 0 !important;
        text-align: center !important;
        page-break-inside: avoid !important;
    }
    
    .quotation-container > .quotation-header > h2 {
        margin: 0 !important;
        padding: 0 !important;
        font-size: 22px !important;
    }
    
    /* Quotation details */
    .quotation-container > .quotation-details-container {
        display: flex !important;
        visibility: visible !important;
        margin: 0 !important;
        padding: 0 !important;
        justify-content: space-between !important;
        page-break-inside: avoid !important;
    }
    
    .quotation-container > .quotation-details-container > .quotation-details {
        display: block !important;
        visibility: visible !important;
        margin: 0 !important;
        padding: 0 !important;
        flex: 1 !important;
        width: auto !important;
        padding-right: 20px !important;
    }
    
    .quotation-container > .quotation-details-container > .another-quotation-details {
        display: block !important;
        visibility: visible !important;
        margin: 0 !important;
        padding: 0 !important;
        flex: 0 0 auto !important;
        width: auto !important;
        text-align: left !important;
    }
    
    .quotation-container > .quotation-details-container > .quotation-details > p {
        margin: 0 !important;
        padding: 0 !important;
        font-size: 11px !important;
        line-height: 1.2 !important;
    }

    .quotation-container > .quotation-details-container > .another-quotation-details > p {
        margin: 0 !important;
        padding: 0 !important;
        font-size: 11px !important;
        line-height: 1.2 !important;
        white-space: nowrap !important;
    }
    
    /* Table */
    .quotation-container > .quotation-table {
        display: table !important;
        visibility: visible !important;
        margin: 5px 0 !important;
        padding: 0 !important;
        width: 100% !important;
        border-collapse: collapse !important;
        page-break-inside: avoid !important;
    }
    
    .quotation-container > .quotation-table th,
    .quotation-container > .quotation-table td {
        padding: 3px !important;
        font-size: 10px !important;
        border: 1px solid #ddd !important;
        line-height: 1 !important;
    }
    
    .quotation-container > .quotation-table th {
        background-color: #f8f8f8 !important;
        -webkit-print-color-adjust: exact !important;
        print-color-adjust: exact !important;
    }
    
    /* Totals */
    .quotation-container > .quotation-total {
        display: block !important;
        visibility: visible !important;
        margin: 3px 0 !important;
        padding: 0 !important;
        text-align: right !important;
        page-break-inside: avoid !important;
    }
    
    .quotation-container > .quotation-total > p {
        margin: 0 !important;
        padding: 0 !important;
        font-size: 12px !important;
        line-height: 1 !important;
    }
    
    /* Horizontal rules */
    .quotation-container > hr {
        display: block !important;
        visibility: visible !important;
        margin: 5px 0 !important;
        padding: 0 !important;
        border: 1px solid #ddd !important;
        height: 1px !important;
        background: #ddd !important;
    }
    
    /* INR Price */
    .quotation-container > .inr-price {
        display: block !important;
        visibility: visible !important;
        margin: 3px 0 !important;
        padding: 0 !important;
        page-break-inside: avoid !important;
    }
    
    .quotation-container > .inr-price > p {
        margin: 0 !important;
        padding: 0 !important;
        font-size: 11px !important;
        line-height: 1.2 !important;
    }
    
    /* Headings */
    .quotation-container > h4 {
        display: block !important;
        visibility: visible !important;
        margin: 5px 0 3px 0 !important;
        padding: 0 !important;
        font-size: 12px !important;
        text-decoration: underline !important;
        page-break-inside: avoid !important;
    }
    
    /* Lists */
    .quotation-container > ol {
        display: block !important;
        visibility: visible !important;
        margin: 3px 0 !important;
        padding-left: 15px !important;
        page-break-inside: avoid !important;
    }
    
    .quotation-container > ol > li {
        margin: 0 !important;
        padding: 0 !important;
        font-size: 10px !important;
        line-height: 1.2 !important;
    }
    
    /* Footer */
    .quotation-container > .footer {
        display: block !important;
        visibility: visible !important;
        margin: 10px 0 0 0 !important;
        padding: 0 !important;
        text-align: center !important;
        page-break-inside: avoid !important;
    }
    
    .quotation-container > .footer > h2 {
        margin: 0 !important;
        padding: 0 !important;
        font-size: 14px !important;
        line-height: 1 !important;
    }
    
    .quotation-container > .footer > p {
        margin: 0 !important;
        padding: 0 !important;
        font-size: 11px !important;
        line-height: 1.2 !important;
    }
    
    /* BQ Date display control */
    #bq-date-value[style*="display: inline"],
    #bq-date-value[style*="display:inline"] {
        display: inline !important;
        visibility: visible !important;
    }
    
    #bq-date-value[style*="display: none"],
    #bq-date-value[style*="display:none"] {
        display: none !important;
    }
    
    /* Table row/page break handling */
    table {
        page-break-inside: auto !important;
    }
    
    tr {
        page-break-inside: avoid !important;
        page-break-after: auto !important;
    }
    
    thead {
        display: table-header-group !important;
    }
    
    /* Ensure no text wrapping issues */
    p, h1, h2, h3, h4, td, th, li {
        text-shadow: none !important;
        text-rendering: optimizeLegibility !important;
        -webkit-font-smoothing: antialiased !important;
    }
}
</style>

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
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\DigitalNeww\digitalnew\resources\views/quotations/print_quotes.blade.php ENDPATH**/ ?>