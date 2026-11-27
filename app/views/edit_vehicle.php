
<?php
require_once __DIR__ . '/../../config/security.php';
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../models/Vehicle.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: /CarWashSubscription/app/views/login.php");
    exit;
}

$vehicle_id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

if (!$vehicle_id) {
    exit("Invalid vehicle.");
}

$database = new Database();
$db = $database->connect();

$vehicleModel = new Vehicle($db);

// Get only this customer's vehicle
$stmt = $db->prepare(
    "SELECT * FROM vehicles
     WHERE vehicle_id = :id AND user_id = :user_id"
);
$stmt->execute([
    ':id' => $vehicle_id,
    ':user_id' => $_SESSION['user_id']
]);

$vehicle = $stmt->fetch();

if (!$vehicle) {
    exit("Vehicle not found.");
}

$message = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    if (!verify_csrf_token($_POST['csrf_token'] ?? null)) {
        die("Invalid security token.");
    }

    $plate_no = strtoupper(trim($_POST['plate_no'] ?? ''));
    $model = trim($_POST['model'] ?? '');

    if ($plate_no === '' || $model === '') {
        $message = "Please fill in all fields.";
    } else {
        try {
            $vehicleModel->update(
                $vehicle_id,
                $_SESSION['user_id'],
                $plate_no,
                $model
            );

            header("Location: vehicles.php");
            exit;

        } catch (PDOException $e) {
            $message = "Unable to update. Check whether the plate number is already registered.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Update Vehicle</title>
    <link rel="stylesheet" href="/CarWashSubscription/public/css/style.css">
</head>
<body>

<div class="auth-container">

    <h1>Car Wash Subscription</h1>
    <h2>Update Vehicle</h2>

    <?php if ($message !== ''): ?>
        <p class="message"><?= e($message) ?></p>
    <?php endif; ?>

    <form method="POST">

        <input type="hidden" name="csrf_token"
               value="<?= e(csrf_token()) ?>">

        <label>Plate Number</label>
        <input type="text" name="plate_no"
               value="<?= e($vehicle['plate_no']) ?>" required>

        <label>Vehicle Model</label>
        <input type="text" name="model"
               value="<?= e($vehicle['model']) ?>" required>

        <button type="submit">Save Changes</button>

    </form>

    <p><a href="vehicles.php">Back to Vehicles</a></p>

</div>

</body>
</html>
