

<?php $__env->startSection('content'); ?>
<!-- Inline script for toggle function - Must be before HTML elements -->
<script>
</script>

<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div class="d-flex align-items-center gap-3">
            <div>
                <h1 class="h3 mb-0 text-gray-800">Daily Attendance</h1>
                <p class="text-muted mb-0">Track your daily attendance</p>
            </div>
        </div>
        <div class="d-flex gap-2">
            <?php if(auth()->user()->hasPermission('hr') || auth()->user()->hasRole('admin')): ?>
                <a href="<?php echo e(route('hr.attendance.bulk')); ?>" class="btn btn-primary">
                    <i class="fas fa-users me-1"></i> Mark Attendance (HR)
                </a>
            <?php endif; ?>
            <a href="<?php echo e(route('hr.leave.apply')); ?>" class="btn btn-warning">
                <i class="fas fa-calendar-alt me-1"></i> Apply Leave
            </a>
            <a href="<?php echo e(route('hr.attendance.approval')); ?>" class="btn btn-info">
                <i class="fas fa-check-circle me-1"></i> Approve Attendance
            </a>
        </div>
    </div>

    <?php if(session('success')): ?>
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <?php echo e(session('success')); ?>

            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    <?php if(session('error')): ?>
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <?php echo e(session('error')); ?>

            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    <div class="row">
        <div class="col-md-8">
            <div class="card shadow mb-4">
                <div class="card-body">
                    <!-- Present Section -->
                    <div id="presentSection">
                        <div class="text-center mb-4">
                            <h4 class="mb-3"><?php echo e($employee->name); ?></h4>
                            <p class="text-muted mb-0"><?php echo e($employee->employee_id); ?></p>
                            <p class="text-muted"><?php echo e(Carbon\Carbon::today('Asia/Kolkata')->format('l, F d, Y')); ?></p>
                        </div>

                        <?php if($approvedEmergencyLeave): ?>
                            <!-- Emergency Leave Message -->
                            <div class="alert alert-warning text-center">
                                <h5 class="mb-2"><i class="fas fa-calendar-times me-2"></i> You are on Emergency Leave</h5>
                                <p class="mb-1">
                                    <strong>Leave Type:</strong> <?php echo e($leaveTypes[$approvedEmergencyLeave->leave_type] ?? ucfirst($approvedEmergencyLeave->leave_type)); ?>

                                </p>
                                <p class="mb-1">
                                    <strong>Date:</strong> <?php echo e($approvedEmergencyLeave->leave_date->format('M d, Y')); ?>

                                </p>
                                <?php if($approvedEmergencyLeave->remarks): ?>
                                <p class="mb-0">
                                    <strong>Remarks:</strong> <?php echo e($approvedEmergencyLeave->remarks); ?>

                                </p>
                                <?php endif; ?>
                                <p class="mt-2 mb-0 text-muted small">
                                    You cannot mark attendance during your approved emergency leave.
                                </p>
                            </div>
                        <?php elseif($approvedLeave): ?>
                            <!-- Regular Leave Message -->
                            <div class="alert alert-warning text-center">
                                <h5 class="mb-2"><i class="fas fa-calendar-times me-2"></i> You are on Leave</h5>
                                <p class="mb-1">
                                    <strong>Leave Type:</strong> <?php echo e($leaveTypes[$approvedLeave->leave_type] ?? ucfirst($approvedLeave->leave_type)); ?>

                                </p>
                                <p class="mb-1">
                                    <strong>Period:</strong> <?php echo e($approvedLeave->start_date->format('M d, Y')); ?> to <?php echo e($approvedLeave->end_date->format('M d, Y')); ?>

                                </p>
                                <p class="mb-0">
                                    <strong>Total Days:</strong> <?php echo e($approvedLeave->total_days); ?> days
                                </p>
                                <p class="mt-2 mb-0 text-muted small">
                                    You cannot mark attendance during your approved leave period.
                                </p>
                            </div>
                        <?php else: ?>
                            <!-- Running Timer Display -->
                            <div id="runningTimer" class="text-center mb-4" style="display: none;">
                                <div class="alert alert-info">
                                    <h5 class="mb-2">⏱️ Running Time</h5>
                                    <div id="timerDisplay" class="h3 text-primary">00:00:00</div>
                                </div>
                            </div>

                            <!-- Today's OT Display -->
                            <?php if($todayEmployeeOt): ?>
                                <div class="alert alert-success text-center mb-4">
                                    <h5 class="mb-2"><i class="fas fa-clock me-2"></i>Today's Overtime</h5>
                                    <div class="row">
                                        <div class="col-md-4">
                                            <p class="mb-1"><strong>OT Hours:</strong></p>
                                            <p class="h5 mb-0 text-primary"><?php echo e(number_format($todayEmployeeOt->hours, 2)); ?> hrs</p>
                                        </div>
                                        <div class="col-md-4">
                                            <p class="mb-1"><strong>OT Rate:</strong></p>
                                            <p class="h5 mb-0 text-info">₹ <?php echo e(number_format($todayEmployeeOt->rate, 2)); ?></p>
                                        </div>
                                        <div class="col-md-4">
                                            <p class="mb-1"><strong>OT Amount:</strong></p>
                                            <p class="h5 mb-0 text-success">₹ <?php echo e(number_format($todayEmployeeOt->amount, 2)); ?></p>
                                        </div>
                                    </div>
                                    <?php if($todayEmployeeOt->manager_approved && $todayEmployeeOt->is_approved): ?>
                                        <span class="badge bg-success mt-2">Approved</span>
                                    <?php elseif($todayEmployeeOt->manager_approved): ?>
                                        <span class="badge bg-warning mt-2">Pending HR Approval</span>
                                    <?php else: ?>
                                        <span class="badge bg-secondary mt-2">Pending Manager Approval</span>
                                    <?php endif; ?>
                                </div>
                            <?php endif; ?>

                        <?php endif; ?>

                        <!-- Today's Attendance Display -->
                        <div id="attendanceDisplay" class="mt-4">
                            <div class="card shadow">
                                <div class="card-header bg-primary text-white">
                                    <h6 class="mb-0">
                                        <i class="fas fa-calendar-check me-2"></i>Today's Attendance
                                        <?php if($managedEmployees && $managedEmployees->count() > 0): ?>
                                            <small class="ms-2">(Employees You Manage)</small>
                                        <?php endif; ?>
                                    </h6>
                                </div>
                                <div class="card-body">
                                    <?php if($managedEmployees && $managedEmployees->count() > 0 && isset($managedEmployeesAttendance)): ?>
                                        <!-- Show table for managed employees -->
                                        <?php if($managedEmployeesAttendance->count() > 0): ?>
                                            <div class="table-responsive">
                                                <table class="table table-hover table-bordered">
                                                    <thead class="table-light">
                                                        <tr>
                                                            <th>Employee ID</th>
                                                            <th>Name</th>
                                                            <th>Start Time</th>
                                                            <th>End Time</th>
                                                            <th>Duration</th>
                                                            <th>OT Hours</th>
                                                            <th>OT Amount</th>
                                                            <th>Status</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        <?php $__currentLoopData = $managedEmployeesAttendance; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $attendance): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                            <?php
                                                                $startTime = $attendance->start_time ? Carbon\Carbon::parse($attendance->date->format('Y-m-d') . ' ' . $attendance->start_time, 'Asia/Kolkata')->format('h:i:s A') : '—';
                                                                $endTime = $attendance->end_time ? Carbon\Carbon::parse($attendance->date->format('Y-m-d') . ' ' . $attendance->end_time, 'Asia/Kolkata')->format('h:i:s A') : '—';
                                                                $duration = '—';
                                                                if ($attendance->start_time && $attendance->end_time) {
                                                                    $start = Carbon\Carbon::parse($attendance->date->format('Y-m-d') . ' ' . $attendance->start_time, 'Asia/Kolkata');
                                                                    $end = Carbon\Carbon::parse($attendance->date->format('Y-m-d') . ' ' . $attendance->end_time, 'Asia/Kolkata');
                                                                    $diff = $start->diff($end);
                                                                    $duration = sprintf('%02d:%02d:%02d', $diff->h, $diff->i, $diff->s);
                                                                }
                                                            ?>
                                                            <?php
                                                                $employeeOt = $todayOtEntries->get($attendance->employee_id);
                                                            ?>
                                                            <tr class="<?php echo e($attendance->employee_id == $employee->id ? 'table-info' : ''); ?>">
                                                                <td>
                                                                    <span class="badge bg-primary"><?php echo e($attendance->employee->employee_id ?? 'N/A'); ?></span>
                                                                    <?php if($attendance->employee_id == $employee->id): ?>
                                                                        <span class="badge bg-success ms-1">
                                                                            <i class="fas fa-user me-1"></i>You
                                                                        </span>
                                                                    <?php endif; ?>
                                                                </td>
                                                                <td><strong><?php echo e($attendance->employee->name ?? 'N/A'); ?></strong></td>
                                                                <td class="text-success"><?php echo e($startTime); ?></td>
                                                                <td class="text-danger"><?php echo e($endTime); ?></td>
                                                                <td class="text-primary"><?php echo e($duration); ?></td>
                                                                <td>
                                                                    <?php if($employeeOt): ?>
                                                                        <?php
                                                                            $otMinutes = round($employeeOt->hours * 60, 0);
                                                                        ?>
                                                                        <span class="badge bg-info"><?php echo e($otMinutes); ?> min</span>
                                                                    <?php else: ?>
                                                                        <span class="text-muted">—</span>
                                                                    <?php endif; ?>
                                                                </td>
                                                                <td>
                                                                    <?php if($employeeOt): ?>
                                                                        <span class="text-success fw-bold">₹ <?php echo e(number_format($employeeOt->amount, 2)); ?></span>
                                                                    <?php else: ?>
                                                                        <span class="text-muted">—</span>
                                                                    <?php endif; ?>
                                                                </td>
                                                                <td>
                                                                    <span class="badge bg-<?php echo e($attendance->status === 'approved' ? 'success' : ($attendance->status === 'rejected' ? 'danger' : 'warning')); ?>">
                                                                        <?php echo e(ucfirst($attendance->status)); ?>

                                                                    </span>
                                                                </td>
                                                            </tr>
                                                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                                    </tbody>
                                                </table>
                                            </div>
                                        <?php else: ?>
                                            <div class="text-center py-4">
                                                <i class="fas fa-calendar-times fa-3x text-muted mb-3"></i>
                                                <p class="text-muted">No attendance marked today for managed employees.</p>
                                            </div>
                                        <?php endif; ?>
                                    <?php else: ?>
                                        <!-- Show single employee attendance (for non-managers) -->
                                        <div class="row">
                                            <div class="col-md-6">
                                                <p class="mb-1"><strong>Start Time:</strong></p>
                                                <p id="startTimeDisplay" class="text-success">
                                                    <?php if($todayAttendance && $todayAttendance->start_time): ?>
                                                        <?php echo e(Carbon\Carbon::parse($todayAttendance->date->format('Y-m-d') . ' ' . $todayAttendance->start_time, 'Asia/Kolkata')->format('h:i:s A')); ?>

                                                    <?php else: ?>
                                                        —
                                                    <?php endif; ?>
                                                </p>
                                            </div>
                                            <div class="col-md-6">
                                                <p class="mb-1"><strong>End Time:</strong></p>
                                                <p id="endTimeDisplay" class="text-danger">
                                                    <?php if($todayAttendance && $todayAttendance->end_time): ?>
                                                        <?php echo e(Carbon\Carbon::parse($todayAttendance->date->format('Y-m-d') . ' ' . $todayAttendance->end_time, 'Asia/Kolkata')->format('h:i:s A')); ?>

                                                    <?php else: ?>
                                                        —
                                                    <?php endif; ?>
                                                </p>
                                            </div>
                                        </div>
                                        <?php if($todayAttendance && $todayAttendance->end_time): ?>
                                            <?php
                                                $start = Carbon\Carbon::parse($todayAttendance->date->format('Y-m-d') . ' ' . $todayAttendance->start_time, 'Asia/Kolkata');
                                                $end = Carbon\Carbon::parse($todayAttendance->date->format('Y-m-d') . ' ' . $todayAttendance->end_time, 'Asia/Kolkata');
                                                $duration = $start->diff($end);
                                            ?>
                                            <div class="mt-2" id="durationDisplay">
                                                <p class="mb-1"><strong>Duration:</strong></p>
                                                <p class="text-primary">
                                                    <?php echo e(sprintf('%02d:%02d:%02d', $duration->h, $duration->i, $duration->s)); ?>

                                                </p>
                                            </div>
                                        <?php endif; ?>
                                        <?php if($todayAttendance): ?>
                                            <div class="mt-2">
                                                <span class="badge bg-<?php echo e($todayAttendance->status === 'approved' ? 'success' : ($todayAttendance->status === 'rejected' ? 'danger' : 'warning')); ?>">
                                                    <?php echo e(ucfirst($todayAttendance->status)); ?>

                                                </span>
                                            </div>
                                        <?php endif; ?>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Attendance Buttons (Removed - using manager section buttons instead) -->
                    </div>
                    
                    <!-- Office Location & Geofence Settings (Only for HR/Admin) -->
                    <?php if(auth()->user()->hasPermission('hr') || auth()->user()->hasRole('admin')): ?>
                        <div class="card shadow mt-4">
                            <div class="card-header">
                                <h6 class="mb-0"><i class="fas fa-map-marker-alt me-2"></i>Office Location & Geofence Settings</h6>
                            </div>
                            <div class="card-body">
                                <form id="locationConfigForm">
                                    <?php echo csrf_field(); ?>
                                    
                                    <!-- Step 1: Location Selection -->
                                    <div class="mb-4">
                                        <h6 class="text-primary mb-3"><i class="fas fa-building me-2"></i>Step 1: Select Location</h6>
                                        <div class="row">
                                            <div class="col-md-12">
                                                <label for="locationSelect" class="form-label">Location <span class="text-danger">*</span></label>
                                                <select class="form-select" id="locationSelect" name="location_id" required>
                                                    <option value="">-- Select Location --</option>
                                                    <?php $__currentLoopData = $locations; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $location): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                        <option value="<?php echo e($location->id); ?>"><?php echo e($location->name); ?></option>
                                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                                </select>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Step 2: Sub-Location Selection -->
                                    <div class="mb-4" id="subLocationSection" style="display: none;">
                                        <h6 class="text-primary mb-3"><i class="fas fa-map-pin me-2"></i>Step 2: Select Sub-Location</h6>
                                        <div class="row">
                                            <div class="col-md-12">
                                                <label for="subLocationSelect" class="form-label">Sub-Location <span class="text-danger">*</span></label>
                                                <select class="form-select" id="subLocationSelect" name="sub_location_id" required>
                                                    <option value="">-- Select Sub-Location --</option>
                                                </select>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Step 3: Geofence Settings -->
                                    <div class="mb-4" id="geofenceSection" style="display: none;">
                                        <h6 class="text-primary mb-3"><i class="fas fa-cog me-2"></i>Step 3: Set Geofence Settings</h6>
                                        <div class="row">
                                            <div class="col-md-4">
                                                <label for="subLocationLatitude" class="form-label">Latitude <span class="text-danger">*</span></label>
                                                <input type="number" step="any" class="form-control" id="subLocationLatitude" name="latitude" 
                                                       placeholder="e.g., 28.6139" required>
                                                <small class="text-muted">
                                                    <i class="fas fa-lightbulb me-1"></i>
                                                    Click "Get Current Location" to auto-fill
                                                </small>
                                            </div>
                                            <div class="col-md-4">
                                                <label for="subLocationLongitude" class="form-label">Longitude <span class="text-danger">*</span></label>
                                               <input type="number" step="any" class="form-control" id="subLocationLongitude" name="longitude" 
                                                       placeholder="e.g., 77.2090" required>
                                            </div>
                                            <div class="col-md-4">
                                                <label for="subLocationGeofenceRange" class="form-label">Geofence Range (meters) <span class="text-danger">*</span></label>
                                                <select class="form-select" id="subLocationGeofenceRange" name="geofence_range" required>
                                                    <option value="200">200 meters</option>
                                                    <option value="300" selected>300 meters</option>
                                                    <option value="400">400 meters</option>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="row mt-3">
                                            <div class="col-md-12 d-flex gap-2">
                                                <button type="button" class="btn btn-info" id="getCurrentLocationBtn">
                                                    <i class="fas fa-crosshairs me-2"></i> Get Current Location
                                                </button>

                                                <button type="button" class="btn btn-success" onclick="openGoogleMaps()">
                                                    <i class="fas fa-map me-2"></i> Open Google Maps
                                                </button>

                                                <button type="button" class="btn btn-warning" id="showAddDeviceBtn">
                                                    <i class="fas fa-mobile-alt me-2"></i> Add Device
                                                </button>

                                                <button type="button" class="btn btn-primary" id="saveGeofenceBtn">
                                                    <i class="fas fa-save me-2"></i> Save Geofence Settings
                                                </button>
                                            </div>
                                        </div>


                                    </div>

                                    <!-- Step 4: Device Management -->
                                    <div class="mb-4" id="deviceSection" style="display: none;">
                                        <h6 class="text-primary mb-3"><i class="fas fa-mobile-alt me-2"></i>Step 4: Add Devices</h6>
                                        <div class="alert alert-info mb-3" id="deviceInfoAlert">
                                            <i class="fas fa-info-circle me-2"></i>
                                            <strong>Note:</strong> Please save geofence settings (Step 3) first, then you can add devices to this sub-location. You can add multiple devices with the same latitude and longitude.
                                        </div>
                                        
                                        <!-- Device Form -->
                                        <div class="card bg-light mb-3">
                                            <div class="card-body">
                                                <div class="row">
                                                    <div class="col-md-4">
                                                        <label for="deviceName" class="form-label">Device Name <span class="text-danger">*</span></label>
                                                        <input type="text" class="form-control" id="deviceName" name="device_name" 
                                                               placeholder="e.g., Mobile Phone, Tablet" required>
                                                    </div>
                                                    <div class="col-md-4">
                                                        <label for="deviceId" class="form-label">Device ID (Unique) <span class="text-danger">*</span></label>
                                                        <input type="text" class="form-control" id="deviceId" name="device_id" 
                                                               placeholder="e.g., DEV001, IMEI123456" required>
                                                        <small class="text-muted">Unique identifier for the device</small>
                                                    </div>
                                                    <div class="col-md-4">
                                                        <label for="deviceHolderName" class="form-label">Device Holder Name <span class="text-danger">*</span></label>
                                                        <input type="text" class="form-control" id="deviceHolderName" name="device_holder_name" 
                                                               placeholder="e.g., John Doe" required>
                                                    </div>
                                                </div>
                                                <div class="row mt-3">
                                                    <div class="col-md-12">
                                                        <button type="button" class="btn btn-success" id="addDeviceBtn">
                                                            <i class="fas fa-plus me-2"></i> Add Device
                                                        </button>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>

                                        <!-- Devices List -->
                                        <div id="devicesList">
                                            <h6 class="mb-3">Added Devices:</h6>
                                            <div id="devicesTableContainer">
                                                <p class="text-muted">No devices added yet. Add devices using the form above.</p>
                                            </div>
                                        </div>
                                    </div>
                                </form>
                            </div>
                        </div>

                        <!-- Script for Location & Geofence Settings -->
                        <script>
                            let currentSubLocationId = null;

                            // Location selection change
                            document.getElementById('locationSelect').addEventListener('change', function() {
                                const locationId = this.value;
                                const subLocationSelect = document.getElementById('subLocationSelect');
                                const subLocationSection = document.getElementById('subLocationSection');
                                const geofenceSection = document.getElementById('geofenceSection');
                                const deviceSection = document.getElementById('deviceSection');

                                if (locationId) {
                                    // Fetch sub-locations for selected location
                                    fetch(`/sub-location/by-location/${locationId}`, {
                                        headers: {
                                            'Accept': 'application/json',
                                            'X-CSRF-TOKEN': '<?php echo e(csrf_token()); ?>'
                                        }
                                    })
                                    .then(response => response.json())
                                    .then(data => {
                                        subLocationSelect.innerHTML = '<option value="">-- Select Sub-Location --</option>';
                                        data.forEach(subLocation => {
                                            const option = document.createElement('option');
                                            option.value = subLocation.id;
                                            option.textContent = subLocation.name;
                                            subLocationSelect.appendChild(option);
                                        });
                                        subLocationSection.style.display = 'block';
                                    })
                                    .catch(error => {
                                        console.error('Error fetching sub-locations:', error);
                                        alert('Error loading sub-locations. Please try again.');
                                    });
                                } else {
                                    subLocationSection.style.display = 'none';
                                    geofenceSection.style.display = 'none';
                                    deviceSection.style.display = 'none';
                                    subLocationSelect.innerHTML = '<option value="">-- Select Sub-Location --</option>';
                                }
                            });

                            // Sub-location selection change
                            document.getElementById('subLocationSelect').addEventListener('change', function() {
                                const subLocationId = this.value;
                                const geofenceSection = document.getElementById('geofenceSection');
                                const deviceSection = document.getElementById('deviceSection');

                                if (subLocationId) {
                                    currentSubLocationId = subLocationId;
                                    geofenceSection.style.display = 'block';
                                    
                                    // Load existing geofence settings if available
                                    const locationIdForFetch = document.getElementById('locationSelect').value;
                                    fetch(`/sub-location/by-location/${locationIdForFetch}`, {
                                        headers: {
                                            'Accept': 'application/json',
                                            'X-CSRF-TOKEN': '<?php echo e(csrf_token()); ?>'
                                        }
                                    })
                                    .then(response => response.json())
                                    .then(data => {
                                        const subLocation = data.find(sl => sl.id == subLocationId);
                                        if (subLocation && subLocation.latitude && subLocation.longitude) {
                                            document.getElementById('subLocationLatitude').value = subLocation.latitude;
                                            document.getElementById('subLocationLongitude').value = subLocation.longitude;
                                            document.getElementById('subLocationGeofenceRange').value = subLocation.geofence_range || 300;
                                            
                                            // Hide device section by default - user will click "Add Device" button
                                            deviceSection.style.display = 'none';
                                        } else {
                                            // Hide device section by default
                                            deviceSection.style.display = 'none';
                                        }
                                    })
                                    .catch(error => {
                                        console.error('Error loading sub-location data:', error);
                                        // Don't show device section automatically - user will click "Add Device" button
                                    });
                                } else {
                                    geofenceSection.style.display = 'none';
                                    deviceSection.style.display = 'none';
                                }
                            });

                            // Show Add Device Button - Toggle device section
                            document.getElementById('showAddDeviceBtn').addEventListener('click', function() {
                                const deviceSection = document.getElementById('deviceSection');
                                const subLocationId = document.getElementById('subLocationSelect').value;
                                
                                if (!subLocationId) {
                                    alert('Please select a sub-location first.');
                                    return;
                                }
                                
                                // Toggle device section visibility
                                if (deviceSection.style.display === 'none' || deviceSection.style.display === '') {
                                    deviceSection.style.display = 'block';
                                    
                                    // Check if geofence is saved
                                    const latitude = document.getElementById('subLocationLatitude').value;
                                    const longitude = document.getElementById('subLocationLongitude').value;
                                    
                                    if (latitude && longitude) {
                                        // Geofence settings exist, hide info alert and load devices
                                        const deviceInfoAlert = document.getElementById('deviceInfoAlert');
                                        if (deviceInfoAlert) {
                                            deviceInfoAlert.style.display = 'none';
                                        }
                                        loadDevices(subLocationId);
                                    } else {
                                        // Show info alert if geofence not saved
                                        const deviceInfoAlert = document.getElementById('deviceInfoAlert');
                                        if (deviceInfoAlert) {
                                            deviceInfoAlert.style.display = 'block';
                                        }
                                    }
                                } else {
                                    deviceSection.style.display = 'none';
                                }
                            });

                            // Get Current Location Button
                            document.getElementById('getCurrentLocationBtn').addEventListener('click', function() {
                                const btn = this;
                                btn.disabled = true;
                                const originalHTML = btn.innerHTML;
                                btn.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i> Getting Location...';

                                if (!navigator.geolocation) {
                                    alert('Geolocation is not supported by your browser.');
                                    btn.disabled = false;
                                    btn.innerHTML = originalHTML;
                                    return;
                                }

                                navigator.geolocation.getCurrentPosition(
                                    function(position) {
                                        const lat = position.coords.latitude;
                                        const lng = position.coords.longitude;
                                        
                                        document.getElementById('subLocationLatitude').value = lat.toFixed(8);
                                        document.getElementById('subLocationLongitude').value = lng.toFixed(8);
                                        
                                        alert('✅ Location retrieved successfully!\n\nLatitude: ' + lat.toFixed(6) + '\nLongitude: ' + lng.toFixed(6));
                                        btn.disabled = false;
                                        btn.innerHTML = originalHTML;
                                    },
                                    function(error) {
                                        let errorMsg = 'Unable to retrieve location. Please try again.';
                                        if (error.code === 1) {
                                            errorMsg = 'Location access denied. Please allow location access in browser settings.';
                                        } else if (error.code === 2) {
                                            errorMsg = 'Location unavailable. Please ensure location services are enabled.';
                                        } else if (error.code === 3) {
                                            errorMsg = 'Request timeout. Please check your internet connection and try again.';
                                        }
                                        alert(errorMsg);
                                        btn.disabled = false;
                                        btn.innerHTML = originalHTML;
                                    },
                                    {
                                        enableHighAccuracy: false,
                                        timeout: 30000,
                                        maximumAge: 300000
                                    }
                                );
                            });

                            // Save Geofence Settings Button
                            document.getElementById('saveGeofenceBtn').addEventListener('click', function() {
                                const subLocationId = document.getElementById('subLocationSelect').value;
                                const latitude = parseFloat(document.getElementById('subLocationLatitude').value);
                                const longitude = parseFloat(document.getElementById('subLocationLongitude').value);
                                const geofenceRange = parseInt(document.getElementById('subLocationGeofenceRange').value);

                                if (!subLocationId) {
                                    alert('Please select a sub-location first.');
                                    return;
                                }

                                if (!latitude || !longitude || isNaN(latitude) || isNaN(longitude)) {
                                    alert('Please enter valid latitude and longitude.');
                                    return;
                                }

                                if (latitude < -90 || latitude > 90 || longitude < -180 || longitude > 180) {
                                    alert('Invalid latitude or longitude values.');
                                    return;
                                }

                                const btn = this;
                                btn.disabled = true;
                                const originalHTML = btn.innerHTML;
                                btn.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i> Saving...';

                                fetch(`/sub-location/${subLocationId}/geofence`, {
                                    method: 'POST',
                                    headers: {
                                        'Content-Type': 'application/json',
                                        'X-CSRF-TOKEN': '<?php echo e(csrf_token()); ?>',
                                        'Accept': 'application/json'
                                    },
                                    body: JSON.stringify({
                                        latitude: latitude,
                                        longitude: longitude,
                                        geofence_range: geofenceRange
                                    })
                                })
                                .then(response => response.json())
                                .then(data => {
                                    if (data.success) {
                                        alert('✅ Geofence settings saved successfully!');
                                        // Refresh the page after successful save
                                        window.location.reload();
                                    } else {
                                        alert('Error: ' + (data.message || 'Failed to save geofence settings.'));
                                        btn.disabled = false;
                                        btn.innerHTML = originalHTML;
                                    }
                                })
                                .catch(error => {
                                    console.error('Error:', error);
                                    alert('Error: ' + error.message);
                                    btn.disabled = false;
                                    btn.innerHTML = originalHTML;
                                });
                            });

                            // Add Device Button
                            document.getElementById('addDeviceBtn').addEventListener('click', function() {
                                const subLocationId = document.getElementById('subLocationSelect').value;
                                const deviceName = document.getElementById('deviceName').value.trim();
                                const deviceId = document.getElementById('deviceId').value.trim();
                                const deviceHolderName = document.getElementById('deviceHolderName').value.trim();

                                if (!subLocationId) {
                                    alert('Please select a sub-location and save geofence settings first.');
                                    return;
                                }

                                if (!deviceName || !deviceId || !deviceHolderName) {
                                    alert('Please fill all device fields.');
                                    return;
                                }

                                const btn = this;
                                btn.disabled = true;
                                const originalHTML = btn.innerHTML;
                                btn.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i> Adding...';

                                fetch('<?php echo e(route("sub-location.store-device")); ?>', {
                                    method: 'POST',
                                    headers: {
                                        'Content-Type': 'application/json',
                                        'X-CSRF-TOKEN': '<?php echo e(csrf_token()); ?>',
                                        'Accept': 'application/json'
                                    },
                                    body: JSON.stringify({
                                        sub_location_id: subLocationId,
                                        device_name: deviceName,
                                        device_id: deviceId,
                                        device_holder_name: deviceHolderName
                                    })
                                })
                                .then(response => response.json())
                                .then(data => {
                                    if (data.success) {
                                        alert('✅ Device added successfully!');
                                        // Clear form
                                        document.getElementById('deviceName').value = '';
                                        document.getElementById('deviceId').value = '';
                                        document.getElementById('deviceHolderName').value = '';
                                        // Reload devices list
                                        loadDevices(subLocationId);
                                    } else {
                                        alert('Error: ' + (data.message || 'Failed to add device.'));
                                    }
                                    btn.disabled = false;
                                    btn.innerHTML = originalHTML;
                                })
                                .catch(error => {
                                    console.error('Error:', error);
                                    alert('Error: ' + error.message);
                                    btn.disabled = false;
                                    btn.innerHTML = originalHTML;
                                });
                            });

                            // Load devices for a sub-location
                            function loadDevices(subLocationId) {
                                fetch(`/sub-location/${subLocationId}/devices`, {
                                    headers: {
                                        'Accept': 'application/json',
                                        'X-CSRF-TOKEN': '<?php echo e(csrf_token()); ?>'
                                    }
                                })
                                .then(response => response.json())
                                .then(data => {
                                    const container = document.getElementById('devicesTableContainer');
                                    if (data.length === 0) {
                                        container.innerHTML = '<p class="text-muted">No devices added yet. Add devices using the form above.</p>';
                                        return;
                                    }

                                    let html = '<div class="table-responsive"><table class="table table-bordered table-hover"><thead><tr><th>Device Name</th><th>Device ID</th><th>Device Holder</th><th>Action</th></tr></thead><tbody>';
                                    data.forEach(device => {
                                        html += `<tr>
                                            <td>${device.device_name}</td>
                                            <td>${device.device_id}</td>
                                            <td>${device.device_holder_name}</td>
                                            <td>
                                                <button type="button" class="btn btn-sm btn-danger" onclick="deleteDevice(${device.id})">
                                                    <i class="fas fa-trash me-1"></i> Delete
                                                </button>
                                            </td>
                                        </tr>`;
                                    });
                                    html += '</tbody></table></div>';
                                    container.innerHTML = html;
                                })
                                .catch(error => {
                                    console.error('Error loading devices:', error);
                                });
                            }

                            // Delete device function
                            function deleteDevice(deviceId) {
                                if (!confirm('Are you sure you want to delete this device?')) {
                                    return;
                                }

                                fetch(`/sub-location/device/${deviceId}`, {
                                    method: 'DELETE',
                                    headers: {
                                        'X-CSRF-TOKEN': '<?php echo e(csrf_token()); ?>',
                                        'Accept': 'application/json'
                                    }
                                })
                                .then(response => response.json())
                                .then(data => {
                                    if (data.success) {
                                        alert('✅ Device deleted successfully!');
                                        loadDevices(currentSubLocationId);
                                    } else {
                                        alert('Error: ' + (data.message || 'Failed to delete device.'));
                                    }
                                })
                                .catch(error => {
                                    console.error('Error:', error);
                                    alert('Error: ' + error.message);
                                });
                            }
                        </script>
                    <?php endif; ?>
                    
                    <!-- Employee Location Check Section (Visible to All Employees) -->
                    <div class="card shadow mt-4">
                        <div class="card-header">
                            <h6 class="mb-0"><i class="fas fa-user-check me-2"></i>Employee Location Check</h6>
                        </div>
                        <div class="card-body">
                            <p class="text-muted mb-3">Select location, sub-location, and device to check if you are within office range.</p>
                            
                            <!-- Step 1: Location Selection -->
                            <div class="mb-3">
                                <label for="employeeLocationSelect" class="form-label">Select Location <span class="text-danger">*</span></label>
                                <select class="form-select" id="employeeLocationSelect" name="employee_location_id">
                                    <option value="">-- Select Location --</option>
                                    <?php $__currentLoopData = $locations; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $location): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                        <option value="<?php echo e($location->id); ?>"><?php echo e($location->name); ?></option>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                </select>
                            </div>

                            <!-- Step 2: Sub-Location Selection -->
                            <div class="mb-3" id="employeeSubLocationSection" style="display: none !important;">
                                <label for="employeeSubLocationSelect" class="form-label">Select Sub-Location <span class="text-danger">*</span></label>
                                <select class="form-select" id="employeeSubLocationSelect" name="employee_sub_location_id">
                                    <option value="">-- Select Sub-Location --</option>
                                </select>
                            </div>
                            
                            <!-- Inline script to setup location selection immediately -->
                            <script>
                            (function() {
                                console.log('🔵 Inline location script executing...');
                                const employeeLocationSelect = document.getElementById('employeeLocationSelect');
                                const employeeSubLocationSection = document.getElementById('employeeSubLocationSection');
                                
                                if (employeeLocationSelect) {
                                    console.log('✅ employeeLocationSelect found in inline script');
                                    
                                    // Remove existing listeners by cloning
                                    const newSelect = employeeLocationSelect.cloneNode(true);
                                    employeeLocationSelect.parentNode.replaceChild(newSelect, employeeLocationSelect);
                                    
                                    newSelect.addEventListener('change', function() {
                                        console.log('📍 Location changed (inline):', this.value);
                                        const locationId = this.value;
                                        const subLocationSelect = document.getElementById('employeeSubLocationSelect');
                                        
                                        if (locationId && subLocationSelect && employeeSubLocationSection) {
                                            console.log('📍 Fetching sub-locations...');
                                            
                                            fetch(`/sub-location/by-location/${locationId}`, {
                                                headers: {
                                                    'Accept': 'application/json',
                                                    'X-CSRF-TOKEN': '<?php echo e(csrf_token()); ?>'
                                                }
                                            })
                                            .then(response => {
                                                console.log('📍 Response status:', response.status);
                                                return response.json();
                                            })
                                            .then(data => {
                                                console.log('📍 Sub-locations received:', data);
                                                subLocationSelect.innerHTML = '<option value="">-- Select Sub-Location --</option>';
                                                
                                                if (data.length === 0) {
                                                    const option = document.createElement('option');
                                                    option.value = '';
                                                    option.textContent = 'No sub-locations available';
                                                    option.disabled = true;
                                                    subLocationSelect.appendChild(option);
                                                } else {
                                                    data.forEach(subLocation => {
                                                        const option = document.createElement('option');
                                                        option.value = subLocation.id;
                                                        option.textContent = subLocation.name;
                                                        option.setAttribute('data-latitude', subLocation.latitude || '');
                                                        option.setAttribute('data-longitude', subLocation.longitude || '');
                                                        option.setAttribute('data-range', subLocation.geofence_range || '300');
                                                        subLocationSelect.appendChild(option);
                                                    });
                                                }
                                                
                                                console.log('📍 Showing sub-location section');
                                                employeeSubLocationSection.style.display = 'block';
                                                employeeSubLocationSection.style.removeProperty('display');
                                                console.log('📍 Sub-location section display after:', employeeSubLocationSection.style.display);
                                                
                                                // Setup sub-location selection listener
                                                setTimeout(function() {
                                                    const subLocationSelect = document.getElementById('employeeSubLocationSelect');
                                                    if (subLocationSelect) {
                                                        console.log('✅ Setting up sub-location selection listener (inline)');
                                                        
                                                        // Remove existing listeners by cloning
                                                        const newSubSelect = subLocationSelect.cloneNode(true);
                                                        subLocationSelect.parentNode.replaceChild(newSubSelect, subLocationSelect);
                                                        
                                                        newSubSelect.addEventListener('change', function() {
                                                            console.log('📍 Sub-location changed (inline):', this.value);
                                                            const subLocationId = this.value;
                                                            const deviceSelect = document.getElementById('employeeDeviceSelect');
                                                            const deviceSection = document.getElementById('employeeDeviceSection');
                                                            const locationCheckDetails = document.getElementById('employeeLocationCheckDetails');
                                                            
                                                            if (subLocationId && deviceSelect && deviceSection) {
                                                                console.log('📍 Fetching devices for sub-location:', subLocationId);
                                                                
                                                                // Store sub-location data
                                                                const selectedOption = this.options[this.selectedIndex];
                                                                window.selectedSubLocationData = {
                                                                    id: subLocationId,
                                                                    latitude: selectedOption.getAttribute('data-latitude') || '',
                                                                    longitude: selectedOption.getAttribute('data-longitude') || '',
                                                                    range: selectedOption.getAttribute('data-range') || '300'
                                                                };
                                                                
                                                                fetch(`/sub-location/${subLocationId}/devices`, {
                                                                    headers: {
                                                                        'Accept': 'application/json',
                                                                        'X-CSRF-TOKEN': '<?php echo e(csrf_token()); ?>'
                                                                    }
                                                                })
                                                                .then(response => {
                                                                    console.log('📍 Devices response status:', response.status);
                                                                    return response.json();
                                                                })
                                                                .then(data => {
                                                                    console.log('📍 Devices received:', data);
                                                                    deviceSelect.innerHTML = '<option value="">-- Select Device --</option>';
                                                                    
                                                                    if (data.length === 0) {
                                                                        const option = document.createElement('option');
                                                                        option.value = '';
                                                                        option.textContent = 'No devices available';
                                                                        option.disabled = true;
                                                                        deviceSelect.appendChild(option);
                                                                    } else {
                                                                        data.forEach(device => {
                                                                            const option = document.createElement('option');
                                                                            option.value = device.id;
                                                                            option.textContent = `${device.device_name} (${device.device_id}) - ${device.device_holder_name}`;
                                                                            deviceSelect.appendChild(option);
                                                                        });
                                                                    }
                                                                    
                                                                    console.log('📍 Showing device section');
                                                                    deviceSection.style.display = 'block';
                                                                    deviceSection.style.removeProperty('display');
                                                                    console.log('📍 Device section display after:', deviceSection.style.display);
                                                                    
                                                                    // Setup device selection listener
                                                                    setTimeout(function() {
                                                                        const deviceSelectEl = document.getElementById('employeeDeviceSelect');
                                                                        if (deviceSelectEl) {
                                                                            // Remove existing listeners by cloning
                                                                            const newDeviceSelect = deviceSelectEl.cloneNode(true);
                                                                            deviceSelectEl.parentNode.replaceChild(newDeviceSelect, deviceSelectEl);
                                                                            
                                                                            newDeviceSelect.addEventListener('change', function() {
                                                                                const deviceId = this.value;
                                                                                const locationCheckDetails = document.getElementById('employeeLocationCheckDetails');
                                                                                
                                                                                if (deviceId && window.selectedSubLocationData && window.selectedSubLocationData.latitude && window.selectedSubLocationData.longitude) {
                                                                                    console.log('📍 Device selected, showing location check details');
                                                                                    document.getElementById('employeeOfficeLatitude').value = window.selectedSubLocationData.latitude;
                                                                                    document.getElementById('employeeOfficeLongitude').value = window.selectedSubLocationData.longitude;
                                                                                    document.getElementById('employeeGeofenceRange').value = window.selectedSubLocationData.range;
                                                                                    if (locationCheckDetails) {
                                                                                        locationCheckDetails.style.display = 'block';
                                                                                    }
                                                                                    
                                                                                    // Setup Get Current Location button listener
                                                                                    setTimeout(function() {
                                                                                        const getCurrentLocationBtn = document.getElementById('employeeGetCurrentLocationBtn');
                                                                                        if (getCurrentLocationBtn) {
                                                                                            console.log('✅ Setting up Get Current Location button listener (inline)');
                                                                                            
                                                                                            // Remove existing listeners by cloning
                                                                                            const newBtn = getCurrentLocationBtn.cloneNode(true);
                                                                                            getCurrentLocationBtn.parentNode.replaceChild(newBtn, getCurrentLocationBtn);
                                                                                            
                                                                                            newBtn.addEventListener('click', function(e) {
                                                                                                e.preventDefault();
                                                                                                e.stopPropagation();
                                                                                                console.log('📍 Get Current Location button clicked (inline)');
                                                                                                
                                                                                                const btn = this;
                                                                                                const statusDiv = document.getElementById('employeeLocationStatus');
                                                                                                const statusAlert = document.getElementById('employeeLocationStatusAlert');
                                                                                                const statusMessage = document.getElementById('employeeLocationStatusMessage');
                                                                                                const locationDetails = document.getElementById('employeeLocationDetails');
                                                                                                const attendanceButtons = document.getElementById('attendanceButtons');
                                                                                                
                                                                                                // Get office location from readonly inputs
                                                                                                const officeLatInput = document.getElementById('employeeOfficeLatitude');
                                                                                                const officeLngInput = document.getElementById('employeeOfficeLongitude');
                                                                                                const rangeInput = document.getElementById('employeeGeofenceRange');
                                                                                                
                                                                                                if (!officeLatInput || !officeLngInput || !rangeInput) {
                                                                                                    alert('Please select location, sub-location, and device first.');
                                                                                                    return;
                                                                                                }
                                                                                                
                                                                                                const officeLat = parseFloat(officeLatInput.value);
                                                                                                const officeLng = parseFloat(officeLngInput.value);
                                                                                                const range = parseInt(rangeInput.value);
                                                                                                
                                                                                                if (!officeLat || !officeLng || isNaN(officeLat) || isNaN(officeLng)) {
                                                                                                    alert('Geofence settings are not configured for selected sub-location. Please contact HR.');
                                                                                                    return;
                                                                                                }
                                                                                                
                                                                                                btn.disabled = true;
                                                                                                const originalHTML = btn.innerHTML;
                                                                                                btn.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i> Getting Location...';
                                                                                                
                                                                                                if (!navigator.geolocation) {
                                                                                                    alert('Geolocation is not supported by your browser.');
                                                                                                    btn.disabled = false;
                                                                                                    btn.innerHTML = originalHTML;
                                                                                                    return;
                                                                                                }
                                                                                                
                                                                                                const geoOptions = {
                                                                                                    enableHighAccuracy: true,
                                                                                                    timeout: 30000,
                                                                                                    maximumAge: 0
                                                                                                };
                                                                                                
                                                                                                navigator.geolocation.getCurrentPosition(
                                                                                                    function(position) {
                                                                                                        const empLat = position.coords.latitude;
                                                                                                        const empLng = position.coords.longitude;
                                                                                                        const accuracy = position.coords.accuracy;
                                                                                                        
                                                                                                        console.log('📍 Employee location retrieved:', { empLat, empLng, accuracy });
                                                                                                        console.log('📍 Office location:', { officeLat, officeLng, range });
                                                                                                        
                                                                                                        // Calculate distance using Haversine formula
                                                                                                        const R = 6371000; // Earth's radius in meters
                                                                                                        const dLat = (empLat - officeLat) * Math.PI / 180;
                                                                                                        const dLng = (empLng - officeLng) * Math.PI / 180;
                                                                                                        const a = 
                                                                                                            Math.sin(dLat / 2) * Math.sin(dLat / 2) +
                                                                                                            Math.cos(officeLat * Math.PI / 180) * Math.cos(empLat * Math.PI / 180) *
                                                                                                            Math.sin(dLng / 2) * Math.sin(dLng / 2);
                                                                                                        const c = 2 * Math.atan2(Math.sqrt(a), Math.sqrt(1 - a));
                                                                                                        const distance = R * c; // Distance in meters
                                                                                                        
                                                                                                        // Calculate bearing (direction)
                                                                                                        const lat1Rad = empLat * Math.PI / 180;
                                                                                                        const lat2Rad = officeLat * Math.PI / 180;
                                                                                                        const dLngRad = dLng;
                                                                                                        
                                                                                                        const y = Math.sin(dLngRad) * Math.cos(lat2Rad);
                                                                                                        const x = Math.cos(lat1Rad) * Math.sin(lat2Rad) - Math.sin(lat1Rad) * Math.cos(lat2Rad) * Math.cos(dLngRad);
                                                                                                        
                                                                                                        let bearing = Math.atan2(y, x);
                                                                                                        bearing = bearing * 180 / Math.PI;
                                                                                                        bearing = (bearing + 360) % 360;
                                                                                                        
                                                                                                        function getCardinalDirection(bearing) {
                                                                                                            const directions = [
                                                                                                                'North', 'North-East', 'East', 'South-East',
                                                                                                                'South', 'South-West', 'West', 'North-West'
                                                                                                            ];
                                                                                                            const index = Math.round(bearing / 45) % 8;
                                                                                                            return directions[index];
                                                                                                        }
                                                                                                        
                                                                                                        const direction = getCardinalDirection(bearing);
                                                                                                        
                                                                                                        console.log('📍 Distance calculated:', distance, 'meters');
                                                                                                        
                                                                                                        // Show status
                                                                                                        if (statusDiv) {
                                                                                                            statusDiv.style.display = 'block';
                                                                                                        }
                                                                                                        if (locationDetails) {
                                                                                                            let accuracyText = '';
                                                                                                            if (accuracy > 1000) {
                                                                                                                accuracyText = `±${(accuracy / 1000).toFixed(1)} km (Low accuracy - Enable GPS)`;
                                                                                                            } else if (accuracy > 100) {
                                                                                                                accuracyText = `±${Math.round(accuracy)} meters (Moderate accuracy)`;
                                                                                                            } else {
                                                                                                                accuracyText = `±${Math.round(accuracy)} meters (Good accuracy)`;
                                                                                                            }
                                                                                                            
                                                                                                            locationDetails.innerHTML = `
                                                                                                                <strong>Your Current Location:</strong> ${empLat.toFixed(6)}, ${empLng.toFixed(6)}<br>
                                                                                                                <strong>Office Location:</strong> ${officeLat.toFixed(6)}, ${officeLng.toFixed(6)}<br>
                                                                                                                <strong>Distance:</strong> ${Math.round(distance)} meters<br>
                                                                                                                <strong>Direction:</strong> ${direction}<br>
                                                                                                                <strong>Required Range:</strong> Within ${range} meters<br>
                                                                                                                <strong>Location Accuracy:</strong> ${accuracyText}<br>
                                                                                                                <small class="text-muted"><i class="fas fa-info-circle me-1"></i> Accuracy shows how precise your location is. Lower is better. Enable GPS for better accuracy.</small>
                                                                                                            `;
                                                                                                        }
                                                                                                        
                                                                                                        if (distance <= range) {
                                                                                                            // Within range
                                                                                                            if (statusAlert && statusMessage) {
                                                                                                                statusAlert.className = 'alert alert-success';
                                                                                                                statusMessage.innerHTML = '<strong>✅ You are within the office range!</strong><br>You can now mark your attendance.';
                                                                                                            }
                                                                                                            
                                                                                                            // Show manager employee selection if available
                                                                                                            const managerEmployeeSelection = document.getElementById('managerEmployeeSelection');
                                                                                                            if (managerEmployeeSelection) {
                                                                                                                // Check if manager section exists in DOM (means user has managed employees)
                                                                                                                // The section is only rendered if $managedEmployees->count() > 0
                                                                                                                // So if element exists, show it regardless of checkbox count
                                                                                                                const hasManagerSection = managerEmployeeSelection !== null;
                                                                                                                
                                                                                                                if (hasManagerSection) {
                                                                                                                    managerEmployeeSelection.style.display = 'block';
                                                                                                                    console.log('✅ Manager - showing manager section');
                                                                                                                    
                                                                                                                    // Check for checkboxes (might be 0 if only 1 employee)
                                                                                                                    const managedEmployeeCheckboxes = document.querySelectorAll('.managed-employee-checkbox');
                                                                                                                    console.log('📊 Managed employee checkboxes found:', managedEmployeeCheckboxes.length);
                                                                                                                    
                                                                                                                    if (typeof window.loadManagedEmployeeAttendanceStatus === 'function') {
                                                                                                                        setTimeout(() => {
                                                                                                                            window.loadManagedEmployeeAttendanceStatus();
                                                                                                                        }, 500);
                                                                                                                    }
                                                                                                                } else {
                                                                                                                    managerEmployeeSelection.style.display = 'none';
                                                                                                                    console.log('✅ Regular employee - hiding manager section');
                                                                                                                }
                                                                                                            }
                                                                                                            
                                                                                                            // Attendance buttons removed - using manager section buttons instead
                                                                                                        } else {
                                                                                                            // Outside range
                                                                                                            if (statusAlert && statusMessage) {
                                                                                                                statusAlert.className = 'alert alert-warning';
                                                                                                                statusMessage.innerHTML = `<strong>⚠️ You are outside the office range!</strong><br>You are ${Math.round(distance)} meters away to the <strong>${direction}</strong>. Please come within ${range} meters to mark attendance.`;
                                                                                                            }
                                                                                                            
                                                                                                            const managerEmployeeSelection = document.getElementById('managerEmployeeSelection');
                                                                                                            if (managerEmployeeSelection) {
                                                                                                                managerEmployeeSelection.style.display = 'none';
                                                                                                            }
                                                                                                            
                                                                                                            // Attendance buttons removed
                                                                                                        }
                                                                                                        
                                                                                                        btn.disabled = false;
                                                                                                        btn.innerHTML = originalHTML;
                                                                                                    },
                                                                                                    function(error) {
                                                                                                        let errorMsg = '';
                                                                                                        if (error.code === 1) {
                                                                                                            errorMsg = 'Location access denied. Please allow location access in browser settings.';
                                                                                                        } else if (error.code === 2) {
                                                                                                            errorMsg = 'Location unavailable. Please ensure location services are enabled.';
                                                                                                        } else if (error.code === 3) {
                                                                                                            errorMsg = 'Request timeout. Please check your internet connection and try again.';
                                                                                                        } else {
                                                                                                            errorMsg = 'Unable to retrieve location. Please try again.';
                                                                                                        }
                                                                                                        
                                                                                                        if (statusDiv && statusAlert && statusMessage) {
                                                                                                            statusDiv.style.display = 'block';
                                                                                                            statusAlert.className = 'alert alert-danger';
                                                                                                            statusMessage.innerHTML = '<strong>❌ Error:</strong> ' + errorMsg;
                                                                                                        }
                                                                                                        if (locationDetails) {
                                                                                                            locationDetails.innerHTML = '';
                                                                                                        }
                                                                                                        // Attendance buttons removed
                                                                                                        
                                                                                                        btn.disabled = false;
                                                                                                        btn.innerHTML = originalHTML;
                                                                                                    },
                                                                                                    geoOptions
                                                                                                );
                                                                                            });
                                                                                        } else {
                                                                                            console.warn('⚠️ employeeGetCurrentLocationBtn not found');
                                                                                        }
                                                                                    }, 100);
                                                                                } else if (deviceId) {
                                                                                    alert('Geofence settings are not configured for this sub-location. Please contact HR.');
                                                                                    if (locationCheckDetails) {
                                                                                        locationCheckDetails.style.display = 'none';
                                                                                    }
                                                                                } else {
                                                                                    if (locationCheckDetails) {
                                                                                        locationCheckDetails.style.display = 'none';
                                                                                    }
                                                                                }
                                                                            });
                                                                        }
                                                                    }, 100);
                                                                })
                                                                .catch(error => {
                                                                    console.error('❌ Error fetching devices:', error);
                                                                    alert('Error loading devices: ' + error.message);
                                                                });
                                                            } else {
                                                                console.warn('⚠️ Missing elements for device:', {
                                                                    subLocationId: !!subLocationId,
                                                                    deviceSelect: !!deviceSelect,
                                                                    deviceSection: !!deviceSection
                                                                });
                                                            }
                                                        });
                                                    }
                                                }, 100);
                                            })
                                            .catch(error => {
                                                console.error('❌ Error fetching sub-locations:', error);
                                                alert('Error loading sub-locations: ' + error.message);
                                            });
                                        } else {
                                            console.warn('⚠️ Missing elements:', {
                                                locationId: !!locationId,
                                                subLocationSelect: !!subLocationSelect,
                                                employeeSubLocationSection: !!employeeSubLocationSection
                                            });
                                        }
                                    });
                                    
                                    console.log('✅ Location selection listener attached (inline)');
                                } else {
                                    console.warn('⚠️ employeeLocationSelect not found in inline script');
                                }
                            })();
                            </script>

                            <!-- Step 3: Device Selection -->
                            <div class="mb-3" id="employeeDeviceSection" style="display: none;">
                                <label for="employeeDeviceSelect" class="form-label">Select Device <span class="text-danger">*</span></label>
                                <select class="form-select" id="employeeDeviceSelect" name="employee_device_id">
                                    <option value="">-- Select Device --</option>
                                </select>
                                <small class="text-muted">
                                    <i class="fas fa-info-circle me-1"></i>
                                    Select the device you are using for attendance
                                </small>
                            </div>

                            <!-- Location Check Details (Shown after device selection) -->
                            <div id="employeeLocationCheckDetails" style="display: none;">
                                <div class="row mb-3">
                                    <div class="col-md-4">
                                        <label for="employeeOfficeLatitude" class="form-label">Office Latitude</label>
                                        <input type="number" step="any" class="form-control" id="employeeOfficeLatitude" 
                                               placeholder="e.g., 28.6139" readonly>
                                        <small class="text-muted">
                                            <i class="fas fa-info-circle me-1"></i>
                                            Auto-filled from selected sub-location
                                        </small>
                                    </div>
                                    <div class="col-md-4">
                                        <label for="employeeOfficeLongitude" class="form-label">Office Longitude</label>
                                        <input type="number" step="any" class="form-control" id="employeeOfficeLongitude" 
                                               placeholder="e.g., 77.2090" readonly>
                                        <small class="text-muted">
                                            <i class="fas fa-info-circle me-1"></i>
                                            Auto-filled from selected sub-location
                                        </small>
                                    </div>
                                    <div class="col-md-4">
                                        <label for="employeeGeofenceRange" class="form-label">Geofence Range</label>
                                        <select class="form-select" id="employeeGeofenceRange" disabled>
                                            <option value="200">200 meters</option>
                                            <option value="300" selected>300 meters</option>
                                            <option value="400">400 meters</option>
                                        </select>
                                        <small class="text-muted">
                                            <i class="fas fa-info-circle me-1"></i>
                                            Auto-filled from selected sub-location
                                        </small>
                                    </div>
                                </div>
                                <div class="row mt-3">
                                    <div class="col-md-12">
                                        <button type="button" class="btn btn-info" id="employeeGetCurrentLocationBtn">
                                            <i class="fas fa-crosshairs me-2"></i> Get Current Location
                                        </button>
                                    </div>
                                </div>
                                <div id="employeeLocationStatus" style="display: none;" class="mt-3">
                                    <div class="alert" id="employeeLocationStatusAlert">
                                        <div id="employeeLocationStatusMessage"></div>
                                        <div id="employeeLocationDetails" class="mt-2 small"></div>
                                    </div>
                                </div>
                                
                                <?php if($managedEmployees && $managedEmployees->count() > 0): ?>
                                    <!-- Manager Employee Selection (Only shown when location check passes) -->
                                    <div id="managerEmployeeSelection" style="display: none;" class="mt-4">
                                        <div class="card shadow">
                                            <div class="card-header bg-primary text-white">
                                                <h6 class="mb-0">
                                                    <i class="fas fa-users me-2"></i>Mark Attendance for Employees
                                                </h6>
                                            </div>
                                            <div class="card-body">
                                                <!-- Bulk Actions (Only show if more than 1 employee) -->
                                                <?php if($managedEmployees->count() > 1): ?>
                                                <div class="mb-3">
                                                    <div class="d-flex justify-content-between align-items-center">
                                                        <div>
                                                            <input type="checkbox" id="selectAllManagedEmployees" class="form-check-input me-2">
                                                            <label for="selectAllManagedEmployees" class="form-check-label">
                                                                <strong>Select All</strong>
                                                            </label>
                                                            <span class="text-muted ms-3" id="selectedManagedCount">0 selected</span>
                                                        </div>
                                                        <div class="d-flex gap-2">
                                                            <button type="button" class="btn btn-success btn-sm" id="managerBulkStartBtn" disabled>
                                                                <i class="fas fa-play me-1"></i> Start Selected
                                                            </button>
                                                            <button type="button" class="btn btn-danger btn-sm" id="managerBulkStopBtn" disabled>
                                                                <i class="fas fa-stop me-1"></i> Stop Selected
                                                            </button>
                                                        </div>
                                                    </div>
                                                </div>
                                                <?php endif; ?>
                                                
                                                <!-- Employees Table -->
                                                <div class="table-responsive" style="max-height: 500px; overflow-y: auto;">
                                                    <table class="table table-hover table-bordered">
                                                        <thead class="table-light sticky-top">
                                                            <tr>
                                                                <?php if($managedEmployees->count() > 1): ?>
                                                                <th width="50">Select</th>
                                                                <?php endif; ?>
                                                                <th>Employee ID</th>
                                                                <th>Name</th>
                                                                <th>Status</th>
                                                                <th>Start Time</th>
                                                                <th>End Time</th>
                                                                <th>Duration</th>
                                                                <th>Actions</th>
                                                            </tr>
                                                        </thead>
                                                        <tbody id="managedEmployeesTableBody">
                                                            <?php $__currentLoopData = $managedEmployees; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $managedEmployee): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                                <tr id="managed-employee-row-<?php echo e($managedEmployee->id); ?>" class="<?php echo e($managedEmployee->id == $employee->id ? 'table-info' : ''); ?>">
                                                                    <?php if($managedEmployees->count() > 1): ?>
                                                                    <td>
                                                                        <input type="checkbox" class="form-check-input managed-employee-checkbox" 
                                                                               value="<?php echo e($managedEmployee->id); ?>" 
                                                                               id="managed_emp_<?php echo e($managedEmployee->id); ?>"
                                                                               data-employee-id="<?php echo e($managedEmployee->id); ?>">
                                                                    </td>
                                                                    <?php endif; ?>
                                                                    <td>
                                                                        <span class="badge bg-primary"><?php echo e($managedEmployee->employee_id); ?></span>
                                                                        <?php if($managedEmployee->id == $employee->id): ?>
                                                                            <span class="badge bg-success ms-1">
                                                                                <i class="fas fa-user me-1"></i>You
                                                                            </span>
                                                                        <?php endif; ?>
                                                                    </td>
                                                                    <td><strong><?php echo e($managedEmployee->name); ?></strong></td>
                                                                    <td>
                                                                        <span class="badge bg-secondary managed-status-badge" id="managed_status_<?php echo e($managedEmployee->id); ?>" data-employee-id="<?php echo e($managedEmployee->id); ?>">
                                                                            Not Started
                                                                        </span>
                                                                    </td>
                                                                    <td id="managed_start_time_<?php echo e($managedEmployee->id); ?>">—</td>
                                                                    <td id="managed_end_time_<?php echo e($managedEmployee->id); ?>">—</td>
                                                                    <td id="managed_duration_<?php echo e($managedEmployee->id); ?>">—</td>
                                                                    <td>
                                                                        <button class="btn btn-sm btn-success managed-start-btn" data-employee-id="<?php echo e($managedEmployee->id); ?>" id="managed_start_btn_<?php echo e($managedEmployee->id); ?>">
                                                                            <i class="fas fa-play me-1"></i> Start
                                                                        </button>
                                                                        <button class="btn btn-sm btn-danger managed-stop-btn" data-employee-id="<?php echo e($managedEmployee->id); ?>" id="managed_stop_btn_<?php echo e($managedEmployee->id); ?>" style="display: none;">
                                                                            <i class="fas fa-stop me-1"></i> Stop
                                                                        </button>
                                                                    </td>
                                                                </tr>
                                                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                                        </tbody>
                                                    </table>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                        
                        <!-- Script for Manager Employee Table -->
                        <?php if($managedEmployees && $managedEmployees->count() > 0): ?>
                        <script>
                            (function() {
                                let selectedManagedEmployees = new Set();
                                
                                // Load attendance status for all managed employees
                                window.loadManagedEmployeeAttendanceStatus = function() {
                                    // Check if manager section exists (means user has managed employees)
                                    const managerEmployeeSelection = document.getElementById('managerEmployeeSelection');
                                    if (!managerEmployeeSelection) {
                                        console.log('⚠️ loadManagedEmployeeAttendanceStatus: Manager section not found, user is not a manager');
                                        return;
                                    }
                                    
                                    // Get employee IDs from table rows (more reliable than checkboxes)
                                    // Checkboxes might not exist if only 1 employee
                                    const employeeRows = document.querySelectorAll('#managedEmployeesTableBody tr');
                                    const employeeIds = Array.from(employeeRows).map(row => {
                                        const employeeId = row.getAttribute('id')?.replace('managed-employee-row-', '');
                                        return employeeId ? parseInt(employeeId) : null;
                                    }).filter(id => !isNaN(id) && id > 0);
                                    
                                    if (employeeIds.length === 0) {
                                        console.log('⚠️ loadManagedEmployeeAttendanceStatus: No valid employee IDs found');
                                        return;
                                    }
                                    
                                    console.log('✅ loadManagedEmployeeAttendanceStatus: Loading status for employees:', employeeIds);
                                    
                                    const queryParams = new URLSearchParams({
                                        employee_ids: employeeIds.join(',')
                                    });
                                    
                                    fetch('<?php echo e(route("hr.attendance.today-status")); ?>?' + queryParams.toString(), {
                                        method: 'GET',
                                        headers: {
                                            'Content-Type': 'application/json',
                                            'X-CSRF-TOKEN': '<?php echo e(csrf_token()); ?>',
                                            'Accept': 'application/json'
                                        }
                                    })
                                    .then(response => {
                                        console.log('📊 Attendance status response status:', response.status);
                                        if (!response.ok) {
                                            throw new Error(`HTTP error! status: ${response.status}`);
                                        }
                                        return response.json();
                                    })
                                    .then(data => {
                                        console.log('📊 Attendance status data received:', data);
                                        console.log('📊 Data keys:', Object.keys(data));
                                        
                                        employeeIds.forEach(function(employeeId) {
                                            const attendance = data[employeeId] || {};
                                            console.log(`📊 Employee ${employeeId} attendance:`, attendance);
                                            
                                            const hasStartTime = attendance.start_time && !attendance.end_time;
                                            const hasEndTime = attendance.end_time;
                                            
                                            console.log(`📊 Employee ${employeeId} status:`, {
                                                hasStartTime: hasStartTime,
                                                hasEndTime: hasEndTime,
                                                start_time: attendance.start_time,
                                                end_time: attendance.end_time
                                            });
                                            
                                            // Update status badge
                                            const statusBadge = document.getElementById('managed_status_' + employeeId);
                                            if (statusBadge) {
                                                if (hasEndTime) {
                                                    statusBadge.className = 'badge bg-info managed-status-badge';
                                                    statusBadge.textContent = 'Completed';
                                                    console.log(`✅ Employee ${employeeId}: Status set to Completed`);
                                                } else if (hasStartTime) {
                                                    statusBadge.className = 'badge bg-success managed-status-badge';
                                                    statusBadge.textContent = 'Running';
                                                    console.log(`✅ Employee ${employeeId}: Status set to Running`);
                                                } else {
                                                    statusBadge.className = 'badge bg-secondary managed-status-badge';
                                                    statusBadge.textContent = 'Not Started';
                                                    console.log(`✅ Employee ${employeeId}: Status set to Not Started`);
                                                }
                                            } else {
                                                console.warn(`⚠️ Status badge not found for employee ${employeeId}`);
                                            }
                                            
                                            // Update times
                                            const startTimeEl = document.getElementById('managed_start_time_' + employeeId);
                                            const endTimeEl = document.getElementById('managed_end_time_' + employeeId);
                                            const durationEl = document.getElementById('managed_duration_' + employeeId);
                                            
                                            if (startTimeEl) {
                                                startTimeEl.textContent = attendance.start_time ? formatTime12Hour(attendance.start_time) : '—';
                                            }
                                            if (endTimeEl) {
                                                endTimeEl.textContent = attendance.end_time ? formatTime12Hour(attendance.end_time) : '—';
                                            }
                                            if (durationEl) {
                                                if (attendance.start_time && attendance.end_time) {
                                                    durationEl.textContent = calculateDuration(attendance.start_time, attendance.end_time);
                                                } else {
                                                    durationEl.textContent = '—';
                                                }
                                            }
                                            
                                            // Update buttons
                                            const startBtn = document.getElementById('managed_start_btn_' + employeeId);
                                            const stopBtn = document.getElementById('managed_stop_btn_' + employeeId);
                                            
                                            console.log(`📊 Employee ${employeeId} buttons:`, {
                                                startBtn: !!startBtn,
                                                stopBtn: !!stopBtn,
                                                hasStartTime: hasStartTime,
                                                hasEndTime: hasEndTime
                                            });
                                            
                                            if (hasEndTime) {
                                                // Attendance completed - disable start button
                                                console.log(`✅ Employee ${employeeId}: Attendance completed, disabling start button`);
                                                if (startBtn) {
                                                    startBtn.style.display = 'inline-block';
                                                    startBtn.disabled = true;
                                                    startBtn.classList.remove('btn-success');
                                                    startBtn.classList.add('btn-secondary');
                                                }
                                                if (stopBtn) stopBtn.style.display = 'none';
                                            } else if (hasStartTime) {
                                                // Attendance running - show stop button
                                                console.log(`✅ Employee ${employeeId}: Attendance running, showing stop button`);
                                                if (startBtn) {
                                                    startBtn.style.display = 'none';
                                                    startBtn.disabled = false;
                                                }
                                                if (stopBtn) {
                                                    stopBtn.style.display = 'inline-block';
                                                    stopBtn.disabled = false;
                                                    console.log(`✅ Employee ${employeeId}: Stop button shown`);
                                                }
                                            } else {
                                                // Not started - show start button
                                                console.log(`✅ Employee ${employeeId}: Not started, showing start button`);
                                                if (startBtn) {
                                                    startBtn.style.display = 'inline-block';
                                                    startBtn.disabled = false;
                                                    startBtn.classList.remove('btn-secondary');
                                                    startBtn.classList.add('btn-success');
                                                }
                                                if (stopBtn) stopBtn.style.display = 'none';
                                            }
                                            
                                            // Update checkbox disabled state
                                            const checkbox = document.getElementById('managed_emp_' + employeeId);
                                            if (checkbox) {
                                                checkbox.disabled = hasEndTime;
                                            }
                                            
                                            // Update individual button states based on selection
                                            updateIndividualButtonStates();
                                        });
                                        
                                        updateManagedBulkButtons();
                                    })
                                    .catch(error => {
                                        console.error('Error loading attendance status:', error);
                                    });
                                };
                                
                                // Format time to 12-hour format
                                function formatTime12Hour(timeStr) {
                                    if (!timeStr) return '—';
                                    const [hours, minutes, seconds] = timeStr.split(':');
                                    const hour = parseInt(hours);
                                    const ampm = hour >= 12 ? 'PM' : 'AM';
                                    const hour12 = hour % 12 || 12;
                                    return `${hour12}:${minutes}:${seconds} ${ampm}`;
                                }
                                
                                // Calculate duration
                                function calculateDuration(startTime, endTime) {
                                    const start = new Date(`2000-01-01T${startTime}`);
                                    const end = new Date(`2000-01-01T${endTime}`);
                                    const diff = Math.floor((end - start) / 1000);
                                    const hours = Math.floor(diff / 3600);
                                    const minutes = Math.floor((diff % 3600) / 60);
                                    const seconds = diff % 60;
                                    return `${String(hours).padStart(2, '0')}:${String(minutes).padStart(2, '0')}:${String(seconds).padStart(2, '0')}`;
                                }
                                
                                // Update selected count
                                function updateManagedSelectedCount() {
                                    const count = selectedManagedEmployees.size;
                                    const countElement = document.getElementById('selectedManagedCount');
                                    if (countElement) {
                                        countElement.textContent = `${count} selected`;
                                    }
                                    updateManagedBulkButtons();
                                }
                                
                                // Update bulk buttons state
                                function updateManagedBulkButtons() {
                                    const count = selectedManagedEmployees.size;
                                    const bulkStartBtn = document.getElementById('managerBulkStartBtn');
                                    const bulkStopBtn = document.getElementById('managerBulkStopBtn');
                                    
                                    // Check if any selected employee has "Running" status
                                    let hasRunningStatus = false;
                                    let hasCompletedStatus = false;
                                    
                                    selectedManagedEmployees.forEach(function(employeeId) {
                                        const statusBadge = document.getElementById('managed_status_' + employeeId);
                                        if (statusBadge) {
                                            const status = statusBadge.textContent.trim();
                                            if (status === 'Running') {
                                                hasRunningStatus = true;
                                            }
                                            if (status === 'Completed') {
                                                hasCompletedStatus = true;
                                            }
                                        }
                                    });
                                    
                                    if (bulkStartBtn) {
                                        // Disable start button if:
                                        // 1. No employees selected
                                        // 2. Any selected employee has "Running" status
                                        bulkStartBtn.disabled = count === 0 || hasRunningStatus;
                                    }
                                    
                                    if (bulkStopBtn) {
                                        // Disable stop button if:
                                        // 1. No employees selected
                                        // 2. All selected employees have "Completed" status (and none are running)
                                        const allCompleted = count > 0 && hasCompletedStatus && !hasRunningStatus && 
                                                           Array.from(selectedManagedEmployees).every(function(empId) {
                                                               const badge = document.getElementById('managed_status_' + empId);
                                                               return badge && badge.textContent.trim() === 'Completed';
                                                           });
                                        bulkStopBtn.disabled = count === 0 || allCompleted;
                                    }
                                    
                                    // Update individual button states based on selection
                                    updateIndividualButtonStates();
                                }
                                
                                // Update individual button states based on selection count
                                function updateIndividualButtonStates() {
                                    const count = selectedManagedEmployees.size;
                                    const allStartButtons = document.querySelectorAll('.managed-start-btn');
                                    
                                    allStartButtons.forEach(function(btn) {
                                        const employeeId = parseInt(btn.getAttribute('data-employee-id'));
                                        const isSelected = selectedManagedEmployees.has(employeeId);
                                        
                                        // If multiple employees are selected, disable individual start buttons
                                        if (count > 0) {
                                            btn.disabled = true;
                                            btn.classList.remove('btn-success');
                                            btn.classList.add('btn-secondary');
                                        } else {
                                            // No selection - enable buttons based on attendance status
                                            const statusBadge = document.getElementById('managed_status_' + employeeId);
                                            if (statusBadge) {
                                                const status = statusBadge.textContent.trim();
                                                if (status === 'Completed') {
                                                    // Keep disabled for completed attendance
                                                    btn.disabled = true;
                                                    btn.classList.remove('btn-success');
                                                    btn.classList.add('btn-secondary');
                                                } else if (status === 'Running') {
                                                    // Hide start button when running (stop button is shown)
                                                    btn.style.display = 'none';
                                                } else {
                                                    // Enable start button for not started
                                                    btn.disabled = false;
                                                    btn.classList.remove('btn-secondary');
                                                    btn.classList.add('btn-success');
                                                    btn.style.display = 'inline-block';
                                                }
                                            }
                                        }
                                    });
                                }
                                
                                // Select All checkbox (only if exists - i.e., more than 1 employee)
                                const selectAllManaged = document.getElementById('selectAllManagedEmployees');
                                if (selectAllManaged) {
                                    selectAllManaged.addEventListener('change', function() {
                                        const checkboxes = document.querySelectorAll('.managed-employee-checkbox:not(:disabled)');
                                        checkboxes.forEach(cb => {
                                            cb.checked = this.checked;
                                            const employeeId = parseInt(cb.value);
                                            if (this.checked) {
                                                selectedManagedEmployees.add(employeeId);
                                            } else {
                                                selectedManagedEmployees.delete(employeeId);
                                            }
                                        });
                                        updateManagedSelectedCount();
                                    });
                                }
                                
                                // Check if only one employee - if so, hide bulk action buttons
                                const managedEmployeeCheckboxes = document.querySelectorAll('.managed-employee-checkbox');
                                if (managedEmployeeCheckboxes.length <= 1) {
                                    const bulkStartBtn = document.getElementById('managerBulkStartBtn');
                                    const bulkStopBtn = document.getElementById('managerBulkStopBtn');
                                    const selectAllDiv = document.querySelector('.mb-3');
                                    if (bulkStartBtn) bulkStartBtn.style.display = 'none';
                                    if (bulkStopBtn) bulkStopBtn.style.display = 'none';
                                    if (selectAllDiv) selectAllDiv.style.display = 'none';
                                }
                                
                                // Individual checkboxes
                                document.addEventListener('change', function(e) {
                                    if (e.target.classList.contains('managed-employee-checkbox')) {
                                        const employeeId = parseInt(e.target.value);
                                        if (e.target.checked) {
                                            selectedManagedEmployees.add(employeeId);
                                        } else {
                                            selectedManagedEmployees.delete(employeeId);
                                        }
                                        updateManagedSelectedCount();
                                    }
                                });
                                
                                // Individual Start buttons
                                document.addEventListener('click', function(e) {
                                    if (e.target.closest('.managed-start-btn')) {
                                        const btn = e.target.closest('.managed-start-btn');
                                        const employeeId = parseInt(btn.getAttribute('data-employee-id'));
                                        startManagedEmployeeAttendance(employeeId, btn);
                                    }
                                });
                                
                                // Individual Stop buttons
                                document.addEventListener('click', function(e) {
                                    if (e.target.closest('.managed-stop-btn')) {
                                        const btn = e.target.closest('.managed-stop-btn');
                                        const employeeId = parseInt(btn.getAttribute('data-employee-id'));
                                        stopManagedEmployeeAttendance(employeeId, btn);
                                    }
                                });
                                
                                // Start individual employee attendance
                                function startManagedEmployeeAttendance(employeeId, btn) {
                                    // Get current logged-in employee ID from server-side variable
                                    const currentEmployeeId = <?php echo e($employee->id ?? 'null'); ?>;
                                    
                                    console.log('startManagedEmployeeAttendance called:', {
                                        employeeId: employeeId,
                                        currentEmployeeId: currentEmployeeId,
                                        isOwnAttendance: employeeId === currentEmployeeId
                                    });
                                    
                                    // If employee is marking their own attendance, use individual method instead of bulk
                                    if (employeeId === currentEmployeeId) {
                                        console.log('✅ Employee marking own attendance - using individual method');
                                        
                                        const officeLatInput = document.getElementById('employeeOfficeLatitude');
                                        const officeLngInput = document.getElementById('employeeOfficeLongitude');
                                        const subLocationSelect = document.getElementById('employeeSubLocationSelect');
                                        
                                        const latitude = officeLatInput ? parseFloat(officeLatInput.value) : null;
                                        const longitude = officeLngInput ? parseFloat(officeLngInput.value) : null;
                                        const subLocationId = subLocationSelect ? subLocationSelect.value : null;
                                        
                                        // Use individual attendance method
                                        if (typeof startAttendanceRequest === 'function') {
                                            startAttendanceRequest(latitude, longitude, btn, null);
                                        } else {
                                            // Fallback: direct fetch
                                            fetch('<?php echo e(route("hr.attendance.start")); ?>', {
                                                method: 'POST',
                                                headers: {
                                                    'Content-Type': 'application/json',
                                                    'X-CSRF-TOKEN': '<?php echo e(csrf_token()); ?>',
                                                    'Accept': 'application/json'
                                                },
                                                body: JSON.stringify({
                                                    latitude: latitude,
                                                    longitude: longitude,
                                                    sub_location_id: subLocationId
                                                })
                                            })
                                            .then(response => response.json())
                                            .then(data => {
                                                if (data.success) {
                                                    alert('Attendance started successfully!');
                                                    // Refresh page after alert
                                                    setTimeout(() => {
                                                        window.location.reload();
                                                    }, 100);
                                                } else {
                                                    if (typeof safeShowAlert === 'function') {
                                                        safeShowAlert(data.error || data.message || 'Failed to start attendance', 'danger');
                                                    } else {
                                                        alert(data.error || data.message || 'Failed to start attendance');
                                                    }
                                                    btn.disabled = false;
                                                    btn.innerHTML = '<i class="fas fa-play me-1"></i> Start';
                                                }
                                            })
                                            .catch(error => {
                                                console.error('Error:', error);
                                                if (typeof safeShowAlert === 'function') {
                                                    safeShowAlert('An error occurred. Please try again.', 'danger');
                                                } else {
                                                    alert('An error occurred. Please try again.');
                                                }
                                                btn.disabled = false;
                                                btn.innerHTML = '<i class="fas fa-play me-1"></i> Start';
                                            });
                                        }
                                        return;
                                    }
                                    
                                    // Check if user is actually a manager by checking if managed employees exist in DOM
                                    const managedEmployeeCheckboxes = document.querySelectorAll('.managed-employee-checkbox');
                                    const hasManagedEmployees = managedEmployeeCheckboxes.length > 0;
                                    
                                    if (!hasManagedEmployees) {
                                        console.error('❌ startManagedEmployeeAttendance: User is not a manager, cannot start attendance for managed employees');
                                        if (typeof safeShowAlert === 'function') {
                                            safeShowAlert('You do not have permission to mark attendance for other employees.', 'danger');
                                        } else {
                                            alert('You do not have permission to mark attendance for other employees.');
                                        }
                                        return;
                                    }
                                    
                                    btn.disabled = true;
                                    btn.innerHTML = '<i class="fas fa-spinner fa-spin me-1"></i> Starting...';
                                    
                                    const officeLatInput = document.getElementById('employeeOfficeLatitude');
                                    const officeLngInput = document.getElementById('employeeOfficeLongitude');
                                    const subLocationSelect = document.getElementById('employeeSubLocationSelect');
                                    
                                    const latitude = officeLatInput ? parseFloat(officeLatInput.value) : null;
                                    const longitude = officeLngInput ? parseFloat(officeLngInput.value) : null;
                                    const subLocationId = subLocationSelect ? subLocationSelect.value : null;
                                    
                                    console.log('✅ startManagedEmployeeAttendance: Starting attendance for managed employee:', employeeId);
                                    
                                    fetch('<?php echo e(route("hr.attendance.bulk-start")); ?>', {
                                        method: 'POST',
                                        headers: {
                                            'Content-Type': 'application/json',
                                            'X-CSRF-TOKEN': '<?php echo e(csrf_token()); ?>',
                                            'Accept': 'application/json'
                                        },
                                        body: JSON.stringify({
                                            employee_ids: [employeeId],
                                            latitude: latitude,
                                            longitude: longitude,
                                            sub_location_id: subLocationId
                                        })
                                    })
                                    .then(response => response.json())
                                    .then(data => {
                                        if (data.success) {
                                            alert('Attendance started successfully!');
                                            // Refresh page after alert
                                            setTimeout(() => {
                                                window.location.reload();
                                            }, 100);
                                        } else {
                                            if (typeof safeShowAlert === 'function') {
                                                safeShowAlert(data.error || data.message || 'Failed to start attendance', 'danger');
                                            } else {
                                                alert(data.error || data.message || 'Failed to start attendance');
                                            }
                                            btn.disabled = false;
                                            btn.innerHTML = '<i class="fas fa-play me-1"></i> Start';
                                        }
                                    })
                                    .catch(error => {
                                        console.error('Error:', error);
                                        if (typeof safeShowAlert === 'function') {
                                            safeShowAlert('An error occurred. Please try again.', 'danger');
                                        } else {
                                            alert('An error occurred. Please try again.');
                                        }
                                        btn.disabled = false;
                                        btn.innerHTML = '<i class="fas fa-play me-1"></i> Start';
                                    });
                                }
                                
                                // Stop individual employee attendance
                                function stopManagedEmployeeAttendance(employeeId, btn) {
                                    // Get current logged-in employee ID from server-side variable
                                    const currentEmployeeId = <?php echo e($employee->id ?? 'null'); ?>;
                                    
                                    console.log('stopManagedEmployeeAttendance called:', {
                                        employeeId: employeeId,
                                        currentEmployeeId: currentEmployeeId,
                                        isOwnAttendance: employeeId === currentEmployeeId
                                    });
                                    
                                    // If employee is stopping their own attendance, use individual method instead of bulk
                                    if (employeeId === currentEmployeeId) {
                                        console.log('✅ Employee stopping own attendance - using individual method');
                                        
                                        const officeLatInput = document.getElementById('employeeOfficeLatitude');
                                        const officeLngInput = document.getElementById('employeeOfficeLongitude');
                                        const subLocationSelect = document.getElementById('employeeSubLocationSelect');
                                        
                                        const latitude = officeLatInput ? parseFloat(officeLatInput.value) : null;
                                        const longitude = officeLngInput ? parseFloat(officeLngInput.value) : null;
                                        const subLocationId = subLocationSelect ? subLocationSelect.value : null;
                                        
                                        // Use individual attendance method
                                        if (typeof stopAttendanceRequest === 'function') {
                                            stopAttendanceRequest(latitude, longitude, btn, null);
                                        } else {
                                            // Fallback: direct fetch
                                            fetch('<?php echo e(route("hr.attendance.stop")); ?>', {
                                                method: 'POST',
                                                headers: {
                                                    'Content-Type': 'application/json',
                                                    'X-CSRF-TOKEN': '<?php echo e(csrf_token()); ?>',
                                                    'Accept': 'application/json'
                                                },
                                                body: JSON.stringify({
                                                    latitude: latitude,
                                                    longitude: longitude,
                                                    sub_location_id: subLocationId
                                                })
                                            })
                                            .then(response => response.json())
                                            .then(data => {
                                                if (data.success) {
                                                    if (typeof safeShowAlert === 'function') {
                                                        safeShowAlert('Attendance stopped successfully!', 'success');
                                                    } else {
                                                        alert('Attendance stopped successfully!');
                                                    }
                                                    // Refresh page after alert
                                                    setTimeout(() => {
                                                        window.location.reload();
                                                    }, 100);
                                                } else {
                                                    if (typeof safeShowAlert === 'function') {
                                                        safeShowAlert(data.error || data.message || 'Failed to stop attendance', 'danger');
                                                    } else {
                                                        alert(data.error || data.message || 'Failed to stop attendance');
                                                    }
                                                    btn.disabled = false;
                                                    btn.innerHTML = '<i class="fas fa-stop me-1"></i> Stop';
                                                }
                                            })
                                            .catch(error => {
                                                console.error('Error:', error);
                                                if (typeof safeShowAlert === 'function') {
                                                    safeShowAlert('An error occurred. Please try again.', 'danger');
                                                } else {
                                                    alert('An error occurred. Please try again.');
                                                }
                                                btn.disabled = false;
                                                btn.innerHTML = '<i class="fas fa-stop me-1"></i> Stop';
                                            });
                                        }
                                        return;
                                    }
                                    
                                    // Check if user is actually a manager by checking if managed employees exist in DOM
                                    const managedEmployeeCheckboxes = document.querySelectorAll('.managed-employee-checkbox');
                                    const hasManagedEmployees = managedEmployeeCheckboxes.length > 0;
                                    
                                    if (!hasManagedEmployees) {
                                        console.error('❌ stopManagedEmployeeAttendance: User is not a manager, cannot stop attendance for managed employees');
                                        if (typeof safeShowAlert === 'function') {
                                            safeShowAlert('You do not have permission to mark attendance for other employees.', 'danger');
                                        } else {
                                            alert('You do not have permission to mark attendance for other employees.');
                                        }
                                        return;
                                    }
                                    
                                    btn.disabled = true;
                                    btn.innerHTML = '<i class="fas fa-spinner fa-spin me-1"></i> Stopping...';
                                    
                                    const officeLatInput = document.getElementById('employeeOfficeLatitude');
                                    const officeLngInput = document.getElementById('employeeOfficeLongitude');
                                    const subLocationSelect = document.getElementById('employeeSubLocationSelect');
                                    
                                    const latitude = officeLatInput ? parseFloat(officeLatInput.value) : null;
                                    const longitude = officeLngInput ? parseFloat(officeLngInput.value) : null;
                                    const subLocationId = subLocationSelect ? subLocationSelect.value : null;
                                    
                                    console.log('✅ stopManagedEmployeeAttendance: Stopping attendance for managed employee:', employeeId);
                                    
                                    fetch('<?php echo e(route("hr.attendance.bulk-stop")); ?>', {
                                        method: 'POST',
                                        headers: {
                                            'Content-Type': 'application/json',
                                            'X-CSRF-TOKEN': '<?php echo e(csrf_token()); ?>',
                                            'Accept': 'application/json'
                                        },
                                        body: JSON.stringify({
                                            employee_ids: [employeeId],
                                            latitude: latitude,
                                            longitude: longitude,
                                            sub_location_id: subLocationId
                                        })
                                    })
                                    .then(response => response.json())
                                    .then(data => {
                                        console.log('Manager Stop Response:', JSON.stringify(data, null, 2));
                                        
                                        if (data.success) {
                                            // Simple alert message
                                            let alertMessage = 'Attendance stopped successfully!';
                                            
                                            if (data.ot_calculated) {
                                                alertMessage += '\n\n✅ OT hours calculated and stored in database.';
                                            }
                                            
                                            alert(alertMessage);
                                            
                                            // Refresh page after alert
                                            setTimeout(() => {
                                                window.location.reload();
                                            }, 100);
                                        } else {
                                            if (typeof safeShowAlert === 'function') {
                                                safeShowAlert(data.error || data.message || 'Failed to stop attendance', 'danger');
                                            } else {
                                                alert(data.error || data.message || 'Failed to stop attendance');
                                            }
                                            btn.disabled = false;
                                            btn.innerHTML = '<i class="fas fa-stop me-1"></i> Stop';
                                        }
                                    })
                                    .catch(error => {
                                        console.error('Error:', error);
                                        if (typeof safeShowAlert === 'function') {
                                            safeShowAlert('An error occurred. Please try again.', 'danger');
                                        } else {
                                            alert('An error occurred. Please try again.');
                                        }
                                        btn.disabled = false;
                                        btn.innerHTML = '<i class="fas fa-stop me-1"></i> Stop';
                                    });
                                }
                                
                                // Bulk Start button
                                const managerBulkStartBtn = document.getElementById('managerBulkStartBtn');
                                if (managerBulkStartBtn) {
                                    managerBulkStartBtn.addEventListener('click', function() {
                                        // Check if user is actually a manager by checking if managed employees exist in DOM
                                        const managedEmployeeCheckboxes = document.querySelectorAll('.managed-employee-checkbox');
                                        const hasManagedEmployees = managedEmployeeCheckboxes.length > 0;
                                        
                                        if (!hasManagedEmployees) {
                                            console.error('❌ Bulk Start: User is not a manager');
                                            if (typeof safeShowAlert === 'function') {
                                                safeShowAlert('You do not have permission to mark attendance for multiple employees.', 'danger');
                                            } else {
                                                alert('You do not have permission to mark attendance for multiple employees.');
                                            }
                                            return;
                                        }
                                        
                                        if (selectedManagedEmployees.size === 0) {
                                            if (typeof safeShowAlert === 'function') {
                                                safeShowAlert('Please select at least one employee.', 'warning');
                                            } else {
                                                alert('Please select at least one employee.');
                                            }
                                            return;
                                        }
                                        
                                        const employeeIds = Array.from(selectedManagedEmployees);
                                        const officeLatInput = document.getElementById('employeeOfficeLatitude');
                                        const officeLngInput = document.getElementById('employeeOfficeLongitude');
                                        const subLocationSelect = document.getElementById('employeeSubLocationSelect');
                                        
                                        const latitude = officeLatInput ? parseFloat(officeLatInput.value) : null;
                                        const longitude = officeLngInput ? parseFloat(officeLngInput.value) : null;
                                        const subLocationId = subLocationSelect ? subLocationSelect.value : null;
                                        
                                        this.disabled = true;
                                        this.innerHTML = '<i class="fas fa-spinner fa-spin me-1"></i> Starting...';
                                        
                                        fetch('<?php echo e(route("hr.attendance.bulk-start")); ?>', {
                                            method: 'POST',
                                            headers: {
                                                'Content-Type': 'application/json',
                                                'X-CSRF-TOKEN': '<?php echo e(csrf_token()); ?>',
                                                'Accept': 'application/json'
                                            },
                                            body: JSON.stringify({
                                                employee_ids: employeeIds,
                                                latitude: latitude,
                                                longitude: longitude,
                                                sub_location_id: subLocationId
                                            })
                                        })
                                        .then(response => response.json())
                                        .then(data => {
                                            if (data.success) {
                                                if (typeof safeShowAlert === 'function') {
                                                    safeShowAlert(`Attendance started for ${data.count || employeeIds.length} employee(s)`, 'success');
                                                } else {
                                                    alert(`Attendance started for ${data.count || employeeIds.length} employee(s)`);
                                                }
                                                // Refresh page after alert
                                                setTimeout(() => {
                                                    window.location.reload();
                                                }, 100);
                                            } else {
                                                if (typeof safeShowAlert === 'function') {
                                                    safeShowAlert(data.error || data.message || 'Failed to start attendance', 'danger');
                                                } else {
                                                    alert(data.error || data.message || 'Failed to start attendance');
                                                }
                                                this.disabled = false;
                                                this.innerHTML = '<i class="fas fa-play me-1"></i> Start Selected';
                                            }
                                        })
                                        .catch(error => {
                                            console.error('Error:', error);
                                            if (typeof safeShowAlert === 'function') {
                                                safeShowAlert('An error occurred. Please try again.', 'danger');
                                            } else {
                                                alert('An error occurred. Please try again.');
                                            }
                                            this.disabled = false;
                                            this.innerHTML = '<i class="fas fa-play me-1"></i> Start Selected';
                                        });
                                    });
                                }
                                
                                // Bulk Stop button
                                const managerBulkStopBtn = document.getElementById('managerBulkStopBtn');
                                if (managerBulkStopBtn) {
                                    managerBulkStopBtn.addEventListener('click', function() {
                                        // Check if user is actually a manager by checking if managed employees exist in DOM
                                        const managedEmployeeCheckboxes = document.querySelectorAll('.managed-employee-checkbox');
                                        const hasManagedEmployees = managedEmployeeCheckboxes.length > 0;
                                        
                                        if (!hasManagedEmployees) {
                                            console.error('❌ Bulk Stop: User is not a manager');
                                            if (typeof safeShowAlert === 'function') {
                                                safeShowAlert('You do not have permission to mark attendance for multiple employees.', 'danger');
                                            } else {
                                                alert('You do not have permission to mark attendance for multiple employees.');
                                            }
                                            return;
                                        }
                                        
                                        if (selectedManagedEmployees.size === 0) {
                                            if (typeof safeShowAlert === 'function') {
                                                safeShowAlert('Please select at least one employee.', 'warning');
                                            } else {
                                                alert('Please select at least one employee.');
                                            }
                                            return;
                                        }
                                        
                                        const employeeIds = Array.from(selectedManagedEmployees);
                                        const officeLatInput = document.getElementById('employeeOfficeLatitude');
                                        const officeLngInput = document.getElementById('employeeOfficeLongitude');
                                        const subLocationSelect = document.getElementById('employeeSubLocationSelect');
                                        
                                        const latitude = officeLatInput ? parseFloat(officeLatInput.value) : null;
                                        const longitude = officeLngInput ? parseFloat(officeLngInput.value) : null;
                                        const subLocationId = subLocationSelect ? subLocationSelect.value : null;
                                        
                                        this.disabled = true;
                                        this.innerHTML = '<i class="fas fa-spinner fa-spin me-1"></i> Stopping...';
                                        
                                        fetch('<?php echo e(route("hr.attendance.bulk-stop")); ?>', {
                                            method: 'POST',
                                            headers: {
                                                'Content-Type': 'application/json',
                                                'X-CSRF-TOKEN': '<?php echo e(csrf_token()); ?>',
                                                'Accept': 'application/json'
                                            },
                                            body: JSON.stringify({
                                                employee_ids: employeeIds,
                                                latitude: latitude,
                                                longitude: longitude,
                                                sub_location_id: subLocationId
                                            })
                                        })
                                        .then(response => response.json())
                                        .then(data => {
                                            if (data.success) {
                                                // Simple alert message
                                                let message = `Attendance stopped for ${data.count || employeeIds.length} employee(s).`;
                                                
                                                if (data.ot_calculated) {
                                                    message += '\n\n✅ OT hours calculated and stored in database for all employees.';
                                                }
                                                
                                                alert(message);
                                                
                                                // Refresh page after alert
                                                setTimeout(() => {
                                                    window.location.reload();
                                                }, 100);
                                            } else {
                                                if (typeof safeShowAlert === 'function') {
                                                    safeShowAlert(data.error || data.message || 'Failed to stop attendance', 'danger');
                                                } else {
                                                    alert(data.error || data.message || 'Failed to stop attendance');
                                                }
                                                this.disabled = false;
                                                this.innerHTML = '<i class="fas fa-stop me-1"></i> Stop Selected';
                                            }
                                        })
                                        .catch(error => {
                                            console.error('Error:', error);
                                            if (typeof safeShowAlert === 'function') {
                                                safeShowAlert('An error occurred. Please try again.', 'danger');
                                            } else {
                                                alert('An error occurred. Please try again.');
                                            }
                                            this.disabled = false;
                                            this.innerHTML = '<i class="fas fa-stop me-1"></i> Stop Selected';
                                        });
                                    });
                                }
                                
                                // Initialize
                                updateManagedSelectedCount();
                            })();
                        </script>
                        <?php endif; ?>
                        
                        <!-- Script for Employee Location Check -->
                        <script>
                            console.log('🔵 Employee Location Check Script Started');
                            
                            // Attendance buttons removed - using manager section buttons instead
                            
                            let selectedSubLocationData = null;
                            
                            // Server-side attendance state - check if attendance is already running
                            let isAttendanceRunningFromServer = false;
                            <?php if($todayAttendance && $todayAttendance->start_time && !$todayAttendance->end_time): ?>
                                isAttendanceRunningFromServer = true;
                                console.log('Server-side: Attendance is running');
                            <?php else: ?>
                                isAttendanceRunningFromServer = false;
                                console.log('Server-side: Attendance is not running');
                            <?php endif; ?>

                            // Setup Employee Location Selection - Wait for DOM to be ready
                            function setupEmployeeLocationSelection() {
                                const employeeLocationSelect = document.getElementById('employeeLocationSelect');
                                if (!employeeLocationSelect) {
                                    console.warn('⚠️ employeeLocationSelect not found, retrying...');
                                    setTimeout(setupEmployeeLocationSelection, 100);
                                    return;
                                }
                                
                                // Check if listener already attached
                                if (employeeLocationSelect.hasAttribute('data-listener-attached')) {
                                    console.log('✅ Employee location listener already attached');
                                    return;
                                }
                                
                                console.log('✅ Setting up employee location selection listener');
                                employeeLocationSelect.setAttribute('data-listener-attached', 'true');
                                
                                // Employee Location Selection
                                employeeLocationSelect.addEventListener('change', function() {
                                    console.log('📍 Location changed:', this.value);
                                    const locationId = this.value;
                                    const subLocationSelect = document.getElementById('employeeSubLocationSelect');
                                    const subLocationSection = document.getElementById('employeeSubLocationSection');
                                    const deviceSection = document.getElementById('employeeDeviceSection');
                                    const locationCheckDetails = document.getElementById('employeeLocationCheckDetails');

                                    console.log('📍 Elements found:', {
                                        subLocationSelect: !!subLocationSelect,
                                        subLocationSection: !!subLocationSection,
                                        deviceSection: !!deviceSection,
                                        locationCheckDetails: !!locationCheckDetails
                                    });

                                    if (locationId) {
                                        console.log('📍 Fetching sub-locations for location:', locationId);
                                        // Fetch sub-locations for selected location
                                        fetch(`/sub-location/by-location/${locationId}`, {
                                            headers: {
                                                'Accept': 'application/json',
                                                'X-CSRF-TOKEN': '<?php echo e(csrf_token()); ?>'
                                            }
                                        })
                                        .then(response => {
                                            console.log('📍 Response status:', response.status);
                                            if (!response.ok) {
                                                throw new Error(`HTTP error! status: ${response.status}`);
                                            }
                                            return response.json();
                                        })
                                        .then(data => {
                                            console.log('📍 Sub-locations received:', data);
                                            console.log('📍 Number of sub-locations:', data.length);
                                            
                                            if (!subLocationSelect || !subLocationSection) {
                                                console.error('❌ Sub-location elements not found!');
                                                alert('Error: Sub-location elements not found. Please refresh the page.');
                                                return;
                                            }
                                            
                                            subLocationSelect.innerHTML = '<option value="">-- Select Sub-Location --</option>';
                                            
                                            if (data.length === 0) {
                                                console.warn('⚠️ No sub-locations found for this location');
                                                const option = document.createElement('option');
                                                option.value = '';
                                                option.textContent = 'No sub-locations available';
                                                option.disabled = true;
                                                subLocationSelect.appendChild(option);
                                            } else {
                                                data.forEach(subLocation => {
                                                    const option = document.createElement('option');
                                                    option.value = subLocation.id;
                                                    option.textContent = subLocation.name;
                                                    option.setAttribute('data-latitude', subLocation.latitude || '');
                                                    option.setAttribute('data-longitude', subLocation.longitude || '');
                                                    option.setAttribute('data-range', subLocation.geofence_range || '300');
                                                    subLocationSelect.appendChild(option);
                                                });
                                            }
                                            
                                            console.log('📍 Showing sub-location section');
                                            subLocationSection.style.display = 'block';
                                            console.log('📍 Sub-location section display:', subLocationSection.style.display);
                                        })
                                        .catch(error => {
                                            console.error('❌ Error fetching sub-locations:', error);
                                            alert('Error loading sub-locations: ' + error.message);
                                        });
                                    } else {
                                        console.log('📍 No location selected, hiding sections');
                                        if (subLocationSection) subLocationSection.style.display = 'none';
                                        if (deviceSection) deviceSection.style.display = 'none';
                                        if (locationCheckDetails) locationCheckDetails.style.display = 'none';
                                        if (subLocationSelect) subLocationSelect.innerHTML = '<option value="">-- Select Sub-Location --</option>';
                                    }
                                });
                            }
                            
                            // Setup Employee Sub-Location Selection
                            function setupEmployeeSubLocationSelection() {
                                const employeeSubLocationSelect = document.getElementById('employeeSubLocationSelect');
                                if (!employeeSubLocationSelect) {
                                    console.warn('employeeSubLocationSelect not found, retrying...');
                                    setTimeout(setupEmployeeSubLocationSelection, 100);
                                    return;
                                }
                                
                                console.log('✅ Setting up employee sub-location selection listener');
                                
                                // Employee Sub-Location Selection
                                employeeSubLocationSelect.addEventListener('change', function() {
                                const subLocationId = this.value;
                                const deviceSelect = document.getElementById('employeeDeviceSelect');
                                const deviceSection = document.getElementById('employeeDeviceSection');
                                const locationCheckDetails = document.getElementById('employeeLocationCheckDetails');

                                if (subLocationId) {
                                    // Store sub-location data
                                    const selectedOption = this.options[this.selectedIndex];
                                    selectedSubLocationData = {
                                        id: subLocationId,
                                        latitude: selectedOption.getAttribute('data-latitude'),
                                        longitude: selectedOption.getAttribute('data-longitude'),
                                        range: selectedOption.getAttribute('data-range') || '300'
                                    };

                                    // Fetch devices for selected sub-location
                                    fetch(`/sub-location/${subLocationId}/devices`, {
                                        headers: {
                                            'Accept': 'application/json',
                                            'X-CSRF-TOKEN': '<?php echo e(csrf_token()); ?>'
                                        }
                                    })
                                    .then(response => response.json())
                                    .then(data => {
                                        deviceSelect.innerHTML = '<option value="">-- Select Device --</option>';
                                        if (data.length === 0) {
                                            const option = document.createElement('option');
                                            option.value = '';
                                            option.textContent = 'No devices available';
                                            option.disabled = true;
                                            deviceSelect.appendChild(option);
                                        } else {
                                            data.forEach(device => {
                                                const option = document.createElement('option');
                                                option.value = device.id;
                                                option.textContent = `${device.device_name} (${device.device_id}) - ${device.device_holder_name}`;
                                                deviceSelect.appendChild(option);
                                            });
                                        }
                                        deviceSection.style.display = 'block';
                                    })
                                    .catch(error => {
                                        console.error('Error fetching devices:', error);
                                        alert('Error loading devices. Please try again.');
                                    });
                                } else {
                                    deviceSection.style.display = 'none';
                                    locationCheckDetails.style.display = 'none';
                                    deviceSelect.innerHTML = '<option value="">-- Select Device --</option>';
                                }
                            });
                            }
                            
                            // Setup Employee Device Selection
                            function setupEmployeeDeviceSelection() {
                                const employeeDeviceSelect = document.getElementById('employeeDeviceSelect');
                                if (!employeeDeviceSelect) {
                                    console.warn('employeeDeviceSelect not found, retrying...');
                                    setTimeout(setupEmployeeDeviceSelection, 100);
                                    return;
                                }
                                
                                console.log('✅ Setting up employee device selection listener');
                                
                                // Employee Device Selection
                                employeeDeviceSelect.addEventListener('change', function() {
                                const deviceId = this.value;
                                const locationCheckDetails = document.getElementById('employeeLocationCheckDetails');

                                if (deviceId && selectedSubLocationData && selectedSubLocationData.latitude && selectedSubLocationData.longitude) {
                                    // Show location check details
                                    document.getElementById('employeeOfficeLatitude').value = selectedSubLocationData.latitude;
                                    document.getElementById('employeeOfficeLongitude').value = selectedSubLocationData.longitude;
                                    document.getElementById('employeeGeofenceRange').value = selectedSubLocationData.range;
                                    locationCheckDetails.style.display = 'block';
                                } else if (deviceId) {
                                    alert('Geofence settings are not configured for this sub-location. Please contact HR.');
                                    locationCheckDetails.style.display = 'none';
                                } else {
                                    locationCheckDetails.style.display = 'none';
                                }
                            });
                            }
                            
                            // Setup Employee Get Current Location Handler
                            function setupEmployeeGetCurrentLocation() {
                                const employeeGetCurrentLocationBtn = document.getElementById('employeeGetCurrentLocationBtn');
                                if (!employeeGetCurrentLocationBtn) {
                                    console.warn('employeeGetCurrentLocationBtn not found, retrying...');
                                    setTimeout(setupEmployeeGetCurrentLocation, 100);
                                    return;
                                }
                                
                                console.log('✅ Setting up employee get current location listener');
                                
                                // Employee Get Current Location Handler (for checking location)
                                employeeGetCurrentLocationBtn.addEventListener('click', function(e) {
                                e.preventDefault();
                                e.stopPropagation();
                                console.log('Employee Get Current Location button clicked');
                                
                                const btn = this;
                                const statusDiv = document.getElementById('employeeLocationStatus');
                                const statusAlert = document.getElementById('employeeLocationStatusAlert');
                                const statusMessage = document.getElementById('employeeLocationStatusMessage');
                                const locationDetails = document.getElementById('employeeLocationDetails');
                                const attendanceButtons = document.getElementById('attendanceButtons');
                                
                                // Get office location from readonly inputs (for comparison)
                                const officeLatInput = document.getElementById('employeeOfficeLatitude');
                                const officeLngInput = document.getElementById('employeeOfficeLongitude');
                                const rangeInput = document.getElementById('employeeGeofenceRange');
                                
                                if (!officeLatInput || !officeLngInput || !rangeInput) {
                                    alert('Please select location, sub-location, and device first.');
                                    return;
                                }
                                
                                const officeLat = parseFloat(officeLatInput.value);
                                const officeLng = parseFloat(officeLngInput.value);
                                const range = parseInt(rangeInput.value);
                                
                                if (!officeLat || !officeLng || isNaN(officeLat) || isNaN(officeLng)) {
                                    alert('Geofence settings are not configured for selected sub-location. Please contact HR.');
                                    return;
                                }
                                
                                btn.disabled = true;
                                const originalHTML = btn.innerHTML;
                                btn.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i> Getting Location...';
                                
                                if (!navigator.geolocation) {
                                    alert('Geolocation is not supported by your browser.');
                                    btn.disabled = false;
                                    btn.innerHTML = originalHTML;
                                    return;
                                }
                                
                                const geoOptions = {
                                    enableHighAccuracy: true, // Use GPS for better accuracy
                                    timeout: 30000,
                                    maximumAge: 0 // Don't use cached location
                                };
                                
                                navigator.geolocation.getCurrentPosition(
                                    function(position) {
                                        const empLat = position.coords.latitude;
                                        const empLng = position.coords.longitude;
                                        const accuracy = position.coords.accuracy;
                                        
                                        console.log('Employee location retrieved:', { empLat, empLng, accuracy });
                                        console.log('Office location:', { officeLat, officeLng, range });
                                        
                                        // Calculate distance using Haversine formula
                                        const R = 6371000; // Earth's radius in meters
                                        const dLat = (empLat - officeLat) * Math.PI / 180;
                                        const dLng = (empLng - officeLng) * Math.PI / 180;
                                        const a = 
                                            Math.sin(dLat / 2) * Math.sin(dLat / 2) +
                                            Math.cos(officeLat * Math.PI / 180) * Math.cos(empLat * Math.PI / 180) *
                                            Math.sin(dLng / 2) * Math.sin(dLng / 2);
                                        const c = 2 * Math.atan2(Math.sqrt(a), Math.sqrt(1 - a));
                                        const distance = R * c; // Distance in meters
                                        
                                        // Calculate bearing (direction) from employee to office
                                        const lat1Rad = empLat * Math.PI / 180;
                                        const lat2Rad = officeLat * Math.PI / 180;
                                        const dLngRad = dLng;
                                        
                                        const y = Math.sin(dLngRad) * Math.cos(lat2Rad);
                                        const x = Math.cos(lat1Rad) * Math.sin(lat2Rad) - Math.sin(lat1Rad) * Math.cos(lat2Rad) * Math.cos(dLngRad);
                                        
                                        let bearing = Math.atan2(y, x);
                                        bearing = bearing * 180 / Math.PI; // Convert to degrees
                                        bearing = (bearing + 360) % 360; // Normalize to 0-360
                                        
                                        // Convert bearing to cardinal direction
                                        function getCardinalDirection(bearing) {
                                            const directions = [
                                                'North', 'North-East', 'East', 'South-East',
                                                'South', 'South-West', 'West', 'North-West'
                                            ];
                                            const index = Math.round(bearing / 45) % 8;
                                            return directions[index];
                                        }
                                        
                                        const direction = getCardinalDirection(bearing);
                                        
                                        console.log('Distance calculated:', distance, 'meters');
                                        console.log('Direction to office:', direction, '(', bearing.toFixed(1), 'degrees)');
                                        
                                        // Show status
                                        if (statusDiv) {
                                            statusDiv.style.display = 'block';
                                        }
                                        if (locationDetails) {
                                            // Format accuracy with appropriate unit
                                            let accuracyText = '';
                                            if (accuracy > 1000) {
                                                accuracyText = `±${(accuracy / 1000).toFixed(1)} km (Low accuracy - Enable GPS)`;
                                            } else if (accuracy > 100) {
                                                accuracyText = `±${Math.round(accuracy)} meters (Moderate accuracy)`;
                                            } else {
                                                accuracyText = `±${Math.round(accuracy)} meters (Good accuracy)`;
                                            }
                                            
                                            locationDetails.innerHTML = `
                                                <strong>Your Current Location:</strong> ${empLat.toFixed(6)}, ${empLng.toFixed(6)}<br>
                                                <strong>Office Location:</strong> ${officeLat.toFixed(6)}, ${officeLng.toFixed(6)}<br>
                                                <strong>Distance:</strong> ${Math.round(distance)} meters<br>
                                                <strong>Direction:</strong> ${direction}<br>
                                                <strong>Required Range:</strong> Within ${range} meters<br>
                                                <strong>Location Accuracy:</strong> ${accuracyText}<br>
                                                <small class="text-muted"><i class="fas fa-info-circle me-1"></i> Accuracy shows how precise your location is. Lower is better. Enable GPS for better accuracy.</small>
                                            `;
                                        }
                                        
                                        if (distance <= range) {
                                            // Within range - show success and enable buttons
                                            if (statusAlert && statusMessage) {
                                                statusAlert.className = 'alert alert-success';
                                                statusMessage.innerHTML = '<strong>✅ You are within the office range!</strong><br>You can now mark your attendance.';
                                            }
                                            
                                            // Show manager employee selection if available
                                            const managerEmployeeSelection = document.getElementById('managerEmployeeSelection');
                                            if (managerEmployeeSelection) {
                                                // Check if user is actually a manager by checking if managed employees exist in DOM
                                                const managedEmployeeCheckboxes = document.querySelectorAll('.managed-employee-checkbox');
                                                const hasManagedEmployees = managedEmployeeCheckboxes.length > 0;
                                                
                                                // Check if manager section exists in DOM (means user has managed employees)
                                                // The section is only rendered if $managedEmployees->count() > 0
                                                // So if element exists, show it regardless of checkbox count
                                                const hasManagerSection = managerEmployeeSelection !== null;
                                                
                                                console.log('Manager Section Check:', {
                                                    elementExists: !!managerEmployeeSelection,
                                                    managedEmployeesCount: managedEmployeeCheckboxes.length,
                                                    hasManagerSection: hasManagerSection
                                                });
                                                
                                                if (hasManagerSection) {
                                                    // User is a manager - show the section
                                                    managerEmployeeSelection.style.display = 'block';
                                                    console.log('✅ Manager - showing manager section');
                                                    
                                                    // Check for checkboxes (might be 0 if only 1 employee)
                                                    console.log('📊 Managed employee checkboxes found:', managedEmployeeCheckboxes.length);
                                                    
                                                    // Load attendance status for all managed employees
                                                    if (typeof window.loadManagedEmployeeAttendanceStatus === 'function') {
                                                        setTimeout(() => {
                                                            window.loadManagedEmployeeAttendanceStatus();
                                                        }, 500);
                                                    }
                                                } else {
                                                    // Regular employee - don't show manager section
                                                    managerEmployeeSelection.style.display = 'none';
                                                    console.log('✅ Regular employee - hiding manager section (no managed employees found)');
                                                }
                                            } else {
                                                console.log('⚠️ Manager section element not found in DOM');
                                            }
                                            
                                            // Get attendance buttons container and toggle button
                                            const attendanceButtons = document.getElementById('attendanceButtons');
                                            const runningTimer = document.getElementById('runningTimer');
                                            const toggleBtn = document.getElementById('attendanceToggleBtn');
                                            
                                            // Show attendance buttons container when in range
                                            if (attendanceButtons) {
                                                // Remove important flag and show buttons when in range
                                                attendanceButtons.style.removeProperty('display');
                                                attendanceButtons.style.display = 'block';
                                                console.log('✅ Attendance buttons container shown');
                                            } else {
                                                console.warn('⚠️ Attendance buttons container not found');
                                            }
                                            
                                            // Check if attendance is already started
                                            // Check multiple conditions: timer display, startTime variable, or timerInterval
                                            if (toggleBtn) {
                                                
                                                // Check if attendance is running by checking:
                                                // 1. Server-side state (most reliable)
                                                // 2. Timer element is visible
                                                // 3. startTime variable is set
                                                // 4. timerInterval is running
                                                const isAttendanceRunning = isAttendanceRunningFromServer ||
                                                                             (runningTimer && runningTimer.style.display !== 'none') || 
                                                                             (typeof startTime !== 'undefined' && startTime !== null) ||
                                                                             (typeof timerInterval !== 'undefined' && timerInterval !== null);
                                                
                                                console.log('Attendance running check:', {
                                                    serverState: isAttendanceRunningFromServer,
                                                    timerDisplay: runningTimer ? runningTimer.style.display : 'N/A',
                                                    startTime: typeof startTime !== 'undefined' ? startTime : 'undefined',
                                                    timerInterval: typeof timerInterval !== 'undefined' ? timerInterval : 'undefined',
                                                    isRunning: isAttendanceRunning
                                                });
                                                
                                                // If attendance is already running, convert button to stop button
                                                if (isAttendanceRunning) {
                                                    console.log('Attendance is running - converting button to Stop');
                                                    toggleBtn.classList.remove('btn-success');
                                                    toggleBtn.classList.add('btn-danger');
                                                    toggleBtn.innerHTML = '<i class="fas fa-stop me-2"></i> Stop Attendance';
                                                    toggleBtn.disabled = false;
                                                    toggleBtn.setAttribute('data-attendance-state', 'running');
                                                    console.log('✅ Button converted to Stop button');
                                                } else {
                                                    // Attendance not started, show start button
                                                    console.log('Attendance not running - showing Start button');
                                                    toggleBtn.classList.remove('btn-danger');
                                                    toggleBtn.classList.add('btn-success');
                                                    toggleBtn.innerHTML = '<i class="fas fa-play me-2"></i> Start Attendance';
                                                    toggleBtn.disabled = false;
                                                    toggleBtn.setAttribute('data-attendance-state', 'stopped');
                                                    console.log('✅ Button set to Start button');
                                                }
                                            }
                                                
                                                // Helper function to safely call showAlert
                                                const safeShowAlert = function(message, type) {
                                                    if (typeof showAlert === 'function') {
                                                        showAlert(message, type);
                                                    } else {
                                                        // Fallback: use alert or console
                                                        alert(message);
                                                        console.log(`[${type.toUpperCase()}] ${message}`);
                                                    }
                                                };
                                                
                                                // Ensure event listeners are attached when buttons are shown
                                                if (startBtn && !startBtn.hasAttribute('data-listener-attached')) {
                                                    startBtn.setAttribute('data-listener-attached', 'true');
                                                    startBtn.addEventListener('click', function(e) {
                                                        e.preventDefault();
                                                        e.stopPropagation();
                                                        console.log('Start button clicked directly!', this);
                                                        
                                                        if (this.disabled) {
                                                            console.log('Start button is disabled, ignoring click');
                                                            return;
                                                        }
                                                        
                                                        // Get office location and range from the same inputs used by "Get Current Location" button
                                                        const officeLatInput = document.getElementById('employeeOfficeLatitude');
                                                        const officeLngInput = document.getElementById('employeeOfficeLongitude');
                                                        const rangeInput = document.getElementById('employeeGeofenceRange');
                                                        
                                                        if (!officeLatInput || !officeLngInput || !rangeInput) {
                                                            safeShowAlert('Please select location, sub-location, and device first.', 'warning');
                                                            return;
                                                        }
                                                        
                                                        const officeLat = parseFloat(officeLatInput.value);
                                                        const officeLng = parseFloat(officeLngInput.value);
                                                        const range = parseInt(rangeInput.value);
                                                        
                                                        if (!officeLat || !officeLng || isNaN(officeLat) || isNaN(officeLng) || isNaN(range)) {
                                                            safeShowAlert('Geofence settings are not configured for selected sub-location. Please contact HR.', 'warning');
                                                            return;
                                                        }
                                                        
                                                        if (officeLat && officeLng) {
                                                            // Check if getCurrentLocation function is available
                                                            if (typeof getCurrentLocation === 'function') {
                                                                getCurrentLocation()
                                                                    .then(employeeLocation => {
                                                                        // Use calculateDistance if available, otherwise calculate inline
                                                                        const distance = (typeof calculateDistance === 'function') 
                                                                            ? calculateDistance(officeLat, officeLng, employeeLocation.latitude, employeeLocation.longitude)
                                                                            : (() => {
                                                                                const R = 6371000;
                                                                                const dLat = (employeeLocation.latitude - officeLat) * Math.PI / 180;
                                                                                const dLng = (employeeLocation.longitude - officeLng) * Math.PI / 180;
                                                                                const a = Math.sin(dLat / 2) * Math.sin(dLat / 2) +
                                                                                    Math.cos(officeLat * Math.PI / 180) * Math.cos(employeeLocation.latitude * Math.PI / 180) *
                                                                                    Math.sin(dLng / 2) * Math.sin(dLng / 2);
                                                                                const c = 2 * Math.atan2(Math.sqrt(a), Math.sqrt(1 - a));
                                                                                return R * c;
                                                                            })();
                                                                        
                                                                        if (distance > range) {
                                                                            safeShowAlert(`You are ${Math.round(distance)} meters away from the office. Please be within ${range} meters to mark attendance.`, 'danger');
                                                                            return;
                                                                        }
                                                                        
                                                                        // Check if startAttendanceRequest function is available
                                                                        if (typeof startAttendanceRequest === 'function') {
                                                                            startAttendanceRequest(employeeLocation.latitude, employeeLocation.longitude, this);
                                                                        } else {
                                                                            // Fallback: make request directly
                                                                            const subLocationSelect = document.getElementById('employeeSubLocationSelect');
                                                                            const subLocationId = subLocationSelect ? subLocationSelect.value : null;
                                                                            
                                                                            fetch('<?php echo e(route("hr.attendance.start")); ?>', {
                                                                                method: 'POST',
                                                                                headers: {
                                                                                    'Content-Type': 'application/json',
                                                                                    'X-CSRF-TOKEN': '<?php echo e(csrf_token()); ?>',
                                                                                    'Accept': 'application/json'
                                                                                },
                                                                                body: JSON.stringify({
                                                                                    latitude: employeeLocation.latitude,
                                                                                    longitude: employeeLocation.longitude,
                                                                                    sub_location_id: subLocationId
                                                                                })
                                                                            })
                                                                            .then(response => response.json())
                                                                            .then(data => {
                                                                                if (data.success) {
                                                                                    const startBtn = document.getElementById('startBtn');
                                                                                    if (startBtn) {
                                                                                        startBtn.style.display = 'none'; // Hide start button
                                                                                        startBtn.disabled = true;
                                                                                        startBtn.classList.remove('btn-success');
                                                                                        startBtn.classList.add('btn-secondary');
                                                                                    }
                                                                                    const stopBtn = document.getElementById('stopBtn');
                                                                                    if (stopBtn) {
                                                                                        stopBtn.style.display = 'block'; // Show stop button
                                                                                        stopBtn.disabled = false;
                                                                                        stopBtn.removeAttribute('disabled');
                                                                                        stopBtn.style.setProperty('pointer-events', 'auto', 'important');
                                                                                        stopBtn.style.setProperty('cursor', 'pointer', 'important');
                                                                                        stopBtn.style.setProperty('opacity', '1', 'important');
                                                                                    }
                                                                                    if (typeof startTime !== 'undefined') {
                                                                                        startTime = new Date();
                                                                                        document.getElementById('runningTimer').style.display = 'block';
                                                                                        if (typeof updateTimer === 'function' && typeof timerInterval === 'undefined') {
                                                                                            timerInterval = setInterval(updateTimer, 1000);
                                                                                        }
                                                                                    }
                                                                                    
                                                                                    // Update display
                                                                                    const startTimeElement = document.getElementById('startTimeDisplay');
                                                                                    if (startTimeElement && data.start_time) {
                                                                                        const today = new Date().toISOString().split('T')[0];
                                                                                        const startDateTime = new Date(today + 'T' + data.start_time);
                                                                                        startTimeElement.textContent = 
                                                                                            startDateTime.toLocaleTimeString('en-US', { hour: '2-digit', minute: '2-digit', second: '2-digit', hour12: true });
                                                                                    }
                                                                                    
                                                                                    safeShowAlert('Attendance started successfully!', 'success');
                                                                                } else {
                                                                                    safeShowAlert(data.error || data.message || 'Failed to start attendance', 'danger');
                                                                                }
                                                                            })
                                                                            .catch(error => {
                                                                                console.error('Error:', error);
                                                                                safeShowAlert(error.message || 'An error occurred. Please try again.', 'danger');
                                                                            });
                                                                        }
                                                                    })
                                                                    .catch(error => {
                                                                        safeShowAlert(error.message, 'danger');
                                                                    });
                                                            } else {
                                                                // Fallback: use navigator.geolocation directly
                                                                if (navigator.geolocation) {
                                                                    navigator.geolocation.getCurrentPosition(
                                                                        (position) => {
                                                                            const employeeLocation = {
                                                                                latitude: position.coords.latitude,
                                                                                longitude: position.coords.longitude
                                                                            };
                                                                            // Use calculateDistance if available, otherwise calculate inline
                                                                            const distance = (typeof calculateDistance === 'function') 
                                                                                ? calculateDistance(officeLat, officeLng, employeeLocation.latitude, employeeLocation.longitude)
                                                                                : (() => {
                                                                                    const R = 6371000;
                                                                                    const dLat = (employeeLocation.latitude - officeLat) * Math.PI / 180;
                                                                                    const dLng = (employeeLocation.longitude - officeLng) * Math.PI / 180;
                                                                                    const a = Math.sin(dLat / 2) * Math.sin(dLat / 2) +
                                                                                        Math.cos(officeLat * Math.PI / 180) * Math.cos(employeeLocation.latitude * Math.PI / 180) *
                                                                                        Math.sin(dLng / 2) * Math.sin(dLng / 2);
                                                                                    const c = 2 * Math.atan2(Math.sqrt(a), Math.sqrt(1 - a));
                                                                                    return R * c;
                                                                                })();
                                                                            
                                                                            if (distance > range) {
                                                                                safeShowAlert(`You are ${Math.round(distance)} meters away from the office. Please be within ${range} meters to mark attendance.`, 'danger');
                                                                                return;
                                                                            }
                                                                            
                                                                            // Check if startAttendanceRequest function is available
                                                                            if (typeof startAttendanceRequest === 'function') {
                                                                                startAttendanceRequest(employeeLocation.latitude, employeeLocation.longitude, this);
                                                                            } else {
                                                                                // Fallback: make request directly
                                                                                const subLocationSelect = document.getElementById('employeeSubLocationSelect');
                                                                                const subLocationId = subLocationSelect ? subLocationSelect.value : null;
                                                                                
                                                                                fetch('<?php echo e(route("hr.attendance.start")); ?>', {
                                                                                    method: 'POST',
                                                                                    headers: {
                                                                                        'Content-Type': 'application/json',
                                                                                        'X-CSRF-TOKEN': '<?php echo e(csrf_token()); ?>',
                                                                                        'Accept': 'application/json'
                                                                                    },
                                                                                    body: JSON.stringify({
                                                                                        latitude: employeeLocation.latitude,
                                                                                        longitude: employeeLocation.longitude,
                                                                                        sub_location_id: subLocationId
                                                                                    })
                                                                                })
                                                                                .then(response => response.json())
                                                                                .then(data => {
                                                                                    if (data.success) {
                                                                                        const startBtn = document.getElementById('startBtn');
                                                                                        if (startBtn) {
                                                                                            startBtn.style.display = 'none'; // Hide start button
                                                                                            startBtn.disabled = true;
                                                                                            startBtn.classList.remove('btn-success');
                                                                                            startBtn.classList.add('btn-secondary');
                                                                                        }
                                                                                        const stopBtn = document.getElementById('stopBtn');
                                                                                        if (stopBtn) {
                                                                                            stopBtn.style.display = 'block'; // Show stop button
                                                                                            stopBtn.disabled = false;
                                                                                            stopBtn.removeAttribute('disabled');
                                                                                            stopBtn.style.setProperty('pointer-events', 'auto', 'important');
                                                                                            stopBtn.style.setProperty('cursor', 'pointer', 'important');
                                                                                            stopBtn.style.setProperty('opacity', '1', 'important');
                                                                                        }
                                                                                        if (typeof startTime !== 'undefined') {
                                                                                            startTime = new Date();
                                                                                            document.getElementById('runningTimer').style.display = 'block';
                                                                                            if (typeof updateTimer === 'function' && typeof timerInterval === 'undefined') {
                                                                                                timerInterval = setInterval(updateTimer, 1000);
                                                                                            }
                                                                                        }
                                                                                        
                                                                                        // Update display
                                                                                        const startTimeElement = document.getElementById('startTimeDisplay');
                                                                                        if (startTimeElement && data.start_time) {
                                                                                            const today = new Date().toISOString().split('T')[0];
                                                                                            const startDateTime = new Date(today + 'T' + data.start_time);
                                                                                            startTimeElement.textContent = 
                                                                                                startDateTime.toLocaleTimeString('en-US', { hour: '2-digit', minute: '2-digit', second: '2-digit', hour12: true });
                                                                                        }
                                                                                        
                                                                                        safeShowAlert('Attendance started successfully!', 'success');
                                                                                    } else {
                                                                                        safeShowAlert(data.error || data.message || 'Failed to start attendance', 'danger');
                                                                                    }
                                                                                })
                                                                                .catch(error => {
                                                                                    console.error('Error:', error);
                                                                                    showAlert(error.message || 'An error occurred. Please try again.', 'danger');
                                                                                });
                                                                            }
                                                                        },
                                                                        (error) => {
                                                                            showAlert('Unable to get your location. Please try again.', 'danger');
                                                                        }
                                                                    );
                                                                } else {
                                                                    showAlert('Geolocation is not supported by your browser.', 'danger');
                                                                }
                                                            }
                                                        } else {
                                                            // Check if startAttendanceRequest function is available
                                                            if (typeof startAttendanceRequest === 'function') {
                                                                startAttendanceRequest(null, null, this);
                                                            } else {
                                                                // Fallback: make request directly without location
                                                                const subLocationSelect = document.getElementById('employeeSubLocationSelect');
                                                                const subLocationId = subLocationSelect ? subLocationSelect.value : null;
                                                                
                                                                fetch('<?php echo e(route("hr.attendance.start")); ?>', {
                                                                    method: 'POST',
                                                                    headers: {
                                                                        'Content-Type': 'application/json',
                                                                        'X-CSRF-TOKEN': '<?php echo e(csrf_token()); ?>',
                                                                        'Accept': 'application/json'
                                                                    },
                                                                    body: JSON.stringify({
                                                                        latitude: null,
                                                                        longitude: null,
                                                                        sub_location_id: subLocationId
                                                                    })
                                                                })
                                                                .then(response => response.json())
                                                                .then(data => {
                                                                                    if (data.success) {
                                                                                        const startBtn = document.getElementById('startBtn');
                                                                                        if (startBtn) {
                                                                                            startBtn.style.display = 'none'; // Hide start button
                                                                                            startBtn.disabled = true;
                                                                                            startBtn.classList.remove('btn-success');
                                                                                            startBtn.classList.add('btn-secondary');
                                                                                        }
                                                                                        const stopBtn = document.getElementById('stopBtn');
                                                                                        if (stopBtn) {
                                                                                            stopBtn.style.display = 'block'; // Show stop button
                                                                                            stopBtn.disabled = false;
                                                                                            stopBtn.removeAttribute('disabled');
                                                                                            stopBtn.style.setProperty('pointer-events', 'auto', 'important');
                                                                                            stopBtn.style.setProperty('cursor', 'pointer', 'important');
                                                                                            stopBtn.style.setProperty('opacity', '1', 'important');
                                                                                        }
                                                                                        if (typeof startTime !== 'undefined') {
                                                                                            startTime = new Date();
                                                                                            document.getElementById('runningTimer').style.display = 'block';
                                                                                            if (typeof updateTimer === 'function' && typeof timerInterval === 'undefined') {
                                                                                                timerInterval = setInterval(updateTimer, 1000);
                                                                                            }
                                                                                        }
                                                                        safeShowAlert('Attendance started successfully!', 'success');
                                                                    } else {
                                                                        safeShowAlert(data.error || data.message || 'Failed to start attendance', 'danger');
                                                                    }
                                                                })
                                                                .catch(error => {
                                                                    console.error('Error:', error);
                                                                    safeShowAlert(error.message || 'An error occurred. Please try again.', 'danger');
                                                                });
                                                            }
                                                        }
                                                    });
                                                }
                                                
                                                // Get stop button again - it might have been updated
                                                const currentStopBtn = document.getElementById('stopBtn');
                                                if (currentStopBtn) {
                                                    // Remove old listener if exists and attach new one
                                                    const newStopBtn = currentStopBtn.cloneNode(true);
                                                    currentStopBtn.parentNode.replaceChild(newStopBtn, currentStopBtn);
                                                    newStopBtn.setAttribute('data-listener-attached', 'true');
                                                    console.log('Stop button recreated, attaching click event listener');
                                                    newStopBtn.addEventListener('click', function(e) {
                                                        e.preventDefault();
                                                        e.stopPropagation();
                                                        console.log('Stop button clicked directly!', this);
                                                        
                                                        if (this.disabled) {
                                                            console.log('Stop button is disabled, ignoring click');
                                                            return;
                                                        }
                                                        
                                                        // Get office location and range from the same inputs used by "Get Current Location" button
                                                        const officeLatInput = document.getElementById('employeeOfficeLatitude');
                                                        const officeLngInput = document.getElementById('employeeOfficeLongitude');
                                                        const rangeInput = document.getElementById('employeeGeofenceRange');
                                                        
                                                        if (!officeLatInput || !officeLngInput || !rangeInput) {
                                                            safeShowAlert('Please select location, sub-location, and device first.', 'warning');
                                                            return;
                                                        }
                                                        
                                                        const officeLat = parseFloat(officeLatInput.value);
                                                        const officeLng = parseFloat(officeLngInput.value);
                                                        const range = parseInt(rangeInput.value);
                                                        
                                                        if (!officeLat || !officeLng || isNaN(officeLat) || isNaN(officeLng) || isNaN(range)) {
                                                            safeShowAlert('Geofence settings are not configured for selected sub-location. Please contact HR.', 'warning');
                                                            return;
                                                        }
                                                        
                                                        if (officeLat && officeLng) {
                                                            // Check if getCurrentLocation function is available
                                                            if (typeof getCurrentLocation === 'function') {
                                                                getCurrentLocation()
                                                                    .then(employeeLocation => {
                                                                        // Use calculateDistance if available, otherwise calculate inline
                                                                        const distance = (typeof calculateDistance === 'function') 
                                                                            ? calculateDistance(officeLat, officeLng, employeeLocation.latitude, employeeLocation.longitude)
                                                                            : (() => {
                                                                                const R = 6371000;
                                                                                const dLat = (employeeLocation.latitude - officeLat) * Math.PI / 180;
                                                                                const dLng = (employeeLocation.longitude - officeLng) * Math.PI / 180;
                                                                                const a = Math.sin(dLat / 2) * Math.sin(dLat / 2) +
                                                                                    Math.cos(officeLat * Math.PI / 180) * Math.cos(employeeLocation.latitude * Math.PI / 180) *
                                                                                    Math.sin(dLng / 2) * Math.sin(dLng / 2);
                                                                                const c = 2 * Math.atan2(Math.sqrt(a), Math.sqrt(1 - a));
                                                                                return R * c;
                                                                            })();
                                                                        
                                                                        if (distance > range) {
                                                                            safeShowAlert(`You are ${Math.round(distance)} meters away from the office. Please be within ${range} meters to stop attendance.`, 'danger');
                                                                            return;
                                                                        }
                                                                        
                                                                        // Check if stopAttendanceRequest function is available
                                                                        if (typeof stopAttendanceRequest === 'function') {
                                                                            stopAttendanceRequest(employeeLocation.latitude, employeeLocation.longitude, this);
                                                                        } else {
                                                                            // Fallback: make request directly
                                                                            const subLocationSelect = document.getElementById('employeeSubLocationSelect');
                                                                            const subLocationId = subLocationSelect ? subLocationSelect.value : null;
                                                                            
                                                                            fetch('<?php echo e(route("hr.attendance.stop")); ?>', {
                                                                                method: 'POST',
                                                                                headers: {
                                                                                    'Content-Type': 'application/json',
                                                                                    'X-CSRF-TOKEN': '<?php echo e(csrf_token()); ?>',
                                                                                    'Accept': 'application/json'
                                                                                },
                                                                                body: JSON.stringify({
                                                                                    latitude: employeeLocation.latitude,
                                                                                    longitude: employeeLocation.longitude,
                                                                                    sub_location_id: subLocationId
                                                                                })
                                                                            })
                                                                            .then(response => response.json())
                                                                            .then(data => {
                                                                                if (data.success) {
                                                                                    const stopBtn = document.getElementById('stopBtn');
                                                                                    if (stopBtn) {
                                                                                        stopBtn.disabled = true;
                                                                                    }
                                                                                    const startBtn = document.getElementById('startBtn');
                                                                                    if (startBtn) {
                                                                                        startBtn.disabled = false;
                                                                                        startBtn.classList.remove('btn-secondary');
                                                                                        startBtn.classList.add('btn-success');
                                                                                    }
                                                                                    if (typeof timerInterval !== 'undefined') {
                                                                                        clearInterval(timerInterval);
                                                                                        timerInterval = null;
                                                                                    }
                                                                                    document.getElementById('runningTimer').style.display = 'none';
                                                                                    
                                                                                    // Update display
                                                                                    const endTimeElement = document.getElementById('endTimeDisplay');
                                                                                    if (endTimeElement && data.end_time) {
                                                                                        const today = new Date().toISOString().split('T')[0];
                                                                                        const endDateTime = new Date(today + 'T' + data.end_time);
                                                                                        endTimeElement.textContent = 
                                                                                            endDateTime.toLocaleTimeString('en-US', { hour: '2-digit', minute: '2-digit', second: '2-digit', hour12: true });
                                                                                    }
                                                                                    
                                                                                    safeShowAlert('Attendance stopped successfully!', 'success');
                                                                                    setTimeout(() => {
                                                                                        location.reload();
                                                                                    }, 1000);
                                                                                } else {
                                                                                    safeShowAlert(data.error || data.message || 'Failed to stop attendance', 'danger');
                                                                                }
                                                                            })
                                                                            .catch(error => {
                                                                                console.error('Error:', error);
                                                                                safeShowAlert(error.message || 'An error occurred. Please try again.', 'danger');
                                                                            });
                                                                        }
                                                                    })
                                                                    .catch(error => {
                                                                        safeShowAlert(error.message, 'danger');
                                                                    });
                                                            } else {
                                                                // Fallback: use navigator.geolocation directly
                                                                if (navigator.geolocation) {
                                                                    navigator.geolocation.getCurrentPosition(
                                                                        (position) => {
                                                                            const employeeLocation = {
                                                                                latitude: position.coords.latitude,
                                                                                longitude: position.coords.longitude
                                                                            };
                                                                            // Use calculateDistance if available, otherwise calculate inline
                                                                            const distance = (typeof calculateDistance === 'function') 
                                                                                ? calculateDistance(officeLat, officeLng, employeeLocation.latitude, employeeLocation.longitude)
                                                                                : (() => {
                                                                                    const R = 6371000;
                                                                                    const dLat = (employeeLocation.latitude - officeLat) * Math.PI / 180;
                                                                                    const dLng = (employeeLocation.longitude - officeLng) * Math.PI / 180;
                                                                                    const a = Math.sin(dLat / 2) * Math.sin(dLat / 2) +
                                                                                        Math.cos(officeLat * Math.PI / 180) * Math.cos(employeeLocation.latitude * Math.PI / 180) *
                                                                                        Math.sin(dLng / 2) * Math.sin(dLng / 2);
                                                                                    const c = 2 * Math.atan2(Math.sqrt(a), Math.sqrt(1 - a));
                                                                                    return R * c;
                                                                                })();
                                                                            
                                                                            if (distance > range) {
                                                                                safeShowAlert(`You are ${Math.round(distance)} meters away from the office. Please be within ${range} meters to stop attendance.`, 'danger');
                                                                                return;
                                                                            }
                                                                            
                                                                            // Check if stopAttendanceRequest function is available
                                                                            if (typeof stopAttendanceRequest === 'function') {
                                                                                stopAttendanceRequest(employeeLocation.latitude, employeeLocation.longitude, this);
                                                                            } else {
                                                                                // Fallback: make request directly
                                                                                const subLocationSelect = document.getElementById('employeeSubLocationSelect');
                                                                                const subLocationId = subLocationSelect ? subLocationSelect.value : null;
                                                                                
                                                                                fetch('<?php echo e(route("hr.attendance.stop")); ?>', {
                                                                                    method: 'POST',
                                                                                    headers: {
                                                                                        'Content-Type': 'application/json',
                                                                                        'X-CSRF-TOKEN': '<?php echo e(csrf_token()); ?>',
                                                                                        'Accept': 'application/json'
                                                                                    },
                                                                                    body: JSON.stringify({
                                                                                        latitude: employeeLocation.latitude,
                                                                                        longitude: employeeLocation.longitude,
                                                                                        sub_location_id: subLocationId
                                                                                    })
                                                                                })
                                                                                .then(response => response.json())
                                                                                .then(data => {
                                                                                    if (data.success) {
                                                                                        const stopBtn = document.getElementById('stopBtn');
                                                                                        if (stopBtn) {
                                                                                            stopBtn.disabled = true;
                                                                                        }
                                                                                        const startBtn = document.getElementById('startBtn');
                                                                                        if (startBtn) {
                                                                                            startBtn.disabled = false;
                                                                                            startBtn.classList.remove('btn-secondary');
                                                                                            startBtn.classList.add('btn-success');
                                                                                        }
                                                                                        if (typeof timerInterval !== 'undefined') {
                                                                                            clearInterval(timerInterval);
                                                                                        }
                                                                                        document.getElementById('runningTimer').style.display = 'none';
                                                                                        safeShowAlert('Attendance stopped successfully!', 'success');
                                                                                        location.reload();
                                                                                    } else {
                                                                                        safeShowAlert(data.error || data.message || 'Failed to stop attendance', 'danger');
                                                                                    }
                                                                                })
                                                                                .catch(error => {
                                                                                    console.error('Error:', error);
                                                                                    safeShowAlert(error.message || 'An error occurred. Please try again.', 'danger');
                                                                                });
                                                                            }
                                                                        },
                                                                        (error) => {
                                                                            safeShowAlert('Unable to get your location. Please try again.', 'danger');
                                                                        }
                                                                    );
                                                                } else {
                                                                    safeShowAlert('Geolocation is not supported by your browser.', 'danger');
                                                                }
                                                            }
                                                        } else {
                                                            // Check if stopAttendanceRequest function is available
                                                            if (typeof stopAttendanceRequest === 'function') {
                                                                stopAttendanceRequest(null, null, this);
                                                            } else {
                                                                // Fallback: make request directly without location
                                                                fetch('<?php echo e(route("hr.attendance.stop")); ?>', {
                                                                    method: 'POST',
                                                                    headers: {
                                                                        'Content-Type': 'application/json',
                                                                        'X-CSRF-TOKEN': '<?php echo e(csrf_token()); ?>',
                                                                        'Accept': 'application/json'
                                                                    },
                                                                    body: JSON.stringify({
                                                                        latitude: null,
                                                                        longitude: null
                                                                    })
                                                                })
                                                                .then(response => response.json())
                                                                .then(data => {
                                                                    if (data.success) {
                                                                        const stopBtn = document.getElementById('stopBtn');
                                                                        if (stopBtn) {
                                                                            stopBtn.disabled = true;
                                                                        }
                                                                        const startBtn = document.getElementById('startBtn');
                                                                        if (startBtn) {
                                                                            startBtn.disabled = false;
                                                                            startBtn.classList.remove('btn-secondary');
                                                                            startBtn.classList.add('btn-success');
                                                                        }
                                                                        if (typeof timerInterval !== 'undefined') {
                                                                            clearInterval(timerInterval);
                                                                            timerInterval = null;
                                                                        }
                                                                        document.getElementById('runningTimer').style.display = 'none';
                                                                        
                                                                        // Update display
                                                                        const endTimeElement = document.getElementById('endTimeDisplay');
                                                                        if (endTimeElement && data.end_time) {
                                                                            const today = new Date().toISOString().split('T')[0];
                                                                            const endDateTime = new Date(today + 'T' + data.end_time);
                                                                            endTimeElement.textContent = 
                                                                                endDateTime.toLocaleTimeString('en-US', { hour: '2-digit', minute: '2-digit', second: '2-digit', hour12: true });
                                                                        }
                                                                        
                                                                        safeShowAlert('Attendance stopped successfully!', 'success');
                                                                        setTimeout(() => {
                                                                            location.reload();
                                                                        }, 1000);
                                                                    } else {
                                                                        safeShowAlert(data.error || data.message || 'Failed to stop attendance', 'danger');
                                                                    }
                                                                })
                                                                .catch(error => {
                                                                    console.error('Error:', error);
                                                                    safeShowAlert(error.message || 'An error occurred. Please try again.', 'danger');
                                                                });
                                                            }
                                                        }
                                                    });
                                                }
                                                
                                                // Ensure buttons are clickable
                                                if (startBtn) {
                                                    startBtn.style.pointerEvents = 'auto';
                                                    startBtn.style.cursor = 'pointer';
                                                }
                                                if (stopBtn) {
                                                    stopBtn.style.setProperty('pointer-events', 'auto', 'important');
                                                    stopBtn.style.setProperty('cursor', 'pointer', 'important');
                                                    stopBtn.style.setProperty('opacity', '1', 'important');
                                                }
                                                
                                                if (runningTimer && runningTimer.style.display !== 'none') {
                                                    // Attendance already started - disable start button, enable stop button
                                                    if (startBtn) {
                                                        startBtn.disabled = true;
                                                        startBtn.setAttribute('disabled', 'disabled');
                                                        startBtn.classList.remove('btn-success');
                                                        startBtn.classList.add('btn-secondary');
                                                        startBtn.style.pointerEvents = 'none';
                                                        startBtn.style.cursor = 'not-allowed';
                                                    }
                                                    if (stopBtn) {
                                                        stopBtn.disabled = false;
                                                        stopBtn.removeAttribute('disabled');
                                                        stopBtn.style.setProperty('pointer-events', 'auto', 'important');
                                                        stopBtn.style.setProperty('cursor', 'pointer', 'important');
                                                        stopBtn.style.setProperty('opacity', '1', 'important');
                                                        console.log('Stop button enabled and ready');
                                                    }
                                                } else {
                                                    // Attendance not started - enable start button, disable stop button
                                                    if (startBtn) {
                                                        startBtn.disabled = false;
                                                        startBtn.removeAttribute('disabled');
                                                        startBtn.classList.remove('btn-secondary');
                                                        startBtn.classList.add('btn-success');
                                                        startBtn.style.pointerEvents = 'auto';
                                                        startBtn.style.cursor = 'pointer';
                                                        console.log('Start button enabled and ready');
                                                    }
                                                    if (stopBtn) {
                                                        stopBtn.disabled = true;
                                                        stopBtn.setAttribute('disabled', 'disabled');
                                                        stopBtn.style.pointerEvents = 'none';
                                                        stopBtn.style.cursor = 'not-allowed';
                                                    }
                                                }
                                            }
                                        } else {
                                            // Outside range - show warning and hide buttons
                                            if (statusAlert && statusMessage) {
                                                statusAlert.className = 'alert alert-warning';
                                                statusMessage.innerHTML = `<strong>⚠️ You are outside the office range!</strong><br>You are ${Math.round(distance)} meters away to the <strong>${direction}</strong>. Please come within ${range} meters to mark attendance.`;
                                            }
                                            
                                            // Hide manager employee selection when outside range
                                            const managerEmployeeSelection = document.getElementById('managerEmployeeSelection');
                                            if (managerEmployeeSelection) {
                                                managerEmployeeSelection.style.display = 'none';
                                            }
                                            
                                            // Hide manager attendance buttons
                                            const managerAttendanceButtons = document.getElementById('managerAttendanceButtons');
                                            if (managerAttendanceButtons) {
                                                managerAttendanceButtons.style.display = 'none';
                                            }
                                            
                                                                                                            // Attendance buttons removed
                                        }
                                        
                                        btn.disabled = false;
                                        btn.innerHTML = originalHTML;
                                    },
                                    function(error) {
                                        let errorMsg = '';
                                        if (error.code === 1) {
                                            errorMsg = 'Location access denied. Please allow location access in browser settings.';
                                        } else if (error.code === 2) {
                                            errorMsg = 'Location unavailable. Please ensure location services are enabled.';
                                        } else if (error.code === 3) {
                                            errorMsg = 'Request timeout. Please check your internet connection and try again.';
                                        } else {
                                            errorMsg = 'Unable to retrieve location. Please try again.';
                                        }
                                        
                                        if (statusDiv && statusAlert && statusMessage) {
                                            statusDiv.style.display = 'block';
                                            statusAlert.className = 'alert alert-danger';
                                            statusMessage.innerHTML = '<strong>❌ Error:</strong> ' + errorMsg;
                                        }
                                        if (locationDetails) {
                                            locationDetails.innerHTML = '';
                                        }
                                        // Attendance buttons removed
                                        
                                        btn.disabled = false;
                                        btn.innerHTML = originalHTML;
                                    },
                                    geoOptions
                                );
                            });
                            }
                            
                            // Initialize all event listeners when DOM is ready
                            console.log('🚀 Initializing employee location event listeners...');
                            console.log('🚀 Document ready state:', document.readyState);
                            console.log('🚀 employeeLocationSelect exists:', !!document.getElementById('employeeLocationSelect'));
                            
                            function initializeEmployeeLocationListeners() {
                                console.log('🚀 Calling setupEmployeeLocationSelection...');
                                setupEmployeeLocationSelection();
                                setupEmployeeSubLocationSelection();
                                setupEmployeeDeviceSelection();
                                setupEmployeeGetCurrentLocation();
                            }
                            
                            if (document.readyState === 'loading') {
                                console.log('🚀 DOM is loading, waiting for DOMContentLoaded...');
                                document.addEventListener('DOMContentLoaded', function() {
                                    console.log('🚀 DOMContentLoaded fired, initializing listeners...');
                                    initializeEmployeeLocationListeners();
                                });
                            } else {
                                // DOM already loaded
                                console.log('🚀 DOM already loaded, initializing listeners immediately...');
                                initializeEmployeeLocationListeners();
                            }
                            
                            // Also try after a delay as fallback
                            setTimeout(function() {
                                console.log('🚀 Fallback timeout: Checking if listeners are attached...');
                                const employeeLocationSelect = document.getElementById('employeeLocationSelect');
                                if (employeeLocationSelect) {
                                    console.log('🚀 Element found, ensuring listener is attached...');
                                    // Check if listener is already attached by trying to trigger change
                                    if (!employeeLocationSelect.hasAttribute('data-listener-attached')) {
                                        console.log('🚀 Listener not attached, re-initializing...');
                                        initializeEmployeeLocationListeners();
                                    }
                                }
                            }, 1000);
                        </script>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card shadow">
                <div class="card-header">
                    <h6 class="mb-0">Recent Attendance</h6>
                </div>
                <div class="card-body">
                    <?php if($recentAttendances->count() > 0): ?>
                        <div class="list-group list-group-flush">
                            <?php $__currentLoopData = $recentAttendances; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $attendance): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <div class="list-group-item px-0">
                                    <div class="d-flex justify-content-between align-items-start">
                                        <div>
                                            <strong><?php echo e($attendance->date->format('M d, Y')); ?></strong>
                                            <div class="small text-muted">
                                                <?php if($attendance->is_leave): ?>
                                                    <span class="text-warning">
                                                        <i class="fas fa-calendar-times me-1"></i>
                                                        <?php echo e($leaveTypes[$attendance->leave_type] ?? ucfirst($attendance->leave_type)); ?>

                                                    </span>
                                                <?php else: ?>
                                                    <?php if($attendance->start_time): ?>
                                                        Start: <?php echo e(Carbon\Carbon::parse($attendance->date->format('Y-m-d') . ' ' . $attendance->start_time, 'Asia/Kolkata')->format('h:i A')); ?>

                                                    <?php endif; ?>
                                                    <?php if($attendance->end_time): ?>
                                                        | End: <?php echo e(Carbon\Carbon::parse($attendance->date->format('Y-m-d') . ' ' . $attendance->end_time, 'Asia/Kolkata')->format('h:i A')); ?>

                                                    <?php endif; ?>
                                                <?php endif; ?>
                                            </div>
                                        </div>
                                        <span class="badge bg-<?php echo e($attendance->status === 'approved' ? 'success' : ($attendance->status === 'rejected' ? 'danger' : 'warning')); ?>">
                                            <?php echo e(ucfirst($attendance->status)); ?>

                                        </span>
                                    </div>
                                </div>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </div>
                    <?php else: ?>
                        <p class="text-muted text-center py-3">No recent attendance records.</p>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
