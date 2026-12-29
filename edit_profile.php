<?php
session_start();

require_once "backend/db.php";

// Check login
if (!isset($_SESSION["user_id"])) {
    header("Location: login.html");
    exit();
}

$message = "";

// Get current student information
$stmt = $conn->prepare(
    "SELECT full_name, email FROM users WHERE user_id = :user_id"
);

$stmt->execute([
    "user_id" => $_SESSION["user_id"]
]);

$user = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$user) {
    die("User not found.");
}

// Update profile
if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $full_name = trim($_POST["full_name"] ?? "");
    $email = trim($_POST["email"] ?? "");

    if ($full_name === "" || !filter_var($email, FILTER_VALIDATE_EMAIL)) {

        $message = "Please enter a valid name and email.";

    } else {

        try {
            $sql = "UPDATE users
                    SET full_name = :full_name,
                        email = :email
                    WHERE user_id = :user_id";

            $stmt = $conn->prepare($sql);

            $stmt->execute([
                "full_name" => $full_name,
                "email" => $email,
                "user_id" => $_SESSION["user_id"]
            ]);

            $_SESSION["full_name"] = $full_name;

            $message = "Profile updated successfully!";

            // Update displayed information
            $user["full_name"] = $full_name;
            $user["email"] = $email;

        } catch (PDOException $e) {

            if ($e->getCode() == "23000") {
                $message = "This email address is already registered.";
            } else {
                $message = "Unable to update profile.";
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Edit Profile</title>

    <link rel="stylesheet" href="css/style.css">

    <style>
        .edit-container {
            max-width: 500px;
            margin: 50px auto;
            padding: 30px;
            background: white;
            border-radius: 12px;
            box-shadow: 0 3px 12px rgba(0,0,0,0.1);
        }

        .edit-container h2 {
            text-align: center;
            color: darkblue;
        }

        .edit-container label {
            display: block;
            margin-top: 15px;
        }

        .edit-container input {
            width: 100%;
            padding: 12px;
            margin-top: 8px;
            box-sizing: border-box;
        }

        .edit-container button {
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

<div class="edit-container">

    <h2>Edit My Profile</h2>

    <p class="message">
        <?php echo htmlspecialchars($message); ?>
    </p>

    <form method="POST">

        <label>Full Name</label>

        <input
            type="text"
            name="full_name"
            value="<?php echo htmlspecialchars($user["full_name"]); ?>"
            required
        >

        <label>Email Address</label>

        <input
            type="email"
            name="email"
            value="<?php echo htmlspecialchars($user["email"]); ?>"
            required
        >

        <button type="submit">Update Profile</button>

    </form>

    <p>
        <a href="profile.php">Back to My Profile</a>
    </p>

</div>

</body>
</html>