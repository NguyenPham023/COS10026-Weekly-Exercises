<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>All Cars</title>
</head>

<body>
    <h1>Car Database Records</h1>

    <?php
    require_once "settings.php";
    $dbconn = @mysqli_connect($host, $user, $pwd, $sql_db);

    if ($dbconn) {
        // Step 2: Create your SQL query
        $query = "SELECT * FROM cars";

        // Step 3: Execute your SQL query
        $result = mysqli_query($dbconn, $query);

        // Step 4: Did it work? (Check if result exists and has rows)
        if ($result && mysqli_num_rows($result) > 0) {
            echo "<table border='1' cellpadding='5'>";
            echo "<tr><th>ID</th><th>Make</th><th>Model</th><th>Price</th><th>Year</th></tr>";

            // Loop through each row and display data in table cells
            while ($row = mysqli_fetch_assoc($result)) {
                echo "<tr>";
                echo "<td>" . htmlspecialchars($row['car_id']) . "</td>";
                echo "<td>" . htmlspecialchars($row['make']) . "</td>";
                echo "<td>" . htmlspecialchars($row['model']) . "</td>";
                echo "<td>" . htmlspecialchars($row['price']) . "</td>";
                echo "<td>" . htmlspecialchars($row['yom']) . "</td>";
                echo "</tr>";
            }
            echo "</table>";

            // Free the result set memory
            mysqli_free_result($result);
        } else {
            echo "<p>No records found in the cars table.</p>";
        }

        // Step 5: Close connection
        mysqli_close($dbconn);
    } else {
        echo "<p>Unable to connect to the db.</p>";
    }
    ?>

</body>

</html>