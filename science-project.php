<?php
include("connection.php");
session_start();

// Redirect if not logged in
if (!isset($_SESSION['user_name'])) {
    header("Location: login.php");
    exit();
}

$user_name = $_SESSION['user_name'];
$user_type = $_SESSION['user_type']; // 'normal' or 'creator'

// Get all project data
$query = "SELECT * FROM form4";
$data = mysqli_query($conn, $query);
$total = mysqli_num_rows($data);
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Electronics Project</title>
  <style>
    * {
      box-sizing: border-box;
      font-family: 'Segoe UI', sans-serif;
      margin: 0;
      padding: 0;
    }

    body {
      background-color: #edf1f7;
      padding-top: 80px;
      padding-bottom: 60px;
      overflow-x: hidden;
    }

    header {
      background-color: #4CAF50;
      color: white;
      font-size: 20px;
      font-weight: bold;
      padding: 20px;
      text-align: center;
      position: fixed;
      top: 0;
      width: 100%;
      z-index: 1000;
    }

    footer {
      background-color: #4CAF50;
      color: white;
      font-size: 14px;
      text-align: center;
      padding: 10px 20px;
      position: fixed;
      bottom: 0;
      width: 100%;
      z-index: 1000;
    }

    table {
      width: 100%;
      display: flex;
      justify-content: center;
      align-items: center;
      flex-direction: column;
      margin-top: 20px;
    }

    table tr {
      margin: 10px 0;
    }

    .project-link {
      width: 400px;
      height: 45px;
      line-height: 45px;
      background-color: white;
      border: 2px solid #888;
      border-radius: 8px;
      text-decoration: none;
      color: black;
      font-weight: 600;
      box-shadow: 2px 2px 4px rgba(0, 0, 0, 0.1);
      transition: 0.2s;
      display: block;
      text-align: center;
      overflow: hidden;
      white-space: nowrap;
      text-overflow: ellipsis;
    }

    .project-link:hover {
      background-color: #f0f0f0;
      transform: scale(1.03);
    }

.upload-container {
  position: fixed;
  bottom: 80px;
  right: 40px;
  z-index: 1001;
}

.upload-button {
  padding: 12px 24px;
  background-color: #23aa4f;
  color: white;
  border: none;
  border-radius: 30px;
  font-size: 15px;
  font-weight: 500;
  cursor: pointer;
  transition: 0.3s ease;
  text-decoration: none;
  box-shadow: 0 8px 20px rgba(35, 170, 79, 0.2);
}

.upload-button:hover {
  background-color: #1e9242;
  transform: scale(1.05);
  box-shadow: 0 10px 28px rgba(35, 170, 79, 0.3);
}

    /* 📱 Mobile Responsive */
    @media (max-width: 600px) {
      .project-link {
        width: 90%;
        min-width: 250px;
        max-width: 95vw;
        font-size: 16px;
        padding: 0 10px;
        height: 48px;
        line-height: 48px;
      }

      header {
        font-size: 18px;
        padding: 15px;
      }

      footer {
        font-size: 12px;
        padding: 8px;
      }

      .upload-button {
        width: 90%;
        max-width: 300px;
      }
    }
  </style>
</head>
<body>

<header>Electronics Project</header>

<?php if ($total > 0): ?>
  <table>
    <?php while ($result = mysqli_fetch_assoc($data)) { ?>
      <tr>
        <th>
          <a href="video.php?id=<?= $result['id']; ?>&title=<?= urlencode($result['title']); ?>" class="project-link">
            <?= htmlspecialchars($result['title']); ?>
          </a>
        </th>
      </tr>
    <?php } ?>
  </table>
<?php else: ?>
  <p style="text-align:center; margin-top:50px;">No Projects Found</p>
<?php endif; ?>

<?php if ($user_type === 'creator'): ?>
  <div class="upload-container">
    <a href="sp-upload.php" class="upload-button">Upload</a>
  </div>
<?php endif; ?>

<footer>
  © 2025 Sudip Barman | Powered by Curiosity & Code 🚀
</footer>

</body>
</html>
