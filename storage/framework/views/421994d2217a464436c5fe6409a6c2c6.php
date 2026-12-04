<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">
    <title>Profile - LLCC3rd</title>

    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

    <!-- PASTE YOUR ORIGINAL STYLE BLOCK HERE, UNCHANGED -->
<style>
     * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Roboto', -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            padding: 0;
            padding-bottom: 35px;
            position: relative;
            overflow-x: hidden;
        }

        body::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 100 100"><defs><pattern id="grain" width="100" height="100" patternUnits="userSpaceOnUse"><circle cx="25" cy="25" r="1" fill="white" opacity="0.1"/><circle cx="75" cy="75" r="1" fill="white" opacity="0.1"/><circle cx="50" cy="10" r="0.5" fill="white" opacity="0.1"/><circle cx="10" cy="60" r="0.5" fill="white" opacity="0.1"/><circle cx="90" cy="40" r="0.5" fill="white" opacity="0.1"/></pattern></defs><rect width="100" height="100" fill="url(%23grain)"/></svg>');
            pointer-events: none;
        }

        .header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 40px 20px;
            text-align: center;
            position: relative;
            overflow: hidden;
        }

        .header::before {
            content: '';
            position: absolute;
            top: -50%;
            left: -50%;
            width: 200%;
            height: 200%;
            background: radial-gradient(circle, rgba(255,255,255,0.1) 0%, transparent 70%);
            animation: float 6s ease-in-out infinite;
        }

        @keyframes float {
            0%, 100% { transform: translateY(0px) rotate(0deg); }
            50% { transform: translateY(-20px) rotate(180deg); }
        }

        .header-content {
            position: relative;
            z-index: 1;
        }

        .header h1 {
            font-size: 32px;
            margin-bottom: 15px;
            font-weight: 700;
            text-shadow: 0 2px 4px rgba(0,0,0,0.3);
        }

        .header p {
            opacity: 0.95;
            font-size: 18px;
            font-weight: 300;
            max-width: 600px;
            margin: 0 auto;
        }

        .back-btn {
            position: fixed;
            top: 20px;
            left: 20px;
            background: rgba(255, 255, 255, 0.95);
            color: #333;
            padding: 12px 18px;
            border-radius: 25px;
            text-decoration: none;
            font-weight: 600;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
            z-index: 1000;
            transition: all 0.3s ease;
            backdrop-filter: blur(10px);
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .back-btn:hover {
            background: white;
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(0, 0, 0, 0.15);
        }

        .logout-btn {
            position: fixed;
            top: 20px;
            right: 20px;
            background: rgba(220, 53, 69, 0.95);
            color: white;
            padding: 12px 18px;
            border-radius: 25px;
            text-decoration: none;
            font-weight: 600;
            box-shadow: 0 4px 15px rgba(220, 53, 69, 0.3);
            z-index: 1000;
            transition: all 0.3s ease;
            backdrop-filter: blur(10px);
            display: flex;
            align-items: center;
            gap: 8px;
            border: none;
            cursor: pointer;
        }

        .logout-btn:hover {
            background: rgba(220, 53, 69, 1);
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(220, 53, 69, 0.4);
        }

        /* Compact gradient hero like in screenshot */
        .top-hero {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border-radius: 16px;
            padding: 16px 18px;
            display: flex;
            align-items: center;
            gap: 12px;
            color: #fff;
            box-shadow: 0 12px 30px rgba(0,0,0,0.15);
            outline: 3px solid rgba(255,255,255,0.9);
            outline-offset: -6px;
            margin-bottom: 18px;
        }

        .top-hero .icon {
            width: 36px;
            height: 36px;
            border-radius: 999px;
            background: rgba(255,255,255,0.2);
            display: flex;
            align-items: center;
            justify-content: center;
            backdrop-filter: blur(2px);
        }

        .top-hero .title {
            font-size: 18px;
            font-weight: 800;
            line-height: 1.2;
        }

        .top-hero .subtitle {
            font-size: 12px;
            opacity: 0.95;
            margin-top: 2px;
        }

        .main-content {
            max-width: 1200px;
            margin: 0 auto;
            padding: 30px 20px;
            position: relative;
            z-index: 1;
        }

        .profile-card {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(20px);
            border-radius: 24px;
            padding: 30px;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.15);
            margin-bottom: 30px;
            position: relative;
            overflow: hidden;
            border: 1px solid rgba(255, 255, 255, 0.2);
        }

        .profile-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 4px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            transform: scaleX(0);
            transition: transform 0.3s ease;
        }

        .profile-card:hover::before {
            transform: scaleX(1);
        }

        /* Curved top banner and edit button */
        .banner {
            position: relative;
            --banner-height: 180px;
            height: var(--banner-height);
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            margin: -10px -10px 60px;
            border-radius: 18px;
            clip-path: ellipse(120% 75% at 50% 0%);
            overflow: visible; /* ensure avatar can sit above */
            z-index: 1;
        }

        .banner-title {
            position: absolute;
            top: 16px;
            left: 20px;
            color: #fff;
            font-size: 18px;
            font-weight: 700;
            letter-spacing: 0.3px;
        }

        .edit-btn {
            position: absolute;
            top: 12px;
            right: 12px;
            width: 38px;
            height: 38px;
            border-radius: 999px;
            border: none;
            background: rgba(255,255,255,0.95);
            color: #4a5568;
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 6px 20px rgba(0, 0, 0, 0.15);
            cursor: pointer;
            transition: transform 0.2s ease;
        }

        .edit-btn:hover {
            transform: translateY(-2px);
        }

        .avatar-wrapper {
            position: absolute;
            left: 50%;
            top: calc(var(--banner-height, 180px) - 60px);
            transform: translateX(-50%);
            width: 120px;
            height: 120px;
            z-index: 2;
        }

        .avatar-wrapper .profile-picture {
            width: 120px;
            height: 120px;
            border-width: 4px;
        }

        /* Vertical icon list */
        .info-list {
            list-style: none;
            margin: 55px 0 0 0;
            padding: 0 6px;
        }

        .info-item {
            display: flex;
            gap: 14px;
            align-items: flex-start;
            padding: 14px 6px;
            border-bottom: 1px solid #edf2f7;
        }

        .info-item:last-child {
            border-bottom: 0;
        }

        .info-icon {
            width: 38px;
            height: 38px;
            border-radius: 10px;
            background: rgba(102, 126, 234, 0.12);
            color: #667eea;
            display: flex;
            align-items: center;
            justify-content: center;
            flex: none;
            font-size: 16px;
        }

        .info-text .label {
            font-size: 12px;
            color: #6b7280;
            font-weight: 700;
        }

        .info-text .value {
            margin-top: 2px;
            font-size: 16px;
            color: #111827;
            font-weight: 600;
        }

        .profile-header {
            text-align: center;
            margin-bottom: 30px;
        }

        .profile-picture-container {
            position: relative;
            display: inline-block;
            margin-bottom: 20px;
        }

        .profile-picture {
            width: 150px;
            height: 150px;
            border-radius: 50%;
            object-fit: cover;
            border: 5px solid rgba(255, 255, 255, 0.3);
            box-shadow: 0 8px 25px rgba(102, 126, 234, 0.3);
            transition: all 0.3s ease;
        }

        .profile-picture:hover {
            transform: scale(1.05);
            box-shadow: 0 12px 35px rgba(102, 126, 234, 0.4);
        }

        .upload-overlay {
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: rgba(0, 0, 0, 0.7);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            opacity: 0;
            transition: opacity 0.3s ease;
            cursor: pointer;
        }

        .profile-picture-container:hover .upload-overlay {
            opacity: 1;
        }

        .upload-overlay i {
            color: white;
            font-size: 24px;
        }

        .profile-title {
            color: #333;
            font-size: 28px;
            font-weight: bold;
            margin-bottom: 10px;
        }

        .profile-subtitle {
            color: #666;
            font-size: 16px;
        }

        .upload-section { /* available for preview UI, but unobtrusive */
            background: transparent;
            border-left: 0;
            padding: 0;
            margin: 0 0 10px;
        }

        .upload-title {
            color: #333;
            font-size: 20px;
            font-weight: bold;
            margin-bottom: 15px;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .file-input-container {
            position: absolute;
            width: 1px;
            height: 1px;
            margin: -1px;
            padding: 0;
            border: 0;
            overflow: hidden;
            clip: rect(0 0 0 0);
            white-space: nowrap;
        }

        .file-input-container:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(102, 126, 234, 0.4);
        }

        .file-input {
            position: absolute;
            opacity: 0;
            width: 100%;
            height: 100%;
            cursor: pointer;
        }

        .preview-container {
            display: none;
            margin-top: 20px;
            text-align: center;
        }

        .preview-image {
            max-width: 200px;
            max-height: 200px;
            border-radius: 15px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
            margin-bottom: 15px;
        }

        .preview-actions {
            display: flex;
            gap: 15px;
            justify-content: center;
            flex-wrap: wrap;
        }

        .btn {
            padding: 10px 20px;
            border: none;
            border-radius: 20px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            font-size: 14px;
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

        .btn:hover {
            transform: translateY(-2px);
        }

        .profile-details {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 20px;
        }

        .detail-item {
            padding: 20px;
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            border-radius: 16px;
            border-left: 4px solid #667eea;
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.1);
            transition: all 0.3s ease;
        }

        .detail-item:hover {
            transform: translateY(-2px);
            box-shadow: 0 12px 35px rgba(0, 0, 0, 0.15);
        }

        .detail-label {
            font-weight: 600;
            color: #555;
            margin-bottom: 8px;
            font-size: 12px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .detail-value {
            color: #333;
            font-size: 16px;
            font-weight: 500;
        }

        .message {
            padding: 18px 20px;
            border-radius: 12px;
            margin-bottom: 25px;
            font-weight: 500;
            border-left: 4px solid;
            display: flex;
            align-items: center;
            gap: 12px;
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(20px);
        }

        .success {
            background: linear-gradient(135deg, #c6f6d5 0%, #9ae6b4 100%);
            color: #22543d;
            border-color: #38a169;
        }

        .error {
            background: linear-gradient(135deg, #fed7d7 0%, #feb2b2 100%);
            color: #c53030;
            border-color: #e53e3e;
        }

        @media (max-width: 768px) {
            .header h1 {
                font-size: 28px;
            }

            .header p {
                font-size: 16px;
            }

            .main-content {
                padding: 20px 15px;
            }
            
            .profile-card {
                padding: 25px 20px;
                margin-bottom: 20px;
            }
            
            .back-btn {
                top: 15px;
                left: 15px;
                padding: 10px 15px;
                font-size: 14px;
            }

            .logout-btn {
                top: 15px;
                right: 15px;
                padding: 10px 15px;
                font-size: 14px;
            }
            
            .profile-details {
                grid-template-columns: 1fr;
            }
            
            .preview-actions {
                flex-direction: column;
                align-items: center;
            }

            .banner { 
                height: 160px; 
                --banner-height: 160px; 
                margin: -10px -10px 50px;
            }
            .avatar-wrapper { 
                width: 110px; 
                height: 110px; 
                top: calc(var(--banner-height, 160px) - 55px); 
            }
            .avatar-wrapper .profile-picture { 
                width: 110px; 
                height: 110px; 
            }

            .profile-title {
                font-size: 24px;
                margin-bottom: 8px;
            }

            .profile-subtitle {
                font-size: 14px;
            }

            .upload-title {
                font-size: 18px;
            }

            .detail-item {
                padding: 15px;
            }

            .detail-value {
                font-size: 14px;
            }

            .info-list {
                margin: 45px 0 0 0;
            }

            .info-item {
                padding: 12px 6px;
                gap: 12px;
            }

            .info-icon {
                width: 34px;
                height: 34px;
                font-size: 14px;
            }

            .info-text .label {
                font-size: 11px;
            }

            .info-text .value {
                font-size: 15px;
                margin-top: 1px;
            }

            .top-hero {
                padding: 14px 16px;
                margin-bottom: 16px;
            }

            .top-hero .icon {
                width: 32px;
                height: 32px;
            }

            .top-hero .title {
                font-size: 16px;
            }

            .top-hero .subtitle {
                font-size: 11px;
            }
        }

        @media (max-width: 480px) {
            .header h1 {
                font-size: 24px;
            }

            .header p {
                font-size: 14px;
            }

            .main-content {
                padding: 15px 10px;
            }
            
            .profile-card {
                padding: 20px 15px;
                border-radius: 20px;
                margin-bottom: 15px;
            }

            .back-btn {
                top: 12px;
                left: 12px;
                padding: 8px 12px;
                font-size: 13px;
            }

            .logout-btn {
                top: 12px;
                right: 12px;
                padding: 8px 12px;
                font-size: 13px;
            }

            .banner { 
                height: 150px; 
                --banner-height: 150px; 
                margin: -10px -10px 45px;
            }
            .avatar-wrapper { 
                width: 100px; 
                height: 100px; 
                top: calc(var(--banner-height, 150px) - 50px); 
            }
            .avatar-wrapper .profile-picture { 
                width: 100px; 
                height: 100px; 
            }

            .profile-title {
                font-size: 22px;
                margin-bottom: 6px;
            }

            .upload-section {
                padding: 20px;
            }

            .file-input-container {
                padding: 10px 20px;
                font-size: 13px;
            }

            .btn {
                padding: 8px 16px;
                font-size: 13px;
            }

            .detail-item {
                padding: 12px;
            }

            .detail-label {
                font-size: 11px;
            }

            .detail-value {
                font-size: 13px;
            }

            .info-list {
                margin: 40px 0 0 0;
            }

            .info-item {
                padding: 10px 4px;
                gap: 10px;
            }

            .info-icon {
                width: 30px;
                height: 30px;
                font-size: 12px;
            }

            .info-text .label {
                font-size: 10px;
            }

            .info-text .value {
                font-size: 14px;
            }

            .top-hero {
                padding: 12px 14px;
                margin-bottom: 14px;
            }

            .top-hero .icon {
                width: 28px;
                height: 28px;
            }

            .top-hero .title {
                font-size: 15px;
            }

            .top-hero .subtitle {
                font-size: 10px;
            }
        }
    </style>
</head>
<body>
<form action="<?php echo e(route('logout')); ?>" method="POST">
    <?php echo csrf_field(); ?>
    <button type="submit" class="logout-btn">
        <i class="fas fa-sign-out-alt"></i>
        Logout
    </button>
</form>
</form>

    <div class="main-content">

        <div class="top-hero">
            <div class="icon"><i class="fas fa-user"></i></div>
            <div>
                <div class="title">My Profile</div>
                <div class="subtitle">Manage your personal information and profile picture</div>
            </div>
        </div>

        <div class="profile-card">

            <div class="banner">
                <div class="banner-title">Profile</div>

                <button class="edit-btn"
                        onclick="document.getElementById('profilePictureInput').click()"
                        aria-label="Edit profile picture">
                    <i class="fas fa-pen"></i>
                </button>
            </div>

            <div class="avatar-wrapper">
                <div class="profile-picture-container">

                    <img
                        src="<?php echo e(!empty($patient->profile_picture)
                            ? asset('uploads/profile_pictures/' . $patient->profile_picture)
                            : 'https://via.placeholder.com/150/1928b0/ffffff?text=Profile'); ?>"
                        alt="Profile Picture"
                        class="profile-picture"
                        id="currentProfilePic">

                    <div class="upload-overlay"
                         onclick="document.getElementById('profilePictureInput').click()">
                        <i class="fas fa-camera"></i>
                    </div>

                </div>
            </div>

            <div class="profile-header">
                <h1 class="profile-title">
                    <?php echo e($patient->first_name); ?> <?php echo e($patient->last_name); ?>

                </h1>
                <p class="profile-subtitle">Patient Profile</p>
            </div>

            <?php if(session('success')): ?>
                <div class="message success">
                    <i class="fas fa-check-circle"></i>
                    <?php echo e(session('success')); ?>

                </div>
            <?php endif; ?>

            <?php if(session('error')): ?>
                <div class="message error">
                    <i class="fas fa-exclamation-circle"></i>
                    <?php echo e(session('error')); ?>

                </div>
            <?php endif; ?>

            <div class="upload-section">

                <h3 class="upload-title">
                    <i class="fas fa-upload"></i>
                    Update Profile Picture
                </h3>

                <div class="file-input-container">
                    <i class="fas fa-camera"></i> Choose Photo

                    <input
                        type="file"
                        id="profilePictureInput"
                        class="file-input"
                        accept="image/*"
                        onchange="previewImage(this)">
                </div>

                <div class="preview-container" id="previewContainer">

                    <img id="previewImage"
                         class="preview-image"
                         alt="Preview">

                    <div class="preview-actions">

                        <button type="button"
                                class="btn btn-primary"
                                onclick="confirmUpload()">
                            <i class="fas fa-check"></i>
                            Confirm Upload
                        </button>

                        <button type="button"
                                class="btn btn-secondary"
                                onclick="cancelUpload()">
                            <i class="fas fa-times"></i>
                            Cancel
                        </button>

                    </div>
                </div>
            </div>

            <ul class="info-list">

                <li class="info-item">
                    <div class="info-icon"><i class="fas fa-id-badge"></i></div>
                    <div class="info-text">
                        <div class="label">Patient ID</div>
                        <div class="value">
                            #<?php echo e(str_pad($patient->id, 6, '0', STR_PAD_LEFT)); ?>

                        </div>
                    </div>
                </li>

                <li class="info-item">
                    <div class="info-icon"><i class="fas fa-user"></i></div>
                    <div class="info-text">
                        <div class="label">Name</div>
                        <div class="value">
                            <?php echo e($patient->first_name); ?>

                            <?php echo e($patient->middle_name ?? ''); ?>

                            <?php echo e($patient->last_name); ?>

                        </div>
                    </div>
                </li>

                <li class="info-item">
                    <div class="info-icon"><i class="fas fa-calendar"></i></div>
                    <div class="info-text">
                        <div class="label">Date of Birth</div>
                        <div class="value">
                            <?php echo e($patient->birthdate
                                ? \Carbon\Carbon::parse($patient->birthdate)->format('F j, Y')
                                : 'Not provided'); ?>

                        </div>
                    </div>
                </li>

                <li class="info-item">
                    <div class="info-icon"><i class="fas fa-venus-mars"></i></div>
                    <div class="info-text">
                        <div class="label">Gender</div>
                        <div class="value"><?php echo e($patient->gender ?? 'Not provided'); ?></div>
                    </div>
                </li>

                <li class="info-item">
                    <div class="info-icon"><i class="fas fa-envelope"></i></div>
                    <div class="info-text">
                        <div class="label">E-mail</div>
                        <div class="value"><?php echo e($patient->email); ?></div>
                    </div>
                </li>

                <li class="info-item">
                    <div class="info-icon"><i class="fas fa-clock"></i></div>
                    <div class="info-text">
                        <div class="label">Registration Date</div>
                        <div class="value">
                            <?php echo e($patient->created_at
                                ? \Carbon\Carbon::parse($patient->created_at)->format('F j, Y')
                                : 'Not provided'); ?>

                        </div>
                    </div>
                </li>

            </ul>
        </div>
    </div>

    <?php echo $__env->make('patients.bottom_nav', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

    <script>
        let selectedFile = null;

        function previewImage(input) {
            const file = input.files[0];

            if (file) {
                if (!file.type.startsWith('image/')) {
                    alert('Please select an image file.');
                    input.value = '';
                    return;
                }

                if (file.size > 5 * 1024 * 1024) {
                    alert('File size must be less than 5MB.');
                    input.value = '';
                    return;
                }

                selectedFile = file;

                const reader = new FileReader();

                reader.onload = function(e) {
                    document.getElementById('previewImage').src = e.target.result;
                    document.getElementById('previewContainer').style.display = 'block';
                };

                reader.readAsDataURL(file);
            }
        }

        function confirmUpload() {
            if (!selectedFile) {
                alert('Please select a file first.');
                return;
            }

            const formData = new FormData();
            formData.append('profile_picture', selectedFile);

            const confirmBtn = document.querySelector('.btn-primary');
            const originalText = confirmBtn.innerHTML;

            confirmBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Uploading...';
            confirmBtn.disabled = true;

            fetch('<?php echo e(route('patient.profile-picture.update')); ?>', {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                    'Accept': 'application/json'
                },
                body: formData
            })
            .then(async response => {
                const data = await response.json();

                if (!response.ok) {
                    throw new Error(data.message || 'Upload failed. Please try again.');
                }

                return data;
            })
            .then(data => {
                if (data.success) {
                    document.getElementById('currentProfilePic').src = data.preview_url;
                    document.getElementById('previewContainer').style.display = 'none';
                    document.getElementById('profilePictureInput').value = '';
                    selectedFile = null;

                    showMessage(data.message, 'success');
                } else {
                    showMessage(data.message || 'Upload failed. Please try again.', 'error');
                }
            })
            .catch(error => {
                showMessage(error.message, 'error');
            })
            .finally(() => {
                confirmBtn.innerHTML = originalText;
                confirmBtn.disabled = false;
            });
        }

        function cancelUpload() {
            document.getElementById('previewContainer').style.display = 'none';
            document.getElementById('profilePictureInput').value = '';
            selectedFile = null;
        }

        function showMessage(message, type) {
            const messageDiv = document.createElement('div');
            messageDiv.className = `message ${type}`;

            const icon = document.createElement('i');
            icon.className = type === 'success'
                ? 'fas fa-check-circle'
                : 'fas fa-exclamation-circle';

            messageDiv.appendChild(icon);
            messageDiv.appendChild(document.createTextNode(' ' + message));

            const container = document.querySelector('.profile-card');
            container.insertBefore(messageDiv, container.firstChild);

            setTimeout(() => messageDiv.remove(), 5000);
        }
    </script>
</body>
</html>
<?php /**PATH C:\xampp\htdocs\testingdsd\hospital-system\resources\views/patients/profile.blade.php ENDPATH**/ ?>