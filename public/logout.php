<?php

require_once __DIR__ . '/../config/security.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    exit("Method not allowed.");
}

if (!verify_csrf_token($_POST['csrf_token'] ?? null)) {
    http_response_code(403);
    exit("Invalid security token.");
}

$_SESSION = [];

session_destroy();

header("Location: /CarWashSubscription/app/views/login.php");
exit;