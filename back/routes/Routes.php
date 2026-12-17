<?php 


$uri = parse_url($_SERVER["REQUEST_URI"])['path'];

switch($uri){
    case "/":
    case "/signup":
        require __DIR__.'/../../front/signup/signup.php';
        break;
    case "/login":
        require __DIR__.'/../../front/login/login.php';
        break;
    case "/main":
        require __DIR__.'/../../front/main/index.php';
        break;
    case "/admin":
        require __DIR__.'/../../admin/login/login.php';
        break;
    case "/admin/dashboard":
        require __DIR__.'/../../admin/dashboard/dashboard.php';
        break;
    default:
        http_response_code(404);
        echo '404 Not found!';
        break;
}



?>