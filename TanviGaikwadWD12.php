<!--Create a PHP script to store and display values in an array.-->
<!DOCTYPE html>
<html>
<head>
<title>Array Example</title>
</head>
<body>

<?php
// Step 1: Create an array and store values
$fruits = array("Apple", "Banana", "Mango", "Orange");

// Step 2: Display array using for loop
echo "<h3>Using For Loop:</h3>";
for ($i = 0; $i < count($fruits); $i++) {
echo $fruits[$i] . "<br>";
}

// Step 3: Display array using foreach loop
echo "<h3>Using Foreach Loop:</h3>";
foreach ($fruits as $fruit) {
echo $fruit . "<br>";
}
?>

</body>
</html>
