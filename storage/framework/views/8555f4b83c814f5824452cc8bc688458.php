
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - LLCC3rd</title>

    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@300;400;500;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/remixicon/4.2.0/remixicon.css">

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Roboto', sans-serif;
        }

        body {
            font-family: 'Roboto', sans-serif;
            background: #e8f4fd;
            min-height: 100vh;
            padding-bottom: 30px;
        }

        .header {
            background: white;
            padding: 20px 0;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
            position: relative;
            overflow: hidden;
        }

        .header::before {
            content: '';
            position: absolute;
            top: -50px;
            right: -50px;
            width: 150px;
            height: 150px;
            background: linear-gradient(135deg, #ffd700 0%, #ffed4e 100%);
            border-radius: 50%;
            opacity: 0.1;
        }

        .header-content {
            max-width: 1200px;
            margin: 0 auto;
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 0 20px;
            position: relative;
            z-index: 2;
        }

        .logo {
            font-size: 24px;
            font-weight: bold;
            color: #333;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .logo i { color: #ffd700; }

        .user-info {
            display: flex;
            align-items: center;
            gap: 20px;
        }

        .user-name {
            color: #555;
            font-weight: 500;
        }

        .logout-btn {
            background: linear-gradient(135deg, #ffd700 0%, #ff8c00 100%);
            color: white;
            border: none;
            padding: 10px 20px;
            border-radius: 25px;
            cursor: pointer;
            font-weight: 600;
            transition: all 0.3s ease;
        }

        .logout-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(255, 215, 0, 0.3);
        }

        .main-content {
            max-width: 1200px;
            margin: 0 auto;
            padding: 40px 20px;
        }

        .welcome-section {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 24px;
            border-radius: 20px;
            margin-bottom: 20px;
            position: relative;
            overflow: hidden;
        }

        .welcome-section::before {
            content: '';
            position: absolute;
            top: -50%;
            right: -50%;
            width: 200%;
            height: 200%;
            background: radial-gradient(circle, rgba(255,255,255,0.1) 0%, transparent 70%);
            animation: float 6s ease-in-out infinite;
        }

        @keyframes float {
            0%, 100% { transform: translateY(0px) rotate(0deg); }
            50% { transform: translateY(-20px) rotate(180deg); }
        }

        .welcome-content {
            position: relative;
            z-index: 2;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 16px;
        }

        .welcome-title {
            font-size: 32px;
            font-weight: 700;
            margin-bottom: 10px;
        }

        .welcome-subtitle {
            font-size: 18px;
            opacity: 0.9;
        }

        .welcome-text {
            display: flex;
            flex-direction: column;
        }

        .profile-avatar {
            width: 64px;
            height: 64px;
            border-radius: 50%;
            object-fit: cover;
            border: 2px solid rgba(255,255,255,0.6);
            box-shadow: 0 8px 20px rgba(0,0,0,0.2);
            background: linear-gradient(135deg, rgba(255,255,255,0.25), rgba(255,255,255,0.1));
            display: inline-flex;
            align-items: center;
            justify-content: center;
            color: #fff;
            font-weight: 700;
            font-size: 20px;
            flex: 0 0 auto;
        }

        /* Appointment Cards - Compact Design */
        .appointment-section {
            margin-bottom: 30px;
        }

        .section-header {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(20px);
            border-radius: 16px;
            padding: 20px;
            margin-bottom: 20px;
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.1);
            border: 1px solid rgba(255, 255, 255, 0.2);
            display: flex;
            align-items: center;
            gap: 15px;
        }

        .section-icon {
            width: 50px;
            height: 50px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 20px;
            color: white;
        }

        .today-icon {
            background: linear-gradient(135deg, #ff6b6b 0%, #ee5a52 100%);
        }

        .upcoming-icon {
            background: linear-gradient(135deg, #4ecdc4 0%, #44a08d 100%);
        }

        .section-content h2 {
            font-size: 20px;
            font-weight: 700;
            color: #333;
            margin-bottom: 5px;
        }

        .section-content p {
            font-size: 14px;
            color: #666;
            font-weight: 500;
        }

        .appointment-card {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(20px);
            border-radius: 16px;
            padding: 16px;
            margin-bottom: 12px;
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.1);
            border: 1px solid rgba(255, 255, 255, 0.2);
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
        }

        .appointment-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 3px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            transform: scaleX(0);
            transition: transform 0.3s ease;
        }

        .appointment-card:hover::before {
            transform: scaleX(1);
        }

        .appointment-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 12px 35px rgba(0, 0, 0, 0.15);
        }

        .appointment-top {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            margin-bottom: 12px;
        }

        .doctor-brief {
            display: flex;
            align-items: center;
            gap: 12px;
            min-width: 0;
        }

        .doctor-brief .doctor-name {
            font-size: 14px;
            font-weight: 700;
            color: #2d3748;
            margin-bottom: 2px;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .doctor-brief .doctor-spec {
            font-size: 12px;
            color: #718096;
            display: flex;
            align-items: center;
            gap: 6px;
        }

        .appointment-info { flex: 1; }

        .appointment-title {
            font-size: 15px;
            font-weight: 700;
            color: #333;
            margin-bottom: 8px;
        }

        .appointment-meta {
            display: flex;
            flex-wrap: wrap;
            gap: 8px;
            margin-bottom: 10px;
        }

        .chip {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            font-size: 12px;
            font-weight: 600;
            color: #4a5568;
            background: rgba(102, 126, 234, 0.08);
            border: 1px solid rgba(102, 126, 234, 0.18);
            padding: 6px 10px;
            border-radius: 999px;
        }

        .status-badge {
            padding: 6px 12px;
            border-radius: 15px;
            font-size: 11px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            white-space: nowrap;
        }

        .status-pending {
            background: linear-gradient(135deg, #f6ad55 0%, #ed8936 100%);
            color: white;
        }

        .status-confirmed {
            background: linear-gradient(135deg, #68d391 0%, #48bb78 100%);
            color: white;
        }

        .doctor-info { display: none; }

        .doctor-avatar {
            width: 40px;
            height: 40px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 14px;
            font-weight: 600;
            box-shadow: 0 4px 15px rgba(102, 126, 234, 0.3);
            overflow: hidden;
            position: relative;
        }

        .doctor-profile-image {
            width: 100%;
            height: 100%;
            object-fit: cover;
            border-radius: 50%;
            transition: all 0.3s ease;
            opacity: 0;
        }

        .doctor-profile-image.loaded { opacity: 1; }

        .doctor-profile-image:hover {
            transform: scale(1.05);
        }

        .doctor-profile-image.error { display: none; }

        .doctor-initials {
            font-size: 14px;
            font-weight: 600;
            color: white;
            display: none;
        }

        .doctor-profile-image.error + .doctor-initials {
            display: flex;
        }

        .doctor-details h4 {
            font-size: 14px;
            font-weight: 600;
            color: #2d3748;
            margin-bottom: 3px;
        }

        .doctor-details p {
            font-size: 12px;
            color: #718096;
            margin-bottom: 2px;
        }

        .appointment-actions {
            display: flex;
            gap: 8px;
            flex-wrap: wrap;
        }

        .btn {
            padding: 8px 16px;
            border: none;
            border-radius: 10px;
            font-size: 12px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 6px;
            font-family: 'Roboto', sans-serif;
        }

        .btn-primary {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
        }

        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(102, 126, 234, 0.4);
        }

        .btn-secondary {
            background: #e2e8f0;
            color: #4a5568;
        }

        .btn-secondary:hover {
            background: #cbd5e0;
            transform: translateY(-2px);
        }

        /* Appointment details modal */
        .modal-overlay {
            position: fixed;
            inset: 0;
            background: rgba(0,0,0,0.35);
            display: none;
            align-items: center;
            justify-content: center;
            padding: 16px;
            z-index: 9999;
        }

        .modal-card {
            width: 100%;
            max-width: 420px;
            background: #ffffff;
            border-radius: 16px;
            box-shadow: 0 20px 50px rgba(0,0,0,0.2);
            overflow: hidden;
            border: 1px solid rgba(226,232,240,0.7);
        }

        .modal-header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: #fff;
            padding: 16px 18px;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .modal-title { font-weight: 700; font-size: 16px; }

        .modal-close {
            background: transparent;
            border: 0;
            color: #fff;
            font-size: 20px;
            cursor: pointer;
        }

        .modal-body { padding: 16px; }

        .detail-row {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 10px 12px;
            background: #f8fafc;
            border-radius: 12px;
            margin-bottom: 10px;
            border: 1px solid #e2e8f0;
        }

        .detail-icon { color: #667eea; }
        .detail-text { font-weight: 600; color: #2d3748; }

        /* Empty State */
        .empty-state {
            text-align: center;
            padding: 40px 20px;
            color: #666;
            background: rgba(255, 255, 255, 0.95);
            border-radius: 16px;
            margin: 20px 0;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
        }

        .empty-state i {
            font-size: 48px;
            margin-bottom: 15px;
            opacity: 0.3;
            color: #667eea;
        }

        .empty-state h3 {
            margin-bottom: 10px;
            color: #333;
            font-size: 20px;
        }

        .empty-state p {
            font-size: 14px;
            opacity: 0.7;
            margin-bottom: 20px;
        }

        .dashboard-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 30px;
            margin-bottom: 40px;
        }

        .dashboard-card {
            background: white;
            border-radius: 20px;
            padding: 30px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
            transition: all 0.3s ease;
            border: 1px solid rgba(255, 255, 255, 0.2);
        }

        .dashboard-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.15);
        }

        .card-header {
            display: flex;
            align-items: center;
            gap: 15px;
            margin-bottom: 20px;
        }

        .card-icon {
            width: 50px;
            height: 50px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border-radius: 15px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 20px;
        }

        .card-title {
            font-size: 20px;
            font-weight: 600;
            color: #333;
        }

        .card-content {
            color: #666;
            line-height: 1.6;
        }

        .quick-actions {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 20px;
            margin-bottom: 40px;
        }

        .action-btn {
            background: white;
            border: 2px solid #e2e8f0;
            border-radius: 15px;
            padding: 20px;
            text-align: center;
            text-decoration: none;
            color: #333;
            font-weight: 600;
            transition: all 0.3s ease;
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 10px;
        }

        .action-btn:hover {
            border-color: #667eea;
            transform: translateY(-2px);
            box-shadow: 0 10px 25px rgba(102, 126, 234, 0.2);
        }

        .action-btn i {
            font-size: 24px;
            color: #667eea;
        }

        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(150px, 1fr));
            gap: 20px;
            margin-bottom: 30px;
        }

        .stat-card {
            background: white;
            border-radius: 15px;
            padding: 20px;
            text-align: center;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
        }

        .stat-number {
            font-size: 28px;
            font-weight: 700;
            color: #667eea;
            margin-bottom: 5px;
        }

        .stat-label {
            color: #666;
            font-size: 14px;
        }

        @media (max-width: 768px) {
            .header-content {
                flex-direction: column;
                gap: 15px;
            }

            .welcome-title { font-size: 24px; }
            .welcome-subtitle { font-size: 16px; }

            .dashboard-grid { grid-template-columns: 1fr; }
            .quick-actions { grid-template-columns: repeat(2, 1fr); }

            .stats-grid {
                grid-template-columns: repeat(4, 1fr);
                gap: 10px;
            }

            .stat-card { padding: 15px 10px; }
            .stat-number { font-size: 20px; }
            .stat-label { font-size: 11px; }
            .main-content { padding: 20px 15px; }
        }

        @media (max-width: 480px) {
            .header-content { padding: 0 15px; }
            .welcome-section { padding: 20px 16px; }
            .welcome-title { font-size: 20px; }
            .welcome-subtitle { font-size: 14px; }
            .profile-avatar { width: 52px; height: 52px; font-size: 18px; }

            .dashboard-card { padding: 20px; }
            .action-btn { padding: 15px; }
            .action-btn i { font-size: 20px; }

            .stats-grid {
                grid-template-columns: repeat(4, 1fr);
                gap: 8px;
            }

            .stat-card { padding: 12px 8px; }
            .stat-number { font-size: 18px; margin-bottom: 3px; }
            .stat-label { font-size: 10px; line-height: 1.2; }
            .main-content { padding: 15px 10px; }

            .section-header {
                padding: 15px;
                flex-direction: column;
                text-align: center;
                gap: 10px;
            }

            .section-icon {
                width: 40px;
                height: 40px;
                font-size: 16px;
            }

            .section-content h2 { font-size: 18px; }

            .appointment-card { padding: 12px; }
            .appointment-top { align-items: center; gap: 10px; }
            .appointment-title { font-size: 14px; margin-bottom: 8px; }
            .chip { font-size: 12px; padding: 6px 10px; }

            .appointment-title { font-size: 15px; }
            .appointment-date { font-size: 13px; }
            .appointment-time { font-size: 12px; }

            .doctor-info {
                flex-direction: column;
                text-align: center;
                gap: 8px;
                padding: 10px;
            }

            .doctor-avatar {
                width: 35px;
                height: 35px;
                font-size: 12px;
            }

            .doctor-profile-image {
                width: 100%;
                height: 100%;
                object-fit: cover;
                border-radius: 50%;
            }

            .doctor-initials { font-size: 12px; }
            .appointment-actions { flex-direction: column; }

            .btn {
                width: 100%;
                justify-content: center;
                font-size: 14px;
                padding: 10px 16px;
            }

            .empty-state { padding: 30px 15px; }
            .empty-state i { font-size: 40px; }
            .empty-state h3 { font-size: 18px; }
            .empty-state p { font-size: 13px; }
        }
    </style>
