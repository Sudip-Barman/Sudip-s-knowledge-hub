<?php
include("track_user.php");
$user_name = $_SESSION['user_name'] ?? null;

if (!$user_name) {
    header('location: login.php');
    exit();
}

// First, try to get email from form2
$stmt = $conn->prepare("SELECT email FROM form2 WHERE name = ?");
$stmt->bind_param("s", $user_name);
$stmt->execute();
$res = $stmt->get_result();
$user = $res->fetch_assoc();

if (!$user) {
    // Try from form3 if not found in form2
    $stmt = $conn->prepare("SELECT email FROM form3 WHERE name = ?");
    $stmt->bind_param("s", $user_name);
    $stmt->execute();
    $res = $stmt->get_result();
    $user = $res->fetch_assoc();
}

if (!$user) {
    echo "<script>alert('No email found for this user'); window.location.href = 'index.php';</script>";
    exit();
}

$user_email = $user['email'];

// Get all alerts for this user
$alert_query = $conn->prepare("SELECT alert_type, message FROM user_alert WHERE email = ?");
$alert_query->bind_param("s", $user_email);
$alert_query->execute();
$alerts = $alert_query->get_result();
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Sudip's Knowledge Hub</title>
  <style>
    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    }

    html {
      scroll-padding-top: 80px;
    }

    body {
      background-color: #f4f4f4;
       overflow-x: hidden;
    }

    /* ---------- HEADER ---------- */
    header {
      background-color: #4CAF50;
      color: white;
      position: fixed;
      top: 0;
      width: 100%;
      z-index: 999;
      padding: 12px 20px;
      display: flex;
      flex-direction: column;
      align-items: center;
      text-align: center;
      box-shadow: 0 2px 8px rgba(0, 0, 0, 0.15);
    }

    .header-title {
      font-size: 20px;
      font-weight: 600;
      margin-bottom: 8px;
    }

    .header-buttons {
      display: flex;
      gap: 10px;
    }

    .header-buttons a {
      background-color: white;
      color: #4CAF50;
      padding: 4px 8px;
      font-size: 11px;
      border-radius: 3px;
      font-weight: 600;
      text-decoration: none;
      transition: 0.3s;
    }

    .header-buttons a:hover {
      background-color: #e8f5e9;
    }

    .menu-toggle {
      font-size: 24px;
      cursor: pointer;
      position: absolute;
      left: 20px;
      top: 50%;
      transform: translateY(-50%);
      z-index: 1000;
      user-select: none;
    }

    /* ---------- SIDEBAR DASHBOARD ---------- */
    .dashboard {
  position: fixed;
  top: 0;
  left: -280px;
  width: 260px;
  height: 100%;
  background: linear-gradient(to bottom, #00838f, #00acc1);
  color: white;
  z-index: 1001;
  transition: left 0.3s ease;
  box-shadow: 2px 0 10px rgba(0, 0, 0, 0.3);
}

.dashboard.open {
  left: 0;
}

.dashboard-content {
  display: flex;
  flex-direction: column;
  height: 100%;
  justify-content: space-between;
  padding: 20px;
  align-items: center;
}

.profile-img {
  width: 80px;
  height: 80px;
  border-radius: 50%;
  border: 3px solid white;
  margin-bottom: 15px;
}

.dashboard-desc {
  text-align: center;
  font-size: 14px;
  margin-bottom: 20px;
  padding: 0 10px;
}

.logout-button,
.whatsapp-chat {
  background-color: white;
  padding: 8px 16px;
  text-decoration: none;
  font-weight: bold;
  border-radius: 5px;
  transition: background-color 0.3s;
  text-align: center;
  width: 100%;
}

.logout-button {
  color: #00838f;
}

.logout-button:hover {
  background-color: #b2ebf2;
}

.whatsapp-chat {
  background-color: #00acc1;
  color: white;
}

.whatsapp-chat:hover {
  background-color: #00838f;
}

.bottom-buttons {
  display: flex;
  flex-direction: column;
  gap: 10px;
  width: 100%;
  align-items: center;
}

.close-btn {
  position: absolute;
  top: 10px;
  right: 15px;
  font-size: 22px;
  font-weight: bold;
  cursor: pointer;
}
    /* ---------- MAIN CONTENT ---------- */
.main-container {
  display: grid;
  grid-template-columns: 2fr 1.2fr; /* Hero (left) & Side banners (right) */
  gap: 20px;
  padding: 100px 20px 20px;
  animation: fadeIn 1.5s ease-in;
}

.carousel {
  position: relative;
  overflow: hidden;
  border-radius: 15px;
  width: 100%;
  height: 300px;
  max-width: 100%;
}

.slides {
  display: flex;
  transition: transform 0.5s ease-in-out;
  height: 100%;
}

.hero {
  flex: 0 0 100%;
  background-size: cover;
  background-position: center;
  background-repeat: no-repeat;
  height: 100%;
  border-radius: 15px;
  display: flex;
  align-items: center;
  justify-content: center;
  color: white;
  position: relative;
  overflow: hidden;
   text-decoration: none !important;
}

.hero::before {
  content: '';
  position: absolute;
  inset: 0;
  background: rgba(0, 0, 0, 0.4);
  z-index: 0;
}

.hero-content {
  z-index: 1;
  text-align: center;
  padding: 20px;
}


.hero::before {
  content: '';
  position: absolute;
  top: 0;
  left: 0;
  width: 100%;
  height: 100%;
  background: rgba(0, 0, 0, 0.4); /* Dark overlay */
  border-radius: 15px;
}

.hero-content {
  position: relative;
  z-index: 1;
  width: 100%;
  height: 100%;
  padding: 20px;
  display: flex;
  flex-direction: column;
  justify-content: center;
  text-align: center;
}

.hero-content h2 {
  font-size: 1.8em;
  margin-bottom: 10px;
  animation: slideUp 0.8s ease-out;
}

.hero-content p {
  font-size: 1.1em;
  margin-bottom: 15px;
}

.hero-button {
  margin-top: 10px;
  padding: 10px 20px;
  background: white;
  color: black;
  border-radius: 8px;
  font-weight: bold;
  display: inline-block;
  font-size: 1em;
  box-shadow: 0 3px 6px rgba(0,0,0,0.2);
}

.hero-button:hover {
  background: #ddd;
  transform: scale(1.05);
}
tr:nth-child(2) { background-color: #e3f2fd; }
tr:nth-child(3) { background-color: #e8f5e9; }
tr:nth-child(4) { background-color: #fff3e0; }

.dots {
  text-align: center;
  margin-top: 15px;
  padding-bottom: 10px;
  position: relative;
  z-index: 10;
}

.dot {
  height: 12px;
  width: 12px;
  margin: 0 6px;
  background-color: #ccc;
  border-radius: 50%;
  display: inline-block;
  cursor: pointer;
  transition: background-color 0.3s;
}

.dot.active {
  background-color: #333;
}


    .side-banners {
      flex: 1;
      display: flex;
      flex-direction: column;
      gap: 10px;
      min-width: 200px;
    }

    .banner {
      background-size: cover;
      background-position: center;
      border-radius: 10px;
      height: 120px;
      display: flex;
      align-items: center;
      justify-content: center;
      font-weight: bold;
      color: white;
      cursor: pointer;
      text-decoration: none;
    }

    .banner:hover {
      transform: scale(1.05);
    }

    .section-title {
      margin: 30px 20px 10px;
      font-size: 1.4em;
      font-weight: bold;
      animation: fadeIn 1.5s ease-in;
    }

    .cards-row {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(160px, 1fr));
      gap: 15px;
      padding: 0 20px 80px;
      
    }
    .cards-row a {
  text-decoration: none;
  color: inherit;
}


    .card {
      background: white;
      padding: 10px;
      border-radius: 10px;
      text-align: center;
      box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
      cursor: pointer;
    }

    .card:hover {
      transform: translateY(-5px);
    }

    .card img {
      width: 60%;
      border-radius: 8px;
    }

    .card-title {
      margin-top: 10px;
      font-weight: bold;
      font-size: 0.95em;
    }    .slides, .hero {
  user-select: none;
  -webkit-user-drag: none;
}


    footer {
      position: fixed;
      bottom: 0;
      left: 0;
      width: 100%;
      background-color: #4CAF50;
      color: white;
      text-align: center;
      padding: 6px;
      font-size: 0.75em;
      z-index: 999;
    }
.dashboard {
  position: fixed;
  top: 0;
  left: -260px;
  width: 240px;
  height: 100%;
  background: linear-gradient(to bottom, #00838f, #00acc1);
  color: white;
  z-index: 1001;
  transition: left 0.3s ease, width 0.3s ease;
  box-shadow: 2px 0 10px rgba(0, 0, 0, 0.3);
  border-top-right-radius: 12px;
  border-bottom-right-radius: 12px;
}

.dashboard.open {
  left: 0;
}

.dashboard-content {
  display: flex;
  flex-direction: column;
  height: 100%;
  justify-content: space-between;
  padding: 20px;
  align-items: center;
}

@media (max-width: 768px) {
  .dashboard {
    width: 60vw; /* slim and neat */
    left: -60vw;
    border-top-right-radius: 15px;
    border-bottom-right-radius: 15px;
    padding-top: 20px;
  }

  .dashboard.open {
    left: 0;
  }

  .dashboard-content {
    padding: 15px 10px;
    gap: 20px;
  }

  .profile-img {
    width: 65px;
    height: 65px;
    margin-bottom: 10px;
  }

  .dashboard-desc {
    font-size: 13px;
    text-align: center;
    padding: 0 10px;
    line-height: 1.5;
  }

  .logout-button,
  .whatsapp-chat {
    font-size: 13px;
    padding: 10px;
    width: 100%;
  }

  .close-btn {
    top: 8px;
    right: 10px;
    font-size: 20px;
  }
}


    @media (min-width: 769px) {
      header {
        flex-direction: row;
        justify-content: center;
        align-items: center;
        padding: 12px 30px;
      }

      .header-title {
        flex: 1;
        text-align: center;
        margin-bottom: 0;
      }

      .header-buttons {
        position: absolute;
        right: 30px;
        top: 50%;
        transform: translateY(-50%);
      }
    }

    @media (max-width: 768px) {
      .header-buttons {
        flex-direction: column;
        align-items: center;
      }
    }

    @keyframes fadeIn {
      0% { opacity: 0; transform: translateY(30px); }
      100% { opacity: 1; transform: translateY(0); }
    }

    @keyframes slideUp {
      from { transform: translateY(20px); opacity: 0; }
      to { transform: translateY(0); opacity: 1; }
    }
    @media (max-width: 768px) {
  .main-container {
    grid-template-columns: 1fr;
    padding: 100px 10px 20px;
  }

  .carousel {
    height: 220px;
  }

  .hero-content h2 {
    font-size: 1.2em;
  }

  .hero-content p {
    font-size: 0.9em;
  }

  .hero-button {
    font-size: 0.9em;
    padding: 8px 16px;
  }

  .side-banners {
    flex-direction: row;
    flex-wrap: wrap;
    justify-content: center;
    gap: 10px;
    margin-top: 15px;
  }

  .banner {
    height: 100px;
    flex: 1 1 calc(50% - 10px);
    font-size: 0.9em;
  }

  .cards-row {
    grid-template-columns: repeat(auto-fit, minmax(140px, 1fr));
    padding: 0 10px 80px;
  }

  footer {
    font-size: 0.7em;
    padding: 5px;
  }

  .header-title {
    font-size: 18px;
  }

  .header-buttons {
    flex-direction: column;
    gap: 5px;
    padding-top: 5px;
  }

  .menu-toggle {
    left: 10px;
    font-size: 22px;
  }
    }
.alert-box-wrapper {
  position: relative;
  top: 60px; /* adjust to your header height */
  left: 50%;
  transform: translateX(-50%);
  width: auto;
  max-width: 95vw;
  display: flex;
  flex-direction: column;
  align-items: center;
  animation: fadeDown 0.5s ease;
}


@keyframes fadeAlertDown {
  0% {
    opacity: 0;
    transform: translateY(-20px);
  }
  100% {
    opacity: 1;
    transform: translateY(0);
  }
}
.toast-container {
  position: fixed;
  top: -100px;
  left: 50%;
  transform: translateX(-50%);
  background: linear-gradient(to right, #b2ebf2, #4dd0e1); color: #006064; /* Soft light blue */
  backdrop-filter: blur(10px);
  color: #45f3ffff; /* Deep blue text */
  padding: 16px 28px;
  border-radius: 16px;
  font-size: 18px;
  font-weight: 600;
  box-shadow: 0 10px 24px rgba(0, 0, 0, 0.15);
  display: flex;
  align-items: center;
  gap: 12px;
  opacity: 0;
  z-index: 9999;
  transition: all 0.6s ease;
  border: 1px solid #bbdefb;
}

.toast-container.show {
  top: 50px;
  opacity: 1;
  animation: toastSlideIn 0.8s ease forwards;
}

.toast-content .emoji {
  font-size: 26px;
}

.toast-content .text {
  color: #0d47a1;
}

@keyframes toastSlideIn {
  0% {
    transform: translate(-50%, -40px);
    opacity: 0;
  }
  100% {
    transform: translate(-50%, 0);
    opacity: 1;
  }
}
@keyframes toastSlideIn {
  0% {
    transform: translate(-50%, -40px) scale(0.9);
    opacity: 0;
  }
  60% {
    transform: translate(-50%, 5px) scale(1.02);
    opacity: 1;
  }
  100% {
    transform: translate(-50%, 0) scale(1);
  }
}

</style>
</head>
<body>

  <!-- SIDEBAR DASHBOARD -->
  <div id="dashboard" class="dashboard">
    <div class="close-btn" onclick="toggleDashboard()">×</div>
    <div class="dashboard-content">
      <div class="top-section">
        <img src="loaded-img/logo.png" alt="Profile" class="profile-img">
        <p class="dashboard-desc">Welcome to Sudip's Knowledge Hub. Explore, Learn, and Grow with us! and you can also share your idea with us!</p>
      </div>
      <div class="bottom-buttons">
        <a href="my_uploads.php" class="logout-button">🎨 Creator Panel</a>
        <a href="logout.php" class="logout-button">Logout</a>
        <a href="https://wa.me/9733085546?text=Hello%2C%20I%20need%20some%20help." target="_blank" class="whatsapp-chat">💬 Help & Support</a>
      </div>
    </div>
  </div>

  <!-- HEADER -->
  <header>
    <div class="menu-toggle" onclick="toggleDashboard()">☰</div>
    <div class="header-title">Sudip’s Knowledge Hub</div>
  </header>
<?php if ($alerts->num_rows > 0): ?>
  <div class="alert-box-wrapper">
    <?php while ($row = $alerts->fetch_assoc()): 
      $type = trim($row['alert_type']);
      $bgColor = '#fff';
      $borderColor = '#000';
      $textColor = '#333';

      switch ($type) {
        case '☘️Thank you':
          $bgColor = '#e8f5e9';
          $borderColor = '#4caf50';
          $textColor = '#2e7d32';
          break;
        case '📋Notice':
          $bgColor = '#fffde7';
          $borderColor = '#fbc02d';
          $textColor = '#f57f17';
          break;
        case '⚠️Warning':
          $bgColor = '#fff3e0';
          $borderColor = '#ff9800';
          $textColor = '#ef6c00';
          break;
        case '🚫alert':
          $bgColor = '#ffebee';
          $borderColor = '#e53935';
          $textColor = '#b71c1c';
          break;
      }
    ?>
      <div class="single_alert" style="
        background-color: <?= $bgColor ?>;
        border-left: 6px solid <?= $borderColor ?>;
        color: <?= $textColor ?>;
        padding: 12px 20px;
        border-radius: 10px;
        font-weight: 500;
        font-size: 1rem;
        max-width: 90vw;
        width: fit-content;
        box-shadow: 0 4px 12px rgba(0,0,0,0.1);
        margin: 10px auto;
        animation: fadeDown 0.5s ease;
        text-align: center;
      ">
        <?= htmlspecialchars($type) ?>: <?= htmlspecialchars($row['message']) ?>
      </div>
    <?php endwhile; ?>
  </div>
<?php endif; ?>


<?php
$slides = [];
$result = mysqli_query($conn, "SELECT * FROM hero_sliders ORDER BY id ASC");

while ($row = mysqli_fetch_assoc($result)) {
    $id = (int)$row['id'];// optional default check
       if (empty($row['title'])) {
    $row['title'] = "Explore Ideas with Us";
}
if (empty($row['description'])) {
    $row['description'] = "Join our platform to discover and share knowledge.";
}
if (empty($row['image_url'])) {
    $row['image_url'] = "default_slide_$id.jpg";
}
if (empty($row['link_url'])) {
    $row['link_url'] = "#";
} else {
    $row['link_url'] = trim($row['link_url']);
    
    // Prepend https:// if protocol is missing
    if (!preg_match('/^https?:\/\//i', $row['link_url'])) {
        $row['link_url'] = 'https://' . $row['link_url'];
    }

    // Sanitize and validate
    $row['link_url'] = filter_var($row['link_url'], FILTER_SANITIZE_URL);
    if (!filter_var($row['link_url'], FILTER_VALIDATE_URL)) {
        $row['link_url'] = "#";
    }
}

    $slides[] = $row;
}
?>
<div class="main-container">
  <div class="carousel-container"> <!-- NEW wrapper -->
    <div class="carousel">
      <div id="slideContainer" class="slides">
        <?php foreach ($slides as $index => $s): ?>
          <a href="<?= htmlspecialchars($s['link_url']) ?>" class="hero <?= $index === 0 ? 'active' : '' ?>" style="background-image: url('<?= htmlspecialchars($s['image_url']) ?>');">
            <div class="hero-content">
              <h2><?= htmlspecialchars($s['title']) ?></h2>
              <p><?= htmlspecialchars($s['description']) ?></p>
            </div>
          </a>
        <?php endforeach; ?>
      </div>
    </div>
    <div class="dots">
      <?php foreach ($slides as $i => $_): ?>
        <span class="dot <?= $i === 0 ? 'active' : '' ?>" onclick="moveSlide(<?= $i ?>)"></span>
      <?php endforeach; ?>
    </div>
  </div>

  <!-- Right side banners -->
  <div class="side-banners">
    <a href="topics.php" class="banner" style="background-image:url('loaded-img/event.png')">Projects</a>
    <a href="#" class="banner" style="background-image:url('loaded-img/project.png')">New Projects</a>
    <a href="free_tools.php" class="banner" style="background-image:url('loaded-img/tech.png')">Free Tools</a>
  </div>
</div>


  <div class="section-title">Suggested Courses</div>
<div class="cards-row">
  <div class="card">
    <a href="https://www.youtube.com/watch?v=8z_OhTcpMkw&list=PLejKBGxF74J67G7KSGHA4JPOKW9H3cQq3">
      <img src="loaded-img/php.png" alt="PHP Course">
      <div class="card-title">Backend with PHP</div>
    </a>
  </div>

  <div class="card">
    <a href="https://youtu.be/irqbmMNs2Bo?si=9SWPsBv-6j1mHlBw">
      <img src="loaded-img/C.png" alt="C Course">
      <div class="card-title">C Programming</div>
    </a>
  </div>

  <div class="card">
    <a href="#">
      <img src="loaded-img/java.png" alt="JavaScript Course">
      <div class="card-title">JavaScript Mastery</div>
    </a>
  </div>

  <div class="card">
    <a href="#">
      <img src="loaded-img/python.png" alt="Python Course">
      <div class="card-title">Learn Python</div>
    </a>
  </div>
</div>
<div id="welcome-toast" class="toast-container">
  <div class="toast-content">
    <span class="emoji">👋</span>
    <span class="text">Welcome <strong id="user-name">User</strong></span>
  </div>
</div>

  <footer>© Sudip 2025 · All rights reserved.</footer>

<script>
  let currentIndex = 0;
  const slides = document.querySelector("#slideContainer");
  const dots = document.querySelectorAll(".dot");
  const heroes = document.querySelectorAll(".hero");

  function moveSlide(index) {
    currentIndex = index;
    slides.style.transform = `translateX(-${index * 100}%)`;
    heroes.forEach((slide, i) => slide.classList.toggle('active', i === index));
    dots.forEach((dot, i) => dot.classList.toggle('active', i === index));
  }

  // Initial slide
  moveSlide(0);

  // Drag control helpers
  function disableTransition() {
    slides.style.transition = 'none';
  }

  function enableTransition() {
    slides.style.transition = 'transform 0.5s ease-in-out';
  }

  // Touch support for mobile
  let startX = 0;
  let isDragging = false;
  const threshold = 50;

  slides.addEventListener("touchstart", (e) => {
    startX = e.touches[0].clientX;
    isDragging = true;
    disableTransition();
  });

  slides.addEventListener("touchmove", (e) => {
    if (!isDragging) return;
    let diffX = e.touches[0].clientX - startX;
    if (Math.abs(diffX) > threshold) {
      if (diffX < 0) {
        currentIndex = (currentIndex + 1) % heroes.length;
      } else {
        currentIndex = (currentIndex - 1 + heroes.length) % heroes.length;
      }
      moveSlide(currentIndex);
      isDragging = false;
    }
  });

  slides.addEventListener("touchend", () => {
    isDragging = false;
    enableTransition();
  });

  // Mouse drag support for desktop
  slides.addEventListener("mousedown", (e) => {
    startX = e.clientX;
    isDragging = true;
    disableTransition();
  });

  slides.addEventListener("mousemove", (e) => {
    if (!isDragging) return;
    let diffX = e.clientX - startX;
    if (Math.abs(diffX) > threshold) {
      if (diffX < 0) {
        currentIndex = (currentIndex + 1) % heroes.length;
      } else {
        currentIndex = (currentIndex - 1 + heroes.length) % heroes.length;
      }
      moveSlide(currentIndex);
      isDragging = false;
    }
  });

  slides.addEventListener("mouseup", () => {
    isDragging = false;
    enableTransition();
  });

  slides.addEventListener("mouseleave", () => {
    isDragging = false;
    enableTransition();
  });

  // Dot click support
  dots.forEach((dot, i) => {
    dot.addEventListener("click", () => {
      moveSlide(i);
    });
  });

  // Optional: Auto slide every 5 seconds
  setInterval(() => {
    currentIndex = (currentIndex + 1) % heroes.length;
    moveSlide(currentIndex);
  }, 5000);

  // Sidebar toggle
  function toggleDashboard() {
    document.getElementById("dashboard").classList.toggle("open");
  }

  // Click outside to close sidebar
  document.addEventListener("click", function (e) {
    const dashboard = document.getElementById("dashboard");
    const toggle = document.querySelector(".menu-toggle");
    if (dashboard.classList.contains("open") &&
        !dashboard.contains(e.target) &&
        !toggle.contains(e.target)) {
      dashboard.classList.remove("open");
    }
  });

  // Escape key closes sidebar
  document.addEventListener("keydown", function (e) {
    if (e.key === "Escape") {
      document.getElementById("dashboard").classList.remove("open");
    }
  });
</script>
<script>
  // Call this after successful login
  function showWelcomeToast(name) {
    const toast = document.getElementById('welcome-toast');
    document.getElementById('user-name').textContent = name;
    toast.classList.add('show');
    setTimeout(() => {
      toast.classList.remove('show');
    }, 4000);
  }

  // If sessionStorage set, show toast
  window.addEventListener("DOMContentLoaded", () => {
    const name = sessionStorage.getItem("welcomeUser");
    if (name) {
      showWelcomeToast(name);
      sessionStorage.removeItem("welcomeUser");
    }
  });
</script>
</body>
</html>


