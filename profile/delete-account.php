<?php
session_start();
include('../connect.php'); 

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['delete'])) {
    $user_id = intval($_POST['user_id']); 

    $sql = "DELETE FROM user WHERE user_id = ?";
    $stmt = $connect->prepare($sql);

    if ($stmt) {
        $stmt->bind_param("i", $user_id);
        if ($stmt->execute()) {
            echo "<script>alert('account deleted successfully!');window.location.href='../login/login.php';</script>";
            exit(); 
        } else {
            echo "Error: " . $stmt->error;
        }
        $stmt->close();
    } else {
        echo "Error deleting account.";
    }

    $connect->close();
} else {
    echo "Invalid request.";
}
?>


