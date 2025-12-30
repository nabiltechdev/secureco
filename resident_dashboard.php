<?php
session_start();
include 'db.php';

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'resident') {
    header("Location: login.php");
    exit();
}

$resident_code = $_SESSION['username'];

$sql = "SELECT id, visitor_name, visit_date, vehicle_info, status FROM visitors WHERE resident_code = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("s", $resident_code);
$stmt->execute();
$result = $stmt->get_result();
?>

<!DOCTYPE html>
<html>
<head>
    <title>Resident Dashboard</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f9f9f9;
            margin: 20px;
        }
        h2 {
            color: #333;
            margin-bottom: 20px;
        }
        table {
            border-collapse: collapse;
            width: 100%;
            background: #fff;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
        }
        th, td {
            border: 1px solid #ddd;
            padding: 12px 15px;
            text-align: left;
        }
        th {
            background-color: #4CAF50;
            color: white;
        }
        tr:nth-child(even) {
            background-color: #f2f2f2;
        }
        button {
            background-color: #4CAF50;
            color: white;
            border: none;
            padding: 7px 14px;
            margin: 0 3px;
            cursor: pointer;
            border-radius: 4px;
            font-size: 14px;
        }
        button:hover {
            background-color: #45a049;
        }
        form {
            margin: 0;
        }
        p {
            font-size: 16px;
            color: #666;
        }
    </style>
</head>
<body>
<h2>Visitor Requests for <?= htmlspecialchars($resident_code) ?></h2>

<?php if ($result->num_rows === 0): ?>
    <p>No visitor requests found.</p>
<?php else: ?>
    <table>
        <thead>
            <tr>
                <th>Visitor Name</th>
                <th>Visit Date</th>
                <th>Vehicle Info</th>
                <th>Status</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
        <?php while ($row = $result->fetch_assoc()): ?>
            <tr>
                <td><?= htmlspecialchars($row['visitor_name']) ?></td>
                <td><?= htmlspecialchars($row['visit_date']) ?></td>
                <td><?= htmlspecialchars($row['vehicle_info']) ?></td>
                <td><?= htmlspecialchars($row['status'] ?: 'Pending') ?></td>
                <td>
                    <?php if (empty($row['status']) || strtolower($row['status']) === 'pending'): ?>
                        <form action="handle_request.php" method="post" style="display:inline;">
                            <input type="hidden" name="visitor_id" value="<?= $row['id'] ?>">
                            <button type="submit" name="action" value="accepted">Accept</button>
                            <button type="submit" name="action" value="canceled">Cancel</button>
                        </form>
                    <?php else: ?>
                        <?= ucfirst(htmlspecialchars($row['status'])) ?>
                    <?php endif; ?>
                </td>
            </tr>
        <?php endwhile; ?>
        </tbody>
    </table>
<?php endif; ?>

</body>
</html>

<?php
$stmt->close();
$conn->close();
?>
