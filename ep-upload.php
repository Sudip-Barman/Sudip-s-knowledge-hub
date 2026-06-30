<?php
session_start();
include("connection.php");
if (!isset($_SESSION['user_name'])) {
    header("Location: login.php");
    exit();
}
if (!isset($_SESSION['user_type']) || $_SESSION['user_type'] !== 'creator') {
    echo "<script>alert('You are not a creator'); window.location.href = 'index.php';</script>";
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Upload Project</title>
  <style>
* {
  margin: 0;
  padding: 0;
  box-sizing: border-box;
  font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
}

body {
  background: linear-gradient(135deg, #a2f4f4, #58c3d8, #0077b6);
  display: flex;
  justify-content: center;
  align-items: center;
  min-height: 100vh;
  padding: 10px;
  overflow-x: hidden;
}

.container {
  background: #ffffffdd;
  padding: 20px 25px;
  border-radius: 14px;
  box-shadow: 0 6px 20px rgba(0, 0, 0, 0.2);
  width: 100%;
  max-width: 400px;
  backdrop-filter: blur(10px);
}

h2 {
  text-align: center;
  margin-bottom: 20px;
  color: #0077b6;
  font-size: 1.2rem;
}

.input-group {
  position: relative;
  margin-bottom: 20px;
}


.input-group input,
.input-group textarea {
  width: 100%;
  padding: 12px 10px;
  padding-left: 12px;
  font-size: 16px;
  border: 1px solid #00b4d8;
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
  background: transparent;
}

.input-group input:focus,
.input-group textarea:focus {
  border-color: #00b4d8;
}
.input-group input:focus + label,
.input-group input:not(:placeholder-shown) + label,
.input-group textarea:focus + label,
.input-group textarea:not(:placeholder-shown) + label {
  top: -10px;
  left: 10px;
  font-size: 12px;
  color: #00bcd4;
}

/* ✅ File input styling */
.input-group input[type="file"] {
  padding: 8px;
  font-size: 0.78rem;
  border: 2px solid #c1e0eb;
  border-radius: 8px;
  
  color: #333;
}

.input-group input[type="file"]:focus {
  outline: none;
  border-color: #00b4d8;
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

/* ✅ Submit button styling */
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

/* ✅ Responsive adjustments */
@media (max-width: 500px) {
  .otp-row {
    flex-wrap: nowrap;
  }

  .send-otp-btn {
    padding: 10px 12px;
    font-size: 0.75rem;
    height: 40px;
  }
}

  </style>
</head>
<body>

<div class="container">
  <h2>Upload Project</h2>
  <form action="" method="POST" enctype="multipart/form-data" autocomplete="off">
    <div class="input-group">
      <input type="text" name="title" required placeholder=" " />
      <label>Title</label>
    </div>

    <div class="input-group">
      <input type="text" name="url" required placeholder=" " />
      <label>Video URL</label>
    </div>

    <div class="input-group">
      <textarea name="about" required placeholder=" " rows="3"></textarea>
      <label>About Project</label>
    </div>

    <div class="input-group">
      <textarea name="materials" required placeholder=" " rows="2"></textarea>
      <label>Materials</label>
    </div>

    <div class="input-group">
      <input type="file" name="uploadfile" required />
      <label>Upload File</label>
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

    <button type="submit" name="upload">Upload</button>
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
    if (!data.toLowerCase().includes("successfully")) {
      alert(data);
    }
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
    $title = $_POST['title'];
    $url = $_POST['url'];
    $about = $_POST['about'];
    $materials = $_POST['materials'];
    $email = $_POST['email'];
    $user_otp = $_POST['otp'];

    $filename = $_FILES["uploadfile"]["name"];
    $tempname = $_FILES["uploadfile"]["tmp_name"];
    $folder = "img-diagram1/" . basename($filename);

    if (!is_dir('img-diagram1')) {
        mkdir('img-diagram1', 0777, true);
    }

    if (isset($_SESSION['otp']) && isset($_SESSION['otp_email']) && $_SESSION['otp_email'] === $email) {
        if ($user_otp == $_SESSION['otp']) {

            if (move_uploaded_file($tempname, $folder)) {
                $query = "INSERT INTO form (title, url, about, materials, diagram,email) 
                          VALUES ('$title', '$url', '$about', '$materials', '$folder','$email')";
                $data = mysqli_query($conn, $query);

                if ($data) {
                    echo "<script>
                        alert('Upload Successful!');
                        window.location.href = 'electronics-project.php';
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
