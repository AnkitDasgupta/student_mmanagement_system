<?php
$BASE_URL = '../';
require_once '../includes/auth_check.php';
require_once '../config/database.php';

$pdo = getDBConnection();
$students = $pdo->query("SELECT id, full_name, student_code FROM students ORDER BY full_name")->fetchAll();
$courses = $pdo->query("SELECT id, course_name, course_code FROM courses WHERE status = 'Active' ORDER BY course_name")->fetchAll();

$errors = [];
$formData = ['student_id' => '', 'course_id' => '', 'enrollment_date' => date('Y-m-d'), 'semester' => '', 'status' => 'Enrolled', 'grade' => ''];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    foreach ($formData as $key => $val) {
        $formData[$key] = trim($_POST[$key] ?? '');
    }

    if ($formData['student_id'] === '') $errors[] = "Please select a student.";
    if ($formData['course_id'] === '') $errors[] = "Please select a course.";
    if ($formData['enrollment_date'] === '') $errors[] = "Enrollment date is required.";
    if ($formData['semester'] === '') $errors[] = "Semester is required.";

    if (empty($errors)) {
        try {
            $stmt = $pdo->prepare("INSERT INTO enrollments (student_id, course_id, enrollment_date, semester, status, grade)
                VALUES (:student_id, :course_id, :enrollment_date, :semester, :status, :grade)");
            $stmt->execute([
                'student_id' => $formData['student_id'], 'course_id' => $formData['course_id'],
                'enrollment_date' => $formData['enrollment_date'], 'semester' => $formData['semester'],
                'status' => $formData['status'], 'grade' => $formData['grade'] ?: null
            ]);
            $_SESSION['success_msg'] = "Enrollment created successfully!";
            header("Location: index.php");
            exit;
        } catch (PDOException $e) {
            if ($e->getCode() == 23000) {
                $errors[] = "This student is already enrolled in this course for this semester.";
            } else {
                $errors[] = "Database error: " . $e->getMessage();
            }
        }
    }
}

$pageTitle = 'New Enrollment';
$activePage = 'enrollments';
include '../includes/header.php';
include '../includes/sidebar.php';
?>

<div class="main-content">
    <div class="topbar">
        <div class="d-flex align-items-center gap-3">
            <button class="sidebar-toggle-btn" onclick="toggleSidebar()"><i class="fa-solid fa-bars"></i></button>
            <h1>New Enrollment</h1>
        </div>
        <a href="index.php" class="btn btn-outline-dark rounded-pill px-3"><i class="fa-solid fa-arrow-left me-1"></i> Back to List</a>
    </div>

    <?php if (!empty($errors)): ?>
        <div class="alert alert-danger">
            <ul class="mb-0"><?php foreach ($errors as $err) echo "<li>" . htmlspecialchars($err) . "</li>"; ?></ul>
        </div>
    <?php endif; ?>

    <?php if (count($students) === 0 || count($courses) === 0): ?>
        <div class="alert alert-warning">
            You need at least one student and one active course before creating an enrollment.
            <a href="../students/create.php">Add Student</a> &nbsp;|&nbsp; <a href="../courses/create.php">Add Course</a>
        </div>
    <?php endif; ?>

    <div class="page-form-card">
        <form method="POST">
            <div class="row g-3">
                <div class="col-md-6">
                    <label class="form-label">Student</label>
                    <select name="student_id" class="form-select form-control-custom" required>
                        <option value="">-- Select Student --</option>
                        <?php foreach ($students as $s): ?>
                            <option value="<?php echo $s['id']; ?>" <?php echo ($formData['student_id'] == $s['id']) ? 'selected' : ''; ?>>
                                <?php echo htmlspecialchars($s['full_name'] . ' (' . $s['student_code'] . ')'); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Course</label>
                    <select name="course_id" class="form-select form-control-custom" required>
                        <option value="">-- Select Course --</option>
                        <?php foreach ($courses as $c): ?>
                            <option value="<?php echo $c['id']; ?>" <?php echo ($formData['course_id'] == $c['id']) ? 'selected' : ''; ?>>
                                <?php echo htmlspecialchars($c['course_name'] . ' (' . $c['course_code'] . ')'); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-4">
                    <label class="form-label">Semester</label>
                    <input type="text" name="semester" class="form-control form-control-custom" value="<?php echo htmlspecialchars($formData['semester']); ?>" placeholder="e.g. Fall 2026" required>
                </div>
                <div class="col-md-4">
                    <label class="form-label">Enrollment Date</label>
                    <input type="date" name="enrollment_date" class="form-control form-control-custom" value="<?php echo htmlspecialchars($formData['enrollment_date']); ?>" required>
                </div>
                <div class="col-md-4">
                    <label class="form-label">Status</label>
                    <select name="status" class="form-select form-control-custom">
                        <?php foreach (['Enrolled','Completed','Dropped'] as $st): ?>
                            <option value="<?php echo $st; ?>" <?php echo $formData['status']===$st?'selected':''; ?>><?php echo $st; ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-4">
                    <label class="form-label">Grade (optional)</label>
                    <input type="text" name="grade" class="form-control form-control-custom" value="<?php echo htmlspecialchars($formData['grade']); ?>" placeholder="e.g. A, B+, Pending">
                </div>
            </div>

            <div class="mt-4 d-flex gap-2">
                <button type="submit" class="btn btn-amber px-4"><i class="fa-solid fa-floppy-disk me-1"></i> Save Enrollment</button>
                <a href="index.php" class="btn btn-outline-secondary px-4">Cancel</a>
            </div>
        </form>
    </div>
</div>

<?php include '../includes/footer.php'; ?>
