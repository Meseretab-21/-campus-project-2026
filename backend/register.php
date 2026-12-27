<?php

require_once "db.php";

// Check form submission
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    die("Please submit the registration form.");
}

// Get form data
$full_name = trim($_POST["full_name"] ?? "");
$email = trim($_POST["email"] ?? "");
$password = $_POST["password"] ?? "";
$confirm_password = $_POST["confirm_password"] ?? "";

// Validate empty fields
if (empty($full_name) || empty($email) ||
    empty($password) || empty($confirm_password)) {
    die("All fields are required.");
}

// Validate email
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    die("Please enter a valid email address.");
}

// Validate password
if (strlen($password) < 8) {
    die("Password must contain at least 8 characters.");
}

// Confirm password
if ($password !== $confirm_password) {
    die("Passwords do not match.");
}

try {

    // Check whether email already exists
    $check = $conn->prepare(
        "SELECT user_id FROM users WHERE email = :email"
    );

    $check->execute(["email" => $email]);

    if ($check->fetch()) {
        die("This email is already registered.");
    }

    // Hash password
    $hashed_password = password_hash(
        $password,
        PASSWORD_DEFAULT
    );

    // Insert student into database
    $sql = "INSERT INTO users
            (full_name, email, password, role)
            VALUES (:name, :email, :password, 'student')";

    $stmt = $conn->prepare($sql);

    $stmt->execute([
        "name" => $full_name,
        "email" => $email,
        "password" => $hashed_password
    ]);

    // Registration successful
    echo "<h2>Registration Successful!</h2>";
    echo "<p>Your student account has been created.</p>";
    echo '<a href="../login.html">Login Now</a>';}

catch (PDOException $e) {

    echo "<h2>Database Error</h2>";

    echo "<pre>";
    echo htmlspecialchars($e->getMessage());
    echo "</pre>";

}