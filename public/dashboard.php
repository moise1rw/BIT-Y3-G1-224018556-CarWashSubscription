
<?php
require_once __DIR__ . '/../config/security.php';
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../app/models/User.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: /CarWashSubscription/app/views/login.php");
    exit;
}

if ($_SESSION['role'] === 'admin') {
    header("Location: /CarWashSubscription/public/admin.php");
    exit;
}

$database = new Database();
$db = $database->connect();

$userModel = new User($db);
$user = $userModel->findById($_SESSION['user_id']);

if (!$user) {
    session_destroy();
    header("Location: /CarWashSubscription/app/views/login.php");
    exit;
}

$userId = $_SESSION['user_id'];

// Count customer's vehicles
$stmt = $db->prepare(
    "SELECT COUNT(*) FROM vehicles WHERE user_id = :user_id"
);
$stmt->execute([':user_id' => $userId]);
$vehicleCount = $stmt->fetchColumn();

// Count active subscriptions
$stmt = $db->prepare(
    "SELECT COUNT(*) FROM subscriptions
     WHERE user_id = :user_id AND status = 'active'"
);
$stmt->execute([':user_id' => $userId]);
$activeCount = $stmt->fetchColumn();

// Get latest subscription
$stmt = $db->prepare(
    "SELECT s.*, p.name AS plan_name, p.price,
            v.model, v.plate_no
     FROM subscriptions s
     INNER JOIN plans p ON s.plan_id = p.plan_id
     INNER JOIN vehicles v ON s.vehicle_id = v.vehicle_id
     WHERE s.user_id = :user_id
     ORDER BY s.subscription_id DESC
     LIMIT 1"
);
$stmt->execute([':user_id' => $userId]);
$latestSubscription = $stmt->fetch(PDO::FETCH_ASSOC);

// Get customer's vehicles
$stmt = $db->prepare(
    "SELECT vehicle_id, model, plate_no
     FROM vehicles
     WHERE user_id = :user_id
     ORDER BY vehicle_id DESC
     LIMIT 3"
);
$stmt->execute([':user_id' => $userId]);
$vehicles = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Dashboard | Car Wash Subscription</title>
    <link rel="stylesheet"
          href="/CarWashSubscription/public/css/style.css">
</head>
<body>

<?php require_once __DIR__ . '/../app/views/partials/header.php'; ?>

<main class="customer-dashboard">

    <!-- Welcome banner -->
    <section class="dashboard-hero">
        <div class="hero-content">
            <span class="hero-label">CAR WASH SUBSCRIPTION</span>

            <h1>
                Welcome back,<br>
                <span><?= e($user['username']) ?>!</span>
            </h1>

            <p>
                Keep your vehicle clean, fresh and shining.
                Choose a plan that works for you.
            </p>

            <a href="/CarWashSubscription/app/views/plans.php"
               class="hero-button">
                Explore Plans →
            </a>
        </div>
    </section>

    <!-- Statistics -->
    <section class="dashboard-stats">

        <div class="dashboard-stat">
            <div class="stat-icon green-icon">🚘</div>
            <div>
                <h2><?= (int)$vehicleCount ?></h2>
                <p>My Vehicles</p>
            </div>
        </div>

        <div class="dashboard-stat">
            <div class="stat-icon blue-icon">⭐</div>
            <div>
                <h2><?= (int)$activeCount ?></h2>
                <p>Active Subscriptions</p>
            </div>
        </div>

        <div class="dashboard-stat">
            <div class="stat-icon purple-icon">🧼</div>
            <div>
                <h2>My Account</h2>
                <p><?= e($user['role']) ?></p>
            </div>
        </div>

    </section>

    <!-- Main dashboard columns -->
    <section class="dashboard-content">

        <!-- Latest subscription -->
        <div class="dashboard-panel">
            <div class="panel-heading">
                <h2>📅 My Latest Subscription</h2>
                <a href="/CarWashSubscription/app/views/my_subscriptions.php">
                    View All →
                </a>
            </div>

            <?php if ($latestSubscription): ?>

                <div class="subscription-details">

                    <span class="status-label status-<?= e(strtolower($latestSubscription['status'])) ?>">
                        <?= e(ucfirst($latestSubscription['status'])) ?>
                    </span>

                    <h3><?= e($latestSubscription['plan_name']) ?></h3>

                    <p>
                        <strong>Price:</strong>
                        <?= number_format((float)$latestSubscription['price']) ?> RWF
                    </p>

                    <p>
                        <strong>Vehicle:</strong>
                        <?= e($latestSubscription['model']) ?>
                    </p>

                    <p>
                        <strong>Plate Number:</strong>
                        <?= e($latestSubscription['plate_no']) ?>
                    </p>

                    <p>
                        <strong>Start Date:</strong>
                        <?= e($latestSubscription['start_date']) ?>
                    </p>

                    <p>
                        <strong>End Date:</strong>
                        <?= e($latestSubscription['end_date']) ?>
                    </p>

                </div>

                <a class="panel-button"
                   href="/CarWashSubscription/app/views/my_subscriptions.php">
                    View Subscription Details →
                </a>

            <?php else: ?>

                <div class="empty-state">
                    <h3>No subscription yet</h3>
                    <p>Choose a car wash plan to get started.</p>

                    <a class="panel-button"
                       href="/CarWashSubscription/app/views/plans.php">
                        Explore Plans →
                    </a>
                </div>

            <?php endif; ?>
        </div>

        <!-- My vehicles -->
        <div class="dashboard-panel">
            <div class="panel-heading">
                <h2>🚗 My Vehicles</h2>
                <a href="/CarWashSubscription/app/views/vehicles.php">
                    Manage →
                </a>
            </div>

            <?php if ($vehicles): ?>

                <?php foreach ($vehicles as $vehicle): ?>

                    <div class="vehicle-preview">

                        <img
                            src="https://images.unsplash.com/photo-1552519507-da3b142c6e3d?auto=format&fit=crop&w=400&q=80"
                            alt="Car">

                        <div>
                            <h3><?= e($vehicle['model']) ?></h3>
                            <p><?= e($vehicle['plate_no']) ?></p>
                        </div>

                    </div>

                <?php endforeach; ?>

            <?php else: ?>

                <div class="empty-state">
                    <h3>No vehicles registered</h3>
                    <p>Add your first vehicle to get started.</p>
                </div>

            <?php endif; ?>

            <a class="panel-button"
               href="/CarWashSubscription/app/views/vehicles.php">
                Manage My Vehicles →
            </a>
        </div>

    </section>

    <!-- Quick actions -->
    <section class="quick-actions">
        <h2>Quick Actions</h2>

        <div class="quick-action-grid">

            <a href="/CarWashSubscription/app/views/vehicles.php">
                <span>🚘</span>
                <h3>Add a Vehicle</h3>
                <p>Register another vehicle.</p>
            </a>

            <a href="/CarWashSubscription/app/views/plans.php">
                <span>⭐</span>
                <h3>Explore Plans</h3>
                <p>Find a subscription plan.</p>
            </a>

            <a href="/CarWashSubscription/app/views/my_subscriptions.php">
                <span>📋</span>
                <h3>My Subscriptions</h3>
                <p>Check your subscription status.</p>
            </a>

        </div>
    </section>

</main>

<footer class="dashboard-footer">
    <p>© <?= date('Y') ?> Car Wash Subscription. All rights reserved.</p>
    <p>Clean Cars. Happy Drivers.</p>
</footer>

</body>
</html>
