<?php
session_start();

require_once "backend/db.php";

// Check student login
if (!isset($_SESSION["user_id"])) {
    header("Location: login.html");
    exit();
}

// Get student information
$sql = "SELECT user_id, full_name, email, role, created_at
        FROM users
        WHERE user_id = :user_id";

$stmt = $conn->prepare($sql);

$stmt->execute([
    "user_id" => $_SESSION["user_id"]
]);

$user = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$user) {
    die("User information not found.");
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>My Profile</title>

    <link rel="stylesheet" href="css/style.css">

    <style>
        .profile-container {
            width: 90%;
            max-width: 500px;
            margin: 50px auto;
            padding: 30px;
            background: white;
            border-radius: 12px;
            box-shadow: 0 3px 12px rgba(0,0,0,0.1);
        }

        .profile-container h2 {
            text-align: center;
            color: darkblue;
        }

        .profile-info {
            padding: 12px;
            margin: 12px 0;
            background: #f2f4f8;
            border-radius: 6px;
        }

        .profile-info strong {
            color: darkblue;
        }
    </style>

</head>

<body>

<header>
    <h2>Campus Service Management</h2>

    <nav>
        <a href="dashboard.php">Dashboard</a>
        <a href="my_requests.php">My Requests</a>
        <a href="backend/logout.php">Logout</a>
    </nav>
</header>

<div class="profile-container">

    <h2>My Student Profile</h2>
        <a href="change_password.php">Change My Password</a>

    <div class="profile-info">
        <strong>Student ID:</strong>
        <?php echo htmlspecialchars($user["user_id"]); ?>
    </div>

    <div class="profile-info">
        <strong>Full Name:</strong>
        <?php echo htmlspecialchars($user["full_name"]); ?>
    </div>

    <div class="profile-info">
        <strong>Email:</strong>
        <?php echo htmlspecialchars($user["email"]); ?>
    </div>

    <div class="profile-info">
        <strong>Role:</strong>
        <?php echo htmlspecialchars($user["role"]); ?>
    </div>

    <div class="profile-info">
        <strong>Registration Date:</strong>
        <?php echo htmlspecialchars($user["created_at"]); ?>
    </div>

</div>
<p>
    <a href="edit_profile.php">Edit My Profile</a>
    
<p>

</p>



</div>


</body>
</html>