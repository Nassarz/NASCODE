<?php
require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/helpers.php';
require_once __DIR__ . '/includes/auth.php'; // For login_user, is_logged_in, etc.
require_once __DIR__ . '/includes/db_connect.php'; // For eventual database interaction

// If user is already logged in, redirect them to their dashboard
if (is_logged_in()) {
    if (is_admin()) {
        redirect(SITE_URL . '/dashboard/admin/index.php');
    } else {
        redirect(SITE_URL . '/dashboard/student/index.php');
    }
}

$errors = [];
$inputs = [];

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $inputs['email'] = sanitize_input(get_post_var('email'));
    $inputs['password'] = get_post_var('password'); // Password itself is not sanitized before verification
    $inputs['csrf_token'] = get_post_var('csrf_token');

    // Validate CSRF token
    // if (!validate_csrf_token($inputs['csrf_token'])) {
    //    $errors['csrf'] = "Invalid request. Please try again.";
    // }

    // Basic validation
    if (empty($inputs['email'])) {
        $errors['email'] = "Email is required.";
    } elseif (!filter_var($inputs['email'], FILTER_VALIDATE_EMAIL)) {
        $errors['email'] = "Invalid email format.";
    }
    if (empty($inputs['password'])) {
        $errors['password'] = "Password is required.";
    }

    if (empty($errors)) {
        // Database lookup logic (Conceptual for now)
        // $pdo = get_pdo_connection();
        // if ($pdo) {
        //     try {
        //         $stmt = $pdo->prepare("SELECT id, email, password, role FROM users WHERE email = :email");
        //         $stmt->bindParam(':email', $inputs['email']);
        //         $stmt->execute();
        //         $user = $stmt->fetch(PDO::FETCH_ASSOC);
        //
        //         if ($user && password_verify($inputs['password'], $user['password'])) {
        //             // Password is correct, log the user in
        //             login_user($user['id'], $user['email'], $user['role']);
        //
        //             // Redirect to appropriate dashboard
        //             $return_to = $_SESSION['return_to'] ?? null;
        //             unset($_SESSION['return_to']); // Clear it after use
        //
        //             if ($return_to) {
        //                 redirect($return_to);
        //             } elseif ($user['role'] === 'admin') {
        //                 redirect(SITE_URL . '/dashboard/admin/index.php');
        //             } else {
        //                 redirect(SITE_URL . '/dashboard/student/index.php');
        //             }
        //             exit;
        //         } else {
        //             $errors['credentials'] = "Invalid email or password.";
        //         }
        //     } catch (PDOException $e) {
        //         error_log("Login Error: " . $e->getMessage());
        //         $errors['db'] = "Login failed due to a system error. Please try again.";
        //         if (DEBUG_MODE) {
        //             $errors['db_debug'] = $e->getMessage();
        //         }
        //     }
        // } else {
        //     $errors['db'] = "Database connection not available for login.";
        // }

        // --- SIMULATED LOGIN (for sandbox) ---
        // This is a highly insecure way to simulate; NEVER do this in production.
        // For demonstration, we'll check against a dummy admin and student.
        if ($inputs['email'] === 'admin@example.com' && $inputs['password'] === 'password123') {
            login_user(1, 'admin@example.com', 'admin'); // Dummy user ID 1
            flash_message('Successfully logged in as Admin (Simulated).', 'success');
            redirect(SITE_URL . '/dashboard/admin/index.php');
            exit;
        } elseif ($inputs['email'] === 'student@example.com' && $inputs['password'] === 'password123') {
            login_user(2, 'student@example.com', 'student'); // Dummy user ID 2
            flash_message('Successfully logged in as Student (Simulated).', 'success');
            redirect(SITE_URL . '/dashboard/student/index.php');
            exit;
        } else {
            $errors['credentials'] = "Invalid email or password (Simulated check).";
        }
        // --- END SIMULATED LOGIN ---
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Short Courses</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="<?php echo SITE_URL; ?>/assets/css/style.css"> <!-- Assuming you'll have a style.css -->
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
                        <a class="nav-link" href="<?php echo SITE_URL; ?>/index.php">Home</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link active" aria-current="page" href="<?php echo SITE_URL; ?>/login.php">Login</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="<?php echo SITE_URL; ?>/register.php">Register</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <div class="container mt-5">
        <div class="row justify-content-center">
            <div class="col-md-6 col-lg-5">
                <div class="card">
                    <div class="card-header">
                        <h4>Login</h4>
                    </div>
                    <div class="card-body">
                        <?php display_flash_messages(); ?>

                        <?php if (!empty($errors['credentials'])): ?>
                            <div class="alert alert-danger"><?php echo htmlspecialchars($errors['credentials']); ?></div>
                        <?php endif; ?>
                        <?php if (!empty($errors['db'])): ?>
                            <div class="alert alert-danger"><?php echo htmlspecialchars($errors['db']); ?></div>
                        <?php endif; ?>
                        <?php if (DEBUG_MODE && !empty($errors['db_debug'])): ?>
                            <div class="alert alert-warning">Debug: <?php echo htmlspecialchars($errors['db_debug']); ?></div>
                        <?php endif; ?>
                         <?php if (!empty($errors['csrf'])): ?>
                            <div class="alert alert-danger"><?php echo htmlspecialchars($errors['csrf']); ?></div>
                        <?php endif; ?>

                        <form action="login.php" method="POST" novalidate>
                            <?php // csrf_input_field(); ?>
                            <div class="mb-3">
                                <label for="email" class="form-label">Email address</label>
                                <input type="email" class="form-control <?php echo isset($errors['email']) ? 'is-invalid' : ''; ?>" id="email" name="email" value="<?php echo htmlspecialchars($inputs['email'] ?? ''); ?>" required>
                                <?php if (isset($errors['email'])): ?>
                                    <div class="invalid-feedback"><?php echo htmlspecialchars($errors['email']); ?></div>
                                <?php endif; ?>
                            </div>
                            <div class="mb-3">
                                <label for="password" class="form-label">Password</label>
                                <input type="password" class="form-control <?php echo isset($errors['password']) ? 'is-invalid' : ''; ?>" id="password" name="password" required>
                                <?php if (isset($errors['password'])): ?>
                                    <div class="invalid-feedback"><?php echo htmlspecialchars($errors['password']); ?></div>
                                <?php endif; ?>
                            </div>
                            <div class="mb-3 form-check">
                                <!-- <input type="checkbox" class="form-check-input" id="remember_me" name="remember_me"> -->
                                <!-- <label class="form-check-label" for="remember_me">Remember me</label> -->
                                <a href="<?php echo SITE_URL; ?>/forgot_password.php" class="float-end">Forgot Password?</a>
                            </div>
                            <button type="submit" class="btn btn-primary w-100">Login</button>
                        </form>
                        <p class="mt-3 text-center">
                            Don't have an account? <a href="register.php">Register here</a>.
                        </p>
                    </div>
                </div>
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
