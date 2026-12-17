<?php

    session_start();
    require_once __DIR__ . '/../../back/config/Database.php';

    $db = new Database();
    $pdo = $db->conn();

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel = "stylesheet" href="/globals.css">
    <link rel = "stylesheet" href="/front/signup/signup.css">
    <title>Signup</title>
</head>
<body>
        <div class="signup-wrapper sm-gap">

            <div class="left-side sm-gap">
                <h2 class="inter-semibold xl-font">Bine ai venit!</h2>
                <div class="form-wrapper xl-gap">

                    <form action="/back/form-handlers/signup.php" method="POST">
                        <label class="sora-reg sm-font">Nume de utilizator</label>
                        <input name = "username">
                        <br/><br/>
                        <label class="sora-reg sm-font">Parola</label>
                        <input name = "password" type="password">
                         <br/><br/>
                        <label class="sora-reg sm-font">Repeta parola</label>
                        <input name = "repeat-password" type="password">
                        <br/><br/>
                        <button class="sora-reg bg-mint-green submit-btn white" type="submit" > Inregistrare</button>
                        <br/><br/>
                    </form> 
                </div>

                <div class="links geist-regular sm-gap sm-gap">

                    <a href="" class="jungle-green no-deco">Ai uitat parola? Apasa aici</a>
                    <a href="/login" class="jungle-green no-deco">AI deja un cont? Logheaza-te aici!</a>
                    
                </div>

            </div>

            <div class="right-side">

                <img

                    src = "../../pictures/signup1.webp" 
                    alt = "signup front page picture"
                    class = "half"
              
                 /> 
                <div class="product-title-wrapper"></div>

            </div>
   
        </div>
</body>
</html>