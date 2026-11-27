
<?php
require_once __DIR__ . '/../../../config/security.php';

$currentPage = basename($_SERVER['PHP_SELF']);

$isLoggedIn = isset($_SESSION['user_id']);
$isAdmin = $isLoggedIn && ($_SESSION['role'] === 'admin');
?>

<header class="site-header">
    <div class="nav-container">

        <a href="/CarWashSubscription/public/index.php"
           class="brand">
            <span>CAR WASH</span>
            <small>SUBSCRIPTION</small>
        </a>

        <nav class="main-nav">

            <a href="/CarWashSubscription/public/index.php"
               class="<?= $currentPage === 'index.php' ? 'active' : '' ?>">
                Home
            </a>

            <?php if ($isLoggedIn && !$isAdmin): ?>

                <a href="/CarWashSubscription/public/dashboard.php">
                    Dashboard
                </a>

                <a href="/CarWashSubscription/app/views/vehicles.php">
                    Vehicles
                </a>

                <a href="/CarWashSubscription/app/views/plans.php">
                    Plans
                </a>

                <a href="/CarWashSubscription/app/views/my_subscriptions.php">
                    My Subscriptions
                </a>

            <?php elseif ($isAdmin): ?>

                <a href="/CarWashSubscription/public/admin.php">
                    Dashboard
                </a>

                <a href="/CarWashSubscription/app/views/manage_users.php">
                    Customers
                </a>

                <a href="/CarWashSubscription/app/views/manage_plans.php">
                    Manage Plans
                </a>

                <a href="/CarWashSubscription/public/admin_subscriptions.php">
                    Subscriptions
                </a>

            <?php endif; ?>

            <?php if ($isLoggedIn): ?>

                <form method="POST"
                      action="/CarWashSubscription/public/logout.php"
                      class="nav-logout">

                    <input type="hidden"
                           name="csrf_token"
                           value="<?= e(csrf_token()) ?>">

                    <button type="submit">Logout</button>
                </form>

            <?php else: ?>

                <a href="/CarWashSubscription/app/views/login.php">
                    Login
                </a>

                <a href="/CarWashSubscription/app/views/register.php"
                   class="nav-register">
                    Register
                </a>

            <?php endif; ?>

        </nav>

    </div>
</header>
