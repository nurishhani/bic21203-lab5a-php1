<!DOCTYPE html>
<html>
<head>
    <title>Lab 5A Q1</title>
</head>
<body>

<?php
$name = "Nurish Hani";
$matric = "AI250151";
$course = "Bachelor of Computer Science (Information Security)";
$year = "Year 2";
$address = "Pahang, Malaysia";
?>

<h2>Student Information</h2>

<table border="1" cellpadding="8">
    <tr>
        <th>Details</th>
        <th>Information</th>
    </tr>

    <tr>
        <td>Name</td>
        <td><?php echo $name; ?></td>
    </tr>

    <tr>
        <td>Matric Number</td>
        <td><?php echo $matric; ?></td>
    </tr>

    <tr>
        <td>Course</td>
        <td><?php echo $course; ?></td>
    </tr>

    <tr>
        <td>Year of Study</td>
        <td><?php echo $year; ?></td>
    </tr>

    <tr>
        <td>Address</td>
        <td><?php echo $address; ?></td>
    </tr>

</table>

</body>
</html>