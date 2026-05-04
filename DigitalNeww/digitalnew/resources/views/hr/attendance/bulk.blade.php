@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div class="d-flex align-items-center gap-3">
            <div>
                <h1 class="h3 mb-0 text-gray-800">Bulk Attendance Management</h1>
                <p class="text-muted mb-0">Mark attendance for employees by location</p>
            </div>
        </div>
        <div class="d-flex gap-2">
            <a href="{{ route('hr.attendance.daily') }}" class="btn btn-secondary">
                <i class="fas fa-arrow-left me-1"></i> Back to Daily Attendance
            </a>
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <div class="card shadow">
        <div class="card-body">
            <!-- Location Selection -->
            <div class="mb-4">
                <label for="bulkLocationSelect" class="form-label">
                    <strong>Select Location <span class="text-danger">*</span></strong>
                </label>
                <select class="form-select form-select-lg" id="bulkLocationSelect" name="location_id">
                    <option value="">-- Select Location --</option>
                    @foreach($locations as $location)
                        <option value="{{ $location->id }}">{{ $location->name }}</option>
                    @endforeach
                </select>
            </div>

            <!-- Bulk Actions -->
            <div class="mb-3" id="bulkActionsSection" style="display: none;">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <div>
                        <input type="checkbox" id="selectAllEmployees" class="form-check-input me-2">
                        <label for="selectAllEmployees" class="form-check-label">
                            <strong>Select All</strong>
                        </label>
                        <span class="text-muted ms-3" id="selectedCount">0 selected</span>
                    </div>
                    <div class="d-flex gap-2">
                        <button type="button" class="btn btn-success btn-sm" id="bulkStartBtn" disabled>
                            <i class="fas fa-play me-1"></i> Start Selected
                        </button>
                        <button type="button" class="btn btn-danger btn-sm" id="bulkStopBtn" disabled>
                            <i class="fas fa-stop me-1"></i> Stop Selected
                        </button>
                    </div>
                </div>
            </div>

            <!-- Employees List -->
            <div id="employeesListContainer" style="display: none;">
                <div class="table-responsive" style="max-height: 600px; overflow-y: auto;">
                    <table class="table table-hover table-bordered">
                        <thead class="table-light sticky-top">
                            <tr>
                                <th width="50">Select</th>
                                <th>Employee ID</th>
                                <th>Name</th>
                                <th>Status</th>
                                <th>Start Time</th>
                                <th>End Time</th>
                                <th>Duration</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody id="employeesTableBody">
                            <!-- Employees will be loaded here -->
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Loading State -->
            <div id="loadingEmployees" class="text-center py-5" style="display: none;">
                <div class="spinner-border text-primary" role="status">
                    <span class="visually-hidden">Loading...</span>
                </div>
                <p class="mt-2 text-muted">Loading employees...</p>
            </div>

            <!-- Empty State -->
            <div id="emptyState" class="text-center py-5" style="display: none;">
                <i class="fas fa-users fa-3x text-muted mb-3"></i>
                <p class="text-muted">No employees found for this location.</p>
            </div>
        </div>
    </div>
</div>

<script>
let selectedEmployees = new Set();
let employeesData = [];

// Handle location change
function handleLocationChange(locationId) {
    console.log('Location selected:', locationId);
    selectedEmployees.clear();
    updateSelectedCount();
    updateBulkButtons();
    
    if (locationId) {
        loadEmployeesByLocation(locationId);
    } else {
        hideEmployeesList();
    }
}

// Initialize on page load
document.addEventListener('DOMContentLoaded', function() {
    const locationSelect = document.getElementById('bulkLocationSelect');
    if (locationSelect) {
        locationSelect.addEventListener('change', function() {
            handleLocationChange(this.value);
        });
    }
});

