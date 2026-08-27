
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Event 1</title>
    <link rel="stylesheet" href="../event/eventpic1.css"/>
    <link rel="stylesheet" href="../exchange/browse-items.css"/>
    <link rel="stylesheet" href="../login/login.css" />
</head>
<body>
<img class="image2" src="../image1.webp">

<nav class="top-navigation-bar">
    <h1><a href="../homepage/homepage.php">ECOmmunity</a></h1>
</nav>


    <!-- Main Section -->
    <div class="maincontent-container">

    <!-- Highlighted Event -->
    <div class="event-pic1">
        <img src="pic1.jpg" alt="Recycle Eco Workshop">
        <p>A Recycle Eco Workshop is a hands-on event focused on sustainable waste management and recycling. 
            Participants explore eco-friendly practices like upcycling, composting, and proper waste sorting. 
            Through interactive activities, the workshop promotes green habits and the importance of a circular economy for a healthier planet.
        </p>
    </div>

    <!-- Join Event -->
    <div class="join-event">
    <h2> Join Event </h2>

    <form action="" method="POST">
        <label for="item_to_bring">Item to Bring:</label>
        <input type="text" id="item" name="item_to_bring" placeholder="Enter an item to bring" required>

        <button type="submit" class="join-button">Join</button>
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

<?php
    session_start();
    include('../connect.php'); 

    if (!isset($_SESSION['user_id'])) {
        include('../forcelogin.php'); 
        exit();
    }

    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $user_id = $_SESSION['user_id']; 

        if (empty($_POST['item_to_bring'])) {  
            exit;
        }

        $item_to_bring = $_POST['item_to_bring']; 

        $sql = "INSERT INTO eventparticipants (user_id, item_to_bring) VALUES (?, ?)";
        $stmt = $connect->prepare($sql);

        if ($stmt) {
            $stmt->bind_param("is", $user_id, $item_to_bring);
            if ($stmt->execute()) {
                echo '<script>"Successfully registered for the event!";</script>';
            } else {
                echo "Error: " . $stmt->error;
            }
            $stmt->close();
        } else {
            echo'<script> "Error registering for the event!";</script>';
        }

        $connect->close();
    }
?>