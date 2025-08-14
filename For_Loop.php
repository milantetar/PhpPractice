<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Count Up & Down</title>
</head>
<body>
<div class="none">
    <form method="POST" action="">
        <label>Enter a finite number to count UP to: </label>
        <input type="text" name="counter"><br><br>

        <label>Enter a finite number to count DOWN to: </label>
        <input type="text" name="downcounter"><br><br>

        <input type="submit" value="Start">
    </form>
</div>

<?php
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $counter = $_POST['counter'];
    $downcounter = $_POST['downcounter'];

    // Count UP
    if ($counter !== '') {
        if (!is_numeric($counter)) {
            echo "<b>Count Up Error:</b> NaN, please enter a number<br>";
        } else {
            echo "<h3>Counting Up:</h3>";
            for ($i = 1; $i <= $counter; $i++) {
                echo "Hello $i <br>";
            }
        }
    }

    echo "<hr>";

    // Count DOWN
    if ($downcounter !== '') {
        if (!is_numeric($downcounter)) {
            echo "<b>Count Down Error:</b> NaN, please enter a number<br>";
        } else {
            echo "<h3>Counting Down:</h3>";
            for ($i = $downcounter; $i > 0; $i--) {
                echo "Hello $i <br>";
            }
        }
    }
}
?>
</body>
</html>
