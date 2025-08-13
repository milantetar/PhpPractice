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
    <form action="Area_circumference_calculator.php" method="post">
        <label>
            Radius
        </label>
        <label>
            <select name = "unit" id = "unit">
                <option value = "cm"  selected>cm</option>
                <option value = "mm" selected>mm</option>
                <option value = "m"  selected>m</option>
                <option value = "km"  selected>km</option>
            </select>
        </label>
        <label>
            <input type ="number" step="0.01" name="radius" >
        </label>
        <label>
            <input type = "submit" value = "Calculate">
        </label>
    </form>

</body>
</html>
<?php

if(isset($_POST['radius'])&& isset($_POST['unit'])){
    //variable declaration
    $radius = $_POST['radius'];
    $unit = $_POST['unit'];
    $circumference = null;
    $area = null;

    //circumference declaration
    $circumference = $radius * 2 * pi();
    $circumference =round($circumference,2);

    //Area declaration
    $area = pow ($radius,2) * pi();
    $area =round($area,2);

    //output code
    echo "The radius is ".$radius.$unit."<br>";
    echo "The circumference is ".$circumference.$unit."<br>";
    echo "The area is ".$area.$unit."<br>";
}