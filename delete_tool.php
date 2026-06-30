<?php
session_start();
include("connection.php");

if (!isset($_SESSION['user_name'])) {
    header("Location: login.php");
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['tool_id'])) {
    $tool_id = intval($_POST['tool_id']);
    $user_name = $_SESSION['user_name'];

    // Get user's email from form3
    $get_email = mysqli_query($conn, "SELECT email FROM form3 WHERE name = '$user_name' LIMIT 1");
    if ($get_email && mysqli_num_rows($get_email) > 0) {
        $row = mysqli_fetch_assoc($get_email);
        $user_email = $row['email'];

        // Verify ownership before deleting
        $check_owner = mysqli_query($conn, "SELECT * FROM free_tools WHERE id = $tool_id AND email = '$user_email' LIMIT 1");
        if (mysqli_num_rows($check_owner) > 0) {
            mysqli_query($conn, "DELETE FROM free_tools WHERE id = $tool_id");
        }
    }
}

header("Location: ".$_SERVER['HTTP_REFERER']);
exit();
