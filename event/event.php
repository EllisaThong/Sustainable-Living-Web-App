<?php 
session_start();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Event</title>
    <link rel="stylesheet" href="../event/event.css"/>
    <link rel="stylesheet" href="../exchange/browse-items.css"/>
    <link rel="stylesheet" href="../login/login.css" />
</head>
<body>
    <img class="image2" src="../image1.webp">

    <nav class="top-navigation-bar">
        <h1><a href="../homepage/homepage.php">ECOmmunity</a></h1>
    </nav>
    
    <div class="page-label">Event</div>


    <!-- Event Section -->
    <div class="event-container">

    <!-- Highlighted Event -->
    <div class="highlighted-event">
    <form action="joinevent.php" method="POST">
        <button type="submit">
            <img src="highlightedpic.jpg" alt="Join Event">
        </button>
    </form>
    </div>

    <!-- Small Boxes Event -->
    <div class="other-events">
        <form action="eventpic1.php" method="POST">
            <button type="submit">
                <img src="pic1.jpg" alt="Join Event" height="300" width="350">
            </button>
        </form>

        <form action="eventpic2.php" method="POST">
            <button type="submit">
                <img src="pic2.jpg" alt="Join Event" height="300" width="350">
            </button>
        </form>

        <form action="eventpic3.php" method="POST">
            <button type="submit">
                <img src="pic3.jpg" alt="Join Event" height="300" width="350">
            </button>
        </form>
    </div>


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