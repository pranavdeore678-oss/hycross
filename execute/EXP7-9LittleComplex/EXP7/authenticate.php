<?php
session_start();

// 1. Database connection
$conn = mysqli_connect("localhost", "root", "", "authdb");

// 2. Data check karein
if (isset($_POST['username']) && isset($_POST['password'])) {
    $user = $_POST['username'];
    $pass = $_POST['password'];

    // 3. SQL Query
    $sql = "SELECT * FROM users WHERE username='$user' AND password='$pass'";
    $result = mysqli_query($conn, $sql);

    // 4. Verification logic
    if(mysqli_num_rows($result) == 1) {
        $_SESSION['username'] = $user;
        setcookie("user", $user, time() + 3600);
        header("Location: dashboard.php");
        exit();
    } else {
        echo "Invalid Username or Password. <a href='login.php'>Try again</a>";
    }
}

mysqli_close($conn);
?>