<?php
session_start();
include("connection.php");
if (!isset($_SESSION['user_name'])) {
    header("Location: login.php");
    exit();
}
// Only check _after_ confirming it's set
$id = isset($_GET['id']) ? intval($_GET['id']) : null;
$title = isset($_GET['title']) ? trim($_GET['title']) : null;

if ($id === null || $title === null) {
  echo "<h2 style='text-align:center;'>Invalid Access</h2>";
  exit;
}

$title_input = urldecode(trim($_GET['title']));
$title_safe = strtolower(mysqli_real_escape_string($conn, $title_input));
$row = null;

// Check form table
$query = "SELECT * FROM form";
$result = mysqli_query($conn, $query);

while ($temp = mysqli_fetch_assoc($result)) {
  if (strtolower(trim($temp['title'])) === $title_safe) {
    $row = $temp;
    break;
  }
}

// If not found in form, try form4
if (!$row) {
  $query = "SELECT * FROM form4";
  $result = mysqli_query($conn, $query);

  while ($temp = mysqli_fetch_assoc($result)) {
    if (strtolower(trim($temp['title'])) === $title_safe) {
      $row = $temp;
      break;
    }
  }
}

if (!$row) {
  echo "<h2 style='text-align:center;'>Project Not Found!</h2>";
  echo "<p>Debug Title You Gave: <b>" . htmlspecialchars($title_input) . "</b></p>";
  exit;
}

// Extract details
$title = $row['title'];
$url = $row['url'];
$about = $row['about'];
$materials = $row['materials'];
$diagram = $row['diagram'];
?>


<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title><?= htmlspecialchars($title) ?></title>
  <style>
    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
      font-family: 'Segoe UI', sans-serif;
    }

    body {
      background-color: #ffffff;
      padding-top: 80px;
      padding-bottom: 60px;
      overflow-x: hidden;
    }

    header, footer {
      background-color: #4CAF50;
      color: white;
      text-align: center;
      padding: 15px 10px;
      position: fixed;
      width: 100%;
      z-index: 1000;
    }

    header {
      top: 0;
      font-size: 20px;
      font-weight: bold;
    }

    footer {
      bottom: 0;
      font-size: 14px;
    }

    .container {
      max-width: 900px;
      margin: auto;
      padding: 20px;
    }

    .video-container {
      position: relative;
      width: 100%;
      max-width: 800px;
      margin: auto;
      padding-top: 450px;
      overflow: hidden;
      border-radius: 8px;
      box-shadow: 0 2px 8px rgba(0,0,0,0.2);
    }

    .video-container iframe {
      position: absolute;
      top: 0;
      left: 0;
      width: 100%;
      height: 100%;
      border: 0;
    }
      body.dark-mode {
  background-color: #121212;
  color: #e0e0e0;
}

.dark-mode header,
.dark-mode footer {
  background-color: #1e1e1e;
  color: #ffffff;
}

.dark-mode .video-container {
  box-shadow: 0 2px 8px rgba(255, 255, 255, 0.1);
}

.dark-mode .section-title {
  color: #90caf9;
}

.dark-mode ul li {
  color: #e0e0e0;
}

.dark-mode .about-text {
  color: #cccccc;
}

.dark-mode img.diagram {
  box-shadow: 0 4px 12px rgba(255, 255, 255, 0.1);
}

#darkModeToggle {
  position: absolute;
  right: 15px;
  top: 10px;
  cursor: pointer;
  font-size: 18px;
  background: transparent;
  border: none;
  color: white;
}
a[download] img {
  font-size: 20px;
  color: #4CAF50;
  margin-left: 8px;
  transition: transform 0.2s, color 0.2s;
}

a[download] img:hover {
  color: #2e7d32;
  transform: scale(1.2);
}


    @media (max-width: 600px) {
      .video-container {
        padding-top: 56.25%;
      }
    }

    .section-title {
      font-weight: bold;
      font-size: 18px;
      margin-top: 25px;
    }

    ul {
      margin-top: 10px;
      padding-left: 20px;
    }

    .about-text {
      margin-top: 10px;
      line-height: 1.6;
    }

    img.diagram {
      display: block;
      max-width: 100%;
      margin: 20px auto;
      border-radius: 10px;
      box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
    }
  </style>
</head>
<body>

<header>
  <?= htmlspecialchars($title) ?>
  <button id="darkModeToggle" title="Toggle Dark Mode">🌙</button>
</header>

<div class="container">
<?php
  $videoId = '';
  if (strpos($url, 'youtube.com') !== false && strpos($url, 'v=') !== false) {
    parse_str(parse_url($url, PHP_URL_QUERY), $ytParams);
    $videoId = $ytParams['v'] ?? '';
  } elseif (strpos($url, 'youtu.be/') !== false) {
    $videoId = basename(parse_url($url, PHP_URL_PATH));
  }
?>

<div class="video-container">
  <iframe src="https://www.youtube.com/embed/<?= htmlspecialchars($videoId) ?>"
          title="Project Video" allowfullscreen></iframe>
</div>

<div class="section-title">About the project:</div>
<div class="about-text">
  <?= nl2br(htmlspecialchars($about)) ?>
</div>

<div class="section-title">Materials:</div>
<ul>
<?php
  $items = explode("\n", $materials);
  foreach ($items as $item) {
    echo "<li>" . htmlspecialchars(trim($item)) . "</li>";
  }
?>
</ul>

<?php if (!empty($diagram)) { ?>
  <div class="section-title">
    Project Diagram:
<a href="<?= htmlspecialchars($diagram) ?>" download title="Download Diagram">
  <img src="loaded-img/download-solid.svg" alt="Download" style="width: 22px; vertical-align: middle;">
</a>

  </div>
  <img src="<?= htmlspecialchars($diagram) ?>" alt="Project Diagram" class="diagram" />
<?php } ?>

</div>

<footer>
  © 2025 Sudip Barman | Powered by Curiosity & Code 🚀
</footer>
<script>
  const body = document.body;
  const toggle = document.getElementById("darkModeToggle");

  // Apply saved mode on load
  if (localStorage.getItem("darkMode") === "enabled") {
    body.classList.add("dark-mode");
    toggle.textContent = "☀️";
  }

  toggle.addEventListener("click", () => {
    body.classList.toggle("dark-mode");
    const isDark = body.classList.contains("dark-mode");
    toggle.textContent = isDark ? "☀️" : "🌙";
    localStorage.setItem("darkMode", isDark ? "enabled" : "disabled");
  });
</script>

</body>
</html>
