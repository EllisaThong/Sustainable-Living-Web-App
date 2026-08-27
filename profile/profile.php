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
    <link rel="stylesheet" href="../exchange/browse-items.css"/>
    <link rel="stylesheet" href="../login/login.css" />
    <link rel="stylesheet" href="../profile/profile.css"/>

    <title>Profile</title>
</head>

<body>
<img class="image2" src="../image1.webp">

<nav class="top-navigation-bar">
    <h1><a href="../homepage/homepage.php">ECOmmunity</a></h1>
</nav>

<?php 
include('../connect.php');

$user_id=$_SESSION['user_id'];
$sql= "SELECT user_id, username, email, gender FROM user WHERE user_id=?";
$stmt= mysqli_prepare($connect, $sql);
mysqli_stmt_bind_param($stmt,"i",$user_id);
mysqli_stmt_execute($stmt);
$result= mysqli_stmt_get_result($stmt)
?>

    <section>
        <div>
            <section >
                <?php
                if($row = mysqli_fetch_array($result)) {
                    echo '<div class="item-card" id="profile-card">';
                    if($row['gender'] ==="Female"){
                        echo '<img src="../profile/profile-picture/female-icon.png">';
                    }else{
                        echo'<img src="../profile/profile-picture/male-icon.jpg">';
                    }
                    echo '<p><strong>Username: </strong>'. $row['username'].'</p>';
                    echo'<p><strong>User_ID:    </strong>'.$row['user_id'];
                    echo '<p><strong>E-mail: </strong>'.$row['email'];
                    echo '<p><strong>Gender: </strong>'.$row['gender'];
                    echo '<form method="POST" action="../profile/delete-account.php">';
                    echo '<input type="hidden" name="user_id" value="' . $row['user_id'] . '">';
                    echo '<button id="delete-account-button" type="submit" name="delete">Delete Account</button>';
                    echo '</form>';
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