// Load employees by location
function loadEmployeesByLocation(locationId) {
    console.log('Loading employees for location:', locationId);
    const container = document.getElementById('employeesListContainer');
    const loading = document.getElementById('loadingEmployees');
    const emptyState = document.getElementById('emptyState');
    const bulkActions = document.getElementById('bulkActionsSection');
    
    // Show loading
    container.style.display = 'none';
    emptyState.style.display = 'none';
    loading.style.display = 'block';
    bulkActions.style.display = 'none';
    
    const url = `{{ route("hr.attendance.employees-by-location") }}?location_id=${locationId}`;
    console.log('Fetching from:', url);
    
    fetch(url, {
        method: 'GET',
        headers: {
            'Accept': 'application/json',
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': '{{ csrf_token() }}',
            'X-Requested-With': 'XMLHttpRequest'
        },
        credentials: 'same-origin'
    })
    .then(response => {
        console.log('Response status:', response.status);
        if (!response.ok) {
            throw new Error(`HTTP error! status: ${response.status}`);
        }
        return response.json();
    })
    .then(data => {
        console.log('Employees received:', data);
        loading.style.display = 'none';
        employeesData = data;
        
        if (!data || data.length === 0) {
            emptyState.style.display = 'block';
            bulkActions.style.display = 'none';
            return;
        }
        
        // Load today's attendance for each employee
        loadTodayAttendance(data);
    })
    .catch(error => {
        console.error('Error loading employees:', error);
        loading.style.display = 'none';
        emptyState.style.display = 'block';
        showAlert('Error loading employees: ' + error.message, 'danger');
    });
}

// Load today's attendance status
function loadTodayAttendance(employees) {
    const employeeIds = employees.map(emp => emp.id).join(',');
    const today = new Date().toISOString().split('T')[0];
    
    fetch(`{{ route("hr.attendance.today-status") }}?employee_ids=${employeeIds}&date=${today}`, {
        headers: {
            'Accept': 'application/json',
            'X-CSRF-TOKEN': '{{ csrf_token() }}'
        }
    })
    .then(response => response.json())
    .then(attendanceData => {
        renderEmployeesTable(employees, attendanceData);
    })
    .catch(error => {
        console.error('Error loading attendance:', error);
        renderEmployeesTable(employees, {});
    });
}

// Render employees table
function renderEmployeesTable(employees, attendanceData) {
    const tableBody = document.getElementById('employeesTableBody');
    const container = document.getElementById('employeesListContainer');
    const bulkActions = document.getElementById('bulkActionsSection');
    
    tableBody.innerHTML = '';
    
    employees.forEach(employee => {
        const attendance = attendanceData[employee.id] || {};
        const hasStartTime = attendance.start_time && !attendance.end_time;
        const hasEndTime = attendance.end_time;
        
        // Calculate duration
        let duration = '—';
        if (attendance.start_time && attendance.end_time) {
            const start = new Date(`2000-01-01T${attendance.start_time}`);
            const end = new Date(`2000-01-01T${attendance.end_time}`);
            const diff = Math.floor((end - start) / 1000);
            const hours = Math.floor(diff / 3600);
            const minutes = Math.floor((diff % 3600) / 60);
            const seconds = diff % 60;
            duration = `${String(hours).padStart(2, '0')}:${String(minutes).padStart(2, '0')}:${String(seconds).padStart(2, '0')}`;
        }
        
        const row = document.createElement('tr');
        row.id = `employee-row-${employee.id}`;
        row.innerHTML = `
            <td>
                <input type="checkbox" class="form-check-input employee-checkbox" 
                       value="${employee.id}" 
                       data-employee-id="${employee.id}"
                       data-attendance-status="${hasStartTime ? 'running' : (hasEndTime ? 'completed' : 'not-started')}"
                       ${hasEndTime ? 'disabled' : ''}>
            </td>
            <td>${employee.employee_id || 'N/A'}</td>
            <td><strong>${employee.name}</strong></td>
            <td>
                ${hasStartTime ? '<span class="badge bg-success">Running</span>' : 
                  hasEndTime ? '<span class="badge bg-info">Completed</span>' : 
                  '<span class="badge bg-secondary">Not Started</span>'}
            </td>
            <td>${attendance.start_time ? formatTime(attendance.start_time) : '—'}</td>
            <td>${attendance.end_time ? formatTime(attendance.end_time) : '—'}</td>
            <td>${duration}</td>
            <td>
                ${hasStartTime ? 
                    `<button class="btn btn-sm btn-danger stop-employee-btn" data-employee-id="${employee.id}">
                        <i class="fas fa-stop me-1"></i> Stop
                     </button>` :
                    hasEndTime ?
                    `<button class="btn btn-sm btn-success start-employee-btn" data-employee-id="${employee.id}" disabled title="Attendance already completed">
                        <i class="fas fa-play me-1"></i> Start
                     </button>` :
                    `<button class="btn btn-sm btn-success start-employee-btn" data-employee-id="${employee.id}">
                        <i class="fas fa-play me-1"></i> Start
                     </button>`}
            </td>
        `;
        tableBody.appendChild(row);
    });
    
    // Attach event listeners
    attachEmployeeEventListeners();
    
    container.style.display = 'block';
    bulkActions.style.display = 'block';
}

