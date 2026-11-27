
<?php
header('Content-Type: application/json; charset=utf-8');

require_once __DIR__ . '/../config/database.php';

try {
    $database = new Database();
    $conn = $database->connect();

    $search = trim($_GET['q'] ?? '');

    $sql = "SELECT plan_id, name, price, washes_per_month
            FROM plans
            WHERE name LIKE :search
            ORDER BY price ASC
            LIMIT 10";

    $stmt = $conn->prepare($sql);
    $stmt->execute([
        ':search' => '%' . $search . '%'
    ]);

    $plans = $stmt->fetchAll(PDO::FETCH_ASSOC);

    echo json_encode([
        'success' => true,
        'data' => $plans
    ]);

} catch (Exception $e) {
    http_response_code(500);

    echo json_encode([
        'success' => false,
        'message' => 'Unable to retrieve plans.'
    ]);
}
?>
