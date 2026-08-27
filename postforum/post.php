<?php
session_start();
include ("../connect.php");

$query = "SELECT * FROM posts ORDER BY created_at DESC";
$result = mysqli_query($connect, $query);

if (!$result) {
    die("Query failed: " . mysqli_error($connect));
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ECOmmunity Forum</title>
    <link rel="stylesheet" href="../login/login.css">    
    <link rel="stylesheet" href="../exchange/browse-items.css">
    <link rel="stylesheet" href="post.css">
</head>

<body>
    <img class="image2" src="../image1.webp">

    <nav class="top-navigation-bar">
        <h1><a href="../homepage/homepage.php">ECOmmunity</a></h1>
    </nav>

    <div class="container">
        <div class="header-row">
            <h1>Forum Post</h1>
            <button class="write-post-button" onclick="window.location.href='write_post.php'">Write a Post</button>
        </div>

        <div class="forum-content">
            <div class="forum-posts">
                <?php
                if (mysqli_num_rows($result) > 0) {
                    while ($row = mysqli_fetch_assoc($result)) {
                        echo '<div class="post-with-image">';
                        echo '<div class="post" id="post' . $row['id'] . '">';
                        echo '<h3>' . htmlspecialchars($row['topic']) . '</h3>';
                        echo '<p>' . nl2br(htmlspecialchars($row['content'])) . '</p>';
                        echo '<a href="javascript:void(0);" class="read-more" onclick="openPost(\'post' . $row['id'] . '\')">Read more</a>';
                        echo '</div>';
                        if (!empty($row['image_path'])) {
                            $image_path = htmlspecialchars($row['image_path']);
                            $absolute_path = realpath($image_path); 
                            echo '<div class="post-image">';
                            $image_path = '../postforum/uploads/' . basename($row['image_path']); 
                            echo '<img src="' . htmlspecialchars($image_path) . '" alt="' . htmlspecialchars($row['topic']) . '">';
                            echo '</div>';
                        }
                        
                        echo '</div>';
                    }
                    echo '<p>No more posts available.</p>';
                }
                ?>
            </div>
            </div>

        <div id="postModal" class="modal">
            <div class="modal-content">
                <span class="close" onclick="closePost()">&times;</span>
                <h2 id="modalTitle"></h2>
                <p id="modalContent"></p>
            </div>
        </div>

        <div id="imageModal" class="modal">
            <div class="modal-content">
                <span class="close" onclick="closeImageModal()">&times;</span>
                <img id="modalImage" src="" alt="Enlarged Image" style="width: 100%; max-width: 800px;">
            </div>
        </div>
    </div>

    <input type="checkbox" id="menu-toggle" class="menu-checkbox">
    <label for="menu-toggle" class="open-sidebar-button" id="sidebar-button">☰</label>

    <script>
        function openPost(postId) {
            const modal = document.getElementById('postModal');
            const modalTitle = document.getElementById('modalTitle');
            const modalContent = document.getElementById('modalContent');
            const postElement = document.getElementById(postId);
            const title = postElement.querySelector('h3').textContent;
            const content = postElement.querySelector('p').textContent;
            const formattedContent = content.replace(/\n/g, '<br>');

            modalTitle.textContent = title;
            modalContent.innerHTML = formattedContent; 
            modal.style.display = "block";
        }

        function closePost() {
            const modal = document.getElementById('postModal');
            modal.style.display = "none";
        }

        function openImageModal(imageSrc) {
            const modal = document.getElementById('imageModal');
            const modalImage = document.getElementById('modalImage');
            modalImage.src = imageSrc;
            modal.style.display = "block";
        }

        function closeImageModal() {
            document.getElementById('imageModal').style.display = "none";
        }

        window.onclick = function(event) {
            const modal = document.getElementById('postModal');
            if (event.target == modal) {
                modal.style.display = "none";
            }
        }
    </script>

    <input type="checkbox" id="menu-toggle" class="menu-checkbox">
    <label for="menu-toggle" class="open-sidebar-button" id="sidebar-button">☰</label>

    <nav class="nav-menu" id="mobile-nav-menu">
        <label for="menu-toggle" id="close-sidebar-button">✖</label>
        <ul>
            <li><a href="../homepage.php">ECOmmunity</a></li>
            <li><a href="../postforum/post.php">Post Forum</a></li>
            <li><a href="../exchange/browse-item.php">Exchange Items</a></li>
            <li><a href="../event/event.php">Event</a></li>
            <li><a href="../profile/profile.php">Profile</a></li>
            <a href="../logout.php" id="logout-button">Logout</a>
        </ul>
    </nav>
</body>
</html>