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
    <link rel="stylesheet" href="/globals.css"></link>
    <link rel="stylesheet" href="/front/main/index.css"></link>
    <title>Document</title>
</head>
<body>

    <nav>
            <ul class="nav-links geist-regular md-font"> 
                    <li><a class="no-deco jungle-green" href="/produse"><span>Produse</span></a></li>
                    <li><a class="no-deco jungle-green" href="/blogs"><span>Bloguri</span></a></li>
                    <li><a class="no-deco jungle-green" href="/cart"><span>Cosul Meu</span></a></li>
                    <li><a class="no-deco jungle-green" href="/account"><span>Contul Meu</span></a></li>
            </ul>
    </nav>

    <div class="hero">
        <h2 class="inter-semibold xl-font hero">Produse</h2>
        <div class="products">
                <?php $products = $db->loadProducts(); ?>
                <?php foreach ($products as $id => $product): ?>
                    <div class="products-wrapper">
                        <div class="image-wrapper">
                            <img

                                src = "<?='/../../'. $product["picture"]?>"
                                
                            />
                        </div>
                        
                    </div>
                <?php endforeach;?>


        </div>

    </div>
    
</body>
</html>