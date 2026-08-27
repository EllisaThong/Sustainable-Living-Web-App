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
    <title>Browse Items</title>
    <link rel="stylesheet" href="browse-items.css"/>
    <link rel="stylesheet" href="../login/login.css" />
    <script>
    document.addEventListener("DOMContentLoaded", function () {
        document.querySelectorAll(".request-button").forEach(button => {
            button.addEventListener("click", function () {
                let my_listed_items = this.closest(".exchange-form");
                let dropmenu = my_listed_items.querySelector(".dropdown-container");
                this.style.display = "none"; 
                dropmenu.classList.remove("hidden"); 
            });
        });

        document.querySelectorAll(".exchange-form").forEach(form => {
            form.addEventListener("submit", function (event) {
                event.preventDefault(); 
                let formData = new FormData(this);

                fetch("fetch-items.php", {  
                    method: "POST",
                    body: formData
                    })
                    .then(response => response.json())
                    .then(data => {
                    alert(data.success || data.error); 
                    if (data.success) {
                        location.reload();
                    }
                })
                .catch(error => console.error("Error:", error));
            });
        });
    });
</script>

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
            $sql = "SELECT item_id, item_name, item_condition, description, image, username FROM item INNER JOIN user ON item.user_id = user.user_id WHERE item.user_id != ?";

            $stmt = mysqli_prepare($connect, $sql);
            mysqli_stmt_bind_param($stmt, "i", $user_id);
            mysqli_stmt_execute($stmt);
            $result = mysqli_stmt_get_result($stmt);
        ?>

    <section >
        <div class="item-content">
            <section class="browse-items-box">
                <?php
                while ($row = mysqli_fetch_array($result)) {
                    $image_path = '' . $row['image'];
                    echo '<div class="item-card">';
                    echo '<img src="' . $image_path . '" alt="Item Image">';
                    echo '<div class="item-details">';
                    echo '<h2>' . $row['item_name'] . '</h2>';
                    echo '<p><strong>Condition:</strong> ' . $row['item_condition'] . '</p>';
                    echo '<p><strong>Description:</strong> ' . $row['description'] . '</p>';
                    echo '<p><b>Posted By:</b> ' . $row['username'] . '</p>'; 
                    echo '<form class="exchange-form" action="change-item.php" method="POST">';
                    echo '<input type="hidden" name="request-exchange-item" value="' . $row['item_id'] . '">';
                    echo '<div class="dropdown-container hidden"><br>'; 
                    echo '<label for="user-item">Select Your Item to Exchange:</label>';
                    echo '<select class="dropdown" name="user_item_id" required>';
                                    
                    $inventory_sql = "SELECT item_id, item_name FROM item WHERE user_id = ?";
                    $inventory_stmt = mysqli_prepare($connect, $inventory_sql);
                    mysqli_stmt_bind_param($inventory_stmt, "i", $user_id);
                    mysqli_stmt_execute($inventory_stmt);
                    $inventory_result = mysqli_stmt_get_result($inventory_stmt);
                    
                    while ($user_item = mysqli_fetch_assoc($inventory_result)) {
                        echo '<option value="' . $user_item['item_id'] . '">' . $user_item['item_name'] . '</option>';
                    }
                    
                    echo '</select>';
                    echo '<button type="submit">Confirm Exchange</button>';
                    echo '</div>'; 
                    echo '<button type="button" class="request-button">Request</button>'; 
                    echo '</form>';                    
                    echo '</div>';
                    echo '</div>';
                }
                ?>
            </section>
        </div>
    </section>

    <input type="checkbox" id="menu-toggle" class="menu-checkbox">
    <label for="menu-toggle" class="open-sidebar-button">☰</label>

    <nav class="nav-menu">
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