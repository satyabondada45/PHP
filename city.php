<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>City</title>
</head>
<body>
    <div>
        <form action="city.php" method="post">
            <label for="city">City :</label>
            <input type="text" name="city" placeholder="enter city">
            <button type="submit">Enter</button>
        </form>
    </div>


<?php


if(isset($_POST["city"])){
    $city=$_POST["city"];
    
echo "City : {$city}";
}

?>

    
</body>
</html>