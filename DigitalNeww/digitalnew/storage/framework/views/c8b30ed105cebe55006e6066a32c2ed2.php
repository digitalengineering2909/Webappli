<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>All Salary Slips - <?php echo e($salaryRun->run_month->format('F Y')); ?></title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: Arial, sans-serif;
            font-size: 12px;
            padding: 20px;
            background: #f5f5f5;
        }
        
        .salary-slip-container {
            max-width: 800px;
            margin: 0 auto;
            background: white;
            border: 1px solid #ddd;
            page-break-after: always;
            break-after: page;
        }
        
        .salary-slip-container:last-child {
            page-break-after: auto;
            break-after: auto;
        }
        
        .header-title {
            text-align: center;
            font-size: 24px;
            font-weight: bold;
            padding: 15px;
            background: #0066cc;
            color: white;
        }
        
        .section-header {
            background: #0066cc;
            color: white;
            padding: 8px 15px;
            font-weight: bold;
            font-size: 14px;
        }
        
        .section-content {
            padding: 15px;
            border: 1px solid #ddd;
        }
        
        .company-info {
            display: grid;
            grid-template-columns: 1fr 150px;
            gap: 20px;
            margin-bottom: 10px;
        }
        
        .company-details {
            display: flex;
            flex-direction: column;
            gap: 5px;
        }
        
        .company-details div {
            display: flex;
            gap: 10px;
        }
        
        .company-details strong {
            min-width: 150px;
        }
        
        .logo-box {
            background: #f0f8ff;
            display: flex;
            align-items: center;
            justify-content: center;
            min-height: 120px;
            color: #999;
            font-size: 11px;
            text-align: center;
            padding: 10px;
        }
        
        .logo-box img {
            max-width: 100%;
            max-height: 100%;
        }
        
        .employee-info {
            display: flex;
            flex-direction: column;
            gap: 5px;
        }
        
        .employee-info div {
            display: flex;
            gap: 10px;
        }
        
        .employee-info strong {
            min-width: 150px;
        }
        
        .earnings-deductions {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 15px;
            margin-top: 10px;
        }
        
        .earnings-table, .deductions-table {
            width: 100%;
            border-collapse: collapse;
        }
        
        .earnings-table th, .deductions-table th {
            background: #0066cc;
            color: white;
            padding: 8px;
            text-align: left;
            font-weight: bold;
            border: 1px solid #004499;
        }
        
        .earnings-table td, .deductions-table td {
            padding: 6px 8px;
            border: 1px solid #ddd;
        }
        
        .earnings-table tr:last-child, .deductions-table tr:last-child {
            background: #e6f2ff;
            font-weight: bold;
        }
        
        .earnings-table tr:last-child td, .deductions-table tr:last-child td {
            background: #e6f2ff;
        }
        
        .net-pay-section {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 15px;
            margin-top: 10px;
            background: #e6f2ff;
            padding: 12px;
            border: 1px solid #0066cc;
        }
        
        .net-pay-section div {
            display: flex;
            flex-direction: column;
            gap: 5px;
        }
        
        .net-pay-section strong {
            font-size: 14px;
        }
        
        .signature-section {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 15px;
            margin-top: 20px;
        }
        
        .signature-box {
            background: #e6f2ff;
            padding: 15px;
            border: 1px solid #0066cc;
            min-height: 80px;
        }
        
        .signature-box strong {
            display: block;
            margin-bottom: 40px;
        }
        
        .footer {
            text-align: center;
            padding: 15px;
            margin-top: 20px;
            font-size: 18px;
            font-weight: bold;
        }
        
        .footer .sum {
            color: #000;
        }
        
        .footer .hr {
            color: #0066cc;
        }
        
        .print-button {
            text-align: center;
            padding: 20px;
            background: #f5f5f5;
            margin-bottom: 20px;
        }
        
        .print-button button {
            background: #0066cc;
            color: white;
            border: none;
            padding: 12px 30px;
            font-size: 16px;
            cursor: pointer;
            border-radius: 5px;
        }
        
        .print-button button:hover {
            background: #0052a3;
        }
        
        @media print {
            .print-button {
                display: none !important;
            }
            
            * {
                -webkit-print-color-adjust: exact !important;
                print-color-adjust: exact !important;
                color-adjust: exact !important;
            }
            
            body {
                background: white !important;
                padding: 0;
            }
            
            .salary-slip-container {
                border: none;
                box-shadow: none;
                page-break-after: always;
                break-after: page;
                margin-bottom: 0;
            }
            
            .salary-slip-container:last-child {
                page-break-after: auto;
                break-after: auto;
            }
            
            .header-title {
                background: #0066cc !important;
                color: white !important;
                -webkit-print-color-adjust: exact !important;
                print-color-adjust: exact !important;
            }
            
            div[style*="background: #e6f2ff"] {
                background: #e6f2ff !important;
                border-bottom: 2px solid #0066cc !important;
                -webkit-print-color-adjust: exact !important;
                print-color-adjust: exact !important;
            }
            
            div[style*="color: #0066cc"] strong {
                color: #0066cc !important;
                -webkit-print-color-adjust: exact !important;
                print-color-adjust: exact !important;
            }
            
            .section-header {
                background: #0066cc !important;
                color: white !important;
                -webkit-print-color-adjust: exact !important;
                print-color-adjust: exact !important;
            }
            
            .earnings-table th, .deductions-table th {
                background: #0066cc !important;
                color: white !important;
                -webkit-print-color-adjust: exact !important;
                print-color-adjust: exact !important;
            }
            
            .earnings-table tr:last-child td, .deductions-table tr:last-child td {
                background: #e6f2ff !important;
                -webkit-print-color-adjust: exact !important;
                print-color-adjust: exact !important;
            }
            
            .net-pay-section {
                background: #e6f2ff !important;
                border: 1px solid #0066cc !important;
                -webkit-print-color-adjust: exact !important;
                print-color-adjust: exact !important;
            }
            
            .signature-box {
                background: #e6f2ff !important;
                border: 1px solid #0066cc !important;
                -webkit-print-color-adjust: exact !important;
                print-color-adjust: exact !important;
            }
            
            .logo-box {
                background: #f0f8ff !important;
                -webkit-print-color-adjust: exact !important;
                print-color-adjust: exact !important;
            }
            
            .footer .hr {
                color: #0066cc !important;
                -webkit-print-color-adjust: exact !important;
                print-color-adjust: exact !important;
            }
            
            @page {
                margin: 0.5cm;
                size: A4;
            }
        }
    </style>