// ===== TEST: Script Loading Check =====
try {
    console.log('=== DAILY ATTENDANCE SCRIPT STARTED ===');
    console.log('Script loaded at:', new Date().toISOString());
    console.log('Window location:', window.location.href);
    
    // Force an alert to verify script is running (remove after testing)
    // alert('Script is loading! Check console for details.');
} catch(e) {
    console.error('Error in script initialization:', e);
    alert('JavaScript Error: ' + e.message);
}

let timerInterval = null;
let startTime = null;



<?php if($approvedLeave): ?>
    // Disable toggle button if on approved leave
    const toggleBtn = document.getElementById('attendanceToggleBtn');
    if (toggleBtn) {
        toggleBtn.disabled = true;
        toggleBtn.style.display = 'none';
    }
    // Hide attendance buttons container
    const attendanceButtonsContainer = document.getElementById('attendanceButtons');
    if (attendanceButtonsContainer) {
        attendanceButtonsContainer.style.display = 'none';
        attendanceButtonsContainer.style.setProperty('display', 'none', 'important');
    }
<?php else: ?>
    <?php if($todayAttendance && $todayAttendance->start_time && !$todayAttendance->end_time): ?>
    // If attendance is started but not stopped, start the timer
    // Convert Asia/Kolkata time to local time for JavaScript
    <?php
        $startDateTime = Carbon\Carbon::parse($todayAttendance->date->format('Y-m-d') . ' ' . $todayAttendance->start_time, 'Asia/Kolkata');
    ?>
    startTime = new Date('<?php echo e($startDateTime->toIso8601String()); ?>');
    updateTimer();
    timerInterval = setInterval(updateTimer, 1000);
    document.getElementById('runningTimer').style.display = 'block';
        
        // Update server-side state flag
        isAttendanceRunningFromServer = true;
        
        // Keep buttons hidden initially - will show after location check
        // But prepare the button state for when it is shown
        const attendanceButtonsContainer = document.getElementById('attendanceButtons');
        if (attendanceButtonsContainer) {
            // Keep hidden - will show after location verification
            attendanceButtonsContainer.style.display = 'none';
            attendanceButtonsContainer.style.setProperty('display', 'none', 'important');
        }
        
        // Prepare toggle button - will be converted to Stop button after location check
        const toggleBtn = document.getElementById('attendanceToggleBtn');
        if (toggleBtn) {
            // Will be converted to Stop button after location check
            toggleBtn.setAttribute('data-attendance-state', 'running');
        }
        
        // Update start time display
        const startTimeElement = document.getElementById('startTimeDisplay');
        if (startTimeElement) {
            const startTimeStr = '<?php echo e(Carbon\Carbon::parse($todayAttendance->date->format("Y-m-d") . " " . $todayAttendance->start_time, "Asia/Kolkata")->format("h:i:s A")); ?>';
            startTimeElement.textContent = startTimeStr;
        }
        
        // Show a message that attendance is running
        console.log('Attendance is running. Button will be converted to Stop button after location check.');
    <?php endif; ?>
