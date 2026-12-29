<?php
session_start();

require_once "backend/db.php";

// Check whether the user is logged in as admin
if (!isset($_SESSION["user_id"]) || $_SESSION["role"] !== "admin") {
    header("Location: login.html");
    exit();
}

// Get all student service requests

// Get search and filter values
$search = trim($_GET["search"] ?? "");
$status = $_GET["status"] ?? "";

// Build the SQL query
$sql = "SELECT
            sr.request_id,
            u.full_name,
            u.email,
            s.service_name,
            sr.description,
            sr.status,
            sr.request_date
        FROM service_requests sr
        JOIN users u ON sr.user_id = u.user_id
        JOIN services s ON sr.service_id = s.service_id
        WHERE 1=1";

$params = [];

// Search by student name
if ($search !== "") {
    $sql .= " AND u.full_name LIKE :search";
    $params["search"] = "%" . $search . "%";
}

// Filter by request status
if (in_array($status, ["Pending", "Approved", "Rejected"], true)) {
    $sql .= " AND sr.status = :status";
    $params["status"] = $status;
}

$sql .= " ORDER BY sr.request_date DESC";

// Execute query
$stmt = $conn->prepare($sql);
$stmt->execute($params);

$requests = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Count requests
$total = count($requests);
$pending = 0;
$approved = 0;
$rejected = 0;

foreach ($requests as $request) {
    if ($request["status"] == "Pending") {
        $pending++;
    } elseif ($request["status"] == "Approved") {
        $approved++;
    } elseif ($request["status"] == "Rejected") {
        $rejected++;
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard</title>
    <link rel="stylesheet" href="style.css">

    <style>
        .admin-container {
            width: 95%;
            margin: 35px auto;
        }

        .summary {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
            gap: 20px;
            margin-bottom: 30px;
        }

        .summary-card {
            background: white;
            padding: 25px;
            text-align: center;
            border-radius: 10px;
            box-shadow: 0 3px 12px rgba(0,0,0,0.1);
        }

        .summary-card h3 {
            color: darkblue;
        }

        .summary-card p {
            font-size: 30px;
            font-weight: bold;
        }

        .table-container {
            overflow-x: auto;
            background: white;
            padding: 20px;
            border-radius: 10px;
        }

        .admin-table {
            width: 100%;
            border-collapse: collapse;
            min-width: 900px;
        }

        .admin-table th {
            background: darkblue;
            color: white;
            padding: 14px;
        }

        .admin-table td {
            padding: 12px;
            border-bottom: 1px solid #ddd;
            text-align: center;
        }

        .admin-table tr:hover {
            background: #f0f4ff;
        }

        .status {
            font-weight: bold;
        }

        .pending { color: orange; }
        .approved { color: green; }
        .rejected { color: red; }
    </style>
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

<div class="admin-container">

    <h2>Welcome, Administrator!</h2>
    <p>Manage student campus service requests.</p>

    <div class="summary">

        <div class="summary-card">
            <h3>Total Requests</h3>
            <p><?php echo $total; ?></p>
        </div>

        <div class="summary-card">
            <h3>Pending</h3>
            <p class="pending"><?php echo $pending; ?></p>
        </div>

        <div class="summary-card">
            <h3>Approved</h3>
            <p class="approved"><?php echo $approved; ?></p>
        </div>

        <div class="summary-card">
            <h3>Rejected</h3>
            <p class="rejected"><?php echo $rejected; ?></p>
        </div>

    </div>

    <div class="table-container">

        <h2>All Student Requests</h2>
<form method="GET" action="admin_dashboard.php">

    <input
        type="text"
        name="search"
        placeholder="Search by student name..."
        value="<?php echo htmlspecialchars($_GET['search'] ?? ''); ?>"
    >

    <select name="status">
        <option value="">All Status</option>

        <option value="Pending"
            <?php if (($_GET['status'] ?? '') == 'Pending') echo 'selected'; ?>>
            Pending
        </option>

        <option value="Approved"
            <?php if (($_GET['status'] ?? '') == 'Approved') echo 'selected'; ?>>
            Approved
        </option>

        <option value="Rejected"
            <?php if (($_GET['status'] ?? '') == 'Rejected') echo 'selected'; ?>>
            Rejected
        </option>
    </select>

    <button type="submit">Search / Filter</button>

    <a href="admin_dashboard.php">Show All</a>

</form>
        <table class="admin-table">

            <tr>
                <th>ID</th>
                <th>Student Name</th>
                <th>Email</th>
                <th>Service</th>
                <th>Description</th>
                <th>Status</th>
                <th>Date</th>
                <th>Action</th>
            </tr>

            <?php if (count($requests) > 0): ?>

                <?php foreach ($requests as $request): ?>

                <tr>
                    <td><?php echo $request["request_id"]; ?></td>

                    <td>
                        <?php echo htmlspecialchars($request["full_name"]); ?>
                    </td>

                    <td>
                        <?php echo htmlspecialchars($request["email"]); ?>
                    </td>

                    <td>
                        <?php echo htmlspecialchars($request["service_name"]); ?>
                    </td>

                    <td>
                        <?php echo htmlspecialchars($request["description"]); ?>
                    </td>

                    <td class="status">
                        <?php echo htmlspecialchars($request["status"]); ?>
                    </td>

                    <td>
                        <?php echo htmlspecialchars($request["request_date"]); ?>
                    </td>
               <td>
    <a href="view_request.php?id=<?php echo $request['request_id']; ?>"
       class="view-btn">
        View Details
    </a>
</td>     
               <!-- Action buttons -->
<td>
    <?php if ($request["status"] == "Pending"): ?>

        <form action="backend/update_request.php" method="POST">

            <input type="hidden" name="request_id"
                   value="<?php echo $request['request_id']; ?>">

            <button type="submit" name="status"
                    value="Approved">Approve</button>

            <button type="submit" name="status"
                    value="Rejected">Reject</button>

        </form>

    <?php else: ?>

        Completed

    <?php endif; ?>
</td>     
                </tr>

                <?php endforeach; ?>

            <?php else: ?>

                <tr>
                    <td colspan="8">No student requests found.</td>
                </tr>

            <?php endif; ?>

        </table>

    </div>

</div>

</body>
</html>