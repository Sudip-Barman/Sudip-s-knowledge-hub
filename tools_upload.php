<?php
session_start();
include("connection.php");
if (!isset($_SESSION['user_name'])) {
    header("Location: login.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Upload Tool</title>
  <style>
    * {
      box-sizing: border-box;
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    }

    body {
      margin: 0;
      padding: 0;
      height: 100vh;
      background: linear-gradient(135deg, #00bcd4, #4dd0e1);
      display: flex;
      align-items: center;
      justify-content: center;
      overflow-x: hidden;
    }

    .container {
      background: #fff;
      padding: 40px 35px;
      border-radius: 20px;
      width: 360px;
      max-width: 95vw;
      box-shadow: 0 10px 30px rgba(0, 0, 0, 0.2);
    }

    h2 {
      text-align: center;
      margin-bottom: 25px;
      color: #333;
    }

    .input-group {
      position: relative;
      margin-bottom: 20px;
    }

    .input-group input {
      width: 100%;
      padding: 12px 10px;
      padding-left: 12px;
      font-size: 16px;
      border: 1px solid #ccc;
      border-radius: 8px;
      outline: none;
      background: none;
    }

    .input-group label {
      position: absolute;
      top: 50%;
      left: 12px;
      transform: translateY(-50%);
      background: #fff;
      padding: 0 5px;
      color: #777;
      pointer-events: none;
      transition: 0.2s ease;
    }

    .input-group input:focus + label,
    .input-group input:not(:placeholder-shown) + label {
      top: -10px;
      left: 10px;
      font-size: 12px;
      color: #00bcd4;
    }

    .otp-row {
      display: flex;
      gap: 10px;
      align-items: center;
    }

    .otp-row .input-group {
      flex: 1;
      margin-bottom: 0;
    }

    .send-otp-btn {
      padding: 10px 15px;
      font-size: 14px;
      background-color: #00bcd4;
      color: white;
      border: none;
      border-radius: 8px;
      cursor: pointer;
      height: 45px;
      transition: background 0.3s;
    }

    .send-otp-btn:hover {
      background-color: #0097a7;
    }

    button[type="submit"] {
      width: 100%;
      padding: 12px;
      font-size: 16px;
      background: linear-gradient(to right, #00bcd4, #4dd0e1);
      color: white;
      border: none;
      border-radius: 8px;
      cursor: pointer;
      margin-top: 15px;
      transition: transform 0.2s ease, box-shadow 0.2s ease;
    }

    button[type="submit"]:hover {
      transform: translateY(-2px);
      box-shadow: 0 8px 16px rgba(0, 188, 212, 0.3);
    }

    .resend {
      text-align: center;
      margin-top: 15px;
      font-size: 14px;
    }

    .resend a {
      color: #00bcd4;
      text-decoration: none;
      font-weight: bold;
    }

    .resend a:hover {
      text-decoration: underline;
    }
  </style>
</head>
<body>

<div class="container">
  <h2>Upload Tool</h2>
  <form action="" method="POST" enctype="multipart/form-data" autocomplete="off">

  <div class="input-group">
      <input type="text" name="user_name" required placeholder=" " />
      <label>Your Name</label>
    </div>

    <div class="input-group">
      <input type="text" name="tool_name" required placeholder=" " />
      <label>Tool Name</label>
    </div>

    <div class="input-group">
      <input type="text" name="url" required placeholder=" " />
      <label>Tool URL</label>
    </div>

    <div class="input-group">
      <input type="file" name="uploadfile" required />
      <label style="top: -10px; left: 10px; font-size: 12px;">Tool Image</label>
    </div>

    <div class="input-group">
      <input type="email" name="email" required placeholder=" " />
      <label>Email</label>
    </div>

    <div class="otp-row">
      <div class="input-group">
        <input type="text" name="otp" required placeholder=" " />
        <label>Enter OTP</label>
      </div>
      <button type="button" class="send-otp-btn" onclick="sendOTP()">Send OTP</button>
    </div>

    <button type="submit" name="upload">Upload Tool</button>
  </form>
</div>

<script>
function sendOTP(e) {
  if (e) e.preventDefault();

  const email = document.querySelector('input[name="email"]').value;
  const btn = document.querySelector(".send-otp-btn");

  if (!email) {
    alert("Please enter your email first.");
    return;
  }

  btn.disabled = true;
  btn.innerText = "Sending...";

  fetch("send_otp.php", {
    method: "POST",
    headers: { "Content-Type": "application/x-www-form-urlencoded" },
    body: "email=" + encodeURIComponent(email)
  })
  .then(res => res.text())
  .then(data => {
    alert(data);
    btn.disabled = false;
    btn.innerText = "Send OTP";
  })
  .catch(() => {
    alert("Error sending OTP.");
    btn.disabled = false;
    btn.innerText = "Send OTP";
  });
}
</script>

</body>
</html>

<?php
if (isset($_POST['upload'])) {
    $user_name = $_POST['user_name'];
    $tool_name = $_POST['tool_name'];
    $url = $_POST['url'];
    $email = $_POST['email'];
    $user_otp = $_POST['otp'];

    $filename = $_FILES["uploadfile"]["name"];
    $tempname = $_FILES["uploadfile"]["tmp_name"];
    $folder = "tool-image/" . basename($filename);

    if (!is_dir('tool-image')) {
        mkdir('tool-image', 0777, true);
    }

    if (isset($_SESSION['otp']) && isset($_SESSION['otp_email']) && $_SESSION['otp_email'] === $email) {
        if ($user_otp == $_SESSION['otp']) {

            if (move_uploaded_file($tempname, $folder)) {
                $query = "INSERT INTO free_tools ( user_name, tool_img, url, tool_name, email) 
                          VALUES ('$user_name','$folder', '$url', '$tool_name','$email')";
                $data = mysqli_query($conn, $query);

                if ($data) {
                    echo "<script>
                        alert('Upload Successful!');
                        window.location.href = 'free_tools.php';
                    </script>";
                    unset($_SESSION['otp']);
                    unset($_SESSION['otp_email']);
                } else {
                    echo "<script>alert('Database Error! Please try again.');</script>";
                }
            } else {
                echo "<script>alert('Failed to upload file!');</script>";
            }

        } else {
            echo "<script>alert('Invalid OTP! Please check and try again.');</script>";
        }
    } else {
        echo "<script>alert('OTP not found or session expired. Please resend OTP.');</script>";
    }
}
?>
