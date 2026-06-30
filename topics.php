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
  <title>Explore Topics</title>
  <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;700&display=swap" rel="stylesheet">
  <style>
    * {
      box-sizing: border-box;
    }

    body {
      margin: 0;
      font-family: 'Roboto', sans-serif;
      background: #f4f4f4;
      display: flex;
      flex-direction: column;
      min-height: 100vh;
      overflow-x: hidden;
    }

    header {
      background-color: #4CAF50;
      color: white;
      text-align: center;
      padding: 20px 15px;
      font-size: 5vw;
      font-weight: bold;
      box-shadow: 0 2px 8px rgba(0, 0, 0, 0.2);
      position: fixed;
      top: 0;
      left: 0;
      width: 100%;
      z-index: 1000;
    }

    footer {
      background-color: #4CAF50;
      color: white;
      text-align: center;
      padding: 15px 10px;
      font-size: 4vw;
      position: fixed;
      bottom: 0;
      left: 0;
      width: 100%;
      z-index: 1000;
    }

    .container {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
      gap: 20px;
      padding: 120px 15px 70px; /* Adjusted for mobile spacing */
      flex: 1;
    }

    .card {
      background-size: cover;
      background-position: center;
      height: 180px;
      border-radius: 15px;
      display: flex;
      align-items: center;
      justify-content: center;
      text-align: center;
      color: white;
      font-size: 5vw;
      font-weight: bold;
      text-decoration: none;
      transition: transform 0.3s ease, box-shadow 0.3s ease;
      position: relative;
      box-shadow: 0 6px 12px rgba(0,0,0,0.2);
    }

    .card::before {
      content: '';
      position: absolute;
      inset: 0;
      background: rgba(0, 0, 0, 0.4);
      border-radius: 15px;
      z-index: 0;
    }

    .card span {
      z-index: 1;
      position: relative;
      padding: 0 5px;
    }

    .card:hover {
      transform: translateY(-5px);
      box-shadow: 0 12px 20px rgba(0, 0, 0, 0.25);
    }

    /* Desktop font adjustments */
    @media (min-width: 768px) {
      header {
        font-size: 28px;
      }
      footer {
        font-size: 18px;
      }
      .card {
        font-size: 22px;
        height: 200px;
      }
    }
  </style>
</head>
<body>

  <header>
    Explore Knowledge Categories
  </header>

  <div class="container">
    <a href="software-project.php" class="card" style="background-image: url('loaded-img/software.jpg');">
      <span>Software</span>
    </a>
    <a href="electronics-project.php" class="card" style="background-image: url('loaded-img/electronics.jpg');">
      <span>Electronics</span>
    </a>
    <a href="science-project.php" class="card" style="background-image: url('loaded-img/scienceexperiment.jpg');">
      <span>Science Experiment</span>
    </a>
  </div>

  <footer>
    More topics coming soon...
  </footer>

</body>
</html>
<?php
} else {
   header('location:login.php');
}
?>
