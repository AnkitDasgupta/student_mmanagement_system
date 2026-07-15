<?php
$BASE_URL = '../';
require_once '../includes/auth_check.php';
require_once '../config/database.php';

$pdo = getDBConnection();

$search = trim($_GET['search'] ?? '');
$sql = "SELECT e.*, s.full_name AS student_name, s.student_code, c.course_name, c.course_code
        FROM enrollments e
        JOIN students s ON s.id = e.student_id
        JOIN courses c ON c.id = e.course_id";
if ($search !== '') {
    $sql .= " WHERE s.full_name LIKE :s1 OR c.course_name LIKE :s2 OR e.status LIKE :s3";
    $stmt = $pdo->prepare($sql . " ORDER BY e.id DESC");
    $stmt->execute(['s1' => "%$search%", 's2' => "%$search%", 's3' => "%$search%"]);
} else {
    $stmt = $pdo->query($sql . " ORDER BY e.id DESC");
}
$enrollments = $stmt->fetchAll();

$successMsg = $_SESSION['success_msg'] ?? '';
unset($_SESSION['success_msg']);

$pageTitle = 'Enrollments';
$activePage = 'enrollments';
include '../includes/header.php';
include '../includes/sidebar.php';
?>

<div class="main-content">
    <div class="topbar">
        <div class="d-flex align-items-center gap-3">
            <button class="sidebar-toggle-btn" onclick="toggleSidebar()"><i class="fa-solid fa-bars"></i></button>
            <h1>Enrollments</h1>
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
            <h5><i class="fa-solid fa-clipboard-list me-2" style="color:#2f6f9e;"></i>Enrollment List (<?php echo count($enrollments); ?>)</h5>
            <div class="d-flex gap-2 flex-wrap">
                <form class="d-flex" method="GET">
                    <input type="text" name="search" class="form-control form-control-sm" style="min-width:220px;" placeholder="Search enrollment..." value="<?php echo htmlspecialchars($search); ?>">
                    <button class="btn btn-sm btn-outline-secondary ms-2"><i class="fa-solid fa-search"></i></button>
                </form>
                <a href="create.php" class="btn-add-new"><i class="fa-solid fa-plus"></i> New Enrollment</a>
            </div>
        </div>

        <div class="table-responsive">
            <table class="table table-custom mb-0">
                <thead>
                <tr><th>Student</th><th>Course</th><th>Semester</th><th>Enrolled On</th><th>Grade</th><th>Status</th><th class="text-end">Actions</th></tr>
                </thead>
                <tbody>
                <?php if (count($enrollments) === 0): ?>
                    <tr><td colspan="7" class="text-center text-muted py-5">No enrollments found. Click "New Enrollment" to create one.</td></tr>
                <?php else: foreach ($enrollments as $en): ?>
                    <tr>
                        <td><strong><?php echo htmlspecialchars($en['student_name']); ?></strong><br><small class="text-muted"><?php echo htmlspecialchars($en['student_code']); ?></small></td>
                        <td><?php echo htmlspecialchars($en['course_name']); ?><br><small class="text-muted"><?php echo htmlspecialchars($en['course_code']); ?></small></td>
                        <td><?php echo htmlspecialchars($en['semester']); ?></td>
                        <td><?php echo date('d M Y', strtotime($en['enrollment_date'])); ?></td>
                        <td><?php echo htmlspecialchars($en['grade'] ?: '-'); ?></td>
                        <td><span class="badge-status badge-<?php echo strtolower($en['status']); ?>"><?php echo htmlspecialchars($en['status']); ?></span></td>
                        <td class="text-end">
                            <a href="edit.php?id=<?php echo $en['id']; ?>" class="btn-icon-action btn-edit" title="Edit"><i class="fa-solid fa-pen"></i></a>
                            <a href="delete.php?id=<?php echo $en['id']; ?>" class="btn-icon-action btn-delete" title="Delete" onclick="return confirm('Are you sure you want to delete this enrollment? This will also delete related attendance records.');"><i class="fa-solid fa-trash"></i></a>
                        </td>
                    </tr>
                <?php endforeach; endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>
