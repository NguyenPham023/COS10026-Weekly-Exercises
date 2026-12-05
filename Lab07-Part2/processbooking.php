<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Booking Confirmation</title>
</head>

<body>
    <h1>Rohirrim Tour Booking Confirmation</h1>

    <?php
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $firstname = isset($_POST["firstname"]) ? $_POST["firstname"] : "";
        $lastname  = isset($_POST["lastname"]) ? $_POST["lastname"] : "";

        $species_code = isset($_POST["species"]) ? $_POST["species"] : "";
        $species = "";
        if ($species_code == "M") $species = "Human";
        elseif ($species_code == "D") $species = "Dwarf";
        elseif ($species_code == "E") $species = "Elf";
        elseif ($species_code == "H") $species = "Hobbit";

        $tours = array();
        if (isset($_POST["accom"])) {
            $tours[] = "Accommodation";
        }
        if (isset($_POST["4day"])) {
            $tours[] = "4-day tour";
        }
        if (isset($_POST["10day"])) {
            $tours[] = "10-day tour";
        }

        if (count($tours) > 1) {
            $last_tour = array_pop($tours);
            $tour_string = implode(", ", $tours) . " and " . $last_tour;
        } elseif (count($tours) == 1) {
            $tour_string = $tours[0];
        } else {
            $tour_string = "No tour selected";
        }

        $age       = isset($_POST["age"]) ? $_POST["age"] : "";
        $food      = isset($_POST["food"]) ? $_POST["food"] : "";
        $partysize = isset($_POST["partysize"]) ? $_POST["partysize"] : "";

        // Output matching your exact requested format
        echo "Welcome $firstname $lastname !<br>";
        echo "You are now booked on the $tour_string<br>";
        echo "Species: $species<br>";
        echo "Age: $age<br>";
        echo "Meal Preference: $food<br>";
        echo "Number of travellers: $partysize<br>";
    } else {
        echo "<p>Please submit the <a href='register.html'>registration form</a>.</p>";
    }
    ?>

</body>