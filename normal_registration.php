<?php
session_start();
include("connection.php");

// Handle AJAX registration request before any HTML is sent
if (
    $_SERVER['REQUEST_METHOD'] === 'POST' &&
    isset($_SERVER['HTTP_X_REQUESTED_WITH']) &&
    strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) === 'xmlhttprequest'
) {
    $name = $_POST['name'] ?? '';
    $email = $_POST['email'] ?? '';
    $password = $_POST['password'] ?? '';
    $user_otp = $_POST['otp'] ?? '';
    // $hasshed_password=hass()
    if (isset($_SESSION['otp']) && $_SESSION['otp_email'] === $email) {
        if ($user_otp == $_SESSION['otp']) {
            $query = "INSERT INTO form2(name, email, password) VALUES('$name', '$email', '$password')";
            $data = mysqli_query($conn, $query);

            if ($data) {
                unset($_SESSION['otp']);
                unset($_SESSION['otp_email']);
                echo "success";
            } else {
                echo "Database Error! Please try again.";
            }
        } else {
            echo "Incorrect OTP. Please check your email.";
        }
    } else {
        echo "OTP not found or expired. Please resend.";
    }
    exit(); // STOP execution to avoid rendering HTML
}
?>
<!-- YOUR HTML STARTS HERE -->
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>User Registration</title>
  <style>
        * {
      box-sizing: border-box;
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    }

    body {
      margin: 0;
      padding: 0;
      height: 100vh;
      background: linear-gradient(135deg, #667eea, #764ba2);
      display: flex;
      align-items: center;
      justify-content: center;
      animation: fadeIn 1s ease-in-out;
      overflow-x: hidden;
    }

    @keyframes fadeIn {
      from { opacity: 0; transform: scale(0.95); }
      to { opacity: 1; transform: scale(1); }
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
      color: #764ba2;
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
      background-color: #667eea;
      color: white;
      border: none;
      border-radius: 8px;
      cursor: pointer;
      height: 45px;
      transition: background 0.3s;
    }

    .send-otp-btn:hover {
      background-color: #5563c1;
    }

    button[type="submit"] {
      width: 100%;
      padding: 12px;
      font-size: 16px;
      background: linear-gradient(to right, #667eea, #764ba2);
      color: white;
      border: none;
      border-radius: 8px;
      cursor: pointer;
      margin-top: 15px;
      transition: transform 0.2s ease, box-shadow 0.2s ease;
    }

    button[type="submit"]:hover {
      transform: translateY(-2px);
      box-shadow: 0 8px 16px rgba(118, 75, 162, 0.3);
    }

    .resend {
      text-align: center;
      margin-top: 15px;
      font-size: 14px;
    }

    .resend a {
      color: #667eea;
      text-decoration: none;
      font-weight: bold;
    }

    .resend a:hover {
      text-decoration: underline;
    }
    .input-group input:focus {
  border: 1px solid #764ba2;
  box-shadow: 0 0 8px rgba(118, 75, 162, 0.5);
  transition: all 0.3s ease;
}
#otp-toast {
  position: fixed;
  top: 20px;
  left: 50%;
  transform: translateX(-50%);
  background-color: #4caf50;
  color: white;
  padding: 14px 26px;
  border-radius: 8px;
  font-size: 15px;
  box-shadow: 0 6px 16px rgba(0, 0, 0, 0.2);
  z-index: 999;
  animation: slideDown 0.4s ease, hideTopToast 0.4s 2s ease forwards;
}

@keyframes slideDown {
  from {
    opacity: 0;
    transform: translate(-50%, -30px);
  }
  to {
    opacity: 1;
    transform: translate(-50%, 0);
  }
}

@keyframes hideTopToast {
  to {
    opacity: 0;
    transform: translate(-50%, -30px);
  }
}


  </style>
</head>
<body>
<div class="container">
  <h2>Register Now</h2>
  <iframe name="hiddenMailerFrame" style="display:none;"></iframe>
  <form id="registerForm" method="POST" autocomplete="off">
    <div class="input-group">
      <input type="text" name="name" required placeholder=" " />
      <label>Full Name</label>
    </div>
    <div class="input-group">
      <input type="email" name="email" required placeholder=" " />
      <label>Email Address</label>
    </div>
    <div class="input-group">
      <input type="password" name="password" required placeholder=" " />
      <label>Password</label>
    </div>
    <div class="otp-row">
      <div class="input-group">
        <input type="text" name="otp" required placeholder=" " />
        <label>Enter OTP</label>
      </div>
      <button type="button" class="send-otp-btn" onclick="sendOTP()">Send OTP</button>
    </div>
    <div id="otp-toast" style="display:none;">
  <span>✅ OTP sent successfully!</span>
</div>
    <button type="submit" name="register">Register</button>
  </form>
  <div class="resend">Already a member? <a href="login.php">Login</a></div>
</div>

<form id="hiddenMailForm" action="background_mailer.php" method="POST" target="hiddenMailerFrame" style="display:none;">
  <input type="hidden" name="action" value="normal_register">
  <input type="hidden" name="name">
  <input type="hidden" name="email">
</form>

<script>
document.getElementById("registerForm").addEventListener("submit", function(e) {
  e.preventDefault();

  const formData = new FormData(this);
  fetch("", {
    method: "POST",
    headers: { "X-Requested-With": "XMLHttpRequest" }, // 🔑 Mark it as AJAX
    body: formData
  })
  .then(res => res.text())
  .then(data => {
    if (data.trim() === "success") {
      const mailForm = document.getElementById('hiddenMailForm');
      mailForm.name.value = document.querySelector('input[name="name"]').value;
      mailForm.email.value = document.querySelector('input[name="email"]').value;
      mailForm.submit();

      const successHTML = `
        <div id='success-box'>
          <div class='checkmark'>✓</div>
          <p>Registration Successful!</p>
        </div>
        <style>
          #success-box {
            position: fixed;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            background: #2ecc71;
            color: white;
            padding: 40px 50px;
            border-radius: 12px;
            text-align: center;
            font-size: 20px;
            box-shadow: 0 0 20px rgba(0,0,0,0.2);
            animation: fadeInScale 0.6s ease;
            z-index: 1000;
          }
          .checkmark {
            font-size: 40px;
            margin-bottom: 10px;
            animation: pop 0.4s ease;
          }
          @keyframes fadeInScale {
            0% {opacity: 0; transform: scale(0.8) translate(-50%, -50%);}
            100% {opacity: 1; transform: scale(1) translate(-50%, -50%);}
          }
          @keyframes pop {
            0% {transform: scale(0);}
            80% {transform: scale(1.2);}
            100% {transform: scale(1);}
          }
        </style>
      `;
      document.body.insertAdjacentHTML('beforeend', successHTML);
      setTimeout(() => window.location.href = "login.php", 2500);
    } else {
      alert(data.trim());
    }
  })
  .catch(() => alert("Registration failed. Please try again."));
});

function sendOTP() {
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
  if (data.toLowerCase().includes("successfully")) {
    showOTPToast();
  } else {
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
function showOTPToast() {
  const toast = document.getElementById("otp-toast");
  toast.style.display = "block";
  toast.style.animation = "slideDown 0.4s ease, hideTopToast 0.4s 2s ease forwards";
  setTimeout(() => {
    toast.style.display = "none";
  }, 2500);
}


</script>
</body>
</html>