// Format time from HH:MM:SS to 12-hour format
function formatTime(timeStr) {
    if (!timeStr) return '—';
    const [hours, minutes, seconds] = timeStr.split(':');
    const hour = parseInt(hours);
    const ampm = hour >= 12 ? 'PM' : 'AM';
    const hour12 = hour % 12 || 12;
    return `${hour12}:${minutes}:${seconds} ${ampm}`;
}

// Hide employees list
function hideEmployeesList() {
    document.getElementById('employeesListContainer').style.display = 'none';
    document.getElementById('bulkActionsSection').style.display = 'none';
    document.getElementById('loadingEmployees').style.display = 'none';
    document.getElementById('emptyState').style.display = 'none';
}

// Attach event listeners for employee actions
function attachEmployeeEventListeners() {
    // Individual start buttons
    document.querySelectorAll('.start-employee-btn:not(:disabled)').forEach(btn => {
        btn.addEventListener('click', function() {
            if (this.disabled) return;
            const employeeId = this.getAttribute('data-employee-id');
            startEmployeeAttendance(employeeId);
        });
    });

    // Individual stop buttons
    document.querySelectorAll('.stop-employee-btn').forEach(btn => {
        btn.addEventListener('click', function() {
            const employeeId = this.getAttribute('data-employee-id');
            stopEmployeeAttendance(employeeId);
        });
    });

    // Checkboxes
    document.querySelectorAll('.employee-checkbox').forEach(checkbox => {
        checkbox.addEventListener('change', function() {
            const employeeId = parseInt(this.value);
            if (this.checked) {
                selectedEmployees.add(employeeId);
            } else {
                selectedEmployees.delete(employeeId);
            }
            updateSelectedCount();
            updateBulkButtons();
        });
    });

    // Select all checkbox
    const selectAll = document.getElementById('selectAllEmployees');
    if (selectAll) {
        // Remove old listener
        const newSelectAll = selectAll.cloneNode(true);
        selectAll.parentNode.replaceChild(newSelectAll, selectAll);
        
        newSelectAll.addEventListener('change', function() {
            const checkboxes = document.querySelectorAll('.employee-checkbox:not(:disabled)');
            checkboxes.forEach(cb => {
                cb.checked = this.checked;
                const employeeId = parseInt(cb.value);
                if (this.checked) {
                    selectedEmployees.add(employeeId);
                } else {
                    selectedEmployees.delete(employeeId);
                }
            });
            updateSelectedCount();
            updateBulkButtons();
        });
    }
}

// Update selected count
function updateSelectedCount() {
    const count = selectedEmployees.size;
    const countElement = document.getElementById('selectedCount');
    if (countElement) {
        countElement.textContent = `${count} selected`;
    }
}

// Update bulk buttons state
function updateBulkButtons() {
    const count = selectedEmployees.size;
    const bulkStartBtn = document.getElementById('bulkStartBtn');
    const bulkStopBtn = document.getElementById('bulkStopBtn');
    
    if (bulkStartBtn) {
        bulkStartBtn.disabled = count === 0;
    }
    if (bulkStopBtn) {
        bulkStopBtn.disabled = count === 0;
    }
}

