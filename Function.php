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
    <label>Enter the name of birthday boi</label><br>
    <input type="text" name="Name"  placeholder="jason"><br>
    <hr>
    <label>Enter the Number To check if its Even or Odd</label><br>
    <input type="number" name="Number" ><br>
    <input type="submit" value="Submit">
    <hr>
</form>

</body>
</html>
<?php

// Check if the form has been submitted using the POST method
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    try {
        // --- Birthday Section ---
        // Check if the 'Name' input field is set and not empty
        if (isset($_POST['Name']) && !empty($_POST['Name'])) {
            $name = htmlspecialchars($_POST['Name']); // Sanitize the input

            // Define the Happy_birthday function
            function Happy_birthday($name) {
                echo "Happy birthday to you<br>";
                echo "Happy birthday to you<br>";
                echo "Happy birthday Dear $name <br>";
                echo "Happy birthday to you<br>";
            }

            Happy_birthday($name);

        } else {
            // Throw an exception if the name is not provided
            throw new Exception("Please enter a name for the birthday message.");
        }

        echo "<hr>";

        // --- Even/Odd Section ---
        // Check if the 'Number' input field is set and is a valid number
        if (isset($_POST['Number']) && is_numeric($_POST['Number'])) {
            $number = (int)$_POST['Number']; // Cast to integer for a clean number

            // Define the is_even function
            function is_even($number) {
                // The modulo operator returns the remainder of a division
                // A number is even if its remainder when divided by 2 is 0
                return ($number % 2 == 0);
            }

            // is_even returns true or false, so we'll print a clear message
            if (is_even($number)) {
                echo "$number is an even number.";
            } else {
                echo "$number is an odd number.";
            }

        } else {
            // Throw an exception if the number is not a valid number
            throw new Exception("Please enter a valid number to check if it's even or odd.");
        }

    } catch (Exception $e) {
        // The catch block handles any exceptions thrown in the try block
        echo "Error: " . $e->getMessage();
    }
}
?>