<?php endif; ?>

function updateTimer() {
    if (!startTime) return;
    
    const now = new Date();
    const diff = Math.floor((now - startTime) / 1000);
    
    const hours = Math.floor(diff / 3600);
    const minutes = Math.floor((diff % 3600) / 60);
    const seconds = diff % 60;
    
    document.getElementById('timerDisplay').textContent = 
        String(hours).padStart(2, '0') + ':' + 
        String(minutes).padStart(2, '0') + ':' + 
        String(seconds).padStart(2, '0');
}

// Get current location using browser geolocation API
function getCurrentLocation() {
    return new Promise((resolve, reject) => {
        if (!navigator.geolocation) {
            reject(new Error('Geolocation is not supported by your browser. Please use a modern browser.'));
            return;
        }
        
        navigator.geolocation.getCurrentPosition(
            (position) => {
                resolve({
                    latitude: position.coords.latitude,
                    longitude: position.coords.longitude,
                    accuracy: position.coords.accuracy
                });
            },
            (error) => {
                let errorMessage = 'Unable to retrieve your location. ';
                switch(error.code) {
                    case error.PERMISSION_DENIED:
                        errorMessage += 'Location access denied. Please enable location permissions in your browser settings and refresh the page.';
                        break;
                    case error.POSITION_UNAVAILABLE:
                        errorMessage += 'Location information is unavailable. Please ensure GPS/Location services are enabled or try using WiFi connection.';
                        break;
                    case error.TIMEOUT:
                        errorMessage += 'Location request timed out. Please check your internet connection and try again. You can also manually enter coordinates from Google Maps.';
                        break;
                    default:
                        errorMessage += 'An unknown error occurred. Please try again or manually enter coordinates.';
                        break;
                }
                reject(new Error(errorMessage));
            },
            {
                enableHighAccuracy: false, // Changed to false for faster, more reliable results
                timeout: 30000, // Increased to 30 seconds
                maximumAge: 300000 // Accept cached location up to 5 minutes old
            }
        );
    });
}

