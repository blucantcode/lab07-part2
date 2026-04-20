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

    function sanitise_data($data)
    {
        $data = trim($data);
        $data = stripslashes($data);
        $data = htmlspecialchars($data);
        return $data;
    }

    if ($_SERVER["REQUEST_METHOD"] == "POST") {


        if (isset($_POST["firstname"], $_POST["lastname"])) {
            $firstName = sanitise_data($_POST["firstname"]);
            $lastName = sanitise_data($_POST["lastname"]);
            echo "<p>Welcome $firstName $lastName !</p>";
        }

        $selected_booking = [];
        if (isset($_POST["accom"])) {
            $accom_clean = sanitise_data($_POST["accom"]);
            $selected_booking[] = "Accomodation";
        }

        if (isset($_POST["4day"])) {
            $fourday_clean = sanitise_data($_POST["4day"]);
            $selected_booking[] = "Four-day tour";
        }

        if (isset($_POST["10day"])) {
            $tenday_clean = sanitise_data($_POST["10day"]);
            $selected_booking[] = "Ten-day tour";
        }

        if (!empty($selected_booking)) {
            echo "<p>You are now booked for the " . implode(" and ", $selected_booking) . "</p>";
        } 
        else 
        {
            echo "<p>No bookings selected :(((</p>";
        }

        if (isset($_POST["species"])) {
            $species_clean = sanitise_data($_POST["species"]);

            switch ($_POST["species"]) {
                case "M":
                    $species = "Human";
                    break;
                case "D":
                    $species = "Dwarf";
                    break;
                case "E":
                    $species = "Elf";
                    break;
                case "H":
                    $species = "Hobbit";
                    break;
                default:
                    $species = "Unknown";
            }
            echo "<p>Species: $species.</p>";
        }

        if (isset($_POST["age"])) {
            $age = sanitise_data($_POST["age"]);
            echo "<p>Age: $age</p>";
        }

         if (isset($_POST["food"])) {
            $species_clean = sanitise_data($_POST["food"]);

            switch ($_POST["food"]) {
                case "lembas":
                    $food = "Lembas";
                    break;
                case "mushrooms":
                    $food = "Mushrooms";
                    break;
                case "ent":
                    $food = "Ent Draft";
                    break;
                case "cram":
                    $food = "Cram";
                    break;
                default:
                    $food = "none";
            }
            echo "<p>Meal Preference: $food</p>";
        }

        
        if (isset($_POST["partysize"])) {
            $partysize = sanitise_data($_POST["partysize"]);
            echo "<p>Number Of Travellers: $partysize</p>";
        }

    }
    ?>
</body>

</html>