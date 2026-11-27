
<?php
require_once __DIR__ . '/../../config/security.php';
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../models/Plan.php';
require_once __DIR__ . '/../models/Vehicle.php';
require_once __DIR__ . '/../models/Subscription.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: /CarWashSubscription/app/views/login.php");
    exit;
}

$database = new Database();
$db = $database->connect();

$user_id = $_SESSION['user_id'];

$planModel = new Plan($db);
$vehicleModel = new Vehicle($db);
$subscriptionModel = new Subscription($db);

$plan_id = filter_input(INPUT_GET, 'plan_id', FILTER_VALIDATE_INT);

if (!$plan_id) {
    exit("Invalid subscription plan.");
}

$plan = $planModel->getById($plan_id);

if (!$plan) {
    exit("Plan not found.");
}

// Get only this customer's vehicles
$vehicles = $vehicleModel->getByUser($user_id);

$message = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    if (!verify_csrf_token($_POST['csrf_token'] ?? null)) {
        die("Invalid security token.");
    }

    $vehicle_id = filter_input(INPUT_POST, 'vehicle_id', FILTER_VALIDATE_INT);

    $owned_vehicle = false;

    foreach ($vehicles as $vehicle) {
        if ((int)$vehicle['vehicle_id'] === $vehicle_id) {
            $owned_vehicle = true;
            break;
        }
    }

    if (!$owned_vehicle) {
        $message = "Please select one of your registered vehicles.";
    } elseif (empty($vehicles)) {
        $message = "Register a vehicle before subscribing.";
    } else {
        $start_date = date('Y-m-d');
        $end_date = date(
            'Y-m-d',
            strtotime('+1 month -1 day', strtotime($start_date))
        );

        try {
            $subscriptionModel->create(
                $user_id,
                $vehicle_id,
                $plan_id,
                $start_date,
                $end_date
            );

            header("Location: my_subscriptions.php");
            exit;

        } catch (PDOException $e) {
            $message = "Subscription could not be created.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Subscribe</title>
    <link rel="stylesheet" href="/CarWashSubscription/public/css/style.css">
</head>
<body>

<div class="auth-container">

    <h1>Car Wash Subscription</h1>

    <h2><?= e($plan['name']) ?></h2>

    <p>Price: <?= number_format((float)$plan['price'], 0) ?> RWF</p>

    <p>Washes per month: <?= (int)$plan['washes_per_month'] ?></p>

    <?php if ($message !== ''): ?>
        <p class="message"><?= e($message) ?></p>
    <?php endif; ?>

    <?php if (count($vehicles) > 0): ?>

        <form method="POST">

            <input type="hidden" name="csrf_token"
                   value="<?= e(csrf_token()) ?>">

            <label>Select your vehicle</label>

            <select name="vehicle_id" required>
                <option value="">Choose vehicle</option>

                <?php foreach ($vehicles as $vehicle): ?>
                    <option value="<?= (int)$vehicle['vehicle_id'] ?>">
                        <?= e($vehicle['plate_no']) ?>
                        - <?= e($vehicle['model']) ?>
                    </option>
                <?php endforeach; ?>

            </select>

            <button type="submit">Confirm Subscription</button>

        </form>

    <?php else: ?>

        <p>You must register a vehicle first.</p>
        <a href="vehicles.php">Register Vehicle</a>

    <?php endif; ?>

    <p><a href="plans.php">Back to Plans</a></p>

</div>

</body>
</html>
