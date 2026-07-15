<?php
$BASE_URL = '../';
require_once '../includes/auth_check.php';
require_once '../config/database.php';

$pdo = getDBConnection();
$errors = [];

$id = (int)($_GET['id'] ?? 0);
$stmt = $pdo->prepare("SELECT * FROM students WHERE id = :id");
$stmt->execute(['id' => $id]);
$student = $stmt->fetch();

if (!$student) {
    $_SESSION['success_msg'] = "Student not found.";
    header("Location: index.php");
    exit;
}

$formData = $student;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    foreach (['student_code','full_name','email','phone','dob','gender','address','enrollment_date','status'] as $key) {
        $formData[$key] = trim($_POST[$key] ?? '');
    }

    if ($formData['student_code'] === '') $errors[] = "Student code is required.";
    if ($formData['full_name'] === '') $errors[] = "Full name is required.";
    if ($formData['email'] === '' || !filter_var($formData['email'], FILTER_VALIDATE_EMAIL)) $errors[] = "A valid email is required.";
    if ($formData['phone'] === '') $errors[] = "Phone number is required.";
    if ($formData['enrollment_date'] === '') $errors[] = "Enrollment date is required.";

    if (empty($errors)) {
        try {
            $stmt = $pdo->prepare("UPDATE students SET student_code=:student_code, full_name=:full_name, email=:email, phone=:phone,
                dob=:dob, gender=:gender, address=:address, enrollment_date=:enrollment_date, status=:status WHERE id=:id");
            $stmt->execute([
                'student_code' => $formData['student_code'], 'full_name' => $formData['full_name'], 'email' => $formData['email'],
                'phone' => $formData['phone'], 'dob' => $formData['dob'] ?: null, 'gender' => $formData['gender'],
                'address' => $formData['address'], 'enrollment_date' => $formData['enrollment_date'],
                'status' => $formData['status'], 'id' => $id
            ]);
            $_SESSION['success_msg'] = "Student updated successfully!";
            header("Location: index.php");
            exit;
        } catch (PDOException $e) {
            if ($e->getCode() == 23000) {
                $errors[] = "A student with this code or email already exists.";
            } else {
                $errors[] = "Database error: " . $e->getMessage();
            }
        }
    }
}

$pageTitle = 'Edit Student';
$activePage = 'students';
include '../includes/header.php';
include '../includes/sidebar.php';
?>

<div class="main-content">
    <div class="topbar">
        <div class="d-flex align-items-center gap-3">
            <button class="sidebar-toggle-btn" onclick="toggleSidebar()"><i class="fa-solid fa-bars"></i></button>
            <h1>Edit Student</h1>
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
                    <label class="form-label">Student Code</label>
                    <input type="text" name="student_code" class="form-control form-control-custom" value="<?php echo htmlspecialchars($formData['student_code']); ?>" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Full Name</label>
                    <input type="text" name="full_name" class="form-control form-control-custom" value="<?php echo htmlspecialchars($formData['full_name']); ?>" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Email</label>
                    <input type="email" name="email" class="form-control form-control-custom" value="<?php echo htmlspecialchars($formData['email']); ?>" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Phone</label>
                    <input type="text" name="phone" class="form-control form-control-custom" value="<?php echo htmlspecialchars($formData['phone']); ?>" required>
                </div>
                <div class="col-md-4">
                    <label class="form-label">Date of Birth</label>
                    <input type="date" name="dob" class="form-control form-control-custom" value="<?php echo htmlspecialchars($formData['dob']); ?>">
                </div>
                <div class="col-md-4">
                    <label class="form-label">Gender</label>
                    <select name="gender" class="form-select form-control-custom">
                        <option value="Male" <?php echo $formData['gender']==='Male'?'selected':''; ?>>Male</option>
                        <option value="Female" <?php echo $formData['gender']==='Female'?'selected':''; ?>>Female</option>
                        <option value="Other" <?php echo $formData['gender']==='Other'?'selected':''; ?>>Other</option>
                    </select>
                </div>
                <div class="col-md-4">
                    <label class="form-label">Status</label>
                    <select name="status" class="form-select form-control-custom">
                        <option value="Active" <?php echo $formData['status']==='Active'?'selected':''; ?>>Active</option>
                        <option value="Inactive" <?php echo $formData['status']==='Inactive'?'selected':''; ?>>Inactive</option>
                        <option value="Graduated" <?php echo $formData['status']==='Graduated'?'selected':''; ?>>Graduated</option>
                    </select>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Enrollment Date</label>
                    <input type="date" name="enrollment_date" class="form-control form-control-custom" value="<?php echo htmlspecialchars($formData['enrollment_date']); ?>" required>
                </div>
                <div class="col-12">
                    <label class="form-label">Address</label>
                    <textarea name="address" class="form-control form-control-custom" rows="2"><?php echo htmlspecialchars($formData['address']); ?></textarea>
                </div>
            </div>

            <div class="mt-4 d-flex gap-2">
                <button type="submit" class="btn btn-amber px-4"><i class="fa-solid fa-floppy-disk me-1"></i> Update Student</button>
                <a href="index.php" class="btn btn-outline-secondary px-4">Cancel</a>
            </div>
        </form>
    </div>
</div>

<?php include '../includes/footer.php'; ?>
