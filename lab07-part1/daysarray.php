<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Days of the Week in French</title>
</head>

<body>
    <h1>PHP Variables, arrays and operators</h1>

    <?php
    $days = array("Sunday", "Monday", "Tuesday", "Wednesday", "Thursday", "Friday", "Saturday");

    echo "<p>The days of the week in English are:<br>";
    echo implode(", ", $days) . ".</p>";

    $days = array("Dimanche", "Lundi", "Mardi", "Mercredi", "Jeudi", "Vendredi", "Samedi");

    echo "<p>The days of the week in French are:<br>";
    $last_list = count($days) - 1;

    foreach ($days as $index => $day) {
        echo $day;
        // Add a comma and space for all items except the last one
        if ($index < $last_list) {
            echo ", ";
        } else {
            echo "."; // Add a period at the very end
        }
    }
    echo "</p>";
    ?>

</body>

</html>