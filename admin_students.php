<?php
session_start();
if (empty($_SESSION["csrf_token"])) {
    $_SESSION["csrf_token"] = bin2hex(random_bytes(32));
}

require_once "backend/db.php";

// Check Admin access
if (!isset($_SESSION["user_id"]) || $_SESSION["role"] !== "admin") {
    header("Location: login.html");
    exit();
}

// Get all registered students
$search = $_GET["search"] ?? "";

$sql = "SELECT user_id, full_name, email, created_at
        FROM users
        WHERE role = 'student'
        AND (full_name LIKE :search OR email LIKE :search)
        ORDER BY user_id DESC";

$stmt = $conn->prepare($sql);
$stmt->execute([
    "search" => "%" . $search . "%"
]);

$students = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Manage Students</title>

    <link rel="stylesheet" href="style.css">
</head>

<body>

<header>
    <h2>Campus Service Management</h2>

    <nav>
        <a href="admin_dashboard.php">Admin Dashboard</a>
        <a href="admin_students.php">Manage Students</a>
        <a href="backend/logout.php">Logout</a>
    </nav>
</header>

<main class="students-container">

    <h1>Registered Students</h1>

    <form method="GET" class="search-form">
        <input
            type="text"
            name="search"
            placeholder="Search by name or email"
            value="<?php echo htmlspecialchars($search); ?>"
        >

        <button type="submit">Search</button>
    </form>

<h3 class="total-students">
    Total Students: <?php echo count($students); ?>
</h3>

    <table border="1" cellpadding="12" cellspacing="0" width="100%" class="students-table">

        <tr>
            <th>ID</th>
            <th>Full Name</th>
            <th>Email</th>
            <th>Registration Date</th>
               <th>Actions</th>
        </tr>

        <?php if (count($students) > 0): ?>

            <?php foreach ($students as $student): ?>

                <tr>
                    <td><?php echo htmlspecialchars($student["user_id"]); ?></td>

                    <td><?php echo htmlspecialchars($student["full_name"]); ?></td>

                    <td><?php echo htmlspecialchars($student["email"]); ?></td>

                    <td><?php echo htmlspecialchars($student["created_at"]); ?></td>
                  <td>
    <a href="edit_student.php?id=<?php echo $student['user_id']; ?>"
       class="edit-btn">Edit</a>

  <form action="delete_student.php" method="POST"
      style="display:inline;"
      onsubmit="return confirm('Are you sure you want to delete this student?');">

    <input type="hidden" name="id"
           value="<?php echo $student['user_id']; ?>">

    <input type="hidden" name="csrf_token"
           value="<?php echo htmlspecialchars($_SESSION['csrf_token']); ?>">

    <button type="submit" class="delete-btn">Delete</button>

</form>
</td>  
                </tr>

            <?php endforeach; ?>

        <?php else: ?>

            <tr>
                <td colspan="5">No students found.</td>
            </tr>

        <?php endif; ?>

    </table>

</main>

</body>
</html>