<?php
session_start();
include("connection.php");

if (!isset($_SESSION['admin'])) {
    exit("Unauthorized");
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $date = $_POST['date'] ?? null;
    $search = $_POST['search'] ?? null;

    if ($date) {
        $stmt = $conn->prepare("DELETE FROM visitor_hits WHERE visit_date = ?");
        $stmt->bind_param("s", $date);
    } elseif ($search) {
        $searchTerm = "%" . $search . "%";
        $stmt = $conn->prepare("DELETE FROM visitor_hits WHERE user_name LIKE ? OR user_ip LIKE ?");
        $stmt->bind_param("ss", $searchTerm, $searchTerm);
    } else {
        exit("Invalid request");
    }

    if ($stmt->execute()) {
        echo "success";
    } else {
        echo "error";
    }
}
?>
