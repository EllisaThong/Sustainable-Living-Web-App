<?php
session_start();
 
include('../connect.php'); 

$user_id = $_SESSION['user_id'];

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['participant_id'])) {
    $participant_id = $_POST['participant_id'];

    $stmt = mysqli_prepare($connect, "DELETE FROM eventparticipants WHERE participant_id = ?");
    mysqli_stmt_bind_param($stmt, "i", $participant_id);

    if (mysqli_stmt_execute($stmt)) {
        echo "<script>alert('Participant rejected successfully!'); window.location.href='participants-details.php';</script>";
        exit();
    } else {
        echo "<script>alert('Failed to reject participant.');</script>";
    }
    mysqli_stmt_close($stmt);
}

$sql = "SELECT eventparticipants.participant_id, eventparticipants.item_to_bring, user.user_id, user.username 
        FROM eventparticipants 
        INNER JOIN user ON eventparticipants.user_id = user.user_id 
        WHERE eventparticipants.user_id != ?";

$stmt = mysqli_prepare($connect, $sql);
mysqli_stmt_bind_param($stmt, "i", $user_id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Event Participants Details</title>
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

        <section>
    <div class="item-content">
        <section class="browse-items-box" id="view-my-list-box">
        <?php
            while ($row = mysqli_fetch_array($result)) {
                $participant_id = $row['participant_id']; 
                $username = ($row['username']); 
                $user_id = $row['user_id']; 
                $item_to_bring = ($row['item_to_bring']); 

                echo '<div class="my-item-card">';
                echo '<div class="item-details">';
                echo '<h3>Participant ID: ' . $participant_id . '</h3>';
                echo '<p>Username: ' . $username . '</p>';
                echo '<p>User ID: ' . $user_id . '</p>';
                echo '<p>Item: ' . $item_to_bring . '</p><br>';
                echo '<form action="" method="POST">';
                echo '<input type="hidden" name="participant_id" value="' . $participant_id . '">';
                echo '<button id="delete-card-button"  type="submit">Reject</button>';
                echo '</form>';
                echo '</div>';
                echo '</div>';
            }
            ?>
        </section>
    </div>
</section>
        </section>
    </div>
</section>


   
            

 
</body>
</html>