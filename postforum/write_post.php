<?php
session_start();
include ("../connect.php");

if (!isset($_SESSION['user_id'])) {
    include('../forcelogin.php'); 
    exit();
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $user_id = $_SESSION['user_id'];
    $topic = mysqli_real_escape_string($connect, $_POST['topic']);
    $content = mysqli_real_escape_string($connect, $_POST['content']);

    if (empty($topic) || empty($content) || !isset($_FILES['image']) || $_FILES['image']['error'] != 0) {
        echo "All fields are required, including the image.";
    } else {
        if (isset($_FILES['image']) && $_FILES['image']['error'] == 0) {
            $target_dir = "uploads/"; 
            $target_dir = __DIR__ . "/uploads/"; // Absolute path
            $target_file = $target_dir . basename($_FILES['image']['name']);

            $imageFileType = strtolower(pathinfo($target_file, PATHINFO_EXTENSION));

            $check = getimagesize($_FILES['image']['tmp_name']);
            if ($check !== false) {
                if ($_FILES['image']['size'] <= 5 * 1024 * 1024) {
                    if ($imageFileType == "jpg" || $imageFileType == "jpeg" || $imageFileType == "png" || $imageFileType == "gif") {
                        if (move_uploaded_file($_FILES['image']['tmp_name'], $target_file)) {
                            $image_path = $target_file;
                            $query = "INSERT INTO posts (topic, content, image_path, user_id) VALUES ('$topic', '$content', '$image_path', '$user_id')";

                        } else {
                            echo "Error uploading image.";
                        }
                    } else {
                        echo "Only JPG, JPEG, PNG, and GIF files are allowed.";
                    }
                } else {
                    echo "Image size must be less than 5MB.";
                }
            } else {
                echo "File is not an image.";
            }
        } else {
            echo "Error uploading image.";
        }
    }

    if (!empty($topic) && !empty($content)) {
        $query = "INSERT INTO posts (topic, content, image_path, user_id) VALUES ('$topic', '$content', '$image_path', '$user_id')";
        if (mysqli_query($connect, $query)) {
            header("Location: post.php");
            exit();
        } else {
            echo "Error: " . $query . "<br>" . mysqli_error($connect);
        }
    } else {
        echo "Topic and content are required.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Write a Post - ECOmmunity</title>
    <link rel="stylesheet" href="../login/login.css">    
    <link rel="stylesheet" href="../exchange/browse-items.css">
    <link rel="stylesheet" href="write_post.css">

</head>
<body>
    <img class="image2" src="../image1.webp">

    <nav class="top-navigation-bar">
        <h1><a href="../homepage/homepage.php">ECOmmunity</a></h1>
    </nav>

    <div class="container">
        <h1>
            <a href="post.php" class="arrow" onclick="console.log('Back button clicked');">&#8592;</a> Write a Post
        </h1>
        
        <div class="new-post">
            <form method="POST" action="write_post.php" enctype="multipart/form-data">
                <label for="topic">Title:</label>
                <input type="text" id="topic" name="topic" placeholder="Enter post title" required>
                
                <label for="content">Content:</label>
                <textarea id="content" name="content" rows="5" placeholder="Write your post here..." required></textarea>
                
                <label for="image">Upload Image:</label>
                <input type="file" id="image" name="image" accept="image/*" required>
                
                <button type="submit">Post</button>
                <a href="post.php"></a>
            </form>
        </div>
    </div>

    <input type="checkbox" id="menu-toggle" class="menu-checkbox">
    <label for="menu-toggle" class="open-sidebar-button">☰</label>

    <nav class="nav-menu" id="mobile-menu">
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