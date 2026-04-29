
<!DOCTYPE HTML> 
<html lang="en"> 
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Booking Confirmation</title>
</head>

<body>
    <main>
        <h1>
            Rohirrim Tour Booking Confirmation
        </h1>
    <?php 
        if (isset($_POST['firstname'])){
            $firstname= $_POST['firstname'];
        }
        if (isset($_POST['lastname'])){
            $lastname= $_POST['lastname'];
        }
        if (isset($_POST['firstname']) && isset($_POST['lastname'])){
            echo "<p> Welcome " . $firstname . " " . $lastname . "!</p>";
        }else {
                echo "<p> Welcome!</p>";
        }

        if (isset($_POST['age'])){
            $age= $_POST['age'];
            echo "<p> Age: " . $age . "</p>";
        }

        
        $selected= [];
        if (isset($_POST['accom'])){
            $selected[]= "Accomodation";
        }
        if (isset($_POST['4day'])){
            $selected[]= "Four-Day Tour";
        }
        if (isset($_POST['10day'])){
            $selected[]= "Ten-Day Tour";
        }

        $output= "You have selected ";
        $i= 0;
        $count= count($selected);

        while ($i < $count){
        $output = $output . $selected[$i];
        if ($i < $count - 1){
            $output= $output . " and ";
        }
            $i++;
        }

        echo "<p> " . $output . "</p>";
        

        if (isset($_POST['species'])){
            $species== $_POST['species'];
            if ($species == "M"){
               echo "<p> Species: Human</p>";
            }
            if ($species == "D"){
               echo "<p> Species: Dwarf</p>";
            }
            if ($species == "E"){
               echo "<p> Species: Elf</p>";
            }
            if ($species == "H"){
               echo "<p> Species: Hobbit</p>";
            }
        }

        if ($_POST['food'] !== "none"){
            echo "<p> Meal Preference:  " . $_POST['food'] . "</p>";
        }
        
        if (isset($_POST['bookday'])){
            $bookday= $_POST['bookday'];
            echo "<p> Your arrival day is: " . $bookday . " </p>";
        }

        if (isset($_POST['partysize'])){
            $partysize= $_POST['partysize'];
            echo "<p> Number of travellers: " . $partysize . "</p>";
        }


    ?>
</main>
</body> 