// Open Google Maps in new tab
function openGoogleMaps() {
    window.open('https://www.google.com/maps', '_blank');
    showAlert('Google Maps खोल दिया गया है. Office location पर right-click करके coordinates copy करें.', 'info');
}

// Old function removed - now using event listener in the script section above


// Calculate distance between two coordinates using Haversine formula
function calculateDistance(lat1, lon1, lat2, lon2) {
    const R = 6371000; // Earth's radius in meters
    const dLat = (lat2 - lat1) * Math.PI / 180;
    const dLon = (lon2 - lon1) * Math.PI / 180;
    const a = 
        Math.sin(dLat / 2) * Math.sin(dLat / 2) +
        Math.cos(lat1 * Math.PI / 180) * Math.cos(lat2 * Math.PI / 180) *
        Math.sin(dLon / 2) * Math.sin(dLon / 2);
    const c = 2 * Math.atan2(Math.sqrt(a), Math.sqrt(1 - a));
    return R * c; // Distance in meters
}

// Initialize location buttons - Try multiple methods to ensure buttons are found
function initializeLocationButtons() {
    console.log('=== INITIALIZING LOCATION BUTTONS FUNCTION CALLED ===');
    console.log('Document ready state:', document.readyState);
    console.log('Current URL:', window.location.href);
    
    // Check if buttons exist
    const getCurrentLocationBtn = document.getElementById('getCurrentLocationBtn');
    const saveLocationBtnCheck = document.getElementById('saveLocationBtn');
    
    console.log('Button check results:', {
        getCurrentLocationBtn: getCurrentLocationBtn ? 'FOUND ✅' : 'NOT FOUND ❌',
        saveLocationBtn: saveLocationBtnCheck ? 'FOUND ✅' : 'NOT FOUND ❌'
    });
    
    // Get Current Location Button
    if (getCurrentLocationBtn) {
        console.log('✅ Get Current Location button found! Attaching listener...');
        
        // Remove any existing listeners by cloning the button
        const newBtn = getCurrentLocationBtn.cloneNode(true);
        getCurrentLocationBtn.parentNode.replaceChild(newBtn, getCurrentLocationBtn);
        
        newBtn.addEventListener('click', function(e) {
            e.preventDefault();
            e.stopPropagation();
            
            console.log('Get Current Location button clicked!');
            
            const btn = this;
            btn.disabled = true;
            const originalHTML = btn.innerHTML;
            btn.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i> Getting Location...';
            
            getCurrentLocation()
                .then(location => {
                    console.log('Location retrieved:', location);
                    const latInput = document.getElementById('officeLatitude');
                    const lngInput = document.getElementById('officeLongitude');
                    
                    if (latInput && lngInput) {
                        latInput.value = location.latitude.toFixed(8);
                        lngInput.value = location.longitude.toFixed(8);
                        alert('Location retrieved successfully!\nLatitude: ' + location.latitude.toFixed(6) + '\nLongitude: ' + location.longitude.toFixed(6));
                        if (typeof showAlert === 'function') {
                            showAlert('Location retrieved successfully! Latitude: ' + location.latitude.toFixed(6) + ', Longitude: ' + location.longitude.toFixed(6), 'success');
                        }
                    } else {
                        console.error('Input fields not found');
                        alert('Error: Could not find latitude/longitude input fields.');
                    }
                    btn.disabled = false;
                    btn.innerHTML = originalHTML;
                })
                .catch(error => {
                    console.error('Geolocation error:', error);
                    alert('Error: ' + error.message);
                    if (typeof showAlert === 'function') {
                        showAlert(error.message, 'danger');
                    }
                    btn.disabled = false;
                    btn.innerHTML = originalHTML;
                });
        });
    } else {
        console.warn('Get Current Location button not found');
    }

    // Save Location Settings Button
    const saveLocationBtn2 = document.getElementById('saveLocationBtn');
    if (saveLocationBtn2) {
        console.log('Save Location button found!');
        
        // Remove any existing listeners
        const newSaveBtn = saveLocationBtn2.cloneNode(true);
        saveLocationBtn2.parentNode.replaceChild(newSaveBtn, saveLocationBtn2);
        
        newSaveBtn.addEventListener('click', function(e) {
            e.preventDefault();
            e.stopPropagation();
            
            console.log('Save Location button clicked!');
            
            const latitude = parseFloat(document.getElementById('officeLatitude').value);
            const longitude = parseFloat(document.getElementById('officeLongitude').value);
            const geofenceRange = parseInt(document.getElementById('geofenceRange').value);
            
            if (!latitude || !longitude || isNaN(latitude) || isNaN(longitude)) {
                alert('Please enter valid latitude and longitude.');
                if (typeof showAlert === 'function') {
                    showAlert('Please enter valid latitude and longitude.', 'danger');
                }
                return;
            }
            
            if (latitude < -90 || latitude > 90 || longitude < -180 || longitude > 180) {
                alert('Invalid latitude or longitude values.');
                if (typeof showAlert === 'function') {
                    showAlert('Invalid latitude or longitude values.', 'danger');
                }
                return;
            }
            
            <?php if($employeeLocation): ?>
                console.log('Saving location settings...', {latitude, longitude, geofenceRange});
                
                fetch('<?php echo e(route("locations.update", $employeeLocation->id)); ?>', {
                    method: 'PUT',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '<?php echo e(csrf_token()); ?>',
                        'Accept': 'application/json'
                    },
                    body: JSON.stringify({
                        latitude: latitude,
                        longitude: longitude,
                        geofence_range: geofenceRange
                    })
                })
                .then(response => {
                    console.log('Response status:', response.status);
                    if (!response.ok) {
                        return response.text().then(text => {
                            try {
                                return JSON.parse(text);
                            } catch {
                                throw new Error(text || 'Server error');
                            }
                        });
                    }
                    return response.json();
                })
                .then(data => {
                    console.log('Response data:', data);
                    if (data.success) {
                        alert('Location settings saved successfully!');
                        if (typeof showAlert === 'function') {
                            showAlert('Location settings saved successfully!', 'success');
                        }
                        setTimeout(() => window.location.reload(), 1500);
                    } else {
                        alert('Error: ' + (data.message || 'Failed to save location settings.'));
                        if (typeof showAlert === 'function') {
                            showAlert(data.message || 'Failed to save location settings.', 'danger');
                        }
                    }
                })
                .catch(error => {
                    console.error('Fetch error:', error);
                    alert('Error: ' + error.message);
                    if (typeof showAlert === 'function') {
                        showAlert('An error occurred while saving location settings: ' + error.message, 'danger');
                    }
                });
            <?php else: ?>
                alert('No location assigned to employee. Please contact HR.');
                if (typeof showAlert === 'function') {
                    showAlert('No location assigned to employee. Please contact HR.', 'warning');
                }
            <?php endif; ?>
        });
    } else {
        console.warn('Save Location button not found');
    }
}

