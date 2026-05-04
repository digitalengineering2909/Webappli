

<nav class="sidenav shadow-right sidenav-light">
                    <div class="sidenav-menu">
                        <div class="nav accordion" id="accordionSidenav">
                            <!-- Sidenav Menu Heading (Account)-->
                            <!-- * * Note: * * Visible only on and above the sm breakpoint-->
                            <div class="sidenav-menu-heading d-sm-none">Account</div>
                            <!-- Sidenav Link (Alerts)-->
                            <!-- * * Note: * * Visible only on and above the sm breakpoint-->
                            <a class="nav-link d-sm-none" href="#!">
                                <div class="nav-link-icon"><i data-feather="bell"></i></div>
                                Alerts
                                <span class="badge bg-warning-soft text-warning ms-auto">4 New!</span>
                            </a>
                            <!-- Sidenav Link (Messages)-->
                            <!-- * * Note: * * Visible only on and above the sm breakpoint-->
                            <a class="nav-link d-sm-none" href="#!">
                                <div class="nav-link-icon"><i data-feather="mail"></i></div>
                                Messages
                                <span class="badge bg-success-soft text-success ms-auto">2 New!</span>
                            </a>

                            
                            <!-- Sidenav Menu Heading (Core)-->
                            <div class="sidenav-menu-heading">
                                <img style="height:100px; width:100px; border-radius:50%;" src="/build/assets/images/dee.jpg">DEE 
                            </div>
                             <!-- Employee Portal Link -->
                            <!-- <?php if(auth()->guard()->check()): ?>
                            <a class="nav-link <?php echo e(request()->routeIs('employee.portal.*') ? 'active' : ''); ?>" href="<?php echo e(route('employee.portal.index')); ?>">
                                <div class="nav-link-icon"><i class="fas fa-user-circle"></i></div>
                                My Portal
                            </a>
                            <?php endif; ?> -->
                            

                           

                            <?php if(auth()->check() && auth()->user()->canAccessMenu('view_dashboard')): ?>
                            <a class="nav-link collapsed" href="javascript:void(0);" data-bs-toggle="collapse" data-bs-target="#collapseDashboards" aria-expanded="false" aria-controls="collapseDashboards">
                                <div class="nav-link-icon"><i data-feather="activity"></i></div>
                                Dashboards
                                <div class="sidenav-collapse-arrow"><i class="fas fa-angle-down"></i></div>
                            </a>
                            <?php endif; ?>
                            <div class="collapse" id="collapseDashboards" data-bs-parent="#accordionSidenav">
                                <nav class="sidenav-menu-nested nav accordion" id="accordionSidenavPages">
                                    <a class="nav-link" href="Home.html">
                                        Home
                                        <span class="badge bg-primary-soft text-primary ms-auto">Updated</span>
                                    </a> 
                                    <!-- <?php if(auth()->check() && auth()->user()->canAccessMenu('view_master_documents')): ?>
                                    <a class="nav-link" href="master_document.php">Master Documents</a>
                                    <?php endif; ?> -->
                                    <!-- <a class="nav-link" href="company_document.php">Company Documents Locker</a> -->
                                    <?php if(auth()->check() && auth()->user()->canAccessMenu('view_companies')): ?>
                                        <a class="nav-link" href="<?php echo e(route('company-gst.index')); ?>">Company GST</a>
                                    <?php endif; ?>
                                    <?php if(auth()->check() && auth()->user()->isAdmin()): ?>
                                        <a class="nav-link" href="<?php echo e(route('admin.dashboard')); ?>">
                                            Admin Dashboard
                                            <span class="badge bg-success-soft text-success ms-auto">New</span>
                                        </a>
                                    <?php endif; ?>
                                    <?php if(auth()->check() && auth()->user()->canAccessMenu('delivery_details')): ?>
                                        <a class="nav-link" href="<?php echo e(route('delivery-details.index')); ?>">Delivery Details</a>
                                    <?php endif; ?>
                                    <?php if(auth()->check() && auth()->user()->canAccessMenu('view_gst')): ?>
                                        <a class="nav-link" href="<?php echo e(route('sub_gst.index')); ?>">Sub GST</a>
                                    <?php endif; ?>
                                    <a class="nav-link" href="<?php echo e(route('add_bank.index')); ?>">Add Bank</a>
                                    <a class="nav-link" href="<?php echo e(route('bank-form.index')); ?>">Bank Details</a>
                                    
                                    
                                    <a class="nav-link" href="<?php echo e(route('employee.documents.upload')); ?>">
                                        <i class="fas fa-file-upload me-1"></i>Upload Documents
                                    </a>
                                    <a class="nav-link" href="<?php echo e(route('employee.documents.index')); ?>">
                                        <i class="fas fa-folder-open me-1"></i>My Documents
                                    </a>
                                </nav>
                            </div>

                            <!-- Employee Portal Link -->
                            <?php if(auth()->guard()->check()): ?>
                            <a class="nav-link <?php echo e(request()->routeIs('employee.portal.*') ? 'active' : ''); ?>" href="<?php echo e(route('employee.portal.index')); ?>">
                                <div class="nav-link-icon"><i class="fas fa-user-circle"></i></div>
                                My Portal
                            </a>
                            <?php endif; ?>

                            <!-- Sidenav Heading (Custom)-->
                            <div class="sidenav-menu-heading">WORK BOOK </div>
                            <!-- Sidenav Accordion (Pages)-->
                            <?php if(auth()->check() && auth()->user()->canAccessMenu('view_business')): ?>
                            <a class="nav-link collapsed" href="javascript:void(0);" data-bs-toggle="collapse" data-bs-target="#collapsePages" aria-expanded="false" aria-controls="collapsePages">
                                <div class="nav-link-icon"><i data-feather="grid"></i></div>
                                Business
                                <div class="sidenav-collapse-arrow"><i class="fas fa-angle-down"></i></div>
                            </a>
                            <?php endif; ?>
                            <div class="collapse" id="collapsePages" data-bs-parent="#accordionSidenav">
                                <nav class="sidenav-menu-nested nav accordion" id="accordionSidenavPagesMenu">
                                    <!-- Nested Sidenav Accordion (Pages -> Account)-->
                                    <?php if(auth()->check() && auth()->user()->canAccessMenu('view_projects')): ?>
                                        <a class="nav-link collapsed" href="<?php echo e(route('add_project.index')); ?>">
                                            Project
                                        </a>
                                    <?php endif; ?> 
                                    
                                    <!-- <a class="nav-link collapsed" href="<?php echo e(route('hr.attendance.approval')); ?>">
                                            Attendance approval
                                        </a> -->

                                    <!-- Nested Sidenav Accordion (Pages -> Authentication)-->
                                    <?php if(auth()->check() && auth()->user()->canAccessMenu('view_psm')): ?>
                                    <a class="nav-link collapsed" href="javascript:void(0);" data-bs-toggle="collapse" data-bs-target="#pagesCollapseAuth" aria-expanded="false" aria-controls="pagesCollapseAuth">
                                        PSM
                                        <div class="sidenav-collapse-arrow"><i class="fas fa-angle-down"></i></div>
                                    </a>
                                    <?php endif; ?>
                                    <div class="collapse" id="pagesCollapseAuth" data-bs-parent="#accordionSidenavPagesMenu">
                                        <nav class="sidenav-menu-nested nav accordion" id="accordionSidenavPagesAuth">
                                            <!-- Nested Sidenav Accordion (Pages -> Authentication -> Basic)-->
                                            <a class="nav-link collapsed" href="javascript:void(0);" data-bs-toggle="collapse" data-bs-target="#pagesCollapseAuthBasic" aria-expanded="false" aria-controls="pagesCollapseAuthBasic">
                                                Quotation
                                                <div class="sidenav-collapse-arrow"><i class="fas fa-angle-down"></i></div>
                                            </a>
                                            <div class="collapse" id="pagesCollapseAuthBasic" data-bs-parent="#accordionSidenavPagesAuth">
                                                <nav class="sidenav-menu-nested nav">
                                                   
                                                    <?php if(auth()->check() && auth()->user()->canAccessMenu('create_quotations')): ?>
                                                        <a class="nav-link" href="<?php echo e(route('quotations.index')); ?>">New Quotes</a>
                                                    <?php endif; ?>
                                                    <?php if(auth()->check() && auth()->user()->canAccessMenu('view_quotations')): ?>
                                                        <a class="nav-link" href="<?php echo e(route('quotations.show')); ?>">All Quotes</a>
                                                    <?php endif; ?>
                                                    <!-- <?php if(auth()->check() && auth()->user()->canAccessMenu('authorize_quotations')): ?>
                                                        <a class="nav-link" href="quotation_authorized.php">Authorized Quotes</a>
                                                    <?php endif; ?>
                                                    <?php if(auth()->check() && auth()->user()->canAccessMenu('view_quotations')): ?>
                                                        <a class="nav-link" href="quotation_all_due.php">All Due</a>
                                                    <?php endif; ?>
                                                     -->
                                                </nav>
                                            </div>
                                            <!-- Nested Sidenav Accordion (Pages -> Authentication -> Social)-->
                                            <?php if(auth()->check() && auth()->user()->canAccessMenu('view_purchase_and_stocks')): ?>
                                            <a class="nav-link collapsed" href="javascript:void(0);" data-bs-toggle="collapse" data-bs-target="#pagesCollapseAuthSocial" aria-expanded="false" aria-controls="pagesCollapseAuthSocial">
                                                Purchase and Stocks
                                                <div class="sidenav-collapse-arrow"><i class="fas fa-angle-down"></i></div>
                                            </a>
                                            <?php endif; ?>
                                            <div class="collapse" id="pagesCollapseAuthSocial" data-bs-parent="#accordionSidenavPagesAuth">
                                                <nav class="sidenav-menu-nested nav">
                                                    <!-- <a class="nav-link" href="auth-login-social.html">Register Supplier</a> -->
                                                    <?php if(auth()->check() && auth()->user()->canAccessMenu('view_purchases')): ?>
                                                        <a class="nav-link" href="<?php echo e(route('purchase.index')); ?>">Purchase Invoice</a>
                                                    <?php endif; ?>
                                                    <?php if(auth()->check() && auth()->user()->canAccessMenu('manage_purchases')): ?>
                                                        <a class="nav-link" href="<?php echo e(route('purchase_total.index')); ?>">Search and Manage Purchase</a>
                                                    <?php endif; ?>
                                                    
                                                    <?php if(auth()->check() && auth()->user()->canAccessMenu('manage_purchases')): ?>
                                                        <a class="nav-link" href="<?php echo e(route('purchase.expenses')); ?>">Single Item Selling Page</a>
                                                    <?php endif; ?>
                                                    <?php if(auth()->check() && auth()->user()->canAccessMenu('create_dc')): ?>
                                                        <a class="nav-link" href="<?php echo e(route('purchase.dc.index')); ?>">Purchase DC Page</a>
                                                    <?php endif; ?>
                                                    <?php if(auth()->check() && auth()->user()->canAccessMenu('manage_purchases')): ?>
                                                        <a class="nav-link" href="<?php echo e(route('purchase.dc.total-created')); ?>">All Created DC</a>
                                                    <?php endif; ?>
                                                    <!-- <a class="nav-link" href="auth-password-social.html">Direct Expense</a>
                                                    <a class="nav-link" href="auth-password-social.html">InDirect Expense</a> -->
                                                </nav>
                                            </div>
                                            
                                        </nav>
                                        <nav class="sidenav-menu-nested nav accordion" id="accordionSidenavPagesAuth">
                                            <!-- Nested Sidenav Accordion (Pages -> Authentication -> Basic)-->
                                            <a class="nav-link collapsed" href="javascript:void(0);" data-bs-toggle="collapse" data-bs-target="#pagesCollapseAuthBasic1" aria-expanded="false" aria-controls="pagesCollapseAuthBasic1">
                                                Invoices
                                                <div class="sidenav-collapse-arrow"><i class="fas fa-angle-down"></i></div>
                                            </a>
                                            <div class="collapse" id="pagesCollapseAuthBasic1" data-bs-parent="#accordionSidenavPagesAuth">
                                                <nav class="sidenav-menu-nested nav">
                                                    
                                                    <?php if(auth()->check() && auth()->user()->canAccessMenu('create_invoices')): ?>
                                                        <a class="nav-link" href="<?php echo e(route('total.item.consumption')); ?>">Total Item Consumption</a>
                                                    <?php endif; ?>

                                                    <?php if(auth()->check() && auth()->user()->canAccessMenu('view_invoices')): ?>
                                                        <a class="nav-link" href="<?php echo e(route('invoices.index')); ?>">All Invoice</a>
                                                    <?php endif; ?>
                                                    
                                                    
                                                </nav>
                                            </div>
                                            <!-- Nested Sidenav Accordion (Pages -> Authentication -> Social)-->
                                            <!-- <?php if(auth()->check() && auth()->user()->canAccessMenu('view_purchases')): ?>
                                            <a class="nav-link collapsed" href="javascript:void(0);" data-bs-toggle="collapse" data-bs-target="#pagesCollapseAuthSocial2" aria-expanded="false" aria-controls="pagesCollapseAuthSocial2">
                                                Stocks
                                                <div class="sidenav-collapse-arrow"><i class="fas fa-angle-down"></i></div>
                                            </a>
                                            <?php endif; ?> -->
                                            <!-- <div class="collapse" id="pagesCollapseAuthSocial2" data-bs-parent="#accordionSidenavPagesAuth">
                                                <nav class="sidenav-menu-nested nav">
                                                    <?php if(auth()->check() && auth()->user()->canAccessMenu('manage_purchases')): ?>
                                                        <a class="nav-link" href="auth-login-social.html">Tools</a>
                                                    <?php endif; ?>
                                                    <?php if(auth()->check() && auth()->user()->canAccessMenu('view_purchases')): ?>
                                                        <a class="nav-link" href="auth-login-social.html">Purchase Invoice</a>
                                                    <?php endif; ?>
                                                    <?php if(auth()->check() && auth()->user()->canAccessMenu('manage_purchases')): ?>
                                                        <a class="nav-link" href="auth-register-social.html">Search and Manage Purchase</a>
                                                    <?php endif; ?>
                                                    <?php if(auth()->check() && auth()->user()->canAccessMenu('view_purchases')): ?>
                                                        <a class="nav-link" href="auth-password-social.html">Purchase History</a>
                                                    <?php endif; ?>
                                                </nav>
                                            </div> -->
                                            
                                        </nav>
                                    </div>
                                    <!-- Nested Sidenav Accordion (Pages -> Error)-->
                                     <?php if(auth()->check() && auth()->user()->canAccessMenu('accounts')): ?>
                                    <a class="nav-link collapsed" href="javascript:void(0);" data-bs-toggle="collapse" data-bs-target="#pagesCollapseError" aria-expanded="false" aria-controls="pagesCollapseError">
                                        Accounts
                                        <div class="sidenav-collapse-arrow"><i class="fas fa-angle-down"></i></div>
                                    </a>
                                    <?php endif; ?>
                                    <div class="collapse" id="pagesCollapseError" data-bs-parent="#accordionSidenavPagesMenu">
                                        <nav class="sidenav-menu-nested nav">
                                            <!-- <a class="nav-link" href="gem.php">Gem</a> -->
                                            <!-- <a class="nav-link" href="gem_require_document.php">Gem Require Document</a>
                                            <a class="nav-link" href="financial_details.php">Project Financial Details</a>
                                            <a class="nav-link" href="financial_total.php">Total Financial Details</a>
                                            <a class="nav-link" href="find_project.php">Client Financial Details</a>
                                            <a class="nav-link" href="all_invoice_payment_details.php">All Invoice Payment Details</a>
                                            <a class="nav-link" href="gst_input_detail.php">GST Input Detail</a> -->
                                            <?php if(auth()->check() && auth()->user()->canAccessMenu('prepare_gstr')): ?>
                                                <a class="nav-link" href="<?php echo e(route('gstr.prepare')); ?>">Prepare Gstr</a>
                                            <?php endif; ?>
                                            <?php if(auth()->check() && auth()->user()->canAccessMenu('view_gstr')): ?>
                                                <a class="nav-link" href="<?php echo e(route('gstr.all.prepared')); ?>">All Prepared Gstr</a>
                                            <?php endif; ?>
                                            <?php if(auth()->check() && auth()->user()->canAccessMenu('input_gst')): ?>
                                                <a class="nav-link" href="<?php echo e(route('input-gst.index')); ?>">Input GST</a>
                                            <?php endif; ?>
                                            
                                            
                                            
                                        </nav>
                                    </div>
                                    <?php if(auth()->check() && auth()->user()->isHR()): ?>
                                    <a class="nav-link collapsed" href="javascript:void(0);" data-bs-toggle="collapse" data-bs-target="#pagesCollapseHR" aria-expanded="false" aria-controls="pagesCollapseHR">
                                        <div class=""><i data-feather=""></i></div>
                                        HR
                                        <div class="sidenav-collapse-arrow"><i class="fas fa-angle-down"></i></div>
                                    </a>
                                    <?php endif; ?>
                                    <div class="collapse" id="pagesCollapseHR" data-bs-parent="#accordionSidenavPagesMenu">
                                        <nav class="sidenav-menu-nested nav accordion" id="accordionSidenavHR">
                                            <!-- Employee Management Section -->
                                            <a class="nav-link collapsed" href="javascript:void(0);" data-bs-toggle="collapse" data-bs-target="#hrEmployeeManagement" aria-expanded="false" aria-controls="hrEmployeeManagement">
                                                <div class="nav-link-icon"><i data-feather="users"></i></div>
                                                Employee Management
                                                <div class="sidenav-collapse-arrow"><i class="fas fa-angle-down"></i></div>
                                            </a>
                                            <div class="collapse" id="hrEmployeeManagement" data-bs-parent="#accordionSidenavHR">
                                                <nav class="sidenav-menu-nested nav">
                                                    <?php if(auth()->check() && auth()->user()->isHR()): ?>
                                                    <a class="nav-link" href="<?php echo e(route('hr.dashboard')); ?>">
                                                        <i class=""></i>HR Dashboard
                                                    </a>
                                                    <?php endif; ?>
                                                     <?php if(auth()->check() && auth()->user()->isHR()): ?>
                                                     <a class="nav-link <?php echo e(request()->routeIs('hr.profile-updates.*') ? 'active' : ''); ?>" href="<?php echo e(route('hr.profile-updates.index')); ?>">
                                                         <i class=""></i>Profile Updates
                                                         <?php
                                                             $pendingCount = \App\Models\ProfileUpdateRequest::where('status', 'pending')->count();
                                                         ?>
                                                         <?php if($pendingCount > 0): ?>
                                                             <span class="badge bg-warning text-dark ms-auto"><?php echo e($pendingCount); ?></span>
                                                         <?php endif; ?>
                                                     </a>
                                                     <?php endif; ?>
                                                     <?php if(auth()->check() && auth()->user()->isHR()): ?>
                                                     <a class="nav-link" href="<?php echo e(route('hr.employees.index')); ?>">
                                                         <i class=""></i>Manage Employees
                                                     </a>
                                                     <?php endif; ?>
                                                    <?php if(auth()->check() && auth()->user()->isHR()): ?>
                                                    <a class="nav-link" href="<?php echo e(route('hr.employees.create')); ?>">
                                                        <i class=""></i>Add New Employee
                                                    </a>
                                                    <?php endif; ?>
                                                    <a class="nav-link" href="<?php echo e(route('groups.index')); ?>">Create Group ID</a>
                                                    <a class="nav-link" href="<?php echo e(route('wings.index')); ?>">Wing</a>
                                                    <a class="nav-link" href="<?php echo e(route('new-departments.index')); ?>">New Department</a>
                                                    <a class="nav-link" href="<?php echo e(route('locations.index')); ?>">Location</a>
                                                    <a class="nav-link" href="<?php echo e(route('sub-location.index')); ?>">Sub Location</a>
                                                    <a class="nav-link" href="<?php echo e(route('create_post.index')); ?>">Create Post</a>
                                                    <a class="nav-link" href="<?php echo e(route('assignment.index')); ?>">Role Assign</a>
                                                    <!-- <a class="nav-link" href="<?php echo e(route('assignment.history')); ?>">Assignment History</a> -->
                                                    <a class="nav-link" href="<?php echo e(route('manager_assignment.index')); ?>">Manager Assign</a>
                                                    <a class="nav-link" href="<?php echo e(route('location-head.index')); ?>">Assign Location Head</a>
                                                     <a class="nav-link" href="<?php echo e(route('post-grouping.index')); ?>">Post Grouping</a>
                                                    <a class="nav-link" href="<?php echo e(route('hr.employee-funds.index')); ?>">Employee Fund Tracking</a>
                                                </nav>
                                            </div>

                                            <!-- Employee Duty Management Section -->
                                            <a class="nav-link collapsed" href="javascript:void(0);" data-bs-toggle="collapse" data-bs-target="#hrEmployeeDutyManagement" aria-expanded="false" aria-controls="hrEmployeeDutyManagement">
                                                <div class="nav-link-icon"><i data-feather="briefcase"></i></div>
                                                Employee Duty Management
                                                <div class="sidenav-collapse-arrow"><i class="fas fa-angle-down"></i></div>
                                            </a>
                                            <div class="collapse" id="hrEmployeeDutyManagement" data-bs-parent="#accordionSidenavHR">
                                                <nav class="sidenav-menu-nested nav">
                                                    <?php if(auth()->check() && auth()->user()->canAccessMenu('hr')): ?>
                                                    <a class="nav-link" href="<?php echo e(route('hr.shifts.index')); ?>">
                                                        <i class="fas fa-clock me-2"></i>Manage Shifts
                                                    </a>
                                                    <?php endif; ?>
                                                    <?php if(auth()->check() && auth()->user()->canAccessMenu('view_daily_attendance')): ?>
                                                    <a class="nav-link" href="<?php echo e(route('hr.attendance.daily')); ?>">
                                                        <i class="fas fa-clock me-2"></i>Daily Attendance
                                                    </a>
                                                    <?php endif; ?>
                                                    <?php if(auth()->check() && auth()->user()->canAccessMenu('hr')): ?>
                                                    <a class="nav-link" href="<?php echo e(route('hr.attendance.bulk')); ?>">
                                                        <i class="fas fa-clock me-2"></i>Daily Attendance Bulk
                                                    </a>
                                                    <?php endif; ?>
                                                    <!-- <?php if(auth()->check() && auth()->user()->canAccessMenu('hr')): ?>
                                                    <a class="nav-link" href="<?php echo e(route('hr.attendance.index')); ?>">
                                                        <i class="fas fa-calendar-check me-2"></i>Monthly Attendance
                                                    </a>
                                                    <?php endif; ?> -->
                                                    <?php if(auth()->check() && auth()->user()->canAccessMenu('view_attendance')): ?>
                                                    <a class="nav-link" href="<?php echo e(route('hr.attendance.view')); ?>">
                                                        <i class="fas fa-eye me-2"></i>Attendance View
                                                    </a>
                                                    <?php endif; ?>
                                                    <?php if(auth()->check() && auth()->user()->canAccessMenu('approve_attendance')): ?>
                                                    <a class="nav-link" href="<?php echo e(route('hr.attendance.approval')); ?>">
                                                        <i class="fas fa-check-circle me-2"></i>Attendance Approval
                                                    </a>
                                                    <?php endif; ?>
                                                    <?php if(auth()->check() && auth()->user()->hasPermission('hr')): ?>
                                                    <a class="nav-link" href="<?php echo e(route('hr.attendance.manual')); ?>">
                                                        <i class="fas fa-plus-circle me-2"></i>Manual Attendance
                                                    </a>
                                                    <?php endif; ?>
                                                    <?php if(auth()->check() && auth()->user()->canAccessMenu('manage_overtime')): ?>
                                                    <a class="nav-link" href="<?php echo e(route('hr.overtime.index')); ?>">
                                                        <i class="fas fa-business-time me-2"></i>Employee OT
                                                    </a>
                                                    <?php endif; ?>
                                                    <?php if(auth()->check() && auth()->user()->canAccessMenu('approve_overtime')): ?>
                                                    <a class="nav-link" href="<?php echo e(route('hr.overtime.approvals.index')); ?>">
                                                        <i class="fas fa-clipboard-check me-2"></i>OT Approvals
                                                    </a>
                                                    <?php endif; ?>
                                                </nav>
                                            </div>

                                            <!-- Employee Salary Management Section -->
                                            <a class="nav-link collapsed" href="javascript:void(0);" data-bs-toggle="collapse" data-bs-target="#hrEmployeeSalaryManagement" aria-expanded="false" aria-controls="hrEmployeeSalaryManagement">
                                                <div class="nav-link-icon"><i data-feather="dollar-sign"></i></div>
                                                Employee Salary Management
                                                <div class="sidenav-collapse-arrow"><i class="fas fa-angle-down"></i></div>
                                            </a>
                                            <div class="collapse" id="hrEmployeeSalaryManagement" data-bs-parent="#accordionSidenavHR">
                                                <nav class="sidenav-menu-nested nav">
                                                    <?php if(auth()->check() && auth()->user()->canAccessMenu('hr')): ?>
                                                    <a class="nav-link" href="<?php echo e(route('hr.employees.salary.index')); ?>">
                                                        <i class="fas fa-money-bill-wave me-2"></i>Employee Salary
                                                    </a>
                                                    <?php endif; ?>
                                                    <?php if(auth()->check() && auth()->user()->canAccessMenu('hr')): ?>
                                                    <a class="nav-link" href="<?php echo e(route('hr.salary-types.index')); ?>">
                                                        <i class="fas fa-tags me-2"></i>Salary Types
                                                    </a>
                                                    <?php endif; ?>
                                                    <?php if(auth()->check() && auth()->user()->canAccessMenu('hr')): ?>
                                                    <a class="nav-link" href="<?php echo e(route('hr.salary-runs.create')); ?>">
                                                        <i class="fas fa-eye me-2"></i>View Salary Draft
                                                    </a>
                                                    <?php endif; ?>
                                                    <?php if(auth()->check() && auth()->user()->canAccessMenu('hr')): ?>
                                                    <a class="nav-link" href="<?php echo e(route('hr.salary-runs.index')); ?>">
                                                        <i class="fas fa-coins me-2"></i>Salary Runs
                                                    </a>
                                                    <?php endif; ?>
                                                </nav>
                                            </div>

                                            <!-- Employee Leave Management Section -->
                                            <a class="nav-link collapsed" href="javascript:void(0);" data-bs-toggle="collapse" data-bs-target="#hrEmployeeLeaveManagement" aria-expanded="false" aria-controls="hrEmployeeLeaveManagement">
                                                <div class="nav-link-icon"><i data-feather="calendar"></i></div>
                                                Employee Leave Management
                                                <div class="sidenav-collapse-arrow"><i class="fas fa-angle-down"></i></div>
                                            </a>
                                            <div class="collapse" id="hrEmployeeLeaveManagement" data-bs-parent="#accordionSidenavHR">
                                                <nav class="sidenav-menu-nested nav">
                                                    <?php if(auth()->check() && auth()->user()->canAccessMenu('hr')): ?>
                                                    <a class="nav-link" href="<?php echo e(route('hr.leave-types.index')); ?>">
                                                        <i class="fas fa-tags me-2"></i>Leave Types
                                                    </a>
                                                    <?php endif; ?>
                                                    <?php if(auth()->check() && auth()->user()->canAccessMenu('hr')): ?>
                                                    <a class="nav-link" href="<?php echo e(route('hr.leave-assignments.index')); ?>">
                                                        <i class="fas fa-user-check me-2"></i>Leave Assign
                                                    </a>
                                                    <?php endif; ?>
                                                    <?php if(auth()->check() && auth()->user()->canAccessMenu('view_daily_attendance')): ?>
                                                    <a class="nav-link" href="<?php echo e(route('hr.leave.apply')); ?>">
                                                        <i class="fas fa-calendar-plus me-2"></i>Leave Apply
                                                    </a>
                                                    <?php endif; ?>
                                                    <?php if(auth()->check() && (auth()->user()->canAccessMenu('hr') || auth()->user()->isAdmin() || \App\Models\ManagerAssignment::where('manager_id', auth()->id())->whereNull('unassigned_at')->exists())): ?>
                                                    <a class="nav-link" href="<?php echo e(route('hr.leave.approval')); ?>">
                                                        <i class="fas fa-clipboard-check me-2"></i>Leave Approval
                                                    </a>
                                                    <?php endif; ?>
                                                    <?php if(auth()->check() && auth()->user()->canAccessMenu('hr')): ?>
                                                    <a class="nav-link" href="<?php echo e(route('hr.holidays.index')); ?>">
                                                        <i class="fas fa-list me-2"></i>Holiday List
                                                    </a>
                                                    <?php endif; ?>
                                                    <?php if(auth()->check() && auth()->user()->canAccessMenu('hr')): ?>
                                                    <a class="nav-link" href="<?php echo e(route('hr.holidays.calendar.index')); ?>">
                                                        <i class="fas fa-calendar-alt me-2"></i>Holiday Calendar
                                                    </a>
                                                    <?php endif; ?>
                                                    <?php if(auth()->check() && auth()->user()->canAccessMenu('hr')): ?>
                                                    <a class="nav-link" href="<?php echo e(route('hr.holidays.employee.index')); ?>">
                                                        <i class="fas fa-user-check me-2"></i>Employee Holidays
                                                    </a>
                                                    <?php endif; ?>
                                                    <!-- <?php if(auth()->check() && auth()->user()->canAccessMenu('manage_leave_chain')): ?>
                                                    <a class="nav-link" href="<?php echo e(route('hr.leave.chain')); ?>">
                                                        <i class="fas fa-link me-2"></i>Leave Chain
                                                    </a>
                                                    <?php endif; ?> -->
                                                </nav>
                                            </div>
                                        </nav>
                                    </div>
                                    <?php if(auth()->check() && auth()->user()->canAccessMenu('it')): ?>
                                    <a class="nav-link collapsed" href="javascript:void(0);" data-bs-toggle="collapse" data-bs-target="#pagesCollapseError2" aria-expanded="false" aria-controls="pagesCollapseError2">
                                        IT
                                        <div class="sidenav-collapse-arrow"><i class="fas fa-angle-down"></i></div>
                                    </a>
                                    <?php endif; ?>
                                    <div class="collapse" id="pagesCollapseError2" data-bs-parent="#accordionSidenavPagesMenu">
                                        <nav class="sidenav-menu-nested nav">
                                            <a class="nav-link" href="<?php echo e(route('it.dashboard')); ?>">
                                                <i class="fas fa-tachometer-alt me-2"></i>IT Dashboard
                                            </a>
                                            <a class="nav-link" href="<?php echo e(route('it.employees.index')); ?>">
                                                <i class="fas fa-user-check me-2"></i>Employee Approval
                                            </a>
                                            <?php if(auth()->check() && auth()->user()->canAccessMenu('manage_users')): ?>
                                                <a class="nav-link" href="error-400.html">
                                                    <i class="fas fa-key me-2"></i>Update Password
                                                </a>
                                            <?php endif; ?>
                                            <?php if(auth()->check() && auth()->user()->canAccessMenu('manage_users')): ?>
                                                <a class="nav-link" href="<?php echo e(route('users.index')); ?>">
                                                    <i class="fas fa-users me-2"></i>Manage Users
                                                </a>
                                            <?php endif; ?>
                                            
                                            <?php if(auth()->check() && auth()->user()->canAccessMenu('manage_roles')): ?>
                                                <a class="nav-link" href="<?php echo e(route('roles.index')); ?>">
                                                    <i class="fas fa-user-tag me-2"></i>Manage Roles
                                                </a>
                                            <?php endif; ?>
                                        </nav>
                                    </div>
                                    
                                    <?php if(auth()->check() && auth()->user()->canAccessMenu('hierarchy')): ?>
                                    <a class="nav-link collapsed" href="javascript:void(0);" data-bs-toggle="collapse" data-bs-target="#pagesCollapseHierarchy" aria-expanded="false" aria-controls="pagesCollapseHierarchy">
                                        Hierarchy
                                        <div class="sidenav-collapse-arrow"><i class="fas fa-angle-down"></i></div>
                                    </a>
                                    <?php endif; ?>
                                    <div class="collapse" id="pagesCollapseHierarchy" data-bs-parent="#accordionSidenavPagesMenu">
                                        <nav class="sidenav-menu-nested nav">
                                            <?php if(auth()->check() && auth()->user()->canAccessMenu('hierarchy_dashboard')): ?>
                                            <a class="nav-link" href="<?php echo e(route('hierarchy.dashboard')); ?>">
                                                <i class="fas fa-sitemap me-2"></i>Hierarchy Dashboard
                                            </a>
                                            <?php endif; ?>
                                            <?php if(auth()->check() && auth()->user()->canAccessMenu('manage_hierarchy_new')): ?>
                                            <a class="nav-link" href="<?php echo e(route('new_hierarchy.index')); ?>">
                                                <i class="fas fa-network-wired me-2"></i>New Hierarchy
                                            </a>
                                            <?php endif; ?>
                                        </nav>
                                    </div>
                                    <!-- <?php if(auth()->check() && auth()->user()->canAccessMenu('manager')): ?>
                                    <a class="nav-link collapsed" href="javascript:void(0);" data-bs-toggle="collapse" data-bs-target="#pagesCollapseManager" aria-expanded="false" aria-controls="pagesCollapseManager">
                                        Manager
                                        <div class="sidenav-collapse-arrow"><i class="fas fa-angle-down"></i></div>
                                    </a>
                                    <?php endif; ?> -->
                                    <div class="collapse" id="pagesCollapseManager" data-bs-parent="#accordionSidenavPagesMenu">
                                        <nav class="sidenav-menu-nested nav">
                                            <a class="nav-link" href="#">
                                                <i class="fas fa-user-tie me-2"></i>Manager Dashboard
                                            </a>
                                            <a class="nav-link" href="<?php echo e(route('hr.overtime.index')); ?>">
                                                <i class="fas fa-business-time me-2"></i>Employee OT
                                            </a>
                                            <a class="nav-link" href="<?php echo e(route('hr.overtime.approvals.index')); ?>">
                                                <i class="fas fa-clipboard-check me-2"></i>OT Approvals
                                            </a>
                                            <a class="nav-link" href="<?php echo e(route('hr.attendance.daily')); ?>">
                                                <i class="fas fa-clock me-2"></i>Daily Attendance
                                            </a>
                                            <a class="nav-link" href="<?php echo e(route('hr.attendance.bulk')); ?>">
                                                <i class="fas fa-clock me-2"></i>Daily Attendance Bulk
                                            </a>
                                            <a class="nav-link" href="<?php echo e(route('hr.leave.apply')); ?>">
                                                <i class="fas fa-clock me-2"></i>Leave Apply
                                            </a>
                                            <a class="nav-link" href="<?php echo e(route('hr.leave.approval')); ?>">
                                                        <i class="fas fa-clipboard-check me-2"></i>Leave Approval
                                                    </a>
                                        </nav>
                                    </div>
                                    <?php if(auth()->check() && auth()->user()->canAccessMenu('dd_menu')): ?>
                                    <a class="nav-link collapsed" href="javascript:void(0);" data-bs-toggle="collapse" data-bs-target="#pagesCollapseError3" aria-expanded="false" aria-controls="pagesCollapseError3">
                                        DD MENUs
                                        <div class="sidenav-collapse-arrow"><i class="fas fa-angle-down"></i></div>
                                    </a>
                                    <?php endif; ?>
                                    <div class="collapse" id="pagesCollapseError3" data-bs-parent="#accordionSidenavPagesMenu">
                                        <nav class="sidenav-menu-nested nav">
                                        <!-- <a class="nav-link" href="add_gem_document_name.php">Add Gem Master</a> -->
                                         <!-- <a class="nav-link" href="<?php echo e(route('groups.index')); ?>">Create Group ID</a>
                                         <a class="nav-link" href="<?php echo e(route('wings.index')); ?>">Wing</a>
                                         <a class="nav-link" href="<?php echo e(route('new-departments.index')); ?>">New Department</a>
                                             <a class="nav-link" href="<?php echo e(route('create_post.index')); ?>">Create Post</a>
                                             <a class="nav-link" href="<?php echo e(route('assignment.index')); ?>">Create Assignment</a>
                                             <a class="nav-link" href="<?php echo e(route('assignment.history')); ?>">Assignment History</a>
                                             <a class="nav-link" href="<?php echo e(route('manager_assignment.index')); ?>">Manager Assign</a>
                                             <a class="nav-link" href="<?php echo e(route('location-head.index')); ?>">Assign Location Head</a>
                                             <a class="nav-link" href="<?php echo e(route('sub-location.index')); ?>">Sub Location</a>
                                             <a class="nav-link" href="<?php echo e(route('post-grouping.index')); ?>">Post Grouping</a> -->
                                        <a class="nav-link" href="<?php echo e(route('payment_mode.index')); ?>">Add Payment Mode</a>
                                        <a class="nav-link" href="<?php echo e(route('dd_menu.add_category')); ?>">Add Category</a>

                                        <a class="nav-link" href="<?php echo e(route('brand.index')); ?>">Brands</a>
                                        <a class="nav-link" href="<?php echo e(route('sub_category.index')); ?>">Sub Category</a>

                                        <a class="nav-link" href="<?php echo e(route('department.index')); ?>">Client Department</a>
                                        <a class="nav-link" href="<?php echo e(route('hsn.index')); ?>">HSN</a>
                                        <a class="nav-link" href="<?php echo e(route('gst.index')); ?>">GST %</a>
                                        <a class="nav-link" href="<?php echo e(route('denoms.index')); ?>">Denom</a>
                                            <a class="nav-link" href="<?php echo e(route('states.index')); ?>">State</a>
                                            <a class="nav-link" href="<?php echo e(route('cities.index')); ?>">City</a>
                                            <!-- <a class="nav-link" href="<?php echo e(route('locations.index')); ?>">Location</a> -->
                                            <a class="nav-link" href="state.php">State Location</a>
                                            <a class="nav-link" href="<?php echo e(route('expenses.index')); ?>">Expense</a>
                                            <!-- <a class="nav-link" href="<?php echo e(route('add_bank.index')); ?>">Add Bank</a>
                                            <a class="nav-link" href="<?php echo e(route('bank-form.index')); ?>">Bank Form</a> -->
                                            <a class="nav-link" href="amount.php">Amount</a>
                                            <a class="nav-link" href="add_project.php">Add Project</a>
                                            <a class="nav-link" href="<?php echo e(route('amount-types.index')); ?>">Amount Type</a>
                                            <a class="nav-link" href="<?php echo e(route('core_qualification.index')); ?>">Core Qualification</a>
                                            
                                            
                                            <a class="nav-link" href="<?php echo e(route('document-categories.index')); ?>">
                                                <i class="fas fa-folder me-1"></i>Document Category
                                            </a>
                                            <a class="nav-link" href="<?php echo e(route('sub-document-categories.index')); ?>">
                                                <i class="fas fa-folder-open me-1"></i>Sub Document Category
                                            </a>
                                            <a class="nav-link" href="<?php echo e(route('sub-sub-document-categories.index')); ?>">
                                                <i class="fas fa-file me-1"></i>Sub-Sub Document Category
                                            </a>
                                            
                                           
                                         
                                           
                                           
                                            
                                            
                                        </nav>
                                    </div>
                                  <!--  <a class="nav-link" href="pricing.html">Pricing</a>
                                    <a class="nav-link" href="invoice.html">Invoice</a>-->
                                </nav>
                            </div>
                            <!-- Sidenav Accordion (Applications)-->
                            <!-- <a class="nav-link collapsed" href="javascript:void(0);" data-bs-toggle="collapse" data-bs-target="#collapseApps" aria-expanded="false" aria-controls="collapseApps">
                                <div class="nav-link-icon"><i data-feather="globe"></i></div>
                                OnLine Sales
                                <div class="sidenav-collapse-arrow"><i class="fas fa-angle-down"></i></div>
                            </a> -->
                            <div class="collapse" id="collapseApps" data-bs-parent="#accordionSidenav">
                                <nav class="sidenav-menu-nested nav accordion" id="accordionSidenavAppsMenu">
                                    <!-- Nested Sidenav Accordion (Apps -> Knowledge Base)-->
                                    <a class="nav-link collapsed" href="javascript:void(0);" data-bs-toggle="collapse" data-bs-target="#appsCollapseKnowledgeBase" aria-expanded="false" aria-controls="appsCollapseKnowledgeBase">
                                        Knowledge Base
                                        <div class="sidenav-collapse-arrow"><i class="fas fa-angle-down"></i></div>
                                    </a>
                                    <div class="collapse" id="appsCollapseKnowledgeBase" data-bs-parent="#accordionSidenavAppsMenu">
                                        <nav class="sidenav-menu-nested nav">
                                            <a class="nav-link" href="knowledge-base-home-1.html">Home 1</a>
                                            <a class="nav-link" href="knowledge-base-home-2.html">Home 2</a>
                                            <a class="nav-link" href="knowledge-base-category.html">Category</a>
                                            <a class="nav-link" href="knowledge-base-article.html">Article</a>
                                        </nav>
                                    </div>
                                    <!-- Nested Sidenav Accordion (Apps -> User Management)-->
                                    <a class="nav-link collapsed" href="javascript:void(0);" data-bs-toggle="collapse" data-bs-target="#appsCollapseUserManagement" aria-expanded="false" aria-controls="appsCollapseUserManagement">
                                        User Management
                                        <div class="sidenav-collapse-arrow"><i class="fas fa-angle-down"></i></div>
                                    </a>
                                    <div class="collapse" id="appsCollapseUserManagement" data-bs-parent="#accordionSidenavAppsMenu">
                                        <nav class="sidenav-menu-nested nav">
                                            <a class="nav-link" href="user-management-list.html">Users List</a>
                                            <a class="nav-link" href="user-management-edit-user.html">Edit User</a>
                                            <a class="nav-link" href="user-management-add-user.html">Add User</a>
                                            <a class="nav-link" href="user-management-groups-list.html">Groups List</a>
                                            <a class="nav-link" href="user-management-org-details.html">Organization Details</a>
                                        </nav>
                                    </div>
                                    <!-- Nested Sidenav Accordion (Apps -> Posts Management)-->
                                    <a class="nav-link collapsed" href="javascript:void(0);" data-bs-toggle="collapse" data-bs-target="#appsCollapsePostsManagement" aria-expanded="false" aria-controls="appsCollapsePostsManagement">
                                        Posts Management
                                        <div class="sidenav-collapse-arrow"><i class="fas fa-angle-down"></i></div>
                                    </a>
                                    <div class="collapse" id="appsCollapsePostsManagement" data-bs-parent="#accordionSidenavAppsMenu">
                                        <nav class="sidenav-menu-nested nav">
                                            <a class="nav-link" href="blog-management-posts-list.html">Posts List</a>
                                            <a class="nav-link" href="blog-management-create-post.html">Create Post</a>
                                            <a class="nav-link" href="blog-management-edit-post.html">Edit Post</a>
                                            <a class="nav-link" href="blog-management-posts-admin.html">Posts Admin</a>
                                        </nav>
                                    </div>
                                </nav>
                            </div>
                            <!-- Sidenav Accordion (Flows)-->
                            <!-- <a class="nav-link collapsed" href="javascript:void(0);" data-bs-toggle="collapse" data-bs-target="#collapseFlows" aria-expanded="false" aria-controls="collapseFlows">
                                <div class="nav-link-icon"><i data-feather="repeat"></i></div>
                                Flows
                                <div class="sidenav-collapse-arrow"><i class="fas fa-angle-down"></i></div>
                            </a> -->
                            <div class="collapse" id="collapseFlows" data-bs-parent="#accordionSidenav">
                                <nav class="sidenav-menu-nested nav">
                                    <a class="nav-link" href="multi-tenant-select.html">Multi-Tenant Registration</a>
                                    <a class="nav-link" href="wizard.html">Wizard</a>
                                </nav>
                            </div>
                            <!-- Sidenav Heading (UI Toolkit)-->
                            <!-- <div class="sidenav-menu-heading">UI Toolkit</div> -->
                            <!-- Sidenav Accordion (Layout)-->
                            <!-- <a class="nav-link collapsed" href="javascript:void(0);" data-bs-toggle="collapse" data-bs-target="#collapseLayouts" aria-expanded="false" aria-controls="collapseLayouts">
                                <div class="nav-link-icon"><i data-feather="layout"></i></div>
                                Layout
                                <div class="sidenav-collapse-arrow"><i class="fas fa-angle-down"></i></div>
                            </a> -->
                            <div class="collapse" id="collapseLayouts" data-bs-parent="#accordionSidenav">
                                <nav class="sidenav-menu-nested nav accordion" id="accordionSidenavLayout">
                                    <!-- Nested Sidenav Accordion (Layout -> Navigation)-->
                                    <a class="nav-link collapsed" href="javascript:void(0);" data-bs-toggle="collapse" data-bs-target="#collapseLayoutSidenavVariations" aria-expanded="false" aria-controls="collapseLayoutSidenavVariations">
                                        Navigation
                                        <div class="sidenav-collapse-arrow"><i class="fas fa-angle-down"></i></div>
                                    </a>
                                    <div class="collapse" id="collapseLayoutSidenavVariations" data-bs-parent="#accordionSidenavLayout">
                                        <nav class="sidenav-menu-nested nav">
                                            <a class="nav-link" href="layout-static.html">Static Sidenav</a>
                                            <a class="nav-link" href="layout-dark.html">Dark Sidenav</a>
                                            <a class="nav-link" href="layout-rtl.html">RTL Layout</a>
                                        </nav>
                                    </div>
                                    <!-- Nested Sidenav Accordion (Layout -> Container Options)-->
                                    <a class="nav-link collapsed" href="javascript:void(0);" data-bs-toggle="collapse" data-bs-target="#collapseLayoutContainers" aria-expanded="false" aria-controls="collapseLayoutContainers">
                                        Container Options
                                        <div class="sidenav-collapse-arrow"><i class="fas fa-angle-down"></i></div>
                                    </a>
                                    <div class="collapse" id="collapseLayoutContainers" data-bs-parent="#accordionSidenavLayout">
                                        <nav class="sidenav-menu-nested nav">
                                            <a class="nav-link" href="layout-boxed.html">Boxed Layout</a>
                                            <a class="nav-link" href="layout-fluid.html">Fluid Layout</a>
                                        </nav>
                                    </div>
                                    <!-- Nested Sidenav Accordion (Layout -> Page Headers)-->
                                    <a class="nav-link collapsed" href="javascript:void(0);" data-bs-toggle="collapse" data-bs-target="#collapseLayoutsPageHeaders" aria-expanded="false" aria-controls="collapseLayoutsPageHeaders">
                                        Page Headers
                                        <div class="sidenav-collapse-arrow"><i class="fas fa-angle-down"></i></div>
                                    </a>
                                    <div class="collapse" id="collapseLayoutsPageHeaders" data-bs-parent="#accordionSidenavLayout">
                                        <nav class="sidenav-menu-nested nav">
                                            <a class="nav-link" href="header-simplified.html">Simplified</a>
                                            <a class="nav-link" href="header-compact.html">Compact</a>
                                            <a class="nav-link" href="header-overlap.html">Content Overlap</a>
                                            <a class="nav-link" href="header-breadcrumbs.html">Breadcrumbs</a>
                                            <a class="nav-link" href="header-light.html">Light</a>
                                        </nav>
                                    </div>
                                    <!-- Nested Sidenav Accordion (Layout -> Starter Layouts)-->
                                    <a class="nav-link collapsed" href="javascript:void(0);" data-bs-toggle="collapse" data-bs-target="#collapseLayoutsStarterTemplates" aria-expanded="false" aria-controls="collapseLayoutsStarterTemplates">
                                        Starter Layouts
                                        <div class="sidenav-collapse-arrow"><i class="fas fa-angle-down"></i></div>
                                    </a>
                                    <div class="collapse" id="collapseLayoutsStarterTemplates" data-bs-parent="#accordionSidenavLayout">
                                        <nav class="sidenav-menu-nested nav">
                                            <a class="nav-link" href="starter-default.html">Default</a>
                                            <a class="nav-link" href="starter-minimal.html">Minimal</a>
                                        </nav>
                                    </div>
                                </nav>
                            </div>
                            <!-- Sidenav Accordion (Components)-->
                            <!-- <a class="nav-link collapsed" href="javascript:void(0);" data-bs-toggle="collapse" data-bs-target="#collapseComponents" aria-expanded="false" aria-controls="collapseComponents">
                                <div class="nav-link-icon"><i data-feather="package"></i></div>
                                Components
                                <div class="sidenav-collapse-arrow"><i class="fas fa-angle-down"></i></div>
                            </a> -->
                            <div class="collapse" id="collapseComponents" data-bs-parent="#accordionSidenav">
                                <nav class="sidenav-menu-nested nav">
                                    <a class="nav-link" href="alerts.html">Alerts</a>
                                    <a class="nav-link" href="avatars.html">Avatars</a>
                                    <a class="nav-link" href="badges.html">Badges</a>
                                    <a class="nav-link" href="buttons.html">Buttons</a>
                                    <a class="nav-link" href="cards.html">
                                        Cards
                                        <span class="badge bg-primary-soft text-primary ms-auto">Updated</span>
                                    </a>
                                    <a class="nav-link" href="dropdowns.html">Dropdowns</a>
                                    <a class="nav-link" href="forms.html">
                                        Forms
                                        <span class="badge bg-primary-soft text-primary ms-auto">Updated</span>
                                    </a>
                                    <a class="nav-link" href="modals.html">Modals</a>
                                    <a class="nav-link" href="navigation.html">Navigation</a>
                                    <a class="nav-link" href="progress.html">Progress</a>
                                    <a class="nav-link" href="step.html">Step</a>
                                    <a class="nav-link" href="timeline.html">Timeline</a>
                                    <a class="nav-link" href="toasts.html">Toasts</a>
                                    <a class="nav-link" href="tooltips.html">Tooltips</a>
                                </nav>
                            </div>
                            <!-- Sidenav Accordion (Utilities)-->
                            <!-- <a class="nav-link collapsed" href="javascript:void(0);" data-bs-toggle="collapse" data-bs-target="#collapseUtilities" aria-expanded="false" aria-controls="collapseUtilities">
                                <div class="nav-link-icon"><i data-feather="tool"></i></div>
                                Utilities
                                <div class="sidenav-collapse-arrow"><i class="fas fa-angle-down"></i></div>
                            </a> -->
                            <div class="collapse" id="collapseUtilities" data-bs-parent="#accordionSidenav">
                                <nav class="sidenav-menu-nested nav">
                                    <a class="nav-link" href="animations.html">Animations</a>
                                    <a class="nav-link" href="background.html">Background</a>
                                    <a class="nav-link" href="borders.html">Borders</a>
                                    <a class="nav-link" href="lift.html">Lift</a>
                                    <a class="nav-link" href="shadows.html">Shadows</a>
                                    <a class="nav-link" href="typography.html">Typography</a>
                                </nav>
                            </div>
                            <!-- Sidenav Heading (Addons)-->
                            <!-- <div class="sidenav-menu-heading">Plugins</div> -->
                            <!-- Sidenav Link (Charts)-->
                            <!-- <a class="nav-link" href="charts.html">
                                <div class="nav-link-icon"><i data-feather="bar-chart"></i></div>
                                Charts
                            </a> -->
                            <!-- Sidenav Link (Tables)-->
                            <!-- <a class="nav-link" href="tables.html">
                                <div class="nav-link-icon"><i data-feather="filter"></i></div>
                                Tables
                            </a> -->
                        </div>
                    </div>
                    <!-- Sidenav Footer-->
                    <div class="sidenav-footer">
                        <div class="sidenav-footer-content">
                            <?php if(auth()->guard()->check()): ?>
                            <div class="sidenav-footer-subtitle">Logged in as:</div>
                            <div class="sidenav-footer-title"><?php echo e(auth()->user()->name); ?></div>  
                            <?php
                                $allRoles = auth()->user()->getAllAssignmentRoles();
                            ?>
                            <?php if($allRoles && $allRoles->count() > 0): ?>
                                <div class="sidenav-footer-subtitle">
                                    <?php if($allRoles->count() == 1): ?>
                                        Role: <?php echo e($allRoles->first()->display_name); ?>

                                    <?php else: ?>
                                        Roles: 
                                        <?php $__currentLoopData = $allRoles; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $role): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                            <?php echo e($role->display_name); ?><?php if(!$loop->last): ?>, <?php endif; ?>
                                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                    <?php endif; ?>
                                </div>
                                <?php if($allRoles->count() > 1): ?>
                                    <div class="sidenav-footer-subtitle text-muted" style="font-size: 0.75rem;">
                                        <i class="fas fa-info-circle"></i> <?php echo e($allRoles->count()); ?> Active Roles
                                    </div>
                                <?php endif; ?>
                            <?php else: ?>
                                <div class="sidenav-footer-subtitle">Role: <?php echo e(auth()->user()->getPrimaryRole() ?? 'No Role'); ?></div>
                            <?php endif; ?>
                            <?php else: ?>
                            <div class="sidenav-footer-subtitle">Please login</div>
                            <div class="sidenav-footer-title">Guest User</div>
                            <div class="sidenav-footer-subtitle">No Role</div>
                            <?php endif; ?>
                        </div>
                    </div>
                </nav><?php /**PATH D:\DigitalNeww\digitalnew\resources\views/partials/sidebar.blade.php ENDPATH**/ ?>