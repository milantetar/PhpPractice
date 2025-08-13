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
    <form action ="math_function.php" method = "post">
    <label>X:</label>
        <label>
            <input type = "text" name = "x">
        </label><br>
        <label>Y:</label>
        <label>
            <input type = "text" name = "y">
        </label><br>
         <label>Z:</label>
        <label>
            <input type = "text" name = "z">
        </label>
        <input type = "submit" value = "total">
    </form>
</body>
</html>
<?php

if (isset($_SERVER["REQUEST_METHOD"])) {
    if ("POST" == $_SERVER["REQUEST_METHOD"]) {
        $x = isset($_POST["x"]) ? $_POST["x"] : 0;
        $y = isset($_POST["y"]) ? $_POST["y"] : 0;
        $z = isset($_POST["z"]) ? $_POST["z"] : 0;

        if (is_numeric($x) && is_numeric($y) && is_numeric($z)) {
            $x = (float)$x;
            $y = (float)$y;
            $z = (float)$z;

            echo "abs(x): " . abs($x) . "<br>";
            echo "round(x): " . round($x) . "<br>";
            echo "floor(x): " . floor($x) . "<br>";
            echo "ceil(x): " . ceil($x) . "<br>";
            echo "pow(x, y): " . pow($x, $y) . "<br>";
            echo "sqrt(x): " . ( $x >= 0 ? sqrt($x) : 'NaN (x < 0)') . "<br>";
            echo "max(x, y, z): " . max($x, $y, $z) . "<br>";
            echo "min(x, y, z): " . min($x, $y, $z) . "<br>";
            echo "pi(): " . pi() . "<br>";
            echo "rand(1, 100): " . rand(1, 100) . "<br>";
        } else {
            echo "Please enter valid numeric values for X, Y, and Z.";
        }
    }
}
?>

