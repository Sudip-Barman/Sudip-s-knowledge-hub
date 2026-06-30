<?php
session_start();
include("connection.php");

if (!isset($_SESSION['user_name'])) {
    header("Location: login.php");
    exit();
}

$user_name = $_SESSION['user_name'];
$user_type = $_SESSION['user_type'];

$query = "SELECT * FROM free_tools";
$data = mysqli_query($conn, $query);
$total = mysqli_num_rows($data);
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Free Tools</title>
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
  background-color: #23aa4f;
  color: white;
  font-size: 28px;
  font-weight: bold;
  padding: 18px;
  text-align: center;
  position: fixed;
  top: 0;
  width: 100%;
  z-index: 1000;
  box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
}

footer {
  background-color: #23aa4f;
  color: white;
  font-size: 14px;
  text-align: center;
  padding: 10px 20px;
  position: fixed;
  bottom: 0;
  width: 100%;
  z-index: 1000;
  box-shadow: 0 -2px 8px rgba(0, 0, 0, 0.1);
}
table {
  width: 900px;
  display: flex;
  margin-left: 300px;
  flex-direction: column;
  align-items: center;
  margin-top: 20px;
}

table tr {
  width: 900px;
  max-width: 900px;
  margin: 14px 0;
  display: flex;
  height: 150px;
  background-color: #f8fafc;
  border-radius: 14px;
  overflow: hidden;
  box-shadow: 0 4px 16px rgba(0, 0, 0, 0.05);
  opacity: 0;
  transform: translateY(30px);
  animation: fadeRow 0.7s ease forwards;
  animation-delay: calc(var(--delay, 0) * 0.1s);
}

@keyframes fadeRow {
  to {
    opacity: 1;
    transform: translateY(0);
  }
}

table tr:nth-child(odd) {
  background-color: #f3f6f9;
}

table tr:nth-child(even) {
  background-color: #eaf3f1;
}

table th {
  width: 900px;
  padding: 0;
}

.tool-row {
  display: flex;
  align-items: center;
  justify-content: flex-start;
  padding: 0 25px;
  text-decoration: none;
  width: 100%;
  color: #222;
  height: 100%;
  position: relative;
  transition: background-color 0.3s ease, box-shadow 0.3s ease;
}

.tool-row:hover {
  background-color: #f0f8f1;
  box-shadow: 0 10px 24px rgba(0, 0, 0, 0.1);
  transform: scale(1.01);
}

.tool-img {
  width: 90px;
  height: 65px;
  object-fit: cover;
  border-radius: 8px;
  flex-shrink: 0;
  transition: transform 0.3s ease;
}

.tool-row:hover .tool-img {
  transform: scale(1.08);
}

.tool-info {
  display: flex;
  flex-direction: column;
  justify-content: center;
  flex: 1;
  height: 100%;
  margin-left: 20px;
  position: relative;
}

.tool-name {
  font-size: 18px;
  font-weight: 600;
  text-shadow: 0.5px 0.5px 1px #aaa;
  color: #222;
}

.tool-uploader {
  position: absolute;
  bottom: 6px;
  right: 12px;
  font-size: 10px;
  color: #aaa;
  font-style: italic;
  opacity: 0.6;
}

/* Floating Upload Button */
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

form button[type="submit"] {
  background: #ff4d4f;
  color: white;
  border: none;
  padding: 6px 12px;
  border-radius: 4px;
  cursor: pointer;
  transition: background 0.3s, box-shadow 0.3s;
  box-shadow: 0 2px 6px rgba(255, 77, 79, 0.4);
}

form button[type="submit"]:hover {
  background: #d9363e;
  box-shadow: 0 4px 12px rgba(255, 77, 79, 0.5);
}

@media (max-width: 768px) {
  table {
    width: 100%;
    margin-left: 0;
  }

  table tr,
  table th {
    width: 100%;
    flex-direction: column;
    height: auto;
    padding: 10px;
  }

  .tool-row {
    flex-direction: column;
    align-items: flex-start;
    gap: 10px;
  }

  .tool-img {
    width: 100%;
    max-height: 200px;
  }

  .tool-info {
    margin-left: 0;
    width: 100%;
  }
      .tool-info form {
    position: relative !important;
    top: unset !important;
    right: unset !important;
    margin-top: 10px;
    text-align: center;
    width: 100%;
  }
  .tool-uploader {
    position: static;
    text-align: right;
    font-size: 10px;
    margin-top: 4px;
  }

  header {
    font-size: 22px;
    padding: 16px;
  }

  footer {
    font-size: 13px;
  }

  .upload-container {
    right: 20px;
    bottom: 70px;
  }
}



  </style>
</head>
<body>

<header>Free Tools</header>

<?php if ($total > 0): ?>
  <table>
<?php
// Get the logged-in user's email using prepared statement
$stmt = $conn->prepare("SELECT email FROM form3 WHERE name = ?");
$stmt->bind_param("s", $user_name);
$stmt->execute();
$getEmail = $stmt->get_result();

$user_email = "";
if ($user = $getEmail->fetch_assoc()) {
    $user_email = trim(strtolower($user['email']));
}
$index = 0;
while ($result = mysqli_fetch_assoc($data)) {
    $tool_email = trim(strtolower($result['email']));
?>
<tr style="--delay: <?= $index++; ?>">
  <th>
    <?php
      $rawUrl = $result['url'];
      $finalUrl = (preg_match('/^https?:\/\//', $rawUrl)) ? $rawUrl : "https://$rawUrl";
    ?>
    <a href="<?= htmlspecialchars($finalUrl); ?>" class="tool-row" target="_blank">
      <img src="<?= htmlspecialchars($result['tool_img']); ?>" alt="Tool Image" class="tool-img">
      <div class="tool-info">
        <div class="tool-name"><?= htmlspecialchars($result['tool_name']); ?></div>
        <div class="tool-uploader">~<?= htmlspecialchars($result['user_name']); ?></div>

        <?php if ($user_email === $tool_email): ?>
          <form method="POST" action="delete_tool.php" onsubmit="return confirm('Are you sure you want to delete this tool?');" style="position:absolute; top:10px; right:10px;">
            <input type="hidden" name="tool_id" value="<?= $result['id']; ?>">
            <button type="submit" style="background:#ff4d4f; color:white; border:none; padding:6px 12px; border-radius:4px; cursor:pointer;">Delete</button>
          </form>
        <?php endif; ?>
      </div>
    </a>
  </th>
</tr>
<?php } ?>

  </table>
<?php else: ?>
  <p style="text-align:center; margin-top:50px;">No Tools Found</p>
<?php endif; ?>

<?php if ($user_type === 'creator'): ?>
  <div class="upload-container">
    <a href="tools_upload.php" class="upload-button">Upload</a>
  </div>
<?php endif; ?>

<footer>
  © 2025 Sudip Barman | Powered by Curiosity & Code 🚀
</footer>

</body>
</html>
