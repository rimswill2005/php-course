<?php

   // 1. MYSQLi extension
   // 2. PDO (PHP data object)

   // how to retrived data from a database


   include("database.php");


   $sql = "SELECT * FROM users"; 


   $result = mysqli_query($conn,$sql);



   // retriving one row from a table 
   // if(mysqli_num_rows($result) > 0) {
   //    $row = mysqli_fetch_assoc($result);
   //    echo $row["id"] , "<br>";
   //    echo $row["username"] , "<br>";
   //    echo $row["reg_date"] , "<br>";
   //    echo $row['password'] , "<br>";

   // }


   if(mysqli_num_rows($result) > 0) {

      while($row = mysqli_fetch_assoc($result)) {
            echo $row["id"] , "<br>";
            echo $row["username"] , "<br>";
            echo $row["reg_date"] , "<br>";
            echo $row['password'] , "<br>";
      }
   }

   else {
      echo "No users found";
   }



  
 
   
   mysqli_close($conn);

?>
