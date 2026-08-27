<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    include('../forcelogin.php'); 
    exit();
}

include("../connect.php");
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $user_id = $_SESSION['user_id'] ?? null;
    $item_name = mysqli_real_escape_string($connect, $_POST['item-name']);
    $item_condition = mysqli_real_escape_string($connect, $_POST['item-condition']);
    $description = mysqli_real_escape_string($connect, $_POST['description']);

    $target_dir = "image/";
    $target_file = $target_dir . basename($_FILES["item-image"]["name"]);

    if (move_uploaded_file($_FILES["item-image"]["tmp_name"], $target_file)) {
        $sql = "INSERT INTO item (user_id, item_name, item_condition, description, image) 
                VALUES ('$user_id', '$item_name', '$item_condition', '$description', '$target_file')";

        if (mysqli_query($connect, $sql)) {
            echo "<script>alert('Item listed successfully!'); window.location.href = 'list-item.php?success=1';</script>";
            exit;
        } else {
            echo "<script>alert('Error: " . mysqli_error($connect) . "');</script>";
        }
    } else {
        echo "<script>alert('File upload failed. Please try again.');</script>";
    }
    
    mysqli_close($connect);
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>List Item</title>
    <link rel="stylesheet" href="list-item.css" />
    <link rel="stylesheet" href="browse-items.css"/>
    <link rel="stylesheet" href="../login/login.css" />
</head>
<body class="scrolldown_disable">
    <img class="image2" src="../image1.webp">

    <nav class="top-navigation-bar">
        <h1><a href="../homepage/homepage.php">ECOmmunity</a></h1>
    </nav>

    <ul class="nav-exchange-menu">
        <li class="nav-position"><a class="nav-link" href="../exchange/browse-item.php">Browse Items</a></li>
        <li class="nav-position"><a class="nav-link" href="../exchange/list-item.php">List My Items</a></li>
        <li class="nav-position"><a class="nav-link" href="../exchange/view-my-listing.php">View My Listing</a></li>
    </ul>

    <section id="list-items-box">
        <form method="POST" action="list-item.php" enctype="multipart/form-data">
            <div class="list-item-wrapper">
                <h2>LIST MY ITEMS</h2>
    
                <label for="item-image">UPLOAD an Image of your ITEM:</label>
                <input type="file" id="item-image" name="item-image" accept="image/*" required>

                <label for="item-name">ITEM NAME:</label>
                <input class="input_area" type="text"  placeholder="Enter Item Name" name="item-name" required>

                <label for="item-condition">ITEM CONDITION:</label>
                <select id="item-condition" name="item-condition" required>
                    <option value="Brand New">Brand New</option>
                    <option value="Lightly Used">Lightly Used</option>
                    <option value="Heavily Used">Heavily Used</option>
                    <option value="Faulty">Faulty</option>
                </select>

                <label for="description">DESCRIPTION:</label>
                <textarea id="description" name="description" placeholder="Enter item details..." required></textarea>

                <button class="listbtn" type="submit" name="listbutton">List Item</button>
            </div>
        </form>
    </section>

    <input type="checkbox" id="menu-toggle" class="menu-checkbox">
    <label for="menu-toggle" class="open-sidebar-button" id="sidebar-button">☰</label>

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