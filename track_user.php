<?php
session_start();
date_default_timezone_set("Asia/Kolkata");
include("connection.php");

if (!isset($_SESSION['user_name'])) return;

$user_name = $_SESSION['user_name'];
$user_ip = $_SERVER['REMOTE_ADDR'];
$user_agent = $_SERVER['HTTP_USER_AGENT'];
$visit_date = date("Y-m-d");
$visit_time = date("H:i:s");

$protectedAdminIP = '192.168.129.104';

if ($user_ip !== $protectedAdminIP) {
    $checkBlocked = $conn->prepare("SELECT 1 FROM blocked_ips WHERE ip_address = ?");
    $checkBlocked->bind_param("s", $user_ip);
    $checkBlocked->execute();
    $checkBlocked->store_result();
    if ($checkBlocked->num_rows > 0) exit;
}

// Detect platform
function getPlatform($agent) {
    $agent = strtolower($agent);
    if (strpos($agent, 'android') !== false) return "Android";
    if (strpos($agent, 'iphone') !== false || strpos($agent, 'ipad') !== false || strpos($agent, 'ipod') !== false) return "iOS";
    if (strpos($agent, 'windows') !== false) return "Windows";
    if (strpos($agent, 'macintosh') !== false || strpos($agent, 'mac os x') !== false) return "Mac";
    if (strpos($agent, 'linux') !== false) return "Linux";
    return "Other";
}

// GeoIP
$geo = @file_get_contents("http://ip-api.com/json/$user_ip");
if ($geo !== false) {
    $geoData = json_decode($geo);
    $country = $geoData->country ?? 'Unknown';
    $city = $geoData->city ?? 'Unknown';
} else {
    $country = 'Unknown';
    $city = 'Unknown';
}

// Track only once per session
$sessionKey = "track_logged_for_" . $user_name;
if (!isset($_SESSION[$sessionKey])) {
    $_SESSION[$sessionKey] = true;
    $platform = getPlatform($user_agent);
    $insert = "INSERT INTO visitor_hits (user_name, user_ip, visit_date, visit_time, user_agent, platform, country, city)
               VALUES (?, ?, ?, ?, ?, ?, ?, ?)";
    $stmt = $conn->prepare($insert);
    $stmt->bind_param("ssssssss", $user_name, $user_ip, $visit_date, $visit_time, $user_agent, $platform, $country, $city);
    $stmt->execute();
}
?>
