<?php
session_start();

if (!isset($_SESSION['user'])) {
    header("Location: login.php");
}

if (isset($_GET['logout'])) {
    session_destroy();
    header("Location: index.html");
}
?>

<!DOCTYPE html>
<html>
<body>

<h2>Welcome <?= $_SESSION['user'] ?> 🎉</h2>

<a href="?logout=true">Logout</a>

</body>
</html>
