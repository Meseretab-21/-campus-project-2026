<?php
session_start();

require_once "db.php";

if (!isset($_SESSION["user_id"])) {
    header("Location: ../login.html");
    exit();
}

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    die("Invalid request.");
}

$user_id = $_SESSION["user_id"];
$service_id = $_POST["service_id"] ?? "";
$description = trim($_POST["description"] ?? "");

if (empty($service_id) || empty($description)) {
    die("Please complete all fields.");
}

try {
    $sql = "INSERT INTO service_requests
            (user_id, service_id, description, status)
            VALUES (:user_id, :service_id, :description, 'Pending')";

    $stmt = $conn->prepare($sql);

    $stmt->execute([
        "user_id" => $user_id,
        "service_id" => $service_id,
        "description" => $description
    ]);

echo '
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Request Successful</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f0f4f8;
            margin: 0;
            padding: 0;
        }

        .success-container {
            max-width: 500px;
            width: 85%;
            margin: 100px auto;
            padding: 40px 25px;
            background-color: white;
            text-align: center;
            border-radius: 12px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.12);
        }

        .success-icon {
            font-size: 60px;
            color: green;
        }

        h2 { color: darkblue; }

        p {
            color: #555;
            font-size: 16px;
            margin-bottom: 30px;
        }

        .dashboard-btn {
            display: inline-block;
            padding: 13px 25px;
            background-color: darkblue;
            color: white;
            text-decoration: none;
            border-radius: 6px;
            font-weight: bold;
        }

        .dashboard-btn:hover {
            background-color: orange;
        }
    </style>
</head>

<body>
    <div class="success-container">
        <div class="success-icon">&#10004;</div>
        <h2>Request Submitted Successfully!</h2>
        <p>Your request is waiting for approval.</p>
        <a href="../dashboard.php" class="dashboard-btn">
            Return to Dashboard
        </a>
    </div>
</body>
</html>';

} catch (PDOException $e) {
    error_log($e->getMessage());
    echo "Request submission failed. Please try again.";
}
?>