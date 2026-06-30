<?php
session_start();

$configPath = realpath(__DIR__ . '/config_493x_secret.php');
if ($configPath && file_exists($configPath)) {
    $config = include($configPath);
} else {
    exit("⚠️ Config file not loaded correctly.");
}

$correct_username = $config['admin_name'];
$correct_password = $config['admin_password'];

$max_attempts = 3;
$lock_duration = 120; // seconds

if (!isset($_SESSION['login_attempts'])) $_SESSION['login_attempts'] = 0;
if (!isset($_SESSION['lock_time'])) $_SESSION['lock_time'] = 0;

// Lockout check
if ($_SESSION['login_attempts'] >= $max_attempts) {
    $remaining = ($_SESSION['lock_time'] + $lock_duration) - time();
    if ($remaining > 0) {
        header("Location: login.php");
        exit();
    } else {
        $_SESSION['login_attempts'] = 0;
        $_SESSION['lock_time'] = 0;
    }
}

if (isset($_POST['login'])) {
    $username = trim($_POST['username']);
    $password = trim($_POST['password']);

if ($username === $correct_username && $password === $correct_password) {
    $_SESSION['admin'] = $username;
    $_SESSION['login_attempts'] = 0;
    $_SESSION['lock_time'] = 0;

    // ===== Admin Visit Tracking Starts Here =====
    include("connection.php"); // Adjust path if needed
    date_default_timezone_set("Asia/Kolkata");

    $user_name = $username;
    $user_ip = $_SERVER['REMOTE_ADDR'];
    $user_agent = $_SERVER['HTTP_USER_AGENT'];
    $visit_date = date("Y-m-d");
    $visit_time = date("H:i:s");
    $protectedAdminIP = '192.168.129.104'; // Replace if needed

    // Block check
    if ($user_ip !== $protectedAdminIP) {
        $checkBlocked = $conn->prepare("SELECT 1 FROM blocked_ips WHERE ip_address = ?");
        $checkBlocked->bind_param("s", $user_ip);
        $checkBlocked->execute();
        $checkBlocked->store_result();
        if ($checkBlocked->num_rows > 0) {
            // Blocked IPs are not tracked
            header("Location: login.php");
            exit();
        }
    }

    // Platform detection
    function getPlatform($agent) {
        $agent = strtolower($agent);
        if (strpos($agent, 'android') !== false) return "Android";
        if (strpos($agent, 'iphone') !== false || strpos($agent, 'ipad') !== false || strpos($agent, 'ipod') !== false) return "iOS";
        if (strpos($agent, 'windows') !== false) return "Windows";
        if (strpos($agent, 'macintosh') !== false || strpos($agent, 'mac os x') !== false) return "Mac";
        if (strpos($agent, 'linux') !== false) return "Linux";
        return "Other";
    }

    $platform = getPlatform($user_agent);

    // Geo lookup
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
    if (!isset($_SESSION['track_logged_for']) || $_SESSION['track_logged_for'] !== $user_name) {
        $_SESSION['track_logged_for'] = $user_name;

        $insert = "INSERT INTO visitor_hits (user_name, user_ip, visit_date, visit_time, user_agent, platform, country, city)
                   VALUES (?, ?, ?, ?, ?, ?, ?, ?)";
        $stmt = $conn->prepare($insert);
        $stmt->bind_param("ssssssss", $user_name, $user_ip, $visit_date, $visit_time, $user_agent, $platform, $country, $city);
        $stmt->execute();
    }
    // ===== Admin Visit Tracking Ends Here =====

    header("Location: admin/admin_dashboard.php");
    exit();
} else {
        $_SESSION['login_attempts'] += 1;
        if ($_SESSION['login_attempts'] >= $max_attempts) {
            $_SESSION['lock_time'] = time();
            header("Location: login.php");
            exit();
        } else {
            $error = "❌ Invalid username or password!";
        }
    }
}
?>


<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Admin Login - Sudip’s Knowledge Hub</title>
  <style>
    * {
      box-sizing: border-box;
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    }

    body {
      margin: 0;
      padding: 0;
      background: linear-gradient(to right, #b2ebf2, #00acc1);
      height: 100vh;
      display: flex;
      justify-content: center;
      align-items: center;
      overflow-x: hidden;
    }

    .login-box {
      background-color: white;
      background-image: url('loaded-img/logo.png'); /* Replace with your actual logo path */
      background-repeat: no-repeat;
      background-position: center 30px;
      background-size: 100px;
      padding: 130px 30px 30px;
      border-radius: 10px;
      box-shadow: 0 0 15px rgba(0,0,0,0.2);
      width: 300px;
      text-align: center;
      position: relative;
    }

    .login-box h2 {
      margin-bottom: 20px;
      color: #00796b;
      font-size: 22px;
    }

    .login-box input[type="text"],
    .login-box input[type="password"] {
      width: 100%;
      padding: 12px;
      margin-bottom: 18px;
      border: 1.5px solid #ccc;
      border-radius: 6px;
      font-size: 15px;
      transition: all 0.3s ease;
    }

    .login-box input:focus {
      border-color: #00796b;
      box-shadow: 0 0 6px rgba(0, 121, 107, 0.3);
      outline: none;
    }

    .login-box input[type="submit"] {
      background-color: #00796b;
      color: white;
      padding: 12px;
      width: 100%;
      border: none;
      border-radius: 6px;
      font-size: 16px;
      cursor: pointer;
      transition: background-color 0.3s ease;
    }

    .login-box input[type="submit"]:hover {
      background-color: #004d40;
    }

    .error {
      color: red;
      font-size: 14px;
      margin-top: 10px;
    }

    @media (max-width: 480px) {
      .login-box {
        padding: 130px 20px 30px;
        width: 90%;
      }

      .login-box h2 {
        font-size: 20px;
      }

      .login-box input[type="submit"] {
        font-size: 14px;
      }
    }
  </style>
</head>
<body>

  <div class="login-box">
    <h2>Admin Login</h2>
    <form method="POST">
      <input type="text" name="username" placeholder="Enter Username" required>
      <input type="password" name="password" placeholder="Enter Password" required>
      <input type="submit" name="login" value="Login">
    </form>
    <?php if (isset($error)) echo "<div class='error'>$error</div>"; ?>
  </div>

</body>
</html>
