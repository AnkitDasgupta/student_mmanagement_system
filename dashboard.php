<?php
$BASE_URL = '';
require_once 'includes/auth_check.php';
require_once 'config/database.php';

$pdo = getDBConnection();

$totalStudents    = $pdo->query("SELECT COUNT(*) FROM students")->fetchColumn();
$totalCourses     = $pdo->query("SELECT COUNT(*) FROM courses")->fetchColumn();
$totalEnrollments = $pdo->query("SELECT COUNT(*) FROM enrollments")->fetchColumn();

$recentStudents = $pdo->query("SELECT * FROM students ORDER BY created_at DESC LIMIT 5")->fetchAll();

$recentEnrollments = $pdo->query("
    SELECT e.*, s.full_name AS student_name, c.course_name FROM enrollments e
    JOIN students s ON s.id = e.student_id
    JOIN courses c ON c.id = e.course_id
    ORDER BY e.created_at DESC LIMIT 5
")->fetchAll();

$pageTitle = 'Dashboard';
$activePage = 'dashboard';
include 'includes/header.php';
include 'includes/sidebar.php';
?>

<div class="main-content">
    <div class="topbar">
        <div class="d-flex align-items-center gap-3">
            <button class="sidebar-toggle-btn" onclick="toggleSidebar()"><i class="fa-solid fa-bars"></i></button>
            <h1>Dashboard</h1>
        </div>
        <div class="admin-chip">
            <div class="avatar"><?php echo strtoupper(substr($_SESSION['admin_name'], 0, 1)); ?></div>
            <?php echo htmlspecialchars($_SESSION['admin_name']); ?>
        </div>
    </div>

    <!-- Stat Boxes -->
    <div class="row g-4 mb-4">
        <div class="col-md-4">
            <div class="stat-card students">
                <div class="stat-icon"><i class="fa-solid fa-user-graduate"></i></div>
                <div>
                    <div class="stat-number"><?php echo (int)$totalStudents; ?></div>
                    <div class="stat-label">Total Students</div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="stat-card courses">
                <div class="stat-icon"><i class="fa-solid fa-book"></i></div>
                <div>
                    <div class="stat-number"><?php echo (int)$totalCourses; ?></div>
                    <div class="stat-label">Total Courses</div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="stat-card enrollments">
                <div class="stat-icon"><i class="fa-solid fa-clipboard-list"></i></div>
                <div>
                    <div class="stat-number"><?php echo (int)$totalEnrollments; ?></div>
                    <div class="stat-label">Total Enrollments</div>
                </div>
            </div>
        </div>
    </div>

    <div class="row g-4">
        <!-- Recent Students -->
        <div class="col-lg-6">
            <div class="content-card">
                <div class="card-header-row">
                    <h5><i class="fa-solid fa-user-graduate me-2" style="color:#0b3d2e;"></i>Recent Students</h5>
                    <a href="students/index.php" class="btn btn-sm btn-outline-dark rounded-pill px-3">View All</a>
                </div>
                <div class="table-responsive">
                    <table class="table table-custom mb-0">
                        <thead><tr><th>Name</th><th>Student Code</th><th>Status</th></tr></thead>
                        <tbody>
                        <?php if (count($recentStudents) === 0): ?>
                            <tr><td colspan="3" class="text-center text-muted py-4">No students found</td></tr>
                        <?php else: foreach ($recentStudents as $st): ?>
                            <tr>
                                <td><strong><?php echo htmlspecialchars($st['full_name']); ?></strong><br>
                                    <small class="text-muted"><?php echo htmlspecialchars($st['email']); ?></small></td>
                                <td><?php echo htmlspecialchars($st['student_code']); ?></td>
                                <td><span class="badge-status badge-<?php echo strtolower($st['status']); ?>"><?php echo htmlspecialchars($st['status']); ?></span></td>
                            </tr>
                        <?php endforeach; endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- Recent Enrollments -->
        <div class="col-lg-6">
            <div class="content-card">
                <div class="card-header-row">
                    <h5><i class="fa-solid fa-clipboard-list me-2" style="color:#e0982c;"></i>Recent Enrollments</h5>
                    <a href="enrollments/index.php" class="btn btn-sm btn-outline-dark rounded-pill px-3">View All</a>
                </div>
                <div class="table-responsive">
                    <table class="table table-custom mb-0">
                        <thead><tr><th>Student</th><th>Course</th><th>Status</th></tr></thead>
                        <tbody>
                        <?php if (count($recentEnrollments) === 0): ?>
                            <tr><td colspan="3" class="text-center text-muted py-4">No enrollments found</td></tr>
                        <?php else: foreach ($recentEnrollments as $en): ?>
                            <tr>
                                <td><strong><?php echo htmlspecialchars($en['student_name']); ?></strong></td>
                                <td><?php echo htmlspecialchars($en['course_name']); ?></td>
                                <td><span class="badge-status badge-<?php echo strtolower($en['status']); ?>"><?php echo htmlspecialchars($en['status']); ?></span></td>
                            </tr>
                        <?php endforeach; endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
