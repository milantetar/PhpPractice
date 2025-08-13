<?php

    $age = 101;

    if($age >= 18)
    {
        echo "you may enter the site<br>";
    }
    elseif ($age == 0)
    {
        echo "You were just born<br>";
    }
    elseif($age >= 100)
    {
        echo "you are too old to enter the site<br>";
    }
    else
    {
        echo "you are not able to enter the site<br>";
    }

    $hours = 50;
    $rate = 15;
    $weekly_pay = null;

    if($hours <= 0)
    {
        $weekly_pay = 0;
    }
    elseif($hours <= 40)
    {
        $weekly_pay = $hours * $rate;
    }
    else{
        $weekly_pay = ($rate*40)+($hours-40)*($rate*1.5);
    }

    echo "You made \$$weekly_pay<br>";
