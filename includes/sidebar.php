<?php
$activePage = $activePage ?? '';
?>
<div class="sidebar" id="sidebar">
    <div class="sidebar-brand">
        <div class="logo-icon"><i class="fa-solid fa-graduation-cap"></i></div>
        <span>Student Management<br>System</span>
    </div>
    <div class="sidebar-nav">
        <a href="<?php echo $BASE_URL; ?>dashboard.php" class="nav-link <?php echo $activePage === 'dashboard' ? 'active' : ''; ?>">
            <i class="fa-solid fa-gauge-high"></i> Dashboard
        </a>
        <a href="<?php echo $BASE_URL; ?>students/index.php" class="nav-link <?php echo $activePage === 'students' ? 'active' : ''; ?>">
            <i class="fa-solid fa-user-graduate"></i> Student
        </a>
        <a href="<?php echo $BASE_URL; ?>courses/index.php" class="nav-link <?php echo $activePage === 'courses' ? 'active' : ''; ?>">
            <i class="fa-solid fa-book"></i> Course
        </a>
        <a href="<?php echo $BASE_URL; ?>enrollments/index.php" class="nav-link <?php echo $activePage === 'enrollments' ? 'active' : ''; ?>">
            <i class="fa-solid fa-clipboard-list"></i> Enrollment
        </a>
        <a href="<?php echo $BASE_URL; ?>attendance/index.php" class="nav-link <?php echo $activePage === 'attendance' ? 'active' : ''; ?>">
            <i class="fa-solid fa-clipboard-check"></i> Attendance
        </a>
    </div>
    <div class="sidebar-footer">
        <a href="<?php echo $BASE_URL; ?>settings.php" class="settings-link">
            <i class="fa-solid fa-gear"></i> Account Settings
        </a>
        <a href="<?php echo $BASE_URL; ?>logout.php" class="logout-link" onclick="return confirm('Are you sure you want to logout?');">
            <i class="fa-solid fa-right-from-bracket"></i> Logout
        </a>
    </div>
</div>
