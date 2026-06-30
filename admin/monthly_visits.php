<?php
session_start();
date_default_timezone_set("Asia/Kolkata");
include("connection.php");

if (!isset($_SESSION['admin'])) {
    header("Location: ../login.php");
    exit(); // Only admin can access
}
if (isset($_SESSION['last_activity']) && time() - $_SESSION['last_activity'] > 300) {
    session_unset();
    session_destroy();
    header("Location: ../login.php");
    exit();
}
$_SESSION['last_activity'] = time();


$protectedAdminIP = '192.168.129.104'; // Replace this with your own IP

function getBrowserName($agent) {
    if (strpos($agent, 'Firefox') !== false) return 'Firefox';
    if (strpos($agent, 'Edg') !== false) return 'Edge';
    if (strpos($agent, 'Chrome') !== false && strpos($agent, 'Edg') === false) return 'Chrome';
    if (strpos($agent, 'Safari') !== false && strpos($agent, 'Chrome') === false) return 'Safari';
    return 'Other';
}

$tracked_user = $_SESSION['user_name'] ?? $_SESSION['admin'] ?? 'Unknown';
$user_name = $tracked_user;
$user_ip = $_SERVER['REMOTE_ADDR'];
$visit_date = date("Y-m-d");
$visit_time = date("H:i:s");
$user_agent = $_SERVER['HTTP_USER_AGENT'];

// Prevent blocking if IP is protected
if ($user_ip !== $protectedAdminIP) {
    $checkBlocked = $conn->prepare("SELECT 1 FROM blocked_ips WHERE ip_address = ?");
    $checkBlocked->bind_param("s", $user_ip);
    $checkBlocked->execute();
    $checkBlocked->store_result();
    if ($checkBlocked->num_rows > 0) {
        exit(); // Blocked IP
    }
}

// GeoIP lookup
$geo = @file_get_contents("http://ip-api.com/json/$user_ip");
if ($geo !== false) {
    $geoData = json_decode($geo);
    $country = $geoData->country ?? 'Unknown';
    $city = $geoData->city ?? 'Unknown';
} else {
    $country = 'Unknown';
    $city = 'Unknown';
}
function getPlatform($agent) {
    $agent = strtolower($agent);

    if (strpos($agent, 'android') !== false) return "Android";
    if (strpos($agent, 'iphone') !== false || strpos($agent, 'ipad') !== false || strpos($agent, 'ipod') !== false) return "iOS";
    if (strpos($agent, 'windows') !== false) return "Windows";
    if (strpos($agent, 'macintosh') !== false || strpos($agent, 'mac os x') !== false) return "Mac";
    if (strpos($agent, 'linux') !== false) return "Linux";
    return "Other";
}


// Insert visit
if (!isset($_SESSION['track_logged_for']) || $_SESSION['track_logged_for'] !== $user_name) {
    $_SESSION['track_logged_for'] = $user_name;
    $platform = getPlatform($user_agent);
    $insert = "INSERT INTO visitor_hits (user_name, user_ip, visit_date, visit_time, user_agent, platform, country, city)
               VALUES (?, ?, ?, ?, ?, ?, ?, ?)";
    $stmt = $conn->prepare($insert);
    $stmt->bind_param("ssssssss", $user_name, $user_ip, $visit_date, $visit_time, $user_agent, $platform, $country, $city);
    $stmt->execute();
}

// Fetch visit data
$query = "SELECT vh.user_name AS user, vh.user_ip AS ip, vh.user_agent AS browser,
       vh.platform, vh.country, vh.city, vh.visit_date AS date, vh.visit_time AS time,
       IF(b.ip_address IS NOT NULL, 1, 0) AS is_blocked
FROM visitor_hits vh
LEFT JOIN blocked_ips b ON vh.user_ip = b.ip_address
ORDER BY visit_date DESC, visit_time DESC";

$result = mysqli_query($conn, $query);
$visits = [];
while ($row = mysqli_fetch_assoc($result)) {
    $row['browser'] = getBrowserName($row['browser']);
    $row['platform'] = $row['platform'] ?? 'Unknown';
    $row['is_blocked'] = (bool)$row['is_blocked'];
    $row['is_protected'] = $row['ip'] === $protectedAdminIP; // Mark if protected
    $visits[] = $row;
}
$visitDataJSON = json_encode($visits);

