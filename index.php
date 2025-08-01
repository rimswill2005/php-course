<?php
   include("database.php");
   
   

?>

<!DOCTYPE html>
<html lang="en">
<head>
   <meta charset="UTF-8">
   <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <title>Document</title>
</head>
<body>


      <form action="<?php htmlspecialchars($_SERVER["PHP_SELF"])?>" method="post">
            <h2>Welcome to Fakebook!</h2>
            <label for="uname">Username</label>
            <input type="text" id="uname" name="username"><br>
            <label for="password">Password</label>
            <input type="password" id="password" name="password"><br>
            <input type="submit" value="register" name="register">
      </form>


   
</body>
</html>

<?php


   if($_SERVER["REQUEST_METHOD"] == "POST") {
      $username = filter_input(INPUT_POST, "username", FILTER_SANITIZE_SPECIAL_CHARS);
      $password = filter_input(INPUT_POST, "password", FILTER_SANITIZE_SPECIAL_CHARS);


      if(empty($username)) {
         echo "Please enter a username";
      }

      elseif(empty($password)) {
         echo "Please enter a password";
      }

      else {
         $hash = password_hash($password,PASSWORD_DEFAULT);

         $sql = "INSERT INTO users(username,password) VALUES ('$username','$hash')";

         try {
            mysqli_query($conn, $sql);
            echo "You are now Register!";

            //hello world mate
         
         }

         catch(mysqli_sql_exception) {
            echo "Username has been taking mate...";
         }

         
      }
   }



   mysqli_close($conn); 
?>
