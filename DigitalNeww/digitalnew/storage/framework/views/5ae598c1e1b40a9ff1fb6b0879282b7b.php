

<?php $__env->startSection('content'); ?>
<div class="container-fluid px-4 mt-4">
    <!-- Header Section -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h1 class="h2 mb-1 text-primary">
                        <i class="fas fa-tachometer-alt me-3"></i>Hierarchy Dashboard
                    </h1>
                    <p class="text-muted mb-0">Comprehensive overview of your organizational structure and performance metrics</p>
                </div>
                <div class="btn-group" role="group">
                    <a href="<?php echo e(route('new_hierarchy.index')); ?>" class="btn btn-outline-primary">
                        <i class="fas fa-sitemap me-2"></i>Full Hierarchy
                    </a>
                    <a href="<?php echo e(route('groups.index')); ?>" class="btn btn-outline-success">
                        <i class="fas fa-plus me-2"></i>Manage Groups
                    </a>
                    <button class="btn btn-outline-info" onclick="refreshDashboard()">
                        <i class="fas fa-sync-alt me-2"></i>Refresh
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Key Performance Indicators -->
    <div class="row mb-4">
        <div class="col-lg-3 col-md-6 mb-3">
            <div class="card kpi-card bg-gradient-primary text-white shadow-lg border-0">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h3 class="mb-1 fw-bold"><?php echo e($stats['total_groups']); ?></h3>
                            <p class="mb-0 opacity-75">Active Groups</p>
                            <small class="opacity-50"><?php echo e($groups->count()); ?> Total (Debug: <?php echo e($stats['total_groups']); ?> in stats)</small>
                        </div>
                        <div class="kpi-icon">
                            <i class="fas fa-layer-group fa-3x"></i>
                        </div>
                    </div>
                    <div class="kpi-trend mt-2">
                        <i class="fas fa-arrow-up text-success"></i>
                        <span class="small">+12% this month</span>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-lg-3 col-md-6 mb-3">
            <div class="card kpi-card bg-gradient-success text-white shadow-lg border-0">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h3 class="mb-1 fw-bold"><?php echo e($stats['total_assignments']); ?></h3>
                            <p class="mb-0 opacity-75">Active Assignments</p>
                            <small class="opacity-50"><?php echo e($stats['total_posts']); ?> Posts</small>
                        </div>
                        <div class="kpi-icon">
                            <i class="fas fa-user-check fa-3x"></i>
                        </div>
                    </div>
                    <div class="kpi-trend mt-2">
                        <i class="fas fa-arrow-up text-success"></i>
                        <span class="small">+8% this month</span>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-lg-3 col-md-6 mb-3">
            <div class="card kpi-card bg-gradient-warning text-white shadow-lg border-0">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h3 class="mb-1 fw-bold"><?php echo e($stats['total_manager_assignments']); ?></h3>
                            <p class="mb-0 opacity-75">Manager Relations</p>
                            <small class="opacity-50"><?php echo e($stats['total_employees']); ?> Employees</small>
                        </div>
                        <div class="kpi-icon">
                            <i class="fas fa-user-tie fa-3x"></i>
                        </div>
                    </div>
                    <div class="kpi-trend mt-2">
                        <i class="fas fa-arrow-up text-success"></i>
                        <span class="small">+5% this month</span>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-lg-3 col-md-6 mb-3">
            <div class="card kpi-card bg-gradient-info text-white shadow-lg border-0">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h3 class="mb-1 fw-bold"><?php echo e($stats['total_locations']); ?></h3>
                            <p class="mb-0 opacity-75">Active Locations</p>
                            <small class="opacity-50">Geographic Coverage</small>
                        </div>
                        <div class="kpi-icon">
                            <i class="fas fa-map-marker-alt fa-3x"></i>
                        </div>
                    </div>
                    <div class="kpi-trend mt-2">
                        <i class="fas fa-minus text-warning"></i>
                        <span class="small">No change</span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Analytics Section -->
    <div class="row mb-4">
        <!-- Organizational Structure Chart -->
        <div class="col-lg-8 mb-4">
            <div class="card shadow-lg border-0 h-100">
                <div class="card-header bg-gradient-dark text-white">
                    <div class="d-flex justify-content-between align-items-center">
                        <h5 class="mb-0">
                            <i class="fas fa-chart-pie me-2"></i>Organizational Structure Analysis
                        </h5>
                        <div class="btn-group btn-group-sm" role="group">
                            <button class="btn btn-light active" onclick="switchChart('pie')">Pie</button>
                            <button class="btn btn-light" onclick="switchChart('bar')">Bar</button>
                            <button class="btn btn-light" onclick="switchChart('doughnut')">Doughnut</button>
                        </div>
                    </div>
                </div>
                <div class="card-body">
                    <div class="chart-container" style="position: relative; height: 300px;">
                        <canvas id="orgStructureChart"></canvas>
                    </div>
                    <div class="row mt-3">
                        <div class="col-6">
                            <div class="chart-legend">
                                <div class="legend-item">
                                    <span class="legend-color bg-primary"></span>
                                    <span>Groups (<?php echo e($stats['total_groups']); ?>)</span>
                                </div>
                                <div class="legend-item">
                                    <span class="legend-color bg-success"></span>
                                    <span>Posts (<?php echo e($stats['total_posts']); ?>)</span>
                                </div>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="chart-legend">
                                <div class="legend-item">
                                    <span class="legend-color bg-info"></span>
                                    <span>Assignments (<?php echo e($stats['total_assignments']); ?>)</span>
                                </div>
                                <div class="legend-item">
                                    <span class="legend-color bg-warning"></span>
                                    <span>Managers (<?php echo e($stats['total_manager_assignments']); ?>)</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Quick Stats -->
        <div class="col-lg-4 mb-4">
            <div class="card shadow-lg border-0 h-100">
                <div class="card-header bg-gradient-secondary text-white">
                    <h5 class="mb-0">
                        <i class="fas fa-chart-line me-2"></i>Quick Insights
                    </h5>
                </div>
                <div class="card-body">
                    <div class="insights-list">
                        <div class="insight-item">
                            <div class="insight-icon bg-primary">
                                <i class="fas fa-users"></i>
                            </div>
                            <div class="insight-content">
                                <h6 class="mb-1">Employee Distribution</h6>
                                <p class="mb-0 small text-muted">
                                    <?php echo e(round(($stats['total_assignments'] / max($stats['total_employees'], 1)) * 100, 1)); ?>% of employees are actively assigned
                                </p>
                            </div>
                        </div>
                        <div class="insight-item">
                            <div class="insight-icon bg-success">
                                <i class="fas fa-briefcase"></i>
                            </div>
                            <div class="insight-content">
                                <h6 class="mb-1">Post Utilization</h6>
                                <p class="mb-0 small text-muted">
                                    Average <?php echo e(round($stats['total_assignments'] / max($stats['total_posts'], 1), 1)); ?> assignments per post
                                </p>
                            </div>
                        </div>
                        <div class="insight-item">
                            <div class="insight-icon bg-warning">
                                <i class="fas fa-layer-group"></i>
                            </div>
                            <div class="insight-content">
                                <h6 class="mb-1">Group Efficiency</h6>
                                <p class="mb-0 small text-muted">
                                    <?php echo e(round($stats['total_posts'] / max($stats['total_groups'], 1), 1)); ?> posts per group on average
                                </p>
                            </div>
                        </div>
                        <div class="insight-item">
                            <div class="insight-icon bg-info">
                                <i class="fas fa-user-tie"></i>
                            </div>
                            <div class="insight-content">
                                <h6 class="mb-1">Management Ratio</h6>
                                <p class="mb-0 small text-muted">
                                    1 manager for every <?php echo e(round($stats['total_employees'] / max($stats['total_manager_assignments'], 1), 1)); ?> employees
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Detailed Overview Section -->
    <div class="row">
        <!-- Top Groups Performance -->
        <div class="col-lg-6 mb-4">
            <div class="card shadow-lg border-0 h-100">
                <div class="card-header bg-gradient-primary text-white">
                    <div class="d-flex justify-content-between align-items-center">
                        <h5 class="mb-0">
                            <i class="fas fa-trophy me-2"></i>Top Performing Groups
                        </h5>
                        <a href="<?php echo e(route('groups.index')); ?>" class="btn btn-light btn-sm">
                            <i class="fas fa-external-link-alt me-1"></i>Manage
                        </a>
                    </div>
                </div>
                <div class="card-body">
                    <!-- Debug: Groups count = <?php echo e($groups->count()); ?> -->
                    <?php if($groups->count() > 0): ?>
                        <div class="performance-list">
                            <?php $__currentLoopData = $groups->take(5); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $group): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <div class="performance-item">
                                <div class="performance-rank">
                                    <span class="rank-badge rank-<?php echo e($index + 1); ?>"><?php echo e($index + 1); ?></span>
                                </div>
                                <div class="performance-content">
                                    <div class="d-flex justify-content-between align-items-center">
                                        <div>
                                            <h6 class="mb-1 fw-bold"><?php echo e($group->name); ?></h6>
                                            <small class="text-muted">ID: <?php echo e($group->group_id); ?></small>
                                        </div>
                                        <div class="performance-stats">
                                            <div class="stat-item">
                                                <span class="stat-value"><?php echo e($group->posts->count()); ?></span>
                                                <span class="stat-label">Posts</span>
                                            </div>
                                            <div class="stat-item">
                                                <span class="stat-value"><?php echo e($group->posts->sum(function($post) { return $post->assignments->where('unassigned_at', null)->count(); })); ?></span>
                                                <span class="stat-label">Active</span>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="performance-bar">
                                        <div class="progress" style="height: 6px;">
                                            <div class="progress-bar bg-primary" style="width: <?php echo e(min(100, ($group->posts->count() / max($groups->max('posts.count'), 1)) * 100)); ?>%"></div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </div>
                    <?php else: ?>
                        <div class="empty-state text-center py-4">
                            <i class="fas fa-layer-group fa-3x text-muted mb-3"></i>
                            <h6 class="text-muted">No Groups Found</h6>
                            <p class="small text-muted">Start by creating your first group</p>
                            <a href="<?php echo e(route('groups.index')); ?>" class="btn btn-primary btn-sm">
                                <i class="fas fa-plus me-2"></i>Create Group
                            </a>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <!-- Recent Activity & Alerts -->
        <div class="col-lg-6 mb-4">
            <div class="card shadow-lg border-0 h-100">
                <div class="card-header bg-gradient-info text-white">
                    <div class="d-flex justify-content-between align-items-center">
                        <h5 class="mb-0">
                            <i class="fas fa-bell me-2"></i>Recent Activity & Alerts
                        </h5>
                        <span class="badge bg-light text-dark"><?php echo e($activeAssignments->count()); ?> New</span>
                    </div>
                </div>
                <div class="card-body">
                    <?php if($activeAssignments->count() > 0): ?>
                        <div class="activity-feed">
                            <?php $__currentLoopData = $activeAssignments->take(6); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $assignment): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <div class="activity-item">
                                <div class="activity-icon bg-success">
                                    <i class="fas fa-user-plus"></i>
                                </div>
                                <div class="activity-content">
                                    <div class="d-flex justify-content-between align-items-start">
                                        <div>
                                            <h6 class="mb-1 fw-bold"><?php echo e($assignment->employee->name ?? 'N/A'); ?></h6>
                                            <p class="mb-1 small text-muted">
                                                <i class="fas fa-briefcase me-1"></i>
                                                Assigned to <?php echo e($assignment->post->user ?? 'N/A'); ?>

                                            </p>
                                            <p class="mb-0 small text-muted">
                                                <i class="fas fa-map-marker-alt me-1"></i>
                                                <?php echo e($assignment->location->name ?? 'N/A'); ?>

                                            </p>
                                        </div>
                                        <div class="activity-time">
                                            <small class="text-muted"><?php echo e($assignment->created_at->diffForHumans()); ?></small>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </div>
                    <?php else: ?>
                        <div class="empty-state text-center py-4">
                            <i class="fas fa-bell-slash fa-3x text-muted mb-3"></i>
                            <h6 class="text-muted">No Recent Activity</h6>
                            <p class="small text-muted">No recent assignments found</p>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>

    <!-- Manager Network Overview -->
    <div class="row">
        <div class="col-12">
            <div class="card shadow-lg border-0">
                <div class="card-header bg-gradient-warning text-white">
                    <div class="d-flex justify-content-between align-items-center">
                        <h5 class="mb-0">
                            <i class="fas fa-network-wired me-2"></i>Management Network Overview
                        </h5>
                        <a href="<?php echo e(route('manager_assignment.index')); ?>" class="btn btn-light btn-sm">
                            <i class="fas fa-external-link-alt me-1"></i>Manage Network
                        </a>
                    </div>
                </div>
                <div class="card-body">
                    <?php if($managerAssignments->count() > 0): ?>
                        <div class="row g-4">
                            <?php $__currentLoopData = $managerAssignments->take(8); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $assignment): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <div class="col-lg-3 col-md-6">
                                <div class="network-card">
                                    <div class="network-header">
                                        <div class="manager-info">
                                            <div class="manager-avatar bg-warning">
                                                <i class="fas fa-user-tie"></i>
                                            </div>
                                            <div class="manager-details">
                                                <h6 class="mb-0 fw-bold"><?php echo e($assignment->manager->name ?? 'N/A'); ?></h6>
                                                <small class="text-muted">Manager</small>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="network-body">
                                        <div class="employee-info">
                                            <div class="employee-avatar bg-info">
                                                <i class="fas fa-user"></i>
                                            </div>
                                            <div class="employee-details">
                                                <h6 class="mb-0"><?php echo e($assignment->employee->name ?? 'N/A'); ?></h6>
                                                <small class="text-muted">Employee</small>
                                            </div>
                                        </div>
                                        <div class="network-path">
                                            <i class="fas fa-arrow-right text-muted"></i>
                                            <span class="small text-muted">
                                                <?php echo e($assignment->group->name ?? 'N/A'); ?> → <?php echo e($assignment->managerGroup->name ?? 'N/A'); ?>

                                            </span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </div>
                        <?php if($managerAssignments->count() > 8): ?>
                            <div class="text-center mt-4">
                                <button class="btn btn-outline-primary" onclick="showAllManagers()">
                                    <i class="fas fa-eye me-2"></i>View All <?php echo e($managerAssignments->count()); ?> Manager Relationships
                                </button>
                            </div>
                        <?php endif; ?>
                    <?php else: ?>
                        <div class="empty-state text-center py-5">
                            <i class="fas fa-network-wired fa-4x text-muted mb-4"></i>
                            <h4 class="text-muted mb-3">No Management Network</h4>
                            <p class="text-muted mb-4">Start building your management hierarchy by creating manager-employee relationships.</p>
                            <a href="<?php echo e(route('manager_assignment.index')); ?>" class="btn btn-warning btn-lg">
                                <i class="fas fa-plus me-2"></i>Create Manager Assignment
                            </a>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('styles'); ?>
