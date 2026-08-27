<?php
session_start();
include('../connect.php'); 

$user_id = $_SESSION['user_id'];

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['delete'])) {
    $id = $_POST['id']; 

    $sql= "DELETE FROM posts WHERE id = ?";
    $stmt = $connect->prepare($sql);

    if ($stmt) {
        $stmt->bind_param("i", $id); 
        if ($stmt->execute()) {
            echo "<script>alert('Post deleted successfully!'); window.location.href='post-details.php';</script>";
            exit();
        } else {
            echo "<script>alert('Failed to delete post.');</script>";
        }
        $stmt->close();
    } else {
        echo "Error preparing statement.";
    }
    $connect->close();
}

$sql = "SELECT posts.id, posts.topic, posts.image_path, user.username, posts.created_at 
        FROM posts
        INNER JOIN user ON posts.user_id = user.user_id 
        WHERE posts.user_id != ?";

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
    <title>Posts Details</title>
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
                $id = $row['id']; 
                $image_path = '' . $row['image_path'];
                $topic = ($row['topic']); 
                $username = ($row['username']); 
                $created_at = $row['created_at'];

                echo '<div class="my-item-card">';
                echo '<div class="item-details">';
                echo '<h3>Post ID: ' . $id . '</h3>';
                echo '<img src="' . $image_path . '" alt="Post Image">';
                echo '<p>Topic: ' . $topic . '</p><br>';
                echo '<p>Username: ' . $username . '</p>';
                echo '<p>Posted at: ' . $created_at . '</p>';
                echo '<form action="" method="POST">';
                echo '<input type="hidden" name="id" value="' . $id . '">'; 
                echo '<button id="delete-card-button" type="submit" name="delete">Delete</button>'; 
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