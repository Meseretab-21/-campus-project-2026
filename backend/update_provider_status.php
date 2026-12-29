<?php
session_start();

require_once "db.php";

// Check provider login
if (!isset($_SESSION["user_id"]) || $_SESSION["role"] !== "provider") {
    header("Location: ../login.html");
    exit();
}

// Accept POST requests only
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: ../provider_dashboard.php");
    exit();
}

$request_id = $_POST["request_id"] ?? "";
$provider_status = $_POST["provider_status"] ?? "";

// Check valid information
if (
    !filter_var($request_id, FILTER_VALIDATE_INT) ||
    !in_array($provider_status, ["Assigned", "In Progress", "Completed"], true)
) {
    die("Invalid request information.");
}

// Update only requests assigned to this provider
$stmt = $conn->prepare(
    "UPDATE service_requests
     SET provider_status = :provider_status
     WHERE request_id = :request_id
     AND provider_id = :provider_id"
);

$stmt->execute([
    "provider_status" => $provider_status,
    "request_id" => $request_id,
    "provider_id" => $_SESSION["user_id"]
]);

header("Location: ../provider_dashboard.php?updated=1");
exit();
?>