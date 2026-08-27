<?php
session_start();
 
if (!isset($_SESSION['user_id'])) {
    include('../forcelogin.php'); 
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>View User Items</title>
    <link rel="stylesheet" href="../admin/admin.css">
    <link rel="stylesheet" href="../exchange/view-my-listing.css">
    <link rel="stylesheet" href="../exchange/browse-items.css">
</head>
<body>
<nav class="top-bar">
        <h1>ECOmmunity Administration</h1>
        <a href="../logout.php" id="signout">Sign Out</a>
    </nav>
        <ul class="admin-nav-menu">
            <li class="admin-nav-position"><a class="admin-link" href="../admin/admin.php">User Details</a></li>
            <li class="admin-nav-position"><a class="admin-link" href="../admin/item-details.php">Listing details</a></li>
            <li class="admin-nav-position"><a class="admin-link" href="../admin/participants-details.php">Event participants</a></li>
            <li class="admin-nav-position"><a class="admin-link" href="../admin/post-details.php">Post Details</a></li>
        </ul>

    <?php
        include('../connect.php'); 

        $user_id = $_SESSION['user_id']; 
        $sql = "SELECT item_id, item_name, item_condition, description, image, username FROM item INNER JOIN user ON item.user_id = user.user_id WHERE item.user_id != ?";

        $stmt = mysqli_prepare($connect, $sql);
        mysqli_stmt_bind_param($stmt, "i", $user_id);
        mysqli_stmt_execute($stmt);
        $result = mysqli_stmt_get_result($stmt);
    ?>

        <section>
            <div class="item-content">
                <section class="browse-items-box" id="view-my-list-box">
                    <?php
                    while ($row = mysqli_fetch_array($result)) {
                        $item_id =$row['item_id'];
                        $image_path = '../exchange/' . $row['image'];
                        echo '<div class="my-item-card">';
                        echo '<img src="' . $image_path . '" alt="Item Image">';
                        echo '<div class="item-details">';
                        echo '<h2>' . $row['item_name'] . '</h2>';
                        echo '<p><strong>Condition:</strong> ' . $row['item_condition'] . '</p>';
                        echo '<p><strong>Description:</strong> ' . $row['description'] . '</p>';
                        echo '<p><b>Posted By:</b> ' . $row['username'] . '</p>'; 
                        echo '<button id="delete-card-button" onclick="deleteItem('. $item_id .')">Delete</button>';
                        echo '</div>';
                        echo '</div>';
                    }
                    ?>
                </section>
            </div>
        </section>

    <script>
        function deleteItem(itemid) {
            if (!confirm("Are you sure you want to delete this user's item?")) return;

            fetch("../admin/admin-delete-items.php", {
                method: "POST",
                body:  new URLSearchParams({item_id: itemid})
            })
        
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    alert("Item deleted successfully!");
                    let itemCard = document.getElementById("item-" + itemid);
                    location.reload();
                } else {
                    alert("Error: " + data.error);
                }
            })
            .catch(error => {
                console.error("Fetch Error:", error);
                alert("An error occurred while deleting the item.");
            });
            }
    </script>
</body>
</html>