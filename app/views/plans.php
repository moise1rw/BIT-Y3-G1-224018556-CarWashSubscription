
<?php
require_once __DIR__ . '/../../config/security.php';
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../models/Plan.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: /CarWashSubscription/app/views/login.php");
    exit;
}

$database = new Database();
$db = $database->connect();

$planModel = new Plan($db);
$plans = $planModel->getAll();
?>
<?php require_once __DIR__ . '/partials/header.php'; ?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Subscription Plans</title>

    <link rel="stylesheet"
          href="/CarWashSubscription/public/css/style.css">
</head>
<body>

<div class="auth-container">

    <h1>Car Wash Subscription</h1>
    <h2>Available Plans</h2>

    <!-- Live Search -->
    <div class="customer-search">
        <label for="planSearch">Search Subscription Plans</label>

        <input
            type="text"
            id="planSearch"
            placeholder="Type a plan name..."
        >
    </div>

    <!-- Plans will appear here -->
    <div id="plansContainer">

        <?php if (count($plans) > 0): ?>

            <?php foreach ($plans as $plan): ?>

                <div class="message">

                    <h3><?= e($plan['name']) ?></h3>

                    <p>
                        Price:
                        <?= number_format((float)$plan['price'], 0) ?> RWF
                    </p>

                    <p>
                        Washes per month:
                        <?= (int)$plan['washes_per_month'] ?>
                    </p>

                    <p>
                        <a href="subscribe.php?plan_id=<?= (int)$plan['plan_id'] ?>">
                            Choose This Plan
                        </a>
                    </p>

                </div>

            <?php endforeach; ?>

        <?php else: ?>

            <p>No subscription plans are available.</p>

        <?php endif; ?>

    </div>

    <p id="searchMessage" role="status"></p>

    
            

</div>
<script src="/CarWashSubscription/public/js/plans.js"></script>

</body>
</html>
