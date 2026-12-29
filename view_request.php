
<?php
session_start();

require_once "backend/db.php";

// Check admin access
if (!isset($_SESSION["user_id"]) || $_SESSION["role"] !== "admin") {
    header("Location: login.html");
    exit();
}

// Get request ID
$id = $_GET["id"] ?? "";

if (!filter_var($id, FILTER_VALIDATE_INT)) {
    die("Invalid request ID.");
}

// Get request details
$stmt = $conn->prepare(
    "SELECT
        sr.request_id,
        sr.description,
        sr.status,
        sr.request_date,
        u.full_name,
        u.email,
        s.service_name
     FROM service_requests sr
     JOIN users u ON sr.user_id = u.user_id
     JOIN services s ON sr.service_id = s.service_id
     WHERE sr.request_id = :id"
);

$stmt->execute(["id" => $id]);

$request = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$request) {
    die("Service request not found.");
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>View Request Details</title>

    <link rel="stylesheet" href="style.css">
</head>

<body>

<header>
    <h2>Campus Service Management</h2>

    <nav>
        <a href="admin_dashboard.php">Dashboard</a>
        <a href="admin_students.php">Manage Students</a>
        <a href="admin_services.php">Manage Services</a>
        <a href="admin_providers.php">Manage Providers</a>
        <a href="backend/logout.php">Logout</a>
    </nav>
</header>

<main class="request-details-container">

    <h1>Student Request Details</h1>

    <div class="request-details">

        <p>
            <strong>Request ID:</strong>
            <?php echo htmlspecialchars($request["request_id"]); ?>
        </p>

        <p>
            <strong>Student Name:</strong>
            <?php echo htmlspecialchars($request["full_name"]); ?>
        </p>

        <p>
            <strong>Student Email:</strong>
            <?php echo htmlspecialchars($request["email"]); ?>
        </p>

        <p>
            <strong>Service Name:</strong>
            <?php echo htmlspecialchars($request["service_name"]); ?>
        </p>

        <p>
            <strong>Description:</strong>
            <?php echo nl2br(htmlspecialchars($request["description"])); ?>
        </p>

        <p>
            <strong>Request Date:</strong>
            <?php echo htmlspecialchars($request["request_date"]); ?>
        </p>

     <p>
    <strong>Status:</strong>
    <span class="status-badge <?php echo strtolower($request["status"]); ?>">
        <?php echo htmlspecialchars($request["status"]); ?>
    </span>
</p>

    </div>

    <a href="admin_dashboard.php" class="back-btn">
        Back to Dashboard
    </a>

</main>

</body>
</html>
