<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Using PHP Variables, arrays and operators</title>
</head>

<body>
    <h1>PHP Variables, arrays and operators</h1>

<?php
    $marks = array(85, 85, 95);     // Declare and initialise
    $marks[1] = 90;     // Modify the second element

    $ave = ($marks[0] + $marks[1] + $marks[2])/3;   //Compute Average

    if ($ave >= 50) {
        $status = "PASSED";
    } else {
        $status = "FAILED";
    }
    echo "<p>The average score is $ave. You $status.</p>";
    echo "<p>The average mark is: <strong>" . number_format($ave, 2) . "</strong></p>";
?>

</body>

</html>