<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <form action="validate.php" method="post">

        <label for="username">User Name:</label>
        <input type="text" name ="username" placeholder="enter name">

        <label for="email">Email:</label>
        <input type="text" name ="email" placeholder="enter email">

        <label for="number">Number:</label>
        <input type="text" name ="number" placeholder="enter number">

        <input type="submit" name="login" value="login">


    </form>

    <?php
    if(isset($_POST["login"])){

        // filtering input ,removing  unnecessary elements or characters
        $username=filter_input(INPUT_POST,"username",FILTER_SANITIZE_SPECIAL_CHARS);
        $number=filter_input(INPUT_POST,"number",FILTER_SANITIZE_NUMBER_INT);
    
        $email=filter_input(INPUT_POST,"email",FILTER_SANITIZE_EMAIL);
        
        if(empty($username)){
            echo " <br> ENTER VALID USERNAME <br>";
        }
        if(empty($number)){
            echo "ENTER VALID NUMBER <br>";
        }
        if(empty($email)){
            echo "ENTER VALID EMAIL ADDRESSES<br>";
        }


        
    }



    ?>
</body>
</html>