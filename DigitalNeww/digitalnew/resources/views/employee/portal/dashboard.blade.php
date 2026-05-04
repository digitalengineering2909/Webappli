@extends('layouts.app')

@section('content')
<div class="container-fluid pb-4">

    {{-- ══════════════════════════════════════════════════
         PAGE HEADER
    ══════════════════════════════════════════════════ --}}
    <div class="d-flex align-items-center justify-content-between mb-4 flex-wrap gap-2">
        <div>
            <h1 class="h3 mb-0 text-gray-800 fw-bold">
                <i class="fas fa-th-large text-primary me-2"></i>My Portal
            </h1>
            <p class="text-muted small mb-0">Welcome back, <strong>{{ $employee->name }}</strong></p>
        </div>
        <span class="badge bg-light text-secondary border px-3 py-2">
            <i class="fas fa-clock me-1"></i>{{ now()->format('d M Y, h:i A') }}
        </span>
    </div>

    {{-- ══════════════════════════════════════════════════
         QUICK ACTION CARDS
    ══════════════════════════════════════════════════ --}}
    <div class="row g-3 mb-4">

        {{-- Mark Attendance --}}
        <div class="col-6 col-sm-4 col-md-3 col-xl-2">
            <a href="{{ route('hr.attendance.daily') }}" class="quick-action-card text-decoration-none">
                <div class="card border-0 shadow-sm h-100 text-center py-3 px-2 quick-card quick-card-info">
                    <div class="quick-icon mx-auto mb-2 text-white" style="background:linear-gradient(135deg,#36b9cc,#258391)">
                        <i class="fas fa-fingerprint fa-lg"></i>
                    </div>
                    <div class="small fw-semibold text-dark">Mark Attendance</div>
                </div>
            </a>
        </div>

        {{-- View Profile --}}
        <div class="col-6 col-sm-4 col-md-3 col-xl-2">
            <a href="{{ route('employee.portal.show') }}" class="quick-action-card text-decoration-none">
                <div class="card border-0 shadow-sm h-100 text-center py-3 px-2 quick-card quick-card-primary">
                    <div class="quick-icon mx-auto mb-2 text-white" style="background:linear-gradient(135deg,#4e73df,#2e59d9)">
                        <i class="fas fa-eye fa-lg"></i>
                    </div>
                    <div class="small fw-semibold text-dark">View Profile</div>
                </div>
            </a>
        </div>

        {{-- Update Profile --}}
        <div class="col-6 col-sm-4 col-md-3 col-xl-2">
            <a href="{{ route('employee.portal.profile') }}" class="quick-action-card text-decoration-none">
                <div class="card border-0 shadow-sm h-100 text-center py-3 px-2 quick-card quick-card-warning">
                    <div class="quick-icon mx-auto mb-2 text-white" style="background:linear-gradient(135deg,#f6c23e,#dda20a)">
                        <i class="fas fa-user-edit fa-lg"></i>
                    </div>
                    <div class="small fw-semibold text-dark">Update Profile</div>
                </div>
            </a>
        </div>

        {{-- Apply for Leave --}}
        <div class="col-6 col-sm-4 col-md-3 col-xl-2">
            <a href="{{ route('hr.leave.apply') }}" class="quick-action-card text-decoration-none">
                <div class="card border-0 shadow-sm h-100 text-center py-3 px-2 quick-card quick-card-success">
                    <div class="quick-icon mx-auto mb-2 text-white" style="background:linear-gradient(135deg,#1cc88a,#13855c)">
                        <i class="fas fa-calendar-plus fa-lg"></i>
                    </div>
                    <div class="small fw-semibold text-dark">Apply for Leave</div>
                </div>
            </a>
        </div>

        {{-- Purchase Request --}}
        <div class="col-6 col-sm-4 col-md-3 col-xl-2">
            <a href="{{ route('purchase-request.create') }}" class="quick-action-card text-decoration-none">
                <div class="card border-0 shadow-sm h-100 text-center py-3 px-2 quick-card quick-card-dark">
                    <div class="quick-icon mx-auto mb-2 text-white" style="background:linear-gradient(135deg,#5a5c69,#3a3b45)">
                        <i class="fas fa-shopping-cart fa-lg"></i>
                    </div>
                    <div class="small fw-semibold text-dark">Purchase Request</div>
                </div>
            </a>
        </div>

        {{-- Pay --}}
        @php
            $user = auth()->user();
            $employee = $user->employee;
            $locationHeadLocationIds = $user->getLocationHeadLocationIds();
            $isLocationHead = !empty($locationHeadLocationIds);
            $isHR = $user->hasPermission('hr');

            // Build payable count query based on user's access
            $payableQuery = \App\Models\PurchaseRequest::where(function($q){ 
                $q->where('status','approved')
                  ->orWhere(function($q2){ 
                      $q2->where('status','pending')->where('amount','<',50000); 
                  });
            })
            // Exclude NON GST that haven't completed multi-level approval
            ->where(function($q3) {
                $q3->where('gst_type', 'GST')  // GST requests (no multi-level approval)
                   ->orWhere(function($q4) {
                       // NON GST with director approval completed
                       $q4->where('gst_type', 'NON GST')
                          ->where('director_approval_status', 'approved');
                   });
            });

            if ($user->isAdmin() || $user->hasPermission('hr')) {
                // Admin and HR Manager can see all
            } elseif ($isLocationHead) {
                $payableQuery->whereIn('location_id', $locationHeadLocationIds);
            } elseif ($employee) {
                $payableQuery->where('employee_id', $employee->id);
            } else {
                $payableQuery->whereRaw('1 = 0');
            }

            // Get all payable requests and count how many are NOT fully paid
            $allPayableRequests = $payableQuery->with('payments')->get();
            $unpaidCount = $allPayableRequests->filter(function($req) {
                $totalPaid = $req->payments->sum('amount');
                return $totalPaid < $req->amount; // Count only if not fully paid
            })->count();
        @endphp
        <div class="col-6 col-sm-4 col-md-3 col-xl-2">
            <a href="{{ route('purchase-request.pay') }}" class="quick-action-card text-decoration-none">
                <div class="card border-0 shadow-sm h-100 text-center py-3 px-2 quick-card quick-card-green">
                    <div class="quick-icon mx-auto mb-2 text-white" style="background:linear-gradient(135deg,#1cc88a,#13855c)">
                        <i class="fas fa-money-bill-wave fa-lg"></i>
                    </div>
                    <div class="small fw-semibold text-dark">
                        Pay
                        @if($unpaidCount > 0)
                            <span class="badge bg-success ms-1">{{ $unpaidCount }}</span>
                        @endif
                    </div>
                </div>
            </a>
        </div>

        @if(auth()->user()->hasPermission('manage_purchase_requests'))
        {{-- Manage Requests --}}
        @php
            $user = auth()->user();
            $isHR = $user->hasPermission('hr');
            
            // Count pending from Regular tab (GST requests)
            $regularPending = \App\Models\PurchaseRequest::where('gst_type', 'GST')
                ->where('status', 'pending')->count();
            
            // Count pending from NON GST tab (multi-level approval)
            // Admin and HR can see all pending, Location Heads see only their locations
            if ($user->isAdmin() || $user->hasPermission('hr')) {
                // Admin and HR Manager see all pending NON GST
                $nonGstPending = \App\Models\PurchaseRequest::where('needs_multilevel_approval', true)
                    ->where('gst_type', 'NON GST')
                    ->where(function($q) {
                        $q->where('location_head_approval_status', 'pending')
                          ->orWhere('hr_approval_status', 'pending')
                          ->orWhere('director_approval_status', 'pending');
                    })->count();
            } elseif ($isLocationHead) {
                // Location Head only sees their location pending
                $locationHeadLocationIds = $user->getLocationHeadLocationIds();
                $nonGstPending = \App\Models\PurchaseRequest::where('needs_multilevel_approval', true)
                    ->where('gst_type', 'NON GST')
                    ->whereIn('location_id', $locationHeadLocationIds)
                    ->where('location_head_approval_status', 'pending')
                    ->count();
            } else {
                $nonGstPending = 0;
            }
            
            $pendingCount = $regularPending + $nonGstPending;
        @endphp
        <div class="col-6 col-sm-4 col-md-3 col-xl-2">
            <a href="{{ route('purchase-request.manage') }}" class="quick-action-card text-decoration-none">
                <div class="card border-0 shadow-sm h-100 text-center py-3 px-2 quick-card quick-card-danger">
                    <div class="quick-icon mx-auto mb-2 text-white" style="background:linear-gradient(135deg,#e74a3b,#c0392b)">
                        <i class="fas fa-tasks fa-lg"></i>
                    </div>
                    <div class="small fw-semibold text-dark">
                        Manage Requests
                        @if($pendingCount > 0)
                            <span class="badge bg-danger ms-1">{{ $pendingCount }}</span>
                        @endif
                    </div>
                </div>
            </a>
        </div>
        @endif

        {{-- All Edited Purchases --}}
        <div class="col-6 col-sm-4 col-md-3 col-xl-2">
            <a href="{{ route('purchase-request.edited') }}" class="quick-action-card text-decoration-none">
                <div class="card border-0 shadow-sm h-100 text-center py-3 px-2 quick-card quick-card-info">
                    <div class="quick-icon mx-auto mb-2 text-white" style="background:linear-gradient(135deg,#36b9cc,#258391)">
                        <i class="fas fa-history fa-lg"></i>
                    </div>
                    <div class="small fw-semibold text-dark">
                        All Edited Purchases
                        @if(isset($editedPurchasesCount) && $editedPurchasesCount > 0)
                            <span class="badge bg-info ms-1">{{ $editedPurchasesCount }}</span>
                        @endif
                    </div>
                </div>
            </a>
        </div>

        {{-- Finalized Purchases --}}
        @php
            $finalizedCount = \App\Models\PurchaseRequest::where('is_finalized', true);
            if (!$user->isAdmin() && !$user->hasPermission('hr')) {
                if ($isLocationHead) {
                    $finalizedCount->whereIn('location_id', $locationHeadLocationIds);
                } elseif ($employee) {
                    $finalizedCount->where('employee_id', $employee->id);
                } else {
                    $finalizedCount->whereRaw('1 = 0');
                }
            }
            $finalizedCount = $finalizedCount->count();
        @endphp
        <div class="col-6 col-sm-4 col-md-3 col-xl-2">
            <a href="{{ route('purchase-request.finalized') }}" class="quick-action-card text-decoration-none">
                <div class="card border-0 shadow-sm h-100 text-center py-3 px-2 quick-card quick-card-primary">
                    <div class="quick-icon mx-auto mb-2 text-white" style="background:linear-gradient(135deg,#4e73df,#2e59d9)">
                        <i class="fas fa-check-double fa-lg"></i>
                    </div>
                    <div class="small fw-semibold text-dark">
                        Finalized
                        @if($finalizedCount > 0)
                            <span class="badge bg-primary ms-1">{{ $finalizedCount }}</span>
                        @endif
                    </div>
                </div>
            </a>
        </div>

        {{-- Work Assigned --}}
        @php
            $workAssignedCount = \App\Models\WorkItemEmployeeAssignment::where('employee_id', $user->id)
                ->where('status', 'pending')
                ->count();
        @endphp
        <div class="col-6 col-sm-4 col-md-3 col-xl-2">
            <a href="{{ route('employee.portal.work-assigned') }}" class="quick-action-card text-decoration-none">
                <div class="card border-0 shadow-sm h-100 text-center py-3 px-2 quick-card quick-card-info">
                    <div class="quick-icon mx-auto mb-2 text-white" style="background:linear-gradient(135deg,#36b9cc,#258391)">
                        <i class="fas fa-tasks fa-lg"></i>
                    </div>
                    <div class="small fw-semibold text-dark">
                        Work Assigned
                        @if($workAssignedCount > 0)
                            <span class="badge bg-info ms-1">{{ $workAssignedCount }}</span>
                        @endif
                    </div>
                </div>
            </a>
        </div>

    </div>

    {{-- ══════════════════════════════════════════════════
         STAT CARDS
    ══════════════════════════════════════════════════ --}}
    <div class="row g-3 mb-4">

        {{-- Attendance --}}
        <div class="col-12 col-sm-6 col-xl-3">
            <div class="card border-0 shadow-sm h-100 stat-card stat-card-primary">
                <div class="card-body d-flex align-items-center gap-3">
                    <div class="stat-icon bg-primary text-white">
                        <i class="fas fa-calendar-check fa-lg"></i>
                    </div>
                    <div class="flex-grow-1 overflow-hidden">
                        <div class="text-xs text-uppercase text-primary fw-bold mb-1 text-truncate">
                            Attendance &nbsp;{{ $selectedMonth->format('M Y') }}
                        </div>
                        <div class="h5 mb-1 fw-bold text-gray-800">{{ $presentDays }} / {{ $totalDays }} Days</div>
                        <div class="progress" style="height:5px;border-radius:3px;">
                            <div class="progress-bar bg-primary" style="width:{{ $totalDays > 0 ? ($presentDays/$totalDays)*100 : 0 }}%"></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- Leave Balance --}}
        <div class="col-12 col-sm-6 col-xl-3">
            <div class="card border-0 shadow-sm h-100 stat-card stat-card-success">
                <div class="card-body d-flex align-items-center gap-3">
                    <div class="stat-icon bg-success text-white">
                        <i class="fas fa-umbrella-beach fa-lg"></i>
                    </div>
                    <div class="flex-grow-1">
                        <div class="text-xs text-uppercase text-success fw-bold mb-1">Remaining Leave</div>
                        <div class="h5 mb-0 fw-bold text-gray-800">{{ $leaveSummary['total_balance'] }} Days</div>
                        <small class="text-muted">Assigned: {{ $leaveSummary['total_assigned'] }}</small>
                    </div>
                </div>
            </div>
        </div>

        {{-- Employment Status --}}
        <div class="col-12 col-sm-6 col-xl-3">
            <div class="card border-0 shadow-sm h-100 stat-card stat-card-info">
                <div class="card-body d-flex align-items-center gap-3">
                    <div class="stat-icon bg-info text-white">
                        <i class="fas fa-id-card fa-lg"></i>
                    </div>
                    <div class="flex-grow-1">
                        <div class="text-xs text-uppercase text-info fw-bold mb-1">Employment Status</div>
                        <div class="h5 mb-0 fw-bold text-gray-800">{{ ucfirst($employee->status) }}</div>
                        <small class="text-muted">{{ $employee->employee_id }}</small>
                    </div>
                </div>
            </div>
        </div>

        {{-- Department / Location --}}
        <div class="col-12 col-sm-6 col-xl-3">
            <div class="card border-0 shadow-sm h-100 stat-card stat-card-warning">
                <div class="card-body d-flex align-items-center gap-3">
                    <div class="stat-icon bg-warning text-white">
                        <i class="fas fa-building fa-lg"></i>
                    </div>
                    <div class="flex-grow-1 overflow-hidden">
                        <div class="text-xs text-uppercase text-warning fw-bold mb-1">Department</div>
                        <div class="h5 mb-0 fw-bold text-gray-800 text-truncate">{{ $employee->department->name ?? 'N/A' }}</div>
                        <small class="text-muted text-truncate d-block">{{ $employee->location->name ?? 'N/A' }}</small>
                    </div>
                </div>
            </div>
        </div>

    </div>

    {{-- ══════════════════════════════════════════════════
         MAIN CONTENT ROW
    ══════════════════════════════════════════════════ --}}
    <div class="row g-3">

        {{-- ── Left: Attendance Table + OT ── --}}
        <div class="col-12 col-xl-8">

            {{-- Attendance Details --}}
            <div class="card shadow-sm border-0 mb-3">
                <div class="card-header bg-white py-3 d-flex align-items-center justify-content-between flex-wrap gap-2">
                    <h6 class="m-0 fw-bold text-primary">
                        <i class="fas fa-table me-2"></i>Attendance Details — {{ $selectedMonth->format('F Y') }}
                    </h6>
                    <form action="{{ route('employee.portal.index') }}" method="GET" class="d-flex align-items-center gap-2">
                        <label for="month" class="mb-0 small text-muted">Month:</label>
                        <input type="month" name="month" id="month"
                               class="form-control form-control-sm"
                               value="{{ $selectedMonth->format('Y-m') }}"
                               onchange="this.form.submit()">
                    </form>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th class="ps-4">Date</th>
                                    <th>In Time</th>
                                    <th>Out Time</th>
                                    <th>Status</th>
                                    <th class="pe-4">Note</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($attendanceLogs as $log)
                                    <tr>
                                        <td class="ps-4">
                                            <div class="fw-bold">{{ \Carbon\Carbon::parse($log->date)->format('d M, Y') }}</div>
                                            <small class="text-muted">{{ \Carbon\Carbon::parse($log->date)->format('l') }}</small>
                                        </td>
                                        <td>{{ $log->start_time ? \Carbon\Carbon::parse($log->start_time)->format('h:i A') : '--' }}</td>
                                        <td>{{ $log->end_time   ? \Carbon\Carbon::parse($log->end_time)->format('h:i A')   : '--' }}</td>
                                        <td>
                                            @if($log->is_leave)
                                                <span class="badge bg-warning text-dark">Leave ({{ $log->leave_type }})</span>
                                            @elseif($log->start_time && $log->end_time)
                                                <span class="badge bg-success">Present</span>
                                            @elseif($log->start_time)
                                                <span class="badge bg-info text-white">In Pulse</span>
                                            @else
                                                <span class="badge bg-danger">Absent/Holiday</span>
                                            @endif
                                        </td>
                                        <td class="pe-4 small text-muted">{{ $log->note ?: '--' }}</td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="5" class="text-center py-5 text-muted">
                                            <i class="fas fa-calendar-times fa-2x mb-2 d-block opacity-25"></i>
                                            No attendance records found for this month.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            {{-- Overtime Section --}}
            @if($otData['applicable'])
            <div class="card shadow-sm border-0 mb-3">
                <div class="card-header bg-white py-3 d-flex align-items-center justify-content-between flex-wrap gap-2">
                    <h6 class="m-0 fw-bold text-danger">
                        <i class="fas fa-clock me-2"></i>Overtime (OT) Details
                    </h6>
                    <div class="d-flex gap-2">
                        <span class="badge bg-danger bg-opacity-10 text-danger border border-danger border-opacity-25">
                            {{ number_format($otData['total_hours'], 2) }} hrs
                        </span>
                        <span class="badge bg-success bg-opacity-10 text-success border border-success border-opacity-25">
                            ₹{{ number_format($otData['total_amount'], 2) }}
                        </span>
                    </div>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th class="ps-4">Date</th>
                                    <th>Hours</th>
                                    <th>Rate/Hr</th>
                                    <th>Amount</th>
                                    <th>Approval</th>
                                    <th class="pe-4">Description</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($otData['logs'] as $ot)
                                    <tr class="{{ $ot->is_approved ? '' : 'bg-light-yellow' }}">
                                        <td class="ps-4 fw-bold">{{ \Carbon\Carbon::parse($ot->ot_date)->format('d M, Y') }}</td>
                                        <td>{{ number_format($ot->hours, 2) }}</td>
                                        <td>₹{{ number_format($ot->rate, 2) }}</td>
                                        <td>₹{{ number_format($ot->amount, 2) }}</td>
                                        <td>
                                            @if($ot->is_approved)
                                                <span class="badge bg-success">Final Approved</span>
                                            @elseif($ot->manager_approved)
                                                <span class="badge bg-info text-white">Manager OK</span>
                                            @else
                                                <span class="badge bg-secondary">Pending</span>
                                            @endif
                                        </td>
                                        <td class="pe-4 small text-muted">{{ $ot->description ?: '--' }}</td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="6" class="text-center py-4 text-muted">No overtime records for this month.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
            @endif

        </div>

        {{-- ── Right: Holidays Sidebar ── --}}
        <div class="col-12 col-xl-4">
            <div class="card shadow-sm border-0">
                <div class="card-header bg-white py-3 d-flex align-items-center justify-content-between">
                    <h6 class="m-0 fw-bold text-primary">
                        <i class="fas fa-star me-2 text-warning"></i>Upcoming Holidays
                    </h6>
                    <button class="btn btn-sm btn-outline-primary" data-bs-toggle="modal" data-bs-target="#allHolidaysModal">
                        View All
                    </button>
                </div>
                <div class="card-body p-3">
                    @forelse($upcomingHolidays as $holiday)
                        <div class="d-flex align-items-center gap-3 mb-3 p-2 rounded-3 holiday-row">
                            <div class="holiday-badge text-white text-center rounded-3 flex-shrink-0"
                                 style="width:52px;min-height:52px;display:flex;flex-direction:column;align-items:center;justify-content:center;background:linear-gradient(135deg,#4e73df,#224abe);">
                                <div class="small lh-1 fw-bold">{{ \Carbon\Carbon::parse($holiday->holiday_date)->format('M') }}</div>
                                <div class="fs-5 lh-1 fw-bold">{{ \Carbon\Carbon::parse($holiday->holiday_date)->format('d') }}</div>
                            </div>
                            <div class="flex-grow-1 overflow-hidden">
                                <div class="fw-semibold text-dark text-truncate">{{ $holiday->holiday->holiday_name }}</div>
                                <small class="text-muted">{{ \Carbon\Carbon::parse($holiday->holiday_date)->format('l') }}</small>
                            </div>
                        </div>
                    @empty
                        <div class="text-center py-5 text-muted">
                            <i class="fas fa-sun fa-2x mb-2 d-block opacity-25"></i>
                            No upcoming holidays.
                        </div>
                    @endforelse

                    @if($upcomingHolidays->count() > 0)
                    <div class="text-center mt-2 pt-2 border-top">
                        <a href="{{ route('hr.attendance.daily') }}" class="btn btn-sm btn-outline-success w-100">
                            <i class="fas fa-fingerprint me-1"></i>Mark My Attendance
                        </a>
                    </div>
                    @endif
                </div>
            </div>
        </div>

    </div>
