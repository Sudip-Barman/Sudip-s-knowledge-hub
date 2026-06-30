<?php
include("track_user.php");
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Login - Sudip's Knowledge Hub</title>
  <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;700&display=swap" rel="stylesheet">
  <style>
   * { box-sizing: border-box; }
    body {
      margin: 0;
      font-family: 'Roboto', sans-serif;
      background-color: #f4f4f4;
      color: #333;
      display: flex;
      flex-direction: column;
      min-height: 100vh;
      overflow-x: hidden;
    }
    header {
      background-color: #4CAF50;
      color: white;
      position: fixed;
      top: 0;
      width: 100%;
      z-index: 999;
      padding: 15px 30px;
      display: flex;
      justify-content: space-between;
      align-items: center;
      box-shadow: 0 3px 10px rgba(0, 0, 0, 0.2);
    }
    .header-title {
      font-size: 22px;
      font-weight: 700;
      text-align: center;
      flex: 1;
      margin-left: 40px;
    }
    .header-buttons {
      display: flex;
      gap: 10px;
    }
    .header-buttons a {
      background-color: white;
      color: #4CAF50;
      padding: 5px 10px;
      font-size: 12px;
      border: none;
      border-radius: 4px;
      cursor: pointer;
      font-weight: bold;
      text-decoration: none;
      transition: 0.3s;
    }
    .header-buttons a:hover {
      background-color: #e8f5e9;
    }
    .container {
      flex: 1;
      max-width: 700px;
      margin: 140px auto 80px;
      padding: 0 20px;
      text-align: center;
    }
    .profile-photo {
      width: 150px;
      height: 150px;
      border-radius: 50%;
      object-fit: cover;
      border: 4px solid #4CAF50;
      box-shadow: 0 4px 10px rgba(0,0,0,0.2);
    }
    .name {
      font-size: 22px;
      font-weight: bold;
      margin: 15px 0;
    }
    .intro {
      font-size: 18px;
      margin-top: 30px;
      margin-bottom: 20px;
    }
    input[type="text"],
    input[type="password"] {
      padding: 12px 15px;
      width: 80%;
      max-width: 300px;
      font-size: 16px;
      margin: 10px auto;
      display: block;
      border: 1.5px solid #4CAF50;
      border-radius: 6px;
      outline: none;
      transition: all 0.3s ease;
      box-shadow: 0 2px 5px rgba(0,0,0,0.1);
    }
    input:focus {
      border-color: #388e3c;
      box-shadow: 0 0 8px rgba(76, 175, 80, 0.5);
    }
    button {
      margin-top: 20px;
      padding: 12px 25px;
      font-size: 16px;
      background-color: #4CAF50;
      color: white;
      border: none;
      border-radius: 6px;
      cursor: pointer;
      transition: background-color 0.3s ease;
    }
    button:hover {
      background-color: #388e3c;
    }
    footer {
      background-color: #4CAF50;
      color: white;
      text-align: center;
      padding: 15px 10px;
      font-size: 16px;
      position: fixed;
      bottom: 0;
      width: 100%;
      box-shadow: 0 -3px 10px rgba(0, 0, 0, 0.2);
    }
    .fade-in {
      animation: fadeIn 1.5s ease;
    }
    @keyframes fadeIn {
      from { opacity: 0; transform: translateY(20px); }
      to { opacity: 1; transform: translateY(0); }
    }
    @media (max-width: 600px) {
      header {
        flex-direction: column;
        gap: 10px;
        text-align: center;
      }
      .header-buttons {
        justify-content: center;
      }
      .container {
        margin-top: 180px;
        margin-bottom: 100px;
      }
      footer {
        font-size: 14px;
      }
    }
    .mobile-register-link {
  display: none; /* Hide by default */
  font-size: 14px;
  margin-top: 10px;
}
.mobile-register-link a {
  color: #ff7043;
  text-decoration: none;
  font-weight: bold;
}
.mobile-register-link a:hover {
  text-decoration: underline;
}
@media only screen and (max-width: 768px) {
  .mobile-register-link {
    display: block;
  }
}
@media only screen and (max-width: 768px) {
  /* Mobile Background */
  body {
    background: linear-gradient(135deg, #b2ebf2, #00bcd4, #4dd0e1);
    background-size: 400% 400%;
    animation: aquaFlow 15s ease infinite;
  }
  /* Keep header and footer but recolor */
  header,
  footer {
    background-color: #00bcd4 !important;
    color: white !important;
  }
  .header-buttons {
    display: none !important;
  }
 .profile-photo {
  border-color: #00bcd4 !important;
  animation: floatGlow 4s ease-in-out infinite;
}
  /* Login button */
  button {
    background-color: #ff7043 !important; /* Coral orange */
    color: white;
    border: none;
    border-radius: 6px;
    box-shadow: 0 4px 10px rgba(255, 112, 67, 0.4);
  }
  button:hover {
    background-color: #f4511e !important; /* Deeper coral */
  }
  /* Show mobile registration link */
  .mobile-register-link {
    display: block;
  }
}
@keyframes floatGlow {
  0% {
    transform: translateY(0px);
    box-shadow: 0 0 10px rgba(0, 188, 212, 0.5);
  }
  50% {
    transform: translateY(-10px);
    box-shadow: 0 0 20px rgba(0, 188, 212, 0.8);
  }
  100% {
    transform: translateY(0px);
    box-shadow: 0 0 10px rgba(0, 188, 212, 0.5);
  }
}
  </style>
</head>
<body>
  <header>
    <div class="header-title">Sudip’s Knowledge Hub</div>
    <div class="header-buttons">
      <a href="registration.php">Register</a>
    </div>
  </header>

  <div class="container fade-in">
    <img src="loaded-img/logo.png" alt="Sudip's knowledge hub" class="profile-photo">
    <div class="name">Welcome Back!</div>
    <div class="intro">
      Hi! I am Sudip and I want to share my ideas with you. What is your name?
    </div>
    <form action="" method="POST" autocomplete="off">
      <input type="text" id="username" name="username" placeholder="Enter your username" required />
      <input type="password" id="password" name="password" placeholder="Enter your password" required />
      <div class="mobile-register-link">
          New user? <a href="registration.php">register</a>
      </div>

      <button type="submit" name="login">Login</button>
    </form>
  </div>
  <footer>
    © 2025 Sudip’s Knowledge Hub. All Rights Reserved.
  </footer>
 <div style="
  position: fixed;
  bottom: 5px;
  right: 10px;
  font-size: 10px;
  color: #555;
  z-index: 999;
  font-style: italic;
">
  <a href="admin_login.php" style="text-decoration: none; color: inherit;">
    ~ Sudip Barman
  </a>
</div>
<div id="login-loader" style="
  display: none;
  position: fixed;
  top: 0; left: 0;
  width: 100%; height: 100%;
  background: rgba(255, 255, 255, 0.9);
  z-index: 9999;
  align-items: center;
  justify-content: center;
  flex-direction: column;
  font-family: 'Roboto', sans-serif;
">

  <div style="
    border: 6px solid #ccc;
    border-top: 6px solid #4CAF50;
    border-radius: 50%;
    width: 50px; height: 50px;
    animation: spin 1s linear infinite;
  "></div>
  <p style="margin-top: 15px; font-weight: bold; color: #333;">Logging in...</p>
</div>

</body>
</html>
<?php
$ip = $_SERVER['REMOTE_ADDR'];
$check_ip = mysqli_query($conn, "SELECT * FROM blocked_ips WHERE ip_address = '$ip'");
if (mysqli_num_rows($check_ip) > 0) {
    die("Access denied. Your IP is blocked.");
}

if (isset($_POST['login'])) {
    $username = $_POST['username'];
    $password = $_POST['password'];

    // Check for blocked status in both tables
    $stmt = $conn->prepare("
        SELECT id, name, email, password, 'normal' AS user_type, is_blocked FROM form2 
        WHERE name = ? AND password = ?
        UNION
        SELECT id, name, email, password, 'creator' AS user_type, is_blocked FROM form3 
        WHERE name = ? AND password = ?
    ");

    $stmt->bind_param("ssss", $username, $password, $username, $password);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        $user = $result->fetch_assoc();

        if ($user['is_blocked']) {
            echo "<script>alert('Your account has been blocked by admin.');</script>";
        } else {
            $_SESSION['user_id']    = $user['id'];
            $_SESSION['user_name']  = $user['name'];
            $_SESSION['user_email'] = $user['email'];
            $_SESSION['user_type']  = $user['user_type'];

echo "<script>
    document.addEventListener('DOMContentLoaded', function () {
        sessionStorage.setItem('welcomeUser', '" . $user['name'] . "');
        var loader = document.getElementById('login-loader');
        if (loader) {
            loader.style.display = 'flex';
        }
        setTimeout(() => {
            window.location.href = 'index.php';
        }, 1000);
    });
</script>";
        }
    } else {
        echo "<script>alert('Invalid credentials');</script>";
    }

    $stmt->close();
}
?>
