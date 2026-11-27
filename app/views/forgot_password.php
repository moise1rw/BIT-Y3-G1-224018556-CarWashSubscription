
<?php
require_once __DIR__ . '/../../config/security.php';
require_once __DIR__ . '/../../config/database.php';

$database = new Database();
$db = $database->connect();

$message = '';
$resetLink = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    if (!verify_csrf_token($_POST['csrf_token'] ?? '')) {
        $message = 'Invalid request. Please refresh the page and try again.';
    } else {

        $email = trim($_POST['email'] ?? '');

        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $message = 'Please enter a valid email address.';
        } else {

            $stmt = $db->prepare(
                "SELECT user_id FROM users WHERE email = :email LIMIT 1"
            );
            $stmt->execute([':email' => $email]);
            $user = $stmt->fetch(PDO::FETCH_ASSOC);

            $message = 'If an account exists with that email, a reset link has been generated.';

            if ($user) {

                // Remove older unused reset requests for this user
                $delete = $db->prepare(
                    "DELETE FROM password_resets
                     WHERE user_id = :user_id AND used_at IS NULL"
                );
                $delete->execute([':user_id' => $user['user_id']]);

                // Generate a secure one-time token
                $token = bin2hex(random_bytes(32));
                $tokenHash = hash('sha256', $token);

                // Token expires after 30 minutes
                $insert = $db->prepare(
                    "INSERT INTO password_resets
                     (user_id, token_hash, expires_at)
                     VALUES (:user_id, :token_hash, DATE_ADD(NOW(), INTERVAL 30 MINUTE))"
                );

                $insert->execute([
                    ':user_id' => $user['user_id'],
                    ':token_hash' => $tokenHash
                ]);

                // Local XAMPP testing link
                $resetLink = 'http://localhost/CarWashSubscription/app/views/reset_password.php?token='
                    . urlencode($token);
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Forgot Password | Car Wash Subscription</title>
    <link rel="stylesheet" href="/CarWashSubscription/public/css/style.css">
</head>
<body>

<?php require_once __DIR__ . '/partials/header.php'; ?>

<div class="auth-container">
    <h1>Forgot Password?</h1>

    <p>Enter the email address registered with your account.</p>

    <?php if ($message): ?>
        <p class="message"><?= e($message) ?></p>
    <?php endif; ?>

    <form method="POST">
        <input type="hidden" name="csrf_token"
               value="<?= e(csrf_token()) ?>">

        <label>Email Address</label>
        <input type="email" name="email"
               placeholder="Enter your registered email"
               required>

        <button type="submit">Generate Reset Link</button>
    </form>

    <?php if ($resetLink): ?>
        <div class="reset-link-box">
            <h3>Local Testing Reset Link</h3>
            <p>This link is for your local XAMPP testing only. It expires in 30 minutes and can be used once.</p>
            <a href="<?= e($resetLink) ?>">Open Reset Password Page</a>
        </div>
    <?php endif; ?>

    <p>
        Remember your password?
        <a href="login.php">Back to Login</a>
    </p>
</div>

</body>
</html>
