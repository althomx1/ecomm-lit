<?php 

session_start();


if ($_SERVER["REQUEST_METHOD"] == "POST"){

    if (!isset($_SESSION["user"])){
        $_SESSION["failure-message"] = "Nu esti logat! Intra in cont";
        header("Location: /signup");
        exit; 
    } else { 

        $_SESSION = [];
        session_destroy();
        header("Location: /login");
        exit; 

    }

}

?> 