<?php
session_start();
if(!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit();
}
?>
<!DOCTYPE html>
<html>
<body>
    <h2>Welcome <?php echo $_SESSION['username']; ?></h2>
    <a href="profile.php">Profile</a> | <a href="logout.php">Logout</a>
</body>
</html>