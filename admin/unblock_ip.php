<?php
include("connection.php");
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["ip"])) {
    $ip = $_POST["ip"];
    $stmt = $conn->prepare("DELETE FROM blocked_ips WHERE ip_address = ?");
    $stmt->bind_param("s", $ip);
    if ($stmt->execute()) echo "unblocked";
    else echo "error";
}
?>
