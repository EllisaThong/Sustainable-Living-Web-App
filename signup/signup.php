<?php
    $servername = "localhost"; 
    $username = "root"; 
    $password = ""; 
    $database = "rwdd"; 
    
    $connect = new mysqli($servername, $username, $password, $database);
    
    if ($connect->connect_error) {
        die("Connection failed: " . $connect->connect_error);
    }

    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $name = $_POST['username'];
        $password =($_POST['password']); 
        $email = $_POST['email'];
        $gender= $_POST['gender'];

        $result= $connect->query("SELECT * FROM user WHERE username='$name'");
        $defineUserName= ($result-> num_rows>0);
            if($defineUserName){
                echo '<script>alert("Username is already taken by another user. Please try another one."); window.location.href="../signup/signup.php";</script>';
            } else{
                if ($connect-> query ("INSERT INTO user (username, password, email, gender)VALUES ('$name', '$password', '$email', '$gender')" )){
                    echo '<script>alert ("sign up successfull!"); window.location.href="../login/login.php";</script>';
                } else{
                    echo '<script>alert ("Error. Please try again later.");</script>';
                }
            }
    }

    $connect->close();
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sign Up</title>
    <link rel="stylesheet" href="signup.css">
    <link rel="stylesheet" href="../login/login.css">
</head>

<body>
    <img class="image1" src="../image1.webp">
    <form method="POST" action="">
        <div class="signupwrapper">
            <b>SIGN UP</b>
            <div class="textcontainer">
                <input class="input_area" type="text" placeholder="Username" name='username' required>
                <input class="input_area" type="password" placeholder="Password" name='password' required>
                <input class="input_area" type="email" placeholder="Email" name='email' required>
                <div class="genderbtn">
                    Gender:
                    <div>
                        <input type="radio" value="Male" name="gender" id="male" required>
                        <label for="male">Male</label>
                    </div>
                    <div>
                        <input type="radio" value="Female" name="gender" id="female">
                        <label for="female">Female</label>
                    </div>
                </div>
            </div>
            <button class="signupbtn" type="submit" name="signupbutton">Sign Up</button>
            <p class="loginpage">Have an account? <a href="../login/login.php">Log in Here!</a></p>
        </div>
    </form>

</body>

</html>