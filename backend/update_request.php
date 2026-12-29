<?php
session_start();

require_once "db.php";

// Check admin login
if (!isset($_SESSION["user_id"]) || $_SESSION["role"] !== "admin") {
    header("Location: ../login.html");
    exit();
}

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    die("Invalid request.");
}

$request_id = $_POST["request_id"] ?? "";
$status = $_POST["status"] ?? "";

if (!filter_var($request_id, FILTER_VALIDATE_INT) ||
    !in_array($status, ["Approved", "Rejected"], true)) {
    die("Invalid request information.");
}

try {

    // Get the student ID
    $stmt = $conn->prepare(
        "SELECT user_id FROM service_requests
         WHERE request_id = :request_id"
    );

    $stmt->execute([
        "request_id" => $request_id
    ]);

    $request = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$request) {
        die("Request not found.");
    }

    $student_id = $request["user_id"];

    // Update request status
    $stmt = $conn->prepare(
        "UPDATE service_requests
         SET status = :status
         WHERE request_id = :request_id"
    );

    $stmt->execute([
        "status" => $status,
        "request_id" => $request_id
    ]);

    // Create notification
    $message = "Your service request has been " . $status . ".";

    $stmt = $conn->prepare(
        "INSERT INTO notifications
         (user_id, request_id, message)
         VALUES (:user_id, :request_id, :message)"
    );

    $stmt->execute([
        "user_id" => $student_id,
        "request_id" => $request_id,
        "message" => $message
    ]);

    header("Location: ../admin_dashboard.php");
    exit();

} catch (PDOException $e) {
    die("Error: " . $e->getMessage());
}
?>