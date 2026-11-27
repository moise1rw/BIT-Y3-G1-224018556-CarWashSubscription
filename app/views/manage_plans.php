
<?php
require_once __DIR__ . '/../../config/security.php';
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../models/Plan.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: /CarWashSubscription/app/views/login.php");
    exit;
}

$database = new Database();
$db = $database->connect();

$planModel = new Plan($db);
$message = "";

// Handle form submissions
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    if (!verify_csrf_token($_POST['csrf_token'] ?? null)) {
        http_response_code(403);
        exit("Invalid security token.");
    }

    $action = $_POST['action'] ?? '';

    if ($action === 'create' || $action === 'update') {

        $name = trim($_POST['name'] ?? '');
        $price = $_POST['price'] ?? '';
        $washes = $_POST['washes_per_month'] ?? '';

        if (
            $name === '' ||
            !is_numeric($price) ||
            $price < 0 ||
            filter_var($washes, FILTER_VALIDATE_INT) === false ||
            (int)$washes < 1
        ) {
            $message = "Enter valid plan details.";
        } else {
            try {
                if ($action === 'create') {
                    $planModel->create($name, $price, (int)$washes);
                    $message = "Plan added successfully!";
                } else {
                    $id = filter_input(INPUT_POST, 'plan_id', FILTER_VALIDATE_INT);

                    if (!$id || !$planModel->getById($id)) {
                        $message = "Plan not found.";
                    } else {
                        $planModel->update($id, $name, $price, (int)$washes);
                        header("Location: manage_plans.php");
                        exit;
                    }
                }
            } catch (PDOException $e) {
                $message = "Unable to save the plan.";
            }
        }
    }

    if ($action === 'delete') {
        $id = filter_input(INPUT_POST, 'plan_id', FILTER_VALIDATE_INT);

        if (!$id) {
            $message = "Invalid plan.";
        } else {
            try {
                if ($planModel->delete($id)) {
                    $message = "Plan deleted successfully!";
                }
            } catch (PDOException $e) {
                $message = "This plan is already used by subscriptions and cannot be deleted.";
            }
        }
    }
}

$edit_id = filter_input(INPUT_GET, 'edit', FILTER_VALIDATE_INT);
$editPlan = $edit_id ? $planModel->getById($edit_id) : null;

$plans = $planModel->getAll();
?>
<?php require_once __DIR__ . '/partials/header.php'; ?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Plans</title>
    <link rel="stylesheet" href="/CarWashSubscription/public/css/style.css">
</head>
<body>

<div class="auth-container">

    <h1>Car Wash Subscription</h1>
    <h2>Manage Subscription Plans</h2>

    <?php if ($message !== ''): ?>
        <p class="message"><?= e($message) ?></p>
    <?php endif; ?>

    <h3><?= $editPlan ? 'Update Plan' : 'Add New Plan' ?></h3>

    <form method="POST">

        <input type="hidden" name="csrf_token"
               value="<?= e(csrf_token()) ?>">

        <input type="hidden" name="action"
               value="<?= $editPlan ? 'update' : 'create' ?>">

        <?php if ($editPlan): ?>
            <input type="hidden" name="plan_id"
                   value="<?= (int)$editPlan['plan_id'] ?>">
        <?php endif; ?>

        <label>Plan Name</label>
        <input type="text" name="name"
               value="<?= e($editPlan['name'] ?? '') ?>" required>

        <label>Price (RWF)</label>
        <input type="number" name="price" min="0" step="0.01"
               value="<?= e($editPlan['price'] ?? '') ?>" required>

        <label>Washes Per Month</label>
        <input type="number" name="washes_per_month" min="1"
               value="<?= e($editPlan['washes_per_month'] ?? '') ?>" required>

        <button type="submit">
            <?= $editPlan ? 'Save Changes' : 'Add Plan' ?>
        </button>

    </form>

    <?php if ($editPlan): ?>
        <p><a href="manage_plans.php">Cancel Editing</a></p>
    <?php endif; ?>

    <hr style="margin:25px 0;">

    <h3>Existing Plans</h3>

    <?php foreach ($plans as $plan): ?>

        <div class="message">

            <h3><?= e($plan['name']) ?></h3>

            <p>Price: <?= number_format((float)$plan['price'], 0) ?> RWF</p>

            <p>Washes: <?= (int)$plan['washes_per_month'] ?> per month</p>

            <p>
                <a href="manage_plans.php?edit=<?= (int)$plan['plan_id'] ?>">
                    Edit
                </a>
            </p>

            <form method="POST"
                  onsubmit="return confirm('Delete this plan?');">

                <input type="hidden" name="csrf_token"
                       value="<?= e(csrf_token()) ?>">

                <input type="hidden" name="action" value="delete">

                <input type="hidden" name="plan_id"
                       value="<?= (int)$plan['plan_id'] ?>">

                <button type="submit">Delete Plan</button>

            </form>

        </div>

    <?php endforeach; ?>


</div>

</body>
</html>
