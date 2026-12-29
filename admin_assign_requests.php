<?php
session_start();

require_once "backend/db.php";

// Admin access only
if (!isset($_SESSION["user_id"]) || $_SESSION["role"] !== "admin") {
    header("Location: login.html");
    exit();
}

// Get all providers
$stmt = $conn->prepare(
    "SELECT user_id, full_name
     FROM users
     WHERE role = 'provider'
     ORDER BY full_name"
);
$stmt->execute();
$providers = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Assign request to provider
if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $request_id = $_POST["request_id"] ?? "";
    $provider_id = $_POST["provider_id"] ?? "";

    if (
        filter_var($request_id, FILTER_VALIDATE_INT) &&
        filter_var($provider_id, FILTER_VALIDATE_INT)
    ) {
        // Confirm selected user is a provider
        $check = $conn->prepare(
            "SELECT user_id FROM users
             WHERE user_id = :provider_id
             AND role = 'provider'"
        );

        $check->execute(["provider_id" => $provider_id]);

        if ($check->fetch()) {

            $update = $conn->prepare(
                "UPDATE service_requests
                 SET provider_id = :provider_id
                 WHERE request_id = :request_id"
            );

            $update->execute([
                "provider_id" => $provider_id,
                "request_id" => $request_id
            ]);

            header("Location: admin_assign_requests.php?success=1");
            exit();
        }
    }

    $error = "Invalid request or provider.";
}

// Get all service requests and assigned providers
$stmt = $conn->prepare(
    "SELECT
        sr.request_id,
        sr.description,
        sr.status,
        u.full_name AS student_name,
        s.service_name,
        p.full_name AS provider_name
     FROM service_requests sr
     JOIN users u ON sr.user_id = u.user_id
     JOIN services s ON sr.service_id = s.service_id
     LEFT JOIN users p ON sr.provider_id = p.user_id
     ORDER BY sr.request_id DESC"
);

$stmt->execute();
$requests = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Assign Service Requests</title>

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

<main class="assign-container">

    <h1>Assign Requests to Providers</h1>

    <?php if (isset($_GET["success"])): ?>
        <p class="success-message">
            Provider assigned successfully!
        </p>
    <?php endif; ?>

    <?php if (isset($error)): ?>
        <p class="error-message">
            <?php echo htmlspecialchars($error); ?>
        </p>
    <?php endif; ?>

    <div class="table-wrapper">

        <table>
            <thead>
                <tr>
                    <th>Request ID</th>
                    <th>Student</th>
                    <th>Service</th>
                    <th>Description</th>
                    <th>Status</th>
                    <th>Assigned Provider</th>
                    <th>Action</th>
                </tr>
            </thead>

            <tbody>

                <?php foreach ($requests as $request): ?>

                    <tr>
                        <td><?php echo htmlspecialchars($request["request_id"]); ?></td>

                        <td><?php echo htmlspecialchars($request["student_name"]); ?></td>

                        <td><?php echo htmlspecialchars($request["service_name"]); ?></td>

                        <td><?php echo htmlspecialchars($request["description"]); ?></td>

                        <td><?php echo htmlspecialchars($request["status"]); ?></td>

                        <td>
                            <?php echo htmlspecialchars($request["provider_name"] ?? "Not Assigned"); ?>
                        </td>

                        <td>
                            <form method="POST" action="admin_assign_requests.php">

                                <input type="hidden"
                                       name="request_id"
                                       value="<?php echo htmlspecialchars($request["request_id"]); ?>">

                                <select name="provider_id" required>
                                    <option value="">Select Provider</option>

                                    <?php foreach ($providers as $provider): ?>

                                        <option value="<?php echo htmlspecialchars($provider["user_id"]); ?>">
                                            <?php echo htmlspecialchars($provider["full_name"]); ?>
                                        </option>

                                    <?php endforeach; ?>

                                </select>

                                <button type="submit">Assign</button>

                            </form>
                        </td>
                    </tr>

                <?php endforeach; ?>

            </tbody>
        </table>

    </div>

</main>

</body>
</html>