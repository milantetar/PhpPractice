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
<form action ="Request_and_response.php" method = "GET">
    <label>quantity: </label><br>
    <label>
        <input type = "text" name = "quantity" >
    </label><br>
    <input type = "submit" value = "total">
</form>
</body>
</html>
<?php
    $item = "Pizza";
    $price = 5.99;
    $quantity = $_GET["quantity"];
    $total= $price * $quantity;

    echo "You have ordered {$quantity} x {$item}/s  <br>";
    echo "Total price is :\$$total <br>";


