<?php
session_start();
if (!isset($_SESSION['admin'])) {
    header("Location: ../admin_login.php");
    exit();
}

include("connection.php");

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$user_name = isset($_GET['user_name']) ? mysqli_real_escape_string($conn, $_GET['user_name']) : '';

if (!$id || !$user_name) {
    die("❌ Missing ID or Username.");
}

// Try form3 (creator) first
$query = "SELECT * FROM form3 WHERE id = $id AND name = '$user_name'";
$data = mysqli_query($conn, $query);
$result = mysqli_fetch_assoc($data);

if (!$result) {
    // Not found in form3, try form2 (normal)
    $query = "SELECT * FROM form2 WHERE id = $id AND name = '$user_name'";
    $data = mysqli_query($conn, $query);
    $result = mysqli_fetch_assoc($data);

    if (!$result) {
        die("❌ User not found in either table with provided ID and Username.");
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>📋 Alert</title>
    <style>
        * {
  box-sizing: border-box;
  font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
}

body {
  margin: 0;
  padding: 0;
  height: 100vh;
  background: linear-gradient(to right, #eeff00, #ff1d04);
  display: flex;
  align-items: center;
  justify-content: center;
  animation: fadeIn 1s ease-in-out;
  transition: background 0.5s ease;
}
.container {
  background: #fff;
  display:block;
  padding: 30px 25px;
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

.input-group input,
.input-group select,
.input-group textarea {
  width: 100%;
  padding: 10px 10px;
  font-size: 0.85rem;
  border: 2px solid #c1e0eb;
  border-radius: 8px;
  background: transparent;
  outline: none;
  resize: none;
}

.input-group input:focus,
.input-group select:focus,
.input-group textarea:focus {
  border-color: #00b4d8;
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
.input-group input:not(:placeholder-shown) + label,
.input-group select:focus + label,
.input-group select:not(:placeholder-shown) + label,
.input-group textarea:focus + label,
.input-group textarea:not(:placeholder-shown) + label {
  top: -8px;
  left: 8px;
  font-size: 0.65rem;
  color: #00a0c3;
}
form button[type="submit"] {
  width: 100%;
  background: linear-gradient(to right, #ff1d04, #eeff00);
  color: white;
  border: none;
  padding: 12px 0;
  border-radius: 10px;
  font-size: 0.9rem;
  font-weight: bold;
  cursor: pointer;
  transition: background-color 0.3s ease;
}
form button[type="submit"]:hover {
  background: linear-gradient(to right, rgba(255, 255, 19,0.5),rgba(255, 0, 0,0.5));
  color:black;
}

    </style>
</head>
<body>
    <div class="container alert-container">
        <h2>Alert for user</h2>
        <form method="POST" action="send_email_alert.php">
            <div class="input-group">
                <input type="text" name="email" value="<?php echo $result['email']; ?>" required placeholder=" "/>
                <label>email address</label>
            </div>
            <div class="input-group">
                <select name="alert_type" id="alert_type" required>
                    <option value="select">select</option>
                    <option value="☘️Thank you">☘️Thank you</option>
                    <option value="📋Notice">📋Notice</option>
                    <option value="⚠️Warning">⚠️Warning</option>
                    <option value="🚫alert">🚫alert</option>
                </select>
                <label>alert type</label>
            </div>
            <div class="input-group">
                <textarea name="message" required placeholder=" "></textarea>
                <label>Message</label>
            </div>
            <div class="input-group">
                <input type="time" name="duration" required placeholder=" "/>
                <label>Duration</label>
            </div>
            <button type="submit" name="upload">Send Alert</button>
        </form>
    </div>

<script>
    const alertType = document.getElementById('alert_type');
    const body = document.body;

    alertType.addEventListener('change', function () {
        const value = this.value;

        if (value === '☘️Thank you') {
            body.style.background = 'rgba(0,255,0,0.5)'; // Calm green
        } else if (value === '📋Notice') {
            body.style.background = 'rgba(242, 255, 0, 0.9)'; // Light yellow
        } else if (value === '⚠️Warning' || value === '🚫alert') {
            body.style.background = 'rgb(255, 0, 0)'; // Light red
        } else {
            body.style.background = 'linear-gradient(to right, #eeff00, #ff1d04)'; // Default
        }
    });
</script>

</body>

</html>
<?php
if (isset($_POST['upload'])) {
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $alert_type = mysqli_real_escape_string($conn, $_POST['alert_type']);
    $message = mysqli_real_escape_string($conn, $_POST['message']);
    $duration = mysqli_real_escape_string($conn, $_POST['duration']);

    $query = "INSERT INTO user_alert(email,alert_type,message,duration) VALUES('$email','$alert_type','$message','$duration')";
    $data = mysqli_query($conn, $query);

   if ($data) {
    echo "
    <div id='success-box'>
      <div class='checkmark'>✓</div>
      <p>Alert Message send successfully!</p>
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
    <script>
      setTimeout(function() {
        window.location.href = '../admin/admin_dashboard.php';
      }, 2500);
    </script>
    ";
}
 else {
        echo "<script>alert('Update failed.');</script>";
    }
}
?>