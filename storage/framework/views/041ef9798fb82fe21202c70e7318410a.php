<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Book Appointment - LLCC3rd Healthcare</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/canvas-confetti@1.9.2/dist/confetti.browser.min.js"></script>
    <style>
        /* Import Roboto font */
        @import url('https://fonts.googleapis.com/css2?family=Roboto:wght@300;400;500;600;700&display=swap');
        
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
            padding: 25px 20px;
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
        }

        .form-container {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(20px);
            border-radius: 24px;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.15);
            overflow: visible;
            margin-bottom: 30px;
            border: 1px solid rgba(255, 255, 255, 0.2);
        }

        .form-header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 25px 30px;
            text-align: center;
            position: relative;
            overflow: hidden;
        }

        .form-header::before {
            content: '';
            position: absolute;
            top: -50%;
            left: -50%;
            width: 200%;
            height: 200%;
            background: radial-gradient(circle, rgba(255,255,255,0.1) 0%, transparent 70%);
            animation: float 6s ease-in-out infinite;
        }

        .form-header h2 {
            font-size: 24px;
            margin-bottom: 8px;
            font-weight: 600;
            position: relative;
            z-index: 2;
        }

        .form-header p {
            opacity: 0.9;
            font-size: 14px;
            position: relative;
            z-index: 2;
        }

        .form-body {
            padding: 30px;
        }

        .form-group {
            margin-bottom: 25px;
        }

        .form-group label {
            display: block;
            margin-bottom: 10px;
            font-weight: 600;
            color: #333;
            font-size: 14px;
        }

        .form-control {
            width: 100%;
            padding: 14px 18px 14px 50px;
            border: 2px solid #e8eaed;
            border-radius: 50px;
            font-size: 15px;
            transition: all 0.3s ease;
            background: #f8f9fa;
            font-family: 'Roboto', sans-serif;
            position: relative;
            font-weight: 500;
            color: #2d3748;
            text-overflow: ellipsis;
            white-space: nowrap;
            overflow: hidden;
        }

        .form-control:focus {
            outline: none;
            border-color: #667eea;
            background: white;
            box-shadow: 0 0 0 4px rgba(102, 126, 234, 0.1);
            transform: translateY(-2px);
        }

        .form-control::placeholder {
            color: #a0aec0;
            font-weight: 400;
        }

        /* Enhanced Input Groups */
        .enhanced-input-group {
            position: relative;
            margin-bottom: 20px;
        }

        .input-icon {
            position: absolute;
            left: 18px;
            top: 50%;
            transform: translateY(-50%);
            color: #a0aec0;
            font-size: 16px;
            z-index: 2;
            transition: color 0.3s ease;
            pointer-events: none;
            width: 16px;
            text-align: center;
            flex-shrink: 0;
        }

        .enhanced-input-group .form-control:focus + .input-icon {
            color: #73ADFF;
        }

        /* Floating Labels */
        .floating-label-group {
            position: relative;
            margin-bottom: 25px;
        }

        .floating-label {
            position: absolute;
            left: 20px;
            top: 50%;
            transform: translateY(-50%);
            color: #a0aec0;
            font-size: 16px;
            font-weight: 500;
            transition: all 0.3s ease;
            pointer-events: none;
            background: #f8f9fa;
            padding: 0 8px;
            border-radius: 4px;
        }

        .floating-label-group .form-control:focus + .floating-label,
        .floating-label-group .form-control:not(:placeholder-shown) + .floating-label {
            top: 0;
            font-size: 12px;
            color: #73ADFF;
            background: white;
            transform: translateY(-50%);
        }

        /* Enhanced Select */
        .enhanced-select {
            position: relative;
            cursor: pointer;
        }

        .enhanced-select .form-control {
            appearance: none;
            background-image: url("data:image/svg+xml;charset=UTF-8,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24' fill='none' stroke='%23666' stroke-width='2' stroke-linecap='round' stroke-linejoin='round'%3e%3cpolyline points='6,9 12,15 18,9'%3e%3c/polyline%3e%3c/svg%3e");
            background-repeat: no-repeat;
            background-position: right 20px center;
            background-size: 16px;
            padding-right: 50px;
            border-radius: 50px;
            text-overflow: ellipsis;
            white-space: nowrap;
            overflow: hidden;
        }

        .enhanced-select .form-control:focus {
            background-image: url("data:image/svg+xml;charset=UTF-8,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24' fill='none' stroke='%2373ADFF' stroke-width='2' stroke-linecap='round' stroke-linejoin='round'%3e%3cpolyline points='6,9 12,15 18,9'%3e%3c/polyline%3e%3c/svg%3e");
        }

        /* Enhanced Textarea */
        .enhanced-textarea {
            position: relative;
        }

        .enhanced-textarea .form-control {
            resize: vertical;
            min-height: 100px;
            line-height: 1.6;
            border-radius: 25px;
            white-space: normal;
            overflow: visible;
            text-overflow: unset;
        }

        .enhanced-textarea .input-icon {
            top: 20px;
            transform: none;
            left: 18px;
            width: 16px;
            text-align: center;
            flex-shrink: 0;
        }

        /* Input Animations */
        .form-control:focus {
            animation: inputFocus 0.3s ease;
        }

        @keyframes inputFocus {
            0% { transform: translateY(-2px) scale(1); }
            50% { transform: translateY(-2px) scale(1.02); }
            100% { transform: translateY(-2px) scale(1); }
        }

        /* Input Validation States */
        .form-control.is-valid {
            border-color: #28a745;
            background: #f8fff9;
        }

        .form-control.is-valid:focus {
            border-color: #28a745;
            box-shadow: 0 0 0 4px rgba(40, 167, 69, 0.1);
        }

        .form-control.is-invalid {
            border-color: #dc3545;
            background: #fff8f8;
        }

        .form-control.is-invalid:focus {
            border-color: #dc3545;
            box-shadow: 0 0 0 4px rgba(220, 53, 69, 0.1);
        }

        /* Input Success/Error Icons */
        .input-status-icon {
            position: absolute;
            right: 18px;
            top: 50%;
            transform: translateY(-50%);
            font-size: 16px;
            z-index: 2;
            pointer-events: none;
            width: 16px;
            text-align: center;
            flex-shrink: 0;
        }

        .input-status-icon.success {
            color: #28a745;
        }

        .input-status-icon.error {
            color: #dc3545;
        }

        .form-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 25px;
        }

        .btn {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 16px 32px;
            border: none;
            border-radius: 12px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            text-decoration: none;
            display: inline-block;
            text-align: center;
            font-family: 'Inter', sans-serif;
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

        .btn:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 25px rgba(102, 126, 234, 0.4);
        }

        .btn-secondary {
            background: #6c757d;
        }

        .btn-secondary:hover {
            background: #5a6268;
        }

        .btn-timetree {
            background: linear-gradient(135deg, #4CAF50 0%, #45a049 100%);
            color: white;
        }

        .btn-timetree:hover {
            background: linear-gradient(135deg, #45a049 0%, #3d8b40 100%);
            transform: translateY(-3px);
            box-shadow: 0 8px 25px rgba(76, 175, 80, 0.4);
        }

        .calendar-alert {
            position: fixed;
            top: 20px;
            right: 20px;
            z-index: 1000;
            max-width: 400px;
            animation: slideInRight 0.3s ease;
        }

        @keyframes slideInRight {
            from {
                transform: translateX(100%);
                opacity: 0;
            }
            to {
                transform: translateX(0);
                opacity: 1;
            }
        }

        /* Custom Calendar Styles */
        .custom-date-picker {
            position: relative;
            display: flex;
            align-items: center;
        }

        .custom-date-picker .form-control {
            padding-right: 50px;
            flex: 1;
            min-width: 0;
        }

        .calendar-toggle-btn {
            position: absolute;
            right: 15px;
            top: 50%;
            transform: translateY(-50%);
            background: none;
            border: none;
            color: #73ADFF;
            font-size: 18px;
            cursor: pointer;
            padding: 5px;
            border-radius: 6px;
            transition: all 0.3s ease;
            flex-shrink: 0;
            z-index: 3;
        }

        .calendar-toggle-btn:hover {
            background: rgba(115, 173, 255, 0.1);
            color: #5a8fd8;
        }

       .custom-calendar {
    position: fixed !important;
    top: 50% !important;
    left: 50% !important;
    transform: translate(-50%, -50%) !important;
    background: #ffffff !important;
    border: 2px solid #e8eaed;
    border-radius: 16px;
    box-shadow: 0 25px 80px rgba(0, 0, 0, 0.45);
    z-index: 2147483003 !important;
    margin-top: 0;
    display: none;
    width: 92%;
    max-width: 340px;
    opacity: 1 !important;
    filter: none !important;
    pointer-events: auto !important;
    isolation: isolate;
}

.calendar-overlay {
    position: fixed !important;
    inset: 0;
    background: rgba(0, 0, 0, 0.4);
    z-index: 2147483002 !important;
    display: none;
}

        .custom-calendar.show {
            display: block;
            animation: calendarPopIn 0.25s ease forwards;
        }

        @keyframes calendarPopIn {
            from {
                opacity: 0;
                transform: translate(-50%, -50%) scale(0.92);
            }
            to {
                opacity: 1;
                transform: translate(-50%, -50%) scale(1);
            }
        }

        .calendar-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 15px 48px 15px 16px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border-radius: 14px 14px 0 0;
            position: relative;
        }

        .calendar-close-btn {
            position: absolute;
            top: 50%;
            right: 12px;
            transform: translateY(-50%);
            background: rgba(255, 255, 255, 0.2);
            border: none;
            color: white;
            width: 32px;
            height: 32px;
            border-radius: 50%;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 16px;
            transition: all 0.25s ease;
            z-index: 2;
        }

        .calendar-close-btn:hover {
            background: rgba(255, 255, 255, 0.35);
            transform: translateY(-50%) scale(1.08);
        }

        .calendar-nav-btn {
            background: none;
            border: none;
            color: white;
            font-size: 16px;
            cursor: pointer;
            padding: 8px;
            border-radius: 6px;
            transition: all 0.3s ease;
        }

        .calendar-nav-btn:hover {
            background: rgba(255, 255, 255, 0.2);
        }

        .calendar-title {
            font-weight: 600;
            font-size: 16px;
        }

        .calendar-weekdays {
            display: grid;
            grid-template-columns: repeat(7, 1fr);
            background: #f8f9fa;
            border-bottom: 1px solid #e8eaed;
        }

        .calendar-weekdays div {
            padding: 12px 8px;
            text-align: center;
            font-weight: 600;
            font-size: 12px;
            color: #666;
        }

        .calendar-days {
            display: grid;
            grid-template-columns: repeat(7, 1fr);
            padding: 10px;
            gap: 2px;
        }

        .calendar-day {
            aspect-ratio: 1;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 8px;
            cursor: pointer;
            font-size: 14px;
            font-weight: 500;
            transition: all 0.3s ease;
            border: 2px solid transparent;
        }

        .calendar-day:hover {
            background: rgba(115, 173, 255, 0.1);
            border-color: #73ADFF;
        }

        .calendar-day.selected {
            background: #667eea;
            color: white;
            border-color: #667eea;
        }

        .calendar-day.today {
            background: rgba(102, 126, 234, 0.2);
            border-color: #667eea;
            font-weight: 600;
        }

        .calendar-day.other-month {
            color: #ccc;
            cursor: not-allowed;
        }

        .calendar-day.disabled {
            color: #c5c5c5;
            cursor: not-allowed;
            background: #f3f4f6;
            position: relative;
            opacity: 0.55;
        }

        .calendar-day.disabled:hover {
            background: #f3f4f6;
            border-color: transparent;
        }

        /* No emoji markers – keep calendar clean */

        .calendar-actions {
            display: flex;
            justify-content: space-between;
            padding: 15px 20px;
            border-top: 1px solid #e8eaed;
            background: #f8f9fa;
            border-radius: 0 0 10px 10px;
        }

        .calendar-action-btn {
            background: none;
            border: none;
            color: #667eea;
            font-weight: 600;
            cursor: pointer;
            padding: 8px 16px;
            border-radius: 6px;
            transition: all 0.3s ease;
            font-size: 14px;
        }

        .calendar-action-btn:hover {
            background: rgba(102, 126, 234, 0.1);
        }

        /* Mobile optimizations for calendar */
        @media (max-width: 768px) {
            .custom-calendar {
                position: fixed;
                top: 50%;
                left: 50%;
                transform: translate(-50%, -50%);
                width: 92%;
                max-width: 350px;
                margin-top: 0;
                z-index: 10050;
            }

            .calendar-day {
                font-size: 16px;
                padding: 8px;
            }

            .calendar-weekdays div {
                font-size: 13px;
                padding: 10px 6px;
            }

            .calendar-header {
                padding: 20px;
            }

            .calendar-title {
                font-size: 18px;
            }

            .calendar-actions {
                padding: 20px;
            }

            .calendar-action-btn {
                font-size: 16px;
                padding: 12px 20px;
            }

            /* Mobile input optimizations */
            .form-control {
                font-size: 16px; /* Prevents zoom on iOS */
                padding: 14px 16px 14px 50px;
                border-radius: 50px;
                text-overflow: ellipsis;
                white-space: nowrap;
                overflow: hidden;
            }

            .search-input {
                font-size: 14px;
            }

            .filter-select {
                font-size: 14px;
            }

            .input-icon {
                font-size: 15px;
                left: 18px;
                width: 16px;
                text-align: center;
            }

            .enhanced-textarea .form-control {
                min-height: 90px;
                border-radius: 25px;
                white-space: normal;
                overflow: visible;
                text-overflow: unset;
            }

            .enhanced-textarea .input-icon {
                top: 18px;
                left: 18px;
                width: 16px;
                text-align: center;
            }

            .search-input,
            .filter-select {
                font-size: 15px;
                padding: 14px 16px 14px 50px;
                border-radius: 50px;
            }

            .search-icon {
                font-size: 15px;
                left: 18px;
                width: 16px;
                text-align: center;
            }

            .input-status-icon {
                right: 18px;
                width: 16px;
                text-align: center;
            }

            .search-filter-section {
                padding: 10px;
                margin-bottom: 12px;
            }

            .search-filter-row {
                gap: 10px;
            }

            /* Mobile booking form optimizations */
            .booking-form {
                width: 95%;
                max-width: none;
                max-height: 85vh;
            }

            .booking-header {
                padding: 20px 25px;
            }

            .booking-header h3 {
                font-size: 20px;
            }

            .booking-header p {
                font-size: 14px;
            }

            .booking-body {
                padding: 20px 25px 25px;
                max-height: 55vh;
            }

            .booking-close-btn {
                width: 30px;
                height: 30px;
                font-size: 16px;
                top: 12px;
                right: 15px;
            }
        }

        /* Calendar overlay for mobile */
        .calendar-overlay {
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: rgba(0, 0, 0, 0.4);
            /* No backdrop-filter – prevents blur on the calendar */
            z-index: 99990;
            display: none;
            transition: opacity 0.2s ease;
        }

        .calendar-overlay.hide {
            opacity: 0;
        }

        .custom-calendar.hide {
            animation: calendarPopOut 0.2s ease forwards;
        }

        @keyframes calendarPopOut {
            from {
                opacity: 1;
                transform: translate(-50%, -50%) scale(1);
            }
            to {
                opacity: 0;
                transform: translate(-50%, -50%) scale(0.92);
            }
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
        }

        .alert-success {
            background: #d4edda;
            color: #155724;
            border-color: #28a745;
        }

        .alert-danger {
            background: #f8d7da;
            color: #721c24;
            border-color: #dc3545;
        }

        .search-filter-section {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(20px);
            padding: 12px;
            border-radius: 24px;
            margin-bottom: 15px;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.15);
            border: 1px solid rgba(255, 255, 255, 0.2);
        }

        .search-filter-row {
            display: grid;
            grid-template-columns: 1fr auto;
            gap: 10px;
            align-items: end;
        }

        .search-group {
            position: relative;
        }

        .search-input {
            width: 100%;
            padding: 14px 18px 14px 50px;
            border: 2px solid #e8eaed;
            border-radius: 50px;
            font-size: 15px;
            transition: all 0.3s ease;
            background: #f8f9fa;
            font-family: 'Roboto', sans-serif;
            font-weight: 500;
            color: #2d3748;
            text-overflow: ellipsis;
            white-space: nowrap;
            overflow: hidden;
        }

        .search-input:focus {
            outline: none;
            border-color: #667eea;
            background: white;
            box-shadow: 0 0 0 4px rgba(102, 126, 234, 0.1);
            transform: translateY(-2px);
        }

        .search-icon {
            position: absolute;
            left: 18px;
            top: 50%;
            transform: translateY(-50%);
            color: #a0aec0;
            font-size: 16px;
            transition: color 0.3s ease;
            width: 16px;
            text-align: center;
            flex-shrink: 0;
        }

        .search-group:focus-within .search-icon {
            color: #73ADFF;
        }

        .filter-group {
            min-width: 220px;
        }

        .filter-select {
            width: 100%;
            padding: 14px 18px 14px 50px;
            border: 2px solid #e8eaed;
            border-radius: 50px;
            font-size: 15px;
            transition: all 0.3s ease;
            background: #f8f9fa;
            cursor: pointer;
            font-family: 'Roboto', sans-serif;
            font-weight: 500;
            color: #2d3748;
            appearance: none;
            background-image: url("data:image/svg+xml;charset=UTF-8,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24' fill='none' stroke='%23666' stroke-width='2' stroke-linecap='round' stroke-linejoin='round'%3e%3cpolyline points='6,9 12,15 18,9'%3e%3c/polyline%3e%3c/svg%3e");
            background-repeat: no-repeat;
            background-position: right 18px center;
            background-size: 14px;
            padding-right: 45px;
            text-overflow: ellipsis;
            white-space: nowrap;
            overflow: hidden;
        }

        .filter-select:focus {
            outline: none;
            border-color: #667eea;
            background-color: white;
            background-image: url("data:image/svg+xml;charset=UTF-8,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24' fill='none' stroke='%23667eea' stroke-width='2' stroke-linecap='round' stroke-linejoin='round'%3e%3cpolyline points='6,9 12,15 18,9'%3e%3c/polyline%3e%3c/svg%3e");
            box-shadow: 0 0 0 4px rgba(102, 126, 234, 0.1);
            transform: translateY(-2px);
            border-radius: 50px;
        }

        .doctor-card {
            border: 2px solid #e8eaed;
            border-radius: 24px;
            padding: 25px;
            margin-bottom: 20px;
            cursor: pointer;
            transition: all 0.3s ease;
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(20px);
            position: relative;
            overflow: hidden;
            border: 1px solid rgba(255, 255, 255, 0.2);
        }

        .doctor-card::before {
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

        .doctor-card:hover::before {
            transform: scaleX(1);
        }

        .doctor-card::after {
            content: 'Click to select';
            position: absolute;
            top: 15px;
            right: 20px;
            background: rgba(102, 126, 234, 0.1);
            color: #667eea;
            padding: 6px 12px;
            border-radius: 20px;
            font-size: 11px;
            font-weight: 600;
            opacity: 0;
            transition: opacity 0.3s ease;
        }

        .doctor-card:hover::after {
            opacity: 1;
        }

        .doctor-card.selected::after {
            content: 'Selected';
            background: rgba(220, 53, 69, 0.1);
            color: #dc3545;
            opacity: 1;
        }

        .doctor-card:hover {
            border-color: #667eea;
            background: rgba(255, 255, 255, 0.98);
            transform: translateY(-3px);
            box-shadow: 0 8px 25px rgba(102, 126, 234, 0.15);
        }

        .doctor-card.selected {
            border-color: #667eea;
            background: linear-gradient(135deg, rgba(102, 126, 234, 0.05) 0%, rgba(118, 75, 162, 0.05) 100%);
            transform: translateY(-3px);
            box-shadow: 0 8px 25px rgba(102, 126, 234, 0.2);
        }

        .doctor-info {
            display: flex;
            align-items: center;
            gap: 20px;
        }

        .doctor-avatar {
            width: 70px;
            height: 70px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 26px;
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
            font-size: 26px;
            font-weight: 600;
            color: white;
            display: none;
        }

        .doctor-profile-image.error + .doctor-initials {
            display: flex;
        }

        .doctor-details h3 {
            margin-bottom: 8px;
            color: #333;
            font-size: 20px;
            font-weight: 600;
        }

        .doctor-details p {
            color: #666;
            font-size: 14px;
            margin-bottom: 5px;
        }

        .availability-schedule {
            margin-top: 20px;
            padding: 20px;
            background: rgba(102, 126, 234, 0.05);
            border-radius: 16px;
            border-left: 4px solid #667eea;
            display: none;
            animation: slideDown 0.3s ease;
        }

        .availability-title {
            font-weight: 600;
            color: #333;
            margin-bottom: 15px;
            font-size: 16px;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .availability-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(140px, 1fr));
            gap: 10px;
        }

        .day-slot {
            padding: 12px 15px;
            border-radius: 10px;
            text-align: center;
            font-size: 13px;
            font-weight: 500;
            background: white;
            border: 2px solid #e8eaed;
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
        }

        .day-slot::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 3px;
            background: #e8eaed;
            transition: background 0.3s ease;
        }

        .day-slot.available {
            background: #d4edda;
            color: #155724;
            border-color: #28a745;
        }

        .day-slot.available::before {
            background: #28a745;
        }

        .day-slot.unavailable {
            background: #f8d7da;
            color: #721c24;
            border-color: #dc3545;
        }

        .day-slot.unavailable::before {
            background: #dc3545;
        }

        .day-slot.today {
            border: 2px solid #73ADFF;
            font-weight: 600;
            background: rgba(115, 173, 255, 0.1);
        }

        .day-slot.today::before {
            background: #73ADFF;
        }

        .time-info {
            font-size: 11px;
            margin-top: 5px;
            opacity: 0.8;
        }

        /* Compact mobile schedule */
        .availability-schedule.compact {
            padding: 15px;
        }

        .availability-schedule.compact .availability-title {
            font-size: 14px;
            margin-bottom: 12px;
        }

        .availability-schedule.compact .availability-grid {
            grid-template-columns: repeat(7, 1fr);
            gap: 6px;
        }

        .availability-schedule.compact .day-slot {
            padding: 8px 6px;
            font-size: 11px;
            border-radius: 8px;
            min-height: 50px;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
        }

        .availability-schedule.compact .time-info {
            font-size: 9px;
            margin-top: 3px;
            line-height: 1.2;
        }

        /* Ultra compact for very small screens */
        .availability-schedule.ultra-compact {
            padding: 12px;
        }

        .availability-schedule.ultra-compact .availability-grid {
            grid-template-columns: repeat(7, 1fr);
            gap: 4px;
        }

        .availability-schedule.ultra-compact .day-slot {
            padding: 6px 4px;
            font-size: 10px;
            min-height: 45px;
        }

        .availability-schedule.ultra-compact .time-info {
            font-size: 8px;
            margin-top: 2px;
        }

        .schedule-toggle-btn {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border: none;
            padding: 12px 20px;
            border-radius: 25px;
            font-size: 13px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            margin-top: 15px;
            display: flex;
            align-items: center;
            gap: 8px;
            font-family: 'Inter', sans-serif;
        }

        .schedule-toggle-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(102, 126, 234, 0.4);
        }

        .schedule-toggle-btn i {
            transition: transform 0.3s ease;
        }

        .schedule-toggle-btn.active i {
            transform: rotate(180deg);
        }

        .booking-form {
            display: none;
            position: fixed;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            width: 90%;
            max-width: 600px;
            max-height: 90vh;
            background: white;
            border-radius: 20px;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);
            overflow: hidden;
            z-index: 10001;
            animation: slideIn 0.3s ease;
            pointer-events: auto;
        }

        .booking-form * {
            pointer-events: auto;
        }

        .booking-form input,
        .booking-form select,
        .booking-form textarea,
        .booking-form button {
            pointer-events: auto !important;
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

        .booking-form.hide {
            animation: slideOut 0.3s ease;
        }

        @keyframes slideOut {
            from {
                opacity: 1;
                transform: translate(-50%, -50%) scale(1);
            }
            to {
                opacity: 0;
                transform: translate(-50%, -50%) scale(0.9);
            }
        }

        /* Booking form overlay background */
        .booking-overlay {
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: rgba(0, 0, 0, 0.5);
            /* no backdrop-filter – keeps calendar sharp when opened on top */
            z-index: 10000;
            display: none;
            animation: fadeIn 0.3s ease;
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
            }
            to {
                opacity: 1;
            }
        }

        .booking-overlay.hide {
            animation: fadeOut 0.3s ease;
        }

        @keyframes fadeOut {
            from {
                opacity: 1;
            }
            to {
                opacity: 0;
            }
        }

        .no-results {
            text-align: center;
            padding: 60px 20px;
            color: #666;
            background: white;
            border-radius: 16px;
            margin: 25px 0;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
        }

        .no-results i {
            font-size: 64px;
            margin-bottom: 20px;
            opacity: 0.3;
            color: #73ADFF;
        }

        .no-results h3 {
            margin-bottom: 15px;
            color: #333;
            font-size: 24px;
        }

        .no-results p {
            font-size: 16px;
            opacity: 0.7;
        }

        .time-slots {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(120px, 1fr));
            gap: 12px;
            margin-top: 20px;
        }

        .time-slot {
            padding: 12px;
            border: 2px solid #e8eaed;
            border-radius: 10px;
            text-align: center;
            cursor: pointer;
            transition: all 0.3s ease;
            background: white;
            font-weight: 500;
        }

        .time-slot:hover {
            border-color: #667eea;
            background: rgba(102, 126, 234, 0.1);
            transform: translateY(-2px);
        }

        .time-slot.selected {
            border-color: #667eea;
            background: #667eea;
            color: white;
            transform: translateY(-2px);
            box-shadow: 0 4px 15px rgba(102, 126, 234, 0.3);
        }

        .time-slot.disabled {
            background: #f8f9fa;
            color: #6c757d;
            cursor: not-allowed;
            border-color: #dee2e6;
        }

        .loading {
            text-align: center;
            padding: 30px;
            color: #666;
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
        }

        .back-btn:hover {
            background: white;
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(0, 0, 0, 0.15);
        }

        /* Compact gradient hero like the new top bar */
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

        .booking-header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 25px 30px;
            text-align: center;
            position: relative;
        }

        .booking-close-btn {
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

        .booking-close-btn:hover {
            background: rgba(255, 255, 255, 0.3);
            transform: scale(1.1);
        }

        .booking-header i {
            font-size: 32px;
            margin-bottom: 15px;
            display: block;
        }

        .booking-header h3 {
            margin-bottom: 10px;
            font-size: 24px;
            font-weight: 600;
        }

        .booking-header p {
            opacity: 0.9;
            font-size: 16px;
        }

        .booking-body {
            padding: 25px 30px 30px;
            max-height: 60vh;
            overflow-y: auto;
        }

        /* Scrollbar styling for booking form */
        .booking-body::-webkit-scrollbar {
            width: 6px;
        }

        .booking-body::-webkit-scrollbar-track {
            background: #f1f1f1;
            border-radius: 3px;
        }

        .booking-body::-webkit-scrollbar-thumb {
            background: #667eea;
            border-radius: 3px;
        }

        .booking-body::-webkit-scrollbar-thumb:hover {
            background: #764ba2;
        }

        @media (max-width: 768px) {
            .form-row {
                grid-template-columns: 1fr;
            }
            
            .time-slots {
                grid-template-columns: repeat(auto-fill, minmax(100px, 1fr));
            }
            
            .main-content {
                padding: 20px 15px;
            }
            
            .form-body {
                padding: 20px;
            }

            .search-filter-row {
                grid-template-columns: 1fr auto;
                gap: 8px;
            }

            .filter-group {
                min-width: 140px;
            }

            .availability-grid {
                grid-template-columns: repeat(7, 1fr);
                gap: 6px;
            }

            .day-slot {
                padding: 8px 6px;
                font-size: 11px;
                min-height: 50px;
            }

            .time-info {
                font-size: 9px;
                line-height: 1.2;
            }

            .availability-schedule {
                padding: 15px;
            }

            .availability-schedule .availability-title {
                font-size: 14px;
                margin-bottom: 12px;
            }

            .doctor-card {
                padding: 20px;
            }

            .doctor-avatar {
                width: 60px;
                height: 60px;
                font-size: 22px;
            }

            .doctor-profile-image {
                width: 100%;
                height: 100%;
                object-fit: cover;
                border-radius: 50%;
            }

            .doctor-initials {
                font-size: 22px;
            }

            .doctor-details h3 {
                font-size: 18px;
            }

            .doctor-details p {
                font-size: 13px;
            }

            .header h1 {
                font-size: 28px;
            }

            .header p {
                font-size: 16px;
            }

            .back-btn {
                top: 15px;
                left: 15px;
                padding: 10px 15px;
                font-size: 14px;
            }
        }

        @media (max-width: 480px) {
            .search-filter-row {
                grid-template-columns: 1fr auto;
                gap: 6px;
            }

            .filter-group {
                min-width: 120px;
            }

            .search-input {
                font-size: 13px;
            }

            .filter-select {
                font-size: 13px;
            }

            .availability-grid {
                grid-template-columns: repeat(7, 1fr);
                gap: 4px;
            }

            .day-slot {
                padding: 6px 4px;
                font-size: 10px;
                min-height: 45px;
            }

            .time-info {
                font-size: 8px;
                margin-top: 2px;
            }

            .availability-schedule {
                padding: 12px;
            }

            .availability-schedule .availability-title {
                font-size: 13px;
                margin-bottom: 10px;
            }

            .header h1 {
                font-size: 24px;
            }

            .header p {
                font-size: 14px;
            }

            .doctor-info {
                flex-direction: column;
                text-align: center;
                gap: 15px;
            }

            .doctor-avatar {
                width: 80px;
                height: 80px;
                font-size: 28px;
            }

            .doctor-profile-image {
                width: 100%;
                height: 100%;
                object-fit: cover;
                border-radius: 50%;
            }

            .doctor-initials {
                font-size: 28px;
            }
        }

        /* Loading Overlay Styles */
        .loading-overlay {
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: rgba(0, 0, 0, 0.7);
            backdrop-filter: blur(5px);
            z-index: 10002;
            display: none;
            justify-content: center;
            align-items: center;
            animation: fadeIn 0.3s ease;
        }

        .loading-content {
            background: white;
            border-radius: 20px;
            padding: 40px;
            text-align: center;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);
            max-width: 400px;
            width: 90%;
        }

        .loading-spinner {
            width: 60px;
            height: 60px;
            border: 4px solid #f3f3f3;
            border-top: 4px solid #667eea;
            border-radius: 50%;
            animation: spin 1s linear infinite;
            margin: 0 auto 20px;
        }

        @keyframes spin {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }

        .loading-text {
            font-size: 18px;
            font-weight: 600;
            color: #333;
            margin-bottom: 10px;
        }

        .loading-subtext {
            font-size: 14px;
            color: #666;
            line-height: 1.5;
        }

        .loading-progress {
            width: 100%;
            height: 4px;
            background: #f3f3f3;
            border-radius: 2px;
            margin-top: 20px;
            overflow: hidden;
        }

        .loading-progress-bar {
            height: 100%;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border-radius: 2px;
            animation: progress 2s ease-in-out infinite;
        }

        @keyframes progress {
            0% { width: 0%; }
            50% { width: 70%; }
            100% { width: 100%; }
        }

        /* Loading states for different steps */
        .loading-step {
            display: none;
        }

        .loading-step.active {
            display: block;
        }

        .loading-step-icon {
            font-size: 24px;
            margin-bottom: 15px;
            color: #667eea;
        }

        /* Mobile optimizations for loading overlay */
        @media (max-width: 768px) {
            .loading-content {
                padding: 30px 20px;
                max-width: 350px;
            }
            
            .loading-spinner {
                width: 50px;
                height: 50px;
                border-width: 3px;
            }
            
            .loading-text {
                font-size: 16px;
            }
            
            .loading-subtext {
                font-size: 13px;
            }
        }

        @media (max-width: 480px) {
            .loading-content {
                padding: 25px 15px;
                max-width: 300px;
            }
            
            .loading-spinner {
                width: 45px;
                height: 45px;
                border-width: 3px;
            }
            
            .loading-text {
                font-size: 15px;
            }
            
            .loading-subtext {
                font-size: 12px;
            }
        }

        /* Success Modal Styles */
        .success-modal-overlay {
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: rgba(0, 0, 0, 0.8);
            backdrop-filter: blur(10px);
            z-index: 10000;
            display: flex;
            align-items: center;
            justify-content: center;
            animation: fadeIn 0.5s ease;
        }

        .success-modal {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border-radius: 24px;
            box-shadow: 0 25px 80px rgba(0, 0, 0, 0.3);
            width: 90%;
            max-width: 500px;
            max-height: 90vh;
            overflow: hidden;
            animation: slideInUp 0.6s ease;
            position: relative;
            overflow: hidden;
        }

        .success-modal::before {
            content: '';
            position: absolute;
            top: -50%;
            left: -50%;
            width: 200%;
            height: 200%;
            background: radial-gradient(circle, rgba(255,255,255,0.1) 0%, transparent 70%);
            animation: float 6s ease-in-out infinite;
        }

        .success-modal-content {
            padding: 40px 30px;
            text-align: center;
            color: white;
            position: relative;
            z-index: 2;
        }

        .success-icon {
            width: 80px;
            height: 80px;
            background: rgba(255, 255, 255, 0.2);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 25px;
            animation: bounceIn 0.8s ease;
            backdrop-filter: blur(10px);
            border: 3px solid rgba(255, 255, 255, 0.3);
        }

        .success-icon i {
            font-size: 40px;
            color: #4ade80;
            animation: pulse 2s infinite;
        }

        .success-title {
            font-size: 28px;
            font-weight: 700;
            margin-bottom: 20px;
            text-shadow: 0 2px 4px rgba(0,0,0,0.3);
            animation: slideInDown 0.8s ease 0.2s both;
        }

        .success-message {
            font-size: 16px;
            line-height: 1.6;
            margin-bottom: 30px;
            opacity: 0.95;
            animation: slideInUp 0.8s ease 0.4s both;
        }

        .success-actions {
            display: flex;
            gap: 15px;
            justify-content: center;
            flex-wrap: wrap;
            animation: slideInUp 0.8s ease 0.6s both;
        }

        .success-actions .btn {
            padding: 12px 24px;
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
            min-width: 160px;
            justify-content: center;
        }

        .success-actions .btn-primary {
            background: rgba(255, 255, 255, 0.2);
            color: white;
            border: 2px solid rgba(255, 255, 255, 0.3);
            backdrop-filter: blur(10px);
        }

        .success-actions .btn-primary:hover {
            background: rgba(255, 255, 255, 0.3);
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.2);
        }

        .success-actions .btn-secondary {
            background: rgba(255, 255, 255, 0.1);
            color: white;
            border: 2px solid rgba(255, 255, 255, 0.2);
            backdrop-filter: blur(10px);
        }

        .success-actions .btn-secondary:hover {
            background: rgba(255, 255, 255, 0.2);
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.2);
        }

        /* Animations */
        @keyframes fadeIn {
            from { opacity: 0; }
            to { opacity: 1; }
        }

        @keyframes slideInUp {
            from {
                opacity: 0;
                transform: translateY(50px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @keyframes slideInDown {
            from {
                opacity: 0;
                transform: translateY(-30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @keyframes bounceIn {
            0% {
                opacity: 0;
                transform: scale(0.3);
            }
            50% {
                opacity: 1;
                transform: scale(1.05);
            }
            70% {
                transform: scale(0.9);
            }
            100% {
                opacity: 1;
                transform: scale(1);
            }
        }

        @keyframes pulse {
            0%, 100% {
                transform: scale(1);
            }
            50% {
                transform: scale(1.1);
            }
        }

        @keyframes float {
            0%, 100% { transform: translateY(0px) rotate(0deg); }
            50% { transform: translateY(-20px) rotate(180deg); }
        }

        /* Mobile Responsive */
        @media (max-width: 768px) {
            .success-modal {
                width: 95%;
                margin: 20px;
            }

            .success-modal-content {
                padding: 30px 20px;
            }

            .success-icon {
                width: 70px;
                height: 70px;
                margin-bottom: 20px;
            }

            .success-icon i {
                font-size: 35px;
            }

            .success-title {
                font-size: 24px;
                margin-bottom: 15px;
            }

            .success-message {
                font-size: 14px;
                margin-bottom: 25px;
            }

            .success-actions {
                flex-direction: column;
                gap: 12px;
            }

            .success-actions .btn {
                width: 100%;
                min-width: auto;
            }
        }

        @media (max-width: 480px) {
            .success-modal-content {
                padding: 25px 15px;
            }

            .success-title {
                font-size: 20px;
            }

            .success-message {
                font-size: 13px;
            }
        }
    

        /* ===== Appointment modal layout fix ===== */
        .booking-form {
            width: min(560px, calc(100vw - 32px)) !important;
            max-width: 560px !important;
            height: auto;
            max-height: calc(100vh - 32px) !important;
            max-height: calc(100dvh - 32px) !important;
            display: none;
            flex-direction: column;
            overflow: hidden !important;
            z-index: 2147483001 !important;
        }

        .booking-overlay {
            z-index: 2147483000 !important;
        }

        .booking-header {
            flex: 0 0 auto;
            padding: 20px 28px !important;
        }

        .booking-header > i {
            font-size: 27px !important;
            margin-bottom: 9px !important;
        }

        .booking-header h3 {
            font-size: 21px !important;
            line-height: 1.3;
            margin-bottom: 6px !important;
        }

        .booking-header p {
            font-size: 13px !important;
            line-height: 1.45;
        }

        .booking-body {
            flex: 1 1 auto;
            min-height: 0;
            max-height: none !important;
            overflow-y: auto !important;
            overscroll-behavior: contain;
            padding: 20px 24px 24px !important;
        }

        /* Keep date, slot details and notice in one clean vertical column. */
        .booking-body .form-row {
            display: block !important;
            margin: 0 0 16px;
        }

        .booking-body .form-row > .form-group {
            margin: 0 0 12px !important;
        }

        .booking-body #slots-info {
            width: 100%;
            margin: 12px 0 16px !important;
            box-sizing: border-box;
        }

        .booking-body .info-note {
            width: 100%;
            margin: 12px 0 18px !important;
            box-sizing: border-box;
            line-height: 1.5;
        }

        .booking-body .enhanced-input-group {
            position: relative;
            width: 100%;
            margin: 0 0 16px !important;
        }

        .booking-body .enhanced-input-group > .form-control {
            display: block;
            width: 100%;
            min-width: 0;
            box-sizing: border-box;
            padding-left: 50px !important;
        }

        .booking-body .enhanced-select > select.form-control {
            min-height: 48px;
            padding-right: 44px !important;
        }

        .booking-body .enhanced-textarea > textarea.form-control {
            min-height: 112px;
            height: auto;
            padding: 16px 18px 16px 50px !important;
            line-height: 1.5;
            white-space: pre-wrap;
            overflow: auto;
            resize: vertical;
        }

        .booking-body .enhanced-textarea .input-icon {
            top: 18px !important;
            left: 18px !important;
            transform: none !important;
            z-index: 2;
        }

        .booking-body .form-group[style*="text-align: center"] {
            display: flex;
            flex-wrap: wrap;
            justify-content: center;
            gap: 10px;
            margin: 20px 0 0 !important;
        }

        .booking-body .form-group[style*="text-align: center"] .btn {
            margin: 0 !important;
        }

        /* Temporarily hide common fixed page controls behind the booking dialog. */
        body.booking-modal-open #bottom-nav,
        body.booking-modal-open .bottom-nav,
        body.booking-modal-open .bottom-navigation,
        body.booking-modal-open .mobile-bottom-nav,
        body.booking-modal-open .floating-buttons,
        body.booking-modal-open .floating-actions,
        body.booking-modal-open .notification-float,
        body.booking-modal-open .support-float {
            visibility: hidden !important;
            pointer-events: none !important;
        }

        @media (max-width: 768px) {
            .booking-form {
                width: calc(100vw - 24px) !important;
                max-height: calc(100vh - 24px) !important;
                max-height: calc(100dvh - 24px) !important;
                border-radius: 16px;
            }

            .booking-header {
                padding: 18px 18px !important;
            }

            .booking-header h3 {
                font-size: 19px !important;
                padding: 0 18px;
            }

            .booking-header p {
                font-size: 12px !important;
            }

            .booking-body {
                padding: 16px 16px 20px !important;
            }

            .booking-body .enhanced-textarea > textarea.form-control {
                min-height: 100px;
            }
        }

</style>
</head>
<body>
    

    <!-- Calendar Overlay for Mobile -->
    <div class="calendar-overlay" id="calendar-overlay"></div>

    <!-- Calendar popup (outside booking modal so it is not blurred/clipped) -->
    <div class="custom-calendar" id="custom-calendar">
        <div class="calendar-header">
            <button type="button" class="calendar-nav-btn" onclick="previousMonth()">
                <i class="fas fa-chevron-left"></i>
            </button>
            <div class="calendar-title">
                <span id="current-month-year">August 2025</span>
            </div>
            <button type="button" class="calendar-nav-btn" onclick="nextMonth()">
                <i class="fas fa-chevron-right"></i>
            </button>
            <button type="button" class="calendar-close-btn" onclick="closeCalendar()" title="Close">
                <i class="fas fa-times"></i>
            </button>
        </div>
        <div class="calendar-weekdays">
            <div>Sun</div>
            <div>Mon</div>
            <div>Tue</div>
            <div>Wed</div>
            <div>Thu</div>
            <div>Fri</div>
            <div>Sat</div>
        </div>
        <div class="calendar-days" id="calendar-days">
            <!-- Calendar days will be populated by JavaScript -->
        </div>
        <div class="calendar-actions">
            <button type="button" class="calendar-action-btn" onclick="clearDate()">Clear</button>
            <button type="button" class="calendar-action-btn" onclick="setToday()">Today</button>
        </div>
    </div>

    <!-- Booking Form Overlay -->
    <div class="booking-overlay" id="booking-overlay"></div>

    <!-- Loading Overlay -->
    <div class="loading-overlay" id="loading-overlay">
        <div class="loading-content">
            <div class="loading-spinner"></div>
            <div class="loading-text">Processing Your Appointment</div>
            <div class="loading-subtext">Please wait while we book your appointment and send notifications...</div>
            <div class="loading-progress">
                <div class="loading-progress-bar"></div>
            </div>
        </div>
    </div>

    <!-- Doctor Availability Data (Hidden) -->
    <script id="doctor-availability-data" type="application/json"><?php echo json_encode($doctorAvailabilityData ?? [], 15, 512) ?></script>

    <div class="main-content">
        <div class="top-hero">
            <div class="icon"><i class="fas fa-calendar-plus"></i></div>
            <div>
                <div class="title">Book Appointment</div>
                <div class="subtitle">Schedule your appointment with our healthcare professionals</div>
            </div>
        </div>
        <?php if(session('success')): ?>
            <!-- Success Modal -->
            <div class="success-modal-overlay" id="successModal">
                <div class="success-modal">
                    <div class="success-modal-content">
                        <div class="success-icon">
                            <i class="fas fa-check-circle"></i>
                        </div>
                        <h2 class="success-title">Appointment Booked Successfully!</h2>
                        <div class="success-message">
                            <?php echo e(session('success')); ?>

                        </div>
                        <div class="success-actions">
                            <button class="btn btn-primary" onclick="viewAppointments()">
                                <i class="fas fa-calendar-check"></i> View My Appointments
                            </button>
                            <button class="btn btn-secondary" onclick="goToDashboard()">
                                <i class="fas fa-home"></i> Back to Dashboard
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        <?php endif; ?>

        <?php if($errors->any()): ?>
            <div class="alert alert-danger">
                <i class="fas fa-exclamation-circle"></i> <?php echo e($errors->first()); ?>

            </div>
        <?php elseif(session('error')): ?>
            <div class="alert alert-danger">
                <i class="fas fa-exclamation-circle"></i> <?php echo e(session('error')); ?>

            </div>
        <?php endif; ?>

        <form method="POST" action="<?php echo e(route('patient.book-appointment.store')); ?>" id="appointmentForm">
            <?php echo csrf_field(); ?>
            <!-- Search and Filter Section -->
            <div class="search-filter-section">
                <div class="search-filter-row">
                    <div class="search-group enhanced-input-group">
                        <i class="fas fa-search search-icon"></i>
                        <input type="text" id="doctor-search" class="search-input" placeholder="Search doctors by name..." autocomplete="off">
                    </div>
                    <div class="filter-group enhanced-input-group enhanced-select">
                        <i class="fas fa-stethoscope input-icon"></i>
                        <select id="category-filter" class="filter-select">
                            <option value="">Specialties</option>
                            <?php $__currentLoopData = $categories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $category): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <option value="<?php echo e($category->category_name); ?>">
                                    <?php echo e($category->category_name); ?>

                                </option>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </select>
                    </div>
                </div>
            </div>

            <!-- Step 1: Select Doctor -->
            <div class="form-container">
                <div class="form-header">
                    <h2><i class="fas fa-user-md"></i> Select Your Doctor</h2>
                    <p>Choose from our qualified healthcare professionals</p>
                </div>
                <div class="form-body">
                    <div class="form-group">
                        <div id="doctor-selection">
                            <?php $__currentLoopData = $doctors; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $doctor): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <?php
                                    $availability = $doctorAvailabilityData[$doctor->id] ?? [];
                                    $today = strtolower(now()->format('l'));
                                    $doctorName = $doctor->first_name . ' ' . $doctor->last_name;
                                ?>
                                <div class="doctor-card" data-doctor-id="<?php echo e($doctor->id); ?>">
                                    <div class="doctor-info">
                                        <div class="doctor-avatar">
                                           <?php if(!empty($doctor->profile_picture)): ?>
        <img
            src="<?php echo e(asset('storage/profile_pictures/' . $doctor->profile_picture)); ?>"
            alt="Dr. <?php echo e($doctorName); ?>"
            class="doctor-profile-image"
        >

        <div class="doctor-initials" style="display: none;">
            <?php echo e(strtoupper(substr($doctor->first_name, 0, 1) . substr($doctor->last_name, 0, 1))); ?>

        </div>
    <?php else: ?>
        <div class="doctor-initials" style="display: flex;">
            <?php echo e(strtoupper(substr($doctor->first_name, 0, 1) . substr($doctor->last_name, 0, 1))); ?>

        </div>
    <?php endif; ?>
</div>
                                        <div class="doctor-details">
                                            <h3>Dr. <?php echo e($doctorName); ?></h3>
                                            <p><i class="fas fa-stethoscope"></i> <?php echo e($doctor->category_name); ?></p>
                                            <p><i class="fas fa-phone"></i> <?php echo e($doctor->phone_number ?? 'N/A'); ?></p>
                                        </div>
                                    </div>
                                    
                                    <!-- Schedule Toggle Button -->
                                    <button type="button" class="schedule-toggle-btn" onclick="toggleSchedule(<?php echo e($doctor->id); ?>, event)">
                                        <i class="fas fa-chevron-down"></i>
                                        View Weekly Schedule
                                    </button>
                                    
                                    <!-- Availability Schedule -->
                                    <div class="availability-schedule" id="schedule-<?php echo e($doctor->id); ?>">
                                        <div class="availability-title">
                                            <i class="fas fa-calendar-alt"></i> Weekly Schedule
                                        </div>
                                        <div class="availability-grid">
                                            <?php $days = ['monday', 'tuesday', 'wednesday', 'thursday', 'friday', 'saturday', 'sunday']; ?>
                                            <?php $__currentLoopData = $days; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $day): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                <?php
                                                    $dayData = $availability[$day] ?? null;
                                                    $isToday = ($day === $today);
                                                    $isAvailable = $dayData && (bool) ($dayData['is_available'] ?? false);
                                                    $class = 'day-slot' . ($isToday ? ' today' : '') . ($isAvailable ? ' available' : ' unavailable');
                                                ?>
                                                <div class="<?php echo e($class); ?>" title="<?php echo e(ucfirst($day)); ?>">
                                                    <div class="day-name"><?php echo e(ucfirst(substr($day, 0, 3))); ?></div>
                                                    <?php if($isAvailable): ?>
                                                        <div class="time-info">
                                                            <?php echo e(\Carbon\Carbon::parse($dayData['start_time'])->format('g:i A')); ?> -
                                                            <?php echo e(\Carbon\Carbon::parse($dayData['end_time'])->format('g:i A')); ?>

                                                        </div>
                                                    <?php else: ?>
                                                        <div class="time-info">Unavailable</div>
                                                    <?php endif; ?>
                                                </div>
                                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                        </div>
                                    </div>
                                </div>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </div>
                        
                        <!-- No Results Message -->
                        <div id="no-results" class="no-results" style="display: none;">
                            <i class="fas fa-user-md"></i>
                            <h3>No Doctors Found</h3>
                            <p>Try adjusting your search terms or filter criteria</p>
                        </div>
                        
                        <input type="hidden" name="doctor_id" id="selected_doctor_id" required>
                    </div>
                </div>
            </div>

            <!-- Booking Form (Hidden by default) -->
            <div class="booking-form" id="booking-form">
                <div class="booking-header">
                    <button type="button" class="booking-close-btn" onclick="closeBookingForm()">
                        <i class="fas fa-times"></i>
                    </button>
                    <i class="fas fa-calendar-check"></i>
                    <h3>Ready to Book Your Appointment</h3>
                    <p>Please fill in the details below to schedule your appointment</p>
                </div>
                <div class="booking-body">
                    <!-- Step 2: Select Date (First-Come-First-Served) -->
                    <div class="form-row">
                        <div class="form-group">
                            <label for="appointment_date"><i class="fas fa-calendar"></i> Appointment Date</label>
                            <div class="custom-date-picker">
                                <input type="text" id="appointment_date_display" class="form-control" placeholder="Select appointment date" readonly>
                                <input type="hidden" name="appointment_date" id="appointment_date" required>
                                <button type="button" class="calendar-toggle-btn" onclick="toggleCalendar()">
                                    <i class="fas fa-calendar-alt"></i>
                                </button>
                            </div>
                        </div>
                        <!-- Appointment Time -->
<div class="form-group">
    <label for="appointment_time">
        <i class="fas fa-clock"></i> Appointment Time
    </label>

    <select
        name="appointment_time"
        id="appointment_time"
        class="form-control"
        required
        disabled
    >
        <option value="">Select appointment date first</option>
    </select>
</div>

<!-- Appointment Type -->
<div class="form-group">
    <!-- Keep your existing appointment type code here -->
</div>
                        <!-- Time selection removed - appointments are now first-come-first-served -->
                        <div id="slots-info" style="display: none; margin-top: 15px; padding: 15px; border-radius: 12px; font-size: 14px; transition: all 0.3s ease;">
                            <div style="display: flex; align-items: center; gap: 10px; margin-bottom: 8px;">
                                <i class="fas fa-users" style="font-size: 18px;"></i>
                                <strong style="font-size: 16px;">Available Slots</strong>
                            </div>
                            <div id="slots-details" style="margin-left: 28px; line-height: 1.6;">
                                <!-- Slots information will be displayed here -->
                            </div>
                        </div>
                        <div class="info-note" style="margin-top: 10px; padding: 10px; background-color: #e3f2fd; border-left: 4px solid #2196f3; border-radius: 4px; font-size: 14px; color: #1976d2;">
                            <i class="fas fa-info-circle"></i> <strong>First-Come-First-Served:</strong> Appointments are booked on a first-come-first-served basis. The doctor will assign your appointment time based on when you book.
                        </div>
                    </div>

                    <!-- Step 3: Appointment Details -->
                    <div class="enhanced-input-group enhanced-select">
                        <i class="fas fa-stethoscope input-icon"></i>
                        <select name="appointment_type" class="form-control" required>
                            <option value="">Select appointment type</option>
                            <option value="consultation">General Consultation</option>
                            <option value="follow_up">Follow-up Visit</option>
                            <option value="routine_checkup">Routine Checkup</option>
                            <option value="specialist_visit">Specialist Visit</option>
                        </select>
                    </div>

                    <div class="enhanced-input-group enhanced-textarea">
                        <i class="fas fa-clipboard-list input-icon"></i>
                        <textarea name="reason" class="form-control" rows="4" placeholder="Please describe the reason for your appointment..." required></textarea>
                    </div>

                    <div class="enhanced-input-group enhanced-textarea">
                        <i class="fas fa-thermometer-half input-icon"></i>
                        <textarea name="symptoms" class="form-control" rows="4" placeholder="Describe any symptoms you're experiencing (optional)..."></textarea>
                    </div>

                    <div class="form-group" style="text-align: center;">
                        <button type="submit" class="btn">
                            <i class="fas fa-calendar-check"></i> Book Appointment
                        </button>
                            <button type="button" class="btn btn-timetree" id="addToTimeTree" style="margin-left: 15px; display: none;">
                                <i class="fas fa-calendar-plus"></i> Add to TimeTree
                        </button>
                    </div>
                </div>
            </div>
        </form>
    </div>

    <script>
        // Doctor selection
        document.querySelectorAll('.doctor-card').forEach(card => {
            card.addEventListener('click', function() {
                const doctorId = this.dataset.doctorId;
                const isCurrentlySelected = this.classList.contains('selected');
                
                if (isCurrentlySelected) {
                    // Unselect the doctor
                    this.classList.remove('selected');
                    document.getElementById('selected_doctor_id').value = '';
                    selectedDoctorId = null;
                    
                    // Hide the booking form
                    closeBookingForm();
                    
                    // Clear calendar selection
                    clearDate();
                } else {
                    // Remove selected class from all cards
                    document.querySelectorAll('.doctor-card').forEach(c => c.classList.remove('selected'));
                    // Add selected class to clicked card
                    this.classList.add('selected');
                    // Set the hidden input value
                    document.getElementById('selected_doctor_id').value = doctorId;
                    selectedDoctorId = doctorId;
                    
                    // Show the booking form
                    showBookingForm();
                    
                    // Clear previous form data
                    document.getElementById('appointment_date_display').value = '';
                    document.getElementById('appointment_date').value = '';
                    document.querySelectorAll('textarea').forEach(textarea => textarea.value = '');
                    document.querySelector('select[name="appointment_type"]').value = '';
                    
                    // Reset calendar state
                    selectedDate = null;
                    currentMonth = currentDate.getMonth();
                    currentYear = currentDate.getFullYear();
                    
                    // Re-render calendar with new doctor's availability
                    renderCalendar();
                }
            });
        });

        // Show booking form
        function showBookingForm() {
            const bookingForm = document.getElementById('booking-form');
            const bookingOverlay = document.getElementById('booking-overlay');
            
            bookingOverlay.style.display = 'block';
            bookingForm.style.display = 'flex';
            document.body.classList.add('booking-modal-open');
            
            // Prevent background page scrolling while the modal is open
            document.body.style.overflow = 'hidden';
        }

        // Close booking form
        function closeBookingForm() {
            const bookingForm = document.getElementById('booking-form');
            const bookingOverlay = document.getElementById('booking-overlay');
            
            bookingForm.classList.add('hide');
            bookingOverlay.classList.add('hide');
            
            setTimeout(() => {
                bookingForm.style.display = 'none';
                bookingOverlay.style.display = 'none';
                bookingForm.classList.remove('hide');
                bookingOverlay.classList.remove('hide');
                
                // Restore page controls and background scrolling
                document.body.classList.remove('booking-modal-open');
                document.body.style.overflow = '';
            }, 300);
        }

        // Date selection (time selection removed - first-come-first-served basis)
        // Listen for date changes to update slots info
        document.getElementById('appointment_date').addEventListener('change', function() {
            const date = this.value;
            if (date) {
                fetchAvailableSlots(date);
            } else {
                document.getElementById('slots-info').style.display = 'none';
            }
        });

        // Loading overlay functions
        function showLoadingOverlay() {
            const loadingOverlay = document.getElementById('loading-overlay');
            loadingOverlay.style.display = 'flex';
            document.body.style.overflow = 'hidden';
        }

        function hideLoadingOverlay() {
            const loadingOverlay = document.getElementById('loading-overlay');
            loadingOverlay.style.display = 'none';
            document.body.style.overflow = 'auto';
        }

        // Form validation and submission
        document.getElementById('appointmentForm').addEventListener('submit', function(e) {
            const doctorId = document.getElementById('selected_doctor_id').value;
            if (!doctorId) {
                e.preventDefault();
                alert('Please select a doctor first.');
                return false;
            }

            // Show loading overlay
            showLoadingOverlay();

            // Store appointment data (time removed - first-come-first-served basis)
            const appointmentData = {
                doctorName: document.querySelector('.doctor-card.selected .doctor-details h3').textContent.replace('Dr. ', ''),
                type: document.querySelector('select[name="appointment_type"]').value,
                reason: document.querySelector('textarea[name="reason"]').value,
                symptoms: document.querySelector('textarea[name="symptoms"]').value,
                appointmentDate: document.getElementById('appointment_date').value
            };

            // Store appointment data in session storage
            sessionStorage.setItem('pendingAppointment', JSON.stringify(appointmentData));

            // The form will submit normally, and the loading overlay will be hidden when the page reloads
            // If there's an error, the loading overlay will remain visible until the user interacts
        });

        // Search and filter functionality
        const searchInput = document.getElementById('doctor-search');
        const categoryFilter = document.getElementById('category-filter');
        const doctorCards = document.querySelectorAll('.doctor-card');
        const noResults = document.getElementById('no-results');

        function filterDoctors() {
            const searchTerm = searchInput.value.toLowerCase().trim();
            const selectedCategory = categoryFilter.value.toLowerCase();
            let visibleCount = 0;

            doctorCards.forEach(card => {
                const doctorName = card.querySelector('.doctor-details h3').textContent.toLowerCase();
                const doctorCategory = card.querySelector('.doctor-details p').textContent.toLowerCase();
                
                const matchesSearch = doctorName.includes(searchTerm);
                const matchesCategory = !selectedCategory || doctorCategory.includes(selectedCategory);
                
                if (matchesSearch && matchesCategory) {
                    card.style.display = 'block';
                    visibleCount++;
                } else {
                    card.style.display = 'none';
                }
            });

            // Show/hide no results message
            if (visibleCount === 0) {
                noResults.style.display = 'block';
            } else {
                noResults.style.display = 'none';
            }
        }

        // Event listeners for search and filter
        searchInput.addEventListener('input', filterDoctors);
        categoryFilter.addEventListener('change', filterDoctors);

        // Clear search and filter
        function clearFilters() {
            searchInput.value = '';
            categoryFilter.value = '';
            filterDoctors();
        }

        // Toggle schedule visibility
        function toggleSchedule(doctorId, event) {
            // Prevent event from bubbling up to the doctor card
            event.stopPropagation();
            
            const scheduleElement = document.getElementById(`schedule-${doctorId}`);
            const toggleBtn = event.target.closest('.schedule-toggle-btn');
            
            if (scheduleElement.style.display === 'none' || scheduleElement.style.display === '') {
                // Show schedule
                scheduleElement.style.display = 'block';
                toggleBtn.classList.add('active');
                toggleBtn.innerHTML = '<i class="fas fa-chevron-up"></i> Hide Weekly Schedule';
                
                // Add responsive classes based on screen size
                if (window.innerWidth <= 480) {
                    scheduleElement.classList.add('ultra-compact');
                } else if (window.innerWidth <= 768) {
                    scheduleElement.classList.add('compact');
                }
            } else {
                // Hide schedule
                scheduleElement.style.display = 'none';
                toggleBtn.classList.remove('active');
                toggleBtn.classList.remove('active');
                toggleBtn.innerHTML = '<i class="fas fa-chevron-down"></i> View Weekly Schedule';
                
                // Remove responsive classes
                scheduleElement.classList.remove('compact', 'ultra-compact');
            }
        }

        // Handle window resize for schedule responsiveness
        window.addEventListener('resize', function() {
            const visibleSchedules = document.querySelectorAll('.availability-schedule[style*="display: block"]');
            visibleSchedules.forEach(schedule => {
                schedule.classList.remove('compact', 'ultra-compact');
                if (window.innerWidth <= 480) {
                    schedule.classList.add('ultra-compact');
                } else if (window.innerWidth <= 768) {
                    schedule.classList.add('compact');
                }
            });
        });

        // TimeTree Calendar Integration (updated for first-come-first-served - no specific time)
        function addToTimeTree(appointmentData) {
            // Create event title
            const eventTitle = `Appointment with Dr. ${appointmentData.doctorName}`;
            
            // Create event description
            const eventDescription = `Appointment Type: ${appointmentData.type}\nReason: ${appointmentData.reason}\nSymptoms: ${appointmentData.symptoms || 'None specified'}\nNote: Time will be assigned on a first-come-first-served basis`;
            
            // Format dates for TimeTree (use date with default time 09:00)
            const appointmentDate = new Date(appointmentData.appointmentDate + 'T09:00:00');
            const startDate = new Date(appointmentDate);
            const endDate = new Date(appointmentDate.getTime() + 60 * 60000); // 1 hour duration
            
            // Format dates in YYYY-MM-DD HH:MM format
            const startFormatted = startDate.toISOString().slice(0, 16).replace('T', ' ');
            const endFormatted = endDate.toISOString().slice(0, 16).replace('T', ' ');
            
            // Create TimeTree URL with event details
            const timeTreeUrl = `timetree://add?title=${encodeURIComponent(eventTitle)}&description=${encodeURIComponent(eventDescription)}&start=${encodeURIComponent(startFormatted)}&end=${encodeURIComponent(endFormatted)}`;
            
            // Try to open TimeTree app
            window.location.href = timeTreeUrl;
            
            // Fallback: Show instructions if TimeTree app is not installed
            setTimeout(() => {
                showTimeTreeInstructions();
            }, 2000);
        }

        // Show TimeTree instructions
        function showTimeTreeInstructions() {
            const alertDiv = document.createElement('div');
            alertDiv.className = 'alert alert-info calendar-alert';
            alertDiv.innerHTML = `
                <div style="display: flex; align-items: center; gap: 10px;">
                    <i class="fas fa-info-circle"></i>
                    <div>
                        <strong>TimeTree App Not Found</strong><br>
                        <small>Please install TimeTree from your app store or manually add this appointment to your calendar.</small>
                    </div>
                </div>
            `;
            document.body.appendChild(alertDiv);
            
            setTimeout(() => {
                alertDiv.remove();
            }, 8000);
        }

        // Show calendar success message
        function showCalendarSuccess(message) {
            const alertDiv = document.createElement('div');
            alertDiv.className = 'alert alert-success calendar-alert';
            alertDiv.innerHTML = `<i class="fas fa-calendar-check"></i> ${message}`;
            document.body.appendChild(alertDiv);
            
            setTimeout(() => {
                alertDiv.remove();
            }, 5000);
        }

        // Show calendar error message
        function showCalendarError(message) {
            const alertDiv = document.createElement('div');
            alertDiv.className = 'alert alert-danger calendar-alert';
            alertDiv.innerHTML = `<i class="fas fa-exclamation-circle"></i> ${message}`;
            document.body.appendChild(alertDiv);
            
            setTimeout(() => {
                alertDiv.remove();
            }, 5000);
        }

        // TimeTree button event listener
        document.getElementById('addToTimeTree').addEventListener('click', function() {
            const pendingAppointment = sessionStorage.getItem('pendingAppointment');
            if (pendingAppointment) {
                const appointmentData = JSON.parse(pendingAppointment);
                addToTimeTree(appointmentData);
                showCalendarSuccess('Opening TimeTree to add appointment...');
            } else {
                showCalendarError('No appointment data found. Please book an appointment first.');
            }
        });

        // Show TimeTree button when appointment is successfully booked
        function showTimeTreeButton() {
            const timeTreeBtn = document.getElementById('addToTimeTree');
            const downloadBtn = document.getElementById('downloadCalendarBtn');
            
            if (timeTreeBtn) {
                timeTreeBtn.style.display = 'inline-block';
                timeTreeBtn.scrollIntoView({ behavior: 'smooth', block: 'center' });
            }
            
            if (downloadBtn) {
                downloadBtn.style.display = 'inline-block';
            }
        }

        // Check for successful appointment booking and show TimeTree button
        if (window.location.search.includes('success') || document.querySelector('.alert-success')) {
            setTimeout(() => {
                showTimeTreeButton();
            }, 1000);
        }

        // Alternative method: Create calendar file for download (updated for first-come-first-served)
        function createCalendarFile(appointmentData) {
            // Use date with default time 09:00
            const appointmentDate = new Date(appointmentData.appointmentDate + 'T09:00:00');
            const startDate = new Date(appointmentDate);
            const endDate = new Date(appointmentDate.getTime() + 60 * 60000); // 1 hour duration
            
            // Create iCal format
            const icalContent = [
                'BEGIN:VCALENDAR',
                'VERSION:2.0',
                'PRODID:-//LLCC3rd Healthcare//Appointment Booking//EN',
                'BEGIN:VEVENT',
                `UID:${Date.now()}@llcc3rd.com`,
                `DTSTART:${startDate.toISOString().replace(/[-:]/g, '').split('.')[0]}Z`,
                `DTEND:${endDate.toISOString().replace(/[-:]/g, '').split('.')[0]}Z`,
                `SUMMARY:Appointment with Dr. ${appointmentData.doctorName}`,
                `DESCRIPTION:Appointment Type: ${appointmentData.type}\\nReason: ${appointmentData.reason}\\nSymptoms: ${appointmentData.symptoms || 'None specified'}\\nNote: Time will be assigned on a first-come-first-served basis`,
                'STATUS:CONFIRMED',
                'END:VEVENT',
                'END:VCALENDAR'
            ].join('\r\n');
            
            // Create and download file
            const blob = new Blob([icalContent], { type: 'text/calendar' });
            const url = window.URL.createObjectURL(blob);
            const a = document.createElement('a');
            a.href = url;
            a.download = `appointment-${appointmentDate.toISOString().split('T')[0]}.ics`;
            document.body.appendChild(a);
            a.click();
            document.body.removeChild(a);
            window.URL.revokeObjectURL(url);
        }

        // Add download calendar button
        function addDownloadCalendarButton() {
            const timeTreeBtn = document.getElementById('addToTimeTree');
            if (timeTreeBtn && !document.getElementById('downloadCalendarBtn')) {
                const downloadBtn = document.createElement('button');
                downloadBtn.id = 'downloadCalendarBtn';
                downloadBtn.className = 'btn btn-secondary';
                downloadBtn.style.cssText = 'margin-left: 15px; display: none;';
                downloadBtn.innerHTML = '<i class="fas fa-download"></i> Download Calendar File';
                downloadBtn.onclick = function() {
                    const pendingAppointment = sessionStorage.getItem('pendingAppointment');
                    if (pendingAppointment) {
                        const appointmentData = JSON.parse(pendingAppointment);
                        createCalendarFile(appointmentData);
                        showCalendarSuccess('Calendar file downloaded successfully!');
                    } else {
                        showCalendarError('No appointment data found. Please book an appointment first.');
                    }
                };
                timeTreeBtn.parentNode.insertBefore(downloadBtn, timeTreeBtn.nextSibling);
            }
        }

        // Show download button when appointment is successfully booked
        function showDownloadButton() {
            const downloadBtn = document.getElementById('downloadCalendarBtn');
            if (downloadBtn) {
                downloadBtn.style.display = 'inline-block';
                downloadBtn.scrollIntoView({ behavior: 'smooth', block: 'center' });
            }
        }

        // Initialize calendar features
        document.addEventListener('DOMContentLoaded', function() {
            // Hide loading overlay on page load (in case of errors)
            hideLoadingOverlay();
            
            // Add download button after TimeTree button
            addDownloadCalendarButton();
            
            // Initialize custom calendar
            initializeCalendar();
            
            // Load doctor availability data
            loadDoctorAvailabilityData();
            
            // Initialize enhanced input features
            initializeEnhancedInputs();
            
            // Initialize doctor profile images
            initializeDoctorProfileImages();
            
            // Robust booking form event handling
            const bookingOverlay = document.getElementById('booking-overlay');
            const bookingForm = document.getElementById('booking-form');
            
            if (bookingOverlay) {
                // Only close when clicking directly on the overlay
                bookingOverlay.addEventListener('click', function(e) {
                    if (e.target === bookingOverlay) {
                        closeBookingForm();
                    }
                });
            }
            
            if (bookingForm) {
                // Prevent any clicks inside the form from closing it
                bookingForm.addEventListener('click', function(e) {
                    e.stopPropagation();
                });
                
                // Prevent form submission from closing the form
                bookingForm.addEventListener('submit', function(e) {
                    e.stopPropagation();
                });
                
                // Prevent any mouse events from bubbling up
                bookingForm.addEventListener('mousedown', function(e) {
                    e.stopPropagation();
                });
                
                bookingForm.addEventListener('mouseup', function(e) {
                    e.stopPropagation();
                });
                
                // Prevent any touch events from bubbling up (for mobile)
                bookingForm.addEventListener('touchstart', function(e) {
                    e.stopPropagation();
                });
                
                bookingForm.addEventListener('touchend', function(e) {
                    e.stopPropagation();
                });
            }
            
            // Close booking form with Escape key
            document.addEventListener('keydown', function(e) {
                if (e.key === 'Escape') {
                    if (bookingForm && bookingForm.style.display === 'block') {
                        closeBookingForm();
                    }
                }
            });
            
            // Add timeout for loading overlay (safety measure)
            setTimeout(function() {
                hideLoadingOverlay();
            }, 30000); // Hide after 30 seconds as a safety measure
            
            // Allow users to click on loading overlay to dismiss it (for debugging)
            const loadingOverlay = document.getElementById('loading-overlay');
            if (loadingOverlay) {
                loadingOverlay.addEventListener('click', function(e) {
                    if (e.target === loadingOverlay) {
                        hideLoadingOverlay();
                    }
                });
            }
        });

        // Enhanced Input Features
        function initializeEnhancedInputs() {
            // Add focus effects to all form controls
            const formControls = document.querySelectorAll('.form-control');
            formControls.forEach(control => {
                control.addEventListener('focus', function() {
                    this.parentElement.classList.add('focused');
                });
                
                control.addEventListener('blur', function() {
                    this.parentElement.classList.remove('focused');
                    validateField(this);
                });
                
                control.addEventListener('input', function() {
                    validateField(this);
                });
            });

            // Add character counter for textareas
            const textareas = document.querySelectorAll('textarea');
            textareas.forEach(textarea => {
                const counter = document.createElement('div');
                counter.className = 'char-counter';
                counter.style.cssText = 'font-size: 12px; color: #a0aec0; text-align: right; margin-top: 5px;';
                textarea.parentElement.appendChild(counter);
                
                function updateCounter() {
                    const maxLength = textarea.getAttribute('maxlength') || 500;
                    const currentLength = textarea.value.length;
                    counter.textContent = `${currentLength}/${maxLength}`;
                    
                    if (currentLength > maxLength * 0.9) {
                        counter.style.color = '#ffc107';
                    } else {
                        counter.style.color = '#a0aec0';
                    }
                }
                
                textarea.addEventListener('input', updateCounter);
                updateCounter();
            });
        }

        // Field validation
        function validateField(field) {
            const value = field.value.trim();
            const isRequired = field.hasAttribute('required');
            
            // Remove existing validation classes
            field.classList.remove('is-valid', 'is-invalid');
            
            // Remove existing status icons
            const existingIcon = field.parentElement.querySelector('.input-status-icon');
            if (existingIcon) {
                existingIcon.remove();
            }
            
            // Validate required fields
            if (isRequired && !value) {
                field.classList.add('is-invalid');
                addStatusIcon(field, 'error', 'fas fa-exclamation-circle');
                return false;
            }
            
            // Validate email fields
            if (field.type === 'email' && value) {
                const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
                if (!emailRegex.test(value)) {
                    field.classList.add('is-invalid');
                    addStatusIcon(field, 'error', 'fas fa-exclamation-circle');
                    return false;
                }
            }
            
            // Validate select fields
            if (field.tagName === 'SELECT' && isRequired && !value) {
                field.classList.add('is-invalid');
                addStatusIcon(field, 'error', 'fas fa-exclamation-circle');
                return false;
            }
            
            // If field is valid and has value
            if (value) {
                field.classList.add('is-valid');
                addStatusIcon(field, 'success', 'fas fa-check-circle');
            }
            
            return true;
        }

        // Add status icon
        function addStatusIcon(field, type, iconClass) {
            const icon = document.createElement('i');
            icon.className = `input-status-icon ${type} ${iconClass}`;
            field.parentElement.appendChild(icon);
        }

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

        // Load doctor availability data from PHP
        function loadDoctorAvailabilityData() {
            // Get availability data from PHP-generated JavaScript
            const availabilityScript = document.getElementById('doctor-availability-data');
            if (availabilityScript) {
                try {
                    window.doctorAvailabilityData = JSON.parse(availabilityScript.textContent);
                } catch (e) {
                    console.error('Error parsing doctor availability data:', e);
                    window.doctorAvailabilityData = {};
                }
            } else {
                window.doctorAvailabilityData = {};
            }
        }

        // Custom Calendar JavaScript
        let currentDate = new Date();
        let selectedDate = null;
        let currentMonth = currentDate.getMonth();
        let currentYear = currentDate.getFullYear();
        let selectedDoctorId = null;

        function initializeCalendar() {
            renderCalendar();
            
            // Close calendar when clicking outside (ignore toggle button)
            document.addEventListener('click', function(e) {
                const calendar = document.getElementById('custom-calendar');
                const datePicker = document.querySelector('.custom-date-picker');
                const overlay = document.getElementById('calendar-overlay');
                const toggleBtn = document.querySelector('.calendar-toggle-btn');
                
                if (!calendar || calendar.style.display === 'none' || calendar.style.display === '') {
                    return;
                }
                
                // Don't close if clicking toggle, inside calendar, or date picker input area
                if (toggleBtn && toggleBtn.contains(e.target)) return;
                if (calendar.contains(e.target)) return;
                if (datePicker && datePicker.contains(e.target)) return;
                
                closeCalendar();
            });

            // Close calendar when clicking overlay
            const calOverlay = document.getElementById('calendar-overlay');
            if (calOverlay) {
                calOverlay.addEventListener('click', closeCalendar);
            }
        }

        function toggleCalendar() {
            const calendar = document.getElementById('custom-calendar');
            const overlay = document.getElementById('calendar-overlay');
            
            if (calendar.style.display === 'none' || calendar.style.display === '') {
                openCalendar();
            } else {
                closeCalendar();
            }
        }

        function openCalendar() {
            const calendar = document.getElementById('custom-calendar');
            const overlay = document.getElementById('calendar-overlay');
            
            // Check if a doctor is selected
            const doctorId = document.getElementById('selected_doctor_id').value;
            if (!doctorId) {
                alert('Please select a doctor first to view available dates.');
                return;
            }
            
            selectedDoctorId = doctorId;
            
            // Solid, centered popup above everything (no blur on calendar itself)
            calendar.style.position = 'fixed';
            calendar.style.top = '50%';
            calendar.style.left = '50%';
            calendar.style.transform = 'translate(-50%, -50%)';
            calendar.style.width = '92%';
            calendar.style.maxWidth = '340px';
            calendar.style.zIndex = '99999';
            calendar.style.background = '#ffffff';
            calendar.style.opacity = '1';
            calendar.style.filter = 'none';
            calendar.style.backdropFilter = 'none';
            calendar.style.webkitBackdropFilter = 'none';
            calendar.classList.remove('hide');
            calendar.classList.add('show');
            calendar.style.display = 'block';
            
            overlay.style.display = 'block';
            overlay.style.zIndex = '99990';
            overlay.classList.remove('hide');
            
            // Re-render calendar with updated availability
            renderCalendar();
        }

        function closeCalendar() {
            const calendar = document.getElementById('custom-calendar');
            const overlay = document.getElementById('calendar-overlay');
            
            if (!calendar || calendar.style.display === 'none') return;
            
            overlay.classList.add('hide');
            calendar.classList.add('hide');
            calendar.classList.remove('show');
            
            setTimeout(() => {
                calendar.style.display = 'none';
                overlay.style.display = 'none';
                overlay.classList.remove('hide');
                calendar.classList.remove('hide');
            }, 200);
        }

        function renderCalendar() {
            const monthNames = [
                'January', 'February', 'March', 'April', 'May', 'June',
                'July', 'August', 'September', 'October', 'November', 'December'
            ];

            // Update header
            document.getElementById('current-month-year').textContent = 
                `${monthNames[currentMonth]} ${currentYear}`;

            // Get first day of month and number of days
            const firstDay = new Date(currentYear, currentMonth, 1);
            const lastDay = new Date(currentYear, currentMonth + 1, 0);
            const startDate = new Date(firstDay);
            startDate.setDate(startDate.getDate() - firstDay.getDay());

            const calendarDays = document.getElementById('calendar-days');
            calendarDays.innerHTML = '';

            // Generate calendar days
            for (let i = 0; i < 42; i++) {
                const date = new Date(startDate);
                date.setDate(startDate.getDate() + i);

                const dayElement = document.createElement('div');
                dayElement.className = 'calendar-day';
                dayElement.textContent = date.getDate();

                // Check if it's today
                if (isSameDay(date, currentDate)) {
                    dayElement.classList.add('today');
                }

                // Check if it's selected
                if (selectedDate && isSameDay(date, selectedDate)) {
                    dayElement.classList.add('selected');
                }

                // Check if it's from other month
                if (date.getMonth() !== currentMonth) {
                    dayElement.classList.add('other-month');
                }

                // Check if it's disabled (past date or doctor not available)
                const isPastDate = date < new Date().setHours(0, 0, 0, 0);
                const isDoctorAvailable = checkDoctorAvailability(date);
                
                if (isPastDate || !isDoctorAvailable) {
                    dayElement.classList.add('disabled');
                    if (!isDoctorAvailable && !isPastDate) {
                        dayElement.title = 'Doctor not available on this day';
                    } else if (isPastDate) {
                        dayElement.title = 'Past date';
                    }
                } else {
                    dayElement.addEventListener('click', () => selectDate(date));
                }

                calendarDays.appendChild(dayElement);
            }
        }

        function checkDoctorAvailability(date) {
            const doctorId = selectedDoctorId || document.getElementById('selected_doctor_id').value;
            if (!doctorId) return false;

            // Get day of week in lowercase
            const dayOfWeek = date.toLocaleDateString('en-US', { weekday: 'long' }).toLowerCase();
            
            // Support both string and number keys (JSON object keys are often strings)
            const availabilityData = window.doctorAvailabilityData || {};
            const doctorData = availabilityData[doctorId] || availabilityData[String(doctorId)] || availabilityData[Number(doctorId)];
            if (!doctorData) return false;

            const dayAvailability = doctorData[dayOfWeek];
            if (!dayAvailability) return false;

            // is_available may be 1, "1", true, or boolean
            const available = dayAvailability.is_available === true
                || dayAvailability.is_available === 1
                || dayAvailability.is_available === '1';

            if (!available) return false;
            
            const patientsPerDay = Number(dayAvailability.patients_per_day) || 10;
            return patientsPerDay > 0;
        }

        // Format date as YYYY-MM-DD in local timezone (avoid UTC shifting the calendar date)
        function formatDateLocal(dateObj) {
            const y = dateObj.getFullYear();
            const m = String(dateObj.getMonth() + 1).padStart(2, '0');
            const d = String(dateObj.getDate()).padStart(2, '0');
            return `${y}-${m}-${d}`;
        }

function selectDate(date) {
    const doctorId = selectedDoctorId || document.getElementById('selected_doctor_id').value;

    if (!doctorId) {
        alert('Please select a doctor first.');
        return;
    }

    const dateStr = formatDateLocal(date);

    const url = `<?php echo e(route('appointments.slots')); ?>?doctor_id=${encodeURIComponent(doctorId)}&date=${encodeURIComponent(dateStr)}`;

    fetch(url, {
        headers: {
            'Accept': 'application/json'
        },
        credentials: 'same-origin'
    })
    .then(async response => {
        const data = await response.json();

        if (!response.ok) {
            throw new Error(data.message || `Request failed (${response.status})`);
        }

        return data;
    })
    .then(data => {
        console.log('Appointment slot response:', data);

        if (!data.available) {
            alert('The selected doctor is not available on this day.');
            return;
        }

        if (Number(data.slots_left) <= 0) {
            alert('Sorry, all appointment slots for this date are full. Please select another date.');
            return;
        }

        selectedDate = date;

        const displayInput = document.getElementById('appointment_date_display');
        const hiddenInput = document.getElementById('appointment_date');

        displayInput.value = date.toLocaleDateString('en-US', {
            weekday: 'long',
            year: 'numeric',
            month: 'long',
            day: 'numeric'
        });

        hiddenInput.value = dateStr;

        // IMPORTANT: Notify JavaScript that the selected date changed.
        hiddenInput.dispatchEvent(new Event('change', {
            bubbles: true
        }));

        closeCalendar();
        renderCalendar();

        // Refresh the appointment time dropdown.
        if (typeof loadAppointmentTimes === 'function') {
            loadAppointmentTimes();
        }
    })
    .catch(error => {
        console.error('Error checking slots:', error);
        alert('Error checking availability. Please try again.');
    });
}

        // Function to fetch and display available slots
        function fetchAvailableSlots(date) {
            const doctorId = document.getElementById('selected_doctor_id').value;
            const slotsInfo = document.getElementById('slots-info');
            const slotsDetails = document.getElementById('slots-details');
            
            if (!doctorId || !date) {
                slotsInfo.style.display = 'none';
                return;
            }
            
            // Show loading state
            slotsInfo.style.display = 'block';
            slotsInfo.style.backgroundColor = '#f8f9fa';
            slotsInfo.style.borderLeft = '4px solid #6c757d';
            slotsDetails.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Checking available slots...';
            
            // Fetch slots information
            fetch(`<?php echo e(route('appointments.slots')); ?>?doctor_id=${encodeURIComponent(doctorId)}&date=${encodeURIComponent(date)}`, { headers: { 'Accept': 'application/json' }, credentials: 'same-origin' })
                .then(response => response.json())
                .then(data => {
                    if (data.error) {
                        slotsInfo.style.display = 'none';
                        return;
                    }
                    
                    if (!data.available) {
                        slotsInfo.style.display = 'block';
                        slotsInfo.style.backgroundColor = '#fff3cd';
                        slotsInfo.style.borderLeft = '4px solid #ffc107';
                        slotsDetails.innerHTML = `
                            <i class="fas fa-exclamation-triangle" style="color: #856404;"></i>
                            <strong style="color: #856404;">Doctor not available on this day</strong>
                        `;
                        return;
                    }
                    
                    const slotsLeft = data.slots_left;
                    const totalSlots = data.total_slots;
                    const booked = data.booked;
                    
                    // Update display based on slots remaining
                    if (slotsLeft <= 0) {
                        slotsInfo.style.display = 'block';
                        slotsInfo.style.backgroundColor = '#f8d7da';
                        slotsInfo.style.borderLeft = '4px solid #dc3545';
                        slotsDetails.innerHTML = `
                            <i class="fas fa-times-circle" style="color: #721c24;"></i>
                            <strong style="color: #721c24;">No slots available</strong>
                            <div style="margin-top: 5px; font-size: 13px; color: #721c24;">
                                All ${totalSlots} appointment slots for this date are full. Please select another date.
                            </div>
                        `;
                    } else if (slotsLeft <= 3) {
                        slotsInfo.style.display = 'block';
                        slotsInfo.style.backgroundColor = '#fff3cd';
                        slotsInfo.style.borderLeft = '4px solid #ffc107';
                        slotsDetails.innerHTML = `
                            <i class="fas fa-exclamation-circle" style="color: #856404;"></i>
                            <strong style="color: #856404;">Only ${slotsLeft} slot${slotsLeft > 1 ? 's' : ''} remaining!</strong>
                            <div style="margin-top: 5px; font-size: 13px; color: #856404;">
                                ${booked} of ${totalSlots} slots booked. Book now to secure your appointment.
                            </div>
                        `;
                    } else {
                        slotsInfo.style.display = 'block';
                        slotsInfo.style.backgroundColor = '#d4edda';
                        slotsInfo.style.borderLeft = '4px solid #28a745';
                        slotsDetails.innerHTML = `
                            <i class="fas fa-check-circle" style="color: #155724;"></i>
                            <strong style="color: #155724;">${slotsLeft} slots available</strong>
                            <div style="margin-top: 5px; font-size: 13px; color: #155724;">
                                ${booked} of ${totalSlots} slots booked. ${slotsLeft} slots remaining for this date.
                            </div>
                        `;
                    }
                })
                .catch(error => {
                    console.error('Error fetching slots:', error);
                    slotsInfo.style.display = 'none';
                });
        }

        function previousMonth() {
            currentMonth--;
            if (currentMonth < 0) {
                currentMonth = 11;
                currentYear--;
            }
            renderCalendar();
        }

        function nextMonth() {
            currentMonth++;
            if (currentMonth > 11) {
                currentMonth = 0;
                currentYear++;
            }
            renderCalendar();
        }

        function setToday() {
            // Only allow selecting today if doctor is available
            if (checkDoctorAvailability(currentDate)) {
                selectDate(currentDate);
            } else {
                alert('Doctor is not available today. Please select another date.');
            }
        }

        function clearDate() {
            selectedDate = null;
            document.getElementById('appointment_date_display').value = '';
            document.getElementById('appointment_date').value = '';
            renderCalendar();
        }

        function isSameDay(date1, date2) {
            return date1.getDate() === date2.getDate() &&
                   date1.getMonth() === date2.getMonth() &&
                   date1.getFullYear() === date2.getFullYear();
        }

        // loadTimeSlots function removed - appointments are now first-come-first-served

        // Success Modal Functions
        function showSuccessModal() {
            const modal = document.getElementById('successModal');
            if (modal) {
                modal.style.display = 'flex';
                // Trigger confetti animation
                triggerConfetti();
            }
        }

        function closeSuccessModal() {
            const modal = document.getElementById('successModal');
            if (modal) {
                modal.style.display = 'none';
            }
        }

        function triggerConfetti() {
            // Multiple confetti bursts for celebration
            const duration = 3000;
            const animationEnd = Date.now() + duration;
            const defaults = { startVelocity: 30, spread: 360, ticks: 60, zIndex: 0 };

            function randomInRange(min, max) {
                return Math.random() * (max - min) + min;
            }

            const interval = setInterval(function() {
                const timeLeft = animationEnd - Date.now();

                if (timeLeft <= 0) {
                    return clearInterval(interval);
                }

                const particleCount = 50 * (timeLeft / duration);

                // First burst
                confetti({
                    ...defaults,
                    particleCount,
                    origin: { x: randomInRange(0.1, 0.3), y: Math.random() - 0.2 }
                });

                // Second burst
                confetti({
                    ...defaults,
                    particleCount,
                    origin: { x: randomInRange(0.7, 0.9), y: Math.random() - 0.2 }
                });
            }, 250);

            // Additional celebration bursts
            setTimeout(() => {
                confetti({
                    particleCount: 100,
                    spread: 70,
                    origin: { y: 0.6 }
                });
            }, 500);

            setTimeout(() => {
                confetti({
                    particleCount: 100,
                    spread: 70,
                    origin: { y: 0.6 }
                });
            }, 1000);

            setTimeout(() => {
                confetti({
                    particleCount: 100,
                    spread: 70,
                    origin: { y: 0.6 }
                });
            }, 1500);
        }

        // Show modal when page loads with success message
        document.addEventListener('DOMContentLoaded', function() {
            const modal = document.getElementById('successModal');
            if (modal) {
                showSuccessModal();
            }
        });

        // Close modal when clicking outside
        document.addEventListener('click', function(e) {
            const modal = document.getElementById('successModal');
            if (modal && e.target === modal) {
                closeSuccessModal();
            }
        });

        // Close modal with Escape key
        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape') {
                closeSuccessModal();
            }
        });

        // Navigation functions
        function viewAppointments() {
            window.location.href = <?php echo json_encode(route('patient.appointment-status'), 15, 512) ?>;
        }

        function goToDashboard() {
            window.location.href = <?php echo json_encode(route('patients.dashboard-patient'), 15, 512) ?>;
        }


