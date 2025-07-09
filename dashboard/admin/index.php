<?php
require_once __DIR__ . '/../../includes/config.php';
require_once __DIR__ . '/../../includes/helpers.php';
require_once __DIR__ . '/../../includes/auth.php';

require_admin(); // Protect this page - only admins allowed

$page_title = "Admin Dashboard";
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($page_title); ?> - CourseReg</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="<?php echo SITE_URL; ?>/assets/css/style.css">
    <!-- Add admin specific styles if needed -->
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
        <div class="container">
            <a class="navbar-brand" href="<?php echo SITE_URL; ?>/dashboard/admin/index.php">Admin Panel</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#adminNavbar" aria-controls="adminNavbar" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="adminNavbar">
                <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                    <li class="nav-item">
                        <a class="nav-link active" href="<?php echo SITE_URL; ?>/dashboard/admin/index.php">Dashboard</a>
                    </li>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" id="studentsDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                            Students
                        </a>
                        <ul class="dropdown-menu" aria-labelledby="studentsDropdown">
                            <li><a class="dropdown-item" href="<?php echo SITE_URL; ?>/dashboard/admin/students/list.php">View Students</a></li>
                            <li><a class="dropdown-item" href="<?php echo SITE_URL; ?>/dashboard/admin/students/add.php">Add Student</a></li>
                        </ul>
                    </li>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" id="coursesDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                            Courses
                        </a>
                        <ul class="dropdown-menu" aria-labelledby="coursesDropdown">
                            <li><a class="dropdown-item" href="<?php echo SITE_URL; ?>/dashboard/admin/courses/list.php">Manage Courses</a></li>
                            <li><a class="dropdown-item" href="<?php echo SITE_URL; ?>/dashboard/admin/courses/add.php">Add New Course</a></li>
                            <li><hr class="dropdown-divider"></li>
                            <li><a class="dropdown-item" href="<?php echo SITE_URL; ?>/dashboard/admin/sessions/schedule.php">Schedule Sessions</a></li>
                             <li><a class="dropdown-item" href="<?php echo SITE_URL; ?>/dashboard/admin/sessions/conflicts.php">Scheduling Conflicts</a></li>
                        </ul>
                    </li>
                     <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" id="rulesDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                            Rules
                        </a>
                        <ul class="dropdown-menu" aria-labelledby="rulesDropdown">
                            <li><a class="dropdown-item" href="<?php echo SITE_URL; ?>/dashboard/admin/rules/prerequisites.php">Prerequisites</a></li>
                            <li><a class="dropdown-item" href="<?php echo SITE_URL; ?>/dashboard/admin/rules/restrictions.php">Course Restrictions</a></li>
                        </ul>
                    </li>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" id="registrationDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                            Registrations
                        </a>
                        <ul class="dropdown-menu" aria-labelledby="registrationDropdown">
                            <li><a class="dropdown-item" href="<?php echo SITE_URL; ?>/dashboard/admin/registration/overview.php">Overview</a></li>
                            <li><a class="dropdown-item" href="<?php echo SITE_URL; ?>/dashboard/admin/registration/approve.php">Approve Pending</a></li>
                        </ul>
                    </li>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" id="attendanceDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                            Attendance
                        </a>
                        <ul class="dropdown-menu" aria-labelledby="attendanceDropdown">
                            <li><a class="dropdown-item" href="<?php echo SITE_URL; ?>/dashboard/admin/attendance/mark.php">Mark Attendance</a></li>
                            <li><a class="dropdown-item" href="<?php echo SITE_URL; ?>/dashboard/admin/attendance/view.php">View Records</a></li>
                            <li><a class="dropdown-item" href="<?php echo SITE_URL; ?>/dashboard/admin/attendance/reports.php">Attendance Reports</a></li>
                        </ul>
                    </li>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" id="reportsDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                            Reports
                        </a>
                        <ul class="dropdown-menu" aria-labelledby="reportsDropdown">
                            <li><a class="dropdown-item" href="<?php echo SITE_URL; ?>/dashboard/admin/reports/enrollment.php">Enrollment Stats</a></li>
                            <li><a class="dropdown-item" href="<?php echo SITE_URL; ?>/dashboard/admin/reports/timetable.php">Master Timetable</a></li>
                            <li><a class="dropdown-item" href="<?php echo SITE_URL; ?>/dashboard/admin/reports/export.php">Export Data</a></li>
                        </ul>
                    </li>
                </ul>
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" id="adminProfileDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                            <?php echo htmlspecialchars($_SESSION['user_email'] ?? 'Admin'); ?>
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="adminProfileDropdown">
                            <li><a class="dropdown-item" href="<?php echo SITE_URL; ?>/dashboard/admin/settings/profile.php">Profile</a></li>
                            <li><a class="dropdown-item" href="<?php echo SITE_URL; ?>/dashboard/admin/settings/system.php">System Settings</a></li>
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
        <h1><?php echo htmlspecialchars($page_title); ?></h1>
        <p>Welcome, <?php echo htmlspecialchars($_SESSION['user_email'] ?? 'Admin User'); ?>!</p>
        <hr>

        <div class="row">
            <div class="col-md-4">
                <div class="card text-white bg-primary mb-3">
                    <div class="card-header">Students</div>
                    <div class="card-body">
                        <h5 class="card-title">Manage Students</h5>
                        <p class="card-text">View, add, edit, and remove student records.</p>
                        <a href="<?php echo SITE_URL; ?>/dashboard/admin/students/list.php" class="btn btn-light">Go to Students</a>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card text-white bg-success mb-3">
                    <div class="card-header">Courses</div>
                    <div class="card-body">
                        <h5 class="card-title">Manage Courses</h5>
                        <p class="card-text">Define courses, set prerequisites, and schedule sessions.</p>
                        <a href="<?php echo SITE_URL; ?>/dashboard/admin/courses/list.php" class="btn btn-light">Go to Courses</a>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card text-white bg-info mb-3">
                    <div class="card-header">Registrations</div>
                    <div class="card-body">
                        <h5 class="card-title">Approve Registrations</h5>
                        <p class="card-text">Review and approve pending course registrations.</p>
                        <a href="<?php echo SITE_URL; ?>/dashboard/admin/registration/overview.php" class="btn btn-light">Go to Registrations</a>
                    </div>
                </div>
            </div>
        </div>

        <div class="mt-4 p-5 bg-light rounded">
            <h2>System Overview (Placeholder)</h2>
            <p>This area will display key statistics and alerts.</p>
            <ul>
                <li>Total Students: [Count]</li>
                <li>Total Courses: [Count]</li>
                <li>Pending Registrations: [Count]</li>
                <li>Upcoming Sessions Today: [Count]</li>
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
