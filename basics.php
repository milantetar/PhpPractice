<?php

    echo" i like pizza";
    echo "<br>";
    echo "i love pizza";
    echo "<br>";
    //this is a comment
    /* this is
    a multiline comment
    */
   $name = "milan ";
   $food = "pizza";
   $email = "fake123@gmail.com";
   $Users = 69;
   $age = 21;
   $quantity =23;
   $gpa=2.5;
   $price = 4.99;
   $tax_rate = 6.9;
   $employed = true;
   $online = true;
   $for_sale = true;


   echo $name;
   echo "<br>";
   echo "Hello $name,<br> Do like to eat $food?";
   echo "<br>";
   echo "my email is $email<br>";
   echo "my age  is $age <br>";
   echo "there are $Users online <br>";
   echo "quantity is $quantity <br>";
   echo "Your GPA is $gpa <br>";
   echo "Your price is \$$price <br>";
   echo "Your tax rate is $tax_rate % <br>";
   echo "online status : $online <br>";
   echo "for sale status : $for_sale <br>";
   $total = null;

   $total = $quantity * $price ;
   echo "total: \$$total <br>";
