
<?php
session_start();

require_once "backend/db.php";

// Only admin can access this page
if (!isset($_SESSION["user_id"]) || $_SESSION["role"] !== "admin") {
    header("Location: login.html");
    exit();
}

// Get student ID
$id = $_GET["id"] ?? "";

if (!filter_var($id, FILTER_VALIDATE_INT)) {
    die("Invalid student ID.");
}

// Get student information
$stmt = $conn->prepare(
    "SELECT user_id, full_name, email
     FROM users
     WHERE user_id = :id AND role = 'student'"
);

$stmt->execute(["id" => $id]);
$student = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$student) {
    die("Student not found.");
}

$error = "";

// Update student information
if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $full_name = trim($_POST["full_name"] ?? "");
    $email = trim($_POST["email"] ?? "");

    if ($full_name === "" || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = "Please enter a valid name and email.";
    } else {
        try {
            $stmt = $conn->prepare(
                "UPDATE users
                 SET full_name = :full_name, email = :email
                 WHERE user_id = :id AND role = 'student'"
            );

            $stmt->execute([
                "full_name" => $full_name,
                "email" => $email,
                "id" => $id
            ]);

            header("Location: admin_students.php");
            exit();

        } catch (PDOException $e) {
            $error = "This email may already be registered.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Student</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

<main class="students-container">

    <h1>Edit Student</h1>

    <?php if ($error !== ""): ?>
        <p style="color:red;">
            <?php echo htmlspecialchars($error); ?>
        </p>
    <?php endif; ?>

    <form method="POST">

        <label>Full Name</label>
        <input type="text" name="full_name"
               value="<?php echo htmlspecialchars($student["full_name"]); ?>"
               required>

        <br><br>

        <label>Email</label>
        <input type="email" name="email"
               value="<?php echo htmlspecialchars($student["email"]); ?>"
               required>

        <br><br>

        <button type="submit">Update Student</button>

    </form>

    <br>

    <a href="admin_students.php">Back to Students</a>

</main>

</body>
</html>