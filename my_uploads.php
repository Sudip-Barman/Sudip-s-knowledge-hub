<?php
session_start();
include("connection.php");
if (!isset($_SESSION['user_name'])) {
    header("Location: login.php");
    exit();
}
// Check creator access
if (!isset($_SESSION['user_type']) || $_SESSION['user_type'] !== 'creator') {
    echo "<script>alert('You are not a creator'); window.location.href = 'index.php';</script>";
    exit();
}

$user_name = $_SESSION['user_name'];

// Get user email from form3 table
$stmt = $conn->prepare("SELECT email FROM form3 WHERE name = ?");
$stmt->bind_param("s", $user_name);
$stmt->execute();
$getEmail = $stmt->get_result();
$user = $getEmail->fetch_assoc();

if (!$user) {
    echo "<script>alert('Email not found for user'); window.location.href = 'index.php';</script>";
    exit();
}

$user_email = $user['email'];

// Fetch uploads by this user's email
$query = "
    SELECT *, 'form' as source FROM form WHERE email = '$user_email'
    UNION 
    SELECT *, 'form4' as source FROM form4 WHERE email = '$user_email'
";

$data = mysqli_query($conn, $query);
$total = mysqli_num_rows($data);
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>📁 My Uploads</title>
  <style>
* {
  box-sizing: border-box;
  font-family: 'Segoe UI', Tahoma, sans-serif;
  margin: 0;
  padding: 0;
}

body {
  background: linear-gradient(to right, #b2ebf2, #4dd0e1);
  padding: 80px 15px 60px;
  color: #333;
  overflow-x: hidden;
}

.menu {
  position: fixed;
  top: 0;
  left: 0;
  width: 100%;
  z-index: 1000;
  background-color: rgb(43, 231, 238);
  box-shadow: 0 2px 5px rgba(0,0,0,0.2);
}

.menu ul {
  margin: 0;
  padding: 0;
  display: flex;
  justify-content: center;
  list-style: none;
  flex-wrap: wrap;
}

.menu ul li {
  width: 50%;
  text-align: center;
}

.menu ul li a {
  display: block;
  padding: 10px 0;
  text-decoration: none;
  color: black;
  font-weight: bold;
  transition: background-color 0.3s;
}

.menu ul li:hover,
.menu ul li a:hover {
  background-color: white;
}
.menu ul li a.active-tab {
  background: linear-gradient(to right, #b2ebf2, #4dd0e1); /* Match body */
  color: #000;
  font-weight: bold;
  cursor: default;
}


.back-button {
  position: fixed;
  top: 50px;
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

.back-button:hover {
  background-color: #e8f5e9;
  transform: scale(1.05);
}

table {
  width: 100%;
  max-width: 700px;
  margin: 20px auto;
  border-collapse: collapse;
}

tr {
  display: flex;
  align-items: center;
  margin: 12px 0;
  background-color: white;
  border: 1px solid #ccc;
  border-radius: 10px;
  box-shadow: 2px 2px 5px rgba(0,0,0,0.05);
}

td {
  flex: 1;
  padding: 12px;
  text-align: center;
}

.project-link {
  text-decoration: none;
  color: black;
  font-weight: 600;
  overflow: hidden;
  white-space: nowrap;
  text-overflow: ellipsis;
  display: block;
}

.btn-update, .btn-delete {
  padding: 10px 18px;
  font-size: 14px;
  font-weight: bold;
  border: none;
  border-radius: 6px;
  cursor: pointer;
}

.btn-update {
  background-color: #4caf50;
  color: white;
}

.btn-delete {
  background-color: #f44336;
  color: white;
}

.btn-update:hover {
  background-color: #388e3c;
}

.btn-delete:hover {
  background-color: #d32f2f;
}

h2 {
  text-align: center;
  color: #006064;
  margin-bottom: 30px;
  margin-top: 10px;
}

/* ✅ Responsive Styling */
@media (max-width: 600px) {
  .back-button {
    position:static;
    top: 110px;
    left: 10px;
    font-size: 13px;
    padding: 6px 10px;
  }

  tr {
    flex-direction: column;
    align-items: stretch;
    padding: 10px;
  }

  td {
    padding: 8px 0;
  }

  .btn-update, .btn-delete {
    width: 90%;
    margin: 5px auto;
  }
}


  </style>
</head>
<body>

  <!-- Menu -->
  <div class="menu">
    <ul>
      <li><a href="" class="active-tab">My Uploads</a></li>
      <li><a href="creator_panel.php">Edit Slide</a></li>
    </ul>
  </div>

  <!-- Back Button -->
  <a href="index.php" class="back-button">← Back</a>

  <h2>📁 My Uploaded Projects</h2>

  <?php if ($total > 0): ?>
    <table>
      <?php while ($row = mysqli_fetch_assoc($data)): ?>
        <tr>
          <td>
            <form method="POST" action="update_content.php">
              <input type="hidden" name="id" value="<?= $row['id'] ?>">
              <input type="hidden" name="table" value="<?= $row['source'] ?>">
              <button type="submit" class="btn-update">Update</button>
            </form>
          </td>
          <td>
            <a href="video.php?id=<?= urlencode($row['id']); ?>&title=<?= urlencode($row['title']); ?>" class="project-link">
            <?= htmlspecialchars($row['title'] ?? 'Untitled'); ?>
            </a>
          </td>
          <td>
          <form method="POST" onsubmit="return deleteContent(this);">
            <input type="hidden" name="id" value="<?= $row['id'] ?>">
            <input type="hidden" name="table" value="<?= $row['source'] ?>">
            <button type="submit" class="btn-delete">Delete</button>
          </form>
          </td>
        </tr>
      <?php endwhile; ?>
    </table>
  <?php else: ?>
    <p style="text-align:center; margin-top:50px;">📭 You haven't uploaded any content yet.</p>
  <?php endif; ?>
<script>
function deleteContent(form) {
  if (!confirm("Are you sure you want to delete this content?")) return false;

  const formData = new FormData(form);

  fetch("delete_content.php", {
    method: "POST",
    body: formData
  }).then(() => {
    alert("Deleted successfully");
    location.reload(); // refresh page after alert
  });

  return false; // prevent normal form submit
}
</script>

</body>
</html>
