<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Checkerboard</title>
    <style>
        body {
            background: black;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;
        }

        .board {
            display: grid;
            grid-template-columns: repeat(6, 60px);
            grid-template-rows: repeat(4, 60px);
            border: 6px solid white;
            transform: rotate(-5deg);
        }

        .cell {
            width: 60px;
            height: 60px;
        }

        .black {
            background: black;
        }

        .white {
            background: white;
        }
    </style>
</head>
<body>

<div class="board">
    <?php
    $rows = 4;
    $cols = 6;

    for ($row = 0; $row < $rows; $row++) {
        for ($col = 0; $col < $cols; $col++) {
            $color = (($row + $col) % 2 === 0) ? 'white' : 'black';
            echo "<div class='cell $color'></div>";
        }
    }
    ?>
</div>

</body>
</html>
