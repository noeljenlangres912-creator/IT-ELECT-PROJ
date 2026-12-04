
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Panel - LLCC3rd</title>

    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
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

        .main-title {
            position: absolute;
            top: 30px;
            left: 20px;
            font-size: 20px;
            font-weight: 700;
            color: white;
            z-index: 10;
            text-shadow: 0 2px 4px rgba(0,0,0,0.3);
            letter-spacing: 0.5px;
        }

        .container {
            width: 100%;
            max-width: 420px;
            position: relative;
            z-index: 1;
        }

        .form-card {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(20px);
            border-radius: 24px;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.15);
            overflow: hidden;
            position: relative;
            margin-bottom: 20px;
            border: 1px solid rgba(255, 255, 255, 0.2);
        }

        .card-header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            height: 140px;
            position: relative;
            overflow: hidden;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .card-header::before {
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

        .card-header-content {
            position: relative;
            z-index: 2;
            text-align: center;
            color: white;
        }

        .logo {
            width: 76px;
            height: 76px;
            background: rgba(255, 255, 255, 0.2);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 15px;
            backdrop-filter: blur(10px);
            border: 2px solid rgba(255, 255, 255, 0.3);
        }

        .logo img {
            width: 64px;
            height: 64px;
            object-fit: cover;
            display: block;
            border-radius: 50%;
        }

        .header-title {
            font-size: 18px;
            font-weight: 600;
            margin-bottom: 5px;
        }

        .header-subtitle {
            font-size: 14px;
            opacity: 0.9;
            font-weight: 400;
        }

        .form-content {
            padding: 40px 30px;
        }

        .form-title {
            text-align: center;
            color: #2d3748;
            margin-bottom: 35px;
            font-size: 28px;
            font-weight: 700;
            letter-spacing: -0.5px;
        }

        .input-group {
            position: relative;
            margin-bottom: 25px;
        }

        .input-icon {
            position: absolute;
            left: 18px;
            top: 50%;
            transform: translateY(-50%);
            color: #a0aec0;
            font-size: 18px;
            z-index: 2;
            transition: color 0.3s ease;
        }

        .form-input, .select-input {
            width: 100%;
            padding: 18px 18px 18px 55px;
            border: 2px solid #e2e8f0;
            border-radius: 12px;
            font-size: 16px;
            background: #f8fafc;
            transition: all 0.3s ease;
            font-weight: 500;
            color: #2d3748;
        }

        .form-input:focus, .select-input:focus {
            outline: none;
            border-color: #667eea;
            background: white;
            box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
        }

        .form-input:focus + .input-icon,
        .select-input:focus + .input-icon {
            color: #667eea;
        }

        .password-toggle {
            position: absolute;
            right: 18px;
            top: 50%;
            transform: translateY(-50%);
            background: none;
            border: none;
            color: #a0aec0;
            cursor: pointer;
            font-size: 18px;
            padding: 5px;
            border-radius: 6px;
            transition: all 0.3s ease;
        }

        .password-toggle:hover {
            color: #667eea;
            background: rgba(102, 126, 234, 0.1);
        }

        .form-options {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
            font-size: 14px;
        }

        .remember-me {
            display: flex;
            align-items: center;
            gap: 10px;
            color: #4a5568;
            font-weight: 500;
        }

        .checkbox {
            width: 20px;
            height: 20px;
            accent-color: #667eea;
            border-radius: 4px;
        }

        .forgot-password {
            color: #667eea;
            text-decoration: none;
            font-weight: 600;
            transition: color 0.3s ease;
        }

        .forgot-password:hover {
            color: #5a67d8;
            text-decoration: underline;
        }

        .submit-btn {
            width: 100%;
            padding: 18px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border: none;
            border-radius: 12px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            margin-bottom: 25px;
            position: relative;
            overflow: hidden;
        }

        .submit-btn::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255,255,255,0.2), transparent);
            transition: left 0.5s;
        }

        .submit-btn:hover::before {
            left: 100%;
        }

        .submit-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 25px rgba(102, 126, 234, 0.3);
        }

        .submit-btn:active {
            transform: translateY(0);
        }

        .toggle-form {
            text-align: center;
            font-size: 15px;
            color: #4a5568;
        }

        .toggle-form a {
            color: #667eea;
            text-decoration: none;
            font-weight: 600;
            transition: color 0.3s ease;
        }

        .toggle-form a:hover {
            color: #5a67d8;
            text-decoration: underline;
        }

        .error {
            background: linear-gradient(135deg, #fed7d7 0%, #feb2b2 100%);
            color: #c53030;
            padding: 16px;
            border-radius: 12px;
            margin-bottom: 25px;
            border-left: 4px solid #e53e3e;
            font-size: 14px;
            font-weight: 500;
            box-shadow: 0 4px 12px rgba(197, 48, 48, 0.1);
        }

        .success {
            background: linear-gradient(135deg, #c6f6d5 0%, #9ae6b4 100%);
            color: #22543d;
            padding: 16px;
            border-radius: 12px;
            margin-bottom: 25px;
            border-left: 4px solid #38a169;
            font-size: 14px;
            font-weight: 500;
            box-shadow: 0 4px 12px rgba(56, 161, 105, 0.1);
        }

        .form-section {
            display: none;
            opacity: 0;
            transform: translateY(20px);
            transition: all 0.4s ease;
        }

        .form-section.active {
            display: block;
            opacity: 1;
            transform: translateY(0);
        }

        .row {
            display: flex;
            gap: 15px;
        }

        .row .input-group {
            flex: 1;
        }

        .select-input {
            appearance: none;
            background-image: url("data:image/svg+xml;charset=UTF-8,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24' fill='none' stroke='%23666' stroke-width='2' stroke-linecap='round' stroke-linejoin='round'%3e%3cpolyline points='6,9 12,15 18,9'%3e%3c/polyline%3e%3c/svg%3e");
            background-repeat: no-repeat;
            background-position: right 18px center;
            background-size: 16px;
            padding-right: 50px;
        }

        .select-input:focus {
            background-image: url("data:image/svg+xml;charset=UTF-8,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24' fill='none' stroke='%23667eea' stroke-width='2' stroke-linecap='round' stroke-linejoin='round'%3e%3cpolyline points='6,9 12,15 18,9'%3e%3c/polyline%3e%3c/svg%3e");
        }

        .admin-badge {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 8px 20px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
            text-transform: uppercase;
            display: inline-block;
            margin-bottom: 20px;
            letter-spacing: 0.5px;
            box-shadow: 0 4px 12px rgba(102, 126, 234, 0.3);
        }

        @media (max-width: 480px) {
            body {
                padding: 15px;
                background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            }

            .main-title {
                font-size: 18px;
                top: 20px;
                left: 15px;
                right: 15px;
                text-align: center;
            }

            .container {
                max-width: 100%;
                margin-top: 60px;
            }

            .form-content {
                padding: 30px 20px;
            }

            .row {
                flex-direction: column;
                gap: 0;
            }

            .card-header {
                height: 120px;
            }

            .form-title {
                font-size: 24px;
                margin-bottom: 30px;
            }

            .form-input, .select-input {
                padding: 16px 16px 16px 50px;
                font-size: 16px;
            }

            .input-icon {
                left: 16px;
                font-size: 16px;
            }

            .submit-btn {
                padding: 16px;
                font-size: 16px;
            }

            .form-options {
                flex-direction: column;
                gap: 15px;
                align-items: flex-start;
            }
        }

        @media (min-width: 768px) {
            .main-title {
                font-size: 24px;
                top: 40px;
                left: 40px;
            }

            .container {
                max-width: 480px;
            }

            .form-card {
                box-shadow: 0 25px 80px rgba(0, 0, 0, 0.2);
            }
        }

        .submit-btn.loading {
            pointer-events: none;
        }

        .submit-btn.loading::after {
            content: '';
            position: absolute;
            width: 20px;
            height: 20px;
            top: 50%;
            left: 50%;
            margin-left: -10px;
            margin-top: -10px;
            border: 2px solid transparent;
            border-top: 2px solid white;
            border-radius: 50%;
            animation: spin 1s linear infinite;
        }

        @keyframes spin {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }

        html {
            scroll-behavior: smooth;
        }

        .form-input:focus-visible,
        .select-input:focus-visible,
        .submit-btn:focus-visible {
            outline: 2px solid #667eea;
            outline-offset: 2px;
        }
    </style>
</head>

<body>

    <div class="main-title">ADMIN PANEL</div>

    <div class="container">

        <!-- Login Form -->
        <div id="loginForm" class="form-section active">
            <div class="form-card">

                <div class="card-header">
                    <div class="card-header-content">
                        <div class="logo">
                            <img src="<?php echo e(asset('logohealth.png')); ?>" alt="LLCC3rd Healthcare Logo">
                        </div>
                        <div class="header-title">Admin Access</div>
                        <div class="header-subtitle">Sign in to admin panel</div>
                    </div>
                </div>

                <div class="form-content">

                    <div class="admin-badge">Administrator Access</div>

                    <h2 class="form-title">Admin Login</h2>

                    <?php if(session('error')): ?>
                        <div class="error">
                            <?php echo e(session('error')); ?>

                        </div>
                    <?php endif; ?>

                    <?php if(session('success')): ?>
                        <div class="success">
                            <?php echo e(session('success')); ?>

                        </div>
                    <?php endif; ?>

                    <?php if($errors->any()): ?>
                        <div class="error">
                            <?php echo e($errors->first()); ?>

                        </div>
                    <?php endif; ?>

                    <form action="<?php echo e(route('admin.login.submit')); ?>" method="POST">
                        <?php echo csrf_field(); ?>

                        <div class="input-group">
                            <i class="fas fa-user input-icon"></i>
                            <input
                                type="text"
                                class="form-input"
                                name="username"
                                placeholder="Enter username"
                                value="<?php echo e(old('username')); ?>"
                                required
                            >
                        </div>

                        <div class="input-group">
                            <i class="fas fa-lock input-icon"></i>
                            <input
                                type="password"
                                class="form-input"
                                name="password"
                                placeholder="Enter password"
                                required
                            >

                            <button type="button" class="password-toggle" onclick="togglePassword(this)">
                                <i class="fas fa-eye-slash"></i>
                            </button>
                        </div>

                        <div class="form-options">
                            <label class="remember-me">
                                <input type="checkbox" class="checkbox">
                                Remember me
                            </label>

                            <a href="#" class="forgot-password">Forgot password?</a>
                        </div>

                        <button type="submit" class="submit-btn">Sign In</button>
                    </form>

                    <div class="toggle-form">
                        <p>
                            Don't have an admin account?
                            <a href="#" onclick="toggleForm('signup'); return false;">Create Account</a>
                        </p>
                    </div>

                </div>
            </div>
        </div>

        <!-- Signup Form -->
        <div id="signupForm" class="form-section">
            <div class="form-card">

                <div class="card-header">
                    <div class="card-header-content">
                        <div class="logo">
                            <img src="<?php echo e(asset('logohealth.png')); ?>" alt="LLCC3rd Healthcare Logo">
                        </div>
                        <div class="header-title">Create Admin</div>
                        <div class="header-subtitle">Register new admin account</div>
                    </div>
                </div>

                <div class="form-content">

                    <div class="admin-badge">Create Admin Account</div>

                    <h2 class="form-title">Admin Registration</h2>

                    <form action="<?php echo e(route('admin.signup.submit')); ?>" method="POST" id="adminSignupForm">
                        <?php echo csrf_field(); ?>

                        <div class="row">
                            <div class="input-group">
                                <i class="fas fa-user input-icon"></i>
                                <input
                                    type="text"
                                    class="form-input"
                                    name="first_name"
                                    placeholder="First Name"
                                    required
                                >
                            </div>

                            <div class="input-group">
                                <i class="fas fa-user input-icon"></i>
                                <input
                                    type="text"
                                    class="form-input"
                                    name="last_name"
                                    placeholder="Last Name"
                                    required
                                >
                            </div>
                        </div>

                        <div class="input-group">
                            <i class="fas fa-at input-icon"></i>
                            <input
                                type="text"
                                class="form-input"
                                name="username"
                                placeholder="Username"
                                required
                            >
                        </div>

                        <div class="input-group">
                            <i class="fas fa-envelope input-icon"></i>
                            <input
                                type="email"
                                class="form-input"
                                name="email"
                                placeholder="Email address"
                                required
                            >
                        </div>

                        <div class="input-group">
                            <i class="fas fa-user-shield input-icon"></i>
                            <select class="select-input" name="role" required>
                                <option value="">Select Role</option>
                                <option value="admin">Admin</option>
                                <option value="moderator">Moderator</option>
                            </select>
                        </div>

                        <div class="input-group">
                            <i class="fas fa-lock input-icon"></i>
                            <input
                                type="password"
                                class="form-input"
                                name="password"
                                id="adminPassword"
                                placeholder="Create password"
                                required
                            >
                        </div>

                        <div class="input-group">
                            <i class="fas fa-lock input-icon"></i>
                            <input
                                type="password"
                                class="form-input"
                                name="confirm_password"
                                id="adminConfirmPassword"
                                placeholder="Confirm password"
                                required
                            >

                            <button type="button" class="password-toggle" onclick="togglePassword(this)">
                                <i class="fas fa-eye-slash"></i>
                            </button>
                        </div>

                        <div class="form-options">
                            <label class="remember-me">
                                <input type="checkbox" class="checkbox" required>
                                I agree to the terms and conditions
                            </label>
                        </div>

                        <button type="submit" class="submit-btn">Create Account</button>
                    </form>

                    <div class="toggle-form">
                        <p>
                            Already have an account?
                            <a href="#" onclick="toggleForm('login'); return false;">Sign In</a>
                        </p>
                    </div>

                </div>
            </div>
        </div>

    </div>

    <script>
        function toggleForm(formType) {
            const loginForm = document.getElementById('loginForm');
            const signupForm = document.getElementById('signupForm');

            if (formType === 'signup') {
                loginForm.classList.remove('active');

                setTimeout(() => {
                    signupForm.classList.add('active');
                }, 100);
            } else {
                signupForm.classList.remove('active');

                setTimeout(() => {
                    loginForm.classList.add('active');
                }, 100);
            }
        }

        function togglePassword(button) {
            const input = button.previousElementSibling;
            const icon = button.querySelector('i');

            if (input.type === 'password') {
                input.type = 'text';
                icon.classList.remove('fa-eye-slash');
                icon.classList.add('fa-eye');
            } else {
                input.type = 'password';
                icon.classList.remove('fa-eye');
                icon.classList.add('fa-eye-slash');
            }
        }

        // Password confirmation validation
        document.getElementById('adminSignupForm').addEventListener('submit', function(e) {
            const password = document.getElementById('adminPassword').value;
            const confirmPassword = document.getElementById('adminConfirmPassword').value;

            if (password !== confirmPassword) {
                e.preventDefault();
                alert('Passwords do not match!');
                return false;
            }

            const submitBtn = e.target.querySelector('.submit-btn');
            submitBtn.classList.add('loading');
            submitBtn.textContent = 'Creating Account...';
        });

        // Add loading state for login form
        document.getElementById('loginForm').addEventListener('submit', function(e) {
            const submitBtn = e.target.querySelector('.submit-btn');
            submitBtn.classList.add('loading');
            submitBtn.textContent = 'Signing In...';
        });

        // Auto-hide alerts after 5 seconds
        document.addEventListener('DOMContentLoaded', function() {
            const alerts = document.querySelectorAll('.error, .success');

            alerts.forEach(alert => {
                setTimeout(() => {
                    alert.style.opacity = '0';

                    setTimeout(() => {
                        alert.remove();
                    }, 300);
                }, 5000);
            });

            const formSections = document.querySelectorAll('.form-section');

            formSections.forEach(section => {
                section.style.transition = 'all 0.4s ease';
            });
        });

        // Prevent zoom on input focus on mobile
        document.addEventListener('DOMContentLoaded', function() {
            const inputs = document.querySelectorAll('input, select');

            inputs.forEach(input => {
                input.addEventListener('focus', function() {
                    if (window.innerWidth <= 768) {
                        this.style.fontSize = '16px';
                    }
                });
            });
        });
    </script>

</body>
</html>
<?php /**PATH C:\xampp\htdocs\PINAKA FINAL SA IT ELECT\hospital-system\resources\views/admin/admin-login.blade.php ENDPATH**/ ?>