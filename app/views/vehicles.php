<?php
    require_once __DIR__ . '/../../config/security.php';
    require_once __DIR__ . '/../../config/database.php';
    require_once __DIR__ . '/../models/Vehicle.php';

    if (!isset($_SESSION['user_id'])) {
        header("Location: /CarWashSubscription/app/views/login.php");
        exit;
    }

    $database = new Database();
    $db = $database->connect();

    $vehicleModel = new Vehicle($db);
    $message = "";

    // ADD VEHICLE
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
                if ($vehicleModel->create(
                    $_SESSION['user_id'],
                    $plate_no,
                    $model
                )) {
                    $message = "Vehicle added successfully!";
                }
            } catch (PDOException $e) {
                $message = "Unable to add vehicle. Plate number may already exist.";
            }
        }
    }

    // GET VEHICLES
    $vehicles = $vehicleModel->getByUser($_SESSION['user_id']);
    ?>

    <!DOCTYPE html>
    <html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">

        <title>My Garage | ShineWash</title>

        <link rel="stylesheet"
        href="/CarWashSubscription/public/css/style.css">

        <style>
            body {
                background: #f3f6fb;
            }

            .garage-container {
                max-width: 1250px;
                margin: 40px auto;
                padding: 20px;
            }

            .garage-heading {
                margin-bottom: 30px;
            }

            .garage-heading span {
                color: #079fe3;
                font-size: 13px;
                font-weight: bold;
                letter-spacing: 2px;
            }

            .garage-heading h1 {
                color: #071629;
                font-size: 32px;
                margin: 10px 0;
            }

            .garage-heading p {
                color: #718096;
            }

            .garage-layout {
                display: grid;
                grid-template-columns: 330px 1fr;
                gap: 30px;
                align-items: start;
            }

            /* ADD VEHICLE FORM */

            .add-vehicle-panel {
                background: white;
                padding: 28px;
                border-radius: 12px;
                box-shadow: 0 5px 20px rgba(0,0,0,.05);
            }

            .add-vehicle-panel h2 {
                color: #071629;
                margin-top: 0;
            }

            .add-vehicle-panel label {
                display: block;
                margin: 18px 0 8px;
                font-weight: 600;
                color: #344054;
            }

            .add-vehicle-panel input {
                width: 100%;
                padding: 13px;
                border: 1px solid #dce3ec;
                border-radius: 7px;
                outline: none;
            }

            .add-vehicle-panel input:focus {
                border-color: #079fe3;
            }

            .add-vehicle-panel button {
                width: 100%;
                margin-top: 22px;
                padding: 14px;
                border: none;
                border-radius: 7px;
                background: #079fe3;
                color: white;
                font-weight: bold;
                cursor: pointer;
            }

            .add-vehicle-panel button:hover {
                background: #087db7;
            }

            .garage-message {
                background: #e4f5ff;
                padding: 12px;
                border-radius: 7px;
                margin-bottom: 20px;
                color: #075985;
            }

            /* VEHICLE LIST */

            .vehicle-list-heading {
                display: flex;
                justify-content: space-between;
                align-items: center;
                margin-bottom: 20px;
                gap: 10px;
            }

            .vehicle-list-heading h2 {
                color: #071629;
            }

            .vehicle-count {
                background: #dff3ff;
                color: #087db7;
                padding: 8px 13px;
                border-radius: 20px;
                font-size: 13px;
                font-weight: bold;
            }

            .garage-grid {
                display: grid;
                grid-template-columns: repeat(2, minmax(0, 1fr));
                gap: 22px;
            }

            .garage-card {
                background: white;
                border-radius: 12px;
                overflow: hidden;
                box-shadow: 0 5px 20px rgba(0,0,0,.06);
                transition: .3s;
            }

            .garage-card:hover {
                transform: translateY(-5px);
            }

            .car-image {
                height: 170px;
                position: relative;
                background: #eaf0f6;
            }

            .car-image img {
                width: 100%;
                height: 100%;
                object-fit: cover;
            }

            .registered-label {
                position: absolute;
                top: 12px;
                right: 12px;
                background: #079fe3;
                color: white;
                padding: 7px 12px;
                border-radius: 20px;
                font-size: 10px;
                font-weight: bold;
            }

            .car-details {
                padding: 20px;
            }

            .car-details h3 {
                color: #071629;
                font-size: 19px;
                margin: 0 0 13px;
            }

            .plate-display {
                display: inline-block;
                padding: 8px 12px;
                border: 2px solid #071629;
                border-radius: 5px;
                font-weight: bold;
                letter-spacing: 1px;
                color: #071629;
            }

            .car-actions {
                display: flex;
                gap: 10px;
                margin-top: 20px;
            }

            .edit-btn,
            .delete-btn {
                flex: 1;
                padding: 10px;
                text-align: center;
                border-radius: 6px;
                text-decoration: none;
                font-weight: bold;
                font-size: 13px;
                cursor: pointer;
            }

            .edit-btn {
                background: #e0f2fe;
                color: #0369a1;
            }

            .delete-btn {
                background: #fee2e2;
                color: #dc2626;
                border: none;
            }

            .empty-garage {
                background: white;
                padding: 45px 20px;
                text-align: center;
                border-radius: 12px;
                grid-column: 1 / -1;
            }

            .empty-garage h3 {
                color: #071629;
            }

            .empty-garage p {
                color: #718096;
            }

            .back-dashboard {
                display: inline-block;
                margin-top: 30px;
                color: #079fe3;
                text-decoration: none;
                font-weight: bold;
            }

            @media(max-width: 900px) {
                .garage-layout {
                    grid-template-columns: 1fr;
                }
            }

            @media(max-width: 550px) {
                .garage-grid {
                    grid-template-columns: 1fr;
                }

                .garage-heading h1 {
                    font-size: 26px;
                }
            }
        </style>
    </head>

    <body>

    <?php require_once __DIR__ . '/../../app/views/partials/header.php'; ?>

    <div class="garage-container">

        <div class="garage-heading">
            <span>SHINEWASH GARAGE</span>
            <h1>My Vehicles</h1>
            <p>Manage and organize all your registered vehicles.</p>
        </div>

        <?php if ($message !== ''): ?>
            <div class="garage-message">
                <?= e($message) ?>
            </div>
        <?php endif; ?>

        <div class="garage-layout">

            <!-- LEFT: ADD VEHICLE -->

            <div class="add-vehicle-panel">

                <h2>+ Add Vehicle</h2>

                <p>Register a new vehicle in your account.</p>

                <form method="POST">

                    <input type="hidden" name="csrf_token"
                        value="<?= e(csrf_token()) ?>">

                    <label>Plate Number</label>

                    <input type="text"
                        name="plate_no"
                        placeholder="e.g. RAA123A"
                        required>

                    <label>Vehicle Model</label>

                    <input type="text"
                        name="model"
                        placeholder="e.g. Toyota Corolla"
                        required>

                    <button type="submit">
                        Register Vehicle
                    </button>

                </form>

            </div>

            <!-- RIGHT: REGISTERED VEHICLES -->

            <div class="registered-vehicles">

                <div class="vehicle-list-heading">

                    <h2>My Garage</h2>

                    <span class="vehicle-count">
                        <?= count($vehicles) ?> Vehicles
                    </span>

                </div>

                <div class="garage-grid">

                    <?php if (!empty($vehicles)): ?>

                        <?php foreach ($vehicles as $vehicle): ?>

                            <div class="garage-card">

                                <div class="car-image">

                                    <img
                                        src="https://images.unsplash.com/photo-1492144534655-ae79c964c9d7?auto=format&fit=crop&w=800&q=85"
                                        alt="Vehicle image">

                                    <span class="registered-label">
                                        REGISTERED
                                    </span>

                                </div>

                                <div class="car-details">

                                    <h3>
                                        <?= e($vehicle['model']) ?>
                                    </h3>

                                    <div class="plate-display">
                                        <?= e($vehicle['plate_no']) ?>
                                    </div>

                                    <div class="car-actions">

                                        <a class="edit-btn"
                                        href="edit_vehicle.php?id=<?= (int)$vehicle['vehicle_id'] ?>">
                                            Edit
                                        </a>

                                        <form method="POST"
                                            action="delete_vehicle.php"
                                            onsubmit="return confirm('Are you sure you want to delete this vehicle?');"
                                            style="flex:1;">

                                            <input type="hidden"
                                                name="csrf_token"
                                                value="<?= e(csrf_token()) ?>">

                                            <input type="hidden"
                                                name="vehicle_id"
                                                value="<?= (int)$vehicle['vehicle_id'] ?>">

                                            <button type="submit"
                                                    class="delete-btn"
                                                    style="width:100%;">
                                                Delete
                                            </button>

                                        </form>

                                    </div>

                                </div>

                            </div>

                        <?php endforeach; ?>

                    <?php else: ?>

                        <div class="empty-garage">

                            <h3>Your Garage Is Empty</h3>

                            <p>Register your first vehicle using the form on the left.</p>

                        </div>

                    <?php endif; ?>

                </div>

            </div>

        </div>

        

    </div>

    </body>
    </html>