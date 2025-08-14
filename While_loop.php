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
<form method="post" action="">
    <label>
        <input type="submit"  name="Stop"  value="Stop">
    </label>
</form>

</body>
</html>
<?php
    $seconds = null;
    $running = true;
    while ($running) {

    if (isset($_POST['Stop'])) {
        $running = false;
    }
    else
    {
        $seconds++;
        echo "$seconds <br>";
    }
    }