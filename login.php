<?php
session_start();
include 'db.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = $_POST["username"];
    $password = $_POST["password"];

    // Case-insensitive username comparison
    $sql = "SELECT * FROM users WHERE LOWER(username) = LOWER(?)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $username);

    if ($stmt->execute()) {
        $result = $stmt->get_result();
        if ($result->num_rows === 1) {
            $user = $result->fetch_assoc();

            // Check plain-text password (for now)
            if (trim($password) === trim($user["password"])) {
                $_SESSION["user_id"] = $user["id"];
                $_SESSION["role"] = $user["role"];
                $_SESSION["username"] = $user["username"];

                // Redirect based on role
                switch ($user["role"]) {
                    case 'admin':
                        header("Location: admin.php");
                        break;
                    case 'guard':
                        header("Location: guard.php");
                        break;
                        case 'resident':
                            header("Location: resident_dashboard.php");
                            break;
                        
                    default:
                        echo "❌ Unknown role.";
                        break;
                }
                exit();
            } else {
                echo "❌ Incorrect password.";
            }
        } else {
            echo "❌ User not found.";
        }
    } else {
        echo "❌ Error executing query.";
    }

    $stmt->close();
}
?>
