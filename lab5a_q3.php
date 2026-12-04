<!DOCTYPE html>
<html>
<head>
    <title>Lab 5A Q3</title>
</head>
<body>

<?php

function calculateArea($width, $length)
{
    return $width * $length;
}

$width = 3;
$length = 3;

$area = calculateArea($width, $length);

echo "<h2>The area of a rectangle with a width of $width and a length of $length is $area.</h2>";

?>

</body>
</html>