// Start employee attendance
function startEmployeeAttendance(employeeId) {
    const btn = document.querySelector(`.start-employee-btn[data-employee-id="${employeeId}"]`);
    if (btn) {
        btn.disabled = true;
        btn.innerHTML = '<i class="fas fa-spinner fa-spin me-1"></i> Starting...';
    }

    fetch('{{ route("hr.attendance.bulk-start") }}', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': '{{ csrf_token() }}',
            'Accept': 'application/json'
        },
        body: JSON.stringify({
            employee_ids: [employeeId]
        })
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            showAlert(`Attendance started for ${data.employee_name || 'employee'}`, 'success');
            // Reload employees list
            const locationId = document.getElementById('bulkLocationSelect').value;
            if (locationId) {
                loadEmployeesByLocation(locationId);
            }
        } else {
            showAlert(data.error || data.message || 'Failed to start attendance', 'danger');
            if (btn) {
                btn.disabled = false;
                btn.innerHTML = '<i class="fas fa-play me-1"></i> Start';
            }
        }
    })
    .catch(error => {
        console.error('Error:', error);
        showAlert('An error occurred. Please try again.', 'danger');
        if (btn) {
            btn.disabled = false;
            btn.innerHTML = '<i class="fas fa-play me-1"></i> Start';
        }
    });
}

// Stop employee attendance
function stopEmployeeAttendance(employeeId) {
    const btn = document.querySelector(`.stop-employee-btn[data-employee-id="${employeeId}"]`);
    if (btn) {
        btn.disabled = true;
        btn.innerHTML = '<i class="fas fa-spinner fa-spin me-1"></i> Stopping...';
    }

    fetch('{{ route("hr.attendance.bulk-stop") }}', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': '{{ csrf_token() }}',
            'Accept': 'application/json'
        },
        body: JSON.stringify({
            employee_ids: [employeeId]
        })
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            showAlert(`Attendance stopped for ${data.employee_name || 'employee'}`, 'success');
            // Reload employees list
            const locationId = document.getElementById('bulkLocationSelect').value;
            if (locationId) {
                loadEmployeesByLocation(locationId);
            }
        } else {
            showAlert(data.error || data.message || 'Failed to stop attendance', 'danger');
            if (btn) {
                btn.disabled = false;
                btn.innerHTML = '<i class="fas fa-stop me-1"></i> Stop';
            }
        }
    })
    .catch(error => {
        console.error('Error:', error);
        showAlert('An error occurred. Please try again.', 'danger');
        if (btn) {
            btn.disabled = false;
            btn.innerHTML = '<i class="fas fa-stop me-1"></i> Stop';
        }
    });
}

// Bulk start attendance
const bulkStartBtn = document.getElementById('bulkStartBtn');
if (bulkStartBtn) {
    bulkStartBtn.addEventListener('click', function() {
        if (selectedEmployees.size === 0) {
            showAlert('Please select at least one employee.', 'warning');
            return;
        }

        // Filter out employees who already have running attendance
        const employeeIds = Array.from(selectedEmployees);
        const validEmployeeIds = employeeIds.filter(empId => {
            const checkbox = document.querySelector(`.employee-checkbox[value="${empId}"]`);
            if (checkbox) {
                const status = checkbox.getAttribute('data-attendance-status');
                return status !== 'running' && status !== 'completed';
            }
            return true;
        });

        if (validEmployeeIds.length === 0) {
            showAlert('Selected employees already have attendance started or completed. Please select employees who have not started.', 'warning');
            return;
        }

        if (validEmployeeIds.length < employeeIds.length) {
            if (!confirm(`${employeeIds.length - validEmployeeIds.length} selected employee(s) already have attendance started/completed. Start attendance for ${validEmployeeIds.length} employee(s)?`)) {
                return;
            }
        } else {
            if (!confirm(`Start attendance for ${validEmployeeIds.length} employee(s)?`)) {
                return;
            }
        }

        this.disabled = true;
        this.innerHTML = '<i class="fas fa-spinner fa-spin me-1"></i> Starting...';

        fetch('{{ route("hr.attendance.bulk-start") }}', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                'Accept': 'application/json'
            },
            body: JSON.stringify({
                employee_ids: validEmployeeIds
            })
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                showAlert(`Attendance started for ${data.count || validEmployeeIds.length} employee(s)`, 'success');
                selectedEmployees.clear();
                updateSelectedCount();
                updateBulkButtons();
                // Reload employees list
                const locationId = document.getElementById('bulkLocationSelect').value;
                if (locationId) {
                    loadEmployeesByLocation(locationId);
                }
            } else {
                showAlert(data.error || data.message || 'Failed to start attendance', 'danger');
                this.disabled = false;
                this.innerHTML = '<i class="fas fa-play me-1"></i> Start Selected';
            }
        })
        .catch(error => {
            console.error('Error:', error);
            showAlert('An error occurred. Please try again.', 'danger');
            this.disabled = false;
            this.innerHTML = '<i class="fas fa-play me-1"></i> Start Selected';
        });
    });
}

