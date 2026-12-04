
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Doctor Dashboard - LLCC3rd</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@300;400;500;700&display=swap" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Roboto', sans-serif;
            background: #f8fafc;
            color: #333;
            line-height: 1.6;
            overflow-x: hidden;
        }

        .dashboard-container {
            display: flex;
            min-height: 100vh;
        }

        /* Sidebar Styles */
        .sidebar {
            width: 280px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            position: fixed;
            height: 100vh;
            overflow-y: auto;
            z-index: 1000;
            transition: transform 0.3s ease;
        }

        .sidebar-header {
            padding: 30px 20px;
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
        }

        .logo {
            display: flex;
            align-items: center;
            gap: 15px;
        }

        .logo-icon {
            width: 50px;
            height: 50px;
            background: rgba(255, 255, 255, 0.2);
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 24px;
        }

        .logo-text {
            font-size: 20px;
            font-weight: 700;
        }

        .sidebar-nav {
            padding: 20px 0;
        }

        .nav-item {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 15px 20px;
            color: white;
            text-decoration: none;
            transition: all 0.3s ease;
            cursor: pointer;
            border-left: 3px solid transparent;
        }

        .nav-item:hover,
        .nav-item.active {
            background: rgba(255, 255, 255, 0.1);
            border-left-color: #fff;
        }

        .nav-item i:first-child {
            margin-right: 15px;
            width: 20px;
            text-align: center;
        }

        .sidebar-footer {
            padding: 20px;
            text-align: center;
            border-top: 1px solid rgba(255, 255, 255, 0.1);
            margin-top: auto;
        }

        /* Main Content */
        .main-content {
            flex: 1;
            margin-left: 280px;
            transition: margin-left 0.3s ease;
        }

        .top-header {
            background: white;
            padding: 20px 30px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
        }

        .header-left {
            display: flex;
            align-items: center;
            gap: 20px;
        }

        .menu-toggle {
            display: none;
            background: none;
            border: none;
            font-size: 20px;
            cursor: pointer;
            color: #333;
            padding: 8px;
            border-radius: 6px;
            transition: background-color 0.3s ease;
        }

        .menu-toggle:hover {
            background-color: #f1f5f9;
        }

        .header-left h1 {
            font-size: 24px;
            font-weight: 600;
            color: #333;
        }

        .header-right {
            display: flex;
            align-items: center;
            gap: 20px;
        }

        .user-info {
            display: flex;
            align-items: center;
            gap: 10px;
        }

   .user-avatar {
    width: 40px;
    height: 40px;
    border-radius: 50%;
    overflow: hidden;
    flex-shrink: 0;
    display: flex;
    align-items: center;
    justify-content: center;
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    color: white;
    font-weight: 600;
}
.user-avatar img {
    width: 40px;
    height: 40px;
    border-radius: 50%;
    object-fit: cover;
    object-position: center;
    display: block;
}