</head>

<body>

    <main class="main-content">

        
        <section class="welcome-section">
            <div class="welcome-content">

                <div class="welcome-text">
                    <h1 class="welcome-title">
                        Welcome back, <?php echo e($patient->first_name ?? 'John'); ?>!
                    </h1>

                    <p class="welcome-subtitle">
                        Here's what's happening with your health today
                    </p>
                </div>

               <?php if(!empty($patient->profile_picture)): ?>
    <img
        src="<?php echo e(asset('uploads/profile_pictures/' . $patient->profile_picture)); ?>"
        alt="Patient Profile"
        class="profile-avatar"
    >
<?php else: ?>
    <div class="profile-avatar">
        <?php echo e($initials ?: 'U'); ?>

    </div>
<?php endif; ?>

            </div>
        </section>

        
        <section class="stats-grid">

            <div class="stat-card">
                <div class="stat-number">
                    <?php echo e($todayAppointments->count() + $upcomingAppointments->count()); ?>

                </div>
                <div class="stat-label">Upcoming Appointments</div>
            </div>

            <div class="stat-card">
                <div class="stat-number"><?php echo e($completedCount); ?></div>
                <div class="stat-label">Total Visits</div>
            </div>

            <div class="stat-card">
                <div class="stat-number"><?php echo e($doctorCount); ?></div>
                <div class="stat-label">Available Doctors</div>
            </div>

            <div class="stat-card">
                <div class="stat-number">98%</div>
                <div class="stat-label">Health Score</div>
            </div>

        </section>

        
        <div class="appointment-section">

            <div class="section-header">
                <div class="section-icon today-icon">
                    <i class="fas fa-calendar-day"></i>
                </div>

                <div class="section-content">
                    <h2>Today's Appointments</h2>
                    <p>
                        <?php echo e($todayAppointments->count()); ?>

                        appointment<?php echo e($todayAppointments->count() != 1 ? 's' : ''); ?>

                        scheduled for today
                    </p>
                </div>
            </div>

            <?php $__empty_1 = true; $__currentLoopData = $todayAppointments; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $appointment): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>

                <?php
                    $apptTitle = ucwords(
                        str_replace('_', ' ', strtolower($appointment->appointment_type ?? ''))
                    ) . ' Appointment';

                    $apptDate = \Carbon\Carbon::parse(
                        $appointment->appointment_date
                    )->format('D, M j, Y');

                    $apptTime = \Carbon\Carbon::parse(
                        $appointment->appointment_time
                    )->format('g:i A');

                    $apptPhone = $appointment->doctor_phone ?? 'N/A';

                    $doctorFirstName = $appointment->doctor_first_name ?? '';
                    $doctorLastName = $appointment->doctor_last_name ?? '';

                    $doctorInitials = strtoupper(
                        substr($doctorFirstName, 0, 1) .
                        substr($doctorLastName, 0, 1)
                    );

                    $status = strtolower($appointment->status ?? 'pending');
                ?>

                <div class="appointment-card">

                    <div class="appointment-top">

                        <div class="doctor-brief">

                            <div class="doctor-avatar">

                                <?php if(!empty($appointment->doctor_profile_picture)): ?>

                                    <img
                                        src="<?php echo e(asset('uploads/profile_pictures/' . $appointment->doctor_profile_picture)); ?>"
                                        alt="Dr. <?php echo e($doctorFirstName); ?> <?php echo e($doctorLastName); ?>"
                                        class="doctor-profile-image"
                                    >

                                    <div class="doctor-initials">
                                        <?php echo e($doctorInitials); ?>

                                    </div>

                                <?php else: ?>

                                    <div class="doctor-initials" style="display:flex;">
                                        <?php echo e($doctorInitials); ?>

                                    </div>

                                <?php endif; ?>

                            </div>

                            <div class="doctor-identity">
                                <div class="doctor-name">
                                    Dr. <?php echo e($doctorFirstName); ?> <?php echo e($doctorLastName); ?>

                                </div>

                                <div class="doctor-spec">
                                    <i class="fas fa-stethoscope"></i>
                                    <?php echo e($appointment->category_name); ?>

                                </div>
                            </div>

                        </div>

                        <div class="status-badge status-<?php echo e($status); ?>">
                            <?php echo e(ucfirst($status)); ?>

                        </div>

                    </div>

                    <div class="appointment-info">

                        <div class="appointment-title">
                            <?php echo e($apptTitle); ?>

                        </div>

                        <div class="appointment-meta">

                            <span class="chip">
                                <i class="fas fa-calendar"></i>
                                <?php echo e($apptDate); ?>

                            </span>

                            <span class="chip">
                                <i class="fas fa-clock"></i>
                                <?php echo e($apptTime); ?>

                            </span>

                            <span class="chip">
                                <i class="fas fa-phone"></i>
                                <?php echo e($apptPhone); ?>

                            </span>

                        </div>

                    </div>

                    <div class="appointment-actions">

                        <button
                            type="button"
                            class="btn btn-primary view-details-btn"
                            data-title="<?php echo e($apptTitle); ?>"
                            data-date="<?php echo e($apptDate); ?>"
                            data-time="<?php echo e($apptTime); ?>"
                            data-phone="<?php echo e($apptPhone); ?>"
                        >
                            <i class="fas fa-eye"></i> View Details
                        </button>

                    </div>

                </div>

            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>

                <div class="empty-state">
                    <i class="fas fa-calendar-check"></i>
                    <h3>No Appointments Today</h3>
                    <p>You don't have any appointments scheduled for today.</p>
                </div>

            <?php endif; ?>

        </div>

        
        <div class="appointment-section">

            <div class="section-header">
                <div class="section-icon upcoming-icon">
                    <i class="fas fa-calendar-week"></i>
                </div>

                <div class="section-content">
                    <h2>Upcoming Appointments</h2>
                    <p>
                        <?php echo e($upcomingAppointments->count()); ?>

                        appointment<?php echo e($upcomingAppointments->count() != 1 ? 's' : ''); ?>

                        scheduled
                    </p>
                </div>
            </div>

            <?php $__empty_1 = true; $__currentLoopData = $upcomingAppointments; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $appointment): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>

                <?php
                    $apptTitle = ucwords(
                        str_replace('_', ' ', strtolower($appointment->appointment_type ?? ''))
                    ) . ' Appointment';

                    $apptDate = \Carbon\Carbon::parse(
                        $appointment->appointment_date
                    )->format('D, M j, Y');

                    $apptTime = \Carbon\Carbon::parse(
                        $appointment->appointment_time
                    )->format('g:i A');

                    $apptPhone = $appointment->doctor_phone ?? 'N/A';

                    $doctorFirstName = $appointment->doctor_first_name ?? '';
                    $doctorLastName = $appointment->doctor_last_name ?? '';

                    $doctorInitials = strtoupper(
                        substr($doctorFirstName, 0, 1) .
                        substr($doctorLastName, 0, 1)
                    );

                    $status = strtolower($appointment->status ?? 'pending');
                ?>

                <div class="appointment-card">

                    <div class="appointment-top">

                        <div class="doctor-brief">

                            <div class="doctor-avatar">

                                <?php if(!empty($appointment->doctor_profile_picture)): ?>

                                    <img
                                        src="<?php echo e(asset('uploads/profile_pictures/' . $appointment->doctor_profile_picture)); ?>"
                                        alt="Dr. <?php echo e($doctorFirstName); ?> <?php echo e($doctorLastName); ?>"
                                        class="doctor-profile-image"
                                    >

                                    <div class="doctor-initials">
                                        <?php echo e($doctorInitials); ?>

                                    </div>

                                <?php else: ?>

                                    <div class="doctor-initials" style="display:flex;">
                                        <?php echo e($doctorInitials); ?>

                                    </div>

                                <?php endif; ?>

                            </div>

                            <div class="doctor-identity">
                                <div class="doctor-name">
                                    Dr. <?php echo e($doctorFirstName); ?> <?php echo e($doctorLastName); ?>

                                </div>

                                <div class="doctor-spec">
                                    <i class="fas fa-stethoscope"></i>
                                    <?php echo e($appointment->category_name); ?>

                                </div>
                            </div>

                        </div>

                        <div class="status-badge status-<?php echo e($status); ?>">
                            <?php echo e(ucfirst($status)); ?>

                        </div>

                    </div>

                    <div class="appointment-info">

                        <div class="appointment-title">
                            <?php echo e($apptTitle); ?>

                        </div>

                        <div class="appointment-meta">

                            <span class="chip">
                                <i class="fas fa-calendar"></i>
                                <?php echo e($apptDate); ?>

                            </span>

                            <span class="chip">
                                <i class="fas fa-clock"></i>
                                <?php echo e($apptTime); ?>

                            </span>

                            <span class="chip">
                                <i class="fas fa-phone"></i>
                                <?php echo e($apptPhone); ?>

                            </span>

                        </div>

                    </div>

                    <div class="appointment-actions">

                        <button
                            type="button"
                            class="btn btn-primary view-details-btn"
                            data-title="<?php echo e($apptTitle); ?>"
                            data-date="<?php echo e($apptDate); ?>"
                            data-time="<?php echo e($apptTime); ?>"
                            data-phone="<?php echo e($apptPhone); ?>"
                        >
                            <i class="fas fa-eye"></i> View Details
                        </button>

                    </div>

                </div>

            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>

                <div class="empty-state">
                    <i class="fas fa-calendar-plus"></i>
                    <h3>No Upcoming Appointments</h3>
                    <p>You don't have any upcoming appointments yet.</p>
                </div>

            <?php endif; ?>

        </div>

        
        <section class="quick-actions">

            <a href="<?php echo e(url('/patients/book-appointment')); ?>" class="action-btn">
                <i class="fas fa-calendar-plus"></i>
                Book Appointment
            </a>

            <a href="<?php echo e(url('/patient/notifications')); ?>" class="action-btn">
                <i class="fas fa-bell"></i>
                Notifications
            </a>

        </section>

    </main>

    
    <div
        class="modal-overlay"
        id="apptModal"
        role="dialog"
        aria-modal="true"
        aria-hidden="true"
    >

        <div class="modal-card">

            <div class="modal-header">
                <div class="modal-title">Appointment Details</div>

                <button
                    type="button"
                    class="modal-close"
                    id="apptModalClose"
                    aria-label="Close"
                >
                    &times;
                </button>
            </div>

            <div class="modal-body">

                <div class="detail-row">
                    <i class="fas fa-bookmark detail-icon"></i>
                    <div class="detail-text" id="modalApptTitle">Title</div>
                </div>

                <div class="detail-row">
                    <i class="fas fa-calendar detail-icon"></i>
                    <div class="detail-text" id="modalApptDate">Date</div>
                </div>

                <div class="detail-row">
                    <i class="fas fa-clock detail-icon"></i>
                    <div class="detail-text" id="modalApptTime">Time</div>
                </div>

                <div class="detail-row">
                    <i class="fas fa-phone detail-icon"></i>
                    <div class="detail-text" id="modalApptPhone">Phone</div>
                </div>

            </div>

        </div>

    </div>

    
    <?php if ($__env->exists('patients.bottom_nav')) echo $__env->make('patients.bottom_nav', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

    <script>
        (function () {

            var overlay = document.getElementById('apptModal');
            var closeBtn = document.getElementById('apptModalClose');

            function openModal(data) {

                document.getElementById('modalApptTitle').textContent = data.title || '';
                document.getElementById('modalApptDate').textContent = data.date || '';
                document.getElementById('modalApptTime').textContent = data.time || '';
                document.getElementById('modalApptPhone').textContent = data.phone || '';

                overlay.style.display = 'flex';
                overlay.setAttribute('aria-hidden', 'false');
            }

            function closeModal() {
                overlay.style.display = 'none';
                overlay.setAttribute('aria-hidden', 'true');
            }

            document.addEventListener('click', function (e) {

                var btn = e.target.closest('.view-details-btn');

                if (btn) {
                    e.preventDefault();

                    openModal({
                        title: btn.getAttribute('data-title'),
                        date: btn.getAttribute('data-date'),
                        time: btn.getAttribute('data-time'),
                        phone: btn.getAttribute('data-phone')
                    });
                }

                if (e.target === overlay) {
                    closeModal();
                }

            });

            if (closeBtn) {
                closeBtn.addEventListener('click', closeModal);
            }

            document.addEventListener('keydown', function (e) {
                if (e.key === 'Escape') {
                    closeModal();
                }
            });

        })();

        // Initialize doctor profile images
        document.addEventListener('DOMContentLoaded', function () {

            const doctorImages = document.querySelectorAll('.doctor-profile-image');

            doctorImages.forEach(img => {

                img.addEventListener('load', function () {
                    this.classList.add('loaded');
                });

                img.addEventListener('error', function () {

                    this.classList.add('error');

                    const initials = this.parentElement.querySelector('.doctor-initials');

                    if (initials) {
                        initials.style.display = 'flex';
                    }

                });

                if (img.complete && img.naturalHeight !== 0) {
                    img.classList.add('loaded');
                }

            });

        });
    </script>

</body>
</html>
<?php /**PATH C:\xampp\htdocs\PINAKA FINAL SA IT ELECT\hospital-system\resources\views/patients/dashboard-patient.blade.php ENDPATH**/ ?>