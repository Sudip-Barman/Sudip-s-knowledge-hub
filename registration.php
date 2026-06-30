<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Registration Selection</title>
  <style>
    * {
      box-sizing: border-box;
    }

    body {
      margin: 0;
      font-family: Arial, sans-serif;
      background: linear-gradient(to right, #2c3e50, #3498db);
      display: flex;
      justify-content: center;
      align-items: center;
      height: 100vh;
      color: white;
      padding: 20px;
      overflow-x: hidden;
    }

    .container {
      text-align: center;
      background-color: rgba(255, 255, 255, 0.1);
      padding: 40px 20px;
      border-radius: 15px;
      width: 100%;
      max-width: 400px;
      box-shadow: 0 8px 20px rgba(0,0,0,0.3);
    }

    .container h1 {
      margin-bottom: 30px;
      font-size: 2rem;
    }

    .container button {
      margin: 10px 0;
      padding: 15px 20px;
      font-size: 1rem;
      background-color: #1abc9c;
      border: none;
      border-radius: 10px;
      cursor: pointer;
      transition: background-color 0.3s;
      color: white;
      width: 100%;
      max-width: 250px;
    }

    .container button:hover {
      background-color: #16a085;
    }

    @media (max-width: 500px) {
      .container {
        padding: 30px 15px;
      }

      .container h1 {
        font-size: 1.5rem;
      }

      .container button {
        font-size: 0.95rem;
        padding: 12px 18px;
      }
    }
  </style>
</head>
<body>
  <div class="container">
    <h1>Register As</h1>
    <button onclick="location.href='normal_registration.php'">Normal Registration</button>
    <button onclick="location.href='creator_registration.php'">Creator Registration</button>
  </div>
</body>
</html>