// ===== INITIALIZE LOCATION BUTTONS =====
console.log('=== SETTING UP LOCATION BUTTONS INITIALIZATION ===');
console.log('Document ready state:', document.readyState);
console.log('Current buttons in DOM:', {
    getCurrentLocationBtn: !!document.getElementById('getCurrentLocationBtn'),
    saveLocationBtn: !!document.getElementById('saveLocationBtn')
});

// Try multiple initialization methods
function setupLocationButtons() {
    console.log('=== SETUP LOCATION BUTTONS CALLED ===');
    initializeLocationButtons();
}

// Method 1: If DOM is already ready
if (document.readyState === 'loading') {
    console.log('DOM is loading, waiting for DOMContentLoaded...');
    document.addEventListener('DOMContentLoaded', function() {
        console.log('✅ DOMContentLoaded event fired!');
        setupLocationButtons();
    });
} else {
    console.log('✅ DOM already loaded, initializing immediately...');
    setupLocationButtons();
}

// Method 2: Fallback timeout
setTimeout(function() {
    console.log('✅ Fallback timeout (500ms) fired!');
    setupLocationButtons();
}, 500);

// Method 3: Window load event
window.addEventListener('load', function() {
    console.log('✅ Window load event fired!');
    // Ensure attendance buttons are hidden by default until location check passes
    const attendanceButtonsContainer = document.getElementById('attendanceButtons');
    if (attendanceButtonsContainer) {
        attendanceButtonsContainer.style.display = 'none';
        attendanceButtonsContainer.style.setProperty('display', 'none', 'important');
    }
    setupLocationButtons();
});

