<?php
session_start();

require_once "backend/db.php";

// Check provider login
if (!isset($_SESSION["user_id"]) || $_SESSION["role"] !== "provider") {
    header("Location: login.html");
    exit();
}

// Get all service requests

$sql = "SELECT
            sr.request_id,
            sr.description,
            sr.status,
            sr.provider_status,
            sr.request_date,
            u.full_name,
            u.email,
            s.service_name
        FROM service_requests sr
        JOIN users u ON sr.user_id = u.user_id
        JOIN services s ON sr.service_id = s.service_id
        WHERE sr.provider_id = :provider_id
        ORDER BY sr.request_date DESC";

$stmt = $conn->prepare($sql);

$stmt->execute([
    "provider_id" => $_SESSION["user_id"]
]);
$requests = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Provider Dashboard</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<header>
    <h2>Campus Service Management</h2>

    <nav>
        <a href="provider_dashboard.php">Dashboard</a>
        <a href="backend/logout.php">Logout</a>
    </nav>
</header>
<main class="provider-dashboard">
    <?php if (isset($_GET["updated"])): ?>
    <p style="color: green; text-align: center;">
        Request status updated successfully!
    </p>
<?php endif; ?>

    <h1>Welcome, <?php echo htmlspecialchars($_SESSION["full_name"]); ?></h1>

    <h2>Student Service Requests</h2>

    <?php if (count($requests) > 0): ?>

        <table>
            <thead>
                <tr>
                    <th>Request ID</th>
                    <th>Student Name</th>
                    <th>Service</th>
                    <th>Description</th>
                    <th>Status</th>
                    <th>Provider Status</th>
                    <th>Request Date</th>
                    <th>Update Status</th>
                </tr>
            </thead>

            <tbody>
                <?php foreach ($requests as $request): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($request["request_id"]); ?></td>
                        <td><?php echo htmlspecialchars($request["full_name"]); ?></td>
                        <td><?php echo htmlspecialchars($request["service_name"]); ?></td>
                        <td><?php echo htmlspecialchars($request["description"]); ?></td>
                        <td><?php echo htmlspecialchars($request["status"]); ?></td>
                        <td>
    <?php echo htmlspecialchars($request["provider_status"] ?? "Assigned"); ?>
</td>
                        <td><?php echo htmlspecialchars($request["request_date"]); ?></td>
                        <td>
    <form action="backend/update_provider_status.php" method="POST">

        <input type="hidden"
               name="request_id"
               value="<?php echo htmlspecialchars($request["request_id"]); ?>">

        <select name="provider_status" required>
            <option value="Assigned">Assigned</option>
            <option value="In Progress">In Progress</option>
            <option value="Completed">Completed</option>
        </select>

        <button type="submit">Update</button>

    </form>
</td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>

    <?php else: ?>

        <p>No service requests available.</p>

    <?php endif; ?>

</main>

</body>
</html>