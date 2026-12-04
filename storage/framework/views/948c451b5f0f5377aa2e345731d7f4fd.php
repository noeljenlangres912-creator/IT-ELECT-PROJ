
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Appointments - LLCDH: OPD Healthcare Portal</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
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
            padding-bottom: 100px;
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

        .main-content {
            max-width: 1200px;
            margin: 0 auto;
            padding: 30px 20px;
            position: relative;
            z-index: 1;
        }

        .status-container {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(20px);
            border-radius: 24px;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.15);
            overflow: hidden;
            margin-bottom: 30px;
            border: 1px solid rgba(255, 255, 255, 0.2);
        }

        .status-header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 25px 30px;
            text-align: center;
            position: relative;
            overflow: hidden;
        }

        .status-header::before {
            content: '';
            position: absolute;
            top: -50%;
            left: -50%;
            width: 200%;
            height: 200%;
            background: radial-gradient(circle, rgba(255,255,255,0.1) 0%, transparent 70%);
            animation: float 6s ease-in-out infinite;
        }

        .status-header h2 {
            font-size: 24px;
            margin-bottom: 8px;
            font-weight: 600;
            position: relative;
            z-index: 2;
        }

        .status-header p {
            opacity: 0.9;
            font-size: 14px;
            position: relative;
            z-index: 2;
        }

        .status-body {
            padding: 30px;
        }

        .appointment-card {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(20px);
            border-radius: 20px;
            padding: 18px;
            margin-bottom: 20px;
            border: 1px solid rgba(255, 255, 255, 0.2);
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.1);
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
            cursor: pointer;
        }

        .appointment-card::before {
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

        .appointment-card:hover::before {
            transform: scaleX(1);
        }

        .appointment-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 12px 35px rgba(0, 0, 0, 0.15);
        }

        .appointment-header {
            display: flex;
            justify-content: flex-end;
            align-items: flex-start;
            margin-bottom: 12px;
            flex-wrap: wrap;
            gap: 15px;
        }

        .appointment-info {
            flex: 1;
            min-width: 250px;
        }

        .appointment-title {
            font-size: 18px;
            font-weight: 600;
            color: #2d3748;
            margin: 6px 0;
        }

        .appointment-date {
            font-size: 16px;
            color: #4a5568;
            font-weight: 500;
            margin-bottom: 5px;
        }

        .appointment-time {
            font-size: 14px;
            color: #718096;
        }

        .datetime-row {
            display: flex;
            align-items: center;
            gap: 10px;
            margin-top: 6px;
            flex-wrap: wrap;
        }

        .datetime-pill {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            background: rgba(102, 126, 234, 0.08);
            border: 1px solid rgba(102, 126, 234, 0.18);
            padding: 6px 10px;
            border-radius: 999px;
            font-size: 13px;
            color: #4a5568;
            font-weight: 600;
        }

        .status-badge {
            padding: 8px 16px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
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

        .status-cancelled {
            background: linear-gradient(135deg, #fc8181 0%, #f56565 100%);
            color: white;
        }

        .status-completed {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
        }

        .doctor-info {
            display: flex;
            align-items: center;
            gap: 15px;
            margin-bottom: 16px;
            padding: 12px 14px;
            background: #f8fafc;
            border-radius: 12px;
            border: 1px solid #e2e8f0;
        }

        .doctor-avatar {
            width: 50px;
            height: 50px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 18px;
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

        .doctor-profile-image.loaded {
            opacity: 1;
        }

        .doctor-profile-image:hover {
            transform: scale(1.05);
        }

        .doctor-profile-image.error {
            display: none;
        }

        .doctor-initials {
            font-size: 18px;
            font-weight: 600;
            color: white;
            display: none;
        }

        .doctor-profile-image.error + .doctor-initials {
            display: flex;
        }

        .doctor-details h4 {
            font-size: 16px;
            font-weight: 600;
            color: #2d3748;
            margin-bottom: 4px;
        }

        .doctor-details p {
            font-size: 14px;
            color: #718096;
            margin-bottom: 2px;
        }

        .appointment-details {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 15px;
            margin-bottom: 20px;
        }

        .detail-item {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 12px;
            background: rgba(102, 126, 234, 0.05);
            border-radius: 10px;
        }

        .detail-icon {
            width: 35px;
            height: 35px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 14px;
        }

        .detail-content h5 {
            font-size: 12px;
            color: #718096;
            font-weight: 500;
            margin-bottom: 2px;
        }

        .detail-content p {
            font-size: 14px;
            color: #2d3748;
            font-weight: 600;
        }

        .appointment-actions {
            display: flex;
            gap: 10px;
            flex-wrap: wrap;
            justify-content: center;
            align-items: center;
            width: 100%;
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
            font-family: 'Inter', sans-serif;
        }

        /* Icon-only action buttons */
        .icon-btn {
            width: 42px;
            height: 42px;
            border-radius: 50%;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            border: none;
            cursor: pointer;
            transition: transform 0.2s ease, box-shadow 0.2s ease;
            color: #fff;
            padding: 0;
            line-height: 0;
            box-sizing: border-box;
        }

        .icon-btn i { font-size: 16px; line-height: 1; }

        .icon-btn:hover { transform: translateY(-2px); }

        .icon-primary { background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); box-shadow: 0 6px 16px rgba(102,126,234,0.35); }
        .icon-danger  { background: linear-gradient(135deg, #fc8181 0%, #f56565 100%); box-shadow: 0 6px 16px rgba(245,101,101,0.35); }
        .icon-secondary { background: #e2e8f0; color: #4a5568; box-shadow: 0 6px 16px rgba(0,0,0,0.08); }
        .icon-secondary:hover { background: #cbd5e0; }

        .btn-primary {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
        }

        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(102, 126, 234, 0.4);
        }

        .btn-danger {
            background: linear-gradient(135deg, #fc8181 0%, #f56565 100%);
            color: white;
        }

        .btn-danger:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(245, 101, 101, 0.4);
        }

        .btn-secondary {
            background: #e2e8f0;
            color: #4a5568;
        }

        .btn-secondary:hover {
            background: #cbd5e0;
            transform: translateY(-2px);
        }

        .btn-success {
            background: linear-gradient(135deg, #68d391 0%, #48bb78 100%);
            color: white;
        }

        .btn-success:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(72, 187, 120, 0.4);
        }

        .btn-warning {
            background: linear-gradient(135deg, #f6ad55 0%, #ed8936 100%);
            color: white;
        }

        .btn-warning:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(237, 137, 54, 0.4);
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

        /* Modal Styles */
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
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 25px 30px;
            text-align: center;
            position: relative;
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
            border-color: #667eea;
            background: white;
            box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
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

        .btn-success {
            background: linear-gradient(135deg, #68d391 0%, #48bb78 100%);
            color: white;
        }

        .btn-success:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(72, 187, 120, 0.4);
        }

        .btn-warning {
            background: linear-gradient(135deg, #f6ad55 0%, #ed8936 100%);
            color: white;
        }

        .btn-warning:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(237, 137, 54, 0.4);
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

        /* Modal Styles */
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
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 25px 30px;
            text-align: center;
            position: relative;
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
            border-color: #667eea;
            background: white;
            box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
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

        .alert {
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

        .alert-success {
            background: linear-gradient(135deg, #c6f6d5 0%, #9ae6b4 100%);
            color: #22543d;
            border-color: #38a169;
        }

        .alert-danger {
            background: linear-gradient(135deg, #fed7d7 0%, #feb2b2 100%);
            color: #c53030;
            border-color: #e53e3e;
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
            color: #667eea;
        }

        .no-appointments h3 {
            margin-bottom: 15px;
            color: #333;
            font-size: 24px;
        }

        .no-appointments p {
            font-size: 16px;
            opacity: 0.7;
            margin-bottom: 25px;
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

        /* Compact gradient hero like the new top style */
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

        .filter-section {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(20px);
            padding: 20px;
            border-radius: 20px;
            margin-bottom: 25px;
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.1);
            border: 1px solid rgba(255, 255, 255, 0.2);
        }

        .filter-buttons {
            display: flex;
            gap: 10px;
            flex-wrap: wrap;
        }

        .filter-btn {
            padding: 10px 16px;
            border: 2px solid #e2e8f0;
            background: white;
            color: #4a5568;
            border-radius: 25px;
            font-size: 14px;
            font-weight: 500;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .filter-btn.active {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border-color: #667eea;
        }

        .filter-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
        }

        /* Mobile Optimizations */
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

            .status-body {
                padding: 20px;
            }

            .appointment-header {
                flex-direction: column;
                align-items: flex-start;
            }

            .appointment-info {
                min-width: auto;
                width: 100%;
            }

            .appointment-title {
                font-size: 18px;
            }

            .appointment-details {
                grid-template-columns: 1fr;
                gap: 10px;
            }

            .detail-item {
                padding: 10px;
            }

            .appointment-actions {
                flex-direction: row;
                flex-wrap: wrap;
                justify-content: center;
                width: 100%;
            }

            .btn {
                width: auto;
                justify-content: center;
            }

            .filter-buttons {
                justify-content: center;
            }

            .filter-btn {
                flex: 1;
                min-width: 100px;
                text-align: center;
            }

            .back-btn {
                top: 15px;
                left: 15px;
                padding: 10px 15px;
                font-size: 14px;
            }

            .doctor-info { flex-direction: column; text-align: center; gap: 8px; padding: 12px; }

            .doctor-avatar { 
                width: 54px; 
                height: 54px; 
                font-size: 18px; 
            }

            .doctor-profile-image {
                width: 100%;
                height: 100%;
                object-fit: cover;
                border-radius: 50%;
            }

            .doctor-initials {
                font-size: 18px;
            }
        }

        @media (max-width: 480px) {
            .header h1 {
                font-size: 24px;
            }

            .header p {
                font-size: 14px;
            }

            .appointment-card { padding: 16px; border-radius: 16px; }

            .appointment-title { font-size: 16px; margin: 4px 0 6px 0; }

            .status-badge {
                font-size: 11px;
                padding: 6px 12px;
            }

            .filter-section {
                padding: 15px;
            }

            .filter-buttons {
                gap: 8px;
            }

            .filter-btn {
                font-size: 13px;
                padding: 8px 12px;
            }

            .datetime-row { justify-content: center; gap: 6px; }
            .datetime-pill { font-size: 12px; padding: 6px 9px; }
            .icon-btn { width: 38px; height: 38px; }
        }

        /* Loading animation */
        .loading {
            text-align: center;
            padding: 40px;
            color: #666;
        }

        .loading i {
            font-size: 32px;
            animation: spin 1s linear infinite;
            color: #667eea;
        }

        @keyframes spin {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }

        /* Smooth transitions */
        .appointment-card {
            animation: fadeInUp 0.5s ease;
        }

        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        /* Floating Details Card */
        .details-overlay {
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

        .details-card {
            position: fixed;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            background: white;
            border-radius: 16px;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);
            width: 90%;
            max-width: 400px;
            padding: 0;
            overflow: hidden;
            animation: slideIn 0.3s ease;
        }

        .details-card-content {
            padding: 25px;
        }

        .details-item {
            display: flex;
            align-items: center;
            gap: 15px;
            padding: 15px 0;
            border-bottom: 1px solid #f0f0f0;
        }

        .details-item:last-child {
            border-bottom: none;
        }

        .details-icon {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 16px;
            flex-shrink: 0;
        }

        .details-content {
            flex: 1;
        }

        .details-label {
            font-size: 12px;
            color: #666;
            font-weight: 500;
            margin-bottom: 4px;
        }

        .details-value {
            font-size: 16px;
            color: #333;
            font-weight: 600;
            line-height: 1.4;
        }

        .details-close-btn {
            width: 100%;
            background: #6c757d;
            color: white;
            border: none;
            padding: 15px;
            border-radius: 0 0 16px 16px;
            font-size: 14px;
            font-weight: 600;
            cursor: pointer;
            transition: background 0.3s ease;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
        }

        .details-close-btn:hover {
            background: #5a6268;
        }

        @keyframes fadeIn {
            from { opacity: 0; }
            to { opacity: 1; }
        }

        @keyframes slideIn {
            from {
                opacity: 0;
                transform: translate(-50%, -50%) scale(0.9);
            }
            to {
                opacity: 1;
                transform: translate(-50%, -50%) scale(1);
            }
        }

        @media (max-width: 480px) {
            .details-card {
                width: 95%;
                max-width: none;
            }

            .details-card-content {
                padding: 20px;
            }

            .details-item {
                padding: 12px 0;
            }

            .details-icon {
                width: 35px;
                height: 35px;
                font-size: 14px;
            }

            .details-value {
                font-size: 14px;
            }
        }
    </style>
</head>
<body>
   
    

    <div class="main-content">
        <div class="top-hero">
            <div class="icon"><i class="fas fa-calendar-check"></i></div>
            <div>
                <div class="title">Appointment History</div>
                <div class="subtitle">Track the status of your healthcare appointments</div>
            </div>
        </div>
        <?php if(session('success')): ?>
            <div class="alert alert-success">
                <i class="fas fa-check-circle"></i> <?php echo e(session('success')); ?>

            </div>
        <?php endif; ?>

        <?php if(session('error')): ?>
            <div class="alert alert-danger">
                <i class="fas fa-exclamation-circle"></i> <?php echo e(session('error')); ?>

            </div>
        <?php endif; ?>

        <?php if($errors->any()): ?>
            <div class="alert alert-danger">
                <i class="fas fa-exclamation-circle"></i> <?php echo e($errors->first()); ?>

            </div>
        <?php endif; ?>

        <!-- Filter Section -->
        <div class="filter-section">
            <div class="filter-buttons">
                <button class="filter-btn active" data-filter="all">All Appointments</button>
                <button class="filter-btn" data-filter="pending">Pending</button>
                <button class="filter-btn" data-filter="confirmed">Confirmed</button>
                <button class="filter-btn" data-filter="completed">Completed</button>
                <button class="filter-btn" data-filter="cancelled">Cancelled</button>
            </div>
        </div>

        <!-- Appointments List -->
        <div class="status-container">
           
            <div class="status-body">
                <?php $__empty_1 = true; $__currentLoopData = $appointments; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $appointment): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        <div class="appointment-card" data-status="<?php echo e($appointment->status); ?>" data-appointment-id="<?php echo e($appointment->id); ?>">
                            <div class="appointment-header">
                                <div class="status-badge status-<?php echo e($appointment->status); ?>">
                                    <?php echo e(ucfirst($appointment->status)); ?>

                                </div>
                            </div>

                            <div class="doctor-info">
                                <div class="doctor-avatar">
                                    <?php if(!empty($appointment->profile_picture)): ?>
                                        <img src="<?php echo e(asset('uploads/profile_pictures/' . $appointment->profile_picture)); ?>"
                                             alt="Dr. <?php echo e($appointment->doctor_first_name); ?> <?php echo e($appointment->doctor_last_name); ?>"
                                             class="doctor-profile-image">
                                        <div class="doctor-initials">
                                            <?php echo e(strtoupper(substr($appointment->doctor_first_name, 0, 1) . substr($appointment->doctor_last_name, 0, 1))); ?>

                                        </div>
                                    <?php else: ?>
                                        <div class="doctor-initials" style="display:flex;">
                                            <?php echo e(strtoupper(substr($appointment->doctor_first_name, 0, 1) . substr($appointment->doctor_last_name, 0, 1))); ?>

                                        </div>
                                    <?php endif; ?>
                                </div>
                                <div class="doctor-details">
                                    <h4>Dr. <?php echo e($appointment->doctor_first_name . ' ' . $appointment->doctor_last_name); ?></h4>
                                    <p><i class="fas fa-stethoscope"></i> <?php echo e($appointment->category_name); ?></p>
                                    <p><i class="fas fa-phone"></i> <?php echo e($appointment->doctor_phone ?? 'N/A'); ?></p>
                                    <div class="appointment-info">
                                        <div class="appointment-title">
                                            <?php echo e(ucwords(str_replace('_', ' ', strtolower($appointment->appointment_type)))); ?> Appointment
                                        </div>
                                        <div class="datetime-row">
                                            <span class="datetime-pill"><i class="fas fa-calendar"></i><?php echo e(\Carbon\Carbon::parse($appointment->appointment_date)->format('l, F j, Y')); ?></span>
                                            <span class="datetime-pill"><i class="fas fa-clock"></i><?php echo e(\Carbon\Carbon::parse($appointment->appointment_time)->format('g:i A')); ?></span>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="appointment-actions">
                                <?php if(in_array($appointment->status, ['pending', 'confirmed', 'rescheduled'], true)): ?>
                                    <button class="icon-btn icon-primary" title="Request Reschedule" aria-label="Request Reschedule" onclick="openRescheduleModal(<?php echo e($appointment->id); ?>, <?php echo \Illuminate\Support\Js::from($appointment->appointment_date)->toHtml() ?>, <?php echo \Illuminate\Support\Js::from($appointment->appointment_time)->toHtml() ?>)">
                                        <i class="fas fa-calendar-alt"></i>
                                    </button>
                                    <?php if($appointment->status !== 'rescheduled'): ?>
                                    <form method="POST" action="<?php echo e(route('patient.appointment.cancel')); ?>" style="display: inline;" onsubmit="return confirm('Are you sure you want to cancel this appointment?')">
                                        <?php echo csrf_field(); ?>
                                        <input type="hidden" name="appointment_id" value="<?php echo e($appointment->id); ?>">
                                        <button type="submit" class="icon-btn icon-danger" title="Cancel Appointment" aria-label="Cancel Appointment">
                                            <i class="fas fa-times"></i>
                                        </button>
                                    </form>
                                    <?php endif; ?>
                                <?php endif; ?>
                                
                                <?php if($appointment->status === 'reschedule_pending' && $appointment->reschedule_requested_by === 'doctor'): ?>
                                    <div class="reschedule-pending-notice">
                                        <p><strong>Doctor has requested to reschedule this appointment</strong></p>
                                        <p>New proposed time: <?php echo e(\Carbon\Carbon::parse($appointment->reschedule_new_date . ' ' . $appointment->reschedule_new_time)->format('F j, Y g:i A')); ?></p>
                                        <p>Reason: <?php echo e($appointment->reschedule_reason); ?></p>
                                        <div class="reschedule-actions">
                                            <form method="POST" action="<?php echo e(route('patient.appointment.approve-reschedule')); ?>" style="display: inline;">
                                                <?php echo csrf_field(); ?>
                                                <input type="hidden" name="request_id" value="<?php echo e($appointment->reschedule_request_id); ?>">
                                                <button type="submit" class="btn btn-success">
                                                    <i class="fas fa-check"></i> Accept
                                                </button>
                                            </form>
                                            <button class="btn btn-warning" onclick="openRejectModal(<?php echo e($appointment->reschedule_request_id); ?>)">
                                                <i class="fas fa-times"></i> Reject
                                            </button>
                                        </div>
                                    </div>
                                <?php endif; ?>
                                
                                <?php if($appointment->status === 'confirmed'): ?>
                                    <button class="icon-btn icon-secondary" title="Add to Calendar" aria-label="Add to Calendar" onclick="addToCalendar(<?php echo e($appointment->id); ?>)">
                                        <i class="fas fa-calendar-plus"></i>
                                    </button>
                                <?php endif; ?>
                                
                                <button class="icon-btn icon-secondary js-view-details-btn" title="View Details" aria-label="View Details" onclick="viewDetails(<?php echo e($appointment->id); ?>)">
                                    <i class="fas fa-eye"></i>
                                </button>
                            </div>
                        </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <div class="no-appointments">
                        <i class="fas fa-calendar-times"></i>
                        <h3>No Appointments Found</h3>
                        <p>You haven't booked any appointments yet.</p>
                        <a href="<?php echo e(route('patient.book-appointment')); ?>" class="btn btn-primary">
                            <i class="fas fa-calendar-plus"></i> Book Your First Appointment
                        </a>
                    </div>
                <?php endif; ?>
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
                <p>Select a new date and time for your appointment</p>
            </div>
            <div class="modal-body">
                <form method="POST" action="<?php echo e(route('patient.appointment.reschedule')); ?>" id="rescheduleForm">
                    <?php echo csrf_field(); ?>
                    <input type="hidden" name="appointment_id" id="rescheduleAppointmentId">
                    <input type="hidden" name="request_reschedule" value="1">
                    
                    <div class="form-row">
                        <div class="form-group">
                            <label for="new_date">New Date</label>
                            <input type="date" id="new_date" name="new_date" class="form-control" required>
                        </div>
                        <div class="form-group">
                            <label for="new_time">New Time</label>
                            <input type="time" id="new_time" name="new_time" class="form-control" required>
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <label for="reschedule_reason">Reason for Reschedule</label>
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
                <form method="POST" action="<?php echo e(route('patient.appointment.reject-reschedule')); ?>" id="rejectForm">
                    <?php echo csrf_field(); ?>
                    <input type="hidden" name="request_id" id="rejectRequestId">
                    <input type="hidden" name="reschedule_action" value="reject">
                    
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
        // Filter functionality
        document.querySelectorAll('.filter-btn').forEach(btn => {
            btn.addEventListener('click', function() {
                // Remove active class from all buttons
                document.querySelectorAll('.filter-btn').forEach(b => b.classList.remove('active'));
                // Add active class to clicked button
                this.classList.add('active');
                
                const filter = this.dataset.filter;
                filterAppointments(filter);
            });
        });

        function filterAppointments(status) {
            const appointments = document.querySelectorAll('.appointment-card');
            
            appointments.forEach(card => {
                if (status === 'all' || card.dataset.status === status) {
                    card.style.display = 'block';
                    card.style.animation = 'fadeInUp 0.5s ease';
                } else {
                    card.style.display = 'none';
                }
            });
        }

        // Reschedule modal functions
        function openRescheduleModal(appointmentId, currentDate, currentTime) {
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

        // Close modals when clicking outside
        document.querySelectorAll('.modal-overlay').forEach(modal => {
            modal.addEventListener('click', function(e) {
                if (e.target === this) {
                    this.classList.remove('show');
                }
            });
        });

        function addToCalendar(appointmentId) {
            // Implementation for adding to calendar
            alert('Calendar integration coming soon!');
        }

        // Auto-hide alerts after 5 seconds
        document.addEventListener('DOMContentLoaded', function() {
            const alerts = document.querySelectorAll('.alert');
            alerts.forEach(alert => {
                setTimeout(() => {
                    alert.style.opacity = '0';
                    setTimeout(() => {
                        alert.remove();
                    }, 300);
                }, 5000);
            });

            // Initialize doctor profile images
            initializeDoctorProfileImages();
        });

        // Initialize doctor profile images
        function initializeDoctorProfileImages() {
            const doctorImages = document.querySelectorAll('.doctor-profile-image');
            
            doctorImages.forEach(img => {
                // Add loading state
                img.addEventListener('load', function() {
                    this.classList.add('loaded');
                });
                
                // Handle image load error
                img.addEventListener('error', function() {
                    this.classList.add('error');
                    // Show initials fallback
                    const initials = this.parentElement.querySelector('.doctor-initials');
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

    <!-- Floating Details Card -->
    <div class="details-overlay" id="detailsModal">
        <div class="details-card">
            <div class="details-card-content" id="detailsModalBody">
                <!-- Appointment details will be loaded here by JavaScript -->
            </div>
            <button class="details-close-btn" onclick="closeDetailsModal()">
                <i class="fas fa-eye"></i> View Details
            </button>
        </div>
    </div>

    <script>
        // Close details modal when clicking outside
        document.getElementById('detailsModal').addEventListener('click', function(e) {
            if (e.target === this) {
                closeDetailsModal();
            }
        });

        function closeDetailsModal() {
            document.getElementById('detailsModal').style.display = 'none';
            document.getElementById('detailsModalBody').innerHTML = '';
        }

        function viewDetails(appointmentId) {
            // Find the appointment card and extract data
            const appointmentCard = document.querySelector(`[data-appointment-id="${appointmentId}"]`);
            if (!appointmentCard) {
                alert('Appointment not found.');
                return;
            }

            // Extract appointment data from the card
            const appointmentType = appointmentCard.querySelector('.appointment-title')?.textContent.replace(' Appointment', '') || '';
            const appointmentDate = appointmentCard.querySelector('.datetime-pill i.fa-calendar')?.parentElement.textContent.trim() || appointmentCard.querySelector('.appointment-date')?.textContent.trim() || '';
            const appointmentTime = appointmentCard.querySelector('.datetime-pill i.fa-clock')?.parentElement.textContent.trim() || appointmentCard.querySelector('.appointment-time')?.textContent.trim() || '';
            const doctorName = appointmentCard.querySelector('.doctor-details h4')?.textContent || '';
            const category = appointmentCard.querySelector('.doctor-details p:first-of-type')?.textContent.trim() || '';
            const phone = appointmentCard.querySelector('.doctor-details p:last-of-type')?.textContent.trim() || '';
            
            // Get reason and symptoms from detail items
            const reasonElement = appointmentCard.querySelector('.detail-item:nth-child(2) .detail-content p');
            const symptomsElement = appointmentCard.querySelector('.detail-item:nth-child(3) .detail-content p');
            const bookedOnElement = appointmentCard.querySelector('.detail-item:last-child .detail-content p');
            
            const reason = reasonElement ? reasonElement.textContent : 'Not specified';
            const symptoms = symptomsElement ? symptomsElement.textContent : 'Not specified';
            const bookedOn = bookedOnElement ? bookedOnElement.textContent : 'Not available';

            // Show the floating modal
            const modal = document.getElementById('detailsModal');
            const modalBody = document.getElementById('detailsModalBody');
            
            // Clear previous content
            modalBody.innerHTML = '';
            
            // Create details list
            const detailsList = document.createElement('ul');
            detailsList.classList.add('details-list');

            // Appointment Type
            const appointmentTypeItem = document.createElement('li');
            appointmentTypeItem.classList.add('details-item');
            appointmentTypeItem.innerHTML = `
                <div class="details-icon"><i class="fas fa-stethoscope"></i></div>
                <div class="details-content">
                    <div class="details-label">Appointment Type</div>
                    <div class="details-value">${appointmentType}</div>
                </div>
            `;
            detailsList.appendChild(appointmentTypeItem);

            // Reason
            const reasonItem = document.createElement('li');
            reasonItem.classList.add('details-item');
            reasonItem.innerHTML = `
                <div class="details-icon"><i class="fas fa-clipboard-list"></i></div>
                <div class="details-content">
                    <div class="details-label">Reason</div>
                    <div class="details-value">${reason}</div>
                </div>
            `;
            detailsList.appendChild(reasonItem);

            // Symptoms
            const symptomsItem = document.createElement('li');
            symptomsItem.classList.add('details-item');
            symptomsItem.innerHTML = `
                <div class="details-icon"><i class="fas fa-thermometer-half"></i></div>
                <div class="details-content">
                    <div class="details-label">Symptoms</div>
                    <div class="details-value">${symptoms}</div>
                </div>
            `;
            detailsList.appendChild(symptomsItem);

            // Booked On
            const bookedOnItem = document.createElement('li');
            bookedOnItem.classList.add('details-item');
            bookedOnItem.innerHTML = `
                <div class="details-icon"><i class="fas fa-calendar-plus"></i></div>
                <div class="details-content">
                    <div class="details-label">Booked On</div>
                    <div class="details-value">${bookedOn}</div>
                </div>
            `;
            detailsList.appendChild(bookedOnItem);

            modalBody.appendChild(detailsList);
            modal.style.display = 'block';
        }

        // Make entire card open details, but ignore clicks on interactive elements
        document.addEventListener('click', function(e){
            const interactive = e.target.closest('form, a');
            if (interactive) { return; }
            const card = e.target.closest('.appointment-card');
            if (!card) { return; }
            const id = card.getAttribute('data-appointment-id');
            if (id) { viewDetails(id); }
        });

        // Ensure eye icon triggers reliably even if inline handler is blocked by preventDefault elsewhere
        document.addEventListener('click', function(e){
            const btn = e.target.closest('.js-view-details-btn');
            if (!btn) return;
            e.preventDefault();
            const card = btn.closest('.appointment-card');
            if (!card) return;
            const id = card.getAttribute('data-appointment-id');
            if (id) { viewDetails(id); }
        });
    </script>
</body>
</html>

<?php if ($__env->exists('patients.bottom_nav')) echo $__env->make('patients.bottom_nav', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\testingdsd\hospital-system\resources\views/patients/appointment-status.blade.php ENDPATH**/ ?>