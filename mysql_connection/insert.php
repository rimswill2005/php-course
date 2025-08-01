<?php

   // 1. MYSQLi extension
   // 2. PDO (PHP data object)


   include("database.php");


   $username = "Patrick";
   $password = "rock3";

   $hash = password_hash($password, PASSWORD_DEFAULT);

   $sql = "INSERT INTO users(username,password)
           VALUES ('$username','$hash')";


   try {
      mysqli_query($conn,$sql);
      echo "User is now register";

   }

   catch(mysqli_sql_exception) {
      echo "cloud not register";
   }
 
   
   mysqli_close($conn);

?>
