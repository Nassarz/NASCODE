<?php
if (session_status() === PHP_SESSION_NONE) {
    // It's good practice to ensure session is started if using flash messages
    // However, auth.php usually handles session_start. If helpers are included before auth, this is a safeguard.
    session_name(defined('SESSION_NAME') ? SESSION_NAME : 'ShortCoursesRegSession');
    session_start();
}

require_once __DIR__ . '/config.php';

/**
 * Sanitizes string input to prevent XSS.
 *
 * @param string $data The input string.
 * @return string The sanitized string.
 */
function sanitize_input($data) {
    $data = trim($data);
    $data = stripslashes($data);
    $data = htmlspecialchars($data, ENT_QUOTES, 'UTF-8');
    return $data;
}

/**
 * Sanitizes array input by applying sanitize_input to each element.
 *
 * @param array $data The input array.
 * @return array The sanitized array.
 */
function sanitize_array(array $data) {
    $sanitized_array = [];
    foreach ($data as $key => $value) {
        if (is_array($value)) {
            $sanitized_array[$key] = sanitize_array($value);
        } elseif (is_string($value)) {
            $sanitized_array[$key] = sanitize_input($value);
        } else {
            $sanitized_array[$key] = $value; // Keep non-string, non-array values as is
        }
    }
    return $sanitized_array;
}


/**
 * Redirects to a given URL.
 *
 * @param string $url The URL to redirect to.
 */
function redirect($url) {
    header("Location: " . $url);
    exit;
}

/**
 * Sets a flash message in the session.
 *
 * @param string $message The message content.
 * @param string $type The message type (e.g., 'success', 'error', 'warning', 'info'). Defaults to 'info'.
 */
function flash_message($message, $type = 'info') {
    $_SESSION['flash_messages'][] = ['message' => $message, 'type' => $type];
}

/**
 * Displays all flash messages and clears them from the session.
 *
 * @return void
 */
function display_flash_messages() {
    if (isset($_SESSION['flash_messages'])) {
        foreach ($_SESSION['flash_messages'] as $flash) {
            $alert_class = '';
            switch ($flash['type']) {
                case 'success':
                    $alert_class = 'alert-success';
                    break;
                case 'error':
                case 'danger': // Alias for error
                    $alert_class = 'alert-danger';
                    break;
                case 'warning':
                    $alert_class = 'alert-warning';
                    break;
                case 'info':
                default:
                    $alert_class = 'alert-info';
                    break;
            }
            // Assuming Bootstrap alert structure
            echo '<div class="alert ' . $alert_class . ' alert-dismissible fade show" role="alert">';
            echo sanitize_input($flash['message']); // Sanitize message before displaying
            echo '<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>';
            echo '</div>';
        }
        unset($_SESSION['flash_messages']);
    }
}

/**
 * Gets the value from POST request, with optional default.
 *
 * @param string $key The key to look for in $_POST.
 * @param mixed $default The default value if key is not found.
 * @return mixed The value from POST or default.
 */
function get_post_var($key, $default = null) {
    return $_POST[$key] ?? $default;
}

/**
 * Gets the value from GET request, with optional default.
 *
 * @param string $key The key to look for in $_GET.
 * @param mixed $default The default value if key is not found.
 * @return mixed The value from GET or default.
 */
function get_get_var($key, $default = null) {
    return $_GET[$key] ?? $default;
}

/**
 * Generates a CSRF token and stores it in the session.
 *
 * @return string The generated CSRF token.
 */
function generate_csrf_token() {
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

/**
 * Validates a CSRF token from a form submission.
 *
 * @param string $token The token from the form.
 * @return bool True if valid, false otherwise.
 */
function validate_csrf_token($token) {
    if (isset($_SESSION['csrf_token']) && hash_equals($_SESSION['csrf_token'], $token)) {
        // Token is valid, unset it to prevent reuse (optional, depends on strategy)
        // unset($_SESSION['csrf_token']); // For one-time tokens
        return true;
    }
    return false;
}

/**
 * Outputs a CSRF token input field for forms.
 *
 * @return void
 */
function csrf_input_field() {
    echo '<input type="hidden" name="csrf_token" value="' . generate_csrf_token() . '">';
}

/**
 * Formats a DateTime object or timestamp string into a user-friendly format.
 *
 * @param string|DateTime $dateInput The date string (parsable by strtotime) or DateTime object.
 * @param string $format The desired output format (php.net/manual/en/datetime.format.php).
 * @return string|false The formatted date string, or false on failure.
 */
function format_date($dateInput, $format = 'Y-m-d H:i:s') {
    if ($dateInput instanceof DateTime) {
        return $dateInput->format($format);
    }
    if (is_string($dateInput) || is_numeric($dateInput)) {
        try {
            $date = new DateTime($dateInput);
            return $date->format($format);
        } catch (Exception $e) {
            // Log error or handle as needed
            if (DEBUG_MODE) {
                error_log("Error formatting date '{$dateInput}': " . $e->getMessage());
            }
            return false;
        }
    }
    return false;
}

?>
