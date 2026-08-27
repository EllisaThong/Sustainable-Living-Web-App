<?php
session_start();
include ("../connect.php");

if ($connect->connect_error) {
    die("Connection failed: " . $connect->connect_error);
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ECOmmunity Home Page</title>
    <link rel="stylesheet" href="../login/login.css">    
    <link rel="stylesheet" href="../exchange/browse-items.css">
    <link rel="stylesheet" href="homepage.css">
</head>

<body>
    <img class="image2" src="../image1.webp">

    <nav class="top-navigation-bar">
        <h1><a href="../homepage/homepage.php">ECOmmunity</a></h1>
    </nav>

    <div class="center-content">
        <h2 class="welcome-title">Welcome to ECOmmunity</h2>
            <p class="welcome-subtitle">Connect with your community to share, exchange, and connect!!!</p>
            <div class="button-container-home">
                <a href="../postforum/post.php" class="button">
                    <img src="../homepage/picture/post_forum_img.png" alt="Post Icon">
                    Post Forum
                </a>
                <a href="../exchange/browse-item.php" class="button">
                    <img src="../homepage/picture/browse_items_img.png" alt="Browse Icon">
                    Exchange Items
                </a>
                <a href="../event/event.php" class="button">
                    <img src="../homepage/picture/event_img.jpeg" alt="Event Icon">
                    Events
                </a>
                <a href="../profile/profile.php" class="button">
                    <img src="../homepage/picture/profile_img.png" alt="Profile Icon">
                    Profile
                </a>
            </div>
        </div>
    
    <input type="checkbox" id="menu-toggle" class="menu-checkbox">
    <label for="menu-toggle" class="open-sidebar-button">☰</label>

    <nav class="nav-menu" id="mobile-nav-menu">
        <label for="menu-toggle" id="close-sidebar-button">✖</label>
        <ul>
        <li><a href="../homepage/homepage.php">ECOmmunity</a></li>
        <li><a href="../postforum/post.php">Post Forum</a></li>
        <li><a href="../exchange/browse-item.php">Exchange Items</a></li>
        <li><a href="../event/event.php">Event</a></li>
        <li><a href="../profile/profile.php">Profile</a></li>
        <a href="../logout.php" id="logout-button">Logout</a>
        </ul>
    </nav>
</body>
</html>