<?php


/*     include() => copies the content of a file (php/html/text)
                    and include it in your php file.
                    sections of our website become reusable
                    charges only need to be made in one place

*/

    include("header.html");


?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Home page</title>
</head>
<body>

    This is the home page <br>
    Stuff about your home page can go here<br>
    
</body>
</html>

<?php

    include("footer.html");


?>