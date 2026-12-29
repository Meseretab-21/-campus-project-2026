<?php
session_start();

require_once "backend/db.php";

// Check student login
if (!isset($_SESSION["user_id"])) {
    header("Location: login.html");
    exit();
}

// Get student notifications
$stmt = $conn->prepare(
    "SELECT * FROM notifications
     WHERE user_id = :user_id
     ORDER BY created_at DESC"
);

$stmt->execute([
    "user_id" => $_SESSION["user_id"]
]);

$notifications = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Get available services from database
$stmt = $conn->prepare(
    "SELECT service_id, service_name
     FROM services
     ORDER BY service_id ASC"
);

$stmt->execute();

$services = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Student Dashboard</title>

    <link rel="stylesheet" href="stylE.css">
</head>

<body>

<header>
    <h2>Campus Service Management</h2>

    <nav>
        <a href="dashboard.php">Dashboard</a>
        <a href="index.html">Home</a>
        <a href="profile.php">My Profile</a>
        <a href="my_requests.php">My Requests</a>
        <a href="change_password.php">Change Password</a>
        <a href="backend/logout.php">Logout</a>
    </nav>
</header>

<main class="dashboard-container">

    <!-- Welcome Section -->

    <section class="welcome-section">

        <h1>
            Welcome,
            <?php echo htmlspecialchars($_SESSION["full_name"]); ?>!
        </h1>

        <p>Welcome to Injibara University Campus Service Management System.</p>

        <p>You have successfully logged in.</p>

    </section>


    <!-- Notification Section -->

    <section class="notification-section">

        <h2>🔔 My Notifications</h2>

        <?php if (count($notifications) > 0): ?>

            <?php foreach ($notifications as $notification): ?>

                <div class="notification-card">

                    <p>
                        <?php echo htmlspecialchars($notification["message"]); ?>
                    </p>

                    <small>
                        <?php echo htmlspecialchars($notification["created_at"]); ?>
                    </small>

                </div>

            <?php endforeach; ?>

        <?php else: ?>

            <p class="no-notification">
                You have no notifications.
            </p>

        <?php endif; ?>

    </section>


    <!-- Student Services -->

    <section class="services-section">

        <h2>Available Student Services</h2>

        <p>Select a service below to submit your request.</p>

        <div class="service-grid">

            <?php if (count($services) > 0): ?>

                <?php foreach ($services as $service): ?>

                    <div class="service-card">

                        <h3>
                            <?php echo htmlspecialchars($service["service_name"]); ?>
                        </h3>

                        <p>
                            Submit a request for
                            <?php echo htmlspecialchars($service["service_name"]); ?>.
                        </p>

                        <a href="request_service.php?service_id=<?php echo (int)$service["service_id"]; ?>">
                            Request Service
                        </a>

                    </div>

                <?php endforeach; ?>

            <?php else: ?>

                <p>No services are currently available.</p>

            <?php endif; ?>

        </div>

    </section>


    <!-- My Requests -->

    <section class="my-requests-section">

        <h2>My Service Requests</h2>

        <p>Check the status of your submitted service requests.</p>

        <a href="my_requests.php" class="requests-button">
            View My Requests
        </a>

    </section>

</main>

<footer>
    <p>&copy; 2026 Injibara University - Campus Service Management System</p>
</footer>

</body>
</html>
