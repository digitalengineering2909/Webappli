<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Salary Run {{ $salaryRun->run_month->format('F Y') }}</title>
    <style>
        body { font-family: DejaVu Sans, Arial, sans-serif; font-size: 10px; }
        table { width: 100%; border-collapse: collapse; margin-bottom: 20px; font-size: 9px; }
        th, td { border: 1px solid #ddd; padding: 4px; text-align: left; }
        th { background: #f4f4f4; font-weight: bold; }
        h2 { margin-bottom: 0; }
        .text-right { text-align: right; }
        strong { font-weight: bold; }
    </style>
</head>
<body>
    <h2>Salary Run – {{ $salaryRun->run_month->format('F Y') }}</h2>
    <p>Status: {{ ucfirst($salaryRun->status) }} | Generated on {{ $salaryRun->created_at->format('d M Y H:i') }}</p>

    <table>
        <thead>
            <tr>
                <th>#</th>
                <th>Employee</th>
                <th>Attendance</th>
                <th>Basic (Orig)</th>
                <th>Basic (Rev)</th>
                <th>Total (Orig)</th>
                <th>Total (Rev)</th>
                <th>Att. Cut</th>
                <th>OT</th>
                <th>PF</th>
                <th>ESI</th>
                <th>Net</th>
            </tr>
        </thead>
        <tbody>
            @foreach($salaryRun->items as $index => $item)
                @if($item->is_skipped) @continue @endif
                @php
                    $attendance = $attendanceSummaries->get($item->employee_id) ?? null;
                    $meta = $item->calculation_meta ?? [];
                    $attendanceData = $meta['attendance'] ?? null;
                    $origBasic = $meta['original_basic'] ?? null;
                    $origTotal = $meta['original_total'] ?? null;
                    $attendanceCut = $meta['attendance_cut_total'] ?? null;
                    
                    // Calculate if not in meta
                    if ($origBasic === null && $attendanceData && ($attendanceData['ratio'] ?? 0) > 0) {
                        $origBasic = $item->basic_amount / max(($attendanceData['ratio'] ?? 1), 0.0001);
                    }
                    if ($origTotal === null && $attendanceData && ($attendanceData['ratio'] ?? 0) > 0) {
                        $origTotal = $item->total_amount / max(($attendanceData['ratio'] ?? 1), 0.0001);
                    }
                    if ($attendanceCut === null && $origTotal !== null) {
                        $attendanceCut = max($origTotal - $item->total_amount, 0);
                    }
                    
                    $origBasic = $origBasic ?? $item->basic_amount;
                    $origTotal = $origTotal ?? $item->total_amount;
                    $attendanceCut = $attendanceCut ?? 0;
                @endphp
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td>{{ $item->employee->employee_id ?? '' }} - {{ $item->employee->name ?? '' }}</td>
                    <td>
                        @if($attendanceData)
                            {{ $attendanceData['present_days'] ?? 0 }}/{{ $attendanceData['total_days'] ?? 30 }}
                        @elseif($attendance)
                            {{ $attendance->present_days }}/{{ $attendance->total_days }}
                        @else
                            —
                        @endif
                    </td>
                    <td class="text-right">{{ number_format($origBasic, 2) }}</td>
                    <td class="text-right"><strong>{{ number_format($item->basic_amount, 2) }}</strong></td>
                    <td class="text-right">{{ number_format($origTotal, 2) }}</td>
                    <td class="text-right"><strong>{{ number_format($item->total_amount, 2) }}</strong></td>
                    <td class="text-right">{{ number_format($attendanceCut, 2) }}</td>
                    <td class="text-right">{{ number_format($item->ot_amount, 2) }}</td>
                    <td class="text-right">{{ number_format($item->pf_amount, 2) }}</td>
                    <td class="text-right">{{ number_format($item->esi_amount, 2) }}</td>
                    <td class="text-right"><strong>{{ number_format($item->net_amount, 2) }}</strong></td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <p><strong>Totals</strong></p>
    <ul>
        <li>Gross: ₹ {{ number_format($salaryRun->total_gross, 2) }}</li>
        <li>Net: ₹ {{ number_format($salaryRun->total_net, 2) }}</li>
    </ul>
</body>
</html>

