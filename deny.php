<?php
// deny.php
include('db.php');

if (isset($_GET['id'])) {
    $visitor_id = $_GET['id'];
    
    // Update the visitor status to 'denied'
    $sql = "UPDATE visitors SET status = 'denied' WHERE id = '$visitor_id'";

    if ($conn->query($sql) === TRUE) {
        echo "Visitor denied!";
    } else {
        echo "Error: " . $conn->error;
    }
}
?>
