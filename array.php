<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    
<?php
//indexed arrays
$fruits = ["apple", "fig", "Cherry"];

foreach ($fruits as $fruit) {
    echo "$fruit </br>";
}

//associative arrays
$age = array(
    "peter" => "35",
    "Ben" => "28",
    "Joe" => "43",
);

echo "Ben is " . $age['Ben'] . " years old<br>";

//Looping through an associative array
foreach($age as $x => $val) {
    echo "$x is $val years old<br>"; 
}
?>
</body>
</html>