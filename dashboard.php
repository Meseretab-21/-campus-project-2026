<?php
session_start();

// Check whether the student is logged in
if (!isset($_SESSION["user_id"])) {
    header("Location: login.html");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Dashboard</title>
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
        <h2>Welcome, <?php echo htmlspecialchars($_SESSION["full_name"]); ?>!</h2>

        <p>You have successfully logged in.</p>

        <h3>Student Services</h3>

        <ul>
            <li>Accommodation Services</li>
            <li>Library Services</li>
            <li>Cafeteria Services</li>
            <li>Maintenance Services</li>
        </ul>
    </main>

</body>
</html>