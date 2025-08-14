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
<form action="" method="post" >
    <input type="radio"  name ="Credit_card" value ="Visa">
    Visa<br>
    <input type="radio" name ="Credit_card" value ="Mastercard">
    Mastercard<br>
    <input type="radio" name ="Credit_card" value ="American Express">
    American express<br>
    <input type="submit" value="Confirm" name="Confirm"><br>
    <hr>
    <h3><?php echo "Same type of thing but with a switch" ?></h3>
<input type="radio"  name ="Anime" value ="JoJo">
    JoJo<br>
    <input type="radio" name ="Anime" value ="DBZ">
    DBZ<br>
    <input type="radio" name ="Anime" value ="Demon Slayer">
    Demon Slayer<br>
    <input type="submit" value="Add" name="Add"><br>
    <hr>
</form>

</body>
</html>
<?php

if(isset($_POST['Confirm'])) {
    if (isset($_POST['Credit_card'])) {
        $credit_card = $_POST['Credit_card'];
        if ($credit_card == "Visa") {
            echo "You Selected $credit_card<br>";
        } else if ($credit_card == "Mastercard") {
            echo "You Selected $credit_card<br>";
        } else if ($credit_card == "American Express") {
            echo "You Selected $credit_card<br>";
        }
    } else {
        echo "Please select a credit card.<br>";
    }
}

if(isset($_POST['Add'])) {
    if (isset($_POST['Anime'])) {
        $anime = $_POST['Anime'];
    }
    $anime = null;
    switch ($anime)
    {
        case "JoJo"||"DBZ"||"Demon slayer" :
            echo "You Selected $anime<br>";
            break;
        default:
            echo "Please select a anime.<br>";
    }
}
        




