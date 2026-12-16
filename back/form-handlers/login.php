<?php 

    session_start();

    if(isset($_SESSION["user"])){
        header("Location: /main/index.php");
    }

    if($_SERVER["REQUEST_METHOD"] == "POST"){

        
        $user = $_POST["username"];
        $pass = $_POST["password"];

        $sql = "select password from users where username = :username";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([":username" -> $username]);
        $stored_pass = $stmt->fetch(PDO::FETCH_ASSOC)["password"];
        var_dump($stored_pass);


        
        // if (empty($username) || empty($password)) { 
        //     $_SESSION["failure-message"] = "Campurile sunt obligatorii";

        // }
        // if (hash_equals($stored_pass, $password)){

        //     $_SESSION["user"] = 
        //     [
        //         "user" => $username,
        //         "role" => "user"
        //     ];

        //     header("Location: /main/index.php");
        //     exit;


        // }


    }   



?>