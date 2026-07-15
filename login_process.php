<?php
session_start();

$username = $_POST['username'];
$password = $_POST['password'];

// Default Admin Login
if ($username == "admin" && $password == "admin123") {
    $_SESSION['admin'] = $username;
    header("Location:dashboard.php");
    exit();
} else {
    echo "<script>
            alert('Invalid Username or Password');
            window.location='login.php';
          </script>";
}
?>