```php
<?php
session_start();

require_once "backend/db.php";

// Check admin access
if (!isset($_SESSION["user_id"]) || $_SESSION["role"] !== "admin") {
    header("Location: login.html");
    exit();
}

// Get service ID
$id = $_GET["id"] ?? "";

if (!filter_var($id, FILTER_VALIDATE_INT)) {
    die("Invalid service ID.");
}

// Get service information
$stmt = $conn->prepare(
    "SELECT * FROM services WHERE service_id = :id"
);

$stmt->execute(["id" => $id]);
$service = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$service) {
    die("Service not found.");
}

$error = "";

// Update service
if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $service_name = trim($_POST["service_name"] ?? "");
    $description = trim($_POST["description"] ?? "");

    if ($service_name === "") {
        $error = "Please enter a service name.";
    } else {

        $stmt = $conn->prepare(
            "UPDATE services
             SET service_name = :service_name,
                 description = :description
             WHERE service_id = :id"
        );

        $stmt->execute([
            "service_name" => $service_name,
            "description" => $description,
            "id" => $id
        ]);

        header("Location: admin_services.php");
        exit();
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Edit Service</title>

    <link rel="stylesheet" href="css/style.css">
</head>

<body>

<main class="services-container">

    <h1>Edit Campus Service</h1>

    <?php if ($error !== ""): ?>
        <p style="color:red;">
            <?php echo htmlspecialchars($error); ?>
        </p>
    <?php endif; ?>

    <form method="POST">

        <label>Service Name</label>

        <input
            type="text"
            name="service_name"
            value="<?php echo htmlspecialchars($service["service_name"]); ?>"
            required
        >

        <label>Description</label>

        <textarea name="description"><?php
            echo htmlspecialchars($service["description"] ?? "");
        ?></textarea>

        <button type="submit">Update Service</button>

    </form>

    <br>

    <a href="admin_services.php">Back to Services</a>

</main>

</body>
</html>
```