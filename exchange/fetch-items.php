<?php
session_start();
include('../connect.php');

if (!isset($_SESSION['user_id'])) {
    echo json_encode(["error" => "User not logged in"]);
    exit();
}

$userID = $_SESSION['user_id'];
$exchangeItemId = $_POST['request-exchange-item']; 
$useritemID = $_POST['user_item_id']; 

// Verify that both items exist and belong to the correct users
$checkQuery = "SELECT item_id, user_id FROM item WHERE item_id IN (?, ?)";
$checkStmt = $connect->prepare($checkQuery);
$checkStmt->bind_param("ii", $exchangeItemId, $useritemID);
$checkStmt->execute();
$checkResult = $checkStmt->get_result();

$itemOwners = [];
while ($row = $checkResult->fetch_assoc()) {
    $itemOwners[$row['item_id']] = $row['user_id'];
}

// Ensure both items exist and belong to their respective users
if (!isset($itemOwners[$exchangeItemId]) || !isset($itemOwners[$useritemID])) {
    echo json_encode(["error" => "One or both items do not exist."]);
    exit();
}

if ($itemOwners[$exchangeItemId] == $userID || $itemOwners[$useritemID] != $userID) {
    echo json_encode(["error" => "Invalid exchange request."]);
    exit();
}

// Swap user_id values between the two items to exchange
$updateQuery = "UPDATE item SET user_id = CASE 
                    WHEN item_id = ? THEN ?
                    WHEN item_id = ? THEN ?
                END
                WHERE item_id IN (?, ?)";

$updateStmt = $connect->prepare($updateQuery);
$updateStmt->bind_param("iiiiii", $exchangeItemId, $userID, $useritemID, $itemOwners[$exchangeItemId], $exchangeItemId, $useritemID);

if ($updateStmt->execute()) {
    echo json_encode(["success" => "Exchange successful!"]);
} else {
    echo json_encode(["error" => "Exchange failed."]);
}

$connect->close();
?>
