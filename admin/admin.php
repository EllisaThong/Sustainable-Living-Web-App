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
    <title>User Acoount Details</title>
    <link rel="stylesheet" href="../admin/admin.css">
    <link rel="stylesheet" href="../exchange/browse-items.css">
    <link rel="stylesheet" href="../profile/profile.css">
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

        $user_id=$_SESSION['user_id'];
        $sql= "SELECT user_id, username, password, email, gender FROM user WHERE user_id != ?";
        $stmt= mysqli_prepare($connect, $sql);

        mysqli_stmt_bind_param($stmt, "i", $user_id);
        mysqli_stmt_execute($stmt);
        $result = mysqli_stmt_get_result($stmt);

    ?>

    <section>
        <div>
            <section class="profile-items-box">
                <?php
                while($row = mysqli_fetch_array($result)) {
                    echo '<div class="item-cards" id="profile-card">';
                    if($row['gender'] ==="Female"){
                        echo '<img src="../profile/profile-picture/female-icon.png">';
                    }else{
                        echo'<img src="../profile/profile-picture/male-icon.jpg">';
                    }
                    echo '<p><strong>Username: </strong>'. $row['username'].'</p>';
                    echo'<p><strong>User_ID:    </strong>'.$row['user_id'];
                    echo '<p><strong>E-mail: </strong>'.$row['email'];
                    echo '<p><strong>Gender: </strong>'.$row['gender'];
                    echo '<form method="POST" action="../admin/admin-delete-acc.php">';
                    echo '<input type="hidden" name="user_id" value="' . $row['user_id'] . '">';
                    echo '<button id="delete-account-button" type="submit" name="delete">Delete Account</button>';
                    echo '</form>';
                    echo '</div>';
                }
                ?>
            </section>
        </div>
    </section>

</body>
</html>