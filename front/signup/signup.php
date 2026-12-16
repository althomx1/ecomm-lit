<?php

    session_start();
     
    include '../../back/config/Database.php'; 

    $db = new Database();
    $pdo = $db->conn();

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
        <div class="signup-wrapper">
            <form>
                <input name = "username">
                <input name = "password" type="password">
                <button> Intregistrare </button>
            </form>
        </div>
</body>
</html>