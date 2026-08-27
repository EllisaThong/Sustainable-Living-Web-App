<?php
session_start();
include('../connect.php'); 


if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['item_id'])) {
    $item_id = $_POST['item_id'];

    // Prepare the SQL delete statement
    $sql = "DELETE FROM item WHERE item_id = ?";
    $stmt = mysqli_prepare($connect, $sql);
    mysqli_stmt_bind_param($stmt, "i", $item_id);

    if (mysqli_stmt_execute($stmt)) {
        echo json_encode(["success" => true]);
    } else {
        echo json_encode(["success" => false, "error" => "Failed to delete item"]);
    }

    mysqli_stmt_close($stmt);
    exit();
} else {
    echo json_encode(["success" => false, "error" => "Invalid request"]);
    exit();
}
?>