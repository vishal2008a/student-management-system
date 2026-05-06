<?php
session_start();

if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit();
}
?>

<h2><?php echo $_SESSION['admin']; ?></h2>
<a href="logout.php">Logout</a>
