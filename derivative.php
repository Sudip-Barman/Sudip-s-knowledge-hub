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
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Derivative Calculator</title>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/mathjs/11.5.0/math.min.js"></script>
  <style>
    body {
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
      display: flex;
      justify-content: center;
      align-items: center;
      height: 100vh;
      background: linear-gradient(135deg, #e0eafc, #cfdef3);
      flex-direction: column;
      margin: 0;
      padding: 20px;
      overflow-x: hidden;
    }

    .container {
      background: #ffffff;
      padding: 25px 30px;
      border-radius: 12px;
      box-shadow: 0 8px 20px rgba(0, 0, 0, 0.1);
      text-align: center;
      width: 360px;
      max-width: 100%;
      transition: box-shadow 0.3s ease;
    }

    .container:hover {
      box-shadow: 0 12px 30px rgba(0, 0, 0, 0.15);
    }

    h2 {
      color: #333;
      margin-bottom: 20px;
      font-weight: 700;
    }

    input {
      margin: 10px 0 15px;
      padding: 10px 15px;
      width: 100%;
      border: 2px solid #0077b6;
      border-radius: 8px;
      font-size: 1rem;
      transition: border-color 0.3s ease;
    }

    input:focus {
      border-color: #023e8a;
      outline: none;
      box-shadow: 0 0 8px #023e8a88;
    }

    button {
      background: #0077b6;
      color: #fff;
      border: none;
      padding: 12px 0;
      font-size: 1.1rem;
      font-weight: 600;
      width: 100%;
      border-radius: 8px;
      cursor: pointer;
      transition: background 0.3s ease;
      box-shadow: 0 4px 10px rgba(0, 119, 182, 0.4);
    }

    button:hover {
      background: #023e8a;
      box-shadow: 0 6px 15px rgba(2, 62, 138, 0.6);
    }

    h3 {
      margin-top: 25px;
      color: #444;
      font-weight: 600;
    }

    #result {
      margin-top: 8px;
      font-size: 1.1rem;
      color: #0077b6;
      min-height: 28px;
      font-weight: 600;
      word-wrap: break-word;
    }

    .keyboard {
      display: grid;
      grid-template-columns: repeat(5, 1fr);
      gap: 8px;
      margin-top: 20px;
    }

    .key {
      padding: 12px 0;
      background: #caf0f8;
      border-radius: 7px;
      text-align: center;
      font-weight: 600;
      color: #023e8a;
      user-select: none;
      cursor: pointer;
      box-shadow: 0 3px 6px rgba(2, 62, 138, 0.3);
      transition: background 0.25s ease, color 0.25s ease;
    }

    .key:hover {
      background: #90e0ef;
      color: #0077b6;
      box-shadow: 0 4px 8px rgba(0, 119, 182, 0.5);
    }

    .creator-tag {
      position: fixed;
      bottom: 6px;
      right: 10px;
      font-size: 11px;
      font-style: italic;
      color: #000000a0;
      z-index: 99;
      pointer-events: none;
    }

    .menu-icon {
      position: fixed;
      top: 15px;
      left: 15px;
      font-size: 28px;
      cursor: pointer;
      z-index: 100;
      color: white;
      background: linear-gradient(135deg, #0077b6, #023e8a);
      border-radius: 6px;
      padding: 8px 12px;
      box-shadow: 0 3px 8px rgba(0, 62, 138, 0.7);
      user-select: none;
      transition: background 0.3s ease;
    }

    .menu-icon:hover {
      background: linear-gradient(135deg, #023e8a, #0077b6);
    }

    .drawer {
      position: fixed;
      top: 0;
      left: -320px;
      height: 100%;
      width: 270px;
      background: linear-gradient(145deg, #0077b6, #023e8a);
      color: white;
      box-shadow: 5px 0 20px rgba(0, 0, 0, 0.3);
      padding: 25px 20px;
      transition: left 0.35s cubic-bezier(0.4, 0, 0.2, 1);
      z-index: 200;
      display: flex;
      flex-direction: column;
      align-items: center;
      border-top-right-radius: 16px;
      border-bottom-right-radius: 16px;
      backdrop-filter: saturate(180%) blur(12px);
    }

    .drawer.open {
      left: 0;
    }

    .drawer .close-btn {
      align-self: flex-end;
      font-size: 26px;
      cursor: pointer;
      margin-bottom: 20px;
      color: #ffffffdd;
      background: transparent;
      border: none;
      user-select: none;
    }

    .dev-image {
      width: 90px;
      height: 90px;
      border-radius: 50%;
      object-fit: cover;
      margin-bottom: 15px;
      border: 3px solid white;
      box-shadow: 0 3px 10px rgba(0, 0, 0, 0.3);
    }

    .drawer h3 {
      color: #ff6f61;
      margin: 12px 0 6px;
      font-size: 1.4rem;
      font-weight: 700;
    }

    .drawer p {
      font-size: 1rem;
      text-align: center;
      margin: 4px 0;
      opacity: 0.9;
    }

    @media (max-width: 600px) {
      body {
        align-items: flex-start;
      }

      .container {
        width: 100%;
        max-width: 100%;
        margin-top: 30px;
        padding: 20px 16px;
      }

      h2 {
        font-size: 1.4rem;
      }

      input, button {
        font-size: 1rem;
        padding: 10px;
      }

      .keyboard {
        grid-template-columns: repeat(3, 1fr);
        gap: 6px;
      }

      .key {
        font-size: 0.95rem;
        padding: 10px 0;
      }

      .menu-icon {
        font-size: 22px;
        padding: 6px 10px;
      }

      .drawer {
        width: 240px;
        padding: 20px 15px;
      }

      .drawer h3 {
        font-size: 1.2rem;
      }

      .drawer p {
        font-size: 0.9rem;
      }

      .dev-image {
        width: 75px;
        height: 75px;
      }
    }
  </style>
</head>
<body>

  <div class="menu-icon" onclick="toggleDrawer()">☰</div>

  <div id="drawer" class="drawer">
    <span class="close-btn" onclick="toggleDrawer()">×</span>
    <img src="Subhodeep.jpg" alt="Developer" class="dev-image">
    <h3>Subhodeep Garai</h3>
    <p>Inventor of this Calculator</p>
    <p>Passionate Web & App Developer</p>
  </div>

  <div class="container">
    <div class="container">
      <h2>Derivative Calculator</h2>
      <input type="text" id="expression" placeholder="Enter function (e.g., x^4 + 1)">
      <button onclick="solveDerivative()">Find Derivative</button>
      <h3>Result:</h3>
      <p id="result"></p>

      <div class="keyboard">
        <div class="key" onclick="insertText('x')">x</div>
        <div class="key" onclick="insertText('^')">^</div>
        <div class="key" onclick="insertText('+')">+</div>
        <div class="key" onclick="insertText('-')">−</div>
        <div class="key" onclick="insertText('/')">/</div>
        <div class="key" onclick="insertText('*')">*</div>
        <div class="key" onclick="insertText('sin(')">sin</div>
        <div class="key" onclick="insertText('cos(')">cos</div>
        <div class="key" onclick="insertText('tan(')">tan</div>
        <div class="key" onclick="insertText('log(')">log</div>
        <div class="key" onclick="insertText('sqrt(')">√</div>
        <div class="key" onclick="insertText('pi')">π</div>
        <div class="key" onclick="insertText('e')">e</div>
        <div class="key" onclick="insertText('(')">(</div>
        <div class="key" onclick="insertText(')')">)</div>
        <div class="key" onclick="clearInput()">Clear</div>
      </div>
    </div>
  </div>

  <div class="creator-tag">~ Subhodeep Garai</div>

  <script>
    function insertText(text) {
      let input = document.getElementById("expression");
      let cursorPos = input.selectionStart;
      let textBefore = input.value.substring(0, cursorPos);
      let textAfter = input.value.substring(cursorPos);
      input.value = textBefore + text + textAfter;
      input.focus();
      input.setSelectionRange(cursorPos + text.length, cursorPos + text.length);
    }

    function clearInput() {
      document.getElementById("expression").value = "";
      document.getElementById("result").innerText = "";
    }

    function solveDerivative() {
      let expression = document.getElementById("expression").value.trim();
      let result = "";
      document.getElementById("result").innerText = "Solving...";

      try {
        let derivative = math.derivative(expression, 'x').toString();
        result = `d/dx (${expression}) = ${derivative}`;
      } catch (error) {
        result = "Error in expression! Please check your input.";
      }

      document.getElementById("result").innerText = result;
    }

    const drawer = document.getElementById('drawer');
    function toggleDrawer() {
      drawer.classList.toggle('open');
    }

    document.addEventListener('click', function(event) {
      const isOpen = drawer.classList.contains('open');
      const clickedInsideDrawer = drawer.contains(event.target);
      const clickedMenuIcon = event.target.closest('.menu-icon');
      if (isOpen && !clickedInsideDrawer && !clickedMenuIcon) {
        drawer.classList.remove('open');
      }
    });
  </script>
</body>
</html>
<?php
} else {
  header('location:login.php');
}
?>
