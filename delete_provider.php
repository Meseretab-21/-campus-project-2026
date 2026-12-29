
<?php
session_start();

require_once "backend/db.php";

// Check admin access
if (!isset($_SESSION["user_id"]) || $_SESSION["role"] !== "admin") {
    header("Location: login.html");
    exit();
}

// Verify POST request and security token
if (
    $_SERVER["REQUEST_METHOD"] !== "POST" ||
    !isset($_POST["csrf_token"], $_SESSION["csrf_token"]) ||
    !hash_equals($_SESSION["csrf_token"], $_POST["csrf_token"])
) {
    die("Invalid request.");
}

// Get provider ID
$id = $_POST["id"] ?? "";

if (!filter_var($id, FILTER_VALIDATE_INT)) {
    die("Invalid provider ID.");
}

try {
    // Delete only provider accounts
    $stmt = $conn->prepare(
        "DELETE FROM users
         WHERE user_id = :id AND role = 'provider'"
    );

    $stmt->execute(["id" => $id]);

    header("Location: admin_providers.php");
    exit();

} catch (PDOException $e) {
    die("This provider cannot be deleted because related records may exist.");
}
?>
