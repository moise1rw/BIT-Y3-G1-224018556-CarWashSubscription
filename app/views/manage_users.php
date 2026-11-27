
<?php
require_once __DIR__ . '/../../config/security.php';
require_once __DIR__ . '/../../config/database.php';

// Admin access only
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: /CarWashSubscription/app/views/login.php");
    exit;
}

$database = new Database();
$db = $database->connect();

$message = "";
$error = "";

// Handle update and delete
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    if (!verify_csrf_token($_POST['csrf_token'] ?? '')) {
        $error = "Invalid security token. Refresh the page.";
    } else {

        $action = $_POST['action'] ?? '';
        $user_id = filter_input(INPUT_POST, 'user_id', FILTER_VALIDATE_INT);

        if (!$user_id || $user_id < 1) {
            $error = "Invalid customer ID.";
        } else {

            // Update customer
            if ($action === 'update') {

                $username = trim($_POST['username'] ?? '');
                $email = trim($_POST['email'] ?? '');

                if ($username === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
                    $error = "Enter a valid username and email.";
                } else {
                    try {
                        $sql = "UPDATE users
                                SET username = :username, email = :email
                                WHERE user_id = :id AND role = 'customer'";

                        $stmt = $db->prepare($sql);
                        $stmt->execute([
                            ':username' => $username,
                            ':email' => $email,
                            ':id' => $user_id
                        ]);

                        $message = "Customer details updated successfully.";

                    } catch (PDOException $e) {
                        $error = "Email may already be registered. Please try another.";
                    }
                }
            }

            // Delete customer
            elseif ($action === 'delete') {

                try {
                    $sql = "DELETE FROM users
                            WHERE user_id = :id AND role = 'customer'";

                    $stmt = $db->prepare($sql);
                    $stmt->execute([':id' => $user_id]);

                    if ($stmt->rowCount() > 0) {
                        $message = "Customer deleted successfully.";
                    } else {
                        $error = "Customer not found.";
                    }

                } catch (PDOException $e) {
                    $error = "Unable to delete this customer.";
                }

            } else {
                $error = "Invalid action.";
            }
        }
    }
}

// Search customers
$search = trim($_GET['search'] ?? '');

$sql = "SELECT user_id, username, email, created_at
        FROM users
        WHERE role = 'customer'";

$params = [];

if ($search !== '') {
    $sql .= " AND (username LIKE :search OR email LIKE :search)";
    $params[':search'] = '%' . $search . '%';
}

$sql .= " ORDER BY user_id ASC";

$stmt = $db->prepare($sql);
$stmt->execute($params);
$customers = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<?php require_once __DIR__ . '/partials/header.php'; ?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Manage Customers</title>

    <link rel="stylesheet"
          href="/CarWashSubscription/public/css/style.css">
</head>

<body>

<div class="admin-table-page">

    <h1>Manage Customers</h1>

    <?php if ($message): ?>
        <div class="message"><?= e($message) ?></div>
    <?php endif; ?>

    <?php if ($error): ?>
        <div class="error"><?= e($error) ?></div>
    <?php endif; ?>

    <!-- Search -->
    <form method="GET" class="customer-search">
        <input
            type="text"
            name="search"
            placeholder="Search by username or email..."
            value="<?= e($search) ?>"
        >

        <button type="submit">Search</button>

        <a href="manage_users.php" class="btn">Clear</a>
    </form>

    <div class="table-container">

        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Username</th>
                    <th>Email</th>
                    <th>Registration Date</th>
                    <th>Actions</th>
                </tr>
            </thead>

            <tbody>

            <?php if (count($customers) > 0): ?>

                <?php foreach ($customers as $customer): ?>

                    <tr>
                        <td><?= e($customer['user_id']) ?></td>

                        <td>
                            <form method="POST" class="customer-edit-form">

                                <input type="hidden"
                                       name="csrf_token"
                                       value="<?= e(csrf_token()) ?>">

                                <input type="hidden"
                                       name="user_id"
                                       value="<?= e($customer['user_id']) ?>">

                                <input type="hidden"
                                       name="action"
                                       value="update">

                                <input type="text"
                                       name="username"
                                       value="<?= e($customer['username']) ?>"
                                       required>

                        </td>

                        <td>
                                <input type="email"
                                       name="email"
                                       value="<?= e($customer['email']) ?>"
                                       required>
                        </td>

                        <td><?= e($customer['created_at']) ?></td>

                        <td class="customer-actions">

                                <button type="submit" class="update-btn">
                                    Save
                                </button>

                            </form>

                            <form method="POST"
                                  onsubmit="return confirm('Delete this customer and their related records?');">

                                <input type="hidden"
                                       name="csrf_token"
                                       value="<?= e(csrf_token()) ?>">

                                <input type="hidden"
                                       name="user_id"
                                       value="<?= e($customer['user_id']) ?>">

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
                    <td colspan="5">No customers found.</td>
                </tr>

            <?php endif; ?>

            </tbody>
        </table>

    </div>

 

</div>
    <script src="/CarWashSubscription/public/js/customers.js"></script>            
</body>
</html>
