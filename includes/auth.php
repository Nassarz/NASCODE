<?php
if (session_status() === PHP_SESSION_NONE) {
    session_name(defined('SESSION_NAME') ? SESSION_NAME : 'ShortCoursesRegSession');
    session_start();
}

require_once __DIR__ . '/config.php';
require_once __DIR__ . '/helpers.php'; // For redirect function

/**
 * Checks if a user is logged in.
 *
 * @return bool True if logged in, false otherwise.
 */
function is_logged_in() {
    return isset($_SESSION['user_id']);
}

/**
 * Gets the current logged-in user's ID.
 *
 * @return int|null User ID if logged in, null otherwise.
 */
function get_current_user_id() {
    return $_SESSION['user_id'] ?? null;
}

/**
 * Gets the current logged-in user's role.
 *
 * @return string|null User role if logged in, null otherwise.
 */
function get_current_user_role() {
    return $_SESSION['user_role'] ?? null;
}

/**
 * Checks if the current logged-in user is an admin.
 *
 * @return bool True if admin, false otherwise.
 */
function is_admin() {
    return is_logged_in() && get_current_user_role() === 'admin';
}

/**
 * Checks if the current logged-in user is a student.
 *
 * @return bool True if student, false otherwise.
 */
function is_student() {
    return is_logged_in() && get_current_user_role() === 'student';
}

/**
 * Logs a user in by setting session variables.
 *
 * @param int $user_id The user's ID.
 * @param string $role The user's role.
 */
function login_user($user_id, $email, $role) {
    $_SESSION['user_id'] = $user_id;
    $_SESSION['user_email'] = $email; // Good to have for display or quick access
    $_SESSION['user_role'] = $role;
    // Regenerate session ID for security upon login
    session_regenerate_id(true);
}

/**
 * Logs a user out by destroying the session.
 */
function logout_user() {
    $_SESSION = array(); // Unset all session variables
    if (ini_get("session.use_cookies")) {
        $params = session_get_cookie_params();
        setcookie(session_name(), '', time() - 42000,
            $params["path"], $params["domain"],
            $params["secure"], $params["httponly"]
        );
    }
    session_destroy();
}

/**
 * If the user is not logged in, redirects them to the login page.
 * An optional redirect URL can be provided to return the user after login.
 *
 * @param string|null $return_to URL to redirect back to after successful login.
 */
function redirect_if_not_logged_in($return_to = null) {
    if (!is_logged_in()) {
        $redirect_url = SITE_URL . '/login.php';
        if ($return_to) {
            $_SESSION['return_to'] = $return_to;
        }
        redirect($redirect_url);
        exit;
    }
}

/**
 * Restricts access to a page to admin users only.
 * If the user is not an admin, they are redirected.
 */
function require_admin() {
    if (!is_admin()) {
        // Optionally, set a flash message for unauthorized access
        // flash_message('You are not authorized to view this page.', 'danger');
        if (is_logged_in()) {
            redirect(SITE_URL . '/dashboard/student/index.php'); // Or a generic access denied page
        } else {
            redirect(SITE_URL . '/login.php');
        }
        exit;
    }
}

/**
 * Restricts access to a page to student users only.
 * If the user is not a student, they are redirected.
 * Note: Admins typically can access student areas, so this might be used less,
 * or logic might be adjusted to allow admins too, depending on requirements.
 */
function require_student() {
    if (!is_student()) {
        // flash_message('This area is for students only.', 'warning');
        if (is_admin()) {
            // Admins might be allowed to see student pages, or redirected to admin dashboard
            // redirect(SITE_URL . '/dashboard/admin/index.php');
            // For now, let's assume strict student-only access for this function.
            // If admin also needs access, a different function or check is needed.
             redirect(SITE_URL . '/dashboard/admin/index.php');
        } elseif (is_logged_in()){
             redirect(SITE_URL . '/index.php'); // Or a generic access denied page
        }
        else {
            redirect(SITE_URL . '/login.php');
        }
        exit;
    }
}

?>
