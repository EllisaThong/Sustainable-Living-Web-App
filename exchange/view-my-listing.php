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
    <title>View My Listing Item</title>
    <link rel="stylesheet" href="../exchange/browse-items.css"/>
    <link rel="stylesheet" href="../login/login.css"/>
    <link rel="stylesheet" href="../exchange/view-my-listing.css"/>
    <link rel="stylesheet" href="../exchange/list-item.css"/> 
</head>
<body>
    <img class="image2" src="../image1.webp">

    <nav class="top-navigation-bar">
        <h1><a href="../homepage/homepage.php">ECOmmunity</a></h1>
    </nav>

    <ul class="nav-exchange-menu">
        <li class="nav-position"><a class="nav-link" href="../exchange/browse-item.php">Browse Items</a></li>
        <li class="nav-position"><a class="nav-link" href="../exchange/list-item.php">List My Items</a></li>
        <li class="nav-position"><a class="nav-link" href="../exchange/view-my-listing.php">View My Listing</a></li>
    </ul>

<?php
include('../connect.php'); 

$user_id = $_SESSION['user_id']; 
$sql = "SELECT item_id, item_name, item_condition, description, image, username FROM item INNER JOIN user ON item.user_id = user.user_id WHERE item.user_id = ?";

$stmt = mysqli_prepare($connect, $sql);
mysqli_stmt_bind_param($stmt, "i", $user_id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
?>

<section >
    <div class="item-content">
        <section class="browse-items-box" id="view-my-list-box">
            <?php
            while ($row = mysqli_fetch_array($result)) {
                $item_id =$row['item_id'];
                $image_path = '' . $row['image'];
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
        if (!confirm("Are you sure you want to delete this item?")) return;

        fetch("delete-my-item.php", {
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

    <input type="checkbox" id="menu-toggle" class="menu-checkbox">
    <label for="menu-toggle" class="open-sidebar-button" id="sidebar-button">☰</label>

    <nav class="nav-menu" id="view-my-list-nav-menu">
        <label for="menu-toggle" id="close-sidebar-button">✖</label>
        <ul>
            <li><a href="../homepage/homepage.php">ECOmmunity</a></li>
            <li><a href="../postforum/post.php">Post Forum</a></li>
            <li><a href="../exchange/browse-item.php">Exchange Items</a></li>
            <li><a href="../event/event.php">Event</a></li>
            <li><a href="../profile/profile.php">Profile</a></li>
            <a href="../logout.php" id="logout">Logout</a>
        </ul>
</body>
</html>