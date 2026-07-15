<?php
$BASE_URL = '../';
require_once '../includes/auth_check.php';
require_once '../config/database.php';

$pdo = getDBConnection();
$errors = [];

$id = (int)($_GET['id'] ?? 0);
$stmt = $pdo->prepare("SELECT * FROM courses WHERE id = :id");
$stmt->execute(['id' => $id]);
$course = $stmt->fetch();

if (!$course) {
    $_SESSION['success_msg'] = "Course not found.";
    header("Location: index.php");
    exit;
}

$formData = $course;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    foreach (['course_code','course_name','credit_hours','instructor','description','status'] as $key) {
        $formData[$key] = trim($_POST[$key] ?? '');
    }

    if ($formData['course_code'] === '') $errors[] = "Course code is required.";
    if ($formData['course_name'] === '') $errors[] = "Course name is required.";
    if ($formData['credit_hours'] === '' || !ctype_digit((string)$formData['credit_hours'])) $errors[] = "A valid number of credit hours is required.";

    if (empty($errors)) {
        try {
            $stmt = $pdo->prepare("UPDATE courses SET course_code=:course_code, course_name=:course_name, credit_hours=:credit_hours,
                instructor=:instructor, description=:description, status=:status WHERE id=:id");
            $stmt->execute([
                'course_code' => $formData['course_code'], 'course_name' => $formData['course_name'],
                'credit_hours' => $formData['credit_hours'], 'instructor' => $formData['instructor'],
                'description' => $formData['description'], 'status' => $formData['status'], 'id' => $id
            ]);
            $_SESSION['success_msg'] = "Course updated successfully!";
            header("Location: index.php");
            exit;
        } catch (PDOException $e) {
            if ($e->getCode() == 23000) {
                $errors[] = "A course with this code already exists.";
            } else {
                $errors[] = "Database error: " . $e->getMessage();
            }
        }
    }
}

$pageTitle = 'Edit Course';
$activePage = 'courses';
include '../includes/header.php';
include '../includes/sidebar.php';
?>

<div class="main-content">
    <div class="topbar">
        <div class="d-flex align-items-center gap-3">
            <button class="sidebar-toggle-btn" onclick="toggleSidebar()"><i class="fa-solid fa-bars"></i></button>
            <h1>Edit Course</h1>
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
                <div class="col-md-6">
                    <label class="form-label">Course Code</label>
                    <input type="text" name="course_code" class="form-control form-control-custom" value="<?php echo htmlspecialchars($formData['course_code']); ?>" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Course Name</label>
                    <input type="text" name="course_name" class="form-control form-control-custom" value="<?php echo htmlspecialchars($formData['course_name']); ?>" required>
                </div>
                <div class="col-md-4">
                    <label class="form-label">Credit Hours</label>
                    <input type="number" min="1" name="credit_hours" class="form-control form-control-custom" value="<?php echo htmlspecialchars($formData['credit_hours']); ?>" required>
                </div>
                <div class="col-md-4">
                    <label class="form-label">Instructor</label>
                    <input type="text" name="instructor" class="form-control form-control-custom" value="<?php echo htmlspecialchars($formData['instructor']); ?>">
                </div>
                <div class="col-md-4">
                    <label class="form-label">Status</label>
                    <select name="status" class="form-select form-control-custom">
                        <option value="Active" <?php echo $formData['status']==='Active'?'selected':''; ?>>Active</option>
                        <option value="Inactive" <?php echo $formData['status']==='Inactive'?'selected':''; ?>>Inactive</option>
                    </select>
                </div>
                <div class="col-12">
                    <label class="form-label">Description (optional)</label>
                    <textarea name="description" class="form-control form-control-custom" rows="2"><?php echo htmlspecialchars($formData['description']); ?></textarea>
                </div>
            </div>

            <div class="mt-4 d-flex gap-2">
                <button type="submit" class="btn btn-amber px-4"><i class="fa-solid fa-floppy-disk me-1"></i> Update Course</button>
                <a href="index.php" class="btn btn-outline-secondary px-4">Cancel</a>
            </div>
        </form>
    </div>
</div>

<?php include '../includes/footer.php'; ?>
