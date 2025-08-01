<?php


    session_start();
  

?> 

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>

    <!-- This is a login page<br>
    
    <a href="home.php">This goes to the home page</a><br> -->

    <form action="index.php" method="post">
        <label for="useranme">Username</label>
        <input type="text" id="username" name="username"><br>
        <label for="password">Password</label>
        <input type="password" id="password" name="password"><br>
        <input type="submit" name="login" value="Login">

    </form>
    
</body>
</html>

<?php

       if(isset($_POST['login'])) {
        if(!empty($_POST['username']) && !empty($_POST['password'])) {

            $_SESSION['username'] = $_POST['username'];
            $_SESSION['password'] = $_POST['password'];

            echo $_SESSION['username'] , "<br>";
            echo $_SESSION['password'] , "<br>";

            header("Location: home.php");
        }

        else {
            echo "missing username/password";
        }
       }

?>

