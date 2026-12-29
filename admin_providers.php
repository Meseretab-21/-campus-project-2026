<?php
session_start();

require_once "backend/db.php";

// Check admin access
if (!isset($_SESSION["user_id"]) || $_SESSION["role"] !== "admin") {
    header("Location: login.html");
    exit();
}

// Create security token
if (empty($_SESSION["csrf_token"])) {
    $_SESSION["csrf_token"] = bin2hex(random_bytes(32));
}

$message = "";
$error = "";

// Add a new provider
if ($_SERVER["REQUEST_METHOD"] === "POST") {

    if (
        !isset($_POST["csrf_token"]) ||
        !hash_equals($_SESSION["csrf_token"], $_POST["csrf_token"])
    ) {
        die("Invalid request.");
    }

    $full_name = trim($_POST["full_name"] ?? "");
    $email = trim($_POST["email"] ?? "");
    $password = $_POST["password"] ?? "";

    if (
        $full_name === "" ||
        !filter_var($email, FILTER_VALIDATE_EMAIL) ||
        strlen($password) < 6
    ) {
        $error = "Enter a valid name, email, and password of at least 6 characters.";
    } else {
        try {
            $hashed_password = password_hash($password, PASSWORD_DEFAULT);

            $stmt = $conn->prepare(
                "INSERT INTO users (full_name, email, password, role)
                 VALUES (:full_name, :email, :password, 'provider')"
            );

            $stmt->execute([
                "full_name" => $full_name,
                "email" => $email,
                "password" => $hashed_password
            ]);

            $message = "Provider added successfully!";

        } catch (PDOException $e) {
            $error = "This email may already be registered.";
        }
    }
}

// Search providers
$search = trim($_GET["search"] ?? "");

$stmt = $conn->prepare(
    "SELECT user_id, full_name, email, created_at
     FROM users
     WHERE role = 'provider'
     AND (full_name LIKE :search OR email LIKE :search)
     ORDER BY user_id DESC"
);

$stmt->execute([
    "search" => "%" . $search . "%"
]);

$providers = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Manage Service Providers</title>

    <link rel="stylesheet" href="stylE.css">
</head>

<body>

<header>
    <h2>Campus Service Management</h2>

    <nav>
        <a href="admin_dashboard.php">Dashboard</a>
        <a href="admin_students.php">Manage Students</a>
        <a href="admin_services.php">Manage Services</a>
        <a href="admin_providers.php">Manage Providers</a>
        <a href="backend/logout.php">Logout</a>
    </nav>
</header>

<main class="providers-container">

    <h1>Manage Service Providers</h1>

    <?php if ($message !== ""): ?>
        <p class="success-message">
            <?php echo htmlspecialchars($message); ?>
        </p>
    <?php endif; ?>

    <?php if ($error !== ""): ?>
        <p class="error-message">
            <?php echo htmlspecialchars($error); ?>
        </p>
    <?php endif; ?>

    <h2>Add New Provider</h2>

    <form method="POST">

        <input type="hidden" name="csrf_token"
               value="<?php echo htmlspecialchars($_SESSION["csrf_token"]); ?>">

        <label>Full Name</label>

        <input type="text" name="full_name"
               placeholder="Enter provider name" required>

        <label>Email</label>

        <input type="email" name="email"
               placeholder="Enter provider email" required>

        <label>Password</label>

        <input type="password" name="password"
               placeholder="Enter password (minimum 6 characters)"
               minlength="6" required>

        <button type="submit">Add Provider</button>

    </form>

    <hr>

    <h2>Registered Providers</h2>

    <form method="GET" class="search-form">

        <input type="text" name="search"
               placeholder="Search by name or email"
               value="<?php echo htmlspecialchars($search); ?>">

        <button type="submit">Search</button>

    </form>

    <h3>Total Providers: <?php echo count($providers); ?></h3>

    <table class="students-table">

        <tr>
            <th>ID</th>
            <th>Full Name</th>
            <th>Email</th>
            <th>Registration Date</th>
            <th>actions</th>
        </tr>

        <?php if (count($providers) > 0): ?>

            <?php foreach ($providers as $provider): ?>

                <tr>
                    <td><?php echo htmlspecialchars($provider["user_id"]); ?></td>

                    <td><?php echo htmlspecialchars($provider["full_name"]); ?></td>

                    <td><?php echo htmlspecialchars($provider["email"]); ?></td>

                    <td><?php echo htmlspecialchars($provider["created_at"]); ?></td>
                    <td>
 <td>
    <a href="edit_provider.php?id=<?php echo $provider['user_id']; ?>"
       class="edit-btn">Edit</a>

    <form action="delete_provider.php" method="POST"
          style="display:inline;"
          onsubmit="return confirm('Are you sure you want to delete this provider?');">

        <input type="hidden" name="id"
               value="<?php echo $provider['user_id']; ?>">

        <input type="hidden" name="csrf_token"
               value="<?php echo htmlspecialchars($_SESSION['csrf_token']); ?>">

        <button type="submit" class="delete-btn">Delete</button>

    </form>
</td>
                </tr>

            <?php endforeach; ?>

        <?php else: ?>

            <tr>
                <td colspan="5">No providers found.</td>
            </tr>

        <?php endif; ?>

    </table>

</main>

</body>
</html>