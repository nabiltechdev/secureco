<?php
// admin.php
session_start();
include('db.php');

// Check if user is logged in and is an admin
if (!isset($_SESSION['username']) || $_SESSION['role'] !== 'admin') {
    header("Location: login.php");
    exit();
}

// Fetch all logs
$sql = "SELECT * FROM logs";
$result = $conn->query($sql);
?>

<h1>Visitor Logs</h1>
<table>
    <tr>
        <th>Visitor Name</th>
        <th>Guard</th>
        <th>Check-in</th>
        <th>Check-out</th>
    </tr>

<?php
while ($row = $result->fetch_assoc()) {
    echo "<tr>";
    echo "<td>" . $row['visitor_id'] . "</td>";
    echo "<td>" . $row['guard_id'] . "</td>";
    echo "<td>" . $row['check_in_time'] . "</td>";
    echo "<td>" . $row['check_out_time'] . "</td>";
    echo "</tr>";
}

?>

</table>
