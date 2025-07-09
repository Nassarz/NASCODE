<?php
require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/helpers.php';
require_once __DIR__ . '/includes/db_connect.php'; // For eventual database interaction
require_once __DIR__ . '/includes/validator.php'; // Will be created later

// If user is already logged in, redirect them to their dashboard
require_once __DIR__ . '/includes/auth.php';
if (is_logged_in()) {
    if (is_admin()) {
        redirect(SITE_URL . '/dashboard/admin/index.php');
    } else {
        redirect(SITE_URL . '/dashboard/student/index.php');
    }
}


$errors = [];
$inputs = []; // To repopulate form

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // 1. Sanitize inputs
    $inputs['first_name'] = sanitize_input(get_post_var('first_name'));
    $inputs['last_name'] = sanitize_input(get_post_var('last_name'));
    $inputs['email'] = sanitize_input(get_post_var('email'));
    $inputs['password'] = get_post_var('password'); // Don't sanitize password itself before hashing
    $inputs['confirm_password'] = get_post_var('confirm_password');
    $inputs['csrf_token'] = get_post_var('csrf_token');

    // 2. Validate CSRF token
    // if (!validate_csrf_token($inputs['csrf_token'])) {
    //     $errors['csrf'] = "Invalid request. Please try again.";
    //     // Potentially log this as a security event
    // }

    // 3. Validate inputs (Placeholder for Validator class/functions)
    //    This will be more robust once includes/validator.php is created.
    if (empty($inputs['first_name'])) {
        $errors['first_name'] = "First name is required.";
    }
    if (empty($inputs['last_name'])) {
        $errors['last_name'] = "Last name is required.";
    }
    if (empty($inputs['email'])) {
        $errors['email'] = "Email is required.";
    } elseif (!filter_var($inputs['email'], FILTER_VALIDATE_EMAIL)) {
        $errors['email'] = "Invalid email format.";
    }
    // else {
        // Check if email already exists (requires DB connection and query)
        // $pdo = get_pdo_connection();
        // if ($pdo) {
        //     try {
        //         $stmt = $pdo->prepare("SELECT id FROM users WHERE email = :email");
        //         $stmt->bindParam(':email', $inputs['email']);
        //         $stmt->execute();
        //         if ($stmt->fetch()) {
        //             $errors['email'] = "This email address is already registered.";
        //         }
        //     } catch (PDOException $e) {
        //         error_log("Error checking existing email: " . $e->getMessage());
        //         $errors['db'] = "Database error. Please try again later.";
        //     }
        // } else {
        //    $errors['db'] = "Database connection not available.";
        // }
    // }

    if (empty($inputs['password'])) {
        $errors['password'] = "Password is required.";
    } elseif (strlen($inputs['password']) < 8) { // Example: Minimum length
        $errors['password'] = "Password must be at least 8 characters long.";
    }
    if ($inputs['password'] !== $inputs['confirm_password']) {
        $errors['confirm_password'] = "Passwords do not match.";
    }

    // 4. If no errors, proceed with registration
    if (empty($errors)) {
        // HASH a senha
        $hashed_password = password_hash($inputs['password'], PASSWORD_DEFAULT);

        // Database insertion logic (Conceptual for now)
        // $pdo = get_pdo_connection();
        // if ($pdo) {
        //     try {
        //         $pdo->beginTransaction();
        //
        //         // Insert into users table
        //         $sql_user = "INSERT INTO users (email, password, role) VALUES (:email, :password, 'student')";
        //         $stmt_user = $pdo->prepare($sql_user);
        //         $stmt_user->bindParam(':email', $inputs['email']);
        //         $stmt_user->bindParam(':password', $hashed_password);
        //         $stmt_user->execute();
        //         $user_id = $pdo->lastInsertId();
        //
        //         // Insert into students table
        //         $sql_student = "INSERT INTO students (user_id, first_name, last_name) VALUES (:user_id, :first_name, :last_name)";
        //         $stmt_student = $pdo->prepare($sql_student);
        //         $stmt_student->bindParam(':user_id', $user_id);
        //         $stmt_student->bindParam(':first_name', $inputs['first_name']);
        //         $stmt_student->bindParam(':last_name', $inputs['last_name']);
        //         $stmt_student->execute();
        //
        //         $pdo->commit();
        //
        //         // Set success message and redirect to login or directly log them in
        //         flash_message("Registration successful! Please log in.", "success");
        //         // Optional: Automatically log the user in
        //         // login_user($user_id, $inputs['email'], 'student');
        //         // redirect(SITE_URL . '/dashboard/student/index.php');
        //         redirect(SITE_URL . '/login.php');
        //         exit;
        //
        //     } catch (PDOException $e) {
        //         $pdo->rollBack();
        //         error_log("Registration Error: " . $e->getMessage());
        //         $errors['db'] = "Registration failed due to a system error. Please try again.";
        //         if (DEBUG_MODE) {
        //             $errors['db_debug'] = $e->getMessage();
        //         }
        //     }
        // } else {
        //     $errors['db'] = "Database connection not available for registration.";
        // }

        // --- SIMULATED SUCCESS ---
        flash_message("Registration conceptually successful! (No DB interaction in sandbox). Please log in.", "success");
        redirect(SITE_URL . '/login.php');
        exit;
        // --- END SIMULATED SUCCESS ---
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register - Short Courses</title>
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
                        <a class="nav-link" href="<?php echo SITE_URL; ?>/index.php">Home</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="<?php echo SITE_URL; ?>/login.php">Login</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link active" aria-current="page" href="<?php echo SITE_URL; ?>/register.php">Register</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <div class="container mt-5">
        <div class="row justify-content-center">
            <div class="col-md-6">
                <div class="card">
                    <div class="card-header">
                        <h4>Student Registration</h4>
                    </div>
                    <div class="card-body">
                        <?php display_flash_messages(); ?>

                        <?php if (!empty($errors['db'])): ?>
                            <div class="alert alert-danger"><?php echo htmlspecialchars($errors['db']); ?></div>
                        <?php endif; ?>
                        <?php if (DEBUG_MODE && !empty($errors['db_debug'])): ?>
                            <div class="alert alert-warning">Debug: <?php echo htmlspecialchars($errors['db_debug']); ?></div>
                        <?php endif; ?>
                        <?php if (!empty($errors['csrf'])): ?>
                            <div class="alert alert-danger"><?php echo htmlspecialchars($errors['csrf']); ?></div>
                        <?php endif; ?>


                        <form action="register.php" method="POST" novalidate>
                            <?php // csrf_input_field(); ?>

                            <div class="mb-3">
                                <label for="first_name" class="form-label">First Name</label>
                                <input type="text" class="form-control <?php echo isset($errors['first_name']) ? 'is-invalid' : ''; ?>" id="first_name" name="first_name" value="<?php echo htmlspecialchars($inputs['first_name'] ?? ''); ?>" required>
                                <?php if (isset($errors['first_name'])): ?>
                                    <div class="invalid-feedback"><?php echo htmlspecialchars($errors['first_name']); ?></div>
                                <?php endif; ?>
                            </div>

                            <div class="mb-3">
                                <label for="last_name" class="form-label">Last Name</label>
                                <input type="text" class="form-control <?php echo isset($errors['last_name']) ? 'is-invalid' : ''; ?>" id="last_name" name="last_name" value="<?php echo htmlspecialchars($inputs['last_name'] ?? ''); ?>" required>
                                <?php if (isset($errors['last_name'])): ?>
                                    <div class="invalid-feedback"><?php echo htmlspecialchars($errors['last_name']); ?></div>
                                <?php endif; ?>
                            </div>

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

                            <div class="mb-3">
                                <label for="confirm_password" class="form-label">Confirm Password</label>
                                <input type="password" class="form-control <?php echo isset($errors['confirm_password']) ? 'is-invalid' : ''; ?>" id="confirm_password" name="confirm_password" required>
                                <?php if (isset($errors['confirm_password'])): ?>
                                    <div class="invalid-feedback"><?php echo htmlspecialchars($errors['confirm_password']); ?></div>
                                <?php endif; ?>
                            </div>

                            <button type="submit" class="btn btn-primary w-100">Register</button>
                        </form>
                        <p class="mt-3 text-center">
                            Already have an account? <a href="login.php">Login here</a>.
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
    <script src="<?php echo SITE_URL; ?>/assets/js/main.js"></script>
</body>
</html>
