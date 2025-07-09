<?php
require_once __DIR__ . '/config.php';

$pdo = null;

try {
    $dsn = "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=utf8mb4";
    $options = [
        PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION, // Turn on errors in the form of exceptions
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,       // Make the default fetch be an associative array
        PDO::ATTR_EMULATE_PREPARES   => false,                  // Turn off emulation mode for real prepared statements
    ];

    // In a real environment, this line would establish the connection.
    // $pdo = new PDO($dsn, DB_USER, DB_PASS, $options);

    // For the sandboxed environment, we'll keep $pdo as null,
    // but the structure is here for when it's deployed.
    // To simulate a successful connection for development purposes within the sandbox,
    // we might not throw an error here, or we could have a flag.

    if (defined('SANDBOX_SIMULATE_DB') && SANDBOX_SIMULATE_DB === true) {
        // Simulate successful connection for sandbox
        // echo "Database connection conceptually established (simulated).";
    } elseif (!isset($GLOBALS['pdo_testing_dummy'])) { // Allow tests to bypass actual connection attempt
        // In a real scenario:
        // $pdo = new PDO($dsn, DB_USER, DB_PASS, $options);
        // For now, we'll just log that we would connect.
        // error_log("Attempted to connect to DB: " . DB_NAME . "@" . DB_HOST);
    }


} catch (PDOException $e) {
    // In a real application, log this error and show a user-friendly message.
    // Never display detailed SQL errors to the end-user in production.
    error_log("Database Connection Error: " . $e->getMessage());
    if (DEBUG_MODE) {
        die("Database Connection Error: " . $e->getMessage());
    } else {
        die("Could not connect to the database. Please try again later.");
    }
}

/**
 * Function to get the PDO instance.
 * In a real application, this would return the live $pdo object.
 * For this sandboxed environment, it will return null or a mock/dummy if needed for testing.
 *
 * @return PDO|null The PDO instance or null if not connected.
 */
function get_pdo_connection() {
    global $pdo;

    // If $pdo is null and we are not in a testing/simulated environment,
    // it means the connection block above didn't establish it.
    // This is expected in the sandbox without a real DB.

    // For local development or testing where a dummy PDO might be injected:
    if (isset($GLOBALS['pdo_testing_dummy'])) {
        return $GLOBALS['pdo_testing_dummy'];
    }

    return $pdo;
}

?>
