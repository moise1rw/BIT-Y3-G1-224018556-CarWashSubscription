
<?php
require_once __DIR__ . '/../../config/security.php';
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../models/Subscription.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: /CarWashSubscription/app/views/login.php");
    exit;
}

$database = new Database();
$db = $database->connect();

$subscriptionModel = new Subscription($db);

$subscriptions = $subscriptionModel->getByUser($_SESSION['user_id']);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Subscriptions</title>
    <link rel="stylesheet" href="/CarWashSubscription/public/css/style.css">
</head>
<body>
    <?php require_once __DIR__ . '/partials/header.php'; ?>

<div class="auth-container">

    <h1>Car Wash Subscription</h1>
    <h2>My Subscriptions</h2>

    <?php if (count($subscriptions) > 0): ?>

        <?php foreach ($subscriptions as $subscription): ?>

            <div class="message">

                <h3><?= e($subscription['plan_name']) ?></h3>

                <p>
                    Vehicle: <?= e($subscription['model']) ?>
                </p>

                <p>
                    Plate: <?= e($subscription['plate_no']) ?>
                </p>

                <p>
                    Price: <?= number_format((float)$subscription['price'], 0) ?> RWF
                </p>

                <p>
                    Start: <?= e($subscription['start_date']) ?>
                </p>

                <p>
                    End: <?= e($subscription['end_date']) ?>
                </p>

                <p>
                    Status: <?= e($subscription['status']) ?>
                </p>

            </div>

        <?php endforeach; ?>

    <?php else: ?>

        <p>You have no subscriptions yet.</p>

    <?php endif; ?>

    

    


</div>

</body>
</html>
