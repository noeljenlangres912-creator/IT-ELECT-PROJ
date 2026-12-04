
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Customer Service - LLCC3rd Healthcare</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@300;400;500;600;700&display=swap" rel="stylesheet">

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
            display: flex;
            align-items: center;
            justify-content: center;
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

        .container {
            max-width: 800px;
            width: 90%;
            margin: 40px auto;
            position: relative;
            z-index: 1;
        }

        .service-card {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(20px);
            border-radius: 24px;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.15);
            overflow: hidden;
            border: 1px solid rgba(255, 255, 255, 0.2);
            animation: slideInUp 0.6s ease;
        }

        @keyframes slideInUp {
            from { opacity: 0; transform: translateY(30px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .card-header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 40px 30px;
            text-align: center;
            position: relative;
            overflow: hidden;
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
        }

        .icon-wrapper {
            width: 80px;
            height: 80px;
            background: rgba(255, 255, 255, 0.2);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 20px;
            backdrop-filter: blur(10px);
            border: 3px solid rgba(255, 255, 255, 0.3);
            animation: pulse 2s infinite;
        }

        @keyframes pulse {
            0%, 100% { transform: scale(1); }
            50% { transform: scale(1.05); }
        }

        .icon-wrapper i {
            font-size: 40px;
            color: white;
        }

        .card-header h1 {
            font-size: 32px;
            margin-bottom: 10px;
            font-weight: 700;
            text-shadow: 0 2px 4px rgba(0,0,0,0.3);
        }

        .card-header p {
            opacity: 0.95;
            font-size: 16px;
            font-weight: 300;
        }

        .card-body {
            padding: 40px 30px;
        }

        .info-section {
            margin-bottom: 30px;
        }

        .info-section h2 {
            color: #333;
            font-size: 24px;
            margin-bottom: 15px;
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .info-section h2 i {
            color: #667eea;
            font-size: 28px;
        }

        .info-section p {
            color: #666;
            font-size: 16px;
            line-height: 1.8;
            margin-bottom: 20px;
        }

        .email-box {
            background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
            border: 2px solid #667eea;
            border-radius: 12px;
            padding: 25px;
            margin: 25px 0;
            text-align: center;
            transition: all 0.3s ease;
        }

        .email-box:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 25px rgba(102, 126, 234, 0.2);
        }

        .email-box i {
            font-size: 32px;
            color: #667eea;
            margin-bottom: 15px;
            display: block;
        }

        .email-box .email-label {
            font-size: 14px;
            color: #666;
            margin-bottom: 10px;
            font-weight: 500;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .email-box .email-address {
            font-size: 20px;
            color: #667eea;
            font-weight: 600;
            word-break: break-all;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
        }

        .email-box .email-address a {
            color: #667eea;
            text-decoration: none;
            transition: color 0.3s ease;
        }

        .email-box .email-address a:hover {
            color: #764ba2;
        }

        .copy-btn {
            background: #667eea;
            color: white;
            border: none;
            padding: 10px 20px;
            border-radius: 8px;
            cursor: pointer;
            font-size: 14px;
            font-weight: 600;
            margin-top: 15px;
            transition: all 0.3s ease;
            display: inline-flex;
            align-items: center;
            gap: 8px;
        }

        .copy-btn:hover {
            background: #764ba2;
            transform: translateY(-2px);
            box-shadow: 0 4px 15px rgba(102, 126, 234, 0.4);
        }

        .copy-btn.copied {
            background: #28a745;
        }

        .features-list {
            list-style: none;
            padding: 0;
            margin: 20px 0;
        }

        .features-list li {
            padding: 15px 20px;
            margin-bottom: 10px;
            background: #f8f9fa;
            border-radius: 10px;
            border-left: 4px solid #667eea;
            display: flex;
            align-items: center;
            gap: 15px;
            transition: all 0.3s ease;
        }

        .features-list li:hover {
            background: #e9ecef;
            transform: translateX(5px);
        }

        .features-list li i {
            color: #667eea;
            font-size: 20px;
            width: 24px;
            text-align: center;
        }

        .features-list li span {
            color: #333;
            font-size: 15px;
            line-height: 1.6;
        }

        .back-btn {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            color: #667eea;
            text-decoration: none;
            font-weight: 600;
            font-size: 16px;
            margin-top: 30px;
            transition: all 0.3s ease;
            padding: 12px 20px;
            background: #f8f9fa;
            border-radius: 10px;
        }

        .back-btn:hover {
            color: #764ba2;
            transform: translateX(-5px);
            background: #e9ecef;
        }

        .back-btn i {
            font-size: 18px;
        }

        .alert {
            padding: 15px 20px;
            border-radius: 10px;
            margin-bottom: 20px;
            display: flex;
            align-items: center;
            gap: 12px;
            font-size: 14px;
            animation: slideInRight 0.5s ease;
        }

        @keyframes slideInRight {
            from { opacity: 0; transform: translateX(20px); }
            to { opacity: 1; transform: translateX(0); }
        }

        .alert-success {
            background: #d4edda;
            color: #155724;
            border-left: 4px solid #28a745;
        }

        .alert-success i {
            color: #28a745;
        }

        @media (max-width: 768px) {
            .container {
                width: 95%;
                margin: 20px auto;
            }

            .card-header {
                padding: 30px 20px;
            }

            .card-header h1 { font-size: 24px; }
            .card-header p { font-size: 14px; }
            .card-body { padding: 30px 20px; }
            .info-section h2 { font-size: 20px; }
            .email-box { padding: 20px; }
            .email-box .email-address { font-size: 16px; }
            .icon-wrapper { width: 60px; height: 60px; }
            .icon-wrapper i { font-size: 30px; }
        }

        @media (max-width: 480px) {
            .card-header h1 { font-size: 20px; }
            .info-section h2 { font-size: 18px; }

            .email-box .email-address {
                font-size: 14px;
                flex-direction: column;
                gap: 5px;
            }

            .features-list li {
                padding: 12px 15px;
                font-size: 14px;
            }
        }
    </style>
</head>

<body>

    
    

    <div class="container">
        <div class="service-card">

            <div class="card-header">
                <div class="card-header-content">
                    <div class="icon-wrapper">
                        <i class="fas fa-headset"></i>
                    </div>
                    <h1>Customer Service</h1>
                    <p>We're here to help you with any issues or concerns</p>
                </div>
            </div>

            <div class="card-body">

                <div class="info-section">
                    <h2><i class="fas fa-exclamation-triangle"></i> Experiencing Issues?</h2>
                    <p>If you encounter any bugs, glitches, or technical issues while using our system, please don't hesitate to contact us. We're committed to providing you with the best possible experience.</p>
                </div>

                <div class="email-box">
                    <i class="fas fa-envelope"></i>
                    <div class="email-label">Contact Us Via Email</div>

                    <div class="email-address">
                        <i class="fas fa-at"></i>
                        <a href="mailto:alexa20238080@gmail.com" id="email-link">
                            alexa20238080@gmail.com
                        </a>
                    </div>

                    <button type="button" class="copy-btn" onclick="copyEmail()">
                        <i class="fas fa-copy"></i>
                        <span id="copy-text">Copy Email Address</span>
                    </button>
                </div>

                <div class="info-section">
                    <h2><i class="fas fa-info-circle"></i> What to Include in Your Email</h2>

                    <ul class="features-list">
                        <li>
                            <i class="fas fa-check-circle"></i>
                            <span><strong>Description of the issue:</strong> Please provide a detailed description of the bug or glitch you encountered.</span>
                        </li>

                        <li>
                            <i class="fas fa-check-circle"></i>
                            <span><strong>Steps to reproduce:</strong> If possible, include the steps you took that led to the issue.</span>
                        </li>

                        <li>
                            <i class="fas fa-check-circle"></i>
                            <span><strong>Screenshots:</strong> If applicable, attach screenshots that show the problem.</span>
                        </li>

                        <li>
                            <i class="fas fa-check-circle"></i>
                            <span><strong>Browser/Device information:</strong> Let us know what browser and device you're using.</span>
                        </li>

                        <li>
                            <i class="fas fa-check-circle"></i>
                            <span><strong>Your account information:</strong> Include your username or email (if comfortable sharing) to help us investigate.</span>
                        </li>
                    </ul>
                </div>

                <div class="info-section">
                    <h2><i class="fas fa-clock"></i> Response Time</h2>
                    <p>We aim to respond to all customer service inquiries within 24-48 hours. For urgent issues, please mark your email as "URGENT" in the subject line.</p>
                </div>

                <a href="javascript:history.back()" class="back-btn">
                    <i class="fas fa-arrow-left"></i>
                    <span>Go Back</span>
                </a>

            </div>
        </div>
    </div>

    <script>
        function copyEmail() {
            const email = 'alshergenodepanon@gmail.com';
            const copyBtn = document.querySelector('.copy-btn');
            const copyText = document.getElementById('copy-text');

            const textarea = document.createElement('textarea');
            textarea.value = email;
            textarea.style.position = 'fixed';
            textarea.style.opacity = '0';

            document.body.appendChild(textarea);
            textarea.select();
            textarea.setSelectionRange(0, 99999);

            try {
                document.execCommand('copy');

                copyBtn.classList.add('copied');
                copyText.innerHTML = '<i class="fas fa-check"></i> Copied!';

                showAlert('Email address copied to clipboard!', 'success');

                setTimeout(() => {
                    copyBtn.classList.remove('copied');
                    copyText.innerHTML = '<i class="fas fa-copy"></i> Copy Email Address';
                }, 2000);

            } catch (err) {
                console.error('Failed to copy:', err);
                showAlert('Failed to copy. Please copy manually.', 'error');

            } finally {
                document.body.removeChild(textarea);
            }
        }

        function showAlert(message, type) {
            const existingAlert = document.querySelector('.alert');

            if (existingAlert) {
                existingAlert.remove();
            }

            const alert = document.createElement('div');
            alert.className = `alert alert-${type}`;

            alert.innerHTML = `
                <i class="fas fa-${type === 'success' ? 'check-circle' : 'exclamation-circle'}"></i>
                <span>${message}</span>
            `;

            const cardBody = document.querySelector('.card-body');
            cardBody.insertBefore(alert, cardBody.firstChild);

            setTimeout(() => {
                alert.style.opacity = '0';
                alert.style.transform = 'translateX(20px)';

                setTimeout(() => alert.remove(), 300);
            }, 5000);
        }

        document.getElementById('email-link').addEventListener('click', function(e) {
            console.log('Email link clicked');
        });
    </script>
<?php if ($__env->exists('patients.bottom_nav')) echo $__env->make('patients.bottom_nav', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
</body>
</html>
<?php /**PATH C:\xampp\htdocs\testingdsd\hospital-system\resources\views/patients/customer-service.blade.php ENDPATH**/ ?>