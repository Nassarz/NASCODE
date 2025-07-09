<?php
require_once __DIR__ . '/../../includes/config.php';
require_once __DIR__ . '/../../includes/helpers.php';
require_once __DIR__ . '/../../includes/auth.php';

redirect_if_not_logged_in(SITE_URL . '/dashboard/student/index.php'); // Ensure user is logged in
// require_student(); // If you want to be very strict that only students can see this.
                     // Admins usually can impersonate or view student dashboards.
                     // For now, redirect_if_not_logged_in is sufficient, role check is implicit.

$page_title = "Student Dashboard";
$user_email = $_SESSION['user_email'] ?? 'Student';

// Conceptual data fetching (replace with actual DB queries later)
$registered_courses_count = 0; // Example: query registrations table
$upcoming_sessions_count = 0; // Example: query sessions for this student

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($page_title); ?> - CourseReg</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="<?php echo SITE_URL; ?>/assets/css/style.css">
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-light bg-white shadow-sm">
        <div class="container">
            <a class="navbar-brand" href="<?php echo SITE_URL; ?>/dashboard/student/index.php">Student Portal</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#studentNavbar" aria-controls="studentNavbar" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="studentNavbar">
                <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                    <li class="nav-item">
                        <a class="nav-link active" href="<?php echo SITE_URL; ?>/dashboard/student/index.php">Dashboard</a>
                    </li>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" id="coursesDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                            Courses
                        </a>
                        <ul class="dropdown-menu" aria-labelledby="coursesDropdown">
                            <li><a class="dropdown-item" href="<?php echo SITE_URL; ?>/dashboard/student/courses/browse.php">Browse Courses</a></li>
                            <li><a class="dropdown-item" href="<?php echo SITE_URL; ?>/dashboard/student/courses/register.php">Register for Courses</a></li>
                            <li><a class="dropdown-item" href="<?php echo SITE_URL; ?>/dashboard/student/courses/my_courses.php">My Courses</a></li>
                        </ul>
                    </li>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" id="timetableDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                            Timetable
                        </a>
                        <ul class="dropdown-menu" aria-labelledby="timetableDropdown">
                            <li><a class="dropdown-item" href="<?php echo SITE_URL; ?>/dashboard/student/timetable/view.php">View Timetable</a></li>
                            <li><a class="dropdown-item" href="<?php echo SITE_URL; ?>/dashboard/student/timetable/download.php">Download PDF</a></li>
                        </ul>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="<?php echo SITE_URL; ?>/dashboard/student/attendance/view.php">My Attendance</a>
                    </li>
                </ul>
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" id="studentProfileDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                            <?php echo htmlspecialchars($user_email); ?>
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="studentProfileDropdown">
                            <li><a class="dropdown-item" href="<?php echo SITE_URL; ?>/dashboard/student/profile/view.php">View Profile</a></li>
                            <li><a class="dropdown-item" href="<?php echo SITE_URL; ?>/dashboard/student/profile/edit.php">Edit Profile</a></li>
                            <li><hr class="dropdown-divider"></li>
                            <li><a class="dropdown-item" href="<?php echo SITE_URL; ?>/logout.php">Logout</a></li>
                        </ul>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <div class="container mt-4">
        <?php display_flash_messages(); ?>
        <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
            <h1 class="h2"><?php echo htmlspecialchars($page_title); ?></h1>
        </div>

        <p>Welcome back, <?php echo htmlspecialchars($user_email); ?>!</p>

        <div class="row">
            <div class="col-md-4">
                <div class="card text-dark bg-light mb-3">
                    <div class="card-header">My Courses</div>
                    <div class="card-body">
                        <h5 class="card-title"><?php echo $registered_courses_count; ?> Registered</h5>
                        <p class="card-text">View your enrolled courses and their details.</p>
                        <a href="<?php echo SITE_URL; ?>/dashboard/student/courses/my_courses.php" class="btn btn-primary">View My Courses</a>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card text-dark bg-light mb-3">
                    <div class="card-header">My Timetable</div>
                    <div class="card-body">
                        <h5 class="card-title">Upcoming Sessions</h5>
                        <p class="card-text">Check your schedule for upcoming classes and labs.</p>
                        <a href="<?php echo SITE_URL; ?>/dashboard/student/timetable/view.php" class="btn btn-success">View Timetable</a>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card text-dark bg-light mb-3">
                    <div class="card-header">Browse New Courses</div>
                    <div class="card-body">
                        <h5 class="card-title">Explore & Enroll</h5>
                        <p class="card-text">Discover new courses and expand your skillset.</p>
                        <a href="<?php echo SITE_URL; ?>/dashboard/student/courses/browse.php" class="btn btn-info">Browse Courses</a>
                    </div>
                </div>
            </div>
        </div>

        <div class="mt-4 p-4 bg-white rounded shadow-sm">
            <h2>Quick Links (Placeholder)</h2>
            <ul>
                <li><a href="<?php echo SITE_URL; ?>/dashboard/student/courses/register.php">Register for a New Course</a></li>
                <li><a href="<?php echo SITE_URL; ?>/dashboard/student/attendance/view.php">Check My Attendance Record</a></li>
                <li><a href="<?php echo SITE_URL; ?>/dashboard/student/profile/edit.php">Update My Profile</a></li>
            </ul>
        </div>

    </div>

    <footer class="text-center mt-5 mb-3">
        <p>&copy; <?php echo date('Y'); ?> Short Courses Registration System. All rights reserved.</p>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="<?php echo SITE_URL; ?>/assets/js/main.js"></script>
</body>
</html>