</div>

{{-- ══════════════════════════════════════════════════
     ALL HOLIDAYS MODAL
══════════════════════════════════════════════════ --}}
<div class="modal fade" id="allHolidaysModal" tabindex="-1" aria-labelledby="allHolidaysModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content shadow border-0">
            <div class="modal-header border-0 pb-0">
                <h5 class="modal-title fw-bold text-primary" id="allHolidaysModalLabel">
                    <i class="fas fa-umbrella-beach me-2"></i>Company Holidays ({{ now()->year }})
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <p class="text-muted small mb-3">Complete list of holidays for {{ now()->year }}. Some may be location-specific.</p>
                <div class="table-responsive">
                    <table class="table table-hover align-middle">
                        <thead class="table-light">
                            <tr>
                                <th>Date</th>
                                <th>Holiday Name</th>
                                <th>Day</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($allYearHolidays as $holiday)
                                <tr class="{{ \Carbon\Carbon::parse($holiday->holiday_date)->isPast() ? 'text-muted' : '' }}">
                                    <td>{{ \Carbon\Carbon::parse($holiday->holiday_date)->format('d M, Y') }}</td>
                                    <td class="fw-semibold">{{ $holiday->holiday->holiday_name }}</td>
                                    <td>{{ \Carbon\Carbon::parse($holiday->holiday_date)->format('l') }}</td>
                                    <td>
                                        @if(\Carbon\Carbon::parse($holiday->holiday_date)->isToday())
                                            <span class="badge bg-success animate-pulse">Today!</span>
                                        @elseif(\Carbon\Carbon::parse($holiday->holiday_date)->isPast())
                                            <span class="badge bg-secondary">Passed</span>
                                        @else
                                            <span class="badge bg-primary">Upcoming</span>
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
            <div class="modal-footer border-0">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>

