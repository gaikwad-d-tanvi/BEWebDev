<!-- Implement a PHP program for string manipulation (e.g., reverse, length, substring).-->
<!DOCTYPE html>
<html>
<head>
<title>String Manipulation</title>
</head>
<body>

<?php
$str = "Hello World";

echo "<h3>Original String:</h3> " . $str . "<br><br>";
echo "<h3>Length:</h3> " . strlen($str) . "<br><br>";
echo "<h3>Reversed:</h3> " . strrev($str) . "<br><br>";
echo "<h3>Substring:</h3> " . substr($str, 0, 5);
?>

</body>
</html>
