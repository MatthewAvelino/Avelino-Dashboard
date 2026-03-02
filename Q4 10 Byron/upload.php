<?php
session_start();

if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit();
}

if (isset($_FILES['gallery_image'])) {

    $target_dir = "uploads/";

    if (!file_exists($target_dir)) {
        mkdir($target_dir, 0777, true);
    }

    $file_name = time() . "_" . basename($_FILES["gallery_image"]["name"]);
    $target_file = $target_dir . $file_name;

    move_uploaded_file($_FILES["gallery_image"]["tmp_name"], $target_file);
}

header("Location: gallery.php");
exit();
?>