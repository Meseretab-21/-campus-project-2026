<?php
session_start();
if (empty($_SESSION["csrf_token"])) {
    $_SESSION["csrf_token"] = bin2hex(random_bytes(32));
}

require_once "backend/db.php";

// Check admin access
if (!isset($_SESSION["user_id"]) || $_SESSION["role"] !== "admin") {
    header("Location: login.html");
    exit();
}

$message = "";

// Add a new service
if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $service_name = trim($_POST["service_name"] ?? "");
    $description = trim($_POST["description"] ?? "");

    if ($service_name === "") {
        $message = "Please enter the service name.";
    } else {
        $stmt = $conn->prepare(
            "INSERT INTO services (service_name, description)
             VALUES (:service_name, :description)"
        );

        $stmt->execute([
            "service_name" => $service_name,
            "description" => $description
        ]);

        $message = "Service added successfully!";
    }
}

// Get all services
$stmt = $conn->query(
    "SELECT * FROM services ORDER BY service_id DESC"
);

$services = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Manage Services</title>

    <link rel="stylesheet" href="style.css">
</head>

<body>

<header>
    <h2>Campus Service Management</h2>

    <nav>
        <a href="admin_dashboard.php">Dashboard</a>
        <a href="admin_students.php">Manage Students</a>
        <a href="admin_services.php">Manage Services</a>
        <a href="backend/logout.php">Logout</a>
    </nav>
</header>

<main class="students-container">

    <h1>Manage Campus Services</h1>

    <?php if ($message !== ""): ?>
        <p><?php echo htmlspecialchars($message); ?></p>
    <?php endif; ?>

    <h2>Add New Service</h2>

    <form method="POST">

        <label>Service Name</label>

        <input
            type="text"
            name="service_name"
            placeholder="Enter service name"
            required
        >

        <br><br>

        <label>Description</label>

        <textarea
            name="description"
            placeholder="Enter service description"
        ></textarea>

        <br><br>

        <button type="submit">Add Service</button>

    </form>

    <hr>

    <h2>Available Campus Services</h2>

    <h3>Total Services: <?php echo count($services); ?></h3>

    <table class="students-table">

        <tr>
            <th>ID</th>
            <th>Service Name</th>
            <th>Description</th>
            <th>Actions</th>
        </tr>

        <?php if (count($services) > 0): ?>

            <?php foreach ($services as $service): ?>

                <tr>

                    <td>
                        <?php echo htmlspecialchars($service["service_id"]); ?>
                    </td>

                    <td>
                        <?php echo htmlspecialchars($service["service_name"]); ?>
                    </td>

                    <td>
                        <?php echo htmlspecialchars($service["description"] ?? ""); ?>
                        
                       <td>
    <a href="edit_service.php?id=<?php echo $service['service_id']; ?>"
       class="edit-btn">Edit</a>

    <form action="delete_service.php" method="POST"
          style="display:inline;"
          onsubmit="return confirm('Are you sure you want to delete this service?');">

        <input type="hidden" name="id"
               value="<?php echo $service['service_id']; ?>">

        <input type="hidden" name="csrf_token"
               value="<?php echo htmlspecialchars($_SESSION['csrf_token']); ?>">

        <button type="submit" class="delete-btn">Delete</button>
    </form>
</td>
                    

                </tr>

            <?php endforeach; ?>

        <?php else: ?>

            <tr>
                <td colspan="3">No services available.</td>
            </tr>

        <?php endif; ?>

    </table>

</main>

</body>
</html>