<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Search</title>
</head>
<body>
    <form action="studentSearch.php" method="post">
        <label for="student">Student</label>
        <input type="text" name="student" placeholder="search Student">
        <button type="submit">Search</button>
    </form>



<?php
    $students = [
    "101" => "Satya",
    "102" => "Ramana",
    "103" => "Prajwal"
    ];
    


    
   if(isset($_POST["student"])){

    $id = $_POST["student"];

    if(isset($students[$id])){
        echo "<br> Student Name: " . $students[$id];
    }
    else{
        echo "Student not found";
    }

}
?>
</body>
</html>