// Method 4: Additional fallback
setTimeout(function() {
    console.log('✅ Additional fallback timeout (2000ms) fired!');
    setupLocationButtons();
}, 2000);

// Use event delegation on the buttons container - this will work even when buttons are dynamically shown/hidden
function setupAttendanceButtonListeners() {
    const attendanceButtonsContainer = document.getElementById('attendanceButtons');
    if (attendanceButtonsContainer) {
        // Remove any existing listener by cloning the container (to avoid duplicate listeners)
        const hasListener = attendanceButtonsContainer.hasAttribute('data-listener-attached');
        if (!hasListener) {
            attendanceButtonsContainer.setAttribute('data-listener-attached', 'true');
            console.log('Setting up event delegation on attendance buttons container');
            attendanceButtonsContainer.addEventListener('click', function(e) {
        const target = e.target;
        console.log('Container clicked, target:', target, 'target.id:', target.id, 'target.tagName:', target.tagName);
        
        // Check if toggle button was clicked (including clicks on icons/text inside button)
        let clickedToggleBtn = null;
        if (target && target.id === 'attendanceToggleBtn') {
            clickedToggleBtn = target;
            console.log('Direct toggle button click detected');
        } else if (target && target.closest) {
            clickedToggleBtn = target.closest('#attendanceToggleBtn');
            if (clickedToggleBtn) {
                console.log('Toggle button found via closest:', clickedToggleBtn);
            }
        }
        
        if (clickedToggleBtn) {
            // Check button state - if running, it's a stop action, otherwise it's a start action
            const attendanceState = clickedToggleBtn.getAttribute('data-attendance-state');
            const isRunning = attendanceState === 'running' || 
                             clickedToggleBtn.classList.contains('btn-danger') ||
                             clickedToggleBtn.innerHTML.includes('Stop');
            
            if (isRunning) {
                // Stop attendance
                console.log('Stop attendance requested');
                e.preventDefault();
                e.stopPropagation();
                
                if (clickedToggleBtn.disabled) {
                    console.log('Toggle button is disabled, ignoring click');
                    return;
                }
                
                const btn = clickedToggleBtn;
                
                // Get office location and range
                const officeLatInput = document.getElementById('employeeOfficeLatitude');
                const officeLngInput = document.getElementById('employeeOfficeLongitude');
                const rangeInput = document.getElementById('employeeGeofenceRange');
                
                if (!officeLatInput || !officeLngInput || !rangeInput) {
                    if (typeof safeShowAlert === 'function') {
                        safeShowAlert('Please select location, sub-location, and device first.', 'warning');
                    } else if (typeof showAlert === 'function') {
                        showAlert('Please select location, sub-location, and device first.', 'warning');
                    } else {
                        alert('Please select location, sub-location, and device first.');
                    }
                    return;
                }
                
                const officeLat = parseFloat(officeLatInput.value);
                const officeLng = parseFloat(officeLngInput.value);
                const range = parseInt(rangeInput.value);
                
                if (!officeLat || !officeLng || isNaN(officeLat) || isNaN(officeLng) || isNaN(range)) {
                    if (typeof safeShowAlert === 'function') {
                        safeShowAlert('Geofence settings are not configured for selected sub-location. Please contact HR.', 'warning');
                    } else if (typeof showAlert === 'function') {
                        showAlert('Geofence settings are not configured for selected sub-location. Please contact HR.', 'warning');
                    } else {
                        alert('Geofence settings are not configured for selected sub-location. Please contact HR.');
                    }
                    return;
                }
                
                // Get employee's current location
                if (officeLat && officeLng) {
                    getCurrentLocation()
                        .then(employeeLocation => {
                            const distance = calculateDistance(officeLat, officeLng, employeeLocation.latitude, employeeLocation.longitude);
                            
                            if (distance > range) {
                                if (typeof safeShowAlert === 'function') {
                                    safeShowAlert(`You are ${Math.round(distance)} meters away from the office. Please be within ${range} meters to stop attendance.`, 'danger');
                                } else if (typeof showAlert === 'function') {
                                    showAlert(`You are ${Math.round(distance)} meters away from the office. Please be within ${range} meters to stop attendance.`, 'danger');
                                } else {
                                    alert(`You are ${Math.round(distance)} meters away from the office. Please be within ${range} meters to stop attendance.`);
                                }
                                return;
                            }
                            
                            // Check if employees are selected for manager attendance marking
                            const managerSection = document.getElementById('managerEmployeeSelection');
                            let selectedEmployeeIds = [];
                            
                            if (managerSection && managerSection.style.display !== 'none' && managerSection.style.display !== '') {
                                const checkedBoxes = document.querySelectorAll('.managed-employee-checkbox:checked');
                                selectedEmployeeIds = Array.from(checkedBoxes)
                                    .map(cb => parseInt(cb.value))
                                    .filter(id => !isNaN(id) && id > 0);
                            }
                            
                            const employeeIdsToPass = selectedEmployeeIds.length > 0 ? selectedEmployeeIds : null;
                            
                            stopAttendanceRequest(employeeLocation.latitude, employeeLocation.longitude, btn, employeeIdsToPass);
                        })
                        .catch(error => {
                            if (typeof safeShowAlert === 'function') {
                                safeShowAlert(error.message, 'danger');
                            } else if (typeof showAlert === 'function') {
                                showAlert(error.message, 'danger');
                            } else {
                                alert(error.message);
                            }
                        });
                } else {
                    const managerSection = document.getElementById('managerEmployeeSelection');
                    let selectedEmployeeIds = [];
                    
                    if (managerSection && managerSection.style.display !== 'none' && managerSection.style.display !== '') {
                        const checkedBoxes = document.querySelectorAll('.managed-employee-checkbox:checked');
                        selectedEmployeeIds = Array.from(checkedBoxes)
                            .map(cb => parseInt(cb.value))
                            .filter(id => !isNaN(id) && id > 0);
                    }
                    
                    const employeeIdsToPass = selectedEmployeeIds.length > 0 ? selectedEmployeeIds : null;
                    
                    stopAttendanceRequest(null, null, btn, employeeIdsToPass);
                }
                return;
            }
            
            // Start attendance
            console.log('Start attendance requested');
            e.preventDefault();
            e.stopPropagation();
            console.log('Start button clicked via delegation!', clickedStartBtn);
            
            if (!clickedStartBtn || clickedStartBtn.disabled) {
                console.log('Start button is disabled or not found, ignoring click');
                return;
            }
            
            const btn = clickedStartBtn;
            
            // Get office location and range from the same inputs used by "Get Current Location" button
            const officeLatInput = document.getElementById('employeeOfficeLatitude');
            const officeLngInput = document.getElementById('employeeOfficeLongitude');
            const rangeInput = document.getElementById('employeeGeofenceRange');
            
            if (!officeLatInput || !officeLngInput || !rangeInput) {
                if (typeof safeShowAlert === 'function') {
                    safeShowAlert('Please select location, sub-location, and device first.', 'warning');
                } else if (typeof showAlert === 'function') {
                    showAlert('Please select location, sub-location, and device first.', 'warning');
                } else {
                    alert('Please select location, sub-location, and device first.');
                }
                return;
            }
            
            const officeLat = parseFloat(officeLatInput.value);
            const officeLng = parseFloat(officeLngInput.value);
            const range = parseInt(rangeInput.value);
            
            if (!officeLat || !officeLng || isNaN(officeLat) || isNaN(officeLng) || isNaN(range)) {
                if (typeof safeShowAlert === 'function') {
                    safeShowAlert('Geofence settings are not configured for selected sub-location. Please contact HR.', 'warning');
                } else if (typeof showAlert === 'function') {
                    showAlert('Geofence settings are not configured for selected sub-location. Please contact HR.', 'warning');
                } else {
                    alert('Geofence settings are not configured for selected sub-location. Please contact HR.');
                }
                return;
            }
            
            // Check if geolocation is configured
            if (officeLat && officeLng) {
                // Get employee's current location
                getCurrentLocation()
                    .then(employeeLocation => {
                        // Calculate distance
                        const distance = calculateDistance(officeLat, officeLng, employeeLocation.latitude, employeeLocation.longitude);
                        
                        if (distance > range) {
                            if (typeof safeShowAlert === 'function') {
                                safeShowAlert(`You are ${Math.round(distance)} meters away from the office. Please be within ${range} meters to mark attendance.`, 'danger');
                            } else if (typeof showAlert === 'function') {
                                showAlert(`You are ${Math.round(distance)} meters away from the office. Please be within ${range} meters to mark attendance.`, 'danger');
                            } else {
                                alert(`You are ${Math.round(distance)} meters away from the office. Please be within ${range} meters to mark attendance.`);
                            }
                            return;
                        }
                        
                        // Check if employees are selected for manager attendance marking
                        // Only check for managed-employee-checkbox (not employee-checkbox)
                        const managerSection = document.getElementById('managerEmployeeSelection');
                        let selectedEmployeeIds = [];
                        
                        // Only check for managed employees if manager section exists AND is visible
                        if (managerSection && managerSection.style.display !== 'none' && managerSection.style.display !== '') {
                            const checkedBoxes = document.querySelectorAll('.managed-employee-checkbox:checked');
                            selectedEmployeeIds = Array.from(checkedBoxes)
                                .map(cb => {
                                    const val = parseInt(cb.value);
                                    console.log('📋 Manager Start - Checkbox:', cb.id, 'value:', cb.value, 'parsed:', val);
                                    return val;
                                })
                                .filter(id => !isNaN(id) && id > 0);
                        }
                        
                        // If no employees selected, pass null instead of empty array to ensure individual method is used
                        const employeeIdsToPass = selectedEmployeeIds.length > 0 ? selectedEmployeeIds : null;
                        
                        console.log('✅ Regular Start button - Selected Employee IDs:', selectedEmployeeIds);
                        console.log('✅ Regular Start button - Count:', selectedEmployeeIds.length);
                        console.log('✅ Regular Start button - Passing to function:', employeeIdsToPass);
                        
                        // Proceed with attendance start (pass selected employees if any, otherwise null)
                        startAttendanceRequest(employeeLocation.latitude, employeeLocation.longitude, btn, employeeIdsToPass);
                    })
                    .catch(error => {
                        if (typeof safeShowAlert === 'function') {
                            safeShowAlert(error.message, 'danger');
                        } else if (typeof showAlert === 'function') {
                            showAlert(error.message, 'danger');
                        } else {
                            alert(error.message);
                        }
                    });
            } else {
                // If geolocation not configured, proceed without validation
                // Check if employees are selected for manager attendance marking
                // Only check for managed-employee-checkbox (not employee-checkbox)
                const managerSection = document.getElementById('managerEmployeeSelection');
                let selectedEmployeeIds = [];
                
                // Only check for managed employees if manager section exists AND is visible
                if (managerSection && managerSection.style.display !== 'none' && managerSection.style.display !== '') {
                    const checkedBoxes = document.querySelectorAll('.managed-employee-checkbox:checked');
                    selectedEmployeeIds = Array.from(checkedBoxes)
                        .map(cb => parseInt(cb.value))
                        .filter(id => !isNaN(id) && id > 0);
                }
                
                // If no employees selected, pass null instead of empty array to ensure individual method is used
                const employeeIdsToPass = selectedEmployeeIds.length > 0 ? selectedEmployeeIds : null;
                
                console.log('✅ Regular Start button (no location) - Selected Employee IDs:', selectedEmployeeIds);
                console.log('✅ Regular Start button (no location) - Count:', selectedEmployeeIds.length);
                console.log('✅ Regular Start button (no location) - Passing to function:', employeeIdsToPass);
                
                startAttendanceRequest(null, null, btn, employeeIdsToPass);
            }
        }
            });
            console.log('Event delegation attached to attendance buttons container');
        }
    } else {
        console.warn('Attendance buttons container not found');
    }
}

