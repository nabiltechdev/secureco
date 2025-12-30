<?php
session_start();
include('db.php');

if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit();
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $visitor_name = $_POST['visitor_name'];
    $visit_date = $_POST['visit_date'];
    $vehicle_info = $_POST['vehicle_info'];
    $resident_id = $_SESSION['user_id'];

    $sql = "INSERT INTO visitors (name, vehicle_info, visit_date, resident_id) 
            VALUES (?, ?, ?, ?)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("sssi", $visitor_name, $vehicle_info, $visit_date, $resident_id);

    if ($stmt->execute()) {
        echo "<p style='color:green;'>Visitor request submitted successfully!</p>";
    } else {
        echo "<p style='color:red;'>Error: " . $stmt->error . "</p>";
    }

    $stmt->close();
    $conn->close();
}
?>

<form action="visitor_request.php" method="POST">
    <input type="text" name="visitor_name" placeholder="Visitor Name" required>
    <input type="text" name="vehicle_info" placeholder="Vehicle Info" required>
    <input type="date" name="visit_date" required>
    <button type="submit">Submit Visitor Request</button>
</form>
