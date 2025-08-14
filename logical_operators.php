<?php

    //logical operators

    $temp = 2500;
    $cloudy = true;

    if($temp >= 0 && $temp <= 50)
    {
        echo 'the whether is good<br>';
    }
    else
    {
        echo 'the whether is bad<br>';
    }
    if ($cloudy) {
        echo "its cloudy<br>";
    }
    else {
        echo "its sunny<br>";
    }

    $age = 2;
    $citizen = true;
     if(!$age >=18 || !$citizen){
         echo "im $age years old, i cannot vote <br>";
     }
    else{
    echo "You can vote <br>";
    }

    $child = false;
    $senior = false;
    $ticket= null;

    if($child||$senior)
    {
        $ticket=10;
    }
    else
    {
        $ticket=15;
    }

    echo "The ticket price is \$$ticket<br>";
