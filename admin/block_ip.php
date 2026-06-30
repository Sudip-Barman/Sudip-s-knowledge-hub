<?php
include("connection.php");
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["ip"])) {
    $ip = $_POST["ip"];
    $stmt = $conn->prepare("INSERT IGNORE INTO blocked_ips (ip_address) VALUES (?)");
    $stmt->bind_param("s", $ip);
    if ($stmt->execute()) echo "blocked";
    else echo "error";
}
?>
