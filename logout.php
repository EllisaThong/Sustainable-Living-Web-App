<?php
session_start();    
session_destroy();
?>

<script>
    alert("Successfully Logged Out!");
    window.location.href = "login/login.php"; 
</script>