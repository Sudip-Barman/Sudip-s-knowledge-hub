<?php
session_start();
include("connection.php");

// ✅ Admin session check
if (!isset($_SESSION['admin'])) {
    header("Location: ../admin_login.php");
    exit();
}

// ✅ Delete alert if delete_id is provided
if (isset($_GET['delete_id'])) {
    $delete_id = intval($_GET['delete_id']);
    mysqli_query($conn, "DELETE FROM user_alert WHERE id = $delete_id");
    header("Location: user_alert.php");
    exit();
}

// ✅ Fetch all alerts with ID
$query = "SELECT id, email, alert_type, message, duration FROM user_alert ORDER BY duration DESC";
$result = mysqli_query($conn, $query);
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>All User Alerts</title>
  <style>
    body {
      font-family: 'Segoe UI', sans-serif;
      background: #f5f5f5;
      padding: 40px 20px;
    }

    h2 {
      text-align: center;
      margin-bottom: 30px;
    }

    table {
      width: 100%;
      border-collapse: collapse;
      background: #fff;
      border-radius: 8px;
      overflow: hidden;
      box-shadow: 0 3px 10px rgba(0,0,0,0.1);
    }

    th, td {
      padding: 14px 18px;
      text-align: left;
      border-bottom: 1px solid #eee;
    }

    th {
      background: #4caf50;
      color: white;
    }

    tr:hover {
      background: #f1f1f1;
    }

    a.delete-btn {
      color: red;
      font-weight: bold;
      text-decoration: none;
    }

    a.delete-btn:hover {
      text-decoration: underline;
    }
        .back-button {
  position: fixed;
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

.back-button:hover {
  background-color: #e8f5e9;
  transform: scale(1.05);
}
@media (max-width: 600px) {
  .back-button {
    position: static; /* Removes fixed/absolute positioning */
    display: block;
    float:left;
    margin: 10px auto 0 auto; /* Centers button on top */
    padding: 6px 10px;
    font-size: 13px;
    z-index: auto;
  }
}


    @media (max-width: 768px) {
      table, thead, tbody, th, td, tr {
        display: block;
      }

      thead {
        display: none;
      }

      tr {
        margin-bottom: 15px;
      }

      td {
        padding: 10px;
        position: relative;
        padding-left: 50%;
      }

      td::before {
        position: absolute;
        top: 10px;
        left: 10px;
        width: 45%;
        white-space: nowrap;
        font-weight: bold;
      }

      td:nth-of-type(1)::before { content: "Email"; }
      td:nth-of-type(2)::before { content: "Type"; }
      td:nth-of-type(3)::before { content: "Message"; }
      td:nth-of-type(4)::before { content: "Duration"; }
      td:nth-of-type(5)::before { content: "Action"; }
    }
  </style>
</head>
<body>
  <a href="admin_dashboard.php" class="back-button">← Back</a>
<h2>📋 All User Alerts</h2>

<table>
  <thead>
    <tr>
      <th>Email</th>
      <th>Type</th>
      <th>Message</th>
      <th>Duration</th>
      <th>Action</th>
    </tr>
  </thead>
  <tbody>
    <?php if (mysqli_num_rows($result) > 0): ?>
      <?php while ($row = mysqli_fetch_assoc($result)): 
        $type = trim($row['alert_type']);
        $bgColor = '#fff'; // default

        switch ($type) {
          case '☘️Thank you':
            $bgColor = '#e8f5e9';
            break;
          case '📋Notice':
            $bgColor = '#fffde7';
            break;
          case '⚠️Warning':
            $bgColor = '#fff3e0';
            break;
          case '🚫alert':
            $bgColor = '#ffebee';
            break;
        }
      ?>
        <tr style="background-color: <?= $bgColor ?>;">
          <td><?= htmlspecialchars($row['email']) ?></td>
          <td><?= htmlspecialchars($type) ?></td>
          <td><?= htmlspecialchars($row['message']) ?></td>
          <td><?= htmlspecialchars($row['duration']) ?></td>
          <td>
            <a href="?delete_id=<?= $row['id'] ?>" 
               class="delete-btn"
               onclick="return confirm('Are you sure you want to delete this alert?');">Delete</a>
          </td>
        </tr>
      <?php endwhile; ?>
    <?php else: ?>
      <tr>
        <td colspan="5">No alerts found.</td>
      </tr>
    <?php endif; ?>
  </tbody>
</table>

</body>
</html>
