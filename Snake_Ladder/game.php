<?php
session_start();

if (!isset($_SESSION['game_started'])) {
    $numPlayers = isset($_GET['players']) ? intval($_GET['players']) : 2;
    if ($numPlayers < 2) $numPlayers = 2;
    if ($numPlayers > 6) $numPlayers = 6;
    
    $_SESSION['num_players'] = $numPlayers;
    $_SESSION['current_player'] = 0;
    $_SESSION['player_positions'] = array_fill(0, $numPlayers, 0); // Start at 0
    $_SESSION['dice_value'] = 1;
    $_SESSION['game_started'] = true;
    $_SESSION['game_message'] = '';
}

$playerColors = ['#ef4444', '#3b82f6', '#10b981', '#f59e0b', '#8b5cf6', '#ec4899'];

$snakes = [
    98 => 79,
    95 => 75,
    93 => 73,
    87 => 24,
    64 => 60,
    62 => 19,
    54 => 34,
    17 => 7
];

$ladders = [
    1 => 38,
    4 => 14,
    9 => 31,
    21 => 42,
    28 => 84,
    51 => 67,
    71 => 91,
    80 => 99
];

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'roll_dice') {
    $diceValue = rand(1, 6);
    $_SESSION['dice_value'] = $diceValue;
    
    $currentPlayer = $_SESSION['current_player'];
    $currentPosition = $_SESSION['player_positions'][$currentPlayer];
    
    if ($currentPosition == 0) {
        $newPosition = $diceValue;
    } else {
        $newPosition = $currentPosition + $diceValue;
    }
    
    $response = [
        'dice' => $diceValue,
        'message' => '',
        'snake' => false,
        'ladder' => false,
        'win' => false,
        'positions' => []
    ];
    
    if ($newPosition <= 100) {
        $steps = [];
        for ($i = $currentPosition + 1; $i <= $newPosition; $i++) {
            $steps[] = $i;
        }
        $response['steps'] = $steps;
        
        $_SESSION['player_positions'][$currentPlayer] = $newPosition;
        
        if(isset($snakes[$newPosition])) {
            $response['snake'] = true;
            $response['snake_to'] = $snakes[$newPosition];
            $_SESSION['player_positions'][$currentPlayer] = $snakes[$newPosition];
            $response['message'] = '🐍 Snake! Down you go!';
        }
        else if (isset($ladders[$newPosition])) {
            $response['ladder'] = true;
            $response['ladder_to'] = $ladders[$newPosition];
            $_SESSION['player_positions'][$currentPlayer] = $ladders[$newPosition];
            $response['message'] = '🪜 Ladder! Climb up!';
        }

        if ($_SESSION['player_positions'][$currentPlayer] >= 100) {
            $_SESSION['winner'] = $currentPlayer;
            $response['win'] = true;
        } else {
            $_SESSION['current_player'] = ($_SESSION['current_player'] + 1) % $_SESSION['num_players'];
        }
        
        $response['current_player'] = $_SESSION['current_player'];
        $response['positions'] = $_SESSION['player_positions'];
        
    } else {
        $response['message'] = '⚠️ Need exact number to win!';
        $_SESSION['current_player'] = ($_SESSION['current_player'] + 1) % $_SESSION['num_players'];
        $response['current_player'] = $_SESSION['current_player'];
        $response['positions'] = $_SESSION['player_positions'];
    }
    
    header('Content-Type: application/json');
    echo json_encode($response);
    exit;
}

