<?php
session_start();
include("connection.php");
if (!isset($_SESSION['user_name'])) {
    header("Location: login.php");
    exit();
}
// Check access
if (!isset($_SESSION['user_type']) || $_SESSION['user_type'] !== 'creator') {
    exit(); // silent failure for unauthorized access
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !isset($_POST['id'], $_POST['table'])) {
    exit(); // invalid request
}

$id = intval($_POST['id']);
$table = $_POST['table'];
$allowedTables = ['form', 'form4'];

if (!in_array($table, $allowedTables)) {
    exit();
}

$user_name = $_SESSION['user_name'];
$stmt = $conn->prepare("SELECT email FROM form3 WHERE name = ?");
$stmt->bind_param("s", $user_name);
$stmt->execute();
$result = $stmt->get_result();
$user = $result->fetch_assoc();

if (!$user) exit();

$email = $user['email'];

// Confirm ownership
$query = $conn->prepare("SELECT * FROM `$table` WHERE id = ? AND email = ?");
$query->bind_param("is", $id, $email);
$query->execute();
$contentResult = $query->get_result();

if ($contentResult->num_rows === 0) exit();

$row = $contentResult->fetch_assoc();
if (!empty($row['image'])) {
    $imageDir = ($table === 'form') ? 'img-diagram1/' : 'img-diagram2/';
    $filePath = $imageDir . $row['image'];
    if (file_exists($filePath)) {
        unlink($filePath);
    }
}

// Delete entry
$delete = $conn->prepare("DELETE FROM `$table` WHERE id = ?");
$delete->bind_param("i", $id);
$delete->execute();

exit(); // no echo
?>
