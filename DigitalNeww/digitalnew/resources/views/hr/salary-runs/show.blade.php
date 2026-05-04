@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 mb-0 text-gray-800">Salary Run – {{ $salaryRun->run_month->format('F Y') }}</h1>
            <p class="text-muted mb-0">
                Status: <strong>{{ ucfirst($salaryRun->status) }}</strong> •
                Employees: {{ $salaryRun->items->count() }}
            </p>
        </div>
        <div class="d-flex gap-2">
            <a href="{{ route('hr.salary-runs.index') }}" class="btn btn-secondary">
                <i class="fas fa-arrow-left me-1"></i> Back
            </a>
            <a href="{{ route('hr.salary-runs.export.csv', $salaryRun) }}" class="btn btn-outline-success">
                <i class="fas fa-file-excel me-1"></i> Excel
            </a>
            <a href="{{ route('hr.salary-runs.export.pdf', $salaryRun) }}" class="btn btn-outline-danger">
                <i class="fas fa-file-pdf me-1"></i> PDF
            </a>
            <a href="{{ route('hr.salary-runs.print-all-salary-slips', $salaryRun) }}" target="_blank" class="btn btn-outline-primary">
                <i class="fas fa-print me-1"></i> Print All Salary Slips
            </a>
            @if(!$salaryRun->isApproved())
                <form action="{{ route('hr.salary-runs.approve', $salaryRun) }}" method="POST">
                    @csrf
                    @method('PATCH')
                    <button class="btn btn-info"><i class="fas fa-check me-1"></i>Approve</button>
                </form>
            @endif
            @if($salaryRun->isApproved() && !$salaryRun->isLocked())
                <form action="{{ route('hr.salary-runs.lock', $salaryRun) }}" method="POST">
                    @csrf
                    @method('PATCH')
                    <button class="btn btn-success"><i class="fas fa-lock me-1"></i>Lock</button>
                </form>
            @endif
        </div>
    </div>

    @foreach (['success','error','info'] as $flash)
        @if(session($flash))
            <div class="alert alert-{{ $flash === 'error' ? 'danger' : ($flash === 'info' ? 'info' : 'success') }}">
                {{ session($flash) }}
            </div>
        @endif
    @endforeach

    <div class="card shadow mb-4">
        <div class="card-header bg-primary text-white">
            <h6 class="mb-0"><i class="fas fa-users me-2"></i>Employees ({{ $salaryRun->items->count() }})</h6>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-bordered table-hover mb-0" id="salaryRunTable">
                    <thead class="table-light">
                        <tr>
                            <th style="position: sticky; left: 0; background: white; z-index: 10; min-width: 200px;">Employee</th>
                            <th class="text-center">Present Days</th>
                            <th class="text-center" style="background-color: #e7f3ff;">Total Present Days</th>
                            <th class="text-center">Total Days</th>
                            <th class="text-center">Leave Days</th>
                            <th class="text-center">Leave Deduction</th>
                            <th class="text-center">Emergency Leave</th>
                            <th class="text-center">Holidays</th>
                            <th class="text-center">OT Hours</th>
                            <th class="text-center">OT Amount</th>
                            <th class="text-center" style="background-color: #fff3cd;">Expected Hours</th>
                            <th class="text-center" style="background-color: #fff3cd;">Actual Hours</th>
                            <th class="text-center" style="background-color: #fff3cd;">Shortfall Hours</th>
                            <th class="text-center" style="background-color: #f8d7da;">Attendance Deduction</th>
                            <th class="text-center">Basic</th>
                            <th class="text-center">Total</th>
                            
                            @php
                                $creditTypes = $enabledSalaryTypes->where('entry_type', 'credit');
                                $debitTypes = $enabledSalaryTypes->where('entry_type', 'debit');
                            @endphp
                            
                            @foreach($creditTypes as $type)
                                <th class="text-center" style="background-color: #d4edda;">
                                    {{ $type->name }}<br>
                                    <small class="text-success">(Credit)</small>
                                </th>
                            @endforeach
                            
                            <th class="text-center" style="background-color: #d4edda;">OTHER ALLOWANCE<br><small class="text-success">(Credit)</small></th>
                            <th class="text-center">Gross</th>
                            
                            @foreach($debitTypes as $type)
                                <th class="text-center" style="background-color: #f8d7da;">
                                    {{ $type->name }}<br>
                                    <small class="text-danger">(Debit)</small>
                                </th>
                            @endforeach
                            
                            <th class="text-center">Leave Deduction</th>
                            <th class="text-center">Net Salary</th>
                            <th class="text-center">Salary Slip</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($salaryRun->items as $item)
                            @php
                                $meta = $item->calculation_meta ?? [];
                                $components = $item->components ?? collect();
                                
                                // Use stored values from database
                                $presentDays = $item->present_days ?? 0;
                                $totalDays = $item->total_days ?? $startDate->daysInMonth;
                                $leaveDays = $item->leave_days ?? 0;
                                $emergencyLeaveDays = $item->emergency_leave_days ?? 0;
                                $holidayDays = $item->holiday_days ?? 0;
                                $leaveDeductionAmount = $item->leave_deduction_amount ?? 0;
                                $otherAllowance = $item->other_allowance_amount ?? 0;
                                $gross = $item->gross_amount ?? 0;
                                
                                // Get attendance deduction values from database
                                $expectedHours = $item->expected_hours ?? 0;
                                $actualHours = $item->actual_hours ?? 0;
                                $shortfallHours = $item->shortfall_hours ?? 0;
                                $attendanceDeductionAmount = $item->attendance_deduction_amount ?? 0;
                                $attendanceDeductionHours = $item->attendance_deduction_hours ?? 0;
                                
                                // Get total present days from calculation_meta
                                $attendanceDeductionMeta = $meta['attendance_deduction'] ?? [];
                                $totalPresentDays = $attendanceDeductionMeta['total_present_days'] ?? $presentDays;
                                $sundaysCount = $attendanceDeductionMeta['sundays_count'] ?? 0;
                                $holidaysCountMeta = $attendanceDeductionMeta['holidays_count'] ?? 0;
                                
                                // Get original basic and total from calculation_meta (stored there)
                                $originalBasic = $meta['original_basic'] ?? $item->basic_amount;
                                $originalTotal = $meta['original_total'] ?? $item->total_amount;
                                
                                // Group components by salary_type_id (from salary_run_item_components table)
                                $componentsByType = $components->groupBy('salary_type_id')->map(function($group) {
                                    return $group->sum('amount');
                                });
                                
                                // Get leave details from calculation_meta for tooltip (if available)
                                $leaveDetails = $meta['leave_details'] ?? [];
                                $payableLeaveDays = $leaveDetails['payable_leave_days'] ?? 0;
                                $nonPayableLeaveDays = $leaveDetails['non_payable_leave_days'] ?? 0;
                            @endphp
                            <tr>
                                <td style="position: sticky; left: 0; background: white; z-index: 9;">
                                    <strong>{{ $item->employee->name ?? 'N/A' }}</strong>
                                    <div class="text-muted small">{{ $item->employee->employee_id ?? '' }}</div>
                                    <div class="text-muted small">{{ $item->employee->department->name ?? '' }}</div>
                                </td>
                                <td class="text-center">
                                    <strong>{{ number_format($presentDays, 1) }}</strong>
                                </td>
                                <td class="text-center" style="background-color: #e7f3ff;">
                                    <strong>{{ number_format($totalPresentDays, 1) }}</strong>
                                    @if($sundaysCount > 0 || $holidaysCountMeta > 0)
                                        <div class="text-muted small">
                                            ({{ number_format($presentDays, 0) }} + {{ $sundaysCount }}S + {{ $holidaysCountMeta }}H)
                                        </div>
                                    @endif
                                </td>
                                <td class="text-center">
                                    <strong>{{ $totalDays }}</strong>
                                </td>
                                <td class="text-center">
                                    @if($leaveDays > 0)
                                        @php
                                            $tooltipHtml = '<div style="text-align: left; min-width: 200px;">';
                                            $tooltipHtml .= '<div style="margin-bottom: 8px;"><strong>Leave Summary:</strong></div>';
                                            if ($payableLeaveDays > 0) {
                                                $tooltipHtml .= '<div style="color: #28a745; margin-bottom: 4px;">✓ Payable: <strong>' . number_format($payableLeaveDays, 0) . ' days</strong></div>';
                                            }
                                            if ($nonPayableLeaveDays > 0) {
                                                $tooltipHtml .= '<div style="color: #dc3545; margin-bottom: 4px;">✗ Non-Payable: <strong>' . number_format($nonPayableLeaveDays, 0) . ' days</strong></div>';
                                            }
                                            $tooltipHtml .= '</div>';
                                        @endphp
                                        <span class="badge bg-info" 
                                              data-bs-toggle="tooltip" 
                                              data-bs-placement="top"
                                              data-bs-html="true"
                                              data-bs-title="{{ $tooltipHtml }}"
                                              style="cursor: help;">
                                            {{ number_format($leaveDays, 0) }}
                                        </span>
                                    @else
                                        <span class="text-muted">0</span>
                                    @endif
                                </td>
                                <td class="text-center">
                                    <span class="badge bg-danger">
                                        ₹{{ number_format($leaveDeductionAmount, 2) }}
                                    </span>
                                </td>
                                <td class="text-center">
                                    <span class="badge bg-warning">{{ $emergencyLeaveDays }}</span>
                                </td>
                                <td class="text-center">
                                    <span class="badge bg-success">{{ $holidayDays }}</span>
                                </td>
                                <td class="text-center">
                                    <strong>{{ number_format($item->ot_hours ?? 0, 2) }}</strong>
                                </td>
                                <td class="text-center">
                                    <strong>₹{{ number_format($item->ot_amount ?? 0, 2) }}</strong>
                                </td>
                                <td class="text-center" style="background-color: #fff3cd;">
                                    <strong>{{ number_format($expectedHours, 2) }} hrs</strong>
                                    @php
                                        $expectedDays = $attendanceDeductionMeta['present_days'] ?? 0;
                                        $expectedDays += ($leaveDays ?? 0);
                                        $expectedDays += ($sundaysCount ?? 0);
                                        $expectedDays += ($holidaysCountMeta ?? 0);
                                        $workingHours = $attendanceDeductionMeta['working_hours'] ?? 8;
                                    @endphp
                                    @if($expectedDays > 0)
                                        <div class="text-muted small">
                                            ({{ number_format($expectedDays, 0) }} days × {{ number_format($workingHours, 2) }} hrs)
                                        </div>
                                    @endif
                                </td>
                                <td class="text-center" style="background-color: #fff3cd;">
                                    <strong>{{ number_format($actualHours, 2) }} hrs</strong>
                                    @if($actualHours > 0 && isset($attendanceDeductionMeta['actual_net_hours']))
                                        <div class="text-muted small">
                                            Net: {{ number_format($attendanceDeductionMeta['actual_net_hours'], 2) }} hrs
                                        </div>
                                    @endif
                                </td>
                                <td class="text-center" style="background-color: #fff3cd;">
                                    <strong class="text-danger">{{ number_format($shortfallHours, 2) }} hrs</strong>
                                </td>
                                <td class="text-center" style="background-color: #f8d7da;" 
                                    @if($shortfallHours > 0)
                                    data-bs-toggle="tooltip" 
                                    data-bs-placement="top" 
                                    title="Expected: {{ number_format($expectedHours, 2) }} hrs | Actual: {{ number_format($actualHours, 2) }} hrs | Shortfall: {{ number_format($shortfallHours, 2) }} hrs @ ₹ {{ number_format($shortfallHours > 0 ? ($attendanceDeductionAmount / $shortfallHours) : 0, 2) }}/hr"
                                    @endif>
                                    <strong class="text-danger">
                                        ₹{{ number_format($attendanceDeductionAmount, 2) }}
                                    </strong>
                                    @if($attendanceDeductionHours > 0)
                                        <div class="text-muted small">
                                            ({{ number_format($attendanceDeductionHours, 2) }} hrs)
                                        </div>
                                    @endif
                                    @if($shortfallHours > 0)
                                        <div class="text-muted small" style="font-size: 10px;">
                                            Shortfall: {{ number_format($shortfallHours, 2) }} hrs
                                        </div>
                                    @endif
                                </td>
                                <td class="text-center">
                                    <strong>₹{{ number_format($item->basic_amount, 2) }}</strong>
                                    <div class="text-muted small">Original: ₹{{ number_format($originalBasic, 2) }}</div>
                                </td>
                                <td class="text-center">
                                    <strong>₹{{ number_format($item->total_amount, 2) }}</strong>
                                    <div class="text-muted small">Original: ₹{{ number_format($originalTotal, 2) }}</div>
                                </td>
                                
                                {{-- Credit Salary Types Columns --}}
                                @foreach($creditTypes as $type)
                                    @php
                                        $typeAmount = $componentsByType->get($type->id, 0);
                                    @endphp
                                    <td class="text-center" style="background-color: #f0f8f0;">
                                        <strong class="text-success">
                                            ₹{{ number_format($typeAmount, 2) }}
                                        </strong>
                                    </td>
                                @endforeach
                                
                                {{-- OTHER ALLOWANCE Column --}}
                                <td class="text-center" style="background-color: #f0f8f0;">
                                    <strong class="text-success">
                                        ₹{{ number_format($otherAllowance, 2) }}
                                    </strong>
                                </td>
                                
                                {{-- Gross Column --}}
                                <td class="text-center">
                                    <strong>₹{{ number_format($gross, 0) }}</strong>
                                </td>
                                
                                {{-- Debit Salary Types Columns --}}
                                @foreach($debitTypes as $type)
                                    @php
                                        $typeAmount = $componentsByType->get($type->id, 0);
                                    @endphp
                                    <td class="text-center" style="background-color: #fff0f0;">
                                        <strong class="text-danger">
                                            ₹{{ number_format($typeAmount, 2) }}
                                        </strong>
                                    </td>
                                @endforeach
                                
                                <td class="text-center">
                                    <strong class="text-danger">
                                        ₹{{ number_format($leaveDeductionAmount, 2) }}
                                    </strong>
                                </td>
                                <td class="text-center">
                                    @php
                                        // Calculate Net Salary as: (Gross + OT Amount) - (Debits Total + Attendance Deduction)
                                        $debitsTotal = 0;
                                        foreach($debitTypes as $type) {
                                            $debitsTotal += $componentsByType->get($type->id, 0);
                                        }
                                        $displayNet = round(($gross + ($item->ot_amount ?? 0)) - ($debitsTotal + $attendanceDeductionAmount), 0);
                                    @endphp
                                    <strong class="text-primary">₹{{ number_format($displayNet, 0) }}</strong>
                                    <!-- <div class="text-muted small">Stored: ₹{{ number_format($item->net_amount, 2) }}</div> -->
                                </td>
                                <td class="text-center">
                                    <a href="{{ route('hr.salary-runs.items.salary-slip', ['salaryRun' => $salaryRun, 'item' => $item]) }}" 
                                       target="_blank"
                                       class="btn btn-sm btn-primary">
                                        <i class="fas fa-print me-1"></i> Print
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="{{ 16 + $creditTypes->count() + 1 + 1 + $debitTypes->count() + 1 + 1 + 1 }}" class="text-center text-muted py-4">
                                    No employees processed.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                    <tfoot class="table-light">
                        <tr>
                            <th style="position: sticky; left: 0; background: white; z-index: 10;">Total</th>
                            <th class="text-center" id="totalPresentDays">-</th>
                            <th class="text-center" style="background-color: #e7f3ff;" id="totalTotalPresentDays">-</th>
                            <th class="text-center">-</th>
                            <th class="text-center" id="totalLeaveDays">-</th>
                            <th class="text-center" id="totalLeaveDeduction">-</th>
                            <th class="text-center" id="totalEmergencyLeave">-</th>
                            <th class="text-center" id="totalHolidays">-</th>
                            <th class="text-center" id="totalOtHours">-</th>
                            <th class="text-center" id="totalOtAmount">-</th>
                            <th class="text-center" style="background-color: #fff3cd;" id="totalExpectedHours">-</th>
                            <th class="text-center" style="background-color: #fff3cd;" id="totalActualHours">-</th>
                            <th class="text-center" style="background-color: #fff3cd;" id="totalShortfallHours">-</th>
                            <th class="text-center" style="background-color: #f8d7da;" id="totalAttendanceDeduction">-</th>
                            <th class="text-center" id="totalBasic">-</th>
                            <th class="text-center" id="totalTotal">-</th>
                            
                            @foreach($creditTypes as $type)
                                <th class="text-center" id="totalCredit{{ $type->id }}">-</th>
                            @endforeach
                            
                            <th class="text-center" style="background-color: #d4edda;" id="totalOtherAllowance">-</th>
                            <th class="text-center" id="totalGross">-</th>
                            
                            @foreach($debitTypes as $type)
                                <th class="text-center" id="totalDebit{{ $type->id }}">-</th>
                            @endforeach
                            
                            <th class="text-center" id="totalLeaveDeductionFooter">-</th>
                            <th class="text-center" id="totalNet">-</th>
                            <th class="text-center">-</th>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Initialize Bootstrap tooltips
    const tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
    const tooltipList = tooltipTriggerList.map(function (tooltipTriggerEl) {
        return new bootstrap.Tooltip(tooltipTriggerEl);
    });
    
    // Calculate totals
    let totalPresentDays = 0;
    let totalTotalPresentDays = 0;
    let totalLeaveDays = 0;
    let totalLeaveDeduction = 0;
    let totalEmergencyLeave = 0;
    let totalHolidays = 0;
    let totalOtHours = 0;
    let totalOtAmount = 0;
    let totalExpectedHours = 0;
    let totalActualHours = 0;
    let totalShortfallHours = 0;
    let totalAttendanceDeduction = 0;
    let totalBasic = 0;
    let totalTotal = 0;
    let totalOtherAllowance = 0;
    let totalGross = 0;
    let totalNet = 0;
    
    const creditTypeTotals = {};
    const debitTypeTotals = {};
    @foreach($creditTypes as $type)
        creditTypeTotals[{{ $type->id }}] = 0;
    @endforeach
    @foreach($debitTypes as $type)
        debitTypeTotals[{{ $type->id }}] = 0;
    @endforeach
    
    document.querySelectorAll('#salaryRunTable tbody tr').forEach(function(row) {
        const presentDays = parseFloat(row.querySelector('td:nth-child(2)')?.textContent || 0) || 0;
        const totalPresentDaysValue = parseFloat(row.querySelector('td:nth-child(3) strong')?.textContent || 0) || 0;
        const leaveDays = parseFloat(row.querySelector('td:nth-child(5) .badge')?.textContent || 0) || 0;
        const leaveDeduction = parseFloat(row.querySelector('td:nth-child(6) .badge')?.textContent.replace(/[₹,]/g, '') || 0) || 0;
        const emergencyLeave = parseFloat(row.querySelector('td:nth-child(7) .badge')?.textContent || 0) || 0;
        const holidays = parseFloat(row.querySelector('td:nth-child(8) .badge')?.textContent || 0) || 0;
        const otHours = parseFloat(row.querySelector('td:nth-child(9)')?.textContent || 0) || 0;
        const otAmount = parseFloat(row.querySelector('td:nth-child(10)')?.textContent.replace(/[₹,]/g, '') || 0) || 0;
        const expectedHours = parseFloat(row.querySelector('td:nth-child(11) strong')?.textContent.replace(/hrs/g, '') || 0) || 0;
        const actualHours = parseFloat(row.querySelector('td:nth-child(12) strong')?.textContent.replace(/hrs/g, '') || 0) || 0;
        const shortfallHours = parseFloat(row.querySelector('td:nth-child(13) strong')?.textContent.replace(/hrs/g, '') || 0) || 0;
        const attendanceDeduction = parseFloat(row.querySelector('td:nth-child(14) strong')?.textContent.replace(/[₹,]/g, '') || 0) || 0;
        const basic = parseFloat(row.querySelector('td:nth-child(15) strong')?.textContent.replace(/[₹,]/g, '') || 0) || 0;
        const total = parseFloat(row.querySelector('td:nth-child(16) strong')?.textContent.replace(/[₹,]/g, '') || 0) || 0;
        const gross = parseFloat(row.querySelector('td:nth-child({{ 16 + $creditTypes->count() + 2 }}) strong')?.textContent.replace(/[₹,]/g, '') || 0) || 0;

        // Calculate debits total by summing all debit columns
        let debitsTotal = 0;
        @foreach($debitTypes as $index => $type)
            const debit{{ $type->id }}Value = parseFloat(row.querySelector('td:nth-child({{ 18 + $creditTypes->count() + $index }}) strong')?.textContent.replace(/[₹,]/g, '') || 0) || 0;
            debitsTotal += debit{{ $type->id }}Value;
        @endforeach

        // Calculate Net Salary as: (Gross + OT Amount) - (Debits Total + Attendance Deduction)
        const calculatedNet = Math.round((gross + otAmount) - (debitsTotal + attendanceDeduction));

        const otherAllowance = parseFloat(row.querySelector('td:nth-child({{ 16 + $creditTypes->count() + 1 }}) strong')?.textContent.replace(/[₹,]/g, '') || 0) || 0;
        
        totalPresentDays += presentDays;
        totalTotalPresentDays += totalPresentDaysValue;
        totalLeaveDays += leaveDays;
        totalLeaveDeduction += leaveDeduction;
        totalEmergencyLeave += emergencyLeave;
        totalHolidays += holidays;
        totalOtHours += otHours;
        totalOtAmount += otAmount;
        totalExpectedHours += expectedHours;
        totalActualHours += actualHours;
        totalShortfallHours += shortfallHours;
        totalAttendanceDeduction += attendanceDeduction;
        totalBasic += basic;
        totalTotal += total;
        totalOtherAllowance += otherAllowance;
        totalGross += gross;
        totalNet += calculatedNet;
        
        // Calculate salary type totals
        @foreach($creditTypes as $index => $type)
            const credit{{ $type->id }} = parseFloat(row.querySelector('td:nth-child({{ 17 + $index }}) strong')?.textContent.replace(/[₹,]/g, '') || 0) || 0;
            creditTypeTotals[{{ $type->id }}] += credit{{ $type->id }};
        @endforeach
        
        @foreach($debitTypes as $index => $type)
            const debit{{ $type->id }} = parseFloat(row.querySelector('td:nth-child({{ 18 + $creditTypes->count() + $index }}) strong')?.textContent.replace(/[₹,]/g, '') || 0) || 0;
            debitTypeTotals[{{ $type->id }}] += debit{{ $type->id }};
        @endforeach
    });
    
    // Update totals
    document.getElementById('totalPresentDays').textContent = totalPresentDays.toFixed(1);
    document.getElementById('totalTotalPresentDays').textContent = totalTotalPresentDays.toFixed(1);
    document.getElementById('totalLeaveDays').textContent = totalLeaveDays.toFixed(0);
    document.getElementById('totalLeaveDeduction').textContent = '₹' + totalLeaveDeduction.toLocaleString('en-IN', {minimumFractionDigits: 2, maximumFractionDigits: 2});
    document.getElementById('totalEmergencyLeave').textContent = totalEmergencyLeave.toFixed(0);
    document.getElementById('totalHolidays').textContent = totalHolidays.toFixed(0);
    document.getElementById('totalOtHours').textContent = totalOtHours.toFixed(2);
    document.getElementById('totalOtAmount').textContent = '₹' + totalOtAmount.toLocaleString('en-IN', {minimumFractionDigits: 2, maximumFractionDigits: 2});
    document.getElementById('totalExpectedHours').textContent = totalExpectedHours.toFixed(2) + ' hrs';
    document.getElementById('totalActualHours').textContent = totalActualHours.toFixed(2) + ' hrs';
    document.getElementById('totalShortfallHours').textContent = totalShortfallHours.toFixed(2) + ' hrs';
    document.getElementById('totalAttendanceDeduction').textContent = '₹' + totalAttendanceDeduction.toLocaleString('en-IN', {minimumFractionDigits: 2, maximumFractionDigits: 2});
    document.getElementById('totalBasic').textContent = '₹' + totalBasic.toLocaleString('en-IN', {minimumFractionDigits: 2, maximumFractionDigits: 2});
    document.getElementById('totalTotal').textContent = '₹' + totalTotal.toLocaleString('en-IN', {minimumFractionDigits: 2, maximumFractionDigits: 2});
    document.getElementById('totalOtherAllowance').textContent = '₹' + totalOtherAllowance.toLocaleString('en-IN', {minimumFractionDigits: 2, maximumFractionDigits: 2});
    document.getElementById('totalGross').textContent = '₹' + totalGross.toLocaleString('en-IN', {minimumFractionDigits: 0, maximumFractionDigits: 0});
    document.getElementById('totalLeaveDeductionFooter').textContent = '₹' + totalLeaveDeduction.toLocaleString('en-IN', {minimumFractionDigits: 2, maximumFractionDigits: 2});
    document.getElementById('totalNet').textContent = '₹' + totalNet.toLocaleString('en-IN', {minimumFractionDigits: 2, maximumFractionDigits: 2});
    
    @foreach($creditTypes as $type)
        document.getElementById('totalCredit{{ $type->id }}').textContent = '₹' + creditTypeTotals[{{ $type->id }}].toLocaleString('en-IN', {minimumFractionDigits: 2, maximumFractionDigits: 2});
    @endforeach
    
    @foreach($debitTypes as $type)
        document.getElementById('totalDebit{{ $type->id }}').textContent = '₹' + debitTypeTotals[{{ $type->id }}].toLocaleString('en-IN', {minimumFractionDigits: 2, maximumFractionDigits: 2});
    @endforeach
});
</script>
@endsection
