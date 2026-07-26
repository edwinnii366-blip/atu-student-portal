<?php
/**
 * Sidebar Navigation
 */
$user = Auth::user();
?>
<aside class="col-md-3 bg-light p-3 border-end">
    <nav class="nav flex-column">
        <?php if ($user['role'] === ROLE_STUDENT): ?>
            <a class="nav-link" href="<?php echo APP_URL; ?>/dashboard">
                <i class="fas fa-home"></i> Dashboard
            </a>
            <a class="nav-link" href="<?php echo APP_URL; ?>/student/courses">
                <i class="fas fa-book"></i> My Courses
            </a>
            <a class="nav-link" href="<?php echo APP_URL; ?>/student/results">
                <i class="fas fa-chart-bar"></i> Results
            </a>
            <a class="nav-link" href="<?php echo APP_URL; ?>/student/assignments">
                <i class="fas fa-tasks"></i> Assignments
            </a>
            <a class="nav-link" href="<?php echo APP_URL; ?>/student/timetable">
                <i class="fas fa-calendar"></i> Timetable
            </a>
            <a class="nav-link" href="<?php echo APP_URL; ?>/student/lecturers">
                <i class="fas fa-chalkboard-user"></i> Lecturers
            </a>
            <a class="nav-link" href="<?php echo APP_URL; ?>/student/fees">
                <i class="fas fa-money-bill"></i> Fees
            </a>
            <a class="nav-link" href="<?php echo APP_URL; ?>/student/notifications">
                <i class="fas fa-bell"></i> Notifications
            </a>
        <?php elseif ($user['role'] === ROLE_LECTURER): ?>
            <a class="nav-link" href="<?php echo APP_URL; ?>/lecturer/dashboard">
                <i class="fas fa-home"></i> Dashboard
            </a>
            <a class="nav-link" href="<?php echo APP_URL; ?>/lecturer/courses">
                <i class="fas fa-book"></i> My Courses
            </a>
            <a class="nav-link" href="<?php echo APP_URL; ?>/lecturer/grades">
                <i class="fas fa-chart-bar"></i> Grades
            </a>
            <a class="nav-link" href="<?php echo APP_URL; ?>/lecturer/assignments">
                <i class="fas fa-tasks"></i> Assignments
            </a>
        <?php elseif ($user['role'] === ROLE_ADMIN): ?>
            <a class="nav-link" href="<?php echo APP_URL; ?>/admin/dashboard">
                <i class="fas fa-home"></i> Dashboard
            </a>
            <a class="nav-link" href="<?php echo APP_URL; ?>/admin/students">
                <i class="fas fa-users"></i> Students
            </a>
            <a class="nav-link" href="<?php echo APP_URL; ?>/admin/lecturers">
                <i class="fas fa-chalkboard-user"></i> Lecturers
            </a>
            <a class="nav-link" href="<?php echo APP_URL; ?>/admin/courses">
                <i class="fas fa-book"></i> Courses
            </a>
            <a class="nav-link" href="<?php echo APP_URL; ?>/admin/results">
                <i class="fas fa-chart-bar"></i> Results
            </a>
            <a class="nav-link" href="<?php echo APP_URL; ?>/admin/import">
                <i class="fas fa-file-import"></i> Import Data
            </a>
            <a class="nav-link" href="<?php echo APP_URL; ?>/admin/settings">
                <i class="fas fa-cog"></i> Settings
            </a>
        <?php endif; ?>
        
        <hr class="my-3">
        <a class="nav-link" href="<?php echo APP_URL; ?>/profile">
            <i class="fas fa-user"></i> My Profile
        </a>
        <a class="nav-link" href="<?php echo APP_URL; ?>/logout">
            <i class="fas fa-sign-out-alt"></i> Logout
        </a>
    </nav>
</aside>