$month = date('m');
$year = date('Y');
$countQuery = "SELECT COUNT(*) as count FROM visitor_hits WHERE MONTH(visit_date) = $month AND YEAR(visit_date) = $year";
$countResult = mysqli_query($conn, $countQuery);
$countData = mysqli_fetch_assoc($countResult);
$monthlyCount = $countData['count'];
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>📊 Visitor Analytics Dashboard</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
  <style>
body {
  background: linear-gradient(135deg, #b2ebf2, #00bcd4, #4dd0e1);
  font-family: 'Roboto', sans-serif;
  padding: 15px;
  overflow-x: hidden;
}

.card {
  border-radius: 20px;
  box-shadow: 0 8px 20px rgba(0, 0, 0, 0.1);
  margin-bottom: 20px;
}

.table-responsive {
  overflow-x: auto;
}

@media (max-width: 768px) {
  h2 {
    font-size: 20px;
  }

  .card h1 {
    font-size: 28px;
  }

  .card h5 {
    font-size: 16px;
  }

  #searchInput {
    width: 100%;
    margin-bottom: 10px;
  }

  .d-flex.justify-content-between {
    flex-direction: column;
    align-items: stretch;
  }

  .btn {
    margin-top: 5px;
    width: 100%;
  }
}

  </style>
  <?php
// Refresh the page every 10 seconds to check for timeout
header("Refresh:300");
?>

</head>
<body>
<div class="container">
  <h2 class="text-center text-primary mb-4">📈 Visitor Analytics Dashboard</h2>

  <div class="row g-3">
    <div class="col-md-6">
      <div class="card p-3">
        <h5>Total Visits (This Month)</h5>
        <h1 class="text-success"><?php echo $monthlyCount; ?></h1>
      </div>
    </div>
    <div class="col-md-6">
      <div class="card p-3">
        <h5>Date Filter</h5>
        <input type="date" id="filterDate" class="form-control" onchange="filterByDate()">
      </div>
    </div>
  </div>

  <div class="card p-3">
    <div class="d-flex justify-content-between mb-2">
      <input type="text" id="searchInput" class="form-control me-2" placeholder="Search by user or IP" style="max-width:300px" onkeyup="searchTable()">
      <button class="btn btn-success" onclick="exportToExcel('visitorTable')">Export to Excel</button>
      <button class="btn btn-danger" onclick="deleteFilteredRecords()">🗑️ Delete Filtered</button>
    </div>

    <h5>Visitor Details</h5>
    <div class="table-responsive">
      <table class="table table-bordered" id="visitorTable">
        <thead class="table-primary">
          <tr>
            <th>User</th>
            <th>IP Address</th>
            <th>Browser</th>
            <th>Platform</th>
            <th>Country</th>
            <th>City</th>
            <th>Date</th>
            <th>Time</th>
            <th>Actions</th>
          </tr>
        </thead>
        <tbody>
        </tbody>
      </table>
    </div>
  </div>

  <div class="card p-3">
    <h5>📊 Daily Visits</h5>
    <canvas id="visitsChart" height="100"></canvas>
  </div>
</div>

<script>
const visitData = <?php echo $visitDataJSON; ?>;

window.onload = () => {
  loadTable(visitData);
  loadChart(visitData);
}

function loadTable(data) {
  const tbody = document.querySelector("#visitorTable tbody");
  tbody.innerHTML = "";
  data.forEach(row => {
    const btnText = row.is_blocked ? "Unblock" : "Block";
    const btnClass = row.is_blocked ? "btn-warning" : "btn-danger";
    const disabled = row.is_protected 
  ? "disabled title='Protected Admin IP' style='opacity: 0.5; cursor: not-allowed;'" 
  : "";
    tbody.innerHTML += `<tr>
      <td>${row.user}</td>
      <td>${row.ip}</td>
      <td>${row.browser}</td>
      <td>${row.platform}</td>
      <td>${row.country}</td>
      <td>${row.city}</td>
      <td>${row.date}</td>
      <td>${row.time}</td>
      <td>
  <button class="btn btn-sm ${btnClass}" ${disabled} onclick="toggleBlock('${row.ip}', this)">${btnText}</button>
  <button class="btn btn-sm btn-outline-danger ms-1" ${disabled} onclick="deleteVisit('${row.ip}', '${row.date}', '${row.time}', this)">🗑️</button>
</td>

    </tr>`;
  });
}

