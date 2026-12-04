<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">

    <title>Notifications - LLCC3rd</title>

    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@300;400;500;700&display=swap" rel="stylesheet">

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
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

        .logo i {
            color: #ffd700;
        }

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
            max-width: 800px;
            margin: 0 auto;
            padding: 40px 20px;
        }

        .page-header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 30px;
            border-radius: 20px;
            margin-bottom: 30px;
            position: relative;
            overflow: hidden;
        }

        .page-header::before {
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

        .page-title {
            font-size: 28px;
            font-weight: 700;
            margin-bottom: 10px;
            position: relative;
            z-index: 2;
        }

        .page-subtitle {
            font-size: 16px;
            opacity: 0.9;
            position: relative;
            z-index: 2;
        }

        .notification-actions {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
            gap: 15px;
        }

        .notification-count {
            background: white;
            padding: 10px 20px;
            border-radius: 15px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
            font-weight: 600;
            color: #333;
        }

        .mark-all-read-btn {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border: none;
            padding: 10px 20px;
            border-radius: 15px;
            cursor: pointer;
            font-weight: 600;
            transition: all 0.3s ease;
        }

        .mark-all-read-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(102, 126, 234, 0.4);
        }

        .notification-item {
            background: white;
            border-radius: 15px;
            padding: 20px;
            margin-bottom: 15px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
            transition: all 0.3s ease;
            border-left: 4px solid #667eea;
            position: relative;
            cursor: pointer;
        }

        .notification-item.unread {
            border-left-color: #ff6b6b;
            background: linear-gradient(135deg, rgba(255, 107, 107, 0.05) 0%, rgba(255, 255, 255, 1) 100%);
            animation: subtlePulse 3s ease-in-out infinite;
        }

        .notification-item.unread .notification-title {
            font-weight: 700;
        }

        .notification-item:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.15);
        }

        .notification-header {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            margin-bottom: 10px;
        }

        .notification-title {
            font-size: 16px;
            font-weight: 600;
            color: #333;
            margin-bottom: 5px;
        }

        .notification-time {
            font-size: 12px;
            color: #666;
            font-weight: 500;
        }

        .notification-content {
            color: #555;
            line-height: 1.5;
            margin-bottom: 15px;
            display: none;
        }

        .notification-details {
            background: rgba(102, 126, 234, 0.05);
            padding: 12px;
            border-radius: 10px;
            margin-bottom: 15px;
            display: none;
        }

        .modal-overlay {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.7);
            backdrop-filter: blur(10px);
            display: none;
            justify-content: center;
            align-items: center;
            z-index: 10000;
            animation: fadeIn 0.3s ease;
            padding: 20px;
            box-sizing: border-box;
        }

        .modal-content {
            background: linear-gradient(135deg, #ffffff 0%, #f8fafc 100%);
            border-radius: 20px;
            padding: 0;
            max-width: 500px;
            width: 100%;
            max-height: 80vh;
            overflow: hidden;
            box-shadow: 0 25px 80px rgba(0, 0, 0, 0.3);
            position: relative;
            animation: modalSlideIn 0.4s cubic-bezier(0.34, 1.56, 0.64, 1);
            border: 1px solid rgba(255, 255, 255, 0.2);
        }

        .modal-content::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 4px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        }

        .modal-content::after {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: linear-gradient(135deg, rgba(102, 126, 234, 0.02) 0%, rgba(118, 75, 162, 0.02) 100%);
            pointer-events: none;
            z-index: 1;
        }

        @keyframes fadeIn {
            from { opacity: 0; }
            to { opacity: 1; }
        }

        @keyframes modalSlideIn {
            from {
                opacity: 0;
                transform: translateY(-60px) scale(0.85);
            }
            to {
                opacity: 1;
                transform: translateY(0) scale(1);
            }
        }

        .modal-header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 20px 25px;
            position: relative;
            overflow: hidden;
            border-radius: 20px 20px 0 0;
        }

        .modal-header::before {
            content: '';
            position: absolute;
            top: -50%;
            right: -50%;
            width: 200%;
            height: 200%;
            background: radial-gradient(circle, rgba(255,255,255,0.1) 0%, transparent 70%);
            animation: float 6s ease-in-out infinite;
        }

        .modal-title {
            font-size: 20px;
            font-weight: 700;
            margin: 0;
            position: relative;
            z-index: 2;
            display: flex;
            align-items: center;
            gap: 10px;
            line-height: 1.3;
        }

        .modal-title i {
            font-size: 18px;
            opacity: 0.9;
        }

        .modal-close {
            background: rgba(255, 255, 255, 0.2);
            border: none;
            color: white;
            cursor: pointer;
            padding: 8px;
            border-radius: 50%;
            transition: all 0.3s ease;
            width: 40px;
            height: 40px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 18px;
            position: relative;
            z-index: 2;
            backdrop-filter: blur(10px);
        }

        .modal-close:hover {
            background: rgba(255, 255, 255, 0.3);
            transform: scale(1.1);
        }

        .modal-body {
            padding: 25px;
            color: #4a5568;
            line-height: 1.6;
            position: relative;
            z-index: 2;
            max-height: 60vh;
            overflow-y: auto;
        }

        .modal-body::-webkit-scrollbar {
            width: 6px;
        }

        .modal-body::-webkit-scrollbar-track {
            background: rgba(102, 126, 234, 0.1);
            border-radius: 3px;
        }

        .modal-body::-webkit-scrollbar-thumb {
            background: rgba(102, 126, 234, 0.3);
            border-radius: 3px;
        }

        .modal-body::-webkit-scrollbar-thumb:hover {
            background: rgba(102, 126, 234, 0.5);
        }

        .modal-time {
            background: rgba(102, 126, 234, 0.08);
            padding: 10px 14px;
            border-radius: 10px;
            margin-bottom: 15px;
            font-size: 13px;
            color: #667eea;
            font-weight: 500;
            display: flex;
            align-items: center;
            gap: 6px;
            border: 1px solid rgba(102, 126, 234, 0.15);
        }

        .modal-time i {
            font-size: 16px;
        }

        .modal-message {
            font-size: 15px;
            line-height: 1.5;
            margin-bottom: 20px;
            color: #2d3748;
            background: rgba(102, 126, 234, 0.03);
            padding: 15px;
            border-radius: 12px;
            border-left: 3px solid #667eea;
        }

        .modal-details {
            background: linear-gradient(135deg, rgba(102, 126, 234, 0.05) 0%, rgba(118, 75, 162, 0.05) 100%);
            padding: 15px;
            border-radius: 12px;
            margin-bottom: 20px;
            border: 1px solid rgba(102, 126, 234, 0.1);
        }

        .modal-detail-row {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 10px;
            font-size: 14px;
            padding: 6px 0;
            border-bottom: 1px solid rgba(102, 126, 234, 0.1);
        }

        .modal-detail-row:last-child {
            border-bottom: none;
            margin-bottom: 0;
        }

        .modal-detail-label {
            font-weight: 600;
            color: #2d3748;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .modal-detail-label::before {
            content: '';
            width: 6px;
            height: 6px;
            background: #667eea;
            border-radius: 50%;
        }

        .modal-detail-value {
            color: #4a5568;
            font-weight: 500;
        }

       .modal-actions {
    display: grid !important;
    grid-template-columns: repeat(2, minmax(0, 1fr));
    gap: 10px;
    width: 100%;
    padding: 15px;
    box-sizing: border-box;
    justify-content: center;
    align-items: center;
}

        .unread-indicator {
            color: #ff6b6b;
            font-size: 8px;
            animation: pulse 2s infinite;
        }

        @keyframes pulse {
            0% { opacity: 1; }
            50% { opacity: 0.5; }
            100% { opacity: 1; }
        }

        @keyframes subtlePulse {
            0%, 100% {
                box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
            }
            50% {
                box-shadow: 0 6px 20px rgba(255, 107, 107, 0.2);
            }
        }

        .detail-row {
            display: flex;
            justify-content: space-between;
            margin-bottom: 5px;
            font-size: 14px;
        }

        .detail-label {
            font-weight: 600;
            color: #333;
        }

        .detail-value {
            color: #666;
        }

        .notification-actions-buttons {
            display: flex;
            gap: 10px;
        }

        .btn {
            padding: 12px 20px;
            border: none;
            border-radius: 12px;
            font-size: 14px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            font-family: 'Roboto', sans-serif;
            min-width: 120px;
            justify-content: center;
            position: relative;
            overflow: hidden;
        }

        .btn::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255,255,255,0.2), transparent);
            transition: left 0.5s;
        }

        .btn:hover::before {
            left: 100%;
        }

        .btn-primary {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            box-shadow: 0 4px 15px rgba(102, 126, 234, 0.3);
        }

        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(102, 126, 234, 0.4);
        }

        .btn-secondary {
            background: linear-gradient(135deg, #e2e8f0 0%, #cbd5e0 100%);
            color: #4a5568;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
        }

        .btn-secondary:hover {
            background: linear-gradient(135deg, #cbd5e0 0%, #a0aec0 100%);
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.15);
        }

        .btn-success {
            background: linear-gradient(135deg, #68d391 0%, #48bb78 100%);
            color: white;
            box-shadow: 0 4px 15px rgba(104, 211, 145, 0.3);
        }

        .btn-success:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(104, 211, 145, 0.4);
        }

        .empty-state {
            text-align: center;
            padding: 60px 20px;
            color: #666;
            background: white;
            border-radius: 20px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
        }

        .empty-state i {
            font-size: 64px;
            margin-bottom: 20px;
            opacity: 0.3;
            color: #667eea;
        }

        .empty-state h3 {
            margin-bottom: 10px;
            color: #333;
            font-size: 24px;
        }

        .empty-state p {
            font-size: 16px;
            opacity: 0.7;
            margin-bottom: 30px;
        }

        .status-badge {
            padding: 4px 12px;
            border-radius: 12px;
            font-size: 11px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .status-pending {
            background: linear-gradient(135deg, #f6ad55 0%, #ed8936 100%);
            color: white;
        }

        .status-confirmed {
            background: linear-gradient(135deg, #68d391 0%, #48bb78 100%);
            color: white;
        }

        .status-completed {
            background: linear-gradient(135deg, #4299e1 0%, #3182ce 100%);
            color: white;
        }

        .status-cancelled {
            background: linear-gradient(135deg, #f56565 0%, #e53e3e 100%);
            color: white;
        }

        .status-rescheduled {
            background: linear-gradient(135deg, #9f7aea 0%, #805ad5 100%);
            color: white;
        }

        @media (max-width: 768px) {
            .header-content {
                flex-direction: column;
                gap: 15px;
            }

            .page-title {
                font-size: 24px;
            }

            .page-subtitle {
                font-size: 14px;
            }

            .notification-actions {
                flex-direction: column;
                align-items: stretch;
            }

            .notification-header {
                flex-direction: column;
                gap: 10px;
            }

            .notification-actions-buttons {
                flex-direction: column;
            }

            .btn {
                width: 100%;
                justify-content: center;
            }

            .detail-row {
                flex-direction: column;
                gap: 5px;
            }

            .main-content {
                padding: 20px 15px;
            }

            .modal-overlay {
                padding: 10px;
            }

            .modal-content {
                width: 100%;
                max-height: 85vh;
                border-radius: 16px;
            }

            .modal-header {
                padding: 15px 20px;
                border-radius: 16px 16px 0 0;
            }

            .modal-title {
                font-size: 16px;
                gap: 8px;
            }

            .modal-title i {
                font-size: 16px;
            }

            .modal-body {
                padding: 15px 20px;
                max-height: 55vh;
            }

            .modal-time {
                padding: 8px 12px;
                font-size: 12px;
                margin-bottom: 12px;
            }

            .modal-message {
                padding: 12px;
                font-size: 14px;
                margin-bottom: 15px;
            }

            .modal-details {
                padding: 12px;
                margin-bottom: 15px;
            }

            .modal-detail-row {
                flex-direction: column;
                gap: 4px;
                margin-bottom: 8px;
                align-items: flex-start;
                font-size: 13px;
            }

            .modal-detail-label::before {
                width: 3px;
                height: 3px;
            }

            .modal-actions {
                flex-direction: column;
                padding: 12px 20px 15px;
                gap: 8px;
            }

            .modal-actions .btn {
                width: 100%;
                justify-content: center;
                padding: 12px 16px;
                font-size: 14px;
            }
        }

        @keyframes slideInDown {
            from {
                opacity: 0;
                transform: translateY(-20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @keyframes slideInRight {
            from {
                opacity: 0;
                transform: translateX(100%);
            }
            to {
                opacity: 1;
                transform: translateX(0);
            }
        }

        
@keyframes slideOutRight {
    from {
        opacity: 1;
        transform: translateX(0);
    }
    to {
        opacity: 0;
        transform: translateX(100%);
    }
}

/* MODAL BUTTON LAYOUT */
.modal-actions {
    display: grid !important;
    grid-template-columns: repeat(2, minmax(0, 1fr));
    gap: 10px;
    width: 100%;
    padding: 15px;
    box-sizing: border-box;
    align-items: center;
}

#rescheduleActions {
    grid-column: 1 / -1;
    display: none;
    grid-template-columns: repeat(2, minmax(0, 1fr));
    gap: 10px;
    width: 100%;
    box-sizing: border-box;
}

#rescheduleActions button,
#modalViewDetails,
.modal-actions > button {
    width: 100%;
    min-width: 0;
    margin: 0;
    box-sizing: border-box;
}
#rejectRescheduleBtn {
    background: linear-gradient(135deg, #f56565 0%, #e53e3e 100%);
    color: white;
    box-shadow: 0 4px 15px rgba(245, 101, 101, 0.3);
}

#rejectRescheduleBtn:hover {
    background: linear-gradient(135deg, #e53e3e 0%, #c53030 100%);
    transform: translateY(-2px);
    box-shadow: 0 8px 25px rgba(245, 101, 101, 0.4);
}
#notificationModal .modal-actions > button {
    background: linear-gradient(135deg, #4299e1 0%, #3182ce 100%);
    color: white;
    box-shadow: 0 4px 15px rgba(66, 153, 225, 0.3);
}

#notificationModal .modal-actions > button:hover {
    background: linear-gradient(135deg, #3182ce 0%, #2b6cb0 100%);
    transform: translateY(-2px);
}
    </style>
</head>

<body>

    <main class="main-content">

        <div class="page-header">
            <h1 class="page-title">
                <i class="fas fa-bell"></i> Notifications
            </h1>

            <p class="page-subtitle">
                Stay updated with your appointment status and important updates
            </p>
        </div>

        
        <?php if(session('success')): ?>
            <div style="background: #d4edda; color: #155724; padding: 15px; border-radius: 10px; margin-bottom: 20px; border: 1px solid #c3e6cb;">
                <?php echo e(session('success')); ?>

            </div>
        <?php endif; ?>

        <?php if(session('error')): ?>
            <div style="background: #f8d7da; color: #721c24; padding: 15px; border-radius: 10px; margin-bottom: 20px; border: 1px solid #f5c6cb;">
                <?php echo e(session('error')); ?>

            </div>
        <?php endif; ?>

        
        <div class="notification-actions">

            <div class="notification-count">
                <i class="fas fa-bell"></i>

                <span id="unreadCount"><?php echo e($unread_count); ?></span>
                unread notification<span id="unreadPlural"><?php echo e($unread_count != 1 ? 's' : ''); ?></span>
            </div>

            <?php if($unread_count > 0): ?>
                <form method="POST"
                      action="<?php echo e(route('patient.notifications.mark-all-read')); ?>"
                      style="display: inline;">

                    <?php echo csrf_field(); ?>

                    <button type="submit"
                            name="mark_all_read"
                            class="mark-all-read-btn">

                        <i class="fas fa-check-double"></i>
                        Mark All as Read

                    </button>
                </form>
            <?php endif; ?>

        </div>

        
        <?php if($notifications->isEmpty()): ?>

            <div class="empty-state">

                <i class="fas fa-bell-slash"></i>

                <h3>No Notifications</h3>

                <p>
                    You don't have any notifications yet.
                    You'll receive updates here when your appointment status changes.
                </p>

            </div>

        <?php else: ?>

            <?php $__currentLoopData = $notifications; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $notification): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>

                <div
                    class="notification-item <?php echo e(!$notification->is_read ? 'unread' : ''); ?>"
                    onclick="openNotificationModal(<?php echo e(Illuminate\Support\Js::from($notification)); ?>)"
                    data-notification-id="<?php echo e($notification->id); ?>">

                    <div class="notification-header">

                        <div>

                            <div class="notification-title">
                                <?php echo e($notification->title); ?>

                            </div>

                            <div class="notification-time">
                                <i class="fas fa-clock"></i>

                                <?php echo e(\Carbon\Carbon::parse($notification->created_at)->format('M j, Y g:i A')); ?>

                            </div>

                        </div>

                        <?php if(!$notification->is_read): ?>

                            <div class="unread-indicator">
                                <i class="fas fa-circle"></i>
                            </div>

                        <?php endif; ?>

                    </div>

                </div>

            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

        <?php endif; ?>

    </main>

    
    <div class="modal-overlay" id="notificationModal">

        <div class="modal-content">

            <div class="modal-header">

                <h3 class="modal-title" id="modalTitle">

                    <i class="fas fa-bell"></i>

                    <span id="modalTitleText"></span>

                </h3>

                <button class="modal-close" onclick="closeNotificationModal()">

                    <i class="fas fa-times"></i>

                </button>

            </div>

            <div class="modal-body">

                <div class="modal-time" id="modalTime">

                    <i class="fas fa-clock"></i>

                    <span></span>

                </div>

                <div class="modal-message" id="modalMessage"></div>

                <div class="modal-details" id="modalDetails" style="display: none;">

                    <div class="modal-detail-row">

                        <span class="modal-detail-label">Appointment Type:</span>

                        <span class="modal-detail-value" id="modalAppointmentType"></span>

                    </div>

                    <div class="modal-detail-row">

                        <span class="modal-detail-label">Date:</span>

                        <span class="modal-detail-value" id="modalAppointmentDate"></span>

                    </div>

                    <div class="modal-detail-row">

                        <span class="modal-detail-label">Time:</span>

                        <span class="modal-detail-value" id="modalAppointmentTime"></span>

                    </div>

                    <div class="modal-detail-row">

                        <span class="modal-detail-label">Doctor:</span>

                        <span class="modal-detail-value" id="modalDoctorName"></span>

                    </div>

                    <div class="modal-detail-row">

                        <span class="modal-detail-label">Status:</span>

                        <span class="modal-detail-value" id="modalAppointmentStatus"></span>

                    </div>

                </div>

            </div>

            <div class="modal-actions">
<div id="rescheduleActions" style="display: none; gap: 10px;">

    <button type="button"
            class="btn btn-success"
            id="acceptRescheduleBtn"
            onclick="acceptReschedule()">
        <i class="fas fa-check"></i>
        Accept
    </button>

    <button type="button"
            class="btn btn-secondary"
            id="rejectRescheduleBtn"
            onclick="rejectReschedule()">
        <i class="fas fa-times"></i>
        Decline
    </button>

</div>
                <a href="<?php echo e(route('patient.appointment-status')); ?>"
                   class="btn btn-primary"
                   id="modalViewDetails"
                   style="display: none;">

                    <i class="fas fa-eye"></i>
                    View Details

                </a>

                <button class="btn btn-secondary" onclick="closeNotificationModal()">

                    <i class="fas fa-times"></i>
                    Close

                </button>

            </div>

        </div>

    </div>

    <?php echo $__env->make('patients.bottom_nav', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

    
<form id="acceptRescheduleForm"
      method="POST"
      action="<?php echo e(route('patient.appointment.approve-reschedule')); ?>"
      style="display: none;">

    <?php echo csrf_field(); ?>

    <input type="hidden"
           name="request_id"
           id="acceptRequestId">

</form>


<form id="rejectRescheduleForm"
      method="POST"
      action="<?php echo e(route('patient.appointment.reject-reschedule')); ?>"
      style="display: none;">

    <?php echo csrf_field(); ?>

    <input type="hidden"
           name="request_id"
           id="rejectRequestId">

    <input type="hidden"
           name="rejection_reason"
           id="rejectReason">

</form>


    <script>
        const csrfToken = document.querySelector(
            'meta[name="csrf-token"]'
        ).content;

        const markReadUrl = <?php echo json_encode(route('patient.notifications.mark-read'), 15, 512) ?>;

        const unreadCountUrl = <?php echo json_encode(route('patient.notifications.unread-count'), 15, 512) ?>;

        const newNotificationsUrl = <?php echo json_encode(route('patient.notifications.new'), 15, 512) ?>;

        let lastNotificationId = <?php echo e((int) $lastNotificationId); ?>;

        let isPolling = true;

        let pollingInterval = null;


        /**
         * Open notification modal.
         */
        function openNotificationModal(notification) {

            document.getElementById('modalTitleText').textContent =
                notification.title || '';

           const rescheduleActions = document.getElementById('rescheduleActions');

if (
    notification.type === 'appointment_reschedule_request' &&
    notification.reschedule_request_id
) {
    rescheduleActions.style.display = 'flex';

    document.getElementById('acceptRequestId').value =
        notification.reschedule_request_id;

    document.getElementById('rejectRequestId').value =
        notification.reschedule_request_id;

} else {
    rescheduleActions.style.display = 'none';
}

            document.getElementById('modalTime')
                .querySelector('span').textContent =
                new Date(notification.created_at).toLocaleString();

            document.getElementById('modalMessage').textContent =
                notification.message || '';

            const modalDetails = document.getElementById('modalDetails');

            const viewDetails = document.getElementById('modalViewDetails');

            if (notification.appointment_id) {

                modalDetails.style.display = 'block';

                viewDetails.style.display = 'inline-flex';

                document.getElementById('modalAppointmentType').textContent =
                    notification.appointment_type
                        ? notification.appointment_type
                            .replace(/_/g, ' ')
                            .replace(/\b\w/g, l => l.toUpperCase())
                        : 'N/A';

                document.getElementById('modalAppointmentDate').textContent =
                    notification.appointment_date
                        ? new Date(
                            notification.appointment_date + 'T00:00:00'
                        ).toLocaleDateString()
                        : 'N/A';

                document.getElementById('modalAppointmentTime').textContent =
                    notification.appointment_time
                        ? new Date(
                            '2000-01-01T' + notification.appointment_time
                        ).toLocaleTimeString([], {
                            hour: '2-digit',
                            minute: '2-digit'
                        })
                        : 'N/A';

                document.getElementById('modalDoctorName').textContent =
                    notification.doctor_first_name &&
                    notification.doctor_last_name
                        ? 'Dr. ' +
                          notification.doctor_first_name + ' ' +
                          notification.doctor_last_name
                        : 'N/A';

                const statusElement = document.getElementById(
                    'modalAppointmentStatus'
                );

                if (notification.appointment_status) {

                    const status = String(
                        notification.appointment_status
                    ).toLowerCase();

                    const allowedStatuses = [
                        'pending',
                        'confirmed',
                        'completed',
                        'cancelled',
                        'rescheduled'
                    ];

                    const badge = document.createElement('span');

                    badge.className = 'status-badge status-' +
                        (allowedStatuses.includes(status) ? status : 'pending');

                    badge.textContent = status.charAt(0).toUpperCase() +
                        status.slice(1);

                    statusElement.replaceChildren(badge);

                } else {

                    statusElement.textContent = 'N/A';

                }

            } else {

                modalDetails.style.display = 'none';

                viewDetails.style.display = 'none';

            }

            document.getElementById('notificationModal').style.display = 'flex';

            if (Number(notification.is_read) === 0) {

                markNotificationAsRead(notification.id);

            }

        }


        /**
         * Close notification modal.
         */
        function closeNotificationModal() {

            document.getElementById('notificationModal').style.display = 'none';

        }
        /**
 * Accept doctor's reschedule request.
 */
function acceptReschedule() {

    const requestId = document.getElementById('acceptRequestId').value;

    if (!requestId) {
        alert('Reschedule request not found.');
        return;
    }

    if (confirm('Are you sure you want to accept this new appointment schedule?')) {

        document.getElementById('acceptRescheduleForm').submit();

    }
}


/**
 * Reject doctor's reschedule request.
 */
function rejectReschedule() {

    const requestId = document.getElementById('rejectRequestId').value;

    if (!requestId) {
        alert('Reschedule request not found.');
        return;
    }

    const reason = prompt('Please enter your reason for declining this reschedule request:');

    if (reason === null) {
        return;
    }

    if (reason.trim() === '') {
        alert('Please provide a rejection reason.');
        return;
    }

    document.getElementById('rejectReason').value = reason.trim();

    document.getElementById('rejectRescheduleForm').submit();

}


        /**
         * Mark one notification as read.
         */
        function markNotificationAsRead(notificationId) {

            fetch(markReadUrl, {

                method: 'POST',

                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': csrfToken
                },

                body: JSON.stringify({
                    notification_id: notificationId
                })

            })

            .then(response => {

                if (!response.ok) {
                    throw new Error('Unable to update notification.');
                }

                return response.json();

            })

            .then(data => {

                if (data.success) {

                    const notificationItem = document.querySelector(
                        `[data-notification-id="${notificationId}"]`
                    );

                    if (notificationItem) {

                        notificationItem.classList.remove('unread');

                        const unreadIndicator =
                            notificationItem.querySelector('.unread-indicator');

                        if (unreadIndicator) {

                            unreadIndicator.remove();

                        }

                    }

                    updateUnreadCount();

                }

            })

            .catch(error => {

                console.error(
                    'Error marking notification as read:',
                    error
                );

            });

        }


        /**
         * Update unread count.
         */
        function updateUnreadCount() {

            fetch(unreadCountUrl, {

                headers: {
                    'Accept': 'application/json'
                }

            })

            .then(response => {

                if (!response.ok) {
                    throw new Error('Unable to get unread count.');
                }

                return response.json();

            })

            .then(data => {

                if (data.success) {

                    updateUnreadCountDisplay(data.count);

                }

            })

            .catch(error => {

                console.error(
                    'Error updating unread count:',
                    error
                );

            });

        }


        /**
         * Update unread count display.
         */
        function updateUnreadCountDisplay(count) {

            const countElement = document.getElementById('unreadCount');

            const pluralElement = document.getElementById('unreadPlural');

            if (countElement) {

                countElement.textContent = count;

            }

            if (pluralElement) {

                pluralElement.textContent = count != 1 ? 's' : '';

            }

            const markAllButton = document.querySelector(
                'button[name="mark_all_read"]'
            );

            if (markAllButton) {

                markAllButton.style.display =
                    count > 0 ? 'inline-block' : 'none';

            }

        }


        /**
         * Start real-time notification updates.
         */
        function startRealTimeUpdates() {

            if (pollingInterval) {

                clearInterval(pollingInterval);

            }

            pollingInterval = setInterval(function() {

                if (!isPolling || document.hidden) {

                    return;

                }

                fetch(
                    `${newNotificationsUrl}?last_id=${lastNotificationId}`,
                    {
                        headers: {
                            'Accept': 'application/json'
                        }
                    }
                )

                .then(response => {

                    if (!response.ok) {

                        throw new Error('Network response was not ok');

                    }

                    return response.json();

                })

                .then(data => {

                    if (!data.success) {

                        return;

                    }

                    if (typeof data.unread_count !== 'undefined') {

                        updateUnreadCountDisplay(data.unread_count);

                    }

                    if (
                        data.notifications &&
                        data.notifications.length > 0
                    ) {

                        lastNotificationId = Math.max(
                            lastNotificationId,
                            ...data.notifications.map(
                                n => parseInt(n.id, 10)
                            )
                        );

                        addNewNotifications(data.notifications);

                        showNewNotificationAlert(
                            data.notifications.length
                        );

                    }

                    if (data.last_id) {

                        lastNotificationId = Math.max(
                            lastNotificationId,
                            parseInt(data.last_id, 10)
                        );

                    }

                })

                .catch(error => {

                    console.error(
                        'Error fetching notifications:',
                        error
                    );

                });

            }, 5000);

        }


        /**
         * Add new notifications to the page.
         */
        function addNewNotifications(newNotifications) {

            const notificationsContainer = document.querySelector(
                '.main-content'
            );

            const existingItems = notificationsContainer.querySelectorAll(
                '.notification-item'
            );

            const existingIds = new Set(
                Array.from(existingItems).map(
                    item => String(item.dataset.notificationId)
                )
            );

            const emptyState = notificationsContainer.querySelector(
                '.empty-state'
            );

            if (emptyState && newNotifications.length > 0) {

                emptyState.remove();

            }

            newNotifications.forEach(notification => {

                if (existingIds.has(String(notification.id))) {

                    return;

                }

                const notificationHTML =
                    createNotificationHTML(notification);

                const firstNotification =
                    notificationsContainer.querySelector(
                        '.notification-item'
                    );

                if (firstNotification) {

                    firstNotification.insertAdjacentHTML(
                        'beforebegin',
                        notificationHTML
                    );

                } else {

                    const actions = notificationsContainer.querySelector(
                        '.notification-actions'
                    );

                    actions.insertAdjacentHTML(
                        'afterend',
                        notificationHTML
                    );

                }

            });

        }


        /**
         * Create notification HTML.
         */
        function createNotificationHTML(notification) {

            const isUnread = Number(notification.is_read) === 0;

            const unreadClass = isUnread ? 'unread' : '';

            const unreadIndicator = isUnread
                ? '<div class="unread-indicator"><i class="fas fa-circle"></i></div>'
                : '';

            const date = new Date(notification.created_at);

            const formattedDate = date.toLocaleDateString(
                'en-US',
                {
                    month: 'short',
                    day: 'numeric',
                    year: 'numeric'
                }
            );

            const formattedTime = date.toLocaleTimeString(
                'en-US',
                {
                    hour: '2-digit',
                    minute: '2-digit'
                }
            );

            const safeNotification = JSON.stringify(notification)
                .replace(/</g, '\\u003c')
                .replace(/>/g, '\\u003e')
                .replace(/&/g, '\\u0026')
                .replace(/\u2028/g, '\\u2028')
                .replace(/\u2029/g, '\\u2029');

            const notificationData = escapeHtml(safeNotification);

            const title = escapeHtml(notification.title || '');

            return `
                <div
                    class="notification-item ${unreadClass}"
                    onclick="openNotificationModal(JSON.parse(this.dataset.notification))"
                    data-notification-id="${escapeHtml(String(notification.id))}"
                    data-notification="${notificationData}"
                    style="animation: slideInDown 0.5s ease;">

                    <div class="notification-header">

                        <div>

                            <div class="notification-title">
                                ${title}
                            </div>

                            <div class="notification-time">
                                <i class="fas fa-clock"></i>
                                ${formattedDate} ${formattedTime}
                            </div>

                        </div>

                        ${unreadIndicator}

                    </div>

                </div>
            `;

        }


        /**
         * Escape HTML.
         */
        function escapeHtml(text) {

            const div = document.createElement('div');

            div.textContent = String(text ?? '');

            return div.innerHTML;

        }


        /**
         * Show new notification alert.
         */
        function showNewNotificationAlert(count) {

            const alert = document.createElement('div');

            alert.className = 'new-notification-alert';

            alert.style.cssText = `
                position: fixed;
                top: 20px;
                right: 20px;
                background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
                color: white;
                padding: 15px 20px;
                border-radius: 12px;
                box-shadow: 0 8px 25px rgba(102, 126, 234, 0.4);
                z-index: 10001;
                animation: slideInRight 0.5s ease;
                display: flex;
                align-items: center;
                gap: 10px;
                font-weight: 600;
            `;

            const icon = document.createElement('i');

            icon.className = 'fas fa-bell';

            const message = document.createElement('span');

            message.textContent =
                `${count} new notification${count != 1 ? 's' : ''} received!`;

            alert.append(icon, message);

            document.body.appendChild(alert);

            setTimeout(() => {

                alert.style.animation = 'slideOutRight 0.5s ease';

                setTimeout(() => {

                    alert.remove();

                }, 500);

            }, 3000);

        }


        /**
         * Close modal when clicking outside.
         */
        document.getElementById('notificationModal')
            .addEventListener('click', function(e) {

                if (e.target === this) {

                    closeNotificationModal();

                }

            });


        /**
         * Close modal with Escape key.
         */
        document.addEventListener('keydown', function(e) {

            if (e.key === 'Escape') {

                closeNotificationModal();

            }

        });


        /**
         * Start polling after page loads.
         */
        document.addEventListener('DOMContentLoaded', function() {

            setTimeout(function() {

                startRealTimeUpdates();

            }, 1000);


            document.addEventListener('visibilitychange', function() {

                if (document.hidden) {

                    if (pollingInterval) {

                        clearInterval(pollingInterval);

                    }

                    pollingInterval = setInterval(function() {

                        if (!isPolling) {

                            return;

                        }

                        fetch(
                            `${newNotificationsUrl}?last_id=${lastNotificationId}`,
                            {
                                headers: {
                                    'Accept': 'application/json'
                                }
                            }
                        )

                        .then(response => response.json())

                        .then(data => {

                            if (
                                data.success &&
                                typeof data.unread_count !== 'undefined'
                            ) {

                                updateUnreadCountDisplay(
                                    data.unread_count
                                );

                            }

                        })

                        .catch(error => {

                            console.error('Error:', error);

                        });

                    }, 30000);

                } else {

                    startRealTimeUpdates();

                }

            });


            window.addEventListener('beforeunload', function() {

                isPolling = false;

                if (pollingInterval) {

                    clearInterval(pollingInterval);

                }

            });

        });

    </script>

</body>
</html><?php /**PATH C:\xampp\htdocs\PINAKA FINAL SA IT ELECT\hospital-system\resources\views/patients/notifications.blade.php ENDPATH**/ ?>