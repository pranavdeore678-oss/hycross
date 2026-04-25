<?php
session_start();
if(!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit();
}
?>
<h2>Profile Page</h2>
<p>User: <?php echo $_SESSION['username']; ?></p>
<a href="dashboard.php">Back</a>