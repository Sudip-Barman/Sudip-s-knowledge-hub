<?php
include("connection.php");
session_start();
$user_name = $_SESSION['user_name'];

if($user_name == true){
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <title>Tic Tac Toe</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;
            background: linear-gradient(45deg, #007bff, #c4fad8);
            overflow-x: hidden;
        }

        .container {
            text-align: center;
        }

        .menu {
            display: flex;
            flex-direction: column;
            gap: 20px;
        }

        .menu button {
            padding: 15px 30px;
            font-size: 1.5rem;
            color: #fff;
            background-color: #007bff;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            transition: background-color 0.3s;
        }

        .menu button:hover {
            background-color: #0056b3;
        }

        .board {
            display: grid;
            grid-template-columns: repeat(3, 100px);
            grid-template-rows: repeat(3, 100px);
            gap: 5px;
            margin: 20px auto;
        }

        .cell {
            width: 100px;
            height: 100px;
            display: flex;
            justify-content: center;
            align-items: center;
            font-size: 2rem;
            font-weight: bold;
            background-color: #ffffff;
            border: 2px solid #ccc;
            cursor: pointer;
            transition: background-color 0.3s;
        }

        .cell.taken {
            pointer-events: none;
        }

        .title {
            font-size: 3.1rem;
            margin-bottom: 20px;
        }

        .status {
            font-size: 1.5rem;
            margin: 10px 0;
            color: #030303;
        }

        .popup {
            position: fixed;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            background-color: #fff;
            border-radius: 10px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
            padding: 20px;
            text-align: center;
            display: none;
            z-index: 10;
        }

        .popup.active {
            display: block;
        }

        .popup button {
            padding: 10px 20px;
            font-size: 1rem;
            color: #fff;
            background-color: #007bff;
            border: none;
            border-radius: 5px;
            cursor: pointer;
        }

        .popup button:hover {
            background-color: #0056b3;
        }

        .back-button {
            margin-top: 20px;
            padding: 10px 20px;
            font-size: 1rem;
            color: #fff;
            background-color: #ff6347;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            transition: background-color 0.3s;
        }

        .back-button:hover {
            background-color: #d9534f;
        }

        #game {
            display: none;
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
    font-size: 24px;
    cursor: pointer;
    z-index: 100;
    color: white;
    background: #007bff;
    border-radius: 5px;
    padding: 6px 10px;
    box-shadow: 0 2px 5px rgba(0,0,0,0.3);
}

