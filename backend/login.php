<?php

session_start();

require_once "db.php";

// Check form submission
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    die("Invalid request.");
}

// Get form data
$email = trim($_POST["email"] ?? "");
$password = $_POST["password"] ?? "";

// Validate input
if (empty($email) || empty($password)) {
    die("Please enter email and password.");
}

try {

    // Find student by email
    $sql = "SELECT * FROM users WHERE email = :email";

    $stmt = $conn->prepare($sql);
    $stmt->execute(["email" => $email]);

    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    // Check user and password
    if ($user && password_verify($password, $user["password"])) {

        // Store user information in session
        $_SESSION["user_id"] = $user["user_id"];
        $_SESSION["full_name"] = $user["full_name"];
        $_SESSION["role"] = $user["role"];

        // Redirect to dashboard
        header("Location: ../dashboard.php");
        exit();

    } else {

        echo "Invalid email or password.";

    }

} catch (PDOException $e) {

    error_log($e->getMessage());
    echo "Login failed. Please try again.";

}

?>