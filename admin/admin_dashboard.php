<?php
session_start();
if (!isset($_SESSION['admin'])) {
    header("Location: ../admin_login.php");
    exit();
}   

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['pin_check'])) {
     $config = include(__DIR__ . '/../config_493x_secret.php');
     if (!is_array($config)) {
     exit("⚠️ Config file not loaded correctly.");
    }
    $enteredPin = $_POST['pin_check'];

    if ($enteredPin === $config['admin_pin']) {
        $_SESSION['pin_verified'] = true;
        echo 'success';
    } else {
        echo 'invalid';
    }
    exit(); // very important to stop further output
}
?>
<?php
include("connection.php");
$query1 = "SELECT * FROM form2";
$data1 = mysqli_query($conn,$query1);

$total1 = mysqli_num_rows($data1);

// echo $total;

if($total1 != 0){
    ?>
    <div style="text-align: right; margin: 10px 20px;">
    <a href="../logout.php" style="text-decoration: none;">
        <button style="
            background-color: #ff5252;
            color: white;
            border: none;
            padding: 10px 20px;
            font-size: 15px;
            border-radius: 6px;
            cursor: pointer;
            box-shadow: 0 2px 6px rgba(0,0,0,0.15);
            transition: 0.3s;
        " 
        onmouseover="this.style.backgroundColor='#e53935'" 
        onmouseout="this.style.backgroundColor='#ff5252'">
            🔒 Logout
        </button>
    </a>
</div>

    <style>
  body {
    margin: 0;
    padding: 20px;
    background: linear-gradient(to right, #e0f7fa, #00BCD4);
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
     overflow-x: hidden;
  }

  h2 {
    text-align: center;
    color: #2c3e50;
    margin-bottom: 20px;
    font-size: 28px;
  }

  table {
    border-collapse: collapse;
    width: 90%;
    margin: 30px auto;
    background: #ffffff;
    box-shadow: 0 5px 20px rgba(0,0,0,0.1);
    border-radius: 10px;
    overflow: hidden;
  }

  th, td {
    padding: 12px 15px;
    text-align: center;
    border-bottom: 1px solid #ddd;
    font-size: 16px;
  }

  th {
    background-color: #3498db;
    color: white;
  }

  tr:hover {
    background-color: #f2f2f2;
  }

  .update,
  .delete,
  .alert {
      margin-top:5px;
    padding: 6px 12px;
    font-size: 14px;
    border-radius: 6px;
    border: none;
    cursor: pointer;
    font-weight: bold;
    transition: 0.3s;
  }

  .update {
    background-color: #2ecc71;
    color: white;
  }

  .update:hover {
    background-color: #27ae60;
  }

  .delete {
    background-color: #e74c3c;
    color: white;
  }

  .delete:hover {
    background-color: #c0392b;
  }
  .alert {
  background-color:rgba(255, 25, 0, 0.75);
  color: white;
}
.alert:hover {
  background-color: #c0392b;
}

  img {
    border-radius: 5px;
    max-width: 90px;
    height: auto;
    box-shadow: 0 0 6px rgba(0,0,0,0.2);
  }

  @media (max-width: 768px) {
    table, th, td {
      font-size: 13px;
    }

    .update, .delete, .alert {
      width: 65px;
      font-size: 12px;
      padding: 4px;
    }

    img {
      max-width: 60px;
    }
  }
#sidebar {
  position: fixed;
  top: 0;
  left: -270px;
  width: 250px;
  height: 100%;
  background-color: #ffffff;
  box-shadow: 2px 0 12px rgba(0, 0, 0, 0.1);
  z-index: 1000;
  padding-top: 70px;
  transition: left 0.3s ease-in-out;
}

#sidebar .sidebar-header {
  font-size: 20px;
  font-weight: bold;
  text-align: center;
  padding: 15px;
  background: #00bcd4;
  color: white;
}

#sidebar ul {
  list-style: none;
  padding: 0;
  margin: 0;
}

#sidebar ul li a {
  display: block;
  padding: 12px 20px;
  color: #333;
  font-size: 16px;
  text-decoration: none;
  border-bottom: 1px solid #eee;
}

#sidebar ul li a:hover {
  background-color: #f1f1f1;
}

#sidebarOverlay {
  position: fixed;
  top: 0;
  left: 0;
  height: 100%;
  width: 100%;
  background-color: rgba(0, 0, 0, 0.3);
  display: none;
  z-index: 999;
}

/* Responsive Sidebar */
@media (max-width: 768px) {
  #sidebar {
    width: 80%;
  }
}


    </style>
  <!-- Sidebar Toggle Button -->
<div id="menuBtn" onclick="openSidebar()" style="position: fixed; top: 20px; left: 20px; cursor: pointer; font-size: 26px; z-index: 1001;">
  ☰
</div>

<!-- Sidebar -->
<nav id="sidebar">
  <div class="sidebar-header">📁 Admin Menu</div>
  <ul>
    <li><a href="#" onclick="accessMonthlyVisits()">📊 Monthly Visits</a></li>
    <li><a href="admin_dashboard.php">🧾 Registered Users</a></li>
    <li><a href="user_alert.php">📢 View All Alerts</a></li>
    <li><a href="#">⚙️ Settings</a></li>
    <li><a href="../logout.php">🔒 Logout</a></li>
  </ul>
