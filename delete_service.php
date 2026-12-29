```php
<?php
session_start();

require_once "backend/db.php";

// Only admin can delete services
if (!isset($_SESSION["user_id"]) || $_SESSION["role"] !== "admin") {
    header("Location: login.html");
    exit();
}

// Check POST request and security token
if (
    $_SERVER["REQUEST_METHOD"] !== "POST" ||
    !isset($_POST["csrf_token"], $_SESSION["csrf_token"]) ||
    !hash_equals($_SESSION["csrf_token"], $_POST["csrf_token"])
) {
    die("Invalid request.");
}

// Get service ID
$id = $_POST["id"] ?? "";

if (!filter_var($id, FILTER_VALIDATE_INT)) {
    die("Invalid service ID.");
}

try {
    // Delete service
    $stmt = $conn->prepare(
        "DELETE FROM services WHERE service_id = :id"
    );

    $stmt->execute(["id" => $id]);

    header("Location: admin_services.php");
    exit();

} catch (PDOException $e) {
    die("This service cannot be deleted because it may be used by student requests.");
}
?>
```