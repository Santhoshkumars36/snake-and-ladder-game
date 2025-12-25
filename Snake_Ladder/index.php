<?php
session_start();
session_destroy();
session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Snake and Ladders</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
</head>
<body class="index-body">
    <div class="container">
        <div class="player-selection-box">
            <h1 class="game-title">SNAKE AND LADDERS</h1>
            <h3 class="select-text">Select Number of Players</h3>
            <div class="player-buttons">
                <?php for($i = 2; $i <= 6; $i++): ?>
                    <a href="game.php?players=<?php echo $i; ?>" class="player-btn">
                        <?php echo $i; ?> Players
                    </a>
                <?php endfor; ?>
            </div>
        </div>
    </div>
</body>
</html>