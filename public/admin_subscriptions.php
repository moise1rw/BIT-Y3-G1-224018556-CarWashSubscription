
<?php
require_once __DIR__ . '/../config/security.php';
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../app/models/Subscription.php';

// Only admins can access this page
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: /CarWashSubscription/app/views/login.php");
    exit;
}

$database = new Database();
$db = $database->connect();

$subscriptionModel = new Subscription($db);

$message = "";
$error = "";

// Handle admin actions
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $token = $_POST['csrf_token'] ?? '';

    if (!verify_csrf_token($token)) {
        $error = "Invalid security token. Please refresh the page.";
    } else {

        $action = $_POST['action'] ?? '';
        $subscription_id = filter_input(
            INPUT_POST,
            'subscription_id',
            FILTER_VALIDATE_INT
        );

        if (!$subscription_id || $subscription_id < 1) {
            $error = "Invalid subscription ID.";
        } else {

            try {

                if ($action === 'update_status') {

                    $status = $_POST['status'] ?? '';

                    if ($subscriptionModel->updateStatus(
                        $subscription_id,
                        $status
                    )) {
                        $message = "Subscription status updated successfully.";
                    } else {
                        $error = "Unable to update subscription status.";
                    }

                } elseif ($action === 'delete') {

                    if ($subscriptionModel->delete($subscription_id)) {
                        $message = "Subscription deleted successfully.";
                    } else {
                        $error = "Unable to delete subscription.";
                    }

                } else {
                    $error = "Invalid action.";
                }

            } catch (PDOException $e) {
                $error = "Database error. Please try again.";
            }
        }
    }
}

// Get all subscriptions
$sql = "SELECT
            subscriptions.subscription_id,
            users.username,
            vehicles.plate_no,
            vehicles.model,
            plans.name AS plan_name,
            plans.price,
            subscriptions.start_date,
            subscriptions.end_date,
            subscriptions.status
        FROM subscriptions
        INNER JOIN users
            ON subscriptions.user_id = users.user_id
        INNER JOIN vehicles
            ON subscriptions.vehicle_id = vehicles.vehicle_id
        INNER JOIN plans
            ON subscriptions.plan_id = plans.plan_id
        ORDER BY subscriptions.subscription_id DESC";

$stmt = $db->prepare($sql);
$stmt->execute();

$subscriptions = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<?php require_once __DIR__ . '/../app/views/partials/header.php'; ?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Manage Subscriptions</title>

    <link rel="stylesheet"
          href="/CarWashSubscription/public/css/style.css">
</head>

<body>

<div class="admin-table-page">

    <h1>Manage Customer Subscriptions</h1>

    <?php if ($message): ?>
        <div class="message">
            <?= e($message) ?>
        </div>
    <?php endif; ?>

    <?php if ($error): ?>
        <div class="error">
            <?= e($error) ?>
        </div>
    <?php endif; ?>

    <div class="table-container">

        <table>

            <thead>
                <tr>
                    <th>Customer</th>
                    <th>Vehicle</th>
                    <th>Plate Number</th>
                    <th>Plan</th>
                    <th>Price (RWF)</th>
                    <th>Start Date</th>
                    <th>End Date</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>

            <tbody>

            <?php if (count($subscriptions) > 0): ?>

                <?php foreach ($subscriptions as $subscription): ?>

                    <?php
                    $status = strtolower($subscription['status']);
                    ?>

                    <tr>

                        <td><?= e($subscription['username']) ?></td>

                        <td><?= e($subscription['model']) ?></td>

                        <td><?= e($subscription['plate_no']) ?></td>

                        <td><?= e($subscription['plan_name']) ?></td>

                        <td><?= number_format($subscription['price']) ?></td>

                        <td><?= e($subscription['start_date']) ?></td>

                        <td><?= e($subscription['end_date']) ?></td>

                        <td>
                            <span class="status-badge status-<?= e($status) ?>">
                                <?= e(ucfirst($status)) ?>
                            </span>
                        </td>

                        <td class="subscription-actions">

                            <!-- Update status -->
                            <form method="POST">

                                <input type="hidden"
                                       name="csrf_token"
                                       value="<?= e(csrf_token()) ?>">

                                <input type="hidden"
                                       name="subscription_id"
                                       value="<?= e($subscription['subscription_id']) ?>">

                                <input type="hidden"
                                       name="action"
                                       value="update_status">

                                <select name="status" required>

                                    <option value="pending"
                                        <?= $status === 'pending' ? 'selected' : '' ?>>
                                        Pending
                                    </option>

                                    <option value="active"
                                        <?= $status === 'active' ? 'selected' : '' ?>>
                                        Active
                                    </option>

                                    <option value="expired"
                                        <?= $status === 'expired' ? 'selected' : '' ?>>
                                        Expired
                                    </option>

                                    <option value="cancelled"
                                        <?= $status === 'cancelled' ? 'selected' : '' ?>>
                                        Cancelled
                                    </option>

                                </select>

                                <button type="submit" class="update-btn">
                                    Update
                                </button>

                            </form>

                            <!-- Delete subscription -->
                            <form method="POST"
                                  onsubmit="return confirm('Are you sure you want to delete this subscription?');">

                                <input type="hidden"
                                       name="csrf_token"
                                       value="<?= e(csrf_token()) ?>">

                                <input type="hidden"
                                       name="subscription_id"
                                       value="<?= e($subscription['subscription_id']) ?>">

                                <input type="hidden"
                                       name="action"
                                       value="delete">

                                <button type="submit" class="delete-btn">
                                    Delete
                                </button>

                            </form>

                        </td>

                    </tr>

                <?php endforeach; ?>

            <?php else: ?>

                <tr>
                    <td colspan="9">No subscriptions found.</td>
                </tr>

            <?php endif; ?>

            </tbody>

        </table>

    </div>

</div>

</body>
</html>
