<?php
if (!isset($_SESSION['mySession'])) {
// Redirect to login page if session is not set
echo "<script>alert('Please login to explore our website!');window.location.href='../login/login.php';</script>";
exit();
}
?>