```php
<?php
session_start();

require_once "backend/db.php";

// Only admin can delete students
if (!isset($_SESSION["user_id"]) || $_SESSION["role"] !== "admin") {
    header("Location: login.html");
    exit();
}

// Check security token
if (
    $_SERVER["REQUEST_METHOD"] !== "POST" ||
    !isset($_POST["csrf_token"]) ||
    !isset($_SESSION["csrf_token"]) ||
    !hash_equals($_SESSION["csrf_token"], $_POST["csrf_token"])
) {
    die("Invalid request.");
}

$id = $_POST["id"] ?? "";

if (!filter_var($id, FILTER_VALIDATE_INT)) {
    die("Invalid student ID.");
}

// Delete only student accounts
$stmt = $conn->prepare(
    "DELETE FROM users
     WHERE user_id = :id AND role = 'student'"
);

$stmt->execute(["id" => $id]);

header("Location: admin_students.php");
exit();
?>
```