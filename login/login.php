<?php
session_start();
include("../connect.php");

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = mysqli_real_escape_string($connect, $_POST['username']);
    $password = mysqli_real_escape_string($connect, $_POST['password']);

    $sql = "SELECT * FROM user WHERE username='$username'";
    $result = mysqli_query($connect, $sql);

    if ($result && mysqli_num_rows($result) > 0) { 
        $row = mysqli_fetch_assoc($result);

        if (isset($row['user_id']) && $password === $row['password']) {
            $_SESSION['user_id'] = $row['user_id']; 
            session_regenerate_id(true);

            if($username ==="admin"&& $row['user_id']==8) {
                echo"<script> alert('Login sucessfull'); window.location.href='../admin/admin.php'; </script>";
            }
            else{
                echo "<script>
                        alert('Login successful!');
                        window.location.href = '../homepage/homepage.php';
                    </script>";
            }
            exit;
        } else {
            echo "<script>alert('Invalid username or password');</script>";
        }
    } else {
        echo "<script>alert('User not found');</script>";
    }

    mysqli_close($connect);
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
    <link rel="stylesheet" href="../login/login.css" />
</head>

<body>
    <img class="image1" src="../image1.webp">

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
    </ul>

    
    </nav>
        <form method="POST">
            <div class="login-container" >
                <p><b>WELCOME</b></p>
                <div class=loginbox>
                    <input type="text" name="username"required >
                    <label for="">Username</label>
                </div>

                <div class="loginbox">
                    <input type="password" name="password"required>
                    <label for="">Password</label>
                </div>
                <br>
                <div class="button-container">
                    <button type="login" id="login">Login</button> <br>
                    <button type="signup" id="signup"><a href="../signup/signup.php">Sign Up Here!</a></button>
                </div>
            </div>
        </form>

</body>

</html>