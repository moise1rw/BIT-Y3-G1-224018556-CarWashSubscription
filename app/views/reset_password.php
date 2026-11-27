
<?php
require_once __DIR__ . '/../../config/security.php';
require_once __DIR__ . '/../../config/database.php';

$database = new Database();
$db = $database->connect();

$message = '';
$success = false;

$token = $_POST['token'] ?? $_GET['token'] ?? '';
$token = is_string($token) ? $token : '';

$reset = false;

// Validate reset token
if (preg_match('/^[a-f0-9]{64}$/', $token)) {

    $tokenHash = hash('sha256', $token);

    $stmt = $db->prepare(
        "SELECT reset_id, user_id
         FROM password_resets
         WHERE token_hash = :token_hash
         AND used_at IS NULL
         AND expires_at > NOW()
         LIMIT 1"
    );

    $stmt->execute([
        ':token_hash' => $tokenHash
    ]);

    $reset = $stmt->fetch(PDO::FETCH_ASSOC);
}

// Process new password
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    if (!verify_csrf_token($_POST['csrf_token'] ?? '')) {

        $message = 'Invalid request. Please refresh the page.';

    } elseif (!$reset) {

        $message = 'Reset link is invalid, expired or already used.';

    } else {

        $password = $_POST['password'] ?? '';
        $confirmPassword = $_POST['confirm_password'] ?? '';

        if (strlen($password) < 8) {

            $message = 'Password must contain at least 8 characters.';

        } elseif ($password !== $confirmPassword) {

            $message = 'Passwords do not match.';

        } else {

            try {

                $db->beginTransaction();

                $passwordHash = password_hash(
                    $password,
                    PASSWORD_DEFAULT
                );

                // Update customer password
                $update = $db->prepare(
                    "UPDATE users
                     SET password_hash = :password_hash
                     WHERE user_id = :user_id"
                );

                $update->execute([
                    ':password_hash' => $passwordHash,
                    ':user_id' => $reset['user_id']
                ]);

                // Mark reset token as used
                $used = $db->prepare(
                    "UPDATE password_resets
                     SET used_at = NOW()
                     WHERE reset_id = :reset_id"
                );

                $used->execute([
                    ':reset_id' => $reset['reset_id']
                ]);

                // Remove other reset tokens for this customer
                $delete = $db->prepare(
                    "DELETE FROM password_resets
                     WHERE user_id = :user_id
                     AND reset_id != :reset_id"
                );

                $delete->execute([
                    ':user_id' => $reset['user_id'],
                    ':reset_id' => $reset['reset_id']
                ]);

                $db->commit();

                $success = true;
                $message = 'Password changed successfully!';

            } catch (Exception $e) {

                if ($db->inTransaction()) {
                    $db->rollBack();
                }

                $message = 'Something went wrong. Please try again.';
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>Reset Password - Car Wash Subscription</title>

    <link rel="stylesheet"
          href="/CarWashSubscription/public/css/style.css">
</head>

<body>

<?php require_once __DIR__ . '/partials/header.php'; ?>

<div class="auth-container">

    <h1>Reset Password</h1>

    <p>Create a new password for your account.</p>

    <?php if ($message): ?>
        <p class="message"><?= e($message) ?></p>
    <?php endif; ?>

    <?php if ($success): ?>

        <a href="login.php" class="panel-button">
            Go to Login
        </a>

    <?php elseif ($reset): ?>

        <form method="POST">

            <input type="hidden"
                   name="csrf_token"
                   value="<?= e(csrf_token()) ?>">

            <input type="hidden"
                   name="token"
                   value="<?= e($token) ?>">

            <label>New Password</label>

            <input type="password"
                   name="password"
                   minlength="8"
                   placeholder="Enter new password"
                   required>

            <label>Confirm New Password</label>

            <input type="password"
                   name="confirm_password"
                   minlength="8"
                   placeholder="Confirm new password"
                   required>

            <button type="submit">
                Update Password
            </button>

        </form>

    <?php else: ?>

        <p>Your reset link is invalid or expired.</p>

        <a href="forgot_password.php">
            Request a New Reset Link
        </a>

    <?php endif; ?>

</div>

</body>
</html>
