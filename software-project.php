<?php
include("connection.php");
session_start();
$user_name = $_SESSION['user_name'];

if($user_name == true){
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Sudip’s Software Projects</title>
  <style>
    * {
      box-sizing: border-box;
    }

    html, body {
      height: 100%;
      margin: 0;
      font-family: 'Segoe UI', sans-serif;
      background-color: #f2f2f2;
      color: #333;
      overflow-x: hidden;
    }

    header, footer {
      position: fixed;
      left: 0;
      width: 100%;
      background-color: #4CAF50;
      color: white;
      text-align: center;
      padding: 1rem 0;
      z-index: 1000;
    }

    header {
      top: 0;
    }

    footer {
      bottom: 0;
      font-size: 0.8rem;
    }

    h1 {
      margin: 0;
      font-size: 1.8rem;
    }

    .content {
      padding: 100px 0 60px; /* Adjust space for fixed header and footer */
      min-height: 100vh;
    }

    .projects {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(100px, 1fr));
      gap: 20px;
      padding: 30px 20px;
      max-width: 500px;
      margin: auto;
    }

    .card {
      background: white;
      border-radius: 15px;
      width: 100px;
      height: 100px;
      box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
      display: flex;
      flex-direction: column;
      align-items: center;
      justify-content: center;
      text-decoration: none;
      transition: transform 0.2s ease;
    }

    .card:hover {
      transform: scale(1.05);
    }

    .card img {
      width: 45px;
      height: 45px;
      object-fit: contain;
      margin-bottom: 6px;
    }

    .app-name {
      font-size: 0.75rem;
      font-weight: 500;
      color: #333;
      text-align: center;
    }
    /* Base Card Styles (for all) */
.card {
  background: white;
  border-radius: 15px;
  width: 100px;
  height: 100px;
  box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
  display: flex;
  flex-direction: column;
  align-items: center;
  justify-content: center;
  text-decoration: none;
  transition: transform 0.3s ease, box-shadow 0.3s ease;
}

/* Only Coming Soon Cards Animation */
.card.coming-soon {
  transform: scale(0.9);
  opacity: 0;
  animation: popIn 0.5s ease forwards;
}

/* Add animation delay via JS */
.card.coming-soon:hover {
  transform: scale(1.1);
  box-shadow: 0 8px 20px rgba(76, 175, 80, 0.3);
  animation: bounce 0.4s ease;
}

@keyframes popIn {
  from {
    opacity: 0;
    transform: scale(0.7) translateY(20px);
  }
  to {
    opacity: 1;
    transform: scale(0.9) translateY(0);
  }
}

@keyframes bounce {
  0%   { transform: scale(1.05); }
  50%  { transform: scale(1.15); }
  100% { transform: scale(1.1); }
}

  </style>
</head>
<body>

  <header>
    <h1>Software Projects</h1>
  </header>

  <div class="content">
    <div class="projects">
      <a href="tic-tac-toe.php" class="card">
        <img src="loaded-img/tic-tac-toe.png" alt="Tic Tac Toe" />
        <div class="app-name">Tic Tac Toe</div>
      </a>
      <a href="derivative.php" class="card">
        <img src="loaded-img/derivative.jpg" alt="Smart Calculator" />
        <div class="app-name">Calculator</div>
      </a>
      <a href="#"  class="card coming-soon">
        <img src="loaded-img/qm.png" alt="Coming soon" />
        <div class="app-name">Coming soon...</div>
      </a>
      <a href="#"  class="card coming-soon">
        <img src="loaded-img/qm.png" alt="Coming soon" />
        <div class="app-name">Coming soon...</div>
      </a>
      <a href="#"  class="card coming-soon">
        <img src="loaded-img/qm.png" alt="Coming soon" />
        <div class="app-name">Coming soon...</div>
      </a>
      <a href="#"  class="card coming-soon">
        <img src="loaded-img/qm.png" alt="Coming soon" />
        <div class="app-name">Coming soon...</div>
      </a>
      <a href="#"  class="card coming-soon">
        <img src="loaded-img/qm.png" alt="Coming soon" />
        <div class="app-name">Coming soon...</div>
      </a>
      <a href="#"  class="card coming-soon">
        <img src="loaded-img/qm.png" alt="Coming soon" />
        <div class="app-name">Coming soon...</div>
      </a>
    </div>
  </div>

  <footer>
    © 2025 Sudip Barman | Powered by Curiosity & Code 🚀
  </footer>
<script>
  // Only apply delay to coming soon cards
  window.addEventListener("DOMContentLoaded", () => {
    const comingSoonCards = document.querySelectorAll(".card.coming-soon");
    comingSoonCards.forEach((card, index) => {
      card.style.animationDelay = `${index * 0.1}s`;
    });
  });
</script>

</body>
</html>
<?php
} else {
   header('location:login.php');
}
?>
