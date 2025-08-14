<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Document</title>
</head>
<body>
<form action="<?php echo $_SERVER['PHP_SELF']; ?>" method="post">
    <label>Enter your grade:</label><br>
    <input type="text" name="grade" id="grade"><br>
    <label>Enter the day (1-7) :</label><br>
    <input type="text" name="days" id="days"><br>
    <input type="submit" value="Enter">
</form>
</body>
</html>

<?php
if (isset($_POST['grade']) && isset($_POST['days'])) {
    // Normalize inputs
    $grade = strtoupper(trim($_POST['grade']));
    $date = strtolower(trim($_POST['days']));

    // Traditional if-else for grade
    if ($grade == "A") {
        echo "You did Great<br>";
    } elseif ($grade == "B") {
        echo "You did good<br>";
    } elseif ($grade == "C") {
        echo "You did okay<br>";
    } elseif ($grade == "D") {
        echo "You did poorly<br>";
    } elseif ($grade == "F") {
        echo "You did fail<br>";
    }

    // Switch for grade
    switch ($grade) {
        case "A":
            echo "You did Great<br>";
            break;
        case "B":
            echo "You did good<br>";
            break;
        case "C":
            echo "You did okay<br>";
            break;
        case "D":
            echo "You did poorly<br>";
            break;
        case "F":
            echo "You did fail<br>";
            break;
        default:
            echo "$grade is not a valid grade<br>";
    }

    // Switch for days using switch(true)
    switch (true) {
        case ($date == "monday" || $date == "1"):
            echo "I hate Mondays<br>";
            break;
        case ($date == "tuesday" || $date == "2"):
            echo "It's Taco Tuesday<br>";
            break;
        case ($date == "wednesday" || $date == "3"):
            echo "It's Wednesday<br>";
            break;
        case ($date == "thursday" || $date == "4"):
            echo "It's Thursday<br>";
            break;
        case ($date == "friday" || $date == "5"):
            echo "It's Friday<br>";
            break;
        case ($date == "saturday" || $date == "6"):
            echo "It's Saturday<br>";
            break;
        case ($date == "sunday" || $date == "7"):
            echo "It's Sunday<br>";
            break;
        default:
            echo "$date is not a valid date<br>";
    }
}
?>
