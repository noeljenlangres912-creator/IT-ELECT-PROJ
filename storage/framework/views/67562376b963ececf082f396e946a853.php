

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Appointments - LLCC3rd Healthcare</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <style>
        /* Import Roboto font */
        @import url('https://fonts.googleapis.com/css2?family=Roboto:wght@300;400;500;600;700&display=swap');
        
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Roboto', sans-serif;
            background: linear-gradient(135deg, #73ADFF 0%, #5a8fd8 100%);
            min-height: 100vh;
            padding: 0;
        }

        .main-container {
            display: flex;
            min-height: 100vh;
        }

        .sidebar {
            width: 280px;
            background: linear-gradient(135deg, #73ADFF 0%, #5a8fd8 100%);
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

        .main-content {
            flex: 1;
            margin-left: 280px;
            padding: 20px;
            background: #f5f7fa;
            min-height: 100vh;
        }

        .header {
            background: linear-gradient(135deg, #73ADFF 0%, #5a8fd8 100%);
            color: white;
            padding: 30px;
            border-radius: 20px;
            margin-bottom: 30px;
            text-align: center;
            position: relative;
            overflow: hidden;
        }

        .header::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 100 100"><defs><pattern id="grain" width="100" height="100" patternUnits="userSpaceOnUse"><circle cx="25" cy="25" r="1" fill="white" opacity="0.1"/><circle cx="75" cy="75" r="1" fill="white" opacity="0.1"/><circle cx="50" cy="10" r="0.5" fill="white" opacity="0.1"/><circle cx="10" cy="60" r="0.5" fill="white" opacity="0.1"/><circle cx="90" cy="40" r="0.5" fill="white" opacity="0.1"/></pattern></defs><rect width="100" height="100" fill="url(%23grain)"/></svg>');
            opacity: 0.3;
        }

        .header-content {
            position: relative;
            z-index: 1;
        }

        .header h1 {
            font-size: 28px;
            margin-bottom: 10px;
            font-weight: 700;
            text-shadow: 0 2px 4px rgba(0,0,0,0.3);
        }

        .header p {
            opacity: 0.95;
            font-size: 16px;
            font-weight: 300;
        }

        .chart-container {
            background: white;
            border-radius: 20px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
            padding: 30px;
            margin-bottom: 30px;
            text-align: center;
        }

        .chart-container h3 {
            font-size: 24px;
            font-weight: 600;
            color: #333;
            margin-bottom: 25px;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
        }

        .chart-container h3 i {
            color: #73ADFF;
        }

        .chart-wrapper {
            display: flex;
            justify-content: center;
            align-items: center;
            margin-bottom: 25px;
            min-height: 400px;
            position: relative;
        }

        .chart-wrapper canvas {
            max-width: 100%;
            height: auto !important;
            max-height: 400px !important;
        }



        .appointments-container {
            background: white;
            border-radius: 20px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
            overflow: hidden;
        }

        .appointments-header {
            background: linear-gradient(135deg, #73ADFF 0%, #5a8fd8 100%);
            color: white;
            padding: 25px 30px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .appointments-header h2 {
            font-size: 20px;
            font-weight: 600;
        }

        .filter-tabs {
            display: flex;
            gap: 10px;
        }

        .filter-tab {
            padding: 8px 16px;
            border: 2px solid rgba(255, 255, 255, 0.3);
            border-radius: 20px;
            background: transparent;
            color: white;
            cursor: pointer;
            transition: all 0.3s ease;
            font-size: 14px;
            font-weight: 500;
        }

        .filter-tab.active {
            background: white;
            color: #73ADFF;
            border-color: white;
        }

        .appointments-body {
            padding: 0;
        }

        .appointment-card {
            border-bottom: 1px solid #e8eaed;
            padding: 25px 30px;
            transition: all 0.3s ease;
            position: relative;
        }

        .appointment-card:hover {
            background: #f8f9ff;
        }

        .appointment-card:last-child {
            border-bottom: none;
        }

        .appointment-header {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            margin-bottom: 20px;
            flex-wrap: wrap;
            gap: 15px;
        }

        .patient-info {
            display: flex;
            align-items: center;
            gap: 15px;
        }

        .patient-avatar {
            width: 50px;
            height: 50px;
            background: linear-gradient(135deg, #73ADFF 0%, #5a8fd8 100%);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 18px;
            font-weight: 600;
            overflow: hidden;
            position: relative;
        }

        .patient-profile-image {
            width: 100%;
            height: 100%;
            object-fit: cover;
            border-radius: 50%;
            transition: all 0.3s ease;
            opacity: 0;
        }

        .patient-profile-image.loaded {
            opacity: 1;
        }

        .patient-profile-image:hover {
            transform: scale(1.05);
        }

        .patient-profile-image.error {
            display: none;
        }

        .patient-initials {
            font-size: 18px;
            font-weight: 600;
            color: white;
            display: none;
        }

        .patient-profile-image.error + .patient-initials {
            display: flex;
        }

        .patient-details h3 {
            font-size: 18px;
            font-weight: 600;
            color: #333;
            margin-bottom: 5px;
        }

        .patient-details p {
            color: #666;
            font-size: 14px;
            margin-bottom: 3px;
        }

        .appointment-status {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .status-badge {
            padding: 6px 12px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
            display: flex;
            align-items: center;
            gap: 5px;
        }

        .status-pending {
            background: rgba(255, 193, 7, 0.1);
            color: #ffc107;
        }

        .status-confirmed {
            background: rgba(40, 167, 69, 0.1);
            color: #28a745;
        }

        .status-cancelled {
            background: rgba(220, 53, 69, 0.1);
            color: #dc3545;
        }

        .status-completed {
            background: rgba(23, 162, 184, 0.1);
            color: #17a2b8;
        }

        .appointment-details {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 20px;
            margin-bottom: 20px;
        }

        .detail-item {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 12px 15px;
            background: #f8f9fa;
            border-radius: 10px;
            border-left: 3px solid #73ADFF;
        }

        .detail-item i {
            color: #73ADFF;
            font-size: 16px;
            width: 20px;
        }

        .detail-text {
            font-size: 14px;
            color: #333;
        }

        .appointment-actions {
            display: flex;
            gap: 10px;
            flex-wrap: wrap;
        }

        .btn {
            padding: 10px 20px;
            border: none;
            border-radius: 8px;
            font-size: 14px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            gap: 8px;
            text-decoration: none;
        }

        .btn-confirm {
            background: #28a745;
            color: white;
        }

        .btn-confirm:hover {
            background: #218838;
            transform: translateY(-2px);
        }

        .btn-cancel {
            background: #dc3545;
            color: white;
        }

        .btn-cancel:hover {
            background: #c82333;
            transform: translateY(-2px);
        }

        .btn-complete {
            background: #17a2b8;
            color: white;
        }

        .btn-complete:hover {
            background: #138496;
            transform: translateY(-2px);
        }

        .btn-view {
            background: #73ADFF;
            color: white;
        }

        .btn-view:hover {
            background: #5a8fd8;
            transform: translateY(-2px);
        }

        .btn-reschedule {
            background: #ffc107;
            color: #212529;
        }

        .btn-reschedule:hover {
            background: #e0a800;
            transform: translateY(-2px);
        }

        .btn-success {
            background: #28a745;
            color: white;
        }

        .btn-success:hover {
            background: #218838;
            transform: translateY(-2px);
        }

        .btn-warning {
            background: #ffc107;
            color: #212529;
        }

        .btn-warning:hover {
            background: #e0a800;
            transform: translateY(-2px);
        }

        .reschedule-pending-notice {
            background: linear-gradient(135deg, #fef5e7 0%, #fed7aa 100%);
            border: 2px solid #f6ad55;
            border-radius: 12px;
            padding: 15px;
            margin: 15px 0;
            text-align: center;
        }

        .reschedule-pending-notice p {
            margin: 5px 0;
            color: #744210;
            font-weight: 500;
        }

        .reschedule-actions {
            display: flex;
            gap: 10px;
            justify-content: center;
            margin-top: 15px;
        }

        /* Reschedule Modal Styles */
        .modal-overlay {
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: rgba(0, 0, 0, 0.5);
            backdrop-filter: blur(5px);
            z-index: 10000;
            display: none;
            animation: fadeIn 0.3s ease;
        }

        .modal-overlay.show {
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .reschedule-modal {
            background: white;
            border-radius: 20px;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);
            width: 90%;
            max-width: 500px;
            max-height: 90vh;
            overflow: hidden;
            display: flex;
            flex-direction: column;
            animation: slideIn 0.3s ease;
        }

        @keyframes fadeIn {
            from { opacity: 0; }
            to { opacity: 1; }
        }

        @keyframes slideIn {
            from {
                opacity: 0;
                transform: translateY(-50px) scale(0.9);
            }
            to {
                opacity: 1;
                transform: translateY(0) scale(1);
            }
        }

        .modal-header {
            background: linear-gradient(135deg, #73ADFF 0%, #5a8fd8 100%);
            color: white;
            padding: 25px 30px;
            text-align: center;
            position: relative;
            flex-shrink: 0;
        }

        .modal-close {
            position: absolute;
            top: 15px;
            right: 20px;
            background: rgba(255, 255, 255, 0.2);
            border: none;
            color: white;
            width: 35px;
            height: 35px;
            border-radius: 50%;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 18px;
            transition: all 0.3s ease;
        }

        .modal-close:hover {
            background: rgba(255, 255, 255, 0.3);
            transform: scale(1.1);
        }

        .modal-header h3 {
            margin: 0;
            font-size: 20px;
            font-weight: 600;
        }

        .modal-header p {
            margin: 10px 0 0 0;
            opacity: 0.9;
            font-size: 14px;
        }

        .modal-body {
            padding: 30px;
            overflow-y: auto;
            flex: 1;
            min-height: 0;
            -webkit-overflow-scrolling: touch;
        }

        .form-group {
            margin-bottom: 20px;
        }

        .form-group label {
            display: block;
            margin-bottom: 8px;
            font-weight: 600;
            color: #333;
            font-size: 14px;
        }

        .form-control {
            width: 100%;
            padding: 12px 15px;
            border: 2px solid #e8eaed;
            border-radius: 10px;
            font-size: 14px;
            transition: all 0.3s ease;
            background: #f8f9fa;
        }

        .form-control:focus {
            outline: none;
            border-color: #73ADFF;
            background: white;
            box-shadow: 0 0 0 3px rgba(115, 173, 255, 0.1);
        }

        .form-control[type="file"] {
            padding: 10px;
            cursor: pointer;
        }

        .form-control[type="file"]::-webkit-file-upload-button {
            background: #667eea;
            color: white;
            border: none;
            padding: 8px 16px;
            border-radius: 6px;
            cursor: pointer;
            margin-right: 10px;
            font-weight: 600;
        }

        .form-control[type="file"]::-webkit-file-upload-button:hover {
            background: #5a6fd8;
        }

        .form-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 15px;
        }

        .modal-actions {
            display: flex;
            gap: 15px;
            justify-content: flex-end;
            margin-top: 25px;
        }

        .btn-primary {
            background: #73ADFF;
            color: white;
        }

        .btn-primary:hover {
            background: #5a8fd8;
            transform: translateY(-2px);
        }

        .btn-danger {
            background: #dc3545;
            color: white;
        }

        .btn-danger:hover {
            background: #c82333;
            transform: translateY(-2px);
        }

        .btn-secondary {
            background: #6c757d;
            color: white;
        }

        .btn-secondary:hover {
            background: #5a6268;
            transform: translateY(-2px);
        }

        .alert {
            padding: 15px 20px;
            border-radius: 12px;
            margin-bottom: 20px;
            font-weight: 500;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .alert-success {
            background: #d4edda;
            color: #155724;
            border-left: 4px solid #28a745;
        }

        .alert-danger {
            background: #f8d7da;
            color: #721c24;
            border-left: 4px solid #dc3545;
        }

        .no-appointments {
            text-align: center;
            padding: 60px 20px;
            color: #666;
        }

        .no-appointments i {
            font-size: 64px;
            margin-bottom: 20px;
            opacity: 0.3;
            color: #73ADFF;
        }

        .no-appointments h3 {
            margin-bottom: 10px;
            color: #333;
            font-size: 20px;
        }

        .no-appointments p {
            font-size: 14px;
            opacity: 0.7;
        }



        .mobile-menu-toggle {
            display: none;
            position: fixed;
            top: 20px;
            left: 20px;
            background: #73ADFF;
            color: white;
            border: none;
            padding: 12px;
            border-radius: 8px;
            font-size: 18px;
            cursor: pointer;
            z-index: 1001;
            box-shadow: 0 4px 15px rgba(115, 173, 255, 0.3);
        }

        /* Mobile Responsive Design */
        @media (max-width: 768px) {
            .sidebar {
                transform: translateX(-100%);
                transition: transform 0.3s ease;
                width: 280px;
            }

            .sidebar.active {
                transform: translateX(0);
            }

            .sidebar-header {
                padding: 20px 15px;
            }

            .logo-icon {
                width: 40px;
                height: 40px;
                font-size: 20px;
            }

            .logo-text {
                font-size: 18px;
            }

            .nav-item {
                padding: 12px 15px;
                font-size: 14px;
            }

            .nav-item i:first-child {
                margin-right: 12px;
                width: 18px;
            }

            .sidebar-footer {
                padding: 15px;
                font-size: 12px;
            }

            .main-content {
                margin-left: 0;
                padding: 15px;
            }

            .mobile-menu-toggle {
                display: block;
            }

            .header {
                padding: 20px;
                margin-bottom: 20px;
            }

            .header h1 {
                font-size: 24px;
            }

            .header p {
                font-size: 14px;
            }

            .chart-container {
                padding: 20px;
                margin-bottom: 20px;
            }

            .chart-container h3 {
                font-size: 20px;
                margin-bottom: 20px;
            }

            .chart-wrapper {
                min-height: 300px;
                margin-bottom: 15px;
            }

            .chart-wrapper canvas {
                max-width: 100%;
                max-height: 300px;
            }

            .appointments-header {
                padding: 20px;
                flex-direction: column;
                gap: 15px;
                align-items: stretch;
            }

            .filter-tabs {
                justify-content: center;
                flex-wrap: wrap;
                gap: 8px;
            }

            .filter-tab {
                font-size: 12px;
                padding: 6px 12px;
                white-space: nowrap;
            }

            .appointment-card {
                padding: 20px;
            }

            .appointment-header {
                flex-direction: column;
                align-items: stretch;
                gap: 15px;
            }

            .patient-info {
                justify-content: center;
            }

            .appointment-status {
                justify-content: center;
            }

            .appointment-details {
                grid-template-columns: 1fr;
                gap: 10px;
            }

            .detail-item {
                padding: 10px 12px;
            }

            .appointment-actions {
                justify-content: center;
                gap: 8px;
            }

            .btn {
                flex: 1;
                justify-content: center;
                min-width: 120px;
                font-size: 13px;
                padding: 8px 12px;
            }
        }

        @media (max-width: 480px) {
            .sidebar {
                width: 260px;
            }

            .sidebar-header {
                padding: 15px 12px;
            }

            .logo {
                gap: 10px;
            }

            .logo-icon {
                width: 35px;
                height: 35px;
                font-size: 18px;
            }

            .logo-text {
                font-size: 16px;
            }

            .nav-item {
                padding: 10px 12px;
                font-size: 13px;
            }

            .nav-item i:first-child {
                margin-right: 10px;
                width: 16px;
            }

            .sidebar-footer {
                padding: 12px;
                font-size: 11px;
            }

            .main-content {
                padding: 10px;
            }

            .header {
                padding: 15px;
            }

            .header h1 {
                font-size: 20px;
            }

            .header p {
                font-size: 12px;
            }

            .chart-container {
                padding: 15px;
            }

            .chart-container h3 {
                font-size: 18px;
                margin-bottom: 15px;
            }

            .chart-wrapper {
                min-height: 200px;
                margin-bottom: 15px;
            }

            .chart-wrapper canvas {
                max-width: 100%;
                max-height: 200px;
            }

            .appointments-header {
                padding: 15px;
            }

            .appointments-header h2 {
                font-size: 18px;
            }

            .filter-tabs {
                flex-direction: column;
                align-items: stretch;
                gap: 5px;
            }

            .filter-tab {
                text-align: center;
                font-size: 11px;
                padding: 5px 10px;
            }

            .appointment-card {
                padding: 15px;
            }

            .appointment-actions {
                flex-direction: column;
                gap: 5px;
            }

            .btn {
                width: 100%;
                font-size: 12px;
                padding: 10px;
            }

            .patient-info {
                flex-direction: column;
                text-align: center;
                gap: 10px;
            }

            .patient-avatar {
                width: 60px;
                height: 60px;
                font-size: 20px;
            }

            .patient-profile-image {
                width: 100%;
                height: 100%;
                object-fit: cover;
                border-radius: 50%;
            }

            .patient-initials {
                font-size: 20px;
            }

            .patient-details h3 {
                font-size: 16px;
            }

            .patient-details p {
                font-size: 12px;
            }

            .detail-item {
                padding: 8px 10px;
            }

            .detail-text {
                font-size: 12px;
            }

            .status-badge {
                font-size: 11px;
                padding: 4px 8px;
            }

            .mobile-menu-toggle {
                top: 15px;
                left: 15px;
                padding: 10px;
                font-size: 16px;
            }
        }
    </style>
</head>
<body>
   <?php echo $__env->make('doctor.sidebar-doctor', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
    <button class="mobile-menu-toggle" onclick="toggleSidebar()">
        <i class="fas fa-bars"></i>
    </button>
        
    <div class="main-container">
        <!-- Sidebar -->
        

        <!-- Main Content -->
        <div class="main-content">
            <div class="header">
                <div class="header-content">
                    <h1><i class="fas fa-calendar-check"></i> My Appointments</h1>
                    <p>Manage and view all your patient appointments</p>
                </div>
            </div>

            <?php if(session('success')): ?>
                <div class="alert alert-success"><i class="fas fa-check-circle"></i> <?php echo e(session('success')); ?></div>
            <?php endif; ?>
            <?php if(session('error')): ?>
                <div class="alert alert-danger"><i class="fas fa-exclamation-circle"></i> <?php echo e(session('error')); ?></div>
            <?php endif; ?>
            <?php if($errors->any()): ?>
                <div class="alert alert-danger"><i class="fas fa-exclamation-circle"></i> <?php echo e($errors->first()); ?></div>
            <?php endif; ?>

            <!-- Pie Chart (counts from all appointments; list below hides completed) -->
            <div class="chart-container">
                <h3><i class="fas fa-chart-pie"></i> Appointment Status Distribution</h3>
                <div class="chart-wrapper">
                    <canvas id="appointmentChart" width="500" height="500"></canvas>
                </div>
            </div>

            <!-- Appointments List -->
            <div class="appointments-container">
                
                <div class="appointments-body">
                    <?php if (count($appointments) > 0): foreach ($appointments as $appointment): ?>
                        <div class="appointment-card" data-status="<?php echo $appointment['status']; ?>">
                            <div class="appointment-header">
                                <div class="patient-info">
                                    <div class="patient-avatar">
                                        
                                        <?php if (!empty($appointment['profile_picture'])): ?>
                                            <img src="<?php echo e(asset('uploads/profile_pictures/' . $appointment['profile_picture'])); ?>" 
                                                 alt="<?php echo htmlspecialchars($appointment['patient_first_name'] . ' ' . $appointment['patient_last_name']); ?>" 
                                                 class="patient-profile-image">
                                        <?php else: ?>
                                            <div class="patient-initials">
                                                <?php echo strtoupper(substr($appointment['patient_first_name'], 0, 1) . substr($appointment['patient_last_name'], 0, 1)); ?>
                                            </div>
                                        <?php endif; ?>
                                    </div>
                                                                         <div class="patient-details">
                                         <h3><?php echo htmlspecialchars($appointment['patient_first_name'] . ' ' . $appointment['patient_last_name']); ?></h3>
                                         <p><i class="fas fa-envelope"></i> <?php echo htmlspecialchars($appointment['patient_email']); ?></p>
                                         <p><i class="fas fa-calendar"></i> <?php echo date('l, F j, Y', strtotime($appointment['appointment_date'])); ?> (First-come-first-served)</p>
                                     </div>
                                </div>
                                <div class="appointment-status">
                                    <div class="status-badge <?php echo in_array($appointment['status'], ['pending','confirmed','cancelled','completed'], true) ? 'status-'.$appointment['status'] : 'status-pending'; ?>">
                                        <i class="<?php echo ['pending'=>'fas fa-clock','confirmed'=>'fas fa-check-circle','cancelled'=>'fas fa-times-circle','completed'=>'fas fa-check-double','no_show'=>'fas fa-user-times'][$appointment['status']] ?? 'fas fa-clock'; ?>"></i>
                                        <?php echo ucfirst($appointment['status']); ?>
                                    </div>
                                </div>
                            </div>
                            
                          <div class="appointment-details">

    <!-- Appointment Date -->
    <div class="detail-item">
        <i class="fas fa-calendar"></i>
        <div class="detail-text">
            <strong>Date:</strong>
            <?php echo date('l, F j, Y', strtotime($appointment['appointment_date'])); ?>
        </div>
    </div>

    <!-- Appointment Time -->
    <div class="detail-item">
        <i class="fas fa-clock"></i>
        <div class="detail-text">
            <strong>Time:</strong>
            <?php
                echo !empty($appointment['appointment_time'])
                    ? date('g:i A', strtotime($appointment['appointment_time']))
                    : 'Time not set';
            ?>
        </div>
    </div>

    <!-- Appointment Type -->
    <div class="detail-item">
        <i class="fas fa-stethoscope"></i>
        <div class="detail-text">
            <strong>Type:</strong>
            <?php echo ucwords(str_replace('_', ' ', $appointment['appointment_type'])); ?>
        </div>
    </div>

    <!-- Reason -->
    <div class="detail-item">
        <i class="fas fa-clipboard-list"></i>
        <div class="detail-text">
            <strong>Reason:</strong>
            <?php echo htmlspecialchars($appointment['reason']); ?>
        </div>
    </div>

</div>
                            <?php if ($appointment['symptoms']): ?>
                                <div class="detail-item" style="margin-bottom: 20px;">
                                    <i class="fas fa-thermometer-half"></i>
                                    <div class="detail-text">
                                        <strong>Symptoms:</strong> <?php echo htmlspecialchars($appointment['symptoms']); ?>
                                    </div>
                                </div>
                            <?php endif; ?>

                            <?php if ($has_medical_record || $has_medical_prescription): ?>
                                <?php if ($appointment['status'] === 'confirmed' || $appointment['status'] === 'rescheduled'): ?>
                                    <?php if ($has_medical_record): ?>
                                        <div class="detail-item" style="margin-bottom: 20px; background: #fff3cd; border-left-color: #ffc107;">
                                            <i class="fas fa-file-medical"></i>
                                            <div class="detail-text">
                                                <strong>Medical Record (REQUIRED):</strong> 
                                                <?php if (!empty($appointment['medical_record'])): ?>
                                                    <span style="color: #28a745;">
                                                        <i class="fas fa-check-circle"></i> Medical record uploaded
                                                    </span>
                                                    <br>
                                                    <a href="uploads/appointment_documents/<?php echo htmlspecialchars($appointment['medical_record']); ?>" 
                                                       target="_blank" 
                                                       style="color: #667eea; text-decoration: none; margin-top: 5px; display: inline-block;">
                                                        <i class="fas fa-file"></i> View Medical Record
                                                    </a>
                                                <?php else: ?>
                                                    <span style="color: #dc3545;">
                                                        <i class="fas fa-exclamation-circle"></i> Please upload a medical record (REQUIRED) before marking as completed
                                                    </span>
                                                <?php endif; ?>
                                            </div>
                                        </div>
                                    <?php endif; ?>
                                    
                                    <?php if ($has_medical_prescription): ?>
                                        <div class="detail-item" style="margin-bottom: 20px; background: #e7f3ff; border-left-color: #17a2b8;">
                                            <i class="fas fa-prescription"></i>
                                            <div class="detail-text">
                                                <strong>Medical Prescription (OPTIONAL):</strong> 
                                                <?php if (!empty($appointment['medical_prescription'])): ?>
                                                    <span style="color: #28a745;">
                                                        <i class="fas fa-check-circle"></i> Prescription uploaded
                                                    </span>
                                                    <br>
                                                    <a href="uploads/appointment_documents/<?php echo htmlspecialchars($appointment['medical_prescription']); ?>" 
                                                       target="_blank" 
                                                       style="color: #667eea; text-decoration: none; margin-top: 5px; display: inline-block;">
                                                        <i class="fas fa-file"></i> View Prescription
                                                    </a>
                                                <?php else: ?>
                                                    <span style="color: #666;">
                                                        <i class="fas fa-info-circle"></i> Medical prescription is optional
                                                    </span>
                                                <?php endif; ?>
                                            </div>
                                        </div>
                                    <?php endif; ?>
                                <?php else: ?>
                                    <?php if ($has_medical_record && !empty($appointment['medical_record'])): ?>
                                        <div class="detail-item" style="margin-bottom: 20px;">
                                            <i class="fas fa-file-medical"></i>
                                            <div class="detail-text">
                                                <strong>Medical Record:</strong> 
                                                <a href="uploads/appointment_documents/<?php echo htmlspecialchars($appointment['medical_record']); ?>" 
                                                   target="_blank" 
                                                   style="color: #667eea; text-decoration: none;">
                                                    <i class="fas fa-download"></i> View Medical Record
                                                </a>
                                            </div>
                                        </div>
                                    <?php endif; ?>
                                    
                                    <?php if ($has_medical_prescription && !empty($appointment['medical_prescription'])): ?>
                                        <div class="detail-item" style="margin-bottom: 20px;">
                                            <i class="fas fa-prescription"></i>
                                            <div class="detail-text">
                                                <strong>Medical Prescription:</strong> 
                                                <a href="uploads/appointment_documents/<?php echo htmlspecialchars($appointment['medical_prescription']); ?>" 
                                                   target="_blank" 
                                                   style="color: #667eea; text-decoration: none;">
                                                    <i class="fas fa-download"></i> View Prescription
                                                </a>
                                            </div>
                                        </div>
                                    <?php endif; ?>
                                <?php endif; ?>
                            <?php endif; ?>

                                                         <div class="appointment-actions">
                                 <?php if ($appointment['status'] === 'pending'): ?>
                                     <form method="POST" style="display: inline;">
                    <?php echo csrf_field(); ?>
                                         <input type="hidden" name="appointment_id" value="<?php echo $appointment['id']; ?>">
                                         <input type="hidden" name="action" value="confirm">
                                         <button type="submit" class="btn btn-confirm">
                                             <i class="fas fa-check"></i> Confirm
                                         </button>
                                     </form>
                                     <form method="POST" style="display: inline;">
                    <?php echo csrf_field(); ?>
                                         <input type="hidden" name="appointment_id" value="<?php echo $appointment['id']; ?>">
                                         <input type="hidden" name="action" value="cancel">
                                         <button type="submit" class="btn btn-cancel">
                                             <i class="fas fa-times"></i> Cancel
                                         </button>
                                     </form>
                                     <button type="button" class="btn btn-reschedule" onclick="openRescheduleModal(<?php echo $appointment['id']; ?>, '<?php echo $appointment['appointment_date']; ?>', '<?php echo htmlspecialchars($appointment['patient_first_name'] . ' ' . $appointment['patient_last_name']); ?>')">
                                         <i class="fas fa-calendar-alt"></i> Request Reschedule
                                     </button>
                                 <?php elseif ($appointment['status'] === 'confirmed'): ?>
                                     <?php if ($has_medical_record && empty($appointment['medical_record'])): ?>
                                         <button type="button" class="btn btn-complete btn-upload-modal"
                                             data-appointment-id="<?php echo (int)$appointment['id']; ?>"
                                             data-notes="<?php echo htmlspecialchars($appointment['notes'] ?? '', ENT_QUOTES, 'UTF-8'); ?>"
                                             data-diagnostics="<?php echo htmlspecialchars($appointment['diagnostics'] ?? '', ENT_QUOTES, 'UTF-8'); ?>"
                                             data-treatment="<?php echo htmlspecialchars($appointment['treatment'] ?? '', ENT_QUOTES, 'UTF-8'); ?>">
                                             <i class="fas fa-file-upload"></i> Upload Medical Records & Complete
                                         </button>
                                         <button type="button" class="btn btn-view btn-notes-modal" style="margin-left: 10px;"
                                             data-appointment-id="<?php echo (int)$appointment['id']; ?>"
                                             data-notes="<?php echo htmlspecialchars($appointment['notes'] ?? '', ENT_QUOTES, 'UTF-8'); ?>"
                                             data-diagnostics="<?php echo htmlspecialchars($appointment['diagnostics'] ?? '', ENT_QUOTES, 'UTF-8'); ?>"
                                             data-treatment="<?php echo htmlspecialchars($appointment['treatment'] ?? '', ENT_QUOTES, 'UTF-8'); ?>">
                                             <i class="fas fa-file-medical-alt"></i> Add/Edit Clinical Notes
                                         </button>
                                     <?php else: ?>
                                         <form method="POST" style="display: inline;" enctype="multipart/form-data">
                    <?php echo csrf_field(); ?>
                                             <input type="hidden" name="appointment_id" value="<?php echo $appointment['id']; ?>">
                                             <input type="hidden" name="action" value="complete">
                                             <button type="submit" class="btn btn-complete">
                                                 <i class="fas fa-check-double"></i> Mark Complete
                                             </button>
                                         </form>
                                         <?php if ($has_medical_record || $has_medical_prescription): ?>
                                             <button type="button" class="btn btn-secondary btn-upload-modal" style="margin-left: 10px;"
                                                 data-appointment-id="<?php echo (int)$appointment['id']; ?>"
                                                 data-notes="<?php echo htmlspecialchars($appointment['notes'] ?? '', ENT_QUOTES, 'UTF-8'); ?>"
                                                 data-diagnostics="<?php echo htmlspecialchars($appointment['diagnostics'] ?? '', ENT_QUOTES, 'UTF-8'); ?>"
                                                 data-treatment="<?php echo htmlspecialchars($appointment['treatment'] ?? '', ENT_QUOTES, 'UTF-8'); ?>">
                                                 <i class="fas fa-file-upload"></i> Update Documents
                                             </button>
                                         <?php endif; ?>
                                         <button type="button" class="btn btn-view btn-notes-modal" style="margin-left: 10px;"
                                             data-appointment-id="<?php echo (int)$appointment['id']; ?>"
                                             data-notes="<?php echo htmlspecialchars($appointment['notes'] ?? '', ENT_QUOTES, 'UTF-8'); ?>"
                                             data-diagnostics="<?php echo htmlspecialchars($appointment['diagnostics'] ?? '', ENT_QUOTES, 'UTF-8'); ?>"
                                             data-treatment="<?php echo htmlspecialchars($appointment['treatment'] ?? '', ENT_QUOTES, 'UTF-8'); ?>">
                                             <i class="fas fa-file-medical-alt"></i> Add/Edit Clinical Notes
                                         </button>
                                     <?php endif; ?>
                                     <form method="POST" style="display: inline;">
                    <?php echo csrf_field(); ?>
                                         <input type="hidden" name="appointment_id" value="<?php echo $appointment['id']; ?>">
                                         <input type="hidden" name="action" value="no_show">
                                         <button type="submit" class="btn btn-cancel">
                                             <i class="fas fa-user-times"></i> Mark No Show
                                         </button>
                                     </form>
                                     <button type="button" class="btn btn-reschedule" onclick="openRescheduleModal(<?php echo $appointment['id']; ?>, '<?php echo $appointment['appointment_date']; ?>', '<?php echo htmlspecialchars($appointment['patient_first_name'] . ' ' . $appointment['patient_last_name']); ?>')">
                                         <i class="fas fa-calendar-alt"></i> Request Reschedule
                                     </button>
                                 <?php elseif ($appointment['status'] === 'rescheduled'): ?>
                                     <?php if ($has_medical_record && empty($appointment['medical_record'])): ?>
                                         <button type="button" class="btn btn-complete btn-upload-modal"
                                             data-appointment-id="<?php echo (int)$appointment['id']; ?>"
                                             data-notes="<?php echo htmlspecialchars($appointment['notes'] ?? '', ENT_QUOTES, 'UTF-8'); ?>"
                                             data-diagnostics="<?php echo htmlspecialchars($appointment['diagnostics'] ?? '', ENT_QUOTES, 'UTF-8'); ?>"
                                             data-treatment="<?php echo htmlspecialchars($appointment['treatment'] ?? '', ENT_QUOTES, 'UTF-8'); ?>">
                                             <i class="fas fa-file-upload"></i> Upload Medical Records & Complete
                                         </button>
                                         <button type="button" class="btn btn-view btn-notes-modal" style="margin-left: 10px;"
                                             data-appointment-id="<?php echo (int)$appointment['id']; ?>"
                                             data-notes="<?php echo htmlspecialchars($appointment['notes'] ?? '', ENT_QUOTES, 'UTF-8'); ?>"
                                             data-diagnostics="<?php echo htmlspecialchars($appointment['diagnostics'] ?? '', ENT_QUOTES, 'UTF-8'); ?>"
                                             data-treatment="<?php echo htmlspecialchars($appointment['treatment'] ?? '', ENT_QUOTES, 'UTF-8'); ?>">
                                             <i class="fas fa-file-medical-alt"></i> Add/Edit Clinical Notes
                                         </button>
                                     <?php else: ?>
                                         <form method="POST" style="display: inline;" enctype="multipart/form-data">
                    <?php echo csrf_field(); ?>
                                             <input type="hidden" name="appointment_id" value="<?php echo $appointment['id']; ?>">
                                             <input type="hidden" name="action" value="complete">
                                             <button type="submit" class="btn btn-complete">
                                                 <i class="fas fa-check-double"></i> Mark Complete
                                             </button>
                                         </form>
                                         <?php if ($has_medical_record || $has_medical_prescription): ?>
                                             <button type="button" class="btn btn-secondary btn-upload-modal" style="margin-left: 10px;"
                                                 data-appointment-id="<?php echo (int)$appointment['id']; ?>"
                                                 data-notes="<?php echo htmlspecialchars($appointment['notes'] ?? '', ENT_QUOTES, 'UTF-8'); ?>"
                                                 data-diagnostics="<?php echo htmlspecialchars($appointment['diagnostics'] ?? '', ENT_QUOTES, 'UTF-8'); ?>"
                                                 data-treatment="<?php echo htmlspecialchars($appointment['treatment'] ?? '', ENT_QUOTES, 'UTF-8'); ?>">
                                                 <i class="fas fa-file-upload"></i> Update Documents
                                             </button>
                                         <?php endif; ?>
                                         <button type="button" class="btn btn-view btn-notes-modal" style="margin-left: 10px;"
                                             data-appointment-id="<?php echo (int)$appointment['id']; ?>"
                                             data-notes="<?php echo htmlspecialchars($appointment['notes'] ?? '', ENT_QUOTES, 'UTF-8'); ?>"
                                             data-diagnostics="<?php echo htmlspecialchars($appointment['diagnostics'] ?? '', ENT_QUOTES, 'UTF-8'); ?>"
                                             data-treatment="<?php echo htmlspecialchars($appointment['treatment'] ?? '', ENT_QUOTES, 'UTF-8'); ?>">
                                             <i class="fas fa-file-medical-alt"></i> Add/Edit Clinical Notes
                                         </button>
                                     <?php endif; ?>
                                     <form method="POST" style="display: inline;">
                    <?php echo csrf_field(); ?>
                                         <input type="hidden" name="appointment_id" value="<?php echo $appointment['id']; ?>">
                                         <input type="hidden" name="action" value="no_show">
                                         <button type="submit" class="btn btn-cancel">
                                             <i class="fas fa-user-times"></i> Mark No Show
                                         </button>
                                     </form>
                                     <button type="button" class="btn btn-reschedule" onclick="openRescheduleModal(<?php echo $appointment['id']; ?>, '<?php echo $appointment['appointment_date']; ?>', '<?php echo htmlspecialchars($appointment['patient_first_name'] . ' ' . $appointment['patient_last_name']); ?>')">
                                         <i class="fas fa-calendar-alt"></i> Request Reschedule
                                     </button>
                                 <?php elseif ($appointment['status'] === 'reschedule_pending' && $appointment['reschedule_requested_by'] == 'patient'): ?>
                                     <div class="reschedule-pending-notice">
                                         <p><strong>Patient has requested to reschedule this appointment</strong></p>
                                         <p>New proposed date: <?php echo date('l, F j, Y', strtotime($appointment['reschedule_new_date'])); ?> (First-come-first-served)</p>
                                         <p>Reason: <?php echo htmlspecialchars($appointment['reschedule_reason']); ?></p>
                                         <div class="reschedule-actions">
                                             <form method="POST" style="display: inline;">
                    <?php echo csrf_field(); ?>
                                                 <input type="hidden" name="request_id" value="<?php echo $appointment['reschedule_request_id']; ?>">
                                                 <input type="hidden" name="action" value="approve_reschedule">
                                                 <button type="submit" class="btn btn-success">
                                                     <i class="fas fa-check"></i> Accept
                                                 </button>
                                             </form>
                                             <button class="btn btn-warning" onclick="openRejectModal(<?php echo $appointment['reschedule_request_id']; ?>)">
                                                 <i class="fas fa-times"></i> Reject
                                             </button>
                                         </div>
                                     </div>
                                 <?php endif; ?>
                                 
                        
                             </div>
                        </div>
                    <?php endforeach; else: ?>
                        <div class="no-appointments">
                            <i class="fas fa-calendar-times"></i>
                            <h3>No Appointments Found</h3>
                            <p>You don't have any appointments scheduled at the moment.</p>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>

    <!-- Reschedule Request Modal -->
    <div class="modal-overlay" id="rescheduleModal">
        <div class="reschedule-modal">
            <div class="modal-header">
                <button class="modal-close" onclick="closeRescheduleModal()">
                    <i class="fas fa-times"></i>
                </button>
                <h3><i class="fas fa-calendar-alt"></i> Request Reschedule</h3>
                <p>Select a new date for the appointment (First-come-first-served)</p>
            </div>
            <div class="modal-body">
                <form method="POST" id="rescheduleForm">
                    <?php echo csrf_field(); ?>
                    <input type="hidden" name="appointment_id" id="rescheduleAppointmentId">
                    <input type="hidden" name="action" value="request_reschedule">
                    
                    <!-- New Date -->
<div class="form-group">
    <label for="new_date">
        <i class="fas fa-calendar"></i> New Date
    </label>
    <input
        type="date"
        id="new_date"
        name="new_date"
        class="form-control"
        required
    >
</div>

<!-- New Time -->
<div class="form-group">
    <label for="new_time">
        <i class="fas fa-clock"></i> Proposed Time
    </label>
    <input
        type="time"
        id="new_time"
        name="new_time"
        class="form-control"
        required
    >
</div>
                    
                    <div class="form-group">
                        <label for="reschedule_reason"><i class="fas fa-comment-alt"></i> Reason for Reschedule</label>
                        <textarea id="reschedule_reason" name="reschedule_reason" class="form-control" rows="4" placeholder="Please provide a reason for rescheduling..." required></textarea>
                    </div>
                    
                    <div class="modal-actions">
                        <button type="button" class="btn btn-secondary" onclick="closeRescheduleModal()">
                            <i class="fas fa-times"></i> Cancel
                        </button>
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-paper-plane"></i> Submit Request
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Upload Medical Documents Modal -->
    <div class="modal-overlay" id="uploadModal">
        <div class="reschedule-modal">
            <div class="modal-header">
                <button class="modal-close" onclick="closeUploadModal()">
                    <i class="fas fa-times"></i>
                </button>
                <h3><i class="fas fa-file-upload"></i> Upload Medical Documents</h3>
                <p>Upload medical record (required) and prescription (optional) to complete this appointment</p>
            </div>
            <div class="modal-body">
                <form method="POST" id="uploadForm" enctype="multipart/form-data">
                    <?php echo csrf_field(); ?>
                    <input type="hidden" name="appointment_id" id="uploadAppointmentId">
                    <input type="hidden" name="action" value="complete">
                    
                    <?php if ($has_medical_record): ?>
                    <div class="form-group">
                        <label for="medical_record"><i class="fas fa-file-medical"></i> Medical Record * <span style="color: #dc3545;">(REQUIRED)</span></label>
                        <input type="file" id="medical_record" name="medical_record" class="form-control" accept=".pdf,.doc,.docx,.jpg,.jpeg,.png,.gif" <?php echo $has_medical_record ? 'required' : ''; ?>>
                        <small style="color: #666; margin-top: 5px; display: block;">
                            <i class="fas fa-info-circle"></i> Accepted formats: PDF, Word (DOC/DOCX), or Images (JPG, PNG, GIF). Maximum size: 10MB
                        </small>
                        <div id="medicalRecordPreview" style="margin-top: 15px; display: none;">
                            <div style="padding: 10px; background: #f8f9fa; border-radius: 8px; border: 2px solid #e8eaed;">
                                <i class="fas fa-file-medical" style="color: #667eea; margin-right: 8px;"></i>
                                <span id="medicalRecordFileName"></span>
                                <span id="medicalRecordFileSize" style="color: #666; font-size: 12px; margin-left: 10px;"></span>
                            </div>
                        </div>
                    </div>
                    <?php endif; ?>
                    
                    <?php if ($has_medical_prescription): ?>
                    <div class="form-group">
                        <label for="medical_prescription"><i class="fas fa-prescription"></i> Medical Prescription <span style="color: #17a2b8;">(OPTIONAL)</span></label>
                        <input type="file" id="medical_prescription" name="medical_prescription" class="form-control" accept=".pdf,.doc,.docx,.jpg,.jpeg,.png,.gif">
                        <small style="color: #666; margin-top: 5px; display: block;">
                            <i class="fas fa-info-circle"></i> Accepted formats: PDF, Word (DOC/DOCX), or Images (JPG, PNG, GIF). Maximum size: 10MB
                        </small>
                        <div id="medicalPrescriptionPreview" style="margin-top: 15px; display: none;">
                            <div style="padding: 10px; background: #f8f9fa; border-radius: 8px; border: 2px solid #e8eaed;">
                                <i class="fas fa-prescription" style="color: #667eea; margin-right: 8px;"></i>
                                <span id="medicalPrescriptionFileName"></span>
                                <span id="medicalPrescriptionFileSize" style="color: #666; font-size: 12px; margin-left: 10px;"></span>
                            </div>
                        </div>
                    </div>
                    <?php endif; ?>
                    
                    <div class="form-group">
                        <label for="upload_notes"><i class="fas fa-sticky-note"></i> Notes (optional)</label>
                        <textarea id="upload_notes" name="notes" class="form-control" rows="3" placeholder="General notes about this appointment..."></textarea>
                    </div>
                    <?php if ($has_diagnostics): ?>
                    <div class="form-group">
                        <label for="upload_diagnostics"><i class="fas fa-diagnoses"></i> Diagnostics (optional)</label>
                        <textarea id="upload_diagnostics" name="diagnostics" class="form-control" rows="3" placeholder="Diagnosis / findings..."></textarea>
                    </div>
                    <?php endif; ?>
                    <?php if ($has_treatment): ?>
                    <div class="form-group">
                        <label for="upload_treatment"><i class="fas fa-pills"></i> Treatment (optional)</label>
                        <textarea id="upload_treatment" name="treatment" class="form-control" rows="3" placeholder="Treatment plan / prescription notes..."></textarea>
                    </div>
                    <?php endif; ?>
                    
                    <div class="modal-actions">
                        <button type="button" class="btn btn-secondary" onclick="closeUploadModal()">
                            <i class="fas fa-times"></i> Cancel
                        </button>
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-upload"></i> Upload & Mark Complete
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Clinical Notes Modal (Add/Edit notes without completing) -->
    <div class="modal-overlay" id="notesModal">
        <div class="reschedule-modal">
            <div class="modal-header">
                <button class="modal-close" onclick="closeNotesModal()">
                    <i class="fas fa-times"></i>
                </button>
                <h3><i class="fas fa-file-medical-alt"></i> Clinical Notes</h3>
                <p>Add or edit notes, diagnostics, and treatment for this appointment</p>
            </div>
            <div class="modal-body">
                <form method="POST" id="notesForm">
                    <?php echo csrf_field(); ?>
                    <input type="hidden" name="appointment_id" id="notesAppointmentId">
                    <input type="hidden" name="action" value="save_notes">
                    <div class="form-group">
                        <label for="notes_notes"><i class="fas fa-sticky-note"></i> Notes</label>
                        <textarea id="notes_notes" name="notes" class="form-control" rows="3" placeholder="General notes..."></textarea>
                    </div>
                    <?php if ($has_diagnostics): ?>
                    <div class="form-group">
                        <label for="notes_diagnostics"><i class="fas fa-diagnoses"></i> Diagnostics</label>
                        <textarea id="notes_diagnostics" name="diagnostics" class="form-control" rows="3" placeholder="Diagnosis / findings..."></textarea>
                    </div>
                    <?php endif; ?>
                    <?php if ($has_treatment): ?>
                    <div class="form-group">
                        <label for="notes_treatment"><i class="fas fa-pills"></i> Treatment</label>
                        <textarea id="notes_treatment" name="treatment" class="form-control" rows="3" placeholder="Treatment plan..."></textarea>
                    </div>
                    <?php endif; ?>
                    <div class="modal-actions">
                        <button type="button" class="btn btn-secondary" onclick="closeNotesModal()">
                            <i class="fas fa-times"></i> Cancel
                        </button>
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save"></i> Save Notes
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Reject Reschedule Modal -->
    <div class="modal-overlay" id="rejectModal">
        <div class="reschedule-modal">
            <div class="modal-header">
                <button class="modal-close" onclick="closeRejectModal()">
                    <i class="fas fa-times"></i>
                </button>
                <h3><i class="fas fa-times-circle"></i> Reject Reschedule Request</h3>
                <p>Provide a reason for rejecting the reschedule request</p>
            </div>
            <div class="modal-body">
                <form method="POST" id="rejectForm">
                    <?php echo csrf_field(); ?>
                    <input type="hidden" name="request_id" id="rejectRequestId">
                    <input type="hidden" name="action" value="reject_reschedule">
                    
                    <div class="form-group">
                        <label for="rejection_reason">Reason for Rejection</label>
                        <textarea id="rejection_reason" name="rejection_reason" class="form-control" rows="4" placeholder="Please provide a reason for rejecting the reschedule request..." required></textarea>
                    </div>
                    
                    <div class="modal-actions">
                        <button type="button" class="btn btn-secondary" onclick="closeRejectModal()">
                            <i class="fas fa-times"></i> Cancel
                        </button>
                        <button type="submit" class="btn btn-danger">
                            <i class="fas fa-times"></i> Reject Request
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script>
        // Mobile sidebar toggle
        function toggleSidebar() {
            const sidebar = document.querySelector('.sidebar');
            sidebar.classList.toggle('active');
        }

        // Close sidebar when clicking outside on mobile
        document.addEventListener('click', function(event) {
            const sidebar = document.querySelector('.sidebar');
            const mobileToggle = document.querySelector('.mobile-menu-toggle');
            
            if (window.innerWidth <= 768) {
                if (!sidebar.contains(event.target) && !mobileToggle.contains(event.target)) {
                    sidebar.classList.remove('active');
                }
            }
        });

        // Filter appointments
        function filterAppointments(status) {
            const appointmentCards = document.querySelectorAll('.appointment-card');
            const filterTabs = document.querySelectorAll('.filter-tab');
            
            // Update active tab
            filterTabs.forEach(tab => tab.classList.remove('active'));
            event.target.classList.add('active');
            
            // Filter cards
            appointmentCards.forEach(card => {
                if (status === 'all' || card.dataset.status === status) {
                    card.style.display = 'block';
                } else {
                    card.style.display = 'none';
                }
            });
        }

        // View patient details (placeholder function)
        function viewPatientDetails(patientId) {
            // This could open a modal or navigate to a patient details page
            alert('Patient details functionality would be implemented here for patient ID: ' + patientId);
        }

        // Reschedule modal functions
        function openRescheduleModal(appointmentId, currentDate, patientName) {
            document.getElementById('rescheduleAppointmentId').value = appointmentId;
            
            // Set minimum date to tomorrow
            const tomorrow = new Date();
            tomorrow.setDate(tomorrow.getDate() + 1);
            document.getElementById('new_date').min = tomorrow.toISOString().split('T')[0];
            
            document.getElementById('rescheduleModal').classList.add('show');
        }

        function closeRescheduleModal() {
            document.getElementById('rescheduleModal').classList.remove('show');
            document.getElementById('rescheduleForm').reset();
        }

        function openRejectModal(requestId) {
            document.getElementById('rejectRequestId').value = requestId;
            document.getElementById('rejectModal').classList.add('show');
        }

        function closeRejectModal() {
            document.getElementById('rejectModal').classList.remove('show');
            document.getElementById('rejectForm').reset();
        }

        // Upload modal functions
        function openUploadModal(appointmentId, patientName, existingMedicalRecord = '', existingPrescription = '', notes = '', diagnostics = '', treatment = '') {
            document.getElementById('uploadAppointmentId').value = appointmentId;
            document.getElementById('uploadForm').reset();
            document.getElementById('uploadAppointmentId').value = appointmentId;
            var notesEl = document.getElementById('upload_notes');
            var diagEl = document.getElementById('upload_diagnostics');
            var treatEl = document.getElementById('upload_treatment');
            if (notesEl) notesEl.value = notes || '';
            if (diagEl) diagEl.value = diagnostics || '';
            if (treatEl) treatEl.value = treatment || '';
            var medicalRecordPreview = document.getElementById('medicalRecordPreview');
            var medicalPrescriptionPreview = document.getElementById('medicalPrescriptionPreview');
            if (medicalRecordPreview) medicalRecordPreview.style.display = 'none';
            if (medicalPrescriptionPreview) medicalPrescriptionPreview.style.display = 'none';
            document.getElementById('uploadModal').classList.add('show');
        }

        function closeUploadModal() {
            document.getElementById('uploadModal').classList.remove('show');
            document.getElementById('uploadForm').reset();
            var medicalRecordPreview = document.getElementById('medicalRecordPreview');
            var medicalPrescriptionPreview = document.getElementById('medicalPrescriptionPreview');
            if (medicalRecordPreview) medicalRecordPreview.style.display = 'none';
            if (medicalPrescriptionPreview) medicalPrescriptionPreview.style.display = 'none';
        }

        function openNotesModal(appointmentId, notes, diagnostics, treatment) {
            document.getElementById('notesAppointmentId').value = appointmentId;
            var notesEl = document.getElementById('notes_notes');
            var diagEl = document.getElementById('notes_diagnostics');
            var treatEl = document.getElementById('notes_treatment');
            if (notesEl) notesEl.value = notes || '';
            if (diagEl) diagEl.value = diagnostics || '';
            if (treatEl) treatEl.value = treatment || '';
            document.getElementById('notesModal').classList.add('show');
        }

        function closeNotesModal() {
            document.getElementById('notesModal').classList.remove('show');
        }

        // Delegate click for Clinical Notes buttons (uses data attributes so modal opens reliably)
        document.addEventListener('DOMContentLoaded', function() {
            document.addEventListener('click', function(e) {
                var notesBtn = e.target && e.target.closest && e.target.closest('.btn-notes-modal');
                if (notesBtn) {
                    e.preventDefault();
                    var id = notesBtn.getAttribute('data-appointment-id');
                    var notes = notesBtn.getAttribute('data-notes') || '';
                    var diagnostics = notesBtn.getAttribute('data-diagnostics') || '';
                    var treatment = notesBtn.getAttribute('data-treatment') || '';
                    openNotesModal(id, notes, diagnostics, treatment);
                    return;
                }
                var uploadBtn = e.target && e.target.closest && e.target.closest('.btn-upload-modal');
                if (uploadBtn) {
                    e.preventDefault();
                    var id = uploadBtn.getAttribute('data-appointment-id');
                    var notes = uploadBtn.getAttribute('data-notes') || '';
                    var diagnostics = uploadBtn.getAttribute('data-diagnostics') || '';
                    var treatment = uploadBtn.getAttribute('data-treatment') || '';
                    openUploadModal(id, '', '', '', notes, diagnostics, treatment);
                }
            });
        });

        // Helper function to validate and preview file
        function setupFileInputPreview(inputId, previewId, fileNameId, fileSizeId) {
            const fileInput = document.getElementById(inputId);
            if (fileInput) {
                fileInput.addEventListener('change', function(e) {
                    const file = e.target.files[0];
                    const preview = document.getElementById(previewId);
                    const fileName = document.getElementById(fileNameId);
                    const fileSize = document.getElementById(fileSizeId);
                    
                    if (file) {
                        // Validate file size (10MB)
                        if (file.size > 10 * 1024 * 1024) {
                            alert('File size too large. Maximum size is 10MB.');
                            e.target.value = '';
                            if (preview) preview.style.display = 'none';
                            return;
                        }
                        
                        // Validate file type
                        const allowedTypes = ['application/pdf', 'application/msword', 
                                            'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
                                            'image/jpeg', 'image/jpg', 'image/png', 'image/gif'];
                        const allowedExtensions = ['pdf', 'doc', 'docx', 'jpg', 'jpeg', 'png', 'gif'];
                        const fileExtension = file.name.split('.').pop().toLowerCase();
                        
                        if (!allowedTypes.includes(file.type) && !allowedExtensions.includes(fileExtension)) {
                            alert('Invalid file type. Please upload a PDF, Word document (DOC/DOCX), or image file.');
                            e.target.value = '';
                            if (preview) preview.style.display = 'none';
                            return;
                        }
                        
                        if (fileName) fileName.textContent = file.name;
                        if (fileSize) fileSize.textContent = '(' + (file.size / 1024 / 1024).toFixed(2) + ' MB)';
                        if (preview) preview.style.display = 'block';
                    } else {
                        if (preview) preview.style.display = 'none';
                    }
                });
            }
        }

        // File input previews
        document.addEventListener('DOMContentLoaded', function() {
            setupFileInputPreview('medical_record', 'medicalRecordPreview', 'medicalRecordFileName', 'medicalRecordFileSize');
            setupFileInputPreview('medical_prescription', 'medicalPrescriptionPreview', 'medicalPrescriptionFileName', 'medicalPrescriptionFileSize');
        });

        // Close modals when clicking outside
        document.addEventListener('DOMContentLoaded', function() {
            document.querySelectorAll('.modal-overlay').forEach(modal => {
                modal.addEventListener('click', function(e) {
                    if (e.target === this) {
                        this.classList.remove('show');
                        // Reset forms when closing
                        if (this.id === 'uploadModal') {
                            closeUploadModal();
                        } else if (this.id === 'notesModal') {
                            closeNotesModal();
                        } else if (this.id === 'rejectModal') {
                            closeRejectModal();
                        } else if (this.id === 'rescheduleModal') {
                            closeRescheduleModal();
                        }
                    }
                });
            });
        });

        // Initialize Pie Chart
        function initializeChart() {
            const canvas = document.getElementById('appointmentChart');
            if (!canvas) return;
            const ctx = canvas.getContext('2d');

            const chartLabels = <?php echo json_encode($chart_pie_labels, 15, 512) ?>;
            const chartData = <?php echo json_encode($chart_pie_data, 15, 512) ?>;
            const chartColors = <?php echo json_encode($chart_pie_colors, 15, 512) ?>;

            if (!chartLabels.length || !chartData.length) {
                return;
            }

            // Check if mobile device
            const isMobile = window.innerWidth <= 768;
            const isSmallMobile = window.innerWidth <= 480;

            const chart = new Chart(ctx, {
                type: 'pie',
                data: {
                    labels: chartLabels,
                    datasets: [{
                        data: chartData,
                        backgroundColor: chartColors,
                        borderColor: '#ffffff',
                        borderWidth: isMobile ? 1 : 2,
                        hoverBorderWidth: isMobile ? 2 : 4
                    }]
                },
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
                                padding: isMobile ? 15 : 20,
                                font: {
                                    size: isSmallMobile ? 12 : (isMobile ? 14 : 16),
                                    weight: 'bold'
                                },
                                generateLabels: function(chart) {
                                    const data = chart.data;
                                    if (data.labels.length && data.datasets.length) {
                                        return data.labels.map(function(label, i) {
                                            const dataset = data.datasets[0];
                                            const value = dataset.data[i];
                                            return {
                                                text: `${label}: ${value}`,
                                                fillStyle: dataset.backgroundColor[i],
                                                strokeStyle: dataset.backgroundColor[i],
                                                lineWidth: 0,
                                                pointStyle: 'circle',
                                                hidden: false,
                                                index: i
                                            };
                                        });
                                    }
                                    return [];
                                }
                            }
                        },
                        tooltip: {
                            enabled: true,
                            mode: 'nearest',
                            intersect: false,
                            callbacks: {
                                label: function(context) {
                                    const label = context.label || '';
                                    const value = context.parsed || 0;
                                    const total = context.dataset.data.reduce((a, b) => a + b, 0);
                                    const percentage = total > 0 ? ((value / total) * 100).toFixed(1) : 0;
                                    return `${label}: ${value} (${percentage}%)`;
                                }
                            }
                        }
                    },
                    interaction: {
                        mode: 'nearest',
                        intersect: false,
                        axis: 'xy'
                    },
                    animation: {
                        animateRotate: true,
                        animateScale: true,
                        duration: 1000
                    },
                    layout: {
                        padding: {
                            top: isMobile ? 10 : 20,
                            bottom: isMobile ? 10 : 20,
                            left: isMobile ? 10 : 20,
                            right: isMobile ? 10 : 20
                        }
                    }
                }
            });

            // Handle window resize for responsive chart
            window.addEventListener('resize', function() {
                chart.resize();
            });
        }

        // Initialize chart when page loads
        document.addEventListener('DOMContentLoaded', function() {
            initializeChart();
            initializePatientProfileImages();
        });

        // Initialize patient profile images
        function initializePatientProfileImages() {
            const patientImages = document.querySelectorAll('.patient-profile-image');
            
            patientImages.forEach(img => {
                // Add loading state
                img.addEventListener('load', function() {
                    this.classList.add('loaded');
                });
                
                // Handle image load error
                img.addEventListener('error', function() {
                    this.classList.add('error');
                    // Show initials fallback
                    const initials = this.parentElement.querySelector('.patient-initials');
                    if (initials) {
                        initials.style.display = 'flex';
                    }
                });
                
                // If image is already loaded (cached), show it immediately
                if (img.complete && img.naturalHeight !== 0) {
                    img.classList.add('loaded');
                }
            });
        }

        // Auto-refresh page every 30 seconds to get latest appointments
        setInterval(function() {
            // Only refresh if no forms are being filled
            if (!document.querySelector('form:focus')) {
                location.reload();
            }
        }, 30000);


    </script>
</body>
</html>

<?php /**PATH C:\xampp\htdocs\testingdsd\hospital-system\resources\views/doctor/doctors-appointment.blade.php ENDPATH**/ ?>