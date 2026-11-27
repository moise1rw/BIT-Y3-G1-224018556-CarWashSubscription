
<?php
require_once __DIR__ . '/../../config/security.php';
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../models/Vehicle.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: /CarWashSubscription/app/views/login.php");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    exit("Method not allowed.");
}

if (!verify_csrf_token($_POST['csrf_token'] ?? null)) {
    http_response_code(403);
    exit("Invalid security token.");
}

$vehicle_id = filter_input(INPUT_POST, 'vehicle_id', FILTER_VALIDATE_INT);

if (!$vehicle_id) {
    exit("Invalid vehicle.");
}

$database = new Database();
$db = $database->connect();

$vehicleModel = new Vehicle($db);

$vehicleModel->delete($vehicle_id, $_SESSION['user_id']);

header("Location: vehicles.php");
exit;
?>