</head>
<body>
    <div class="print-button">
        <button onclick="window.print()">🖨️ Print All Salary Slips</button>
    </div>
    
    <?php $__currentLoopData = $allSlipsData; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $slipData): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <?php
            $item = $slipData['item'];
            $attendance = $slipData['attendance'];
            $earnings = $slipData['earnings'];
            $deductions = $slipData['deductions'];
            $totalEarnings = $slipData['totalEarnings'];
            $totalDeductions = $slipData['totalDeductions'];
            $netPay = $slipData['netPay'];
            $amountInWords = $slipData['amountInWords'];
            $projectBasedCredits = $slipData['projectBasedCredits'];
            $projectBasedDebits = $slipData['projectBasedDebits'];
            $gstTypeCredits = $slipData['gstTypeCredits'];
            $salaryTypeCredits = $slipData['salaryTypeCredits'];
            $debitComponents = $slipData['debitComponents'] ?? collect();
            $creditComponents = $slipData['creditComponents'] ?? collect();
            $attendanceDeductionAmount = $slipData['attendanceDeductionAmount'] ?? 0;
            $isLast = $index === count($allSlipsData) - 1;
        ?>
        
        <div class="salary-slip-container" style="<?php echo e(!$isLast ? 'page-break-after: always; break-after: page;' : ''); ?>">
            <div class="header-title">Salary Slip</div>
            <div style="text-align: center; padding: 10px; background: #e6f2ff; border-bottom: 2px solid #0066cc;">
                <strong style="font-size: 16px; color: #0066cc;">For <?php echo e(strtoupper($salaryRun->run_month->format('F-Y'))); ?></strong>
            </div>
            
            <div class="section-content">
                <div class="section-header" style="margin: -15px -15px 15px -15px; padding: 8px 15px;">Company Information</div>
                
                <div class="company-info">
                    <div class="company-details">
                        <div>
                            <strong>Company Name :</strong>
                            <span><?php echo e($company->company_name ?? 'N/A'); ?></span>
                        </div>
                        <div>
                            <strong>Company Address :</strong>
                            <span><?php echo e($company->address ?? 'N/A'); ?><?php echo e($company->city ? ', ' . $company->city : ''); ?><?php echo e($company->state_name ? ', ' . $company->state_name : ''); ?><?php echo e($company->pin_code ? ' - ' . $company->pin_code : ''); ?></span>
                        </div>
                        <div>
                            <strong>Company Phone no :</strong>
                            <span><?php echo e($company->mobile_no ?? 'N/A'); ?></span>
                        </div>
                        <div>
                            <strong>Company Email Address :</strong>
                            <span><?php echo e($company->email_id ?? 'N/A'); ?></span>
                        </div>
                    </div>
                    <div class="logo-box">
                        <?php if($companyMain && $companyMain->logo): ?>
                            <img src="<?php echo e(asset('storage/' . $companyMain->logo)); ?>" alt="Company Logo">
                        <?php else: ?>
                            <div>COMPANY LOGO HERE</div>
                        <?php endif; ?>
                    </div>
                </div>
                
                <div class="section-header" style="margin: 15px -15px -15px -15px; padding: 8px 15px;">Employee Information</div>
                
                <div class="employee-info" style="margin-top: 15px;">
                    <div>
                        <strong>Employee Name :</strong>
                        <span><?php echo e($item->employee->name ?? 'N/A'); ?></span>
                    </div>
                    <div>
                        <strong>Employee Address :</strong>
                        <span><?php echo e($item->employee->address ?? ($item->employee->present_address ?? 'N/A')); ?></span>
                    </div>
                    <div>
                        <strong>Employee Phone no :</strong>
                        <span><?php echo e($item->employee->phone ?? ($item->employee->mobile_regular ?? 'N/A')); ?></span>
                    </div>
                    <div>
                        <strong>Employee Email ID :</strong>
                        <span><?php echo e($item->employee->email ?? 'N/A'); ?></span>
                    </div>
                </div>
            </div>
            
            <div class="section-content" style="margin-top: 10px;">
                <div class="earnings-deductions">
                    <div>
                        <table class="earnings-table">
                            <thead>
                                <tr>
                                    <th>Earnings</th>
                                    <th>Amount</th>
                                </tr>
                            </thead>
                            <tbody>
                                
                                <tr>
                                    <td>Basic</td>
                                    <td style="text-align: right;">₹ <?php echo e(number_format($earnings['basic'] ?? 0, 0)); ?></td>
                                </tr>
                                
                                
                                <?php if(isset($salaryTypeCredits) && count($salaryTypeCredits) > 0): ?>
                                    <?php $__currentLoopData = $salaryTypeCredits; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $salaryTypeCredit): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <tr>
                                        <td><?php echo e($salaryTypeCredit['label'] ?? $salaryTypeCredit['name']); ?></td>
                                        <td style="text-align: right;">₹ <?php echo e(number_format($salaryTypeCredit['amount'], 0)); ?></td>
                                    </tr>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                <?php endif; ?>
                                
                                
                                <?php if(isset($gstTypeCredits) && count($gstTypeCredits) > 0): ?>
                                    <?php $__currentLoopData = $gstTypeCredits; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $gstCredit): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <tr>
                                        <td><?php echo e($gstCredit['name']); ?></td>
                                        <td style="text-align: right;">₹ <?php echo e(number_format($gstCredit['amount'], 0)); ?></td>
                                    </tr>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                <?php endif; ?>
                                
                                
                                <?php if(isset($projectBasedCredits) && count($projectBasedCredits) > 0): ?>
                                    <?php $__currentLoopData = $projectBasedCredits; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $projectCredit): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <tr>
                                        <td><?php echo e($projectCredit['name']); ?> (<?php echo e($projectCredit['project']); ?>)</td>
                                        <td style="text-align: right;">₹ <?php echo e(number_format($projectCredit['amount'], 0)); ?></td>
                                    </tr>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                <?php endif; ?>
                                
                                
                                <?php if(isset($earnings['overtime_pay']) && $earnings['overtime_pay'] > 0): ?>
                                <tr>
                                    <td>Overtime</td>
                                    <td style="text-align: right;">₹ <?php echo e(number_format($earnings['overtime_pay'], 0)); ?></td>
                                </tr>
                                <?php endif; ?>

                                
                                <tr>
                                    <td>OTHER ALLOWANCE</td>
                                    <td style="text-align: right;">₹ <?php echo e(number_format($item->other_allowance_amount ?? 0, 0)); ?></td>
                                </tr>

                                <tr>
                                    <td><strong>Total Earnings</strong></td>
                                    <td style="text-align: right;"><strong>₹ <?php echo e(number_format($totalEarnings, 0)); ?></strong></td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                    
                    <div>
                        <table class="deductions-table">
                            <thead>
                                <tr>
                                    <th>Deductions</th>
                                    <th>Amount</th>
                                </tr>
                            </thead>
                            <tbody>
                                
                                <?php if(isset($debitComponents) && $debitComponents->count() > 0): ?>
                                    <?php $__currentLoopData = $debitComponents; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $debitComp): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <tr>
                                        <td><?php echo e($debitComp->label ?? ($debitComp->salaryType->name ?? 'Deduction')); ?></td>
                                        <td style="text-align: right;">₹ <?php echo e(number_format($debitComp->amount, 0)); ?></td>
                                    </tr>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                <?php endif; ?>
                                
                                
                                <?php if(isset($projectBasedDebits) && count($projectBasedDebits) > 0): ?>
                                    <?php $__currentLoopData = $projectBasedDebits; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $projectDebit): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <tr>
                                        <td><?php echo e($projectDebit['name']); ?> (<?php echo e($projectDebit['project']); ?>)</td>
                                        <td style="text-align: right;">₹ <?php echo e(number_format($projectDebit['amount'], 0)); ?></td>
                                    </tr>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                <?php endif; ?>
                                
                                
                                <?php if((!isset($debitComponents) || $debitComponents->count() == 0) && isset($deductions['other_deduction']) && $deductions['other_deduction'] > 0): ?>
                                <tr>
                                    <td>Other Deduction</td>
                                    <td style="text-align: right;">₹ <?php echo e(number_format($deductions['other_deduction'], 0)); ?></td>
                                </tr>
                                <?php endif; ?>

                                
                                <?php if(isset($attendanceDeductionAmount) && $attendanceDeductionAmount > 0): ?>
                                <tr>
                                    <td>SHORT HOUR DEDUCTION</td>
                                    <td style="text-align: right;">₹ <?php echo e(number_format($attendanceDeductionAmount, 0)); ?></td>
                                </tr>
                                <?php endif; ?>

                                <tr>
                                    <td><strong>Total Deductions</strong></td>
                                    <td style="text-align: right;"><strong>₹ <?php echo e(number_format($totalDeductions, 0)); ?></strong></td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
                
                <div class="net-pay-section">
                    <div>
                        <strong>Net Pay</strong>
                        <span style="font-size: 18px; font-weight: bold;">₹ <?php echo e(number_format($netPay, 0)); ?></span>
                    </div>
                    <div>
                        <strong>In Words :</strong>
                        <span><?php echo e($amountInWords); ?></span>
                    </div>
                </div>
                
                <div class="signature-section">
                    <div class="signature-box">
                        <strong>Prepared By :</strong>
                    </div>
                    <div class="signature-box">
                        <strong>Received By :</strong>
                    </div>
                </div>
            </div>
            
            <div class="footer">
                <span class="sum">DEE</span><span class="hr">HR</span>
            </div>
        </div>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    
    <script>
        window.onload = function() {
            setTimeout(function() {
                window.print();
            }, 500);
        };
    </script>
</body>
</html>

<?php /**PATH D:\DigitalNeww\digitalnew\resources\views/hr/salary-runs/print-all-salary-slips.blade.php ENDPATH**/ ?>