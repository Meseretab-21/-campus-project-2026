
<?php
session_start();

require_once "backend/db.php";

// Check login
if (!isset($_SESSION["user_id"])) {
    header("Location: login.html");
    exit();
}

$message = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $current_password = $_POST["current_password"] ?? "";
    $new_password = $_POST["new_password"] ?? "";
    $confirm_password = $_POST["confirm_password"] ?? "";

    // Get current password from database
    $stmt = $conn->prepare(
        "SELECT password FROM users WHERE user_id = :user_id"
    );

    $stmt->execute([
        "user_id" => $_SESSION["user_id"]
    ]);

    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    // Verify current password
    if (!password_verify($current_password, $user["password"])) {

        $message = "Current password is incorrect.";

    } elseif (strlen($new_password) < 8) {

        $message = "New password must contain at least 8 characters.";

    } elseif ($new_password !== $confirm_password) {

        $message = "New passwords do not match.";

    } else {

        // Hash new password
        $hashed_password = password_hash(
            $new_password,
            PASSWORD_DEFAULT
        );

        // Update database
        $update = $conn->prepare(
            "UPDATE users
             SET password = :password
             WHERE user_id = :user_id"
        );

        $update->execute([
            "password" => $hashed_password,
            "user_id" => $_SESSION["user_id"]
        ]);

        $message = "Password changed successfully!";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Change Password</title>

    <link rel="stylesheet" href="css/style.css">

    <style>
        .password-container {
            max-width: 450px;
            margin: 50px auto;
            padding: 30px;
            background: white;
            border-radius: 12px;
            box-shadow: 0 3px 12px rgba(0,0,0,0.1);
        }

        .password-container h2 {
            text-align: center;
            color: darkblue;
        }

        .password-container label {
            display: block;
            margin-top: 15px;
        }

        .password-container input {
            width: 100%;
            padding: 12px;
            margin-top: 8px;
            box-sizing: border-box;
        }

        .password-container button {
            width: 100%;
            padding: 12px;
            margin-top: 20px;
            background: darkblue;
            color: white;
            border: none;
            cursor: pointer;
        }

        .message {
            text-align: center;
            color: green;
        }
    </style>
</head>

<body>

<header>
    <h2>Campus Service Management</h2>

    <nav>
        <a href="dashboard.php">Dashboard</a>
        <a href="profile.php">My Profile</a>
        <a href="backend/logout.php">Logout</a>
    </nav>
</header>

<div class="password-container">

    <h2>Change Password</h2>

    <p class="message">
        <?php echo htmlspecialchars($message); ?>
    </p>

    <form method="POST">

        <label>Current Password</label>
        <input type="password"
               name="current_password"
               required>

        <label>New Password</label>
        <input type="password"
               name="new_password"
               minlength="8"
               required>

        <label>Confirm New Password</label>
        <input type="password"
               name="confirm_password"
               minlength="8"
               required>

        <button type="submit">Change Password</button>

    </form>

    <p>
        <a href="profile.php">Back to My Profile</a>
    </p>

</div>

</body>
</html>
