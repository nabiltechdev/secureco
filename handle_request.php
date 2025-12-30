<?php
session_start();
include 'db.php';

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'resident') {
    header("Location: login.php");
    exit();
}

$resident_code = $_SESSION['username'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $visitor_id = $_POST['visitor_id'] ?? null;
    $action = $_POST['action'] ?? null;

    // Only allow accepted or canceled
    if ($visitor_id && in_array($action, ['accepted', 'canceled'])) {
        // Confirm the visitor belongs to this resident
        $checkSql = "SELECT id FROM visitors WHERE id = ? AND resident_code = ?";
        $stmtCheck = $conn->prepare($checkSql);
        $stmtCheck->bind_param("is", $visitor_id, $resident_code);
        $stmtCheck->execute();
        $resultCheck = $stmtCheck->get_result();

        if ($resultCheck->num_rows === 1) {
            // Update the status
            $updateSql = "UPDATE visitors SET status = ? WHERE id = ?";
            $stmtUpdate = $conn->prepare($updateSql);
            $stmtUpdate->bind_param("si", $action, $visitor_id);
            if ($stmtUpdate->execute()) {
                $stmtUpdate->close();
                $stmtCheck->close();
                $conn->close();
                header("Location: resident_dashboard.php?msg=success");
                exit();
            } else {
                die("Error updating status: " . $stmtUpdate->error);
            }
        } else {
            die("Visitor not found or permission denied.");
        }
    } else {
        die("Invalid request.");
    }
} else {
    header("Location: resident_dashboard.php");
    exit();
}
