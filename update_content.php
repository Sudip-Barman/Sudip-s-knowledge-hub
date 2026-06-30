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
if (!isset($_POST['id'])) {
    echo "<script>alert('Invalid access'); window.location.href='index.php';</script>";
    exit();
}


$id = $_POST['id'];
$project = null;
$table = '';
$folder_dir = '';

$query = "SELECT * FROM form WHERE id = '$id'";
$data = mysqli_query($conn, $query);
if (mysqli_num_rows($data)) {
    $project = mysqli_fetch_assoc($data);
    $table = "form";
    $folder_dir = "img-diagram1/";
} else {
    $query = "SELECT * FROM form4 WHERE id = '$id'";
    $data = mysqli_query($conn, $query);
    if (mysqli_num_rows($data)) {
        $project = mysqli_fetch_assoc($data);
        $table = "form4";
        $folder_dir = "img-diagram2/";
    }
}

if (!$project) {
    echo "<script>alert('Project not found'); window.location.href='index.php';</script>";
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Update Project</title>
  <style>
    * {
      box-sizing: border-box;
      font-family: 'Segoe UI', Tahoma, sans-serif;
    }

    body {
      margin: 0;
      padding: 0;
      background: linear-gradient(to right, #e0f7fa, #00bcd4);
      min-height: 100vh;
      display: flex;
      justify-content: center;
      align-items: center;
      padding: 20px;
    }

    .container {
      background: #ffffffdd;
      padding: 30px;
      border-radius: 12px;
      box-shadow: 0 4px 15px rgba(0,0,0,0.2);
      width: 100%;
      max-width: 450px;
    }

    h2 {
      text-align: center;
      color: #0077b6;
      margin-bottom: 20px;
    }

    label {
      font-weight: 600;
      margin: 10px 0 5px;
      display: block;
      color: #333;
    }

    input, textarea {
      width: 100%;
      padding: 10px;
      margin-bottom: 15px;
      border-radius: 8px;
      border: 1px solid #ccc;
      font-size: 14px;
    }

    input[type="file"] {
      background: #f0f0f0;
    }

    .image-preview {
      display: block;
      max-width: 100%;
      height: auto;
      border-radius: 6px;
      margin: 10px 0;
    }

    .image-row {
      display: flex;
      gap: 20px;
      flex-wrap: wrap;
      justify-content: center;
    }

    input[type="submit"] {
      width: 100%;
      background-color: #00bcd4;
      color: white;
      border: none;
      padding: 12px;
      border-radius: 8px;
      font-size: 16px;
      cursor: pointer;
      transition: background-color 0.3s;
    }

    input[type="submit"]:hover {
      background-color: #0077b6;
    }

    @keyframes fadeIn {
      from {opacity: 0; transform: scale(0.9);}
      to {opacity: 1; transform: scale(1);}
    }

    .success-box {
      position: fixed;
      top: 50%;
      left: 50%;
      transform: translate(-50%, -50%);
      background: #2ecc71;
      color: white;
      padding: 30px 40px;
      border-radius: 10px;
      font-size: 20px;
      text-align: center;
      animation: fadeIn 0.5s ease;
      z-index: 1000;
    }
    button{
  position: fixed;
  border:0;
  top:50px;
  left: 15px;
  background-color: #ffffff;
  color: #4CAF50;
  padding: 8px 14px;
  border-radius: 5px;
  font-size: 14px;
  font-weight: bold;
  text-decoration: none;
  box-shadow: 0 2px 6px rgba(0, 0, 0, 0.2);
  z-index: 1002;
  transition: background-color 0.3s, transform 0.2s;
}
    button:hover {
  background-color: #e8f5e9;
  transform: scale(1.05);
}

  </style>
</head>
<body>
        <button onclick="goBack()">← Back</button>
  <div class="container">
    <h2>Update Project</h2>
    <form method="POST" enctype="multipart/form-data">
      <input type="hidden" name="table" value="<?= $table ?>">
      <input type="hidden" name="id" value="<?= $project['id'] ?>">

      <label>Title:</label>
      <input type="text" name="title" value="<?= htmlspecialchars($project['title']) ?>" required>

      <label>Video URL:</label>
      <input type="text" name="url" value="<?= htmlspecialchars($project['url']) ?>" required>

      <label>About:</label>
      <textarea name="about" rows="3" required><?= htmlspecialchars($project['about']) ?></textarea>

      <label>Materials:</label>
      <textarea name="materials" rows="2" required><?= htmlspecialchars($project['materials']) ?></textarea>

      <div class="image-row">
        <div>
          <label>Current Diagram:</label><br>
          <img src="<?= $project['diagram'] ?>" class="image-preview">
        </div>
        <div>
          <label>New Diagram:</label><br>
          <input type="file" name="uploadfile">
        </div>
      </div>

      <input type="submit" name="update" value="Update">
    </form>
  </div>
<script>
  function goBack() {
    window.history.back();
  }
</script>

<?php
if (isset($_POST['update'])) {
    $title = $_POST['title'];
    $url = $_POST['url'];
    $about = $_POST['about'];
    $materials = $_POST['materials'];
    $table = $_POST['table'];
    $id = $_POST['id'];
    $image = $project['diagram'];

    if (!empty($_FILES['uploadfile']['name'])) {
        $filename = $_FILES["uploadfile"]["name"];
        $tempname = $_FILES["uploadfile"]["tmp_name"];
        $folder = ($table === "form") ? "img-diagram1/" : "img-diagram2/";
        $image = $folder . basename($filename);
        move_uploaded_file($tempname, $image);
    }

    $update = mysqli_query($conn, "UPDATE $table SET title='$title', url='$url', about='$about', materials='$materials', diagram='$image' WHERE id='$id'");

    if ($update) {
        echo "
        <div class='success-box'>✔️ Project updated successfully!</div>
        <script>
          setTimeout(() => window.location.href='my_uploads.php', 2000);
        </script>";
    } else {
        echo "<script>alert('Update failed.');</script>";
    }
}
?>
</body>
</html>