$currentPlayer = $_SESSION['current_player'];
$numPlayers = $_SESSION['num_players'];
$playerPositions = $_SESSION['player_positions'];
$diceValue = $_SESSION['dice_value'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Snake and Ladders - Game</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
</head>
<body class="game-body">
    <div class="game-container">
        <div class="game-header">
            <h1>🎲 Snake and Ladders 🎲</h1>
            <div class="game-message" id="gameMessage"></div>
        </div>
        
        <div class="game-content">
            <div class="board-container">
                <div class="board-wrapper">
                    <img src="assets/board.png?v=<?php echo time(); ?>" alt="Snake and Ladders Board" class="board-image">
                    <div id="cell-0" class="starting-position">
                        <span class="start-label">START</span>
                    </div>
                    <div class="board-grid" id="boardGrid">
                        <?php 
                        for ($row = 10; $row >= 1; $row--) {
                            for ($col = 1; $col <= 10; $col++) {
                                if ($row % 2 == 0) {
                                    $position = ($row * 10) - ($col - 1);
                                } else {
                                    $position = (($row - 1) * 10) + $col;
                                }
                                echo '<div class="grid-cell" data-position="' . $position . '" id="cell-' . $position . '"></div>';
                            }
                        }
                        ?>
                    </div>
                </div>
            </div>
            <div class="control-panel">
                <div class="current-player-box">
                    <h3>Current Turn</h3>
                    <div class="current-player-name" id="currentPlayerDisplay">
                        <span class="player-color-indicator" style="background: <?php echo $playerColors[$currentPlayer]; ?>;"></span>
                        <span>Player <?php echo $currentPlayer + 1; ?></span>
                    </div>
                </div>
                
                <div class="dice-section">
                    <div class="dice-display" id="diceDisplay">
                        <img src="assets/dice/<?php echo $diceValue; ?>.png" alt="Dice" id="diceImage">
                    </div>
                    <button type="button" class="roll-btn" id="rollBtn">
                        🎲 Roll Dice
                    </button>
                </div>
                
                <div class="players-status">
                    <h4>Players Status</h4>
                    <div id="playersStatus" class="players-list">
                        <?php for ($i = 0; $i < $numPlayers; $i++): ?>
                            <div class="player-item <?php echo $i == $currentPlayer ? 'active' : ''; ?>" data-player="<?php echo $i; ?>">
                                <div class="player-info">
                                    <div class="player-color-dot" style="background: <?php echo $playerColors[$i]; ?>;"></div>
                                    <span class="player-name">Player <?php echo $i + 1; ?></span>
                                </div>
                                <span class="player-position" data-position="<?php echo $i; ?>">Position: <?php echo $playerPositions[$i]; ?></span>
                            </div>
                        <?php endfor; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <audio id="diceSound" src="assets/sounds/dice.mp3"></audio>
    <audio id="snakeSound" src="assets/sounds/snake.mp3"></audio>
    <audio id="ladderSound" src="assets/sounds/ladder.mp3"></audio>
    
    <script>
        const rollBtn = document.getElementById('rollBtn');
        const diceDisplay = document.getElementById('diceDisplay');
        const diceImage = document.getElementById('diceImage');
        const gameMessage = document.getElementById('gameMessage');
        const diceSound = document.getElementById('diceSound');
        const snakeSound = document.getElementById('snakeSound');
        const ladderSound = document.getElementById('ladderSound');
        
        const playerColors = <?php echo json_encode($playerColors); ?>;
        const numPlayers = <?php echo $numPlayers; ?>;
        let currentPlayerPositions = <?php echo json_encode($playerPositions); ?>;
        let currentPlayer = <?php echo $currentPlayer; ?>;
        let isRolling = false;
        
        function renderPlayers() {
            document.querySelectorAll('.player-token').forEach(el => el.remove());
            const positionGroups = {};
            currentPlayerPositions.forEach((pos, playerIdx) => {
                if (!positionGroups[pos]) {
                    positionGroups[pos] = [];
                }
                positionGroups[pos].push(playerIdx);
            });
            
            Object.keys(positionGroups).forEach(pos => {
                const cell = document.getElementById('cell-' + pos);
                if (cell) {
                    const players = positionGroups[pos];
                    
                    players.forEach((playerIdx, idx) => {
                        const token = document.createElement('div');
                        token.className = 'player-token';
                        token.style.background = playerColors[playerIdx];
                        token.textContent = 'P' + (playerIdx + 1);
                        
                        if (players.length > 1) {
                            const angle = (360 / players.length) * idx;
                            const radius = 15;
                            const x = radius * Math.cos(angle*Math.PI/180);
                            const y = radius * Math.sin(angle*Math.PI/180);
                            token.style.transform = `translate(calc(-50% + ${x}px), calc(-50% + ${y}px))`;
                        }
                        cell.appendChild(token);
                    });
                }
            });
        }
        
        renderPlayers();
        
        rollBtn.addEventListener('click', async function() {
            if (isRolling) return;
            
            isRolling = true;
            rollBtn.disabled = true;
            gameMessage.textContent = '';
            diceDisplay.classList.add('rolling');
            
            diceSound.currentTime = 0;
            diceSound.play().catch(e => console.log('Audio play failed:', e));
            
            try {
                const formData = new FormData();
                formData.append('action', 'roll_dice');
                
                const response = await fetch('game.php', {
                    method: 'POST',
                    body: formData
                });
                
                const data = await response.json();
                const actualDiceValue = data.dice;
                
                let rollCount = 0;
                const rollInterval = setInterval(() => {
                    const randomDice = Math.floor(Math.random() * 6) + 1;
                    diceImage.src = 'assets/dice/' + randomDice + '.png';
                    rollCount++;
                    
                    if (rollCount >= 8) {
                        clearInterval(rollInterval);
                        setTimeout(() => {
                            diceDisplay.classList.remove('rolling');
                            diceImage.src = 'assets/dice/' + actualDiceValue + '.png';
                            
                            if (data.steps && data.steps.length > 0) {
                                animateMovement(data.steps, data).then(() => {
                                    handleGameResult(data);
                                });
                            } else {
                                handleGameResult(data);
                            }
                        }, 200);
                    }
                }, 80);
                
            } catch (error) {
                console.error('Error:', error);
                isRolling = false;
                rollBtn.disabled = false;
                diceDisplay.classList.remove('rolling');
            }
        });
        
        async function animateMovement(steps, data) {
            const oldPlayer = currentPlayer;

            for (let i = 0; i < steps.length; i++) {
                await new Promise(resolve => setTimeout(resolve, 250));
                currentPlayerPositions[oldPlayer] = steps[i];
                renderPlayers();
              
                const cell = document.getElementById('cell-' + steps[i]);
                if (cell) {
                    const tokens = cell.querySelectorAll('.player-token');
                    tokens.forEach(t => {
                        if (t.textContent === 'P' + (oldPlayer + 1)) {
                            t.classList.add('moving');
                            setTimeout(() => t.classList.remove('moving'), 300);
                        }
                    });
                }
            }

            if (data.snake) {
                await new Promise(resolve => setTimeout(resolve, 500));
                snakeSound.currentTime = 0;
                snakeSound.play().catch(e => console.log('Audio play failed:', e));
                currentPlayerPositions[oldPlayer] = data.snake_to;
                renderPlayers();
            } else if (data.ladder) {
                await new Promise(resolve => setTimeout(resolve, 500));
                ladderSound.currentTime = 0;
                ladderSound.play().catch(e => console.log('Audio play failed:', e));
                currentPlayerPositions[oldPlayer] = data.ladder_to;
                renderPlayers();
            }
        }
        
        function handleGameResult(data) {
            currentPlayerPositions = data.positions;
            currentPlayer = data.current_player;
            
            gameMessage.textContent = data.message;

            data.positions.forEach((pos, idx) => {
                const posEl = document.querySelector(`.player-position[data-position="${idx}"]`);
                if (posEl) {
                    posEl.textContent = 'Position: ' + pos;
                }
            });
            
            document.querySelectorAll('.player-item').forEach(item => {
                item.classList.remove('active');
            });
            document.querySelector(`.player-item[data-player="${data.current_player}"]`)?.classList.add('active');
            
            document.getElementById('currentPlayerDisplay').innerHTML = 
                `<span class="player-color-indicator" style="background: ${playerColors[data.current_player]};"></span><span>Player ${data.current_player + 1}</span>`;
            
            if (data.win) {
                setTimeout(() => {
                    window.location.href = 'win.php';
                }, 1500);
            } else {
                isRolling = false;
                rollBtn.disabled = false;
            }
        }
    </script>
</body>
</html>