// Bulk stop attendance
const bulkStopBtn = document.getElementById('bulkStopBtn');
if (bulkStopBtn) {
    bulkStopBtn.addEventListener('click', function() {
        if (selectedEmployees.size === 0) {
            showAlert('Please select at least one employee.', 'warning');
            return;
        }

        // Filter out employees who don't have running attendance
        const employeeIds = Array.from(selectedEmployees);
        const validEmployeeIds = employeeIds.filter(empId => {
            const checkbox = document.querySelector(`.employee-checkbox[value="${empId}"]`);
            if (checkbox) {
                const status = checkbox.getAttribute('data-attendance-status');
                return status === 'running';
            }
            return false;
        });

        if (validEmployeeIds.length === 0) {
            showAlert('Selected employees do not have running attendance. Please select employees who have started attendance.', 'warning');
            return;
        }

        if (validEmployeeIds.length < employeeIds.length) {
            if (!confirm(`${employeeIds.length - validEmployeeIds.length} selected employee(s) do not have running attendance. Stop attendance for ${validEmployeeIds.length} employee(s)?`)) {
                return;
            }
        } else {
            if (!confirm(`Stop attendance for ${validEmployeeIds.length} employee(s)?`)) {
                return;
            }
        }

        this.disabled = true;
        this.innerHTML = '<i class="fas fa-spinner fa-spin me-1"></i> Stopping...';

        fetch('{{ route("hr.attendance.bulk-stop") }}', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                'Accept': 'application/json'
            },
            body: JSON.stringify({
                employee_ids: validEmployeeIds
            })
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                showAlert(`Attendance stopped for ${data.count || validEmployeeIds.length} employee(s)`, 'success');
                selectedEmployees.clear();
                updateSelectedCount();
                updateBulkButtons();
                // Reload employees list
                const locationId = document.getElementById('bulkLocationSelect').value;
                if (locationId) {
                    loadEmployeesByLocation(locationId);
                }
            } else {
                showAlert(data.error || data.message || 'Failed to stop attendance', 'danger');
                this.disabled = false;
                this.innerHTML = '<i class="fas fa-stop me-1"></i> Stop Selected';
            }
        })
        .catch(error => {
            console.error('Error:', error);
            showAlert('An error occurred. Please try again.', 'danger');
            this.disabled = false;
            this.innerHTML = '<i class="fas fa-stop me-1"></i> Stop Selected';
        });
    });
}

// Show alert function
function showAlert(message, type) {
    const alertDiv = document.createElement('div');
    alertDiv.className = `alert alert-${type} alert-dismissible fade show`;
    alertDiv.innerHTML = `
        ${message}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    `;
    const container = document.querySelector('.container-fluid');
    if (container) {
        container.insertBefore(alertDiv, container.firstChild);
    }
    
    setTimeout(() => {
        alertDiv.remove();
    }, 5000);
}
</script>
@endsection

