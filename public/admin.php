
<?php
require_once __DIR__ . '/../config/security.php';
require_once __DIR__ . '/../config/database.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: /CarWashSubscription/app/views/login.php");
    exit;
}

$database = new Database();
$db = $database->connect();

// Count customers
$customerCount = $db->query(
    "SELECT COUNT(*) FROM users WHERE role = 'customer'"
)->fetchColumn();

// Count vehicles
$vehicleCount = $db->query(
    "SELECT COUNT(*) FROM vehicles"
)->fetchColumn();

// Count plans
$planCount = $db->query(
    "SELECT COUNT(*) FROM plans"
)->fetchColumn();

// Count subscriptions
$subscriptionCount = $db->query(
    "SELECT COUNT(*) FROM subscriptions"
)->fetchColumn();
?>
<?php require_once __DIR__ . '/../app/views/partials/header.php'; ?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

<div class="auth-container">

    <h1>Car Wash Subscription</h1>

    <h2>Welcome Administrator!</h2>

    <div class="message">
        <p>Total Customers: <?= (int)$customerCount ?></p>
        <p>Total Vehicles: <?= (int)$vehicleCount ?></p>
        <p>Total Plans: <?= (int)$planCount ?></p>
        <p>Total Subscriptions: <?= (int)$subscriptionCount ?></p>
    </div>
    

    <h3>Administration</h3>

    <p><a href="../app/views/plans.php">View Subscription Plans</a></p>

    <p><a href="../app/views/my_subscriptions.php">View My Subscriptions</a></p>
    <p>
  <a href="/CarWashSubscription/app/views/manage_users.php">
        Manage Subscription Plans
    </a>
</p>
<p>
    <a href="/CarWashSubscription/app/views/manage_users.php">
        Manage Customers
    </a>
</p>

    

</div>

</body>
</html>
