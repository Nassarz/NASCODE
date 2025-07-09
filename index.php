<?php
require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/helpers.php';
require_once __DIR__ . '/includes/auth.php';

// If user is already logged in, redirect them to their respective dashboard
if (is_logged_in()) {
    if (is_admin()) {
        redirect(SITE_URL . '/dashboard/admin/index.php');
    } else {
        redirect(SITE_URL . '/dashboard/student/index.php');
    }
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Welcome - Short Courses Registration</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="<?php echo SITE_URL; ?>/assets/css/style.css">
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-light bg-light">
        <div class="container">
            <a class="navbar-brand" href="<?php echo SITE_URL; ?>/index.php">CourseReg</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link active" aria-current="page" href="<?php echo SITE_URL; ?>/index.php">Home</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="<?php echo SITE_URL; ?>/login.php">Login</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="<?php echo SITE_URL; ?>/register.php">Register</a>
                    </li>
                    <!-- Future: Link to browse courses if public browsing is allowed -->
                </ul>
            </div>
        </div>
    </nav>

    <div class="container mt-5">
        <div class="px-4 py-5 my-5 text-center">
            <img class="d-block mx-auto mb-4" src="<?php echo SITE_URL; ?>/assets/images/logo.png" alt="System Logo" width="72" height="auto"> <!-- Assuming logo.png will be added -->
            <h1 class="display-5 fw-bold">Short Courses Registration System</h1>
            <div class="col-lg-6 mx-auto">
                <p class="lead mb-4">Welcome! Register for new short courses, manage your schedule, and enhance your skills. Log in or create an account to get started.</p>
                <div class="d-grid gap-2 d-sm-flex justify-content-sm-center">
                    <a href="<?php echo SITE_URL; ?>/login.php" class="btn btn-primary btn-lg px-4 gap-3">Login</a>
                    <a href="<?php echo SITE_URL; ?>/register.php" class="btn btn-outline-secondary btn-lg px-4">Register</a>
                </div>
            </div>
        </div>

        <hr>

        <div class="row mt-5">
            <div class="col-md-4">
                <h4>Flexible Learning</h4>
                <p>Choose from a wide variety of short courses tailored to meet industry demands and personal development goals.</p>
            </div>
            <div class="col-md-4">
                <h4>Expert Instructors</h4>
                <p>Learn from experienced professionals and academics passionate about teaching.</p>
            </div>
            <div class="col-md-4">
                <h4>Track Your Progress</h4>
                <p>Manage your enrollments, view timetables, and track your attendance all in one place.</p>
            </div>
        </div>
    </div>

    <footer class="text-center mt-5 mb-3">
        <p>&copy; <?php echo date('Y'); ?> Short Courses Registration System. All rights reserved.</p>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="<?php echo SITE_URL; ?>/assets/js/main.js"></script> <!-- Assuming you'll have a main.js -->
</body>
</html>
