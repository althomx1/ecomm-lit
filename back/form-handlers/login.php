<?php 

    session_start();

    require_once  __DIR__.'/../config/Database.php';

    $db = new Database();
    $pdo = $db->conn();

    if(isset($_SESSION["user"])){
        header("Location: /main/index.php");
    }

    if($_SERVER["REQUEST_METHOD"] == "POST"){

        
        $username = $_POST["username"];
        $pass = $_POST["password"];

        $sql = "select password from users where username = :username";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([":username" -> $username]);
        $stored_pass = $stmt->fetch(PDO::FETCH_ASSOC)["password"];

        
        if (empty($username) || empty($password)) { 
            $_SESSION["failure-message"] = "Campurile sunt obligatorii";

        }

        $hashed_pass = hash("sha256", $pass);
        if (hash_equals($stored_pass, $hashed_pass)){

            $_SESSION["user"] = 
            [
                "user" => $username,
                "role" => "user"
            ];

            header("Location: /main");
            exit;
        } else { 
            header("Location: /login");
            exit; 
        }


    }   



?>