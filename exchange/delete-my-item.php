<?php
session_start();
include('../connect.php');

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    if (!isset($_SESSION['user_id'])) {
        echo json_encode(["success" => false, "error" => "User not logged in"]);
        exit();
    }

    $item_id = $_POST["item_id"];
    $user_id = $_SESSION['user_id'];
    $sql = "DELETE FROM item WHERE item_id = ? AND user_id = ?";
    $stmt = mysqli_prepare($connect, $sql);
    mysqli_stmt_bind_param($stmt, "ii", $item_id, $user_id);

    if (mysqli_stmt_execute($stmt)) {
        echo json_encode(["success" => true]);
    } else {
        echo json_encode(["success" => false, "error" => "Database delete failed."]);
    }

    mysqli_stmt_close($stmt);
    mysqli_close($connect);
}
?>
