<?php
session_start();

if (!isset($_SESSION['winner'])) {
    header('Location: index.php');
    exit;
}

$winner = $_SESSION['winner'] + 1;
$playerColors = ['#ef4444', '#3b82f6', '#10b981', '#f59e0b', '#8b5cf6', '#ec4899'];
$winnerColor = $playerColors[$_SESSION['winner']];

if (isset($_GET['new_game'])) {
    session_destroy();
    header('Location: index.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Winner! - Snake and Ladders</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
</head>
<body class="win-body">
    <div class="win-container">
        <div class="trophy">🏆</div>
        <h1>CONGRATULATIONS!</h1>
        <div class="winner-name" style="background: <?php echo $winnerColor; ?>;">
            Player <?php echo $winner; ?> Wins!
        </div>
        <div style="font-size: 3rem; margin: 30px 0;">
            🎉 🎊 🎈 🎁 ✨
        </div>
        <a href="?new_game=1" class="new-game-btn">
            🎮 Play Again
        </a>
    </div>
    
    <audio id="winSound" src="assets/sounds/win.mp3" autoplay></audio>
    
    <script>
        // Create confetti animation
        function createConfetti() {
            const colors = ['#fbbf24', '#f59e0b', '#ef4444', '#3b82f6', '#10b981', '#8b5cf6', '#ec4899'];
            const confettiCount = 100;
            
            for (let i = 0; i < confettiCount; i++) {
                const confetti = document.createElement('div');
                confetti.className = 'confetti';
                confetti.style.left = Math.random() * 100 + '%';
                confetti.style.background = colors[Math.floor(Math.random() * colors.length)];
                confetti.style.animationDelay = Math.random() * 3 + 's';
                confetti.style.animationDuration = (Math.random() * 2 + 2) + 's';
                document.body.appendChild(confetti);
            }
        }
        
        createConfetti();
        
        setInterval(createConfetti, 3000);
        
        function createFirework() {
            const firework = document.createElement('div');
            firework.style.position = 'absolute';
            firework.style.left = Math.random() * 100 + '%';
            firework.style.top = Math.random() * 100 + '%';
            firework.style.fontSize = '2rem';
            firework.innerHTML = '✨';
            firework.style.animation = 'pulse 0.5s ease-out';
            document.body.appendChild(firework);
            
            setTimeout(() => firework.remove(), 500);
        }
        
        setInterval(createFirework, 200);
    </script>
</body>
</html>