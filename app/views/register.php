<?php

require_once __DIR__ . '/../../config/security.php';
require_once __DIR__ . '/../controllers/AuthController.php';

$auth = new AuthController();
$message = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $message = $auth->register();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Register - Car Wash Subscription</title>

  <link rel="stylesheet" href="/CarWashSubscription/public/css/style.css">
</head>

<body>
    <?php require_once __DIR__ . '/partials/header.php'; ?>

<div class="auth-container">

    <h1>Car Wash Subscription</h1>
    <h2>Create Account</h2>

    <?php if (!empty($message)): ?>
        <p class="message">
            <?= e($message) ?>
        </p>
    <?php endif; ?>

    <form method="POST" action="">

        <input type="hidden"
               name="csrf_token"
               value="<?= e(csrf_token()) ?>">

        <label>Username</label>
        <input type="text"
               name="username"
               placeholder="Enter username"
               required>

        <label>Email</label>
        <input type="email"
               name="email"
               placeholder="Enter email"
               required>

        <label>Password</label>
        <input type="password"
               name="password"
               placeholder="Enter password"
               minlength="8"
               required>

        <label>Confirm Password</label>
        <input type="password"
               name="confirm_password"
               placeholder="Confirm password"
               minlength="8"
               required>

        <button type="submit">Create Account</button>

    </form>

    <p>
        Already have an account?
        <a href="login.php">Login here</a>
    </p>

</div>

</body>
</html>
