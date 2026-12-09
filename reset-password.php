<?php
/**
 * MarketNest — Reset Password Page
 * Step 1 (no token): ask for the account email.
 * Step 2 (?token=...): ask for a new password.
 */

require_once 'config/reset.php';
require_once 'config/settings.php';

$siteName = getSetting('site_name', 'MarketNest');
$token    = $_GET['token'] ?? '';
$tokenOk  = $token !== '' && verifyResetToken($token) !== null;

// Demo link saved by reset-request.php (shown once)
$demoLink = $_SESSION['demo_reset_link'] ?? null;
unset($_SESSION['demo_reset_link']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reset Password - <?= htmlspecialchars($siteName) ?></title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

<div class="auth-wrapper">
    <div class="auth-card">
        <h3 class="text-center mb-4">🛒 <?= htmlspecialchars($siteName) ?></h3>

        <?php if (isset($_GET['error'])): ?>
            <div class="alert alert-danger"><?= htmlspecialchars($_GET['error']) ?></div>
        <?php endif; ?>

        <?php if ($token !== '' && $tokenOk): ?>
            <!-- Step 2: choose a new password -->
            <h5 class="mb-3">Choose a new password</h5>
            <form method="POST" action="actions/auth/reset-confirm.php">
                <input type="hidden" name="token" value="<?= htmlspecialchars($token) ?>">
                <div class="mb-3">
                    <label class="form-label">New password</label>
                    <input type="password" name="password" class="form-control" minlength="8" required>
                    <div class="form-text">At least 8 characters.</div>
                </div>
                <div class="mb-3">
                    <label class="form-label">Confirm new password</label>
                    <input type="password" name="confirm_password" class="form-control" minlength="8" required>
                </div>
                <button type="submit" class="btn btn-primary w-100">Save New Password</button>
            </form>

        <?php else: ?>
            <!-- Step 1: request a reset link -->
            <h5 class="mb-3">Reset your password</h5>

            <?php if ($token !== '' && !$tokenOk): ?>
                <div class="alert alert-danger">This reset link is invalid or has expired. Please request a new one.</div>
            <?php endif; ?>

            <?php if (isset($_GET['success'])): ?>
                <div class="alert alert-success"><?= htmlspecialchars($_GET['success']) ?></div>
            <?php endif; ?>

            <?php if ($demoLink): ?>
                <div class="alert alert-warning small">
                    <strong>Demo mode:</strong> this local server can't send email, so here is the reset link.
                    Turn off <code>show_reset_links</code> in admin Settings when email is set up.<br>
                    <a href="<?= htmlspecialchars($demoLink) ?>">Reset my password</a>
                </div>
            <?php endif; ?>

            <p class="text-muted small">Enter your email address and we'll send you a link to reset your password.</p>
            <form method="POST" action="actions/auth/reset-request.php">
                <div class="mb-3">
                    <label class="form-label">Email address</label>
                    <input type="email" name="email" class="form-control" required placeholder="you@example.com">
                </div>
                <button type="submit" class="btn btn-primary w-100">Send Reset Link</button>
            </form>
        <?php endif; ?>

        <hr>
        <p class="text-center mb-0"><a href="login.php">Back to Login</a></p>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
