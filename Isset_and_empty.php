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
        <label>username</label>
        <input type="text" name="username"><br>
        <label>password</label>
        <input type="password" name="password"><br>
        <input type="submit" name = "Login" value="Log in"><br>
        <hr>
    </form>
</body>
</html>
<?php

foreach ($_POST as $key => $value)
{
    echo $key." = ".$value."<br>";
}
if(isset($_POST['Login'])){
    $username = $_POST['username'];
    $password = $_POST['password'];

    if(empty($username))
    {
        echo "username  is empty";
    }
    else if(empty($password))
    {
        echo "password is empty";
    }
    else
    {
        echo " Hello  $username<br>";
    }
}