<style>
/* ── Quick Action Cards ──────────────────────────── */
.quick-card {
    transition: transform 0.18s ease, box-shadow 0.18s ease;
    cursor: pointer;
}
.quick-card:hover {
    transform: translateY(-4px);
    box-shadow: 0 8px 24px rgba(0,0,0,0.12) !important;
}
.quick-icon {
    width: 46px;
    height: 46px;
    border-radius: 12px;
    display: flex;
    align-items: center;
    justify-content: center;
}
/* border-top accent per card type */
.quick-card-info    { border-top: 3px solid #36b9cc !important; }
.quick-card-primary { border-top: 3px solid #4e73df !important; }
.quick-card-warning { border-top: 3px solid #f6c23e !important; }
.quick-card-success { border-top: 3px solid #1cc88a !important; }
.quick-card-dark    { border-top: 3px solid #5a5c69 !important; }
.quick-card-green   { border-top: 3px solid #13855c !important; }
.quick-card-danger  { border-top: 3px solid #e74a3b !important; }

/* ── Stat Cards ──────────────────────────────────── */
.stat-card {
    border-radius: 10px;
    transition: transform 0.18s ease;
}
.stat-card:hover { transform: translateY(-3px); }
.stat-icon {
    width: 50px;
    height: 50px;
    border-radius: 12px;
    display: flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
}
.stat-card-primary { border-left: 4px solid #4e73df; }
.stat-card-success { border-left: 4px solid #1cc88a; }
.stat-card-info    { border-left: 4px solid #36b9cc; }
.stat-card-warning { border-left: 4px solid #f6c23e; }

/* ── Holiday Row ─────────────────────────────────── */
.holiday-row {
    transition: background 0.15s;
}
.holiday-row:hover {
    background-color: #f0f4ff;
}

/* ── Misc ────────────────────────────────────────── */
.bg-light-yellow { background-color: #fffdf0; }
.animate-pulse   { animation: pulse 2s infinite; }
@keyframes pulse {
    0%,100% { opacity: 1; }
    50%      { opacity: 0.5; }
}
</style>
@endsection
