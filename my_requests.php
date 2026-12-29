<?php
session_start();

if (!isset($_SESSION["user_id"])) {
    header("Location: login.html");
    exit();
}

require_once "backend/db.php";

$sql = "SELECT
            sr.request_id,
            sr.description,
            sr.status,
            sr.provider_status,
            sr.request_date,
            s.service_name
        FROM service_requests sr
        JOIN services s ON sr.service_id = s.service_id
        WHERE sr.user_id = :user_id
        ORDER BY sr.request_date DESC";

$stmt = $conn->prepare($sql);

$stmt->execute([
    "user_id" => $_SESSION["user_id"]
]);

$requests = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Requests</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>

<header>
    <h2>Campus Service Management</h2>

    <nav>
        <a href="dashboard.php">Dashboard</a>
        <a href="request_service.php">Request Service</a>
        <a href="backend/logout.php">Logout</a>
    </nav>
</header>

<main class="form-container">

    <h2>My Service Requests</h2>

    <?php if (count($requests) > 0): ?>

    <table>
        <tr>
            <th>ID</th>
            <th>Service</th>
            <th>Description</th>
            <th>Status</th>
          <th>Provider Progress</th>  
            <th>Date</th>
        </tr>

        <?php foreach ($requests as $request): ?>

        <tr>
            <td><?php echo $request["request_id"]; ?></td>

            <td>
                <?php echo htmlspecialchars($request["service_name"]); ?>
            </td>

            <td>
                <?php echo htmlspecialchars($request["description"]); ?>
            </td>

           <td>
    <?php if ($request["status"] == "Approved"): ?>
        <span class="status-approved">Approved</span>

    <?php elseif ($request["status"] == "Rejected"): ?>
        <span class="status-rejected">Rejected</span>

    <?php else: ?>
        <span class="status-pending">Pending</span>
    <?php endif; ?>
</td>

<td>
    <?php
    echo htmlspecialchars($request["provider_status"] ?? "Not Assigned");
    ?>
</td>
            <td>
                <?php echo htmlspecialchars($request["request_date"]); ?>
            </td>
        </tr>

        <?php endforeach; ?>

    </table>

    <?php else: ?>

        <p>You have not submitted any requests yet.</p>

    <?php endif; ?>

</main>

</body>
</html>