<style>
    /* Custom Gradient Backgrounds */
    .bg-gradient-primary {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    }
    .bg-gradient-success {
        background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
    }
    .bg-gradient-warning {
        background: linear-gradient(135deg, #43e97b 0%, #38f9d7 100%);
    }
    .bg-gradient-info {
        background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%);
    }
    .bg-gradient-secondary {
        background: linear-gradient(135deg, #a8edea 0%, #fed6e3 100%);
    }
    .bg-gradient-dark {
        background: linear-gradient(135deg, #2c3e50 0%, #34495e 100%);
    }

    /* KPI Cards */
    .kpi-card {
        transition: all 0.3s ease;
        border-radius: 15px;
        overflow: hidden;
    }
    .kpi-card:hover {
        transform: translateY(-10px);
        box-shadow: 0 20px 40px rgba(0,0,0,0.2);
    }
    .kpi-icon {
        opacity: 0.3;
        transform: rotate(-15deg);
        transition: all 0.3s ease;
    }
    .kpi-card:hover .kpi-icon {
        opacity: 0.5;
        transform: rotate(0deg) scale(1.1);
    }
    .kpi-trend {
        font-size: 0.8rem;
    }

    /* Chart Styling */
    .chart-legend {
        display: flex;
        flex-direction: column;
        gap: 8px;
    }
    .legend-item {
        display: flex;
        align-items: center;
        gap: 8px;
        font-size: 0.9rem;
    }
    .legend-color {
        width: 12px;
        height: 12px;
        border-radius: 2px;
    }

    /* Insights */
    .insights-list {
        display: flex;
        flex-direction: column;
        gap: 20px;
    }
    .insight-item {
        display: flex;
        align-items: center;
        gap: 15px;
        padding: 15px;
        background: rgba(0,0,0,0.02);
        border-radius: 10px;
        transition: all 0.3s ease;
    }
    .insight-item:hover {
        background: rgba(0,0,0,0.05);
        transform: translateX(5px);
    }
    .insight-icon {
        width: 40px;
        height: 40px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        font-size: 1.2rem;
    }

    /* Performance Items */
    .performance-list {
        display: flex;
        flex-direction: column;
        gap: 15px;
    }
    .performance-item {
        display: flex;
        align-items: center;
        gap: 15px;
        padding: 15px;
        background: rgba(0,0,0,0.02);
        border-radius: 10px;
        transition: all 0.3s ease;
    }
    .performance-item:hover {
        background: rgba(0,0,0,0.05);
        transform: translateX(5px);
    }
    .performance-rank {
        flex-shrink: 0;
    }
    .rank-badge {
        width: 30px;
        height: 30px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: bold;
        font-size: 0.9rem;
        color: white;
    }
    .rank-1 { background: linear-gradient(135deg, #ffd700, #ffed4e); color: #333; }
    .rank-2 { background: linear-gradient(135deg, #c0c0c0, #e8e8e8); color: #333; }
    .rank-3 { background: linear-gradient(135deg, #cd7f32, #daa520); color: white; }
    .rank-4, .rank-5 { background: linear-gradient(135deg, #6c757d, #868e96); color: white; }
    .performance-stats {
        display: flex;
        gap: 20px;
    }
    .stat-item {
        text-align: center;
    }
    .stat-value {
        display: block;
        font-size: 1.2rem;
        font-weight: bold;
        color: #495057;
    }
    .stat-label {
        font-size: 0.8rem;
        color: #6c757d;
    }
    .performance-bar {
        margin-top: 8px;
    }

    /* Activity Feed */
    .activity-feed {
        display: flex;
        flex-direction: column;
        gap: 15px;
        max-height: 400px;
        overflow-y: auto;
    }
    .activity-item {
        display: flex;
        align-items: flex-start;
        gap: 15px;
        padding: 15px;
        background: rgba(0,0,0,0.02);
        border-radius: 10px;
        transition: all 0.3s ease;
    }
    .activity-item:hover {
        background: rgba(0,0,0,0.05);
        transform: translateX(5px);
    }
    .activity-icon {
        width: 35px;
        height: 35px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        font-size: 0.9rem;
        flex-shrink: 0;
    }
    .activity-time {
        font-size: 0.8rem;
        color: #6c757d;
    }

    /* Network Cards */
    .network-card {
        background: white;
        border-radius: 15px;
        padding: 20px;
        box-shadow: 0 5px 15px rgba(0,0,0,0.08);
        transition: all 0.3s ease;
        border: 1px solid rgba(0,0,0,0.05);
    }
    .network-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 15px 35px rgba(0,0,0,0.15);
    }
    .network-header {
        margin-bottom: 15px;
    }
    .manager-info {
        display: flex;
        align-items: center;
        gap: 12px;
    }
    .manager-avatar, .employee-avatar {
        width: 40px;
        height: 40px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        font-size: 1.2rem;
    }
    .employee-info {
        display: flex;
        align-items: center;
        gap: 12px;
        margin-bottom: 10px;
    }
    .network-path {
        display: flex;
        align-items: center;
        gap: 8px;
        padding: 8px 12px;
        background: rgba(0,0,0,0.05);
        border-radius: 8px;
    }

    /* Empty State */
    .empty-state {
        padding: 3rem 2rem;
    }

    /* Animations */
    .fade-in {
        animation: fadeIn 0.6s ease-in;
    }
    @keyframes fadeIn {
        from { opacity: 0; transform: translateY(30px); }
        to { opacity: 1; transform: translateY(0); }
    }

    .slide-in {
        animation: slideIn 0.4s ease-out;
    }
    @keyframes slideIn {
        from { transform: translateX(-30px); opacity: 0; }
        to { transform: translateX(0); opacity: 1; }
    }

    /* Responsive Design */
    @media (max-width: 768px) {
        .kpi-card .card-body {
            padding: 1rem;
        }
        .kpi-icon {
            font-size: 2rem !important;
        }
        .performance-stats {
            flex-direction: column;
            gap: 10px;
        }
        .network-card {
            margin-bottom: 1rem;
        }
    }
</style>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('scripts'); ?>
<!-- Chart.js -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
let orgStructureChart;

// Initialize dashboard
document.addEventListener('DOMContentLoaded', function() {
    initializeCharts();
    initializeAnimations();
    initializeTooltips();
});

// Initialize Charts
function initializeCharts() {
    const ctx = document.getElementById('orgStructureChart').getContext('2d');
    
    orgStructureChart = new Chart(ctx, {
        type: 'pie',
        data: {
            labels: ['Groups', 'Posts', 'Assignments', 'Managers'],
            datasets: [{
                data: [
                    <?php echo e($stats['total_groups']); ?>,
                    <?php echo e($stats['total_posts']); ?>,
                    <?php echo e($stats['total_assignments']); ?>,
                    <?php echo e($stats['total_manager_assignments']); ?>

                ],
                backgroundColor: [
                    '#667eea',
                    '#f093fb',
                    '#4facfe',
                    '#43e97b'
                ],
                borderWidth: 0,
                hoverOffset: 10
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    display: false
                },
                tooltip: {
                    backgroundColor: 'rgba(0,0,0,0.8)',
                    titleColor: 'white',
                    bodyColor: 'white',
                    borderColor: 'rgba(255,255,255,0.1)',
                    borderWidth: 1
                }
            },
            animation: {
                animateRotate: true,
                animateScale: true,
                duration: 2000
            }
        }
    });
}

// Switch Chart Type
function switchChart(type) {
    // Update button states
    document.querySelectorAll('.btn-group .btn').forEach(btn => btn.classList.remove('active'));
    event.target.classList.add('active');
    
    // Update chart type
    orgStructureChart.config.type = type;
    orgStructureChart.update('active');
}

// Initialize Animations
function initializeAnimations() {
    // Animate KPI cards
    const kpiCards = document.querySelectorAll('.kpi-card');
    kpiCards.forEach((card, index) => {
        card.style.animationDelay = `${index * 0.1}s`;
        card.classList.add('fade-in');
    });

    // Animate other cards
    const cards = document.querySelectorAll('.card');
    cards.forEach((card, index) => {
        if (!card.classList.contains('kpi-card')) {
            card.style.animationDelay = `${(index + kpiCards.length) * 0.1}s`;
            card.classList.add('fade-in');
        }
    });
}

// Initialize Tooltips
function initializeTooltips() {
    if (typeof bootstrap !== 'undefined') {
        const tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
        tooltipTriggerList.map(function (tooltipTriggerEl) {
            return new bootstrap.Tooltip(tooltipTriggerEl);
        });
    }
}

// Refresh Dashboard
function refreshDashboard() {
    const refreshBtn = event.target.closest('button');
    const icon = refreshBtn.querySelector('i');
    
    // Add spinning animation
    icon.classList.add('fa-spin');
    refreshBtn.disabled = true;
    
    // Simulate refresh (in real app, this would reload data)
    setTimeout(() => {
        icon.classList.remove('fa-spin');
        refreshBtn.disabled = false;
        
        // Show success message
        showNotification('Dashboard refreshed successfully!', 'success');
    }, 2000);
}

// Show All Managers
function showAllManagers() {
    // In a real app, this would show a modal or navigate to a detailed view
    showNotification('Opening detailed manager network view...', 'info');
}

// Show Notification
function showNotification(message, type = 'info') {
    // Create notification element
    const notification = document.createElement('div');
    notification.className = `alert alert-${type} alert-dismissible fade show position-fixed`;
    notification.style.cssText = 'top: 20px; right: 20px; z-index: 9999; min-width: 300px;';
    notification.innerHTML = `
        ${message}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    `;
    
    document.body.appendChild(notification);
    
    // Auto remove after 3 seconds
    setTimeout(() => {
        if (notification.parentNode) {
            notification.parentNode.removeChild(notification);
        }
    }, 3000);
}

// Add KPI card click handlers
document.addEventListener('DOMContentLoaded', function() {
    const kpiCards = document.querySelectorAll('.kpi-card');
    kpiCards.forEach(card => {
        card.addEventListener('click', function() {
            // Add pulse animation
            this.style.animation = 'pulse 0.6s ease-in-out';
            setTimeout(() => {
                this.style.animation = '';
            }, 600);
            
            // Show related data (in real app, this would filter/navigate)
            const title = this.querySelector('p').textContent;
            showNotification(`Viewing details for: ${title}`, 'info');
        });
    });
});

// Add pulse animation CSS
const style = document.createElement('style');
style.textContent = `
    @keyframes pulse {
        0% { transform: scale(1); }
        50% { transform: scale(1.05); }
        100% { transform: scale(1); }
    }
`;
document.head.appendChild(style);
</script>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\DigitalNeww\digitalnew\resources\views/hierarchy/dashboard.blade.php ENDPATH**/ ?>