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
    Username:<br> <input type="text" name="username"><br>
    Age:<br> <input type="Number" name="Age"><br>
    Email:<br> <input type="text" name="Email"><br>
    <input type="submit" value="Login" name="Login">

</form>

</body>
</html>
<?php
if(isset($_POST['Login'])){
    $username = filter_input(INPUT_POST, 'username', FILTER_SANITIZE_STRING);
    $Age = filter_input(INPUT_POST, 'Age', FILTER_SANITIZE_NUMBER_INT);
    $Age = filter_input(INPUT_POST, 'Age', FILTER_VALIDATE_INT);
    $email = filter_input(INPUT_POST, 'Email', FILTER_SANITIZE_EMAIL);
    $email = filter_input(INPUT_POST, 'Email', FILTER_VALIDATE_EMAIL);

    echo "hello " . $username." you are ".$Age." Years old";
    echo "<br> Your email is $email";
}
