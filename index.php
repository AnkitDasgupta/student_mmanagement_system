<?php
session_start();
if (isset($_SESSION['admin_id'])) {
    header("Location: dashboard.php");
    exit;
}
$error = $_SESSION['login_error'] ?? '';
unset($_SESSION['login_error']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Admin Login | Student Management System</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" rel="stylesheet">
<link href="assets/css/style.css" rel="stylesheet">
</head>
<body>

<div class="login-wrapper">
    <div class="login-card">
        <div class="row g-0">
            <div class="col-md-5 d-none d-md-block">
                <div class="login-brand-side">
                    <div class="icon-circle"><i class="fa-solid fa-graduation-cap"></i></div>
                    <div class="eyebrow">Administration Portal</div>
                    <h2>Student Management<br>System</h2>
                    <p class="mt-3" style="opacity:0.8; font-size:14.5px;">
                        Manage students, courses, enrollments, and attendance — all from one organized dashboard.
                    </p>
                </div>
            </div>
            <div class="col-md-7">
                <div class="login-form-side">
                    <h3>Welcome Back</h3>
                    <p class="subtitle">Sign in to the admin panel to continue</p>

                    <?php if (!empty($error)): ?>
                        <div class="alert alert-danger d-flex align-items-center gap-2" role="alert">
                            <i class="fa-solid fa-circle-exclamation"></i>
                            <div><?php echo htmlspecialchars($error); ?></div>
                        </div>
                    <?php endif; ?>

                    <form action="login_process.php" method="POST">
                        <div class="mb-3">
                            <label class="form-label">Username</label>
                            <input type="text" name="username" class="form-control form-control-custom" placeholder="Enter your username" required autofocus>
                        </div>
                        <div class="mb-4">
                            <label class="form-label">Password</label>
                            <input type="password" name="password" class="form-control form-control-custom" placeholder="Enter your password" required>
                        </div>
                        <button type="submit" class="btn btn-amber w-100">
                            <i class="fa-solid fa-right-to-bracket me-1"></i> Login to Dashboard
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

</body>
</html>
