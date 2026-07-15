<?php
$BASE_URL = '../';
require_once '../includes/auth_check.php';
require_once '../config/database.php';

$pdo = getDBConnection();

$search = trim($_GET['search'] ?? '');
if ($search !== '') {
    $stmt = $pdo->prepare("SELECT * FROM courses WHERE course_name LIKE :s1 OR course_code LIKE :s2 OR instructor LIKE :s3 ORDER BY id DESC");
    $stmt->execute(['s1' => "%$search%", 's2' => "%$search%", 's3' => "%$search%"]);
} else {
    $stmt = $pdo->query("SELECT * FROM courses ORDER BY id DESC");
}
$courses = $stmt->fetchAll();

$successMsg = $_SESSION['success_msg'] ?? '';
unset($_SESSION['success_msg']);

$pageTitle = 'Courses';
$activePage = 'courses';
include '../includes/header.php';
include '../includes/sidebar.php';
?>

<div class="main-content">
    <div class="topbar">
        <div class="d-flex align-items-center gap-3">
            <button class="sidebar-toggle-btn" onclick="toggleSidebar()"><i class="fa-solid fa-bars"></i></button>
            <h1>Courses</h1>
        </div>
        <div class="admin-chip">
            <div class="avatar"><?php echo strtoupper(substr($_SESSION['admin_name'], 0, 1)); ?></div>
            <?php echo htmlspecialchars($_SESSION['admin_name']); ?>
        </div>
    </div>

    <?php if ($successMsg): ?>
        <div class="alert alert-success auto-dismiss-alert alert-dismissible fade show" role="alert">
            <i class="fa-solid fa-circle-check me-1"></i> <?php echo htmlspecialchars($successMsg); ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    <div class="content-card">
        <div class="card-header-row">
            <h5><i class="fa-solid fa-book me-2" style="color:#e0982c;"></i>Course List (<?php echo count($courses); ?>)</h5>
            <div class="d-flex gap-2 flex-wrap">
                <form class="d-flex" method="GET">
                    <input type="text" name="search" class="form-control form-control-sm" style="min-width:220px;" placeholder="Search course..." value="<?php echo htmlspecialchars($search); ?>">
                    <button class="btn btn-sm btn-outline-secondary ms-2"><i class="fa-solid fa-search"></i></button>
                </form>
                <a href="create.php" class="btn-add-new"><i class="fa-solid fa-plus"></i> Add Course</a>
            </div>
        </div>

        <div class="table-responsive">
            <table class="table table-custom mb-0">
                <thead>
                <tr><th>Code</th><th>Course Name</th><th>Credit Hours</th><th>Instructor</th><th>Status</th><th class="text-end">Actions</th></tr>
                </thead>
                <tbody>
                <?php if (count($courses) === 0): ?>
                    <tr><td colspan="6" class="text-center text-muted py-5">No courses found. Click "Add Course" to create one.</td></tr>
                <?php else: foreach ($courses as $c): ?>
                    <tr>
                        <td><span class="course-code-chip"><?php echo htmlspecialchars($c['course_code']); ?></span></td>
                        <td><strong><?php echo htmlspecialchars($c['course_name']); ?></strong></td>
                        <td><?php echo (int)$c['credit_hours']; ?></td>
                        <td><?php echo htmlspecialchars($c['instructor']); ?></td>
                        <td><span class="badge-status badge-<?php echo strtolower($c['status']); ?>"><?php echo htmlspecialchars($c['status']); ?></span></td>
                        <td class="text-end">
                            <a href="edit.php?id=<?php echo $c['id']; ?>" class="btn-icon-action btn-edit" title="Edit"><i class="fa-solid fa-pen"></i></a>
                            <a href="delete.php?id=<?php echo $c['id']; ?>" class="btn-icon-action btn-delete" title="Delete" onclick="return confirm('Are you sure you want to delete this course? This will also delete related enrollments and attendance records.');"><i class="fa-solid fa-trash"></i></a>
                        </td>
                    </tr>
                <?php endforeach; endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>
