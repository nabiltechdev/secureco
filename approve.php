<?php
// approve.php
include('db.php');

if (isset($_GET['id'])) {
    $visitor_id = $_GET['id'];
    
    // Update the visitor status to 'approved'
    $sql = "UPDATE visitors SET status = 'approved' WHERE id = '$visitor_id'";

    if ($conn->query($sql) === TRUE) {
        echo "Visitor approved!";
    } else {
        echo "Error: " . $conn->error;
    }
}
?>
