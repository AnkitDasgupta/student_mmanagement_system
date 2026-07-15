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
    ORDER BY s.full_name
")->fetchAll();

$id = (int)($_GET['id'] ?? 0);
$stmt = $pdo->prepare("SELECT * FROM attendance WHERE id = :id");
$stmt->execute(['id' => $id]);
$record = $stmt->fetch();

if (!$record) {
    $_SESSION['success_msg'] = "Attendance record not found.";
    header("Location: index.php");
    exit;
}

$errors = [];
$formData = $record;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    foreach (['enrollment_id','attendance_date','status','remarks'] as $key) {
        $formData[$key] = trim($_POST[$key] ?? '');
    }

    if ($formData['enrollment_id'] === '') $errors[] = "Please select a student enrollment.";
    if ($formData['attendance_date'] === '') $errors[] = "Date is required.";

    if (empty($errors)) {
        try {
            $stmt = $pdo->prepare("UPDATE attendance SET enrollment_id=:enrollment_id, attendance_date=:attendance_date,
                status=:status, remarks=:remarks WHERE id=:id");
            $stmt->execute([
                'enrollment_id' => $formData['enrollment_id'], 'attendance_date' => $formData['attendance_date'],
                'status' => $formData['status'], 'remarks' => $formData['remarks'], 'id' => $id
            ]);
            $_SESSION['success_msg'] = "Attendance record updated successfully!";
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

$pageTitle = 'Edit Attendance';
$activePage = 'attendance';
include '../includes/header.php';
include '../includes/sidebar.php';
?>

<div class="main-content">
    <div class="topbar">
        <div class="d-flex align-items-center gap-3">
            <button class="sidebar-toggle-btn" onclick="toggleSidebar()"><i class="fa-solid fa-bars"></i></button>
            <h1>Edit Attendance</h1>
        </div>
        <a href="index.php" class="btn btn-outline-dark rounded-pill px-3"><i class="fa-solid fa-arrow-left me-1"></i> Back to List</a>
    </div>

    <?php if (!empty($errors)): ?>
        <div class="alert alert-danger">
            <ul class="mb-0"><?php foreach ($errors as $err) echo "<li>" . htmlspecialchars($err) . "</li>"; ?></ul>
        </div>
    <?php endif; ?>

    <div class="page-form-card">
        <form method="POST">
            <div class="row g-3">
                <div class="col-12">
                    <label class="form-label">Student &amp; Course (Enrollment)</label>
                    <select name="enrollment_id" class="form-select form-control-custom" required>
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
                <button type="submit" class="btn btn-amber px-4"><i class="fa-solid fa-floppy-disk me-1"></i> Update Attendance</button>
                <a href="index.php" class="btn btn-outline-secondary px-4">Cancel</a>
            </div>
        </form>
    </div>
</div>

<?php include '../includes/footer.php'; ?>
