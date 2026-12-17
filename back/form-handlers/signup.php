<?php

    session_start();

    require_once __DIR__.'/../config/Database.php';

    $db = new Database();
    $pdo = $db->conn();

    if (isset($_SESSION["user"])) { 
        header("Location: /main");
    }

    if ($_SERVER["REQUEST_METHOD"] == "POST"){
        $username = $_POST["username"];
        $pass = $_POST["password"]; 
        $repeat_pass = $_POST["repeat-password"];
   
        if(empty($username) || empty($pass) || empty($repeat_pass)){
            $_SESSION["failure-message"] = "Campurile sunt obigatorii";
        }

        if($pass == $repeat_pass){
            $hashed_pass = hash('sha256', $pass);
            $sql = "insert into users(username , password) values (:username, :password)";
            $stmt = $pdo->prepare($sql);
            $stmt->execute([":username"=>$username, ":password"=>$hashed_pass]); 

            $_SESSION["user"] = [

                "username" => $username, 
                "role" => "user"

            ];
            header("Location: /main");
            exit;
        } else { 
            $_SESSION["failure-message"] = "Parolele nu sunt identice";
            header("Location: /signup");
            exit; 
        }
   
    }   




?>