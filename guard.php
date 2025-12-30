<?php
session_start();
include 'db.php';

// Check guard session (optional)
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'guard') {
    header("Location: index.html");
    exit();
}

$sql = "SELECT visitors.id, visitors.visitor_name, visitors.status, users.username AS resident_username 
        FROM visitors 
        JOIN users ON visitors.resident_code = users.username
        ORDER BY visitors.id DESC";

$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Guard Dashboard</title>
    <style>
        table {
            width: 70%;
            margin: 30px auto;
            border-collapse: collapse;
        }
        th, td {
            padding: 10px;
            border: 1px solid #ccc;
            text-align: center;
        }
        th {
            background-color: #444;
            color: white;
        }
        .accepted {
            color: green;
            font-weight: bold;
        }
        .canceled {
            color: red;
            font-weight: bold;
        }
    </style>
</head>
<body>
    <h2 style="text-align:center;">Visitor Requests</h2>
    <table>
        <tr>
            <th>ID</th>
            <th>Visitor Name</th>
            <th>Resident</th>
            <th>Status</th>
        </tr>
        <?php while($row = $result->fetch_assoc()): ?>
        <tr>
            <td><?= htmlspecialchars($row['id']) ?></td>
            <td><?= htmlspecialchars($row['visitor_name']) ?></td>
            <td><?= htmlspecialchars($row['resident_username']) ?></td>
            <td class="<?= htmlspecialchars($row['status']) ?>"><?= ucfirst($row['status']) ?></td>
        </tr>
        <?php endwhile; ?>
    </table>
</body>
</html>
