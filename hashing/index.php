<?php

    // hashing = transforming  sensitive date (password)
    //           into letters, numbers, and/or symbols
    //           via a mathematical process. (similar to encryption)
    //           mides the original data from 3rd parties.



    $password = "rimswill2005@";


    $hash = password_hash($password,PASSWORD_DEFAULT);


    if(password_verify($password,$hash)) {
        echo "You are logged in!";
    }
    else {
        echo "Incorrect Password";
    }

?>