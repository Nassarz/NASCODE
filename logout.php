<?php
require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/auth.php'; // For logout_user function
require_once __DIR__ . '/includes/helpers.php'; // For redirect function

logout_user();
flash_message("You have been logged out successfully.", "success");
redirect(SITE_URL . '/login.php');
exit;
?>
