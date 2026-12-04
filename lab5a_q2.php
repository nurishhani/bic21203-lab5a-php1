<!DOCTYPE html>
<html>
<head>
    <title>Lab 5A Q2</title>
</head>
<body>

<?php

$students = [
    [
        "name" => "Ali",
        "program" => "BIS",
        "age" => 22
    ],
    [
        "name" => "Ahmad",
        "program" => "BCS",
        "age" => 21
    ],
    [
        "name" => "Siti",
        "program" => "BIT",
        "age" => 23
    ]
];

?>

<h2>Student List</h2>

<table border="1" cellpadding="8">
    <tr>
        <th>Name</th>
        <th>Program</th>
        <th>Age</th>
    </tr>

    <?php foreach($students as $student) { ?>
        <tr>
            <td><?php echo $student['name']; ?></td>
            <td><?php echo $student['program']; ?></td>
            <td><?php echo $student['age']; ?></td>
        </tr>
    <?php } ?>

</table>

</body>
</html>