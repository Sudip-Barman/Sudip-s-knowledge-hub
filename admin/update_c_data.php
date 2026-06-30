<?php
session_start();
if (!isset($_SESSION['admin'])) {
    header("Location: ../admin_login.php");
    exit();
}    
?><?php
include("connection.php");
$id = $_GET['id'];

$query = "SELECT * FROM form3 WHERE id = '$id'";
$data = mysqli_query($conn, $query);
$result = mysqli_fetch_assoc($data);
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Update Creator Details</title>
  <style>
    * {
      box-sizing: border-box;
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    }

    body {
      margin: 0;
      padding: 0;
      background: linear-gradient(to right, #e0f7fa, #00BCD4);
      min-height: 100vh;
      display: flex;
      justify-content: center;
      align-items: center;
      padding: 20px;
      overflow-x: hidden;
    }

    .container {
      background: #fff;
      padding: 30px;
      border-radius: 12px;
      box-shadow: 0 4px 15px rgba(52, 73, 94, 0.2);
      width: 100%;
      max-width: 420px;
    }

    h2 {
      margin-bottom: 20px;
      color: #2980b9;
      text-align: center;
      font-size: 24px;
    }

    label {
      display: block;
      margin: 12px 0 5px;
      font-weight: 600;
      color: #34495e;
    }

    input[type="text"],
    input[type="email"],
    input[type="password"],
    input[type="file"] {
      width: 100%;
      padding: 10px;
      border-radius: 6px;
      border: 1px solid #ccc;
      outline: none;
      transition: 0.3s;
      font-size: 16px;
    }

    input[type="text"]:focus,
    input[type="email"]:focus,
    input[type="password"]:focus {
      border-color: #2ecc71;
      box-shadow: 0 0 5px rgba(46, 204, 113, 0.4);
    }
    .image-row {
      display: flex;
      justify-content: center;
      align-items: flex-start;
      gap: 40px;
      margin-top: 20px;
      flex-wrap: wrap; /* Responsive for small screens */
    }

    .image-block {
      text-align: center;
    }

    .profile-image {
      width: 120px;
      height: auto;
      border-radius: 8px;
      box-shadow: 0 0 10px rgba(0,0,0,0.1);
      margin-top: 8px;
    }
    .profile-image {
      display: block;
      margin: 10px auto;
      border-radius: 8px;
      border: 2px solid #00BCD4;
      max-width: 100px;
      height: auto;
    }

    input[type="submit"] {
      width: 100%;
      padding: 12px;
      background-color: #00BCD4;
      color: white;
      border: none;
      border-radius: 6px;
      font-size: 16px;
      cursor: pointer;
      margin-top: 20px;
      transition: background-color 0.3s ease;
    }

    input[type="submit"]:hover {
      background-color: #2980b9;
    }

    @media (max-width: 480px) {
      .container {
        padding: 20px;
      }

      h2 {
        font-size: 20px;
      }

      input[type="submit"] {
        font-size: 15px;
        padding: 10px;
      }
    }
  </style>
</head>
<body>

  <div class="container">
    <h2>Update Creator</h2>
    <form action="" method="POST" enctype="multipart/form-data">

<div class="image-row">
  <div class="image-block">
    <label>Registered Image:</label><br>
    <img src="<?php echo  '../' . $result['std_image']; ?>" class="profile-image" />
  </div>

  <div class="image-block">
    <label>Updated Image:</label><br>
    <img src="<?php echo $result['std_image']; ?>" class="profile-image" />
  </div>
</div>

      <label for="pf">Change Image:</label>
      <input type="file" id="pf" name="uploadfile">

      <label for="name">Name:</label>
      <input type="text" value="<?php echo $result['name']; ?>" id="name" name="name" required>

      <label for="email">Email:</label>
      <input type="text" value="<?php echo $result['email']; ?>" id="email" name="email" required>

      <label for="phone">Phone:</label>
      <input type="text" value="<?php echo $result['phone']; ?>" id="phone" name="phone" required>

      <label for="password">Password:</label>
      <input type="password" value="<?php echo $result['password']; ?>" id="password" name="password" required>

      <input type="submit" name="login" value="Update">
    </form>
  </div>

</body>
</html>

<?php
if (isset($_POST['login'])) {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $password = $_POST['password'];

    if ($_FILES['uploadfile']['name'] != "") {
        $filename = $_FILES["uploadfile"]["name"];
        $tempname = $_FILES["uploadfile"]["tmp_name"];
        $folder = "../images/" . $filename;
        move_uploaded_file($tempname, $folder);
    } else {
        $folder = $result['std_image'];
    }

    $query = "UPDATE form3 SET std_image='$folder', name='$name', email='$email', phone='$phone', password='$password' WHERE id='$id'";
    $data = mysqli_query($conn, $query);

   if ($data) {
    echo "
    <div id='success-box'>
      <div class='checkmark'>✓</div>
      <p>Details updated successfully!</p>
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