.user-avatar i {
    font-size: 18px;
}
        .logout-btn {
            background: #dc3545;
            color: white;
            padding: 10px 20px;
            border-radius: 8px;
            text-decoration: none;
            display: flex;
            align-items: center;
            gap: 8px;
            transition: all 0.3s ease;
            border: none;
            font-family: inherit;
            font-size: inherit;
            cursor: pointer;
        }

        .logout-btn:hover {
            background: #c82333;
            transform: translateY(-1px);
        }

        /* Dashboard Content */
        .dashboard-content {
            padding: 30px;
        }

        /* Metric Cards Grid */
        .metrics-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 20px;
            margin-bottom: 30px;
        }

        .metric-card {
            background: white;
            border-radius: 16px;
            padding: 25px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
            position: relative;
            overflow: hidden;
            transition: all 0.3s ease;
        }

        .metric-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.15);
        }

        .metric-card.dark {
            background: #1a1a1a;
            color: white;
        }

        .metric-value {
            font-size: 36px;
            font-weight: 700;
            margin-bottom: 8px;
            color: inherit;
        }

        .metric-label {
            font-size: 14px;
            color: #666;
            margin-bottom: 15px;
            font-weight: 500;
        }

        .metric-card.dark .metric-label {
            color: #ccc;
        }

        .progress-bar {
            width: 100%;
            height: 6px;
            background: #e2e8f0;
            border-radius: 3px;
            overflow: hidden;
            position: relative;
        }

        .metric-card.dark .progress-bar {
            background: #333;
        }

        .progress-fill {
            height: 100%;
            border-radius: 3px;
            transition: width 0.3s ease;
        }

        .progress-fill.blue {
            background: linear-gradient(90deg, #667eea 0%, #764ba2 100%);
        }

        .progress-fill.white {
            background: white;
        }

        .progress-fill.gray {
            background: #cbd5e0;
        }

        .progress-fill.pink {
            background: linear-gradient(90deg, #f687b3 0%, #f093fb 100%);
        }

        .progress-labels {
            display: flex;
            justify-content: space-between;
            font-size: 12px;
            color: #666;
            margin-top: 8px;
        }

        .metric-card.dark .progress-labels {
            color: #ccc;
        }

        /* Chart Section */
        .chart-section {
            background: white;
            border-radius: 16px;
            padding: 25px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
        }

        .chart-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 25px;
        }

        .chart-title {
            font-size: 20px;
            font-weight: 600;
            color: #333;
        }

        .chart-controls {
            display: flex;
            align-items: center;
            gap: 12px;
            flex-wrap: wrap;
        }

        .time-selector {
            display: flex;
            background: #f1f5f9;
            border-radius: 8px;
            padding: 4px;
        }

        .time-btn {
            padding: 8px 16px;
            border: none;
            background: transparent;
            border-radius: 6px;
            font-size: 14px;
            font-weight: 500;
            color: #64748b;
            cursor: pointer;
            transition: all 0.3s ease;
            white-space: nowrap;
        }

        .time-btn.active {
            background: #333;
            color: white;
        }

        .chart-type-selector {
            display: flex;
            background: #f1f5f9;
            border-radius: 8px;
            padding: 4px;
        }

        .type-btn {
            padding: 8px 12px;
            border: none;
            background: transparent;
            border-radius: 6px;
            color: #64748b;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .type-btn:hover {
            color: #333;
        }

        .type-btn.active {
            background: #333;
            color: white;
        }

        .chart-legend-hint {
            font-size: 12px;
            color: #64748b;
            margin-top: 12px;
            min-height: 18px;
        }

        .chart-container {
            position: relative;
            height: 300px;
        }

        /* Mobile Optimizations */
        @media (max-width: 1024px) {
            .dashboard-content {
                padding: 25px;
            }

            .metrics-grid {
                gap: 15px;
            }

            .metric-card {
                padding: 20px;
            }
        }

        @media (max-width: 768px) {
            .sidebar {
                transform: translateX(-100%);
            }

            .sidebar.sidebar-open {
                transform: translateX(0);
            }

            .main-content {
                margin-left: 0;
            }

            .menu-toggle {
                display: block;
            }

            .top-header {
                padding: 15px 20px;
            }

            .header-left h1 {
                font-size: 20px;
            }

            .user-info span {
                display: none;
            }

            .logout-btn {
                padding: 8px 15px;
                font-size: 14px;
            }

            .dashboard-content {
                padding: 20px;
            }

            .metrics-grid {
                grid-template-columns: 1fr;
                gap: 15px;
            }

            .metric-card {
                padding: 20px;
            }

            .metric-value {
                font-size: 32px;
            }

            .chart-header {
                flex-direction: column;
                gap: 15px;
                align-items: flex-start;
            }

            .chart-controls {
                width: 100%;
                justify-content: space-between;
            }

            .chart-title {
                font-size: 18px;
            }

            .time-selector {
                flex: 1;
                justify-content: space-between;
            }

            .time-btn {
                padding: 10px 12px;
                font-size: 13px;
            }

            .type-btn {
                padding: 10px 14px;
            }

            .chart-container {
                height: 250px;
            }

            .chart-section {
                padding: 20px;
            }

            .appointments-sections {
                display: flex;
                flex-direction: column;
                gap: 15px;
            }
        }

        @media (max-width: 480px) {
            .dashboard-content {
                padding: 15px;
            }

            .top-header {
                padding: 12px 15px;
            }

            .header-left h1 {
                font-size: 18px;
            }

            .metric-card {
                padding: 18px;
            }

            .metric-value {
                font-size: 28px;
            }

            .metric-label {
                font-size: 13px;
            }

            .progress-labels {
                font-size: 11px;
            }

            .chart-container {
                height: 200px;
            }

            .chart-section {
                padding: 15px;
            }

            .chart-title {
                font-size: 16px;
            }

            .time-btn {
                padding: 8px 10px;
                font-size: 12px;
            }
        }

        @media (max-width: 360px) {
            .dashboard-content {
                padding: 10px;
            }

            .metric-card {
                padding: 15px;
            }

            .metric-value {
                font-size: 24px;
            }

            .chart-container {
                height: 180px;
            }
        }

        /* Appointments Lists */
        .appointments-sections {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
            margin-bottom: 30px;
        }

        .section-card {
            background: white;
            border-radius: 16px;
            padding: 20px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
        }

        .section-header {
            display: flex;
            justify-content: space-between;
            align-items: baseline;
            margin-bottom: 12px;
        }

        .section-title {
            font-size: 18px;
            font-weight: 600;
            color: #333;
        }

        .section-subtitle {
            font-size: 12px;
            color: #64748b;
        }

        .appt-item {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 12px 0;
            border-bottom: 1px solid #e2e8f0;
        }

        .appt-item:last-child {
            border-bottom: none;
        }

        .appt-left {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .avatar {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 700;
        }

        .appt-name {
            font-size: 14px;
            font-weight: 600;
            color: #333;
        }

        .appt-sub {
            font-size: 12px;
            color: #64748b;
        }

        .appt-right {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .time-badge {
            background: #f1f5f9;
            color: #334155;
            font-size: 12px;
            padding: 6px 10px;
            border-radius: 999px;
            white-space: nowrap;
        }

        .status-badge {
            font-size: 12px;
            padding: 6px 10px;
            border-radius: 999px;
            font-weight: 600;
            white-space: nowrap;
        }

        .status-badge.pending { background: rgba(255, 193, 7, 0.15); color: #a07900; }
        .status-badge.confirmed { background: rgba(40, 167, 69, 0.15); color: #1f7a37; }
        .status-badge.completed { background: rgba(23, 162, 184, 0.15); color: #0e6b79; }
        .status-badge.cancelled { background: rgba(220, 53, 69, 0.15); color: #92212c; }
        .status-badge.no_show { background: rgba(111, 66, 193, 0.15); color: #5b3aa8; }

        .empty-state {
            font-size: 13px;
            color: #64748b;
            padding: 8px 0;
        }

        /* Horizontal slider */
        .slider {
            position: relative;
        }

        .scroll-container {
            display: flex;
            gap: 12px;
            overflow-x: auto;
            scroll-snap-type: x mandatory;
            -webkit-overflow-scrolling: touch;
            padding-bottom: 6px;
        }

        .scroll-container::-webkit-scrollbar { height: 6px; }
        .scroll-container::-webkit-scrollbar-track { background: #f1f5f9; border-radius: 999px; }
        .scroll-container::-webkit-scrollbar-thumb { background: #cbd5e1; border-radius: 999px; }

        .appt-card {
            flex: 0 0 260px;
            min-width: 260px;
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 12px;
            padding: 12px 14px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
            scroll-snap-align: start;
        }

        .nav-btn {
            position: absolute;
            top: 50%;
            transform: translateY(-50%);
            background: rgba(255,255,255,0.9);
            border: 1px solid #e2e8f0;
            box-shadow: 0 2px 8px rgba(0,0,0,0.08);
            width: 32px;
            height: 32px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            color: #334155;
        }

        .nav-btn.prev { left: -8px; }
        .nav-btn.next { right: -8px; }

        .nav-label { display: none; font-size: 12px; font-weight: 600; }

        @media (max-width: 768px) {
            .appt-card {
                min-width: calc(100vw - 80px);
                max-width: calc(100vw - 80px);
                flex: 0 0 calc(100vw - 80px);
            }

            .scroll-container {
                scroll-snap-type: x mandatory;
                scroll-behavior: smooth;
            }

            .nav-btn {
                width: auto;
                height: 36px;
                padding: 0 10px;
                gap: 6px;
                z-index: 10;
            }

            .nav-btn.prev { left: 6px; }
            .nav-btn.next { right: 6px; }
            .nav-label { display: inline; }
            .slider { position: relative; }

            .appointments-sections {
                display: flex;
                flex-direction: column;
                gap: 16px;
            }

        .notification-wrapper {
    position: relative;
}

.notification-bell {
    position: relative;
    display: flex;
    align-items: center;
    justify-content: center;
    width: 42px;
    height: 42px;
    background: #f1f5f9;
    color: #667eea;
    border-radius: 50%;
    text-decoration: none;
    font-size: 18px;
    transition: 0.3s;
}

.notification-bell:hover {
    background: #667eea;
    color: white;
}

.notification-count {
    position: absolute;
    top: -5px;
    right: -5px;
    background: #dc3545;
    color: white;
    font-size: 11px;
    font-weight: bold;
    min-width: 19px;
    height: 19px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    padding: 2px;
}
 .user-avatar {
            width: 40px;
            height: 40px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-weight: 600;
        }
        }
    </style>
</head>

<body>
    <div class="dashboard-container">

        
        <?php echo $__env->make('doctor.sidebar-doctor', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

        
        <div class="main-content">

            
            <header class="top-header">
                <div class="header-left">
                    <button class="menu-toggle" id="menuToggle" type="button">
                        <i class="fas fa-bars"></i>
                    </button>
                    <h1>Dashboard</h1>
                </div>

                <div class="header-right">
                    
<div class="notification-wrapper">
    <a href="<?php echo e(route('doctor.notifications')); ?>" class="notification-bell">
        <i class="fas fa-bell"></i>

        <?php if(($unreadNotificationsCount ?? 0) > 0): ?>
            <span class="notification-count">
                <?php echo e($unreadNotificationsCount); ?>

            </span>
        <?php endif; ?>
    </a>
</div>
                 
<div class="user-info">
    <span>
        Welcome, Dr.
        <?php echo e(data_get($doctor, 'first_name', '')); ?>

        <?php echo e(data_get($doctor, 'last_name', '')); ?>

    </span>

    <div class="user-avatar">
        <?php if(!empty($doctor->profile_picture)): ?>
            <img
                src="<?php echo e(asset('storage/profile_pictures/' . $doctor->profile_picture)); ?>"
                alt="Dr. <?php echo e($doctor->first_name); ?> <?php echo e($doctor->last_name); ?>"
            >
        <?php else: ?>
            <i class="fas fa-user-md"></i>
        <?php endif; ?>
    </div>
</div>

            </header>

            
            <div class="dashboard-content">

                
                <div class="metrics-grid">

                    <div class="metric-card dark">
                        <div class="metric-value"><?php echo e($total_appointments ?? 0); ?></div>
                        <div class="metric-label">Total Appointments</div>
                        <div class="progress-bar">
                            <div class="progress-fill white"
                                 style="width: <?php echo e(min((($total_appointments ?? 0) / 100) * 100, 100)); ?>%">
                            </div>
                        </div>
                        <div class="progress-labels">
                            <span>0%</span>
                            <span><?php echo e(min((($total_appointments ?? 0) / 100) * 100, 100)); ?>%</span>
                        </div>
                    </div>

                    <div class="metric-card">
                        <div class="metric-value"><?php echo e($today_appointments ?? 0); ?></div>
                        <div class="metric-label">Today's Appointments</div>
                        <div class="progress-bar">
                            <div class="progress-fill blue"
                                 style="width: <?php echo e(min((($today_appointments ?? 0) / 20) * 100, 100)); ?>%">
                            </div>
                        </div>
                        <div class="progress-labels">
                            <span>0%</span>
                            <span><?php echo e(min((($today_appointments ?? 0) / 20) * 100, 100)); ?>%</span>
                        </div>
                    </div>

                    <div class="metric-card">
                        <div class="metric-value"><?php echo e($total_patients ?? 0); ?></div>
                        <div class="metric-label">Total Patients</div>
                        <div class="progress-bar">
                            <div class="progress-fill gray"
                                 style="width: <?php echo e(min((($total_patients ?? 0) / 50) * 100, 100)); ?>%">
                            </div>
                        </div>
                        <div class="progress-labels">
                            <span>0%</span>
                            <span><?php echo e(min((($total_patients ?? 0) / 50) * 100, 100)); ?>%</span>
                        </div>
                    </div>

                    <div class="metric-card">
                        <div class="metric-value"><?php echo e($pending_appointments ?? 0); ?></div>
                        <div class="metric-label">Pending Appointments</div>
                        <div class="progress-bar">
                            <div class="progress-fill pink"
                                 style="width: <?php echo e(min((($pending_appointments ?? 0) / 30) * 100, 100)); ?>%">
                            </div>
                        </div>
                        <div class="progress-labels">
                            <span>0%</span>
                            <span><?php echo e(min((($pending_appointments ?? 0) / 30) * 100, 100)); ?>%</span>
                        </div>
                    </div>

                </div>

                
                <div class="appointments-sections">

                    
                    <div class="section-card">
                        <div class="section-header">
                            <div class="section-title">Today's Appointments</div>
                            <div class="section-subtitle"><?php echo e(now()->format('F j, Y')); ?></div>
                        </div>

                        <?php if(empty($todaysAppointments)): ?>
                            <div class="empty-state">No appointments today.</div>

                            <div class="slider" style="margin-top: 8px;">
                                <button class="nav-btn next" data-target="todaySlider" type="button">
                                    <span class="nav-label">Next</span>
                                    <i class="fas fa-chevron-right"></i>
                                </button>
                            </div>
                        <?php else: ?>
                            <div class="slider">
                                <button class="nav-btn prev" data-target="todaySlider" type="button">
                                    <i class="fas fa-chevron-left"></i>
                                    <span class="nav-label">Prev</span>
                                </button>

                                <div class="scroll-container" id="todaySlider">
                                    <?php $__currentLoopData = $todaysAppointments; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $appt): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                        <div class="appt-card">
                                            <div class="appt-left">
                                                <div class="avatar">
                                                    <?php echo e(strtoupper(substr(data_get($appt, 'patient_first_name', ''), 0, 1) . substr(data_get($appt, 'patient_last_name', ''), 0, 1))); ?>

                                                </div>

                                                <div>
                                                    <div class="appt-name">
                                                        <?php echo e(data_get($appt, 'patient_first_name', '')); ?>

                                                        <?php echo e(data_get($appt, 'patient_last_name', '')); ?>

                                                    </div>

                                                    <div class="appt-sub">
                                                        <?php echo e(ucwords(str_replace('_', ' ', data_get($appt, 'appointment_type', '')))); ?>

                                                    </div>
                                                </div>
                                            </div>

                                            <div class="appt-right">
                                                <span class="time-badge">
                                                    <?php echo e(\Carbon\Carbon::parse(data_get($appt, 'appointment_time'))->format('g:i A')); ?>

                                                </span>

                                                <span class="status-badge <?php echo e(strtolower(data_get($appt, 'status', ''))); ?>">
                                                    <?php echo e(ucfirst(str_replace('_', ' ', data_get($appt, 'status', '')))); ?>

                                                </span>
                                            </div>
                                        </div>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                </div>

                                <button class="nav-btn next" data-target="todaySlider" type="button">
                                    <span class="nav-label">Next</span>
                                    <i class="fas fa-chevron-right"></i>
                                </button>
                            </div>
                        <?php endif; ?>
                    </div>

                    
                    <div class="section-card">
                        <div class="section-header">
                            <div class="section-title">Upcoming This Week</div>
                            <div class="section-subtitle">Next 7 days</div>
                        </div>

                        <?php if(empty($upcomingWeekAppointments)): ?>
                            <div class="empty-state">No upcoming appointments this week.</div>

                            <div class="slider" style="margin-top: 8px;">
                                <button class="nav-btn next" data-target="weekSlider" type="button">
                                    <span class="nav-label">Next</span>
                                    <i class="fas fa-chevron-right"></i>
                                </button>
                            </div>
                        <?php else: ?>
                            <div class="slider">
                                <button class="nav-btn prev" data-target="weekSlider" type="button">
                                    <i class="fas fa-chevron-left"></i>
                                    <span class="nav-label">Prev</span>
                                </button>

                                <div class="scroll-container" id="weekSlider">
                                    <?php $__currentLoopData = $upcomingWeekAppointments; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $appt): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                        <div class="appt-card">
                                            <div class="appt-left">
                                                <div class="avatar">
                                                    <?php echo e(strtoupper(substr(data_get($appt, 'patient_first_name', ''), 0, 1) . substr(data_get($appt, 'patient_last_name', ''), 0, 1))); ?>

                                                </div>

                                                <div>
                                                    <div class="appt-name">
                                                        <?php echo e(data_get($appt, 'patient_first_name', '')); ?>

                                                        <?php echo e(data_get($appt, 'patient_last_name', '')); ?>

                                                    </div>

                                                    <div class="appt-sub">
                                                        <?php echo e(\Carbon\Carbon::parse(data_get($appt, 'appointment_date'))->format('D, M j')); ?>

                                                        •
                                                        <?php echo e(ucwords(str_replace('_', ' ', data_get($appt, 'appointment_type', '')))); ?>

                                                    </div>
                                                </div>
                                            </div>

                                            <div class="appt-right">
                                                <span class="time-badge">
                                                    <?php echo e(\Carbon\Carbon::parse(data_get($appt, 'appointment_time'))->format('g:i A')); ?>

                                                </span>

                                                <span class="status-badge <?php echo e(strtolower(data_get($appt, 'status', ''))); ?>">
                                                    <?php echo e(ucfirst(str_replace('_', ' ', data_get($appt, 'status', '')))); ?>

                                                </span>
                                            </div>
                                        </div>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                </div>

                                <button class="nav-btn next" data-target="weekSlider" type="button">
                                    <span class="nav-label">Next</span>
                                    <i class="fas fa-chevron-right"></i>
                                </button>
                            </div>
                        <?php endif; ?>
                    </div>

                </div>

                
                <div class="chart-section">
                    <div class="chart-header">
                        <div class="chart-title">Appointment Trends</div>

                        <div class="chart-controls">
                            <div class="time-selector">
                                <button class="time-btn" data-period="monthly" type="button">Monthly</button>
                                <button class="time-btn active" data-period="weekly" type="button">Weekly</button>
                                <button class="time-btn" data-period="today" type="button">Today</button>
                            </div>

                            <div class="chart-type-selector">
                                <button class="type-btn active" data-type="trend" type="button" title="Trend over time">
                                    <i class="fas fa-chart-line"></i>
                                </button>

                                <button class="type-btn" data-type="pie" type="button" title="Status distribution">
                                    <i class="fas fa-chart-pie"></i>
                                </button>
                            </div>
                        </div>
                    </div>

                    <div class="chart-container">
                        <canvas id="appointmentChart"></canvas>
                    </div>

                    <div class="chart-legend-hint" id="chartLegendHint"></div>
                </div>

            </div>
        </div>
    </div>

    <script>
        // Toggle sidebar on mobile
        document.getElementById('menuToggle').addEventListener('click', function() {
            document.querySelector('.sidebar').classList.toggle('sidebar-open');
        });

        // Close sidebar when clicking outside on mobile
        document.addEventListener('click', function(e) {
            const sidebar = document.querySelector('.sidebar');
            const menuToggle = document.getElementById('menuToggle');

            if (
                window.innerWidth <= 768 &&
                sidebar &&
                !sidebar.contains(e.target) &&
                !menuToggle.contains(e.target)
            ) {
                sidebar.classList.remove('sidebar-open');
            }
        });

        // Appointment Trends – Chart.js
        const ctx = document.getElementById('appointmentChart').getContext('2d');

        const weeklyData = <?php echo json_encode($weekly_data ?? [], 15, 512) ?>;
        const monthlyData = <?php echo json_encode($monthly_data ?? [], 15, 512) ?>;
        const todayStatusCounts = <?php echo json_encode($today_status_counts ?? [], 15, 512) ?>;
        const trendWeeklyDaily = <?php echo json_encode($trend_weekly_daily ?? [], 15, 512) ?>;
        const trendMonthlyWeekly = <?php echo json_encode($trend_monthly_weekly ?? [], 15, 512) ?>;

        const colorMap = {
            'Pending': '#ffc107',
            'Confirmed': '#28a745',
            'Completed': '#17a2b8',
            'Cancelled': '#dc3545',
            'No Show': '#6f42c1',
            'Rescheduled': '#ff9800',
            'Reschedule Pending': '#607d8b'
        };

        function makePie(labels, data) {
            const colors = labels.map(l => colorMap[l] || '#8884d8');

            return {
                type: 'pie',
                data: {
                    labels,
                    datasets: [{
                        data,
                        backgroundColor: colors,
                        borderColor: '#ffffff',
                        borderWidth: 2
                    }]
                }
            };
        }

        function getWeeklyPieData() {
            let confirmed = 0, pending = 0;

            weeklyData.forEach(item => {
                confirmed += parseInt(item.confirmed || 0);
                pending += parseInt(item.pending || 0);
            });

            return makePie(['Confirmed', 'Pending'], [confirmed, pending]);
        }

        function getMonthlyPieData() {
            let confirmed = 0, pending = 0;

            monthlyData.forEach(item => {
                confirmed += parseInt(item.confirmed || 0);
                pending += parseInt(item.pending || 0);
            });

            return makePie(['Confirmed', 'Pending'], [confirmed, pending]);
        }

        function getTodayPieData() {
            const labels = [
                'Pending',
                'Confirmed',
                'Completed',
                'Cancelled',
                'No Show',
                'Rescheduled',
                'Reschedule Pending'
            ];

            const keyMap = {
                'Pending': 'pending',
                'Confirmed': 'confirmed',
                'Completed': 'completed',
                'Cancelled': 'cancelled',
                'No Show': 'no_show',
                'Rescheduled': 'rescheduled',
                'Reschedule Pending': 'reschedule_pending'
            };

            const data = labels.map(l => parseInt(todayStatusCounts[keyMap[l]] || 0));
            const filtered = labels.filter((_, i) => data[i] > 0);
            const filteredData = data.filter((v, i) => data[i] > 0);

            if (filtered.length === 0) {
                return makePie(['No appointments today'], [1]);
            }

            return makePie(filtered, filteredData);
        }

        function getWeeklyTrendData() {
            const labels = [];
            const totals = [];
            const confirmed = [];
            const pending = [];

            for (let i = 6; i >= 0; i--) {
                const d = new Date();
                d.setDate(d.getDate() - i);

                const dateStr = d.toISOString().slice(0, 10);
                const found = trendWeeklyDaily.find(r => r.date === dateStr);

                labels.push(
                    d.toLocaleDateString('en-US', {
                        weekday: 'short',
                        month: 'short',
                        day: 'numeric'
                    })
                );

                totals.push(found ? parseInt(found.total) : 0);
                confirmed.push(found ? parseInt(found.confirmed) : 0);
                pending.push(found ? parseInt(found.pending) : 0);
            }

            return {
                type: 'line',
                data: {
                    labels,
                    datasets: [
                        {
                            label: 'Total',
                            data: totals,
                            borderColor: '#667eea',
                            backgroundColor: 'rgba(102, 126, 234, 0.1)',
                            fill: true,
                            tension: 0.3
                        },
                        {
                            label: 'Confirmed',
                            data: confirmed,
                            borderColor: '#28a745',
                            backgroundColor: 'transparent',
                            tension: 0.3
                        },
                        {
                            label: 'Pending',
                            data: pending,
                            borderColor: '#ffc107',
                            backgroundColor: 'transparent',
                            tension: 0.3
                        }
                    ]
                }
            };
        }

        function getMonthlyTrendData() {
            const labels = trendMonthlyWeekly.map(r => {
                const d = new Date(r.week_start);

                return d.toLocaleDateString('en-US', {
                    month: 'short',
                    day: 'numeric'
                }) + ' (Week)';
            });

            const totals = trendMonthlyWeekly.map(r => parseInt(r.total || 0));
            const confirmed = trendMonthlyWeekly.map(r => parseInt(r.confirmed || 0));
            const pending = trendMonthlyWeekly.map(r => parseInt(r.pending || 0));

            if (labels.length === 0) {
                labels.push('No data');
                totals.push(0);
                confirmed.push(0);
                pending.push(0);
            }

            return {
                type: 'bar',
                data: {
                    labels,
                    datasets: [
                        {
                            label: 'Total',
                            data: totals,
                            backgroundColor: 'rgba(102, 126, 234, 0.8)',
                            borderColor: '#667eea',
                            borderWidth: 1
                        },
                        {
                            label: 'Confirmed',
                            data: confirmed,
                            backgroundColor: 'rgba(40, 167, 69, 0.8)',
                            borderColor: '#28a745',
                            borderWidth: 1
                        },
                        {
                            label: 'Pending',
                            data: pending,
                            backgroundColor: 'rgba(255, 193, 7, 0.8)',
                            borderColor: '#ffc107',
                            borderWidth: 1
                        }
                    ]
                }
            };
        }

        function getTodayTrendData() {
            return getTodayPieData();
        }

        function buildConfig(chartType, period) {
            const isPie = chartType === 'pie';
            let chartConfig;

            if (isPie) {
                if (period === 'weekly') {
                    chartConfig = getWeeklyPieData();
                } else if (period === 'monthly') {
                    chartConfig = getMonthlyPieData();
                } else {
                    chartConfig = getTodayPieData();
                }
            } else {
                if (period === 'weekly') {
                    chartConfig = getWeeklyTrendData();
                } else if (period === 'monthly') {
                    chartConfig = getMonthlyTrendData();
                } else {
                    chartConfig = getTodayPieData();
                }
            }

            const isPieChart = chartConfig.type === 'pie';

            return {
                type: chartConfig.type,
                data: chartConfig.data,
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            display: true,
                            position: 'bottom',
                            align: 'center',
                            labels: {
                                usePointStyle: true,
                                padding: 16,
                                font: {
                                    size: window.innerWidth <= 768 ? 12 : 14
                                }
                            }
                        },
                        tooltip: {
                            enabled: true,
                            callbacks: isPieChart ? {
                                label: function(context) {
                                    const total = context.dataset.data.reduce((a, b) => a + b, 0);
                                    const pct = total > 0
                                        ? ((context.parsed / total) * 100).toFixed(1)
                                        : 0;

                                    return context.label + ': ' + context.parsed + ' (' + pct + '%)';
                                }
                            } : {}
                        }
                    },
                    scales: isPieChart ? {} : {
                        y: {
                            beginAtZero: true,
                            grid: {
                                color: 'rgba(0,0,0,0.06)'
                            }
                        },
                        x: {
                            grid: {
                                display: false
                            }
                        }
                    },
                    animation: {
                        duration: 400
                    }
                }
            };
        }

        let currentPeriod = 'weekly';
        let currentChartType = 'trend';
        let currentChart = null;

        function renderChart() {
            if (currentChart) {
                currentChart.destroy();
            }

            const config = buildConfig(currentChartType, currentPeriod);
            currentChart = new Chart(ctx, config);

            const hint = document.getElementById('chartLegendHint');

            if (currentPeriod === 'today' && currentChartType === 'pie') {
                hint.textContent = 'Status breakdown for today\'s appointments.';
            } else if (currentChartType === 'trend') {
                hint.textContent = currentPeriod === 'weekly'
                    ? 'Daily appointment count for the last 7 days.'
                    : currentPeriod === 'monthly'
                        ? 'Weekly appointment count for the last 4 weeks.'
                        : 'Today\'s status distribution.';
            } else {
                hint.textContent = 'Total confirmed vs pending in selected period.';
            }
        }

        document.querySelectorAll('.time-btn').forEach(btn => {
            btn.addEventListener('click', function() {
                document.querySelectorAll('.time-btn').forEach(b => b.classList.remove('active'));

                this.classList.add('active');
                currentPeriod = this.dataset.period;

                renderChart();
            });
        });

        document.querySelectorAll('.type-btn').forEach(btn => {
            btn.addEventListener('click', function() {
                document.querySelectorAll('.type-btn').forEach(b => b.classList.remove('active'));

                this.classList.add('active');
                currentChartType = this.dataset.type;

                renderChart();
            });
        });

        renderChart();

        window.addEventListener('resize', function() {
            if (currentChart) {
                currentChart.resize();
            }
        });
    </script>

    <script>
        // Horizontal slider navigation and drag-to-scroll
        function setupSliderNavigation() {
            document.querySelectorAll('.nav-btn').forEach(btn => {
                btn.addEventListener('click', function() {
                    const targetId = this.getAttribute('data-target');
                    const container = document.getElementById(targetId);

                    if (!container) return;

                    const card = container.querySelector('.appt-card');
                    if (!card) return;

                    const isMobile = window.innerWidth <= 768;
                    const step = isMobile ? card.offsetWidth : card.offsetWidth + 12;
                    const direction = this.classList.contains('next') ? 1 : -1;

                    container.scrollBy({
                        left: direction * step,
                        behavior: 'smooth'
                    });

                    if (isMobile) {
                        setTimeout(() => updateMobileNavButtons(container, targetId), 300);
                    }
                });
            });

            function updateMobileNavButtons(container, targetId) {
                const isMobile = window.innerWidth <= 768;
                if (!isMobile) return;

                const cards = container.querySelectorAll('.appt-card');
                if (cards.length === 0) return;

                const firstCard = container.querySelector('.appt-card');
                const currentIndex = Math.round(container.scrollLeft / firstCard.offsetWidth);

                const prevBtn = document.querySelector(`[data-target="${targetId}"].prev`);
                const nextBtn = document.querySelector(`[data-target="${targetId}"].next`);

                if (prevBtn) {
                    prevBtn.style.display = currentIndex <= 0 ? 'none' : 'flex';
                }

                if (nextBtn) {
                    if (cards.length === 1) {
                        nextBtn.style.display = 'flex';
                    } else {
                        nextBtn.style.display = currentIndex >= cards.length - 1 ? 'none' : 'flex';
                    }
                }
            }

            function initMobileButtons() {
                if (window.innerWidth <= 768) {
                    document.querySelectorAll('.scroll-container').forEach(container => {
                        updateMobileNavButtons(container, container.id);
                    });
                }
            }

            initMobileButtons();
            window.addEventListener('resize', initMobileButtons);

            // Drag to scroll
            document.querySelectorAll('.scroll-container').forEach(container => {
                let isDown = false;
                let startX = 0;
                let scrollLeft = 0;

                container.addEventListener('mousedown', (e) => {
                    isDown = true;
                    container.classList.add('dragging');
                    startX = e.pageX - container.offsetLeft;
                    scrollLeft = container.scrollLeft;
                });

                container.addEventListener('mouseleave', () => {
                    isDown = false;
                    container.classList.remove('dragging');
                });

                container.addEventListener('mouseup', () => {
                    isDown = false;
                    container.classList.remove('dragging');
                });

                container.addEventListener('mousemove', (e) => {
                    if (!isDown) return;

                    e.preventDefault();

                    const x = e.pageX - container.offsetLeft;
                    const walk = (x - startX) * 1;

                    container.scrollLeft = scrollLeft - walk;
                });

                // Touch support
                let touchStartX = 0;
                let touchScrollLeft = 0;

                container.addEventListener('touchstart', (e) => {
                    touchStartX = e.touches[0].pageX;
                    touchScrollLeft = container.scrollLeft;
                }, { passive: true });

                container.addEventListener('touchmove', (e) => {
                    const x = e.touches[0].pageX;
                    const walk = x - touchStartX;

                    container.scrollLeft = touchScrollLeft - walk;
                }, { passive: true });

                container.addEventListener('scroll', () => {
                    if (window.innerWidth <= 768) {
                        setTimeout(() => {
                            updateMobileNavButtons(container, container.id);
                        }, 100);
                    }
                });
            });
        }

        document.addEventListener('DOMContentLoaded', setupSliderNavigation);
    </script>
</body>
</html>
<?php /**PATH C:\xampp\htdocs\PINAKA FINAL SA IT ELECT\hospital-system\resources\views/doctor/dashboard-doctor.blade.php ENDPATH**/ ?>