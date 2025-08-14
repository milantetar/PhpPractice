<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>PHP Array Functions</title>
</head>
<body>

<form method="POST" action="">
    <label for="country_input">Enter a Country:</label>
    <input type="text" id="country_input" name="country" placeholder="e.g., Japan">
    <br><br>
    <label for="capital_input">Enter a Capital:</label>
    <input type="text" id="capital_input" name="capital" placeholder="e.g., Tokyo">
    <br><br>
    <input type="submit" value="Find & Run Script">
</form>
<hr>

<?php
// A robust way to check if the form was submitted
if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    // This part is unchanged and works fine
    $foods = ["apple", "banana", "raspberry", "banana", "coconut"];
    $foods[0] = "pineapple";
    array_shift($foods);

    echo "<h3>Remaining Foods:</h3>";
    foreach ($foods as $food) {
        echo $food . "<br>";
    }
    echo "<hr>";

    // --- Part 2: Associative Array ---
    $capitals = [
        "USA" => "Washington",
        "UK" => "London",
        "Japan" => "Tokyo",
        "India" => "Delhi",
        "Canada" => "Ottawa",
        "Australia" => "Canberra",
        "China" => "Beijing",
        "South Korea" => "Seoul"
    ];

    // Get input from both fields
    $user_country = $_POST["country"];
    $user_capital = $_POST["capital"]; // Changed name to lowercase for consistency

    // --- LOOKUP 1: Find Capital from Country ---
    if (!empty($user_country)) {
        echo "<h3>Capital City Lookup:</h3>";
        if (isset($capitals[$user_country])) {
            $found_capital = $capitals[$user_country];
            echo " <b>$found_capital</b> is the capital of <b>$user_country</b>.<br>";
        } else {
            echo " Sorry, the country <b>$user_country</b> is not in our list.<br>";
        }
        echo "<hr>";
    }

    // --- LOOKUP 2: Find Country from Capital (CORRECTED LOGIC) ---
    if (!empty($user_capital)) {
        echo "<h3>Country Lookup:</h3>";
        // Use array_search to find the key (country) for the given value (capital)
        $found_country = array_search($user_capital, $capitals);

        if ($found_country !== false) {
            echo " <b>$found_country</b> is the country with the capital <b>$user_capital</b>.<br>";
        } else {
            echo " Sorry, the capital <b>$user_capital</b> is not in our list.<br>";
        }
        echo "<hr>";
    }


    // --- The rest of your array demonstrations ---
    echo "<h3>Array Keys (All Countries):</h3>";
    $keys = array_keys($capitals);
    foreach ($keys as $key) {
        echo $key . "<br>";
    }
    echo "<hr>";

    echo "<h3>Array Values (All Capitals):</h3>";
    $values = array_values($capitals);
    foreach ($values as $value) {
        echo $value . "<br>";
    }
    echo "<hr>";

    echo "<h3>Flipped Array (Capital => Country):</h3>";
    $flipped_capitals = array_flip($capitals);
    foreach ($flipped_capitals as $key => $value) {
        echo $key . " = " . $value . "<br>";
    }
    echo "<hr>";

    // ... and so on for the rest of your script.
}
?>

</body>
</html>