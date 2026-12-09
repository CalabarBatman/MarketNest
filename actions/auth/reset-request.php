<?php
/**
 * MarketNest — Password Reset: Request a Link
 * The customer enters their email. If an account exists, a reset link is created.
 * The link is emailed with mail(); because XAMPP has no mail server by default,
 * the admin setting "show_reset_links" (demo mode) also shows the link on screen.
 */

require_once '../../config/db.php';
require_once '../../config/reset.php';
require_once '../../config/settings.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ../../reset-password.php');
    exit;
}

$email = trim($_POST['email'] ?? '');
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    header('Location: ../../reset-password.php?error=Please+enter+a+valid+email+address');
    exit;
}

$stmt = db()->prepare('SELECT UserID, Fname, password FROM user WHERE EmailAddress = ? LIMIT 1');
$stmt->execute([$email]);
$user = $stmt->fetch();

// Same message whether or not the account exists, so emails can't be guessed
$message = 'If an account exists for that email, a reset link has been sent. It expires in 1 hour.';

if ($user) {
    $token  = createResetToken((int)$user['UserID'], (string)$user['password']);
    $scheme = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https' : 'http';
    $link   = $scheme . '://' . $_SERVER['HTTP_HOST'] . '/marketnest/reset-password.php?token=' . urlencode($token);

    $siteName = getSetting('site_name', 'MarketNest');
    @mail(
        $email,
        $siteName . ' password reset',
        "Hi {$user['Fname']},\n\nUse this link to reset your password (valid for 1 hour):\n{$link}\n\nIf you didn't ask for this, you can ignore this email.",
        'From: ' . getSetting('contact_email', 'no-reply@localhost')
    );

    // Demo mode: show the link on screen because local XAMPP can't send email.
    // (The session was already started by config/auth.php.)
    if (getSetting('show_reset_links', '1') === '1') {
        $_SESSION['demo_reset_link'] = $link;
    }
}

header('Location: ../../reset-password.php?success=' . urlencode($message));
exit;
