<?php
/**
 * MarketNest — Logout Action
 * Destroys the session so the user is logged out.
 */

require_once '../../config/auth.php';

// Remove all session data (logs the user out)
session_destroy();

// Also clear the "remember me" cookie by setting its expiry to the past
setcookie('mn_remember', '', time() - 3600, '/');

// Send them back to the login page
header('Location: ../../login.php?success=You+have+been+logged+out');
exit;