function loadAppointmentTimes() {
    const doctorId = document.getElementById('selected_doctor_id').value;
    const appointmentDate = document.getElementById('appointment_date').value;
    const timeSelect = document.getElementById('appointment_time');

    if (!doctorId || !appointmentDate) {
        timeSelect.disabled = true;
        timeSelect.innerHTML =
            '<option value="">Select doctor and date first</option>';
        return;
    }

    timeSelect.disabled = true;
    timeSelect.innerHTML =
        '<option value="">Loading available times...</option>';

    fetch(`<?php echo e(route('patient.available-slots')); ?>?doctor_id=${encodeURIComponent(doctorId)}&date=${encodeURIComponent(appointmentDate)}`)
        .then(response => {
            if (!response.ok) {
                throw new Error('Unable to load appointment times.');
            }
            return response.json();
        })
        .then(data => {
            timeSelect.innerHTML =
                '<option value="">Select appointment time</option>';

            if (!data.slots || data.slots.length === 0) {
                timeSelect.innerHTML =
                    '<option value="">No available times</option>';
                timeSelect.disabled = true;
                return;
            }

            let hasAvailableTime = false;

            data.slots.forEach(slot => {
                const option = document.createElement('option');

                option.value = slot.value;
                option.textContent = slot.booked
                    ? `${slot.label} - Booked`
                    : slot.label;

                option.disabled = slot.booked;

                if (!slot.booked) {
                    hasAvailableTime = true;
                }

                timeSelect.appendChild(option);
            });

            timeSelect.disabled = !hasAvailableTime;
        })
        .catch(error => {
            console.error(error);

            timeSelect.innerHTML =
                '<option value="">Unable to load times. Please try again.</option>';

            timeSelect.disabled = true;
        });
}

    </script>
</body>
</html>

<?php if ($__env->exists('patients.bottom_nav')) echo $__env->make('patients.bottom_nav', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>


<?php /**PATH C:\xampp\htdocs\testingdsd\hospital-system\resources\views/patients/book-appointment.blade.php ENDPATH**/ ?>