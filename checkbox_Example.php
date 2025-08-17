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
<form action="" method="post">
    <input type="checkbox" name="Pizza" id="Pizza" value="Pizza">
    Pizza<br>
    <input type="checkbox" name="Burger" id="Burger" value="Burger">
    Burger<br>
    <input type="checkbox" name="Fries" id="Fries" value="Fries">
    Fries<br>
    <input type="checkbox" name="Soda" id="Soda" value="Soda">
    Soda<br>
    <input type ="submit" value="Submit" name ="Submit">
</form>

</body>
</html>
<?php
if(isset($_POST['Submit'])){
    if(isset($_POST['Pizza'])){
        echo "You Like Pizza<br>";
    }
    if(isset($_POST['Burger'])){
        echo "You Like Burger<br>";
    }
    if(isset($_POST['Fries'])){
        echo "You Like Fries<br>";
    }
    if(isset($_POST['Soda'])){
        echo "You Like Soda<br>";
    }
     if(empty($_POST['Pizza'])){
        echo "Please Request Your order<br>";
    }
    if(empty($_POST['Burger'])){
        echo "Please Request Your order<br>";
    }
    if(empty($_POST['Fries'])){
        echo "Please Request Your order<br>";
    }
    if(empty($_POST['Soda'])){
        echo "Please Request Your order<br>";
    }
}
