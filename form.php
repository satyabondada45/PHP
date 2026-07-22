<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Form</title>
</head>
<body>
    <form action="form.php" method="post">
        <label>username:</label><br>
        <input type="text" name="username" > <br>
        <label>password:</label><br>
        <input type="password"name="password" > <br>
        <button>login</button>
    </form>
    
    <?php
    

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $username = $_POST["username"];

    if (empty($username) && empty($password)) {
        echo "Please enter credentials";
    } else {
        echo "Welcome {$username}";
    }

}

?>
</body>
</html>