// Setup listeners when DOM is ready
if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', setupAttendanceButtonListeners);
} else {
    setupAttendanceButtonListeners();
}

// Also try after a delay to ensure container exists
setTimeout(setupAttendanceButtonListeners, 500);

function startAttendanceRequest(latitude, longitude, buttonElement, employeeIdsParam = null) {
    console.log('startAttendanceRequest called with:', { latitude, longitude, employeeIdsParam, employeeIdsParamType: typeof employeeIdsParam, isArray: Array.isArray(employeeIdsParam) });
    
    // Get sub_location_id from selected sub-location
    const subLocationSelect = document.getElementById('employeeSubLocationSelect');
    const subLocationId = subLocationSelect ? subLocationSelect.value : null;
    
    // Check if user is actually a manager by checking if managed employees exist in DOM
    const managedEmployeeCheckboxes = document.querySelectorAll('.managed-employee-checkbox');
    const hasManagedEmployees = managedEmployeeCheckboxes.length > 0;
    const isManager = hasManagedEmployees;
    
    console.log('👤 Manager Check:', {
        managedEmployeesCount: managedEmployeeCheckboxes.length,
        hasManagedEmployees: hasManagedEmployees,
        isManager: isManager
    });
    
    // Check if employees are selected for manager attendance marking (from checkboxes)
    // Use provided parameter or get from checkboxes
    let selectedEmployeeIds = [];
    
    // Only proceed with bulk method logic if user is actually a manager
    if (isManager) {
        // First check if parameter was provided and is valid (not null, not empty array)
        if (employeeIdsParam !== null && 
            employeeIdsParam !== undefined && 
            Array.isArray(employeeIdsParam) && 
            employeeIdsParam.length > 0) {
            selectedEmployeeIds = employeeIdsParam.filter(id => !isNaN(id) && id > 0);
            console.log('✅ Using employeeIdsParam:', selectedEmployeeIds);
        } else {
            // If not provided as parameter, check checkboxes
            // Only check for managed-employee-checkbox (not employee-checkbox)
            const employeeCheckboxes = document.querySelectorAll('.managed-employee-checkbox:checked');
            console.log('🔍 Found checked managed employee checkboxes:', employeeCheckboxes.length);
            employeeCheckboxes.forEach(function(checkbox) {
                const empId = parseInt(checkbox.value);
                console.log('📋 Checkbox value:', checkbox.value, 'parsed:', empId);
                if (!isNaN(empId) && empId > 0) {
                    selectedEmployeeIds.push(empId);
                }
            });
        }
        console.log('✅ Selected from checkboxes:', selectedEmployeeIds);
    } else {
        // Regular employee - FORCE individual method, ignore any employeeIdsParam
        selectedEmployeeIds = [];
        console.log('✅ Regular employee - FORCING individual method, ignoring any employee IDs');
        console.log('⚠️ employeeIdsParam was:', employeeIdsParam, 'but will be ignored for regular employee');
    }
    
    console.log('🎯 Final selectedEmployeeIds:', selectedEmployeeIds);
    console.log('📊 selectedEmployeeIds.length:', selectedEmployeeIds.length);
    console.log('👤 Final Is Manager:', isManager);
    
    // CRITICAL: Only use bulk method if:
    // 1. User is actually a manager (verified by DOM check)
    // 2. Employees are actually selected (length > 0)
    if (isManager && selectedEmployeeIds.length > 0) {
        console.log('Using bulk start method for employees:', selectedEmployeeIds);
        fetch('<?php echo e(route("hr.attendance.bulk-start")); ?>', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '<?php echo e(csrf_token()); ?>',
                'Accept': 'application/json'
            },
            body: JSON.stringify({
                employee_ids: selectedEmployeeIds,
                latitude: latitude,
                longitude: longitude,
                sub_location_id: subLocationId
            })
        })
        .then(response => {
            if (!response.ok) {
                return response.text().then(text => {
                    try {
                        return JSON.parse(text);
                    } catch {
                        throw new Error(text || 'Server error');
                    }
                });
            }
            return response.json();
        })
        .then(data => {
            console.log('✅✅✅ Bulk start response data:', JSON.stringify(data, null, 2));
            console.log('✅✅✅ Bulk start success:', data.success);
            console.log('✅✅✅ Bulk start count:', data.count);
            console.log('✅✅✅ Bulk start errors:', data.errors);
            if (data.success) {
                // Re-enable button
                if (buttonElement) {
                    buttonElement.disabled = false;
                    if (buttonElement.id === 'managerStartBtn') {
                        buttonElement.innerHTML = '<i class="fas fa-play me-2"></i> Start Attendance';
                    } else {
                        buttonElement.innerHTML = '<i class="fas fa-play me-2"></i> Start';
                    }
                }
                
                let message = data.message || `Attendance started for ${data.count || selectedEmployeeIds.length} employee(s).`;
                if (data.errors && data.errors.length > 0) {
                    message += '\nErrors: ' + data.errors.join(', ');
                }
                
                alert(message);
                
                // Refresh page after alert
                setTimeout(() => {
                    window.location.reload();
                }, 100);
            } else {
                let errorMsg = data.error || data.message || 'Failed to start attendance';
                if (data.errors && data.errors.length > 0) {
                    errorMsg += '\nErrors: ' + data.errors.join(', ');
                }
                
                if (typeof safeShowAlert === 'function') {
                    safeShowAlert(errorMsg, 'danger');
                } else if (typeof showAlert === 'function') {
                    showAlert(errorMsg, 'danger');
                } else {
                    alert(errorMsg);
                }
            }
        })
        .catch(error => {
            console.error('Error:', error);
            if (typeof safeShowAlert === 'function') {
                safeShowAlert(error.message || 'An error occurred. Please try again.', 'danger');
            } else if (typeof showAlert === 'function') {
                showAlert(error.message || 'An error occurred. Please try again.', 'danger');
            } else {
                alert(error.message || 'An error occurred. Please try again.');
            }
        });
        return;
    }
    
    // Otherwise, use regular method for logged-in employee
    fetch('<?php echo e(route("hr.attendance.start")); ?>', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': '<?php echo e(csrf_token()); ?>',
            'Accept': 'application/json'
        },
        body: JSON.stringify({
            latitude: latitude,
            longitude: longitude,
            sub_location_id: subLocationId
        })
    })
    .then(response => {
        if (!response.ok) {
            return response.text().then(text => {
                try {
                    return JSON.parse(text);
                } catch {
                    throw new Error(text || 'Server error');
                }
            });
        }
        return response.json();
    })
    .then(data => {
        if (data.success) {
            // Update button - convert start button to stop button
            const toggleBtn = buttonElement || document.getElementById('attendanceToggleBtn');
            if (toggleBtn) {
                // Convert to stop button
                toggleBtn.classList.remove('btn-success');
                toggleBtn.classList.add('btn-danger');
                toggleBtn.innerHTML = '<i class="fas fa-stop me-2"></i> Stop Attendance';
                toggleBtn.disabled = false;
                toggleBtn.setAttribute('data-attendance-state', 'running');
                console.log('✅ Button converted to Stop button');
            }
            
            // Show timer
            startTime = new Date();
            const runningTimer = document.getElementById('runningTimer');
            if (runningTimer) {
                runningTimer.style.display = 'block';
            }
            if (typeof timerInterval === 'undefined' || timerInterval === null) {
                timerInterval = setInterval(updateTimer, 1000);
            }
            
            // Update display
            const startTimeElement = document.getElementById('startTimeDisplay');
            if (startTimeElement) {
                const today = new Date().toISOString().split('T')[0];
                const startDateTime = new Date(today + 'T' + data.start_time);
                startTimeElement.textContent = 
                    startDateTime.toLocaleTimeString('en-US', { hour: '2-digit', minute: '2-digit', second: '2-digit', hour12: true });
            }
            
            // Show success alert
            alert('✅ Attendance started successfully!');
            
            // Refresh page after alert
            setTimeout(() => {
                window.location.reload();
            }, 100);
        } else {
            // Re-enable button on error
            if (buttonElement) {
                buttonElement.disabled = false;
                if (buttonElement.id === 'managerStartBtn') {
                    buttonElement.innerHTML = '<i class="fas fa-play me-2"></i> Start Attendance';
                } else {
                    buttonElement.innerHTML = '<i class="fas fa-play me-2"></i> Start';
                }
            }
            
            let errorMsg = data.error || data.message || 'Failed to start attendance';
            if (data.errors && data.errors.length > 0) {
                errorMsg += '\nErrors: ' + data.errors.join(', ');
            }
            
            if (typeof safeShowAlert === 'function') {
                safeShowAlert(errorMsg, 'danger');
            } else if (typeof showAlert === 'function') {
                showAlert(errorMsg, 'danger');
            } else {
                alert(errorMsg);
            }
        }
    })
    .catch(error => {
        console.error('Error:', error);
        if (typeof safeShowAlert === 'function') {
            safeShowAlert(error.message || 'An error occurred. Please try again.', 'danger');
        } else if (typeof showAlert === 'function') {
            showAlert(error.message || 'An error occurred. Please try again.', 'danger');
        } else {
            alert(error.message || 'An error occurred. Please try again.');
        }
    });
}

