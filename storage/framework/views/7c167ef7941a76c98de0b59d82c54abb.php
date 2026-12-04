<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Completed Appointments - LLCC3rd Healthcare</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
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

        .appointments-body {
            padding: 0;
        }

        .appointment-card {
            border-bottom: 1px solid #e8eaed;
            padding: 30px;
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
            margin-bottom: 25px;
            flex-wrap: wrap;
            gap: 15px;
        }

        .patient-info {
            display: flex;
            align-items: center;
            gap: 20px;
            flex: 1;
        }

        .patient-avatar {
            width: 80px;
            height: 80px;
            background: linear-gradient(135deg, #73ADFF 0%, #5a8fd8 100%);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 24px;
            font-weight: 600;
            overflow: hidden;
            position: relative;
            flex-shrink: 0;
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

        .patient-profile-image.error {
            display: none;
        }

        .patient-initials {
            font-size: 24px;
            font-weight: 600;
            color: white;
            display: none;
        }

        .patient-profile-image.error + .patient-initials {
            display: flex;
        }

        .patient-details {
            flex: 1;
        }

        .patient-details h3 {
            font-size: 22px;
            font-weight: 600;
            color: #333;
            margin-bottom: 8px;
        }

        .patient-details p {
            color: #666;
            font-size: 14px;
            margin-bottom: 5px;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .status-badge {
            padding: 8px 16px;
            border-radius: 20px;
            font-size: 14px;
            font-weight: 600;
            display: flex;
            align-items: center;
            gap: 8px;
            background: rgba(23, 162, 184, 0.1);
            color: #17a2b8;
        }

        .appointment-details {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 20px;
            margin-bottom: 25px;
        }

        .detail-item {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 15px;
            background: #f8f9fa;
            border-radius: 10px;
            border-left: 3px solid #73ADFF;
        }

        .detail-item i {
            color: #73ADFF;
            font-size: 18px;
            width: 24px;
        }

        .detail-text {
            font-size: 14px;
            color: #333;
        }

        .detail-text strong {
            color: #333;
            display: block;
            margin-bottom: 3px;
        }

        .document-section {
            margin-top: 25px;
            padding: 20px;
            background: #f8f9ff;
            border-radius: 12px;
            border: 2px solid #e8eaed;
        }

        .document-section h4 {
            font-size: 18px;
            font-weight: 600;
            color: #333;
            margin-bottom: 15px;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .document-section h4 i {
            color: #73ADFF;
        }

        .document-preview {
            display: flex;
            flex-direction: column;
            gap: 15px;
        }

        .document-image {
            max-width: 100%;
            max-height: 500px;
            border-radius: 10px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
            object-fit: contain;
            background: white;
            padding: 10px;
        }

        .document-link {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            padding: 12px 20px;
            background: #73ADFF;
            color: white;
            text-decoration: none;
            border-radius: 8px;
            font-weight: 600;
            transition: all 0.3s ease;
            width: fit-content;
        }

        .document-link:hover {
            background: #5a8fd8;
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(115, 173, 255, 0.3);
        }

        .no-appointments {
            text-align: center;
            padding: 80px 20px;
            color: #666;
        }

        .no-appointments i {
            font-size: 80px;
            margin-bottom: 20px;
            opacity: 0.3;
            color: #73ADFF;
        }

        .no-appointments h3 {
            margin-bottom: 10px;
            color: #333;
            font-size: 24px;
        }

        .no-appointments p {
            font-size: 16px;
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

            .appointments-header {
                padding: 20px;
                flex-direction: column;
                gap: 15px;
                align-items: stretch;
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
                flex-direction: column;
                text-align: center;
            }

            .patient-avatar {
                width: 100px;
                height: 100px;
                margin: 0 auto;
            }

            .appointment-details {
                grid-template-columns: 1fr;
                gap: 10px;
            }

            .detail-item {
                padding: 12px;
            }

            .document-section {
                padding: 15px;
            }

            .document-image {
                max-height: 300px;
            }
        }

        @media (max-width: 480px) {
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

            .appointments-header {
                padding: 15px;
            }

            .appointments-header h2 {
                font-size: 18px;
            }

            .appointment-card {
                padding: 15px;
            }

            .patient-avatar {
                width: 80px;
                height: 80px;
            }

            .patient-details h3 {
                font-size: 18px;
            }

            .patient-details p {
                font-size: 12px;
            }

            .detail-item {
                padding: 10px;
            }

            .detail-text {
                font-size: 12px;
            }

            .document-section {
                padding: 12px;
            }

            .document-section h4 {
                font-size: 16px;
            }

            .document-image {
                max-height: 250px;
            }
        }
    </style>
</head>
<body>
    <button class="mobile-menu-toggle" onclick="toggleSidebar()">
        <i class="fas fa-bars"></i>
    </button>

    <div class="main-container">
        
        <?php echo $__env->make('doctor.sidebar-doctor', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

        
        <div class="main-content">
            <div class="header">
                <div class="header-content">
                    <h1><i class="fas fa-check-double"></i> Completed Appointments</h1>
                    <p>View all your completed appointments with patient details and documents</p>
                </div>
            </div>

            
            <div class="appointments-container">
                <div class="appointments-header">
                    <h2><i class="fas fa-list"></i> Completed Appointments</h2>
                    <span style="background: rgba(255, 255, 255, 0.2); padding: 5px 15px; border-radius: 20px; font-size: 14px;">
                        Total: <?php echo e($appointments->count()); ?>

                    </span>
                </div>

                <div class="appointments-body">
                    <?php $__empty_1 = true; $__currentLoopData = $appointments; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $appointment): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        <?php
                            $patientName = trim(
                                ($appointment->patient_first_name ?? '') . ' ' .
                                (!empty($appointment->patient_middle_name) ? $appointment->patient_middle_name . ' ' : '') .
                                ($appointment->patient_last_name ?? '')
                            );
                            $initials = strtoupper(
                                substr($appointment->patient_first_name ?? '', 0, 1) .
                                substr($appointment->patient_last_name ?? '', 0, 1)
                            );

                            $profilePicturePath = !empty($appointment->patient_profile_picture)
                                ? 'uploads/profile_pictures/' . $appointment->patient_profile_picture
                                : null;
                            $profilePictureExists = $profilePicturePath && file_exists(public_path($profilePicturePath));

                            $medicalRecordPath = !empty($appointment->medical_record)
                                ? 'uploads/appointment_documents/' . $appointment->medical_record
                                : null;
                            $medicalRecordExists = $medicalRecordPath && file_exists(public_path($medicalRecordPath));
                            $medicalRecordIsImage = $medicalRecordPath &&
                                in_array(strtolower(pathinfo($medicalRecordPath, PATHINFO_EXTENSION)), ['jpg', 'jpeg', 'png', 'gif']);

                            $prescriptionPath = !empty($appointment->medical_prescription)
                                ? 'uploads/appointment_documents/' . $appointment->medical_prescription
                                : null;
                            $prescriptionExists = $prescriptionPath && file_exists(public_path($prescriptionPath));
                            $prescriptionIsImage = $prescriptionPath &&
                                in_array(strtolower(pathinfo($prescriptionPath, PATHINFO_EXTENSION)), ['jpg', 'jpeg', 'png', 'gif']);
                        ?>

                        <div class="appointment-card">
                            <div class="appointment-header">
                                <div class="patient-info">
                                    <div class="patient-avatar">
                                        <?php if($profilePictureExists): ?>
                                            <img src="<?php echo e(asset($profilePicturePath)); ?>"
                                                 alt="<?php echo e($patientName); ?>"
                                                 class="patient-profile-image"
                                                 onload="this.classList.add('loaded')"
                                                 onerror="this.classList.add('error')">
                                        <?php endif; ?>
                                        <div class="patient-initials"><?php echo e($initials); ?></div>
                                    </div>
                                    <div class="patient-details">
                                        <h3><?php echo e($patientName); ?></h3>
                                        <p><i class="fas fa-envelope"></i> <?php echo e($appointment->patient_email); ?></p>
                                        <p>
                                            <i class="fas fa-birthday-cake"></i>
                                            <?php if(!empty($appointment->patient_birthdate)): ?>
                                                <?php echo e(\Carbon\Carbon::parse($appointment->patient_birthdate)->format('F j, Y')); ?>

                                                (<?php echo e(\Carbon\Carbon::parse($appointment->patient_birthdate)->age); ?> years old)
                                            <?php endif; ?>
                                        </p>
                                        <p><i class="fas fa-venus-mars"></i> <?php echo e($appointment->patient_gender); ?></p>
                                    </div>
                                </div>
                                <div class="status-badge">
                                    <i class="fas fa-check-double"></i>
                                    Completed
                                </div>
                            </div>

                            <div class="appointment-details">
                                <div class="detail-item">
                                    <i class="fas fa-calendar"></i>
                                    <div class="detail-text">
                                        <strong>Appointment Date:</strong>
                                        <?php echo e(\Carbon\Carbon::parse($appointment->appointment_date)->format('l, F j, Y')); ?>

                                    </div>
                                </div>
                                <div class="detail-item">
                                    <i class="fas fa-stethoscope"></i>
                                    <div class="detail-text">
                                        <strong>Appointment Type:</strong>
                                        <?php echo e(ucwords(str_replace('_', ' ', $appointment->appointment_type))); ?>

                                    </div>
                                </div>
                                <div class="detail-item">
                                    <i class="fas fa-clipboard-list"></i>
                                    <div class="detail-text">
                                        <strong>Reason:</strong>
                                        <?php echo e($appointment->reason); ?>

                                    </div>
                                </div>
                                <?php if(!empty($appointment->symptoms)): ?>
                                    <div class="detail-item">
                                        <i class="fas fa-thermometer-half"></i>
                                        <div class="detail-text">
                                            <strong>Symptoms:</strong>
                                            <?php echo e($appointment->symptoms); ?>

                                        </div>
                                    </div>
                                <?php endif; ?>
                                <?php if(!empty($appointment->notes)): ?>
                                    <div class="detail-item">
                                        <i class="fas fa-sticky-note"></i>
                                        <div class="detail-text">
                                            <strong>Notes:</strong>
                                            <?php echo nl2br(e($appointment->notes)); ?>

                                        </div>
                                    </div>
                                <?php endif; ?>
                                <?php if(!empty($appointment->diagnostics)): ?>
                                    <div class="detail-item">
                                        <i class="fas fa-diagnoses"></i>
                                        <div class="detail-text">
                                            <strong>Diagnostics:</strong>
                                            <?php echo nl2br(e($appointment->diagnostics)); ?>

                                        </div>
                                    </div>
                                <?php endif; ?>
                                <?php if(!empty($appointment->treatment)): ?>
                                    <div class="detail-item">
                                        <i class="fas fa-pills"></i>
                                        <div class="detail-text">
                                            <strong>Treatment:</strong>
                                            <?php echo nl2br(e($appointment->treatment)); ?>

                                        </div>
                                    </div>
                                <?php endif; ?>
                            </div>

                            <?php if($hasMedicalRecord || $hasMedicalPrescription): ?>
                                <?php if($hasMedicalRecord && !empty($appointment->medical_record)): ?>
                                    <div class="document-section">
                                        <h4><i class="fas fa-file-medical"></i> Medical Record</h4>
                                        <div class="document-preview">
                                            <?php if($medicalRecordExists && $medicalRecordIsImage): ?>
                                                <img src="<?php echo e(asset($medicalRecordPath)); ?>"
                                                     alt="Medical Record"
                                                     class="document-image"
                                                     onclick="window.open('<?php echo e(asset($medicalRecordPath)); ?>', '_blank')"
                                                     style="cursor: pointer;">
                                                <a href="<?php echo e(asset($medicalRecordPath)); ?>" target="_blank" class="document-link">
                                                    <i class="fas fa-external-link-alt"></i>
                                                    Open Medical Record in New Tab
                                                </a>
                                            <?php else: ?>
                                                <a href="<?php echo e($medicalRecordExists ? asset($medicalRecordPath) : '#'); ?>"
                                                   target="_blank"
                                                   class="document-link"
                                                   <?php if(!$medicalRecordExists): ?> onclick="alert('File not found on server.'); return false;" <?php endif; ?>>
                                                    <i class="fas fa-download"></i>
                                                    Download Medical Record: <?php echo e($appointment->medical_record); ?>

                                                </a>
                                                <?php if(!$medicalRecordExists): ?>
                                                    <p style="color: #dc3545; font-size: 14px; margin-top: 10px;">
                                                        <i class="fas fa-exclamation-triangle"></i>
                                                        Warning: File not found on server.
                                                    </p>
                                                <?php endif; ?>
                                            <?php endif; ?>
                                        </div>
                                    </div>
                                <?php endif; ?>

                                <?php if($hasMedicalPrescription && !empty($appointment->medical_prescription)): ?>
                                    <div class="document-section">
                                        <h4><i class="fas fa-prescription"></i> Medical Prescription</h4>
                                        <div class="document-preview">
                                            <?php if($prescriptionExists && $prescriptionIsImage): ?>
                                                <img src="<?php echo e(asset($prescriptionPath)); ?>"
                                                     alt="Medical Prescription"
                                                     class="document-image"
                                                     onclick="window.open('<?php echo e(asset($prescriptionPath)); ?>', '_blank')"
                                                     style="cursor: pointer;">
                                                <a href="<?php echo e(asset($prescriptionPath)); ?>" target="_blank" class="document-link">
                                                    <i class="fas fa-external-link-alt"></i>
                                                    Open Prescription in New Tab
                                                </a>
                                            <?php else: ?>
                                                <a href="<?php echo e($prescriptionExists ? asset($prescriptionPath) : '#'); ?>"
                                                   target="_blank"
                                                   class="document-link"
                                                   <?php if(!$prescriptionExists): ?> onclick="alert('File not found on server.'); return false;" <?php endif; ?>>
                                                    <i class="fas fa-download"></i>
                                                    Download Prescription: <?php echo e($appointment->medical_prescription); ?>

                                                </a>
                                                <?php if(!$prescriptionExists): ?>
                                                    <p style="color: #dc3545; font-size: 14px; margin-top: 10px;">
                                                        <i class="fas fa-exclamation-triangle"></i>
                                                        Warning: File not found on server.
                                                    </p>
                                                <?php endif; ?>
                                            <?php endif; ?>
                                        </div>
                                    </div>
                                <?php endif; ?>

                                <?php if($hasMedicalRecord && empty($appointment->medical_record)): ?>
                                    <div class="document-section" style="background: #fff3cd; border-color: #ffc107;">
                                        <h4 style="color: #856404;"><i class="fas fa-exclamation-triangle"></i> No Medical Record</h4>
                                        <p style="color: #856404; margin: 0;">No medical record was uploaded for this appointment.</p>
                                    </div>
                                <?php endif; ?>
                            <?php endif; ?>
                        </div>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                        <div class="no-appointments">
                            <i class="fas fa-calendar-check"></i>
                            <h3>No Completed Appointments</h3>
                            <p>You don't have any completed appointments yet.</p>
                        </div>
                    <?php endif; ?>
                </div>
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

        // Initialize patient profile images
        document.addEventListener('DOMContentLoaded', function() {
            const patientImages = document.querySelectorAll('.patient-profile-image');
            
            patientImages.forEach(img => {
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
        });
    </script>
</body>
</html>
<?php /**PATH C:\xampp\htdocs\testingdsd\hospital-system\resources\views/doctor/completed-appointments.blade.php ENDPATH**/ ?>