
<?php
session_start();

require_once "backend/db.php";

// Check admin access
if (!isset($_SESSION["user_id"]) || $_SESSION["role"] !== "admin") {
    header("Location: login.html");
    exit();
}

// Get provider ID
$id = $_GET["id"] ?? "";

if (!filter_var($id, FILTER_VALIDATE_INT)) {
    die("Invalid provider ID.");
}

// Get provider information
$stmt = $conn->prepare(
    "SELECT user_id, full_name, email
     FROM users
     WHERE user_id = :id AND role = 'provider'"
);

$stmt->execute(["id" => $id]);
$provider = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$provider) {
    die("Provider not found.");
}

// Create CSRF token
if (empty($_SESSION["csrf_token"])) {
    $_SESSION["csrf_token"] = bin2hex(random_bytes(32));
}

$error = "";

// Update provider information
if ($_SERVER["REQUEST_METHOD"] === "POST") {

    // Verify security token
    if (
        !isset($_POST["csrf_token"]) ||
        !hash_equals($_SESSION["csrf_token"], $_POST["csrf_token"])
    ) {
        die("Invalid request.");
    }

    $full_name = trim($_POST["full_name"] ?? "");
    $email = trim($_POST["email"] ?? "");

    if ($full_name === "" || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = "Please enter a valid name and email.";
    } else {
        try {
            $stmt = $conn->prepare(
                "UPDATE users
                 SET full_name = :full_name,
                     email = :email
                 WHERE user_id = :id AND role = 'provider'"
            );

            $stmt->execute([
                "full_name" => $full_name,
                "email" => $email,
                "id" => $id
            ]);

            header("Location: admin_providers.php");
            exit();

        } catch (PDOException $e) {
            $error = "This email may already be registered.";
        }
    }

    // Keep entered values if there is an error
    $provider["full_name"] = $full_name;
    $provider["email"] = $email;
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Edit Provider</title>

    <link rel="stylesheet" href="css/style.css">
</head>

<body>

<main class="providers-container">

    <h1>Edit Service Provider</h1>

    <?php if ($error !== ""): ?>
        <p class="error-message">
            <?php echo htmlspecialchars($error); ?>
        </p>
    <?php endif; ?>

    <form method="POST">

        <input type="hidden" name="csrf_token"
               value="<?php echo htmlspecialchars($_SESSION["csrf_token"]); ?>">

        <label>Full Name</label>

        <input
            type="text"
            name="full_name"
            value="<?php echo htmlspecialchars($provider["full_name"]); ?>"
            required
        >

        <label>Email</label>

        <input
            type="email"
            name="email"
            value="<?php echo htmlspecialchars($provider["email"]); ?>"
            required
        >

        <button type="submit">Update Provider</button>

    </form>

    <br>

    <a href="admin_providers.php">Back to Providers</a>

</main>

</body>
</html>