.drawer {
    position: fixed;
    top: 0;
    left: -300px;
    height: 100%;
    width: 250px;
    background: linear-gradient(135deg, #00b4d8, #0077b6);
    color: white;
    box-shadow: 4px 0 15px rgba(0, 0, 0, 0.3);
    padding: 20px;
    transition: left 0.3s ease;
    z-index: 200;
    display: flex;
    flex-direction: column;
    align-items: center;
    border-top-right-radius: 12px;
    border-bottom-right-radius: 12px;
    backdrop-filter: blur(10px);

}

.drawer.open {
    left: 0;
}

.drawer .close-btn {
    align-self: flex-end;
    font-size: 22px;
    cursor: pointer;
    margin-bottom: 10px;
    color: #ffffffdd;
    background: transparent;
    border: none;
}

.dev-image {
    width: 80px;
    height: 80px;
    border-radius: 50%;
    object-fit: cover;
    margin-bottom: 10px;
    border: 2px solid white;
    box-shadow: 0 2px 6px rgba(0, 0, 0, 0.3);
}

.drawer h3 {
    margin: 10px 0 5px;
    font-size: 1.2rem;
}

.drawer p {
    font-size: 0.95rem;
    text-align: center;
    margin: 2px 0;
    opacity: 0.95;
}
.drawer-bottom {
    position: absolute;
    bottom: 30px;
    left: 0;
    width: 100%;
    padding: 10px 20px;
    text-align: center;
}

.download-btn {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    margin-bottom: 12px;
    padding: 10px 16px;
    font-size: 1rem;
    background-color: #34c759;
    color: white;
    text-decoration: none;
    border-radius: 6px;
    box-shadow: 0 2px 5px rgba(0,0,0,0.2);
    transition: background-color 0.3s;
    width: 80%;
    max-width: 200px;
}

.download-btn i {
    margin-right: 8px;
}

.download-btn:hover {
    background-color: #28a745;
}

.social-ids h4 {
    font-size: 1rem;
    margin-bottom: 5px;
    color: #ffffffee;
    text-transform: uppercase;
}

.social-ids p {
    font-size: 0.9rem;
    margin: 5px 0;
    color: #ffffffcc;
    display: flex;
    align-items: center;
    justify-content: center;
}

.social-ids i {
    margin-right: 8px;
    font-size: 1.1rem;
}


    </style>
</head>
<body>
    <div id="home" class="container">
        <!-- Menu Icon -->
<div class="menu-icon" onclick="toggleDrawer()">☰</div>

<!-- Drawer Panel -->
<div id="drawer" class="drawer">
    <span class="close-btn" onclick="toggleDrawer()">×</span>
    <img src="loaded-img/Sudip1.jpg" alt="Developer" class="dev-image">
    <h3>Sudip Barman</h3>
    <p>Inventor of this Game</p>
    <p>Passionate Web & App Developer</p>
<div class="drawer-bottom">
  <a href="downloads/tictactoe.apk" download class="download-btn">
    <i class="fas fa-download"></i> Download APK
  </a>

  <div class="social-ids">
    <h4>Follow Me</h4>
    <p><i class="fab fa-instagram"></i> No account</p>
    <p><i class="fab fa-facebook-f"></i> No account</p>
    <p><i class="fab fa-youtube"></i> No account</p>
  </div>
</div>

</div>

        <div class="title">TIC-TAC-TOE</div>
        <div class="menu">
            <button onclick="startGame('twoPlayers')">Two Players</button>
            <button onclick="startGame('ai')">Play with AI</button>
        </div>
    </div>

    <div id="game" class="container">
        <div class="title">TIC-TAC-TOE</div>
        <div class="status" id="status">Player X's turn</div>
        <div class="board" id="board"></div>
        <div class="popup" id="popup">
            <div id="popup-message"></div>
            <button onclick="restartGame()">New Game</button>
        </div>
        <button class="back-button" onclick="returnToHome()">Return to Home</button>
    </div>
    <div class="creator-tag">~ Sudip Barman</div>


    <script>
        const board = document.getElementById('board');
        const statusDisplay = document.getElementById('status');
        const popup = document.getElementById('popup');
        const popupMessage = document.getElementById('popup-message');

        let currentPlayer = 'X';
        let gameActive = true;
        const gameState = Array(9).fill(null);
        let gameMode = 'twoPlayers'; // Default mode

        const winningConditions = [
            [0, 1, 2],
            [3, 4, 5],
            [6, 7, 8],
            [0, 3, 6],
            [1, 4, 7],
            [2, 5, 8],
            [0, 4, 8],
            [2, 4, 6],
        ];

        function startGame(mode) {
            gameMode = mode;
            document.getElementById('home').style.display = 'none';
            document.getElementById('game').style.display = 'block';
            createBoard();
        }

        function returnToHome() {
            document.getElementById('game').style.display = 'none';
            document.getElementById('home').style.display = 'block';
            restartGame();
        }

        function createBoard() {
            board.innerHTML = '';
            gameState.forEach((_, index) => {
                const cell = document.createElement('div');
                cell.classList.add('cell');
                cell.dataset.index = index;
                board.appendChild(cell);
            });
        }

        function handleCellClick(event) {
            const cell = event.target;
            const cellIndex = cell.dataset.index;

            if (gameState[cellIndex] || !gameActive || (gameMode === 'ai' && currentPlayer === 'O')) return;

            gameState[cellIndex] = currentPlayer;
            cell.textContent = currentPlayer;
            cell.classList.add('taken');

            if (checkWin()) {
                showPopup(`Player ${currentPlayer} wins!`);
                return;
            }

            if (gameState.every(cell => cell)) {
                showPopup('It\'s a tie!');
                return;
            }

            currentPlayer = currentPlayer === 'X' ? 'O' : 'X';
            statusDisplay.textContent = `Player ${currentPlayer}'s turn`;

            if (gameMode === 'ai' && currentPlayer === 'O') {
                setTimeout(aiMove, 500);
            }
        }

        function aiMove() {
            const bestMove = getBestMove();
            gameState[bestMove] = 'O';
            const cell = board.children[bestMove];
            cell.textContent = 'O';
            cell.classList.add('taken');

            if (checkWin()) {
                showPopup('Player O wins!');
                return;
            }

            if (gameState.every(cell => cell)) {
                showPopup('It\'s a tie!');
                return;
            }

            currentPlayer = 'X';
            statusDisplay.textContent = `Player ${currentPlayer}'s turn`;
        }

        function getBestMove() {
            let bestScore = -Infinity;
            let move;

            for (let i = 0; i < gameState.length; i++) {
                if (gameState[i] === null) {
                    gameState[i] = 'O';
                    let score = minimax(gameState, 0, false);
                    gameState[i] = null;

                    if (score > bestScore) {
                        bestScore = score;
                        move = i;
                    }
                }
            }

            return move;
        }

        function minimax(state, depth, isMaximizing) {
            if (checkWinFor('O')) return 10 - depth;
            if (checkWinFor('X')) return depth - 10;
            if (state.every(cell => cell)) return 0;

            if (isMaximizing) {
                let bestScore = -Infinity;
                for (let i = 0; i < state.length; i++) {
                    if (state[i] === null) {
                        state[i] = 'O';
                        let score = minimax(state, depth + 1, false);
                        state[i] = null;
                        bestScore = Math.max(score, bestScore);
                    }
                }
                return bestScore;
            } else {
                let bestScore = Infinity;
                for (let i = 0; i < state.length; i++) {
                    if (state[i] === null) {
                        state[i] = 'X';
                        let score = minimax(state, depth + 1, true);
                        state[i] = null;
                        bestScore = Math.min(score, bestScore);
                    }
                }
                return bestScore;
            }
        }

        function checkWinFor(player) {
            return winningConditions.some(condition => {
                const [a, b, c] = condition;
                return (
                    gameState[a] === player &&
                    gameState[b] === player &&
                    gameState[c] === player
                );
            });
        }

        function checkWin() {
            return checkWinFor(currentPlayer);
        }

        function showPopup(message) {
            popupMessage.textContent = message;
            popup.classList.add('active');
            gameActive = false;
        }

        function restartGame() {
            currentPlayer = 'X';
            gameActive = true;
            gameState.fill(null);
            popup.classList.remove('active');
            statusDisplay.textContent = `Player ${currentPlayer}'s turn`;
            createBoard();
        }

       board.addEventListener('click', handleCellClick);

const drawer = document.getElementById('drawer');

function toggleDrawer() {
    drawer.classList.toggle('open');
}

// Auto-close drawer when clicking outside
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

