<?php
/**
 * MarketNest — Admin Logout
 */
require_once '../../config/auth.php';

// Destroy the session to log out
session_destroy();

header('Location: ../../admin/login.php?success=Logged+out');
exit;
