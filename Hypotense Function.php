<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Document</title>
</head>
<body>
<form method="POST" action="">
    <label>Enter A side of triangle.</label><br>
    <input type="text" name="sideA"><br>
    <label>Enter B side of triangle.</label><br>
    <input type="text" name="sideB"><br>
    <input type="submit" value="Submit"><hr>
</form>
</body>
</html>

<?php
if(isset($_POST['sideA'])  && isset($_POST['sideB']) ) {
    $a = $_POST['sideA'];
    $b = $_POST['sideB'];
    function Hypotenuse(float $a, float $b)
    {
        $C = sqrt($a ** 2 + $b ** 2);
        return $C;
    }
    echo "The Hypotenuse is ".Hypotenuse($a, $b)."<br>";
}