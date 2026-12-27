<?php
session_start();

if (!isset($_SESSION["user_id"])) {
    header("Location: login.html");
    exit();
}

require_once "backend/db.php";

$stmt = $conn->query("SELECT service_id, service_name FROM services");
$services = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Request Campus Service</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<header>
    <h2>Campus Service Management</h2>
    <nav>
        <a href="dashboard.php">Dashboard</a>
        <a href="index.html">Home</a>
        <a href="backend/logout.php">Logout</a>
    </nav>
</header>

<main class="form-container">
    <h2>Request Campus Service</h2>

    <form action="backend/submit_request.php" method="POST">

        <label>Select Service</label>

        <select name="service_id" required>
            <option value="">Choose a service</option>

            <?php foreach ($services as $service): ?>
                <option value="<?php echo $service["service_id"]; ?>">
                    <?php echo htmlspecialchars($service["service_name"]); ?>
                </option>
            <?php endforeach; ?>

        </select>

        <label>Request Description</label>

        <textarea name="description"
                  placeholder="Describe your request..."
                  rows="5" required></textarea>

        <button type="submit">Submit Request</button>

    </form>
</main>

</body>
</html>