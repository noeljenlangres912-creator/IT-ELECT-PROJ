
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Doctor Profile - LLCC3rd</title>

    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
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

        .main-wrapper {
            flex: 1;
            margin-left: 280px;
            padding: 20px;
            background: #f5f7fa;
            min-height: 100vh;
            transition: margin-left 0.3s ease;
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

        .main-content {
            max-width: 1200px;
            margin: 0 auto;
        }

        .profile-card {
            background: white;
            border-radius: 20px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
            overflow: hidden;
        }

        .profile-header {
            background: linear-gradient(135deg, #73ADFF 0%, #5a8fd8 100%);
            color: white;
            padding: 25px 30px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            text-align: center;
            margin-bottom: 30px;
        }

        .profile-header h2 {
            font-size: 20px;
            font-weight: 600;
        }

        .profile-header-actions {
            display: flex;
            gap: 10px;
            flex-wrap: wrap;
            justify-content: center;
        }

        .edit-btn {
            background: rgba(255, 255, 255, 0.2);
            border: none;
            color: white;
            padding: 8px 12px;
            border-radius: 8px;
            cursor: pointer;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            gap: 5px;
            font-size: 14px;
            font-weight: 600;
        }

        .edit-btn:hover {
            background: rgba(255, 255, 255, 0.3);
            transform: translateY(-2px);
        }

        .profile-body {
            padding: 0;
        }

        .profile-section {
            border-bottom: 1px solid #e8eaed;
            padding: 25px 30px;
            transition: all 0.3s ease;
            position: relative;
        }

        .profile-section:hover {
            background: #f8f9ff;
        }

        .profile-section:last-child {
            border-bottom: none;
        }

        .profile-section-header {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            margin-bottom: 20px;
            flex-wrap: wrap;
            gap: 15px;
        }

        .profile-info {
            display: flex;
            align-items: center;
            gap: 15px;
        }

        .profile-avatar {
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
            flex-shrink: 0;
        }

        .profile-details h3 {
            font-size: 18px;
            font-weight: 600;
            color: #333;
            margin-bottom: 5px;
        }

        .profile-details p {
            color: #666;
            font-size: 14px;
            margin-bottom: 3px;
        }

        .profile-status {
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

        .status-active {
            background: rgba(40, 167, 69, 0.1);
            color: #28a745;
        }

        .status-inactive {
            background: rgba(220, 53, 69, 0.1);
            color: #dc3545;
        }

        .profile-details-grid {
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

        .upload-section {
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

        .btn:disabled {
            opacity: 0.6;
            cursor: not-allowed;
            transform: none;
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

        @media (max-width: 768px) {
            .main-wrapper {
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

            .profile-header {
                padding: 20px;
                flex-direction: column;
                gap: 15px;
                align-items: stretch;
            }

            .profile-section {
                padding: 20px;
            }

            .profile-section-header {
                flex-direction: column;
                align-items: stretch;
                gap: 15px;
            }

            .profile-info {
                justify-content: center;
            }

            .profile-status {
                justify-content: center;
            }

            .profile-details-grid {
                grid-template-columns: 1fr;
                gap: 10px;
            }

            .detail-item {
                padding: 10px 12px;
            }

            .preview-actions {
                flex-direction: column;
                align-items: center;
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

            .profile-header {
                margin-bottom: 20px;
            }

            .profile-header-actions {
                width: 100%;
            }

            .profile-header-actions form {
                display: flex;
            }

            .profile-header-actions button {
                justify-content: center;
            }

            .profile-section {
                padding: 15px;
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

            .btn {
                padding: 8px 16px;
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
        }
    </style>
</head>

<body>

    <button class="mobile-menu-toggle" onclick="toggleSidebar()" type="button">
        <i class="fas fa-bars"></i>
    </button>

    <div class="main-container">

        <!-- Sidebar -->
        <?php echo $__env->make('doctor.sidebar-doctor', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

        <!-- Main Content -->
        <div class="main-wrapper">

            <div class="header">
                <div class="header-content">
                    <h1><i class="fas fa-user-md"></i> Doctor Profile</h1>
                    <p>Manage your professional information and profile picture</p>
                </div>
            </div>

            <div class="main-content">

                <div class="profile-card">

                    <!-- Profile Header -->
                    <div class="profile-header">

                        <h2>
                            <i class="fas fa-user-md"></i> Doctor Profile
                        </h2>

                        <div class="profile-header-actions">

                            <!-- Change Photo -->
                            <button type="button"
                                    class="edit-btn"
                                    onclick="document.getElementById('profilePictureInput').click()">
                                <i class="fas fa-camera"></i> Change Photo
                            </button>

                            <!-- Logout -->
                            <form action="<?php echo e(route('doctor.logout')); ?>"
                                  method="POST"
                                  onsubmit="return confirm('Are you sure you want to logout?');">
                                <?php echo csrf_field(); ?>

                                <button type="submit" class="edit-btn">
                                    <i class="fas fa-sign-out-alt"></i> Logout
                                </button>
                            </form>

                        </div>
                    </div>

                    <div class="profile-body">

                        <div class="profile-section">

                            <!-- Doctor Information -->
                            <div class="profile-section-header">

                                <div class="profile-info">

                                    <div class="profile-avatar">
                                       <img
    src="<?php echo e(!empty($doctor->profile_picture) ? asset('storage/profile_pictures/' . $doctor->profile_picture) : 'https://via.placeholder.com/50/73ADFF/ffffff?text=Dr'); ?>"
    alt="Profile Picture"
    style="width: 50px; height: 50px; border-radius: 50%; object-fit: cover; cursor: pointer;"
    id="currentProfilePic"
    onclick="openProfilePicture(this.src)"
>
                                    </div>  

                                    <div class="profile-details">
                                        <h3>
                                            Dr. <?php echo e($doctor->first_name); ?> <?php echo e($doctor->last_name); ?>

                                        </h3>

                                        <p>
                                            <i class="fas fa-stethoscope"></i>
                                            <?php echo e($doctor->category_name ?? 'Medical Professional'); ?>

                                        </p>

                                        <p>
                                            <i class="fas fa-envelope"></i>
                                            <?php echo e($doctor->email); ?>

                                        </p>
                                    </div>

                                </div>

                                <div class="profile-status">
                                    <div class="status-badge <?php echo e($doctor->is_active ? 'status-active' : 'status-inactive'); ?>">
                                        <i class="fas fa-toggle-<?php echo e($doctor->is_active ? 'on' : 'off'); ?>"></i>
                                        <?php echo e($doctor->is_active ? 'Active' : 'Inactive'); ?>

                                    </div>
                                </div>

                            </div>

                            <!-- Session Messages -->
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

                            <!-- Validation Errors -->
                            <?php if($errors->any()): ?>
                                <div class="message error">
                                    <i class="fas fa-exclamation-circle"></i>
                                    <div>
                                        <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                            <div><?php echo e($error); ?></div>
                                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                    </div>
                                </div>
                            <?php endif; ?>

                            <!-- Upload Profile Picture -->
                            <div class="upload-section">

                                <h3 class="upload-title">
                                    <i class="fas fa-upload"></i>
                                    Update Profile Picture
                                </h3>

                                <div class="file-input-container">
                                    <input
                                        type="file"
                                        id="profilePictureInput"
                                        class="file-input"
                                        accept="image/jpeg,image/png,image/gif,image/webp"
                                        onchange="previewImage(this)"
                                    >
                                </div>

                                <!-- Image Preview -->
                                <div class="preview-container" id="previewContainer">

                                    <img
                                        id="previewImage"
                                        class="preview-image"
                                        alt="Profile Picture Preview"
                                    >

                                    <div class="preview-actions">

                                        <button
                                            type="button"
                                            class="btn btn-primary"
                                            id="confirmUploadBtn"
                                            onclick="confirmUpload()">
                                            <i class="fas fa-check"></i>
                                            Confirm Upload
                                        </button>

                                        <button
                                            type="button"
                                            class="btn btn-secondary"
                                            onclick="cancelUpload()">
                                            <i class="fas fa-times"></i>
                                            Cancel
                                        </button>

                                    </div>
                                </div>

                            </div>
                            <div id="profilePictureModal"
     style="display:none; position:fixed; z-index:9999; inset:0;
            background:rgba(0,0,0,0.85); justify-content:center;
            align-items:center;"
     onclick="this.style.display='none'">

    <span style="position:absolute; top:20px; right:35px;
                 color:white; font-size:40px; cursor:pointer;">
        &times;
    </span>

    <img id="enlargedProfilePicture"
         style="max-width:90%; max-height:85vh; object-fit:contain;
                border-radius:10px;"
         alt="Enlarged Profile Picture"
         onclick="event.stopPropagation()">
</div>

                            <!-- Doctor Details -->
                            <div class="profile-details-grid">

                                <div class="detail-item">
                                    <i class="fas fa-id-badge"></i>
                                    <div class="detail-text">
                                        <strong>Doctor ID:</strong>
                                        #<?php echo e(str_pad($doctor->id, 6, '0', STR_PAD_LEFT)); ?>

                                    </div>
                                </div>

                                <div class="detail-item">
                                    <i class="fas fa-user"></i>
                                    <div class="detail-text">
                                        <strong>Full Name:</strong>
                                        Dr. <?php echo e($doctor->first_name); ?>

                                        <?php echo e(!empty($doctor->middle_name) ? $doctor->middle_name . ' ' : ''); ?>

                                        <?php echo e($doctor->last_name); ?>

                                    </div>
                                </div>

                                <div class="detail-item">
                                    <i class="fas fa-stethoscope"></i>
                                    <div class="detail-text">
                                        <strong>Specialization:</strong>
                                        <?php echo e($doctor->category_name ?? 'Not specified'); ?>

                                    </div>
                                </div>

                                <div class="detail-item">
                                    <i class="fas fa-certificate"></i>
                                    <div class="detail-text">
                                        <strong>License Number:</strong>
                                        <?php echo e($doctor->license_number ?? 'Not provided'); ?>

                                    </div>
                                </div>

                                <div class="detail-item">
                                    <i class="fas fa-envelope"></i>
                                    <div class="detail-text">
                                        <strong>Email:</strong>
                                        <?php echo e($doctor->email); ?>

                                    </div>
                                </div>

                                <div class="detail-item">
                                    <i class="fas fa-phone"></i>
                                    <div class="detail-text">
                                        <strong>Phone:</strong>
                                        <?php echo e($doctor->phone_number ?? 'Not provided'); ?>

                                    </div>
                                </div>

                                <div class="detail-item">
                                    <i class="fas fa-map-marker-alt"></i>
                                    <div class="detail-text">
                                        <strong>Address:</strong>
                                        <?php echo e($doctor->address ?? 'Not provided'); ?>

                                    </div>
                                </div>

                                <div class="detail-item">
                                    <i class="fas fa-info-circle"></i>
                                    <div class="detail-text">
                                        <strong>Bio:</strong>
                                        <?php echo e($doctor->bio ?? 'No bio available'); ?>

                                    </div>
                                </div>

                                <div class="detail-item">
                                    <i class="fas fa-clock"></i>
                                    <div class="detail-text">
                                        <strong>Registration Date:</strong>
                                        <?php echo e($doctor->created_at ? \Carbon\Carbon::parse($doctor->created_at)->format('F j, Y') : 'Not available'); ?>

                                    </div>
                                </div>

                            </div>

                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>

    <script>
        // Mobile sidebar toggle
        function toggleSidebar() {
            const sidebar = document.querySelector('.sidebar');

            if (sidebar) {
                sidebar.classList.toggle('active');
            }
        }

        // Close sidebar when clicking outside on mobile
        document.addEventListener('click', function(event) {
            const sidebar = document.querySelector('.sidebar');
            const mobileToggle = document.querySelector('.mobile-menu-toggle');

            if (window.innerWidth <= 768 && sidebar && mobileToggle) {
                if (!sidebar.contains(event.target) &&
                    !mobileToggle.contains(event.target)) {
                    sidebar.classList.remove('active');
                }
            }
        });

        let selectedFile = null;

        // Preview selected image
        function previewImage(input) {
            const file = input.files[0];

            if (!file) {
                return;
            }

            // Validate image type
            if (!file.type.startsWith('image/')) {
                alert('Please select an image file.');
                input.value = '';
                return;
            }

            // Validate file size (maximum 5MB)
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

        // Upload profile picture
        function confirmUpload() {

            if (!selectedFile) {
                alert('Please select a file first.');
                return;
            }

            const formData = new FormData();

            formData.append('profile_picture', selectedFile);
            formData.append('_token', '<?php echo e(csrf_token()); ?>');

            const confirmBtn = document.getElementById('confirmUploadBtn');

            const originalText = confirmBtn.innerHTML;

            confirmBtn.innerHTML =
                '<i class="fas fa-spinner fa-spin"></i> Uploading...';

            confirmBtn.disabled = true;

            fetch('<?php echo e(route('doctor.profile.upload')); ?>', {
                method: 'POST',
                headers: {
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

                    // Update profile picture
                    document.getElementById('currentProfilePic').src =
                        data.preview_url + '?t=' + new Date().getTime();

                    // Hide preview
                    document.getElementById('previewContainer').style.display = 'none';

                    // Reset file input
                    document.getElementById('profilePictureInput').value = '';

                    selectedFile = null;

                    showMessage(
                        data.message || 'Profile picture updated successfully!',
                        'success'
                    );

                } else {
                    showMessage(
                        data.message || 'Upload failed. Please try again.',
                        'error'
                    );
                }
            })

            .catch(error => {
                console.error('Upload error:', error);

                showMessage(
                    error.message || 'Upload failed. Please try again.',
                    'error'
                );
            })

            .finally(() => {
                confirmBtn.innerHTML = originalText;
                confirmBtn.disabled = false;
            });
        }

        // Cancel image preview
        function cancelUpload() {

            document.getElementById('previewContainer').style.display = 'none';

            document.getElementById('profilePictureInput').value = '';

            document.getElementById('previewImage').src = '';

            selectedFile = null;
        }

        // Display success or error message
        function showMessage(message, type) {

            const messageDiv = document.createElement('div');

            messageDiv.className = `message ${type}`;

            const icon = document.createElement('i');

            icon.className = type === 'success'
                ? 'fas fa-check-circle'
                : 'fas fa-exclamation-circle';

            const messageText = document.createElement('span');
            messageText.textContent = message;

            messageDiv.appendChild(icon);
            messageDiv.appendChild(messageText);

            const profileSection = document.querySelector('.profile-section');

            profileSection.insertBefore(
                messageDiv,
                profileSection.firstChild
            );

            setTimeout(() => {
                messageDiv.remove();
            }, 5000);
        }

        function openProfilePicture(imageSrc) {
    document.getElementById('enlargedProfilePicture').src = imageSrc;
    document.getElementById('profilePictureModal').style.display = 'flex';
}
    </script>

</body>
</html>
<?php /**PATH C:\xampp\htdocs\testingdsd\hospital-system\resources\views/doctor/doctor-profile.blade.php ENDPATH**/ ?>