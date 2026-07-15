<?php
$BASE_URL = '';
require_once 'includes/auth_check.php';
require_once 'config/database.php';

$pdo = getDBConnection();
$errors = [];
$success = '';

$stmt = $pdo->prepare("SELECT * FROM admin_users WHERE id = :id");
$stmt->execute(['id' => $_SESSION['admin_id']]);
$admin = $stmt->fetch();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $full_name        = trim($_POST['full_name'] ?? '');
    $new_username      = trim($_POST['username'] ?? '');
    $current_password = trim($_POST['current_password'] ?? '');
    $new_password      = trim($_POST['new_password'] ?? '');
    $confirm_password  = trim($_POST['confirm_password'] ?? '');

    if ($full_name === '') $errors[] = "Full name is required.";
    if ($new_username === '') $errors[] = "Username is required.";
    if ($current_password === '') $errors[] = "You must enter your current password to make changes.";

    if (empty($errors) && !password_verify($current_password, $admin['password'])) {
        $errors[] = "Current password is incorrect.";
    }

    $updatingPassword = false;
    if (empty($errors) && $new_password !== '') {
        if (strlen($new_password) < 6) {
            $errors[] = "New password must be at least 6 characters long.";
        } elseif ($new_password !== $confirm_password) {
            $errors[] = "New password and confirm password do not match.";
        } else {
            $updatingPassword = true;
        }
    }

    if (empty($errors)) {
        try {
            if ($updatingPassword) {
                $hashed = password_hash($new_password, PASSWORD_BCRYPT);
                $stmt = $pdo->prepare("UPDATE admin_users SET full_name = :full_name, username = :username, password = :password WHERE id = :id");
                $stmt->execute([
                    'full_name' => $full_name, 'username' => $new_username,
                    'password' => $hashed, 'id' => $_SESSION['admin_id']
                ]);
            } else {
                $stmt = $pdo->prepare("UPDATE admin_users SET full_name = :full_name, username = :username WHERE id = :id");
                $stmt->execute(['full_name' => $full_name, 'username' => $new_username, 'id' => $_SESSION['admin_id']]);
            }

            $_SESSION['admin_name'] = $full_name;
            $_SESSION['username'] = $new_username;
            $success = "Your credentials have been updated successfully!";

            $stmt = $pdo->prepare("SELECT * FROM admin_users WHERE id = :id");
            $stmt->execute(['id' => $_SESSION['admin_id']]);
            $admin = $stmt->fetch();
        } catch (PDOException $e) {
            if ($e->getCode() == 23000) {
                $errors[] = "That username is already taken.";
            } else {
                $errors[] = "Database error: " . $e->getMessage();
            }
        }
    }
}

$pageTitle = 'Account Settings';
$activePage = '';
include 'includes/header.php';
include 'includes/sidebar.php';
?>

<div class="main-content">
    <div class="topbar">
        <div class="d-flex align-items-center gap-3">
            <button class="sidebar-toggle-btn" onclick="toggleSidebar()"><i class="fa-solid fa-bars"></i></button>
            <h1>Account Settings</h1>
        </div>
        <a href="dashboard.php" class="btn btn-outline-dark rounded-pill px-3"><i class="fa-solid fa-arrow-left me-1"></i> Back to Dashboard</a>
    </div>

    <?php if ($success): ?>
        <div class="alert alert-success"><i class="fa-solid fa-circle-check me-1"></i> <?php echo htmlspecialchars($success); ?></div>
    <?php endif; ?>

    <?php if (!empty($errors)): ?>
        <div class="alert alert-danger">
            <ul class="mb-0"><?php foreach ($errors as $err) echo "<li>" . htmlspecialchars($err) . "</li>"; ?></ul>
        </div>
    <?php endif; ?>

    <div class="page-form-card">
        <form method="POST">
            <div class="row g-3">
                <div class="col-md-6">
                    <label class="form-label">Full Name</label>
                    <input type="text" name="full_name" class="form-control form-control-custom" value="<?php echo htmlspecialchars($admin['full_name']); ?>" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Username</label>
                    <input type="text" name="username" class="form-control form-control-custom" value="<?php echo htmlspecialchars($admin['username']); ?>" required>
                </div>
                <div class="col-12"><hr></div>
                <div class="col-12">
                    <label class="form-label">Current Password <span class="text-danger">*</span></label>
                    <input type="password" name="current_password" class="form-control form-control-custom" placeholder="Required to save any change" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label">New Password (leave blank to keep current)</label>
                    <input type="password" name="new_password" class="form-control form-control-custom" placeholder="Min. 6 characters">
                </div>
                <div class="col-md-6">
                    <label class="form-label">Confirm New Password</label>
                    <input type="password" name="confirm_password" class="form-control form-control-custom" placeholder="Re-enter new password">
                </div>
            </div>

            <div class="mt-4 d-flex gap-2">
                <button type="submit" class="btn btn-amber px-4"><i class="fa-solid fa-floppy-disk me-1"></i> Save Changes</button>
                <a href="dashboard.php" class="btn btn-outline-secondary px-4">Cancel</a>
            </div>
        </form>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
