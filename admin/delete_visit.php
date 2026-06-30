<?php
session_start();
include("connection.php");

if (!isset($_SESSION['admin'])) {
    exit("Unauthorized access");
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['ip']) && isset($_POST['date']) && isset($_POST['time'])) {
    $ip = $_POST['ip'];
    $date = $_POST['date'];
    $time = $_POST['time'];

    $stmt = $conn->prepare("DELETE FROM visitor_hits WHERE user_ip = ? AND visit_date = ? AND visit_time = ?");
    $stmt->bind_param("sss", $ip, $date, $time);

    if ($stmt->execute()) {
        echo "deleted";
    } else {
        echo "error";
    }
} else {
    echo "invalid";
}
?>
