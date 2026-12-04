
<!-- Sidebar -->
<div class="sidebar">

    <!-- Header/Branding -->
    <div class="sidebar-header">
        <div class="logo">
            <div class="logo-icon">
                <i class="fas fa-user-md"></i>
            </div>
            <span class="logo-text">Doctor Panel</span>
        </div>
    </div>

    <!-- Navigation Menu -->
    <nav class="sidebar-nav">

        <!-- Dashboard -->
        <a href="<?php echo e(route('doctor.dashboard-doctor')); ?>"
           class="nav-item <?php echo e(request()->routeIs('doctor.dashboard-doctor') ? 'active' : ''); ?>">
            <i class="fas fa-tachometer-alt"></i>
            <span>Dashboard</span>
            <i class="fas fa-chevron-right"></i>
        </a>

        <!-- My Appointments -->
        <?php if(Route::has('doctor.appointments')): ?>
            <a href="<?php echo e(route('doctor.appointments')); ?>"
               class="nav-item <?php echo e(request()->routeIs('doctor.appointments') ? 'active' : ''); ?>">
                <i class="fas fa-calendar-check"></i>
                <span>My Appointments</span>
                <i class="fas fa-chevron-right"></i>
            </a>
        <?php else: ?>
            <a href="#" class="nav-item" onclick="return false;">
                <i class="fas fa-calendar-check"></i>
                <span>My Appointments</span>
                <i class="fas fa-chevron-right"></i>
            </a>
        <?php endif; ?>

        <!-- Completed Appointments -->
        <?php if(Route::has('doctor.completed-appointments')): ?>
            <a href="<?php echo e(route('doctor.completed-appointments')); ?>"
               class="nav-item <?php echo e(request()->routeIs('doctor.completed-appointments') ? 'active' : ''); ?>">
                <i class="fas fa-check-double"></i>
                <span>Completed Appointments</span>
                <i class="fas fa-chevron-right"></i>
            </a>
        <?php else: ?>
            <a href="#" class="nav-item" onclick="return false;">
                <i class="fas fa-check-double"></i>
                <span>Completed Appointments</span>
                <i class="fas fa-chevron-right"></i>
            </a>
        <?php endif; ?>

        <!-- Set Availability -->
        <?php if(Route::has('doctor.availability')): ?>
            <a href="<?php echo e(route('doctor.availability')); ?>"
               class="nav-item <?php echo e(request()->routeIs('doctor.availability') ? 'active' : ''); ?>">
                <i class="fas fa-clock"></i>
                <span>Set Availability</span>
                <i class="fas fa-chevron-right"></i>
            </a>
        <?php else: ?>
            <a href="#" class="nav-item" onclick="return false;">
                <i class="fas fa-clock"></i>
                <span>Set Availability</span>
                <i class="fas fa-chevron-right"></i>
            </a>
        <?php endif; ?>

        <!-- Profile -->
        <?php if(Route::has('doctor.doctor-profile')): ?>
            <a href="<?php echo e(route('doctor.doctor-profile')); ?>"
               class="nav-item <?php echo e(request()->routeIs('doctor.doctor-profile') ? 'active' : ''); ?>">
                <i class="fas fa-user-edit"></i>
                <span>Profile</span>
                <i class="fas fa-chevron-right"></i>
            </a>
        <?php else: ?>
            <a href="#" class="nav-item" onclick="return false;">
                <i class="fas fa-user-edit"></i>
                <span>Profile</span>
                <i class="fas fa-chevron-right"></i>
            </a>
        <?php endif; ?>

    </nav>

    <!-- Footer -->
    <div class="sidebar-footer">
        <p>Doctor Dashboard</p>
    </div>

</div>

<style>
    /* Sidebar Styles */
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

    /* Mobile Responsive */
    @media (max-width: 768px) {
        .sidebar {
            transform: translateX(-100%);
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
    }
</style>
<?php /**PATH C:\xampp\htdocs\PINAKA FINAL SA IT ELECT\hospital-system\resources\views/doctor/sidebar-doctor.blade.php ENDPATH**/ ?>