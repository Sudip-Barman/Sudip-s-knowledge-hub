<?php
session_start();
include("connection.php");
if (!isset($_SESSION['user_name'])) {
    header("Location: login.php");
    exit();
}
$ids = $_POST['id'];
$titles = $_POST['title'];
$descs = $_POST['description'];
$images = $_POST['image_url'];
$links = $_POST['link_url'];
$actives = isset($_POST['active']) ? $_POST['active'] : [];

foreach ($ids as $index => $id) {
    $id = (int)$id;

    // Check if slide is locked
    $checkLock = mysqli_query($conn, "SELECT locked_code FROM hero_sliders WHERE id = $id");
    $lockData = mysqli_fetch_assoc($checkLock);

    if (!empty($lockData['locked_code'])) {
        // Slide is locked, skip update
        continue;
    }

    // Proceed if not locked
    $title = mysqli_real_escape_string($conn, $titles[$index]);
    $desc = mysqli_real_escape_string($conn, $descs[$index]);
    $image = mysqli_real_escape_string($conn, $images[$index]);
    $link = mysqli_real_escape_string($conn, $links[$index]);
    $active = in_array($id, $actives) ? 1 : 0;

    $query = "UPDATE hero_sliders SET 
              title='$title', 
              description='$desc', 
              image_url='$image', 
              link_url='$link', 
              active=$active 
              WHERE id=$id";

    mysqli_query($conn, $query);
}

header("Location: creator_panel.php");
exit;
?>
