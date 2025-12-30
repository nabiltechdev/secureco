<?php
include 'db.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $visitorName = $_POST["visitor_name"];
    $residentCode = $_POST["resident_code"];
    $visitDate = $_POST["visit_date"];
    $vehicle = $_POST["vehicle_info"];
    $notes = $_POST["notes"];

    $sql = "INSERT INTO visitors (visitor_name, resident_code, visit_date, vehicle_info, notes)
            VALUES (?, ?, ?, ?, ?)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("sssss", $visitorName, $residentCode, $visitDate, $vehicle, $notes);

    if ($stmt->execute()) {
        echo "<p style='color:green;'>✅ Request submitted successfully!</p>";
    } else {
        echo "<p style='color:red;'>❌ Error submitting request: " . $stmt->error . "</p>";
    }

    $stmt->close();
    $conn->close();
}
?>