function filterByDate() {
  const selected = document.getElementById("filterDate").value;
  const filtered = visitData.filter(v => v.date === selected);
  loadTable(filtered);
}

function searchTable() {
  const input = document.getElementById("searchInput").value.toLowerCase();
  const rows = document.querySelectorAll("#visitorTable tbody tr");
  rows.forEach(row => {
    row.style.display = row.textContent.toLowerCase().includes(input) ? "" : "none";
  });
}

function exportToExcel(tableID) {
  const table = document.getElementById(tableID);
  let csv = [];
  const rows = table.querySelectorAll("tr");

  for (let row of rows) {
    const cols = row.querySelectorAll("td, th");
    const rowData = [];
    cols.forEach(col => {
      let text = col.innerText.replace(/"/g, '""'); // Escape quotes
      rowData.push(`"${text}"`);
    });
    csv.push(rowData.join(","));
  }

  const csvString = csv.join("\n");
  const blob = new Blob([csvString], { type: "text/csv" });
  const link = document.createElement("a");
  link.href = URL.createObjectURL(blob);
  link.download = "Visitor_Stats.csv";
  link.click();
}


function loadChart(data) {
  const ctx = document.getElementById('visitsChart').getContext('2d');
  const dateMap = {};
  data.forEach(v => dateMap[v.date] = (dateMap[v.date] || 0) + 1);
  const labels = Object.keys(dateMap);
  const counts = Object.values(dateMap);
  new Chart(ctx, {
    type: 'bar',
    data: {
      labels: labels,
      datasets: [{
        label: 'Visits per Day',
        data: counts,
        backgroundColor: '#00bcd4'
      }]
    },
    options: {
      scales: { y: { beginAtZero: true } }
    }
  });
}

function toggleBlock(ip, button) {
  if (button.disabled) return;

  const isCurrentlyBlocked = button.innerText === "Unblock";
  const action = isCurrentlyBlocked ? 'unblock_ip.php' : 'block_ip.php';
  const newLabel = isCurrentlyBlocked ? "Block" : "Unblock";
  const newClass = isCurrentlyBlocked ? "btn-danger" : "btn-warning";

  fetch(action, {
    method: 'POST',
    headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
    body: `ip=${ip}`
  })
  .then(res => res.text())
  .then(response => {
    if (response === "blocked" || response === "unblocked") {
      button.innerText = newLabel;
      button.className = `btn btn-sm ${newClass}`;
    } else {
      alert("Failed to toggle block status.");
    }
  });
}
function deleteFilteredRecords() {
  let selectedDate = document.getElementById("filterDate").value;
  let searchInput = document.getElementById("searchInput").value.trim();

  if (!selectedDate && !searchInput) {
    alert("Please use the search or date filter before deleting.");
    return;
  }

  if (!confirm("Are you sure you want to delete all filtered records?")) return;

  let postData = selectedDate 
    ? `date=${selectedDate}` 
    : `search=${encodeURIComponent(searchInput)}`;

  fetch('delete_filtered.php', {
    method: 'POST',
    headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
    body: postData
  })
  .then(res => res.text())
  .then(response => {
    if (response === "success") {
      alert("Filtered records deleted.");
      loadTable(visitData.filter(v => {
  if (selectedDate) return v.date !== selectedDate;
  if (searchInput) return !(v.user.toLowerCase().includes(searchInput.toLowerCase()) || v.ip.includes(searchInput));
  return true;
}));
    } else {
      alert("Failed to delete filtered records.");
    }
  });
}
function deleteVisit(ip, date, time, button) {
  if (!confirm(`Delete visit from IP: ${ip} on ${date} at ${time}?`)) return;

  fetch('delete_visit.php', {
    method: 'POST',
    headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
    body: `ip=${encodeURIComponent(ip)}&date=${encodeURIComponent(date)}&time=${encodeURIComponent(time)}`
  })
  .then(res => res.text())
  .then(response => {
    if (response === "deleted") {
      alert("Entry deleted successfully.");
      // Remove from visitData array
const index = visitData.findIndex(v => v.ip === ip && v.date === date && v.time === time);
if (index !== -1) visitData.splice(index, 1);
loadTable(visitData);
 // Remove row from table
    } else {
      alert("Failed to delete entry.");
    }
  });
}


</script>
</body>
</html>