</nav>

<!-- Overlay -->
<div id="sidebarOverlay" onclick="closeSidebar()"></div>

    <h2 align="center">Sudip's Knowledge Hub Data</h2>
    <div style="text-align: center; margin-top: 20px;">
  <input type="text" id="searchInput" placeholder="🔍 Search by name, email or phone..." 
         style="padding: 10px; width: 60%; max-width: 400px; font-size: 16px; border: 1px solid #ccc; border-radius: 8px;">
</div>
    <h2 align="center">Normal User's</h2>

    <table border="1" cellspacing="5" align="center" width="85%">
        <tr>
            <th width="5%">Id</th>
            <th width="15%">Name:</th>
            <th width="15%">Email:</th>
            <th width="15%">Password</th>
            <th width="15%">Operations</th>
        </tr>
        
        <?php
        while($result1 = mysqli_fetch_assoc($data1)){
            echo "<tr>
            <td>".$result1['id']."</td>
            <td>".$result1['name']."</td>
            <td>".$result1['email']."</td>
            <td>".$result1['password']."</td>
            <td><a href='update_n_data.php?id=".$result1['id']."'><input type='submit' value='Update' class='update'></a>
            <a href='delete_n_data.php?id=".$result1['id']."'><input type='submit' value='Delete' class='delete' onclick = 'return checkdelete()'></a>
            <a href='send_alert.php?id=".$result1['id']."&user_name=".urlencode($result1['name'])."'>
              <input type='submit' value='⚠️alert' class='alert'>
            </a>
            </td>

        </tr>";
            
        }

}  else {
    echo "<h3 style='text-align: center; color: #e74c3c;'>⚠️ No Normal Users found.</h3>";
}


?>
</table>
<script>
    function checkdelete()
    {
        return confirm('Are you sure you want to delete this data ?');
    }

</script>

<?php

$query = "SELECT * FROM form3";
$data = mysqli_query($conn,$query);

$total = mysqli_num_rows($data);

// echo $total;

if($total != 0){
    ?>
    <h2 align="center">Creator's</h2>
    <table border="1" cellspacing="5" align="center" width="85%">
        <tr>
            <th width="5%">Id</th>
            <th width="5%">Image</th>
            <th width="15%">Name</th>
            <th width="15%">Email</th>
            <th width="15%">Phone</th>
            <th width="15%">Password</th>
            <th width="15%">Operations</th>
        </tr>
        
        <?php
while($result = mysqli_fetch_assoc($data)) {
    $primary = $result['std_image'];
    $fallback = '../' . $result['std_image'];
    $imagePath = (file_exists($primary) && !empty($primary)) ? $primary : $fallback;

    echo "<tr>
        <td>".$result['id']."</td>
        <td><img src='".$imagePath."' class='profile-image' /></td>
        <td>".$result['name']."</td>
        <td>".$result['email']."</td>
        <td>".$result['phone']."</td>
        <td>".$result['password']."</td>
        <td>
            <a href='update_c_data.php?id=".$result['id']."'><input type='submit' value='Update' class='update'></a>
            <a href='delete_c_data.php?id=".$result['id']."' onclick='return checkdelete()'><input type='submit' value='Delete' class='delete'></a>
            <a href='send_alert.php?id=".$result['id']."&user_name=".urlencode($result['name'])."'>
            <input type='submit' value='⚠️alert' class='alert'>
            </a>      
        </td>
    </tr>";
}

} else {
    echo "<h3 style='text-align: center; color: #e74c3c;'>⚠️ No Creator Users found.</h3>";
}


?>
</table>
<script>
    function checkdelete()
    {
        return confirm('Are you sure you want to delete this data ?');
    }

</script>
<script>
document.getElementById('searchInput').addEventListener('keyup', function () {
  let filter = this.value.toLowerCase();
  let allTables = document.querySelectorAll("table");

  allTables.forEach(table => {
    let rows = table.querySelectorAll("tr");

    rows.forEach((row, index) => {
      if (index === 0) return; // skip header

      let rowText = row.textContent.toLowerCase();
      row.style.display = rowText.includes(filter) ? '' : 'none';
    });
  });
});
</script>
<script>
function openSidebar() {
  document.getElementById("sidebar").style.left = "0";
  document.getElementById("sidebarOverlay").style.display = "block";
  document.getElementById("menuBtn").style.display = "none";
}

function closeSidebar() {
  document.getElementById("sidebar").style.left = "-270px";
  document.getElementById("sidebarOverlay").style.display = "none";
  document.getElementById("menuBtn").style.display = "block";
}

function accessMonthlyVisits() {
  const enteredPin = prompt("Enter PIN to access Monthly Visits:");
  if (!enteredPin) return;

  fetch(window.location.href, {
    method: "POST",
    headers: {
      "Content-Type": "application/x-www-form-urlencoded"
    },
    body: "pin_check=" + encodeURIComponent(enteredPin)
  })
  .then(response => response.text())
  .then(data => {
    if (data.trim() === "success") {
      window.location.href = "monthly_visits.php";
    } else {
      alert("❌ Incorrect PIN!");
    }
  });
}
</script>
