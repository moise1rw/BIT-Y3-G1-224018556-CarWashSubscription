
<?php

require_once __DIR__ . '/../../config/security.php';
require_once __DIR__ . '/../controllers/AuthController.php';

$auth = new AuthController();
$message = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $message = $auth->login();
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Login - Car Wash Subscription</title>

    <link rel="stylesheet"
          href="/CarWashSubscription/public/css/style.css">
</head>

<body>

<?php require_once __DIR__ . '/partials/header.php'; ?>

<div class="auth-container">

    <h1>Car Wash Subscription</h1>
    <h2>Welcome Back</h2>

    <p>Log in to manage your car wash subscriptions.</p>

    <?php if (!empty($message)): ?>
        <p class="message"><?= e($message) ?></p>
    <?php endif; ?>

    <form method="POST" action="">

        <input type="hidden"
               name="csrf_token"
               value="<?= e(csrf_token()) ?>">

        <label>Email</label>
        <input type="email"
               name="email"
               placeholder="Enter your email"
               required>

        <label>Password</label>
        <input type="password"
               name="password"
               placeholder="Enter your password"
               required>
               

        <div class="forgot-password">
            <a href="forgot_password.php">
                Forgot Password?
            </a>
        </div>

        <button type="submit">Login</button>

    </form>

    <p>
        Don't have an account?
        <a href="register.php">Create Account</a>
    </p>

</div>

</body>
</html>