// Stop button event handling is now done via event delegation on attendanceButtonsContainer above

function stopAttendanceRequest(latitude, longitude, buttonElement, employeeIdsParam = null) {
    console.log('stopAttendanceRequest called with:', { latitude, longitude, employeeIdsParam, employeeIdsParamType: typeof employeeIdsParam, isArray: Array.isArray(employeeIdsParam) });
    
    // Get sub_location_id from selected sub-location
    const subLocationSelect = document.getElementById('employeeSubLocationSelect');
    const subLocationId = subLocationSelect ? subLocationSelect.value : null;
    
    // First check if manager section exists and is visible (user is a manager)
    const managerSection = document.getElementById('managerEmployeeSelection');
    const isManager = managerSection && 
                      managerSection.style.display !== 'none' && 
                      managerSection.style.display !== '' &&
                      window.getComputedStyle(managerSection).display !== 'none';
    
    console.log('👤 Stop - Manager Check:', {
        managerSectionExists: !!managerSection,
        displayStyle: managerSection ? managerSection.style.display : 'N/A',
        computedDisplay: managerSection ? window.getComputedStyle(managerSection).display : 'N/A',
        isManager: isManager
    });
    
    // Check if employees are selected for manager attendance marking (from checkboxes)
    // Use provided parameter or get from checkboxes
    let selectedEmployeeIds = [];
    
    // Only proceed with bulk method logic if user is actually a manager
    if (isManager) {
        // First check if parameter was provided and is valid (not null, not empty array)
        if (employeeIdsParam !== null && 
            employeeIdsParam !== undefined && 
            Array.isArray(employeeIdsParam) && 
            employeeIdsParam.length > 0) {
            selectedEmployeeIds = employeeIdsParam.filter(id => !isNaN(id) && id > 0);
            console.log('✅ Stop - Using employeeIdsParam:', selectedEmployeeIds);
        } else {
            // If not provided as parameter, check checkboxes
            // Only check for managed-employee-checkbox (not employee-checkbox)
            const employeeCheckboxes = document.querySelectorAll('.managed-employee-checkbox:checked');
            console.log('🔍 Stop - Found checked managed employee checkboxes:', employeeCheckboxes.length);
            employeeCheckboxes.forEach(function(checkbox) {
                const empId = parseInt(checkbox.value);
                if (!isNaN(empId) && empId > 0) {
                    selectedEmployeeIds.push(empId);
                }
            });
        }
        console.log('✅ Stop - Selected from checkboxes:', selectedEmployeeIds);
    } else {
        // Regular employee - FORCE individual method, ignore any employeeIdsParam
        selectedEmployeeIds = [];
        console.log('✅ Stop - Regular employee - FORCING individual method, ignoring any employee IDs');
        console.log('⚠️ Stop - employeeIdsParam was:', employeeIdsParam, 'but will be ignored for regular employee');
    }
    
    console.log('🎯 Stop - Final selectedEmployeeIds:', selectedEmployeeIds);
    console.log('📊 Stop - selectedEmployeeIds.length:', selectedEmployeeIds.length);
    console.log('👤 Stop - Final Is Manager:', isManager);
    
    // CRITICAL: Only use bulk method if:
    // 1. User is actually a manager (verified by DOM check)
    // 2. Employees are actually selected (length > 0)
    if (isManager && selectedEmployeeIds.length > 0) {
        console.log('Using bulk stop method for employees:', selectedEmployeeIds);
        fetch('<?php echo e(route("hr.attendance.bulk-stop")); ?>', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '<?php echo e(csrf_token()); ?>',
                'Accept': 'application/json'
            },
            body: JSON.stringify({
                employee_ids: selectedEmployeeIds,
                latitude: latitude,
                longitude: longitude,
                sub_location_id: subLocationId
            })
        })
        .then(response => {
            if (!response.ok) {
                return response.text().then(text => {
                    try {
                        return JSON.parse(text);
                    } catch {
                        throw new Error(text || 'Server error');
                    }
                });
            }
            return response.json();
        })
        .then(data => {
            console.log('Bulk Stop Attendance Response:', JSON.stringify(data, null, 2));
            
            if (data.success) {
                let message = data.message || `Attendance stopped for ${data.count} employee(s).`;
                
                if (data.ot_calculated) {
                    message += '\n\n✅ OT hours calculated and stored in database.';
                }
                
                if (data.errors && data.errors.length > 0) {
                    message += '\n\nErrors: ' + data.errors.join(', ');
                }
                
                // Simple alert message
                alert(message);
                
                // Reload page after a short delay to show updated attendance
                setTimeout(() => {
                    location.reload();
                }, 2000);
            } else {
                let errorMsg = data.error || data.message || 'Failed to stop attendance';
                if (data.errors && data.errors.length > 0) {
                    errorMsg += '\nErrors: ' + data.errors.join(', ');
                }
                
                if (typeof safeShowAlert === 'function') {
                    safeShowAlert(errorMsg, 'danger');
                } else if (typeof showAlert === 'function') {
                    showAlert(errorMsg, 'danger');
                } else {
                    alert(errorMsg);
                }
            }
        })
        .catch(error => {
            console.error('Error:', error);
            if (typeof safeShowAlert === 'function') {
                safeShowAlert(error.message || 'An error occurred. Please try again.', 'danger');
            } else if (typeof showAlert === 'function') {
                showAlert(error.message || 'An error occurred. Please try again.', 'danger');
            } else {
                alert(error.message || 'An error occurred. Please try again.');
            }
        });
        return;
    }
    
    // Otherwise, use regular method for logged-in employee
    fetch('<?php echo e(route("hr.attendance.stop")); ?>', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': '<?php echo e(csrf_token()); ?>',
            'Accept': 'application/json'
        },
        body: JSON.stringify({
            latitude: latitude,
            longitude: longitude,
            sub_location_id: subLocationId
        })
    })
    .then(response => {
        if (!response.ok) {
            return response.text().then(text => {
                try {
                    return JSON.parse(text);
                } catch {
                    throw new Error(text || 'Server error');
                }
            });
        }
        return response.json();
    })
    .then(data => {
        console.log('Stop Attendance Response:', JSON.stringify(data, null, 2));
        console.log('OT Info:', data.ot_info);
        
        if (data.success) {
            // Stop timer
            if (timerInterval) {
                clearInterval(timerInterval);
                timerInterval = null;
            }
            const runningTimer = document.getElementById('runningTimer');
            if (runningTimer) {
                runningTimer.style.display = 'none';
            }
            
            // Update button - convert stop button back to start button
            const toggleBtn = buttonElement || document.getElementById('attendanceToggleBtn');
            if (toggleBtn) {
                // Convert back to start button
                toggleBtn.classList.remove('btn-danger');
                toggleBtn.classList.add('btn-success');
                toggleBtn.innerHTML = '<i class="fas fa-play me-2"></i> Start Attendance';
                toggleBtn.disabled = false;
                toggleBtn.setAttribute('data-attendance-state', 'stopped');
                console.log('✅ Button converted back to Start button');
            }
            
            // Update display
            const endTimeElement = document.getElementById('endTimeDisplay');
            if (endTimeElement) {
                const today = new Date().toISOString().split('T')[0];
                const endDateTime = new Date(today + 'T' + data.end_time);
                endTimeElement.textContent = 
                    endDateTime.toLocaleTimeString('en-US', { hour: '2-digit', minute: '2-digit', second: '2-digit', hour12: true });
            }
            
            // Simple alert message
            let alertMessage = '✅ Attendance stopped successfully!';
            
            if (data.ot_info && data.ot_info.ot_calculated) {
                alertMessage += '\n\n✅ OT Hours: ' + data.ot_info.ot_hours + ' hours calculated and stored in database.';
            } else if (data.ot_info && !data.ot_info.ot_calculated) {
                alertMessage += '\n\nℹ️ No OT calculated (stop time is before working hours end).';
            }
            
            console.log('Final Alert Message:', alertMessage);
            
            // Show alert
            alert(alertMessage);
            
            // Reload attendance status if manager buttons exist
            if (document.getElementById('managerAttendanceButtons')) {
                setTimeout(() => {
                    if (typeof loadEmployeeAttendanceStatus === 'function') {
                        loadEmployeeAttendanceStatus();
                    }
                    if (typeof updateManagerButtons === 'function') {
                        updateManagerButtons();
                    }
                }, 500);
            } else {
                // Reload page to show updated attendance (for regular user)
                setTimeout(() => {
                    location.reload();
                }, 1000);
            }
        } else {
            if (typeof safeShowAlert === 'function') {
                safeShowAlert(data.error || data.message || 'Failed to stop attendance', 'danger');
            } else if (typeof showAlert === 'function') {
                showAlert(data.error || data.message || 'Failed to stop attendance', 'danger');
            } else {
                alert(data.error || data.message || 'Failed to stop attendance');
            }
        }
    })
    .catch(error => {
        console.error('Error:', error);
        if (typeof safeShowAlert === 'function') {
            safeShowAlert(error.message || 'An error occurred. Please try again.', 'danger');
        } else if (typeof showAlert === 'function') {
            showAlert(error.message || 'An error occurred. Please try again.', 'danger');
        } else {
            alert(error.message || 'An error occurred. Please try again.');
        }
    });
}

function showAlert(message, type) {
    const alertDiv = document.createElement('div');
    alertDiv.className = `alert alert-${type} alert-dismissible fade show`;
    alertDiv.innerHTML = `
        ${message}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    `;
    document.querySelector('.container-fluid').insertBefore(alertDiv, document.querySelector('.container-fluid').firstChild);
    
    setTimeout(() => {
        alertDiv.remove();
    }, 5000);
}
</script>
<?php $__env->stopSection(); ?>




<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\DigitalNeww\digitalnew\resources\views/hr/attendance/daily.blade.php ENDPATH**/ ?>