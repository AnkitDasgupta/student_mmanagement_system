<?php
$BASE_URL = '../';
require_once '../includes/auth_check.php';
require_once '../config/database.php';

$pdo = getDBConnection();
$enrollments = $pdo->query("
    SELECT e.id, s.full_name AS student_name, s.student_code, c.course_name, e.semester
    FROM enrollments e
    JOIN students s ON s.id = e.student_id
    JOIN courses c ON c.id = e.course_id
    WHERE e.status = 'Enrolled'
    ORDER BY s.full_name
")->fetchAll();

$errors = [];
$formData = ['enrollment_id' => '', 'attendance_date' => date('Y-m-d'), 'status' => 'Present', 'remarks' => ''];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    foreach ($formData as $key => $val) {
        $formData[$key] = trim($_POST[$key] ?? '');
    }

    if ($formData['enrollment_id'] === '') $errors[] = "Please select a student enrollment.";
    if ($formData['attendance_date'] === '') $errors[] = "Date is required.";

    if (empty($errors)) {
        try {
            $stmt = $pdo->prepare("INSERT INTO attendance (enrollment_id, attendance_date, status, remarks)
                VALUES (:enrollment_id, :attendance_date, :status, :remarks)");
            $stmt->execute($formData);
            $_SESSION['success_msg'] = "Attendance marked successfully!";
            header("Location: index.php");
            exit;
        } catch (PDOException $e) {
            if ($e->getCode() == 23000) {
                $errors[] = "Attendance for this student/course on this date has already been recorded.";
            } else {
                $errors[] = "Database error: " . $e->getMessage();
            }
        }
    }
}

$pageTitle = 'Mark Attendance';
$activePage = 'attendance';
include '../includes/header.php';
include '../includes/sidebar.php';
?>

<div class="main-content">
    <div class="topbar">
        <div class="d-flex align-items-center gap-3">
            <button class="sidebar-toggle-btn" onclick="toggleSidebar()"><i class="fa-solid fa-bars"></i></button>
            <h1>Mark Attendance</h1>
        </div>
        <a href="index.php" class="btn btn-outline-dark rounded-pill px-3"><i class="fa-solid fa-arrow-left me-1"></i> Back to List</a>
    </div>

    <?php if (!empty($errors)): ?>
        <div class="alert alert-danger">
            <ul class="mb-0"><?php foreach ($errors as $err) echo "<li>" . htmlspecialchars($err) . "</li>"; ?></ul>
        </div>
    <?php endif; ?>

    <?php if (count($enrollments) === 0): ?>
        <div class="alert alert-warning">You need at least one active enrollment before marking attendance. <a href="../enrollments/create.php">Create Enrollment</a></div>
    <?php endif; ?>

    <div class="page-form-card">
        <form method="POST">
            <div class="row g-3">
                <div class="col-12">
                    <label class="form-label">Student &amp; Course (Enrollment)</label>
                    <select name="enrollment_id" class="form-select form-control-custom" required>
                        <option value="">-- Select Enrollment --</option>
                        <?php foreach ($enrollments as $en): ?>
                            <option value="<?php echo $en['id']; ?>" <?php echo ($formData['enrollment_id'] == $en['id']) ? 'selected' : ''; ?>>
                                <?php echo htmlspecialchars($en['student_name'] . ' (' . $en['student_code'] . ') - ' . $en['course_name'] . ' [' . $en['semester'] . ']'); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Date</label>
                    <input type="date" name="attendance_date" class="form-control form-control-custom" value="<?php echo htmlspecialchars($formData['attendance_date']); ?>" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Status</label>
                    <select name="status" class="form-select form-control-custom">
                        <?php foreach (['Present','Absent','Late','Excused'] as $st): ?>
                            <option value="<?php echo $st; ?>" <?php echo $formData['status']===$st?'selected':''; ?>><?php echo $st; ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-12">
                    <label class="form-label">Remarks (optional)</label>
                    <textarea name="remarks" class="form-control form-control-custom" rows="2"><?php echo htmlspecialchars($formData['remarks']); ?></textarea>
                </div>
            </div>

            <div class="mt-4 d-flex gap-2">
                <button type="submit" class="btn btn-amber px-4"><i class="fa-solid fa-floppy-disk me-1"></i> Save Attendance</button>
                <a href="index.php" class="btn btn-outline-secondary px-4">Cancel</a>
            </div>
        </form>
    </div>
</div>

<?php include '../includes/footer.php'; ?>
